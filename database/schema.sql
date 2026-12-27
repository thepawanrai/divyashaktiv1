-- ============================================================================
-- GYANKUL OCCULT WORLD - NITIKA WEALTH RITUAL COURSE
-- MySQL 8.0+ / MariaDB 10.4+ Database Schema
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `gyankul_nitika`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `gyankul_nitika`;

-- 1. Leads & Course Registrations Table (Streamlined 4-Field Capture)
CREATE TABLE IF NOT EXISTS `leads` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lead_ref` VARCHAR(32) NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `whatsapp_number` VARCHAR(20) NOT NULL,
  `city` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `lead_source` ENUM('cta_modal', 'inline_form', 'exit_popup') NOT NULL DEFAULT 'cta_modal',
  `join_reason` VARCHAR(255) NULL DEFAULT NULL,
  `google_sheet_synced` TINYINT(1) NOT NULL DEFAULT 0,
  `course_name` VARCHAR(160) NOT NULL,
  `course_fee_inr` DECIMAL(10,2) NOT NULL DEFAULT 1391.00,
  `payment_status` ENUM('unpaid', 'pending', 'verified', 'rejected') NOT NULL DEFAULT 'unpaid',
  `payment_verified_at` DATETIME NULL DEFAULT NULL,
  `verified_by_admin_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `utm_source` VARCHAR(120) NULL DEFAULT NULL,
  `utm_medium` VARCHAR(120) NULL DEFAULT NULL,
  `utm_campaign` VARCHAR(160) NULL DEFAULT NULL,
  `utm_content` VARCHAR(160) NULL DEFAULT NULL,
  `utm_term` VARCHAR(160) NULL DEFAULT NULL,
  `fbclid` VARCHAR(255) NULL DEFAULT NULL,
  `fbp` VARCHAR(255) NULL DEFAULT NULL,
  `fbc` VARCHAR(255) NULL DEFAULT NULL,
  `landing_url` VARCHAR(500) NULL DEFAULT NULL,
  `ip_hash` CHAR(64) NULL DEFAULT NULL,
  `user_agent` VARCHAR(500) NULL DEFAULT NULL,
  `submission_count` INT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_lead_ref` (`lead_ref`),
  KEY `idx_whatsapp` (`whatsapp_number`),
  KEY `idx_email` (`email`),
  KEY `idx_city` (`city`),
  KEY `idx_payment_status` (`payment_status`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_utm_campaign` (`utm_campaign`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Payment Confirmations & Webhook Logs Table
CREATE TABLE IF NOT EXISTS `payment_confirmations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lead_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `confirmation_ref` VARCHAR(32) NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `whatsapp_number` VARCHAR(20) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `payment_method` ENUM('razorpay', 'upi') NOT NULL,
  `transaction_id` VARCHAR(120) NOT NULL,
  `amount_inr` DECIMAL(10,2) NOT NULL DEFAULT 1391.00,
  `receipt_filename` VARCHAR(255) NULL DEFAULT NULL,
  `receipt_mime` VARCHAR(100) NULL DEFAULT NULL,
  `verification_status` ENUM('pending', 'verified', 'rejected') NOT NULL DEFAULT 'pending',
  `verification_source` ENUM('manual_submission', 'razorpay_webhook', 'admin_panel') NOT NULL DEFAULT 'manual_submission',
  `admin_notes` VARCHAR(500) NULL DEFAULT NULL,
  `verified_by_admin_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `verified_at` DATETIME NULL DEFAULT NULL,
  `purchase_capi_sent` TINYINT(1) NOT NULL DEFAULT 0,
  `purchase_event_id` VARCHAR(64) NULL DEFAULT NULL,
  `purchase_pixel_fired` TINYINT(1) NOT NULL DEFAULT 0,
  `raw_webhook_payload` MEDIUMTEXT NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_confirmation_ref` (`confirmation_ref`),
  UNIQUE KEY `uniq_transaction_id` (`transaction_id`),
  KEY `idx_lead_id` (`lead_id`),
  KEY `idx_whatsapp` (`whatsapp_number`),
  KEY `idx_verification_status` (`verification_status`),
  CONSTRAINT `fk_payment_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Admin Users Table (Role-Based Access)
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(80) NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `role` ENUM('super_admin', 'verifier') NOT NULL DEFAULT 'super_admin',
  `password_hash` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`),
  UNIQUE KEY `uniq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Server-Side Meta CAPI & Audit Log
CREATE TABLE IF NOT EXISTS `tracking_audit_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_name` VARCHAR(64) NOT NULL,
  `event_id` VARCHAR(64) NOT NULL,
  `lead_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `payment_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `status` ENUM('queued', 'sent', 'skipped_no_token', 'failed') NOT NULL DEFAULT 'queued',
  `http_code` INT NULL DEFAULT NULL,
  `response_excerpt` VARCHAR(500) NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event_id` (`event_id`),
  KEY `idx_event_name` (`event_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
