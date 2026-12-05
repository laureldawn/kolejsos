-- =====================================================================
-- KolejSOS - seed.sql
-- Initial data the system needs before anyone can use it:
--   roles, statuses, priorities, categories, kolejs, 1 admin account.
--
-- Import AFTER schema.sql. Import only ONCE (the UNIQUE keys will
-- reject a second import with "Duplicate entry").
--
-- IDs are not written by hand. PHP should find rows by name
-- (e.g. Status_name = 'Pending'), not by number.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Roles
-- ---------------------------------------------------------------------
INSERT INTO roles (Role_name, Role_description) VALUES
  ('Student', 'Submits and tracks own maintenance complaints'),
  ('Admin',   'Manages all complaints, statuses and categories');

-- ---------------------------------------------------------------------
-- Statuses (the 4 recognised statuses in the proposal)
-- ---------------------------------------------------------------------
INSERT INTO statuses (Status_name, Status_description) VALUES
  ('Pending',     'Submitted and waiting for admin action. Student can still edit or withdraw.'),
  ('In Progress', 'Admin has acknowledged the complaint and repair is being handled.'),
  ('Resolved',    'The maintenance issue has been fixed.'),
  ('Withdrawn',   'Withdrawn by the student while it was still Pending.');

-- ---------------------------------------------------------------------
-- Priorities (Low / Medium / High only - "Urgent" was rejected)
-- ---------------------------------------------------------------------
INSERT INTO complaint_priorities (Priority_level) VALUES
  ('Low'),
  ('Medium'),
  ('High');

-- ---------------------------------------------------------------------
-- Categories (starting set; admins can add/edit/deactivate later)
-- First four match the category cards on the homepage (index.php).
-- ---------------------------------------------------------------------
INSERT INTO categories (Category_name, Category_description) VALUES
  ('Electrical', 'Lights, fans, power sockets, switches'),
  ('Plumbing',   'Leaking pipes, taps, toilets, showers, drainage'),
  ('Furniture',  'Beds, tables, chairs, wardrobes, shelves'),
  ('Facilities', 'Issues involving rooms and common areas'),
  ('Others',     'Issues that do not fit the other categories');

-- ---------------------------------------------------------------------
-- Kolejs
-- CHECK WITH GROUP: names taken from the UNIMAS campus map and the
-- PKP student housing page. Remove any kolej the system should not
-- cover (e.g. Dahlia is run privately by UNIMAS Holdings).
-- Addresses are general campus addresses, not per-kolej addresses.
-- Kolej_email left NULL - no official emails confirmed.
-- ---------------------------------------------------------------------
INSERT INTO kolejs (Kolej_name, Kolej_address) VALUES
  ('Kolej Tun Ahmad Zaidi Adruce', 'Universiti Malaysia Sarawak, 94300 Kota Samarahan, Sarawak'),
  ('Kolej Bunga Raya',             'Universiti Malaysia Sarawak, 94300 Kota Samarahan, Sarawak'),
  ('Kolej Kenanga',                'Universiti Malaysia Sarawak, 94300 Kota Samarahan, Sarawak'),
  ('Kolej Allamanda',               'Universiti Malaysia Sarawak, 94300 Kota Samarahan, Sarawak'),
  ('Kolej Sakura',                 'Universiti Malaysia Sarawak, 94300 Kota Samarahan, Sarawak'),
  ('Kolej Cempaka',                'Universiti Malaysia Sarawak, 94300 Kota Samarahan, Sarawak'),
  ('Kolej Dahlia',                 'Universiti Malaysia Sarawak, 94300 Kota Samarahan, Sarawak'),
  ('Kolej Seroja',                 'Universiti Malaysia Sarawak, 94300 Kota Samarahan, Sarawak'),
  ('Kolej Rafflesia',              'Kota Samarahan, Sarawak (off campus)'),
  ('Kolej Kasturi',                'UNIMAS City Campus, Kuching, Sarawak');

-- ---------------------------------------------------------------------
-- First admin account
-- Students register themselves, but admins cannot, so at least one
-- admin must be inserted here.
--
--   Email    : admin@kolejsos.test
--   Password : Admin@KolejSOS1
--
-- !! BEFORE IMPORTING ON PUBLIC HOSTING, replace the hash with a new
-- !! one for a different password. Generate it with:
-- !!   C:\xampp\php\php.exe -r "echo password_hash('NewPassword', PASSWORD_DEFAULT);"
-- ---------------------------------------------------------------------
INSERT INTO users (User_role_ID, User_kolej_ID, User_matric_no,
                   User_full_name, User_email, User_ph_no, User_room_no,
                   User_pswrd_hash)
VALUES (
  (SELECT Role_ID FROM roles WHERE Role_name = 'Admin'),
  NULL, NULL,
  'KolejSOS Administrator', 'admin@kolejsos.test', NULL, NULL,
  '$2y$10$JGrznsDjtLMYhA.qC9q7eOdsD/9XfHXltYCRpcyFK0vEdKZIxsLWC'
);
