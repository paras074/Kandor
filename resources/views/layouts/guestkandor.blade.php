<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta property="og:image" content="{{ url('/') }}/assets/Kandor_images/og-image.webp" />
	<meta property="og:image:width" content="500" />
	<meta property="og:image:height" content="500" />
	<meta property="og:title" content="Kandor – Workplace Wellbeing That Works" />
	<meta property="og:url" content="{{ url('/') }}" />
	<meta property="og:site_name" content="Kandor" />
	<meta property="og:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks." />
	<meta property="og:type" content="Website" />


	<!-- WhatsApp Meta Tags -->
	<meta property="og:title" content="Kandor – Workplace Wellbeing That Works">
	<meta property="og:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks.">
	<meta property="og:url" content="{{ url('/') }}">
	<meta property="og:image" content="{{ url('/') }}/assets/Kandor_images/og-image.webp">


	<!-- Twitter Card Meta Tags -->
	<meta name="twitter:title" content="Kandor – Workplace Wellbeing That Works">
	<meta name="twitter:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks.">
	<meta name="twitter:image" content="{{ url('/') }}/assets/Kandor_images/og-image.webp">

	<!-- LinkedIn Meta Tags -->
	<meta property="og:title" content="Kandor – Workplace Wellbeing That Works">
	<meta property="og:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks.">
	<meta property="og:url" content="{{ url('/') }}">
	<meta property="og:image" content="{{ url('/') }}/assets/Kandor_images/og-image.webp">
	<meta property="og:image:width" content="500">
	<meta property="og:image:height" content="500">
	<meta property="og:type" content="website">
	
	<title>Kandor – Workplace Wellbeing That Works</title>
	<link rel="shortcut icon" href="{{ url('/') }}/assets/Kandor_images/favicon.webp">
	
	
	<!-- CSS STYLES -->
	
	<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
	
	<link rel="stylesheet" href="{{ url('/') }}/assets/Kandor_css/bootstrap.min.css">
			
	<link rel="stylesheet" href="{{ url('/') }}/assets/Kandor_css/kandor-style.css">
	
	<link rel="stylesheet" href="{{ url('/') }}/assets/Kandor_css/kandor-responsive.css">
	
	<link rel="stylesheet" href="{{ url('/') }}/assets/Kandor_fonts/stylesheet.css?v=1">
	<link rel="stylesheet" href="{{ url('/') }}/assets/Kandor_css/kandor-step-form.css">
	
	 <!--<link rel='stylesheet' href='http://cdn.jsdelivr.net/jquery.slick/1.6.0/slick.css'>-->
	
	
	
	<!-- JS -->
	
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
	<script src="{{ url('/') }}/assets/Kandor_js/bootstrap.bundle.min.js"></script>
	<script src="{{ url('/') }}/assets/Kandor_js/kandor-script.js"></script>
	
	<!-- Google tag (gtag.js) --> 
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-C2J6KPTWHT"></script> 
	<script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date());   gtag('config', 'G-C2J6KPTWHT'); </script>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-K6RZHK55');</script>
<!-- End Google Tag Manager -->
	
</head>

<body class="current_route_name_{{ Route::current()->getName(); }}">

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K6RZHK55"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

	@include('layouts.Kandor_main_header')
	<div class="PagefullContainer">
		<div class="main-content">
			{{ $slot }}
			
		</div>
	</div>
	@include('layouts.Kandor_main_footer')
	
	
</body>
<script src='https://cdn.jsdelivr.net/jquery.slick/1.6.0/slick.min.js'></script>


<script>

//verticle slider


$('.slick-carousel').slick({
    vertical: true,
    verticalSwiping: true,
    slidesToShow: 8,
    slidesToScroll: 2,
    autoplay: true,
    autoplaySpeed: 1000, // Smooth autoplay speed
    speed: 2000,
    cssEase: 'linear',
    infinite: true,
    arrows: false,
    touchMove: false,
    swipeToSlide: true,
    swipe: false,
    pauseOnHover: false, // Prevents pause on hover
    centerMode: true,   // Centers slides
    centerPadding: '0', // Removes padding for centered slides
    responsive: [
        {
            breakpoint: 1024, // For screens 1024px and below
            settings: {
                slidesToShow: 8,
            }
        },
        {
            breakpoint: 768, // For screens 768px and below
            settings: {
                slidesToShow: 5,
                verticalSwiping: false, // Disable vertical swiping for smaller screens
            }
        },
        {
            breakpoint: 480, // For screens 480px and below
            settings: {
                slidesToShow: 4,
                verticalSwiping: false,
				autoplaySpeed: 1000,
				speed: 2000,
   
            }
        }
    ]
});





