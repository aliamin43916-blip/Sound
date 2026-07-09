<?php
require_once 'config.php';
$page_title = 'Music';
$base_path = '';

$sql = "SELECT s.*, a.name AS artist_name, c.name AS category_name FROM songs s
    INNER JOIN artists a ON s.artist_id = a.id
    LEFT JOIN categories c ON s.category_id = c.id
    ORDER BY s.created_at DESC";
$result = db_query($conn, $sql);

require_once 'includes/header.php';
?>

<div class="container-fluid px-4 py-4">
    <div class="section-header">
        <h4>All Music</h4>
    </div>
    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while ($song = mysqli_fetch_assoc($result)) {
                $cover = $song['cover_image'] ? $song['cover_image'] : 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=400';
                ?>
                <div class="col">
                    <a href="song_detail.php?id=<?php echo (int) $song['id']; ?>" class="sc-card">
                        <div class="sc-img-wrapper">
                            <?php echo render_new_badge($song['is_new'], $song['created_at']); ?>
                            <img src="<?php echo htmlspecialchars($cover); ?>" alt="">
                            <div class="sc-play-btn"><i class="bi bi-play-fill"></i></div>
                        </div>
                        <div class="sc-title"><?php echo htmlspecialchars($song['title']); ?></div>
                        <div class="sc-subtitle"><?php echo htmlspecialchars($song['artist_name']); ?></div>
                    </a>
                </div>
                <?php
            }
        } else {
            echo '<p class="text-secondary">No songs available.</p>';
        }
        ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
