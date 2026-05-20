<?php
session_start();

if(isset($_POST['mobile'])){

    $mobile = $_POST['mobile'];

    // Generate OTP
    $otp = rand(100000, 999999);

    $_SESSION['otp'] = $otp;

    // Your credentials
    $API_KEY = "ONwOiqiPbk6qm5WedEUajg";
    $SENDER  = "MOSOTP"; // from screenshot

    // ✅ EXACT TEMPLATE MATCH
    $message = "Your OTP Verification Code Is $otp do not share it with anybody. Regards- Matter Of Space Pvt. Ltd.";

    // ✅ REQUIRED IDs
    $TEMPLATE_ID = "1307162401932046590";
    $ENTITY_ID   = "1301162349327785528"; // get from DLT section

    $url = "https://www.smsgatewayhub.com/api/mt/SendSMS?" .
    "APIKey=$API_KEY&senderid=$SENDER&channel=2&DCS=0&flashsms=0" .
    "&number=91$mobile&text=" . urlencode($message) .
    "&route=4&EntityId=$ENTITY_ID&TemplateId=$TEMPLATE_ID";

    // Send request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    echo $response;
}
?>