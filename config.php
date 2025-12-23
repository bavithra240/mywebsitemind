<?php
// config.php
// Put this file outside webroot if possible, else keep here and protect access.

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';        // change to your DB password
$DB_NAME = 'mindbloom_db';
$DB_PORT = 3306;      // change if needed

// Create mysqli connection
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($mysqli->connect_errno) {
    error_log("DB connect error: " . $mysqli->connect_error);
    die("Database connection failed.");
}

// Set charset
$mysqli->set_charset('utf8mb4');
