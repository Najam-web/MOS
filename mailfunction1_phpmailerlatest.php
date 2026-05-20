<?php 
session_start();
error_reporting(0);
ob_start();
include_once("lib/database.php");

// Database connection
$conn = new mysqli('localhost', 'mos', 'oWZAbAd(iucN', 'mos');

// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if(isset($_POST['btnsubmit'])) {
    $to = "sales@matterofspace.in";  // Change recipient if needed
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phoneno = $_POST['phoneno'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    // Generate OTP
    $otp = rand(1000, 9999);
    $mobile = '91' . $phoneno;

    // Insert OTP into database
    $mysql = "INSERT INTO tbl_otp (name, email, location, phone, otp) VALUES 
              ('$name', '$email', '$address', '$phoneno', '$otp')";
    
    $query = mysqli_query($conn, $mysql);
    
    if($query) {
        // Send OTP via SMS
        
        //comment
        // $url = "https://www.smsgatewayhub.com/api/mt/SendSMS?APIKey=ONwOiqiPbk6qm5WedEUajg&senderid=MOSOTP&channel=2&DCS=0&flashsms=0&number=" . $phoneno . "&text=Your%20OTP%20Verification%20Code%20Is%20" . $otp . "%20do%20not%20share%20it%20with%20any%20body.%20Regards-%20Matter%20Of%20Space%20Pvt.%20Ltd.&route=1";
        
        // $_SESSION['otp'] = $otp;
        // $ch = curl_init();
        // curl_setopt($ch, CURLOPT_URL, $url);
        // curl_setopt($ch, CURLOPT_HEADER, 0);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // curl_exec($ch);
        // curl_close($ch);
        //comment ends

        // Email content
        $subject = "MOS Enquiry";
        $from = "sales@matterofspace.in";
        
        $messages = '<html>
        <head>
        <title>Estimate via MOS</title>
        </head>
        <body>
        <h3>Estimate via MOS</h3>
        <table border="1">
        <tr><td>Name</td><td>'.$name.'</td></tr>
        <tr><td>Email</td><td>'.$email.'</td></tr>
        <tr><td>Phone No</td><td>'.$phoneno.'</td></tr>
        <tr><td>Address</td><td>'.$address.'</td></tr>
        <tr><td>Message</td><td>'.$message.'</td></tr>
        </table>
        <br/><br/>
        <strong>Thanks & Regards<br/>'.$name.'</strong>
        </body>
        </html>';

        // Send Email Using PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            // $mail->Host = 'mail.matterofspace.in';  // Your SMTP Host
            // $mail->SMTPAuth = true;
            // $mail->Username = 'sales@matterofspace.in'; // Your email
            // $mail->Password = 'your-email-password'; // Your email password
            // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            // $mail->Port = 587;
            
            $mail->Host = 'smtp.gmail.com';  // Your SMTP Host
            $mail->SMTPAuth = true;
            $mail->Username = 'sales@matterofspace.in'; // Your email
            $mail->Password = 'ptkucrqxvmccmcyg'; // Your email password
            // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            // Sender & Recipients
            $mail->setFrom($from, 'Matter Of Space');
            $mail->addAddress($to);
            $mail->addCC('sales@matterofspace.in');  // Add CC

            // Email format
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $messages;

            // Send mail
            if ($mail->send()) {
                echo "Mail sent successfully!";
            } else {
                echo "Mail sending failed!";
            }
        } catch (Exception $e) {
            echo "Mail Error: " . $mail->ErrorInfo;
        }

        exit(0);
    } else {
        echo "Something went wrong, please try again!";
    }
}
?>
