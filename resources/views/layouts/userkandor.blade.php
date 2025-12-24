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
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.2.3/animate.min.css">	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">	
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">	
	<link rel="stylesheet" href="{{ url('/') }}/assets/Kandor_css/kandor-user-style.css">	
	<link rel="stylesheet" href="{{ url('/') }}/assets/Kandor_css/kandor-user-responsive.css">	
	<link rel="stylesheet" href="{{ url('/') }}/assets/Kandor_fonts/stylesheet.css?v=2">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-C2J6KPTWHT"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date());   gtag('config', 'G-C2J6KPTWHT'); </script>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-K6RZHK55');</script>
	<!-- End Google Tag Manager -->

</head>

<body class="">
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K6RZHK55"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->

			@include('layouts.Kandor_user_header')
	<div class="PagefullContainer">
		
		<div class="main-content">
			{{ $slot }}
		</div>
	</div>
	
	@include('layouts.Kandor_user_footer')
	
</body>

</html>