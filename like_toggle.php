<?php
session_start();
include 'connect.php'; // this must set $connectDB

$user_id = $_SESSION['session_ID'] ?? 0;
$post_id = $_POST['post_id'] ?? 0;

if (!$user_id || !$post_id) {
    echo 0;
    exit;
}

// check if already liked
$check = $connectDB->query("SELECT * FROM tbl_likes WHERE post_id='$post_id' AND user_id='$user_id'");

if ($check->num_rows > 0) {
    // unlike
    $connectDB->query("DELETE FROM tbl_likes WHERE post_id='$post_id' AND user_id='$user_id'");
} else {
    // like
    $connectDB->query("INSERT INTO tbl_likes (post_id, user_id) VALUES ('$post_id','$user_id')");
}

// return updated like count
$count = $connectDB->query("SELECT COUNT(*) as total FROM tbl_likes WHERE post_id='$post_id'")->fetch_assoc();
echo $count['total'];
