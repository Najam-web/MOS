<?php
/*
Template Name: Estimate Calculator
*/
	get_header();
	
	//interioz_core_featured_area();
?>

<div id="main" class="site-main">
	<div class="layout-full">
		<div id="primary" class="content-area <?php interioz_singular_sidebar_class(); ?>">
			<div id="content" class="site-content" role="main">
			<div class="container shail">
				<h2>Your Perfect Home Starts Here, Let’s Begin!</h2>
        <form action="https://www.matterofspace.in/mailfunction.php" method="post" autocomplete="off" id="submissionForm">
             <p>Know Your Interior Costs in Just a Few Clicks</p>
    <div class="row"> 
      <div class="col-75">
        <input type="text"  name="name" class="kjk" placeholder="Your Name...." required="">
      </div>
    </div>
    <div class="row">
      <div class="col-75">
        <input type="text"  name="email" placeholder="Email Id" required="">
      </div>
    </div>
	<div class="row">
      <div class="col-75">
        <input type="text"  name="phoneno" placeholder="Phone Number" required="">
      </div>
    </div>
	<div class="row">
      <div class="col-75">
        <textarea type="text"  name="address" placeholder="Address"></textarea>
      </div>
    </div>
	<div class="row">
      <div class="col-75">
        <textarea type="text"  name="message" placeholder="Message"></textarea>
      </div>
    </div>
    
    <div class="row">
        
      <input type="submit" name="btnsubmit" value="Next Step" id="submitButton">
    </div>

  </form>
 
  <style>
* {
  box-sizing: border-box;
}

input[type=text], select, textarea {
  width: 100%;
  padding: 12px;
  font-size:15px !important;
  border: 1px solid #ccc;
  border-radius: 4px;
  color:#000 !important;
  resize: vertical;
}

input.input-text::placeholder {
    color:#8c8c8c !important;
    font-size:15px !important;
} 

select, textarea::placeholder {
    color:#8c8c8c !important;
    font-size:15px !important;
} 
label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}
 
input[type=submit] {
  background-color:#be2f49;
  color: white;
  padding: 9px 12px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  float: left;
  margin-bottom: 55px !important;
}

input[type=submit]:hover {
  background-color: #45a049;
}

.button.is-primary{
    color:#000 !important;
}


.col-25 {
  float: left;
  width: 25%;
  margin-top: 6px;
}

.col-75 {
  float: left;
  width: 75%;
  margin-top: 6px;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}

/* Responsive layout - when the screen is less than 600px wide, make the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
  .col-25, .col-75, input[type=submit] {
    width: 100%;
    margin-top: 0;
  }
}
</style>

</div>
			
			</div> <!-- #content .site-content -->
		</div> <!-- #primary .content-area -->
		
		<?php
			//interioz_singular_sidebar();
		?>
	</div> <!-- .layout-full -->
</div> <!-- #main .site-main -->

<?php

	get_footer();
?>	
