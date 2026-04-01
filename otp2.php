<?php
session_start();

if (!isset($_SESSION['otp'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enteredOtp = $_POST['otp'];
    $savedOtp = $_SESSION['otp'];

    if ($enteredOtp == $savedOtp) {
        unset($_SESSION['otp']); // clear OTP after success
        header("Location: index2.php"); // redirect to user dashboard
        exit;
    } else {
        $error = "Invalid OTP. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify OTP</title>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Arial', sans-serif;
        background-color: #0f0a24;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .otp-container {
        background-color: white;
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        text-align: center;
        width: 100%;
        max-width: 400px;
    }

    .otp-container h2 {
        margin-bottom: 20px;
        font-size: 28px;
        color: #a58bff;
    }

    .otp-container p {
        font-size: 14px;
        margin-bottom: 30px;
        color: #ccc;
    }

    .otp-container form {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .otp-container input[type="text"] {
        width: 100%;
        padding: 12px 15px;
        border-radius: 8px;
        border:1px;
       
        font-size: 16px;
       border-color: black;
    }

    .otp-container button {
        width: 100%;
        padding: 12px;
        background-color: #a58bff;
        border: none;
        border-radius: 50px; /* full rounded corners */
        color: #fff;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
    }

    .otp-container button:hover {
        background-color: #8a6bff;
        border-radius: 60px;

    }

    .error {
        color: #ff6b6b;
        margin-top: 10px;
        font-size: 14px;
    }
</style>
</head>
<body>

<div class="otp-container">
     <div class="login-form p-4 rounded-4 shadow-lg mx-auto" style="max-width: 380px; background-color: #ffffffff;">
         <div class="login-logo mb-3">
        <a href="index.php">
          <img class="align-content" src="images/MANDA-cares.png" alt="MANDACARES Logo"
               style="max-height: 90px; object-fit: contain;">
        </a>
      </div>
    <h2 style="color:black;">Email Verification</h2>
    <p style="color:black;">An OTP was sent to your email <br><strong><?= htmlspecialchars($_SESSION['session_Email']) ?></strong></p>
    
    <form method="POST">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit">Verify</button>
          <div class="mt-4">
         <button type="button" class="btn py-2 fw-semibold text-light w-50"
            style="background-color: #6c6c6c; border: none; border-radius: 25px;"
            onclick="history.back()" style="font-weight:1px;">
        Return
    </button>
          </div>


    </form>


    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
</div>

</body>
</html>
