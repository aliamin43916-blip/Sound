<?php
require_once '../config.php';
$page_title = 'Manage Playlists';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    db_query($conn, "DELETE FROM playlists WHERE id=$id");
    flash_set('success', 'Playlist deleted.');
    redirect('playlists.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $user_id = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;
    $desc = isset($_POST['description']) ? trim($_POST['description']) : '';
    $song_ids = isset($_POST['song_ids']) ? $_POST['song_ids'] : array();

    if ($name === '' || $user_id <= 0) {
        flash_set('error', 'Name and user required.');
    } else {
        $safe_name = db_escape($conn, $name);
        $safe_desc = db_escape($conn, $desc);
        $sql = "INSERT INTO playlists (name, user_id, description) VALUES ('$safe_name', $user_id, '$safe_desc')";
        if (db_query($conn, $sql)) {
            $pid = mysqli_insert_id($conn);
            if (is_array($song_ids)) {
                $order = 1;
                foreach ($song_ids as $sid) {
                    $sid = (int) $sid;
                    if ($sid > 0) {
                        db_query($conn, "INSERT INTO playlist_songs (playlist_id, song_id, sort_order) VALUES ($pid, $sid, $order)");
                        $order++;
                    }
                }
            }
            flash_set('success', 'Playlist created.');
        } else {
            flash_set('error', mysqli_error($conn));
        }
    }
    redirect('playlists.php');
}

$users = db_query($conn, "SELECT id, userid, full_name FROM users WHERE role='user' ORDER BY full_name");
$songs = db_query($conn, 'SELECT id, title FROM songs ORDER BY title');
$list = db_query($conn, "SELECT p.*, u.full_name FROM playlists p INNER JOIN users u ON p.user_id=u.id ORDER BY p.id DESC");
require_once '../includes/admin_header.php';
?>

<h2 class="mb-4">Manage Playlists</h2>

<div class="admin-card">
    <form method="POST">
        <input type="text" name="name" class="form-control-dark" placeholder="Playlist name *" required>
        <select name="user_id" class="form-control-dark" required>
            <option value="">Owner user *</option>
            <?php while ($users && $u = mysqli_fetch_assoc($users)): ?>
                <option value="<?php echo (int) $u['id']; ?>"><?php echo htmlspecialchars($u['full_name'] . ' (' . $u['userid'] . ')'); ?></option>
            <?php endwhile; ?>
        </select>
        <input type="text" name="description" class="form-control-dark" placeholder="Description">
        <label class="text-secondary small mt-2">Songs (hold Ctrl to select multiple)</label>
        <select name="song_ids[]" class="form-control-dark" multiple size="5">
            <?php while ($songs && $s = mysqli_fetch_assoc($songs)): ?>
                <option value="<?php echo (int) $s['id']; ?>"><?php echo htmlspecialchars($s['title']); ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-danger mt-2">Create Playlist</button>
    </form>
</div>

<div class="admin-card">
    <table class="table-dark-custom">
        <thead><tr><th>Name</th><th>Owner</th><th></th></tr></thead>
        <tbody>
        <?php while ($list && $p = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo htmlspecialchars($p['full_name']); ?></td>
                <td><a href="playlists.php?delete=<?php echo (int) $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
