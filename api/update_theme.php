<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$theme = $_POST['theme'] ?? '';
$valid_themes = ['light', 'dark', 'system'];

if (!in_array($theme, $valid_themes)) {
    echo json_encode(['success' => false, 'error' => 'Invalid theme']);
    exit();
}

$user_role = $_SESSION['role'] ?? '';
if ($user_role === 'student') {
    $stmt_check = $conn->query("SELECT setting_value FROM system_settings WHERE setting_key = 'allow_theme_selection'");
    $allow_theme = $stmt_check->fetchColumn();
    if ($allow_theme === '0') {
        echo json_encode(['success' => false, 'error' => 'Theme selection is currently disabled for students.']);
        exit();
    }
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE users SET theme = ? WHERE id = ?");
$stmt->execute([$theme, $user_id]);

$_SESSION['user_theme'] = $theme;

echo json_encode(['success' => true, 'theme' => $theme]);
exit();
