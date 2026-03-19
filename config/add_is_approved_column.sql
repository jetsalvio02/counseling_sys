-- Add is_approved column to users table
-- Run this SQL to update existing database

ALTER TABLE `users` ADD COLUMN `is_approved` TINYINT(1) NOT NULL DEFAULT 0 AFTER `role`;

-- Update existing admin users to be approved (optional)
UPDATE `users` SET `is_approved` = 1 WHERE `role` = 'admin';

