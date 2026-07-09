<?php
require_once 'config.php';
$page_title = 'Search';
$base_path = '';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$songs = false;
$videos = false;

if ($q !== '') {
    $safe = db_escape($conn, $q);
    $like = "'%" . $safe . "%'";

    $sql_songs = "SELECT s.*, a.name AS artist_name FROM songs s
        INNER JOIN artists a ON s.artist_id = a.id
        WHERE s.title LIKE $like OR a.name LIKE $like
        ORDER BY s.title ASC";
    $songs = db_query($conn, $sql_songs);

    $sql_videos = "SELECT v.*, a.name AS artist_name FROM videos v
        INNER JOIN artists a ON v.artist_id = a.id
        WHERE v.title LIKE $like OR a.name LIKE $like
        ORDER BY v.title ASC";
    $videos = db_query($conn, $sql_videos);
}

require_once 'includes/header.php';
?>

<div class="container-fluid px-4 py-4">
    <div class="section-header">
        <h4>Search Results</h4>
    </div>

    <form method="GET" action="search.php" class="mb-4" style="max-width: 500px;">
        <div class="input-group">
            <input type="text" name="q" class="form-control search-box" style="width:100%" placeholder="Search..."
                value="<?php echo htmlspecialchars($q); ?>" required>
            <button class="btn btn-danger" type="submit">Search</button>
        </div>
    </form>

    <?php if ($q === ''): ?>
        <p class="text-secondary">Enter a keyword to search music and videos.</p>
    <?php else: ?>

        <h5 class="mt-4 mb-3">Music</h5>
        <div class="row row-cols-2 row-cols-md-4 g-4 mb-5">
            <?php
            $found_music = false;
            if ($songs && mysqli_num_rows($songs) > 0) {
                $found_music = true;
                while ($song = mysqli_fetch_assoc($songs)) {
                    $cover = $song['cover_image'] ? $song['cover_image'] : 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=400';
                    ?>
                    <div class="col">
                        <a href="song_detail.php?id=<?php echo (int) $song['id']; ?>" class="sc-card">
                            <div class="sc-img-wrapper">
                                <img src="<?php echo htmlspecialchars($cover); ?>" alt="">
                            </div>
                            <div class="sc-title"><?php echo htmlspecialchars($song['title']); ?></div>
                            <div class="sc-subtitle"><?php echo htmlspecialchars($song['artist_name']); ?></div>
                        </a>
                    </div>
                    <?php
                }
            }
            if (!$found_music) {
                echo '<p class="text-secondary">No music found for "' . htmlspecialchars($q) . '".</p>';
            }
            ?>
        </div>

        <h5 class="mb-3">Videos</h5>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php
            $found_video = false;
            if ($videos && mysqli_num_rows($videos) > 0) {
                $found_video = true;
                while ($video = mysqli_fetch_assoc($videos)) {
                    $thumb = $video['thumbnail'] ? $video['thumbnail'] : 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600';
                    ?>
                    <div class="col">
                        <a href="video_detail.php?id=<?php echo (int) $video['id']; ?>" class="sc-card">
                            <div class="sc-img-wrapper video-ratio">
                                <img src="<?php echo htmlspecialchars($thumb); ?>" alt="">
                            </div>
                            <div class="sc-title"><?php echo htmlspecialchars($video['title']); ?></div>
                            <div class="sc-subtitle"><?php echo htmlspecialchars($video['artist_name']); ?></div>
                        </a>
                    </div>
                    <?php
                }
            }
            if (!$found_video) {
                echo '<p class="text-secondary">No videos found.</p>';
            }
            ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
