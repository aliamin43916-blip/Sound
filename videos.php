<?php
require_once 'config.php';
$page_title = 'Videos';
$base_path = '';

$sql = "SELECT v.*, a.name AS artist_name FROM videos v
    INNER JOIN artists a ON v.artist_id = a.id
    ORDER BY v.created_at DESC";
$result = db_query($conn, $sql);

require_once 'includes/header.php';
?>

<div class="container-fluid px-4 py-4">
    <div class="section-header">
        <h4>All Videos</h4>
    </div>
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while ($video = mysqli_fetch_assoc($result)) {
                $thumb = $video['thumbnail'] ? $video['thumbnail'] : 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600';
                ?>
                <div class="col">
                    <a href="video_detail.php?id=<?php echo (int) $video['id']; ?>" class="sc-card">
                        <div class="sc-img-wrapper video-ratio">
                            <?php echo render_new_badge($video['is_new'], $video['created_at']); ?>
                            <img src="<?php echo htmlspecialchars($thumb); ?>" alt="">
                            <div class="sc-play-btn"><i class="bi bi-play-btn-fill"></i></div>
                        </div>
                        <div class="sc-title"><?php echo htmlspecialchars($video['title']); ?></div>
                        <div class="sc-subtitle"><?php echo htmlspecialchars($video['artist_name']); ?> • <?php echo format_views($video['views']); ?></div>
                    </a>
                </div>
                <?php
            }
        } else {
            echo '<p class="text-secondary">No videos available.</p>';
        }
        ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
