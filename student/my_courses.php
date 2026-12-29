<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$student_id = $_SESSION['user_id'];

// Fetch Active Courses
$stmt = $conn->prepare("
    SELECT c.*, e.enrolled_at 
    FROM courses c 
    JOIN enrollments e ON c.id = e.course_id 
    WHERE e.student_id = ? AND e.status = 'enrolled'
    ORDER BY e.enrolled_at DESC
");
$stmt->execute([$student_id]);
$active_courses = $stmt->fetchAll();

// Fetch Completed Courses
$stmt = $conn->prepare("
    SELECT c.*, e.enrolled_at 
    FROM courses c 
    JOIN enrollments e ON c.id = e.course_id 
    WHERE e.student_id = ? AND e.status = 'completed'
    ORDER BY e.enrolled_at DESC
");
$stmt->execute([$student_id]);
$completed_courses = $stmt->fetchAll();
?>

<div class="d-flex">
    <?php require_once 'includes/sidebar.php'; ?>
    
    <div class="main-content flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold"><i class="fas fa-book-reader text-primary"></i> My Learning Path</h2>
        </div>

        <!-- Nav Tabs -->
        <ul class="nav nav-tabs mb-4 border-0" id="courseTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active bg-transparent fw-bold" style="color: var(--primary-color);" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">In Progress</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link bg-transparent fw-bold" style="color: var(--text-color);" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">Completed</button>
            </li>
        </ul>

        <div class="tab-content" id="courseTabsContent">
            <!-- Active Courses -->
            <div class="tab-pane fade show active" id="active" role="tabpanel">
                <div class="row g-4">
                    <?php if(empty($active_courses)): ?>
                        <div class="col-12">
                            <div class="alert alert-info glass-card text-center py-5 border-0">
                                <i class="fas fa-search fs-1 mb-3 text-info"></i>
                                <h4 style="color: var(--text-color);">You have no active courses.</h4>
                                <p style="color: var(--text-color); opacity: 0.8;">Explore our catalog to find a course that suits you!</p>
                                <a href="catalog.php" class="btn btn-primary-animated mt-2">Browse Catalog</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach($active_courses as $c): ?>
                            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                                <div class="card glass-card h-100 border-0 overflow-hidden">
                                    <div class="position-relative">
                                        <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($c['thumbnail']) ?>" class="w-100" style="height: 180px; object-fit: cover;" onerror="this.onerror=null; this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-primary bg-opacity-75" style="backdrop-filter: blur(5px);">In Progress</span>
                                        </div>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title fw-bold text-truncate" style="color: var(--text-color);"><?= htmlspecialchars($c['title']) ?></h5>
                                        <p class="card-text small text-truncate" style="color: var(--text-color); opacity: 0.7;"><?= htmlspecialchars($c['description']) ?></p>
                                        
                                        <div class="mt-auto">
                                            <a href="course_details.php?id=<?= $c['id'] ?>" class="btn btn-primary-animated w-100">
                                                Continue Learning <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Completed Courses -->
            <div class="tab-pane fade" id="completed" role="tabpanel">
                <div class="row g-4">
                    <?php if(empty($completed_courses)): ?>
                        <div class="col-12">
                            <div class="alert alert-secondary glass-card text-center py-5 border-0">
                                <i class="fas fa-award fs-1 mb-3 text-secondary"></i>
                                <h4 style="color: var(--text-color);">No completed courses yet.</h4>
                                <p style="color: var(--text-color); opacity: 0.8;">Keep learning to earn your certificates!</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach($completed_courses as $c): ?>
                            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                                <div class="card glass-card h-100 border-0 overflow-hidden">
                                    <div class="position-relative">
                                        <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($c['thumbnail']) ?>" class="w-100" style="height: 180px; object-fit: cover;" onerror="this.onerror=null; this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-success bg-opacity-75" style="backdrop-filter: blur(5px);">Completed</span>
                                        </div>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title fw-bold text-truncate" style="color: var(--text-color);"><?= htmlspecialchars($c['title']) ?></h5>
                                        <p class="card-text small text-truncate" style="color: var(--text-color); opacity: 0.7;"><?= htmlspecialchars($c['description']) ?></p>
                                        
                                        <div class="mt-auto">
                                            <a href="course_details.php?id=<?= $c['id'] ?>" class="btn btn-success w-100">
                                                Review Course <i class="fas fa-check-circle ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
