<?php
require 'includes/db.php';

try {
    $stmt = $pdo->query("SELECT id, title, category, status FROM posts");
    $posts = $stmt->fetchAll();
    foreach ($posts as $post) {
        echo "ID: {$post['id']}, Title: {$post['title']}, Category: {$post['category']}, Status: {$post['status']}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
