<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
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
    $fields = ['name', 'phone', 'dob', 'gender', 'address', 'city', 'state', 'country', 'pin_code', 'designation', 'bio', 'linkedin', 'github', 'website'];
    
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
    $_SESSION['session_token'] = $new_token;
    $success = "Logged out of all other devices successfully.";
}

// Fetch User Data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch Admin Stats
$stats = [
    'students' => $conn->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
    'faculty' => $conn->query("SELECT COUNT(*) FROM users WHERE role = 'faculty'")->fetchColumn(),
    'courses' => $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
    'reviews' => $conn->query("SELECT COUNT(*) FROM course_reviews")->fetchColumn(),
    'certificates' => $conn->query("SELECT COUNT(*) FROM certificates")->fetchColumn(),
    'active_users' => $conn->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn()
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
                        <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($user['profile_pic'] ?? 'default-avatar.png') ?>" alt="Profile" class="rounded-circle border border-4 border-white shadow-sm bg-white" width="120" height="120" style="object-fit:cover;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
                        <button type="button" class="btn btn-sm btn-light rounded-circle shadow position-absolute bottom-0 end-0" data-bs-toggle="modal" data-bs-target="#uploadPicModal" style="transform: translate(-10px, -10px);">
                            <i class="fas fa-camera text-purple-primary"></i>
                        </button>
                    </div>
                </div>
                <div class="col pb-2">
                    <h3 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?> 
                        <?php if($user['status'] == 'active'): ?>
                            <i class="fas fa-check-circle text-success fs-5" title="Active"></i>
                        <?php endif; ?>
                    </h3>
                    <p class="text-secondary mb-0">
                        <span class="badge bg-purple-primary me-2">Administrator</span>
                        <i class="fas fa-envelope me-1"></i> <?= htmlspecialchars($user['email']) ?> 
                        <?php if($user['designation']): ?> | <i class="fas fa-briefcase me-1"></i> <?= htmlspecialchars($user['designation']) ?><?php endif; ?>
                    </p>
                </div>
                <div class="col-md-3 pb-2 text-end">
                    <div class="d-inline-block text-start text-secondary small">
                        <div class="mb-1"><i class="fas fa-calendar-alt text-purple-primary me-2"></i> Joined: <?= date('M j, Y', strtotime($user['created_at'])) ?></div>
                        <div><i class="fas fa-sign-in-alt text-purple-primary me-2"></i> Last Login: <?= $user['last_login'] ? date('M j, Y H:i', strtotime($user['last_login'])) : 'Unknown' ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-pills mb-4 gap-2" id="profileTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#overview"><i class="fas fa-chart-pie me-2"></i> System Overview</button></li>
        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#edit"><i class="fas fa-user-edit me-2"></i> Edit Profile</button></li>
        <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="tab" data-bs-target="#security"><i class="fas fa-shield-alt me-2"></i> Security</button></li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        
        <!-- Overview Tab -->
        <div class="tab-pane fade show active" id="overview">
            <div class="row">
                <div class="col-md-8">
                    <!-- Admin Biography -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-id-card text-purple-primary me-2"></i> Professional Biography</h6>
                            <p class="text-secondary mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($user['bio'] ?? 'No bio added yet.') ?></p>
                        </div>
                    </div>
                    
                    <!-- Platform Statistics -->
                    <h6 class="fw-bold mb-3"><i class="fas fa-chart-line text-purple-primary me-2"></i> Platform Statistics</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #0EA5E9 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold mb-1 text-dark"><?= number_format($stats['students']) ?></h2>
                                    <span class="text-secondary small fw-bold">Total Students</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #8B5CF6 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold mb-1 text-dark"><?= number_format($stats['faculty']) ?></h2>
                                    <span class="text-secondary small fw-bold">Total Faculty</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #10B981 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold mb-1 text-dark"><?= number_format($stats['active_users']) ?></h2>
                                    <span class="text-secondary small fw-bold">Active Users</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #F59E0B !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold mb-1 text-dark"><?= number_format($stats['courses']) ?></h2>
                                    <span class="text-secondary small fw-bold">Total Courses</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #EF4444 !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold mb-1 text-dark"><?= number_format($stats['reviews']) ?></h2>
                                    <span class="text-secondary small fw-bold">Total Reviews</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #22C55E !important;">
                                <div class="card-body">
                                    <h2 class="fw-bold mb-1 text-dark"><?= number_format($stats['certificates']) ?></h2>
                                    <span class="text-secondary small fw-bold">Certificates Issued</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <!-- Social Links -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-4"><i class="fas fa-link text-purple-primary me-2"></i> Professional Links</h6>
                            <div class="d-flex flex-column gap-3">
                                <?php if($user['linkedin']): ?>
                                    <a href="<?= htmlspecialchars($user['linkedin']) ?>" target="_blank" class="text-decoration-none text-secondary"><i class="fab fa-linkedin fs-5 me-3 text-primary"></i> LinkedIn Profile</a>
                                <?php endif; ?>
                                <?php if($user['github']): ?>
                                    <a href="<?= htmlspecialchars($user['github']) ?>" target="_blank" class="text-decoration-none text-secondary"><i class="fab fa-github fs-5 me-3 text-dark"></i> GitHub Profile</a>
                                <?php endif; ?>
                                <?php if($user['website']): ?>
                                    <a href="<?= htmlspecialchars($user['website']) ?>" target="_blank" class="text-decoration-none text-secondary"><i class="fas fa-globe fs-5 me-3 text-info"></i> Personal Website</a>
                                <?php endif; ?>
                                <?php if(!$user['linkedin'] && !$user['github'] && !$user['website']): ?>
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
                                <li><strong>Admin ID:</strong> <?= htmlspecialchars($user['id']) ?></li>
                                <li><strong>Location:</strong> <?= htmlspecialchars($user['city'] . ($user['country'] ? ', ' . $user['country'] : '')) ?></li>
                                <li><strong>Phone:</strong> <?= htmlspecialchars($user['phone'] ?? 'N/A') ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Profile Tab -->
        <div class="tab-pane fade" id="edit">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Edit Profile Information</h5>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <h6 class="fw-bold text-purple-primary mb-3">Basic Information</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Email (Read Only)</label>
                                <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Phone Number</label>
                                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Date of Birth</label>
                                <input type="date" class="form-control" name="dob" value="<?= htmlspecialchars($user['dob'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Gender</label>
                                <select class="form-select" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?= ($user['gender'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= ($user['gender'] ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= ($user['gender'] ?? '') == 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Designation</label>
                                <input type="text" class="form-control" name="designation" value="<?= htmlspecialchars($user['designation'] ?? '') ?>">
                            </div>
                        </div>

                        <h6 class="fw-bold text-purple-primary mb-3">Location</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label fw-bold small">Address</label>
                                <input type="text" class="form-control" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">City</label>
                                <input type="text" class="form-control" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">State</label>
                                <input type="text" class="form-control" name="state" value="<?= htmlspecialchars($user['state'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Country</label>
                                <input type="text" class="form-control" name="country" value="<?= htmlspecialchars($user['country'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Pin Code</label>
                                <input type="text" class="form-control" name="pin_code" value="<?= htmlspecialchars($user['pin_code'] ?? '') ?>">
                            </div>
                        </div>

                        <h6 class="fw-bold text-purple-primary mb-3">Professional Biography & Links</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label fw-bold small">Biography</label>
                                <textarea class="form-control" name="bio" rows="4"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">LinkedIn</label>
                                <input type="url" class="form-control" name="linkedin" value="<?= htmlspecialchars($user['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">GitHub</label>
                                <input type="url" class="form-control" name="github" value="<?= htmlspecialchars($user['github'] ?? '') ?>" placeholder="https://github.com/...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Website</label>
                                <input type="url" class="form-control" name="website" value="<?= htmlspecialchars($user['website'] ?? '') ?>" placeholder="https://...">
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary-animated px-4 py-2 fw-bold"><i class="fas fa-save me-2"></i> Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Security Tab -->
        <div class="tab-pane fade" id="security">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="fas fa-key text-purple-primary me-2"></i> Change Password</h5>
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="update_security">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Current Password</label>
                                    <input type="password" class="form-control" name="current_password" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">New Password</label>
                                    <input type="password" class="form-control" name="new_password" required minlength="6">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-bold small">Confirm New Password</label>
                                    <input type="password" class="form-control" name="confirm_password" required minlength="6">
                                </div>
                                <button type="submit" class="btn btn-primary-animated w-100 fw-bold">Update Password</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="fas fa-shield-alt text-purple-primary me-2"></i> Account Security</h5>
                            <p class="text-secondary mb-4">Manage your active sessions and secure your account if you notice any suspicious activity.</p>
                            
                            <form method="POST" action="" onsubmit="return confirm('Are you sure you want to log out of all other devices?');">
                                <input type="hidden" name="action" value="logout_all">
                                <button type="submit" class="btn btn-outline-danger w-100 fw-bold mb-3"><i class="fas fa-sign-out-alt me-2"></i> Logout All Devices</button>
                            </form>
                            
                            <div class="mt-4 pt-3 border-top">
                                <h6 class="fw-bold mb-2">Last Password Change</h6>
                                <p class="text-secondary small mb-0">
                                    <?= $user['last_password_change'] ? date('F j, Y, g:i a', strtotime($user['last_password_change'])) : 'Never' ?>
                                </p>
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
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_picture">
                    <div class="mb-4">
                        <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($user['profile_pic'] ?? 'default-avatar.png') ?>" alt="Current" class="rounded-circle mb-3 bg-white" width="100" height="100" style="object-fit:cover;" onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
                        <input type="file" class="form-control" name="profile_pic" accept="image/jpeg, image/png, image/webp" required>
                        <small class="text-muted d-block mt-2">Max size: 5MB. Formats: JPG, PNG, WEBP.</small>
                    </div>
                    <button type="submit" class="btn btn-primary-animated w-100 fw-bold mb-2">Upload Picture</button>
                </form>
                
                <?php if(($user['profile_pic'] ?? 'default.png') !== 'default.png' && ($user['profile_pic'] ?? 'default-avatar.png') !== 'default-avatar.png'): ?>
                <form method="POST" action="" onsubmit="return confirm('Remove profile picture?');">
                    <input type="hidden" name="action" value="remove_picture">
                    <button type="submit" class="btn btn-outline-danger w-100 fw-bold">Remove Picture</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
