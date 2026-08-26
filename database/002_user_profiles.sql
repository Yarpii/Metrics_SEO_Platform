-- ============================================
-- DIGITAL AGENCY DATABASE SCHEMA V2.0
-- Full-Service: SEO, Websites, Custom Development
-- ============================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================
-- 1. CORE: Users & Authentication
-- ============================================

-- Roles
CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `slug` VARCHAR(50) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role_id` INT UNSIGNED DEFAULT NULL,
  `status` ENUM('active','inactive','banned','pending') DEFAULT 'pending',
  `email_verified` TINYINT(1) DEFAULT 0,
  `email_verified_at` DATETIME DEFAULT NULL,
  `failed_login_attempts` TINYINT UNSIGNED DEFAULT 0,
  `locked_until` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`email`),
  KEY `idx_status` (`status`),
  KEY `idx_role` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User Profiles
CREATE TABLE `user_profiles` (
  `user_id` INT UNSIGNED NOT NULL,
  `first_name` VARCHAR(100) DEFAULT NULL,
  `last_name` VARCHAR(100) DEFAULT NULL,
  `display_name` VARCHAR(150) DEFAULT NULL,
  `avatar_url` VARCHAR(500) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `company` VARCHAR(150) DEFAULT NULL,
  `company_vat` VARCHAR(50) DEFAULT NULL,
  `website` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `postal_code` VARCHAR(20) DEFAULT NULL,
  `country` VARCHAR(100) DEFAULT 'Netherlands',
  `timezone` VARCHAR(64) DEFAULT 'Europe/Amsterdam',
  `language` VARCHAR(10) DEFAULT 'nl',
  `last_login_at` DATETIME DEFAULT NULL,
  `last_login_ip` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  KEY `idx_company` (`company`),
  CONSTRAINT `fk_user_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password Resets
CREATE TABLE `password_resets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used` TINYINT(1) DEFAULT 0,
  `used_at` DATETIME DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`token`),
  KEY `idx_user` (`user_id`),
  CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Email Verifications
CREATE TABLE `email_verifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `verified` TINYINT(1) DEFAULT 0,
  `verified_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`token`),
  KEY `idx_user` (`user_id`),
  CONSTRAINT `fk_email_verifications_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sessions
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. PERMISSIONS & AUTHORIZATION
-- ============================================

-- Permissions
CREATE TABLE `permissions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `category` VARCHAR(50) DEFAULT 'general',
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_slug` (`slug`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Role Permissions
CREATE TABLE `role_permissions` (
  `role_id` INT UNSIGNED NOT NULL,
  `permission_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`role_id`, `permission_id`),
  KEY `idx_permission` (`permission_id`),
  CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_role_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User Permissions (overrides)
