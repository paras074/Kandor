<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta property="og:image" content="{{ url('/') }}/assets/img/og-image.webp" />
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
	<meta property="og:image" content="{{ url('/') }}/assets/img/og-image.webp">


	<!-- Twitter Card Meta Tags -->
	<meta name="twitter:title" content="Kandor – Workplace Wellbeing That Works">
	<meta name="twitter:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks.">
	<meta name="twitter:image" content="{{ url('/') }}/assets/img/og-image.webp">

	<!-- LinkedIn Meta Tags -->
	<meta property="og:title" content="Kandor – Workplace Wellbeing That Works">
	<meta property="og:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks.">
	<meta property="og:url" content="{{ url('/') }}">
	<meta property="og:image" content="{{ url('/') }}/assets/img/og-image.webp">
	<meta property="og:image:width" content="500">
	<meta property="og:image:height" content="500">
	<meta property="og:type" content="website">




	<title>Kandor – Workplace Wellbeing That Works</title>
	<link rel="shortcut icon" href="{{ url('/') }}/assets/img/favicon.webp">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- Scripts -->
	<script src="{{ url('/') }}/assets/js/app.js" defer></script>

	<!-- Fonts -->
	<link rel="dns-prefetch" href="//fonts.gstatic.com">
	<!-- Styles -->
	<link href="{{ url('/') }}/assets/css/app.css" rel="stylesheet">
	<link rel="stylesheet" href="{{ url('/') }}/assets/css/owl.carousel.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.2.3/animate.min.css">
	<link rel="stylesheet" href="{{ url('/') }}/assets/css/custm-form.css?v=2.7">
	<link rel="stylesheet" href="{{ url('/') }}/assets/css/cstm-style.css?v=2.2126"> 

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="{{ url('/') }}/assets/fonts/stylesheet.css?v=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="{{ url('/') }}/assets/users/css/custom-style.css?v=2.12">
	<script src="https://code.jquery.com/jquery-3.6.1.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>


	
    <link rel="stylesheet" href="{{ url('/') }}/assets/front/css/kandor-front.css">

	<!-- Css Styles -->

</head>

<body class="current_route_name_{{ Route::current()->getName(); }}">

	<header class="custm_header_section">

		@if(Route::currentRouteName() != 'login' && Route::currentRouteName() != 'sp_login' && Route::currentRouteName() != 'home__page' && Route::currentRouteName() != 'user_register' && Route::currentRouteName() != 'register' && Route::currentRouteName() != 'password.request' && Route::currentRouteName() != 'password.reset' && Route::currentRouteName() != 'front.submit_review' && Route::currentRouteName() != 'partner.register.partner_register_or_edit' && Route::currentRouteName() != 'customer.questionnaire' && Route::currentRouteName() != 'home-kandor' && Route::currentRouteName() != 'front.assessment')

			@include('layouts.header_front')

		@endif

		@if(Route::currentRouteName() == 'home-kandor')
			@include('layouts.header_kandor_front')
		@endif
		
		

		

	</header>

	@if(Route::currentRouteName() != 'login' && Route::currentRouteName() != 'sp_login' && Route::currentRouteName() != 'user_register' && Route::currentRouteName() != 'register' && Route::currentRouteName() != 'password.request' && Route::currentRouteName() != 'password.reset' && Route::currentRouteName() != 'front.submit_review' && Route::currentRouteName() != 'partner.register.partner_register_or_edit' && Route::currentRouteName() != 'customer.questionnaire' && Route::currentRouteName() != 'home-kandor' && Route::currentRouteName() != 'front.assessment')
	<div class="font-sans text-gray-900 antialiased dfgfdh">
		@else
		<div class="font-sans text-gray-900 frontlogin">
			@endif
			{{ $slot }}
		</div>

		<footer class="footer_section">
			@if(Route::currentRouteName() != 'login' && Route::currentRouteName() != 'sp_login' && Route::currentRouteName() != 'home__page' && Route::currentRouteName() != 'user_register' && Route::currentRouteName() != 'register' && Route::currentRouteName() != 'password.request' && Route::currentRouteName() != 'password.reset' && Route::currentRouteName() != 'front.submit_review' && Route::currentRouteName() != 'partner.register.partner_register_or_edit' && Route::currentRouteName() != 'customer.questionnaire' && Route::currentRouteName() != 'home-kandor' && Route::currentRouteName() != 'front.assessment')

				@include('layouts.footer_front')

			@endif


			@if(Route::currentRouteName() == 'home-kandor')
				@include('layouts.footer_kandor_front')
			@endif

		</footer>
</body>

</html>