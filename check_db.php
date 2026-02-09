<?php
require 'includes/db.php';

try {
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(', ', $tables) . "\n";

    $count = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    echo "Posts count: $count\n";

    $published = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
    echo "Published: $published\n";

    $jobs = $pdo->query("SELECT COUNT(*) FROM posts WHERE category='Latest Job' AND status='published'")->fetchColumn();
    echo "Jobs: $jobs\n";

    $results = $pdo->query("SELECT COUNT(*) FROM posts WHERE category='Result' AND status='published'")->fetchColumn();
    echo "Results: $results\n";

    $drafts = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='draft'")->fetchColumn();
    echo "Drafts: $drafts\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
