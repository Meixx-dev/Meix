<?php
include "connect.php"; // your DB connection

// Force Philippine time
date_default_timezone_set('Asia/Manila');

// Get the latest OTP and join with user details
$sql = "
    SELECT o.otp_code, o.created_at, u.firstname, u.lastname 
    FROM otp_verification o
    INNER JOIN tbl_users u ON o.phone = u.phone
    ORDER BY o.created_at DESC 
    LIMIT 1
";
$result = $connectDB->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simulated Phone SMS</title>
    <meta http-equiv="refresh" content="5"> <!-- auto-refresh every 5s -->
    <style>
        body {
            background: #f0f0f0;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .phone {
            width: 320px;
            height: 580px;
            background: #fff;
            border: 10px solid #333;
            border-radius: 30px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        .screen {
            flex: 1;
            background: #e9ecef;
            border-radius: 15px;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .message {
            font-size: 16px;
            background: #fff;
            padding: 12px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .no-message {
            font-size: 14px;
            color: #777;
        }
        .title {
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="phone">
        <div class="title">📱 SMS Inbox</div>
        <div class="screen">
            <?php if ($result && $result->num_rows > 0): 
                $row = $result->fetch_assoc();
                $fullname = htmlspecialchars($row['firstname'] . " " . $row['lastname']);
                $otp = htmlspecialchars($row['otp_code']);
                $time = date("F j, Y g:i A", strtotime($row['created_at']));
            ?>
                <div class="message">
                    <strong>Hello <?php echo $fullname; ?>,</strong><br><br>
                    This is your OTP for <b>MANDACARES</b>: <span style="color:blue;"><?php echo $otp; ?></span><br><br>
                    <small>Received at <?php echo $time; ?></small>
                </div>
            <?php else: ?>
                <div class="no-message">No OTP found for this phone.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
