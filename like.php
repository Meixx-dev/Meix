<?php
session_start();
$conn = new mysqli("localhost","root","","db_mms");

$post_id = $_GET['post_id'];
$user_id = $_SESSION['session_ID'];

$check = $conn->query("SELECT * FROM tbl_likes WHERE post_id=$post_id AND user_id=$user_id");
if($check->num_rows==0){
    $conn->query("INSERT INTO tbl_likes(post_id,user_id) VALUES ($post_id,$user_id)");
} else {
    $conn->query("DELETE FROM tbl_likes WHERE post_id=$post_id AND user_id=$user_id");
}
header("Location: admin_addpost.php");
?>
