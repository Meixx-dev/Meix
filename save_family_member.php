<?php
ob_start();
session_start();
include('connect.php'); // your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get POST data safely
    $head_id       = intval($_POST['head_id']);
    $household_id  = htmlspecialchars($_POST['HHID']);
    $firstname     = htmlspecialchars($_POST['firstname']);
    $middlename    = isset($_POST['middlename']) ? htmlspecialchars($_POST['middlename']) : NULL;
    $lastname      = htmlspecialchars($_POST['lastname']);
    $age           = intval($_POST['age']);
    $sex           = htmlspecialchars($_POST['sex']);
    $birth         = $_POST['birth'];
    $address       = htmlspecialchars($_POST['address']);
    $email         = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $phone         = htmlspecialchars($_POST['number']);
    $role_in_family= htmlspecialchars($_POST['role_in_family']);
        $head_id= htmlspecialchars($_POST['ID']);

    // Handle photo upload or captured photo
    $photoPath = 'images/noimage.png'; // default photo
    if (!empty($_FILES['photo']['name'])) {
        $fileTmp  = $_FILES['photo']['tmp_name'];
        $fileName = time() . '_' . basename($_FILES['photo']['name']);
        $filePath = 'uploads/family_members/' . $fileName;

        if (move_uploaded_file($fileTmp, $filePath)) {
            $photoPath = $filePath;
        }
    } elseif (!empty($_POST['captured_photo'])) {
        // captured_photo is a base64 string
        $capturedData = $_POST['captured_photo'];
        $capturedData = str_replace('data:image/png;base64,', '', $capturedData);
        $capturedData = str_replace(' ', '+', $capturedData);
        $imageData = base64_decode($capturedData);
        $fileName = 'uploads/family_members/' . time() . '_captured.png';
        file_put_contents($fileName, $imageData);
        $photoPath = $fileName;
    }

    // Insert into database
    $stmt = $connectDB->prepare("INSERT INTO tbl_family_members 
        (head_id, household_id, firstname, middlename, lastname, age, sex, birth, address, email, phone, role_in_family, photo) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssisssssss", 
        $head_id, $household_id, $firstname, $middlename, $lastname, $age, $sex, $birth, $address, $email, $phone, $role_in_family, $photoPath
    );

    if ($stmt->execute()) {
        header("Location: view_bhw.php?id=$head_id&e=Family member added successfully");
        exit();
    } else {
        die("Error saving family member: " . $stmt->error);
    }
} else {
    die("Invalid request method.");
}
?>
