<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

// Handle Action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'approve') {
        $conn->query("UPDATE users SET status='active' WHERE id=$id AND role='faculty'");
        // Optionally send email
    } elseif ($action == 'reject') {
        $conn->query("DELETE FROM users WHERE id=$id AND role='faculty' AND status='pending'");
    } elseif ($action == 'suspend') {
        $conn->query("UPDATE users SET status='suspended' WHERE id=$id AND role='faculty'");
    } elseif ($action == 'activate') {
        $conn->query("UPDATE users SET status='active' WHERE id=$id AND role='faculty'");
    }
    redirect('manage_faculty.php');
}

$faculty = $conn->query("SELECT * FROM users WHERE role='faculty' ORDER BY id DESC")->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Faculty</h2>
    </div>

    <div class="glass-card p-4">
        <div class="table-responsive">
            <table class="table table-hover table-borderless align-middle" id="facultyTable">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faculty as $f): ?>
                    <tr>
                        <td>
                            <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($f['profile_pic']) ?>" width="40" height="40" class="rounded-circle me-2" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
                            <?= htmlspecialchars($f['name']) ?>
                        </td>
                        <td><?= htmlspecialchars($f['email']) ?></td>
                        <td><?= htmlspecialchars($f['department']) ?></td>
                        <td>
                            <?php if($f['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif($f['status'] == 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Suspended</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($f['status'] == 'pending'): ?>
                                <a href="?action=approve&id=<?= $f['id'] ?>" class="btn btn-sm btn-success" title="Approve"><i class="fas fa-check"></i></a>
                                <a href="?action=reject&id=<?= $f['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Reject this faculty?')" title="Reject"><i class="fas fa-times"></i></a>
                            <?php elseif($f['status'] == 'active'): ?>
                                <a href="?action=suspend&id=<?= $f['id'] ?>" class="btn btn-sm btn-warning" onclick="return confirm('Suspend this faculty?')" title="Suspend"><i class="fas fa-ban"></i></a>
                            <?php else: ?>
                                <a href="?action=activate&id=<?= $f['id'] ?>" class="btn btn-sm btn-success" title="Activate"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('#facultyTable').DataTable();
});
</script>
