-- ============================================
-- ENHANCED DATABASE SCHEMA
-- ============================================

-- Roles table (must be created first due to FK dependencies)
CREATE TABLE IF NOT EXISTS `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `slug` VARCHAR(50) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_name` (`name`),
  UNIQUE KEY `unique_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users table with enhanced security
CREATE TABLE IF NOT EXISTS `users` (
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
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User profiles with better structure
CREATE TABLE IF NOT EXISTS `user_profiles` (
  `user_id` INT UNSIGNED NOT NULL,
  `first_name` VARCHAR(100) DEFAULT NULL,
  `last_name` VARCHAR(100) DEFAULT NULL,
  `display_name` VARCHAR(150) DEFAULT NULL,
  `avatar_url` VARCHAR(500) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `company` VARCHAR(150) DEFAULT NULL,
  `website` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `timezone` VARCHAR(64) DEFAULT 'Europe/Amsterdam',
  `language` VARCHAR(10) DEFAULT 'nl',
  `last_login_at` DATETIME DEFAULT NULL,
  `last_login_ip` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  KEY `idx_last_login` (`last_login_at`),
  CONSTRAINT `fk_user_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password resets with security enhancements
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `reset_token` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used` TINYINT(1) DEFAULT 0,
  `used_at` DATETIME DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`reset_token`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_expires` (`expires_at`),
  CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Email verification tokens
CREATE TABLE IF NOT EXISTS `email_verifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `verified` TINYINT(1) DEFAULT 0,
  `verified_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`token`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `fk_email_verifications_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Projects with better tracking
CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(160) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `status` ENUM('active','paused','completed','archived') DEFAULT 'active',
  `priority` ENUM('low','medium','high','urgent') DEFAULT 'medium',
  `started_at` DATETIME DEFAULT NULL,
  `completed_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  FULLTEXT KEY `ft_name_description` (`name`, `description`),
  CONSTRAINT `fk_projects_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Plans with better pricing structure
CREATE TABLE IF NOT EXISTS `plans` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(50) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `price_monthly` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `price_yearly` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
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
  KEY `idx_active_featured` (`is_active`, `is_featured`),
  KEY `idx_display_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User subscriptions with better tracking
