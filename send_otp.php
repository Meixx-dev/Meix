<?php
include "connect.php"; // your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST['phone'];
    $otp   = rand(100000, 999999); // 6-digit OTP

    // Insert OTP into DB
    $stmt = $connectDB->prepare("INSERT INTO otp_verification (phone, otp_code) VALUES (?, ?)");
    $stmt->bind_param("ss", $phone, $otp);
    $stmt->execute();
    $stmt->close();

    // Send via SMS API here (Globe Labs, Vonage, etc.)
    echo "✅ OTP sent to $phone (for demo: $otp)";
}
?>
