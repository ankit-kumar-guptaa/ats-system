<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session security [web:7][web:10]
function initSession() {
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
        $_SESSION['created_at'] = time();
        $_SESSION['last_activity'] = time();
    }
    
    // Session timeout check
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL);
        exit;
    }
    
    $_SESSION['last_activity'] = time();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

function checkRole($allowed_roles = []) {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL);
        exit;
    }
    
    if (!empty($allowed_roles) && !in_array(getUserRole(), $allowed_roles)) {
        die('Access Denied');
    }
}
