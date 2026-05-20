<?php 
session_start();
error_reporting(0);
ob_start();
include_once("lib/database.php");
if(isset($_POST['btn-estimate'])){
$to = "sales@matterofspace.in";
$subject = "Dreamvision Enquiry";
$from = "sales@matterofspace.in";
$Outer = implode(',',$_POST["Outer"]);
$hardware = implode(',',$_POST["hardware"]);
$living = implode(',',$_POST["living"]);
$kitchen = implode(',',$_POST["kitchen"]);
$bedroom2 = implode(',',$_POST["bedroom2"]);
$bedroom = implode(',',$_POST["bedroom"]);
$bedroom3 = implode(',',$_POST["bedroom3"]);
$bedroom4 = implode(',',$_POST["bedroom4"]);
$Others = implode(',',$_POST["Others"]);
$electrical = implode(',',$_POST["electrical"]);
$Paint = implode(',',$_POST["Paint"]);
$message ='<html>
<head>
<title>Estimate via Dreamvision</title>
</head>
<body>
<h3> Estimate via Dreamvision</h3>
<table border="1">
<tr>
<td>Outer</td>
<td>'.$Outer.' </td>
</tr>
<tr>
<td>Hardware</td>
<td>'.$hardware.'</td>
</tr>
<tr>
<td>Living</td>
<td>'.$living.'</td>
</tr>
<tr>
<td>kitchen </td>
<td>'.$kitchen.'</td>
</tr>
<tr>
<td>Berdoom1 </td>
<td>'.$bedroom2.'</td>
</tr>
<tr>
<td>Berdoom2 </td>
<td>'.$bedroom.'</td>
</tr>
<tr>
<td>Berdoom3 </td>
<td>'.$bedroom3.'</td>
</tr>
<tr>
<td>Berdoom4 </td>
<td>'.$bedroom4.'</td>
</tr>
<tr>
<td>Others </td>
<td>'.$Others.'</td>
</tr>
<tr>
<td>Electrical </td>
<td>'.$electrical.'</td>
</tr>
<tr>
<td>Paint </td>
<td>'.$Paint.'</td>
</tr>

<tr>
</table>
<br/>
<br/>
<strong>Thanks & Regards<br/>
'.$name.'  
</strong>
</body>
</html>
';
// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers
$headers .= 'From: <'.$from.'>' . "\r\n";
$headers .= 'Cc:sales@matterofspace.in' . "\r\n";

$sendmail = mail($to,$subject,$message,$headers);
if($sendmail){
    header("Location:https://www.matterofspace.in/thank-you/");
}else{
 echo "try again!!";  
}
}
?>