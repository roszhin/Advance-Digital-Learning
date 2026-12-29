<?php
/**
 * Faculty Notification Service
 * Sends automated email notifications to faculty members based on their personal preferences.
 */
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/mail.php';

/**
 * Notify faculty when a student completes their course
 * 
 * @param PDO $conn Database connection
 * @param int $student_id ID of the student
 * @param int $course_id ID of the course
 * @return bool True if email sent or skipped by preference, false on failure
 */
function notifyFacultyCourseCompleted($conn, $student_id, $course_id) {
    try {
        // Fetch course and faculty details + faculty notification preference
        $stmt = $conn->prepare("
            SELECT 
                c.title as course_title,
                u.id as faculty_id,
                u.name as faculty_name,
                u.email as faculty_email,
                u.notif_course
            FROM courses c
            JOIN users u ON c.faculty_id = u.id
            WHERE c.id = ?
        ");
        $stmt->execute([$course_id]);
        $course_info = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$course_info) {
            return false;
        }

        // Check if faculty has enabled this notification (notif_course == 1)
        if (empty($course_info['notif_course'])) {
            return true; // Faculty opted out
        }

        // Fetch student details
        $s_stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
        $s_stmt->execute([$student_id]);
        $student = $s_stmt->fetch(PDO::FETCH_ASSOC);
        if (!$student) {
            return false;
        }

        // Fetch completion date from enrollments
        $e_stmt = $conn->prepare("SELECT completed_at FROM enrollments WHERE student_id = ? AND course_id = ?");
        $e_stmt->execute([$student_id, $course_id]);
        $comp_date = $e_stmt->fetchColumn();
        $formatted_date = $comp_date ? date('F j, Y, g:i a', strtotime($comp_date)) : date('F j, Y, g:i a');

        // Fetch Quiz Score for this course if available
        $q_stmt = $conn->prepare("
            SELECT AVG(qr.score_percentage) as avg_score
            FROM quiz_results qr
            JOIN quizzes q ON qr.quiz_id = q.id
            JOIN videos v ON q.video_id = v.id
            WHERE qr.student_id = ? AND v.course_id = ? AND qr.is_passed = 1
        ");
        $q_stmt->execute([$student_id, $course_id]);
        $quiz_score_raw = $q_stmt->fetchColumn();
        $quiz_score_text = $quiz_score_raw !== null && $quiz_score_raw !== false 
            ? round((float)$quiz_score_raw) . '%' 
            : 'N/A';

        // Email details
        $faculty_name = htmlspecialchars($course_info['faculty_name']);
        $student_name = htmlspecialchars($student['name']);
        $course_name  = htmlspecialchars($course_info['course_title']);

        $subject = "Course Completed: {$course_info['course_title']} by {$student['name']}";
        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 12px; background-color: #ffffff;'>
            <div style='text-align: center; margin-bottom: 20px;'>
                <h2 style='color: #6D5EF6; margin-bottom: 5px;'>🎓 Course Completion Notification</h2>
                <p style='color: #666; font-size: 14px;'>Advanced Digital Learning Effectiveness Analytics</p>
            </div>
            
            <p>Dear <strong>{$faculty_name}</strong>,</p>
            <p>A student has successfully completed your course! Here are the details:</p>
            
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0; background-color: #f9f9fb; border-radius: 8px; overflow: hidden;'>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444; width: 40%;'>Student Name:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>{$student_name}</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>Course Name:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>{$course_name}</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>Completion Date:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>{$formatted_date}</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>Course Progress:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #10B981; font-weight: bold;'>100% (All Modules Completed)</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; font-weight: bold; color: #444;'>Quiz Score:</td>
                    <td style='padding: 12px 16px; color: #222; font-weight: bold;'>{$quiz_score_text}</td>
                </tr>
            </table>
            
            <p style='color: #666; font-size: 13px; margin-top: 25px;'>
                You received this email because you enabled course completion notifications in your Faculty Settings. You can adjust your preferences anytime in your Faculty dashboard.
            </p>
        </div>
        ";

        return sendMail($course_info['faculty_email'], $subject, $body);
    } catch (Exception $e) {
        error_log("notifyFacultyCourseCompleted Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Notify faculty when a student submits a review for their course
 * 
 * @param PDO $conn Database connection
 * @param int $review_id ID of the review in course_reviews
 * @return bool True if email sent or skipped by preference, false on failure
 */
function notifyFacultyReviewPosted($conn, $review_id) {
    try {
        $stmt = $conn->prepare("
            SELECT 
                r.*,
                c.title as course_title,
                u_fac.name as faculty_name,
                u_fac.email as faculty_email,
                u_fac.notif_review,
                u_stu.name as student_name
            FROM course_reviews r
            JOIN courses c ON r.course_id = c.id
            JOIN users u_fac ON r.faculty_id = u_fac.id
            JOIN users u_stu ON r.student_id = u_stu.id
            WHERE r.review_id = ?
        ");
        $stmt->execute([$review_id]);
        $review = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$review) {
            return false;
        }

        // Check if faculty has enabled this notification (notif_review == 1)
        if (empty($review['notif_review'])) {
            return true; // Faculty opted out
        }

        // Format improvement areas
        $areas_arr = json_decode($review['improvement_areas'], true);
        $areas_text = is_array($areas_arr) && !empty($areas_arr) 
            ? implode(', ', $areas_arr) 
            : 'None specified';
        
        $additional = !empty($review['additional_feedback']) 
            ? "<p style='margin: 5px 0 0 0; color: #555;'><em>\"" . htmlspecialchars($review['additional_feedback']) . "\"</em></p>" 
            : '';

        $improvement_html = htmlspecialchars($areas_text) . $additional;

        $stars = str_repeat("★", (int)$review['rating']) . str_repeat("☆", 5 - (int)$review['rating']);
        $formatted_date = date('F j, Y, g:i a', strtotime($review['review_date']));

        $faculty_name = htmlspecialchars($review['faculty_name']);
        $student_name = htmlspecialchars($review['student_name']);
        $course_name  = htmlspecialchars($review['course_title']);

        $subject = "New Course Review: {$review['course_title']} ({$review['rating']}/5 Stars)";
        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 12px; background-color: #ffffff;'>
            <div style='text-align: center; margin-bottom: 20px;'>
                <h2 style='color: #6D5EF6; margin-bottom: 5px;'>⭐ New Student Review Received</h2>
                <p style='color: #666; font-size: 14px;'>Advanced Digital Learning Effectiveness Analytics</p>
            </div>
            
            <p>Dear <strong>{$faculty_name}</strong>,</p>
            <p>A student has submitted feedback for your course. Here are the review details:</p>
            
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0; background-color: #f9f9fb; border-radius: 8px; overflow: hidden;'>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444; width: 40%;'>Student Name:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>{$student_name}</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>Course Name:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>{$course_name}</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>Rating:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #F59E0B; font-weight: bold; font-size: 16px;'>{$stars} ({$review['rating']}/5)</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>Experience:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>{$review['experience']}</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>What Helped Most:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>\"" . htmlspecialchars($review['liked_most']) . "\"</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>Learning Difficulty:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>\"" . htmlspecialchars($review['learning_difficulty']) . "\"</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; font-weight: bold; color: #444;'>Improvement Suggestions:</td>
                    <td style='padding: 12px 16px; border-bottom: 1px solid #eee; color: #222;'>{$improvement_html}</td>
                </tr>
                <tr>
                    <td style='padding: 12px 16px; font-weight: bold; color: #444;'>Date:</td>
                    <td style='padding: 12px 16px; color: #222;'>{$formatted_date}</td>
                </tr>
            </table>
            
            <p style='color: #666; font-size: 13px; margin-top: 25px;'>
                You received this email because you enabled review notifications in your Faculty Settings. You can adjust your preferences anytime in your Faculty dashboard.
            </p>
        </div>
        ";

        return sendMail($review['faculty_email'], $subject, $body);
    } catch (Exception $e) {
        error_log("notifyFacultyReviewPosted Error: " . $e->getMessage());
        return false;
    }
}
