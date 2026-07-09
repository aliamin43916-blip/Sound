<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    flash_set('error', 'Invalid song.');
    redirect('music.php');
}

$sql = "SELECT s.*, a.name AS artist_name, c.name AS category_name, al.title AS album_title
    FROM songs s
    INNER JOIN artists a ON s.artist_id = a.id
    LEFT JOIN categories c ON s.category_id = c.id
    LEFT JOIN albums al ON s.album_id = al.id
    WHERE s.id=$id LIMIT 1";
$result = db_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    flash_set('error', 'Song not found.');
    redirect('music.php');
}

$song = mysqli_fetch_assoc($result);
$page_title = $song['title'];
$base_path = '';
$rating_info = avg_rating($conn, 'song', $id);

$sql_reviews = "SELECT r.*, u.full_name, u.userid FROM reviews r
    INNER JOIN users u ON r.user_id = u.id
    WHERE r.item_type='song' AND r.item_id=$id
    ORDER BY r.created_at DESC";
$reviews = db_query($conn, $sql_reviews);

$user_review = null;
if (is_logged_in()) {
    $uid = (int) $_SESSION['user_id'];
    $ur = db_query($conn, "SELECT * FROM reviews WHERE user_id=$uid AND item_type='song' AND item_id=$id LIMIT 1");
    if ($ur && mysqli_num_rows($ur) > 0) {
        $user_review = mysqli_fetch_assoc($ur);
    }
}

require_once 'includes/header.php';
$cover = $song['cover_image'] ? $song['cover_image'] : 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=400';
?>

<div class="detail-panel">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="sc-img-wrapper">
                <?php echo render_new_badge($song['is_new'], $song['created_at']); ?>
                <img src="<?php echo htmlspecialchars($cover); ?>" class="w-100 rounded" alt="">
            </div>
        </div>
        <div class="col-md-8">
            <h2><?php echo htmlspecialchars($song['title']); ?></h2>
            <p class="text-secondary"><?php echo htmlspecialchars($song['artist_name']); ?>
                <?php if ($song['album_title']): ?> • <?php echo htmlspecialchars($song['album_title']); ?><?php endif; ?>
                <?php if ($song['category_name']): ?> • <?php echo htmlspecialchars($song['category_name']); ?><?php endif; ?>
            </p>
            <p class="stars mb-2">
                <?php
                $avg = round((float) $rating_info['avg_rating'], 1);
                echo $avg > 0 ? $avg . ' / 5 (' . (int) $rating_info['total'] . ' reviews)' : 'No ratings yet';
                ?>
            </p>
            <?php if (file_exists($song['file_path'])): ?>
                <audio controls class="w-100 mt-3">
                    <source src="<?php echo htmlspecialchars($song['file_path']); ?>" type="audio/mpeg">
                </audio>
            <?php else: ?>
                <p class="small text-warning">Audio file path: <?php echo htmlspecialchars($song['file_path']); ?> (upload via admin)</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="detail-panel">
    <h5>Reviews & Ratings</h5>
    <?php if (is_logged_in()): ?>
        <form method="POST" action="review_action.php" class="mb-4">
            <input type="hidden" name="item_type" value="song">
            <input type="hidden" name="item_id" value="<?php echo $id; ?>">
            <div class="row g-2">
                <div class="col-md-2">
                    <label class="small text-secondary">Rating (1-5) *</label>
                    <select name="rating" class="form-control search-box w-100" required>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($user_review && (int)$user_review['rating'] === $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="small text-secondary">Comment *</label>
                    <textarea name="comment" class="form-control search-box w-100" rows="2" required><?php echo $user_review ? htmlspecialchars($user_review['comment']) : ''; ?></textarea>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger w-100"><?php echo $user_review ? 'Update' : 'Submit'; ?></button>
                </div>
            </div>
        </form>
    <?php else: ?>
        <p class="text-secondary"><a href="login.php" class="text-danger">Login</a> to add or edit your review.</p>
    <?php endif; ?>

    <?php
    if ($reviews && mysqli_num_rows($reviews) > 0) {
        while ($rev = mysqli_fetch_assoc($reviews)) {
            echo '<div class="review-item">';
            echo '<strong>' . htmlspecialchars($rev['full_name']) . '</strong> <span class="text-secondary small">(' . htmlspecialchars($rev['userid']) . ')</span>';
            echo '<span class="stars ms-2">' . str_repeat('★', (int) $rev['rating']) . '</span>';
            echo '<p class="mb-0 mt-1">' . nl2br(htmlspecialchars($rev['comment'])) . '</p>';
            echo '</div>';
        }
    } else {
        echo '<p class="text-secondary">No reviews yet.</p>';
    }
    ?>
</div>

<?php require_once 'includes/footer.php'; ?>
