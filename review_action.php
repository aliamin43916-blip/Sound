<?php
require_once 'config.php';
require_login();

$item_type = isset($_POST['item_type']) ? $_POST['item_type'] : '';
$item_id = isset($_POST['item_id']) ? (int) $_POST['item_id'] : 0;
$rating = isset($_POST['rating']) ? (int) $_POST['rating'] : 0;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
$user_id = (int) $_SESSION['user_id'];

if ($item_type !== 'song' && $item_type !== 'video') {
    flash_set('error', 'Invalid review type.');
    redirect('index.php');
}

if ($item_id <= 0 || $rating < 1 || $rating > 5 || $comment === '') {
    flash_set('error', 'Rating (1-5) and comment are required.');
    if ($item_type === 'song') {
        redirect('song_detail.php?id=' . $item_id);
    }
    redirect('video_detail.php?id=' . $item_id);
}

$safe_type = db_escape($conn, $item_type);
$safe_comment = db_escape($conn, $comment);

$check = db_query($conn, "SELECT id FROM reviews WHERE user_id=$user_id AND item_type='$safe_type' AND item_id=$item_id LIMIT 1");

if ($check && mysqli_num_rows($check) > 0) {
    $sql = "UPDATE reviews SET rating=$rating, comment='$safe_comment', updated_at=NOW() 
        WHERE user_id=$user_id AND item_type='$safe_type' AND item_id=$item_id";
    db_query($conn, $sql);
    flash_set('success', 'Review updated.');
} else {
    $sql = "INSERT INTO reviews (user_id, item_type, item_id, rating, comment) 
        VALUES ($user_id, '$safe_type', $item_id, $rating, '$safe_comment')";
    db_query($conn, $sql);
    flash_set('success', 'Review submitted.');
}

if ($item_type === 'song') {
    redirect('song_detail.php?id=' . $item_id);
}
redirect('video_detail.php?id=' . $item_id);
