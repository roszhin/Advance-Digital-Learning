<?php
/**
 * Unified Student Progress Data Provider
 *
 * Provides a single source of truth for:
 * - Overall Completion Status chart
 * - Average Quiz Performance by Course chart
 * - Student Progress table
 * - CSV and Excel Exports
 */

function getFacultyStudentsProgressData(PDO $conn, int $faculty_id, ?int $filter_course = null, ?string $filter_status = null): array {
    $query = "
        SELECT e.id as enrollment_id, e.student_id, e.course_id, e.status as enrollment_status, e.enrolled_at, e.completed_at,
               u.name as student_name, u.email as student_email, u.profile_pic,
               c.title as course_title,
               (SELECT COUNT(*) FROM videos v WHERE v.course_id = e.course_id) as total_course_videos,
               (
                   SELECT COALESCE(SUM(LEAST(vp.progress_percent, 100)), 0)
                   FROM videos v
                   LEFT JOIN video_progress vp ON v.id = vp.video_id AND vp.student_id = e.student_id
                   WHERE v.course_id = e.course_id
               ) as sum_video_progress
        FROM enrollments e
        JOIN users u ON e.student_id = u.id
        JOIN courses c ON e.course_id = c.id
        WHERE c.faculty_id = ?
    ";
    $params = [$faculty_id];

    if ($filter_course) {
        $query .= " AND e.course_id = ?";
        $params[] = $filter_course;
    }

    if ($filter_status === 'completed') {
        $query .= " AND (e.status = 'completed' OR e.completed_at IS NOT NULL)";
    } elseif ($filter_status === 'in_progress') {
        $query .= " AND e.status != 'completed' AND e.completed_at IS NULL AND EXISTS (
            SELECT 1 FROM video_progress vp 
            JOIN videos v ON vp.video_id = v.id 
            WHERE vp.student_id = e.student_id AND v.course_id = e.course_id 
            AND (vp.is_completed = 1 OR vp.progress_percent > 0)
        )";
    } elseif ($filter_status === 'not_started') {
        $query .= " AND e.status != 'completed' AND e.completed_at IS NULL AND NOT EXISTS (
            SELECT 1 FROM video_progress vp 
            JOIN videos v ON vp.video_id = v.id 
            WHERE vp.student_id = e.student_id AND v.course_id = e.course_id 
            AND (vp.is_completed = 1 OR vp.progress_percent > 0)
        )";
    }

    $query .= " ORDER BY e.completed_at DESC, e.enrolled_at DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $enrollments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepared statements for quiz and module lookups
    $quiz_list_stmt = $conn->prepare("SELECT q.id as quiz_id FROM quizzes q JOIN videos v ON q.video_id = v.id WHERE v.course_id = ?");
    $latest_quiz_stmt = $conn->prepare("SELECT score_percentage FROM quiz_results WHERE quiz_id = ? AND student_id = ? ORDER BY id DESC LIMIT 1");
    $current_mod_stmt = $conn->prepare("
        SELECT COALESCE(MAX(v.video_order), 1)
        FROM video_progress vp
        JOIN videos v ON vp.video_id = v.id
        WHERE vp.student_id = ? AND v.course_id = ? AND (vp.is_completed = 1 OR vp.progress_percent > 0)
    ");

    $rows = [];
    $counts = ['completed' => 0, 'in_progress' => 0, 'not_started' => 0];
    $course_quizzes_agg = []; // course_id => ['title' => ..., 'scores' => []]

    foreach ($enrollments as $e) {
        $total_v = (int)$e['total_course_videos'];
        $sum_p = (float)$e['sum_video_progress'];

        // Determine progress & state
        if ($e['enrollment_status'] === 'completed' || !empty($e['completed_at'])) {
            $progress = 100.0;
            $state = 'completed';
        } else {
            $progress = ($total_v > 0) ? min(100.0, round($sum_p / $total_v, 1)) : 0.0;
            $state = ($progress > 0) ? 'in_progress' : 'not_started';
        }
        $counts[$state]++;

        // Current module
        $current_mod_stmt->execute([$e['student_id'], $e['course_id']]);
        $current_mod = (int)$current_mod_stmt->fetchColumn() ?: 1;

        // Quiz score
        $quiz_list_stmt->execute([$e['course_id']]);
        $c_quizzes = $quiz_list_stmt->fetchAll(PDO::FETCH_COLUMN);

        $student_scores = [];
        foreach ($c_quizzes as $qid) {
            $latest_quiz_stmt->execute([$qid, $e['student_id']]);
            $score = $latest_quiz_stmt->fetchColumn();
            if ($score !== false && $score !== null) {
                $student_scores[] = (float)$score;
            }
        }

        $avg_quiz = !empty($student_scores) ? round(array_sum($student_scores) / count($student_scores), 1) : null;

        // Aggregate for course quiz chart
        if ($avg_quiz !== null) {
            if (!isset($course_quizzes_agg[$e['course_id']])) {
                $course_quizzes_agg[$e['course_id']] = [
                    'title' => $e['course_title'],
                    'scores' => []
                ];
            }
            $course_quizzes_agg[$e['course_id']]['scores'][] = $avg_quiz;
        }

        $rows[] = array_merge($e, [
            'calc_progress' => $progress,
            'calc_state'    => $state,
            'calc_mod'      => $current_mod,
            'calc_quiz'     => $avg_quiz
        ]);
    }

    // Format quiz chart data
    $chart_labels = [];
    $chart_full_labels = [];
    $chart_data = [];

    $title_counts = array_count_values(array_column($course_quizzes_agg, 'title'));

    foreach ($course_quizzes_agg as $cid => $data) {
        $full_title = $data['title'];
        if (($title_counts[$full_title] ?? 0) > 1) {
            $full_title .= " (#$cid)";
        }
        $display_title = (mb_strlen($full_title) > 20) ? mb_substr($full_title, 0, 18) . '...' : $full_title;
        $avg_score = round(array_sum($data['scores']) / count($data['scores']), 1);

        $chart_labels[] = $display_title;
        $chart_full_labels[] = $full_title;
        $chart_data[] = $avg_score;
    }

    return [
        'rows' => $rows,
        'counts' => $counts,
        'quiz_chart' => [
            'labels' => $chart_labels,
            'full_labels' => $chart_full_labels,
            'data' => $chart_data
        ]
    ];
}
