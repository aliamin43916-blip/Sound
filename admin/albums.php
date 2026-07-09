<?php
require_once '../config.php';
$page_title = 'Manage Albums';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    db_query($conn, "DELETE FROM albums WHERE id=$id");
    flash_set('success', 'Album deleted.');
    redirect('albums.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $artist_id = isset($_POST['artist_id']) ? (int) $_POST['artist_id'] : 0;
    $year_id = isset($_POST['year_category_id']) ? (int) $_POST['year_category_id'] : 0;

    if ($title === '' || $artist_id <= 0) {
        flash_set('error', 'Title and artist required.');
    } else {
        $cover = '';
        $up = upload_file($_FILES['cover_image'], '../uploads/images', array('jpg', 'jpeg', 'png', 'webp'));
        if ($up && $up !== '') {
            $cover = $up;
        }
        $safe_title = db_escape($conn, $title);
        $year_sql = $year_id > 0 ? $year_id : 'NULL';
        if ($cover !== '') {
            $safe_cover = db_escape($conn, $cover);
            $sql = "INSERT INTO albums (title, artist_id, year_category_id, cover_image) VALUES ('$safe_title', $artist_id, $year_sql, '$safe_cover')";
        } else {
            $sql = "INSERT INTO albums (title, artist_id, year_category_id) VALUES ('$safe_title', $artist_id, $year_sql)";
        }
        if (db_query($conn, $sql)) {
            flash_set('success', 'Album added.');
        } else {
            flash_set('error', mysqli_error($conn));
        }
    }
    redirect('albums.php');
}

$artists = db_query($conn, 'SELECT id, name FROM artists ORDER BY name');
$years = db_query($conn, "SELECT id, name FROM categories WHERE type='year' ORDER BY name");
$list = db_query($conn, "SELECT al.*, a.name AS artist_name FROM albums al INNER JOIN artists a ON al.artist_id=a.id ORDER BY al.id DESC");
require_once '../includes/admin_header.php';
?>

<h2 class="mb-4">Manage Albums</h2>

<div class="admin-card">
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" class="form-control-dark" placeholder="Album title *" required>
        <select name="artist_id" class="form-control-dark" required>
            <option value="">Artist *</option>
            <?php while ($artists && $a = mysqli_fetch_assoc($artists)): ?>
                <option value="<?php echo (int) $a['id']; ?>"><?php echo htmlspecialchars($a['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <select name="year_category_id" class="form-control-dark">
            <option value="0">No year category</option>
            <?php while ($years && $y = mysqli_fetch_assoc($years)): ?>
                <option value="<?php echo (int) $y['id']; ?>"><?php echo htmlspecialchars($y['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <input type="file" name="cover_image" class="form-control-dark">
        <button type="submit" class="btn btn-danger mt-2">Add Album</button>
    </form>
</div>

<div class="admin-card">
    <table class="table-dark-custom">
        <thead><tr><th>Title</th><th>Artist</th><th></th></tr></thead>
        <tbody>
        <?php while ($list && $al = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?php echo htmlspecialchars($al['title']); ?></td>
                <td><?php echo htmlspecialchars($al['artist_name']); ?></td>
                <td><a href="albums.php?delete=<?php echo (int) $al['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
