<?php
session_start();

if(isset($_POST['otp'])){

    if($_POST['otp'] == $_SESSION['otp']){
        echo json_encode(["status" => "verified"]);
    } else {
        echo json_encode(["status" => "invalid"]);
    }
}
?>