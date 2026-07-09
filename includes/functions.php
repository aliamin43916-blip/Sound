<?php
/**
 * SOUND - Procedural helper functions (no OOP)
 */

function db_query($conn, $sql)
{
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        $error = mysqli_error($conn);
        error_log('SQL Error: ' . $error . ' | Query: ' . $sql);
        return false;
    }
    return $result;
}

function db_escape($conn, $value)
{
    return mysqli_real_escape_string($conn, $value);
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function flash_set($key, $message)
{
    $_SESSION['flash'][$key] = $message;
}

function flash_get($key)
{
    if (!isset($_SESSION['flash'][$key])) {
        return '';
    }
    $msg = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function is_logged_in()
{
    return isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] > 0;
}

function is_admin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_login()
{
    if (!is_logged_in()) {
        flash_set('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

function require_admin()
{
    if (!is_admin()) {
        flash_set('error', 'Administrator access required.');
        redirect('login.php');
    }
}

function generate_userid($conn)
{
    $sql = "SELECT userid FROM users WHERE userid LIKE 'USR%' ORDER BY id DESC LIMIT 1";
    $result = db_query($conn, $sql);
    $next = 1;
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $num = (int) substr($row['userid'], 3);
        $next = $num + 1;
    }
    return 'USR' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
}

function validate_registration($name, $address, $phone, $email, $password, $confirm)
{
    $errors = array();

    if (trim($name) === '') {
        $errors[] = 'Full name is required.';
    }
    if (trim($address) === '') {
        $errors[] = 'Address is required.';
    }
    if (trim($phone) === '') {
        $errors[] = 'Phone number is required.';
    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors[] = 'Phone number format is invalid.';
    }
    if (trim($email) === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email address is invalid.';
    }
    if (trim($password) === '') {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    return $errors;
}

function show_is_new($is_new_flag, $created_at)
{
    if ((int) $is_new_flag === 1) {
        return true;
    }
    $created = strtotime($created_at);
    $days = (time() - $created) / 86400;
    return $days <= 7;
}

function render_new_badge($is_new_flag, $created_at)
{
    if (show_is_new($is_new_flag, $created_at)) {
        return '<span class="badge-new">New</span>';
    }
    return '';
}

function format_views($count)
{
    if ($count >= 1000000) {
        return round($count / 1000000, 1) . 'M views';
    }
    if ($count >= 1000) {
        return round($count / 1000, 1) . 'K views';
    }
    return (int) $count . ' views';
}

function upload_file($file, $target_dir, $allowed_ext)
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext, true)) {
        return false;
    }

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $filename = uniqid('file_', true) . '.' . $ext;
    $path = rtrim($target_dir, '/\\') . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        $normalized = str_replace('\\', '/', $path);
        $normalized = preg_replace('#^\.\./#', '', $normalized);
        return $normalized;
    }
    return false;
}

function avg_rating($conn, $item_type, $item_id)
{
    $type = db_escape($conn, $item_type);
    $id = (int) $item_id;
    $sql = "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM reviews WHERE item_type='$type' AND item_id=$id";
    $result = db_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return array('avg_rating' => 0, 'total' => 0);
}
