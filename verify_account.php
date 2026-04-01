<?php include("connect.php"); // connection
date_default_timezone_set('Asia/Manila');
$dateToday = date('F d, Y-  h:i a');


	$User_ID = $_GET['User_ID'];

	
	
  $addData = "UPDATE `tbl_users` SET Active_Status='Active' WHERE User_ID='$User_ID'";
	 
	  
	if($connectDB->query($addData)){

		$msg = "Resident $User_ID was successfully verified.";
		header("location:AccountVerify.php?e=$msg");
	}else {
        $msg = "Resident $User_ID verification failed.";
		header("location:AccountVerify.php?e=$msg");

	}
 

 ?>
