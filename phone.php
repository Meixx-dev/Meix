<?php
include('connect.php');
session_start();

if (!isset($_SESSION['session_ID'])) {
    die("Please log in to view notifications.");
}
$resident_id = intval($_SESSION['session_ID']);

// 1️⃣ Fetch all notifications: personal + global
$sql = "
    SELECT n.*,
           COALESCE(nr.is_read, 0) AS is_read
    FROM tbl_notification n
    LEFT JOIN tbl_notification_read nr
        ON n.Notf_ID = nr.Notf_ID AND nr.resident_id = ?
    WHERE (n.Notf_Type = 'Donation' AND n.resident_id = ?)
       OR (n.Notf_Type != 'Donation')
    ORDER BY STR_TO_DATE(n.Notf_Date, '%Y-%m-%d %H:%i:%s') DESC, n.Notf_ID DESC
";
$stmt = $connectDB->prepare($sql);
$stmt->bind_param("ii", $resident_id, $resident_id);
$stmt->execute();
$res = $stmt->get_result();
$all = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();

// 2️⃣ Merge donation notifications by appointment_id (to avoid duplicates)
$display = [];
$seenAppointments = [];

foreach ($all as $row) {
    $type = strtolower($row['Notf_Type'] ?? '');
    $appointment_id = $row['appointment_id'] ?? null;

    if ($type === 'donation' && $appointment_id) {
        if (in_array($appointment_id, $seenAppointments, true)) {
            continue;
        }
        $seenAppointments[] = $appointment_id;
    }

    $display[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Phone Notifications</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body { background:#fff; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
    .phone-frame {
      width: 360px; height: 640px;
      border: 14px solid #1b1140;
      border-radius: 36px;
      margin: 24px auto;
      background: #fff;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    .phone-top {
      padding: 12px;
      text-align:center;
      background:#1b1140;
      color: #fff;
      font-weight:600;
      position: relative;
      letter-spacing: 0.5px;
    }
    .back-btn {
      position: absolute;
      left: 12px;
      top: 8px;
      background: #fff;
      color: #1b1140;
      border: none;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      font-size: 16px;
      line-height: 1;
      cursor: pointer;
      transition: 0.3s;
    }
    .back-btn:hover { background: #ddd; }
    .notif-list { flex:1; overflow-y:auto; padding: 8px; background:#fafafa; }
    .notif-item {
      display:block;
      text-decoration:none;
      color:inherit;
      padding:14px;
      border-radius:14px;
      margin-bottom:10px;
      border:1px solid #e5e5e5;
      background:#fff;
      transition: all 0.2s ease;
    }
    .notif-item.unread {
      background:#e9f0ff;
      font-weight:600;
      border-color:#cfdcff;
    }
    .notif-meta {
      font-size:12px;
      color:#555;
      margin-bottom:6px;
      display:block;
    }
    .notif-text {
      font-size:14px;
      color:#1b1140;
    }
    .notif-item:hover {
      background:#f3f3f3;
      text-decoration:none;
    }
  </style>
</head>
<body>
  <div class="phone-frame">
    <div class="phone-top">
      <a href="index2.php">
        <button class="back-btn">←</button>
      </a>
      📱 Notifications
    </div>
    
    <div class="notif-list">
      <?php if (empty($display)): ?>
        <div class="p-3 text-center text-muted">No notifications</div>
      <?php else: ?> 
        <?php foreach ($display as $row): ?>
          <?php
            date_default_timezone_set('Asia/Manila');
            $type = strtolower($row['Notf_Type'] ?? '');
            $appointment_id = intval($row['appointment_id'] ?? 0);
            $notif_id = intval($row['Notf_ID'] ?? 0);

            $link = '#';
            if ($type === 'donation' && $appointment_id) {
                $link = "donation_notification_details.php?appointment_id={$appointment_id}&notif_id={$notif_id}";
            } else if ($notif_id) {
                $link = "notification_view.php?notif_id={$notif_id}";
            }

            $dateRaw = $row['Notf_Date'] ?? '';
            $dateFormatted = (strtotime($dateRaw)) ? date("F j, Y - g:i a", strtotime($dateRaw)) : $dateRaw;
            $isRead = intval($row['is_read']);
          ?>
          <a class="notif-item <?= $isRead ? '' : 'unread' ?>" href="<?= htmlspecialchars($link) ?>">
            <span class="notif-meta"><?= htmlspecialchars($dateFormatted) ?></span>
            <div class="notif-text">
              <?php if ($type === 'donation'): ?>
                <?= htmlspecialchars("Hello! You have donated at MANDACARES. Tap to view details.") ?>
              <?php else: ?>
                <?= htmlspecialchars($row['Notf_Detail']) ?>
              <?php endif; ?>
            </div>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
