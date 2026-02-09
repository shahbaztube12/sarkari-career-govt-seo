<?php
// backend/simulate_scan.php
require 'scanner_logic.php';

echo "Starting Simulation...\n";

// Fetch all sources
$stmt = $pdo->query("SELECT * FROM sources");
$sources = $stmt->fetchAll();

if (count($sources) == 0) {
    die("No sources found! Run setup_db.php first.\n");
}

// Pick a random source to scan
$random_source = $sources[array_rand($sources)];

echo "Simulating scan for: " . $random_source['name'] . "\n";

$result = scan_and_draft($random_source['id'], $pdo);

print_r($result);
echo "\nCheck the 'posts' table in database.sqlite to see the new draft.\n";
?>