// Owl Carousel for trusted slider
$(document).ready(function(){
    $(".trusted-slider").owlCarousel({ 
        loop: true,
        margin: 30,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        responsive: {
            0: { items: 4, margin: 15, },
            600: { items: 5 },
            1000: { items: 7 }
        } 
    });
});

// Owl Carousel for testimonials slider with fade-in/out
$(document).ready(function () {
    $('.testimonials-slider').owlCarousel({
        loop: true,
        margin: 30,
        nav: true,
        dots: true,
        autoplay: false,
        autoplayTimeout: 5000,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        responsive: {
            0: { items: 1 },
            768: { items: 1 },
            1200: { items: 1 }
        }
    });
});

// Tab Toggle Functionality
function openPlans(evt, planName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(planName).style.display = "block";
  evt.currentTarget.className += " active";
}

// Toggle Switch Functionality
function toggleSwitch(checkbox) {
    const yearlyContent = document.getElementById("yearly");
    const monthlyContent = document.getElementById("monthly");
    const yearlyLabel = document.getElementById("yearlyLabel");
    const monthlyLabel = document.getElementById("monthlyLabel");

    if (checkbox.checked) {
        yearlyContent.style.display = "none";
        monthlyContent.style.display = "block";
        yearlyLabel.classList.remove("active");
        monthlyLabel.classList.add("active");
    } else {
        yearlyContent.style.display = "block";
        monthlyContent.style.display = "none";
        yearlyLabel.classList.add("active");
        monthlyLabel.classList.remove("active");
    }
}

// Initialize the default state on page load
//window.onload = function () {
//    const toggle = document.getElementById("tabToggle");
//    toggle.checked = true; 
//    toggleSwitch(toggle); 
//};


// Sticky Header
window.onscroll = function() {myFunction()};

var header = document.getElementById("myHeader");
var sticky = header.offsetTop;

function myFunction() {
  if (window.pageYOffset > sticky) {
    header.classList.add("sticky");
  } else {
    header.classList.remove("sticky");
  }
}

// Detect if the device is touch or non-touch, and browser specifics
$(function() {
    var html = $('html');
    if (!("ontouchstart" in window)) {
        html.addClass("noTouch");
    }
    if ("ontouchstart" in window) {
        html.addClass("isTouch");
    }
    if (document.documentMode || /Edge/.test(navigator.userAgent)) {
        if (navigator.appVersion.indexOf("Trident") === -1) {
            html.addClass("isEDGE");
        } else {
            html.addClass("isIE isIE11");
        }
    }
    if (navigator.appVersion.indexOf("MSIE") !== -1) {
        html.addClass("isIE");
    }
    if (navigator.userAgent.indexOf("Safari") != -1 && navigator.userAgent.indexOf("Chrome") == -1) {
        html.addClass("isSafari");
    }

    // On Screen detection for animation
    $.fn.isOnScreen = function() {
        var elementTop = $(this).offset().top,
            elementBottom = elementTop + $(this).outerHeight(),
            viewportTop = $(window).scrollTop(),
            viewportBottom = viewportTop + $(window).height();
        return elementBottom > viewportTop && elementTop < viewportBottom;
    };

    function detection() {
        for (var i = 0; i < items.length; i++) {
            var el = $(items[i]);
            if (el.isOnScreen()) {
                el.addClass("in-view");
            } else {
                el.removeClass("in-view");
            }
        }
    }

    var items = document.querySelectorAll("*[data-animate-in], *[data-detect-viewport]"),
        waiting = false,
        w = $(window);

    w.on("resize scroll", function() {
        if (waiting) return;
        waiting = true;
        detection();

        setTimeout(function() {
            waiting = false;
        }, 100);
    });

    $(document).ready(function() {
        setTimeout(function() {
            detection();
        }, 500);

        for (var i = 0; i < items.length; i++) {
            var d = 0, el = $(items[i]);
            if (items[i].getAttribute("data-animate-in-delay")) {
                d = items[i].getAttribute("data-animate-in-delay") / 1000 + "s";
            } else {
                d = 0;
            }
            el.css("transition-delay", d);
        }
    });
});

</script>

</html>