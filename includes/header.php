<?php 
require_once __DIR__ . '/../config/session.php'; 

// Auto-run database migrations (lightweight check)
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/migrations.php';
runMigrations($conn);

// Track student session activity globally
require_once __DIR__ . '/../config/track_activity.php';

// Enforce "Logout all devices" security check
if (isLoggedIn() && isset($conn)) {
    $stmt_sec = $conn->prepare("SELECT session_token FROM users WHERE id = ?");
    $stmt_sec->execute([$_SESSION['user_id']]);
    $db_token = $stmt_sec->fetchColumn();
    
    if ($db_token && isset($_SESSION['session_token']) && $db_token !== $_SESSION['session_token']) {
        session_unset();
        session_destroy();
        redirect('/Advanced-Digital-Learning/login.php?error=SessionExpired');
    }
}

// Load Appearance System Settings
$app_settings = [
    'allow_theme_selection' => '1',
    'allow_dark_mode'       => '1',
    'default_theme'         => 'system'
];
if (isset($conn)) {
    $sys_stmt = $conn->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN ('allow_theme_selection', 'allow_dark_mode', 'default_theme')");
    while ($r = $sys_stmt->fetch(PDO::FETCH_ASSOC)) {
        $app_settings[$r['setting_key']] = $r['setting_value'];
    }
}

// User-specific theme preference & enforcement
$allow_theme_selection = !isset($app_settings['allow_theme_selection']) || $app_settings['allow_theme_selection'] === '1';
$default_theme = $app_settings['default_theme'] ?? 'system';
$currentUserRole = $_SESSION['role'] ?? '';
$currentUserThemePref = $default_theme;

if (isLoggedIn() && isset($conn)) {
    $theme_user_stmt = $conn->prepare("SELECT theme FROM users WHERE id = ?");
    $theme_user_stmt->execute([$_SESSION['user_id']]);
    $db_user_theme = $theme_user_stmt->fetchColumn();

    if ($currentUserRole === 'student') {
        if ($allow_theme_selection) {
            $currentUserThemePref = $db_user_theme ?: $default_theme;
        } else {
            // When theme selection is disabled, enforce the Admin/Faculty configured theme
            $currentUserThemePref = $default_theme;
        }
    } else {
        $currentUserThemePref = $db_user_theme ?: $default_theme;
    }
    $_SESSION['user_theme'] = $currentUserThemePref;
}

// Determine Theme Color based on role
$themeColor = '#d4d4d8'; // Default Silver
if (isLoggedIn()) {
    if ($_SESSION['role'] === 'student') $themeColor = '#0ea5e9'; // Cyan/Blue
    elseif ($_SESSION['role'] === 'faculty') $themeColor = '#10b981'; // Emerald Green
    elseif ($_SESSION['role'] === 'admin') $themeColor = '#8b5cf6'; // Amethyst Purple
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Digital Learning</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/Advanced-Digital-Learning/assets/css/style.css?v=<?= time() ?>">
    <!-- Three.js -->
    <script src="https://unpkg.com/three@0.128.0/build/three.min.js"></script>
    <script src="https://unpkg.com/three@0.128.0/examples/js/geometries/RoundedBoxGeometry.js"></script>
    
    <!-- Anti-Flash Theme Script -->
    <script>
        window.APP_ALLOW_THEME_SELECTION = <?= $allow_theme_selection ? 'true' : 'false' ?>;
        window.APP_DEFAULT_THEME = '<?= htmlspecialchars($default_theme) ?>';
        window.APP_USER_THEME = '<?= htmlspecialchars($currentUserThemePref) ?>';
        window.APP_USER_ROLE = '<?= htmlspecialchars($currentUserRole) ?>';

        (function() {
            let savedTheme = window.APP_USER_THEME || localStorage.getItem('theme_preference') || window.APP_DEFAULT_THEME;
            if (window.APP_USER_ROLE === 'student' && !window.APP_ALLOW_THEME_SELECTION) {
                savedTheme = window.APP_DEFAULT_THEME;
            }

            let actualTheme = savedTheme;
            if (savedTheme === 'system') {
                actualTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            document.documentElement.setAttribute('data-theme', actualTheme);
            document.documentElement.setAttribute('data-theme-preference', savedTheme);
            localStorage.setItem('theme_preference', savedTheme);
        })();

        function setTheme(theme) {
            if (window.APP_USER_ROLE === 'student' && !window.APP_ALLOW_THEME_SELECTION) {
                console.warn('Theme selection is disabled for students.');
                return;
            }
            let actualTheme = theme;
            if (theme === 'system') {
                actualTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            document.documentElement.setAttribute('data-theme', actualTheme);
            document.documentElement.setAttribute('data-theme-preference', theme);
            localStorage.setItem('theme_preference', theme);

            // Sync any theme selectors on current page
            document.querySelectorAll('.theme-selector, #theme_select').forEach(function(el) {
                if (el.value !== theme) el.value = theme;
            });

            // Dispatch event for 3D background and charts
            window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: actualTheme } }));

            // Persist to user profile via lightweight background fetch
            try {
                fetch('/Advanced-Digital-Learning/api/update_theme.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'theme=' + encodeURIComponent(theme)
                }).catch(function(err) { console.log('Theme sync error', err); });
            } catch(e) {}
        }
    </script>
</head>
<body data-theme-color="<?= htmlspecialchars($themeColor) ?>">

<!-- Legacy global theme toggle removed -->
