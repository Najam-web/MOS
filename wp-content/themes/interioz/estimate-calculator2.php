<?php
/*
Template Name: Estimate Calculator STEP2
*/


	get_header();
	
	interioz_core_featured_area();
?>
<style>
	h2{
	text-align: center;
    margin-bottom: 2rem;
    color: #000;
    font-weight: 600;
    font-size: 2.6rem;
    word-break: break-all;
	}
	.label_sec{
		    margin-top: 1rem;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
	}
	.input-text{ 
    padding: 8px 10px;
		width: auto;
	}
	.label_sec input + input {
		margin-left:10px;
	}
	h4{
	width: 100%;
	}
	.page-id-18317 #main form{
		    padding: 40px 30px;
	}
	#main form .is-primary{
		    color: #fff !important;
    background-color: #dd3333;
    font-size: 18px;
    border: none;
    border-radius: 20px;
    min-width: 200px;
    /* font-weight: 500; */
    font-family: 'Jost';
    width: 50%;
    margin-bottom: 0;
    margin-top: 50px;
    width: 50%;
    max-width: 100%;
    padding: 12px;
    font-weight: 500;
	}
	#main form .input-text{
		    font-size: 17px !important;
    font-family: 'Jost' !important;
	}
	#main form input[type=checkbox]:before{
		    width: 0.14em;
    height: 0.55em;
    transform: rotate(313deg) translate(-0.2em, 0.30em);
		left: 5px;
    top: 4px;
	}
#main form	input[type=checkbox]:after{
	    width: 0.14em;
    height: 0.80em;
    transform: rotate(36deg) translate(0.36em, -0.17em);
    right: 12px;
    top: 3px;
	}
	 
	@media(max-width:767px){
		form .input-text{
			margin-left:0 !important;
		}
			form .input-text{
			width:100%;
		}
	}
</style>

