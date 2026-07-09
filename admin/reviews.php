<?php
require_once '../config.php';
$page_title = 'Manage Reviews';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    db_query($conn, "DELETE FROM reviews WHERE id=$id");
    flash_set('success', 'Review deleted.');
    redirect('reviews.php');
}

$list = db_query($conn, "SELECT r.*, u.full_name, u.userid FROM reviews r 
    INNER JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC");
require_once '../includes/admin_header.php';
?>

<h2 class="mb-4">Manage Reviews</h2>

<div class="admin-card">
    <table class="table-dark-custom">
        <thead><tr><th>User</th><th>Type</th><th>Item ID</th><th>Rating</th><th>Comment</th><th></th></tr></thead>
        <tbody>
        <?php while ($list && $r = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['full_name']); ?> (<?php echo htmlspecialchars($r['userid']); ?>)</td>
                <td><?php echo htmlspecialchars($r['item_type']); ?></td>
                <td><?php echo (int) $r['item_id']; ?></td>
                <td><?php echo (int) $r['rating']; ?>/5</td>
                <td><?php echo htmlspecialchars(substr($r['comment'], 0, 60)); ?></td>
                <td><a href="reviews.php?delete=<?php echo (int) $r['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete review?');">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
