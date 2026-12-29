<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/ai_behaviour_analyzer.php';

$faculty_id = $_SESSION['user_id'];

// Fetch only this faculty's courses
$courses = $conn->prepare("SELECT id, title FROM courses WHERE faculty_id = ? ORDER BY title");
$courses->execute([$faculty_id]);
$courses = $courses->fetchAll();

// Fetch only students enrolled in this faculty's courses
$students = $conn->prepare("SELECT DISTINCT u.id, u.name FROM users u JOIN enrollments e ON u.id = e.student_id JOIN courses c ON e.course_id = c.id WHERE c.faculty_id = ? ORDER BY u.name");
$students->execute([$faculty_id]);
$students = $students->fetchAll();

$filters = [
    'faculty_id' => $faculty_id, // Hardcode restriction
    'course_id' => $_GET['course_id'] ?? '',
    'student_id' => $_GET['student_id'] ?? '',
];

$ai = analyzeLearningBehaviour($conn, $filters);
?>
<style>
    :root {
        --primary: #10B981;
        --primary-light: #A7F3D0;
    }
    .main-content { min-height: 100vh; }
    .stat-card { border-radius: 16px; border: none; }
    .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
    .ai-panel { border: 1px solid var(--primary-light); border-radius: 16px; }
    .chart-container { position: relative; height: 300px; width: 100%; }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="d-flex">
    <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
    
    <div class="main-content flex-grow-1 p-4 w-100">
        <h2 class="fw-bold mb-1">My Students' Learning Behaviour</h2>
        <p class="text-muted mb-4">Analyze engagement and identify learning difficulties in your courses.</p>

        <!-- Filters -->
        <form class="card stat-card p-3 mb-4" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="small fw-bold">Course</label>
                    <select name="course_id" class="form-select border-0 bg-light">
                        <option value="">All My Courses</option>
                        <?php foreach($courses as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $filters['course_id'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold">Student</label>
                    <select name="student_id" class="form-select border-0 bg-light">
                        <option value="">All Students</option>
                        <?php foreach($students as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $filters['student_id'] == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100 fw-bold"><i class="fas fa-filter"></i> Filter</button>
                    <?php if(!empty($_GET['course_id']) || !empty($_GET['student_id'])): ?>
                        <a href="learning_behaviour.php" class="btn btn-light"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- KPI Row -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="fas fa-clock"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Study Time</p>
                            <h3 class="fw-bold mb-0"><?= $ai['total_learning_hours'] ?> hrs</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-info bg-opacity-10 text-info me-3"><i class="fas fa-exclamation-triangle"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Hardest Module</p>
                            <h5 class="fw-bold mb-0 mt-2"><?= $ai['most_difficult_module'] ?></h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3"><i class="fas fa-redo"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Avg Quiz Attempts</p>
                            <h3 class="fw-bold mb-0"><?= $ai['avg_quiz_attempts'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card p-3" style="border: 2px solid var(--primary-light);">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success text-white shadow-sm me-3"><i class="fas fa-chart-line"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Teaching Score</p>
                            <h3 class="fw-bold mb-0 text-success"><?= $ai['effectiveness_score'] ?> <span class="fs-6 text-muted">/ 100</span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Panel -->
        <div class="card stat-card ai-panel p-4 mb-4">
            <h5 class="fw-bold mb-3 text-success"><i class="fas fa-robot me-2"></i> Teaching Recommendations</h5>
            <div class="row">
                <div class="col-12">
                    <ul class="list-unstyled mb-0">
                        <?php foreach($ai['insights'] as $insight): ?>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-arrow-right text-success mt-1 me-2"></i> 
                                <span class="text-dark fw-medium"><?= htmlspecialchars($insight) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
