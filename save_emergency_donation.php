<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emergency_id = intval($_POST['emergency_id']);
    $products = $_POST['products'] ?? [];

    foreach ($products as $product_id => $qty) {
        $qty = intval($qty);
        if ($qty > 0) {
            // Insert emergency donation
            $stmt = $connectDB->prepare("INSERT INTO tbl_emergency_donations (emergency_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $emergency_id, $product_id, $qty);
            $stmt->execute();

            // Deduct from inventory
            $update = $connectDB->prepare("UPDATE tbl_inventory SET available_qty = available_qty - ? WHERE id = ?");
            $update->bind_param("ii", $qty, $product_id);
            $update->execute();
        }
    }

    header("Location: donation_summary_view.php?id=$emergency_id&e=Donation recorded successfully");
    exit;
}
?>
