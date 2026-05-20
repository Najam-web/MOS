<!doctype html>
<html <?php language_attributes(); ?> <?php interioz_html_class(); ?> <?php echo interioz_html_data_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<?php
		$interioz_mobile_zoom = get_theme_mod('interioz_setting_mobile_zoom', 'Yes');
		
		if ($interioz_mobile_zoom == 'No')
		{
			?>
				<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
			<?php
		}
		else
		{
			?>
				<meta name="viewport" content="width=device-width, initial-scale=1">
			<?php
		}
	?>
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<?php
		wp_head();
	?>
	<script type="application/ld+json">
{
"@context": "https://schema.org",
"@type": "OnlineBusiness",
"name": "Matter Of Space",
"address": {
"@type": "PostalAddress",
"streetAddress": "Site No. 4101, 2nd Floor, Dlf Phase 4, Near Vipul Square",
"addressLocality": "Gurugram",
"addressRegion": "HR",
"postalCode": "122001"
},
"email": "info@matterofspace.in",
"telePhone": "+919871849898",
"url": "http://www.matterofspace.in",
"priceRange":"$"

}
</script>
	<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-QB2NQ1T8RY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-QB2NQ1T8RY');
</script>
	
	<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1152297072014966');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1152297072014966&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
	
	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-T37WG6WW');</script>
<!-- End Google Tag Manager -->

</head>

<body <?php body_class(); ?>>
	<!-- Exit Popup -->

<!-- Sticky Enquiry Button -->
<button id="openModalBtn" class="enquiry-btn-fixed">Enquiry Now</button>

<!-- Modal Overlay -->
<div id="enquiryModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-content">
    <span class="close-btn" id="closeModalBtn">&times;</span>
    <h2>Enquiry Form</h2>
    <?php echo do_shortcode('[contact-form-7 id="1e6ac4b" title="career_copy"]'); ?>
  </div>
</div>

<!-- Styles -->
<style>
  .enquiry-btn-fixed {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 1000;
    padding: 12px 20px;
    background-color: #a91630;
    color: white;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  }

  .modal-overlay {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
  }

  .modal-content {
    background: #fff;
    max-width: 500px;
    margin: 10% auto;
    padding: 30px;
    border-radius: 8px;
    position: relative;
  }

  .close-btn {
    position: absolute;
    top: 10px; right: 15px;
    font-size: 24px;
    cursor: pointer;
    color: #333;
  }

  .modal-content input,
  .modal-content textarea {
    width: 100%;
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
  }

  .modal-content button[type="submit"] {
    background-color: #28a745;
    color: #fff;
    border: none;
    padding: 10px 16px;
    border-radius: 5px;
    cursor: pointer;
  }
</style>

<!-- jQuery & Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
jQuery(document).ready(function ($) {

  // Pages where script should NOT run
  const blockedPages = [
    '/thank-you/',
    '/estimate-calculator/'
  ];

  // Get current path
  const path = window.location.pathname;

  // If on a blocked page, stop here
  if (blockedPages.includes(path)) {
    return;
  }

  /* =========================
     Enquiry Modal
  ========================== */
  $('#openModalBtn').on('click', function () {
    $('#enquiryModal').fadeIn();
  });

  $('#closeModalBtn').on('click', function () {
    $('#enquiryModal').fadeOut();
  });

  $(window).on('click', function (event) {
    if ($(event.target).is('#enquiryModal')) {
      $('#enquiryModal').fadeOut();
    }
  });

  /* =========================
     Exit Intent Popup
     (Once per session)
  ========================== */
  if (!sessionStorage.getItem('exitPopupShown')) {
    $(document).on('mouseout', function (e) {
      if (e.clientY <= 0 && $('#enquiryModal').is(':hidden')) {
        $('#exit-popup').fadeIn();
        sessionStorage.setItem('exitPopupShown', 'true');
      }
    });
  }

  $('#close-popup').on('click', function () {
    $('#exit-popup').fadeOut();
  });

  /* =========================
     Contact Form 7 Submit
  ========================== */
  document.addEventListener('wpcf7submit', function (event) {

    if (event.detail.contactFormId === 1234) { // ← Replace with your CF7 ID
      $('#exit-popup').fadeOut();
      $('#enquiryModal').fadeOut();
      alert('Thank you! We will get in touch with you shortly.');
    }

  }, false);

});
</script>


	<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T37WG6WW"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
	<?php
	
		// Elementor 'header' location
		
		if (! function_exists('elementor_theme_do_location') || ! elementor_theme_do_location('header'))
		{
			get_template_part('template_part', 'header');
		}
	
