<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $reason = trim($_POST['reason']);

    if ($id && $reason) {
        $stmt = $connectDB->prepare("UPDATE appointments SET status='Declined', decline_reason=? WHERE id=?");
        $stmt->bind_param("si", $reason, $id);

        if ($stmt->execute()) {
            header("Location: admin_appointments.php?e=Appointment declined successfully");
        } else {
            header("Location: admin_appointments.php?e=Error declining appointment");
        }
    }
}
?>
