<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle Image Upload / Removal
if (isset($_POST['action']) && $_POST['action'] == 'update_picture') {
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($_FILES['profile_pic']['size'] > $maxSize) {
            $error = "Image size exceeds 5MB limit.";
        } else {
            $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $profile_pic = 'thumb_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../uploads/profile/" . $profile_pic)) {
                    $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?")->execute([$profile_pic, $user_id]);
                    $_SESSION['profile_pic'] = $profile_pic;
                    $success = "Profile picture updated.";
                } else {
                    $error = "Failed to save image.";
                }
            } else {
                $error = "Invalid format. Only JPG, PNG, WEBP allowed.";
            }
        }
    }
}
if (isset($_POST['action']) && $_POST['action'] == 'remove_picture') {
    $conn->prepare("UPDATE users SET profile_pic = 'default.png' WHERE id = ?")->execute([$user_id]);
    $_SESSION['profile_pic'] = 'default.png';
    $success = "Profile picture removed.";
}

// Handle Profile Details Update
if (isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    $fields = ['name', 'phone', 'dob', 'gender', 'address', 'city', 'state', 'country', 'pin_code', 'department', 'designation', 'qualification', 'experience', 'specialization', 'office_hours', 'bio', 'about_me', 'linkedin', 'github', 'portfolio', 'website'];
    
    $query = "UPDATE users SET ";
    $params = [];
    foreach ($fields as $field) {
        $query .= "$field = ?, ";
        $params[] = $_POST[$field] ?? null;
    }
    $query = rtrim($query, ", ") . " WHERE id = ?";
    $params[] = $user_id;
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $_SESSION['name'] = $_POST['name'];
    $success = "Profile information updated successfully.";
}

