<?php
include('connect.php');
date_default_timezone_set('Asia/Manila');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resEmergencyID = $_POST['Emergency_ID'];
    $reason = trim($_POST['reason']);

    if (empty($reason)) {
        echo "<script>alert('Please provide a reason for rejection.'); history.back();</script>";
        exit;
    }

    $status = "Rejected";

    $updateQuery = "UPDATE tbl_res_emergency 
                    SET Emergency_Status = ?, Rejection_Reason = ?
                    WHERE Emergency_ID = ?";
    $stmt = $connectDB->prepare($updateQuery);
    $stmt->bind_param("ssi", $status, $reason, $resEmergencyID);

    if ($stmt->execute()) {
        echo "<script>
                alert('Emergency report rejected successfully.');
                window.location.href='admin_res_emergency_list.php';
              </script>";
    } else {
        echo "Error updating data: " . $stmt->error;
    }

    $stmt->close();
    $connectDB->close();
} else {
    echo "Invalid request.";
}
?>
