<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$student_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch current user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$student_id]);
$user = $stmt->fetch();

// 1. Calculate Average Score from Quizzes
$score_stmt = $conn->prepare("SELECT AVG(score_percentage) FROM quiz_results WHERE student_id = ? AND is_passed = 1");
$score_stmt->execute([$student_id]);
$avg_score_raw = $score_stmt->fetchColumn();
$avg_score = $avg_score_raw !== null ? round((float)$avg_score_raw) . '%' : '0%';

// 2. Calculate Hours Learned from Sessions (with fallback to student_module_progress if recorded there)
$hours_stmt = $conn->prepare("SELECT SUM(duration_seconds) FROM student_learning_sessions WHERE student_id = ?");
$hours_stmt->execute([$student_id]);
$total_sec = (int)$hours_stmt->fetchColumn();
if ($total_sec === 0) {
    $mod_dur_stmt = $conn->prepare("SELECT SUM(duration_seconds) FROM student_module_progress WHERE student_id = ?");
    $mod_dur_stmt->execute([$student_id]);
    $total_sec = (int)$mod_dur_stmt->fetchColumn();
}
$hours = floor($total_sec / 3600);
$minutes = floor(($total_sec % 3600) / 60);
$hours_learned = $total_sec > 0 ? "{$hours}h {$minutes}m" : '0h 0m';

// 3. Calculate Courses Done
$courses_stmt = $conn->prepare("SELECT COUNT(*) FROM enrollments WHERE student_id = ? AND status = 'completed'");
$courses_stmt->execute([$student_id]);
$courses_done = (int)$courses_stmt->fetchColumn();

// 4. Dynamic Certificate Count
$cert_count_stmt = $conn->prepare("SELECT COUNT(*) FROM certificates WHERE student_id = ?");
$cert_count_stmt->execute([$student_id]);
$cert_count = (int)$cert_count_stmt->fetchColumn();
$cert_badge_text = $cert_count === 1 ? "1 Cert" : "{$cert_count} Certs";

