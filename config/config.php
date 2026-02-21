<?php
/**
 * Application Configuration for Sombhabona NGO Accounting System
 */

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Time Zone
date_default_timezone_set('Asia/Dhaka');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
    session_start();
}

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('CONTROLLERS_PATH', APP_PATH . '/controllers');
define('MODELS_PATH', APP_PATH . '/models');
define('VIEWS_PATH', APP_PATH . '/views');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');
define('LOGS_PATH', ROOT_PATH . '/logs');

// URLs
define('BASE_URL', 'http://localhost/sombhabona-accounting');
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOADS_URL', BASE_URL . '/uploads');

// File Upload Settings
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx']);

// Pagination
define('ITEMS_PER_PAGE', 20);

// Date Formats
define('DATE_FORMAT', 'Y-m-d');
define('DATE_TIME_FORMAT', 'Y-m-d H:i:s');
define('DISPLAY_DATE_FORMAT', 'd M Y');
define('DISPLAY_DATE_TIME_FORMAT', 'd M Y, h:i A');

// Currency
define('CURRENCY_CODE', 'BDT');
define('CURRENCY_SYMBOL', 'Tk');

// Application Info
define('APP_NAME', 'Sombhabona NGO Accounting');
define('APP_VERSION', '1.0.0');

// Email Configuration
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@sombhabona.org');
define('SMTP_PASS', 'your_password');
define('FROM_EMAIL', 'noreply@sombhabona.org');
define('FROM_NAME', 'Sombhabona NGO');

// Security
define('HASH_COST', 12);
define('TOKEN_EXPIRY', 3600); // 1 hour
