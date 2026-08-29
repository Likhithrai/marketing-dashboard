-- ============================================================
-- Marketing Campaign Analytics Dashboard
-- Database Schema — 6 Tables
-- ============================================================

CREATE DATABASE IF NOT EXISTS marketing_dashboard
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE marketing_dashboard;

-- ============================================================
-- TABLE 1: users
-- Purpose: Authentication and role-based access control
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'executive') NOT NULL DEFAULT 'executive',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uk_username (username),
    UNIQUE KEY uk_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 2: campaigns
-- Purpose: Core campaign entity — links to performance, 
--          customers, and insights
-- ============================================================
CREATE TABLE IF NOT EXISTS campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    status ENUM('draft', 'active', 'paused', 'completed', 'cancelled') NOT NULL DEFAULT 'draft',
    channel VARCHAR(50) NOT NULL,
    budget DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    start_date DATE NOT NULL,
    end_date DATE DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_status (status),
    INDEX idx_channel (channel),
    INDEX idx_start_date (start_date),
    INDEX idx_created_by (created_by),

    CONSTRAINT fk_campaigns_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 3: customers
-- Purpose: Lead/customer tracking with campaign attribution
-- ============================================================
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    company VARCHAR(100) DEFAULT NULL,
    industry VARCHAR(50) DEFAULT NULL,
    location VARCHAR(100) DEFAULT NULL,
    lead_source ENUM('website', 'referral', 'social_media', 'email', 'event', 'cold_call', 'other') NOT NULL DEFAULT 'website',
    lead_status ENUM('new', 'contacted', 'qualified', 'proposal', 'negotiation', 'won', 'lost') NOT NULL DEFAULT 'new',
    campaign_id INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_email (email),
    INDEX idx_lead_status (lead_status),
    INDEX idx_lead_source (lead_source),
    INDEX idx_campaign_id (campaign_id),

    CONSTRAINT fk_customers_campaign
        FOREIGN KEY (campaign_id) REFERENCES campaigns(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 4: campaign_performance
-- Purpose: Raw daily performance metrics per campaign
-- ============================================================
CREATE TABLE IF NOT EXISTS campaign_performance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT NOT NULL,
    record_date DATE NOT NULL,
    impressions INT NOT NULL DEFAULT 0,
    clicks INT NOT NULL DEFAULT 0,
    leads INT NOT NULL DEFAULT 0,
    conversions INT NOT NULL DEFAULT 0,
    revenue DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    cost DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uk_campaign_date (campaign_id, record_date),
    INDEX idx_record_date (record_date),

    CONSTRAINT fk_performance_campaign
        FOREIGN KEY (campaign_id) REFERENCES campaigns(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 5: reports
-- Purpose: Stored report metadata and JSON snapshots
-- ============================================================
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    generated_by INT NOT NULL,
    report_type ENUM('campaign_performance', 'customer_lead', 'revenue', 'monthly_summary') NOT NULL,
    report_title VARCHAR(200) NOT NULL,
    date_from DATE NOT NULL,
    date_to DATE NOT NULL,
    filters_applied JSON DEFAULT NULL,
    report_data JSON NOT NULL,
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_generated_by (generated_by),
    INDEX idx_report_type (report_type),
    INDEX idx_generated_at (generated_at),

    CONSTRAINT fk_reports_generated_by
        FOREIGN KEY (generated_by) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 6: marketing_insights
-- Purpose: AI-generated insights from ChatGPT integration
-- ============================================================
CREATE TABLE IF NOT EXISTS marketing_insights (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT DEFAULT NULL,
    generated_by INT NOT NULL,
    prompt_sent TEXT NOT NULL,
    ai_response TEXT NOT NULL,
    model_used VARCHAR(50) NOT NULL DEFAULT 'gpt-4o-mini',
    metrics_snapshot JSON DEFAULT NULL,
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_campaign_id (campaign_id),
    INDEX idx_generated_by (generated_by),
    INDEX idx_generated_at (generated_at),

    CONSTRAINT fk_insights_campaign
        FOREIGN KEY (campaign_id) REFERENCES campaigns(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_insights_generated_by
        FOREIGN KEY (generated_by) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
