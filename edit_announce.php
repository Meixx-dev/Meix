<?php
include("connect.php"); // connection

// Set the timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');
$current_date_time = date('F j, Y - g:i a');

// Get form inputs
$ID = $_POST['ID'];
$title = mysqli_real_escape_string($connectDB, $_POST['title']);       // <-- added
$announcement = mysqli_real_escape_string($connectDB, $_POST['announcement']);

// Update both title and announcement
$updateQuery = "UPDATE tbl_announcement 
                SET title = '$title', Announcement = '$announcement', Date = '$current_date_time'
                WHERE Announcement_ID = '$ID'";

if($connectDB->query($updateQuery)){
    $msg = "Successfully updated Announcement";
    header("location:Announcement.php?e=$msg");
    exit;
}else {
    $msg = "Failed to edit Announcement: " . $connectDB->error;
    header("location:Announcement.php?e=$msg");
    exit;
}
?>
