<?php
// admin/posts.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

// Filter Logic
$cat = isset($_GET['cat']) ? $_GET['cat'] : null;

$sql = "SELECT p.*, s.name as source_name FROM posts p LEFT JOIN sources s ON p.source_id = s.id WHERE 1=1";
$params = [];

if ($cat) {
    $sql .= " AND category = ?";
    $params[] = $cat;
}

$sql .= " ORDER BY updated_at DESC LIMIT 50";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

$pageTitle = $cat ? "$cat Management" : "All Posts";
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
                    <h1 class="h2"><?= htmlspecialchars($pageTitle) ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="add_post.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-plus"></i> Add New
                        </a>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body py-2">
                        <span class="fw-bold">Filtering:</span> 
                        <span class="badge bg-secondary"><?= $cat ? htmlspecialchars($cat) : 'All Categories' ?></span>
                        <?php if($cat): ?><a href="posts.php" class="ms-2 text-decoration-none small">Clear Filter</a><?php endif; ?>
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
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td>
                                        <a href="../post.php?id=<?= $post['id'] ?>" target="_blank" class="fw-bold text-dark text-decoration-none">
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
                                        <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary py-0">Edit</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($posts)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        No posts found. <a href="add_post.php">Create One?</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </main>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>