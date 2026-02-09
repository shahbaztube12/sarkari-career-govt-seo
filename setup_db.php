<?php
// setup_db.php
require 'includes/db.php';

echo "Setting up database...\n";

try {
    // 1. Create Sources Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS sources (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        url TEXT NOT NULL,
        type TEXT NOT NULL,
        last_scanned DATETIME
    )");
    echo "Table 'sources' created.\n";

    // 2. Create Posts Table
    // status: draft, published, rejected
    $pdo->exec("CREATE TABLE IF NOT EXISTS posts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        source_id INTEGER,
        title TEXT NOT NULL,
        url_hash VARCHAR(64) NOT NULL,
        short_intro TEXT,
        important_dates TEXT,
        vacancy_info TEXT,
        eligibility TEXT,
        official_link TEXT,
        category TEXT, -- 'Latest Job', 'Result', 'Admit Card'
        status TEXT DEFAULT 'draft',
        start_date DATE,
        last_date DATE,
        exam_date DATE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        view_count INTEGER DEFAULT 0,
        is_featured INTEGER DEFAULT 0
    )");
    echo "Table 'posts' created.\n";

    // 3. Seed Sources (Idempotent check)
    $sources = [
        ['SSC', 'ssc.nic.in', 'Central'],
        ['RRB', 'indianrailways.gov.in', 'Central'],
        ['UPPSC', 'uppsc.up.nic.in', 'State'],
        ['BPSC', 'bpsc.bih.nic.in', 'State']
    ];

    $stmt = $pdo->prepare("INSERT INTO sources (name, url, type) SELECT ?, ?, ? WHERE NOT EXISTS (SELECT 1 FROM sources WHERE name = ?)");
    
    foreach ($sources as $s) {
        $stmt->execute([$s[0], $s[1], $s[2], $s[0]]);
        echo "Seeded source: {$s[0]}\n";
    }

    // Helper to add columns if not exist
    function addColumnIfNotExists($pdo, $table, $column, $definition) {
        try {
            $stmt = $pdo->query("PRAGMA table_info($table)");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);
            if (!in_array($column, $columns)) {
                $pdo->exec("ALTER TABLE $table ADD COLUMN $column $definition");
                echo "Added column '$column' to '$table'.\n";
            }
        } catch (Exception $e) {
            echo "Error adding column $column: " . $e->getMessage() . "\n";
        }
    }

    // 4. Update Schema for Engagement Features
    addColumnIfNotExists($pdo, 'posts', 'url_hash', 'TEXT');
    addColumnIfNotExists($pdo, 'posts', 'start_date', 'DATE');
    addColumnIfNotExists($pdo, 'posts', 'last_date', 'DATE');
    addColumnIfNotExists($pdo, 'posts', 'exam_date', 'DATE');
    addColumnIfNotExists($pdo, 'posts', 'view_count', 'INTEGER DEFAULT 0');
    addColumnIfNotExists($pdo, 'posts', 'is_featured', 'INTEGER DEFAULT 0'); // 0=No, 1=Yes

    // 5. Create Indexes for Performance
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_category ON posts(category)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_status ON posts(status)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_updated ON posts(updated_at)");

    echo "Database setup and schema update complete.\n";

} catch (PDOException $e) {
    die("Setup failed: " . $e->getMessage());
}
?>
