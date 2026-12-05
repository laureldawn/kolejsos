-- =====================================================================
-- KolejSOS - dev_reset.sql   (LOCAL XAMPP ONLY)
-- Deletes ALL 9 tables and ALL their data so you can re-import
-- schema.sql + seed.sql from a clean start.
--
-- !! NEVER run this on the public hosting database. !!
-- (Part A Section 3.4.1: reset logic is kept in a separate local script.)
--
-- Run it inside the kolejsos database (phpMyAdmin > kolejsos > Import).
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS complaint_images;
DROP TABLE IF EXISTS complaint_updates;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS complaint_priorities;
DROP TABLE IF EXISTS statuses;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS kolejs;
DROP TABLE IF EXISTS roles;

SET FOREIGN_KEY_CHECKS = 1;
