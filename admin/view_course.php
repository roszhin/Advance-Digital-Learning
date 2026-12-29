<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/video_helper.php';

if (!isset($_GET['id'])) {
    redirect('manage_courses.php');
}

$course_id = (int)$_GET['id'];

// Fetch Course Details
$stmt = $conn->prepare("
    SELECT c.*, u.name as faculty_name, cat.name as category_name 
    FROM courses c 
    LEFT JOIN users u ON c.faculty_id = u.id 
    LEFT JOIN categories cat ON c.category_id = cat.id 
    WHERE c.id = ?
");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    redirect('manage_courses.php');
}

// Fetch Stats
$enrollment_count = $conn->prepare("SELECT COUNT(*) FROM enrollments WHERE course_id = ?");
$enrollment_count->execute([$course_id]);
$enrollments = $enrollment_count->fetchColumn();

$video_count = $conn->prepare("SELECT COUNT(*) FROM videos WHERE course_id = ?");
$video_count->execute([$course_id]);
$videos = $video_count->fetchColumn();

$quiz_count = $conn->prepare("SELECT COUNT(q.id) FROM quizzes q JOIN videos v ON q.video_id = v.id WHERE v.course_id = ?");
$quiz_count->execute([$course_id]);
$quizzes = $quiz_count->fetchColumn();

// Fetch Videos List
$videos_stmt = $conn->prepare("SELECT * FROM videos WHERE course_id = ? ORDER BY video_order ASC");
$videos_stmt->execute([$course_id]);
$video_list = $videos_stmt->fetchAll();

?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Course Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="manage_courses.php" class="text-decoration-none text-muted">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($course['title']) ?></li>
                </ol>
            </nav>
        </div>
        <a href="manage_courses.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Back</a>
    </div>

    <!-- Course Header Card -->
    <div class="card mb-4 border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($course['thumbnail'] ?? 'default-course.jpg') ?>" 
                     class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 250px;" 
                     onerror="this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
            </div>
            <div class="col-md-8">
                <div class="card-body p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h3 class="fw-bold text-primary mb-0"><?= htmlspecialchars($course['title']) ?></h3>
                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 fs-6 rounded-pill">
                            <?= htmlspecialchars($course['difficulty']) ?>
                        </span>
                    </div>
                    
                    <p class="text-muted mt-3 mb-4 flex-grow-1">
                        <?= nl2br(htmlspecialchars($course['description'] ?? 'No description available for this course.')) ?>
                    </p>
                    
                    <div class="row text-center mt-auto g-3">
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($course['category_name'] ?? 'Uncategorized') ?></h5>
                                <small class="text-muted text-uppercase">Category</small>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($course['faculty_name'] ?? 'Unknown') ?></h5>
                                <small class="text-muted text-uppercase">Instructor</small>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <h5 class="fw-bold mb-1"><?= date('M j, Y', strtotime($course['created_at'])) ?></h5>
                                <small class="text-muted text-uppercase">Created</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100" style="border-radius: 16px;">
                <div class="display-4 text-primary mb-2"><i class="fas fa-users"></i></div>
                <h2 class="fw-bold mb-0"><?= $enrollments ?></h2>
                <p class="text-muted mb-0">Total Enrollments</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100" style="border-radius: 16px;">
                <div class="display-4 text-success mb-2"><i class="fas fa-video"></i></div>
                <h2 class="fw-bold mb-0"><?= $videos ?></h2>
                <p class="text-muted mb-0">Video Modules</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100" style="border-radius: 16px;">
                <div class="display-4 text-warning mb-2"><i class="fas fa-question-circle"></i></div>
                <h2 class="fw-bold mb-0"><?= $quizzes ?></h2>
                <p class="text-muted mb-0">Quizzes</p>
            </div>
        </div>
    </div>

    <!-- Videos List -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold"><i class="fas fa-list-ul me-2 text-primary"></i> Course Content Modules</h5>
        </div>
        <div class="card-body p-4">
            <?php if (empty($video_list)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-folder-open fa-3x mb-3 text-light"></i>
                    <p>No content has been uploaded to this course yet.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="10%">Order</th>
                                <th>Video Title</th>
                                <th>Duration</th>
                                <th width="15%">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($video_list as $video): 
                                resolveAndSyncVideoDuration($conn, $video);
                            ?>
                            <tr>
                                <td class="fw-bold">#<?= htmlspecialchars($video['video_order']) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                             <i class="fas fa-play"></i>
                                        </div>
                                        <?= htmlspecialchars($video['title']) ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars(formatVideoDuration($video['duration'])) ?></td>
                                <td class="text-muted small"><?= date('M j, Y', strtotime($video['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
