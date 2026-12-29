<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../config/database.php';

// Handle direct ?export=csv or ?export=excel requests before ANY output/header is sent
if (isset($_GET['export']) && in_array(strtolower($_GET['export']), ['csv', 'excel', 'xlsx', 'xls'])) {
    $_GET['format'] = strtolower($_GET['export']);
    require_once __DIR__ . '/export_students_progress.php';
    exit;
}

require_once __DIR__ . '/../includes/header.php';

$faculty_id = $_SESSION['user_id'];

require_once __DIR__ . '/includes/progress_data.php';

// Fetch faculty courses for filter
$courses_stmt = $conn->prepare("SELECT id, title FROM courses WHERE faculty_id = ? ORDER BY title ASC");
$courses_stmt->execute([$faculty_id]);
$courses = $courses_stmt->fetchAll();

// Filters
$filter_course = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';

// Build export URLs preserving current filters
$export_params = [];
if ($filter_course) $export_params['course_id'] = $filter_course;
if ($filter_status) $export_params['status'] = $filter_status;

$export_csv_url = "export_students_progress.php?format=csv" . (!empty($export_params) ? '&' . http_build_query($export_params) : '');
$export_excel_url = "export_students_progress.php?format=excel" . (!empty($export_params) ? '&' . http_build_query($export_params) : '');

// Fetch unified real data for charts and table
$progress_data = getFacultyStudentsProgressData($conn, $faculty_id, $filter_course ?: null, $filter_status ?: null);
$enrollments = $progress_data['rows'];
$completed = $progress_data['counts']['completed'];
$in_progress = $progress_data['counts']['in_progress'];
$not_started = $progress_data['counts']['not_started'];

$chart_course_labels = $progress_data['quiz_chart']['labels'];
$chart_full_labels = $progress_data['quiz_chart']['full_labels'];
$chart_quiz_data = $progress_data['quiz_chart']['data'];

