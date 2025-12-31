-- ================================================
-- CREATE ADMIN ACCOUNT - COPY AND PASTE IN PHPMYADMIN
-- ================================================
-- Email: admin@aquapure.com
-- Password: admin123
-- ================================================

-- Option 1: Update existing admin password
UPDATE `admin_users` SET `password` = '$2y$10$B9WJJx357/bH3IcEAEUKBuM7kJUmf3eY.Uk/FMyriwE.4mqgEN/a2' WHERE `email` = 'admin@aquapure.com';

-- Option 2: Create new admin (if Option 1 doesn't work)
INSERT INTO `admin_users` (`name`, `email`, `password`, `role`) 
VALUES ('Admin User', 'newadmin@aquapure.com', '$2y$10$B9WJJx357/bH3IcEAEUKBuM7kJUmf3eY.Uk/FMyriwE.4mqgEN/a2', 'super_admin');

-- Option 3: Delete old and create fresh admin
DELETE FROM `admin_users` WHERE `email` = 'admin@aquapure.com';
INSERT INTO `admin_users` (`name`, `email`, `password`, `role`) 
VALUES ('Admin User', 'admin@aquapure.com', '$2y$10$B9WJJx357/bH3IcEAEUKBuM7kJUmf3eY.Uk/FMyriwE.4mqgEN/a2', 'super_admin');


