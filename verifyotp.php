<?php 
/*$conn = new mysqli('localhost','mos','oWZAbAd(iucN','mos');
if(isset($_POST['OtpBtn'])){
	   $otp = $_POST['otp'];	
	   $checkvalue = mysqli_query($conn,"SELECT * FROM tbl_otp WHERE otp='".$otp."' AND veryfy='0' ORDER BY id DESC");		
	   $existDb =mysqli_num_rows($checkvalue); 	
	   if($existDb > 0){
	   $qry=mysqli_fetch_array($checkvalue);	   
	   $mob = base64_encode(trim($qry['phone']));		
	   $mysql = '';		
	   $mysql .= ' UPDATE tbl_otp SET veryfy=1';		
	   $mysql .= " WHERE otp='".$otp."'";		
	   $req = mysqli_query($conn,$mysql);		
	   if($req){			
	   header("Location:https://www.matterofspace.in/estimate-calculator-step2/?otp='".$mob."'");		
	   }
	}else{
		echo '<script>alert("Invalid Your OTP?");		
		window.location.href="https://www.matterofspace.in/verifyotp/";</script>';
	}
	
}
*/

session_start();
if (isset($_POST['otp'])) {
    $inputOTP = filter_var($_POST['otp'], FILTER_SANITIZE_STRING);
    if ($inputOTP == $_SESSION['otp']) {
       header("Location:https://www.matterofspace.in/estimate-calculator-step2");	
    } else {
       echo '<script>alert("Invalid Your OTP?");		
		window.location.href="https://www.matterofspace.in/verifyotp/";</script>';
    }
}

?>