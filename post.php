<?php
// post.php
require 'includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

// Fetch Post AND join with Source to get the fallback URL
$stmt = $pdo->prepare("SELECT p.*, s.url as source_home, s.name as source_name 
                       FROM posts p 
                       LEFT JOIN sources s ON p.source_id = s.id 
                       WHERE p.id = ? AND p.status = 'published'");
$stmt->execute([$_GET['id']]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found or not published.");
}

// Increment View Count
$pdo->prepare("UPDATE posts SET view_count = view_count + 1 WHERE id = ?")->execute([$_GET['id']]);

// --- Location Logic ---
$state_ids = json_decode($post['state_ids'] ?? '[]', true);
$location_links = [];
$current_state_name = '';

if (!empty($state_ids)) {
    // If "All India" (0) is selected, fetch all states
    if (in_array(0, $state_ids)) {
        $states = $pdo->query("SELECT * FROM states ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Fetch only selected states
        $placeholders = implode(',', array_fill(0, count($state_ids), '?'));
        $stmt_states = $pdo->prepare("SELECT * FROM states WHERE id IN ($placeholders) ORDER BY name");
        $stmt_states->execute($state_ids);
        $states = $stmt_states->fetchAll(PDO::FETCH_ASSOC);
    }
} else {
    $states = [];
}

// Check if a specific state page is requested
if (isset($_GET['state'])) {
    foreach ($states as $st) {
        if ($st['code'] === $_GET['state']) {
            $current_state_name = $st['name'];
            break;
        }
    }
}

// Dynamic Title & SEO
$pageTitle = !empty($post['meta_title']) ? $post['meta_title'] : htmlspecialchars($post['title']);

if ($current_state_name) {
    $pageTitle .= " - " . $current_state_name . " Recruitment 2026";
}

$metaDesc = $post['meta_description'];
$metaKeys = $post['tags'];
$canonicalUrl = $post['canonical_url'];
$robots = $post['robots'];
$author = $post['author'];
$publisher = $post['publisher'];

// --- End Location Logic ---

require 'includes/header.php';

// Smart Link Logic
$applyLink = !empty($post['official_link']) ? $post['official_link'] : $post['source_home'];
$notifLink = !empty($post['official_link']) ? $post['official_link'] : $post['source_home'];
$websiteLink = !empty($post['source_home']) ? $post['source_home'] : '#';

// Fallback text if links are missing
if ($websiteLink == '#') $websiteLink = "https://google.com/search?q=" . urlencode($post['source_name'] . " official website");

// Badge Logic
$statusBadge = "Application Open";
$badgeColor = "success"; // Green

if (strpos($post['category'], 'Result') !== false) {
    $statusBadge = "Result Declared";
    $badgeColor = "info";
} elseif (strpos($post['category'], 'Admit Card') !== false) {
    $statusBadge = "Admit Card Released";
    $badgeColor = "warning";
} elseif (!empty($post['last_date'])) {
    $today = date('Y-m-d');
    if ($post['last_date'] < $today) {
        $statusBadge = "Application Closed";
        $badgeColor = "secondary";
    } elseif ($post['last_date'] == $today) {
        $statusBadge = "Last Date Today!";
        $badgeColor = "danger";
    }
}
?>

<div class="post-container">
    <div class="post-header">
        <span class="badge bg-<?= $badgeColor ?> fs-6 mb-2" style="padding: 5px 10px; border-radius: 4px; color: white; background-color: var(--bs-<?= $badgeColor ?>, #28a745);">
            <?= $statusBadge ?>
        </span>
        
        <?php if ($current_state_name): ?>
            <h1><?= htmlspecialchars($post['title']) ?> <span style="color: #d9534f;">In <?= $current_state_name ?></span></h1>
            <p class="text-muted">Looking for <strong><?= htmlspecialchars($post['title']) ?></strong> in <strong><?= $current_state_name ?></strong>? Check details below.</p>
        <?php else: ?>
            <h1><?= htmlspecialchars($post['title']) ?></h1>
        <?php endif; ?>

        <div style="font-size: 14px; color: #555; margin-top: 5px;">
             📅 Updated: <?= date('d F Y', strtotime($post['updated_at'])) ?> | 
             👁 Views: <?= $post['view_count'] + 1 ?>
             <button onclick="toggleSave(<?= $post['id'] ?>)" class="save-btn" data-id="<?= $post['id'] ?>" style="background:none; border:none; cursor:pointer; color:#888; font-size:16px;">☆ Save</button>
        </div>
        <p class="short-info" style="margin-top: 15px;"><strong>Short Information:</strong> <?= htmlspecialchars($post['short_intro']) ?></p>
    </div>

    <!-- Important Dates & Application Fee Section -->
    <table class="table-box">
        <tr>
            <td colspan="2" class="table-header">Sarkari Career : Recruitment Details</td>
        </tr>
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <div class="section-head">Important Dates</div>
                <ul>
                   <?= nl2br($post['important_dates']) // Allowing HTML for <li> ?>
                </ul>
            </td>
            <td style="width: 50%; vertical-align: top;">
                <div class="section-head">Application Fee</div>
                <ul>
                    <li>General / OBC / EWS : <strong><?= htmlspecialchars($post['fee_gen_obc'] ?: 'NA') ?></strong></li>
                    <li>SC / ST / PH : <strong><?= htmlspecialchars($post['fee_sc_st'] ?: 'NA') ?></strong></li>
                    <li>See Notification for details.</li>
                </ul>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center;">
                <div class="section-head" style="color: #ab0808;">Vacancy Details Total : Check Notification</div>
                <p><?= nl2br($post['vacancy_info']) ?></p>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center;">
                <div class="section-head" style="color: #ab0808;">Eligibility Criteria</div>
                <p><?= nl2br($post['eligibility']) ?></p>
            </td>
        </tr>
    </table>

    <!-- Important Links Section -->
    <table class="links-table">
        <tr>
            <th colspan="2">Useful Important Links</th>
        </tr>
        <tr>
            <td><strong>Apply Online</strong></td>
            <td><a href="<?= htmlspecialchars($applyLink) ?>" target="_blank">Click Here</a></td>
        </tr>
        <tr>
            <td><strong>Download Notification</strong></td>
            <td><a href="<?= htmlspecialchars($notifLink) ?>" target="_blank">Click Here</a></td>
        </tr>
        <tr>
            <td><strong>Official Website</strong></td>
            <td><a href="<?= htmlspecialchars($websiteLink) ?>" target="_blank">Click Here</a></td>
        </tr>
        <tr>
            <td><strong>Join WhatsApp Channel</strong></td>
            <td><a href="<?= htmlspecialchars($whatsapp_link) ?>" target="_blank" style="color:#25D366; font-weight:bold;">Click Here</a></td>
        </tr>
    </table>

    <!-- Location Pages Section -->
    <?php if (!empty($states)): ?>
    <div class="location-links mt-4">
        <h3 class="mb-3">Find This Job in Your State</h3>
        <div class="tags-container" style="display: flex; flex-wrap: wrap; gap: 10px;">
            <?php foreach ($states as $st): ?>
                <a href="post.php?id=<?= $post['id'] ?>&state=<?= $st['code'] ?>" 
                   class="btn btn-outline-primary btn-sm <?= ($current_state_name == $st['name']) ? 'active' : '' ?>"
                   style="text-decoration: none; padding: 5px 10px; border: 1px solid #007bff; border-radius: 5px; color: #007bff;">
                    <?= $st['name'] ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Custom FAQs Section -->
    <?php 
    $faqs = json_decode($post['custom_faqs'] ?? '[]', true);
    if (!empty($faqs) && is_array($faqs)): 
    ?>
    <div class="faq-section mt-4">
        <h3>Frequently Asked Questions</h3>
        <div class="accordion" id="accordionExample">
            <?php foreach ($faqs as $i => $faq): ?>
                <div class="accordion-item" style="margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <h2 class="accordion-header" id="heading<?= $i ?>">
                        <button class="accordion-button collapsed" type="button" style="width: 100%; text-align: left; padding: 10px; background: #f8f9fa; border: none; font-weight: bold;">
                            Q: <?= htmlspecialchars($faq['question']) ?>
                        </button>
                    </h2>
                    <div id="collapse<?= $i ?>" class="accordion-collapse collapse show" style="padding: 10px;">
                        <div class="accordion-body">
                            <strong>Ans:</strong> <?= htmlspecialchars($faq['answer']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- Simple Footer Inline -->
<div class="footer-section">
    <p>Copyright © 2026 Sarkari Career</p>
    <a href="admin/login.php" style="font-size: 10px; color: #999;">Admin Login</a>
</div>

<script src="assets/js/engagement.js"></script>
</body>
</html>
