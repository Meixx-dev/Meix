   <?php 
 

 $Dtype=$_POST['Dtype'];

 if ($Dtype == 'E-wallet') {

	$msg = "You have choosen E-wallet donation";
    header("location:Ewallet_Donation.php?e=$msg");

 }     

   ?>