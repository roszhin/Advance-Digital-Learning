<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) {
    $role = $_SESSION['role'];
    redirect("/Advanced-Digital-Learning/$role/dashboard.php");
}

$error = '';
$entered_email = '';
$active_role = 'student';

// Determine active role:
// 1. Submitted role after POST
// 2. Existing ?role= query parameter
// 3. Default to student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_portal = strtolower(trim($_POST['login_portal'] ?? $_POST['role'] ?? ''));
    if (in_array($submitted_portal, ['student', 'faculty', 'admin'])) {
        $active_role = $submitted_portal;
    }
    $entered_email = trim($_POST['email'] ?? '');
} elseif (isset($_GET['role'])) {
    $get_role = strtolower(trim($_GET['role']));
    if (in_array($get_role, ['student', 'faculty', 'admin'])) {
        $active_role = $get_role;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $entered_email;
    $password = $_POST['password'] ?? '';
    $portal = $active_role;

    if (empty($email) || empty($password)) {
        $error = 'Invalid user ID or password.';
    } else {
        // Query user matching identifier (email or phone) and selected role
        $stmt = $conn->prepare("SELECT * FROM users WHERE (email = ? OR phone = ?) AND role = ? LIMIT 1");
        $stmt->execute([$email, $email, $portal]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'pending') {
                $error = 'Your account is pending admin approval.';
            } elseif ($user['status'] === 'suspended') {
                $error = 'Your account has been suspended.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                
                // Generate session token for "Logout all devices" security enforcement
                $session_token = bin2hex(random_bytes(32));
                $_SESSION['session_token'] = $session_token;
                
                $upd = $conn->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP, session_token = ? WHERE id = ?");
                $upd->execute([$session_token, $user['id']]);
                
                if ($user['role'] === 'faculty') {
                    $_SESSION['faculty_id'] = $user['id'];
                    $_SESSION['faculty_name'] = $user['name'];
                    $_SESSION['faculty_email'] = $user['email'];
                }
                
                redirect("/Advanced-Digital-Learning/{$user['role']}/dashboard.php");
            }
        } else {
            $error = 'Invalid user ID or password.';
        }
    }
}
?>

<style>
.split-auth { min-height: 100vh; display: flex; background: var(--bg-primary); }
.split-left { flex: 1; display: none; background: linear-gradient(135deg, var(--bg-primary), var(--purple-light)); position: relative; overflow: hidden; align-items: center; justify-content: center; }
@media (min-width: 992px) { .split-left { display: flex; } }
.split-right { flex: 1; display: flex; flex-direction: column; justify-content: center; padding: 2rem; max-width: 600px; margin: 0 auto; width: 100%; }
.abstract-shape-1 { position: absolute; width: 50vw; height: 50vw; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--accent)); filter: blur(100px); opacity: 0.15; top: -10%; left: -10%; }
.abstract-shape-2 { position: absolute; width: 40vw; height: 40vw; border-radius: 50%; background: linear-gradient(135deg, var(--purple-secondary), var(--success)); filter: blur(80px); opacity: 0.1; bottom: -5%; right: -5%; }
.auth-card { background: var(--card-bg); border-radius: var(--radius-lg); box-shadow: var(--shadow-card); padding: 2.5rem; }
.form-control { background-color: var(--secondary-card-bg) !important; color: var(--text-primary) !important; border-color: var(--border-color) !important; border-left: none !important; }
.input-group-text { background-color: var(--secondary-card-bg) !important; border-color: var(--border-color) !important; color: var(--text-secondary) !important; }
.form-control:focus { box-shadow: none !important; border-color: var(--purple-primary) !important; }
.form-control:focus + .input-group-text, .input-group-text:has(+ .form-control:focus), .input-group:focus-within .input-group-text { border-color: var(--purple-primary) !important; color: var(--purple-primary) !important; }
</style>

