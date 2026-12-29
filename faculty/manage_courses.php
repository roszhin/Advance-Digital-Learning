<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$faculty_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $difficulty = $_POST['difficulty'];
    
    $thumbnail = 'default.jpg';
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], "../uploads/course_thumbnail/" . $thumbnail);
    }
    
    $stmt = $conn->prepare("INSERT INTO courses (title, description, category_id, faculty_id, difficulty, thumbnail) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $category_id, $faculty_id, $difficulty, $thumbnail]);
    redirect('manage_courses.php');
}

$categories = $conn->query("SELECT * FROM categories")->fetchAll();
$courses = $conn->query("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.id WHERE c.faculty_id = $faculty_id ORDER BY c.id DESC")->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Courses</h2>
        <button class="btn btn-primary-animated" data-bs-toggle="modal" data-bs-target="#addCourseModal"><i class="fas fa-plus"></i> Add Course</button>
    </div>

    <div class="row g-4">
        <?php foreach($courses as $c): ?>
        <div class="col-md-4" data-aos="fade-up">
            <div class="glass-card h-100 overflow-hidden">
                <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($c['thumbnail']) ?>" class="w-100" style="height: 200px; object-fit: cover;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
                <div class="p-3">
                    <span class="badge bg-info mb-2"><?= htmlspecialchars($c['category_name']) ?></span>
                    <span class="badge bg-secondary mb-2"><?= htmlspecialchars($c['difficulty']) ?></span>
                    <h5 class="mb-2"><?= htmlspecialchars($c['title']) ?></h5>
                    <p class="text-muted small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars($c['description']) ?></p>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="manage_videos.php?course_id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-video"></i> Videos</a>
                        <a href="edit_course.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($courses)): ?>
            <div class="col-12"><div class="alert alert-info">You haven't created any courses yet.</div></div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background: var(--glass-bg); backdrop-filter: blur(10px);">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title">Create New Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label>Course Title</label>
                        <input type="text" name="title" class="form-control bg-transparent text-white" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control bg-transparent text-white" rows="4" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-control bg-transparent text-white" required>
                                <option value="" class="text-dark">Select Category</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" class="text-dark"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Difficulty</label>
                            <select name="difficulty" class="form-control bg-transparent text-white" required>
                                <option value="Beginner" class="text-dark">Beginner</option>
                                <option value="Intermediate" class="text-dark">Intermediate</option>
                                <option value="Advanced" class="text-dark">Advanced</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Thumbnail Image</label>
                        <input type="file" name="thumbnail" class="form-control bg-transparent text-white" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-primary-animated w-100 py-2">Create Course</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
