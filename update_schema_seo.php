<?php
require 'includes/db.php';

try {
    // 1. Add columns to posts table
    $columns = [
        "canonical_url TEXT DEFAULT NULL",
        "robots VARCHAR(50) DEFAULT 'index, follow'",
        "author VARCHAR(255) DEFAULT NULL",
        "publisher VARCHAR(255) DEFAULT NULL"
    ];

    foreach ($columns as $col) {
        try {
            $pdo->exec("ALTER TABLE posts ADD COLUMN $col");
            echo "Added column: $col<br>";
        } catch (PDOException $e) {
            // Ignore if column already exists
            echo "Column might already exist or error: " . $e->getMessage() . "<br>";
        }
    }

    // 2. Insert/Update Default Settings for Home Page SEO
    $settings = [
        'home_meta_title' => 'Sarkari Career: Find Latest Sarkari Jobs, Results, Admit Cards',
        'home_meta_description' => 'Sarkari Career: Find Latest Sarkari Jobs, Results, Admit Cards, Patterns and Syllabus.',
        'home_meta_keywords' => 'sarkari result, sarkari exam, sarkari job, govt jobs, sarkari naukri',
        'home_canonical_url' => 'https://sarkaricareer.com/',
        'home_robots' => 'index, follow',
        'home_author' => 'Sarkari Career',
        'home_publisher' => 'Sarkari Career'
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    
    foreach ($settings as $key => $val) {
        $stmt->execute([$key, $val]);
        echo "Inserted setting: $key<br>";
    }

    echo "Database update completed successfully.";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
