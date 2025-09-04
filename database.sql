-- URL Shortener Database Structure
-- Import this file in phpMyAdmin

CREATE TABLE `urls` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `long_url` TEXT NOT NULL,
  `short_code` VARCHAR(6) NOT NULL UNIQUE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
