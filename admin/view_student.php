<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    redirect('manage_students.php');
}

// Fetch student details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'student'");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    redirect('manage_students.php');
}

// Fetch enrolled courses with progress
$enrollments_stmt = $conn->prepare("
    SELECT e.*, c.title as course_title, c.difficulty, c.thumbnail, cat.name as category_name, u.name as faculty_name,
           (SELECT COUNT(*) FROM videos v WHERE v.course_id = e.course_id) as total_videos,
           (
               SELECT COALESCE(SUM(LEAST(vp.progress_percent, 100)), 0)
               FROM videos v
               LEFT JOIN video_progress vp ON v.id = vp.video_id AND vp.student_id = e.student_id
               WHERE v.course_id = e.course_id
           ) as sum_video_progress
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    LEFT JOIN categories cat ON c.category_id = cat.id
    LEFT JOIN users u ON c.faculty_id = u.id
    WHERE e.student_id = ?
    ORDER BY e.enrolled_at DESC
");
$enrollments_stmt->execute([$id]);
$enrolled_courses = $enrollments_stmt->fetchAll();

// Calculate Course Metrics
$courses_enrolled = count($enrolled_courses);
$courses_completed = 0;
$courses_in_progress = 0;
$total_progress_sum = 0;

foreach ($enrolled_courses as &$e) {
    if ($e['status'] === 'completed' || !empty($e['completed_at'])) {
        $e['calculated_progress'] = 100;
        $courses_completed++;
    } elseif ($e['total_videos'] > 0) {
        $e['calculated_progress'] = min(100, round($e['sum_video_progress'] / $e['total_videos']));
        $courses_in_progress++;
    } else {
        $e['calculated_progress'] = 0;
        $courses_in_progress++;
    }
    $total_progress_sum += $e['calculated_progress'];
}
unset($e);

$overall_learning_progress = $courses_enrolled > 0 ? round($total_progress_sum / $courses_enrolled) : 0;

// Fetch Certificates
$cert_stmt = $conn->prepare("
    SELECT cert.*, c.title as course_title
    FROM certificates cert
    JOIN courses c ON cert.course_id = c.id
    WHERE cert.student_id = ?
    ORDER BY cert.issue_date DESC
");
$cert_stmt->execute([$id]);
$certificates = $cert_stmt->fetchAll();
$certificates_count = count($certificates);

// Fetch Average Quiz Score
$avg_quiz_stmt = $conn->prepare("
    SELECT AVG(score_percentage) FROM quiz_results WHERE student_id = ? AND is_passed = 1
");
$avg_quiz_stmt->execute([$id]);
$avg_quiz_raw = $avg_quiz_stmt->fetchColumn();
$avg_quiz_score = $avg_quiz_raw !== null ? round((float)$avg_quiz_raw, 1) : null;

// Fetch Recent Quiz Attempts
$quiz_stmt = $conn->prepare("
    SELECT qr.*, v.title as video_title, c.title as course_title
    FROM quiz_results qr
    LEFT JOIN quizzes q ON qr.quiz_id = q.id
    LEFT JOIN videos v ON q.video_id = v.id
    LEFT JOIN courses c ON v.course_id = c.id
    WHERE qr.student_id = ?
    ORDER BY qr.attempt_date DESC
    LIMIT 10
");
$quiz_stmt->execute([$id]);
$recent_quizzes = $quiz_stmt->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-0">Student Profile</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="manage_students.php" class="text-decoration-none text-muted">Manage Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($student['name']) ?></li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="manage_students.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Students
            </a>
            <a href="edit_student.php?id=<?= $student['id'] ?>" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit Student
            </a>
        </div>
    </div>

    <!-- Student Header Profile Card -->
    <div class="card mb-4 border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-auto text-center mb-3 mb-md-0">
                    <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($student['profile_pic'] ?? 'default.png') ?>" 
                         width="110" height="110" class="rounded-circle border shadow-sm" style="object-fit: cover;"
                         onerror="this.onerror=null; this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png';">
                </div>
                <div class="col-md">
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                        <h3 class="fw-bold mb-0"><?= htmlspecialchars($student['name']) ?></h3>
                        <?php if ($student['status'] === 'active'): ?>
                            <span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> Active</span>
                        <?php elseif ($student['status'] === 'suspended'): ?>
                            <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-ban me-1"></i> Suspended</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> <?= htmlspecialchars(ucfirst($student['status'] ?? 'Pending')) ?></span>
                        <?php endif; ?>
                        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">Student ID #<?= $student['id'] ?></span>
                    </div>

                    <div class="row g-2 text-secondary small mt-2">
                        <div class="col-sm-6 col-lg-4">
                            <i class="fas fa-envelope text-primary me-2"></i><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <i class="fas fa-phone text-primary me-2"></i><strong>Phone:</strong> <?= htmlspecialchars($student['phone'] ?: 'N/A') ?>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <i class="fas fa-calendar-alt text-primary me-2"></i><strong>Registered:</strong> <?= date('M d, Y', strtotime($student['created_at'])) ?>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <i class="fas fa-graduation-cap text-primary me-2"></i><strong>Department:</strong> <?= htmlspecialchars($student['department'] ?: 'N/A') ?>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <i class="fas fa-university text-primary me-2"></i><strong>College:</strong> <?= htmlspecialchars($student['college'] ?: 'N/A') ?>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <i class="fas fa-user-graduate text-primary me-2"></i><strong>Qualification:</strong> <?= htmlspecialchars($student['qualification'] ?: 'N/A') ?>
                        </div>
                    </div>

                    <?php if (!empty($student['bio']) || !empty($student['address']) || !empty($student['city'])): ?>
                    <hr class="my-3 text-muted">
                    <div class="row g-2 text-secondary small">
                        <?php if (!empty($student['bio'])): ?>
                        <div class="col-12">
                            <strong>About:</strong> <?= nl2br(htmlspecialchars($student['bio'])) ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($student['city']) || !empty($student['state']) || !empty($student['country'])): ?>
                        <div class="col-12">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i>
                            <?= htmlspecialchars(implode(', ', array_filter([$student['city'], $student['state'], $student['country']]))) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-book-open fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-0"><?= $courses_enrolled ?></h4>
                    <small class="text-secondary">Enrolled</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-check-circle fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-0"><?= $courses_completed ?></h4>
                    <small class="text-secondary">Completed</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-spinner fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-0"><?= $courses_in_progress ?></h4>
                    <small class="text-secondary">In Progress</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle bg-info bg-opacity-10 text-info mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-certificate fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-0"><?= $certificates_count ?></h4>
                    <small class="text-secondary">Certificates</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle bg-purple-light text-purple-primary mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-poll-h fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-0"><?= $avg_quiz_score !== null ? $avg_quiz_score . '%' : 'N/A' ?></h4>
                    <small class="text-secondary">Avg Quiz Score</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body p-3 text-center">
                    <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-chart-line fs-5"></i>
                    </div>
                    <h4 class="fw-bold mb-0"><?= $overall_learning_progress ?>%</h4>
                    <small class="text-secondary">Overall Progress</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrolled Courses Table -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="fas fa-book-reader text-primary me-2"></i>Enrolled Courses</h5>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill"><?= $courses_enrolled ?> Total</span>
        </div>
        <div class="card-body p-4">
            <?php if (empty($enrolled_courses)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 text-secondary opacity-50"></i>
                    <p class="mb-0">This student has not enrolled in any courses yet.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Course</th>
                                <th>Category / Faculty</th>
                                <th>Enrolled Date</th>
                                <th>Status</th>
                                <th style="min-width: 140px;">Progress</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrolled_courses as $c): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($c['thumbnail'] ?? 'default-course.jpg') ?>" 
                                             class="rounded me-3 border" width="48" height="34" style="object-fit: cover;"
                                             onerror="this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
                                        <div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($c['course_title']) ?></div>
                                            <small class="badge bg-light text-secondary border"><?= htmlspecialchars($c['difficulty'] ?? 'All Levels') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small fw-semibold"><?= htmlspecialchars($c['category_name'] ?? 'General') ?></div>
                                    <small class="text-secondary"><i class="fas fa-chalkboard-teacher me-1"></i><?= htmlspecialchars($c['faculty_name'] ?? 'Instructor') ?></small>
                                </td>
                                <td>
                                    <small class="text-secondary"><?= date('M d, Y', strtotime($c['enrolled_at'])) ?></small>
                                </td>
                                <td>
                                    <?php if ($c['status'] === 'completed' || !empty($c['completed_at'])): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success"><i class="fas fa-check me-1"></i> Completed</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary"><i class="fas fa-spinner fa-spin me-1"></i> In Progress</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar <?= $c['calculated_progress'] >= 100 ? 'bg-success' : 'bg-primary' ?>" 
                                                 role="progressbar" style="width: <?= $c['calculated_progress'] ?>%"></div>
                                        </div>
                                        <small class="fw-bold text-secondary"><?= $c['calculated_progress'] ?>%</small>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <a href="view_course.php?id=<?= $c['course_id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="fas fa-eye me-1"></i> View Course
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Certificates & Quiz Performance Row -->
    <div class="row g-4">
        <!-- Certificates Section -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="fas fa-award text-warning me-2"></i>Certificates Earned</h5>
                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill"><?= $certificates_count ?></span>
                </div>
                <div class="card-body p-4">
                    <?php if (empty($certificates)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-certificate fa-3x mb-3 text-secondary opacity-50"></i>
                            <p class="mb-0">No certificates earned yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($certificates as $cert): ?>
                            <div class="list-group-item border-0 px-0 py-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2 me-3">
                                        <i class="fas fa-certificate fa-lg"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($cert['course_title']) ?></div>
                                        <small class="text-secondary">Certificate #: <?= htmlspecialchars($cert['certificate_number'] ?? 'N/A') ?></small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success bg-opacity-10 text-success mb-1 d-block"><?= round((float)$cert['overall_percentage']) ?>% Score</span>
                                    <small class="text-secondary"><?= date('M d, Y', strtotime($cert['issue_date'] ?? $cert['created_at'])) ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Quiz Attempts Section -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="fas fa-question-circle text-info me-2"></i>Recent Quiz Results</h5>
                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill"><?= count($recent_quizzes) ?> Recorded</span>
                </div>
                <div class="card-body p-4">
                    <?php if (empty($recent_quizzes)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-tasks fa-3x mb-3 text-secondary opacity-50"></i>
                            <p class="mb-0">No quiz attempts recorded yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Quiz / Course</th>
                                        <th>Score</th>
                                        <th>Status</th>
                                        <th class="text-end">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_quizzes as $q): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?= htmlspecialchars($q['video_title'] ?: ('Quiz #' . $q['quiz_id'])) ?></div>
                                            <small class="text-secondary"><?= htmlspecialchars($q['course_title'] ?? 'Course Quiz') ?></small>
                                        </td>
                                        <td>
                                            <span class="fw-bold <?= $q['score_percentage'] >= 70 ? 'text-success' : 'text-danger' ?>">
                                                <?= round((float)$q['score_percentage']) ?>%
                                            </span>
                                            <small class="text-muted d-block"><?= (int)$q['correct_answers'] ?>/<?= (int)$q['total_questions'] ?></small>
                                        </td>
                                        <td>
                                            <?php if ($q['is_passed']): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success"><i class="fas fa-check me-1"></i> Passed</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger bg-opacity-10 text-danger"><i class="fas fa-times me-1"></i> Failed</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end text-secondary">
                                            <?= date('M d, Y', strtotime($q['attempt_date'])) ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
.bg-purple-light { background-color: rgba(109, 94, 246, 0.1) !important; }
.text-purple-primary { color: #6D5EF6 !important; }
</style>
