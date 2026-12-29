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
$video_id = (int)($_POST['video_id'] ?? 0);
$course_id = (int)($_POST['course_id'] ?? 0);
$action = $_POST['action'] ?? '';
$watch_percentage = (float)($_POST['watch_percentage'] ?? 0);

if (!$video_id || !$course_id || !$action) {
    echo json_encode(['success' => false, 'error' => 'Missing data']);
    exit;
}

// Ensure a tracking record exists for this video
$stmt = $conn->prepare("SELECT id FROM student_video_tracking WHERE student_id = ? AND video_id = ? AND course_id = ?");
$stmt->execute([$student_id, $video_id, $course_id]);
$track = $stmt->fetch();

if (!$track) {
    $conn->prepare("INSERT INTO student_video_tracking (student_id, video_id, course_id, started_at) VALUES (?, ?, ?, NOW())")
         ->execute([$student_id, $video_id, $course_id]);
    $track_id = $conn->lastInsertId();
} else {
    $track_id = $track['id'];
}

// Update specific action counts
switch ($action) {
    case 'pause':
        $conn->prepare("UPDATE student_video_tracking SET pause_count = pause_count + 1 WHERE id = ?")->execute([$track_id]);
        break;
    case 'replay':
        $conn->prepare("UPDATE student_video_tracking SET replay_count = replay_count + 1 WHERE id = ?")->execute([$track_id]);
        break;
    case 'skip':
        $conn->prepare("UPDATE student_video_tracking SET skip_count = skip_count + 1 WHERE id = ?")->execute([$track_id]);
        break;
    case 'progress':
        // Update watch percentage (highest reached)
        $conn->prepare("UPDATE student_video_tracking SET watch_percentage = GREATEST(watch_percentage, ?) WHERE id = ?")->execute([$watch_percentage, $track_id]);
        break;
    case 'complete':
        $conn->prepare("UPDATE student_video_tracking SET completed_at = NOW() WHERE id = ? AND completed_at IS NULL")->execute([$track_id]);
        break;
}

echo json_encode(['success' => true]);
