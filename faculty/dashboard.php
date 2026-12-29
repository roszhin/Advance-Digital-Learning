<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$faculty_id = (int)$_SESSION['user_id'];

// Fetch faculty user profile
$stmt = $conn->prepare("SELECT name, profile_pic FROM users WHERE id = ?");
$stmt->execute([$faculty_id]);
$faculty_user = $stmt->fetch(PDO::FETCH_ASSOC);
$faculty_name = $faculty_user['name'] ?? 'Faculty';
$_SESSION['profile_pic'] = $faculty_user['profile_pic'] ?? 'default.png';

// ==========================================
// 1. TOP STATISTICS CARDS (Real MySQL Data)
// ==========================================
$stats = [
    'courses'        => 0,
    'students'       => 0,
    'videos'         => 0,
    'quiz_questions' => 0
];

// Active courses created by this faculty
$stmt = $conn->prepare("SELECT COUNT(*) FROM courses WHERE faculty_id = ?");
$stmt->execute([$faculty_id]);
$stats['courses'] = (int)$stmt->fetchColumn();

// Unique enrolled students across faculty's courses
$stmt = $conn->prepare("
    SELECT COUNT(DISTINCT e.student_id) 
    FROM enrollments e 
    JOIN courses c ON e.course_id = c.id 
    WHERE c.faculty_id = ?
");
$stmt->execute([$faculty_id]);
$stats['students'] = (int)$stmt->fetchColumn();

// Total videos across faculty's courses
$stmt = $conn->prepare("
    SELECT COUNT(*) 
    FROM videos v 
    JOIN courses c ON v.course_id = c.id 
    WHERE c.faculty_id = ?
");
$stmt->execute([$faculty_id]);
$stats['videos'] = (int)$stmt->fetchColumn();

// Actual Quiz Questions count (from questions table, not quizzes or videos)
$stmt = $conn->prepare("
    SELECT COUNT(qs.id) 
    FROM questions qs 
    JOIN quizzes q ON qs.quiz_id = q.id 
    JOIN videos v ON q.video_id = v.id 
    JOIN courses c ON v.course_id = c.id 
    WHERE c.faculty_id = ?
");
$stmt->execute([$faculty_id]);
$stats['quiz_questions'] = (int)$stmt->fetchColumn();


// ==========================================
// 2. ENROLLMENT TRENDS (Trailing 6 Months)
// ==========================================
$months = [];
for ($i = 5; $i >= 0; $i--) {
    $m_key = date('Y-m', strtotime("-$i months"));
    $m_short = date('M', strtotime("-$i months"));
    $m_full = date('M Y', strtotime("-$i months"));
    $months[$m_key] = [
        'short_label' => $m_short,
        'full_label'  => $m_full,
        'count'       => 0
    ];
}

$first_month_start = date('Y-m-01 00:00:00', strtotime("-5 months"));
$stmt = $conn->prepare("
    SELECT DATE_FORMAT(e.enrolled_at, '%Y-%m') as month_key, COUNT(*) as cnt 
    FROM enrollments e 
    JOIN courses c ON e.course_id = c.id 
    WHERE c.faculty_id = ? AND e.enrolled_at >= ?
    GROUP BY DATE_FORMAT(e.enrolled_at, '%Y-%m')
");
$stmt->execute([$faculty_id, $first_month_start]);
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    if (isset($months[$row['month_key']])) {
        $months[$row['month_key']]['count'] = (int)$row['cnt'];
    }
}

$chart_short_labels = array_column($months, 'short_label');
$chart_full_labels  = array_column($months, 'full_label');
$chart_data         = array_column($months, 'count');


// ==========================================
// 3. STUDENT PROGRESS AGGREGATES
// ==========================================
$prog_stmt = $conn->prepare("
    SELECT 
        COUNT(DISTINCT e.id) as total_enrollments,
        COUNT(DISTINCT CASE WHEN e.status = 'completed' OR e.completed_at IS NOT NULL THEN e.id END) as completed_count,
        COUNT(DISTINCT CASE WHEN (e.status != 'completed' AND e.completed_at IS NULL) AND EXISTS (
            SELECT 1 FROM video_progress vp JOIN videos v ON vp.video_id = v.id WHERE vp.student_id = e.student_id AND v.course_id = e.course_id AND (vp.is_completed = 1 OR vp.progress_percent > 0)
        ) THEN e.id END) as in_progress_count,
        COUNT(DISTINCT CASE WHEN (e.status != 'completed' AND e.completed_at IS NULL) AND NOT EXISTS (
            SELECT 1 FROM video_progress vp JOIN videos v ON vp.video_id = v.id WHERE vp.student_id = e.student_id AND v.course_id = e.course_id AND (vp.is_completed = 1 OR vp.progress_percent > 0)
        ) THEN e.id END) as not_started_count
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE c.faculty_id = ?
");
$prog_stmt->execute([$faculty_id]);
$prog_counts = $prog_stmt->fetch(PDO::FETCH_ASSOC) ?: [
    'total_enrollments' => 0,
    'completed_count'   => 0,
    'in_progress_count' => 0,
    'not_started_count' => 0
];

$total_enrollments = (int)$prog_counts['total_enrollments'];
$completed_enrollments = (int)$prog_counts['completed_count'];
$in_progress_enrollments = (int)$prog_counts['in_progress_count'];
$not_started_enrollments = (int)$prog_counts['not_started_count'];

$completed_pct = $total_enrollments > 0 ? round(($completed_enrollments / $total_enrollments) * 100) : 0;
$in_progress_pct = $total_enrollments > 0 ? round(($in_progress_enrollments / $total_enrollments) * 100) : 0;
$not_started_pct = $total_enrollments > 0 ? (100 - $completed_pct - $in_progress_pct) : 0;


// ==========================================
// 4. COURSE PERFORMANCE & BEST COURSE
// ==========================================
$courses_perf_stmt = $conn->prepare("
    SELECT 
        c.id,
        c.title,
        c.thumbnail,
        COUNT(DISTINCT e.id) as enrolled_count,
        COUNT(DISTINCT CASE WHEN e.status = 'completed' OR e.completed_at IS NOT NULL THEN e.id END) as completed_count,
        ROUND(AVG(qr.score_percentage), 1) as avg_quiz_score,
        COUNT(DISTINCT qr.id) as total_quiz_attempts
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    LEFT JOIN videos v ON c.id = v.course_id
    LEFT JOIN quizzes q ON v.id = q.video_id
    LEFT JOIN quiz_results qr ON q.id = qr.quiz_id
    WHERE c.faculty_id = ?
    GROUP BY c.id, c.title, c.thumbnail
    ORDER BY enrolled_count DESC, avg_quiz_score DESC, c.id DESC
");
$courses_perf_stmt->execute([$faculty_id]);
$course_performance_list = $courses_perf_stmt->fetchAll(PDO::FETCH_ASSOC);

$best_course = null;
$best_score_rank = -1;

foreach ($course_performance_list as &$cp) {
    $enrolled = (int)$cp['enrolled_count'];
    $completed = (int)$cp['completed_count'];
    $cp['completion_rate'] = $enrolled > 0 ? round(($completed / $enrolled) * 100, 1) : 0;
    
    // Evaluate top performing course (highest score and completion rate)
    if ($enrolled > 0 || $cp['total_quiz_attempts'] > 0) {
        $score_weight = ($cp['avg_quiz_score'] !== null) ? (float)$cp['avg_quiz_score'] : 0;
        $composite_score = ($score_weight * 0.6) + ($cp['completion_rate'] * 0.4);
        if ($composite_score > $best_score_rank) {
            $best_score_rank = $composite_score;
            $best_course = $cp;
        }
    }
}
unset($cp);


// ==========================================
// 5. FEEDBACK SUMMARY
// ==========================================
$fb_stmt = $conn->prepare("
    SELECT 
        COUNT(*) as total_reviews,
        ROUND(AVG(cr.rating), 1) as avg_rating
    FROM course_reviews cr
    JOIN courses c ON cr.course_id = c.id
    WHERE c.faculty_id = ?
");
$fb_stmt->execute([$faculty_id]);
$fb_stats = $fb_stmt->fetch(PDO::FETCH_ASSOC) ?: ['total_reviews' => 0, 'avg_rating' => 0];

$top_improvement = null;
if ($fb_stats['total_reviews'] > 0) {
    $imp_stmt = $conn->prepare("
        SELECT cr.improvement_areas
        FROM course_reviews cr
        JOIN courses c ON cr.course_id = c.id
        WHERE c.faculty_id = ? AND cr.improvement_areas IS NOT NULL AND cr.improvement_areas != ''
    ");
    $imp_stmt->execute([$faculty_id]);
    $issue_freq = [];
    while ($row = $imp_stmt->fetch(PDO::FETCH_ASSOC)) {
        $areas = json_decode($row['improvement_areas'], true);
        if (is_array($areas)) {
            foreach ($areas as $area) {
                $area = trim($area);
                if ($area !== '') {
                    $issue_freq[$area] = ($issue_freq[$area] ?? 0) + 1;
                }
            }
        }
    }
    if (!empty($issue_freq)) {
        arsort($issue_freq);
        $top_improvement = key($issue_freq);
    }
}


// ==========================================
// 6. RECENT ACTIVITY TIMELINE
// ==========================================
$activity_sql = "
    (
        SELECT 'course_completed' as activity_type,
               e.student_id,
               u.name as student_name,
               c.id as course_id,
               c.title as course_title,
               NULL as extra_info,
               NULL as score_info,
               e.completed_at as activity_time
        FROM enrollments e
        JOIN users u ON e.student_id = u.id
        JOIN courses c ON e.course_id = c.id
        WHERE c.faculty_id = ? AND e.status = 'completed' AND e.completed_at IS NOT NULL
    )
    UNION ALL
    (
        SELECT 'enrolled' as activity_type,
               e.student_id,
               u.name as student_name,
               c.id as course_id,
               c.title as course_title,
               NULL as extra_info,
               NULL as score_info,
               e.enrolled_at as activity_time
        FROM enrollments e
        JOIN users u ON e.student_id = u.id
        JOIN courses c ON e.course_id = c.id
        WHERE c.faculty_id = ? AND e.enrolled_at IS NOT NULL
    )
    UNION ALL
    (
        SELECT 'module_completed' as activity_type,
               vp.student_id,
               u.name as student_name,
               c.id as course_id,
               c.title as course_title,
               v.title as extra_info,
               NULL as score_info,
               vp.updated_at as activity_time
        FROM video_progress vp
        JOIN users u ON vp.student_id = u.id
        JOIN videos v ON vp.video_id = v.id
        JOIN courses c ON v.course_id = c.id
        WHERE c.faculty_id = ? AND vp.is_completed = 1 AND vp.updated_at IS NOT NULL
    )
    UNION ALL
    (
        SELECT 'quiz_attempt' as activity_type,
               qr.student_id,
               u.name as student_name,
               c.id as course_id,
               c.title as course_title,
               IF(qr.is_passed = 1, 'Passed', 'Failed') as extra_info,
               qr.score_percentage as score_info,
               qr.attempt_date as activity_time
        FROM quiz_results qr
        JOIN users u ON qr.student_id = u.id
        JOIN quizzes q ON qr.quiz_id = q.id
        JOIN videos v ON q.video_id = v.id
        JOIN courses c ON v.course_id = c.id
        WHERE c.faculty_id = ? AND qr.attempt_date IS NOT NULL
    )
    UNION ALL
    (
        SELECT 'review' as activity_type,
               cr.student_id,
               u.name as student_name,
               c.id as course_id,
               c.title as course_title,
               NULL as extra_info,
               cr.rating as score_info,
               cr.review_date as activity_time
        FROM course_reviews cr
        JOIN users u ON cr.student_id = u.id
        JOIN courses c ON cr.course_id = c.id
        WHERE c.faculty_id = ? AND cr.review_date IS NOT NULL
    )
    ORDER BY activity_time DESC
    LIMIT 8
";
$act_stmt = $conn->prepare($activity_sql);
$act_stmt->execute([$faculty_id, $faculty_id, $faculty_id, $faculty_id, $faculty_id]);
$recent_activities = $act_stmt->fetchAll(PDO::FETCH_ASSOC);

if (!function_exists('time_ago_label')) {
    function time_ago_label($datetime) {
        $timestamp = strtotime($datetime);
        if (!$timestamp) return htmlspecialchars($datetime);
        $diff = time() - $timestamp;
        if ($diff < 60) return 'Just now';
        if ($diff < 3600) return floor($diff / 60) . 'm ago';
        if ($diff < 86400) return floor($diff / 3600) . 'h ago';
        if ($diff < 604800) return floor($diff / 86400) . 'd ago';
        return date('M j, Y', $timestamp);
    }
}

?>
<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <!-- Welcome Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Welcome back, <?= htmlspecialchars($faculty_name) ?>! 👋</h2>
            <p class="text-secondary mb-0">
                <i class="far fa-calendar-alt me-1 text-primary"></i> <?= date('l, F j, Y') ?> 
                <span class="mx-2 text-muted">&bull;</span>
                <i class="fas fa-chalkboard-teacher me-1 text-success"></i> Faculty Analytics Overview
            </p>
        </div>
        <div>
            <select class="form-select w-auto theme-selector shadow-sm" onchange="setTheme(this.value)">
                <option value="system">🖥️ System Theme</option>
                <option value="light">☀️ Light Mode</option>
                <option value="dark">🌙 Dark Mode</option>
            </select>
        </div>
    </div>

    <!-- 1. Top Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- My Courses -->
        <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="100">
            <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-secondary small fw-semibold text-uppercase tracking-wider">My Courses</span>
                        <h3 class="fw-bold mb-0 mt-1"><?= number_format($stats['courses']) ?></h3>
                    </div>
                    <div class="p-3 rounded-4 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="fas fa-book-open fs-4"></i>
                    </div>
                </div>
                <div class="small text-secondary pt-2 border-top">
                    <span class="text-primary fw-medium"><i class="fas fa-check-circle me-1"></i>Active</span> courses assigned
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="200">
            <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-secondary small fw-semibold text-uppercase tracking-wider">Total Students</span>
                        <h3 class="fw-bold mb-0 mt-1"><?= number_format($stats['students']) ?></h3>
                    </div>
                    <div class="p-3 rounded-4 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="fas fa-user-graduate fs-4"></i>
                    </div>
                </div>
                <div class="small text-secondary pt-2 border-top">
                    <span class="text-success fw-medium"><i class="fas fa-users me-1"></i>Distinct</span> enrolled learners
                </div>
            </div>
        </div>

        <!-- Total Videos -->
        <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="300">
            <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-secondary small fw-semibold text-uppercase tracking-wider">Total Videos</span>
                        <h3 class="fw-bold mb-0 mt-1"><?= number_format($stats['videos']) ?></h3>
                    </div>
                    <div class="p-3 rounded-4 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="fas fa-play-circle fs-4"></i>
                    </div>
                </div>
                <div class="small text-secondary pt-2 border-top">
                    <span class="text-info fw-medium"><i class="fas fa-video me-1"></i>Modules</span> uploaded
                </div>
            </div>
        </div>

        <!-- Quiz Questions -->
        <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="400">
            <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-secondary small fw-semibold text-uppercase tracking-wider">Quiz Questions</span>
                        <h3 class="fw-bold mb-0 mt-1"><?= number_format($stats['quiz_questions']) ?></h3>
                    </div>
                    <div class="p-3 rounded-4 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="fas fa-question-circle fs-4"></i>
                    </div>
                </div>
                <div class="small text-secondary pt-2 border-top">
                    <span class="text-warning fw-medium"><i class="fas fa-clipboard-list me-1"></i>Questions</span> across quizzes
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Charts & Progress Row -->
    <div class="row g-4 mb-4">
        <!-- Student Enrollment Trend Chart -->
        <div class="col-lg-8" data-aos="fade-right">
            <div class="glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="fas fa-chart-line text-primary me-2"></i>Student Enrollment Trend</h5>
                        <p class="text-secondary small mb-0">Monthly enrollment activity across your courses over the past 6 months</p>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill">
                        Trailing 6 Months
                    </span>
                </div>
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="facultyEnrollmentChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Student Progress Aggregates -->
        <div class="col-lg-4" data-aos="fade-left">
            <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="fas fa-tasks text-success me-2"></i>Student Progress</h5>
                        <a href="students_progress.php" class="small text-decoration-none fw-medium text-primary">Details <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <p class="text-secondary small mb-3">Aggregate completion metrics across all enrolled course learners</p>

                    <!-- Stacked Progress Bar -->
                    <div class="progress mb-4 rounded-pill" style="height: 12px; background-color: var(--border-color, #e5e7eb);">
                        <?php if ($total_enrollments > 0): ?>
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $completed_pct ?>%" title="Completed: <?= $completed_enrollments ?> (<?= $completed_pct ?>%)"></div>
                            <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $in_progress_pct ?>%" title="In Progress: <?= $in_progress_enrollments ?> (<?= $in_progress_pct ?>%)"></div>
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: <?= $not_started_pct ?>%" title="Not Started: <?= $not_started_enrollments ?> (<?= $not_started_pct ?>%)"></div>
                        <?php else: ?>
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 100%" title="No enrollments"></div>
                        <?php endif; ?>
                    </div>

                    <!-- Metric Rows -->
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background: var(--bg-secondary, rgba(0,0,0,0.02));">
                            <div class="d-flex align-items-center">
                                <span class="badge rounded-circle p-2 bg-success me-2"><i class="fas fa-check fa-xs"></i></span>
                                <span class="fw-semibold">Completed Courses</span>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-success"><?= number_format($completed_enrollments) ?></span>
                                <span class="text-secondary small ms-1">(<?= $completed_pct ?>%)</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background: var(--bg-secondary, rgba(0,0,0,0.02));">
                            <div class="d-flex align-items-center">
                                <span class="badge rounded-circle p-2 bg-primary me-2"><i class="fas fa-spinner fa-xs"></i></span>
                                <span class="fw-semibold">Currently Learning</span>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-primary"><?= number_format($in_progress_enrollments) ?></span>
                                <span class="text-secondary small ms-1">(<?= $in_progress_pct ?>%)</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background: var(--bg-secondary, rgba(0,0,0,0.02));">
                            <div class="d-flex align-items-center">
                                <span class="badge rounded-circle p-2 bg-secondary me-2"><i class="far fa-clock fa-xs"></i></span>
                                <span class="fw-semibold">Not Started</span>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-secondary"><?= number_format($not_started_enrollments) ?></span>
                                <span class="text-secondary small ms-1">(<?= $not_started_pct ?>%)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 mt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">Total Enrolled Enrollments:</span>
                    <span class="fw-bold"><?= number_format($total_enrollments) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Course Performance & Highlights Row -->
    <div class="row g-4 mb-4">
        <!-- Course Performance Table -->
        <div class="col-lg-8" data-aos="fade-up">
            <div class="glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="fas fa-graduation-cap text-primary me-2"></i>Course Performance</h5>
                        <p class="text-secondary small mb-0">Overview of student completion rate and average quiz scores by course</p>
                    </div>
                    <a href="manage_courses.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Manage All
                    </a>
                </div>

                <?php if (empty($course_performance_list)): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="fas fa-book-open fa-3x mb-3 text-muted opacity-50"></i>
                        <h6 class="fw-bold">No Courses Created Yet</h6>
                        <p class="small mb-3">Create your first course to begin monitoring student performance and quiz analytics.</p>
                        <a href="manage_courses.php" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-plus me-1"></i> Create Course
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-secondary small border-bottom">
                                    <th class="ps-2">COURSE</th>
                                    <th class="text-center">LEARNERS</th>
                                    <th>COMPLETION RATE</th>
                                    <th class="text-center pe-2">AVG QUIZ SCORE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($course_performance_list, 0, 5) as $course_item): ?>
                                    <tr>
                                        <td class="ps-2">
                                            <div class="d-flex align-items-center">
                                                <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($course_item['thumbnail'] ?? 'default.jpg') ?>" 
                                                     class="rounded-3 me-3 flex-shrink-0" 
                                                     style="width: 44px; height: 44px; object-fit: cover;"
                                                     onerror="this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
                                                <div class="text-truncate" style="max-width: 250px;">
                                                    <span class="fw-bold d-block text-truncate" title="<?= htmlspecialchars($course_item['title']) ?>">
                                                        <?= htmlspecialchars($course_item['title']) ?>
                                                    </span>
                                                    <span class="text-secondary small">ID: #<?= $course_item['id'] ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary bg-opacity-10 text-body border px-2 py-1 rounded-pill">
                                                <i class="fas fa-user-friends me-1 text-primary"></i><?= number_format($course_item['enrolled_count']) ?>
                                            </span>
                                        </td>
                                        <td style="min-width: 140px;">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1 rounded-pill" style="height: 6px; background-color: var(--border-color, #e5e7eb);">
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $course_item['completion_rate'] ?>%"></div>
                                                </div>
                                                <span class="small fw-semibold text-secondary" style="min-width: 40px;"><?= $course_item['completion_rate'] ?>%</span>
                                            </div>
                                        </td>
                                        <td class="text-center pe-2">
                                            <?php if ($course_item['avg_quiz_score'] !== null): ?>
                                                <?php 
                                                    $score_num = (float)$course_item['avg_quiz_score'];
                                                    $badge_cls = $score_num >= 70 ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : ($score_num >= 50 ? 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25' : 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25');
                                                ?>
                                                <span class="badge <?= $badge_cls ?> px-3 py-1 rounded-pill fw-semibold">
                                                    <?= $score_num ?>%
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small fst-italic">No quiz data yet</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($course_performance_list) > 5): ?>
                        <div class="text-center pt-3 border-top mt-2">
                            <a href="manage_courses.php" class="small text-decoration-none fw-medium text-primary">
                                View all <?= count($course_performance_list) ?> courses <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Side Column: Best Performing Course & Feedback Summary -->
        <div class="col-lg-4 d-flex flex-column gap-4" data-aos="fade-up">
            <!-- Best Performing Course Card -->
            <div class="glass-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-secondary small fw-semibold text-uppercase tracking-wider">
                        <i class="fas fa-trophy text-warning me-1"></i> Best Performing Course
                    </span>
                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2 py-1 small">
                        Top Ranked
                    </span>
                </div>

                <?php if ($best_course): ?>
                    <h6 class="fw-bold mb-1 text-truncate" title="<?= htmlspecialchars($best_course['title']) ?>">
                        <?= htmlspecialchars($best_course['title']) ?>
                    </h6>
                    <p class="text-secondary small mb-3">Based on student quiz performance and course completion rate.</p>
                    
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="p-2 rounded-3" style="background: var(--bg-secondary, rgba(0,0,0,0.02));">
                                <span class="text-secondary small d-block mb-1">Avg Quiz Score</span>
                                <h5 class="fw-bold mb-0 text-success">
                                    <?= $best_course['avg_quiz_score'] !== null ? $best_course['avg_quiz_score'] . '%' : 'N/A' ?>
                                </h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-3" style="background: var(--bg-secondary, rgba(0,0,0,0.02));">
                                <span class="text-secondary small d-block mb-1">Completion</span>
                                <h5 class="fw-bold mb-0 text-primary">
                                    <?= $best_course['completion_rate'] ?>%
                                </h5>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-secondary">
                        <i class="fas fa-award fa-2x mb-2 text-muted opacity-50"></i>
                        <p class="small mb-0">No performance data yet</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Feedback Summary Card -->
            <div class="glass-card p-4 flex-grow-1 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-secondary small fw-semibold text-uppercase tracking-wider">
                            <i class="fas fa-star text-warning me-1"></i> Feedback Summary
                        </span>
                        <a href="feedback.php" class="small text-decoration-none fw-medium text-primary">
                            View All <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <?php if ($fb_stats['total_reviews'] > 0): ?>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <h3 class="fw-bold mb-0"><?= $fb_stats['avg_rating'] ?></h3>
                            <div>
                                <div class="text-warning small mb-1">
                                    <?php 
                                        $full_stars = floor((float)$fb_stats['avg_rating']);
                                        $half_star = ((float)$fb_stats['avg_rating'] - $full_stars) >= 0.5 ? 1 : 0;
                                        $empty_stars = 5 - $full_stars - $half_star;
                                        for ($s = 0; $s < $full_stars; $s++) echo '<i class="fas fa-star"></i> ';
                                        if ($half_star) echo '<i class="fas fa-star-half-alt"></i> ';
                                        for ($s = 0; $s < $empty_stars; $s++) echo '<i class="far fa-star"></i> ';
                                    ?>
                                </div>
                                <span class="text-secondary small">Based on <?= $fb_stats['total_reviews'] ?> <?= $fb_stats['total_reviews'] === 1 ? 'review' : 'reviews' ?></span>
                            </div>
                        </div>

                        <div class="pt-3 border-top">
                            <span class="text-secondary small d-block mb-1">Top Requested Improvement:</span>
                            <?php if ($top_improvement): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-semibold">
                                    <i class="fas fa-lightbulb me-1"></i> <?= htmlspecialchars($top_improvement) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-secondary small fst-italic">No specific improvements cited</span>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-secondary">
                            <i class="far fa-comment-dots fa-2x mb-2 text-muted opacity-50"></i>
                            <p class="small mb-0">No feedback received yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Recent Activity & Quick Actions Row -->
    <div class="row g-4 mb-4">
        <!-- Live Recent Activity Timeline -->
        <div class="col-lg-8" data-aos="fade-up">
            <div class="glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="fas fa-history text-info me-2"></i>Recent Activity</h5>
                        <p class="text-secondary small mb-0">Real-time student actions, progress, and submissions across your courses</p>
                    </div>
                </div>

                <?php if (empty($recent_activities)): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="far fa-bell-slash fa-3x mb-3 text-muted opacity-50"></i>
                        <h6 class="fw-bold">No Recent Activity</h6>
                        <p class="small mb-0">Student course activity will automatically appear here in real time.</p>
                    </div>
                <?php else: ?>
                    <div class="timeline d-flex flex-column gap-3">
                        <?php foreach ($recent_activities as $act): ?>
                            <div class="d-flex align-items-start gap-3 p-2 rounded-3 transition-all" style="background: var(--bg-secondary, rgba(0,0,0,0.015));">
                                <!-- Action Icon -->
                                <div class="flex-shrink-0 mt-1">
                                    <?php if ($act['activity_type'] === 'enrolled'): ?>
                                        <div class="p-2 rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                            <i class="fas fa-user-plus fa-sm"></i>
                                        </div>
                                    <?php elseif ($act['activity_type'] === 'module_completed'): ?>
                                        <div class="p-2 rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                            <i class="fas fa-check-circle fa-sm"></i>
                                        </div>
                                    <?php elseif ($act['activity_type'] === 'quiz_attempt'): ?>
                                        <div class="p-2 rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                            <i class="fas fa-award fa-sm"></i>
                                        </div>
                                    <?php elseif ($act['activity_type'] === 'review'): ?>
                                        <div class="p-2 rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                            <i class="fas fa-star fa-sm"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Activity Text -->
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold text-truncate"><?= htmlspecialchars($act['student_name']) ?></span>
                                        <span class="text-secondary small flex-shrink-0 ms-2" title="<?= htmlspecialchars($act['activity_time']) ?>">
                                            <i class="far fa-clock me-1"></i><?= time_ago_label($act['activity_time']) ?>
                                        </span>
                                    </div>
                                    <div class="text-secondary small mt-1">
                                        <?php if ($act['activity_type'] === 'enrolled'): ?>
                                            Enrolled in <span class="fw-medium text-body"><?= htmlspecialchars($act['course_title']) ?></span>
                                        <?php elseif ($act['activity_type'] === 'module_completed'): ?>
                                            Completed module <span class="fw-medium text-body"><?= htmlspecialchars($act['extra_info'] ?? 'video module') ?></span> in <span class="fw-medium text-body"><?= htmlspecialchars($act['course_title']) ?></span>
                                        <?php elseif ($act['activity_type'] === 'quiz_attempt'): ?>
                                            Attempted quiz in <span class="fw-medium text-body"><?= htmlspecialchars($act['course_title']) ?></span>
                                            <span class="badge <?= (float)$act['score_info'] >= 60 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?> ms-1">
                                                <?= round((float)$act['score_info']) ?>% <?= (float)$act['score_info'] >= 60 ? 'Passed' : 'Failed' ?>
                                            </span>
                                        <?php elseif ($act['activity_type'] === 'review'): ?>
                                            Submitted review for <span class="fw-medium text-body"><?= htmlspecialchars($act['course_title']) ?></span>
                                            <span class="text-warning ms-1"><i class="fas fa-star"></i> <?= htmlspecialchars($act['score_info']) ?>/5</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions Panel -->
        <div class="col-lg-4" data-aos="fade-up">
            <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-bold mb-1"><i class="fas fa-compass text-primary me-2"></i>Quick Actions</h5>
                    <p class="text-secondary small mb-3">Direct shortcuts to manage courses, content, and student interactions</p>

                    <div class="d-flex flex-column gap-3">
                        <a href="manage_courses.php" class="btn btn-primary d-flex align-items-center justify-content-between p-3 rounded-3 shadow-sm text-start text-white text-decoration-none">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-plus-circle fs-4 me-3"></i>
                                <div>
                                    <div class="fw-bold">Create Course</div>
                                    <div class="small opacity-75">Add a new course curriculum</div>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right opacity-75"></i>
                        </a>

                        <a href="manage_courses.php" class="btn btn-outline-secondary d-flex align-items-center justify-content-between p-3 rounded-3 text-start text-decoration-none" style="border-color: var(--border-color);">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-folder-open fs-4 text-primary me-3"></i>
                                <div>
                                    <div class="fw-bold text-body">Manage Courses</div>
                                    <div class="small text-secondary">Upload videos, modules & quizzes</div>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-secondary"></i>
                        </a>

                        <a href="students_progress.php" class="btn btn-outline-secondary d-flex align-items-center justify-content-between p-3 rounded-3 text-start text-decoration-none" style="border-color: var(--border-color);">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-check fs-4 text-success me-3"></i>
                                <div>
                                    <div class="fw-bold text-body">Student Progress</div>
                                    <div class="small text-secondary">Track scores, videos & completion</div>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-secondary"></i>
                        </a>

                        <a href="feedback.php" class="btn btn-outline-secondary d-flex align-items-center justify-content-between p-3 rounded-3 text-start text-decoration-none" style="border-color: var(--border-color);">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-comment-dots fs-4 text-warning me-3"></i>
                                <div>
                                    <div class="fw-bold text-body">Student Reviews</div>
                                    <div class="small text-secondary">Read ratings & feedback suggestions</div>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-secondary"></i>
                        </a>
                    </div>
                </div>

                <div class="pt-3 mt-3 border-top text-center">
                    <span class="text-secondary small"><i class="fas fa-shield-alt me-1 text-success"></i>Faculty Portal &bull; LMS v2.0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<!-- Chart.js Enrollment Trends Configuration -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const canvas = document.getElementById('facultyEnrollmentChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const fullLabels = <?= json_encode($chart_full_labels) ?>;
    const shortLabels = <?= json_encode($chart_short_labels) ?>;
    const chartValues = <?= json_encode($chart_data) ?>;

    // Create subtle gradient fill for area chart
    const gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(109, 94, 246, 0.35)');
    gradient.addColorStop(1, 'rgba(109, 94, 246, 0.00)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: shortLabels,
            datasets: [{
                label: 'New Enrollments',
                data: chartValues,
                borderColor: '#6D5EF6',
                borderWidth: 3,
                tension: 0.35,
                fill: true,
                backgroundColor: gradient,
                pointBackgroundColor: '#6D5EF6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#6D5EF6',
                pointHoverBorderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        title: function(context) {
                            const idx = context[0].dataIndex;
                            return fullLabels[idx] || context[0].label;
                        },
                        label: function(context) {
                            return ' Enrollments: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>

