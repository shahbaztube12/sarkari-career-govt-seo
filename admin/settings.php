<?php
// admin/settings.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Prepare statement for updating/inserting
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");

        // List of allowed settings keys
        $allowed_keys = [
            'home_meta_title', 'home_meta_description', 'home_meta_keywords', 
            'home_canonical_url', 'home_robots', 'home_author', 'home_publisher',
            'whatsapp_link'
        ];

        foreach ($allowed_keys as $key) {
            if (isset($_POST[$key])) {
                $stmt->execute([$key, $_POST[$key]]);
            }
        }
        $success = "Settings updated successfully!";
    } catch (Exception $e) {
        $error = "Error updating settings: " . $e->getMessage();
    }
}

// Fetch current settings
$settings = [];
try {
    $rows = $pdo->query("SELECT * FROM settings")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<?php include 'includes/header.php'; ?>
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow navbar-custom">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6" href="#">Sarkari Admin</a>
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="w-100"></div>
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <a class="nav-link px-3 text-dark" href="../index.php" target="_blank">Visit Site</a>
            </div>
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
                    <h1 class="h2">General Settings & SEO</h1>
                </div>

                <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <form method="POST">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">🏠 Home Page SEO Settings</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Home Page Title</label>
                                <input type="text" name="home_meta_title" class="form-control" value="<?= htmlspecialchars($settings['home_meta_title'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Meta Description</label>
                                <textarea name="home_meta_description" class="form-control" rows="3"><?= htmlspecialchars($settings['home_meta_description'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Meta Keywords</label>
                                <textarea name="home_meta_keywords" class="form-control" rows="2"><?= htmlspecialchars($settings['home_meta_keywords'] ?? '') ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Canonical URL</label>
                                    <input type="text" name="home_canonical_url" class="form-control" value="<?= htmlspecialchars($settings['home_canonical_url'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Robots Tag</label>
                                    <select name="home_robots" class="form-select">
                                        <option value="index, follow" <?= ($settings['home_robots'] ?? '') == 'index, follow' ? 'selected' : '' ?>>index, follow</option>
                                        <option value="noindex, follow" <?= ($settings['home_robots'] ?? '') == 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
                                        <option value="index, nofollow" <?= ($settings['home_robots'] ?? '') == 'index, nofollow' ? 'selected' : '' ?>>index, nofollow</option>
                                        <option value="noindex, nofollow" <?= ($settings['home_robots'] ?? '') == 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Author Name</label>
                                    <input type="text" name="home_author" class="form-control" value="<?= htmlspecialchars($settings['home_author'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Publisher Name</label>
                                    <input type="text" name="home_publisher" class="form-control" value="<?= htmlspecialchars($settings['home_publisher'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">📱 Social & Contact</h6>
                        </div>
                        <div class="card-body">
                             <div class="mb-3">
                                <label class="form-label">WhatsApp Channel Link</label>
                                <input type="text" name="whatsapp_link" class="form-control" value="<?= htmlspecialchars($settings['whatsapp_link'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 mb-5">Save Settings</button>
                </form>

            </main>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