CREATE TABLE `user_permissions` (
  `user_id` INT UNSIGNED NOT NULL,
  `permission_id` INT UNSIGNED NOT NULL,
  `granted` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`, `permission_id`),
  KEY `idx_permission` (`permission_id`),
  CONSTRAINT `fk_user_permissions_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_user_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. PRODUCTS & PRICING
-- ============================================

-- Service Categories
CREATE TABLE `service_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `icon` VARCHAR(50),
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Plans/Services
CREATE TABLE `plans` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(50) NOT NULL,
  `tagline` VARCHAR(255),
  `description` TEXT DEFAULT NULL,
  `price_monthly` DECIMAL(10,2) DEFAULT NULL,
  `price_yearly` DECIMAL(10,2) DEFAULT NULL,
  `price_onetime` DECIMAL(10,2) DEFAULT NULL,
  `setup_fee` DECIMAL(10,2) DEFAULT 0.00,
  `currency` CHAR(3) DEFAULT 'EUR',
  `billing_cycle` ENUM('one-time','monthly','yearly','custom') DEFAULT 'monthly',
  `features_json` JSON DEFAULT NULL,
  `limits_json` JSON DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `is_featured` TINYINT(1) DEFAULT 0,
  `display_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_slug` (`slug`),
  KEY `idx_category` (`category_id`),
  KEY `idx_active_featured` (`is_active`, `is_featured`),
  CONSTRAINT `fk_plans_category` FOREIGN KEY (`category_id`) REFERENCES `service_categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. QUOTES & PROPOSALS
-- ============================================

-- Quotes
CREATE TABLE `quotes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED,
  `quote_number` VARCHAR(50) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `project_type` ENUM('seo','website','custom_framework','maintenance','consultation','mixed') NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
  `discount_percentage` DECIMAL(5,2) DEFAULT 0.00,
  `tax_amount` DECIMAL(10,2) NOT NULL,
  `tax_percentage` DECIMAL(5,2) DEFAULT 21.00,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `currency` CHAR(3) DEFAULT 'EUR',
  `status` ENUM('draft','sent','viewed','accepted','rejected','expired') DEFAULT 'draft',
  `valid_until` DATE,
  `notes` TEXT,
  `terms_conditions` TEXT,
  `accepted_at` DATETIME,
  `rejected_at` DATETIME,
  `rejection_reason` TEXT,
  `created_by` INT UNSIGNED,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_quote_number` (`quote_number`),
  KEY `idx_user_status` (`user_id`, `status`),
  KEY `idx_type` (`project_type`),
  CONSTRAINT `fk_quotes_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quote Items
CREATE TABLE `quote_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `quote_id` INT UNSIGNED NOT NULL,
  `plan_id` INT UNSIGNED,
  `item_type` ENUM('service','product','hourly','fixed','recurring') NOT NULL,
  `description` VARCHAR(500) NOT NULL,
  `quantity` DECIMAL(8,2) DEFAULT 1.00,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `discount_percentage` DECIMAL(5,2) DEFAULT 0.00,
  `tax_percentage` DECIMAL(5,2) DEFAULT 21.00,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `metadata` JSON,
  `display_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quote` (`quote_id`),
  KEY `idx_plan` (`plan_id`),
  CONSTRAINT `fk_quote_items_quote` FOREIGN KEY (`quote_id`) REFERENCES `quotes`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_quote_items_plan` FOREIGN KEY (`plan_id`) REFERENCES `plans`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. PROJECTS
-- ============================================

-- Projects
CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `quote_id` INT UNSIGNED,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(160) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `project_type` ENUM('seo','website','custom_framework','maintenance','mixed') NOT NULL,
  `status` ENUM('pending','active','paused','completed','archived','cancelled') DEFAULT 'pending',
  `priority` ENUM('low','medium','high','urgent') DEFAULT 'medium',
  `budget` DECIMAL(10,2),
  `spent` DECIMAL(10,2) DEFAULT 0.00,
  `progress_percentage` DECIMAL(5,2) DEFAULT 0.00,
  `started_at` DATETIME DEFAULT NULL,
  `deadline` DATE DEFAULT NULL,
  `completed_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_quote` (`quote_id`),
  KEY `idx_status` (`status`),
  KEY `idx_type` (`project_type`),
  FULLTEXT KEY `ft_name_description` (`name`, `description`),
  CONSTRAINT `fk_projects_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_projects_quote` FOREIGN KEY (`quote_id`) REFERENCES `quotes`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Project Details
CREATE TABLE `project_details` (
  `project_id` INT UNSIGNED NOT NULL,
  `domain` VARCHAR(255),
  `staging_url` VARCHAR(500),
  `production_url` VARCHAR(500),
  `repository_url` VARCHAR(500),
  `hosting_provider` VARCHAR(100),
  `cms_platform` VARCHAR(50),
  `tech_stack` JSON,
  `requirements` TEXT,
  `deliverables` JSON,
  `ftp_host` VARCHAR(255),
  `ftp_username` VARCHAR(255),
  `ftp_password` TEXT, -- encrypted
  `database_host` VARCHAR(255),
  `database_name` VARCHAR(255),
  `database_username` VARCHAR(255),
  `database_password` TEXT, -- encrypted
  `api_keys` JSON, -- encrypted
  `google_analytics_id` VARCHAR(50),
  `google_tag_manager_id` VARCHAR(50),
  `search_console_verified` TINYINT(1) DEFAULT 0,
  `ssl_installed` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`project_id`),
  KEY `idx_domain` (`domain`),
  CONSTRAINT `fk_project_details_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Project Team (multiple users per project)
CREATE TABLE `project_team` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `role` ENUM('owner','manager','developer','designer','seo_specialist','client') DEFAULT 'developer',
  `can_edit` TINYINT(1) DEFAULT 1,
  `can_delete` TINYINT(1) DEFAULT 0,
  `hourly_rate` DECIMAL(8,2),
  `joined_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_project_user` (`project_id`, `user_id`),
  KEY `idx_user` (`user_id`),
  CONSTRAINT `fk_project_team_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_project_team_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Milestones
CREATE TABLE `milestones` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `amount` DECIMAL(10,2),
  `due_date` DATE,
  `status` ENUM('pending','in_progress','review','completed','approved') DEFAULT 'pending',
  `display_order` INT DEFAULT 0,
  `completed_at` DATETIME,
  `approved_at` DATETIME,
  `approved_by` INT UNSIGNED,
  `deliverables` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_status` (`project_id`, `status`),
  CONSTRAINT `fk_milestones_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_milestones_approver` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. TASKS & TIME TRACKING
-- ============================================

-- Tasks
CREATE TABLE `tasks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `milestone_id` INT UNSIGNED,
  `assigned_to` INT UNSIGNED,
  `created_by` INT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `priority` ENUM('low','medium','high','urgent') DEFAULT 'medium',
  `status` ENUM('todo','in_progress','review','completed','blocked','cancelled') DEFAULT 'todo',
  `estimated_hours` DECIMAL(5,2),
  `actual_hours` DECIMAL(5,2) DEFAULT 0.00,
  `due_date` DATE,
  `completed_at` DATETIME,
  `blocked_reason` TEXT,
  `dependencies` JSON,
  `tags` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_status` (`project_id`, `status`),
  KEY `idx_assigned` (`assigned_to`),
  KEY `idx_milestone` (`milestone_id`),
  FULLTEXT KEY `ft_title_description` (`title`, `description`),
  CONSTRAINT `fk_tasks_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tasks_milestone` FOREIGN KEY (`milestone_id`) REFERENCES `milestones`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_tasks_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_tasks_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Time Entries
CREATE TABLE `time_entries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `project_id` INT UNSIGNED,
  `task_id` INT UNSIGNED,
  `description` VARCHAR(500) NOT NULL,
  `hours` DECIMAL(5,2) NOT NULL,
  `hourly_rate` DECIMAL(8,2),
  `amount` DECIMAL(10,2),
  `is_billable` TINYINT(1) DEFAULT 1,
  `is_invoiced` TINYINT(1) DEFAULT 0,
  `invoice_id` INT UNSIGNED,
  `entry_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_project` (`user_id`, `project_id`),
  KEY `idx_task` (`task_id`),
  KEY `idx_billable` (`is_billable`, `is_invoiced`),
  KEY `idx_entry_date` (`entry_date`),
  CONSTRAINT `fk_time_entries_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_time_entries_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_time_entries_task` FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. COMMUNICATION & COLLABORATION
-- ============================================

-- Messages
CREATE TABLE `messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED,
  `sender_id` INT UNSIGNED NOT NULL,
  `recipient_id` INT UNSIGNED NOT NULL,
  `parent_id` BIGINT UNSIGNED,
  `subject` VARCHAR(255),
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `read_at` DATETIME,
  `attachments` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project` (`project_id`),
  KEY `idx_sender` (`sender_id`),
  KEY `idx_recipient_unread` (`recipient_id`, `is_read`),
  KEY `idx_parent` (`parent_id`),
  CONSTRAINT `fk_messages_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_messages_recipient` FOREIGN KEY (`recipient_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Client Approvals
CREATE TABLE `approvals` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `milestone_id` INT UNSIGNED,
  `requested_by` INT UNSIGNED NOT NULL,
  `approved_by` INT UNSIGNED,
  `approval_type` ENUM('design','content','functionality','milestone','final','other') NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `preview_url` VARCHAR(500),
  `status` ENUM('pending','approved','rejected','changes_requested') DEFAULT 'pending',
  `feedback` TEXT,
  `approved_at` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_status` (`project_id`, `status`),
  KEY `idx_milestone` (`milestone_id`),
  CONSTRAINT `fk_approvals_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_approvals_milestone` FOREIGN KEY (`milestone_id`) REFERENCES `milestones`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_approvals_requester` FOREIGN KEY (`requested_by`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_approvals_approver` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Notifications
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `type` VARCHAR(50) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT,
  `action_url` VARCHAR(500),
  `icon` VARCHAR(50),
  `is_read` TINYINT(1) DEFAULT 0,
  `read_at` DATETIME,
  `metadata` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_unread` (`user_id`, `is_read`),
  KEY `idx_type` (`type`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comments (for tasks, projects, etc)
CREATE TABLE `comments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `commentable_type` VARCHAR(50) NOT NULL,
  `commentable_id` INT UNSIGNED NOT NULL,
  `parent_id` BIGINT UNSIGNED,
  `comment` TEXT NOT NULL,
  `attachments` JSON,
  `is_internal` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_commentable` (`commentable_type`, `commentable_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_parent` (`parent_id`),
  CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. FILES & ASSETS
-- ============================================

-- Files
CREATE TABLE `files` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `project_id` INT UNSIGNED,
  `file_name` VARCHAR(255) NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `file_type` VARCHAR(50),
  `file_size` BIGINT UNSIGNED,
  `mime_type` VARCHAR(100),
  `category` ENUM('design','document','image','video','code','archive','other') DEFAULT 'other',
  `is_public` TINYINT(1) DEFAULT 0,
  `version` INT DEFAULT 1,
  `parent_file_id` BIGINT UNSIGNED,
  `downloads` INT DEFAULT 0,
  `metadata` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project` (`project_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_category` (`category`),
  KEY `idx_parent` (`parent_file_id`),
  CONSTRAINT `fk_files_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_files_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. SEO TRACKING & ANALYTICS
-- ============================================

-- SEO Rankings
CREATE TABLE `seo_rankings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `keyword` VARCHAR(255) NOT NULL,
  `position` INT UNSIGNED,
  `previous_position` INT UNSIGNED,
  `search_volume` INT UNSIGNED,
  `url` VARCHAR(500),
  `search_engine` VARCHAR(20) DEFAULT 'google',
  `location` VARCHAR(100) DEFAULT 'nl',
  `device` ENUM('desktop','mobile','tablet') DEFAULT 'desktop',
  `recorded_at` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_keyword` (`project_id`, `keyword`),
  KEY `idx_recorded_at` (`recorded_at`),
  CONSTRAINT `fk_seo_rankings_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Website Metrics
CREATE TABLE `website_metrics` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `metric_type` ENUM('organic_traffic','bounce_rate','page_speed','core_web_vitals','conversions','sessions','users') NOT NULL,
  `metric_value` DECIMAL(10,2) NOT NULL,
  `metric_unit` VARCHAR(20),
  `url` VARCHAR(500),
  `source` VARCHAR(50),
  `metadata` JSON,
  `recorded_at` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_metric` (`project_id`, `metric_type`),
  KEY `idx_recorded_at` (`recorded_at`),
  CONSTRAINT `fk_website_metrics_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Backlinks
CREATE TABLE `backlinks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `source_url` VARCHAR(500) NOT NULL,
  `source_domain` VARCHAR(255) NOT NULL,
  `target_url` VARCHAR(500) NOT NULL,
  `anchor_text` VARCHAR(255),
  `link_type` ENUM('dofollow','nofollow','ugc','sponsored') DEFAULT 'dofollow',
  `domain_authority` INT UNSIGNED,
  `page_authority` INT UNSIGNED,
  `status` ENUM('active','lost','pending','toxic') DEFAULT 'active',
  `first_seen` DATE,
  `last_seen` DATE,
  `lost_at` DATE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_status` (`project_id`, `status`),
  KEY `idx_domain` (`source_domain`),
  CONSTRAINT `fk_backlinks_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Content Items
CREATE TABLE `content_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255),
  `url` VARCHAR(500),
  `content_type` ENUM('blog','page','product','category','landing_page','other') DEFAULT 'page',
  `word_count` INT UNSIGNED,
  `target_keywords` JSON,
  `meta_title` VARCHAR(255),
  `meta_description` VARCHAR(500),
  `h1_tag` VARCHAR(255),
  `canonical_url` VARCHAR(500),
  `status` ENUM('draft','review','published','optimized','archived') DEFAULT 'draft',
  `seo_score` DECIMAL(3,1),
  `readability_score` DECIMAL(3,1),
  `published_at` DATETIME,
  `last_optimized_at` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_status` (`project_id`, `status`),
  KEY `idx_published_at` (`published_at`),
  FULLTEXT KEY `ft_title_meta` (`title`, `meta_title`, `meta_description`),
  CONSTRAINT `fk_content_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- SEO Issues
CREATE TABLE `seo_issues` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `issue_type` ENUM('error','warning','notice') DEFAULT 'warning',
  `category` VARCHAR(50) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `url` VARCHAR(500),
  `priority` ENUM('low','medium','high','critical') DEFAULT 'medium',
  `status` ENUM('open','in_progress','resolved','ignored') DEFAULT 'open',
  `resolved_at` DATETIME,
  `resolved_by` INT UNSIGNED,
  `auto_detected` TINYINT(1) DEFAULT 1,
  `metadata` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_status` (`project_id`, `status`),
  KEY `idx_priority` (`priority`),
  CONSTRAINT `fk_seo_issues_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_seo_issues_resolver` FOREIGN KEY (`resolved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- SEO Audits
CREATE TABLE `seo_audits` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `audit_type` ENUM('technical','on_page','off_page','content','full') NOT NULL,
  `overall_score` DECIMAL(3,1),
  `technical_score` DECIMAL(3,1),
  `content_score` DECIMAL(3,1),
  `backlink_score` DECIMAL(3,1),
  `issues_found` INT DEFAULT 0,
  `issues_critical` INT DEFAULT 0,
  `issues_high` INT DEFAULT 0,
  `issues_medium` INT DEFAULT 0,
  `issues_low` INT DEFAULT 0,
  `report_url` VARCHAR(500),
  `report_data` JSON,
  `created_by` INT UNSIGNED,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project` (`project_id`),
  KEY `idx_audit_type` (`audit_type`),
  CONSTRAINT `fk_seo_audits_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_seo_audits_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 10. SUBSCRIPTIONS & BILLING
-- ============================================

-- User Subscriptions
CREATE TABLE `user_subscriptions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `plan_id` INT UNSIGNED NOT NULL,
  `started_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `current_period_start` DATETIME,
  `current_period_end` DATETIME,
  `expires_at` DATETIME DEFAULT NULL,
  `cancelled_at` DATETIME DEFAULT NULL,
  `status` ENUM('active','expired','cancelled','suspended','trial','past_due') DEFAULT 'active',
  `auto_renew` TINYINT(1) DEFAULT 1,
  `payment_method` VARCHAR(50) DEFAULT NULL,
  `payment_gateway` VARCHAR(50) DEFAULT NULL,
  `gateway_subscription_id` VARCHAR(100) DEFAULT NULL,
  `gateway_customer_id` VARCHAR(100) DEFAULT NULL,
  `trial_ends_at` DATETIME DEFAULT NULL,
  `metadata` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_plan` (`plan_id`),
  KEY `idx_status` (`status`),
  KEY `idx_expires_at` (`expires_at`),
  KEY `idx_gateway_subscription` (`gateway_subscription_id`),
  CONSTRAINT `fk_user_subscriptions_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_user_subscriptions_plan` FOREIGN KEY (`plan_id`) REFERENCES `plans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Subscription History
CREATE TABLE `subscription_history` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `subscription_id` INT UNSIGNED NOT NULL,
  `action` VARCHAR(50) NOT NULL,
  `old_status` VARCHAR(20) DEFAULT NULL,
  `new_status` VARCHAR(20) DEFAULT NULL,
  `old_plan_id` INT UNSIGNED,
  `new_plan_id` INT UNSIGNED,
  `notes` TEXT DEFAULT NULL,
  `metadata` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_subscription` (`subscription_id`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_subscription_history` FOREIGN KEY (`subscription_id`) REFERENCES `user_subscriptions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Invoices
CREATE TABLE `invoices` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `subscription_id` INT UNSIGNED,
  `project_id` INT UNSIGNED,
  `invoice_number` VARCHAR(50) NOT NULL,
  `invoice_date` DATE NOT NULL,
  `due_date` DATE,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
  `tax_amount` DECIMAL(10,2) DEFAULT 0.00,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `amount_paid` DECIMAL(10,2) DEFAULT 0.00,
  `balance_due` DECIMAL(10,2) NOT NULL,
  `currency` CHAR(3) DEFAULT 'EUR',
  `status` ENUM('draft','sent','viewed','partial','paid','overdue','cancelled','refunded') DEFAULT 'draft',
  `payment_terms` VARCHAR(100),
  `notes` TEXT,
  `pdf_path` VARCHAR(500),
  `sent_at` DATETIME,
  `paid_at` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_invoice_number` (`invoice_number`),
  KEY `idx_user_status` (`user_id`, `status`),
  KEY `idx_subscription` (`subscription_id`),
  KEY `idx_project` (`project_id`),
  CONSTRAINT `fk_invoices_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_invoices_subscription` FOREIGN KEY (`subscription_id`) REFERENCES `user_subscriptions`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_invoices_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Invoice Items
CREATE TABLE `invoice_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` INT UNSIGNED NOT NULL,
  `time_entry_id` BIGINT UNSIGNED,
  `description` VARCHAR(500) NOT NULL,
  `quantity` DECIMAL(8,2) DEFAULT 1.00,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `discount_percentage` DECIMAL(5,2) DEFAULT 0.00,
  `tax_percentage` DECIMAL(5,2) DEFAULT 21.00,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `display_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_invoice` (`invoice_id`),
  KEY `idx_time_entry` (`time_entry_id`),
  CONSTRAINT `fk_invoice_items_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_invoice_items_time_entry` FOREIGN KEY (`time_entry_id`) REFERENCES `time_entries`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payments
CREATE TABLE `payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `payment_method` VARCHAR(50),
  `payment_gateway` VARCHAR(50),
  `transaction_id` VARCHAR(100),
  `gateway_response` JSON,
  `status` ENUM('pending','processing','completed','failed','refunded','cancelled') DEFAULT 'pending',
  `paid_at` DATETIME,
  `refunded_at` DATETIME,
  `refund_amount` DECIMAL(10,2),
  `metadata` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_invoice` (`invoice_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_transaction` (`transaction_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_payments_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 11. CONTRACTS & LEGAL
-- ============================================

-- Contracts
CREATE TABLE `contracts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `project_id` INT UNSIGNED,
  `contract_number` VARCHAR(50) NOT NULL,
  `contract_type` ENUM('service','maintenance','nda','sla','custom') NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT,
  `start_date` DATE NOT NULL,
  `end_date` DATE,
  `auto_renewal` TINYINT(1) DEFAULT 0,
  `renewal_notice_days` INT DEFAULT 30,
  `total_value` DECIMAL(10,2),
  `status` ENUM('draft','sent','viewed','signed','active','expired','terminated') DEFAULT 'draft',
  `signed_at` DATETIME,
  `signed_by` INT UNSIGNED,
  `signature_ip` VARCHAR(45),
  `signature_data` TEXT,
  `pdf_path` VARCHAR(500),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_contract_number` (`contract_number`),
  KEY `idx_user_status` (`user_id`, `status`),
  KEY `idx_project` (`project_id`),
  CONSTRAINT `fk_contracts_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_contracts_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_contracts_signer` FOREIGN KEY (`signed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 12. ANALYTICS & REPORTING
-- ============================================

-- Revenue Tracking
CREATE TABLE `revenue_tracking` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` DATE NOT NULL,
  `mrr` DECIMAL(10,2) NOT NULL,
  `arr` DECIMAL(10,2),
  `new_mrr` DECIMAL(10,2) DEFAULT 0,
  `expansion_mrr` DECIMAL(10,2) DEFAULT 0,
  `churned_mrr` DECIMAL(10,2) DEFAULT 0,
  `one_time_revenue` DECIMAL(10,2) DEFAULT 0,
  `active_subscriptions` INT UNSIGNED,
  `new_subscriptions` INT UNSIGNED DEFAULT 0,
  `cancelled_subscriptions` INT UNSIGNED DEFAULT 0,
  `total_customers` INT UNSIGNED,
  `metadata` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity Log
CREATE TABLE `activity_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL,
  `entity_type` VARCHAR(50) DEFAULT NULL,
  `entity_id` INT UNSIGNED DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `metadata` JSON DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_entity` (`entity_type`, `entity_id`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_activity_log_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reports
CREATE TABLE `reports` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED,
  `user_id` INT UNSIGNED,
  `report_type` ENUM('seo','project','financial','performance','custom') NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `date_from` DATE,
  `date_to` DATE,
  `report_data` JSON,
  `file_path` VARCHAR(500),
  `is_automated` TINYINT(1) DEFAULT 0,
  `frequency` ENUM('once','daily','weekly','monthly','quarterly','yearly'),
  `next_run_at` DATETIME,
  `created_by` INT UNSIGNED,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project` (`project_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_type` (`report_type`),
  CONSTRAINT `fk_reports_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reports_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_reports_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 13. INTEGRATIONS & API
-- ============================================

-- API Tokens
CREATE TABLE `api_tokens` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `abilities` JSON,
  `rate_limit` INT DEFAULT 1000,
  `last_used_at` DATETIME,
  `expires_at` DATETIME,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`token`),
  KEY `idx_user` (`user_id`),
  CONSTRAINT `fk_api_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Webhooks
CREATE TABLE `webhooks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `url` VARCHAR(500) NOT NULL,
  `secret` VARCHAR(100),
  `events` JSON NOT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `last_triggered_at` DATETIME,
  `failed_attempts` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  CONSTRAINT `fk_webhooks_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Webhook Logs
CREATE TABLE `webhook_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `webhook_id` INT UNSIGNED NOT NULL,
  `event` VARCHAR(50) NOT NULL,
  `payload` JSON,
  `response_code` INT,
  `response_body` TEXT,
  `status` ENUM('success','failed','pending') DEFAULT 'pending',
  `attempt` INT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_webhook` (`webhook_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_webhook_logs` FOREIGN KEY (`webhook_id`) REFERENCES `webhooks`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- External Integrations
CREATE TABLE `integrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `project_id` INT UNSIGNED,
  `integration_type` VARCHAR(50) NOT NULL,
  `integration_name` VARCHAR(100) NOT NULL,
  `credentials` JSON,
  `settings` JSON,
  `is_active` TINYINT(1) DEFAULT 1,
  `last_sync_at` DATETIME,
  `sync_status` ENUM('idle','syncing','error','success') DEFAULT 'idle',
  `error_message` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_project` (`project_id`),
  KEY `idx_type` (`integration_type`),
  CONSTRAINT `fk_integrations_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_integrations_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 14. SETTINGS & CONFIGURATION
-- ============================================

-- System Settings
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(100) NOT NULL,
  `value` TEXT,
  `type` ENUM('string','integer','boolean','json','array') DEFAULT 'string',
  `category` VARCHAR(50) DEFAULT 'general',
  `is_public` TINYINT(1) DEFAULT 0,
  `description` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_key` (`key`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User Settings
CREATE TABLE `user_settings` (
  `user_id` INT UNSIGNED NOT NULL,
  `key` VARCHAR(100) NOT NULL,
  `value` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`, `key`),
  CONSTRAINT `fk_user_settings` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Email Templates
CREATE TABLE `email_templates` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `body_html` LONGTEXT,
  `body_text` LONGTEXT,
  `variables` JSON,
  `category` VARCHAR(50) DEFAULT 'general',
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_slug` (`slug`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 15. SUPPORT & TICKETS
-- ============================================

-- Support Tickets
CREATE TABLE `support_tickets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `project_id` INT UNSIGNED,
  `assigned_to` INT UNSIGNED,
  `ticket_number` VARCHAR(50) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `priority` ENUM('low','medium','high','urgent') DEFAULT 'medium',
  `status` ENUM('open','in_progress','waiting_customer','resolved','closed') DEFAULT 'open',
  `category` VARCHAR(50),
  `first_response_at` DATETIME,
  `resolved_at` DATETIME,
  `closed_at` DATETIME,
  `metadata` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_ticket_number` (`ticket_number`),
  KEY `idx_user_status` (`user_id`, `status`),
  KEY `idx_assigned` (`assigned_to`),
  KEY `idx_project` (`project_id`),
  CONSTRAINT `fk_support_tickets_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_support_tickets_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_support_tickets_project` FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ticket Replies
CREATE TABLE `ticket_replies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `message` TEXT NOT NULL,
  `is_internal` TINYINT(1) DEFAULT 0,
  `attachments` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ticket` (`ticket_id`),
  KEY `idx_user` (`user_id`),
  CONSTRAINT `fk_ticket_replies_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `support_tickets`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ticket_replies_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- SEED DATA
-- ============================================

-- Insert default roles
INSERT INTO `roles` (`name`, `slug`, `description`, `is_active`) VALUES
('Administrator', 'admin', 'Volledige toegang tot alle onderdelen', 1),
('Project Manager', 'project_manager', 'Projecten en teams beheren', 1),
('Developer', 'developer', 'Development en technische toegang', 1),
('SEO Specialist', 'seo_specialist', 'SEO taken en rapportages', 1),
('Designer', 'designer', 'Design en creative taken', 1),
('Support', 'support', 'Klantondersteuning en tickets', 1),
('Client', 'client', 'Klant met toegang tot eigen projecten', 1),
('Guest', 'guest', 'Beperkte toegang', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Insert service categories
INSERT INTO `service_categories` (`name`, `slug`, `description`, `icon`, `display_order`) VALUES
('SEO Services', 'seo-services', 'Zoekmachine optimalisatie diensten', 'search', 1),
('Website Development', 'website-development', 'Volledige website ontwikkeling', 'code', 2),
('Custom Frameworks', 'custom-frameworks', 'Op maat gemaakte frameworks en systemen', 'cogs', 3),
('Maintenance', 'maintenance', 'Onderhoud en support abonnementen', 'tools', 4),
('Consultation', 'consultation', 'Strategische consulting', 'comments', 5)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Insert SEO plans
INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Basic SEO', 'basic-seo', 'Perfect voor starters', 
'Basis SEO audit + praktische verbeterpunten voor kleine bedrijven', 
150.00, 'one-time',
JSON_OBJECT(
  'seo_audit', true,
  'keyword_research', '10 keywords',
  'meta_optimization', '15 pagina\'s',
  'checklist', true,
  'email_support', '2 weken'
), 0, 1
FROM `service_categories` WHERE slug = 'seo-services'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Starter SEO', 'starter-seo', 'Voor serieuze starters',
'Technische audit, keywords en contentoptimalisatie', 
595.00, 'one-time',
JSON_OBJECT(
  'technical_audit', true,
  'keyword_research', '25 keywords',
  'on_page_optimization', '25 pagina\'s',
  'meta_tags_headers', true,
  'basic_reporting', true,
  'revision_rounds', 1
), 0, 2
FROM `service_categories` WHERE slug = 'seo-services'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `price_monthly`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Groei SEO', 'groei-seo', 'Maandelijks meten & bijsturen',
'Het ideale groeiplan voor structurele SEO verbetering', 
997.00, 197.00, 0.00, 'monthly',
JSON_OBJECT(
  'keyword_research', '75 keywords',
  'on_page_optimization', '50 pagina\'s',
  'competition_analysis', true,
  'schema_markup', true,
  'monthly_reporting', true,
  'minimum_period', '6 maanden'
), 1, 3
FROM `service_categories` WHERE slug = 'seo-services'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `price_monthly`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Premium SEO', 'premium-seo', 'Content, backlinks & CRO',
'Voor bedrijven die structureel willen groeien', 
1750.00, 297.00, 0.00, 'monthly',
JSON_OBJECT(
  'content_strategy', true,
  'blog_articles', '2x per maand',
  'backlink_analysis', true,
  'cro_audit', true,
  'strategy_call', 'Maandelijks',
  'account_manager', true
), 1, 4
FROM `service_categories` WHERE slug = 'seo-services'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `price_monthly`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Enterprise SEO', 'enterprise-seo', 'AI-gestuurde automation',
'Volledig geautomatiseerde enterprise SEO oplossing', 
2497.00, 497.00, 0.00, 'monthly',
JSON_OBJECT(
  'automation', 'AI-gestuurd',
  'optimizations', '100+',
  'realtime_monitoring', true,
  'multi_language', true,
  'database_optimization', true,
  'support', '24/7'
), 1, 5
FROM `service_categories` WHERE slug = 'seo-services'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Insert Website Development plans
INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Starter Website', 'starter-website', 'Professionele basis website',
'5-10 pagina website met moderne design en SEO ready', 
3500.00, 750.00, 'one-time',
JSON_OBJECT(
  'pages', '5-10',
  'responsive_design', true,
  'seo_optimized', true,
  'contact_form', true,
  'cms', 'WordPress',
  'support', '1 maand',
  'revisions', 2
), 0, 1
FROM `service_categories` WHERE slug = 'website-development'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Business Website', 'business-website', 'Uitgebreide zakelijke website',
'15-25 pagina website met geavanceerde functionaliteit', 
7500.00, 1500.00, 'one-time',
JSON_OBJECT(
  'pages', '15-25',
  'custom_design', true,
  'responsive', true,
  'cms', 'WordPress/Custom',
  'blog_system', true,
  'seo_optimized', true,
  'performance_optimized', true,
  'support', '3 maanden',
  'revisions', 3,
  'training', '2 uur'
), 1, 2
FROM `service_categories` WHERE slug = 'website-development'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'E-commerce Website', 'ecommerce-website', 'Complete webshop oplossing',
'Professionele webshop met betaalintegratie en voorraadbeheer', 
12500.00, 2500.00, 'one-time',
JSON_OBJECT(
  'products', 'tot 500',
  'payment_integration', true,
  'inventory_management', true,
  'order_management', true,
  'customer_accounts', true,
  'responsive', true,
  'seo_optimized', true,
  'support', '6 maanden',
  'revisions', 3,
  'training', '4 uur'
), 1, 3
FROM `service_categories` WHERE slug = 'website-development'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Custom Website', 'custom-website', 'Volledig op maat',
'Volledig custom gebouwde website exact naar jouw wensen', 
20000.00, 5000.00, 'one-time',
JSON_OBJECT(
  'unlimited_pages', true,
  'custom_design', true,
  'custom_functionality', true,
  'api_integrations', true,
  'advanced_cms', true,
  'performance_optimized', true,
  'seo_automation', true,
  'support', '12 maanden',
  'revisions', 5,
  'training', '8 uur',
  'documentation', true
), 1, 4
FROM `service_categories` WHERE slug = 'website-development'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Insert Custom Framework plans
INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'SEO Automation Framework', 'seo-automation-framework', 'Geautomatiseerd SEO systeem',
'Custom SEO automation framework voor jouw platform', 
35000.00, 10000.00, 'custom',
JSON_OBJECT(
  'custom_development', true,
  'automated_seo', true,
  'ranking_tracking', true,
  'content_optimization', true,
  'api_integration', true,
  'dashboard', true,
  'multi_site_support', true,
  'white_label', true,
  'support', '24 maanden',
  'sla', true
), 1, 1
FROM `service_categories` WHERE slug = 'custom-frameworks'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_onetime`, `setup_fee`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Enterprise Application', 'enterprise-application', 'Volledige business applicatie',
'Op maat gemaakte enterprise applicatie met alle integraties', 
75000.00, 25000.00, 'custom',
JSON_OBJECT(
  'full_custom_development', true,
  'database_design', true,
  'api_development', true,
  'third_party_integrations', true,
  'admin_dashboard', true,
  'user_management', true,
  'analytics', true,
  'white_label', true,
  'dedicated_team', true,
  'support', '36 maanden',
  'sla', '99.9%'
), 1, 2
FROM `service_categories` WHERE slug = 'custom-frameworks'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Insert Maintenance plans
INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_monthly`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Basic Maintenance', 'basic-maintenance', 'Basis onderhoud',
'Essentiële updates en monitoring', 
97.00, 'monthly',
JSON_OBJECT(
  'updates', 'Core & plugins',
  'backups', 'Wekelijks',
  'security_monitoring', true,
  'uptime_monitoring', true,
  'support_hours', '2 uur/maand',
  'response_time', '48 uur'
), 0, 1
FROM `service_categories` WHERE slug = 'maintenance'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_monthly`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Pro Maintenance', 'pro-maintenance', 'Professioneel onderhoud',
'Uitgebreid onderhoud en support', 
197.00, 'monthly',
JSON_OBJECT(
  'updates', 'All updates',
  'backups', 'Dagelijks',
  'security_monitoring', true,
  'performance_monitoring', true,
  'uptime_monitoring', true,
  'support_hours', '5 uur/maand',
  'response_time', '24 uur',
  'monthly_report', true
), 1, 2
FROM `service_categories` WHERE slug = 'maintenance'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `plans` (`category_id`, `name`, `slug`, `tagline`, `description`, `price_monthly`, `billing_cycle`, `features_json`, `is_featured`, `display_order`) 
SELECT id, 'Enterprise Maintenance', 'enterprise-maintenance', 'Enterprise onderhoud',
'24/7 monitoring en dedicated support', 
497.00, 'monthly',
JSON_OBJECT(
  'updates', 'Proactive',
  'backups', 'Real-time',
  'security', 'Advanced',
  'performance_optimization', true,
  'uptime_monitoring', '24/7',
  'support_hours', 'Unlimited',
  'response_time', '4 uur',
  'dedicated_manager', true,
  'sla', '99.9%'
), 1, 3
FROM `service_categories` WHERE slug = 'maintenance'
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Insert permissions
INSERT INTO `permissions` (`name`, `slug`, `description`, `category`) VALUES
-- Admin permissions
('Manage Users', 'manage_users', 'Gebruikers beheren', 'admin'),
('Manage Roles', 'manage_roles', 'Rollen en permissies beheren', 'admin'),
('View Dashboard', 'view_dashboard', 'Admin dashboard bekijken', 'admin'),
('Manage Settings', 'manage_settings', 'Systeeminstellingen beheren', 'admin'),
('View Analytics', 'view_analytics', 'Analytics en rapportages bekijken', 'admin'),
('Manage Billing', 'manage_billing', 'Facturatie beheren', 'admin'),

-- Project permissions
('View Projects', 'view_projects', 'Projecten bekijken', 'project'),
('Create Projects', 'create_projects', 'Projecten aanmaken', 'project'),
('Edit Projects', 'edit_projects', 'Projecten bewerken', 'project'),
('Delete Projects', 'delete_projects', 'Projecten verwijderen', 'project'),
('Manage Team', 'manage_team', 'Projectteam beheren', 'project'),

-- SEO permissions
('View SEO Data', 'view_seo_data', 'SEO data bekijken', 'seo'),
('Manage SEO', 'manage_seo', 'SEO beheren en optimaliseren', 'seo'),
('Run SEO Audits', 'run_seo_audits', 'SEO audits uitvoeren', 'seo'),
('Manage Keywords', 'manage_keywords', 'Keywords beheren', 'seo'),
('Manage Content', 'manage_content', 'Content beheren', 'seo'),

-- Task permissions
('View Tasks', 'view_tasks', 'Taken bekijken', 'task'),
('Create Tasks', 'create_tasks', 'Taken aanmaken', 'task'),
('Edit Tasks', 'edit_tasks', 'Taken bewerken', 'task'),
('Delete Tasks', 'delete_tasks', 'Taken verwijderen', 'task'),

-- Financial permissions
('View Invoices', 'view_invoices', 'Facturen bekijken', 'financial'),
('Create Invoices', 'create_invoices', 'Facturen aanmaken', 'financial'),
('View Payments', 'view_payments', 'Betalingen bekijken', 'financial'),
('View Quotes', 'view_quotes', 'Offertes bekijken', 'financial'),
('Create Quotes', 'create_quotes', 'Offertes aanmaken', 'financial'),

-- Support permissions
('View Tickets', 'view_tickets', 'Support tickets bekijken', 'support'),
('Reply Tickets', 'reply_tickets', 'Tickets beantwoorden', 'support'),
('Manage Tickets', 'manage_tickets', 'Tickets volledig beheren', 'support'),

-- Client permissions
('View Own Projects', 'view_own_projects', 'Eigen projecten bekijken', 'client'),
('View Own Invoices', 'view_own_invoices', 'Eigen facturen bekijken', 'client'),
('Create Tickets', 'create_tickets', 'Support tickets aanmaken', 'client'),
('Upload Files', 'upload_files', 'Bestanden uploaden', 'client')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Assign permissions to Administrator role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'admin'
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Assign permissions to Project Manager role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'project_manager' 
AND p.category IN ('project', 'task', 'financial', 'client')
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Assign permissions to Developer role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'developer' 
AND p.category IN ('project', 'task')
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Assign permissions to SEO Specialist role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'seo_specialist' 
AND (p.category IN ('project', 'seo', 'task') OR p.slug = 'view_own_projects')
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Assign permissions to Support role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'support' 
AND (p.category = 'support' OR p.slug IN ('view_projects', 'view_own_projects'))
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Assign permissions to Client role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'client' 
AND p.category = 'client'
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Insert default system settings
INSERT INTO `settings` (`key`, `value`, `type`, `category`, `description`) VALUES
('company_name', 'Your Agency Name', 'string', 'general', 'Bedrijfsnaam'),
('company_email', 'info@youragency.com', 'string', 'general', 'Primair e-mailadres'),
('company_phone', '+31 6 12345678', 'string', 'general', 'Telefoonnummer'),
('company_address', 'Straatnaam 123', 'string', 'general', 'Adres'),
('company_city', 'Amsterdam', 'string', 'general', 'Stad'),
('company_postal', '1234 AB', 'string', 'general', 'Postcode'),
('company_country', 'Nederland', 'string', 'general', 'Land'),
('company_vat', 'NL123456789B01', 'string', 'general', 'BTW nummer'),
('company_kvk', '12345678', 'string', 'general', 'KVK nummer'),
('default_currency', 'EUR', 'string', 'financial', 'Standaard valuta'),
('default_tax_rate', '21', 'integer', 'financial', 'Standaard BTW percentage'),
('invoice_prefix', 'INV-', 'string', 'financial', 'Factuur nummer prefix'),
('quote_prefix', 'OFF-', 'string', 'financial', 'Offerte nummer prefix'),
('contract_prefix', 'CON-', 'string', 'financial', 'Contract nummer prefix'),
('invoice_due_days', '14', 'integer', 'financial', 'Standaard betaaltermijn (dagen)'),
('maintenance_mode', '0', 'boolean', 'system', 'Onderhoudsmodus actief'),
('user_registration', '1', 'boolean', 'system', 'Gebruikersregistratie toestaan'),
('email_verification', '1', 'boolean', 'system', 'E-mail verificatie vereist'),
('two_factor_auth', '0', 'boolean', 'security', 'Twee-factor authenticatie'),
('session_lifetime', '120', 'integer', 'security', 'Sessie levensduur (minuten)'),
('max_login_attempts', '5', 'integer', 'security', 'Max inlogpogingen'),
('lockout_duration', '15', 'integer', 'security', 'Account vergrendeling (minuten)')
ON DUPLICATE KEY UPDATE `key` = VALUES(`key`);

-- Insert default email templates
INSERT INTO `email_templates` (`name`, `slug`, `subject`, `body_html`, `variables`, `category`) VALUES
('Welkomstmail', 'welcome', 'Welkom bij {{company_name}}!', 
'<p>Hallo {{user_name}},</p><p>Welkom bij {{company_name}}!</p><p>Je account is succesvol aangemaakt.</p>',
'["company_name", "user_name"]', 'user'),

('Wachtwoord Reset', 'password_reset', 'Wachtwoord herstellen', 
'<p>Hallo {{user_name}},</p><p>Klik op onderstaande link om je wachtwoord te herstellen:</p><p><a href="{{reset_url}}">Wachtwoord herstellen</a></p>',
'["user_name", "reset_url"]', 'user'),

('Nieuwe Factuur', 'invoice_created', 'Nieuwe factuur: {{invoice_number}}',
'<p>Hallo {{user_name}},</p><p>Je hebt een nieuwe factuur ontvangen.</p><p>Factuurnummer: {{invoice_number}}<br>Bedrag: {{amount}}<br>Vervaldatum: {{due_date}}</p>',
'["user_name", "invoice_number", "amount", "due_date"]', 'financial'),

('Project Gestart', 'project_started', 'Project {{project_name}} is gestart',
'<p>Hallo {{user_name}},</p><p>Je project "{{project_name}}" is gestart!</p><p>Je kunt de voortgang volgen in je dashboard.</p>',
'["user_name", "project_name", "dashboard_url"]', 'project')
ON DUPLICATE KEY UPDATE `slug` = VALUES(`slug`);

-- ============================================
-- DATABASE VIEWS FOR REPORTING
-- ============================================

-- Project Overview View
CREATE OR REPLACE VIEW `view_project_overview` AS
SELECT 
  p.id,
  p.name,
  p.slug,
  p.project_type,
  p.status,
  p.priority,
  p.budget,
  p.spent,
  p.progress_percentage,
  p.deadline,
  u.email as client_email,
  CONCAT(up.first_name, ' ', up.last_name) as client_name,
  up.company as client_company,
  pd.domain,
  pd.production_url,
  COUNT(DISTINCT t.id) as total_tasks,
  SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as completed_tasks,
  SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) as active_tasks,
  COALESCE(SUM(te.hours), 0) as total_hours,
  COALESCE(SUM(te.amount), 0) as total_amount,
  p.created_at,
  p.updated_at
FROM projects p
LEFT JOIN users u ON p.user_id = u.id
LEFT JOIN user_profiles up ON u.id = up.user_id
LEFT JOIN project_details pd ON p.id = pd.project_id
LEFT JOIN tasks t ON p.id = t.project_id
LEFT JOIN time_entries te ON p.id = te.project_id
GROUP BY p.id;

-- Financial Overview View
CREATE OR REPLACE VIEW `view_financial_overview` AS
SELECT 
  DATE_FORMAT(i.invoice_date, '%Y-%m') as month,
  COUNT(DISTINCT i.id) as total_invoices,
  SUM(CASE WHEN i.status = 'paid' THEN i.total_amount ELSE 0 END) as revenue_paid,
  SUM(CASE WHEN i.status IN ('sent', 'viewed', 'overdue') THEN i.total_amount ELSE 0 END) as revenue_outstanding,
  SUM(CASE WHEN i.status = 'overdue' THEN i.total_amount ELSE 0 END) as revenue_overdue,
  COUNT(DISTINCT CASE WHEN i.status = 'paid' THEN i.user_id END) as paying_customers,
  AVG(CASE WHEN i.status = 'paid' THEN i.total_amount END) as avg_invoice_value
FROM invoices i
GROUP BY DATE_FORMAT(i.invoice_date, '%Y-%m');

-- SEO Performance View
CREATE OR REPLACE VIEW `view_seo_performance` AS
SELECT 
  p.id as project_id,
  p.name as project_name,
  COUNT(DISTINCT sr.keyword) as total_keywords,
  AVG(sr.position) as avg_position,
  SUM(CASE WHEN sr.position <= 10 THEN 1 ELSE 0 END) as top_10_keywords,
  SUM(CASE WHEN sr.position <= 3 THEN 1 ELSE 0 END) as top_3_keywords,
  COUNT(DISTINCT b.id) as total_backlinks,
  COUNT(DISTINCT CASE WHEN b.status = 'active' THEN b.id END) as active_backlinks,
  AVG(b.domain_authority) as avg_domain_authority
FROM projects p
LEFT JOIN seo_rankings sr ON p.id = sr.project_id AND sr.recorded_at = CURDATE()
LEFT JOIN backlinks b ON p.id = b.project_id
WHERE p.project_type IN ('seo', 'website', 'mixed')
GROUP BY p.id;

-- User Activity View
CREATE OR REPLACE VIEW `view_user_activity` AS
SELECT 
  u.id,
  u.email,
  CONCAT(up.first_name, ' ', up.last_name) as full_name,
  r.name as role_name,
  u.status,
  up.last_login_at,
  COUNT(DISTINCT p.id) as total_projects,
  COUNT(DISTINCT t.id) as total_tasks,
  COALESCE(SUM(te.hours), 0) as total_hours,
  u.created_at
FROM users u
LEFT JOIN user_profiles up ON u.id = up.user_id
LEFT JOIN roles r ON u.role_id = r.id
LEFT JOIN project_team pt ON u.id = pt.user_id
LEFT JOIN projects p ON pt.project_id = p.id
LEFT JOIN tasks t ON t.assigned_to = u.id
LEFT JOIN time_entries te ON u.id = te.user_id
GROUP BY u.id;

-- ============================================
-- INDEXES FOR PERFORMANCE OPTIMIZATION
-- ============================================

-- Additional composite indexes for common queries
ALTER TABLE `projects` ADD INDEX `idx_user_status_type` (`user_id`, `status`, `project_type`);
ALTER TABLE `tasks` ADD INDEX `idx_project_assigned_status` (`project_id`, `assigned_to`, `status`);
ALTER TABLE `time_entries` ADD INDEX `idx_project_date_billable` (`project_id`, `entry_date`, `is_billable`);
ALTER TABLE `invoices` ADD INDEX `idx_date_status` (`invoice_date`, `status`);
ALTER TABLE `seo_rankings` ADD INDEX `idx_project_date_position` (`project_id`, `recorded_at`, `position`);
ALTER TABLE `messages` ADD INDEX `idx_project_unread` (`project_id`, `is_read`);
ALTER TABLE `notifications` ADD INDEX `idx_user_created` (`user_id`, `created_at`);

-- ============================================
-- TRIGGERS FOR AUTOMATION
-- ============================================

DELIMITER $$

-- Auto-update project progress when task completed
CREATE TRIGGER `trg_update_project_progress`
AFTER UPDATE ON `tasks`
FOR EACH ROW
BEGIN
  DECLARE total INT;
  DECLARE completed INT;
  DECLARE progress DECIMAL(5,2);
  
  SELECT COUNT(*), SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END)
  INTO total, completed
  FROM tasks
  WHERE project_id = NEW.project_id;
  
  IF total > 0 THEN
    SET progress = (completed / total) * 100;
    
    UPDATE projects 
    SET progress_percentage = progress,
        status = CASE 
          WHEN progress = 100 THEN 'completed'
          WHEN progress > 0 AND status = 'pending' THEN 'active'
          ELSE status
        END,
        completed_at = CASE WHEN progress = 100 THEN NOW() ELSE completed_at END
    WHERE id = NEW.project_id;
  END IF;
END$$

-- Auto-calculate time entry amount
CREATE TRIGGER `trg_calculate_time_entry_amount`
BEFORE INSERT ON `time_entries`
FOR EACH ROW
BEGIN
  IF NEW.hourly_rate IS NOT NULL AND NEW.hours IS NOT NULL THEN
    SET NEW.amount = NEW.hours * NEW.hourly_rate;
  END IF;
END$$

CREATE TRIGGER `trg_update_time_entry_amount`
BEFORE UPDATE ON `time_entries`
FOR EACH ROW
BEGIN
  IF NEW.hourly_rate IS NOT NULL AND NEW.hours IS NOT NULL THEN
    SET NEW.amount = NEW.hours * NEW.hourly_rate;
  END IF;
END$$

-- Auto-calculate invoice totals
CREATE TRIGGER `trg_calculate_invoice_totals`
BEFORE INSERT ON `invoices`
FOR EACH ROW
BEGIN
  SET NEW.balance_due = NEW.total_amount - NEW.amount_paid;
END$$

CREATE TRIGGER `trg_update_invoice_totals`
BEFORE UPDATE ON `invoices`
FOR EACH ROW
BEGIN
  SET NEW.balance_due = NEW.total_amount - NEW.amount_paid;
  
  IF NEW.balance_due <= 0 AND OLD.status != 'paid' THEN
    SET NEW.status = 'paid';
    SET NEW.paid_at = NOW();
  END IF;
END$$

-- Log activity on important actions
CREATE TRIGGER `trg_log_project_created`
AFTER INSERT ON `projects`
FOR EACH ROW
BEGIN
  INSERT INTO activity_log (user_id, action, entity_type, entity_id, description)
  VALUES (NEW.user_id, 'project_created', 'project', NEW.id, CONCAT('Project created: ', NEW.name));
END$$

CREATE TRIGGER `trg_log_invoice_paid`
AFTER UPDATE ON `invoices`
FOR EACH ROW
BEGIN
  IF NEW.status = 'paid' AND OLD.status != 'paid' THEN
    INSERT INTO activity_log (user_id, action, entity_type, entity_id, description)
    VALUES (NEW.user_id, 'invoice_paid', 'invoice', NEW.id, CONCAT('Invoice paid: ', NEW.invoice_number));
  END IF;
END$$

DELIMITER ;

-- ============================================
-- STORED PROCEDURES
-- ============================================

DELIMITER $$

-- Get project statistics
CREATE PROCEDURE `sp_get_project_stats`(IN p_project_id INT)
BEGIN
  SELECT 
    p.*,
    COUNT(DISTINCT t.id) as total_tasks,
    SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as completed_tasks,
    SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) as active_tasks,