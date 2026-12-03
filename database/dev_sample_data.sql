-- =====================================================================
-- KolejSOS - dev_sample_data.sql   (LOCAL TESTING ONLY)
-- Test students + sample complaints so Member 3 (student pages) and
-- Member 4 (admin dashboard, statistics, filters) have data to work with.
--
-- Import AFTER schema.sql and seed.sql.
-- DO NOT import this on public hosting.
--
-- Test student logins (password for both: Student@123)
--   ali.test@kolejsos.test    (Kolej Cempaka)
--   siti.test@kolejsos.test   (Kolej Bunga Raya)
-- Matric numbers below are made up for testing.
-- =====================================================================

SET NAMES utf8mb4;

-- Look up IDs by name once, so nothing depends on numeric IDs
SET @role_student = (SELECT Role_ID FROM roles WHERE Role_name = 'Student');
SET @admin        = (SELECT User_ID FROM users WHERE User_email = 'admin@kolejsos.test');
SET @k_cempaka    = (SELECT Kolej_ID FROM kolejs WHERE Kolej_name = 'Kolej Cempaka');
SET @k_bungaraya  = (SELECT Kolej_ID FROM kolejs WHERE Kolej_name = 'Kolej Bunga Raya');
SET @c_elec       = (SELECT Category_ID FROM categories WHERE Category_name = 'Electrical');
SET @c_plumb      = (SELECT Category_ID FROM categories WHERE Category_name = 'Plumbing');
SET @c_furn       = (SELECT Category_ID FROM categories WHERE Category_name = 'Furniture');
SET @s_pending    = (SELECT Status_ID FROM statuses WHERE Status_name = 'Pending');
SET @s_progress   = (SELECT Status_ID FROM statuses WHERE Status_name = 'In Progress');
SET @s_resolved   = (SELECT Status_ID FROM statuses WHERE Status_name = 'Resolved');
SET @s_withdrawn  = (SELECT Status_ID FROM statuses WHERE Status_name = 'Withdrawn');
SET @p_low        = (SELECT Priority_ID FROM complaint_priorities WHERE Priority_level = 'Low');
SET @p_med        = (SELECT Priority_ID FROM complaint_priorities WHERE Priority_level = 'Medium');
SET @p_high       = (SELECT Priority_ID FROM complaint_priorities WHERE Priority_level = 'High');

-- ---------------------------------------------------------------------
-- Test students
-- ---------------------------------------------------------------------
INSERT INTO users (User_role_ID, User_kolej_ID, User_matric_no, User_full_name,
                   User_email, User_ph_no, User_room_no, User_pswrd_hash)
VALUES
  (@role_student, @k_cempaka,   'TEST0001', 'Ali Test',  'ali.test@kolejsos.test',
   '0120000001', 'K9A-2-05',
   '$2y$10$Ez89yjgB4F/kICl5gl4i2eWk7TtJrJgkQ/6NiheHz4DhSVuhZoTLW'),
  (@role_student, @k_bungaraya, 'TEST0002', 'Siti Test', 'siti.test@kolejsos.test',
   '0120000002', 'BR-3-12',
   '$2y$10$Ez89yjgB4F/kICl5gl4i2eWk7TtJrJgkQ/6NiheHz4DhSVuhZoTLW');

SET @ali  = (SELECT User_ID FROM users WHERE User_email = 'ali.test@kolejsos.test');
SET @siti = (SELECT User_ID FROM users WHERE User_email = 'siti.test@kolejsos.test');

-- ---------------------------------------------------------------------
-- Complaint 1: Pending (Ali can still edit / withdraw this one)
-- ---------------------------------------------------------------------
INSERT INTO complaints (Complaint_user_ID, Complaint_kolej_ID, Complaint_category_ID,
  Complaint_status_ID, Complaint_priority_ID, Complaint_title, Complaint_description,
  Complaint_location_type, Complaint_location_detail)
VALUES (@ali, @k_cempaka, @c_elec, @s_pending, @p_med,
  'Ceiling fan not working', 'The ceiling fan does not turn on at any speed setting.',
  'Room', 'Room K9A-2-05');
SET @c1 = LAST_INSERT_ID();
INSERT INTO complaint_updates (Update_complaint_ID, Update_updated_by, Update_status_ID,
  Update_priority_ID, Update_remarks)
VALUES (@c1, @ali, @s_pending, @p_med, 'Complaint submitted.');

-- ---------------------------------------------------------------------
-- Complaint 2: In Progress, admin raised priority to High
-- ---------------------------------------------------------------------
INSERT INTO complaints (Complaint_user_ID, Complaint_kolej_ID, Complaint_category_ID,
  Complaint_status_ID, Complaint_priority_ID, Complaint_title, Complaint_description,
  Complaint_location_type, Complaint_location_detail)
VALUES (@ali, @k_cempaka, @c_plumb, @s_progress, @p_high,
  'Leaking pipe in bathroom', 'Water is leaking from the pipe under the sink and the floor stays wet.',
  'Common Area', 'Block K9A, level 2 bathroom');
SET @c2 = LAST_INSERT_ID();
INSERT INTO complaint_updates (Update_complaint_ID, Update_updated_by, Update_status_ID,
  Update_priority_ID, Update_remarks)
VALUES
  (@c2, @ali,   @s_pending,  @p_med,  'Complaint submitted.'),
  (@c2, @admin, @s_progress, @p_high, 'Plumber informed. Priority raised because of slip risk.');

-- ---------------------------------------------------------------------
-- Complaint 3: Resolved
-- ---------------------------------------------------------------------
INSERT INTO complaints (Complaint_user_ID, Complaint_kolej_ID, Complaint_category_ID,
  Complaint_status_ID, Complaint_priority_ID, Complaint_title, Complaint_description,
  Complaint_location_type, Complaint_location_detail)
VALUES (@siti, @k_bungaraya, @c_furn, @s_resolved, @p_low,
  'Broken wardrobe door', 'The wardrobe door hinge is broken and the door cannot close.',
  'Room', 'Room BR-3-12');
SET @c3 = LAST_INSERT_ID();
INSERT INTO complaint_updates (Update_complaint_ID, Update_updated_by, Update_status_ID,
  Update_priority_ID, Update_remarks)
VALUES
  (@c3, @siti,  @s_pending,  @p_low, 'Complaint submitted.'),
  (@c3, @admin, @s_progress, @p_low, 'Carpenter scheduled.'),
  (@c3, @admin, @s_resolved, @p_low, 'Hinge replaced.');

-- ---------------------------------------------------------------------
-- Complaint 4: Withdrawn by the student
-- ---------------------------------------------------------------------
INSERT INTO complaints (Complaint_user_ID, Complaint_kolej_ID, Complaint_category_ID,
  Complaint_status_ID, Complaint_priority_ID, Complaint_title, Complaint_description,
  Complaint_location_type, Complaint_location_detail)
VALUES (@siti, @k_bungaraya, @c_elec, @s_withdrawn, @p_low,
  'Corridor light flickering', 'The corridor light near the stairs keeps flickering.',
  'Common Area', 'Level 3 corridor near the stairs');
SET @c4 = LAST_INSERT_ID();
INSERT INTO complaint_updates (Update_complaint_ID, Update_updated_by, Update_status_ID,
  Update_priority_ID, Update_remarks)
VALUES
  (@c4, @siti, @s_pending,   @p_low, 'Complaint submitted.'),
  (@c4, @siti, @s_withdrawn, @p_low, 'Withdrawn by student: light is working again.');
