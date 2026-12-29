<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$student_id = $_SESSION['user_id'];

// Get profile pic for sidebar
$stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id = ?");
$stmt->execute([$student_id]);
$_SESSION['profile_pic'] = $stmt->fetchColumn() ?? 'default.png';

// Stats
$stats = [];
$stats['enrolled'] = $conn->query("SELECT COUNT(*) FROM enrollments WHERE student_id = $student_id")->fetchColumn();
$stats['completed'] = $conn->query("SELECT COUNT(*) FROM enrollments WHERE student_id = $student_id AND status = 'completed'")->fetchColumn();
$stats['certificates'] = $conn->query("SELECT COUNT(*) FROM certificates WHERE student_id = $student_id")->fetchColumn();

// Ongoing Courses
$ongoing = $conn->prepare("SELECT c.*, e.id as enrollment_id FROM courses c JOIN enrollments e ON c.id = e.course_id WHERE e.student_id = ? AND e.status = 'enrolled' ORDER BY e.enrolled_at DESC LIMIT 3");
$ongoing->execute([$student_id]);
$ongoing_courses = $ongoing->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Dashboard</h2>
        <?php if ($allow_theme_selection): ?>
        <select class="form-select w-auto theme-selector shadow-sm" onchange="setTheme(this.value)">
            <option value="light" <?= ($currentUserThemePref ?? '') === 'light' ? 'selected' : '' ?>>☀️ Light</option>
            <option value="dark" <?= ($currentUserThemePref ?? '') === 'dark' ? 'selected' : '' ?>>🌙 Dark</option>
            <option value="system" <?= ($currentUserThemePref ?? '') === 'system' ? 'selected' : '' ?>>🖥️ System</option>
        </select>
        <?php endif; ?>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="glass-card p-4 text-center">
                <i class="fas fa-book-reader fs-1 text-primary mb-2"></i>
                <h3><?= $stats['enrolled'] ?></h3>
                <p class="mb-0 text-muted">Enrolled Courses</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="glass-card p-4 text-center">
                <i class="fas fa-check-circle fs-1 text-success mb-2"></i>
                <h3><?= $stats['completed'] ?></h3>
                <p class="mb-0 text-muted">Completed Courses</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="glass-card p-4 text-center">
                <i class="fas fa-certificate fs-1 text-warning mb-2"></i>
                <h3><?= $stats['certificates'] ?></h3>
                <p class="mb-0 text-muted">Certificates Earned</p>
            </div>
        </div>
    </div>

    <h4 class="mb-3">Continue Learning</h4>
    <div class="row g-4">
        <?php foreach($ongoing_courses as $c): ?>
            <?php
            // Calculate progress
            $total_videos = $conn->query("SELECT COUNT(*) FROM videos WHERE course_id = {$c['id']}")->fetchColumn();
            $completed_videos = $conn->query("SELECT COUNT(*) FROM video_progress WHERE enrollment_id = {$c['enrollment_id']} AND is_completed = 1")->fetchColumn();
            $progress = $total_videos > 0 ? round(($completed_videos / $total_videos) * 100) : 0;
            ?>
            <div class="col-md-4" data-aos="zoom-in">
                <div class="glass-card overflow-hidden">
                    <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($c['thumbnail']) ?>" class="w-100" style="height: 150px; object-fit: cover;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
                    <div class="p-3">
                        <h5 class="mb-2"><?= htmlspecialchars($c['title']) ?></h5>
                        <div class="progress mb-2" style="height: 10px;">
                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $progress ?>%;" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between text-muted small mb-3">
                            <span><?= $progress ?>% Completed</span>
                            <span><?= $completed_videos ?>/<?= $total_videos ?> Videos</span>
                        </div>
                        <a href="course_details.php?id=<?= $c['id'] ?>" class="btn btn-primary-animated w-100">Resume Course</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if(empty($ongoing_courses)): ?>
            <div class="col-12"><div class="alert alert-info">You don't have any ongoing courses. <a href="catalog.php" class="alert-link">Browse Catalog</a></div></div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
