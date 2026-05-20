<?php
/*
 * Template Name: Estimate Calculator STEP4
 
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
}

/* Make circles that indicate the steps of the form: */
.step {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbbbbb;
  border: none;  
  border-radius: 50%;
  display: inline-block;
  opacity: 0.5;
  display: none;
}

.step.active {
  opacity: 1;
}
#centertable {
    padding: 10px;
    width: auto;
    font-size: 17px;
    font-family: Raleway;
    border: 1px solid #aaaaaa;
    margin-right: 2px;
    margin-left: 10px;
}
.bdRoom {
    padding: 10px;
    width: auto;
    font-size: 17px;
    font-family: Raleway;
    border: 1px solid #aaaaaa;
    margin-right: 2px;
    margin-left: 10px;
}
/* Mark the steps that are finished and valid: */
.step.finish {
  background-color: #4CAF50;
}
.input6 h3{margin-bottom:5px !important;}
.input6 h2{padding:10px !important; font-size:24px !important;}
.tab h2{padding:10px !important; font-size:22px !important;}
  </style>

<div class="container">
<?php 
/* $conn = new mysqli('localhost','matterof_demo','rA.Qg(nUsM-d','matterof_demo');
$mob = base64_decode($_GET['otp']);
$otpData = mysqli_query($conn,"SELECT * FROM tbl_otp WHERE phone='".$mob."' AND veryfy='1' ORDER BY id DESC");
$otpRow = mysqli_fetch_array($otpData);  */
//echo $otpRow['phone'];
?>
 <!-- <form id="regForm" method="post" action="https://www.matterofspace.in/query_mail.php" autocomplete="off">
  <input type="hidden" value="<?=$otpRow['name'];?>" name="name"/>
  <input type="hidden" value="<?=$otpRow['email'];?>" name="email"/>
  <input type="hidden" value="<?=$otpRow['location'];?>" name="location"/>
  <input type="hidden" value="<?=$otpRow['phone'];?>" name="phone"/>--->
  <!-- One "tab" for each step in the form: -->

  <div class="tab">
  <h2 class="text-center">Step 2 (Living And Dining Area)</h2>

   <div class="input4">
   <h3>SofaSet</h3>
    <input type="radio" id="centertable" name="sofaset" value="2">2 Seater 
   <input type="radio" id="centertable" name="sofaset" value="3">3 Seater
   <input type="radio" id="centertable" name="sofaset" value="4">4 Seater  
   <input type="radio" id="centertable" name="sofaset" value="5">5 Seater
    </div>
	  <div class="input4">
  <h3>TV Unit </h3>
    <input type="radio" id="centertable" name="tv_units" value="Laminate">Laminate
    <input type="radio" id="centertable" name="tv_units" value="Veneer">Veneer
    <input type="radio" id="centertable" name="tv_units" value="Acrylic">Acrylic
   <input type="radio" id="centertable" name="tv_units" value="PU Paint">PU Paint
    </div> 
	<div class="input6">
	<h3>Accent Chair</h3>
		<input type="number" min="1" class="form-control" name="accentChair" placeholder="No of Qty" style="width:20%;"/>
    </div>
	<div class="input4">
	<!-- Accent Chair-->
	<h3>Centre Table</h3>
	<p><input type="radio" id="centertable" name="Centrtable" value="Laminate">Laminate
    <input type="radio" id="centertable" name="Centrtable" value="Veneer">Veneer
    <input type="radio" id="centertable" name="Centrtable" value="PU Paint">PU Paint 
    <input type="radio" id="centertable" name="Centrtable" value="Stone">Stone</p>
	 </div>
	<div class="input6">
	<h3>Dining Table</h3>
	<input type="radio" id="centertable" name="dining_table" value="Laminate">Laminate
    <input type="radio" id="centertable" name="dining_table" value="Veneer">Veneer
    <input type="radio" id="centertable" name="dining_table" value="Stone">Stone
	 </div>
	 <div class="input6">
	<h3>Dining  Chair</h3>
	<input type="number" min="1" class="form-control" name="DiningChair" placeholder="No of Units" style="width:20%;"/>
	 </div>
	 
  </div>
 
  <div class="tab">
  <h2 class="text-center" style="color:#000;">Step 3 (Kitchen)</h2>
    <div class="input6">
	<h3>Outer Finish</h3>
	<input type="radio" id="centertable" name="outer_finish" value="Laminate">Laminate
	<input type="radio" id="centertable" name="outer_finish" value="Veneer">Veneer
    <input type="radio" id="centertable" name="outer_finish" value="Acrylic">Acrylic
    <input type="radio" id="centertable" name="outer_finish" value="PU Paint">PU Paint
    <input type="radio" id="centertable" name="outer_finish" value="Glass">Glass
	 </div>
	 
	 <div class="input6">
	<h3>Kitchen  Area</h3>
	<input type="number" min="1" class="form-control" name="Kitchen_Area" placeholder=" Sq. Ft." style="width:20%;"/>
	 </div>
	 
	 <div class="input6">
		<h3>Kitchen Accessories </h3>
		<input type="checkbox" id="centertable" name="kitchen_Access" value="Rolling Shutter">Rolling Shutter
		<input type="checkbox" id="centertable" name="kitchen_Access2" value="Wicker Basket">Wicker Basket
		<input type="checkbox" id="centertable" name="kitchen_Access3" value="Pantry Unit">Pantry Unit
	 </div>
  </div>
    <div class="tab">
  <h2 class="text-center">Step 4 (Bed Room)</h2>
	 <div class="input6">
		<input type="radio" id="bhk2BedRoom1" onclick="myFunction()" checked class="bdRoom" name="bed_room" value="2BHK">2BHK
		<input type="radio" id="bhk2BedRoom2" onclick="myFunction()" class="bdRoom" name="bed_room" value="3BHK">3BHK
		<input type="radio" id="bhk2BedRoom3" onclick="myFunction()" class="bdRoom" name="bed_room" value="4BHK">4BHK
		<input type="radio" id="bhk2BedRoom4" onclick="myFunction()" class="bdRoom" name="bed_room" value="4+BHK">4+BHK
	 </div>
	 <div class="input6">
		<div id="FstDiv"> 
		<h2>Bed Room 1</h2>
			<div class="input6">
				<h5>Bed (Kingsize with hydraulic Storage)</h5>
				<input type="radio" id="centertable" name="hydraulic" value="Laminate">Laminate
				<input type="radio" id="centertable" name="hydraulic" value="Veneer">Veneer
				<input type="radio" id="centertable" name="hydraulic" value="PU Paint">PU Paint 
				<input type="radio" id="centertable" name="hydraulic" value="Fully Upholstered">Fully Upholstered 
			</div>
			 <div class="input6">
				<h3>Side Table </h3>
				<input type="radio" id="centertable" name="side_table" value="Laminate">Laminate
				<input type="radio" id="centertable" name="side_table" value="Veneer">Veneer
				<input type="radio" id="centertable" name="side_table" value="PU Paint">PU Paint
			</div>
			 <div class="input6">
				<h3>Wardrobe </h3>
				<input type="radio" id="centertable" name="wardrobe" value="Laminate">Laminate
				<input type="radio" id="centertable" name="wardrobe" value="Veneer">Veneer
				<input type="radio" id="centertable" name="wardrobe" value="Acrylic">Acrylic
				<input type="radio" id="centertable" name="wardrobe" value="PU Paint">PU Paint
				<input type="radio" id="centertable" name="wardrobe" value="Glass">Glass
			</div>
				<div class="input6">
					<h3>Size</h3>
					<input type="number" min="1" class="form-control" name="W_size" placeholder=" Sq. Ft." style="width:20%;"/>
				</div>
			<div class="input6">
				<h3>TV Unit</h3>
				<input type="radio" id="centertable" name="bhk2tvUnit1" value="Laminate">Laminate
				<input type="radio" id="centertable" name="bhk2tvUnit1" value="Veneer">Veneer
				<input type="radio" id="centertable" name="bhk2tvUnit1" value="PU Paint">PU Paint
			</div>
			<div class="input6">
				<h3>Study Unit (with overhead storage)</h3>
				<input type="radio" id="centertable" name="bhk2study1" value="Laminate">Laminate
				<input type="radio" id="centertable" name="bhk2study1" value="Veneer">Veneer
				<input type="radio" id="centertable" name="bhk2study1" value="PU Paint">PU Paint
			</div>
			<h2>Bed Room 2</h2>
			<div class="input6">
				<h5>Bed (Kingsize with hydraulic Storage)</h5>
				<input type="radio" id="centertable" name="hydraulic2" value="Laminate">Laminate
				<input type="radio" id="centertable" name="hydraulic2" value="Veneer">Veneer
				<input type="radio" id="centertable" name="hydraulic2" value="PU Paint">PU Paint 
				<input type="radio" id="centertable" name="hydraulic2" value="Fully Upholstered">Fully Upholstered 
			</div>
			 <div class="input6">
				<h3>Side Table </h3>
				<input type="radio" id="centertable" name="side_table2" value="Laminate">Laminate
				<input type="radio" id="centertable" name="side_table2" value="Veneer">Veneer
				<input type="radio" id="centertable" name="side_table2" value="PU paint">PU paint
			</div>
			 <div class="input6">
				<h3>Wardrobe </h3>
				<input type="radio" id="centertable" name="wardrobe2" value="Laminate">Laminate
				<input type="radio" id="centertable" name="wardrobe2" value="Veneer">Veneer
				<input type="radio" id="centertable" name="wardrobe2" value="Acrylic">Acrylic
				<input type="radio" id="centertable" name="wardrobe2" value="PU paint">PU paint
				<input type="radio" id="centertable" name="wardrobe2" value="Glass">Glass
			</div>
			<div class="input6">
					<h3>Size</h3>
					<input type="number" min="1" class="form-control" name="W_size2" placeholder=" Sq. Ft." style="width:20%;"/>
				</div>
			<div class="input6">
				<h3>TV Unit</h3>
				<input type="radio" id="centertable" name="bhk2tvUnit2" value="Laminate">Laminate
				<input type="radio" id="centertable" name="bhk2tvUnit2" value="Veneer">Veneer
				<input type="radio" id="centertable" name="bhk2tvUnit2" value="PU Paint">PU Paint
			</div>
			<div class="input6">
				<h3>Study Unit (with overhead storage)</h3>
				<input type="radio" id="centertable" name="bhk2study2" value="Laminate">Laminate
				<input type="radio" id="centertable" name="bhk2study2" value="Veneer">Veneer
				<input type="radio" id="centertable" name="bhk2study2" value="PU Paint">PU Paint
			</div>
		</div>		

	 </div>
	
  </div>
  
  <!-- === Bed room 3 ==-->
   <div class="" id="thrdDiv">
   <div id="Bhk3DIVCLS" style="display:none;">
    <h2 class="text-center">3BHK(Bed Room 3)</h2>
	  <div class="input6">
		<h5>Bed (Kingsize with hydraulic Storage)</h5>
		<input type="radio" id="centertable" name="hydraulic3" value="Laminate">Laminate
		<input type="radio" id="centertable" name="hydraulic3" value="Veneer">Veneer
		<input type="radio" id="centertable" name="hydraulic3" value="PU Paint">PU Paint 
		<input type="radio" id="centertable" name="hydraulic3" value="Fully Upholstered">Fully Upholstered 
	</div>
	 <div class="input6">
		<h3>Side Table </h3>
		<input type="radio" id="centertable" name="side_table3" value="Laminate">Laminate
		<input type="radio" id="centertable" name="side_table3" value="Veneer">Veneer
		<input type="radio" id="centertable" name="side_table3" value="PU Paint">PU Paint
	</div>
	 <div class="input6">
		<h3>Wardrobe </h3>
		<input type="radio" id="centertable" name="wardrobe3" value="Laminate">Laminate
		<input type="radio" id="centertable" name="wardrobe3" value="Veneer">Veneer
		<input type="radio" id="centertable" name="wardrobe3" value="Acrylic">Acrylic
		<input type="radio" id="centertable" name="wardrobe3" value="PU Paint">PU Paint
		<input type="radio" id="centertable" name="wardrobe3" value="Glass">Glass
	</div>
		<div class="input6">
			<h3>Size</h3>
			<input type="number" min="1" class="form-control" name="W_size3" placeholder=" Sq. Ft." style="width:20%;"/>
		</div>
	<div class="input6">
		<h3>TV Unit</h3>
		<input type="radio" id="centertable" name="bhk3tvUnit3" value="Laminate">Laminate
		<input type="radio" id="centertable" name="bhk3tvUnit3" value="Veneer">Veneer
		<input type="radio" id="centertable" name="bhk3tvUnit3" value="PU Paint">PU Paint
	</div>
	<div class="input6">
		<h3>Study Unit (with overhead storage)</h3>
		<input type="radio" id="centertable" name="bhk3study3" value="Laminate">Laminate
		<input type="radio" id="centertable" name="bhk3study3" value="Veneer">Veneer
		<input type="radio" id="centertable" name="bhk3study3" value="PU Paint">PU Paint
	</div>
	</div>
  </div>
  <!-- ===End Bed room 4 ==-->
  <div class="" id="forthDiv">
   <div id="Bhk4DIVCLS" style="display:none;">
    <h2 class="text-center">4BHK(Bed Room 4)</h2>
	  <div class="input6">
		<h5>Bed (Kingsize with hydraulic Storage)</h5>
		<input type="radio" id="centertable" name="hydraulic4" value="Laminate">Laminate
		<input type="radio" id="centertable" name="hydraulic4" value="Veneer">Veneer
		<input type="radio" id="centertable" name="hydraulic4" value="PU Paint">PU Paint 
		<input type="radio" id="centertable" name="hydraulic4" value="Fully Upholstered">Fully Upholstered 
	</div>
	 <div class="input6">
		<h3>Side Table </h3>
		<input type="radio" id="centertable" name="side_table4" value="Laminate">Laminate
		<input type="radio" id="centertable" name="side_table4" value="Veneer">Veneer
		<input type="radio" id="centertable" name="side_table4" value="PU Paint">PU Paint
	</div>
	 <div class="input6">
		<h3>Wardrobe </h3>
		<input type="radio" id="centertable" name="wardrobe4" value="Laminate">Laminate
		<input type="radio" id="centertable" name="wardrobe4" value="Veneer">Veneer
		<input type="radio" id="centertable" name="wardrobe4" value="Acrylic">Acrylic
		<input type="radio" id="centertable" name="wardrobe4" value="PU Paint">PU Paint
		<input type="radio" id="centertable" name="wardrobe4" value="Glass">Glass
	</div>
	<div class="input6">
			<h3>Size</h3>
			<input type="number" min="1" class="form-control" name="W_size4" placeholder=" Sq. Ft." style="width:20%;"/>
		</div>
	<div class="input6">
		<h3>TV Unit</h3>
		<input type="radio" id="centertable" name="bhk4tvUnit4" value="Laminate">Laminate
		<input type="radio" id="centertable" name="bhk4tvUnit4" value="Veneer">Veneer
		<input type="radio" id="centertable" name="bhk4tvUnit4" value="PU Paint">PU Paint
	</div>
	<div class="input6">
		<h3>Study Unit (with overhead storage)</h3>
		<input type="radio" id="centertable" name="bhk4study4" value="Laminate">Laminate
		<input type="radio" id="centertable" name="bhk4study4" value="Veneer">Veneer
		<input type="radio" id="centertable" name="bhk4study4" value="PU Paint">PU Paint
	</div>
	</div>
  </div>
    <!-- ===End Bed room 4 ==-->
	<!-- ===End Bed room 5 ==-->
  <div class="" id="fifthDiv">
   <div id="Bhk5DIVCLS" style="display:none;">
    <h2 class="text-center">5BHK(Bed Room 5)</h2>
	  <div class="input6">
		<h5>Bed (Kingsize with hydraulic Storage)</h5>
		<input type="radio" id="centertable" name="hydraulic5" value="Laminate">Laminate
		<input type="radio" id="centertable" name="hydraulic5" value="Veneer">Veneer
		<input type="radio" id="centertable" name="hydraulic5" value="PU Paint">PU Paint 
		<input type="radio" id="centertable" name="hydraulic5" value="Fully Upholstered">Fully Upholstered 
	</div>
	 <div class="input6">
		<h3>Side Table </h3>
		<input type="radio" id="centertable" name="side_table5" value="Laminate">Laminate
		<input type="radio" id="centertable" name="side_table5" value="Veneer">Veneer
		<input type="radio" id="centertable" name="side_table5" value="PU Paint">PU Paint
	</div>
	 <div class="input6">
		<h3>Wardrobe </h3>
		<input type="radio" id="centertable" name="wardrobe5" value="Laminate">Laminate
		<input type="radio" id="centertable" name="wardrobe5" value="Veneer">Veneer
		<input type="radio" id="centertable" name="wardrobe5" value="Acrylic">Acrylic
		<input type="radio" id="centertable" name="wardrobe5" value="PU Paint">PU Paint
		<input type="radio" id="centertable" name="wardrobe5" value="Glass">Glass
	</div>
	<div class="input6">
			<h3>Size</h3>
			<input type="number" min="1" class="form-control" name="W_size5" placeholder=" Sq. Ft." style="width:20%;"/>
		</div>
	<div class="input6">
		<h3>TV Unit</h3>
		<input type="radio" id="centertable" name="bhk5tvUnit5" value="Laminate">Laminate
		<input type="radio" id="centertable" name="bhk5tvUnit5" value="Veneer">Veneer
		<input type="radio" id="centertable" name="bhk5tvUnit5" value="PU Paint">PU Paint
	</div>
	<div class="input6">
		<h3>Study Unit (with overhead storage)</h3>
		<input type="radio" id="centertable" name="bhk5study5" value="Laminate">Laminate
		<input type="radio" id="centertable" name="bhk5study5" value="Veneer">Veneer
		<input type="radio" id="centertable" name="bhk5study5" value="PU Paint">PU Paint
	</div>
	</div>
  </div>
  <!-- ===End Bed room 5 ==-->
  <div class="tab">
  <h2 class="text-center">Step 5</h2>
	 <div class="input6">
		<h3>False Ceiling</h3>
		<input type="radio" id="centertable" name="ceiling" value="POP">POP
		<input type="radio" id="centertable" name="ceiling" value="Gypsum">Gypsum
	 </div>
	 <div class="input6">
			<h3>Carpet Area</h3>
			<input type="number" min="1" class="form-control" name="carpetAr" placeholder=" Sq. Ft." style="width:20%;"/>
	</div>
	 <div class="input6">
		<h3>Paint</h3>
		<input type="radio" id="centertable" name="paint5" value="Plastic Emulsion">Plastic Emulsion
		<input type="radio" id="centertable" name="paint5" value="Royal">Royal
		<input type="radio" id="centertable" name="paint5" value="Royal Shine">Royal Shine
	</div>
	 <div class="input6">
		<h3>Electricals </h3>
		<input type="radio" id="centertable" name="electric5" value="2BHK">2BHK
		<input type="radio" id="centertable" name="electric5" value="3BHK">3BHK
		<input type="radio" id="centertable" name="electric5" value="4BHK">4BHK
	</div>
  </div>

  <div style="overflow:auto;">
    <div style="float:right;">
      <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
      <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
    </div>
  </div>
  <!-- Circles which indicates the steps of the form:-->
  <div style="text-align:center;margin-top:40px;">
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
	<span id="STP3BHK" class=""></span>
    <span id="STP4BHK" class=""></span>
    <span id="STP5BHK" class=""></span>
  </div>
