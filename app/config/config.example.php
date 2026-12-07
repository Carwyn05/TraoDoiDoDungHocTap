<?php

define('DB_HOST', 'localhost'); // đổi cổng phù hợp nếu cần 
define('DB_NAME', 'TestDB');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

define('BASE_URL', $scheme . '://' . $host . $scriptDir);

define('GOOGLE_CLIENT_ID', '');
define('GOOGLE_CLIENT_SECRET', '');
define('GOOGLE_REDIRECT_URI', BASE_URL . '/auth/googleCallback');

define('UPLOAD_DIR', dirname(__DIR__, 2) . '/public/uploads/');
define('BACKUP_DIR', dirname(__DIR__, 2) . '/backups/');