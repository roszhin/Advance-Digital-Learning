<?php
/**
 * AI Behaviour Analyzer (Rule-Based Engine)
 * Analyzes student behaviour, engagement, and quiz data to generate predictive insights.
 * 
 * @future-ai This module is designed to be easily replaced by an LLM integration (OpenAI/Gemini).
 */

function analyzeLearningBehaviour($conn, $filters = []) {
    $where = [];
    $params = [];
    
    // Apply filters
    if (!empty($filters['course_id'])) {
        $where[] = "course_id = ?";
        $params[] = $filters['course_id'];
    }
    if (!empty($filters['faculty_id'])) {
        // Assume we join with courses to check faculty
        $where[] = "course_id IN (SELECT id FROM courses WHERE faculty_id = ?)";
        $params[] = $filters['faculty_id'];
    }
    if (!empty($filters['department'])) {
        $where[] = "student_id IN (SELECT id FROM users WHERE department = ?)";
        $params[] = $filters['department'];
    }
    if (!empty($filters['student_id'])) {
        $where[] = "student_id = ?";
        $params[] = $filters['student_id'];
    }
    
    $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
    $whereClauseSession = !empty($where) ? str_replace('course_id', '1=1', $whereClause) : ''; // Sessions don't have course_id
    
    // 1. Total Learning Hours
    $stmt = $conn->prepare("SELECT SUM(duration_seconds) FROM student_module_progress $whereClause");
    $stmt->execute($params);
    $total_duration_sec = (int)$stmt->fetchColumn();
    $total_learning_hours = round($total_duration_sec / 3600, 1);
    
    // 2. Quiz Analytics
    $stmt = $conn->prepare("SELECT AVG(score_percentage) as avg_score, AVG(attempt_number) as avg_attempts FROM student_quiz_analytics $whereClause");
    $stmt->execute($params);
    $quizStats = $stmt->fetch();
    $avg_quiz_score = round((float)$quizStats['avg_score'], 1);
    $avg_quiz_attempts = round((float)$quizStats['avg_attempts'], 1);
    
    // 3. Module Difficulty & Drop-offs
    $stmt = $conn->prepare("
        SELECT module_type, module_id, AVG(duration_seconds) as avg_duration, COUNT(*) as attempts
        FROM student_module_progress 
        $whereClause 
        GROUP BY module_type, module_id 
        ORDER BY avg_duration DESC LIMIT 1
    ");
    $stmt->execute($params);
    $most_difficult = $stmt->fetch();
    
    // 4. Video Analytics
    $stmt = $conn->prepare("
        SELECT SUM(pause_count) as total_pauses, SUM(replay_count) as total_replays, AVG(watch_percentage) as avg_watch
        FROM student_video_tracking $whereClause
    ");
    $stmt->execute($params);
    $videoStats = $stmt->fetch();
    
    // 5. Engagement (Sessions)
    // For engagement we just look at the students involved in these courses
    $engStmt = $conn->prepare("SELECT AVG(duration_seconds) as avg_session, COUNT(*) as total_sessions FROM student_learning_sessions");
    $engStmt->execute();
    $engStats = $engStmt->fetch();
    
    // 6. Review Sentiment (if course specific)
    $avg_rating = 0;
    if (!empty($filters['course_id'])) {
        $rtg = $conn->prepare("SELECT AVG(rating) FROM course_reviews WHERE course_id = ?");
        $rtg->execute([$filters['course_id']]);
        $avg_rating = (float)$rtg->fetchColumn();
    } else {
        $rtg = $conn->query("SELECT AVG(rating) FROM course_reviews");
        $avg_rating = (float)$rtg->fetchColumn();
    }
    
    // Calculate Final Learning Effectiveness Score (1-100)
    // Weights: Quiz (30%), Engagement (20%), Study Consistency (20%), Rating (20%), Completion (10%)
    $quiz_factor = ($avg_quiz_score / 100) * 30;
    $engagement_factor = min(($engStats['avg_session'] / 1800) * 20, 20); // cap at 20 (assuming 30min avg is max expected)
    $rating_factor = ($avg_rating / 5) * 20;
    $watch_factor = ($videoStats['avg_watch'] / 100) * 20;
    $completion_factor = 8; // placeholder for completion rate calculation
    
    $effectiveness_score = round($quiz_factor + $engagement_factor + $rating_factor + $watch_factor + $completion_factor);
    
    $effectiveness_label = 'Poor';
    if ($effectiveness_score >= 90) $effectiveness_label = 'Excellent';
    elseif ($effectiveness_score >= 75) $effectiveness_label = 'Good';
    elseif ($effectiveness_score >= 60) $effectiveness_label = 'Average';
    elseif ($effectiveness_score >= 40) $effectiveness_label = 'Needs Improvement';
    
    // Generate AI Insights & Predictions
    $insights = [];
    $predictions = [];
    
    // Rule-based insights
    if ($most_difficult && $most_difficult['avg_duration'] > 1800) { // Over 30 mins on a module
        $insights[] = "Students spend an unusually long time on Module ID " . $most_difficult['module_id'] . ". Recommendation: Consider splitting this module into two shorter lessons to reduce cognitive load.";
    }
    
    if ($videoStats['total_replays'] > ($videoStats['total_pauses'] * 2)) {
        $insights[] = "High replay frequency detected across videos. Recommendation: Provide additional practical examples or supplementary reading materials for these concepts.";
    }
    
    if ($avg_quiz_attempts > 1.5) {
        $insights[] = "Students require multiple attempts (Avg: {$avg_quiz_attempts}) to pass quizzes. Recommendation: Review the alignment between course content and quiz difficulty.";
    }
    
    if ($videoStats['avg_watch'] < 60 && $videoStats['avg_watch'] > 0) {
        $insights[] = "Average video watch percentage is dangerously low (" . round($videoStats['avg_watch']) . "%). Recommendation: Increase engagement by adding interactive elements or shortening video lengths.";
    }
    
    if (empty($insights)) {
        $insights[] = "Learning behaviour is steady. No critical anomalies detected in student engagement or quiz performance.";
    }
    
    // Predictions
    $dropout_risk = max(0, 100 - $effectiveness_score - 10);
    $completion_prob = min(100, $effectiveness_score + 15);
    
    $predictions = [
        'dropout_risk' => $dropout_risk . '%',
        'completion_probability' => $completion_prob . '%',
        'expected_quiz_performance' => round($avg_quiz_score) . '%',
        'engagement_score' => round(($engagement_factor/20)*100) . '/100',
        'satisfaction_score' => round(($rating_factor/20)*100) . '/100',
    ];
    
    return [
        'total_learning_hours' => $total_learning_hours,
        'avg_quiz_score' => $avg_quiz_score,
        'avg_quiz_attempts' => $avg_quiz_attempts,
        'most_difficult_module' => $most_difficult ? ucfirst($most_difficult['module_type']) . " " . $most_difficult['module_id'] : 'N/A',
        'video_avg_watch' => round((float)$videoStats['avg_watch'], 1),
        'total_replays' => (int)$videoStats['total_replays'],
        'effectiveness_score' => $effectiveness_score,
        'effectiveness_label' => $effectiveness_label,
        'insights' => $insights,
        'predictions' => $predictions
    ];
}
?>
