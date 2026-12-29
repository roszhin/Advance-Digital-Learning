<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid method']);
    exit;
}

$student_id = $_SESSION['user_id'];
$course_id = (int)($_POST['course_id'] ?? 0);
$module_type = $_POST['module_type'] ?? ''; // 'video' or 'quiz'
$module_id = (int)($_POST['module_id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!$course_id || !$module_type || !$module_id || !$action) {
    echo json_encode(['success' => false, 'error' => 'Missing data']);
    exit;
}

// Find existing open session for this module
$stmt = $conn->prepare("SELECT id, start_time FROM student_module_progress WHERE student_id = ? AND course_id = ? AND module_type = ? AND module_id = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$student_id, $course_id, $module_type, $module_id]);
$track = $stmt->fetch();

$now = date('Y-m-d H:i:s');

if ($action === 'start') {
    // Start a new module session if no active one within the last 5 mins
    if (!$track || (time() - strtotime($track['end_time'] ?? $track['start_time'])) > 300) {
        $conn->prepare("INSERT INTO student_module_progress (student_id, course_id, module_type, module_id, start_time, end_time, duration_seconds) VALUES (?, ?, ?, ?, ?, ?, 0)")
             ->execute([$student_id, $course_id, $module_type, $module_id, $now, $now]);
    }
} elseif ($action === 'ping' || $action === 'end') {
    // Update end time and duration
    if ($track) {
        $duration = time() - strtotime($track['start_time']);
        $conn->prepare("UPDATE student_module_progress SET end_time = ?, duration_seconds = ? WHERE id = ?")
             ->execute([$now, $duration, $track['id']]);
    }
}

echo json_encode(['success' => true]);
