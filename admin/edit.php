
<?php
// admin/edit.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';
try {
    $states = $pdo->query("SELECT * FROM states ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Database Error fetching states: " . $e->getMessage());
}

if (!isset($_GET['id'])) die("Invalid Request");

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

// Add missing columns if keys don't exist (backwards compatibility)
if (!array_key_exists('fee_gen_obc', $post)) $post['fee_gen_obc'] = '';
if (!array_key_exists('fee_sc_st', $post)) $post['fee_sc_st'] = '';

if (!$post) die("Post not found");

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'reject') {
        $stmt = $pdo->prepare("UPDATE posts SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php");
        exit;
    }

    // Approve/Update
    $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
    $last_date = !empty($_POST['last_date']) ? $_POST['last_date'] : null;
    $exam_date = !empty($_POST['exam_date']) ? $_POST['exam_date'] : null;

    // Fee Logic
    $fee_gen_obc = $_POST['fee_gen_obc'] ?? '';
    $fee_sc_st = $_POST['fee_sc_st'] ?? '';

    // Prepare JSON fields
    $state_ids = isset($_POST['state_ids']) ? json_encode($_POST['state_ids']) : '[]';
    
    $faqs = [];
    if (isset($_POST['faq_question']) && is_array($_POST['faq_question'])) {
        foreach ($_POST['faq_question'] as $index => $q) {
            if (!empty($q) && !empty($_POST['faq_answer'][$index])) {
                $faqs[] = ['question' => $q, 'answer' => $_POST['faq_answer'][$index]];
            }
        }
    }
    $custom_faqs = json_encode($faqs);

    $stmt = $pdo->prepare("UPDATE posts SET 
        title = ?, 
        short_intro = ?, 
        important_dates = ?, 
        vacancy_info = ?, 
        eligibility = ?, 
        category = ?, 
        official_link = ?,
        start_date = ?,
        last_date = ?,
        exam_date = ?,
        meta_title = ?,
        meta_description = ?,
        tags = ?,
        custom_faqs = ?,
        state_ids = ?,
        fee_gen_obc = ?,
        fee_sc_st = ?,
        canonical_url = ?,
        robots = ?,
        author = ?,
        publisher = ?,
        status = 'published',
        updated_at = CURRENT_TIMESTAMP
        WHERE id = ?");
    
    $stmt->execute([
        $_POST['title'],
        $_POST['short_intro'],
        $_POST['important_dates'],
        $_POST['vacancy_info'],
        $_POST['eligibility'],
        $_POST['category'],
        $_POST['official_link'],
        $start_date,
        $last_date,
        $exam_date,
        $_POST['meta_title'],
        $_POST['meta_description'],
        $_POST['tags'],
        $custom_faqs,
        $state_ids,
        $fee_gen_obc,
        $fee_sc_st,
        $_POST['canonical_url'] ?? null,
        $_POST['robots'] ?? 'index, follow',
        $_POST['author'] ?? null,
        $_POST['publisher'] ?? null,
        $id
    ]);
    
    header("Location: index.php");
    exit;
}
?>
<?php include 'includes/header.php'; ?>
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow navbar-custom">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6" href="#">Sarkari Admin</a>
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="w-100"></div> <!-- Spacer -->
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <a class="nav-link px-3 text-dark" href="../index.php" target="_blank">Visit Site</a>
            </div>
        </div>
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <a class="nav-link px-3 text-danger" href="logout.php">Sign out</a>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Edit Post</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="index.php" class="btn btn-sm btn-outline-secondary">
                            Back to Dashboard
                        </a>
                    </div>
                </div>

                <div class="row">
                    <!-- Left: Edit Form -->
                    <div class="col-lg-7">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">✏️ Editing: <?= htmlspecialchars($post['title']) ?></h6>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select name="category" class="form-select">
                                            <option <?= $post['category'] == 'Latest Job' ? 'selected' : '' ?>>Latest Job</option>
                                            <option <?= $post['category'] == 'Result' ? 'selected' : '' ?>>Result</option>
                                            <option <?= $post['category'] == 'Admit Card' ? 'selected' : '' ?>>Admit Card</option>
                                            <option <?= $post['category'] == 'Answer Key' ? 'selected' : '' ?>>Answer Key</option>
                                            <option <?= $post['category'] == 'Syllabus' ? 'selected' : '' ?>>Syllabus</option>
                                            <option <?= $post['category'] == 'Admission' ? 'selected' : '' ?>>Admission</option>
                                            <option <?= $post['category'] == 'MNC Job' ? 'selected' : '' ?>>MNC Job</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Post Title</label>
                                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($post['title']) ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Official Link (URL)</label>
                                        <input type="text" name="official_link" class="form-control" value="<?= htmlspecialchars($post['official_link']) ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Short Intro</label>
                                        <textarea name="short_intro" class="form-control" rows="3"><?= htmlspecialchars($post['short_intro']) ?></textarea>
                                    </div>

                                    <div class="card bg-light border-0 mb-3">
                                        <div class="card-body">
                                            <h6 class="text-danger mb-3">📅 Structured Dates (For Sorting/Alerts)</h6>
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">Start Date</label>
                                                    <input type="date" name="start_date" class="form-control" value="<?= $post['start_date'] ?? '' ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Last Date</label>
                                                    <input type="date" name="last_date" class="form-control" value="<?= $post['last_date'] ?? '' ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Exam Date</label>
                                                    <input type="date" name="exam_date" class="form-control" value="<?= $post['exam_date'] ?? '' ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                        <textarea name="important_dates" class="form-control" rows="4"><?= htmlspecialchars($post['important_dates']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                         <h6 class="text-secondary">💸 Application Fee</h6>
                                         <div class="row g-3">
                                             <div class="col-md-6">
                                                 <label class="form-label">Gen / OBC / EWS Fee</label>
                                                 <input type="text" name="fee_gen_obc" class="form-control" value="<?= htmlspecialchars($post['fee_gen_obc']) ?>" placeholder="e.g. 500/-">
                                             </div>
                                             <div class="col-md-6">
                                                 <label class="form-label">SC / ST / PH Fee</label>
                                                 <input type="text" name="fee_sc_st" class="form-control" value="<?= htmlspecialchars($post['fee_sc_st']) ?>" placeholder="e.g. 0/-">
                                             </div>
                                         </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Vacancy Info</label>
                                            <textarea name="vacancy_info" class="form-control" rows="4"><?= htmlspecialchars($post['vacancy_info']) ?></textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Eligibility</label>
                                            <textarea name="eligibility" class="form-control" rows="4"><?= htmlspecialchars($post['eligibility']) ?></textarea>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    <h6 class="text-primary font-weight-bold">📍 Location & SEO</h6>
                                    
                                    <?php 
                                        $selected_states = json_decode($post['state_ids'] ?? '[]', true);
                                        if (!is_array($selected_states)) $selected_states = [];
                                    ?>
                                    <div class="mb-3">
                                        <label class="form-label">Select States (Hold Ctrl/Cmd to select multiple)</label>
                                        <select name="state_ids[]" class="form-select" multiple size="5">
                                            <option value="0" <?= in_array(0, $selected_states) ? 'selected' : '' ?>>All India / Central</option>
                                            <?php foreach($states as $st): ?>
                                                <option value="<?= $st['id'] ?>" <?= in_array($st['id'], $selected_states) ? 'selected' : '' ?>><?= $st['name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Title (SEO)</label>
                                        <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($post['meta_title'] ?? '') ?>">
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Meta Description</label>
                                            <textarea name="meta_description" class="form-control" rows="3"><?= htmlspecialchars($post['meta_description'] ?? '') ?></textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tags (Comma Separated)</label>
                                            <textarea name="tags" class="form-control" rows="3"><?= htmlspecialchars($post['tags'] ?? '') ?></textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Canonical URL</label>
                                            <input type="text" name="canonical_url" class="form-control" value="<?= htmlspecialchars($post['canonical_url'] ?? '') ?>" placeholder="Leave empty to use default">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Robots Tag</label>
                                            <select name="robots" class="form-select">
                                                <option value="index, follow" <?= ($post['robots'] ?? '') == 'index, follow' ? 'selected' : '' ?>>index, follow</option>
                                                <option value="noindex, follow" <?= ($post['robots'] ?? '') == 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
                                                <option value="index, nofollow" <?= ($post['robots'] ?? '') == 'index, nofollow' ? 'selected' : '' ?>>index, nofollow</option>
                                                <option value="noindex, nofollow" <?= ($post['robots'] ?? '') == 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Author</label>
                                            <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($post['author'] ?? '') ?>" placeholder="Leave empty to use global setting">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Publisher</label>
                                            <input type="text" name="publisher" class="form-control" value="<?= htmlspecialchars($post['publisher'] ?? '') ?>" placeholder="Leave empty to use global setting">
                                        </div>
                                    </div>

                                    <hr>
                                    <h6 class="text-primary font-weight-bold">❓ Custom FAQs</h6>
                                    <div id="faq-container">
                                        <?php 
                                            $current_faqs = json_decode($post['custom_faqs'] ?? '[]', true);
                                            if (is_array($current_faqs)) {
                                                foreach ($current_faqs as $faq) {
                                                    echo '<div class="card p-2 mb-2 bg-light border">
                                                        <div class="row">
                                                            <div class="col-md-5">
                                                                <input type="text" name="faq_question[]" class="form-control form-control-sm" value="'.htmlspecialchars($faq['question']).'" placeholder="Question">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <textarea name="faq_answer[]" class="form-control form-control-sm" rows="1" placeholder="Answer">'.htmlspecialchars($faq['answer']).'</textarea>
                                                            </div>
                                                            <div class="col-md-1">
                                                                <button type="button" class="btn btn-sm btn-danger" onclick="this.parentElement.parentElement.parentElement.remove()">×</button>
                                                            </div>
                                                        </div>
                                                    </div>';
                                                }
                                            }
                                        ?>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addFaq()">+ Add FAQ</button>

                                    <script>
                                    // Initialize CKEditor
                                    CKEDITOR.replace('short_intro');
                                    CKEDITOR.replace('vacancy_info');
                                    CKEDITOR.replace('eligibility');
                                    CKEDITOR.replace('important_dates'); // Note: 'other_dates' in add_post, 'important_dates' here is the full HTML, which is tricky.
                                    // Actually, in edit.php, 'important_dates' is a textarea with full HTML content. User edits raw HTML or we enable RTE.
                                    // The user asked for RTE. 'important_dates' in edit.php is the full block.
                                    </script>

                                    <script>
                                    function addFaq() {
                                        const div = document.createElement('div');
                                        div.className = 'card p-2 mb-2 bg-light border';
                                        div.innerHTML = `
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <input type="text" name="faq_question[]" class="form-control form-control-sm" placeholder="Question">
                                                </div>
                                                <div class="col-md-6">
                                                    <textarea name="faq_answer[]" class="form-control form-control-sm" rows="1" placeholder="Answer"></textarea>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="this.parentElement.parentElement.parentElement.remove()">×</button>
                                                </div>
                                            </div>
                                        `;
                                        document.getElementById('faq-container').appendChild(div);
                                    }
                                    </script>

                                    <div class="d-flex gap-2 mt-4">
                                        <button type="submit" name="action" value="publish" class="btn btn-primary flex-grow-1">✅ Approve & Publish</button>
                                        <button type="submit" name="action" value="reject" class="btn btn-danger" onclick="return confirm('Reject this draft?')">❌ Reject</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Source Preview -->
                    <div class="col-lg-5">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary">Source Preview</h6>
                                <a href="<?= htmlspecialchars($post['official_link']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Open ↗</a>
                            </div>
                            <div class="card-body p-0">
                                <iframe src="<?= htmlspecialchars($post['official_link']) ?>" title="Source Preview" style="width:100%; height: 600px; border:none;"></iframe>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
