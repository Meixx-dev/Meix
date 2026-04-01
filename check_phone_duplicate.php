<?php
include 'connect.php';
header('Content-Type: application/json');

$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$exists = false;

if ($phone !== '' && isset($connectDB)) {
    if ($stmt = $connectDB->prepare("SELECT COUNT(*) FROM tbl_users WHERE Phone = ?")) {
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        $exists = $count > 0;
    }
}

echo json_encode(['exists' => $exists]);

