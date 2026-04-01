<?php
include 'connect.php'; // your database connection

$sql = "SELECT Emergency_ID, Emergency_Location, Emergency_Type, Date
        FROM tbl_res_emergency
        WHERE Emergency_Status = 'Pending Verification'
          AND Emergency_Status <> 'Rejected'
        ORDER BY Date DESC";

$result = $connectDB->query($sql);

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

echo json_encode($notifications);
?>
