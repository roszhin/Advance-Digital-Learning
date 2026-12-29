<?php
// Prevent redeclaring if included multiple times
if (!function_exists('trackStudentActivity')) {
    function trackStudentActivity($conn) {
        if (!isLoggedIn() || !hasRole('student')) return;
        
        $student_id = $_SESSION['user_id'];
        $now = date('Y-m-d H:i:s');
        $hour = (int)date('H');
        
        $period = 'Night';
        if ($hour >= 5 && $hour < 12) $period = 'Morning';
        elseif ($hour >= 12 && $hour < 17) $period = 'Afternoon';
        elseif ($hour >= 17 && $hour < 21) $period = 'Evening';
        
        // Find if there's an active session (last activity within 30 minutes)
        $stmt = $conn->prepare("SELECT id, login_time, last_activity FROM student_learning_sessions WHERE student_id = ? ORDER BY last_activity DESC LIMIT 1");
        $stmt->execute([$student_id]);
        $session = $stmt->fetch();
        
        if ($session) {
            $last_activity = strtotime($session['last_activity']);
            $current_time = time();
            
            // If less than 30 mins since last activity, update current session
            if (($current_time - $last_activity) < 1800) {
                $duration = $current_time - strtotime($session['login_time']);
                $update = $conn->prepare("UPDATE student_learning_sessions SET last_activity = ?, duration_seconds = ? WHERE id = ?");
                $update->execute([$now, $duration, $session['id']]);
                return;
            }
        }
        
        // Create new session if no recent active session
        $insert = $conn->prepare("INSERT INTO student_learning_sessions (student_id, login_time, last_activity, duration_seconds, active_period) VALUES (?, ?, ?, 0, ?)");
        $insert->execute([$student_id, $now, $now, $period]);
    }
}

trackStudentActivity($conn);
?>
