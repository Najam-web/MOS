<?php 
session_start();

$message_id = "<" . uniqid(time()) . "@matterofspace.in>";
$_SESSION['message_id'] = $message_id;
//text
error_reporting(0);
ob_start();
include_once("lib/database.php");
$conn = new mysqli('localhost','mos','vn[WUqZw%UV#','mos');
if(isset($_POST['btnsubmit'])){
    // Form inputs
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phoneno = $_POST['phoneno'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    $otp = rand(1000, 9999);
    $mobile = '91' . $phoneno;

    // Insert OTP into database
    $mysql = '';
    $mysql .= ' INSERT INTO tbl_otp SET ';
    $mysql .= ' name="' . $name . '"';
    $mysql .= ', email="' . $email . '"';
    $mysql .= ', location="' . $address . '"';
    $mysql .= ', phone="' . $phoneno . '"';
    $mysql .= ', otp="' . $otp . '"';

    $query = mysqli_query($conn, $mysql);
    if($query){
        // OTP sent via SMS
        $url = "https://www.smsgatewayhub.com/api/mt/SendSMS?APIKey=ONwOiqiPbk6qm5WedEUajg&senderid=MOSOTP&channel=2&DCS=0&flashsms=0&number=" . $phoneno . "&text=Your%20OTP%20Verification%20Code%20Is%20" . $otp . "%20do%20not%20share%20it%20with%20any%20body.%20Regards-%20Matter%20Of%20Space%20Pvt.%20Ltd.&route=1";
        $_SESSION['otp'] = $otp;
        
        //name from the form
        $_SESSION['name']=$name;
        //name part
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_exec($ch);
        curl_close($ch);

        // Redirect the user immediately
        
        //new change
        
        sendEmail($name, $email, $phoneno, $address, $message); // Call a function to handle email sending
        
        //change done
        
        header("Location: https://www.matterofspace.in/verifyotp/");
        exit(); // Ensure no further code is executed after the redirect

        // After redirection, send the email
        ignore_user_abort(true); // Allow the script to continue executing after the redirect
        // sendEmail($name, $email, $phoneno, $address, $message); // Call a function to handle email sending
    } else {
        echo "Something Went wrong please try again!!!!";
    }
}

// Function to handle email sending
function sendEmail($name, $email, $phoneno, $address, $message) {
    $to = "mosd7300@gmail.com";
    $subject = "MOS Enquiry 1";
    $from = "sales@matterofspace.in";

    $messages = '<html>
    <head>
    <title>Estimate via MOS</title>
    </head>
    <body>
    <h3>Estimate via MOS</h3>
    <table border="1">
    <tr>
    <td>Name</td>
    <td>' . $name . ' </td>
    </tr>
    <tr>
    <td>Email</td>
    <td>' . $email . '</td>
    </tr>
    <tr>
    <td>Phone No</td>
    <td>' . $phoneno . '</td>
    </tr>
    <tr>
    <td>Address </td>
    <td>' . $address . '</td>
    </tr>
    <tr>
    <td>Message </td>
    <td>' . $message . '</td>
    </tr>
    </table>
    <br/><br/>
    <strong>Thanks & Regards<br/>
    ' . $name . '  
    </strong>
    </body>
    </html>
    ';
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Matter Of Space <$from>" . "\r\n";
    $headers .= "CC: $from" . "\r\n"; // Sends a copy to sales
    $headers .= "X-Mailer: PHP/" . phpversion();
    $headers .= "Message-ID: $message_id\r\n";

    // Send email
    mail($to, $subject, $messages, $headers);
}
?>
