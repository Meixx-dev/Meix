<?php
include('connect.php'); // your DB connection
session_start(); // make sure session is active
date_default_timezone_set('Asia/Manila'); // Always use PH time
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ✅ Get the logged-in resident ID from session
    if (!isset($_SESSION['session_ID'])) {
        die("<script>alert('Resident not logged in!'); window.location.href='login.php';</script>");
    }

    $resident_id = $_SESSION['session_ID']; 

    $location = $_POST['location'];
    $type = $_POST['emergencyType'];
    $description = $_POST['description'];
  $date = date('F j, Y - g:ia');
    $status = "Pending Verification";

    // ✅ Handle photo upload
   
	$fileinfo=PATHINFO($_FILES["photo"]["name"]);

	if (empty($fileinfo['filename'])){
		$location2 = "";
	}
	else{
		$newFilename=$fileinfo['filename'] ."_". time() . "." . $fileinfo['extension'];
		move_uploaded_file($_FILES["photo"]["tmp_name"],"upload/" . $newFilename);
		$location2="upload/" . $newFilename;
	}


    // ✅ Insert into tbl_res_emergency including Resident_ID
    $sql = "INSERT INTO tbl_res_emergency 
            (Resident_ID, Emergency_Location, Emergency_Type, Emergency_Description, Date, Emergency_Status, photo)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $connectDB->prepare($sql);
    $stmt->bind_param("issssss", $resident_id, $location, $type, $description, $date, $status, $location2);

    if ($stmt->execute()) {
        echo "<script>
                alert('Emergency submitted successfully. Waiting for admin verification.');
                window.location.href='res_AddEr.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $connectDB->close();
}
?>
