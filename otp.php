<?php
include "connect.php";
session_start();
date_default_timezone_set('Asia/Manila');

// Ensure user came from login
if (!isset($_SESSION['session_ID'])) {
    header("Location: login.php?error=" . urlencode("Please login first."));
    exit();
}

$userId   = $_SESSION['session_ID'];
$fullname = $_SESSION['session_Name'];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = trim($_POST['phone']);

    // ✅ Check if exact phone exists for this user
    $stmt = $connectDB->prepare("SELECT phone FROM tbl_users WHERE id = ? AND phone = ? LIMIT 1");
    $stmt->bind_param("is", $userId, $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        // ✅ Phone matches the logged in user
        $otp = rand(100000, 999999);

        // Remove old OTPs for this phone
        $del = $connectDB->prepare("DELETE FROM otp_verification WHERE phone = ?");
        $del->bind_param("s", $phone);
        $del->execute();

        // Insert new OTP
        $stmt2 = $connectDB->prepare("INSERT INTO otp_verification (phone, otp_code) VALUES (?, ?)");
        $stmt2->bind_param("ss", $phone, $otp);
        $stmt2->execute();

        // ✅ Redirect to verification page
        header("Location: verify_otp.php?phone=" . urlencode($phone));
        exit();
    } else {
        // ❌ Phone number does not match the user
        header("Location: otp.php?error=" . urlencode("Incorrect phone number"));
        exit();
    }
}
?>

<html>
<head>
  <title>Login with OTP | MANDACARES</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #1b1140;
      font-family: 'Poppins', sans-serif;
      color: #000000ff;
    }

    .otp-card {
      background-color: #ffffff;
      border: none;
      border-radius: 16px;
      max-width: 420px;
      width: 100%;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .otp-card h3 {
      color: #0b0a0fff;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .form-label {
      color: #000000ff;
      font-weight: 500;
    }

    .form-control {
      background-color: transparent;
      border: 1.5px solid #000000ff;
      color: #fffdfdff;
      border-radius: 10px;
      padding: 10px;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    .form-control:focus {
      border-color: #c5b3ff;
      box-shadow: 0 0 6px rgba(165, 139, 255, 0.4);
    }

    .btn-primary {
      background-color: #a58bff;
      border: none;
      border-radius: 25px;
      padding: 10px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #b69bff;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(165, 139, 255, 0.4);
    }

    .alert-box {
      display: none;
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #ffffff;
      color: #ff3c3c;
      border: 1px solid #ff3c3c;
      padding: 12px 20px;
      border-radius: 8px;
      font-family: 'Poppins', sans-serif;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      z-index: 9999;
      min-width: 300px;
      text-align: center;
      font-weight: 500;
    }

    .alert-close {
      float: right;
      font-weight: bold;
      cursor: pointer;
      margin-left: 10px;
      color: #ff3c3c;
    }

    .back-home {
      color: #a58bff;
      font-size: 0.9rem;
      text-decoration: none;
    }

    .back-home:hover {
      color: #ffffff;
      text-decoration: underline;
    }
  </style>
</head>

<body class="d-flex justify-content-center align-items-center min-vh-100">

  <div class="otp-card p-5 text-center">
    <a href="index.php">
      <img src="images/MANDA-cares.png" alt="MANDACARES Logo" class="mb-3" style="max-height: 80px; object-fit: contain;">
    </a>

    <h3 class="mb-3">Login with OTP</h3>
    <p class="text-dark mb-4" style="font-size: 0.9rem;">Enter your phone number to receive a one-time password</p>

    <!-- ERROR MESSAGE ALERT -->
    <?php
      $message = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
      if ($message):
    ?>
      <div class="alert-box" id="alertBox">
        <span class="alert-close" onclick="closeAlert()">&times;</span>
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST">
      <div class="mb-4 text-start">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone" class="form-control" placeholder="09XXXXXXXXX" required>
      </div>
      <button type="submit" class="btn btn-primary w-100 mb-3">Get OTP</button>
    </form>

    <a href="login.php" class="back-home">← Back to Login</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Show and auto-hide alert box
    window.onload = function() {
      const alertBox = document.getElementById("alertBox");
      if (alertBox) {
        alertBox.style.display = "block";
        setTimeout(() => { alertBox.style.display = "none"; }, 5000);
      }
    };
    function closeAlert() {
      const alertBox = document.getElementById("alertBox");
      alertBox.style.display = "none";
    }
  </script>
</body>
</html>
