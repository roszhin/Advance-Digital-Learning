<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

// Handle form submission
$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_settings'])) {
        $allow_skip = isset($_POST['allow_video_skip']) ? '1' : '0';
        $allow_speed = isset($_POST['allow_playback_speed']) ? '1' : '0';
        $allow_downloads = isset($_POST['allow_downloads']) ? '1' : '0';
        $min_watch = (int)($_POST['min_watch_percentage'] ?? 95);
        
        $stmt = $conn->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->execute([$allow_skip, 'allow_video_skip']);
        $stmt->execute([$allow_speed, 'allow_playback_speed']);
        $stmt->execute([$allow_downloads, 'allow_downloads']);
        $stmt->execute([$min_watch, 'min_watch_percentage']);
        
        $success_msg = "Learning settings updated successfully.";
    } elseif (isset($_POST['update_appearance'])) {
        $allow_theme = isset($_POST['allow_theme_selection']) ? '1' : '0';
        $selected_theme = in_array($_POST['theme'] ?? '', ['light', 'dark', 'system']) ? $_POST['theme'] : 'system';

        $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->execute(['allow_theme_selection', $allow_theme, $allow_theme]);
        $stmt->execute(['default_theme', $selected_theme, $selected_theme]);

        // Save Admin's personal theme
        $conn->prepare("UPDATE users SET theme = ? WHERE id = ?")->execute([$selected_theme, $_SESSION['user_id']]);
        $_SESSION['user_theme'] = $selected_theme;

        $success_msg = "Display preferences updated successfully.";
    }
}

// Fetch current settings
$stmt = $conn->prepare("SELECT setting_key, setting_value FROM system_settings");
$stmt->execute();
$settings = [];
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$allow_video_skip = isset($settings['allow_video_skip']) && $settings['allow_video_skip'] === '1';
$allow_playback_speed = isset($settings['allow_playback_speed']) && $settings['allow_playback_speed'] === '1';
$allow_downloads = isset($settings['allow_downloads']) && $settings['allow_downloads'] === '1';
$min_watch_percentage = isset($settings['min_watch_percentage']) ? (int)$settings['min_watch_percentage'] : 95;

$allow_theme_selection = !isset($settings['allow_theme_selection']) || $settings['allow_theme_selection'] === '1';
$allow_dark_mode = !isset($settings['allow_dark_mode']) || $settings['allow_dark_mode'] === '1';
$default_theme = $settings['default_theme'] ?? 'system';

