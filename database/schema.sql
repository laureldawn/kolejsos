-- =====================================================================
-- KolejSOS - schema.sql
-- KMK3393 Web Programming, Part B
-- Member 1 (Database Developer)
--
-- Creates the 9 tables from the approved Part A Final Relational
-- Database Blueprint (Section 4.1 - 4.5).
--
-- Target: MySQL 5.7+/8.0 or MariaDB 10.4+ (XAMPP), InnoDB, utf8mb4
--
-- HOW TO IMPORT (XAMPP):
--   1. phpMyAdmin > New > database name: kolejsos
--      Collation: utf8mb4_unicode_ci > Create
--   2. Click the kolejsos database > Import > choose schema.sql > Import
--   3. Then import seed.sql the same way
--
-- This file has NO "CREATE DATABASE", "USE" or "DROP TABLE" lines on
-- purpose (Part A Section 3.4.5). Shared hosting gives you its own
-- database name, so this same file can be imported there too.
-- To rebuild locally, run dev_reset.sql first (local XAMPP only).
--
-- Table order matters: lookup tables first, then tables that point
-- to them with foreign keys.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. roles : Student / Admin (role-based access control)
-- ---------------------------------------------------------------------
CREATE TABLE roles (
  Role_ID           TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  Role_name         VARCHAR(100)     NOT NULL,
  Role_description  VARCHAR(100)     NULL,
  PRIMARY KEY (Role_ID),
  UNIQUE KEY uq_roles_name (Role_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. kolejs : residential colleges
--    Kolej_is_active lets admins hide a kolej without deleting it
--    (deleting is blocked by RESTRICT once users/complaints use it).
-- ---------------------------------------------------------------------
CREATE TABLE kolejs (
  Kolej_ID           SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  Kolej_name         VARCHAR(100)      NOT NULL,
  Kolej_address      VARCHAR(255)      NOT NULL,
  Kolej_email        VARCHAR(100)      NULL,
  Kolej_is_active    TINYINT(1)        NOT NULL DEFAULT 1,
  Kolej_description  TEXT              NULL,
  PRIMARY KEY (Kolej_ID),
  UNIQUE KEY uq_kolejs_name (Kolej_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. categories : complaint categories (Electrical, Plumbing, ...)
--    Admins "delete" a category by setting Category_is_active = 0,
--    because RESTRICT blocks deleting a category that is in use.
-- ---------------------------------------------------------------------
CREATE TABLE categories (
  Category_ID           SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  Category_name         VARCHAR(100)      NOT NULL,
  Category_is_active    TINYINT(1)        NOT NULL DEFAULT 1,
  Category_description  VARCHAR(100)      NULL,
  PRIMARY KEY (Category_ID),
  UNIQUE KEY uq_categories_name (Category_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. statuses : Pending / In Progress / Resolved / Withdrawn
--    PHP should look up a status by Status_name, not a hard-coded ID
--    (team decision, Part A Section 3.4.1). See get_status_id() in
--    config/database.php.
-- ---------------------------------------------------------------------
CREATE TABLE statuses (
  Status_ID           TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  Status_name         VARCHAR(30)      NOT NULL,
  Status_description  VARCHAR(255)     NULL,
  PRIMARY KEY (Status_ID),
  UNIQUE KEY uq_statuses_name (Status_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. complaint_priorities : Low / Medium / High
-- ---------------------------------------------------------------------
CREATE TABLE complaint_priorities (
  Priority_ID     TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  Priority_level  VARCHAR(30)      NOT NULL,
  PRIMARY KEY (Priority_ID),
  UNIQUE KEY uq_priorities_level (Priority_level)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. users : students and admins in one table
--    User_kolej_ID and User_matric_no are NULL for admins.
--    "Students must have a kolej and matric no" is enforced in PHP
--    (registration), not by the database (Part A Section 3.4.2).
--    UNIQUE on a NULL column allows many NULLs, so several admins
--    without matric numbers is fine.
-- ---------------------------------------------------------------------
CREATE TABLE users (
  User_ID          INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  User_role_ID     TINYINT UNSIGNED  NOT NULL,
  User_kolej_ID    SMALLINT UNSIGNED NULL,
  User_matric_no   VARCHAR(20)       NULL,
  User_full_name   VARCHAR(100)      NOT NULL,
  User_email       VARCHAR(100)      NOT NULL,
  User_ph_no       VARCHAR(15)       NULL,
  User_room_no     VARCHAR(30)       NULL,
  User_pswrd_hash  VARCHAR(255)      NOT NULL,   -- output of password_hash()
  User_is_active   TINYINT(1)        NOT NULL DEFAULT 1,
  User_created_at  DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
  User_updated_at  DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP
                                     ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (User_ID),
  UNIQUE KEY uq_users_email  (User_email),
  UNIQUE KEY uq_users_matric (User_matric_no),
  KEY idx_users_role  (User_role_ID),
  KEY idx_users_kolej (User_kolej_ID),
  CONSTRAINT fk_users_role  FOREIGN KEY (User_role_ID)
    REFERENCES roles (Role_ID)   ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_users_kolej FOREIGN KEY (User_kolej_ID)
    REFERENCES kolejs (Kolej_ID) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. complaints : one row per maintenance complaint
--    Complaint_status_ID / Complaint_priority_ID = CURRENT values.
--    Full history lives in complaint_updates.
--    Withdraw = change status to "Withdrawn" (soft delete), not DELETE.
-- ---------------------------------------------------------------------
CREATE TABLE complaints (
  Complaint_ID               INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  Complaint_user_ID          INT UNSIGNED      NOT NULL,
  Complaint_kolej_ID         SMALLINT UNSIGNED NOT NULL,
  Complaint_category_ID      SMALLINT UNSIGNED NOT NULL,
  Complaint_status_ID        TINYINT UNSIGNED  NOT NULL,
  Complaint_priority_ID      TINYINT UNSIGNED  NOT NULL,
  Complaint_title            VARCHAR(100)      NOT NULL,
  Complaint_description      TEXT              NOT NULL,
  Complaint_location_type    ENUM('Room','Common Area') NOT NULL,
  Complaint_location_detail  VARCHAR(255)      NOT NULL,
  Complaint_submitted_at     DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
  Complaint_updated_at       DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP
                                               ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (Complaint_ID),
  KEY idx_complaints_user      (Complaint_user_ID),
  KEY idx_complaints_kolej     (Complaint_kolej_ID),
  KEY idx_complaints_category  (Complaint_category_ID),
  KEY idx_complaints_status    (Complaint_status_ID),
  KEY idx_complaints_priority  (Complaint_priority_ID),
  KEY idx_complaints_submitted (Complaint_submitted_at),
  CONSTRAINT fk_complaints_user     FOREIGN KEY (Complaint_user_ID)
    REFERENCES users (User_ID)                    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_complaints_kolej    FOREIGN KEY (Complaint_kolej_ID)
    REFERENCES kolejs (Kolej_ID)                  ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_complaints_category FOREIGN KEY (Complaint_category_ID)
    REFERENCES categories (Category_ID)           ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_complaints_status   FOREIGN KEY (Complaint_status_ID)
    REFERENCES statuses (Status_ID)               ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_complaints_priority FOREIGN KEY (Complaint_priority_ID)
    REFERENCES complaint_priorities (Priority_ID) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. complaint_updates : history of every status/priority change
--    One row is inserted when the complaint is first submitted,
--    and one row every time a student withdraws or an admin updates.
--    Update_updated_by = the USER (student or admin) who made it.
--    CASCADE: if a complaint is permanently deleted, its history goes too.
-- ---------------------------------------------------------------------
CREATE TABLE complaint_updates (
  Update_ID            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  Update_complaint_ID  INT UNSIGNED     NOT NULL,
  Update_updated_by    INT UNSIGNED     NOT NULL,
  Update_status_ID     TINYINT UNSIGNED NOT NULL,
  Update_priority_ID   TINYINT UNSIGNED NOT NULL,
  Update_remarks       TEXT             NULL,
  Update_created_at    DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (Update_ID),
  KEY idx_updates_complaint (Update_complaint_ID),
  KEY idx_updates_user      (Update_updated_by),
  KEY idx_updates_status    (Update_status_ID),
  KEY idx_updates_priority  (Update_priority_ID),
  CONSTRAINT fk_updates_complaint FOREIGN KEY (Update_complaint_ID)
    REFERENCES complaints (Complaint_ID)          ON DELETE CASCADE  ON UPDATE CASCADE,
  CONSTRAINT fk_updates_user      FOREIGN KEY (Update_updated_by)
    REFERENCES users (User_ID)                    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_updates_status    FOREIGN KEY (Update_status_ID)
    REFERENCES statuses (Status_ID)               ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_updates_priority  FOREIGN KEY (Update_priority_ID)
    REFERENCES complaint_priorities (Priority_ID) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9. complaint_images : optional evidence photos
--    Image_file_name should be a generated unique name
--    (e.g. bin2hex(random_bytes(16)) . '.jpg'), not the student's
--    original file name.
--    NOTE: CASCADE removes the ROWS only. The PHP code must also
--    unlink() the files on disk (Part A Section 3.4.4).
-- ---------------------------------------------------------------------
CREATE TABLE complaint_images (
  Image_ID            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  Image_complaint_ID  INT UNSIGNED NOT NULL,
  Image_file_name     VARCHAR(100) NOT NULL,
  Image_file_path     VARCHAR(255) NOT NULL,
  Image_mime_type     VARCHAR(50)  NOT NULL,
  Image_file_size     INT UNSIGNED NOT NULL,     -- bytes
  Image_uploaded_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (Image_ID),
  UNIQUE KEY uq_images_file_name (Image_file_name),
  KEY idx_images_complaint (Image_complaint_ID),
  CONSTRAINT fk_images_complaint FOREIGN KEY (Image_complaint_ID)
    REFERENCES complaints (Complaint_ID) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
