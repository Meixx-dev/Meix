<?php
session_start();
include("connect.php");
$user_id = $_SESSION['session_ID'];

if (isset($_POST['post_id'], $_POST['comment'])) {
    $post_id = intval($_POST['post_id']);
    $comment = mysqli_real_escape_string($connectDB, $_POST['comment']);

    mysqli_query($connectDB, "INSERT INTO tbl_comment (post_id, user_id, comment) VALUES ('$post_id','$user_id','$comment')");

    $time = date("F j, Y \\a\\t g:i A");
    $user = mysqli_fetch_assoc(mysqli_query($connectDB, "SELECT firstname, lastname FROM tbl_users WHERE id='$user_id'"));
    $username = htmlspecialchars($user['firstname'].' '.$user['lastname']);
    $commentText = htmlspecialchars($comment);

    echo json_encode(['status'=>'success', 'user'=>$username, 'comment'=>$commentText, 'time'=>$time]);
    exit;
}
?>
