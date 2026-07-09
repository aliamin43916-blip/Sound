<?php
require_once '../config.php';
$page_title = 'Dashboard';
require_once '../includes/admin_header.php';

$counts = array('users' => 0, 'songs' => 0, 'videos' => 0, 'reviews' => 0);

$r = db_query($conn, 'SELECT COUNT(*) AS c FROM users');
if ($r) { $row = mysqli_fetch_assoc($r); $counts['users'] = (int) $row['c']; }
$r = db_query($conn, 'SELECT COUNT(*) AS c FROM songs');
if ($r) { $row = mysqli_fetch_assoc($r); $counts['songs'] = (int) $row['c']; }
$r = db_query($conn, 'SELECT COUNT(*) AS c FROM videos');
if ($r) { $row = mysqli_fetch_assoc($r); $counts['videos'] = (int) $row['c']; }
$r = db_query($conn, 'SELECT COUNT(*) AS c FROM reviews');
if ($r) { $row = mysqli_fetch_assoc($r); $counts['reviews'] = (int) $row['c']; }
?>

<h2 class="mb-4">Admin Dashboard</h2>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-box"><h3><?php echo $counts['users']; ?></h3><p>Users</p></div></div>
    <div class="col-6 col-md-3"><div class="stat-box"><h3><?php echo $counts['songs']; ?></h3><p>Songs</p></div></div>
    <div class="col-6 col-md-3"><div class="stat-box"><h3><?php echo $counts['videos']; ?></h3><p>Videos</p></div></div>
    <div class="col-6 col-md-3"><div class="stat-box"><h3><?php echo $counts['reviews']; ?></h3><p>Reviews</p></div></div>
</div>

<div class="admin-card">
    <p class="text-secondary mb-0">Use the sidebar to add or delete music, videos, categories, artists, albums, playlists, and manage users.</p>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
