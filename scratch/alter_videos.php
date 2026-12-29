<?php
require 'c:/xampp/htdocs/Advanced-Digital-Learning/config/database.php';

try {
    $conn->exec("ALTER TABLE videos ADD COLUMN video_type ENUM('local', 'external', 'youtube') DEFAULT 'local' AFTER duration");
    echo "Added video_type column.\n";
} catch (PDOException $e) {
    echo "video_type column might already exist: " . $e->getMessage() . "\n";
}

try {
    $conn->exec("ALTER TABLE videos ADD COLUMN thumbnail VARCHAR(255) NULL AFTER video_type");
    echo "Added thumbnail column.\n";
} catch (PDOException $e) {
    echo "thumbnail column might already exist: " . $e->getMessage() . "\n";
}

// Convert existing external URLs to video_type = 'external'
$conn->exec("UPDATE videos SET video_type = 'external' WHERE file_path LIKE 'http%'");
echo "Updated existing external video types.\n";
