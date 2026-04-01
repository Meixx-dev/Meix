<?php include("connect.php"); // connection
// Set the timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

// Get the current date and time in the specified format
$current_date_time = date('F j, Y - ga');

  // AUTO GENERATE ID
	function genRanNum($length) {
		$result = '';
		for($i = 0; $i < $length; $i++) {
			$result .= mt_rand(0, 9); 
		}
		return $result;
	}

	
	$amount = $_POST['amount'];
    $Donation_ID = $_POST['Donation_ID'];
    
	
  $addData = "UPDATE `tbl_donation` SET Donation_Amount='$amount' Where Donation_ID='$Donation_ID'";
	 	  
		   if($connectDB->query($addData)){		
			
			$msg = "Successfully posted a donation";
			header("location:ReviewDonation.php?e=$msg");
		}else {
		$msg = "Failed to post donation";
		header("location:ReviewDonation.php?e=$msg");
	}
 

 ?>


	


	
	
	
	
	
	
	
	
	 
		

	
	
	
	
	
	
	 
		
