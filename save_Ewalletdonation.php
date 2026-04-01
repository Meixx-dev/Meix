<?php include("connect.php"); // connection
// Set the timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

// Get the current date and time in the specified format
$current_date_time = date('F j, Y - ga');

	
	$Dinfo = $_POST['Dinfo'];
    $Reference = $_POST['Reference'];
    $Dtype = 'E-wallet';
    $fileinfo=PATHINFO($_FILES["photo"]["name"]);

	if (empty($fileinfo['filename'])){
		$location = "";
	}
	else{
		$newFilename=$fileinfo['filename'] ."_". time() . "." . $fileinfo['extension'];
		move_uploaded_file($_FILES["photo"]["tmp_name"],"upload/" . $newFilename);
		$location="upload/" . $newFilename;
	}
	
  $addData = "INSERT INTO `tbl_donation`(`Donation_ID`, `Donation_Type`, `Donation_Reference`, `Donation_Amount`, `Donation_AmountSpent`, `Donation_Proof`
  , `Donation_ProofSpent`, `Donation_Purpose`, `Donor_Name`, `Donation_Time`) 
  VALUES('','$Dtype','$Reference','','','$location','','','$Dinfo`','$current_date_time')";
	 	  
		   if($connectDB->query($addData)){		
					
			$msg = "Donation has been sent, wait for the admin to review donation";
			header("location:Donate.php?e=$msg");
		}else {
		$msg = "Failed to add donation";
		header("location:Donate.php?e=$msg");

	}
 

 ?>


	


	
	
	
	
	
	
	
	
	 
		

	
	
	
	
	
	
	 
		
