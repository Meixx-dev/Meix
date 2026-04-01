   <?php 

 $Dtype=$_POST['Dtype'];

 if ($Dtype == 'E-wallet') {

	$msg = "You have choosen E-wallet donation";
    header("location:Ewallet_Info.php?Dtype=$Dtype");

 }else if ($Dtype == 'Cash') {

	$msg = "You have choosen E-wallet donation";
    header("location:Cash_Info.php?Dtype=$Dtype");

 }  else{
    header("location:Goods_Info.php?Dtype=$Dtype");

 }    

   ?>