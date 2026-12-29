<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/video_helper.php';

$student_id = $_SESSION['user_id'];
$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify enrollment
$stmt = $conn->prepare("SELECT id, status FROM enrollments WHERE student_id = ? AND course_id = ?");
$stmt->execute([$student_id, $course_id]);
$enrollment = $stmt->fetch();

if (!$enrollment) {
    redirect('catalog.php');
}
$enrollment_id = $enrollment['id'];

// Get Course Info
$stmt = $conn->prepare("SELECT c.*, u.name as faculty_name FROM courses c JOIN users u ON c.faculty_id = u.id WHERE c.id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

// Get Videos & Progress
$stmt = $conn->prepare("
    SELECT v.*, vp.is_completed, vp.progress_percent, q.id as quiz_id,
    (SELECT is_passed FROM quiz_results qr WHERE qr.quiz_id = q.id AND qr.student_id = ? ORDER BY id DESC LIMIT 1) as quiz_passed
    FROM videos v 
    LEFT JOIN video_progress vp ON v.id = vp.video_id AND vp.enrollment_id = ?
    LEFT JOIN quizzes q ON v.id = q.video_id
    WHERE v.course_id = ? 
    ORDER BY v.video_order ASC
");
$stmt->execute([$student_id, $enrollment_id, $course_id]);
$videos = $stmt->fetchAll();

// Determine Unlock Status
// Video 1 is always unlocked. Video N is unlocked if Video N-1 is completed AND Quiz N-1 is passed.
$unlocked = true;
$all_completed = true;

?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><?= htmlspecialchars($course['title']) ?> - Timeline</h2>
        <a href="dashboard.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="glass-card p-3 text-center">
                <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($course['thumbnail']) ?>" class="w-100 rounded mb-3" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
                <h4><?= htmlspecialchars($course['title']) ?></h4>
                <p class="text-muted small">By <?= htmlspecialchars($course['faculty_name']) ?></p>
                <?php if($enrollment['status'] == 'completed'): ?>
                    <div class="alert alert-success mt-3 mb-0"><i class="fas fa-check-circle"></i> Course Completed!</div>
                    <a href="generate_certificate.php?course_id=<?= $course_id ?>" class="btn btn-warning w-100 mt-2"><i class="fas fa-certificate"></i> Download Certificate</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-8">
            <div class="glass-card p-4">
                <h4 class="mb-4">Course Timeline</h4>
                <div class="timeline position-relative ps-4" style="border-left: 2px solid var(--glass-border);">
                    <?php foreach($videos as $index => $v): ?>
                        <div class="position-relative mb-4">
                            <!-- Timeline Dot -->
                            <div class="position-absolute" style="left: -32px; top: 0;">
                                <?php if($v['is_completed'] && $v['quiz_passed']): ?>
                                    <i class="fas fa-check-circle text-success bg-dark rounded-circle fs-4"></i>
                                <?php elseif($unlocked): ?>
                                    <i class="fas fa-play-circle text-primary bg-dark rounded-circle fs-4"></i>
                                <?php else: ?>
                                    <i class="fas fa-lock text-secondary bg-dark rounded-circle fs-4"></i>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card bg-transparent border-secondary text-white">
                                <div class="card-body">
                                    <h5 class="card-title d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <span><?= htmlspecialchars($v['video_order']) ?>. <?= htmlspecialchars($v['title']) ?></span>
                                        <span class="badge bg-secondary bg-opacity-25 text-light fs-6 fw-normal"><i class="fas fa-clock me-1"></i> <?= htmlspecialchars(formatVideoDuration($v['duration'])) ?></span>
                                    </h5>
                                    <p class="card-text text-muted small"><?= htmlspecialchars($v['description']) ?></p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <?php 
                                        $has_quiz = !empty($v['quiz_id']); 
                                        ?>
                                        <?php if($unlocked): ?>
                                            <a href="watch_video.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-primary-animated"><i class="fas fa-play"></i> Watch Video</a>
                                            
                                            <?php if($v['is_completed']): ?>
                                                <?php if($has_quiz): ?>
                                                    <?php if($v['quiz_passed']): ?>
                                                        <span class="text-success"><i class="fas fa-check"></i> Quiz Passed</span>
                                                    <?php else: ?>
                                                        <a href="take_quiz.php?id=<?= $v['quiz_id'] ?>" class="btn btn-sm btn-warning text-dark"><i class="fas fa-question-circle"></i> Take Quiz</a>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-success"><i class="fas fa-check"></i> Module Complete</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted small">Watch to unlock next module</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled><i class="fas fa-lock"></i> Locked</button>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if($v['progress_percent'] > 0 && !$v['is_completed']): ?>
                                        <div class="progress mt-3" style="height: 5px;">
                                            <div class="progress-bar bg-info" style="width: <?= $v['progress_percent'] ?>%"></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php 
                            // Check if next is unlocked
                            $has_quiz = !empty($v['quiz_id']);
                            if(!$v['is_completed'] || ($has_quiz && !$v['quiz_passed'])) {
                                $unlocked = false;
                                $all_completed = false;
                            }
                        ?>
                    <?php endforeach; ?>
                </div>

                <?php 
                // Review-gated completion logic
                if ($all_completed && count($videos) > 0 && $enrollment['status'] != 'completed') {
                    // Check if review exists
                    $rv = $conn->prepare("SELECT review_id FROM course_reviews WHERE student_id = ? AND course_id = ?");
                    $rv->execute([$student_id, $course_id]);
                    $has_review = $rv->fetch();
                    
                    if ($has_review) {
                        // Review submitted — now mark as completed
                        $conn->prepare("UPDATE enrollments SET status = 'completed', completed_at = NOW() WHERE id = ?")->execute([$enrollment_id]);
                        require_once __DIR__ . '/../config/notifications.php';
                        notifyFacultyCourseCompleted($conn, $student_id, $course_id);
                        echo "<script>window.location.reload();</script>";
                    } else {
                        // All modules done but no review yet — show review prompt
                ?>
                    <div class="alert mt-4 p-4 text-center" style="background: linear-gradient(135deg, #F0EDFF, #E8E4FF); border: 2px solid #6D5EF6; border-radius: 16px;">
                        <i class="fas fa-star fa-2x mb-2" style="color: #6D5EF6;"></i>
                        <h5 class="fw-bold mb-2">Almost There! 🎉</h5>
                        <p class="text-secondary mb-3">You've completed all modules. Submit a quick course review to finalize your completion and unlock your certificate.</p>
                        <a href="course_review.php?course_id=<?= $course_id ?>" class="btn btn-primary px-4 py-2 fw-bold" style="border-radius: 12px;">
                            <i class="fas fa-pen me-2"></i>Submit Course Review
                        </a>
                    </div>
                <?php
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
