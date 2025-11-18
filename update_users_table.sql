-- Add missing columns to users table
ALTER TABLE `users` 
ADD COLUMN `genotype` varchar(10) DEFAULT NULL AFTER `address`,
ADD COLUMN `blood_group` varchar(5) DEFAULT NULL AFTER `genotype`,
ADD COLUMN `gender` enum('Male','Female','Other') DEFAULT NULL AFTER `blood_group`,
ADD COLUMN `state` varchar(50) DEFAULT NULL AFTER `gender`,
ADD COLUMN `country` varchar(50) DEFAULT NULL AFTER `state`;
