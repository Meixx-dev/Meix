<?php include("connect.php"); // connection
// Set the timezone to Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

// Get the current date and time in the specified format
$current_date_time = date('F j, Y - g:i a');

  // AUTO GENERATE ID
	function genRanNum($length) {
		$result = '';
		for($i = 0; $i < $length; $i++) {
			$result .= mt_rand(0, 9); 
		}
		return $result;
	}

	
	$location1 = $_POST['location'];
	$emergencyType = $_POST['emergencyType'];
	$description= $_POST['description'];
	$status= 'Ongoing';		
	$detail= "$emergencyType at $location - $description";
	
	$fileinfo=PATHINFO($_FILES["photo"]["name"]);

	if (empty($fileinfo['filename'])){
		$location = "";
	}
	else{
		$newFilename=$fileinfo['filename'] ."_". time() . "." . $fileinfo['extension'];
		move_uploaded_file($_FILES["photo"]["tmp_name"],"upload/" . $newFilename);
		$location="upload/" . $newFilename;
	}

  $addData = "INSERT INTO `tbl_emergency`(`Emergency_ID`, `Emergency_Location`, `Emergency_Type`, `Emergency_Description`,`Date`,`Emergency_Status`,`photo`) 
  VALUES('','$location1','$emergencyType','$description','$current_date_time','$status','$location')";
	 	  
		   if($connectDB->query($addData)){		
			$notifQuery = "INSERT INTO `tbl_notification`(`Notf_ID`,`Notf_Type`,`Notf_Detail`,`Notf_Date`) 
			VALUES('','$emergencyType','$detail','$current_date_time')";
		
			$connectDB->query($notifQuery); // <-- execute the notification insert
		
			$msg = "Successfully posted an Emergency Response";
			header("location:EmergencyResponse.php?e=$msg");
		}else {
		$msg = "Failed to post Emergency Response";
		header("location:EmergencyResponse.php?e=$msg");

	}
 

 ?>


	


	
	
	
	
	
	
	
	
	 
		

	
	
	
	
	
	
	 
		
