<?php
/*
 * Database Configuration
 *
 * This file contains the configuration settings for the database connection.
 * It uses PDO for a secure connection and sets error reporting to exceptions.
 */

// Database credentials
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'ers_db');

// Google Maps API Key - Replace with your actual key
define('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY_HERE');

// Establish a database connection using PDO
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    // Set the PDO error mode to exception to catch and display errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    // Terminate script execution if connection fails
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>