// 5. Dynamic Ranking / Percentile Calculation
$activity_check = $conn->prepare("
    SELECT 
        (SELECT COUNT(*) FROM quiz_results WHERE student_id = ?) as quiz_count,
        (SELECT COUNT(*) FROM enrollments WHERE student_id = ? AND status = 'completed') as completed_courses,
        (SELECT COUNT(*) FROM certificates WHERE student_id = ?) as cert_count
");
$activity_check->execute([$student_id, $student_id, $student_id]);
$my_act = $activity_check->fetch();
$has_activity = ($my_act['quiz_count'] > 0 || $my_act['completed_courses'] > 0 || $my_act['cert_count'] > 0);

if (!$has_activity) {
    $ranking_badge_text = "Not Ranked";
} else {
    $all_students_perf = $conn->query("
        SELECT 
            u.id,
            COALESCE(AVG(qr.score_percentage), 0) as avg_score,
            COUNT(qr.id) as quiz_count,
            (SELECT COUNT(*) FROM enrollments e WHERE e.student_id = u.id AND e.status = 'completed') as completed_courses,
            (SELECT COUNT(*) FROM certificates c WHERE c.student_id = u.id) as cert_count
        FROM users u
        LEFT JOIN quiz_results qr ON u.id = qr.student_id AND qr.is_passed = 1
        WHERE u.role = 'student'
        GROUP BY u.id
    ")->fetchAll();

    $scores = [];
    $active_count = 0;
    foreach ($all_students_perf as $sp) {
        $is_act = ($sp['quiz_count'] > 0 || $sp['completed_courses'] > 0 || $sp['cert_count'] > 0);
        if ($is_act) {
            $active_count++;
        }
        $comp_score = ($sp['avg_score'] * 0.7) + min(30, ($sp['completed_courses'] * 10) + ($sp['cert_count'] * 5));
        $scores[$sp['id']] = $comp_score;
    }

    $total_students = count($all_students_perf);
    if ($total_students < 2) {
        $ranking_badge_text = "Ranking unavailable";
    } else {
        arsort($scores);
        $rank = 1;
        foreach ($scores as $s_id => $sc) {
            if ($s_id == $student_id) {
                break;
            }
            $rank++;
        }
        $cohort_size = max($total_students, 2);
        $percentile = round(($rank / $cohort_size) * 100);
        
        if ($percentile <= 5) {
            $ranking_badge_text = "Top 5%";
        } elseif ($percentile <= 10) {
            $ranking_badge_text = "Top 10%";
        } elseif ($percentile <= 25) {
            $ranking_badge_text = "Top 25%";
        } elseif ($percentile <= 50) {
            $ranking_badge_text = "Top 50%";
        } else {
            $ranking_badge_text = "Top " . min(100, ceil($percentile / 10) * 10) . "%";
        }
    }
}

// 6. Dynamic Achievements Engine
$achievements = [];

// A. Certificates Earned
$cert_ach_stmt = $conn->prepare("
    SELECT c.id, c.issue_date, c.created_at, co.title as course_title 
    FROM certificates c 
    JOIN courses co ON c.course_id = co.id 
    WHERE c.student_id = ? 
    ORDER BY c.issue_date DESC
");
$cert_ach_stmt->execute([$student_id]);
$certs_list = $cert_ach_stmt->fetchAll();
foreach ($certs_list as $cert) {
    $ach_date = !empty($cert['issue_date']) ? $cert['issue_date'] : $cert['created_at'];
    $achievements[] = [
        'title' => 'Certificate Earned',
        'description' => 'Earned certificate in ' . $cert['course_title'],
        'date' => $ach_date,
        'icon' => 'fas fa-certificate',
        'bg_class' => 'bg-info bg-opacity-10 text-info'
    ];
}

// B. Courses Completed
$course_ach_stmt = $conn->prepare("
    SELECT e.id, e.completed_at, e.enrolled_at, c.title as course_title 
    FROM enrollments e 
    JOIN courses c ON e.course_id = c.id 
    WHERE e.student_id = ? AND e.status = 'completed' 
    ORDER BY e.completed_at DESC
");
$course_ach_stmt->execute([$student_id]);
$completed_courses_list = $course_ach_stmt->fetchAll();
foreach ($completed_courses_list as $cc) {
    $ach_date = !empty($cc['completed_at']) ? $cc['completed_at'] : $cc['enrolled_at'];
    $achievements[] = [
        'title' => 'Course Completed',
        'description' => 'Completed ' . $cc['course_title'],
        'date' => $ach_date,
        'icon' => 'fas fa-graduation-cap',
        'bg_class' => 'bg-success bg-opacity-10 text-success'
    ];
}

// C. Multiple Courses Completed Milestone (if >= 2)
if (count($completed_courses_list) >= 2) {
    $latest_cc_date = !empty($completed_courses_list[0]['completed_at']) ? $completed_courses_list[0]['completed_at'] : $completed_courses_list[0]['enrolled_at'];
    $achievements[] = [
        'title' => 'Multiple Courses Completed',
        'description' => 'Finished ' . count($completed_courses_list) . ' full courses',
        'date' => $latest_cc_date,
        'icon' => 'fas fa-award',
        'bg_class' => 'bg-purple-light text-purple-primary'
    ];
}

// D. Perfect Quiz Scores (100%)
$perfect_stmt = $conn->prepare("
    SELECT qr.id, qr.score_percentage, qr.attempt_date, v.title as video_title, c.title as course_title
    FROM quiz_results qr
    JOIN quizzes q ON qr.quiz_id = q.id
    LEFT JOIN videos v ON q.video_id = v.id
    LEFT JOIN courses c ON v.course_id = c.id
    WHERE qr.student_id = ? AND qr.score_percentage = 100
    ORDER BY qr.attempt_date DESC
");
$perfect_stmt->execute([$student_id]);
$perfect_quizzes = $perfect_stmt->fetchAll();
$seen_perfect_quizzes = [];
foreach ($perfect_quizzes as $pq) {
    $q_name = !empty($pq['video_title']) ? $pq['video_title'] : (!empty($pq['course_title']) ? $pq['course_title'] : 'Module');
    if (!isset($seen_perfect_quizzes[$q_name])) {
        $seen_perfect_quizzes[$q_name] = true;
        $achievements[] = [
            'title' => 'Perfect Score',
            'description' => 'Scored 100% on ' . $q_name . ' Quiz',
            'date' => $pq['attempt_date'],
            'icon' => 'fas fa-star',
            'bg_class' => 'bg-warning bg-opacity-10 text-warning'
        ];
    }
}

// E. High Quiz Scores (>= 90% and < 100%)
$high_stmt = $conn->prepare("
    SELECT qr.id, qr.score_percentage, qr.attempt_date, v.title as video_title, c.title as course_title
    FROM quiz_results qr
    JOIN quizzes q ON qr.quiz_id = q.id
    LEFT JOIN videos v ON q.video_id = v.id
    LEFT JOIN courses c ON v.course_id = c.id
    WHERE qr.student_id = ? AND qr.score_percentage >= 90 AND qr.score_percentage < 100
    ORDER BY qr.attempt_date DESC
");
$high_stmt->execute([$student_id]);
$high_quizzes = $high_stmt->fetchAll();
$seen_high_quizzes = [];
foreach ($high_quizzes as $hq) {
    $q_name = !empty($hq['video_title']) ? $hq['video_title'] : (!empty($hq['course_title']) ? $hq['course_title'] : 'Module');
    if (!isset($seen_high_quizzes[$q_name])) {
        $seen_high_quizzes[$q_name] = true;
        $achievements[] = [
            'title' => 'High Quiz Score',
            'description' => 'Scored ' . round($hq['score_percentage']) . '% on ' . $q_name . ' Quiz',
            'date' => $hq['attempt_date'],
            'icon' => 'fas fa-check-double',
            'bg_class' => 'bg-primary bg-opacity-10 text-primary'
        ];
    }
}

// F. Fast Learner: Completed 5 modules within a 7-day window
$mod_dates_stmt = $conn->prepare("
    SELECT updated_at as comp_date FROM video_progress WHERE student_id = ? AND is_completed = 1
    UNION ALL
    SELECT attempt_date as comp_date FROM quiz_results WHERE student_id = ? AND is_passed = 1
    ORDER BY comp_date ASC
");
$mod_dates_stmt->execute([$student_id, $student_id]);
$mod_dates = $mod_dates_stmt->fetchAll(PDO::FETCH_COLUMN);

$fast_learner_date = null;
if (count($mod_dates) >= 5) {
    for ($i = 0; $i <= count($mod_dates) - 5; $i++) {
        $start_ts = strtotime($mod_dates[$i]);
        $end_ts = strtotime($mod_dates[$i + 4]);
        if (($end_ts - $start_ts) <= (7 * 86400) && $end_ts >= $start_ts) {
            $fast_learner_date = $mod_dates[$i + 4];
            break;
        }
    }
}

if ($fast_learner_date) {
    $achievements[] = [
        'title' => 'Fast Learner',
        'description' => 'Completed 5 modules in a week',
        'date' => $fast_learner_date,
        'icon' => 'fas fa-trophy',
        'bg_class' => 'bg-warning bg-opacity-10 text-warning'
    ];
}

// G. AI Enthusiast: Verified only if student completed an AI/ML course or scored >= 85% on an AI/ML quiz
$ai_course_stmt = $conn->prepare("
    SELECT e.completed_at, c.title 
    FROM enrollments e 
    JOIN courses c ON e.course_id = c.id 
    LEFT JOIN categories cat ON c.category_id = cat.id 
    WHERE e.student_id = ? AND e.status = 'completed'
      AND (c.title LIKE '%AI%' OR c.title LIKE '%ML%' OR c.title LIKE '%Machine Learning%' OR c.title LIKE '%Neural%' OR cat.name LIKE '%Data Science%' OR cat.name LIKE '%AI%')
    ORDER BY e.completed_at DESC LIMIT 1
");
$ai_course_stmt->execute([$student_id]);
$ai_course = $ai_course_stmt->fetch();

$ai_quiz_stmt = $conn->prepare("
    SELECT qr.attempt_date, qr.score_percentage, c.title as course_title, v.title as video_title
    FROM quiz_results qr
    JOIN quizzes q ON qr.quiz_id = q.id
    JOIN videos v ON q.video_id = v.id
    JOIN courses c ON v.course_id = c.id
    LEFT JOIN categories cat ON c.category_id = cat.id
    WHERE qr.student_id = ? AND qr.score_percentage >= 85
      AND (c.title LIKE '%AI%' OR c.title LIKE '%ML%' OR c.title LIKE '%Machine Learning%' OR c.title LIKE '%Neural%' OR cat.name LIKE '%Data Science%' OR cat.name LIKE '%AI%')
    ORDER BY qr.attempt_date DESC LIMIT 1
");
$ai_quiz_stmt->execute([$student_id]);
$ai_quiz = $ai_quiz_stmt->fetch();

if ($ai_course) {
    $achievements[] = [
        'title' => 'AI Enthusiast',
        'description' => 'Completed ' . $ai_course['title'],
        'date' => $ai_course['completed_at'] ?: date('Y-m-d H:i:s'),
        'icon' => 'fas fa-brain',
        'bg_class' => 'bg-primary bg-opacity-10 text-primary'
    ];
} elseif ($ai_quiz) {
    $achievements[] = [
        'title' => 'AI Enthusiast',
        'description' => 'High score on ' . ($ai_quiz['video_title'] ?: $ai_quiz['course_title']) . ' Quiz',
        'date' => $ai_quiz['attempt_date'],
        'icon' => 'fas fa-brain',
        'bg_class' => 'bg-primary bg-opacity-10 text-primary'
    ];
}

// H. Learning Milestone: >= 1 hour of learning
if ($total_sec >= 3600) {
    $latest_session_stmt = $conn->prepare("SELECT last_activity FROM student_learning_sessions WHERE student_id = ? ORDER BY last_activity DESC LIMIT 1");
    $latest_session_stmt->execute([$student_id]);
    $ls_date = $latest_session_stmt->fetchColumn();
    $h_count = floor($total_sec / 3600);
    $achievements[] = [
        'title' => 'Learning Milestone',
        'description' => "Completed {$h_count}+ hours of learning",
        'date' => $ls_date ?: date('Y-m-d H:i:s'),
        'icon' => 'fas fa-fire',
        'bg_class' => 'bg-danger bg-opacity-10 text-danger'
    ];
}

// Sort achievements by date DESC (newest first)
usort($achievements, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});

// Deduplicate identical achievements
$unique_achievements = [];
$seen_ach = [];
foreach ($achievements as $ach) {
    $k = $ach['title'] . '|' . $ach['description'];
    if (!isset($seen_ach[$k])) {
        $seen_ach[$k] = true;
        $unique_achievements[] = $ach;
    }
}

$recent_achievements = array_slice($unique_achievements, 0, 8);

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password']; // optional
    $profile_pic = $user['profile_pic']; // default to existing
    
    // Handle file upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($ext), $allowed)) {
            $profile_pic = time() . '_' . rand(1000,9999) . '.' . $ext;
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], __DIR__ . "/../uploads/profile/" . $profile_pic);
            $_SESSION['profile_pic'] = $profile_pic; // Update session
        } else {
            $error = "Invalid image format. Only JPG, PNG, GIF are allowed.";
        }
    }
    
    if (empty($error)) {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, password=?, profile_pic=? WHERE id=?");
            $stmt->execute([$name, $phone, $hashed_password, $profile_pic, $student_id]);
        } else {
            $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, profile_pic=? WHERE id=?");
            $stmt->execute([$name, $phone, $profile_pic, $student_id]);
        }
        
        $_SESSION['name'] = $name; // Update session
        $success = "Profile updated successfully!";
        
        // Refresh user data
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$student_id]);
        $user = $stmt->fetch();
    }
}
?>

