<?php
require_once '../config.php';
$page_title = 'Manage Videos';

if (isset($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    $row_q = db_query($conn, "SELECT file_path FROM videos WHERE id=$del_id LIMIT 1");
    if ($row_q && mysqli_num_rows($row_q) > 0) {
        $row = mysqli_fetch_assoc($row_q);
        if ($row['file_path'] && file_exists('../' . $row['file_path'])) {
            unlink('../' . $row['file_path']);
        }
    }
    db_query($conn, "DELETE FROM videos WHERE id=$del_id");
    flash_set('success', 'Video deleted.');
    redirect('videos.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $artist_id = isset($_POST['artist_id']) ? (int) $_POST['artist_id'] : 0;
    $category_id = isset($_POST['category_id']) ? (int) $_POST['category_id'] : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;

    if ($title === '' || $artist_id <= 0) {
        flash_set('error', 'Title and artist are required.');
    } else {
        $file_path = 'uploads/video/placeholder.mp4';
        $upload = upload_file($_FILES['video_file'], '../uploads/video', array('mp4', 'webm', 'ogg'));
        if ($upload === false) {
            flash_set('error', 'Invalid video file.');
            redirect('videos.php');
        }
        if ($upload !== '') {
            $file_path = $upload;
        }

        $thumb = '';
        $thumb_up = upload_file($_FILES['thumbnail'], '../uploads/images', array('jpg', 'jpeg', 'png', 'webp'));
        if ($thumb_up && $thumb_up !== '') {
            $thumb = $thumb_up;
        }

        $safe_title = db_escape($conn, $title);
        $cat_sql = $category_id > 0 ? $category_id : 'NULL';
        $safe_file = db_escape($conn, $file_path);
        $safe_thumb = db_escape($conn, $thumb);

        if ($thumb !== '') {
            $sql = "INSERT INTO videos (title, artist_id, category_id, file_path, thumbnail, is_new) 
                VALUES ('$safe_title', $artist_id, $cat_sql, '$safe_file', '$safe_thumb', $is_new)";
        } else {
            $sql = "INSERT INTO videos (title, artist_id, category_id, file_path, is_new) 
                VALUES ('$safe_title', $artist_id, $cat_sql, '$safe_file', $is_new)";
        }
        if (db_query($conn, $sql)) {
            flash_set('success', 'Video added.');
        } else {
            flash_set('error', 'Failed: ' . mysqli_error($conn));
        }
    }
    redirect('videos.php');
}

$artists = db_query($conn, 'SELECT id, name FROM artists ORDER BY name');
$categories = db_query($conn, 'SELECT id, name, type FROM categories ORDER BY name');
$list = db_query($conn, "SELECT v.*, a.name AS artist_name FROM videos v INNER JOIN artists a ON v.artist_id=a.id ORDER BY v.id DESC");

require_once '../includes/admin_header.php';
?>

<h2 class="mb-4">Manage Videos</h2>

<div class="admin-card">
    <h5>Add Video</h5>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" class="form-control-dark" placeholder="Video title *" required>
        <select name="artist_id" class="form-control-dark" required>
            <option value="">Select artist *</option>
            <?php while ($artists && $a = mysqli_fetch_assoc($artists)): ?>
                <option value="<?php echo (int) $a['id']; ?>"><?php echo htmlspecialchars($a['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <select name="category_id" class="form-control-dark">
            <option value="0">No category</option>
            <?php while ($categories && $c = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo (int) $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <input type="file" name="video_file" class="form-control-dark" accept=".mp4,.webm,.ogg">
        <input type="file" name="thumbnail" class="form-control-dark" accept=".jpg,.jpeg,.png,.webp">
        <label class="d-flex align-items-center gap-2 mt-2"><input type="checkbox" name="is_new" checked> Mark as NEW</label>
        <button type="submit" class="btn btn-danger mt-2">Add Video</button>
    </form>
</div>

<div class="admin-card">
    <table class="table-dark-custom">
        <thead><tr><th>Title</th><th>Artist</th><th>Views</th><th></th></tr></thead>
        <tbody>
        <?php while ($list && $v = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?php echo htmlspecialchars($v['title']); ?></td>
                <td><?php echo htmlspecialchars($v['artist_name']); ?></td>
                <td><?php echo (int) $v['views']; ?></td>
                <td><a href="videos.php?delete=<?php echo (int) $v['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
