<?php
$base_path = $base_path ?? '';
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$navbar_class = $is_admin ? 'glass-navbar admin' : 'glass-navbar';
$home_link = $is_admin ? ($base_path . 'admin/index.php') : ($base_path . 'dashboard.php');
$brand_text = $is_admin ? 'Amministrazione' : 'Oggetti Smarriti';
?>
<nav class="navbar navbar-expand-lg navbar-dark <?php echo $navbar_class; ?> mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $home_link; ?>"><?php echo $brand_text; ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $home_link; ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_path; ?>profile.php">Profilo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_path; ?>actions/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>