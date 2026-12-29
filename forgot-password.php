<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/mail.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $otp = rand(100000, 999999);
        
        $stmt = $conn->prepare("INSERT INTO otp_verification (email, otp, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))");
        $stmt->execute([$email, $otp]);

        $_SESSION['reset_email'] = $email;

        $subject = "Password Reset OTP - Advanced Digital Learning";
        $body = "<h2>Hello {$user['name']},</h2><p>Your OTP to reset password is: <b>$otp</b></p><p>It is valid for 15 minutes.</p>";
        sendMail($email, $subject, $body);

        redirect("verify-otp.php?email=" . urlencode($email));
    } else {
        $error = "No account found with that email address.";
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-container glass-card" data-aos="fade-left">
        <h2 class="text-center mb-4"><i class="fas fa-key text-warning"></i> Forgot Password</h2>
        <p class="text-center">Enter your registered email address to receive an OTP.</p>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label>Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent text-white border-end-0"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control bg-transparent text-white border-start-0" required placeholder="example@college.edu">
                </div>
            </div>
            <button type="submit" class="btn btn-warning w-100 py-2 text-dark fw-bold">Send OTP</button>
        </form>
        <div class="text-center mt-3">
            <a href="login.php" class="text-info text-decoration-none">Back to Login</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
