<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Colombo');

define('APP_NAME', 'GD Presentation Scheduler');
define('APP_TIMEZONE', 'Asia/Colombo');
// Detect the project folder automatically, including pages inside /admin and /actions.
$scriptDirectory = str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if (in_array(basename($scriptDirectory), ['admin', 'actions'], true)) {
    $scriptDirectory = dirname($scriptDirectory);
}
$detectedBasePath = rtrim($scriptDirectory, '/');
define('BASE_URL', $detectedBasePath === '' ? '' : $detectedBasePath);
define('MAX_UPLOAD_BYTES', 100 * 1024 * 1024); // 100 MB

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'gd_presentation_scheduler');
define('DB_USER', 'root');
define('DB_PASS', '');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('gd_scheduler_session');
    session_start();
}

$secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
if (PHP_VERSION_ID >= 70300) {
    // Session cookie defaults are configured before the first session is created in production.
}

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/database.php';
