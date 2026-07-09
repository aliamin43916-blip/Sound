<?php
/**
 * SOUND - Database configuration
 * Include in every PHP file: require_once 'config.php';
 */

$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'sound_db';

$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/functions.php';
