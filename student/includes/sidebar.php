<?php
// student/includes/sidebar.php
?>
<div class="sidebar">
    <div class="text-center mb-4 px-3">
        <h4><i class="fas fa-user-graduate text-info"></i> Student Panel</h4>
        <div class="mt-3">
            <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($_SESSION['profile_pic'] ?? 'default.png') ?>" alt="Student" class="rounded-circle mb-2" width="60" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
            <p class="mb-0 fw-bold"><?= htmlspecialchars($_SESSION['name']) ?></p>
        </div>
    </div>
    <a href="/Advanced-Digital-Learning/student/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="/Advanced-Digital-Learning/student/catalog.php" class="<?= basename($_SERVER['PHP_SELF']) == 'catalog.php' ? 'active' : '' ?>"><i class="fas fa-search me-2"></i> Browse Courses</a>
    <a href="/Advanced-Digital-Learning/student/my_courses.php" class="<?= basename($_SERVER['PHP_SELF']) == 'my_courses.php' || basename($_SERVER['PHP_SELF']) == 'course_details.php' ? 'active' : '' ?>"><i class="fas fa-book-reader me-2"></i> My Courses</a>
    <a href="/Advanced-Digital-Learning/student/certificates.php" class="<?= basename($_SERVER['PHP_SELF']) == 'certificates.php' ? 'active' : '' ?>"><i class="fas fa-certificate me-2"></i> Certificates</a>
    <a href="/Advanced-Digital-Learning/student/profile.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>"><i class="fas fa-user-cog me-2"></i> Profile</a>
    <a href="/Advanced-Digital-Learning/student/settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>"><i class="fas fa-sliders-h me-2"></i> Settings</a>
    <a href="/Advanced-Digital-Learning/logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>
