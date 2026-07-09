<?php
require_once 'config.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'admin/dashboard.php' : 'index.php');
}

$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email === '') {
        $errors[] = 'Email is required.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (count($errors) === 0) {
        $safe_email = db_escape($conn, $email);
        $sql = "SELECT * FROM users WHERE email='$safe_email' LIMIT 1";
        $result = db_query($conn, $sql);

        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_userid'] = $user['userid'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                flash_set('success', 'Welcome back, ' . $user['full_name'] . '!');
                redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php');
            }
            $errors[] = 'Invalid email or password.';
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SOUND</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="sound-app">
<div class="auth-page">
    <div class="auth-image d-none d-md-block"></div>
    <div class="auth-form-wrap">
        <div class="auth-form">
            <h1 class="fw-bold mb-2">Sign <span class="text-danger">In</span></h1>
            <p class="text-secondary mb-4">Access your SOUND account</p>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger py-2"><?php echo htmlspecialchars($err); ?></div>
            <?php endforeach; ?>

            <form method="POST" action="login.php" novalidate>
                <label class="form-label text-secondary small">Email *</label>
                <input type="email" name="email" class="form-control mb-3" required
                    value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">

                <label class="form-label text-secondary small">Password *</label>
                <input type="password" name="password" class="form-control mb-4" required minlength="6">

                <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold py-2">Login</button>
            </form>
            <p class="mt-4 text-secondary small">
                No account? <a href="register.php" class="text-danger">Register</a><br>
                Admin demo: admin@sound.com / admin123
            </p>
            <a href="index.php" class="small text-secondary">← Back to Home</a>
        </div>
    </div>
</div>
</body>
</html>
