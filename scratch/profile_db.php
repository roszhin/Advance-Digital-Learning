<?php
require 'c:/xampp/htdocs/Advanced-Digital-Learning/config/database.php';

$queries = [
    // Personal Info
    "ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN dob DATE DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN gender ENUM('Male', 'Female', 'Other', 'Prefer not to say') DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN address VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN city VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN state VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN country VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN pin_code VARCHAR(20) DEFAULT NULL",
    
    // Professional Info
    "ALTER TABLE users ADD COLUMN designation VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN qualification VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN experience VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN specialization VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN office_hours VARCHAR(100) DEFAULT NULL",
    
    // Bio & Links
    "ALTER TABLE users ADD COLUMN bio VARCHAR(255) DEFAULT NULL", // Short tagline
    "ALTER TABLE users ADD COLUMN about_me TEXT DEFAULT NULL", // Max 1000 chars
    "ALTER TABLE users ADD COLUMN linkedin VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN github VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN portfolio VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN website VARCHAR(255) DEFAULT NULL",
    
    // Notifications
    "ALTER TABLE users ADD COLUMN notif_email BOOLEAN DEFAULT 1",
    "ALTER TABLE users ADD COLUMN notif_course BOOLEAN DEFAULT 1",
    "ALTER TABLE users ADD COLUMN notif_review BOOLEAN DEFAULT 1",
    "ALTER TABLE users ADD COLUMN notif_system BOOLEAN DEFAULT 1",
    
    // Security tracking
    "ALTER TABLE users ADD COLUMN last_login TIMESTAMP NULL DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN last_password_change TIMESTAMP NULL DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN session_token VARCHAR(64) DEFAULT NULL"
];

foreach ($queries as $query) {
    try {
        $conn->exec($query);
        echo "Success: " . substr($query, 18, 40) . "\n";
    } catch (PDOException $e) {
        // Ignore duplicate column errors
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            echo "Skipped (exists): " . substr($query, 18, 40) . "\n";
        } else {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
}
echo "Database updates complete.\n";
?>
