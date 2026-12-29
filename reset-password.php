<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';

$email = $_GET['email'] ?? '';
$code = $_GET['code'] ?? '';

if (!$email || !$code || !isset($_SESSION['reset_email']) || $_SESSION['reset_email'] !== $email) {
    redirect('login.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashed, $email]);

        unset($_SESSION['reset_email']);
        $success = "Password reset successful! You can now login.";
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-container glass-card" data-aos="zoom-in">
        <h2 class="text-center mb-4"><i class="fas fa-unlock-alt text-success"></i> Reset Password</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?><br><br>
                <a href="login.php" class="btn btn-success w-100">Login Now</a>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary-animated w-100 py-2">Update Password</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
