<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/auth.php';

$credentials = $auth0->getCredentials();

if (!$credentials) {
    $_SESSION['target_role'] = 'account';
    header('Location: ' . $auth0->login());
    exit;
}

require_once __DIR__ . '/config/db.php';

function statsHtml(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$accountID = (string) ($credentials->user['sub'] ?? '');
$eventID = trim((string) ($_GET['event'] ?? $_GET['event_id'] ?? ''));

if ($accountID === '') {
    http_response_code(403);
    exit('Unable to identify the signed-in account.');
}

if ($eventID === '') {
    header('Location: account.php');
    exit;
}

$event = null;
$eventStats = [
    'review_count' => 0,
    'reviewer_count' => 0,
    'beer_count' => 0,
    'average_rating' => 0,
    'total_quantity' => 0,
];
$ratingDistribution = array_fill(1, 5, 0);
$beerStats = [];
$errorMessage = '';

try {
    // A registered participant may view stats only for their own active or archived event.
    $eventStatement = $pdo->prepare(
        "SELECT DISTINCT e.ID, e.Title, e.Type, e.State, e.CreatedAt
         FROM Events e
         INNER JOIN Participants event_participant
             ON event_participant.EventID = e.ID
         WHERE e.ID = :event_id
           AND event_participant.AccountID = :account_id
           AND LOWER(e.State) IN ('open', 'ongoing', 'archived')
         LIMIT 1"
    );
    $eventStatement->execute([
        ':event_id' => $eventID,
        ':account_id' => $accountID,
    ]);
    $event = $eventStatement->fetch() ?: null;

    if ($event === null) {
        http_response_code(404);
        exit('That event is not available for this account.');
    }

    $statsStatement = $pdo->prepare(
        "SELECT COUNT(r.ID) AS review_count,
                COUNT(DISTINCT r.ParticipantID) AS reviewer_count,
                COUNT(DISTINCT r.BeerID) AS beer_count,
                COALESCE(ROUND(AVG(r.Rating), 2), 0) AS average_rating,
                COALESCE(SUM(r.Quantity), 0) AS total_quantity
         FROM Reviews r
         INNER JOIN Participants review_participant
             ON review_participant.ID = r.ParticipantID
         WHERE review_participant.EventID = :event_id"
    );
    $statsStatement->execute([':event_id' => $eventID]);
    $eventStats = $statsStatement->fetch() ?: $eventStats;

    $ratingStatement = $pdo->prepare(
        "SELECT r.Rating, COUNT(*) AS rating_count
         FROM Reviews r
         INNER JOIN Participants review_participant
             ON review_participant.ID = r.ParticipantID
         WHERE review_participant.EventID = :event_id
         GROUP BY r.Rating"
    );
    $ratingStatement->execute([':event_id' => $eventID]);

    foreach ($ratingStatement->fetchAll() as $rating) {
        $ratingValue = (int) $rating['Rating'];
        if ($ratingValue >= 1 && $ratingValue <= 5) {
            $ratingDistribution[$ratingValue] = (int) $rating['rating_count'];
        }
    }

    $beerStatement = $pdo->prepare(
        "SELECT b.ID,
                b.Name,
                b.Brewery,
                b.Type,
                COUNT(r.ID) AS review_count,
                COUNT(DISTINCT r.ParticipantID) AS reviewer_count,
                ROUND(AVG(r.Rating), 2) AS average_rating,
                COALESCE(SUM(r.Quantity), 0) AS total_quantity
         FROM Reviews r
         INNER JOIN Participants review_participant
             ON review_participant.ID = r.ParticipantID
         INNER JOIN BeerCatalog b
             ON b.ID = r.BeerID
         WHERE review_participant.EventID = :event_id
         GROUP BY b.ID, b.Name, b.Brewery, b.Type
         ORDER BY average_rating DESC, review_count DESC, b.Name ASC"
    );
    $beerStatement->execute([':event_id' => $eventID]);
    $beerStats = $beerStatement->fetchAll();
} catch (PDOException $exception) {
    $errorMessage = 'Stats are not available right now. Make sure the event and review tables are set up.';
}

$reviewCount = (int) ($eventStats['review_count'] ?? 0);
$reviewerCount = (int) ($eventStats['reviewer_count'] ?? 0);
$beerCount = (int) ($eventStats['beer_count'] ?? 0);
$averageRating = (float) ($eventStats['average_rating'] ?? 0);
$totalQuantity = (float) ($eventStats['total_quantity'] ?? 0);
$ratingTotal = array_sum($ratingDistribution);
$ratingColors = [
    1 => '#b42335',
    2 => '#d06c3b',
    3 => '#c49a4a',
    4 => '#7f713e',
    5 => '#0d2747',
];
$ratingSegments = [];
$ratingStart = 0;

foreach ([5, 4, 3, 2, 1] as $rating) {
    $ratingAngle = $ratingTotal > 0
        ? ($ratingDistribution[$rating] / $ratingTotal) * 360
        : 0;
    $ratingEnd = $ratingStart + $ratingAngle;
    $ratingSegments[] = $ratingColors[$rating] . ' ' . $ratingStart . 'deg ' . $ratingEnd . 'deg';
    $ratingStart = $ratingEnd;
}

$ratingGradient = $ratingTotal > 0
    ? 'conic-gradient(' . implode(', ', $ratingSegments) . ')'
    : 'conic-gradient(#ead49a 0deg 360deg)';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= statsHtml($event['Title'] ?? 'Event Stats') ?> | Taster</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #102541;
            --muted: #806b3e;
            --line: #d6b86b;
            --panel: rgba(255, 248, 218, .93);
            --page: #f2d990;
            --accent: #0d2747;
            --accent-dark: #081d36;
            --red: #b42335;
            --gold: #b18b43;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background:
                radial-gradient(circle at 15% 8%, rgba(255, 255, 255, .22) 0, transparent 24rem),
                repeating-linear-gradient(0deg, rgba(13, 39, 71, .025) 0 1px, transparent 1px 4px),
                var(--page);
            color: var(--ink);
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
        }
        .stats-page { width: min(1120px, calc(100% - 2rem)); margin: 0 auto; padding: 2rem 0 4rem; }
        .stats-nav { display: flex; justify-content: space-between; gap: 1rem; margin-bottom: 2.5rem; }
        .stats-nav a { color: var(--accent); font-weight: 700; text-decoration: none; }
        .stats-nav a:hover { color: var(--red); text-decoration: underline; }
        .hero { display: flex; justify-content: space-between; gap: 2rem; align-items: end; margin-bottom: 1.75rem; }
        .eyebrow { margin: 0 0 .4rem; color: var(--red); font-size: .8rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        h1, h2, h3 { margin: 0; font-family: Georgia, "Times New Roman", serif; }
        h1 { font-family: Georgia, "Times New Roman", serif; font-size: clamp(2rem, 5vw, 3.5rem); font-style: italic; letter-spacing: -.055em; }
        .hero-meta { margin: .6rem 0 0; color: var(--muted); }
        .hero-badge { padding: .65rem .9rem; color: #fff8da; background: var(--red); border: 1px solid #8e1b2b; border-radius: 999px; font-weight: 800; white-space: nowrap; }
        .panel { padding: 1.35rem; background: var(--panel); border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 12px 32px rgba(86, 58, 17, .12); }
        .error { color: #7b1728; background: #f9e7b4; border-color: #c98d78; }
        .metric-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; margin-bottom: 1rem; }
        .metric { position: relative; overflow: hidden; padding: 1.25rem; }
        .metric::after { content: ""; position: absolute; width: 6rem; height: 6rem; right: -2rem; top: -2rem; background: #e2c477; border-radius: 50%; opacity: .7; }
        .metric-label { position: relative; z-index: 1; display: block; color: var(--muted); font-size: .9rem; }
        .metric-value { position: relative; z-index: 1; display: block; margin-top: .35rem; font-size: 2rem; letter-spacing: -.04em; }
        .visual-grid { display: grid; grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr); gap: 1rem; margin-bottom: 1rem; }
        .panel-title { display: flex; justify-content: space-between; gap: 1rem; align-items: baseline; margin-bottom: 1.2rem; }
        .panel-title h2 { font-size: 1.2rem; }
        .panel-title span { color: var(--muted); font-size: .85rem; }
        .rating-summary { display: grid; grid-template-columns: 150px 1fr; gap: 1.25rem; align-items: center; }
        .donut { width: 150px; aspect-ratio: 1; display: grid; place-items: center; border-radius: 50%; background: <?= statsHtml($ratingGradient) ?>; }
        .donut::after { content: ""; grid-area: 1 / 1; width: 104px; aspect-ratio: 1; background: var(--panel); border-radius: 50%; }
        .donut-center { grid-area: 1 / 1; z-index: 1; text-align: center; }
        .donut-center strong { display: block; font-size: 1.55rem; }
        .donut-center span { color: var(--muted); font-size: .75rem; }
        .rating-row { display: grid; grid-template-columns: 2.5rem 1fr 2rem; align-items: center; gap: .55rem; margin: .7rem 0; font-size: .85rem; }
        .rating-track { height: .7rem; overflow: hidden; background: #ead9a8; border-radius: 999px; }
        .rating-track span { display: block; height: 100%; border-radius: inherit; }
        .rating-row strong { text-align: right; }
        .beer-list { display: grid; gap: .9rem; }
        .beer-row { display: grid; grid-template-columns: 2rem minmax(8rem, 1fr) 5rem; gap: .75rem; align-items: center; }
        .beer-rank { display: grid; place-items: center; width: 2rem; height: 2rem; color: #fff8da; background: var(--accent); border-radius: 50%; font-weight: 800; }
        .beer-name { font-weight: 800; }
        .beer-meta { display: block; margin-top: .15rem; color: var(--muted); font-size: .8rem; }
        .beer-meter { height: .55rem; margin-top: .45rem; overflow: hidden; background: #ead9a8; border-radius: 999px; }
        .beer-meter span { display: block; height: 100%; background: linear-gradient(90deg, var(--accent), var(--red)); border-radius: inherit; }
        .beer-score { text-align: right; font-weight: 800; }
        .beer-score small { display: block; color: var(--muted); font-weight: 500; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: .8rem .55rem; border-bottom: 1px solid var(--line); text-align: left; }
        th { color: var(--muted); font-size: .75rem; letter-spacing: .08em; text-transform: uppercase; }
        td:not(:first-child), th:not(:first-child) { text-align: right; }
        .empty { color: var(--muted); margin: 0; }
        .footer-link { display: inline-block; margin-top: 1.25rem; color: var(--red); font-weight: 700; text-decoration: none; }
        .footer-link:hover { text-decoration: underline; }
        @media (max-width: 820px) { .metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .visual-grid { grid-template-columns: 1fr; } }
        @media (max-width: 520px) { .stats-page { width: min(100% - 1rem, 1120px); padding-top: 1rem; } .hero { display: block; } .hero-badge { display: inline-block; margin-top: 1rem; } .metric-grid { grid-template-columns: 1fr 1fr; gap: .65rem; } .metric { padding: 1rem; } .metric-value { font-size: 1.55rem; } .rating-summary { grid-template-columns: 1fr; justify-items: center; } .rating-summary .rating-legend { width: 100%; } }
    </style>
</head>
<body>
<main class="stats-page">
    <nav class="stats-nav">
        <a href="account.php">&larr; Account</a>
        <a href="index.php">Home</a>
    </nav>

    <?php if ($errorMessage !== ''): ?>
        <section class="panel error"><p><?= statsHtml($errorMessage) ?></p></section>
    <?php else: ?>
        <header class="hero">
            <div>
                <p class="eyebrow">Event recap</p>
                <h1><?= statsHtml($event['Title']) ?></h1>
                <p class="hero-meta">
                    <?= statsHtml($event['Type']) ?> &middot; <?= statsHtml($event['CreatedAt']) ?>
                </p>
            </div>
            <span class="hero-badge"><?= statsHtml(ucfirst((string) $event['State'])) ?> event</span>
        </header>

        <section class="metric-grid" aria-label="Event summary">
            <article class="panel metric"><span class="metric-label">Reviews</span><strong class="metric-value"><?= $reviewCount ?></strong></article>
            <article class="panel metric"><span class="metric-label">Reviewers</span><strong class="metric-value"><?= $reviewerCount ?></strong></article>
            <article class="panel metric"><span class="metric-label">Beers reviewed</span><strong class="metric-value"><?= $beerCount ?></strong></article>
            <article class="panel metric"><span class="metric-label">Recorded quantity</span><strong class="metric-value"><?= number_format($totalQuantity, 2) ?></strong></article>
        </section>

        <div class="visual-grid">
            <section class="panel" aria-labelledby="rating-heading">
                <div class="panel-title">
                    <h2 id="rating-heading">Rating pulse</h2>
                    <span><?= number_format($averageRating, 2) ?>/5 average</span>
                </div>
                <div class="rating-summary">
                    <div class="donut" role="img" aria-label="Rating distribution chart">
                        <div class="donut-center"><strong><?= number_format($averageRating, 1) ?></strong><span>average</span></div>
                    </div>
                    <div class="rating-legend">
                        <?php for ($rating = 5; $rating >= 1; $rating--): ?>
                            <?php
                            $ratingCount = (int) ($ratingDistribution[$rating] ?? 0);
                            $ratingPercentage = $ratingTotal > 0 ? ($ratingCount / $ratingTotal) * 100 : 0;
                            ?>
                            <div class="rating-row">
                                <span><?= $rating ?> star</span>
                                <div class="rating-track"><span style="width: <?= number_format($ratingPercentage, 2, '.', '') ?>%; background: <?= statsHtml($ratingColors[$rating]) ?>"></span></div>
                                <strong><?= $ratingCount ?></strong>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </section>

            <section class="panel" aria-labelledby="leaderboard-heading">
                <div class="panel-title">
                    <h2 id="leaderboard-heading">Beer leaderboard</h2>
                    <span>Highest average ratings first</span>
                </div>
                <?php if ($beerStats === []): ?>
                    <p class="empty">No reviews have been recorded for this event.</p>
                <?php else: ?>
                    <div class="beer-list">
                        <?php foreach (array_slice($beerStats, 0, 5) as $rank => $beer): ?>
                            <?php $beerRating = (float) $beer['average_rating']; ?>
                            <div class="beer-row">
                                <span class="beer-rank">#<?= $rank + 1 ?></span>
                                <div>
                                    <span class="beer-name"><?= statsHtml($beer['Name']) ?></span>
                                    <span class="beer-meta"><?= statsHtml($beer['Brewery'] ?? '') ?> &middot; <?= (int) $beer['review_count'] ?> review<?= (int) $beer['review_count'] === 1 ? '' : 's' ?></span>
                                    <div class="beer-meter"><span style="width: <?= number_format(min(100, max(0, $beerRating * 20)), 2, '.', '') ?>%"></span></div>
                                </div>
                                <span class="beer-score"><?= number_format($beerRating, 2) ?><small>/ 5</small></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <section class="panel" aria-labelledby="details-heading">
            <div class="panel-title">
                <h2 id="details-heading">Beer details</h2>
                <span>Review activity for this event</span>
            </div>
            <?php if ($beerStats === []): ?>
                <p class="empty">There are no beer statistics to display yet.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th scope="col">Beer</th>
                            <th scope="col">Average</th>
                            <th scope="col">Reviews</th>
                            <th scope="col">Reviewers</th>
                            <th scope="col">Quantity</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($beerStats as $beer): ?>
                            <tr>
                                <td>
                                    <strong><?= statsHtml($beer['Name']) ?></strong>
                                    <span class="beer-meta"><?= statsHtml($beer['Brewery'] ?? '') ?> &middot; <?= statsHtml($beer['Type'] ?? '') ?></span>
                                </td>
                                <td><?= number_format((float) $beer['average_rating'], 2) ?>/5</td>
                                <td><?= (int) $beer['review_count'] ?></td>
                                <td><?= (int) $beer['reviewer_count'] ?></td>
                                <td><?= number_format((float) $beer['total_quantity'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <a class="footer-link" href="account.php">&larr; Back to events</a>
</main>
</body>
</html>
