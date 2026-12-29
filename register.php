<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/mail.php';

// ----------------------------------------------------
// AJAX Handlers for OTP
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax_action'])) {
    header('Content-Type: application/json');
    
    // Clear out any output buffers that might contain HTML from header.php
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    $action = $_POST['ajax_action'];
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Email is required.']);
        exit;
    }

    if ($action === 'send_otp') {
        // Check if email already registered
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Email is already registered!']);
            exit;
        }

        $otp = rand(100000, 999999);
        $stmt = $conn->prepare("INSERT INTO otp_verification (email, otp, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))");
        $stmt->execute([$email, $otp]);

        $subject = "Your Registration OTP - Advanced Digital Learning";
        $body = "<h2>Hello,</h2><p>Your OTP for registration is: <b>$otp</b></p><p>It is valid for 10 minutes.</p>";
        
        if (sendMail($email, $subject, $body)) {
            echo json_encode(['success' => true, 'message' => 'OTP sent successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to send OTP email. Please try again.']);
        }
        exit;
    }

    if ($action === 'verify_otp') {
        $otp = trim($_POST['otp'] ?? '');
        $stmt = $conn->prepare("SELECT * FROM otp_verification WHERE email = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$email]);
        $record = $stmt->fetch();

        if ($record && $record['otp'] === $otp) {
            // Check expiry
            if (strtotime($record['expires_at']) < time()) {
                echo json_encode(['success' => false, 'message' => 'OTP has expired. Please resend.']);
            } else {
                $_SESSION['verified_email'] = $email;
                echo json_encode(['success' => true, 'message' => 'Email verified successfully!']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid OTP.']);
        }
        exit;
    }
}

// ----------------------------------------------------
// Main Registration Form Submission
// ----------------------------------------------------
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $department = $_POST['department'] ?? '';
    $college = $_POST['college'] ?? '';

    // Validate email is verified
    if (!isset($_SESSION['verified_email']) || $_SESSION['verified_email'] !== $email) {
        $error = "Please verify your email address using OTP before registering.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered!";
        } else {
            // Profile Pic Upload
            $profile_pic = 'default.png';
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
                $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
                $profile_pic = time() . '_' . rand(1000,9999) . '.' . $ext;
                move_uploaded_file($_FILES['profile_pic']['tmp_name'], "uploads/profile/" . $profile_pic);
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $status = ($role === 'faculty') ? 'pending' : 'active';
            
            $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role, status, gender, dob, department, college, profile_pic) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $hashed_password, $role, $status, $gender, $dob, $department, $college, $profile_pic]);
            
            // Unset the verified email so they can't register another account without verifying again
            unset($_SESSION['verified_email']);
            
            if ($role === 'faculty') {
                $success = "Registration successful! Please wait for Admin approval before logging in.";
            } else {
                $success = "Registration successful! You can now login.";
            }
        }
    }
}
?>

