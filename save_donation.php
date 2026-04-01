<?php
session_start();
include('connect.php'); // $connectDB
date_default_timezone_set('Asia/Manila');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get basic donation info
    $appointment_id = $_POST['appointment_id'] ?? null;
    $resident_id = $_POST['resident_id'] ?? null;
    $resident_name = $_POST['resident_name'] ?? '';
    $resident_phone = $_POST['resident_phone'] ?? '';
    $donation_date = date('Y-m-d'); // Today

    if (!$appointment_id || !$resident_id) {
        die("Missing appointment or resident ID.");
    }

    // Products array
    $products = $_POST['product'] ?? [];
    $other_descriptions = $_POST['other_description'] ?? [];

    foreach ($products as $productId => $qty) {
    $qty = intval($qty);
    if ($qty <= 0) continue;

    // Insert donation
    $stmt = $connectDB->prepare("INSERT INTO tbl_donations 
        (appointment_id, resident_id, resident_name, resident_phone, donation_date, product_id, quantity) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssii", 
        $appointment_id, 
        $resident_id, 
        $resident_name, 
        $resident_phone, 
        $donation_date, 
        $productId, 
        $qty
    );
    $stmt->execute();
    $donationId = $stmt->insert_id;
    $stmt->close();  // <-- close here

    // Get product name
    $res = $connectDB->query("SELECT product_name FROM tbl_inventory WHERE id = $productId");
    $productRow = $res->fetch_assoc();
    $productName = $productRow['product_name'] ?? '';

    // If Others
    if ($productName === "Others") {
        $desc = trim($other_descriptions[$productId] ?? '');
        if ($desc !== '') {
            $stmtOther = $connectDB->prepare("INSERT INTO tbl_donation_others 
                (donation_id, description, quantity, appointment_id) 
                VALUES (?, ?, ?, ?)");
            $stmtOther->bind_param("isii", $donationId, $desc, $qty, $appointment_id);
            $stmtOther->execute();
            $stmtOther->close();  // close here
            $productName = $desc;
        }
    }

    // Update inventory
    $stmtUpdate = $connectDB->prepare("UPDATE tbl_inventory SET available_qty = available_qty + ? WHERE id = ?");
    $stmtUpdate->bind_param("ii", $qty, $productId);
    $stmtUpdate->execute();
    $stmtUpdate->close();  // close here

    // Notification
    $notifType = "Donation";
    $notifDetail = "Hello $resident_name, you have donated at MANDACARES. Tap to view details of donations.";
    $notifDate = date('Y-m-d H:i:s');
    $notifRead = 0;

    $stmtNotif = $connectDB->prepare("INSERT INTO tbl_notification 
        (Notf_Type, Notf_Detail, Notf_Date, Notf_Read, appointment_id, resident_id) 
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmtNotif->bind_param("sssiii", $notifType, $notifDetail, $notifDate, $notifRead, $appointment_id, $resident_id);
    $stmtNotif->execute();
    $stmtNotif->close();  // close here
}


    header("Location: admin_view_appointment.php?msg=Donation saved successfully");
    exit;
}
?>
