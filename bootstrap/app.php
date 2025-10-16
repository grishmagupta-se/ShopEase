<?php
// Start session
session_set_cookie_params([
    'lifetime' => 1800, // 24 hours in seconds
    'path' => '/',
    'domain' => '',
    'secure' => false, // Only transmit cookie over HTTPS
    'httponly' => true, // Prevent JavaScript access to session cookie
    'samesite' => 'Lax' // Prevent CSRF attacks
]);
session_start();

// Set up error handling
error_reporting(E_ALL);
ini_set('display_errors', $_ENV['APP_DEBUG'] ? '1' : '0');

// Initialize database connection
$db = new PDO(
    "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset=utf8mb4",
    $_ENV['DB_USER'],
    $_ENV['DB_PASSWORD'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
