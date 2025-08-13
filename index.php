<?php
require 'config/db.php';
include 'includes/header.php';

$stmt = $pdo->prepare("
    SELECT posts.*, users.name 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    ORDER BY created_at DESC
");
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<h1 class="mb-4">Latest Posts</h1>

<?php if (empty($posts)): ?>
    <div class="alert alert-info">No posts found</div>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                <p class="text-muted">
                    Posted by <?= htmlspecialchars($post['name']) ?> 
                    on <?= date('M d, Y', strtotime($post['created_at'])) ?>
                </p>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>