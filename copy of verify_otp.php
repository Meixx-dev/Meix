verify_otp.php:


<?php
include "connect.php";
date_default_timezone_set('Asia/Manila');

$phone = $_GET['phone'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = $_POST['phone'];
    $otp   = $_POST['otp'];

    $stmt = $connectDB->prepare("SELECT id FROM otp_verification WHERE phone = ? AND otp_code = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("ss", $phone, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $update = $connectDB->prepare("UPDATE otp_verification SET is_verified = 1 WHERE id = ?");
        $update->bind_param("i", $row['id']);
        $update->execute();
        $success = "✅ OTP Verified Successfully!";
           header("Location: index2.php");
    } else {
        $error = "❌ Invalid OTP. Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify OTP | MANDACARES</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #1b1140;
      font-family: 'Poppins', sans-serif;
      color: #000000ff;
    }

    .otp-card {
      background-color: #ffffffff;
      border: none;
      border-radius: 16px;
      max-width: 420px;
      width: 100%;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .otp-card h3 {
      color: #a58bff;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .form-label {
      color: #fff;
      font-weight: 500;
    }

    .form-control {
      background-color: transparent;
      border: 1.5px solid #a58bff;
      color: #fff;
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

    .alert-success-box {
      display: none;
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #ffffff;
      color: #00c37a;
      border: 1px solid #00c37a;
      padding: 12px 20px;
      border-radius: 8px;
      font-family: 'Poppins', sans-serif;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      z-index: 9999;
      min-width: 300px;
      text-align: center;
      font-weight: 500;
    }

    .alert-success-close {
      float: right;
      font-weight: bold;
      cursor: pointer;
      margin-left: 10px;
      color: #00c37a;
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

    <h3 class="mb-3">Verify OTP</h3>
    <p class="text-dark mb-4" style="font-size: 0.9rem;">Enter the 6-digit code sent to your phone</p>

    <!-- ALERT MESSAGE (ERROR) -->
    <?php
      $message = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
      if ($message):
    ?>
      <div class="alert-box" id="alertBox">
        <span class="alert-close" onclick="closeAlert()">&times;</span>
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <!-- ALERT MESSAGE (SUCCESS) -->
    <?php
      $success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
      if ($success):
    ?>
      <div class="alert-success-box" id="alertSuccessBox">
        <span class="alert-success-close" onclick="closeSuccessAlert()">&times;</span>
        <?php echo $success; ?>
      </div>
    <?php endif; ?>

    <!-- VERIFY FORM -->
    <form method="POST">
      <input type="hidden" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
      <div class="mb-4 text-start">
        <label class="form-label">OTP Code</label>
        <input type="text" name="otp" class="form-control" placeholder="Enter your 6-digit code" maxlength="6" required>
      </div>
      <button type="submit" class="btn btn-primary w-100 mb-3">Verify OTP</button>
    </form>

    <a href="login_otp.php" class="back-home">← Back to Phone Login</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Show and auto-hide alerts
    window.onload = function() {
      const alertBox = document.getElementById("alertBox");
      const alertSuccessBox = document.getElementById("alertSuccessBox");

      if (alertBox) {
        alertBox.style.display = "block";
        setTimeout(() => { alertBox.style.display = "none"; }, 5000);
      }
      if (alertSuccessBox) {
        alertSuccessBox.style.display = "block";
        setTimeout(() => { alertSuccessBox.style.display = "none"; }, 5000);
      }
    };

    function closeAlert() {
      const alertBox = document.getElementById("alertBox");
      alertBox.style.display = "none";
    }

    function closeSuccessAlert() {
      const alertSuccessBox = document.getElementById("alertSuccessBox");
      alertSuccessBox.style.display = "none";
    }
  </script>
</body>
</html>
