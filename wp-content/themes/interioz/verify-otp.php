<?php
/*
 * Template Name: Verify Otp 
 
 */

get_header();?>
<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
<style>
* {
  box-sizing: border-box;
}
.cs-header--fixed:not([class$="-menu"]) .main-menu>li>a {
    color: #000!important;
}
.cs-socials__item a i {
    font-weight: 700;
    color: #000 !important;
}
body {
  background-color: #f1f1f1;
}
#regForm {
  background-color: #ffffff;
  margin: 100px auto;
  font-family: Raleway;
  padding: 40px;
  width: 70%;
  min-width: 300px;
}

h1 {
  text-align: center;  
}
.tab h3{font-size:18px;margin-top: 14px; font-weight:600; color:#000;}
input {
  padding: 10px;
  width: 100%;
  font-size: 17px;
  font-family: Raleway;
  border: 1px solid #aaaaaa;
}

/* Mark input boxes that gets an error on validation: */
input.invalid {
  background-color: #ffdddd;
}

/* Hide all steps by default: */
.tab {
  display: none;
}

button {
  background-color: #4CAF50;
  color: #ffffff;
  border: none;
  padding: 10px 20px;
  font-size: 17px;
  font-family: Raleway;
  cursor: pointer;
}

button:hover {
  opacity: 0.8;
}

#prevBtn {
  background-color: #bbbbbb;
}#centertable {
    padding: 10px;
    width: auto;
    font-size: 17px;
    font-family: Raleway;
    border: 1px solid #aaaaaa;
    margin-right: 2px;
    margin-left: 10px;
}
  </style>
<div class="container">
  <form id="regForm" method="post" action="https://www.matterofspace.in/verifyotp.php" autocomplete="off">
  <!-- One "tab" for each step in the form: -->
  <h5 class="text-center">Please Enter OTP Sent To Your Mobile & Verify</h5>
  <p><input type="number" class="req"  name="otp" required placeholder="Please Enter OTP" ></p>
  <button type="submit" name="OtpBtn">Verify</button>
</form>
</div>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<?php get_footer();?>
