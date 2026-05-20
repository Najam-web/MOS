<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); // ✅ Show ALL types of errors
ob_start();

$previousMessageID = isset($_SESSION['message_id']) ? $_SESSION['message_id'] : null;
$messageID = null;

// Generate a new Message-ID for a new email
if (!$previousMessageID) {
    $messageID = "<" . uniqid() . "@matterofspace.in>";
    $_SESSION['message_id'] = $messageID; // Store the new Message-ID for future replies
} else {
    $messageID = "<" . uniqid() . "@matterofspace.in>"; // For the new email, generate a new unique ID
}

$secretKey = "6Lf92AkrAAAAAOCOoTKOmoSihv1G8YfbfA_C7ZOz";
$captchaResponse = $_POST['g-recaptcha-response'] ?? '';
$clientIP = $_SERVER['REMOTE_ADDR'];

// Verify CAPTCHA
$verifyURL = "https://www.google.com/recaptcha/api/siteverify";
$response = file_get_contents($verifyURL . "?secret={$secretKey}&response={$captchaResponse}&remoteip={$clientIP}");
$responseData = json_decode($response, true);

if (!$responseData["success"]) {
    $_SESSION['error'] = "Captcha validation failed. Please try again.";
    $redirectBack = $_SERVER['HTTP_REFERER'] ?? 'https://www.matterofspace.in/';
    header("Location: $redirectBack");
    exit();
}

if (!isset($_POST['btn-estimate'])) {
    $redirectBack = $_SERVER['HTTP_REFERER'] ?? 'https://www.matterofspace.in/';
    header("Location: $redirectBack");
    exit();
}

// Check if at least one checkbox group has a value
$checkboxGroups = [
    'Outer', 'hardware', 'living', 'kitchen', 'bedroom2',
    'bedroom', 'bedroom3', 'bedroom4', 'Others', 'electrical', 'Paint'
];

$selected = false;

foreach ($checkboxGroups as $group) {
    if (!empty($_POST[$group]) && is_array($_POST[$group])) {
        $selected = true;
        break;
    }
}

// If no checkbox is selected, redirect back
if (!$selected) {
    $_SESSION['error'] = 'Please select at least one option.';
    $redirectBack = $_SERVER['HTTP_REFERER'] ?? 'https://www.matterofspace.in/';
    header("Location: $redirectBack");
    exit();
}

include_once("lib/database.php");
if(isset($_POST['btn-estimate'])){
    $to = "mosd7300@gmail.com";
    $subject = "MOS Enquiry 2";
    $from = "sales@matterofspace.in";
    $Outer = implode(',', $_POST["Outer"] ?? []);
    $hardware = implode(',', $_POST["hardware"] ?? []);
    $living = implode(',', $_POST["living"] ?? []);
    $kitchen = implode(',', $_POST["kitchen"] ?? []);
    $bedroom2 = implode(',', $_POST["bedroom2"] ?? []);
    $bedroom = implode(',', $_POST["bedroom"] ?? []);
    $bedroom3 = implode(',', $_POST["bedroom3"] ?? []);
    $bedroom4 = implode(',', $_POST["bedroom4"] ?? []);
    $Others = implode(',', $_POST["Others"] ?? []);
    $electrical = implode(',', $_POST["electrical"] ?? []);
    $Paint = implode(',', $_POST["Paint"] ?? []);

    $message = '<html>
    <head>
    <title>Estimate for'.$_SESSION['name'].'</title>
    </head>
    <body>
    <h3> Estimate for '.$_SESSION['name'].'</h3>
    <table border="1">
    <tr><td>Outer</td><td>'.$Outer.' </td></tr>
    <tr><td>Hardware</td><td>'.$hardware.'</td></tr>
    <tr><td>Living</td><td>'.$living.'</td></tr>
    <tr><td>kitchen </td><td>'.$kitchen.'</td></tr>
    <tr><td>Berdoom1 </td><td>'.$bedroom2.'</td></tr>
    <tr><td>Berdoom2 </td><td>'.$bedroom.'</td></tr>
    <tr><td>Berdoom3 </td><td>'.$bedroom3.'</td></tr>
    <tr><td>Berdoom4 </td><td>'.$bedroom4.'</td></tr>
    <tr><td>Others </td><td>'.$Others.'</td></tr>
    <tr><td>Electrical </td><td>'.$electrical.'</td></tr>
    <tr><td>Paint </td><td>'.$Paint.'</td></tr>
    </table>
    <br/><br/><strong>Thanks & Regards<br/>'.$name.'</strong>
    </body>
    </html>';

    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: <'.$from.'>' . "\r\n";
    $headers .= 'Cc:sales@matterofspace.in' . "\r\n";

    // Add Message-ID, In-Reply-To, and References headers
    $headers .= "Message-ID: $messageID" . "\r\n"; // New Message-ID for the email
    $headers .= "In-Reply-To: " . ($previousMessageID ?: $messageID) . "\r\n"; // Reference previous Message-ID if replying
    $headers .= "References: " . ($previousMessageID ?: $messageID) . "\r\n"; // Reference previous Message-ID if replying

    $sendmail = mail($to, $subject, $message, $headers);
    if($sendmail){
        header("Location:https://www.matterofspace.in/thank-you/");
    } else {
        echo "Try again!";
    }
}
?>
