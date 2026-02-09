<?php
// sitemap.php
require 'includes/db.php';

header("Content-Type: application/xml; charset=utf-8");

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://sarkaricareer.com/</loc>
        <lastmod><?= date('Y-m-d') ?></lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    <?php
    // Fetch all published posts
    try {
        $stmt = $pdo->query("SELECT id, updated_at, category FROM posts WHERE status = 'published' ORDER BY updated_at DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $url = "https://sarkaricareer.com/post.php?id=" . $row['id'];
            $date = date('Y-m-d', strtotime($row['updated_at']));
            echo "
    <url>
        <loc>$url</loc>
        <lastmod>$date</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>";
        }
    } catch (Exception $e) {
        // Handle error or log it
    }
    ?>
</urlset>
