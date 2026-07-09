<?php
require_once '../config.php';
$page_title = 'Manage Songs';

if (isset($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    $row_q = db_query($conn, "SELECT file_path, cover_image FROM songs WHERE id=$del_id LIMIT 1");
    if ($row_q && mysqli_num_rows($row_q) > 0) {
        $row = mysqli_fetch_assoc($row_q);
        if ($row['file_path'] && file_exists('../' . $row['file_path'])) {
            unlink('../' . $row['file_path']);
        }
    }
    db_query($conn, "DELETE FROM songs WHERE id=$del_id");
    flash_set('success', 'Song deleted.');
    redirect('songs.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $artist_id = isset($_POST['artist_id']) ? (int) $_POST['artist_id'] : 0;
    $album_id = isset($_POST['album_id']) ? (int) $_POST['album_id'] : 0;
    $category_id = isset($_POST['category_id']) ? (int) $_POST['category_id'] : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;

    if ($title === '' || $artist_id <= 0) {
        flash_set('error', 'Title and artist are required.');
    } else {
        $file_path = 'uploads/audio/placeholder.mp3';
        $upload = upload_file($_FILES['audio_file'], '../uploads/audio', array('mp3', 'wav', 'ogg'));
        if ($upload === false) {
            flash_set('error', 'Invalid audio file.');
            redirect('songs.php');
        }
        if ($upload !== '') {
            $file_path = $upload;
        }

        $cover = '';
        $cover_up = upload_file($_FILES['cover_image'], '../uploads/images', array('jpg', 'jpeg', 'png', 'webp'));
        if ($cover_up && $cover_up !== '') {
            $cover = $cover_up;
        }

        $safe_title = db_escape($conn, $title);
        $album_sql = $album_id > 0 ? $album_id : 'NULL';
        $cat_sql = $category_id > 0 ? $category_id : 'NULL';
        $safe_cover = db_escape($conn, $cover);
        $safe_file = db_escape($conn, $file_path);

        if ($cover !== '') {
            $sql = "INSERT INTO songs (title, artist_id, album_id, category_id, file_path, cover_image, is_new) 
                VALUES ('$safe_title', $artist_id, $album_sql, $cat_sql, '$safe_file', '$safe_cover', $is_new)";
        } else {
            $sql = "INSERT INTO songs (title, artist_id, album_id, category_id, file_path, is_new) 
                VALUES ('$safe_title', $artist_id, $album_sql, $cat_sql, '$safe_file', $is_new)";
        }
        if (db_query($conn, $sql)) {
            flash_set('success', 'Song added.');
        } else {
            flash_set('error', 'Failed to add song: ' . mysqli_error($conn));
        }
    }
    redirect('songs.php');
}

$artists = db_query($conn, 'SELECT id, name FROM artists ORDER BY name');
$albums = db_query($conn, 'SELECT id, title FROM albums ORDER BY title');
$categories = db_query($conn, "SELECT id, name, type FROM categories ORDER BY type, name");
$list = db_query($conn, "SELECT s.*, a.name AS artist_name FROM songs s INNER JOIN artists a ON s.artist_id=a.id ORDER BY s.id DESC");

require_once '../includes/admin_header.php';
?>

<h2 class="mb-4">Manage Songs</h2>

<div class="admin-card">
    <h5>Add Song</h5>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" class="form-control-dark" placeholder="Song title *" required>
        <select name="artist_id" class="form-control-dark" required>
            <option value="">Select artist *</option>
            <?php while ($artists && $a = mysqli_fetch_assoc($artists)): ?>
                <option value="<?php echo (int) $a['id']; ?>"><?php echo htmlspecialchars($a['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <select name="album_id" class="form-control-dark">
            <option value="0">No album</option>
            <?php while ($albums && $al = mysqli_fetch_assoc($albums)): ?>
                <option value="<?php echo (int) $al['id']; ?>"><?php echo htmlspecialchars($al['title']); ?></option>
            <?php endwhile; ?>
        </select>
        <select name="category_id" class="form-control-dark">
            <option value="0">No category</option>
            <?php while ($categories && $c = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo (int) $c['id']; ?>"><?php echo htmlspecialchars($c['name'] . ' (' . $c['type'] . ')'); ?></option>
            <?php endwhile; ?>
        </select>
        <label class="text-secondary small">Audio file (mp3, wav, ogg)</label>
        <input type="file" name="audio_file" class="form-control-dark" accept=".mp3,.wav,.ogg">
        <label class="text-secondary small">Cover image (optional)</label>
        <input type="file" name="cover_image" class="form-control-dark" accept=".jpg,.jpeg,.png,.webp">
        <label class="d-flex align-items-center gap-2 mt-2">
            <input type="checkbox" name="is_new" value="1" checked> Mark as NEW
        </label>
        <button type="submit" class="btn btn-danger mt-2">Add Song</button>
    </form>
</div>

<div class="admin-card">
    <h5>All Songs</h5>
    <table class="table-dark-custom">
        <thead><tr><th>Title</th><th>Artist</th><th>New</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($list && $s = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?php echo htmlspecialchars($s['title']); ?></td>
                <td><?php echo htmlspecialchars($s['artist_name']); ?></td>
                <td><?php echo show_is_new($s['is_new'], $s['created_at']) ? 'Yes' : 'No'; ?></td>
                <td>
                    <a href="songs.php?delete=<?php echo (int) $s['id']; ?>" class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Delete this song?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
