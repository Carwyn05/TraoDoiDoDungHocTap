<?php

define('DB_HOST', 'localhost:33-7');
define('DB_NAME', 'TestDB');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');


define('BASE_URL', 'http://localhost/TraoDoiDoDungHocTap/public');

define('GOOGLE_CLIENT_ID', '');
define('GOOGLE_CLIENT_SECRET', '');
define('GOOGLE_REDIRECT_URI', BASE_URL . '/auth/googleCallback');
define('UPLOAD_DIR', dirname(__DIR__, 2) . '/public/uploads/');
define('BACKUP_DIR', dirname(__DIR__, 2) . '/backups/');