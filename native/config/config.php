<?php

// ─── Database ─────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'management_user');
define('DB_PORT', 3306);

// ─── App ──────────────────────────────────────────────────────────────────────
define('UPLOAD_PATH', BASE_PATH . '/uploads/employees/');
define('UPLOAD_URL',  BASE_URL  . 'uploads/employees/');
define('MAX_UPLOAD_SIZE', 300 * 1024); // 300 KB
