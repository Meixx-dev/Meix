<?php
session_start();
$conn = new mysqli("localhost","root","","db_mms");

$post_id = $_POST['post_id'];
$comment = $_POST['comment'];
$user_id = $_SESSION['session_ID'];

if(trim($comment) != ""){
    $stmt = $conn->prepare("INSERT INTO tbl_comment(post_id,user_id,comment) VALUES (?,?,?)");
    $stmt->bind_param("iis",$post_id,$user_id,$comment);
    $stmt->execute();
}

header("Location: admin_addpost.php");

?>
