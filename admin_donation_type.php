   <?php 
 

 $Dtype=$_POST['Dtype'];

 if ($Dtype == 'Cash') {

	$msg = "You have choosen Cash donation";
    header("location:Cash_Donation.php?e=$msg");

 }     
 else{

	$msg = "You have choosen Goods donation";
    header("location:Goods_Donation.php?e=$msg");

 }     

   ?>