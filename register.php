<?php
require_once 'config.php';

if (is_logged_in()) {
    redirect('index.php');
}

$errors = array();
$name = '';
$address = '';
$phone = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    $errors = validate_registration($name, $address, $phone, $email, $password, $confirm);

    if (count($errors) === 0) {
        $safe_email = db_escape($conn, $email);
        $check = db_query($conn, "SELECT id FROM users WHERE email='$safe_email' LIMIT 1");
        if ($check && mysqli_num_rows($check) > 0) {
            $errors[] = 'Email is already registered.';
        } else {
            $userid = generate_userid($conn);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $safe_name = db_escape($conn, $name);
            $safe_address = db_escape($conn, $address);
            $safe_phone = db_escape($conn, $phone);
            $safe_hash = db_escape($conn, $hash);
            $safe_userid = db_escape($conn, $userid);

            $sql = "INSERT INTO users (userid, full_name, address, phone, email, password, role) 
                VALUES ('$safe_userid', '$safe_name', '$safe_address', '$safe_phone', '$safe_email', '$safe_hash', 'user')";
            $insert = db_query($conn, $sql);

            if ($insert) {
                flash_set('success', 'Registration successful! Your USERID is ' . $userid);
                redirect('login.php');
            }
            $errors[] = 'Registration failed: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | SOUND</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="sound-app">
<div class="auth-page">
    <div class="auth-image d-none d-md-block"></div>
    <div class="auth-form-wrap">
        <div class="auth-form">
            <h1 class="fw-bold mb-2">Create <span class="text-danger">Account</span></h1>
            <p class="text-secondary mb-4">All fields are required</p>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger py-2"><?php echo htmlspecialchars($err); ?></div>
            <?php endforeach; ?>

            <form method="POST" action="register.php">
                <label class="form-label text-secondary small">Full Name *</label>
                <input type="text" name="full_name" class="form-control mb-2" required maxlength="100"
                    value="<?php echo htmlspecialchars($name); ?>">

                <label class="form-label text-secondary small">Address *</label>
                <input type="text" name="address" class="form-control mb-2" required maxlength="255"
                    value="<?php echo htmlspecialchars($address); ?>">

                <label class="form-label text-secondary small">Phone *</label>
                <input type="tel" name="phone" class="form-control mb-2" required pattern="[0-9+\-\s()]{7,20}"
                    value="<?php echo htmlspecialchars($phone); ?>">

                <label class="form-label text-secondary small">Email *</label>
                <input type="email" name="email" class="form-control mb-2" required
                    value="<?php echo htmlspecialchars($email); ?>">

                <label class="form-label text-secondary small">Password *</label>
                <input type="password" name="password" class="form-control mb-2" required minlength="6">

                <label class="form-label text-secondary small">Confirm Password *</label>
                <input type="password" name="confirm_password" class="form-control mb-4" required minlength="6">

                <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold py-2">Register</button>
            </form>
            <p class="mt-3 text-secondary small">Already have an account? <a href="login.php" class="text-danger">Login</a></p>
        </div>
    </div>
</div>
</body>
</html>
