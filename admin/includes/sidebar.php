<?php
// admin/includes/sidebar.php
?>
<div class="sidebar">
    <div class="text-center mb-4 px-3">
        <h4><i class="fas fa-user-shield text-primary"></i> Admin Panel</h4>
        <div class="mt-3">
            <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($_SESSION['profile_pic'] ?? 'default.png') ?>" alt="Admin" class="rounded-circle mb-2" width="60" height="60" style="object-fit: cover;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
            <p class="mb-0 fw-bold"><?= htmlspecialchars($_SESSION['name']) ?></p>
        </div>
    </div>
    <a href="/Advanced-Digital-Learning/admin/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="/Advanced-Digital-Learning/admin/manage_faculty.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_faculty.php' ? 'active' : '' ?>"><i class="fas fa-chalkboard-teacher me-2"></i> Manage Faculty</a>
    <a href="/Advanced-Digital-Learning/admin/manage_students.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['manage_students.php', 'view_student.php', 'edit_student.php']) ? 'active' : '' ?>"><i class="fas fa-user-graduate me-2"></i> Manage Students</a>
    <a href="/Advanced-Digital-Learning/admin/manage_courses.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_courses.php' ? 'active' : '' ?>"><i class="fas fa-book-open me-2"></i> Courses</a>
    <a href="/Advanced-Digital-Learning/admin/feedback_analytics.php" class="<?= basename($_SERVER['PHP_SELF']) == 'feedback_analytics.php' ? 'active' : '' ?>"><i class="fas fa-comments me-2"></i> Course Feedback</a>
    <a href="/Advanced-Digital-Learning/admin/learning_behaviour.php" class="<?= basename($_SERVER['PHP_SELF']) == 'learning_behaviour.php' ? 'active' : '' ?>"><i class="fas fa-brain me-2"></i> Learning Behaviour</a>
    <a href="/Advanced-Digital-Learning/admin/reports.php" class="<?= basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : '' ?>"><i class="fas fa-chart-bar me-2"></i> Analytics & Reports</a>
    <a href="/Advanced-Digital-Learning/admin/profile.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>"><i class="fas fa-user-shield me-2"></i> Profile</a>
    <a href="/Advanced-Digital-Learning/admin/settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>"><i class="fas fa-cog me-2"></i> Settings</a>
    <a href="/Advanced-Digital-Learning/logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>
