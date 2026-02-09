<?php
require 'includes/db.php';

try {
    $stmt = $pdo->prepare("INSERT INTO posts (source_id, title, url_hash, short_intro, important_dates, vacancy_info, eligibility, official_link, category, status, start_date, last_date, exam_date, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'published', ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");

    $stmt->execute([
        1, // source_id
        'Test Post Title',
        hash('sha256', 'Test Post Title' . uniqid('', true)),
        'Test short intro',
        '<li>Test dates</li>',
        '<li>Test vacancy</li>',
        '<li>Test eligibility</li>',
        'https://example.com',
        'Latest Job',
        '2024-01-01',
        '2024-01-31',
        '2024-02-15'
    ]);

    echo "Insert successful! Post added.\n";

    // Check if inserted
    $check = $pdo->query("SELECT COUNT(*) FROM posts WHERE title = 'Test Post Title'")->fetchColumn();
    echo "Posts with title 'Test Post Title': $check\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
