USE taster_db;

SET @my_account_id = 'Euy';

START TRANSACTION;

INSERT IGNORE INTO Accounts (ID, DisplayName, Email)
VALUES
('demo-account-002', 'Test Reviewer One', 'demo-reviewer-one@example.com'),
('demo-account-003', 'Test Reviewer Two', 'demo-reviewer-two@example.com');

INSERT IGNORE INTO Events (ID, HostID, Title, Type, State)
VALUES
('demo-event-001', NULL, 'Sample Beer Tasting', 'Beer Tasting', 'archived');

INSERT IGNORE INTO Participants (ID, EventID, AccountID)
VALUES
('demo-participant-host-001', 'demo-event-001', @my_account_id),
('demo-participant-reviewer-001', 'demo-event-001', 'demo-account-002'),
('demo-participant-reviewer-002', 'demo-event-001', 'demo-account-003');

UPDATE Events
SET HostID = 'demo-participant-host-001',
    State = 'archived'
WHERE ID = 'demo-event-001';

INSERT IGNORE INTO BeerCatalog
    (ID, Name, Brewery, Type, ABV, IBU, Description, AccountID)
VALUES
('demo-beer-001', 'Sunset Lager', 'Harbor House Brewing', 'Lager', 5.00, 22.00, 'A crisp, refreshing lager.', NULL),
('demo-beer-002', 'Citrus Trail IPA', 'North Ridge Brewing', 'IPA', 6.50, 55.00, 'A bright, hop-forward IPA.', NULL),
('demo-beer-003', 'Midnight Stout', 'Cedar Oak Brewing', 'Stout', 6.00, 35.00, 'A smooth roasted stout.', NULL);

INSERT IGNORE INTO Reviews
    (ID, ParticipantID, BeerID, Rating, Quantity, Comment)
VALUES
('demo-review-001', 'demo-participant-host-001', 'demo-beer-001', 5, 2.00, 'Very smooth.'),
('demo-review-002', 'demo-participant-reviewer-001', 'demo-beer-001', 4, 1.00, 'Crisp and easy to drink.'),
('demo-review-003', 'demo-participant-reviewer-002', 'demo-beer-001', 5, 1.00, 'Great flavor.'),
('demo-review-004', 'demo-participant-host-001', 'demo-beer-002', 3, 1.00, 'Good, but slightly bitter.'),
('demo-review-005', 'demo-participant-reviewer-001', 'demo-beer-002', 4, 2.00, 'Nice citrus notes.'),
('demo-review-006', 'demo-participant-reviewer-002', 'demo-beer-002', 2, 1.00, 'Too bitter for me.'),
('demo-review-007', 'demo-participant-host-001', 'demo-beer-003', 4, 1.00, 'Rich and roasted.'),
('demo-review-008', 'demo-participant-reviewer-001', 'demo-beer-003', 3, 2.00, 'Good stout, but heavy.');

COMMIT;