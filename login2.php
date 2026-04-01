<?php include('header.php'); ?>
<body style="background-color: #0f0a24; font-family: 'Poppins', sans-serif;">

<div class="sufee-login d-flex align-content-center flex-wrap min-vh-100">
  <div class="container">
    <div class="login-content mx-auto text-center">

      <!-- Error Alert -->
      <?php
        $message = isset($_GET['e']) ? htmlspecialchars($_GET['e']) : '';
        if ($message):
      ?>
      <div class="alert-box" id="alertBox">
        <span class="alert-close" onclick="closeAlert()">&times;</span>
        <?php echo $message; ?>
      </div>
      <?php endif; ?>

      <!-- Login Card -->
      <div class="login-form p-4 rounded-4 shadow-lg mx-auto" style="max-width: 380px; background-color: #fff;">
        <div class="login-logo mb-3">
          <a href="index.php">
            <img class="align-content" src="images/MANDA-cares.png" alt="MANDACARES Logo"
                 style="max-height: 90px; object-fit: contain;">
          </a>
        </div>

        <!-- LOGIN FORM -->
        <form action="validate_login.php" id="loginForm" method="POST">
          <div class="form-group mb-3 text-start">
            <label class="text-dark">Email address</label>
            <input type="email" class="form-control text-dark bg-transparent border-secondary" name="email" placeholder="Enter your email" required>
          </div>
          
          <div class="form-group mb-4 text-start">
            <label class="text-dark">Password</label>
            <input type="password" class="form-control text-dark bg-transparent border-secondary" name="password" placeholder="Enter your password" required>
          </div>

          <button type="submit" class="btn w-100 py-2 fw-semibold text-light" 
                  style="background-color: #a58bff; border: none; border-radius: 25px;">
            Sign in
          </button>

          <!-- Extra buttons -->
          <div class="mt-4 d-flex justify-content-between gap-2 flex-wrap">
            <button type="button" class="btn py-2 fw-semibold text-light w-100"
                style="background-color: #6c6c6c; border: none; border-radius: 25px;"
                onclick="history.back()">
                Return
            </button>

            <button type="button" class="btn py-2 fw-semibold text-light w-100"
                style="background-color: #6c6c6c; border: none; border-radius: 25px;"
                onclick="window.location.href='res_login.php'">
                Resident Login
            </button>

            <button type="button" class="btn py-2 fw-semibold text-light w-100"
                style="background-color: #6c6c6c; border: none; border-radius: 25px;"
                onclick="window.location.href='bhw_login.php'">
                BHW Login
            </button>
          </div>

          <p id="Terms" style="color:black" class="mt-3">By logging in, you agree with the <a href="terms.php" style="color:blue">Terms & Conditions</a></p>
        </form>
      </div>

    </div>
  </div>
</div>

<!-- Scripts -->
<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/popper.js/dist/umd/popper.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
  window.onload = function() {
    const alertBox = document.getElementById("alertBox");
    if (alertBox) {
      alertBox.style.display = "block";
      setTimeout(() => alertBox.style.display = "none", 5000);
    }
  };
  function closeAlert() {
    const alertBox = document.getElementById("alertBox");
    if (alertBox) alertBox.style.display = "none";
  }
</script>

<style>
  #Terms { font-size: 12px; }
  .alert-box {
    display: none;
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #ffffff;
    color: #1b1140;
    border: 1px solid #1b1140;
    padding: 12px 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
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
    color: #1b1140;
  }
  .form-control {
    border-radius: 10px;
    border-width: 1.5px;
  }
  .form-control:focus {
    border-color: #a58bff;
    box-shadow: 0 0 0 0.2rem rgba(165,139,255,0.2);
  }
  .btn:hover {
    background-color: #9378ff;
    transition: all 0.3s ease;
  }
</style>
</body>
</html>
