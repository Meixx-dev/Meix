<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    date_default_timezone_set('Asia/Manila'); // Always use PH time

    $res_id = intval($_POST['res_id']);
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $message = trim($_POST['message']);



        // ✅ Validate appointment date is today or later (no past dates)
        $today = date('Y-m-d');
        if ($appointment_date < $today) {
            header("Location: appointment.php?error=Invalid date. You cannot book past dates.");
            exit();
        }

        // Insert appointment
        $stmt = $connectDB->prepare("INSERT INTO appointments (res_id, fullname, phone, email, appointment_date, appointment_time, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $res_id, $fullname, $phone, $email, $appointment_date, $appointment_time, $message);

        if ($stmt->execute()) {
            header("Location:res_appointment.php?e=Appointment booked successfully!");
        } else {
            header("Location:res_appointment.php?e=Something went wrong. Try again.");
        }
        $stmt->close();
    } else {
        header("Location:res_appointment.php?e=Please fill in all required fields.");
    }

?>
 