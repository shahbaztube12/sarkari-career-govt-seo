<?php
// includes/db.php

try {
    // Create (or connect to) SQLite database in file 'database.sqlite'
    // In a real production setup, you might use MySQL:
    // $pdo = new PDO('mysql:host=localhost;dbname=sarkari_career', 'user', 'pass');
    
    $dbPath = __DIR__ . '/../database.sqlite';
    $pdo = new PDO('sqlite:' . $dbPath);
    
    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch as associative array by default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
