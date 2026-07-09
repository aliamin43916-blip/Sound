<?php
require_once '../config.php';
$page_title = 'Manage Users';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id !== (int) $_SESSION['user_id']) {
        db_query($conn, "DELETE FROM users WHERE id=$id AND role='user'");
        flash_set('success', 'User deleted.');
    } else {
        flash_set('error', 'Cannot delete your own admin account.');
    }
    redirect('users.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 'admin' : 'user';

    $errors = validate_registration($name, $address, $phone, $email, $password, $password);
    if (count($errors) === 0) {
        $userid = $role === 'admin' ? 'ADM' . str_pad((string) rand(10000, 99999), 5, '0', STR_PAD_LEFT) : generate_userid($conn);
        $safe_email = db_escape($conn, $email);
        $check = db_query($conn, "SELECT id FROM users WHERE email='$safe_email'");
        if ($check && mysqli_num_rows($check) > 0) {
            flash_set('error', 'Email exists.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (userid, full_name, address, phone, email, password, role) VALUES (
                '" . db_escape($conn, $userid) . "',
                '" . db_escape($conn, $name) . "',
                '" . db_escape($conn, $address) . "',
                '" . db_escape($conn, $phone) . "',
                '$safe_email',
                '" . db_escape($conn, $hash) . "',
                '$role')";
            if (db_query($conn, $sql)) {
                flash_set('success', 'User created: ' . $userid);
            } else {
                flash_set('error', mysqli_error($conn));
            }
        }
    } else {
        flash_set('error', implode(' ', $errors));
    }
    redirect('users.php');
}

$list = db_query($conn, 'SELECT id, userid, full_name, email, phone, role, created_at FROM users ORDER BY id');
require_once '../includes/admin_header.php';
?>

<h2 class="mb-4">Manage Users</h2>

<div class="admin-card">
    <h5>Add User</h5>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <input type="text" name="full_name" class="form-control-dark" placeholder="Full name *" required>
        <input type="text" name="address" class="form-control-dark" placeholder="Address *" required>
        <input type="tel" name="phone" class="form-control-dark" placeholder="Phone *" required>
        <input type="email" name="email" class="form-control-dark" placeholder="Email *" required>
        <input type="password" name="password" class="form-control-dark" placeholder="Password *" required minlength="6">
        <select name="role" class="form-control-dark">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" class="btn btn-danger mt-2">Add User</button>
    </form>
</div>

<div class="admin-card">
    <table class="table-dark-custom">
        <thead><tr><th>USERID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th></th></tr></thead>
        <tbody>
        <?php while ($list && $u = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?php echo htmlspecialchars($u['userid']); ?></td>
                <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo htmlspecialchars($u['phone']); ?></td>
                <td><?php echo htmlspecialchars($u['role']); ?></td>
                <td>
                    <?php if ($u['role'] === 'user'): ?>
                        <a href="users.php?delete=<?php echo (int) $u['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete user?');">Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
