<?php
include "connect.php";
session_start();
$user_id = $_SESSION['user_id'];

$action = $_POST['action'] ?? '';

if($action=="like"){
    $post_id = intval($_POST['post_id']);
    // check if already liked
    $check = $connectDB->query("SELECT * FROM tbl_likes WHERE user_id=$user_id AND post_id=$post_id");
    if($check->num_rows){
        $connectDB->query("DELETE FROM tbl_likes WHERE user_id=$user_id AND post_id=$post_id");
    } else {
        $connectDB->query("INSERT INTO tbl_likes(user_id,post_id) VALUES($user_id,$post_id)");
    }
    $count = $connectDB->query("SELECT COUNT(*) c FROM tbl_likes WHERE post_id=$post_id")->fetch_assoc()['c'];
    echo $count;
}

if($action=="get_comments"){
    $post_id = intval($_POST['post_id']);
    $res = $connectDB->query("SELECT c.comment_text,u.username,c.created_at 
                              FROM tbl_comments c 
                              JOIN tbl_users u ON c.user_id=u.id 
                              WHERE c.post_id=$post_id ORDER BY c.created_at ASC");
    while($row=$res->fetch_assoc()){
        echo "<p><b>".htmlspecialchars($row['username']).":</b> ".htmlspecialchars($row['comment_text'])."</p>";
    }
}

if($action=="add_comment"){
    $post_id = intval($_POST['post_id']);
    $comment = $connectDB->real_escape_string($_POST['comment']);
    $connectDB->query("INSERT INTO tbl_comments(post_id,user_id,comment_text,created_at) 
                       VALUES($post_id,$user_id,'$comment',NOW())");
    echo "<p><b>You:</b> ".htmlspecialchars($_POST['comment'])."</p>";
}
?>
