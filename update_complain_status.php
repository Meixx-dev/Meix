<?php
// update_complain_status.php
include('connect.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complain_id = intval($_POST['complain_id']);
    $status = $_POST['status'];

    $stmt = $connectDB->prepare("UPDATE tbl_complaints SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $complain_id);

    if ($stmt->execute()) {
        header("Location: manage_complain.php?e=Status updated");
    } else {
        echo "Error updating status: " . $stmt->error;
    }
    $stmt->close();
}
?>
