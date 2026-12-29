<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

// Handle Actions (View, Edit, Deactivate, Activate, Delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action === 'view') {
        redirect("view_student.php?id=$id");
    } elseif ($action === 'edit') {
        redirect("edit_student.php?id=$id");
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
        $stmt->execute([$id]);
        redirect('manage_students.php');
    } elseif ($action === 'deactivate') {
        $stmt = $conn->prepare("UPDATE users SET status = 'suspended' WHERE id = ? AND role = 'student'");
        $stmt->execute([$id]);
        redirect('manage_students.php');
    } elseif ($action === 'activate') {
        $stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ? AND role = 'student'");
        $stmt->execute([$id]);
        redirect('manage_students.php');
    }
}

// Fetch all students with complex aggregation
$query = "
    SELECT 
        u.id, u.name, u.email, u.department, u.profile_pic, u.created_at, u.status,
        (SELECT COUNT(*) FROM enrollments WHERE student_id = u.id) as courses_enrolled,
        (SELECT COUNT(*) FROM enrollments WHERE student_id = u.id AND status = 'completed') as courses_completed,
        (SELECT AVG(score_percentage) FROM quiz_results WHERE student_id = u.id AND is_passed = 1) as avg_score,
        (SELECT AVG(score_percentage) FROM student_quiz_analytics WHERE student_id = u.id) as effectiveness
    FROM users u 
    WHERE u.role = 'student'
    ORDER BY u.created_at DESC
";
$students = $conn->query($query)->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Manage Students</h2>
            <p class="text-secondary small">View and manage all registered student accounts.</p>
        </div>
        <button class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Student</button>
    </div>

    <div class="glass-card p-4">
        <div class="table-responsive">
            <table class="table table-hover table-borderless align-middle" id="studentsTable">
                <thead class="table-dark" style="border-radius: 8px;">
                    <tr>
                        <th>Student</th>
                        <th>Contact</th>
                        <th>Enrolled / Done</th>
                        <th>Avg Score</th>
                        <th>Effectiveness</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($s['profile_pic'] ?? 'default.png') ?>" width="45" height="45" class="rounded-circle me-3 border shadow-sm" style="object-fit:cover;" onerror="this.onerror=null; this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png';">
                                <div>
                                    <h6 class="mb-0 fw-bold"><?= htmlspecialchars($s['name']) ?></h6>
                                    <small class="text-secondary"><?= htmlspecialchars($s['department'] ?: 'N/A') ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-secondary small"><i class="fas fa-envelope me-1"></i> <?= htmlspecialchars($s['email']) ?></span>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary me-1"><?= (int)$s['courses_enrolled'] ?> Enrolled</span>
                            <span class="badge bg-success bg-opacity-10 text-success"><?= (int)$s['courses_completed'] ?> Done</span>
                        </td>
                        <td>
                            <div class="fw-bold <?= $s['avg_score'] >= 80 ? 'text-success' : ($s['avg_score'] >= 60 ? 'text-warning' : 'text-danger') ?>">
                                <?= $s['avg_score'] ? round($s['avg_score']).'%' : 'N/A' ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($s['effectiveness']): ?>
                                <div class="progress" style="height: 8px; width: 80px;">
                                    <div class="progress-bar bg-purple-primary" role="progressbar" style="width: <?= round($s['effectiveness']) ?>%"></div>
                                </div>
                                <small class="text-secondary fw-bold mt-1 d-block"><?= round($s['effectiveness']) ?>/100</small>
                            <?php else: ?>
                                <small class="text-muted">No Data</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($s['status'] === 'active'): ?>
                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Active</span>
                            <?php elseif ($s['status'] === 'suspended'): ?>
                                <span class="badge bg-danger"><i class="fas fa-ban me-1"></i> Suspended</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Pending</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small class="text-secondary"><?= date('M d, Y', strtotime($s['created_at'])) ?></small>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:12px;">
                                    <li><a class="dropdown-item" href="view_student.php?id=<?= $s['id'] ?>"><i class="fas fa-eye text-primary me-2"></i> View Profile</a></li>
                                    <li><a class="dropdown-item" href="edit_student.php?id=<?= $s['id'] ?>"><i class="fas fa-edit text-warning me-2"></i> Edit Details</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <?php if ($s['status'] === 'active'): ?>
                                        <li><a class="dropdown-item text-danger" href="?action=deactivate&id=<?= $s['id'] ?>"><i class="fas fa-ban me-2"></i> Deactivate</a></li>
                                    <?php else: ?>
                                        <li><a class="dropdown-item text-success" href="?action=activate&id=<?= $s['id'] ?>"><i class="fas fa-check-circle me-2"></i> Activate</a></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item text-danger" href="?action=delete&id=<?= $s['id'] ?>" onclick="return confirm('Are you sure you want to permanently delete this student?');"><i class="fas fa-trash-alt me-2"></i> Delete</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
.bg-purple-primary { background-color: var(--purple-primary) !important; }
table.dataTable thead th { border-bottom: none; }
table.dataTable tbody td { border-bottom: 1px solid #f1f5f9; padding: 1rem 0.5rem; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current { background: var(--purple-primary); color: white !important; border: none; border-radius: 8px; }
.dataTables_wrapper .dataTables_filter input { border-radius: 20px; border: 1px solid #e2e8f0; padding: 5px 15px; outline: none; }
</style>

<script>
$(document).ready(function() {
    $('#studentsTable').DataTable({
        pageLength: 10,
        language: { search: "", searchPlaceholder: "Search students..." },
        dom: '<"d-flex justify-content-between align-items-center mb-3"lf>rt<"d-flex justify-content-between align-items-center mt-3"ip>'
    });
});
</script>