// Handle Security / Password Update
if (isset($_POST['action']) && $_POST['action'] == 'update_security') {
    $curr_pass = $_POST['current_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $conf_pass = $_POST['confirm_password'] ?? '';
    
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $hash = $stmt->fetchColumn();
    
    if (password_verify($curr_pass, $hash)) {
        if ($new_pass === $conf_pass && strlen($new_pass) >= 6) {
            $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $conn->prepare("UPDATE users SET password = ?, last_password_change = CURRENT_TIMESTAMP WHERE id = ?")->execute([$new_hash, $user_id]);
            $success = "Password updated successfully.";
        } else {
            $error = "New passwords do not match or are too short (min 6 chars).";
        }
    } else {
        $error = "Incorrect current password.";
    }
}

// Handle Logout All Devices
if (isset($_POST['action']) && $_POST['action'] == 'logout_all') {
    $new_token = bin2hex(random_bytes(32));
    $conn->prepare("UPDATE users SET session_token = ? WHERE id = ?")->execute([$new_token, $user_id]);
    $_SESSION['session_token'] = $new_token; // Keep current session active
    $success = "Logged out of all other devices successfully.";
}

// Fetch User Data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Calculate Profile Completeness
$required_fields = ['name', 'email', 'phone', 'dob', 'address', 'department', 'designation', 'qualification', 'bio'];
$filled = 0;
$missing = [];
foreach ($required_fields as $rf) {
    if (!empty($user[$rf])) {
        $filled++;
    } else {
        $missing[] = ucfirst($rf);
    }
}
$completion_pct = round(($filled / count($required_fields)) * 100);

// Fetch Faculty Stats
$stats = [
    'courses' => $conn->query("SELECT COUNT(*) FROM courses WHERE faculty_id = $user_id")->fetchColumn(),
    'students' => $conn->query("SELECT COUNT(DISTINCT student_id) FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.faculty_id = $user_id")->fetchColumn(),
    'completed' => $conn->query("SELECT COUNT(*) FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.faculty_id = $user_id AND e.status = 'completed'")->fetchColumn(),
    'reviews' => $conn->query("SELECT COUNT(*) FROM course_reviews r JOIN courses c ON r.course_id = c.id WHERE c.faculty_id = $user_id")->fetchColumn(),
    'avg_rating' => round((float)$conn->query("SELECT AVG(rating) FROM course_reviews r JOIN courses c ON r.course_id = c.id WHERE c.faculty_id = $user_id")->fetchColumn(), 1),
    'avg_quiz' => round((float)$conn->query("SELECT AVG(score_percentage) FROM quiz_results qa JOIN quizzes q ON qa.quiz_id = q.id JOIN videos v ON q.video_id = v.id JOIN courses c ON v.course_id = c.id WHERE c.faculty_id = $user_id")->fetchColumn(), 1)
];
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <?php if($error): ?>
        <div class="alert alert-danger shadow-sm border-0 alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success shadow-sm border-0 alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <!-- Profile Header -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
        <div class="bg-purple-primary" style="height: 120px;"></div>
        <div class="card-body px-4 pb-4 position-relative" style="margin-top: -60px;">
            <div class="row align-items-end">
                <div class="col-auto">
                    <div class="position-relative">
                        <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($user['profile_pic'] ?? 'default-avatar.png') ?>" alt="Profile" class="rounded-circle border border-4 border-white shadow-sm" width="120" height="120" style="object-fit:cover; background: white;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
                        <button type="button" class="btn btn-sm btn-light rounded-circle shadow position-absolute bottom-0 end-0" data-bs-toggle="modal" data-bs-target="#uploadPicModal" style="transform: translate(-10px, -10px);">
                            <i class="fas fa-camera text-purple-primary"></i>
                        </button>
                    </div>
                </div>
                <div class="col pb-2">
                    <h3 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?> <i class="fas fa-check-circle text-success fs-5" title="Active"></i></h3>
                    <p class="text-secondary mb-0">
                        <span class="badge bg-purple-primary me-2">Faculty</span>
                        <i class="fas fa-envelope me-1"></i> <?= htmlspecialchars($user['email']) ?> 
                        <?php if($user['department']): ?> | <i class="fas fa-building me-1"></i> <?= htmlspecialchars($user['department']) ?><?php endif; ?>
                        <?php if($user['designation']): ?> | <i class="fas fa-briefcase me-1"></i> <?= htmlspecialchars($user['designation']) ?><?php endif; ?>
                    </p>
                </div>
                <div class="col-md-3 pb-2 text-end">
                    <div class="d-inline-block text-start">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-bold text-secondary">Profile Completion</span>
                            <span class="small fw-bold text-purple-primary"><?= $completion_pct ?>%</span>
                        </div>
                        <div class="progress" style="height: 8px; width: 200px;">
                            <div class="progress-bar bg-purple-primary" style="width: <?= $completion_pct ?>%"></div>
                        </div>
                        <?php if($completion_pct < 100): ?>
                            <small class="text-muted" style="font-size: 0.7rem;">Missing: <?= htmlspecialchars(implode(', ', array_slice($missing, 0, 2))) ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-pills mb-4 gap-2" id="profileTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#overview"><i class="fas fa-chart-pie me-2"></i> Overview</button></li>
        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#edit"><i class="fas fa-user-edit me-2"></i> Edit Profile</button></li>
        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#security"><i class="fas fa-shield-alt me-2"></i> Security</button></li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        
        <!-- Overview Tab -->
        <div class="tab-pane fade show active" id="overview">
            <div class="row">
                <div class="col-md-8">
                    <!-- Bio -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-id-card text-purple-primary me-2"></i> Professional Biography</h6>
                            <p class="text-secondary mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($user['about_me'] ?? 'No bio added yet.') ?></p>
                        </div>
                    </div>
                    
                    <!-- Faculty Statistics -->
                    <h6 class="fw-bold mb-3"><i class="fas fa-chart-line text-purple-primary me-2"></i> Performance Statistics</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #8B5CF6 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold text-dark mb-1"><?= number_format($stats['courses']) ?></h2>
                                    <span class="text-secondary small fw-bold">Courses Assigned</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #0EA5E9 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold text-dark mb-1"><?= number_format($stats['students']) ?></h2>
                                    <span class="text-secondary small fw-bold">Total Enrolled Students</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #10B981 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold text-dark mb-1"><?= number_format($stats['completed']) ?></h2>
                                    <span class="text-secondary small fw-bold">Courses Completed</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #F59E0B !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold text-dark mb-1"><?= $stats['avg_rating'] ?><span class="fs-6 text-muted">/5</span></h2>
                                    <span class="text-secondary small fw-bold">Average Course Rating</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #6366F1 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold text-dark mb-1"><?= $stats['avg_quiz'] ?><span class="fs-6 text-muted">%</span></h2>
                                    <span class="text-secondary small fw-bold">Average Quiz Score</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #EF4444 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold text-dark mb-1"><?= number_format($stats['reviews']) ?></h2>
                                    <span class="text-secondary small fw-bold">Reviews Received</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <!-- Social Links -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-4"><i class="fas fa-link text-purple-primary me-2"></i> Social & Academic Links</h6>
                            <div class="d-flex flex-column gap-3">
                                <?php if($user['linkedin']): ?>
                                    <a href="<?= htmlspecialchars($user['linkedin']) ?>" target="_blank" class="text-decoration-none text-dark"><i class="fab fa-linkedin fs-5 me-3 text-primary"></i> LinkedIn Profile</a>
                                <?php endif; ?>
                                <?php if($user['github']): ?>
                                    <a href="<?= htmlspecialchars($user['github']) ?>" target="_blank" class="text-decoration-none text-dark"><i class="fab fa-github fs-5 me-3 text-dark"></i> GitHub Profile</a>
                                <?php endif; ?>
                                <?php if($user['portfolio']): ?>
                                    <a href="<?= htmlspecialchars($user['portfolio']) ?>" target="_blank" class="text-decoration-none text-dark"><i class="fas fa-briefcase fs-5 me-3 text-success"></i> Portfolio</a>
                                <?php endif; ?>
                                <?php if($user['website']): ?>
                                    <a href="<?= htmlspecialchars($user['website']) ?>" target="_blank" class="text-decoration-none text-dark"><i class="fas fa-globe fs-5 me-3 text-info"></i> Personal Website</a>
                                <?php endif; ?>
                                <?php if(!$user['linkedin'] && !$user['github'] && !$user['portfolio'] && !$user['website']): ?>
                                    <span class="text-muted small">No external links added.</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Meta Info -->
                    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-info-circle text-purple-primary me-2"></i> Information</h6>
                            <ul class="list-unstyled mb-0 small text-secondary line-height-lg">
                                <li><strong>Faculty ID:</strong> <?= htmlspecialchars($user['id']) ?></li>
                                <li><strong>Joined:</strong> <?= date('F j, Y', strtotime($user['created_at'])) ?></li>
                                <li><strong>Location:</strong> <?= htmlspecialchars($user['city'] . ($user['country'] ? ', ' . $user['country'] : '')) ?></li>
                                <li><strong>Office Hours:</strong> <?= htmlspecialchars($user['office_hours'] ?? 'Not set') ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Profile Tab -->
        <div class="tab-pane fade" id="edit">
            <form method="POST">
                <input type="hidden" name="action" value="update_profile">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Personal Info -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4"><i class="fas fa-user text-purple-primary me-2"></i> Personal Information</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Full Name</label>
                                        <input type="text" name="name" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['name']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Phone Number</label>
                                        <input type="text" name="phone" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" pattern="[0-9\+\-\s]+" title="Valid phone number">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Date of Birth</label>
                                        <input type="date" name="dob" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['dob'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Gender</label>
                                        <select name="gender" class="form-select bg-light border-0">
                                            <option value="">Select Gender</option>
                                            <option value="Male" <?= ($user['gender'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                                            <option value="Female" <?= ($user['gender'] ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
                                            <option value="Other" <?= ($user['gender'] ?? '') == 'Other' ? 'selected' : '' ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold text-secondary">Address</label>
                                        <input type="text" name="address" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-bold text-secondary">City</label>
                                        <input type="text" name="city" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-bold text-secondary">State</label>
                                        <input type="text" name="state" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['state'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-bold text-secondary">Country</label>
                                        <input type="text" name="country" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['country'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-bold text-secondary">PIN Code</label>
                                        <input type="text" name="pin_code" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['pin_code'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Info -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4"><i class="fas fa-briefcase text-purple-primary me-2"></i> Professional Information</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Department</label>
                                        <input type="text" name="department" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['department'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Designation (Title)</label>
                                        <input type="text" name="designation" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['designation'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Highest Qualification</label>
                                        <input type="text" name="qualification" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['qualification'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Years of Experience</label>
                                        <input type="text" name="experience" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['experience'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Specialization</label>
                                        <input type="text" name="specialization" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['specialization'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Office Hours</label>
                                        <input type="text" name="office_hours" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['office_hours'] ?? '') ?>">
                                    </div>
                                    <div class="col-12 mt-4">
                                        <label class="form-label small fw-bold text-secondary">Short Bio / Tagline</label>
                                        <input type="text" name="bio" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['bio'] ?? '') ?>" maxlength="255">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold text-secondary">Detailed Professional Biography</label>
                                        <textarea name="about_me" class="form-control bg-light border-0" rows="5" maxlength="1000"><?= htmlspecialchars($user['about_me'] ?? '') ?></textarea>
                                        <div class="form-text text-end small">Max 1000 characters</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Social Links Form -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4"><i class="fas fa-link text-purple-primary me-2"></i> Social Links</h6>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">LinkedIn URL</label>
                                    <input type="url" name="linkedin" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['linkedin'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">GitHub URL</label>
                                    <input type="url" name="github" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['github'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Portfolio URL</label>
                                    <input type="url" name="portfolio" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['portfolio'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Website URL</label>
                                    <input type="url" name="website" class="form-control bg-light border-0" value="<?= htmlspecialchars($user['website'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-3 rounded-pill shadow-sm"><i class="fas fa-save me-2"></i> Save All Changes</button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Security Tab -->
        <div class="tab-pane fade" id="security">
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-4"><i class="fas fa-key text-purple-primary me-2"></i> Change Password</h6>
                            <form method="POST">
                                <input type="hidden" name="action" value="update_security">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Current Password</label>
                                    <input type="password" name="current_password" class="form-control bg-light border-0" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">New Password</label>
                                    <input type="password" name="new_password" class="form-control bg-light border-0" required minlength="6">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary">Confirm New Password</label>
                                    <input type="password" name="confirm_password" class="form-control bg-light border-0" required minlength="6">
                                </div>
                                <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill">Update Password</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-4"><i class="fas fa-shield-alt text-purple-primary me-2"></i> Account Security</h6>
                            
                            <ul class="list-group list-group-flush mb-4">
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center bg-transparent">
                                    <div>
                                        <span class="fw-bold d-block small">Last Login</span>
                                        <span class="text-muted small"><?= $user['last_login'] ? date('F j, Y h:i A', strtotime($user['last_login'])) : 'Unknown' ?></span>
                                    </div>
                                    <i class="fas fa-sign-in-alt text-secondary"></i>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center bg-transparent">
                                    <div>
                                        <span class="fw-bold d-block small">Last Password Change</span>
                                        <span class="text-muted small"><?= $user['last_password_change'] ? date('F j, Y h:i A', strtotime($user['last_password_change'])) : 'Never' ?></span>
                                    </div>
                                    <i class="fas fa-key text-secondary"></i>
                                </li>
                            </ul>
                            
                            <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start mb-0">
                                <i class="fas fa-exclamation-triangle fs-4 me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Active Sessions</h6>
                                    <p class="small mb-3">If you noticed suspicious activity, you can log out from all other devices and browsers immediately.</p>
                                    <form method="POST" onsubmit="return confirm('Log out from all devices? You will remain logged in here, but all other sessions will expire immediately.');">
                                        <input type="hidden" name="action" value="logout_all">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3">Logout All Devices</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Picture Modal -->
<div class="modal fade" id="uploadPicModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pt-2">
                <img id="imgPreview" src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($user['profile_pic'] ?? 'default-avatar.png') ?>" alt="Preview" class="rounded-circle shadow-sm mb-4 border" width="150" height="150" style="object-fit:cover;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
                
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_picture">
                    <input type="file" name="profile_pic" id="profile_pic" class="form-control mb-3" accept="image/jpeg,image/png,image/webp" required onchange="previewImage(this)">
                    <p class="text-muted small">Max size: 5MB. Formats: JPG, PNG, WEBP.</p>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill mb-2 fw-bold">Upload & Save</button>
                </form>
                
                <?php if(($user['profile_pic'] ?? 'default-avatar.png') !== 'default.png' && ($user['profile_pic'] ?? 'default-avatar.png') !== 'default-avatar.png'): ?>
                <form method="POST">
                    <input type="hidden" name="action" value="remove_picture">
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-pill btn-sm">Remove Picture</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.bg-purple-primary { background-color: var(--purple-primary, #6D5EF6) !important; }
.text-purple-primary { color: var(--purple-primary, #6D5EF6) !important; }
.nav-pills .nav-link.active {
    background-color: var(--purple-primary);
}
.nav-pills .nav-link {
    color: #4B5563;
    font-weight: 600;
}
.line-height-lg { line-height: 1.8; }
</style>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imgPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
