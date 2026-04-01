<?php
session_start();
include("connect.php");
$user_id = $_SESSION['session_ID'];

if (isset($_POST['post_id'])) {
    $post_id = intval($_POST['post_id']);

    $check = mysqli_query($connectDB, "SELECT * FROM tbl_likes WHERE post_id='$post_id' AND user_id='$user_id'");

    if (mysqli_num_rows($check) > 0) {
        mysqli_query($connectDB, "DELETE FROM tbl_likes WHERE post_id='$post_id' AND user_id='$user_id'");
        $status = 'unliked';
    } else {
        mysqli_query($connectDB, "INSERT INTO tbl_likes (post_id, user_id) VALUES ('$post_id', '$user_id')");
        $status = 'liked';
    }

    $likes = mysqli_num_rows(mysqli_query($connectDB, "SELECT * FROM tbl_likes WHERE post_id='$post_id'"));

    echo json_encode(['status' => $status, 'likes' => $likes]);
    exit;
}
?>
