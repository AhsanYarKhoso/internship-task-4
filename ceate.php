<?php
require 'includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];
    
    if (empty($title) || empty($content)) {
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Title and content are required'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        
        if ($stmt->execute([$user_id, $title, $content])) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Post created successfully'];
            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Failed to create post'];
        }
    }
}

include 'includes/header.php';
?>

<div class="card">
    <div class="card-header">Create New Post</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Post</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>