<div class="split-auth">
    <div class="split-left">
        <div class="abstract-shape-1"></div>
        <div class="abstract-shape-2"></div>
        <div class="text-center p-5 position-relative z-1" data-aos="fade-in">
            <h2 class="fw-bold mb-3" style="color: var(--text-primary); font-size: 2.5rem;">Join the Future</h2>
            <p class="text-secondary fs-5" style="max-width: 400px; margin: 0 auto;">Create your account to unlock personalized learning analytics and predictive models.</p>
        </div>
    </div>
    
    <div class="split-right py-5">
        <div class="mb-4">
            <a href="index.php" class="text-decoration-none text-secondary">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
        
        <div class="auth-card" data-aos="fade-up">
            <h3 class="mb-4 fw-bold">Create Account</h3>
            
            <?php if($error): ?>
                <div class="alert alert-danger rounded-3 border-0 bg-danger bg-opacity-10 text-danger"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success rounded-3 border-0 bg-success bg-opacity-10 text-success text-center">
                    <h5 class="fw-bold"><i class="fas fa-check-circle"></i> Success!</h5>
                    <p class="mb-0"><?= htmlspecialchars($success) ?></p>
                    <a href="login.php" class="btn btn-success w-100 mt-3 py-2">Go to Login</a>
                </div>
            <?php else: ?>
                
                <form id="registerForm" method="POST" action="" enctype="multipart/form-data" class="row g-3">
                    <input type="hidden" name="register" value="1">
                    
                    <!-- STEP 1: Email Verification Section -->
                    <div class="col-12 border-bottom border-light pb-4 mb-2">
                        <h6 class="text-secondary fw-bold mb-3 text-uppercase" style="letter-spacing: 1px;">1. Email Verification</h6>
                        <div class="row g-3 align-items-start">
                            <!-- Email Input & Send OTP Button -->
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                                    <button type="button" id="btnSendOtp" class="btn btn-primary" style="min-width: 110px;">Send OTP</button>
                                </div>
                                <small id="emailHelp" class="text-muted d-block mt-1">We will send a 6-digit verification code.</small>
                            </div>
                            
                            <!-- OTP Input & Verify Button (Hidden initially) -->
                            <div class="col-md-6" id="otpSection" style="display: none;">
                                <label class="form-label text-secondary small fw-bold">Enter OTP <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" id="otp" class="form-control text-center fw-bold" placeholder="• • • • • •" maxlength="6">
                                    <button type="button" id="btnVerifyOtp" class="btn btn-success">Confirm OTP</button>
                                </div>
                                <small id="otpHelp" class="text-muted d-block mt-1">
                                    <a href="javascript:void(0)" id="btnResendOtp" class="text-decoration-none" style="color: var(--purple-primary);">Resend OTP</a>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Personal Details Section (Always visible) -->
                    <div class="col-12" id="personalDetailsSection">
                        <h6 class="text-secondary fw-bold mb-3 mt-2 text-uppercase" style="letter-spacing: 1px;">2. Personal Details</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Register As <span class="text-danger">*</span></label>
                                <select name="role" class="form-select" required>
                                    <option value="student">Student</option>
                                    <option value="faculty">Faculty</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Profile Picture</label>
                                <input type="file" name="profile_pic" class="form-control bg-white" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-secondary small fw-bold">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-secondary small fw-bold">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="dob" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-secondary small fw-bold">Department <span class="text-danger">*</span></label>
                                <input type="text" name="department" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label text-secondary small fw-bold">College/University <span class="text-danger">*</span></label>
                                <input type="text" name="college" class="form-control" required>
                            </div>
                            
                            <div class="col-12 mt-4">
                                <button type="submit" id="btnRegister" class="btn btn-primary w-100 py-3" disabled>
                                    <i class="fas fa-lock"></i> Please verify email to register
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0 text-secondary small">Already have an account? <a href="login.php" class="fw-bold text-decoration-none" style="color: var(--purple-primary);">Login Here</a></p>
                </div>

                <!-- AJAX Script for OTP Interactive Flow -->
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const emailInput = document.getElementById('email');
                    const btnSendOtp = document.getElementById('btnSendOtp');
                    const otpSection = document.getElementById('otpSection');
                    const otpInput = document.getElementById('otp');
                    const btnVerifyOtp = document.getElementById('btnVerifyOtp');
                    const btnResendOtp = document.getElementById('btnResendOtp');
                    const btnRegister = document.getElementById('btnRegister');
                    const emailHelp = document.getElementById('emailHelp');
                    const otpHelp = document.getElementById('otpHelp');
                    
                    // Prevent Enter key from submitting form early on email/otp inputs
                    document.getElementById('registerForm').addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' && (e.target.id === 'email' || e.target.id === 'otp')) {
                            e.preventDefault();
                            if (e.target.id === 'email') btnSendOtp.click();
                            if (e.target.id === 'otp') btnVerifyOtp.click();
                        }
                    });

                    function sendOtpRequest() {
                        const email = emailInput.value.trim();
                        if(!email || !email.includes('@')) {
                            emailHelp.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Please enter a valid email address.</span>';
                            return;
                        }
                        
                        btnSendOtp.disabled = true;
                        btnSendOtp.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        emailHelp.innerHTML = 'Sending OTP...';
                        
                        const formData = new FormData();
                        formData.append('ajax_action', 'send_otp');
                        formData.append('email', email);
                        
                        fetch('register.php', { method: 'POST', body: formData })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                emailHelp.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> ' + data.message + '</span>';
                                emailInput.readOnly = true;
                                btnSendOtp.innerHTML = '<i class="fas fa-check"></i> Sent';
                                
                                // Show OTP section
                                otpSection.style.display = 'block';
                                otpInput.focus();
                            } else {
                                emailHelp.innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-circle"></i> ' + data.message + '</span>';
                                btnSendOtp.disabled = false;
                                btnSendOtp.innerHTML = 'Send OTP';
                            }
                        })
                        .catch(err => {
                            emailHelp.innerHTML = '<span class="text-danger"><i class="fas fa-wifi"></i> Error connecting to server.</span>';
                            btnSendOtp.disabled = false;
                            btnSendOtp.innerHTML = 'Send OTP';
                        });
                    }

                    btnSendOtp.addEventListener('click', sendOtpRequest);
                    btnResendOtp.addEventListener('click', function() {
                        otpHelp.innerHTML = '<span class="text-info"><i class="fas fa-spinner fa-spin"></i> Resending OTP...</span>';
                        sendOtpRequest();
                    });
                    
                    btnVerifyOtp.addEventListener('click', function() {
                        const otp = otpInput.value.trim();
                        const email = emailInput.value.trim();
                        
                        if(!otp || otp.length < 6) {
                            otpHelp.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Enter the 6-digit OTP.</span>';
                            return;
                        }
                        
                        btnVerifyOtp.disabled = true;
                        btnVerifyOtp.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        
                        const formData = new FormData();
                        formData.append('ajax_action', 'verify_otp');
                        formData.append('email', email);
                        formData.append('otp', otp);
                        
                        fetch('register.php', { method: 'POST', body: formData })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                otpHelp.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> ' + data.message + '</span>';
                                otpInput.readOnly = true;
                                btnVerifyOtp.innerHTML = '<i class="fas fa-shield-check"></i> Verified';
                                btnVerifyOtp.classList.replace('btn-primary', 'btn-success');
                                btnResendOtp.style.display = 'none';
                                
                                // Unlock Registration Button
                                btnRegister.disabled = false;
                                btnRegister.innerHTML = '<i class="fas fa-check-circle"></i> Complete Registration';
                                btnRegister.classList.replace('btn-secondary', 'btn-primary');
                            } else {
                                otpHelp.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> ' + data.message + '</span> <br> <a href="javascript:void(0)" id="btnResendOtp" class="text-info text-decoration-none">Resend OTP</a>';
                                btnVerifyOtp.disabled = false;
                                btnVerifyOtp.innerHTML = 'Confirm OTP';
                                // Re-bind resend just in case it got overwritten
                                document.getElementById('btnResendOtp').addEventListener('click', function() {
                                    otpHelp.innerHTML = '<span class="text-info"><i class="fas fa-spinner fa-spin"></i> Resending OTP...</span>';
                                    sendOtpRequest();
                                });
                            }
                        })
                        .catch(err => {
                            otpHelp.innerHTML = '<span class="text-danger"><i class="fas fa-wifi"></i> Error connecting to server.</span>';
                            btnVerifyOtp.disabled = false;
                            btnVerifyOtp.innerHTML = 'Confirm OTP';
                        });
                    });
                });
                </script>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
