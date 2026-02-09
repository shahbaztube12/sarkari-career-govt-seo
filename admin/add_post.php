<?php
// admin/add_post.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

try {
    $sources = $pdo->query("SELECT * FROM sources")->fetchAll(PDO::FETCH_ASSOC);
    $states = $pdo->query("SELECT * FROM states ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Database Error fetching metadata: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
    $last_date = !empty($_POST['last_date']) ? $_POST['last_date'] : null;
    $exam_date = !empty($_POST['exam_date']) ? $_POST['exam_date'] : null;
    
    // Construct Important Dates HTML (Keep this for display compatibility)
    $dates_html = "";
    if ($start_date) $dates_html .= "<li>Application Begin: <strong>" . date('d/m/Y', strtotime($start_date)) . "</strong></li>";
    if ($last_date) $dates_html .= "<li>Last Date: <strong>" . date('d/m/Y', strtotime($last_date)) . "</strong></li>";
    if ($exam_date) $dates_html .= "<li>Exam Date: <strong>" . date('d/m/Y', strtotime($exam_date)) . "</strong></li>";
    $dates_html .= $_POST['other_dates']; // Append custom text
    
    // Fee Logic
    $fee_gen_obc = $_POST['fee_gen_obc'] ?? '';
    $fee_sc_st = $_POST['fee_sc_st'] ?? '';

    // Prepare JSON fields
    $state_ids = isset($_POST['state_ids']) ? json_encode($_POST['state_ids']) : '[]';
    
    // Process FAQs
    $faqs = [];
    if (isset($_POST['faq_question']) && is_array($_POST['faq_question'])) {
        foreach ($_POST['faq_question'] as $index => $q) {
            if (!empty($q) && !empty($_POST['faq_answer'][$index])) {
                $faqs[] = ['question' => $q, 'answer' => $_POST['faq_answer'][$index]];
            }
        }
    }
    $custom_faqs = json_encode($faqs);
    
    // Safe Insert (wrapped in try-catch in whole)
    try {
        $stmt = $pdo->prepare("INSERT INTO posts (source_id, title, url_hash, short_intro, important_dates, vacancy_info, eligibility, official_link, category, status, start_date, last_date, exam_date, meta_title, meta_description, tags, custom_faqs, state_ids, fee_gen_obc, fee_sc_st, canonical_url, robots, author, publisher, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'published', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");

        $stmt->execute([
            $_POST['source_id'],
            $title,
            hash('sha256', $title . uniqid('', true)),
            $_POST['short_intro'],
            $dates_html,
            $_POST['vacancy_info'],
            $_POST['eligibility'],
            $_POST['official_link'],
            $category,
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
            $_POST['publisher'] ?? null
        ]);
        header("Location: posts.php?cat=$category&msg=created");
        exit;
    } catch (Exception $e) {
        $error = "Error adding post: " . $e->getMessage();
    }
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
                    <h1 class="h2">Create New Post</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="posts.php" class="btn btn-sm btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Post Details</h6>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Category</label>
                                            <select name="category" class="form-select" required>
                                                <option value="Latest Job">🔥 Latest Job</option>
                                                <option value="Result">🏆 Result</option>
                                                <option value="Admit Card">🎫 Admit Card</option>
                                                <option value="Answer Key">🔑 Answer Key</option>
                                                <option value="Syllabus">📚 Syllabus</option>
                                                <option value="Admission">🎓 Admission</option>
                                                <option value="MNC Job">🏢 MNC Job</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Source Organization</label>
                                            <select name="source_id" class="form-select">
                                                <?php foreach($sources as $s): ?>
                                                    <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                                                <?php endforeach; ?>
                                                <option value="1">Generic / Other</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Post Title</label>
                                        <input type="text" name="title" class="form-control" placeholder="e.g. UPSC IAS 2026 Online Form" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Official Link (Direct URL)</label>
                                        <input type="text" name="official_link" class="form-control" placeholder="https://..." required>
                                    </div>

                                    <div class="card bg-light border-0 mb-3">
                                        <div class="card-body">
                                            <h6 class="text-danger mb-3">📅 Important Dates (Auto-Formatter)</h6>
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">Start Date</label>
                                                    <input type="date" name="start_date" class="form-control">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Last Date</label>
                                                    <input type="date" name="last_date" class="form-control">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Exam Date</label>
                                                    <input type="date" name="exam_date" class="form-control">
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <label class="form-label">Other Date Details (HTML)</label>
                                                <textarea name="other_dates" class="form-control" style="height: 50px;" placeholder="Ex: <li>Admit Card: Before Exam</li>"></textarea>
                                            </div>

                                            <div class="mt-3">
                                                 <h6 class="text-secondary">💸 Application Fee</h6>
                                                 <div class="row g-3">
                                                     <div class="col-md-6">
                                                         <label class="form-label">Gen / OBC / EWS Fee</label>
                                                         <input type="text" name="fee_gen_obc" class="form-control" placeholder="e.g. 500/-">
                                                     </div>
                                                     <div class="col-md-6">
                                                         <label class="form-label">SC / ST / PH Fee</label>
                                                         <input type="text" name="fee_sc_st" class="form-control" placeholder="e.g. 0/-">
                                                     </div>
                                                 </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Short Introduction</label>
                                        <textarea name="short_intro" class="form-control" style="height: 60px;"></textarea>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Vacancy Info (HTML Allowed)</label>
                                            <textarea name="vacancy_info" class="form-control" placeholder="<li>Total Posts: 500</li>"></textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Eligibility (HTML Allowed)</label>
                                            <textarea name="eligibility" class="form-control" placeholder="<li>Bachelor Degree...</li>"></textarea>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6 class="text-primary font-weight-bold">📍 Location & SEO</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Select States (Hold Ctrl/Cmd to select multiple)</label>
                                        <select name="state_ids[]" class="form-select" multiple size="5">
                                            <option value="0">All India / Central</option>
                                            <?php foreach($states as $st): ?>
                                                <option value="<?= $st['id'] ?>"><?= $st['name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Title (SEO)</label>
                                        <input type="text" name="meta_title" class="form-control" placeholder="Custom Title for Search Engines">
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Meta Description</label>
                                            <textarea name="meta_description" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tags (Comma Separated)</label>
                                            <textarea name="tags" class="form-control" rows="3" placeholder="ssc, upsc, bank job"></textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Canonical URL</label>
                                            <input type="text" name="canonical_url" class="form-control" placeholder="Leave empty to use default">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Robots Tag</label>
                                            <select name="robots" class="form-select">
                                                <option value="index, follow">index, follow</option>
                                                <option value="noindex, follow">noindex, follow</option>
                                                <option value="index, nofollow">index, nofollow</option>
                                                <option value="noindex, nofollow">noindex, nofollow</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Author</label>
                                            <input type="text" name="author" class="form-control" placeholder="Leave empty to use global setting">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Publisher</label>
                                            <input type="text" name="publisher" class="form-control" placeholder="Leave empty to use global setting">
                                        </div>
                                    </div>

                                    <hr>
                                    <h6 class="text-primary font-weight-bold">❓ Custom FAQs</h6>
                                    <div id="faq-container">
                                        <!-- FAQs will be added here -->
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addFaq()">+ Add FAQ</button>

                                    <script>
                                    // Initialize CKEditor
                                    CKEDITOR.replace('short_intro');
                                    CKEDITOR.replace('vacancy_info');
                                    CKEDITOR.replace('eligibility');
                                    CKEDITOR.replace('other_dates');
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

                                    <button type="submit" class="btn btn-primary w-100 py-2">Publish Post</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
