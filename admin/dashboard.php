<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

// Fetch Analytics
$stats = [];
$stats['students'] = $conn->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$stats['faculty'] = $conn->query("SELECT COUNT(*) FROM users WHERE role='faculty'")->fetchColumn();
$stats['courses'] = $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$stats['certificates'] = $conn->query("SELECT COUNT(*) FROM certificates")->fetchColumn();
$stats['pending_faculty'] = $conn->query("SELECT COUNT(*) FROM users WHERE role='faculty' AND status='pending'")->fetchColumn();

// Calculate Enrollment Trends for trailing 6 months
$currentYear = (int)date('Y');
$currentMonth = (int)date('n');

$monthsData = [];
for ($i = 5; $i >= 0; $i--) {
    $m = $currentMonth - $i;
    $y = $currentYear;
    while ($m <= 0) {
        $m += 12;
        $y -= 1;
    }
    $ym = sprintf('%04d-%02d', $y, $m);
    $ts = mktime(0, 0, 0, $m, 1, $y);
    $monthsData[$ym] = [
        'short_label' => date('M', $ts),
        'full_label'  => date('M Y', $ts),
        'count'       => 0
    ];
}

$startDate = array_key_first($monthsData) . '-01 00:00:00';
$endDate = date('Y-m-d H:i:s');

try {
    $enrollStmt = $conn->prepare("
        SELECT DATE_FORMAT(e.enrolled_at, '%Y-%m') AS ym, COUNT(DISTINCT e.id) AS cnt
        FROM enrollments e
        JOIN users u ON e.student_id = u.id
        JOIN courses c ON e.course_id = c.id
        WHERE e.enrolled_at IS NOT NULL
          AND e.enrolled_at >= ?
          AND e.enrolled_at <= ?
        GROUP BY ym
        ORDER BY ym ASC
    ");
    $enrollStmt->execute([$startDate, $endDate]);

    while ($row = $enrollStmt->fetch(PDO::FETCH_ASSOC)) {
        if (isset($monthsData[$row['ym']])) {
            $monthsData[$row['ym']]['count'] = (int)$row['cnt'];
        }
    }
} catch (PDOException $ex) {
    error_log("Enrollment trends query error: " . $ex->getMessage());
}

$chart_labels = array_column($monthsData, 'short_label');
$chart_full_labels = array_column($monthsData, 'full_label');
$chart_data = array_column($monthsData, 'count');
?>
<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard Analytics</h2>
        <select class="form-select w-auto theme-selector shadow-sm" onchange="setTheme(this.value)">
            <option value="system">🖥️ System Theme</option>
            <option value="light">☀️ Light Mode</option>
            <option value="dark">🌙 Dark Mode</option>
        </select>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="glass-card p-4 text-center">
                <i class="fas fa-user-graduate fs-1 text-primary mb-2"></i>
                <h3><?= $stats['students'] ?></h3>
                <p class="mb-0 text-muted">Total Students</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="glass-card p-4 text-center">
                <i class="fas fa-chalkboard-teacher fs-1 text-success mb-2"></i>
                <h3><?= $stats['faculty'] ?></h3>
                <p class="mb-0 text-muted">Total Faculty</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
            <div class="glass-card p-4 text-center">
                <i class="fas fa-book fs-1 text-warning mb-2"></i>
                <h3><?= $stats['courses'] ?></h3>
                <p class="mb-0 text-muted">Total Courses</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
            <div class="glass-card p-4 text-center">
                <i class="fas fa-certificate fs-1 text-info mb-2"></i>
                <h3><?= $stats['certificates'] ?></h3>
                <p class="mb-0 text-muted">Certificates Issued</p>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8" data-aos="fade-right">
            <div class="glass-card p-4">
                <h4>Enrollment Trends</h4>
                <canvas id="enrollmentChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-left">
            <div class="glass-card p-4">
                <h4>Pending Faculty Approvals</h4>
                <?php if($stats['pending_faculty'] > 0): ?>
                    <div class="alert alert-warning">
                        You have <?= $stats['pending_faculty'] ?> faculty members awaiting approval.
                        <br><br>
                        <a href="manage_faculty.php" class="btn btn-sm btn-warning">Review Now</a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success">No pending approvals.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('enrollmentChart').getContext('2d');
    const fullLabels = <?= json_encode($chart_full_labels) ?>;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [{
                label: 'New Enrollments',
                data: <?= json_encode($chart_data) ?>,
                borderColor: '#4361ee',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(67, 97, 238, 0.2)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        title: function(context) {
                            const idx = context[0].dataIndex;
                            return fullLabels[idx] || context[0].label;
                        },
                        label: function(context) {
                            return 'New Enrollments: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
