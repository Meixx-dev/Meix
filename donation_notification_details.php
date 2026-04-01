<?php
include('connect.php');
session_start();

$notif_id = $_GET['notif_id'] ?? null;
if (!$notif_id) {
    die("Invalid notification.");
}
if (isset($_GET['appointment_id'])) {
    $appointment_id = intval($_GET['appointment_id']);

    // Mark all donation notifications with this appointment_id as read
    $sqlUpdate = "UPDATE tbl_notification 
                  SET Notf_Read = 1 
                  WHERE Notf_Type = 'Donation' AND appointment_id = ?";
    $stmt = $connectDB->prepare($sqlUpdate);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $stmt->close();
}

// Get notif_id
$notif_id = intval($_GET['notif_id'] ?? 0);

if ($notif_id > 0) {
    // Mark notification as read
    $sqlUpdate = "UPDATE tbl_notification SET Notf_Read = 1 WHERE Notf_ID = ?";
    $stmt = $connectDB->prepare($sqlUpdate);
    $stmt->bind_param("i", $notif_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch notification
$sqlNotif = "SELECT * FROM tbl_notification WHERE Notf_ID = ?";
$stmt = $connectDB->prepare($sqlNotif);
$stmt->bind_param("i", $notif_id);
$stmt->execute();
$notif = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$notif) {
    die("Notification not found.");
}

$appointment_id = $notif['appointment_id'] ?? null;
if (!$appointment_id) {
    die("Missing appointment ID.");
}

// Fetch donation details
$sqlDonation = "
    SELECT d.appointment_id, d.resident_name, d.resident_phone, d.donation_date,
           i.product_name, SUM(d.quantity) as total_qty, i.unit
    FROM tbl_donations d
    JOIN tbl_inventory i ON d.product_id = i.id
    WHERE d.appointment_id = ?
    GROUP BY i.product_name, i.unit
";
$stmt = $connectDB->prepare($sqlDonation);
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$donations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch others
$sqlOthers = "
    SELECT description, SUM(quantity) as total_qty
    FROM tbl_donation_others
    WHERE appointment_id = ?
    GROUP BY description
";
$stmt = $connectDB->prepare($sqlOthers);
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$others = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$connectDB->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donation Details</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body { background:#f0f2f5; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
    .phone-frame { width: 360px; height: 640px; border: 14px solid #222; border-radius: 36px; margin: 24px auto; background: #fff; overflow: hidden; display: flex; flex-direction: column; }
    .phone-top { padding: 12px; text-align:center; background:#007bff; color:#fff; font-weight:600; position: relative; }
    .back-btn { position: absolute; left: 12px; top: 8px; background: #fff; color:#007bff; border:none; border-radius:50%; width:28px; height:28px; font-size:16px; line-height:1; }
    .notif-list { flex:1; overflow-y:auto; padding: 12px; }
    .donation-item { padding:10px; border-radius:8px; border:1px solid #eee; background:#fafafa; margin-bottom:8px; font-size:14px; }
    .donor-info { font-size:14px; margin-bottom:12px; }
  </style>
</head>
<body>
  <div class="phone-frame">
    <div class="phone-top">
      <button class="back-btn" onclick="window.history.back()">←</button>
      Donation Details
    </div>
    <div class="notif-list">
      <div class="donor-info">
        <strong>Donor:</strong> <?= htmlspecialchars($donations[0]['resident_name'] ?? 'Unknown') ?><br>
        <strong>Phone:</strong> <?= htmlspecialchars($donations[0]['resident_phone'] ?? 'Unknown') ?><br>
        <strong>Date:</strong> <?= htmlspecialchars($donations[0]['Notf_Date'] ?? date("F j, Y")) ?>
      </div>
      <h6><strong>Donated Items</strong></h6>
      <?php if (!empty($donations)): ?>
        <?php foreach ($donations as $d): ?>
          <div class="donation-item">
            <?= htmlspecialchars($d['product_name']) ?> — <?= $d['total_qty'] ?> <?= htmlspecialchars($d['unit']) ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if (!empty($others)): ?>
        <?php foreach ($others as $o): ?>
          <div class="donation-item">
            <?= htmlspecialchars($o['description']) ?> — <?= $o['total_qty'] ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
