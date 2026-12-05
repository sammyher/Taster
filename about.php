<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About the Team - Taster</title>
    <!-- Link to the external stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="about-page">
 
    <div class="top-nav">
        <a href="index.php" class="back-link">&larr; Return to Landing Page</a>
    </div>

    <div class="header">
        <h1>Taster</h1>
        <p>Founded by engineering students at San Diego State University, Taster is a beer tasting event management and review platform.</p>
    </div>

    <h2 class="section-title">Meet the Team</h2>

    <div class="team-grid">
        <!-- Sammy -->
        <div class="card">
            <img class="avatar" src="assets/images/sammy.jpg" alt="Sammy">
            <div class="name">Sammy</div>
            <div class="role">Accounts & Authentication</div>
            <p class="bio">Responsible for managing the landing page, user registration, Auth0  integration, and the Accounts database.</p>
        </div>

        <!-- Carter -->
        <div class="card">
            <img class="avatar" src="assets/images/carter.jpg" alt="Carter">
            <div class="name">Carter</div>
            <div class="role">Event Setup & Infrastructure</div>
            <p class="bio">Carter Johnson is a student at San Diego State University (aerospace engineering major, computer science minor) who is the creative director of Taster. The idea of Taster came to him when he attended the Stone 30th Anniversary Celebration and collected reviews among his father, brother, friends, and himself to collect statistics on which beers were sampled the most and which were the favorite of the crowd. His technical role on Taster addresses event setup.</p>
        </div>

        <!-- Charlie -->
        <div class="card">
            <img class="avatar" src="assets/images/charlie.png" alt="Charlie">
            <div class="name">Charlie</div>
            <div class="role">Beer Catalog</div>
            <p class="bio">Set up the beer catalog and database for the website, including organizing and importing the beer data so users can browse and use it for tastings.</p>
        </div>

        <!-- Paul -->
        <div class="card">
            <img class="avatar" src="assets/images/paul.jpg" alt="Paul">
            <div class="name">Paul</div>
            <div class="role">Participation</div>
            <p class="bio">Responsible for participants(anonymous and registered members) joining events as well as hosting privileges (stand management, beer list curation, participant administration)</p>
        </div>

        <!-- Justin -->
        <div class="card">
            <img class="avatar" src="assets/images/justin.jpg" alt="Justin">
            <div class="name">Justin</div>
            <div class="role">Reviews</div>
            <p class="bio">Responsible for implementing features that allow participants to join user-created events using invite codes and submit reviews, view their past reviews, and other preferences. I’m also responsible for building management tools for event organizers to manage participants and their reviews, removing guests and inappropriate content, and open/close events when needed.</p>
        </div>

        <!-- Elijah -->
        <div class="card">
            <img class="avatar" src="assets/images/elija.png" alt="Elijah">
            <div class="name">Elijah</div>
            <div class="role">Statistics</div>
            <p class="bio">Full-Stack Developer &mdash; Added an archived-event statistics page that calculates review totals, rating distributions, average ratings, and per-beer results.</p>
        </div>
    </div>
 
    <div class="about-card">
        <h2>Our Mission</h2>
        <p>Our mission is to modernize beer tasting events by empowering hosts and attendees with event coordination, real time reviews, and crowdsourced taste analytics.</p>
    </div>

    <div class="about-card">
        <h2>The Problem & Our Value</h2>
        <p><strong>The Challenge:</strong> Craft beer tastings, festival bottle shares, and home tasting parties often rely on paper scoreboards and mental notes. Attendees quickly lose track of what they sampled, while hosts have no easy way to tally scores or understand which beers were the true crowd favorites.</p>
        <div class="value-block">
            <p><strong>The Value We Deliver:</strong> Taster replaces manual guesswork with a live digital platform:</p>
            <ul>
                <li><strong>For Attendees:</strong> Log ratings and reviews, compare with friends, and save favorites to a personal profile.</li>
                <li><strong>For Hosts:</strong> Event creation, track attendee participation live, and instantly view aggregated analytics on the crowd's favorite drinks.</li>
            </ul>
        </div>
    </div>

    <div class="about-card">
        <h2>Future Evolution & Startup Potential</h2>
        <p>While Taster began as an academic project, its strongest commercial potential lies in partnering directly with craft breweries and taprooms. Taster captures live consumer sentiment, preferences, and ratings. As a commercial product, Taster could monetize this data by selling analytics and consumer insight reports back to breweries. This gives brewmasters and marketing teams valuable insights, allowing them to validate pilot batches, refine recipes, track flavor trends, and forecast demand before investing in full scale brewing and distribution.</p>
    </div>

    <div class="about-card">
        <h2>Team Blog: Phase 1 &amp; Phase 2</h2>
        <p>Individual thoughts on the project and why it's unique from each member of our engineering team:</p>
        
        <div class="blog-accordion">
            <!-- Sammy -->
            <details class="blog-item">
                <summary>Sammy &mdash; Accounts &amp; Authentication</summary>
                <div class="blog-content">
                    <h4 class="blog-phase">Phase 1</h4>
                    <p>Taster is a review and event management platform that allows users to join beer tasting events, log ratings, and save personal favorite drinks. It gets rid of the manual paperwork and replaces it with an intuitive digital platform. Taster is unique because it allows breweries to collect statistics on users and events insights. This helps brewmasters and marketing teams forecast demand, perfect recipes, and track trends. Additionally, it allows users to share their thoughts, see the amount of alcohol consumed, and keep tabs of their archived events.</p>
                    <h4 class="blog-phase">Phase 2</h4>
                    <p>Now that we're through Phase 2, what I like most about Taster is how simple it is. A host can set up an event, share the PIN, and everyone's ready to go. When you land on the site there's really only one thing to do: type in the event PIN and hit Enter. You don't need an account to join, so getting into an event takes a few seconds. If you do want an account so you can save your reviews and favorite beers, signing up is just as easy, and you can skip making a password altogether by continuing with Google.</p>
                    <p>Taster is also completely web based, so nobody has to download an app to use it. Everyone at the tasting can just pull it up in their phone's browser and join right away. That's a big part of what makes it unique to me. A lot of apps like this make you install something and create an account before you can do anything, and Taster lets you skip all of that and just start tasting.</p>
                </div>
            </details>

            <!-- Carter -->
            <details class="blog-item">
                <summary>Carter &mdash; Event Setup &amp; Infrastructure</summary>
                <div class="blog-content">
                    <h4 class="blog-phase">Phase 1</h4>
                    <p>Taster is a great browser-based application that allows you and your friends to compare opinions on the beers you love to sip as a crew. Rather than posting your reviews for the whole world to see, Taster focuses on the intimate atmosphere of tight-knit drinking sessions by evaluating your reviews in the context of a personal lobby. This allows you to collect statistics on just what your crew finds important -- not everybody else. For businesses, Taster also offers the opportunity to collect tasting room data that can be used to inform business decisions through a quantitative representation of what the public thinks of your beers.</p>
                </div>
            </details>

            <!-- Charlie -->
            <details class="blog-item">
                <summary>Charlie &mdash; Beer Catalog</summary>
                <div class="blog-content">
                    <h4 class="blog-phase">Phase 1</h4>
                    <p>Taster is a beer-tasting tool that allows hosts to organize beer-tasting events. Hosts can select beers from our database or create custom beers if a beer is not already available. Taster is unique because it allows users to view beer-related statistics from their event, such as the amount of alcohol consumed and the different ABV levels included, adding a fun and interactive aspect to hosting beer-tasting events.</p>
                    <h4 class="blog-phase">Phase 2</h4>
                    <p>During Phase 1, I mainly worked on setting up the beer catalog and organizing the beer information that Taster uses. The idea was to give hosts a way to find beers for their events instead of having to manually keep track of everything. I also worked on the basic process of searching for beers and adding them to an event.</p>
                    <p>For Phase 2, I worked more on the beer catalog features and how they connect to the rest of the event setup. I worked on beer search, favorites filtering, custom beer creation, and selecting beers for stands and tour stops. I also spent a lot of time improving the design of these pages so they matched the landing page and worked better on phones. While testing, I fixed issues with empty searches, validation messages, notifications, and the beer-selection process.</p>
                    <p>One thing I learned from this project was how many different parts of the website have to work together for one feature to function correctly. The beer catalog connects to favorites, custom beers, event stands, and the beer lists that hosts create. I had to pay attention to how the database information was being used while also making sure the pages were easy to understand. Overall, I learned more about connecting database features to the front end and making sure the user experience still works after everything is combined.</p>
                </div>
            </details>

            <!-- Paul -->
            <details class="blog-item">
                <summary>Paul &mdash; Participation</summary>
                <div class="blog-content">
                    <h4 class="blog-phase">Phase 1</h4>
                    <p>Best put, Tastr is a melding of Letterboxd (a popular website and mobile app for film reviews) and Jackbox (an easily accessible browser game that can handle a large number of participants concurrently as well as across several instances). All of this, but for beer! You can host your own beer review session while out with the boys at a brewery and doing flights or pints, or join a pub-wide event at participating locations to see how the beer menu is holding up tonight. Reviews can be tied to accounts so people can peruse their own preferences, highlights, and lowlights, and breweries can utilize this information to curate their own menus and see how their newest brew is doing</p>
                </div>
            </details>

            <!-- Justin -->
            <details class="blog-item">
                <summary>Justin &mdash; Reviews</summary>
                <div class="blog-content">
                    <h4 class="blog-phase">Phase 1</h4>
                    <p>Taster is a web-based platform that focuses on beer tasting events that are more organized and interactive. Users can join events made by event organizers to post reviews of the beers they tried at the event, including ratings and descriptions. Hosts can create and customize their own events, as well as having tools to manage participants, beer data, and event access. Our project is unique as it can enhance the experience of the members, allowing them to share their thoughts on their favorite beers and see what others think. Additionally, the project supports registered users and guests, granting flexibility for casual events while still allowing everyone’s thoughts to be heard.</p>
                    <h4 class="blog-phase">Phase 2</h4>
                    <p>During Phase 2, I expanded Taster's participant review system. Users can now submit reviews for specific beers during an event with an interactive star rating, quantity and unit selection, and tags such as hoppy, fruity, crisp, and malty. Additionally, users can also view other participants' reviews and upvote reviews they find helpful.</p>
                    <p>I also worked with the database structure behind these features. Reviews are connected to the participants, events, and beers through foreign keys. I also added database support for tags, review upvotes, favorite beers, and timestamps. Account features were also implemented to allow users to save favorite beers and view reviews from archived events.</p>
                    <p>One important improvement was separating active and archived events. Users can edit or delete their own reviews during an ongoing event, but reviews for archived events are locked from edits. This made the system more realistic and it helped preserve information from past events. Working on the project allowed me to understand how PHP pages, forms, sessions, and relational database tables work together in a complete application.</p>
                </div>
            </details>

            <!-- Elijah -->
            <details class="blog-item">
                <summary>Elijah &mdash; Statistics</summary>
                <div class="blog-content">
                    <h4 class="blog-phase">Phase 1</h4>
                    <p>Taster is a platform for beer tasting events where hosts can organize gatherings while attendees sample beers, submit reviews, and compare their impressions. The project is unique because it pairs event management with structured review data, so the attendees feel more involved during and after the event. Archived statistics, rating trends, and beer-by-beer insights keep the tasting alive afterward, which makes Taster more than just a social event tool or a typical beer-rating app.</p>
                    <h4 class="blog-phase">Phase 2</h4>
                    <p>Taster is a platform created for beer tasting events that allows hosts to organize gatherings while attendees sample beers, submit reviews, and compare their impressions. Although the first impressions we got did not fit what the tone for the project is, the project continued to develop smoothly, and we successfully expanded the statistics experience so users can view meaningful results from both ongoing and archived events.</p>
                    <p>I was responsible for creating the statistics page which presents review counts, reviewer participation, average ratings, beer rankings, rating distributions, and recorded quantities in a clear visual format. We also improved the project’s color scheme, typography, and mobile responsiveness, giving the experience a warmer and more polished design while keeping it easy to use on phones and larger screens.</p>
                    <p>Overall, the project progressed well because the event-management and review features worked together as planned. Taster now gives users a way to participate during an event and return afterward to explore the results, making each tasting more interactive, organized, and memorable. These improvements continue to distinguish Taster from both a standard event-planning tool and a typical beer-rating application.</p>
                </div>
            </details>
        </div>
    </div>

    <div class="about-card">
        <h2>Revisions Based on Feedback</h2>
        <p>What each of us changed after getting feedback on our Phase 1 draft:</p>

        <div class="blog-accordion">
            <!-- Sammy -->
            <details class="blog-item">
                <summary>Sammy &mdash; Accounts &amp; Authentication</summary>
                <div class="blog-content">
                    <p>The first piece of feedback we got was that About shouldn't be the first option on the landing page, and that it could go at the bottom or in the top right. I moved it to the top right. Once it was up there, it made sense to move Log in and Host Event up there too, so I did. Now the landing page is pretty much just the Taster title and a box for your event PIN, which is the main thing people come to the site for anyway.</p>
                    <p>The second piece of feedback was to rename the Host button to Host Event so it's clearer what it does, so I changed that. I also worked on the overall look of the site. Before, it was basically a plain white page. Now it uses a color palette and font inspired by a Coors Banquet can, with the navy, red, and gold. After you log in, your first name shows up in the top right so you know you're signed in, with a Log out button right next to it.</p>
                    <p>I also wanted to make it easier for people to get into an event. Joining anonymously is now the default, so you just type in the event PIN and hit Enter without needing an account. If someone does want an account, they can sign up from the top right, and I added a Continue with Google option so they don't have to make up another username and password.</p>
                </div>
            </details>

            <!-- Charlie -->
            <details class="blog-item">
                <summary>Charlie &mdash; Beer Catalog</summary>
                <div class="blog-content">
                    <p>Based on the feedback from Phase 1, I made the beer-related pages more consistent with the landing page and easier to use on mobile. I changed the colors, buttons, spacing, input fields, and navigation so the pages followed the same Coors Banquet-inspired style. I also changed how the beer search results appear on mobile so they are shown one at a time instead of making the page feel too crowded. I also fixed some smaller issues that came up while testing the pages. These included searches with no results, favorites-only searches, custom beer validation, fading notifications, and the process of moving between event setup, stands, tour stops, and beer selection.</p>
                </div>
            </details>

            <!-- Justin -->
            <details class="blog-item">
                <summary>Justin &mdash; Reviews</summary>
                <div class="blog-content">
                    <p>Based on feedback given, I improved the review experience by adding interactive star ratings, fixed review tags, quantity units, review timestamps, upvotes, and edit/delete functions. I also organized reviews into readable cards and created an archived-event view so participants can browse reviews from previous events.</p>
                </div>
            </details>
        </div>
    </div>

    <div class="about-card">
        <h2>Technical Outline &amp; Source Code</h2>
        <p>Review our system architecture and design specifications in the <a href="https://docs.google.com/document/d/1dfCry6wpkj--Ruhn2XKI8LKusiPYoQdxq18HO-BxHRA/edit?tab=t.0" target="_blank" rel="noopener noreferrer">Technical Outline (Google Docs) &rarr;</a></p>
        <p>Taster is developed as an open-source database project for CS514. Explore our codebase, tech stack, and development history on GitHub:</p>
        <p><a href="https://github.com/sammyher/Taster" target="_blank" rel="noopener noreferrer">github.com/sammyher/Taster &rarr;</a></p>
    </div>

</body>
</html>
