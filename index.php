<?php
// index.php
session_start();
require 'includes/db.php';
require 'includes/header.php';

// Helper to get posts
function get_posts($pdo, $category, $limit = 15) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE status = 'published' AND category = ? ORDER BY updated_at DESC LIMIT ?");
        $stmt->execute([$category, $limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

$results = get_posts($pdo, 'Result');
$admits = get_posts($pdo, 'Admit Card');
$latest = get_posts($pdo, 'Latest Job');
$answers = get_posts($pdo, 'Answer Key');
$syllabus = get_posts($pdo, 'Syllabus');
$admission = get_posts($pdo, 'Admission');
$mnc_jobs = get_posts($pdo, 'MNC Job');
?>

<div class="marquee-container">
    <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();">
        Sarkari Career Official Get Online Form, Results, Admit Card, Answer Key, Syllabus, Career News, Sarkari Yojana, Scholarship, Sarkari Notice etc.
    </marquee>
</div>

<div style="text-align: center; margin: 10px 0;">
    <a href="<?= htmlspecialchars($whatsapp_link) ?>" target="_blank" style="display: inline-block; background: #25D366; color: white; padding: 10px 20px; font-weight: bold; text-decoration: none; border-radius: 5px; font-size: 16px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
        📢 Join Sarkari Career WhatsApp Channel
    </a>
</div>

<!-- Just Updated Section (Engagement) -->
<div style="max-width: 1200px; margin: 10px auto; background: #fff; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
    <h3 style="margin: 0 0 10px 0; color: #d32f2f; font-size: 18px; border-bottom: 2px solid #eee; padding-bottom: 5px;">
        🔥 Just Updated (Live)
    </h3>
    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
        <?php 
        // Get posts updated in last 48 hours
        try {
            $updated = $pdo->query("SELECT * FROM posts WHERE status = 'published' AND updated_at >= date('now', '-2 days') ORDER BY updated_at DESC LIMIT 6")->fetchAll();
            foreach($updated as $p): 
                $isNew = (strtotime($p['created_at']) > strtotime('-2 days'));
        ?>
            <div style="flex: 1 1 300px; background: #f9f9f9; padding: 8px; border-left: 4px solid #d32f2f; font-size: 14px; display: flex; justify-content: space-between; align-items: center;">
                <a href="post.php?id=<?= $p['id'] ?>" style="text-decoration: none; color: #333; font-weight: bold;">
                    <?= $isNew ? '<span style="background:red; color:white; padding:1px 4px; font-size:10px; border-radius:3px;">NEW</span>' : '' ?>
                    <?= htmlspecialchars(substr($p['title'], 0, 45)) ?>...
                </a>
                <button onclick="toggleSave(<?= $p['id'] ?>)" class="save-btn" data-id="<?= $p['id'] ?>" style="background:none; border:none; cursor:pointer; color:#888;">
                    ☆
                </button>
            </div>
        <?php endforeach; 
        } catch(Exception $e) {} 
        ?>
    </div>
</div>

<!-- MNC Jobs Section (Brand New) -->
<div style="max-width: 1200px; margin: 10px auto; background: #fff; border: 1px solid #ddd; padding: 10px; border-radius: 5px; border-top: 5px solid #6f42c1;">
    <h3 style="margin: 0 0 10px 0; color: #6f42c1; font-size: 18px; border-bottom: 2px solid #eee; padding-bottom: 5px;">
        🏢 Top MNC Jobs (Private & Corporate) <span style="font-size:12px; background:#6f42c1; color:white; padding:2px 6px; border-radius:4px; vertical-align:middle;">NEW</span>
    </h3>
    <ul style="list-style: none; padding: 0; display: flex; flex-wrap: wrap; gap: 10px;">
        <?php foreach ($mnc_jobs as $post): ?>
            <li style="flex: 1 1 45%; margin-bottom: 5px;">
                <a href="post.php?id=<?= $post['id'] ?>" style="text-decoration: none; color: #333; font-weight: bold; font-size: 15px;">
                    ▶ <?= htmlspecialchars($post['title']) ?>
                </a>
            </li>
        <?php endforeach; ?>
        <?php if (empty($mnc_jobs)): ?>
            <li style="width: 100%; text-align: center; color: #777;">No MNC jobs posted yet.</li>
        <?php endif; ?>
    </ul>
    <div style="text-align: right;">
        <a href="posts.php?cat=MNC+Job" style="background: #6f42c1; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px;">View All MNC Jobs</a>
    </div>
</div>

<!-- Latest Job Section -->
<div style="max-width: 1200px; margin: 10px auto; background: #fff; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
    <h3 style="margin: 0 0 10px 0; color: #d32f2f; font-size: 18px; border-bottom: 2px solid #eee; padding-bottom: 5px;">
        Latest Job
    </h3>
    <p>Welcome to Sarkari Result. Stay informed about the Latest Jobs of various competitive exams conducted by government bodies across India, whether you are waiting for the Job Notification of any recruitment exam, entrance exam or any other government exam then we update the Latest Job from time to time to keep you informed. Let’s update.</p>
    <p>Sarkari Result में आपका स्वागत है। भारत भर में सरकारी निकायों द्वारा आयोजित विभिन्न प्रतियोगी परीक्षाओं की नवीनतम नौकरियों के बारे में सूचित रहें, चाहे आप किसी भी भर्ती परीक्षा, प्रवेश परीक्षा या किसी अन्य सरकारी परीक्षा की नौकरी अधिसूचना की प्रतीक्षा कर रहे हों, तो हम आपको सूचित रखने के लिए समय-समय पर नवीनतम नौकरी अपडेट करते हैं</p>
    <h4>All Latest Jobs</h4>
    <?php if(isset($_SESSION['admin_logged_in'])): ?>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Latest Job Management</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="admin/add_post.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-plus"></i> Add New
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Category</th>
                    <th scope="col">Status</th>
                    <th scope="col">Updated</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest as $post): ?>
                    <tr>
                        <td>
                            <a href="posts.php?cat=Latest+Job" target="_blank" class="fw-bold text-dark text-decoration-none">
                                <?= htmlspecialchars(substr($post['title'], 0, 60)) ?>...
                            </a>
                        </td>
                        <td><?= htmlspecialchars($post['category']) ?></td>
                        <td>
                            <?php 
                            $badgeClass = 'secondary';
                            if($post['status'] == 'published') $badgeClass = 'success';
                            if($post['status'] == 'draft') $badgeClass = 'warning text-dark';
                            if($post['status'] == 'rejected') $badgeClass = 'danger';
                            ?>
                            <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($post['status']) ?></span>
                        </td>
                        <td><?= date('d M', strtotime($post['updated_at'])) ?></td>
                        <td>
                            <a href="admin/edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary py-0">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($latest)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            No posts found. <a href="admin/add_post.php">Create One?</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <ul>
        <?php foreach ($latest as $post): ?>
            <li><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</div>

<div style="text-align: center; padding: 10px; font-weight: bold; font-size: 18px;">
    Sarkari Career Tools
</div>

<!-- COLORFUL GRID (Matches Screenshot) -->
<div class="imp-grid">
    <!-- Row 1 -->
    <div class="color-box bg-red">
        <a href="#">RRB Group D Exam City / Admit Card</a>
    </div>
    <div class="color-box bg-orange">
        <a href="#">Join Free Meditation With Gurudev</a>
    </div>
    <div class="color-box bg-pink">
        <a href="#">Railway RRB Group D Form (21,997 Posts)</a>
    </div>
    <div class="color-box bg-blue-dark">
        <a href="#">BSSC Inter Level Form (25,311 Posts)</a>
    </div>
    
    <!-- Row 2 -->
    <div class="color-box bg-olive">
        <a href="#">Yantra India Apprentice Form (3979 Posts)</a>
    </div>
    <div class="color-box bg-blue-light">
        <a href="#">India Post GDS Form (28000+ Posts)</a>
    </div>
    <div class="color-box bg-brown">
        <a href="#">RSSB Clerk Online Form (10,644 Posts)</a>
    </div>
    <div class="color-box bg-green">
        <a href="#">Airforce Agniveer Vayu Intake 01/2027 Form</a>
    </div>
</div>

<div class="columns-container">
    <!-- RESULT COLUMN -->
    <div class="column">
        <div class="col-header"><a href="posts.php?cat=Result" style="text-decoration:none; color:inherit;">Results</a></div>
        <div class="col-list">
            <ul>
                <?php foreach ($results as $post): ?>
                    <li><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <a href="posts.php?cat=Result" class="view-more">View More</a>
    </div>

    <!-- ADMIT CARD COLUMN -->
    <div class="column">
        <div class="col-header"><a href="posts.php?cat=Admit Card" style="text-decoration:none; color:inherit;">Admit Cards</a></div>
        <div class="col-list">
            <ul>
                <?php foreach ($admits as $post): ?>
                    <li><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <a href="posts.php?cat=Admit Card" class="view-more">View More</a>
    </div>

    <!-- LATEST JOBS COLUMN -->
    <div class="column">
        <div class="col-header"><a href="posts.php?cat=Latest Job" style="text-decoration:none; color:inherit;">Latest Jobs</a></div>
        <div class="col-list">
            <ul>
                <?php foreach ($latest as $post): ?>
                    <li><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <a href="posts.php?cat=Latest Job" class="view-more">View More</a>
    </div>
</div>

<!-- EXTRA SECTIONS -->
<div class="columns-container">
     <div class="column">
        <div class="col-header"><a href="category.php?type=Answer Key" style="text-decoration:none; color:inherit;">Answer Key</a></div>
        <div class="col-list">
            <ul>
                <?php foreach ($answers as $post): ?>
                    <li><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></li>
                <?php endforeach; ?>
                <!-- Fallback content if empty -->
                <?php if (empty($answers)): ?>
                    <li><a href="#">NTA CMAT Answer Key 2026 – Out</a></li>
                    <li><a href="#">KVS NVS Teaching Answer Key 2026</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <a href="category.php?type=Answer Key" class="view-more">View More</a>
    </div>

    <div class="column">
        <div class="col-header"><a href="category.php?type=Syllabus" style="text-decoration:none; color:inherit;">Syllabus</a></div>
        <div class="col-list">
            <ul>
               <?php foreach ($syllabus as $post): ?>
                    <li><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></li>
                <?php endforeach; ?>
                 <?php if (empty($syllabus)): ?>
                    <li><a href="#">UPPSC Exam Calendar 2026</a></li>
                    <li><a href="#">SSC Exam Calendar 2026-27</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <a href="category.php?type=Syllabus" class="view-more">View More</a>
    </div>

    <div class="column">
        <div class="col-header"><a href="category.php?type=Admission" style="text-decoration:none; color:inherit;">Admission</a></div>
        <div class="col-list">
            <ul>
                <?php foreach ($admission as $post): ?>
                    <li><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></li>
                <?php endforeach; ?>
                 <?php if (empty($admission)): ?>
                    <li><a href="#">NTA CUET UG Online Form 2026</a></li>
                    <li><a href="#">UP DELEd 2025 Online Form</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <a href="category.php?type=Admission" class="view-more">View More</a>
    </div>
</div>

<div class="footer-section">
    <h3>Sarkari Career 2025</h3>
    <p>Find latest Sarkari job vacancies and Sarkari exam results at SarkariCareer.com Get all the information you need on govt jobs and online from, exam, results, admit card in one place.</p>
    
    <div class="footer-links" style="margin: 20px 0;">
        <strong>Top Sarkari Career Pages</strong><br>
        Bharat Result | Up Police Result | Bihar Police Result | Sarkari Exam | Sarkari Career Hindi | Sarkari Result Ntpc
    </div>

    <div class="disclaimer">
        <strong>Disclaimer:</strong> This website is not associated with official or Government websites. All information provided is for general informational purposes only.
    </div>
    
    <p style="margin-top:20px;">Copyright © 2009 - 2026 | SarkariCareer.com</p>
</div>

<script src="assets/js/engagement.js"></script>
</body>
</html>