<div class="split-auth">
    <div class="split-left">
        <div class="abstract-shape-1"></div>
        <div class="abstract-shape-2"></div>
        <div class="text-center p-5 position-relative z-1" data-aos="fade-in" style="max-width: 520px; width: 100%;">
            <h2 class="fw-bold mb-3" style="color: var(--text-primary); font-size: 2.5rem;">Advanced Digital Learning</h2>
            <p class="text-secondary fs-5 mb-4" style="max-width: 440px; margin: 0 auto;">Welcome back. Please log in to access your dashboard and predictive analytics.</p>

            <!-- Subtle AI Analytics Visual Element -->
            <div class="p-4 rounded-4 text-start shadow-sm position-relative overflow-hidden" 
                 style="background: var(--card-bg, rgba(255,255,255,0.85)); border: 1px solid var(--border-color, rgba(109,94,246,0.2));">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="fas fa-brain fa-sm"></i>
                        </span>
                        <div>
                            <div class="fw-bold text-body small" style="font-size: 0.85rem;">AI Performance Engine</div>
                            <div class="text-secondary" style="font-size: 0.72rem;">Predictive effectiveness & progress</div>
                        </div>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                        <i class="fas fa-circle fa-2xs me-1"></i> Live Sync
                    </span>
                </div>

                <!-- Abstract Analytics Graph (SVG) -->
                <div class="my-3 py-1 position-relative" style="height: 65px;">
                    <svg viewBox="0 0 380 65" preserveAspectRatio="none" style="width: 100%; height: 100%; overflow: visible;">
                        <defs>
                            <linearGradient id="loginAnalyticsGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#6D5EF6" stop-opacity="0.3"/>
                                <stop offset="100%" stop-color="#6D5EF6" stop-opacity="0.0"/>
                            </linearGradient>
                        </defs>
                        <!-- Area Fill -->
                        <path d="M 0 52 Q 60 45, 120 35 T 240 20 T 320 12 T 380 7 L 380 65 L 0 65 Z" fill="url(#loginAnalyticsGrad)" />
                        <!-- Line -->
                        <path d="M 0 52 Q 60 45, 120 35 T 240 20 T 320 12 T 380 7" fill="none" stroke="#6D5EF6" stroke-width="2.5" stroke-linecap="round"/>
                        <!-- Glowing Data Points -->
                        <circle cx="120" cy="35" r="3.5" fill="#6D5EF6" stroke="#ffffff" stroke-width="1.5"/>
                        <circle cx="240" cy="20" r="3.5" fill="#6D5EF6" stroke="#ffffff" stroke-width="1.5"/>
                        <circle cx="320" cy="12" r="4.5" fill="#10b981" stroke="#ffffff" stroke-width="1.5"/>
                    </svg>
                </div>

                <!-- Metrics Row -->
                <div class="row g-2 pt-2 border-top text-center" style="border-color: var(--border-color) !important;">
                    <div class="col-4">
                        <div class="text-secondary" style="font-size: 0.7rem;">Retention</div>
                        <div class="fw-bold text-success" style="font-size: 0.95rem;">94.8%</div>
                    </div>
                    <div class="col-4">
                        <div class="text-secondary" style="font-size: 0.7rem;">Mastery</div>
                        <div class="fw-bold text-primary" style="font-size: 0.95rem;">+38%</div>
                    </div>
                    <div class="col-4">
                        <div class="text-secondary" style="font-size: 0.7rem;">Insights</div>
                        <div class="fw-bold text-body" style="font-size: 0.95rem;">Active</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="split-right">
        <div class="mb-4">
            <a href="index.php" class="text-decoration-none text-secondary">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>

        <div class="auth-card" data-aos="fade-up">
            <ul class="nav nav-pills nav-justified mb-4 p-1" id="loginTabs" role="tablist" style="background: var(--secondary-card-bg); border-radius: var(--radius-sm);">
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $active_role === 'student' ? 'active' : '' ?> fw-bold border-0 w-100" id="student-tab" data-bs-toggle="pill" data-bs-target="#studentLogin" type="button" role="tab" style="color: var(--text-primary);">Student</button>
                </li>
                <li class="nav-item ms-1" role="presentation">
                    <button class="nav-link <?= $active_role === 'faculty' ? 'active' : '' ?> fw-bold border-0 w-100" id="faculty-tab" data-bs-toggle="pill" data-bs-target="#facultyLogin" type="button" role="tab" style="color: var(--text-primary);">Faculty</button>
                </li>
                <li class="nav-item ms-1" role="presentation">
                    <button class="nav-link <?= $active_role === 'admin' ? 'active' : '' ?> fw-bold border-0 w-100" id="admin-tab" data-bs-toggle="pill" data-bs-target="#adminLogin" type="button" role="tab" style="color: var(--danger);">Admin</button>
                </li>
            </ul>

            <?php if($error): ?>
                <div class="alert alert-danger rounded-3 border-0 bg-danger bg-opacity-10 text-danger mb-4"><i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="tab-content" id="loginTabsContent">
                <!-- Student Login Tab -->
                <div class="tab-pane fade <?= $active_role === 'student' ? 'show active' : '' ?>" id="studentLogin" role="tabpanel">
                    <h4 class="mb-4 fw-bold">Sign in to your account</h4>
                    <form method="POST" action="">
                        <input type="hidden" name="login_portal" value="student">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" required placeholder="Enter your email address" value="<?= htmlspecialchars($active_role === 'student' ? $entered_email : '') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" id="userPassword" class="form-control border-end-0" required placeholder="Enter your password">
                                <span class="input-group-text bg-transparent" style="cursor:pointer;" onclick="togglePassword('userPassword', 'userToggleIcon')"><i class="fas fa-eye" id="userToggleIcon"></i></span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-4 align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="userRemember">
                                <label class="form-check-label text-secondary small" for="userRemember">Remember me</label>
                            </div>
                            <a href="forgot-password.php" class="text-decoration-none small" style="color: var(--purple-primary);">Forgot Password?</a>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Sign In</button>
                    </form>
                    <div class="text-center mt-4">
                        <p class="text-secondary small">Don't have an account? <a href="register.php" class="text-decoration-none fw-bold" style="color: var(--purple-primary);">Register Here</a></p>
                    </div>
                </div>

                <!-- Faculty Login Tab -->
                <div class="tab-pane fade <?= $active_role === 'faculty' ? 'show active' : '' ?>" id="facultyLogin" role="tabpanel">
                    <h4 class="mb-4 fw-bold">Faculty Sign In</h4>
                    <form method="POST" action="">
                        <input type="hidden" name="login_portal" value="faculty">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Faculty Email</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" required placeholder="Enter your faculty email" value="<?= htmlspecialchars($active_role === 'faculty' ? $entered_email : '') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" id="facultyPassword" class="form-control border-end-0" required placeholder="Enter your password">
                                <span class="input-group-text bg-transparent" style="cursor:pointer;" onclick="togglePassword('facultyPassword', 'facultyToggleIcon')"><i class="fas fa-eye" id="facultyToggleIcon"></i></span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-4 align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="facultyRemember">
                                <label class="form-check-label text-secondary small" for="facultyRemember">Remember me</label>
                            </div>
                            <a href="forgot-password.php" class="text-decoration-none small" style="color: var(--purple-primary);">Forgot Password?</a>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Sign In</button>
                    </form>
                    <div class="text-center mt-4">
                        <p class="text-secondary small">Interested in teaching? <a href="register.php" class="text-decoration-none fw-bold" style="color: var(--purple-primary);">Apply Here</a></p>
                    </div>
                </div>

                <!-- Admin Login Tab -->
                <div class="tab-pane fade <?= $active_role === 'admin' ? 'show active' : '' ?>" id="adminLogin" role="tabpanel">
                    <h4 class="mb-4 fw-bold text-danger">Administrator Access</h4>
                    <form method="POST" action="">
                        <input type="hidden" name="login_portal" value="admin">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Admin Email</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0"><i class="fas fa-envelope text-danger"></i></span>
                                <input type="email" name="email" class="form-control" required placeholder="Enter your admin email" value="<?= htmlspecialchars($active_role === 'admin' ? $entered_email : '') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">System Password</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0"><i class="fas fa-key text-danger"></i></span>
                                <input type="password" name="password" id="adminPassword" class="form-control border-end-0" required placeholder="Enter your password">
                                <span class="input-group-text bg-transparent" style="cursor:pointer;" onclick="togglePassword('adminPassword', 'adminToggleIcon')"><i class="fas fa-eye text-danger" id="adminToggleIcon"></i></span>
                            </div>
                        </div>
                        <div class="mb-4 text-end">
                            <a href="forgot-password.php" class="text-danger text-decoration-none small">Reset System Password?</a>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2">Authorize</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, iconId) {
    var x = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
    if (x.type === "password") {
        x.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        x.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

// Keep active role synced in URL without reloading
document.addEventListener('DOMContentLoaded', function() {
    var tabBtns = document.querySelectorAll('#loginTabs button[data-bs-toggle="pill"]');
    tabBtns.forEach(function(btn) {
        btn.addEventListener('shown.bs.tab', function(e) {
            var target = e.target.getAttribute('data-bs-target');
            var role = target.replace('#', '').replace('Login', '').toLowerCase();
            if (window.history.replaceState) {
                var url = new URL(window.location);
                url.searchParams.set('role', role);
                window.history.replaceState({}, '', url);
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
