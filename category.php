<?php
// category.php
require 'includes/db.php';

if (!isset($_GET['type'])) {
    header("Location: index.php");
    exit;
}

$category = $_GET['type'];
$pageTitle = htmlspecialchars($category) . " - Sarkari Career";

require 'includes/header.php';

// Fetch all published posts for this category
$stmt = $pdo->prepare("SELECT * FROM posts WHERE status = 'published' AND category = ? ORDER BY updated_at DESC");
$stmt->execute([$category]);
$posts = $stmt->fetchAll();
?>

<div class="columns-container" style="flex-direction: column; align-items: center;">
    <div class="column" style="width: 80%; min-width: 300px;">
        <div class="col-header"><?= htmlspecialchars($category) ?></div>
        <div class="col-list">
            <ul>
                <?php foreach ($posts as $post): ?>
                    <li><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></li>
                <?php endforeach; ?>
                
                <?php if (empty($posts)): ?>
                    <li style="text-align: center; padding: 20px;">No updates found in this category yet.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<div class="footer-section">
    <p>Copyright © 2026 Sarkari Career</p>
</div>

</body>
</html>
