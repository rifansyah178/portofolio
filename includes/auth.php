<?php
/**
 * Helper Otentikasi Admin
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

function is_logged_in() {
    return isset($_SESSION['admin_user_id']) && !empty($_SESSION['admin_user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function login($username, $password) {
    $db = get_db();
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Regenerate session ID untuk mencegah session fixation
        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        return true;
    }

    return false;
}

function logout() {
    $_SESSION['admin_user_id'] = null;
    $_SESSION['admin_username'] = null;
    unset($_SESSION['admin_user_id']);
    unset($_SESSION['admin_username']);
    session_destroy();
}

function get_logged_in_user() {
    if (!is_logged_in()) {
        return null;
    }
    $db = get_db();
    $stmt = $db->prepare("SELECT id, username, email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['admin_user_id']]);
    return $stmt->fetch();
}

function update_admin_password($userId, $newPassword) {
    $db = get_db();
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
    return $stmt->execute([$hash, $userId]);
}

function update_admin_user($userId, $username, $email) {
    $db = get_db();
    $stmt = $db->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
    $res = $stmt->execute([$username, $email, $userId]);
    if ($res) {
        $_SESSION['admin_username'] = $username;
    }
    return $res;
}

