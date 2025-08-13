<?php
require 'includes/auth.php';
require_login();

if (!isset($_GET['id']) || !is_post_owner($_GET['id'])) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Unauthorized access'];
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$_GET['id']]);
$post = $stmt->fetch();

if (!$post) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Post not found'];
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    if (empty($title) || empty($content)) {
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Title and content are required'];
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        
        if ($stmt->execute([$title, $content, $post['id']])) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Post updated successfully'];
            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Failed to update post'];
        }
    }
}

include 'includes/header.php';
?>

<div class="card">
    <div class="card-header">Edit Post</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" 
                       value="<?= htmlspecialchars($post['title']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content" 
                          rows="5" required><?= htmlspecialchars($post['content']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Post</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>