<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$student_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'enroll') {
    $course_id = (int)$_POST['course_id'];
    
    // Check if already enrolled
    $check = $conn->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
    $check->execute([$student_id, $course_id]);
    if (!$check->fetch()) {
        $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
        $stmt->execute([$student_id, $course_id]);
        
        $enrollment_id = $conn->lastInsertId();
        
        // Initialize video progress for this enrollment
        $videos = $conn->prepare("SELECT id FROM videos WHERE course_id = ?");
        $videos->execute([$course_id]);
        while($v = $videos->fetch()) {
            $conn->prepare("INSERT INTO video_progress (enrollment_id, video_id, student_id) VALUES (?, ?, ?)")->execute([$enrollment_id, $v['id'], $student_id]);
        }
        
        echo "<script>alert('Successfully enrolled!'); window.location.href='course_details.php?id=$course_id';</script>";
        exit();
    } else {
        echo "<script>alert('You are already enrolled in this course.');</script>";
    }
}

// Search & Filter
$cat_id = $_GET['category'] ?? '';
$diff = $_GET['difficulty'] ?? '';

$query = "SELECT c.*, cat.name as category_name, u.name as faculty_name, 
          (SELECT COUNT(*) FROM videos WHERE course_id = c.id) as total_videos 
          FROM courses c 
          LEFT JOIN categories cat ON c.category_id = cat.id 
          LEFT JOIN users u ON c.faculty_id = u.id 
          WHERE 1=1";
$params = [];

if ($cat_id) {
    $query .= " AND c.category_id = ?";
    $params[] = $cat_id;
}
if ($diff) {
    $query .= " AND c.difficulty = ?";
    $params[] = $diff;
}
$query .= " ORDER BY c.id DESC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$courses = $stmt->fetchAll();

$categories = $conn->query("SELECT * FROM categories")->fetchAll();
$difficulties = $conn->query("SELECT DISTINCT difficulty FROM courses WHERE difficulty IS NOT NULL AND difficulty != ''")->fetchAll(PDO::FETCH_COLUMN);

// Get enrolled courses ID array
$enrollment_status = [];
$enr_stmt = $conn->prepare("SELECT course_id, status FROM enrollments WHERE student_id = ?");
$enr_stmt->execute([$student_id]);
while($row = $enr_stmt->fetch(PDO::FETCH_ASSOC)){
    $enrollment_status[$row['course_id']] = $row['status'];
}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Course Catalog</h2>
    </div>

    <!-- Filter Bar -->
    <div class="glass-card p-4 mb-4">
        <form method="GET" class="row g-4 align-items-end">
            <div class="col-md-5">
                <label class="form-label text-white fw-bold mb-2"><i class="fas fa-layer-group"></i> Course Category</label>
                <select name="category" class="form-select border-secondary shadow-sm" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $cat_id == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label text-white fw-bold mb-2"><i class="fas fa-signal"></i> Difficulty Level</label>
                <select name="difficulty" class="form-select border-secondary shadow-sm" onchange="this.form.submit()">
                    <option value="">All Difficulties</option>
                    <?php foreach($difficulties as $d): ?>
                        <option value="<?= htmlspecialchars($d) ?>" <?= $diff == $d ? 'selected' : '' ?>><?= htmlspecialchars($d) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <a href="catalog.php" class="btn btn-outline-light w-100 shadow-sm"><i class="fas fa-undo"></i> Reset</a>
            </div>
        </form>
    </div>

    <!-- Courses Grid -->
    <div class="row g-4">
        <?php foreach($courses as $c): ?>
        <div class="col-md-4" data-aos="fade-up">
            <div class="glass-card h-100 overflow-hidden d-flex flex-column">
                <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($c['thumbnail']) ?>" class="w-100" style="height: 180px; object-fit: cover;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg'">
                <div class="p-3 flex-grow-1 d-flex flex-column">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-info text-dark"><?= htmlspecialchars($c['category_name']) ?></span>
                        <span class="badge bg-secondary"><?= htmlspecialchars($c['difficulty']) ?></span>
                    </div>
                    <h5 class="mb-1"><?= htmlspecialchars($c['title']) ?></h5>
                    <p class="small text-muted mb-2">By <?= htmlspecialchars($c['faculty_name']) ?></p>
                    <p class="text-muted small flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars($c['description']) ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary">
                        <span class="small text-white"><i class="fas fa-video text-danger"></i> <?= $c['total_videos'] ?> Videos</span>
                        <?php if(isset($enrollment_status[$c['id']])): ?>
                            <?php if($enrollment_status[$c['id']] === 'completed'): ?>
                                <a href="course_details.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-award"></i> Completed</a>
                            <?php else: ?>
                                <a href="course_details.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-info text-white">Go to Course</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="enroll">
                                <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-primary-animated">Enroll Now</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($courses)): ?>
            <div class="col-12"><div class="alert alert-info">No courses found matching your criteria.</div></div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
