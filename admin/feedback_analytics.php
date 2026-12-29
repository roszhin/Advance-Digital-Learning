<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/ai_analyzer.php';

// Fetch options for filters
$courses = $conn->query("SELECT id, title FROM courses ORDER BY title")->fetchAll(PDO::FETCH_ASSOC);
$faculties = $conn->query("SELECT id, name FROM users WHERE role = 'faculty' ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$departments = $conn->query("SELECT DISTINCT department FROM users WHERE department IS NOT NULL AND department != '' ORDER BY department")->fetchAll(PDO::FETCH_ASSOC);

// Handle Filters
$filter_course = $_GET['course_id'] ?? '';
$filter_faculty = $_GET['faculty_id'] ?? '';
$filter_department = $_GET['department'] ?? '';
$filter_date_from = $_GET['date_from'] ?? '';
$filter_date_to = $_GET['date_to'] ?? '';

$filters = [
    'course_id' => $filter_course,
    'faculty_id' => $filter_faculty,
    'department' => $filter_department,
    'date_from' => $filter_date_from,
    'date_to' => $filter_date_to,
];

// AI Analysis
$ai = analyzeReviews($conn, $filters);

// Additional queries for specific charts
$where = [];
$params = [];
if ($filter_course) { $where[] = "r.course_id = ?"; $params[] = $filter_course; }
if ($filter_faculty) { $where[] = "r.faculty_id = ?"; $params[] = $filter_faculty; }
if ($filter_date_from) { $where[] = "r.review_date >= ?"; $params[] = $filter_date_from; }
if ($filter_date_to) { $where[] = "r.review_date <= ?"; $params[] = $filter_date_to . ' 23:59:59'; }
if ($filter_department) { $where[] = "u.department = ?"; $params[] = $filter_department; }

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Monthly Trend
$trendQuery = "SELECT DATE_FORMAT(r.review_date, '%Y-%m') as month, COUNT(*) as count 
               FROM course_reviews r 
               LEFT JOIN users u ON r.student_id = u.id
               $whereClause 
               GROUP BY month ORDER BY month LIMIT 12";
$trendStmt = $conn->prepare($trendQuery);
$trendStmt->execute($params);
$trendLabels = [];
$trendData = [];
foreach ($trendStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $trendLabels[] = date('M Y', strtotime($row['month'] . '-01'));
    $trendData[] = (int)$row['count'];
}

// Course Comparison
$courseCompQuery = "SELECT c.title, AVG(r.rating) as avg_rating 
                    FROM course_reviews r 
                    JOIN courses c ON r.course_id = c.id 
                    LEFT JOIN users u ON r.student_id = u.id
                    $whereClause 
                    GROUP BY c.id ORDER BY avg_rating DESC LIMIT 10";
$courseCompStmt = $conn->prepare($courseCompQuery);
$courseCompStmt->execute($params);
$courseLabels = [];
$courseData = [];
foreach ($courseCompStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $courseLabels[] = mb_strimwidth($row['title'], 0, 20, "...");
    $courseData[] = round($row['avg_rating'], 1);
}

// Faculty Comparison
$facultyCompQuery = "SELECT f.name, AVG(r.rating) as avg_rating 
                     FROM course_reviews r 
                     JOIN users f ON r.faculty_id = f.id 
                     LEFT JOIN users u ON r.student_id = u.id
                     $whereClause 
                     GROUP BY f.id ORDER BY avg_rating DESC LIMIT 10";
$facultyCompStmt = $conn->prepare($facultyCompQuery);
$facultyCompStmt->execute($params);
$facultyLabels = [];
$facultyData = [];
foreach ($facultyCompStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $facultyLabels[] = $row['name'];
    $facultyData[] = round($row['avg_rating'], 1);
}
?>
<style>
    :root {
        --purple-primary: #6D5EF6;
        --purple-secondary: #8B5CF6;
        --purple-light: #C4B5FD;
        --purple-bg: #F5F3FF;
        --text-main: #1E293B;
        --text-muted: #64748B;
    }
    
    .stat-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    
    .ai-summary-card {
        border: 1px solid var(--purple-light);
    }
    .ai-header-text {
        background: linear-gradient(90deg, var(--purple-primary) 0%, var(--purple-secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .chart-container { position: relative; height: 320px; width: 100%; }
    .filter-bar {
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    
    .progress-stacked { height: 1.5rem; border-radius: 1rem; overflow: hidden; }
    .insight-badge { padding: 0.5rem 1rem; border-radius: 2rem; font-size: 0.85rem; font-weight: 500; }
    
    .list-group-item { background: transparent; border-color: rgba(0,0,0,0.05); }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="d-flex">
    <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
    
    <div class="main-content flex-grow-1 p-4 w-100">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Learning Effectiveness Analytics</h2>
                <p class="text-muted mb-0">AI-powered insights derived from student feedback.</p>
            </div>
            <button class="btn btn-outline-primary fw-bold" onclick="window.print()"><i class="fas fa-print me-2"></i>Export Report</button>
        </div>

        <!-- Filters -->
        <form class="filter-bar mb-4" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Course</label>
                    <select name="course_id" class="form-select border-0 bg-light">
                        <option value="">All Courses</option>
                        <?php foreach($courses as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $filter_course == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Faculty</label>
                    <select name="faculty_id" class="form-select border-0 bg-light">
                        <option value="">All Faculty</option>
                        <?php foreach($faculties as $f): ?>
                            <option value="<?= $f['id'] ?>" <?= $filter_faculty == $f['id'] ? 'selected' : '' ?>><?= htmlspecialchars($f['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Department</label>
                    <select name="department" class="form-select border-0 bg-light">
                        <option value="">All Departments</option>
                        <?php foreach($departments as $d): ?>
                            <option value="<?= htmlspecialchars($d['department']) ?>" <?= $filter_department == $d['department'] ? 'selected' : '' ?>><?= htmlspecialchars($d['department']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">From Date</label>
                    <input type="date" name="date_from" class="form-control border-0 bg-light" value="<?= htmlspecialchars($filter_date_from) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">To Date</label>
                    <input type="date" name="date_to" class="form-control border-0 bg-light" value="<?= htmlspecialchars($filter_date_to) ?>">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fas fa-filter me-2"></i>Filter</button>
                    <?php if(!empty(array_filter($filters))): ?>
                        <a href="feedback_analytics.php" class="btn btn-light"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Top Metrics -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card p-3 h-100">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3"><i class="fas fa-star"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Average Rating</p>
                            <h3 class="fw-bold mb-0"><?= number_format($ai['avg_rating'], 1) ?> <span class="fs-6 text-muted">/ 5.0</span></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 h-100">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="fas fa-thumbs-up"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Recommendation Rate</p>
                            <h3 class="fw-bold mb-0"><?= $ai['recommendation_pct'] ?>%</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 h-100">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-info bg-opacity-10 text-info me-3"><i class="fas fa-comments"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Total Reviews</p>
                            <h3 class="fw-bold mb-0"><?= number_format($ai['total_reviews']) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 h-100" style="background-color: #F8F7FF; border: 1px solid var(--purple-light);">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-white text-primary shadow-sm me-3"><i class="fas fa-bolt"></i></div>
                        <div>
                            <p class="text-muted mb-0 small fw-bold text-uppercase">Effectiveness Score</p>
                            <h3 class="fw-bold mb-0 text-primary"><?= $ai['effectiveness_score'] ?> <span class="fs-6 text-muted">/ 100</span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin AI Insights -->
        <div class="card ai-summary-card p-4 mb-4">
            <div class="d-flex align-items-center mb-4">
                <div class="stat-icon bg-white shadow-sm me-3 text-primary"><i class="fas fa-brain"></i></div>
                <div>
                    <h4 class="fw-bold mb-0 ai-header-text">AI Executive Summary</h4>
                    <p class="text-muted mb-0 small">Automated insights extracted from <?= $ai['total_reviews'] ?> student reviews.</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <h6 class="fw-bold text-success mb-3"><i class="fas fa-check-circle me-2"></i>Positive Insights</h6>
                    <ul class="list-unstyled mb-0">
                        <?php foreach($ai['positive_highlights'] as $highlight): ?>
                            <li class="mb-3 text-secondary small d-flex">
                                <i class="fas fa-circle text-success mt-1 me-2" style="font-size:6px;"></i> 
                                <span><?= htmlspecialchars($highlight) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold text-danger mb-3"><i class="fas fa-exclamation-circle me-2"></i>Critical Issues</h6>
                    <ul class="list-unstyled mb-0">
                        <?php foreach($ai['common_complaints'] as $complaint): ?>
                            <li class="mb-3 text-secondary small d-flex">
                                <i class="fas fa-circle text-danger mt-1 me-2" style="font-size:6px;"></i> 
                                <span><?= htmlspecialchars($complaint) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="fas fa-lightbulb me-2"></i>AI Recommendations</h6>
                    <ul class="list-unstyled mb-0">
                        <?php foreach($ai['recommendations'] as $rec): ?>
                            <li class="mb-3 text-secondary small d-flex">
                                <i class="fas fa-arrow-right text-primary mt-1 me-2"></i> 
                                <span class="fw-medium text-dark"><?= htmlspecialchars($rec) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Top Issues & Appreciated Features -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-4">Top Learning Obstacles</h5>
                    <div class="d-flex flex-column gap-3">
                        <?php $i=1; foreach(array_slice($ai['top_problems'], 0, 5) as $prob): ?>
                        <div class="d-flex align-items-center">
                            <div class="fw-bold text-muted me-3 fs-5" style="width: 25px;"><?= $i++ ?>.</div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-medium"><?= htmlspecialchars($prob['name']) ?></span>
                                    <span class="text-danger fw-bold"><?= $prob['percentage'] ?>%</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-danger rounded-pill" style="width: <?= $prob['percentage'] ?>%"></div>
                                </div>
                                <div class="small text-muted mt-1">Mentioned by <?= $prob['percentage'] ?>% of students</div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if(empty($ai['top_problems'])) echo "<p class='text-muted small'>No significant issues reported yet.</p>"; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-4">Most Appreciated Features</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach(array_slice($ai['top_appreciated'], 0, 10) as $app): ?>
                            <div class="insight-badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                <i class="fas fa-heart me-1"></i> <?= htmlspecialchars($app['name']) ?> 
                                <span class="badge bg-success ms-1"><?= $app['count'] ?></span>
                            </div>
                        <?php endforeach; ?>
                        <?php if(empty($ai['top_appreciated'])) echo "<p class='text-muted small'>No positive features extracted yet.</p>"; ?>
                    </div>
                    
                    <h5 class="fw-bold mb-3 mt-4">Keyword Clusters</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach(array_slice($ai['keyword_clusters'], 0, 5) as $cluster): ?>
                            <div class="insight-badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                <i class="fas fa-layer-group me-1"></i> <?= htmlspecialchars($cluster['cluster']) ?> 
                                <span class="badge bg-primary ms-1"><?= $cluster['mentions'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visual Analytics (Charts) Row 1 -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3">Rating Distribution</h5>
                    <div class="chart-container"><canvas id="ratingChart"></canvas></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3">Learning Experience</h5>
                    <div class="chart-container"><canvas id="expChart"></canvas></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3">Sentiment & Recommendation</h5>
                    <div class="mb-4">
                        <h6 class="small text-muted fw-bold text-uppercase mb-2">Review Sentiment</h6>
                        <div class="progress-stacked shadow-sm">
                            <div class="progress" role="progressbar" style="width: <?= $ai['sentiment']['positive_pct'] ?>%">
                                <div class="progress-bar bg-success"><?= $ai['sentiment']['positive_pct'] ?>%</div>
                            </div>
                            <div class="progress" role="progressbar" style="width: <?= $ai['sentiment']['neutral_pct'] ?>%">
                                <div class="progress-bar bg-secondary"><?= $ai['sentiment']['neutral_pct'] ?>%</div>
                            </div>
                            <div class="progress" role="progressbar" style="width: <?= $ai['sentiment']['negative_pct'] ?>%">
                                <div class="progress-bar bg-danger"><?= $ai['sentiment']['negative_pct'] ?>%</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-1 small text-muted">
                            <span>Positive</span><span>Neutral</span><span>Negative</span>
                        </div>
                    </div>
                    <div class="chart-container" style="height:200px;"><canvas id="recChart"></canvas></div>
                </div>
            </div>
        </div>

        <!-- Visual Analytics (Charts) Row 2 -->
        <div class="row g-4 mb-4">
            <div class="col-md-8">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3">Issue Frequency</h5>
                    <div class="chart-container"><canvas id="issuesChart"></canvas></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3">Monthly Feedback Trend</h5>
                    <div class="chart-container"><canvas id="trendChart"></canvas></div>
                </div>
            </div>
        </div>

        <!-- Comparisons -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3">Course Comparison (Avg Rating)</h5>
                    <div class="chart-container"><canvas id="courseChart"></canvas></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3">Faculty Comparison (Avg Rating)</h5>
                    <div class="chart-container"><canvas id="facultyChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart Defaults
    Chart.defaults.font.family = "'Inter', 'Segoe UI', sans-serif";
    Chart.defaults.color = '#64748B';
    const purplePalette = ['#6D5EF6', '#8B5CF6', '#A78BFA', '#C4B5FD', '#DDD6FE'];
    
    // Rating Distribution
    const ratingDist = <?= json_encode($ai['rating_distribution']) ?>;
    new Chart(document.getElementById('ratingChart'), {
        type: 'bar',
        data: {
            labels: ['1 Star', '2 Stars', '3 Stars', '4 Stars', '5 Stars'],
            datasets: [{
                label: 'Reviews',
                data: [ratingDist[1]||0, ratingDist[2]||0, ratingDist[3]||0, ratingDist[4]||0, ratingDist[5]||0],
                backgroundColor: '#8B5CF6',
                borderRadius: 6
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // Experience Distribution
    const expDist = <?= json_encode($ai['experience_distribution']) ?>;
    const expLabels = ['Excellent', 'Very Good', 'Good', 'Average', 'Poor'];
    const expData = expLabels.map(l => expDist[l] || 0);
    new Chart(document.getElementById('expChart'), {
        type: 'doughnut',
        data: {
            labels: expLabels,
            datasets: [{ data: expData, backgroundColor: ['#10B981', '#34D399', '#60A5FA', '#FBBF24', '#EF4444'] }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom' } } }
    });

    // Recommendation Distribution
    const recDist = <?= json_encode($ai['recommendation_dist']) ?>;
    new Chart(document.getElementById('recChart'), {
        type: 'pie',
        data: {
            labels: ['Yes', 'Maybe', 'No'],
            datasets: [{ data: [recDist['Yes']||0, recDist['Maybe']||0, recDist['No']||0], backgroundColor: ['#10B981', '#FBBF24', '#EF4444'] }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    // Issue Frequency
    const topProbs = <?= json_encode(array_slice($ai['top_problems'], 0, 10)) ?>;
    new Chart(document.getElementById('issuesChart'), {
        type: 'bar',
        data: {
            labels: topProbs.map(p => p.name),
            datasets: [{ label: 'Frequency', data: topProbs.map(p => p.count), backgroundColor: '#EF4444', borderRadius: 4 }]
        },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // Monthly Trend
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($trendLabels) ?>,
            datasets: [{
                label: 'Reviews Received',
                data: <?= json_encode($trendData) ?>,
                borderColor: '#6D5EF6', backgroundColor: 'rgba(109, 94, 246, 0.1)',
                fill: true, tension: 0.4, borderWidth: 3, pointBackgroundColor: '#6D5EF6'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    // Course Comparison
    new Chart(document.getElementById('courseChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($courseLabels) ?>,
            datasets: [{ label: 'Avg Rating', data: <?= json_encode($courseData) ?>, backgroundColor: '#60A5FA', borderRadius: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 5 } } }
    });

    // Faculty Comparison
    new Chart(document.getElementById('facultyChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($facultyLabels) ?>,
            datasets: [{ label: 'Avg Rating', data: <?= json_encode($facultyData) ?>, backgroundColor: '#A78BFA', borderRadius: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 5 } } }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