CREATE TABLE IF NOT EXISTS `user_subscriptions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `plan_id` INT UNSIGNED NOT NULL,
  `started_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` DATETIME DEFAULT NULL,
  `cancelled_at` DATETIME DEFAULT NULL,
  `status` ENUM('active','expired','cancelled','suspended','trial') DEFAULT 'active',
  `auto_renew` TINYINT(1) DEFAULT 1,
  `payment_method` VARCHAR(50) DEFAULT NULL,
  `payment_gateway` VARCHAR(50) DEFAULT NULL,
  `gateway_subscription_id` VARCHAR(100) DEFAULT NULL,
  `trial_ends_at` DATETIME DEFAULT NULL,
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

-- Subscription history for audit trail
CREATE TABLE IF NOT EXISTS `subscription_history` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `subscription_id` INT UNSIGNED NOT NULL,
  `action` VARCHAR(50) NOT NULL,
  `old_status` VARCHAR(20) DEFAULT NULL,
  `new_status` VARCHAR(20) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_subscription` (`subscription_id`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_subscription_history` FOREIGN KEY (`subscription_id`) REFERENCES `user_subscriptions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Permissions table
CREATE TABLE IF NOT EXISTS `permissions` (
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

-- Role permissions mapping
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `role_id` INT UNSIGNED NOT NULL,
  `permission_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`role_id`, `permission_id`),
  KEY `idx_permission` (`permission_id`),
  CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_role_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User-specific permissions (overrides)
CREATE TABLE IF NOT EXISTS `user_permissions` (
  `user_id` INT UNSIGNED NOT NULL,
  `permission_id` INT UNSIGNED NOT NULL,
  `granted` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`, `permission_id`),
  KEY `idx_permission` (`permission_id`),
  CONSTRAINT `fk_user_permissions_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_user_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity log for audit trail
CREATE TABLE IF NOT EXISTS `activity_log` (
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

-- Sessions table (if not using file-based sessions)
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SEED DATA
-- ============================================

-- Insert default roles
INSERT INTO `roles` (`name`, `slug`, `description`, `is_active`) VALUES
('Administrator', 'admin', 'Volledige toegang tot alle onderdelen', 1),
('Developer', 'dev', 'Toegang tot developer tools, logs en experimentele modules', 1),
('Support', 'support', 'Beperkte toegang tot klantbeheer en support tools', 1),
('Gebruiker', 'user', 'Standaard gebruiker met alleen toegang tot eigen data', 1),
('Gast', 'guest', 'Beperkte toegang voor niet-ingelogde gebruikers', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Insert permissions
INSERT INTO `permissions` (`name`, `slug`, `description`, `category`) VALUES
-- Admin permissions
('Beheer Gebruikers', 'manage_users', 'Gebruikers aanmaken, bewerken en verwijderen', 'admin'),
('Beheer Rollen', 'manage_roles', 'Rollen en permissies beheren', 'admin'),
('Bekijk Dashboard', 'view_dashboard', 'Toegang tot admin dashboard', 'admin'),
('Bekijk Analytics', 'view_analytics', 'Toegang tot analytics en statistieken', 'admin'),

-- Developer permissions
('Bekijk Developer Tools', 'view_dev_tools', 'Toegang tot developer tools', 'developer'),
('Bekijk Logs', 'view_logs', 'Toegang tot systeem logs', 'developer'),
('Bewerk Modules', 'edit_modules', 'Modules ontwikkelen en aanpassen', 'developer'),
('Database Toegang', 'database_access', 'Directe database toegang', 'developer'),

-- Support permissions
('Bekijk Support Tickets', 'view_support_tickets', 'Toegang tot support tickets', 'support'),
('Beantwoord Tickets', 'reply_support_tickets', 'Support tickets beantwoorden', 'support'),
('Beheer Klanten', 'manage_customers', 'Klantgegevens beheren', 'support'),

-- User permissions
('Beheer Eigen Profiel', 'manage_own_profile', 'Eigen profiel bewerken', 'user'),
('Beheer Eigen Projecten', 'manage_own_projects', 'Eigen projecten beheren', 'user'),
('Bekijk Eigen Abonnementen', 'view_own_subscriptions', 'Eigen abonnementen bekijken', 'user')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Assign permissions to Administrator role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'admin'
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Assign permissions to Developer role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'dev' AND p.category IN ('developer', 'user')
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Assign permissions to Support role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'support' AND p.category IN ('support', 'user')
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Assign permissions to User role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id 
FROM `roles` r 
CROSS JOIN `permissions` p 
WHERE r.slug = 'user' AND p.category = 'user'
ON DUPLICATE KEY UPDATE `role_id` = VALUES(`role_id`);

-- Insert SEO plans
INSERT INTO `plans` 
(`name`, `slug`, `description`, `price_monthly`, `price_yearly`, `setup_fee`, `billing_cycle`, `features_json`, `limits_json`, `is_featured`, `display_order`) 
VALUES
('Basic SEO', 'basic-seo',
 'Perfect voor kleine bedrijven die willen starten met SEO optimalisatie. Een eenmalige audit + praktische verbeterpunten.',
 150.00, 150.00, 0.00, 'one-time',
 JSON_OBJECT(
  'type', 'Eenmalig',
  'seo_audit', true,
  'keyword_research', '10 keywords',
  'meta_tags_optimization', '15 pagina\'s',
  'seo_checklist', true,
  'email_support', '2 weken'
 ),
 JSON_OBJECT(
  'max_keywords', 10,
  'max_pages', 15,
  'support_duration_days', 14
 ),
 0, 1),

('Starter SEO', 'starter-seo',
 'Voor serieuze starters met focus op technische audit, keywords en contentoptimalisatie.',
 595.00, 595.00, 0.00, 'one-time',
 JSON_OBJECT(
  'type', 'Eenmalig',
  'technical_seo_audit', true,
  'keyword_research', '25 keywords',
  'on_page_optimization', '25 pagina\'s',
  'meta_tags_headers', true,
  'basic_reporting', true,
  'revision_rounds', 1
 ),
 JSON_OBJECT(
  'max_keywords', 25,
  'max_pages', 25,
  'revisions', 1
 ),
 0, 2),

('Groei SEO', 'groei-seo',
 'Het ideale groeiplan voor bedrijven die maandelijks willen meten en bijsturen.',
 197.00, 1997.00, 997.00, 'monthly',
 JSON_OBJECT(
  'type', 'Recurring',
  'extensive_keyword_research', '75 keywords',
  'on_page_optimization', '50 pagina\'s',
  'competition_analysis', true,
  'schema_markup', true,
  'monthly_reporting', true,
  'maintenance_period', '6 maanden'
 ),
 JSON_OBJECT(
  'max_keywords', 75,
  'max_pages', 50,
  'reports_per_month', 1
 ),
 1, 3),

('Premium SEO', 'premium-seo',
 'Voor bedrijven die structureel willen groeien via content, backlinks en CRO.',
 297.00, 2970.00, 1750.00, 'monthly',
 JSON_OBJECT(
  'type', 'Recurring',
  'content_strategy', true,
  'blog_articles', '2x per maand',
  'backlink_analysis', true,
  'cro_audit', true,
  'strategy_call', '1x per maand',
  'account_manager', true
 ),
 JSON_OBJECT(
  'blog_posts_per_month', 2,
  'strategy_calls_per_month', 1,
  'dedicated_support', true
 ),
 1, 4),

('Enterprise SEO', 'enterprise-seo',
 'Volledig geautomatiseerde enterprise-oplossing met realtime optimalisatie.',
 497.00, 4970.00, 2497.00, 'monthly',
 JSON_OBJECT(
  'type', 'Enterprise',
  'automation', 'Volledig AI-gestuurd',
  'optimizations', '100+ geavanceerd',
  'realtime_monitoring', true,
  'multi_language_support', true,
  'performance_analysis', 'Database-niveau',
  'monitoring', '24/7'
 ),
 JSON_OBJECT(
  'unlimited_keywords', true,
  'unlimited_pages', true,
  'monitoring', '24/7',
  'priority_support', true
 ),
 1, 5),

('Custom SEO Framework', 'custom-framework',
  'Maatwerk ontwikkeling: complete SEO automation frameworks, API\'s en dashboards op verzoek.',
  0.00, 9997.00, 4997.00, 'custom',
 JSON_OBJECT(
  'type', 'Projectbased',
  'full_development', true,
  'integration', 'SEO + AI + Analytics',
  'dashboard', true,
  'support', 'Prioriteit / SLA',
  'consultation', 'Persoonlijk + strategie'
 ),
 JSON_OBJECT(
  'custom_development', true,
  'api_access', true,
  'sla_support', true,
  'dedicated_team', true
 ),
 0, 6)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);