<?php
include("connect.php"); // database connection

// Set timezone
date_default_timezone_set('Asia/Manila');
$current_date_time = date("F j, Y - g:i a");

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form inputs safely
    $title = mysqli_real_escape_string($connectDB, $_POST['title']);
    $announcement = mysqli_real_escape_string($connectDB, $_POST['announcement']);
    
    // Prepare detail for notification
    $type = 'Announcement';
    $detail = "$type - $announcement";

    // Insert into announcements table
    $addData = "INSERT INTO tbl_announcement (title, Announcement, Date) 
                VALUES ('$title', '$announcement', '$current_date_time')";

    if ($connectDB->query($addData)) {

        // Insert into notification table
        $notifQuery = "INSERT INTO tbl_notification (Notf_Type, Notf_Detail, Notf_Date) 
                       VALUES ('$type', '$detail', '$current_date_time')";
        $connectDB->query($notifQuery);

        // Redirect with success message
        header("Location: Add_Announcement.php?e=Successfully posted an Announcement");
        exit;

    } else {
        // Redirect with error message
        header("Location: Add_Announcement.php?e=Failed to post Announcement: " . $connectDB->error);
        exit;
    }
}
?>