</form>
</div>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<script>
var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab
function showTab(n) {
  // This function will display the specified tab of the form...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  //... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn").innerHTML = "Next";
  }
  //... and run a function that will display the correct step indicator:
  fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:
  if (n == 1 && !validateForm()) return false;
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form...
  if (currentTab >= x.length) {
    // ... the form gets submitted:
    document.getElementById("regForm").submit();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  x = document.getElementsByClassName("tab");
  y = x[currentTab].getElementsByClassName("req");
  // A loop that checks every input field in the current tab:
  for (i = 0; i < y.length; i++) {
    // If a field is empty...
    if (y[i].value == "") {
      // add an "invalid" class to the field:
      y[i].className += " invalid";
      // and set the current valid status to false
      valid = false;
    }
  }
  // If the valid status is true, mark the step as finished and valid:
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class on the current step:
  x[n].className += " active";
}
</script>

<script type="text/javascript">
function myFunction() {
  // Get the checkbox
  var checkBox = document.getElementById("bhk2BedRoom1");
  var checkBox2 = document.getElementById("bhk2BedRoom2");
  var checkBox3 = document.getElementById("bhk2BedRoom3");
  var checkBox4 = document.getElementById("bhk2BedRoom4");
  if (checkBox.checked == true){
	document.getElementById("FstDiv").style.display = "block";
	document.getElementById("Bhk5DIVCLS").style.display = "none";
	document.getElementById("thrdDiv").classList.remove("tab");
	document.getElementById("forthDiv").classList.remove("tab");
	document.getElementById("Bhk4DIVCLS").style.display = "none";
	document.getElementById("fifthDiv").classList.remove("tab");
	
	document.getElementById("STP3BHK").classList.remove("step");
	document.getElementById("STP4BHK").classList.remove("step");
	document.getElementById("STP5BHK").classList.remove("step");
	
  } else if(checkBox2.checked == true){
	document.getElementById("FstDiv").style.display = "block";
    document.getElementById("Bhk3DIVCLS").style.display = "block";
	document.getElementById("Bhk5DIVCLS").style.display = "none";
	document.getElementById("Bhk4DIVCLS").style.display = "none";
	document.getElementById("thrdDiv").classList.add("tab");
	document.getElementById("forthDiv").classList.remove("tab");
	document.getElementById("fifthDiv").classList.remove("tab");
	
	document.getElementById("STP3BHK").classList.add("step");
	document.getElementById("STP4BHK").classList.remove("step");
	document.getElementById("STP5BHK").classList.remove("step");
  }else if(checkBox3.checked == true){
	document.getElementById("FstDiv").style.display = "block";
	document.getElementById("Bhk4DIVCLS").style.display = "block";
	document.getElementById("Bhk3DIVCLS").style.display = "block";
	document.getElementById("Bhk5DIVCLS").style.display = "none";
	document.getElementById("forthDiv").classList.add("tab");
	document.getElementById("thrdDiv").classList.add("tab");
	document.getElementById("fifthDiv").classList.remove("tab");
	document.getElementById("STP3BHK").classList.add("step");
	document.getElementById("STP4BHK").classList.add("step");
	document.getElementById("STP5BHK").classList.remove("step");
	
  }else if(checkBox4.checked == true){
	document.getElementById("FstDiv").style.display = "block";
	document.getElementById("Bhk4DIVCLS").style.display = "block";
	document.getElementById("Bhk3DIVCLS").style.display = "block";
    document.getElementById("Bhk5DIVCLS").style.display = "block";
	document.getElementById("fifthDiv").classList.add("tab");
	document.getElementById("forthDiv").classList.add("tab");
	document.getElementById("thrdDiv").classList.add("tab");
	
	document.getElementById("STP3BHK").classList.add("step");
	document.getElementById("STP4BHK").classList.add("step");
	document.getElementById("STP5BHK").classList.add("step");
  }else{
	  document.getElementById("FstDiv").style.display = "none";
	  document.getElementById("Bhk3DIVCLS").style.display = "none";
	  document.getElementById("Bhk4DIVCLS").style.display = "none";
	  document.getElementById("Bhk5DIVCLS").style.display = "none";
	  
	document.getElementById("STP3BHK").classList.remove("step");
	document.getElementById("STP4BHK").classList.remove("step");
	document.getElementById("STP5BHK").classList.remove("step");
  }
}

</script> 
<?php get_footer();?>
