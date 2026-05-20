<?php 
session_start();
error_reporting(E_ALL);
ob_start();
include_once("lib/database.php");

$conn = new mysqli('localhost', 'mos', 'oWZAbAd(iucN', 'mos');

if(isset($_POST['btnsubmit'])) {
    $to = "ashok@dreamvision.in";
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phoneno = trim($_POST['phoneno']);
    $address = trim($_POST['address']);
    $message = trim($_POST['message']);

    $otp = rand(1000, 9999);

    $sql = "INSERT INTO tbl_otp (name, email, location, phone, otp) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $address, $phoneno, $otp);
    $query = $stmt->execute();

    if($query) {
        $_SESSION['otp'] = $otp;

        // Send SMS (Make sure SMS API is working)
        $sms_url = "https://www.smsgatewayhub.com/api/mt/SendSMS?APIKey=ONwOiqiPbk6qm5WedEUajg&senderid=MOSOTP&channel=2&DCS=0&flashsms=0&number=$phoneno&text=Your%20OTP%20is%20$otp.%20Do%20not%20share%20it.%20-Matter%20Of%20Space&route=1";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $sms_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_exec($ch);
        curl_close($ch);

        // Prepare Email
        $subject = "MOS Enquiry";
        $from = "sales@matterofspace.in";
        
        $email_body = "
        <html>
        <head>
            <title>Estimate via MOS</title>
        </head>
        <body>
            <h3>Estimate via MOS</h3>
            <table border='1'>
                <tr><td>Name</td><td>$name</td></tr>
                <tr><td>Email</td><td>$email</td></tr>
                <tr><td>Phone No</td><td>$phoneno</td></tr>
                <tr><td>Address</td><td>$address</td></tr>
                <tr><td>Message</td><td>$message</td></tr>
            </table>
            <br/><br/>
            <strong>Thanks & Regards,<br/>$name</strong>
        </body>
        </html>";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: Matter Of Space <$from>" . "\r\n";
        $headers .= "Reply-To: $email" . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        if(mail($to, $subject, $email_body, $headers)) {
            echo "Mail sent successfully!";
        } else {
            echo "Mail sending failed!";
        }

        header("Location: https://www.matterofspace.in/verifyotp/");
        exit();
    } else {
        echo "Something went wrong, please try again!";
    }
}
?>