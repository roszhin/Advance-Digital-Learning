<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit(json_encode(['error' => 'Unauthorized']));
}

$student_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$video_id = (int)($_POST['video_id'] ?? 0);
$time = (int)($_POST['time'] ?? 0);

if (!$video_id) {
    exit(json_encode(['error' => 'Missing video_id']));
}

header('Content-Type: application/json');

try {
    if ($action === 'add_note') {
        $text = trim($_POST['text'] ?? '');
        if ($text) {
            $stmt = $conn->prepare("INSERT INTO student_video_notes (student_id, video_id, timestamp_seconds, note_text) VALUES (?, ?, ?, ?)");
            $stmt->execute([$student_id, $video_id, $time, $text]);
            echo json_encode(['success' => true, 'id' => $conn->lastInsertId()]);
        }
    } 
    elseif ($action === 'add_bookmark') {
        $stmt = $conn->prepare("INSERT INTO student_video_bookmarks (student_id, video_id, timestamp_seconds) VALUES (?, ?, ?)");
        $stmt->execute([$student_id, $video_id, $time]);
        echo json_encode(['success' => true, 'id' => $conn->lastInsertId()]);
    }
    elseif ($action === 'delete_note') {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("DELETE FROM student_video_notes WHERE id = ? AND student_id = ?");
        $stmt->execute([$id, $student_id]);
        echo json_encode(['success' => true]);
    }
    elseif ($action === 'delete_bookmark') {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("DELETE FROM student_video_bookmarks WHERE id = ? AND student_id = ?");
        $stmt->execute([$id, $student_id]);
        echo json_encode(['success' => true]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
