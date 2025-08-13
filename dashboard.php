<?php
require 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$posts = $stmt->fetchAll();

include 'includes/header.php';
?>

<h1 class="mb-4">My Posts</h1>

<?php if (empty($posts)): ?>
    <div class="alert alert-info">You haven't created any posts yet</div>
<?php else: ?>
    <div class="list-group">
        <?php foreach ($posts as $post): ?>
            <div class="list-group-item">
                <div class="d-flex justify-content-between">
                    <h5><?= htmlspecialchars($post['title']) ?></h5>
                    <div>
                        <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                    </div>
                </div>
                <p class="mb-1"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                <small class="text-muted">
                    Posted on <?= date('M d, Y', strtotime($post['created_at'])) ?>
                </small>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="mt-3">
    <a href="create.php" class="btn btn-primary">Create New Post</a>
</div>

<?php include 'includes/footer.php'; ?>