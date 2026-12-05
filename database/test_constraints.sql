-- =====================================================================
-- KolejSOS - test_constraints.sql   (LOCAL TESTING ONLY)
-- Evidence for "Test database relationships and constraints".
--
-- Needs: schema.sql + seed.sql + dev_sample_data.sql imported.
--
-- HOW TO USE: phpMyAdmin > kolejsos > SQL tab.
-- Copy ONE test at a time, click Go, and take a screenshot of the
-- result. Tests 1-5 SHOULD FAIL with the error shown - that failure
-- is the proof that the constraint works.
-- Test 6 deletes data, so it runs inside a transaction and rolls back.
-- =====================================================================


-- TEST 1: RESTRICT - cannot delete a kolej that users/complaints use
-- Expected: #1451 - Cannot delete or update a parent row: a foreign key constraint fails
DELETE FROM kolejs WHERE Kolej_name = 'Kolej Cempaka';


-- TEST 2: RESTRICT - cannot delete a category that complaints use
-- Expected: #1451
DELETE FROM categories WHERE Category_name = 'Electrical';


-- TEST 3: FK - cannot create a complaint for a user that does not exist
-- Expected: #1452 - Cannot add or update a child row: a foreign key constraint fails
INSERT INTO complaints (Complaint_user_ID, Complaint_kolej_ID, Complaint_category_ID,
  Complaint_status_ID, Complaint_priority_ID, Complaint_title, Complaint_description,
  Complaint_location_type, Complaint_location_detail)
VALUES (99999, 1, 1, 1, 1, 'Test', 'Test', 'Room', 'Test');


-- TEST 4: UNIQUE - cannot register the same email twice
-- Expected: #1062 - Duplicate entry 'ali.test@kolejsos.test' for key ...
INSERT INTO users (User_role_ID, User_full_name, User_email, User_pswrd_hash)
VALUES ((SELECT Role_ID FROM roles WHERE Role_name = 'Student'),
        'Duplicate', 'ali.test@kolejsos.test', 'x');


-- TEST 5: ENUM - location type must be 'Room' or 'Common Area'
-- Expected: #1265 - Data truncated for column 'Complaint_location_type'
-- XAMPP does NOT use strict mode by default, so the first line turns it
-- on for this session, the same way config/database.php does for the
-- website. Without it, MySQL saves '' and only shows a warning.
SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
INSERT INTO complaints (Complaint_user_ID, Complaint_kolej_ID, Complaint_category_ID,
  Complaint_status_ID, Complaint_priority_ID, Complaint_title, Complaint_description,
  Complaint_location_type, Complaint_location_detail)
VALUES ((SELECT User_ID FROM users WHERE User_email = 'ali.test@kolejsos.test'),
        1, 1, 1, 1, 'Test', 'Test', 'Toilet', 'Test');


-- TEST 6: CASCADE - deleting a complaint also deletes its history rows
-- Expected: ONE result row: updates_before = 3, updates_after_delete = 0,
-- updates_after_rollback = 3. ROLLBACK puts everything back.
-- (The counts are saved in variables and shown in the LAST statement,
-- because phpMyAdmin only displays the result grid of the last SELECT.)
START TRANSACTION;
SET @c      = (SELECT Complaint_ID FROM complaints WHERE Complaint_title = 'Broken wardrobe door');
SET @before = (SELECT COUNT(*) FROM complaint_updates WHERE Update_complaint_ID = @c);
DELETE FROM complaints WHERE Complaint_ID = @c;
SET @after  = (SELECT COUNT(*) FROM complaint_updates WHERE Update_complaint_ID = @c);
ROLLBACK;
SELECT @before AS updates_before,
       @after  AS updates_after_delete,
       (SELECT COUNT(*) FROM complaint_updates WHERE Update_complaint_ID = @c) AS updates_after_rollback;


-- TEST 7: JOIN check - one complaint list query across 6 tables
-- Expected: 4 rows with names (not IDs) for kolej, category, status, priority
SELECT c.Complaint_ID, u.User_full_name, k.Kolej_name, cat.Category_name,
       s.Status_name, p.Priority_level, c.Complaint_title, c.Complaint_submitted_at
FROM complaints c
JOIN users u                  ON u.User_ID      = c.Complaint_user_ID
JOIN kolejs k                 ON k.Kolej_ID     = c.Complaint_kolej_ID
JOIN categories cat           ON cat.Category_ID = c.Complaint_category_ID
JOIN statuses s               ON s.Status_ID    = c.Complaint_status_ID
JOIN complaint_priorities p   ON p.Priority_ID  = c.Complaint_priority_ID
ORDER BY c.Complaint_submitted_at DESC, c.Complaint_ID DESC;


-- TEST 8: Admin dashboard statistics (for Member 4)
-- Expected: Pending 1, In Progress 1, Resolved 1, Withdrawn 1
SELECT s.Status_name, COUNT(c.Complaint_ID) AS total
FROM statuses s
LEFT JOIN complaints c ON c.Complaint_status_ID = s.Status_ID
GROUP BY s.Status_ID, s.Status_name
ORDER BY s.Status_ID;
