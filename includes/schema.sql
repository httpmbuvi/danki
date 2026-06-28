-- Enhanced Database Schema for Dankit-Pro Premium Admin Dashboard

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100),
    `role` ENUM('superadmin', 'admin', 'editor') DEFAULT 'admin',
    `2fa_secret` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `login_history` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `ip_address` VARCHAR(50),
    `login_time` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `settings` (
    `setting_key` VARCHAR(50) PRIMARY KEY,
    `setting_value` TEXT
);

CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `client_name` VARCHAR(255),
    `completion_date` DATE,
    `category` VARCHAR(100),
    `short_description` TEXT,
    `full_description` TEXT,
    `technologies` VARCHAR(255),
    `location` VARCHAR(255),
    `status` ENUM('published', 'hidden') DEFAULT 'published',
    `seo_title` VARCHAR(255),
    `seo_description` TEXT,
    `tags` VARCHAR(255),
    `featured` BOOLEAN DEFAULT 0,
    `sort_order` INT DEFAULT 0,
    `thumbnail` VARCHAR(255),
    `cover_banner` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `project_media` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `project_id` INT NOT NULL,
    `media_type` ENUM('image', 'video') DEFAULT 'image',
    `file_path` VARCHAR(255) NOT NULL,
    `sort_order` INT DEFAULT 0,
    FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `videos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `category` VARCHAR(100),
    `description` TEXT,
    `video_url` VARCHAR(255), -- local path or youtube/vimeo link
    `thumbnail_path` VARCHAR(255),
    `featured` BOOLEAN DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `tutorials` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `category` VARCHAR(100),
    `content` TEXT,
    `video_id` INT NULL,
    `pdf_path` VARCHAR(255),
    `thumbnail_path` VARCHAR(255),
    `status` ENUM('published', 'draft', 'scheduled') DEFAULT 'published',
    `publish_date` DATETIME,
    `featured` BOOLEAN DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS `testimonials` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_name` VARCHAR(255) NOT NULL,
    `company` VARCHAR(255),
    `logo_path` VARCHAR(255),
    `photo_path` VARCHAR(255),
    `rating` INT DEFAULT 5,
    `content` TEXT,
    `video_id` INT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS `media_library` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `file_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_type` VARCHAR(50),
    `file_size` INT,
    `uploaded_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS `homepage_content` (
    `section_key` VARCHAR(50) PRIMARY KEY,
    `content` TEXT
);

CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(50),
    `subject` VARCHAR(255),
    `message` TEXT NOT NULL,
    `status` ENUM('unread', 'read', 'archived') DEFAULT 'unread',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
