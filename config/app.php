<?php
/**
 * Application Configuration
 * Central place for app-wide constants and settings.
 */

// Application info
define('APP_NAME', 'Marketing Analytics Dashboard');
define('APP_VERSION', '1.0.0');

// Base URL - update this if your project path differs
// Set to '/marketing-dashboard' if using XAMPP htdocs, or '' for PHP built-in server
define('BASE_URL', '');

// Session settings
define('SESSION_LIFETIME', 3600); // 1 hour

// Upload settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['xlsx', 'xls']);

// Pagination
define('RECORDS_PER_PAGE', 15);

// Campaign statuses
define('CAMPAIGN_STATUSES', ['draft', 'active', 'paused', 'completed', 'cancelled']);

// Marketing channels
define('MARKETING_CHANNELS', [
    'Email',
    'Social Media', 
    'Google Ads',
    'Content Marketing',
    'SEO',
    'Influencer',
    'Display Ads',
    'Video',
    'Webinar'
]);

// Lead sources
define('LEAD_SOURCES', ['website', 'referral', 'social_media', 'email', 'event', 'cold_call', 'other']);

// Lead statuses
define('LEAD_STATUSES', ['new', 'contacted', 'qualified', 'proposal', 'negotiation', 'won', 'lost']);

// Report types
define('REPORT_TYPES', [
    'campaign_performance' => 'Campaign Performance Report',
    'customer_lead'        => 'Customer/Lead Report',
    'revenue'              => 'Revenue Report',
    'monthly_summary'      => 'Monthly Marketing Summary'
]);

// User roles
define('ROLE_ADMIN', 'admin');
define('ROLE_EXECUTIVE', 'executive');
