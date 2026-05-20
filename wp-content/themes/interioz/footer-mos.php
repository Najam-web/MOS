    <footer class="land_footer">
		<div class="estimate-calculater"><br><a style="text-decoration:none" href="https://www.matterofspace.in/estimate-calculator/">Estimate Calculator</a></div>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h3>Get In touch
                    </h3>
                    <ul>
                        <li>
                            <a href="https://www.facebook.com/Matterspace/" target="_blank">
                                <img src="<?php echo get_template_directory_uri(); ?>/mosimages/facebook.svg" alt="facebook">
                            </a>
                        </li>
                        <li>
                            <a href="https://x.com/matter_of_space" target="_blank">
                                <img src="<?php echo get_template_directory_uri(); ?>/mosimages/twitter.svg" alt="twitter">

                            </a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/matterofspaceofficial/" target="_blank">
                                <img src="<?php echo get_template_directory_uri(); ?>/mosimages/instagram.svg" alt="instagram">
                            </a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/uas/login?session_redirect=https%3A%2F%2Fwww.linkedin.com%2Fm%2Flogin%2F"
                                target="_blank">
                                <img src="<?php echo get_template_directory_uri(); ?>/mosimages/linkedin.svg" alt="linkedin">

                            </a>
                        </li>

                    </ul>
                </div>
                <div class="col-md-4">
                    <h3>Contact Us </h3>
                    <ul class="contact_ul">
                        <li>Site No. 4101, 2nd Floor, Dlf Phase 4,<br> Near Vipul Square, Gurugram-122001</li>
                        <li><a href="tel:(+91)-9871849898">(+91)-9871849898</a></li>
                        <li><a href="mailto:info@matterofspace.in">info@matterofspace.in</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h3>Location
                    </h3>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12842.653712793352!2d77.07958500000001!3d28.463756!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d18c378c8819d%3A0xadc7434b525208fa!2sMatter%20Of%20Space!5e1!3m2!1sen!2sin!4v1765883246325!5m2!1sen!2sin"
                        width="600" height="150" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

            </div>
        </div>
    </footer>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/mosjs/custom.js"></script>
    <script>
        const texts = [
            "Pick Up",
            "Your Mobile",
            "& Let’s Discuss",
            "Your Project"
        ];

        let index = 0;
        let charIndex = 0;
        let isDeleting = false;
        let speed = 120;

        function typeEffect() {
            const typingElement = document.getElementById("typing");
            const currentText = texts[index];

            if (!isDeleting) {
                typingElement.textContent = currentText.slice(0, charIndex++);

                if (charIndex > currentText.length) {
                    isDeleting = true;
                    speed = 80;
                    setTimeout(typeEffect, 1000);
                    return;
                }
            } else {
                typingElement.textContent = currentText.slice(0, charIndex--);

                if (charIndex < 0) {
                    isDeleting = false;
                    index = (index + 1) % texts.length;
                    speed = 120;
                }
            }

            setTimeout(typeEffect, speed);
        }

        typeEffect();
    </script>
<?php
	
		wp_footer();
	
	?>


</body>

</html>