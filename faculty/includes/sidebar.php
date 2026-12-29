<?php
// faculty/includes/sidebar.php
?>
<div class="sidebar">
    <div class="text-center mb-4 px-3">
        <h4><i class="fas fa-chalkboard-teacher text-success"></i> Faculty Panel</h4>
        <div class="mt-3">
            <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($_SESSION['profile_pic'] ?? 'default.png') ?>" alt="Faculty" class="rounded-circle mb-2" width="60" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
            <p class="mb-0 fw-bold"><?= htmlspecialchars($_SESSION['name']) ?></p>
        </div>
    </div>
    <a href="/Advanced-Digital-Learning/faculty/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="/Advanced-Digital-Learning/faculty/manage_courses.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_courses.php' || basename($_SERVER['PHP_SELF']) == 'manage_videos.php' || basename($_SERVER['PHP_SELF']) == 'manage_quizzes.php' ? 'active' : '' ?>"><i class="fas fa-book me-2"></i> My Courses</a>
    <a href="/Advanced-Digital-Learning/faculty/students_progress.php" class="<?= basename($_SERVER['PHP_SELF']) == 'students_progress.php' ? 'active' : '' ?>"><i class="fas fa-chart-line me-2"></i> Student Progress</a>
    <a href="/Advanced-Digital-Learning/faculty/feedback.php" class="<?= basename($_SERVER['PHP_SELF']) == 'feedback.php' ? 'active' : '' ?>"><i class="fas fa-comments me-2"></i> Feedback</a>
    <a href="/Advanced-Digital-Learning/faculty/learning_behaviour.php" class="<?= basename($_SERVER['PHP_SELF']) == 'learning_behaviour.php' ? 'active' : '' ?>"><i class="fas fa-brain me-2"></i> Learning Behaviour</a>
    
    <hr class="text-white-50 my-3">
    
    <a href="/Advanced-Digital-Learning/faculty/profile.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>"><i class="fas fa-user me-2"></i> Profile</a>
    <a href="/Advanced-Digital-Learning/faculty/settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>"><i class="fas fa-cog me-2"></i> Settings</a>
    
    <a href="/Advanced-Digital-Learning/logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>
