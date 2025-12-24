<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta property="og:image" content="{{ url('/') }}/assets/img/og-image.webp"/>
        <meta property="og:image:width" content="500" />
		<meta property="og:image:height" content="500" />
		<meta property="og:title" content="Kandor – Workplace Wellbeing That Works"/>
		<meta property="og:url" content="{{ url('/') }}"/>
		<meta property="og:site_name" content="Kandor"/>
		<meta property="og:description"content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks." />
		<meta property="og:type" content="Website"/>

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
        <link rel="shortcut icon" href="{{ url('/') }}/assets/img/favicon.webp" >
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <!-- Scripts -->
    <script src="{{ url('/') }}/assets/js/app.js" defer></script>
    <!-- Fonts -->
    <link rel="stylesheet" href="{{ url('/') }}/assets/fonts/stylesheet.css?v=1">
    <!-- Styles -->
    <link href="{{ url('/') }}/assets/css/app.css" rel="stylesheet">
	<link rel="stylesheet" href="{{ url('/') }}/assets/admin/css/custom.css">

    <link rel="stylesheet" href="{{ url('/') }}/assets/front/css/kandor-front.css">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head> 
    <body>
	
        <div class="font-sans text-gray-900 antialiased sdsffgh">
		
            {{ $slot }} 
        </div>
	
    </body>
</html>
