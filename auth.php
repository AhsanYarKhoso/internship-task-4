<?php
session_start();

// Redirect if not logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Please login first'];
        header('Location: login.php');
        exit;
    }
}

// Get current user
function current_user() {
    global $pdo;
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    return null;
}

// Check post ownership
function is_post_owner($post_id) {
    global $pdo;
    $user = current_user();
    if (!$user) return false;
    
    $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();
    
    return ($post && $post['user_id'] == $user['id']);
}
?>