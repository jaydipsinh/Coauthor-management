-- MySQL Dump for Co-Author Article Management System
-- Run this in your MySQL terminal or phpMyAdmin
-- Example: mysql -u root -p articles_db < articles_db.sql

CREATE DATABASE IF NOT EXISTS `articles_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `articles_db`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample users
INSERT INTO `users` (`email`) VALUES
('zolly@example.com'),
('john@example.com');

-- --------------------------------------------------------
-- Table structure for table `articles`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `articles`;
CREATE TABLE `articles` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `author_id` INT DEFAULT NULL,
  `lock_user_id` INT DEFAULT NULL,
  `lock_expires_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `article_coauthors`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `article_coauthors`;
CREATE TABLE `article_coauthors` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `article_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`article_id`) REFERENCES `articles`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Insert Example Article (Optional)
-- --------------------------------------------------------
INSERT INTO `articles` (`title`, `content`, `author_id`)
VALUES ('Sample Article', 'This is an example article created by Zolly.', 1);

INSERT INTO `article_coauthors` (`article_id`, `user_id`)
VALUES (1, 2);
