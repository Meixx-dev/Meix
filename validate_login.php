<?php 
ob_start(); 
session_start(); 
include("connect.php");
require 'vendor/autoload.php';
use \Mailjet\Resources;

$email = $_POST['email'];
$password = $_POST['password'];

$sqlUsr = "SELECT * FROM `tbl_users` WHERE Email = '$email'";
$resultUsr = $connectDB->query($sqlUsr);  

if ($resultUsr->num_rows > 0) {  
    $row_dataUsr = $resultUsr->fetch_assoc();

    $User_ID = $row_dataUsr['id'];
    $User_Type = $row_dataUsr['user_type'];
    $Fullname = $row_dataUsr['firstname'];
    $Email = $row_dataUsr['email'];     
    $Address = $row_dataUsr['purok'];
    $Status = $row_dataUsr['active_status'];
    $HashedPassword = $row_dataUsr['password'];
    $Purok   = $row_dataUsr['purok']; 

    // Verify password
    if (password_verify($password, $HashedPassword)) { 

        $_SESSION['session_ID'] = $User_ID;
        $_SESSION['session_type'] = $User_Type;
        $_SESSION['session_Address'] = $Address;
        $_SESSION['session_Name'] = $Fullname; 
        $_SESSION['session_Status'] = $Status; 
        $_SESSION['session_Email'] = $Email;
        $_SESSION['session_purok']  = $Purok; 

        // === If user type is 1 or 3, go directly ===
        if ($User_Type == '1') {
            header("Location: index1.php");
            exit;
        } else if ($User_Type == '3') {
            header("Location: index3.php");
            exit;
        }

        // === If user type is 2, send OTP ===
        if ($User_Type == '2') {
            // Mailjet credentials
            $apiKey = 'b86f926cb9f9281c596a8a1ee27b5fe8';
            $apiSecret = '4d40f588100bd373e1fe991f5908e669';

            // Generate 6-digit OTP
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;  // store temporarily

            // Initialize Mailjet
            $mj = new \Mailjet\Client($apiKey, $apiSecret, true, ['version' => 'v3.1']);
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => "sadiangabay.joash@gmail.com",
                            'Name' => "MANDACARES"
                        ],
                        'To' => [
                            [
                                'Email' => $Email,
                                'Name' => $Fullname
                            ]
                        ],
                        'Subject' => "Your Login OTP Code",
                        'TextPart' => "Your OTP code is $otp",
                        'HTMLPart' => "<h3>Hi $Fullname,</h3><p>Your OTP code is <b>$otp</b>.</p><p>This code will expire in 5 minutes.</p>"
                    ]
                ]
            ];

            // Send email
            $response = $mj->post(Resources::$Email, ['body' => $body]);

            if ($response->success()) {
                header("Location: otp2.php");
                exit;
            } else {
                $msg = "OTP sending failed. Please try again later.";
                header("Location: login.php?e=$msg");
                exit;
            }
        }

    } else {
        $msg = "Username and password did not match";
        header("Location: login.php?e=$msg");
        exit;
    }   
} else {
    $msg = "Username does not exist";
    header("Location: login.php?e=$msg");
    exit;
}
?>
