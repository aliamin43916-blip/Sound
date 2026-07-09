<?php
require_once '../config.php';
$page_title = 'Manage Categories';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    db_query($conn, "DELETE FROM categories WHERE id=$id");
    flash_set('success', 'Category deleted.');
    redirect('categories.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $type = isset($_POST['type']) ? $_POST['type'] : 'genre';
    $desc = isset($_POST['description']) ? trim($_POST['description']) : '';

    $allowed = array('year', 'artist', 'album', 'genre', 'other');
    if ($name === '' || !in_array($type, $allowed, true)) {
        flash_set('error', 'Name and valid type are required.');
    } else {
        $safe_name = db_escape($conn, $name);
        $safe_type = db_escape($conn, $type);
        $safe_desc = db_escape($conn, $desc);
        $sql = "INSERT INTO categories (name, type, description) VALUES ('$safe_name', '$safe_type', '$safe_desc')";
        if (db_query($conn, $sql)) {
            flash_set('success', 'Category added.');
        } else {
            flash_set('error', mysqli_error($conn));
        }
    }
    redirect('categories.php');
}

$list = db_query($conn, 'SELECT * FROM categories ORDER BY type, name');
require_once '../includes/admin_header.php';
?>

<h2 class="mb-4">Manage Categories</h2>

<div class="admin-card">
    <form method="POST">
        <input type="text" name="name" class="form-control-dark" placeholder="Category name *" required>
        <select name="type" class="form-control-dark" required>
            <option value="year">Year</option>
            <option value="artist">Artist</option>
            <option value="album">Album</option>
            <option value="genre">Genre</option>
            <option value="other">Other</option>
        </select>
        <input type="text" name="description" class="form-control-dark" placeholder="Description">
        <button type="submit" class="btn btn-danger mt-2">Add Category</button>
    </form>
</div>

<div class="admin-card">
    <table class="table-dark-custom">
        <thead><tr><th>Name</th><th>Type</th><th>Description</th><th></th></tr></thead>
        <tbody>
        <?php while ($list && $c = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?php echo htmlspecialchars($c['name']); ?></td>
                <td><?php echo htmlspecialchars($c['type']); ?></td>
                <td><?php echo htmlspecialchars($c['description']); ?></td>
                <td><a href="categories.php?delete=<?php echo (int) $c['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
