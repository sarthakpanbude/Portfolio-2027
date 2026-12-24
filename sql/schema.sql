-- =========================================================
-- Portfolio 2027 - MySQL Schema (Ready for Dynamic Management)
-- Import this file into phpMyAdmin when enabling USE_DATABASE
-- =========================================================

CREATE DATABASE IF NOT EXISTS `portfolio_2027`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `portfolio_2027`;

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(160) NOT NULL UNIQUE,
  `title` VARCHAR(160) NOT NULL,
  `category` ENUM('Data Analytics', 'AI & Automation', 'Web Development') NOT NULL DEFAULT 'Web Development',
  `short_description` VARCHAR(280) NOT NULL,
  `description` TEXT NOT NULL,
  `highlights_json` JSON NULL,
  `technologies_json` JSON NULL,
  `image` VARCHAR(255) DEFAULT '',
  `github_url` VARCHAR(255) DEFAULT '',
  `live_url` VARCHAR(255) DEFAULT '',
  `featured` TINYINT(1) DEFAULT 1,
  `status` VARCHAR(60) DEFAULT 'Completed',
  `accent` VARCHAR(30) DEFAULT 'blue',
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `experience` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `role` VARCHAR(160) NOT NULL,
  `company` VARCHAR(160) NOT NULL,
  `period` VARCHAR(80) NOT NULL,
  `type` VARCHAR(60) DEFAULT 'Internship',
  `highlights_json` JSON NULL,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `certifications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `issuer` VARCHAR(160) NOT NULL,
  `year` VARCHAR(40) DEFAULT '',
  `category` VARCHAR(80) DEFAULT '',
  `image` VARCHAR(255) DEFAULT '',
  `verify_url` VARCHAR(255) DEFAULT '',
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `skills` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category` VARCHAR(100) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `subject` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `ip_hash` VARCHAR(64) DEFAULT '',
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Initial Projects
INSERT IGNORE INTO `projects` (`slug`, `title`, `category`, `short_description`, `description`, `highlights_json`, `technologies_json`, `image`, `github_url`, `live_url`, `featured`, `status`, `accent`, `sort_order`) VALUES
('ecommerce-sales-dashboard', 'E-Commerce Sales Dashboard', 'Data Analytics',
 'Interactive Power BI dashboard analyzing sales, profit margins, and customer performance using DAX and MySQL.',
 'Developed an interactive dashboard in Power BI using DAX to analyze sales, profit, and customer performance. Used DAX calculations to analyze total sales, profit margins, and performance rankings for actionable insights.',
 '["Used DAX calculations to track total sales, profit margins, and performance rankings.", "Interactive visual views for sales, profit, and customer performance analysis.", "Backed by structured MySQL data modeling."]',
 '["MySQL", "Power BI", "DAX"]', '', 'https://github.com/sarthakpanbude', '', 1, 'Completed', 'blue', 1),
('election-result-power-bi-dashboard', 'Election Result Power BI Dashboard', 'Data Analytics',
 '2024 election results visualized with donut, line, area, and filled-map charts plus dynamic slicers.',
 'Visualized 2024 election results using donut, line, area and filled-map charts. Added slicers to explore results by leading party, margin and constituency.',
 '["Multi-chart storytelling with donut, line, area, and filled-map visuals.", "Interactive slicers to filter by leading party, margin, and constituency.", "Clean, decision-ready layout for exploring regional insights."]',
 '["Power BI", "Data Visualization", "Data Cleaning"]', '', 'https://github.com/sarthakpanbude', '', 1, 'Completed', 'purple', 2),
('vendor-shop-dashboard', 'Vendor Shop Dashboard', 'Data Analytics',
 'Analytics dashboard concept for tracking vendor performance, sales trends, and inventory metrics.',
 'A structured dashboard project focused on vendor and shop analytics. Detailed project notes, screenshots, GitHub repository, and live demo link can be updated directly.',
 '["Designed for monitoring vendor sales and operational metrics.", "Editable entry ready for custom screenshots and live links."]',
 '["Power BI", "Excel", "Data Cleaning"]', '', 'https://github.com/sarthakpanbude', '', 1, 'Editable Entry', 'cyan', 3),
('zepto-dashboard', 'Zepto Dashboard', 'Data Analytics',
 'Quick-commerce style analytics dashboard built to explore orders, categories, and product insights.',
 'A quick-commerce data analytics dashboard project designed to explore sales and product trends.',
 '["Category-focused KPI layout inspired by quick-commerce analytics.", "Editable entry ready for custom screenshots and live links."]',
 '["Power BI", "DAX", "SQL"]', '', 'https://github.com/sarthakpanbude', '', 1, 'Editable Entry', 'violet', 4),
('training-management-system', 'Training Management System', 'Web Development',
 'Web application for organizing training workflows, records, and structured management tasks.',
 'A web development project focused on managing training workflows and structured records.',
 '["Structured web architecture with PHP and MySQL readiness.", "Editable entry ready for custom screenshots and live links."]',
 '["PHP", "MySQL", "HTML", "CSS", "JavaScript"]', '', 'https://github.com/sarthakpanbude', '', 1, 'Editable Entry', 'blue', 5),
('technoquiz', 'TechnoQuiz', 'Web Development',
 'Interactive quiz platform designed for engaging technical assessments and practice.',
 'An interactive web-based quiz project built to deliver engaging technical questions and instant feedback.',
 '["Focused on clean user interaction and responsive quiz layouts.", "Editable entry ready for custom screenshots and live links."]',
 '["HTML", "CSS", "JavaScript", "PHP"]', '', 'https://github.com/sarthakpanbude', '', 1, 'Editable Entry', 'purple', 6);
