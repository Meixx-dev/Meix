<?php
include("connect.php");

if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = intval($_POST['id']);
    $status = ($_POST['status'] === 'Active') ? 'Active' : 'Inactive';

    $sql = "UPDATE tbl_users SET active_status = ? WHERE id = ?";
    $stmt = $connectDB->prepare($sql);
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo "Status updated to $status";
    } else {
        echo "Error updating record: " . $connectDB->error;
    }
}
?>
