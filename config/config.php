<?php
// Copy this file to config.php and fill in your own credentials.
define('DB_HOST', 'localhost');
define('DB_NAME', 'nepali_sursangeet');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/nepali_sursangeet');
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/audio/');
define('MAX_UPLOAD_BYTES', 30 * 1024 * 1024); // 30 MB

// Configure these with your approved merchant credentials before production.
define('KHALTI_SECRET_KEY', '');
define('KHALTI_BASE_URL', 'https://a.khalti.com/api/v2');
define('ESEWA_PRODUCT_CODE', '');
define('ESEWA_SECRET_KEY', '');
define('ESEWA_FORM_URL', 'https://rc-epay.esewa.com.np/api/epay/main/v2/form');
define('ESEWA_STATUS_URL', 'https://rc.esewa.com.np/api/epay/transaction/status/');
define('BANK_NAME', 'Your Bank Name');
define('BANK_ACCOUNT_NAME', 'Your Account Name');
define('BANK_ACCOUNT_NUMBER', 'Your Account Number');
define('BANK_BRANCH', 'Your Branch');
