$(document).ready(function () {
    // Hero Slider (Bootstrap 4 Carousel)
    $('#heroCarousel').carousel({
        interval: 5000,
        pause: "hover"
    });


    // Mega Menu Hover Logic
    $('.btn-shop, .mega-menu').hover(
        function () { $('.mega-menu').stop(true, true).show(); },
        function () { $('.mega-menu').stop(true, true).hide(); }
    );



    // Testimonial Slider Initialization
    $('.testimonial-slider').slick({
        centerMode: true,
        centerPadding: '20%',
        slidesToShow: 3,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 4000,
        speed: 600,
        cssEase: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
        dots: true,
        arrows: true,
        prevArrow: $('.test-prev'),
        nextArrow: $('.test-next'),
        pauseOnHover: true,
        responsive: [
            {
                breakpoint: 992,
                settings: {
                    centerPadding: '10%',
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 768,
                settings: {
                    centerPadding: '0',
                    slidesToShow: 1,
                }
            }
        ]
    });

    // Sticky Header Logic
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $('.main-header').addClass('header-sticky');
        } else {
            $('.main-header').removeClass('header-sticky');
        }
    });

    // Scroll Reveal Animation
    function reveal() {
        var reveals = document.querySelectorAll(".reveal");
        for (var i = 0; i < reveals.length; i++) {
            var windowHeight = window.innerHeight;
            var elementTop = reveals[i].getBoundingClientRect().top;
            var elementVisible = 150;
            if (elementTop < windowHeight - elementVisible) {
                reveals[i].classList.add("active");

                // If the element is the stats counter, start the count
                if (reveals[i].classList.contains('stats-counter')) {
                    startCounters();
                }
            }
        }
    }

    // Counter Animation
    let countersStarted = false;
    function startCounters() {
        if (countersStarted) return;
        countersStarted = true;

        const counters = document.querySelectorAll('.count');
        const speed = 200;

        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    }

    window.addEventListener("scroll", reveal);
    // Initial check
    reveal();

    // Product Filter Logic
    $('.filter-btn').on('click', function () {
        const filter = $(this).attr('data-filter');

        // Update active button
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');

        // Filter products
        if (filter === 'all') {
            $('.product-item').removeClass('hidden');
        } else {
            $('.product-item').addClass('hidden');
            $(`.product-item.${filter}`).removeClass('hidden');
        }
    });
});


