<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/ai_behaviour_analyzer.php';

// Fetch options for filters
$courses = $conn->query("SELECT id, title FROM courses ORDER BY title")->fetchAll();
$faculties = $conn->query("SELECT id, name FROM users WHERE role = 'faculty' ORDER BY name")->fetchAll();
$departments = $conn->query("SELECT DISTINCT department FROM users WHERE department IS NOT NULL AND department != ''")->fetchAll();
$students = $conn->query("SELECT id, name FROM users WHERE role = 'student' ORDER BY name")->fetchAll();

$filters = [
    'course_id' => $_GET['course_id'] ?? '',
    'faculty_id' => $_GET['faculty_id'] ?? '',
    'department' => $_GET['department'] ?? '',
    'student_id' => $_GET['student_id'] ?? '',
];

$ai = analyzeLearningBehaviour($conn, $filters);

?>
<style>
    :root {
        --primary: #8B5CF6;
        --primary-light: #C4B5FD;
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
        <h2 class="fw-bold mb-1">Student Learning Behaviour</h2>
        <p class="text-muted mb-4">Monitor how students interact with courses, videos, and quizzes.</p>

        <!-- Filters -->
        <form class="card stat-card p-3 mb-4" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="small fw-bold">Course</label>
                    <select name="course_id" class="form-select border-0 bg-light">
                        <option value="">All Courses</option>
                        <?php foreach($courses as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $filters['course_id'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold">Faculty</label>
                    <select name="faculty_id" class="form-select border-0 bg-light">
                        <option value="">All Faculty</option>
                        <?php foreach($faculties as $f): ?>
                            <option value="<?= $f['id'] ?>" <?= $filters['faculty_id'] == $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold">Department</label>
                    <select name="department" class="form-select border-0 bg-light">
                        <option value="">All Departments</option>
                        <?php foreach($departments as $d): ?>
                            <option value="<?= htmlspecialchars($d['department']) ?>" <?= $filters['department'] == $d['department'] ? 'selected' : '' ?>><?= htmlspecialchars($d['department']) ?></option>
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
                    <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fas fa-filter"></i> Filter</button>
                    <?php if(!empty(array_filter($filters))): ?>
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
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3"><i class="fas fa-clock"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Learning Hours</p>
                            <h3 class="fw-bold mb-0"><?= $ai['total_learning_hours'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-info bg-opacity-10 text-info me-3"><i class="fas fa-play-circle"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Avg Watch %</p>
                            <h3 class="fw-bold mb-0"><?= $ai['video_avg_watch'] ?>%</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="fas fa-check-double"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Avg Quiz Score</p>
                            <h3 class="fw-bold mb-0"><?= $ai['avg_quiz_score'] ?>%</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card p-3" style="border: 2px solid var(--primary-light);">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-primary text-white shadow-sm me-3"><i class="fas fa-bolt"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Effectiveness</p>
                            <h3 class="fw-bold mb-0 text-primary"><?= $ai['effectiveness_score'] ?> <span class="fs-6 text-muted">/ 100</span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Panel -->
        <div class="card stat-card ai-panel p-4 mb-4">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-brain me-2"></i> AI Behavioural Observations</h5>
                    <ul class="list-unstyled mb-0">
                        <?php foreach($ai['insights'] as $insight): ?>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-lightbulb text-warning mt-1 me-2"></i> 
                                <span class="text-dark fw-medium"><?= htmlspecialchars($insight) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-md-4 border-start">
                    <h5 class="fw-bold mb-3"><i class="fas fa-chart-line me-2 text-success"></i> Predictive Analytics</h5>
                    
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small fw-bold">Dropout Risk</span>
                        <span class="text-danger fw-bold"><?= $ai['predictions']['dropout_risk'] ?></span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small fw-bold">Completion Probability</span>
                        <span class="text-success fw-bold"><?= $ai['predictions']['completion_probability'] ?></span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small fw-bold">Expected Quiz Perf.</span>
                        <span class="text-primary fw-bold"><?= $ai['predictions']['expected_quiz_performance'] ?></span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span class="text-muted small fw-bold">Student Satisfaction</span>
                        <span class="text-info fw-bold"><?= $ai['predictions']['satisfaction_score'] ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card stat-card p-4 h-100">
                    <h6 class="fw-bold text-muted text-uppercase mb-3">Quiz Performance Distribution</h6>
                    <div class="chart-container"><canvas id="quizChart"></canvas></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card p-4 h-100">
                    <h6 class="fw-bold text-muted text-uppercase mb-3">Video Engagement Events</h6>
                    <div class="d-flex justify-content-around mb-4 text-center">
                        <div>
                            <h2 class="text-warning mb-0"><i class="fas fa-pause-circle"></i></h2>
                            <span class="small fw-bold text-muted">Pauses</span>
                        </div>
                        <div>
                            <h2 class="text-info mb-0"><i class="fas fa-redo"></i></h2>
                            <span class="small fw-bold text-muted">Replays</span>
                        </div>
                        <div>
                            <h2 class="text-danger mb-0"><i class="fas fa-forward"></i></h2>
                            <span class="small fw-bold text-muted">Skips</span>
                        </div>
                    </div>
                    <div class="chart-container" style="height: 200px;"><canvas id="videoChart"></canvas></div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Basic placeholder charts for UI completion
    new Chart(document.getElementById('quizChart'), {
        type: 'bar',
        data: {
            labels: ['0-20%', '21-40%', '41-60%', '61-80%', '81-100%'],
            datasets: [{
                label: 'Students',
                data: [5, 12, 25, 40, 18], // Dynamic data would be loaded via an API endpoint in production
                backgroundColor: '#8B5CF6',
                borderRadius: 4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('videoChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pauses', 'Replays', 'Skips'],
            datasets: [{
                data: [300, 150, 45],
                backgroundColor: ['#F59E0B', '#3B82F6', '#EF4444']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '75%' }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
