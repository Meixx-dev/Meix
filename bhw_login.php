<?php
session_start();

// ===============================
// PROCESS LOGIN WHEN FORM SUBMITTED
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Database connection
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "db_mms";

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get passcode from form
    $passcode = $_POST['passcode'] ?? '';

    if (empty($passcode)) {
        header("Location: bhw_login.php?e=Passcode is required");
        exit();
    }

    // Query: must match passcode AND user_type = 3 (BHW)
    $sql = "SELECT * FROM tbl_users WHERE res_passcode = ? AND user_type = 3";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $passcode);
    $stmt->execute();
    $result = $stmt->get_result();

    // If found → login success
    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        // ===============================
        // MATCHED TO index3.php SESSIONS
        // ===============================
        $_SESSION['session_ID']          = $user['id'];
        $_SESSION['session_Name']        = $user['fullname'];
        $_SESSION['session_type']        = $user['user_type']; 
        $_SESSION['session_Address']     = $user['address'];  // Added
        $_SESSION['session_Status']      = "Active";          // Must match index3.php

        header("Location: index3.php");
        exit();
    }

    // If passcode exists but wrong type
    else {

        // Check if passcode exists in ANY user_type
        $check = $conn->prepare("SELECT * FROM tbl_users WHERE res_passcode = ?");
        $check->bind_param("s", $passcode);
        $check->execute();
        $chk = $check->get_result();

        if ($chk->num_rows > 0) {
            header("Location: bhw_login.php?e=Unauthorized access. Not a BHW account.");
            exit();
        }

        // Passcode does not exist at all
        header("Location: bhw_login.php?e=Invalid passcode");
        exit();
    }
}
?>

<!-- ===============================
     LOGIN FORM DISPLAY
     =============================== -->

<!DOCTYPE html>
<html>
<head>
    <title>BHW Login</title>
</head>
<body>

<h2>BHW Login</h2>

<?php if(isset($_GET['e'])): ?>
    <p style="color:red;"><?php echo htmlspecialchars($_GET['e']); ?></p>
<?php endif; ?>

<form action="bhw_login.php" method="POST">
    <label>Passcode:</label>
    <input type="text" name="passcode" required>
    <br><br>
    <button type="submit">Login</button>
</form>

</body>
</html>
