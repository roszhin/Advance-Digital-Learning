<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];
$success = '';

// Fetch system appearance settings
$sys_settings = [];
$sys_stmt = $conn->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN ('allow_theme_selection', 'default_theme')");
while ($r = $sys_stmt->fetch(PDO::FETCH_ASSOC)) {
    $sys_settings[$r['setting_key']] = $r['setting_value'];
}
$allow_theme_selection = !isset($sys_settings['allow_theme_selection']) || $sys_settings['allow_theme_selection'] === '1';
$default_theme = $sys_settings['default_theme'] ?? 'system';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $allow_theme_selection) {
    if (isset($_POST['theme'])) {
        $selected_theme = in_array($_POST['theme'], ['light', 'dark', 'system']) ? $_POST['theme'] : 'system';
        $stmt = $conn->prepare("UPDATE users SET theme = ? WHERE id = ?");
        $stmt->execute([$selected_theme, $user_id]);
        $_SESSION['user_theme'] = $selected_theme;
        $success = "Settings saved successfully.";
    }
}

// Fetch student's current theme preference
$stmt = $conn->prepare("SELECT theme FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_theme = $stmt->fetchColumn() ?: $default_theme;
?>

<div class="d-flex">
    <?php require_once 'includes/sidebar.php'; ?>
    
    <div class="main-content flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0">Student Settings</h3>
                <p class="text-secondary small">Manage your learning preferences and interface display.</p>
            </div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success shadow-sm border-0"><i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <?php if ($allow_theme_selection): ?>
                            <form method="POST" id="studentSettingsForm">
                                <h6 class="fw-bold mb-3"><i class="fas fa-palette me-2 text-purple-primary"></i> Display Preferences</h6>
                                
                                <!-- Theme Dropdown -->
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
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-palette fa-2x text-secondary opacity-50 mb-2"></i>
                                <h6 class="fw-bold mb-1">Theme Settings Managed Globally</h6>
                                <p class="text-secondary small mb-0">Theme customization is currently managed by your instructor or administrator. Your interface follows the default system theme.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.text-purple-primary { color: var(--purple-primary, #6D5EF6) !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const themeSelect = document.getElementById('theme_select');
    if (themeSelect) {
        themeSelect.addEventListener('change', function() {
            setTheme(this.value);
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
