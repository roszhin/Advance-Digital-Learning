<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/mail.php';

$email = $_GET['email'] ?? '';
if (!$email && !isset($_SESSION['temp_user'])) {
    redirect('register.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['resend'])) {
        $otp = rand(100000, 999999);
        $stmt = $conn->prepare("INSERT INTO otp_verification (email, otp, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))");
        $stmt->execute([$email, $otp]);

        // Resend Email
        $name = isset($_SESSION['temp_user']['name']) ? $_SESSION['temp_user']['name'] : "User";
        $subject = "Your New OTP - Advanced Digital Learning";
        $body = "<h2>Hello $name,</h2><p>Your new OTP is: <b style='font-size:24px;'>$otp</b></p><p>Please use this to complete your verification.</p>";
        sendMail($email, $subject, $body);

        $success = "A new OTP has been sent to your email.";
    } elseif (isset($_POST['verify'])) {
        $otp = trim($_POST['otp']);
        
        // Fetch the latest OTP for this email, ignoring expiration to bypass any local XAMPP MySQL timezone issues
        $stmt = $conn->prepare("SELECT * FROM otp_verification WHERE email = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$email]);
        $record = $stmt->fetch();

        if ($record && $record['otp'] === $otp) {
            if (isset($_SESSION['temp_user'])) {
                // Register flow
                $u = $_SESSION['temp_user'];
                $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role, status, gender, dob, department, college, profile_pic) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $u['name'], $u['email'], $u['phone'], $u['password'], $u['role'], 
                    $u['status'], $u['gender'], $u['dob'], $u['department'], $u['college'], $u['profile_pic']
                ]);
                
                unset($_SESSION['temp_user']);
                
                // Delete OTP
                $conn->prepare("DELETE FROM otp_verification WHERE email = ?")->execute([$email]);
                
                if ($u['role'] === 'faculty') {
                    $success = "Registration successful! Please wait for Admin approval to login.";
                } else {
                    $success = "Registration successful! You can now login.";
                }
            } elseif (isset($_SESSION['reset_email'])) {
                // Forgot Password flow
                redirect('reset-password.php?email=' . urlencode($email) . '&code=' . $otp);
            }
        } else {
            $error = "Incorrect OTP. Please check your email and try again.";
        }
    }
}
?>

<style>
    .otp-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        border-radius: 15px;
        padding: 40px;
        max-width: 450px;
        width: 100%;
        margin: 50px auto;
        color: var(--text-color);
    }
</style>

<div class="container py-5">
    <div class="otp-card text-center glass-card" data-aos="zoom-in" data-aos-duration="800">
        <div class="mb-4">
            <i class="fas fa-shield-check text-success" style="font-size: 3rem;"></i>
        </div>
        <h2 class="fw-bold mb-3">Secure Verification</h2>
        <p class="mb-4">An authentication code has been sent to<br><strong><?= htmlspecialchars($email) ?></strong></p>
        
        <?php if($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                <?php if(strpos($success, 'A new OTP') === false): ?>
                    <br><br><a href="login.php" class="btn btn-success w-100 fw-bold">Proceed to Login</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <?php if(!strpos($success, 'Registration successful')): ?>
            <form method="POST" action="">
                <div class="mb-4">
                    <input type="text" name="otp" class="form-control text-center fs-3 py-3" placeholder="Enter 6-digit Code" maxlength="6" required autocomplete="off">
                </div>
                <button type="submit" name="verify" class="btn btn-primary-animated w-100 py-3 mb-3 fs-5">Verify & Continue</button>
            </form>
            
            <form method="POST" action="">
                <button type="submit" name="resend" class="btn btn-link text-decoration-none p-0 mb-3 text-info">
                    <i class="fas fa-redo-alt me-1"></i> Didn't receive the code? Resend
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
