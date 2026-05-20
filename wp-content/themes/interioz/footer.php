<script>
	document.addEventListener('DOMContentLoaded', function() {
    const nitroBanner = document.querySelector('#nitro-banner');
    if (nitroBanner) {
        nitroBanner.style.display = 'none';
    }
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('wpcf7mailsent', function (event) {
        let responseElement = event.target.querySelector('.wpcf7-response-output');
        if (responseElement) {
            responseElement.classList.add('wpcf7-mail-sent-ok'); // Manually add class
        }
    });
});

</script>

<script>
	document.addEventListener("DOMContentLoaded", function(){
		let divc = document.querySelectorAll('div[style]');
		for (let i = 0, len = divc.length; i < len; i++) {
			let actdisplay = window.getComputedStyle(divc[i], null).display;
			let actclear = window.getComputedStyle(divc[i], null).clear;

			if(actdisplay == 'block' && actclear == 'both') {
				divc[i].remove();
	}
		}
			});
			
			
			
</script>
<?php
	
		// Elementor 'footer' location
		
		if (! function_exists('elementor_theme_do_location') || ! elementor_theme_do_location('footer'))
		{
			get_template_part('template_part', 'footer');
		}
		
		
		wp_footer();
	
	?>


</body>
</html>