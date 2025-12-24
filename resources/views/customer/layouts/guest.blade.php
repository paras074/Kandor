<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
		<meta property="og:image" content="{{url('/')}}/assets/Kandor_images/og-image.webp" />
		<meta property="og:image:width" content="500" />
		<meta property="og:image:height" content="500" />
		<meta property="og:title" content="Kandor – Workplace Wellbeing That Works" />
		<meta property="og:url" content="{{url('/')}}" />
		<meta property="og:site_name" content="Kandor" />
		<meta property="og:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks." />
		<meta property="og:type" content="Website" />


		<!-- WhatsApp Meta Tags -->
		<meta property="og:title" content="Kandor – Workplace Wellbeing That Works">
		<meta property="og:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks.">
		<meta property="og:url" content="{{url('/')}}">
		<meta property="og:image" content="{{url('/')}}/assets/Kandor_images/og-image.webp">


		<!-- Twitter Card Meta Tags -->
		<meta name="twitter:title" content="Kandor – Workplace Wellbeing That Works">
		<meta name="twitter:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks.">
		<meta name="twitter:image" content="{{url('/')}}/assets/Kandor_images/og-image.webp">

		<!-- LinkedIn Meta Tags -->
		<meta property="og:title" content="Kandor – Workplace Wellbeing That Works">
		<meta property="og:description" content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks.">
		<meta property="og:url" content="{{url('/')}}">
		<meta property="og:image" content="{{url('/')}}/assets/Kandor_images/og-image.webp">
		<meta property="og:image:width" content="500">
		<meta property="og:image:height" content="500">
		<meta property="og:type" content="website">
		<title>Kandor – Workplace Wellbeing That Works</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">

		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">	
		
     <!-- Scripts -->
    <script src="{{ url('/') }}/assets/js/app.js" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <!-- Styles -->
    <link href="{{ url('/') }}/assets/css/app.css" rel="stylesheet">
	<link rel="stylesheet" href="{{ url('/') }}/assets/css/custm-form.css?v=1.0">
	<!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

     <script  src="https://code.jquery.com/jquery-3.6.1.js"></script>
	 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
	 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
	  
    <!-- Css Styles -->
   
    </head>   
    <body>
	 <header>
	 @include('layouts.header_front')
	</header>
	
        <div class="font-sans text-gray-900 antialiased">
		
            {{ $slot }}
        </div>
	<footer>
	 @include('layouts.footer_front')
	</footer>
     </body>
</html>
