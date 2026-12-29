<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$success = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $notif_course = isset($_POST['notif_course']) ? 1 : 0;
    $notif_review = isset($_POST['notif_review']) ? 1 : 0;
    $allow_theme = isset($_POST['allow_theme_selection']) ? '1' : '0';
    $selected_theme = in_array($_POST['theme'] ?? '', ['light', 'dark', 'system']) ? $_POST['theme'] : 'system';

    // 1. Update Faculty User Preferences
    $stmt = $conn->prepare("UPDATE users SET notif_course = ?, notif_email = ?, notif_review = ?, theme = ? WHERE id = ?");
    $stmt->execute([$notif_course, $notif_course, $notif_review, $selected_theme, $user_id]);
    $_SESSION['user_theme'] = $selected_theme;

    // 2. Update System Theme Settings (Controls student permission & enforced default theme)
    $sys_stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $sys_stmt->execute(['allow_theme_selection', $allow_theme, $allow_theme]);
    $sys_stmt->execute(['default_theme', $selected_theme, $selected_theme]);

    $success = "Settings saved successfully.";
}

// Fetch current system settings
$sys_settings = [];
$sys_stmt = $conn->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN ('allow_theme_selection', 'default_theme')");
while ($r = $sys_stmt->fetch(PDO::FETCH_ASSOC)) {
    $sys_settings[$r['setting_key']] = $r['setting_value'];
}
$allow_theme_selection = !isset($sys_settings['allow_theme_selection']) || $sys_settings['allow_theme_selection'] === '1';
$default_theme = $sys_settings['default_theme'] ?? 'system';

// Fetch current user settings
$stmt = $conn->prepare("SELECT notif_course, notif_email, notif_review, theme FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_settings = $stmt->fetch(PDO::FETCH_ASSOC);
$user_theme = $user_settings['theme'] ?: $default_theme;
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Settings</h2>
            <p class="text-secondary small">Configure your application preferences.</p>
        </div>
    </div>
    
    <?php if($success): ?>
        <div class="alert alert-success shadow-sm border-0"><i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <form method="POST" id="facultySettingsForm">
                        <h6 class="fw-bold mb-3"><i class="fas fa-bell me-2 text-purple-primary"></i> Notifications</h6>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="notif_course" name="notif_course" value="1" <?= !empty($user_settings['notif_course']) ? 'checked' : '' ?> style="cursor: pointer;">
                            <label class="form-check-label" for="notif_course">Email me when a student completes my course</label>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="notif_review" name="notif_review" value="1" <?= !empty($user_settings['notif_review']) ? 'checked' : '' ?> style="cursor: pointer;">
                            <label class="form-check-label" for="notif_review">Email me when a new review is posted</label>
                        </div>
                        
                        <hr class="opacity-25 my-4">
                        
                        <h6 class="fw-bold mb-3"><i class="fas fa-palette me-2 text-purple-primary"></i> Display Preferences</h6>
                        
                        <!-- Allow Theme Selection Switch -->
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="allow_theme_selection" name="allow_theme_selection" value="1" <?= $allow_theme_selection ? 'checked' : '' ?> style="cursor: pointer;">
                            <label class="form-check-label fw-semibold" for="allow_theme_selection">Allow Theme Selection</label>
                            <small class="text-secondary d-block">Enable to allow students to choose their own theme. Disable to lock all students to the configured theme.</small>
                        </div>
                        
                        <!-- Theme Preference Dropdown -->
                        <div class="mb-4" style="max-width: 320px;">
                            <label class="form-label text-secondary small fw-bold" for="theme_select">Theme Preference</label>
                            <select class="form-select" id="theme_select" name="theme" onchange="setTheme(this.value)">
                                <option value="light" <?= $user_theme === 'light' ? 'selected' : '' ?>>☀️ Light</option>
                                <option value="dark" <?= $user_theme === 'dark' ? 'selected' : '' ?>>🌙 Dark</option>
                                <option value="system" <?= $user_theme === 'system' ? 'selected' : '' ?>>🖥️ System</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill"><i class="fas fa-save me-2"></i> Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-purple-primary { background-color: var(--purple-primary, #6D5EF6) !important; }
.text-purple-primary { color: var(--purple-primary, #6D5EF6) !important; }
.form-switch .form-check-input:checked {
    background-color: var(--purple-primary);
    border-color: var(--purple-primary);
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
