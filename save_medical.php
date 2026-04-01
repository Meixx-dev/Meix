<?php
include("connect.php"); // adjust your connection file


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_mission'])) {
    $date = $_POST['mission_date'];
    $desc = $_POST['mission_description'];
    $status = $_POST['mission_status'];

    $stmt = $connectDB->prepare("INSERT INTO tbl_medical_mission (mission_date, mission_description, mission_status) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $date, $desc, $status);

    if ($stmt->execute()) {
        header("Location: add_medical_mission.php?e=Mission added successfully");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>