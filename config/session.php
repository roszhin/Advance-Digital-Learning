<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/Advanced-Digital-Learning/login.php');
    }
    
    // Check session token for "Logout all devices" functionality
    global $conn;
    if (isset($conn) && isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT session_token FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $db_token = $stmt->fetchColumn();
        
        if ($db_token && isset($_SESSION['session_token']) && $db_token !== $_SESSION['session_token']) {
            // Token mismatch (User logged out from all devices)
            session_unset();
            session_destroy();
            redirect('/Advanced-Digital-Learning/login.php?error=SessionExpired');
        }
    }
}

function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        session_unset();
        session_destroy();
        redirect('/Advanced-Digital-Learning/login.php');
    }
}
?>
