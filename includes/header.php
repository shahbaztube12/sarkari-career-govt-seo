<?php
// includes/header.php
if (!isset($pdo)) {
    require_once 'db.php';
}

// Fetch Global Settings if not already available
if (!isset($globalSettings)) {
    try {
        $stmt_settings = $pdo->query("SELECT setting_key, setting_value FROM settings");
        $globalSettings = $stmt_settings->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (Exception $e) {
        $globalSettings = [];
    }
}

// Whatsapp Link
$whatsapp_link = $globalSettings['whatsapp_link'] ?? 'https://whatsapp.com/channel/0029VbBcGCo9Gv7btCsBRM3E';

// Determine Page Type (Home or Post/Other)
$isHome = (basename($_SERVER['PHP_SELF']) == 'index.php' && empty($_GET));

// Defaults / Fallbacks
$metaTitle = $pageTitle ?? ($globalSettings['home_meta_title'] ?? 'Sarkari Career');
$metaDesc = $metaDesc ?? ($globalSettings['home_meta_description'] ?? 'Sarkari Career Default Description');
$metaKeys = $metaKeys ?? ($globalSettings['home_meta_keywords'] ?? 'sarkari result, sarkari exam');
$metaCanonical = $canonicalUrl ?? ($isHome ? ($globalSettings['home_canonical_url'] ?? 'https://sarkaricareer.com/') : '');
$metaRobots = $robots ?? ($globalSettings['home_robots'] ?? 'index, follow');
$metaAuthor = $author ?? ($globalSettings['home_author'] ?? 'Sarkari Career');
$metaPublisher = $publisher ?? ($globalSettings['home_publisher'] ?? 'Sarkari Career');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($metaTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($metaKeys) ?>">
    <meta name="robots" content="<?= htmlspecialchars($metaRobots) ?>">
    <meta name="author" content="<?= htmlspecialchars($metaAuthor) ?>">
    <meta name="publisher" content="<?= htmlspecialchars($metaPublisher) ?>">
    <?php if(!empty($metaCanonical)): ?>
    <link rel="canonical" href="<?= htmlspecialchars($metaCanonical) ?>">
    <?php endif; ?>

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($metaCanonical) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($metaTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= htmlspecialchars($metaCanonical) ?>">
    <meta property="twitter:title" content="<?= htmlspecialchars($metaTitle) ?>">
    <meta property="twitter:description" content="<?= htmlspecialchars($metaDesc) ?>">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .wa-btn {
            background-color: #25D366;
            color: white !important;
            font-weight: bold;
            border-radius: 50px;
            padding: 5px 15px !important;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }
        .wa-btn:hover {
            background-color: #128C7E;
        }
    </style>
</head>
<body>

<div class="header">
    <div onclick="window.location='index.php'" style="cursor: pointer;">
        <h1>Sarkari Career</h1>
        <p>SarkariCareer.com</p>
    </div>
</div>

<div class="nav-bar">
    <a href="index.php">Home</a>
    <a href="category.php?type=Latest Job">Latest Job</a>
    <a href="category.php?type=Admit Card">Admit Card</a>
    <a href="category.php?type=Result">Result</a>
    <a href="category.php?type=Answer Key">Answer Key</a>
    <a href="category.php?type=Syllabus">Syllabus</a>
    <a href="category.php?type=Admission">Admission</a>
    <a href="<?= htmlspecialchars($whatsapp_link) ?>" class="wa-btn" target="_blank">Join WhatsApp</a>
</div>
<?php
// includes/footer.php not strictly needed if we just include at bottom of files, 
// but good for modularity. We'll keep it simple for now.
?>
