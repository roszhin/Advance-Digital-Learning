<?php
/**
 * Faculty Student Progress Export Controller
 *
 * Supports CSV and Excel (.xlsx / .xls) formats with active filter preservation.
 */

// Disable error display to avoid any text before download headers
ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/export_helper.php';
require_once __DIR__ . '/includes/progress_data.php';

$faculty_id = (int)$_SESSION['user_id'];

// Determine requested format
$format = strtolower($_GET['format'] ?? $_GET['export'] ?? 'csv');
if (!in_array($format, ['csv', 'excel', 'xlsx', 'xls'])) {
    $format = 'csv';
}

// Sanitize filter inputs
$filter_course = !empty($_GET['course_id']) ? (int)$_GET['course_id'] : null;
$filter_status = !empty($_GET['status']) && in_array($_GET['status'], ['completed', 'in_progress', 'not_started']) ? $_GET['status'] : null;

// Fetch unified real data matching faculty/students_progress.php
$progress_data = getFacultyStudentsProgressData($conn, $faculty_id, $filter_course, $filter_status);
$enrollments = $progress_data['rows'];

$headers = [
    'Student Name',
    'Student Email',
    'Course',
    'Current Module',
    'Progress',
    'Quiz Score',
    'Status',
    'Completion Date'
];

$rows = [];
foreach ($enrollments as $e) {
    $current_mod = "Module " . (int)$e['calc_mod'];
    $progress = round((float)$e['calc_progress']) . '%';
    $avg_quiz = ($e['calc_quiz'] !== null && (float)$e['calc_quiz'] > 0)
        ? round((float)$e['calc_quiz'], 1) . '%'
        : 'N/A';
    
    if ($e['calc_state'] === 'completed') {
        $status = 'Completed';
    } elseif ($e['calc_state'] === 'in_progress') {
        $status = 'In Progress';
    } else {
        $status = 'Not Started';
    }
    
    $completion_date = !empty($e['completed_at']) ? date('Y-m-d H:i', strtotime($e['completed_at'])) : '-';

    $rows[] = [
        $e['student_name'] ?? 'Unknown',
        $e['student_email'] ?? '',
        $e['course_title'] ?? '',
        $current_mod,
        $progress,
        $avg_quiz,
        $status,
        $completion_date
    ];
}

$date_str = date('Y-m-d');

if ($format === 'excel' || $format === 'xlsx' || $format === 'xls') {
    sendExcelExport("Student_Progress_{$date_str}.xlsx", $headers, $rows);
} else {
    sendCsvExport("Student_Progress_{$date_str}.csv", $headers, $rows);
}

