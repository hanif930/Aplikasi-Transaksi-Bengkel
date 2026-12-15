<?php
// Session & Error Reporting
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting untuk kemudahan development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load Core & Config
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/App.php';

// Inisialisasi Routing App
$app = new App();
