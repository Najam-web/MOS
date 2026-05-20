const counters = document.querySelectorAll('.count-number');
let started = false;

function startCounting() {
    counters.forEach(counter => {
        const suffix = counter.getAttribute('data-suffix');
        const target = +counter.getAttribute('data-target');

        let current = 0;
        let duration = 6000; // 2 seconds
        let steps = 120; // frames for smoothness
        let increment = target / steps;
        let intervalTime = duration / steps;

        function updateCount() {
            current += increment;

            if (current < target) {
                counter.innerText = Math.floor(current) + suffix;
                setTimeout(updateCount, intervalTime);
            } else {
                counter.innerText = target + suffix;
            }
        }

        updateCount();
    });
}

function checkScroll() {
    const section = document.querySelector('.stats-section');
    const rect = section.getBoundingClientRect();

    if (!started && rect.top < window.innerHeight - 100) {
        started = true;
        startCounting();
    }
}

window.addEventListener('scroll', checkScroll);















var swiper = new Swiper(".interiorSwiper", {
    slidesPerView: 1,
    spaceBetween: 25,
    loop: true,
    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },
    breakpoints: {
        576: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        992: { slidesPerView: 3 }
    },

    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});

var swiper2 = new Swiper(".logoSwiper", {
    slidesPerView: 5,
    spaceBetween: 40,
    loop: true,
    speed: 4000,   // Very smooth
    freeMode: true,
    freeModeMomentum: false,

    autoplay: {
        delay: -1,            // No delay
        disableOnInteraction: false,
        pauseOnMouseEnter: false // Don't pause on hover
    },

    breakpoints: {
        320: { slidesPerView: 2, spaceBetween: 20 },
        576: { slidesPerView: 3, spaceBetween: 25 },
        768: { slidesPerView: 4, spaceBetween: 30 },
        992: { slidesPerView: 5, spaceBetween: 40 }
    }
});




var swiper3 = new Swiper(".myTestimonial", {
    loop: true,
    speed: 800,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});