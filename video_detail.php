<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    flash_set('error', 'Invalid video.');
    redirect('videos.php');
}

db_query($conn, "UPDATE videos SET views = views + 1 WHERE id=$id");

$sql = "SELECT v.*, a.name AS artist_name, c.name AS category_name
    FROM videos v
    INNER JOIN artists a ON v.artist_id = a.id
    LEFT JOIN categories c ON v.category_id = c.id
    WHERE v.id=$id LIMIT 1";
$result = db_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    flash_set('error', 'Video not found.');
    redirect('videos.php');
}

$video = mysqli_fetch_assoc($result);
$page_title = $video['title'];
$base_path = '';
$rating_info = avg_rating($conn, 'video', $id);

$sql_reviews = "SELECT r.*, u.full_name, u.userid FROM reviews r
    INNER JOIN users u ON r.user_id = u.id
    WHERE r.item_type='video' AND r.item_id=$id
    ORDER BY r.created_at DESC";
$reviews = db_query($conn, $sql_reviews);

$user_review = null;
if (is_logged_in()) {
    $uid = (int) $_SESSION['user_id'];
    $ur = db_query($conn, "SELECT * FROM reviews WHERE user_id=$uid AND item_type='video' AND item_id=$id LIMIT 1");
    if ($ur && mysqli_num_rows($ur) > 0) {
        $user_review = mysqli_fetch_assoc($ur);
    }
}

require_once 'includes/header.php';
$thumb = $video['thumbnail'] ? $video['thumbnail'] : 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600';
?>

<div class="detail-panel">
    <div class="row g-4">
        <div class="col-lg-8">
            <?php if (file_exists($video['file_path'])): ?>
                <video controls class="w-100 rounded" poster="<?php echo htmlspecialchars($thumb); ?>">
                    <source src="<?php echo htmlspecialchars($video['file_path']); ?>" type="video/mp4">
                </video>
            <?php else: ?>
                <img src="<?php echo htmlspecialchars($thumb); ?>" class="w-100 rounded" alt="">
                <p class="small text-warning mt-2">Video file: <?php echo htmlspecialchars($video['file_path']); ?> (upload via admin)</p>
            <?php endif; ?>
        </div>
        <div class="col-lg-4">
            <?php echo render_new_badge($video['is_new'], $video['created_at']); ?>
            <h2 class="mt-2"><?php echo htmlspecialchars($video['title']); ?></h2>
            <p class="text-secondary"><?php echo htmlspecialchars($video['artist_name']); ?></p>
            <p class="text-secondary"><?php echo format_views($video['views']); ?></p>
            <p class="stars">
                <?php
                $avg = round((float) $rating_info['avg_rating'], 1);
                echo $avg > 0 ? $avg . ' / 5 (' . (int) $rating_info['total'] . ' reviews)' : 'No ratings yet';
                ?>
            </p>
        </div>
    </div>
</div>

<div class="detail-panel">
    <h5>Reviews & Ratings</h5>
    <?php if (is_logged_in()): ?>
        <form method="POST" action="review_action.php" class="mb-4">
            <input type="hidden" name="item_type" value="video">
            <input type="hidden" name="item_id" value="<?php echo $id; ?>">
            <div class="row g-2">
                <div class="col-md-2">
                    <select name="rating" class="form-control search-box w-100" required>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($user_review && (int)$user_review['rating'] === $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <textarea name="comment" class="form-control search-box w-100" rows="2" required><?php echo $user_review ? htmlspecialchars($user_review['comment']) : ''; ?></textarea>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger w-100"><?php echo $user_review ? 'Update' : 'Submit'; ?></button>
                </div>
            </div>
        </form>
    <?php else: ?>
        <p class="text-secondary"><a href="login.php" class="text-danger">Login</a> to review.</p>
    <?php endif; ?>

    <?php
    if ($reviews && mysqli_num_rows($reviews) > 0) {
        while ($rev = mysqli_fetch_assoc($reviews)) {
            echo '<div class="review-item">';
            echo '<strong>' . htmlspecialchars($rev['full_name']) . '</strong> (' . htmlspecialchars($rev['userid']) . ')';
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
