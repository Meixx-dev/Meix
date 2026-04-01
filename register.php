<?php include ('header.php'); ?>
<body class="bg-dark">


    <div class="sufee-login d-flex align-content-center flex-wrap">
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Resident Registration</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body { background: #f8f9fa; }
    .card { border-radius: 12px; margin-top: 20px; }
    .form-section { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 10px; background: #fff; }
    .form-section h5 { margin-bottom: 15px; font-weight: bold; color: #007bff; }
  </style>
</head>
<body>
<div class="container">
    <h2>Registration Form</h2>
  
</div>
</body>
</div>


<script>
function validatePassword() {
  let pass = document.getElementById("password").value;
  let confirm = document.getElementById("confirm_password").value;
  if (pass !== confirm) {
    alert("Passwords do not match!");
    return false;
  }
  return true;
}
</script>

    </div>


    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
  function validatePasswords() {
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;
    const errorMsg = document.getElementById("error_msg");

    if (password !== confirmPassword) {
      errorMsg.textContent = "Passwords do not match.";
      return false; // prevent form submission
    }

    return true; // allow form submission
  }
</script>
<script>
  // Show the alert box if it exists
  window.onload = function() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) {
      alertBox.style.display = "block";
      setTimeout(() => {
        alertBox.style.display = "none";
      }, 5000); // Auto hide after 5 seconds
    }
  };

  function closeAlert() {
    var alertBox = document.getElementById("alertBox");
    alertBox.style.display = "none";
  }
</script>
<style>
    .alert-box {
      display: none;
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      background-color:rgb(255, 255, 255);
      color:rgb(56, 253, 7);
      border: 1px solid #f5c6cb;
      padding: 15px 20px;
      border-radius: 8px;
      font-family: Arial, sans-serif;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      z-index: 9999;
      min-width: 300px;
      text-align: center;
    }

    .alert-close {
      float: right;
      font-weight: bold;
      cursor: pointer;
      margin-left: 15px;
    }

    .container { width: 80%; margin: 20px auto; background: #fff; padding: 20px;
            border-radius: 8px; box-shadow: 0px 4px 10px rgba(0,0,0,0.1);}
        h2 { text-align: center; }
        h3 { margin-top: 30px; }
        label { font-weight: bold; display: block; margin-top: 10px;}
        input, select { width: 100%; padding: 8px; margin: 5px 0; border: 1px solid #ccc; border-radius: 4px;}
        button { margin-top: 20px; background: #007bff; color: #fff; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;}
        button:hover { background: #0056b3; }
  </style>
</body>

</html>
