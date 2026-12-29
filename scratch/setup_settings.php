<?php
require 'c:/xampp/htdocs/Advanced-Digital-Learning/config/database.php';

$sql = "CREATE TABLE IF NOT EXISTS system_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->exec($sql);

$stmt = $conn->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'allow_video_skip'");
$stmt->execute();
if (!$stmt->fetch()) {
    $conn->exec("INSERT INTO system_settings (setting_key, setting_value) VALUES ('allow_video_skip', '0')");
}

echo "Database updated.\n";
