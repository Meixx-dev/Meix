<?php
// notification_view.php
include('connect.php');
session_start();

$notif_id = isset($_GET['notif_id']) ? intval($_GET['notif_id']) : 0;

$stmt = $connectDB->prepare("SELECT * FROM tbl_notification WHERE Notf_ID = ?");
$stmt->bind_param("i", $notif_id);
$stmt->execute();
$notif = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$notif) {
    die("Invalid notification.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Notification</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body { background:#f0f2f5; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
    .phone-frame { width: 360px; height: 640px; border: 14px solid #222; border-radius: 36px; margin: 24px auto; background: #fff; overflow: hidden; display: flex; flex-direction: column; }
    .phone-top { padding: 12px; text-align:center; background:#007bff; color:#fff; font-weight:600; position:relative; }
    .back { position:absolute; left:12px; top:10px; color:#fff; text-decoration:none; font-weight:600; }
    .content { padding: 12px; overflow:auto; flex:1; }
  </style>
</head>
<body>
  <div class="phone-frame">
    <div class="phone-top">
      <a class="back" href="phone.php">← Back</a>
      Notification
    </div>
    <div class="content">
      <h6><?= htmlspecialchars($notif['Notf_Type']) ?></h6>
      <p><?= nl2br(htmlspecialchars($notif['Notf_Detail'])) ?></p>
      <small class="text-muted">Date: <?= htmlspecialchars($notif['Notf_Date']) ?></small>
    </div>
  </div>
</body>
</html>
