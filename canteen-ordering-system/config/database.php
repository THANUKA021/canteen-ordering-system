<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'university_canteen');

// Create connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Site Configuration
define('SITE_URL', 'http://localhost/university_canteen');
define('CAMPUS_EMAIL_DOMAIN', '@stu.kln.ac.lk');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>