<?php
// Database configuration
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'tooth_impression';

// Create connection
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS);

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create database if not exists
if (!$conn->select_db($DB_NAME)) {
    $createDbSql = "CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!$conn->query($createDbSql)) {
        die('Database creation failed: ' . $conn->error);
    }
    $conn->select_db($DB_NAME);
}

// Set charset
$conn->set_charset('utf8mb4');

// Create admin_users table if not exists
$adminTableSQL = "CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role VARCHAR(30) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($adminTableSQL);

// Create appointments table if not exists
$appointmentsTableSQL = "CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    treatment VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time VARCHAR(20) NOT NULL,
    message TEXT,
    record_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conn->query($appointmentsTableSQL);

// Add appointment_date column if it doesn't exist
$alterTableSQL = "ALTER TABLE appointments ADD COLUMN IF NOT EXISTS appointment_date DATE NULL AFTER treatment";
$conn->query($alterTableSQL);

// Update existing rows to set appointment_date to the date of created_at
$updateSQL = "UPDATE appointments SET appointment_date = DATE(created_at) WHERE appointment_date IS NULL";
$conn->query($updateSQL);

// Now make it NOT NULL
$modifySQL = "ALTER TABLE appointments MODIFY COLUMN appointment_date DATE NOT NULL";
$conn->query($modifySQL);