<div class="d-flex">
    <?php require_once 'includes/sidebar.php'; ?>
    
    <div class="main-content flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0">My Profile</h3>
                <p class="text-secondary small">Manage your personal information and learning preferences.</p>
            </div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger rounded-3 border-0 bg-danger bg-opacity-10 text-danger"><i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success rounded-3 border-0 bg-success bg-opacity-10 text-success"><i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Left Column: Profile Card & Badges -->
            <div class="col-lg-4" data-aos="fade-up">
                <!-- Profile Identity Card -->
                <div class="card border-0 mb-4 text-center">
                    <div class="card-body py-5">
                        <div class="position-relative d-inline-block mb-3">
                            <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($user['profile_pic']) ?>" class="rounded-circle shadow-sm" width="130" height="130" style="object-fit: cover; border: 4px solid var(--purple-light);" onerror="this.onerror=null; this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'" id="preview_img">
                            <span class="position-absolute bottom-0 end-0 bg-success text-white border border-white rounded-circle p-1" style="width:20px; height:20px; right: 10px; bottom: 10px;" title="Online"></span>
                        </div>
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?></h4>
                        <p class="text-secondary mb-3"><?= htmlspecialchars($user['department'] ?? 'Student') ?> • <?= htmlspecialchars($user['college'] ?? 'University') ?></p>
                        
                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <span class="badge bg-purple-light text-purple-primary py-2 px-3 rounded-pill"><i class="fas fa-star me-1"></i> <?= htmlspecialchars($ranking_badge_text) ?></span>
                            <span class="badge bg-purple-light text-purple-primary py-2 px-3 rounded-pill"><i class="fas fa-certificate me-1"></i> <?= htmlspecialchars($cert_badge_text) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Skills & Achievements -->
                <div class="card border-0 mb-4">
                    <div class="card-header bg-transparent">
                        <h6 class="mb-0 fw-bold">Recent Achievements</h6>
                    </div>
                    <div class="card-body p-0" style="max-height: 460px; overflow-y: auto;">
                        <?php if (empty($recent_achievements)): ?>
                            <div class="text-center py-4 px-3">
                                <div class="mb-2"><i class="fas fa-award fa-2x text-secondary opacity-50"></i></div>
                                <h6 class="fw-bold mb-1">No achievements yet</h6>
                                <p class="text-secondary small mb-0">Complete courses, quizzes and learning activities to earn achievements.</p>
                            </div>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($recent_achievements as $ach): ?>
                                    <li class="list-group-item bg-transparent d-flex align-items-center py-3 border-0">
                                        <div class="<?= htmlspecialchars($ach['bg_class']) ?> rounded p-2 me-3"><i class="<?= htmlspecialchars($ach['icon']) ?>"></i></div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 fw-bold fs-6"><?= htmlspecialchars($ach['title']) ?></h6>
                                            <small class="text-secondary"><?= htmlspecialchars($ach['description']) ?></small>
                                        </div>
                                        <span class="text-muted small ms-2 text-nowrap"><?= date('F j', strtotime($ach['date'])) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Edit Form & Stats -->
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                
                <!-- Quick Stats Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 text-center py-4">
                            <h2 class="text-purple-primary fw-bold mb-1"><?= $avg_score ?></h2>
                            <p class="text-secondary small mb-0 fw-bold text-uppercase">Avg Score</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 text-center py-4">
                            <h2 class="text-purple-primary fw-bold mb-1"><?= $hours_learned ?></h2>
                            <p class="text-secondary small mb-0 fw-bold text-uppercase">Hours Learned</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 text-center py-4">
                            <h2 class="text-purple-primary fw-bold mb-1"><?= $courses_done ?></h2>
                            <p class="text-secondary small mb-0 fw-bold text-uppercase">Courses Done</p>
                        </div>
                    </div>
                </div>

                <!-- Settings Form -->
                <div class="card border-0">
                    <div class="card-header bg-transparent d-flex justify-content-between align-items-center border-bottom">
                        <h6 class="mb-0 fw-bold">Profile Settings</h6>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="" enctype="multipart/form-data" class="row g-4">
                            <input type="hidden" name="update_profile" value="1">
                            
                            <!-- Hidden File Input for Avatar -->
                            <input type="file" name="profile_pic" id="profile_pic" class="d-none" accept="image/*" onchange="previewImage(this)">
                            
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Email Address</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Change Avatar</label>
                                <button type="button" class="btn btn-secondary w-100" onclick="document.getElementById('profile_pic').click();">
                                    <i class="fas fa-upload me-2"></i> Upload New Picture
                                </button>
                            </div>

                            <div class="col-md-12 border-top pt-4 mt-4">
                                <h6 class="fw-bold mb-3">Security</h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Confirm New Password</label>
                                <input type="password" class="form-control" placeholder="Confirm password">
                            </div>

                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary py-2 px-4">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
/* Scoped helper styles */
.bg-purple-light { background-color: var(--purple-light) !important; }
.text-purple-primary { color: var(--purple-primary) !important; }
</style>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#preview_img').attr('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
