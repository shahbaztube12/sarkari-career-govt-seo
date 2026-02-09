<?php
// backend/seed_manual_jobs.php
require __DIR__ . '/../includes/db.php';

echo "Seeding Database...\n";

// 1. Ensure Sources Exist
$sources = [
    ['name' => 'SSC', 'url' => 'https://ssc.nic.in', 'type' => 'Central'],
    ['name' => 'RRB', 'url' => 'https://indianrailways.gov.in', 'type' => 'Central'],
    ['name' => 'UPPSC', 'url' => 'https://uppsc.up.nic.in', 'type' => 'State'],
    ['name' => 'BPSC', 'url' => 'https://bpsc.bih.nic.in', 'type' => 'State'],
    ['name' => 'BSSC', 'url' => 'https://bssc.bihar.gov.in', 'type' => 'State'],
    ['name' => 'India Post', 'url' => 'https://indiapostgdsonline.gov.in', 'type' => 'Central'],
    ['name' => 'Airforce', 'url' => 'https://agnipathvayu.cdac.in', 'type' => 'Defense'],
    ['name' => 'NTA', 'url' => 'https://nta.ac.in', 'type' => 'Education'],
    ['name' => 'UPSC', 'url' => 'https://upsc.gov.in', 'type' => 'Central'],
    ['name' => 'Other', 'url' => 'https://google.com', 'type' => 'Generic']
];

foreach ($sources as $s) {
    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO sources (name, url, type, last_scanned_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$s['name'], $s['url'], $s['type']]);
    } catch (Exception $e) { /* Ignore */ }
}

// Helper to get source ID
function getSourceId($pdo, $name) {
    $stmt = $pdo->prepare("SELECT id FROM sources WHERE name = ?");
    $stmt->execute([$name]);
    return $stmt->fetchColumn() ?: 1; // Default to 1 if not found
}

// 2. Insert Content
$posts = [
    // LATEST JOBS
    ['Latest Job', 'Railway RRB Group D Online Form 2026', 'RRB', 'https://indianrailways.gov.in'],
    ['Latest Job', 'India Post GDS Online Form 2026 (28000+ Posts)', 'India Post', 'https://indiapostgdsonline.gov.in'],
    ['Latest Job', 'UP Police Constable Correction / Edit Form 2026', 'Other', 'https://uppbpb.gov.in'],
    ['Latest Job', 'HSSC Haryana Police Constable Online Form 2026', 'Other', 'https://hssc.gov.in'],
    ['Latest Job', 'MPESB ITI Training Officer Online Form 2026', 'Other', 'https://esb.mp.gov.in'],
    ['Latest Job', 'BPSC ASO Mains Online Form 2026', 'BPSC', 'https://bpsc.bih.nic.in'],
    ['Latest Job', 'Bihar BSSC Inter Level Online Form 2026', 'BSSC', 'https://bssc.bihar.gov.in'],
    
    // ADMIT CARDS
    ['Admit Card', 'Railway RRB Group D Exam City / Admit Card 2026', 'RRB', 'https://indianrailways.gov.in'],
    ['Admit Card', 'SSC MTS / Havaldar Exam City Details 2026', 'SSC', 'https://ssc.nic.in'],
    ['Admit Card', 'UPSC Geo Scientist Pre Admit Card 2026', 'UPSC', 'https://upsc.gov.in'],
    ['Admit Card', 'WBSSC Group C & D Exam Date 2026', 'Other', 'https://wbssc.gov.in'],
    
    // RESULTS
    ['Result', 'EMRS Teaching/ Non Teaching Result 2026', 'Other', 'https://emrs.tribal.gov.in'],
    ['Result', 'KVS NVS Teaching & Non-Teaching Answer Key 2026', 'Other', 'https://kvsangathan.nic.in'],
    ['Result', 'Patna High Court Stenographer Result 2026', 'Other', 'https://patnahighcourt.gov.in'],
    ['Result', 'NTA CSIR UGC NET December Result 2026', 'NTA', 'https://csirnet.nta.nic.in'],
    ['Result', 'ISRO ICRB Scientist / Engineer Result 2026', 'Other', 'https://isro.gov.in'],
    ['Result', 'DSSSB Various Post Result 2026', 'Other', 'https://dsssb.delhi.gov.in']
];

foreach ($posts as $p) {
    try {
        $sourceId = getSourceId($pdo, $p[2]);
        $title = $p[1];
        $cat = $p[0];
        $link = $p[3];
        
        // Detailed content placeholder to look pro
        $intro = "Sarkari Career: $title. Candidates who are interested in this vacancy can download the notification and apply online. Read the full notification before applying.";
        $dates = "<li>Application Begin: <strong>01/02/2026</strong></li><li>Last Date: <strong>28/02/2026</strong></li><li>Exam Date: <strong>Notify Soon</strong></li>";
        $vacancy = "<li>See Official Notification for detailed vacancy distribution.</li>";
        $eligibility = "<li>Class 10th / 12th / Graduate from recognized board/university.</li><li>See Notification for details.</li>";

        // Insert if not exists (check by title)
        $check = $pdo->prepare("SELECT id FROM posts WHERE title = ?");
        $check->execute([$title]);
        if (!$check->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO posts (source_id, title, url_hash, short_intro, important_dates, vacancy_info, eligibility, official_link, category, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'published', NOW(), NOW())");
            $stmt->execute([$sourceId, $title, hash('sha256', $title . uniqid('', true)), $intro, $dates, $vacancy, $eligibility, $link, $cat]);
            echo "Added: $title\n";
        } else {
            echo "Skipped: $title\n";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

echo "Done.\n";
