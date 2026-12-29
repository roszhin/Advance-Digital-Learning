<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? 'generate'; // generate, export_csv, export_excel
$type = $_GET['type'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';
$course_id = $_GET['course_id'] ?? '';
$status = $_GET['status'] ?? '';

// Build Base WHERE clause based on common filters
$where = "WHERE 1=1";
$params = [];

if (!empty($date_from)) {
    // Depending on table, the date column might be created_at or enrolled_at. We will replace this dynamically.
    $date_clause = " AND {DATE_COL} >= ?";
    $params[] = $date_from . ' 00:00:00';
} else {
    $date_clause = "";
}

if (!empty($date_to)) {
    $date_clause .= " AND {DATE_COL} <= ?";
    $params[] = $date_to . ' 23:59:59';
}

$columns = [];
$data = [];
$title = "Report";

switch ($type) {
    case 'student':
        $title = "Student Report";
        $columns = ['ID', 'Name', 'Email', 'Department', 'Status', 'Joined Date'];
        $q = "SELECT id, name, email, department, status, created_at FROM users WHERE role='student'";
        $q .= str_replace('{DATE_COL}', 'created_at', $date_clause);
        if (!empty($status)) {
            $q .= " AND status = ?";
            $params[] = $status;
        }
        $q .= " ORDER BY created_at DESC";
        $stmt = $conn->prepare($q);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_NUM);
        break;

    case 'course':
        $title = "Course Report";
        $columns = ['ID', 'Title', 'Difficulty', 'Created At'];
        $q = "SELECT id, title, difficulty, created_at FROM courses";
        // Courses table has no WHERE 1=1 initially so we add it
        $q = "SELECT id, title, difficulty, created_at FROM courses WHERE 1=1";
        $q .= str_replace('{DATE_COL}', 'created_at', $date_clause);
        $q .= " ORDER BY created_at DESC";
        $stmt = $conn->prepare($q);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_NUM);
        break;

    case 'faculty':
        $title = "Faculty Report";
        $columns = ['ID', 'Name', 'Email', 'Department', 'Joined Date'];
        $q = "SELECT id, name, email, department, created_at FROM users WHERE role='faculty'";
        $q .= str_replace('{DATE_COL}', 'created_at', $date_clause);
        $q .= " ORDER BY created_at DESC";
        $stmt = $conn->prepare($q);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_NUM);
        break;

    case 'quiz':
        $title = "Quiz Performance Report";
        $columns = ['Quiz ID', 'Student Name', 'Score %', 'Passed', 'Date'];
        $q = "SELECT qr.quiz_id, u.name, qr.score_percentage, qr.is_passed, qr.attempt_date 
              FROM quiz_results qr 
              JOIN users u ON qr.student_id = u.id 
              WHERE 1=1";
        $q .= str_replace('{DATE_COL}', 'qr.attempt_date', $date_clause);
        if (!empty($status)) { // passed/failed
            if ($status == 'passed') {
                $q .= " AND qr.is_passed = 1";
            } elseif ($status == 'failed') {
                $q .= " AND qr.is_passed = 0";
            }
        }
        $q .= " ORDER BY qr.attempt_date DESC";
        $stmt = $conn->prepare($q);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_NUM);
        // Format boolean
        foreach($data as &$row) {
            $row[3] = $row[3] ? 'Yes' : 'No';
            $row[2] = $row[2] . '%';
        }
        break;

    case 'completion':
        $title = "Course Completion Report";
        $columns = ['Enrollment ID', 'Student', 'Course', 'Status', 'Enrolled Date', 'Completed Date'];
        $q = "SELECT e.id, u.name as student_name, c.title as course_title, e.status, e.enrolled_at, e.completed_at 
              FROM enrollments e 
              JOIN users u ON e.student_id = u.id 
              JOIN courses c ON e.course_id = c.id 
              WHERE e.status = 'completed'";
        $q .= str_replace('{DATE_COL}', 'e.completed_at', $date_clause);
        if (!empty($course_id)) {
            $q .= " AND e.course_id = ?";
            $params[] = $course_id;
        }
        $q .= " ORDER BY e.completed_at DESC";
        $stmt = $conn->prepare($q);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_NUM);
        break;
        
    case 'reviews':
        $title = "Course Reviews Report";
        $columns = ['Review ID', 'Student', 'Course', 'Rating', 'Difficulty', 'Date'];
        $q = "SELECT r.review_id, u.name as student_name, c.title as course_title, r.rating, r.learning_difficulty, r.review_date 
              FROM course_reviews r 
              JOIN users u ON r.student_id = u.id 
              JOIN courses c ON r.course_id = c.id 
              WHERE 1=1";
        $q .= str_replace('{DATE_COL}', 'r.review_date', $date_clause);
        if (!empty($course_id)) {
            $q .= " AND r.course_id = ?";
            $params[] = $course_id;
        }
        $q .= " ORDER BY r.review_date DESC";
        $stmt = $conn->prepare($q);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_NUM);
        break;

    default:
        // Fallback for types that might not have a direct simple table yet or are complex (like learning_analytics)
        $title = ucfirst($type) . " Report";
        $columns = ['Notice'];
        $data = [['Detailed backend implementation for this specific module is required in api_report.php']];
        break;
}

if ($action === 'generate') {
    header('Content-Type: application/json');
    echo json_encode([
        'title' => $title,
        'columns' => $columns,
        'data' => $data,
        'count' => count($data)
    ]);
    exit();
} 
elseif ($action === 'export_csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . strtolower(str_replace(' ', '_', $title)) . '_' . date('Ymd') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, $columns);
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
} 
elseif ($action === 'export_excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . strtolower(str_replace(' ', '_', $title)) . '_' . date('Ymd') . '.xls"');
    
    echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
    echo '<head><meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8"></head>';
    echo '<body>';
    echo '<table border="1">';
    echo '<tr>';
    foreach ($columns as $col) {
        echo '<th style="background-color:#6D5EF6;color:white;">' . htmlspecialchars($col) . '</th>';
    }
    echo '</tr>';
    
    foreach ($data as $row) {
        echo '<tr>';
        foreach ($row as $cell) {
            echo '<td>' . htmlspecialchars((string)$cell) . '</td>';
        }
        echo '</tr>';
    }
    echo '</table>';
    echo '</body></html>';
    exit();
}
