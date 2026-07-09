<?php
require_once 'config.php';

$page_title = 'Home';
$base_path = '';

$sql_songs = "SELECT s.*, a.name AS artist_name FROM songs s 
    INNER JOIN artists a ON s.artist_id = a.id 
    ORDER BY s.created_at DESC LIMIT 5";
$result_songs = db_query($conn, $sql_songs);

$sql_videos = "SELECT v.*, a.name AS artist_name FROM videos v 
    INNER JOIN artists a ON v.artist_id = a.id 
    ORDER BY v.created_at DESC LIMIT 5";
$result_videos = db_query($conn, $sql_videos);

require_once 'includes/header.php';
?>

<section class="hero-banner">
    <div>
        <h1 class="display-5 fw-black mb-3">Feel Every <span class="text-danger">Beat.</span></h1>
        <p class="text-white-50 fs-5 mb-4" style="max-width: 520px;">
            Welcome to SOUND — stream music and videos, search your favourites, and share reviews with the community.
        </p>
        <a href="music.php" class="btn btn-danger rounded-pill px-4 fw-bold">Browse Music</a>
        <a href="videos.php" class="btn btn-outline-light rounded-pill px-4 fw-bold ms-2">Watch Videos</a>
    </div>
</section>

<div class="about-box">
    <h4 class="mb-2">About SOUND</h4>
    <p class="text-secondary mb-0">
        SOUND is a local music and video platform built for discovery. Registered members receive a unique USERID,
        can rate and review tracks, and admins manage the full catalogue including categories (Year, Artist, Album, Genre).
    </p>
</div>

<div class="container-fluid px-4 pb-5">

    <section class="mb-5">
        <div class="section-header">
            <h4><i class="bi bi-music-note-beamed text-danger me-2"></i> Latest Music</h4>
            <a href="music.php" class="btn-view-all">View All</a>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
            <?php
            if ($result_songs && mysqli_num_rows($result_songs) > 0) {
                while ($song = mysqli_fetch_assoc($result_songs)) {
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
                echo '<p class="text-secondary">No songs yet. Admin can add music from the dashboard.</p>';
            }
            ?>
        </div>
    </section>

    <section class="mb-5">
        <div class="section-header">
            <h4><i class="bi bi-play-btn text-danger me-2"></i> Latest Videos</h4>
            <a href="videos.php" class="btn-view-all">View All</a>
        </div>
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4">
            <?php
            if ($result_videos && mysqli_num_rows($result_videos) > 0) {
                while ($video = mysqli_fetch_assoc($result_videos)) {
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
                echo '<p class="text-secondary">No videos yet.</p>';
            }
            ?>
        </div>
    </section>

</div>

<?php require_once 'includes/footer.php'; ?>