<div id="main" class="site-main">
	<div class="layout-full">
		<div id="primary" class="content-area <?php interioz_singular_sidebar_class(); ?>">
			<div id="content" class="site-content" role="main">
			
								<div class="container">
									<h2>Just a Few More Details to Personalize Your Estimate!</h2>
  <form action="https://www.matterofspace.in/mailfunction2.php" method="post" autocomplete="off" onsubmit="return validateForm()">
  <h4>1. Select Outer Finish</h4>
 <div class="label_sec">
	 <span>
  <input type="checkbox" name="Outer[]" value="Laminate">  Laminate
		 </span>
	  <span>
  <input type="checkbox" name="Outer[]" value="Veneer">  Veneer
	 </span>
	  <span>
  <input type="checkbox" name="Outer[]" value="Paint Finish">  Paint Finish
	 </span>
	  <span>
  <input type="checkbox" name="Outer[]" value="Lacquered Glass">  Lacquered Glass
	 </span>
	  
  <input type="text" name="Outer[]" placeholder="Other">
	  
 </div>
  <h4>2. Hardware Prefrance</h4>
	   <div class="label_sec">
		    <span>
  <input type="checkbox" name="hardware[]" value="Bike">  Hettich
		   </span>
		    <span>
  <input type="checkbox" name="hardware[]" value="Hafele">  Hafele
		   </span>
		    <span>
  <input type="checkbox" name="hardware[]" value="Ebco">  Ebco
		   </span>
  <input type="text" name="hardware[]" placeholder="Other">
	  </div>
	  <div class="label_sec">
  <h4>3. Living Area / Dining Area</h4> 
		   <span>
  <input type="checkbox" name="living[]" value="False Ceiling">  Flooring
		  </span>
		   <span>
  <input type="checkbox" name="living[]" value="False Ceiling">  False Ceiling
		  </span>
		   <span>
  <input type="checkbox" name="living[]" value="Dining Table">  Dining Table
		  </span>
		   <span>
  <input type="checkbox" name="living[]" value="Partition">  Partition
		  </span>
		   <span>
  <input type="checkbox" name="living[]" value="Sofa">   Sofa
		  </span>
		   <span>
  <input type="checkbox" name="living[]" value=" Bar">    Bar
		  </span>
		   <span>
  <input type="checkbox" name="living[]" value=" TV Unit">    TV Unit
		  </span>
  <input type="text" name="living[]" placeholder="Other">
	  </div>
  <h4>4. Kitchen</h4>
	  <div class="label_sec">
		   <span>
  <input type="checkbox" name="kitchen[]" value="Complete Ceiling">  Complete
		  </span>
		   <span>
  <input type="checkbox" name="kitchen[]" value="Partial">  Partial
		  </span>
  <input type="text" name="living[]" placeholder="Other">
	  </div>
  <h4>5. Bedroom 1</h4>
	  <div class="label_sec">
		   <span>
  <input type="checkbox" name="bedroom2[]" value="Flooring">  Flooring
		  </span>
		   <span>
  <input type="checkbox" name="bedroom2[]" value="False Ceiling">  False Ceiling
		  </span>
		   <span>
  <input type="checkbox" name="bedroom2[]" value=" Wardrobe">   Wardrobe
		  </span>
		   <span>
  <input type="checkbox" name="bedroom2[]" value="Bed">  Bed
		  </span>
		   <span>
  <input type="checkbox" name="bedroom2[]" value="TV Stand Unit">  TV Stand Unit
		  </span>
  <input type="text" name="bedroom2[]" placeholder="Other">
	  </div>
  <h4>6. Bedroom 2</h4>
	  <div class="label_sec">
		   <span>
  <input type="checkbox" name="bedroom[]" value="Flooring">  Flooring
		  </span>
		   <span>
  <input type="checkbox" name="bedroom[]" value="False Ceiling">  False Ceiling
		  </span>
		   <span>
  <input type="checkbox" name="bedroom[]" value=" Wardrobe">   Wardrobe
		  </span>
		   <span>
  <input type="checkbox" name="bedroom[]" value="Bed">  Bed
		  </span>
		   <span>
  <input type="checkbox" name="bedroom[]" value="TV Stand Unit">  TV Stand Unit
		  </span>
  <input type="text" name="bedroom2[]" placeholder="Other">
	  </div>
  <h4>7. Bedroom 3</h4>
	  <div class="label_sec">
		   <span>
  <input type="checkbox" name="bedroom3[]" value="Flooring">  Flooring
		  </span>
		   <span>
  <input type="checkbox" name="bedroom3[]" value="False Ceiling">  False Ceiling
		  </span>
		   <span>
  <input type="checkbox" name="bedroom3[]" value=" Wardrobe">   Wardrobe
		  </span>
		   <span>
  <input type="checkbox" name="bedroom3[]" value="Bed">  Bed
		  </span>
		   <span>
  <input type="checkbox" name="bedroom3[]" value="TV Stand Unit">  TV Stand Unit
		  </span>
    <input type="text" name="bedroom3[]" placeholder="Other">
	  </div>
  <h4>8. Bedroom 4</h4>
	  <div class="label_sec">
		   <span>
  <input type="checkbox" name="bedroom4[]" value="Flooring">  Flooring
		  </span>
		   <span>
  <input type="checkbox" name="bedroom4[]" value="False Ceiling">  False Ceiling
		  </span>
		   <span>
  <input type="checkbox" name="bedroom4[]" value=" Wardrobe">   Wardrobe
		  </span>
		   <span>
  <input type="checkbox" name="bedroom4[]" value="Bed">  Bed
		  </span>
		   <span>
  <input type="checkbox" name="bedroom4[]" value="TV Stand Unit">  TV Stand Unit
		  </span>
  <input type="text" name="bedroom4[]" placeholder="Other">
				</div>
  <h4>9. Others</h4>
				<div class="label_sec">
					 <span>
  <input type="checkbox" name="Others[]" value="Automation">  Automation
					</span>
					 <span>
  <input type="checkbox" name="Others[]" value="Curtain">  Curtain
					</span>
				</div>
  <h4>10. Electrical</h4> 
				<div class="label_sec">
					 <span>
  <input type="checkbox" name="electrical[]" value="Major">  Major
					</span>
					 <span>
  <input type="checkbox" name="electrical[]" value="Minor">  Minor 
					</span>
				</div>
  <h4>11. Paint</h4> 
				<div class="label_sec">
					 <span>
  <input type="checkbox" name="Paint[]" value="Plastic Emulsion">  Plastic Emulsion
					</span>
					 <span>
  <input type="checkbox" name="Paint[]" value="Royal Shine / Velvet Touch">  Royal Shine / Velvet Touch
					</span>
  <input type="text" name="Paint[]" placeholder="Other">
				</div>
		
<script src="https://www.google.com/recaptcha/api.js" async defer></script>		
<div class="g-recaptcha" data-sitekey="6Lf92AkrAAAAAEePAr07LW3EY7CXdD4oNmVqHt7m"></div>
    <br>
  
  <input type="submit" name="btn-estimate" value="Submit">
