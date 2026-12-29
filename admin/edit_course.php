<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch Course
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    redirect('manage_courses.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $faculty_id = $_POST['faculty_id'];
    $difficulty = $_POST['difficulty'];
    
    $thumbnail = $course['thumbnail'];
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], "../uploads/course_thumbnail/" . $thumbnail);
    }
    
    $updateStmt = $conn->prepare("UPDATE courses SET title=?, description=?, category_id=?, faculty_id=?, difficulty=?, thumbnail=? WHERE id=?");
    if ($updateStmt->execute([$title, $description, $category_id, $faculty_id, $difficulty, $thumbnail, $id])) {
        $success = "Course updated successfully.";
        // Refresh data
        $stmt->execute([$id]);
        $course = $stmt->fetch();
    } else {
        $error = "Failed to update course.";
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$faculties = $conn->query("SELECT id, name FROM users WHERE role = 'faculty' ORDER BY name")->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Edit Course</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="manage_courses.php" class="text-decoration-none text-muted">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit <?= htmlspecialchars($course['title']) ?></li>
                </ol>
            </nav>
        </div>
        <a href="manage_courses.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Back to Courses</a>
    </div>

    <?php if($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-4">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Course Title</label>
                            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($course['title']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="6" required><?= htmlspecialchars($course['description']) ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= $course['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Assign Faculty</label>
                                <select name="faculty_id" class="form-select" required>
                                    <option value="">Select Faculty</option>
                                    <?php foreach($faculties as $fac): ?>
                                        <option value="<?= $fac['id'] ?>" <?= $course['faculty_id'] == $fac['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($fac['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Difficulty</label>
                                <select name="difficulty" class="form-select" required>
                                    <option value="Beginner" <?= $course['difficulty'] == 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                                    <option value="Intermediate" <?= $course['difficulty'] == 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                                    <option value="Advanced" <?= $course['difficulty'] == 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3 text-center">
                            <label class="form-label fw-bold">Course Thumbnail</label>
                            <div class="mt-2 mb-3">
                                <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($course['thumbnail']) ?>" 
                                     class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: cover;" 
                                     onerror="this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'" id="thumbnailPreview">
                            </div>
                            <input type="file" name="thumbnail" class="form-control" accept="image/*" onchange="previewImage(this)">
                            <small class="text-muted d-block mt-1">Leave empty to keep current image</small>
                        </div>
                    </div>
                </div>
                <hr class="my-4 text-muted">
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('thumbnailPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
