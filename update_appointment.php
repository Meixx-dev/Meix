<?php
include "connect.php";

if (isset($_GET['id'], $_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    if ($status == "Accepted") {
        $stmt = $connectDB->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}
header("Location: admin_appointments.php");
exit;
?>