// Fetch Admin's personal theme preference
$adm_stmt = $conn->prepare("SELECT theme FROM users WHERE id = ?");
$adm_stmt->execute([$_SESSION['user_id']]);
$admin_personal_theme = $adm_stmt->fetchColumn() ?: 'system';
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">System Settings</h2>
            <p class="text-secondary small">Configure global application behaviors and parameters.</p>
        </div>
    </div>
    
    <?php if ($success_msg): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success_msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-graduation-cap text-purple-primary me-2"></i> Learning Settings</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form method="POST" action="">
                        <div class="glass-card p-4 mb-4 bg-light border">
                            <h6 class="fw-bold mb-3"><i class="fas fa-video me-2 text-secondary"></i> Premium Video Player Settings</h6>
                            
                            <!-- Video Skip -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <label class="fw-bold mb-1 d-block" for="allow_video_skip">Allow Students to Skip Videos</label>
                                    <small class="text-secondary">
                                        When enabled, students can seek, fast-forward, rewind, and jump to any position in course videos.<br>
                                        When disabled, students must watch the video sequentially and cannot skip ahead.
                                    </small>
                                </div>
                                <div class="form-check form-switch ms-4">
                                    <input class="form-check-input" type="checkbox" id="allow_video_skip" name="allow_video_skip" value="1" <?= $allow_video_skip ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
                                </div>
                            </div>
                            
                            <!-- Playback Speed -->
                            <div class="d-flex justify-content-between align-items-center mb-4 border-top pt-3">
                                <div>
                                    <label class="fw-bold mb-1 d-block" for="allow_playback_speed">Allow Playback Speed Control</label>
                                    <small class="text-secondary">
                                        Allow students to change video speed (0.5x to 2x).
                                    </small>
                                </div>
                                <div class="form-check form-switch ms-4">
                                    <input class="form-check-input" type="checkbox" id="allow_playback_speed" name="allow_playback_speed" value="1" <?= $allow_playback_speed ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
                                </div>
                            </div>

                            <!-- Downloads -->
                            <div class="d-flex justify-content-between align-items-center mb-4 border-top pt-3">
                                <div>
                                    <label class="fw-bold mb-1 d-block" for="allow_downloads">Allow Video Downloads</label>
                                    <small class="text-secondary">
                                        Allow students to download videos for offline viewing (not recommended for premium content).
                                    </small>
                                </div>
                                <div class="form-check form-switch ms-4">
                                    <input class="form-check-input" type="checkbox" id="allow_downloads" name="allow_downloads" value="1" <?= $allow_downloads ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
                                </div>
                            </div>

                            <!-- Min Watch Percentage -->
                            <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                <div>
                                    <label class="fw-bold mb-1 d-block" for="min_watch_percentage">Minimum Watch Percentage</label>
                                    <small class="text-secondary">
                                        Percentage of the video that must be watched before it is marked as completed (e.g., 95).
                                    </small>
                                </div>
                                <div class="ms-4">
                                    <div class="input-group" style="width: 120px;">
                                        <input type="number" class="form-control text-center fw-bold" id="min_watch_percentage" name="min_watch_percentage" min="1" max="100" value="<?= $min_watch_percentage ?>">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" name="update_settings" class="btn btn-primary fw-bold px-4 rounded-pill shadow-sm">
                                <i class="fas fa-save me-2"></i> Save Settings
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <!-- Display Preferences -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-palette text-purple-primary me-2"></i> Display Preferences</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="">
                        <div class="glass-card p-4 mb-4 bg-light border">
                            <!-- Allow Theme Selection Switch -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <label class="fw-bold mb-1 d-block" for="allow_theme_selection">Allow Theme Selection</label>
                                    <small class="text-secondary">
                                        Enable to allow students to choose their own theme.<br>
                                        Disable to lock all students to the configured theme and hide their theme selector.
                                    </small>
                                </div>
                                <div class="form-check form-switch ms-4">
                                    <input class="form-check-input" type="checkbox" id="allow_theme_selection" name="allow_theme_selection" value="1" <?= $allow_theme_selection ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
                                </div>
                            </div>

                            <!-- Theme Preference Dropdown -->
                            <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                <div>
                                    <label class="fw-bold mb-1 d-block" for="theme_select">Theme Preference</label>
                                    <small class="text-secondary">
                                        Your account's theme preference and the enforced global theme for students when theme selection is disabled.
                                    </small>
                                </div>
                                <div class="ms-4" style="min-width: 170px;">
                                    <select class="form-select fw-bold" id="theme_select" name="theme" onchange="setTheme(this.value)">
                                        <option value="light" <?= $admin_personal_theme === 'light' ? 'selected' : '' ?>>☀️ Light</option>
                                        <option value="dark" <?= $admin_personal_theme === 'dark' ? 'selected' : '' ?>>🌙 Dark</option>
                                        <option value="system" <?= $admin_personal_theme === 'system' ? 'selected' : '' ?>>🖥️ System</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" name="update_appearance" class="btn btn-primary fw-bold px-4 rounded-pill shadow-sm">
                                <i class="fas fa-save me-2"></i> Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background-color: #f8f9fa;">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-info-circle fa-3x text-secondary mb-3 opacity-50"></i>
                    <h6 class="fw-bold">Premium Player Controls</h6>
                    <p class="text-secondary small mb-0">These settings directly affect the custom HTML5 premium video player. Disabling skipping forces students to watch sequentially, but they can still rewind. Completion overlay triggers at the specified Minimum Watch Percentage.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
.bg-purple-primary { background-color: var(--purple-primary) !important; }
.text-purple-primary { color: var(--purple-primary) !important; }
.form-switch .form-check-input:checked {
    background-color: var(--purple-primary);
    border-color: var(--purple-primary);
}
</style>
