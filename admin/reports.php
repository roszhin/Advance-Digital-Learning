<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

// Fetch quick summary stats for reports
$stats = [
    'students' => $conn->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
    'courses'  => $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
    'faculty'  => $conn->query("SELECT COUNT(*) FROM users WHERE role='faculty'")->fetchColumn(),
    'reviews'  => $conn->query("SELECT COUNT(*) FROM course_reviews")->fetchColumn()
];

// Fetch courses for the filter dropdown
$all_courses = $conn->query("SELECT id, title FROM courses ORDER BY title ASC")->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" id="print-header">
        <div>
            <h2 class="fw-bold mb-0">System Reports</h2>
            <p class="text-secondary small">Comprehensive analytics and data exports.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary bg-white shadow-sm" id="btnExportCSV" disabled onclick="exportData('export_csv')"><i class="fas fa-file-csv text-success me-2"></i>Export CSV</button>
            <button class="btn btn-outline-secondary bg-white shadow-sm" id="btnExportExcel" disabled onclick="exportData('export_excel')"><i class="fas fa-file-excel text-success me-2"></i>Export Excel</button>
            <button class="btn btn-primary shadow-sm" id="btnPrint" disabled onclick="printReport()"><i class="fas fa-print me-2"></i>Print Report</button>
        </div>
    </div>

    <!-- Quick Stats Overview (Hidden during print) -->
    <div class="row g-4 mb-4 hide-on-print">
        <div class="col-md-3">
            <div class="glass-card p-4 text-center h-100">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-user-graduate fa-2x"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= $stats['students'] ?></h3>
                <span class="text-secondary small text-uppercase fw-bold">Total Students</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center h-100">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-book fa-2x"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= $stats['courses'] ?></h3>
                <span class="text-secondary small text-uppercase fw-bold">Active Courses</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center h-100">
                <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-chalkboard-teacher fa-2x"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= $stats['faculty'] ?></h3>
                <span class="text-secondary small text-uppercase fw-bold">Total Faculty</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center h-100">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-star fa-2x"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= $stats['reviews'] ?></h3>
                <span class="text-secondary small text-uppercase fw-bold">Course Reviews</span>
            </div>
        </div>
    </div>

    <!-- Filters Section (Hidden during print) -->
    <div class="glass-card p-4 mb-4 hide-on-print">
        <h5 class="fw-bold mb-3"><i class="fas fa-filter text-purple-primary me-2"></i> Report Builder</h5>
        <form id="reportFilterForm" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold">Report Type</label>
                <select name="type" id="reportType" class="form-select" required>
                    <option value="" disabled selected>Select a report...</option>
                    <option value="student">Student Enrollment & Demographics</option>
                    <option value="course">Course Catalog & Details</option>
                    <option value="faculty">Faculty Performance</option>
                    <option value="quiz">Quiz Performance</option>
                    <option value="completion">Course Completions</option>
                    <option value="reviews">Course Reviews & Feedback</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Date From</label>
                <input type="date" name="date_from" id="dateFrom" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Date To</label>
                <input type="date" name="date_to" id="dateTo" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Course (Optional)</label>
                <select name="course_id" id="courseId" class="form-select">
                    <option value="">All Courses</option>
                    <?php foreach ($all_courses as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-primary w-100 fw-bold" id="btnGenerate" onclick="generateReport()">
                    <i class="fas fa-sync-alt me-2" id="spinnerIcon" style="display:none;"></i> Generate
                </button>
            </div>
        </form>
    </div>

    <!-- Report Preview Section -->
    <div id="reportPreviewContainer" class="glass-card p-4 mb-4" style="display: none;">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1" id="previewTitle">Report Title</h4>
                <p class="text-secondary small mb-0" id="previewMeta">Generated on: <?= date('M d, Y h:i A') ?></p>
            </div>
            <div>
                <span class="badge bg-purple-primary fs-6" id="previewCount">0 Records</span>
            </div>
        </div>
        
        <div id="noDataMessage" class="alert alert-warning" style="display: none;">
            <i class="fas fa-exclamation-triangle me-2"></i> No records found for the selected filters.
        </div>
        
        <div class="table-responsive" id="tableWrapper">
            <table class="table table-hover table-striped align-middle" id="previewTable">
                <thead class="table-dark" id="previewThead">
                    <!-- Columns injected here -->
                </thead>
                <tbody id="previewTbody">
                    <!-- Rows injected here -->
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
.bg-purple-primary { background-color: var(--purple-primary) !important; }
.text-purple-primary { color: var(--purple-primary) !important; }
.btn-outline-purple:hover { background-color: var(--purple-primary); color: #fff !important; }

/* Print optimization */
@media print {
    body { background: white; margin: 0; padding: 0; }
    .sidebar, .navbar, .hide-on-print, #print-header { display: none !important; }
    .main-content { margin: 0 !important; width: 100% !important; padding: 0 !important; }
    .glass-card { box-shadow: none !important; border: none !important; padding: 0 !important; }
    #reportPreviewContainer { display: block !important; }
    table { width: 100% !important; border-collapse: collapse !important; }
    th, td { border: 1px solid #ddd !important; padding: 8px !important; }
    .table-dark { background-color: #f8f9fa !important; color: #000 !important; }
}
</style>

<script>
let currentParams = {};

function getFilterParams() {
    return {
        type: $('#reportType').val(),
        date_from: $('#dateFrom').val(),
        date_to: $('#dateTo').val(),
        course_id: $('#courseId').val()
    };
}

function generateReport() {
    const params = getFilterParams();
    
    if (!params.type) {
        Swal.fire('Error', 'Please select a Report Type first.', 'error');
        return;
    }

    // UI Loading State
    $('#btnGenerate').prop('disabled', true);
    $('#spinnerIcon').show();
    $('#reportPreviewContainer').slideUp();
    $('#btnExportCSV, #btnExportExcel, #btnPrint').prop('disabled', true);
    
    currentParams = params; // Store for export buttons

    $.ajax({
        url: 'api_report.php',
        type: 'GET',
        data: { action: 'generate', ...params },
        dataType: 'json',
        success: function(response) {
            $('#btnGenerate').prop('disabled', false);
            $('#spinnerIcon').hide();
            
            $('#previewTitle').text(response.title);
            $('#previewCount').text(response.count + ' Records');
            
            if (response.count === 0) {
                $('#noDataMessage').show();
                $('#tableWrapper').hide();
                $('#reportPreviewContainer').slideDown();
                return;
            }

            $('#noDataMessage').hide();
            $('#tableWrapper').show();

            // Build Headers
            let thead = '<tr>';
            response.columns.forEach(col => {
                thead += `<th>${col}</th>`;
            });
            thead += '</tr>';
            $('#previewThead').html(thead);

            // Build Rows
            let tbody = '';
            response.data.forEach(row => {
                tbody += '<tr>';
                row.forEach(cell => {
                    tbody += `<td>${cell !== null ? cell : ''}</td>`;
                });
                tbody += '</tr>';
            });
            $('#previewTbody').html(tbody);
            
            $('#reportPreviewContainer').slideDown();
            
            // Enable exports
            $('#btnExportCSV, #btnExportExcel, #btnPrint').prop('disabled', false);
        },
        error: function() {
            $('#btnGenerate').prop('disabled', false);
            $('#spinnerIcon').hide();
            Swal.fire('Error', 'Failed to generate report. Please try again.', 'error');
        }
    });
}

function exportData(action) {
    if (!currentParams.type) return;
    
    // Construct query string
    const qs = $.param({ action: action, ...currentParams });
    
    // Trigger download
    window.location.href = 'api_report.php?' + qs;
}

function printReport() {
    window.print();
}
</script>
