<?php
require 'includes/db.php';

try {
    $stmt = $pdo->query("PRAGMA table_info(posts)");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Columns in 'posts' table:\n";
    foreach ($columns as $col) {
        echo "- " . $col['name'] . " (" . $col['type'] . ")\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
