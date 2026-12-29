<?php
require 'c:/xampp/htdocs/Advanced-Digital-Learning/config/database.php';

$queries = [
    "CREATE TABLE IF NOT EXISTS video_sources (
        id INT AUTO_INCREMENT PRIMARY KEY,
        video_id INT NOT NULL,
        quality ENUM('auto', '1080p', '720p', '480p', '360p') NOT NULL,
        file_path VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE
    )",
    
    "CREATE TABLE IF NOT EXISTS video_subtitles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        video_id INT NOT NULL,
        language VARCHAR(50) NOT NULL,
        file_path VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE
    )",
    
    "CREATE TABLE IF NOT EXISTS student_video_notes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        video_id INT NOT NULL,
        timestamp_seconds INT NOT NULL,
        note_text TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE
    )",
    
    "CREATE TABLE IF NOT EXISTS student_video_bookmarks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        video_id INT NOT NULL,
        timestamp_seconds INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE
    )",
    
    // Create system_settings table if it doesn't exist (it should, but just in case)
    "CREATE TABLE IF NOT EXISTS system_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value VARCHAR(255) NOT NULL
    )",
    
    // Insert new settings
    "INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES ('allow_playback_speed', '1')",
    "INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES ('allow_downloads', '0')",
    "INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES ('min_watch_percentage', '95')"
];

foreach ($queries as $query) {
    try {
        $conn->exec($query);
        echo "Success: " . substr($query, 0, 50) . "...\n";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
echo "Database updates complete.\n";
?>
