<?php
require_once '../config.php';
$page_title = 'Manage Artists';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    db_query($conn, "DELETE FROM artists WHERE id=$id");
    flash_set('success', 'Artist deleted.');
    redirect('artists.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $bio = isset($_POST['bio']) ? trim($_POST['bio']) : '';
    $category_id = isset($_POST['category_id']) ? (int) $_POST['category_id'] : 0;

    if ($name === '') {
        flash_set('error', 'Artist name is required.');
    } else {
        $image = '';
        $img = upload_file($_FILES['image'], '../uploads/images', array('jpg', 'jpeg', 'png', 'webp'));
        if ($img && $img !== '') {
            $image = $img;
        }
        $safe_name = db_escape($conn, $name);
        $safe_bio = db_escape($conn, $bio);
        $cat_sql = $category_id > 0 ? $category_id : 'NULL';
        if ($image !== '') {
            $safe_img = db_escape($conn, $image);
            $sql = "INSERT INTO artists (name, bio, image, category_id) VALUES ('$safe_name', '$safe_bio', '$safe_img', $cat_sql)";
        } else {
            $sql = "INSERT INTO artists (name, bio, category_id) VALUES ('$safe_name', '$safe_bio', $cat_sql)";
        }
        if (db_query($conn, $sql)) {
            flash_set('success', 'Artist added.');
        } else {
            flash_set('error', mysqli_error($conn));
        }
    }
    redirect('artists.php');
}

$categories = db_query($conn, 'SELECT id, name FROM categories ORDER BY name');
$list = db_query($conn, 'SELECT * FROM artists ORDER BY name');
require_once '../includes/admin_header.php';
?>

<h2 class="mb-4">Manage Artists</h2>

<div class="admin-card">
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" class="form-control-dark" placeholder="Artist name *" required>
        <textarea name="bio" class="form-control-dark" rows="2" placeholder="Bio"></textarea>
        <select name="category_id" class="form-control-dark">
            <option value="0">No category link</option>
            <?php while ($categories && $c = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo (int) $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <input type="file" name="image" class="form-control-dark" accept=".jpg,.jpeg,.png,.webp">
        <button type="submit" class="btn btn-danger mt-2">Add Artist</button>
    </form>
</div>

<div class="admin-card">
    <table class="table-dark-custom">
        <thead><tr><th>Name</th><th>Bio</th><th></th></tr></thead>
        <tbody>
        <?php while ($list && $a = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?php echo htmlspecialchars($a['name']); ?></td>
                <td><?php echo htmlspecialchars(substr($a['bio'], 0, 80)); ?></td>
                <td><a href="artists.php?delete=<?php echo (int) $a['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
