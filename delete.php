<?php
require 'includes/auth.php';
require_login();

if (!isset($_GET['id']) || !is_post_owner($_GET['id'])) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Unauthorized access'];
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    
    if ($stmt->execute([$_GET['id']])) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Post deleted successfully'];
    } else {
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Failed to delete post'];
    }
    
    header('Location: dashboard.php');
    exit;
}

// If not POST, show confirmation
include 'includes/header.php';
?>

<div class="card">
    <div class="card-header">Delete Post</div>
    <div class="card-body">
        <p>Are you sure you want to delete this post?</p>
        <form method="POST">
            <button type="submit" class="btn btn-danger">Delete</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>