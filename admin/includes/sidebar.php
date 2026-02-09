<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3 sidebar-sticky">

        <!-- Brand -->
        <div class="text-center mb-4">
            <h4 class="text-white fw-bold">🚀 Admin Panel</h4>
        </div>

        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="index.php">
                    <i class="fas fa-home"></i>
                    <span class="ms-2">Dashboard</span>
                </a>
            </li>

            <!-- Add Post -->
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'add_post.php' ? 'active' : '' ?>" href="admin/add_post.php">
                    <i class="fas fa-plus-circle"></i>
                    <span class="ms-2">Add Post</span>
                </a>
            </li>

            <!-- Section Title -->
            <li class="nav-item mt-4">
                <small class="text-uppercase text-secondary px-3">Manage Content</small>
            </li>

            <!-- All Posts -->
            <li class="nav-item">
                <a class="nav-link <?= (!isset($_GET['cat']) && basename($_SERVER['PHP_SELF']) == 'posts.php') ? 'active' : '' ?>" href="/admin/posts.php">
                    <i class="fas fa-folder"></i>
                    <span class="ms-2">All Posts</span>
                </a>
            </li>

            <!-- Categories -->
            <?php
            $cats = [
                "Latest Job" => "fire",
                "Result" => "trophy",
                "Admit Card" => "id-card",
                "Answer Key" => "key",
                "Syllabus" => "book",
                "Admission" => "graduation-cap",
                "MNC Job" => "building"
            ];
            foreach ($cats as $cat => $icon):
            ?>
            <li class="nav-item">
                <a class="nav-link <?= (isset($_GET['cat']) && $_GET['cat'] == $cat) ? 'active' : '' ?>" href="posts.php?cat=<?= urlencode($cat) ?>">
                    <i class="fas fa-<?= $icon ?>"></i>
                    <span class="ms-2"><?= $cat ?></span>
                </a>
            </li>
            <?php endforeach; ?>

            <!-- Settings -->
            <li class="nav-item mt-4">
                <small class="text-uppercase text-secondary px-3">Configuration</small>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>" href="settings.php">
                    <i class="fas fa-cog"></i>
                    <span class="ms-2">Settings & SEO</span>
                </a>
            </li>

        </ul>
    </div>
</nav>


<style>
    /* admin/admin_style.css */
body {
    font-size: .875rem;
    background-color: #f8f9fa;
}

/* Sidebar */
.sidebar {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 100;
    padding: 48px 0 0;
    box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    background: linear-gradient(180deg, #212529 0%, #343a40 100%);
}

.sidebar-sticky {
    position: relative;
    top: 0;
    height: calc(100vh - 48px);
    padding-top: .5rem;
    overflow-x: hidden;
    overflow-y: auto;
}

.sidebar .nav-link {
    font-weight: 500;
    color: rgba(255, 255, 255, .75);
    padding: 12px 20px;
    border-radius: 5px;
    margin: 2px 10px;
    transition: all 0.2s;
}

.sidebar .nav-link:hover {
    color: #fff;
    background-color: rgba(255, 255, 255, 0.1);
}

.sidebar .nav-link.active {
    color: #fff;
    background-color: #0d6efd;
    /* Bootstrap Primary */
    box-shadow: 0 4px 6px rgba(13, 110, 253, 0.3);
}

.sidebar .nav-link .feather {
    margin-right: 10px;
    width: 20px;
    text-align: center;
}

.sidebar-heading {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(255, 255, 255, 0.4);
    margin-top: 20px;
}

/* Navbar */
.navbar-custom {
    box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
    background-color: #fff;
    z-index: 101;
    /* Above sidebar */
}

/* Main Content */
main {
    padding-top: 20px;
}

/* Cards & Stats */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    transition: transform 0.2s;
}

.stat-card {
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-3px);
}

/* Utilities */
.bg-gradient-primary {
    background: linear-gradient(45deg, #4e73df, #224abe);
    color: white;
}

.sidebar {
    min-height: 100vh;
}

.sidebar .nav-link {
    color: #adb5bd;
    padding: 10px 16px;
    border-radius: 6px;
    margin: 2px 10px;
    transition: all 0.2s ease;
}

.sidebar .nav-link:hover {
    background: #1f2933;
    color: #fff;
}

.sidebar .nav-link.active {
    background: #0d6efd;
    color: #fff;
    font-weight: 600;
}

.sidebar i {
    width: 18px;
}

</style>