</form>
  <style>
  h4{font-weight:500 !important;font-size:18px !important;}
  .frm_style_formidable-style.with_frm_style input[type=email], .frm_style_formidable-style.with_frm_style input[type=file], .frm_style_formidable-style.with_frm_style input[type=number], .frm_style_formidable-style.with_frm_style input[type=password], .frm_style_formidable-style.with_frm_style input[type=search], .frm_style_formidable-style.with_frm_style input[type=tel], .frm_style_formidable-style.with_frm_style input[type=text], .frm_style_formidable-style.with_frm_style input[type=url], .frm_style_formidable-style.with_frm_style label.frm_primary_label, .frm_style_formidable-style.with_frm_style select, .frm_style_formidable-style.with_frm_style textarea, .frm_style_formidable-style.with_frm_style.frm_login_form label, input[type=email], input[type=file], input[type=number], input[type=password], input[type=search], input[type=tel], input[type=text], input[type=url], label, select, textarea {
    font-family: Neuton,serif;
    font-size: 20px !important;
    font-weight: 400;
    line-height: 22px;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    border-radius: 5px;
    margin-left: 23px;
	
}.cs-btn, .cs-btn--btn, .frm_form_submit_style, .frm_style_formidable-style-2-2.with_frm_style .frm_submit button, .frm_style_formidable-style-2-2.with_frm_style .frm_submit input[type=button], .frm_style_formidable-style-2-2.with_frm_style input[type=submit], .frm_style_formidable-style-2-2.with_frm_style.frm_login_form input[type=submit], .frm_style_formidable-style.with_frm_style .frm_submit button, .frm_style_formidable-style.with_frm_style .frm_submit input[type=button], .frm_style_formidable-style.with_frm_style input[type=submit], .frm_style_formidable-style.with_frm_style.frm_login_form input[type=submit], button[type=submit], input[type=submit] {
    display: inline-block;
    -webkit-transition: color .2s ease,border .2s ease;
    -o-transition: color .2s ease,border .2s ease;
    transition: color .2s ease,border .2s ease;
    border-bottom: 2px solid #383c50;
    color: #383c50;
    font-family: "Woodford Bourne",sans-serif;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: 3px;
    line-height: 1.8;
    text-decoration: none;
    text-transform: uppercase;
    margin-bottom: 55px;
}
input.input-text::placeholder {
    color:#8c8c8c !important;
    font-size:15px !important;
} 

select, textarea::placeholder {
    color:#8c8c8c !important;
    font-size:15px !important;
} 
  </style>

</div>

            </div>
        </div>
			</div> <!-- #content .site-content -->
		</div> <!-- #primary .content-area -->
		
		<?php
			//interioz_singular_sidebar();
		?>
	</div> <!-- .layout-full -->
</div> <!-- #main .site-main -->

<script>
//   function validateCheckboxes() {
//     const checkboxes = document.querySelectorAll('input[type="checkbox"]');
//     const isChecked = Array.from(checkboxes).some(cb => cb.checked);

//     if (!isChecked) {
//       alert("Please select at least one option.");
//       return false; // Prevent form submission
//     }
//     return true; // Allow form submission
//   }
</script>
<script>
//tm
//sma
function validateForm() {
    // 1. First validate checkboxes and text inputs
    if (!validateCheckboxes()) {
      return false;
    }

    // 2. Then validate reCAPTCHA
    const captchaResponse = grecaptcha.getResponse();
    if (!captchaResponse) {
      alert("Please complete the reCAPTCHA.");
      return false;
    }

    // Everything is valid
    return true;
  }


   function validateCheckboxes() {
    const sections = document.querySelectorAll('.label_sec');

    for (let i = 0; i < sections.length; i++) {
      const section = sections[i];
      const checkboxes = section.querySelectorAll('input[type="checkbox"]');
      const textInputs = section.querySelectorAll('input[type="text"]');

      let isSectionValid = false;

      // Check if any checkbox is selected
      for (let checkbox of checkboxes) {
        if (checkbox.checked) {
          isSectionValid = true;
          break;
        }
      }

      // If no checkbox selected, check if any text input has value
      if (!isSectionValid) {
        for (let input of textInputs) {
          if (input.value.trim() !== '') {
            isSectionValid = true;
            break;
          }
        }
      }

      // If neither are filled, show alert with section title
      if (!isSectionValid) {
        const sectionTitle = section.previousElementSibling?.tagName === 'H4'
          ? section.previousElementSibling.textContent.trim()
          : `Section ${i + 1}`;

        alert(`Please select or enter at least one option in "${sectionTitle}".`);
        return false;
      }
    }

    return true;
  }
</script>
<?php

	get_footer();
