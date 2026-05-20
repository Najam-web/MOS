<?php
session_start();

function sendOTP($mobileNumber, $otp) {
    $apiKey = 'ONwOiqiPbk6qm5WedEUajg';  // Replace with your actual API key
    $senderID = 'MOSOTP';  // Replace with your sender ID
    $route = '31';  // Adjust route as necessary
    $message = urlencode("Your OTP is: $otp");

    $url = "https://www.smsgatewayhub.com/api/mt/SendSMS?APIKey=$apiKey&senderid=$senderID&channel=$route&DCS=0&flashsms=0&number=$mobileNumber&text=$message&route=1";

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        $error_msg = 'Error: ' . curl_error($curl);
        curl_close($curl);
        return $error_msg;
    }

    curl_close($curl);
    return $response;
}

if (isset($_POST['phone'])) {
    $mobileNumber = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $otp = rand(100000, 999999);

    $_SESSION['otp'] = $otp;

    $response = sendOTP($mobileNumber, $otp);

    echo (strpos($response, 'Error:') === false) ? 'OTP sent successfully.' : 'Failed to send OTP: ' . $response;
}
?>
