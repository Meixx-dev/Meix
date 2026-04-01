<?php
include 'connect.php';
session_start();

$session_id = $_SESSION['session_ID'] ?? 0;

$query = "
    SELECT COUNT(*) AS unread_count
    FROM tbl_notification n
    LEFT JOIN tbl_notification_read r 
        ON n.Notf_ID = r.Notf_ID 
       AND r.resident_id = '$session_id'
    WHERE (n.resident_id IS NULL OR n.resident_id = '$session_id')
      AND (r.is_read = 0 OR r.is_read IS NULL)
";

$result = $connectDB->query($query);
$row = $result->fetch_assoc();

echo json_encode($row);
?>
