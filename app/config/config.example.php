<?php

$envFile = dirname(__DIR__, 2) . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val);

        if (
            (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
            (str_starts_with($val, "'") && str_ends_with($val, "'"))
        ) {
            $val = substr($val, 1, -1);
        }

        if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
            putenv("$key=$val");
            $_ENV[$key] = $val;
        }
    }
}

$getEnvVal = static function (string $key, string $default = ''): string {
    $env = getenv($key);
    if ($env !== false) {
        return (string)$env;
    }
    if (isset($_ENV[$key])) {
        return (string)$_ENV[$key];
    }
    return $default;
};

$envHost = $getEnvVal('MYSQLHOST') ?: $getEnvVal('DB_HOST', 'localhost');
$envPort = $getEnvVal('MYSQLPORT') ?: $getEnvVal('DB_PORT', '');
$envName = $getEnvVal('MYSQLDATABASE') ?: $getEnvVal('DB_NAME', 'TestDB');
$envUser = $getEnvVal('MYSQLUSER') ?: $getEnvVal('DB_USER', 'root');

$rawPass = getenv('MYSQLPASSWORD');
if ($rawPass === false) {
    $rawPass = getenv('DB_PASS');
}
if ($rawPass === false) {
    $rawPass = $_ENV['MYSQLPASSWORD'] ?? $_ENV['DB_PASS'] ?? '';
}

$dbHostValue = $envHost . ($envPort !== '' ? ':' . $envPort : '');

define('DB_HOST', $dbHostValue);
define('DB_NAME', $envName);
define('DB_USER', $envUser);
define('DB_PASS', (string)$rawPass);
define('DB_CHARSET', $getEnvVal('DB_CHARSET', 'utf8mb4'));

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

define('BASE_URL', $scheme . '://' . $host . $scriptDir);

define('GOOGLE_CLIENT_ID', $getEnvVal('GOOGLE_CLIENT_ID', ''));
define('GOOGLE_CLIENT_SECRET', $getEnvVal('GOOGLE_CLIENT_SECRET', ''));
define('GOOGLE_REDIRECT_URI', BASE_URL . '/auth/googleCallback');

define('UPLOAD_DIR', dirname(__DIR__, 2) . '/public/uploads/');
define('BACKUP_DIR', dirname(__DIR__, 2) . '/backups/');