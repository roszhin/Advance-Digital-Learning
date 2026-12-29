<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    redirect('manage_students.php');
}

// Fetch student
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'student'");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    redirect('manage_students.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $status = trim($_POST['status'] ?? 'active');
    $department = trim($_POST['department'] ?? '');
    $college = trim($_POST['college'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;
    $bio = trim($_POST['bio'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $pin_code = trim($_POST['pin_code'] ?? '');

    // Form validation
    if (empty($name)) {
        $error = "Full Name is required.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "A valid email address is required.";
    } elseif (!in_array($status, ['active', 'suspended', 'pending'])) {
        $error = "Invalid status selected.";
    } else {
        // Prevent duplicate email for other users
        $dup_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $dup_stmt->execute([$email, $id]);
        if ($dup_stmt->fetch()) {
            $error = "The email address '{$email}' is already in use by another user.";
        } else {
            $profile_pic = $student['profile_pic'];

            // Handle Profile Photo Upload if provided
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
                $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
                $maxSize = 5 * 1024 * 1024; // 5MB

                if ($_FILES['profile_pic']['size'] > $maxSize) {
                    $error = "Profile picture must not exceed 5MB.";
                } elseif (!in_array($ext, $allowed_extensions)) {
                    $error = "Invalid image format. Only JPG, JPEG, PNG, and WEBP files are allowed.";
                } else {
                    $new_filename = 'avatar_' . $id . '_' . time() . '.' . $ext;
                    $upload_dir = __DIR__ . '/../uploads/profile/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_dir . $new_filename)) {
                        $profile_pic = $new_filename;
                    } else {
                        $error = "Failed to upload the profile picture.";
                    }
                }
            }

            if (empty($error)) {
                $update_stmt = $conn->prepare("
                    UPDATE users SET
                        name = ?,
                        email = ?,
                        phone = ?,
                        status = ?,
                        department = ?,
                        college = ?,
                        qualification = ?,
                        gender = ?,
                        dob = ?,
                        bio = ?,
                        address = ?,
                        city = ?,
                        state = ?,
                        country = ?,
                        pin_code = ?,
                        profile_pic = ?
                    WHERE id = ? AND role = 'student'
                ");

                $updated = $update_stmt->execute([
                    $name,
                    $email,
                    $phone,
                    $status,
                    $department,
                    $college,
                    $qualification,
                    $gender ?: null,
                    $dob,
                    $bio,
                    $address,
                    $city,
                    $state,
                    $country,
                    $pin_code,
                    $profile_pic,
                    $id
                ]);

                if ($updated) {
                    $success = "Student details updated successfully.";
                    // Reload updated values
                    $stmt->execute([$id]);
                    $student = $stmt->fetch();
                } else {
                    $error = "Failed to update student details. Please try again.";
                }
            }
        }
    }
}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-0">Edit Student</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="manage_students.php" class="text-decoration-none text-muted">Manage Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit <?= htmlspecialchars($student['name']) ?></li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="manage_students.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Students
            </a>
            <a href="view_student.php?id=<?= $student['id'] ?>" class="btn btn-outline-primary">
                <i class="fas fa-eye me-2"></i>View Profile
            </a>
        </div>
    </div>

    <!-- Feedback Alerts -->
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 12px;">
            <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 12px;">
            <i class="fas fa-exclamation-triangle me-2"></i> <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Edit Student Form -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-4">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row g-4">
                    <!-- Left Column: Photo & Account Status -->
                    <div class="col-lg-3 text-center border-end-lg">
                        <h6 class="fw-bold text-secondary mb-3 text-start">Profile Photo</h6>
                        <div class="mb-3 position-relative d-inline-block">
                            <img id="avatarPreview" 
                                 src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($student['profile_pic'] ?? 'default.png') ?>" 
                                 width="130" height="130" class="rounded-circle border shadow-sm" style="object-fit: cover;"
                                 onerror="this.onerror=null; this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png';">
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label small fw-bold text-secondary">Change Photo</label>
                            <input type="file" name="profile_pic" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" onchange="previewImage(this)">
                            <small class="text-muted d-block mt-1">Max 5MB (JPG, PNG, WEBP)</small>
                        </div>

                        <hr class="my-3 text-muted">

                        <div class="text-start mb-3">
                            <label class="form-label fw-bold small text-secondary">Account Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" <?= $student['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="suspended" <?= $student['status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                                <option value="pending" <?= $student['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            </select>
                        </div>

                        <div class="bg-light p-3 rounded-3 text-start small">
                            <div class="text-secondary mb-1"><strong>Student ID:</strong> #<?= $student['id'] ?></div>
                            <div class="text-secondary mb-1"><strong>Registered:</strong> <?= date('M d, Y', strtotime($student['created_at'])) ?></div>
                            <div class="text-secondary"><strong>Last Login:</strong> <?= $student['last_login'] ? date('M d, Y H:i', strtotime($student['last_login'])) : 'Never' ?></div>
                        </div>
                    </div>

                    <!-- Right Column: Student Details -->
                    <div class="col-lg-9">
                        <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-user-edit text-primary me-2"></i>Personal & Academic Information</h5>
                        
                        <div class="row g-3">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($student['name']) ?>" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student['email']) ?>" required>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($student['phone'] ?? '') ?>" placeholder="+1 234 567 890">
                            </div>

                            <!-- Gender -->
                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-secondary">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?= $student['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= $student['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= $student['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>

                            <!-- Date of Birth -->
                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-secondary">Date of Birth</label>
                                <input type="date" name="dob" class="form-control" value="<?= htmlspecialchars($student['dob'] ?? '') ?>">
                            </div>

                            <!-- Department -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-secondary">Department</label>
                                <input type="text" name="department" class="form-control" value="<?= htmlspecialchars($student['department'] ?? '') ?>" placeholder="e.g. Computer Science">
                            </div>

                            <!-- College -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-secondary">College / University</label>
                                <input type="text" name="college" class="form-control" value="<?= htmlspecialchars($student['college'] ?? '') ?>" placeholder="e.g. Stanford University">
                            </div>

                            <!-- Qualification -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-secondary">Qualification</label>
                                <input type="text" name="qualification" class="form-control" value="<?= htmlspecialchars($student['qualification'] ?? '') ?>" placeholder="e.g. B.Tech / BCA">
                            </div>

                            <!-- Bio -->
                            <div class="col-12">
                                <label class="form-label fw-bold small text-secondary">About / Bio</label>
                                <textarea name="bio" class="form-control" rows="3" placeholder="Brief notes or student bio..."><?= htmlspecialchars($student['bio'] ?? '') ?></textarea>
                            </div>

                            <!-- Address -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Address</label>
                                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($student['address'] ?? '') ?>" placeholder="Street Address">
                            </div>

                            <!-- City -->
                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-secondary">City</label>
                                <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($student['city'] ?? '') ?>">
                            </div>

                            <!-- State -->
                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-secondary">State</label>
                                <input type="text" name="state" class="form-control" value="<?= htmlspecialchars($student['state'] ?? '') ?>">
                            </div>

                            <!-- Country -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Country</label>
                                <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($student['country'] ?? '') ?>">
                            </div>

                            <!-- Pin Code -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">Postal / Pin Code</label>
                                <input type="text" name="pin_code" class="form-control" value="<?= htmlspecialchars($student['pin_code'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="manage_students.php" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