?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Student Progress</h2>
            <p class="text-secondary small">Track and analyze student learning metrics across your assigned courses.</p>
        </div>
        <div>
            <a href="<?= htmlspecialchars($export_csv_url) ?>" id="btnExportCsv" class="btn btn-outline-primary shadow-sm rounded-pill px-4"><i class="fas fa-file-csv me-2"></i> Export CSV</a>
            <a href="<?= htmlspecialchars($export_excel_url) ?>" id="btnExportExcel" class="btn btn-outline-success shadow-sm rounded-pill px-4"><i class="fas fa-file-excel me-2"></i> Export Excel</a>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4 text-center">
                    <h6 class="fw-bold mb-3 text-secondary text-start">Overall Completion Status</h6>
                    <div style="height: 250px; display: flex; justify-content: center; align-items: center;">
                        <?php if($completed == 0 && $in_progress == 0 && $not_started == 0): ?>
                            <p class="text-muted">No analytics available.</p>
                        <?php else: ?>
                            <canvas id="completionChart"></canvas>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-secondary">Average Quiz Performance by Course</h6>
                    <div style="height: 250px; display: flex; justify-content: center; align-items: center;">
                        <?php if(empty($chart_quiz_data)): ?>
                            <p class="text-muted">No analytics available.</p>
                        <?php else: ?>
                            <canvas id="quizChart"></canvas>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Course Filter</label>
                    <select name="course_id" class="form-select bg-light border-0">
                        <option value="">All My Courses</option>
                        <?php foreach($courses as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $filter_course == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">Status</label>
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">All Statuses</option>
                        <option value="completed" <?= $filter_status == 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="in_progress" <?= $filter_status == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="not_started" <?= $filter_status == 'not_started' ? 'selected' : '' ?>>Not Started</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filter</button>
                </div>
                <?php if($filter_course || $filter_status): ?>
                <div class="col-md-2">
                    <a href="students_progress.php" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 1000px;">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4 border-0">Student</th>
                            <th class="border-0">Course</th>
                            <th class="border-0">Current Mod</th>
                            <th class="border-0" style="width: 15%">Progress</th>
                            <th class="border-0">Quiz Score</th>
                            <th class="border-0">Status</th>
                            <th class="pe-4 border-0 text-end">Completion Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($enrollments)): ?>
                            <tr><td colspan="7" class="text-center py-5 text-muted">No student progress data found.</td></tr>
                        <?php else: ?>
                            <?php foreach($enrollments as $e): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($e['profile_pic'] ?? 'default-avatar.png') ?>" class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
                                        <div>
                                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($e['student_name']) ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="small fw-bold text-secondary"><?= htmlspecialchars($e['course_title']) ?></span></td>
                                <td>
                                    <span class="badge bg-light text-dark border">Mod <?= (int)$e['calc_mod'] ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                            <div class="progress-bar bg-purple-primary" style="width: <?= round($e['calc_progress']) ?>%"></div>
                                        </div>
                                        <span class="small fw-bold"><?= round($e['calc_progress']) ?>%</span>
                                    </div>
                                </td>
                                <td>
                                    <?php if($e['calc_quiz'] !== null && (float)$e['calc_quiz'] > 0): ?>
                                        <span class="fw-bold <?= $e['calc_quiz'] >= 80 ? 'text-success' : 'text-warning' ?>"><?= $e['calc_quiz'] ?>%</span>
                                    <?php else: ?>
                                        <span class="text-muted small">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($e['calc_state'] === 'completed'): ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i> Completed</span>
                                    <?php elseif($e['calc_state'] === 'in_progress'): ?>
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2"><i class="fas fa-spinner fa-spin me-1"></i> In Progress</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fas fa-hourglass-start me-1"></i> Not Started</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4 text-end">
                                    <span class="small text-secondary"><?= !empty($e['completed_at']) ? date('M j, Y', strtotime($e['completed_at'])) : '-' ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.bg-purple-primary { background-color: var(--purple-primary, #6D5EF6) !important; }
.text-purple-primary { color: var(--purple-primary, #6D5EF6) !important; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Completion Chart
    const canvasComp = document.getElementById('completionChart');
    if (canvasComp) {
        const ctxComp = canvasComp.getContext('2d');
        new Chart(ctxComp, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'In Progress', 'Not Started'],
                datasets: [{
                    data: [<?= (int)$completed ?>, <?= (int)$in_progress ?>, <?= (int)$not_started ?>],
                    backgroundColor: ['#10B981', '#F59E0B', '#9CA3AF'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                cutout: '70%'
            }
        });
    }

    // Quiz Chart
    const canvasQuiz = document.getElementById('quizChart');
    if (canvasQuiz) {
        const fullTitles = <?= json_encode($chart_full_labels) ?>;
        const ctxQuiz = canvasQuiz.getContext('2d');
        new Chart(ctxQuiz, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chart_course_labels) ?>,
                datasets: [{
                    label: 'Avg Quiz Score (%)',
                    data: <?= json_encode($chart_quiz_data) ?>,
                    backgroundColor: '#6D5EF6',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            title: function(context) {
                                const index = context[0].dataIndex;
                                return fullTitles[index] || context[0].label;
                            },
                            label: function(context) {
                                return 'Avg Quiz Score: ' + context.parsed.y + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) { return value + '%'; }
                        }
                    }
                }
            }
        });
    }

    // Dynamic export button URL synchronization
    const courseSelect = document.querySelector('select[name="course_id"]');
    const statusSelect = document.querySelector('select[name="status"]');
    const btnCsv = document.getElementById('btnExportCsv');
    const btnExcel = document.getElementById('btnExportExcel');

    function syncExportUrls() {
        const params = new URLSearchParams();
        if (courseSelect && courseSelect.value) params.set('course_id', courseSelect.value);
        if (statusSelect && statusSelect.value) params.set('status', statusSelect.value);

        const qs = params.toString() ? '&' + params.toString() : '';
        if (btnCsv) btnCsv.href = 'export_students_progress.php?format=csv' + qs;
        if (btnExcel) btnExcel.href = 'export_students_progress.php?format=excel' + qs;
    }

    if (courseSelect) courseSelect.addEventListener('change', syncExportUrls);
    if (statusSelect) statusSelect.addEventListener('change', syncExportUrls);
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
