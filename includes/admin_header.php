<?php
require_admin();
if (!isset($page_title)) {
    $page_title = 'Admin';
}
$base = '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> | SOUND Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo $base; ?>css/admin.css">
</head>
<body class="sound-app admin-app">

<nav class="top-nav fixed-top d-flex align-items-center justify-content-between px-4">
    <a href="dashboard.php" class="text-white text-decoration-none fw-bold fs-4">
        <i class="bi bi-vinyl-fill text-danger"></i> SOUND Admin
    </a>
    <div class="d-flex align-items-center gap-3">
        <a href="<?php echo $base; ?>index.php" class="btn btn-sm btn-outline-light">View Site</a>
        <a href="<?php echo $base; ?>logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
    </div>
</nav>

<aside class="sidebar d-none d-lg-block">
    <div class="sidebar-label label-admin">ADMIN</div>
    <a href="dashboard.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? ' active' : ''; ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="songs.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'songs.php' ? ' active' : ''; ?>">
        <i class="bi bi-music-note-beamed"></i> Songs
    </a>
    <a href="videos.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'videos.php' ? ' active' : ''; ?>">
        <i class="bi bi-play-btn"></i> Videos
    </a>
    <a href="categories.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'categories.php' ? ' active' : ''; ?>">
        <i class="bi bi-tags"></i> Categories
    </a>
    <a href="artists.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'artists.php' ? ' active' : ''; ?>">
        <i class="bi bi-person-badge"></i> Artists
    </a>
    <a href="albums.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'albums.php' ? ' active' : ''; ?>">
        <i class="bi bi-disc"></i> Albums
    </a>
    <a href="playlists.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'playlists.php' ? ' active' : ''; ?>">
        <i class="bi bi-music-note-list"></i> Playlists
    </a>
    <a href="users.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'users.php' ? ' active' : ''; ?>">
        <i class="bi bi-people"></i> Users
    </a>
    <a href="reviews.php" class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'reviews.php' ? ' active' : ''; ?>">
        <i class="bi bi-chat-square-text"></i> Reviews
    </a>
</aside>

<main class="main-wrapper admin-main">

<?php
$flash_error = flash_get('error');
$flash_success = flash_get('success');
if ($flash_error !== ''): ?>
    <div class="alert alert-danger m-4"><?php echo htmlspecialchars($flash_error); ?></div>
<?php endif;
if ($flash_success !== ''): ?>
    <div class="alert alert-success m-4"><?php echo htmlspecialchars($flash_success); ?></div>
<?php endif; ?>
