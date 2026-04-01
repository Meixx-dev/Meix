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

    $ID = $_POST['ID'];
	$location = $_POST['location'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $status = $_POST['status'];


	
  $addData = "UPDATE `tbl_emergency` SET Emergency_Location='$location', Emergency_Type='$type', Emergency_Description='$description', Emergency_Status='$status' WHERE Emergency_ID='$ID'";
	 	  
		   if($connectDB->query($addData)){		
			
		
			$msg = "Successfully edit Emergency Response";
			header("location:ErInfo.php?e=$msg");
		}else {
		$msg = "Failed to edit Emergency Response";
		header("location:ErInfo.php?e=$msg");

	}
 

 ?>


	


	
	
	
	
	
	
	
	
	 
		

	
	
	
	
	
	
	 
		
