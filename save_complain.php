<?php
include('connect.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resident_id = intval($_POST['resident_id']);
    $complain_date = $_POST['complain_date'];
    $description = trim($_POST['description']);

    if (!empty($description)) {
        $stmt = $connectDB->prepare("INSERT INTO tbl_complaints (resident_id, complain_date, description) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $resident_id, $complain_date, $description);
        if ($stmt->execute()) {
            header("Location: res_complain.php?e=Complaint submitted successfully");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Description is required.";
    }
}
?>
