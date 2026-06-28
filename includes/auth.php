<?php
session_start();

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
    // Session timeout (30 mins)
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
        session_unset();
        session_destroy();
        header("Location: login.php?msg=timeout");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

function requireRole($allowedRoles) {
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        header("HTTP/1.0 403 Forbidden");
        die("You do not have permission to access this page.");
    }
}
?>
