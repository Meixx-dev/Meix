<?php 
ob_start(); 
session_start(); 
include("connect.php");
require 'vendor/autoload.php';
use \Mailjet\Resources;

// Get submitted password
$password = $_POST['password'];

// Secure prepared statement
$stmt = $connectDB->prepare("SELECT * FROM tbl_users WHERE res_passcode = ?");
$stmt->bind_param("s", $password);
$stmt->execute();
$resultUsr = $stmt->get_result();

// Check if user exists
if ($resultUsr->num_rows > 0) {  
    $row = $resultUsr->fetch_assoc();

    $User_ID = $row['id'];
    $User_Type = $row['user_type'];
    $Fullname = $row['firstname'];
    $Email = $row['email'];     
    $Address = $row['purok'];
    $Status = $row['active_status'];
    $HashedPassword = $row['password'];
     $Purok = $row['purok'];   // stored hashed password

    // If you are using hashed passwords:
    // if (!password_verify($password, $HashedPassword)) {
    //     header("Location: login.php?e=Invalid password");
    //     exit;
    // }

    // Save session
    $_SESSION['session_ID'] = $User_ID;
    $_SESSION['session_type'] = $User_Type;
    $_SESSION['session_Address'] = $Address;
    $_SESSION['session_Name'] = $Fullname; 
    $_SESSION['session_Status'] = $Status; 
    $_SESSION['session_Email'] = $Email;
    $_SESSION['session_purok']  = $Purok; 
    ;

    // Redirect based on user type
    if ($User_Type == '2') {
        header("Location: index2.php");
        exit;
    } else if($User_Type == '3') {
        header("Location: index3.php");
        exit;
    }
    else {
        header("Location: res_login.php?e=You are not a resident");
        exit;
    }
}else if($password == 'adminadmin') {
       $msg = "Login as Admin";
        header("Location: login.php?e=$msg");
        exit;
} else {
    $msg = "Invalid passcode";
    header("Location: res_login.php?e=$msg");
    exit;
}
?>
