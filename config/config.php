<?php
// Base configuration
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', 'http://localhost/ats-system');
define('UPLOAD_PATH', BASE_PATH . '/uploads/resumes/');

// App settings
define('APP_NAME', 'Advanced ATS System');
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Security settings [web:7][web:10]
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
ini_set('session.cookie_samesite', 'Strict');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
