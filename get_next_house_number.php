<?php
include 'connect.php';

header('Content-Type: application/json');

$purok = isset($_GET['purok']) ? trim($_GET['purok']) : '';

if (empty($purok)) {
    echo json_encode(['next_number' => 1]);
    exit;
}

// Get the maximum house number for this purok
// Only consider numeric house numbers
$query = "SELECT MAX(CAST(house_number AS UNSIGNED)) AS max_number 
          FROM tbl_users 
          WHERE purok = ? AND house_number REGEXP '^[0-9]+$'";

if ($stmt = $connectDB->prepare($query)) {
    $stmt->bind_param("s", $purok);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    $maxNumber = $row['max_number'] ? (int)$row['max_number'] : 0;
    $nextNumber = $maxNumber + 1;
    
    echo json_encode(['next_number' => $nextNumber]);
} else {
    echo json_encode(['next_number' => 1]);
}
?>
