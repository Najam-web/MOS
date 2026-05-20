<?php
/*
 * Template Name: Estimate Calculator Step3
 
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

.btnb{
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



.
#centertable {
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
  <form id="regForm" method="post" action="https://www.matterofspace.in/user.php" autocomplete="off">
  <!-- One "tab" for each step in the form: -->
  <h4 class="text-center">Step 1</h4>
  <p><input type="text" class="req"  name="name" required placeholder="Name" ></p>
  <p><input type="email" class="req" name="email" required placeholder="E-mail..." ></p>
  <p><input type="text" class="req" name="location" required placeholder="Site Location" ></p>
  <p><input type="number" class="req"  oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"     maxlength="10"  name="phone" required placeholder="Mobile No." ></p>
  <p>Please Upload Floor Plan<p>
  <p><input type="file" name="floor_plan" ></p>
  <button type="submit" name="btnsubmit" class="btn btnb">Submit</button>
</form>
</div>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<?php get_footer();?>
