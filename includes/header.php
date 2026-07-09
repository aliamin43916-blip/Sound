<?php
if (!isset($page_title)) {
    $page_title = 'SOUND';
}
$base = isset($base_path) ? $base_path : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> | SOUND</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
</head>
<body class="sound-app">

<nav class="top-nav fixed-top d-flex align-items-center justify-content-between px-4">
    <div class="d-flex align-items-center gap-4">
        <a href="<?php echo $base; ?>index.php" class="text-white text-decoration-none fw-bold fs-4">
            <i class="bi bi-vinyl-fill text-danger"></i> SOUND
        </a>
        <form class="d-none d-lg-block" action="<?php echo $base; ?>search.php" method="GET">
            <input type="text" name="q" class="search-box" placeholder="Search music, videos, artists..."
                value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
        </form>
    </div>
    <div class="d-flex align-items-center gap-3">
        <?php if (is_admin()): ?>
            <a href="<?php echo $base; ?>admin/dashboard.php" class="btn btn-sm btn-outline-light">Admin</a>
        <?php endif; ?>
        <?php if (is_logged_in()): ?>
            <span class="small text-secondary d-none d-md-inline"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="<?php echo $base; ?>logout.php" class="btn btn-sm btn-outline-danger rounded-pill">Logout</a>
        <?php else: ?>
            <a href="<?php echo $base; ?>login.php" class="btn btn-sm text-white fw-bold">Sign in</a>
            <a href="<?php echo $base; ?>register.php" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold">Register</a>
        <?php endif; ?>
    </div>
</nav>

<aside class="sidebar d-none d-lg-block">
    <a href="<?php echo $base; ?>index.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? ' active' : ''; ?>">
        <i class="bi bi-house-door"></i> Home
    </a>
    <a href="<?php echo $base; ?>music.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'music.php' ? ' active' : ''; ?>">
        <i class="bi bi-music-note-beamed"></i> Music
    </a>
    <a href="<?php echo $base; ?>videos.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'videos.php' ? ' active' : ''; ?>">
        <i class="bi bi-play-btn"></i> Videos
    </a>
    <a href="<?php echo $base; ?>search.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'search.php' ? ' active' : ''; ?>">
        <i class="bi bi-search"></i> Search
    </a>
    <?php if (is_logged_in()): ?>
        <div class="sidebar-label">Account</div>
        <span class="nav-link text-secondary small">ID: <?php echo htmlspecialchars($_SESSION['user_userid']); ?></span>
    <?php endif; ?>
</aside>

<main class="main-wrapper">

<?php
$flash_error = flash_get('error');
$flash_success = flash_get('success');
if ($flash_error !== ''): ?>
    <div class="alert alert-danger mx-4 mt-3"><?php echo htmlspecialchars($flash_error); ?></div>
<?php endif;
if ($flash_success !== ''): ?>
    <div class="alert alert-success mx-4 mt-3"><?php echo htmlspecialchars($flash_success); ?></div>
<?php endif; ?>
