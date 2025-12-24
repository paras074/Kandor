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
		<link rel="shortcut icon" href="{{url('/')}}/assets/img/favicon.webp">
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- Styles -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">	
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.7.14/css/bootstrap-datetimepicker.min.css">
		<link rel="stylesheet" href="{{ url('/') }}/assets/fonts/stylesheet.css?v=1">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
	    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		
        <link rel="stylesheet" href="{{ url('/') }}/assets/users/css/image-uploader.min.css">
		<script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_SANDBOX_CLIENT_ID') }}"></script>
	
		<link rel="stylesheet" href="{{url('/')}}/assets/Kandor_css/kandor-user-style.css">
		<link rel="stylesheet" href="{{url('/')}}/assets/Kandor_css/kandor-user-responsive.css">
		<link rel="stylesheet" href="{{ url('/') }}/assets/users/css/kandor-new-user.css">
        <!-- Scripts -->
        <script src="{{ url('/') }}/assets/js/app.js" defer></script>     
    </head>
    
	<body class="nk-body bg-lighter npc-general has-sidebar tyty {{ Route::currentRouteName() }}">
	@include('customer.layouts.Kandor_user_header')
	<div class="cstm_app_root">
		<div class="container">
			<div class="nk-app-root">
				<div class="user-card">
					<div class="user-card-inner">
						<div class="user-avatar">
							<span>{{substr(Auth::user()->firstname, 0, 1)}}{{substr(Auth::user()->lastname, 0, 1)}}</span>
						</div>
						<div class="user-info">
							<span class="lead-text">{{ Auth::user()->name }}</span>
							<span class="sub-text dropdown-indicator">{{ Auth::user()->email }}</span>
						</div>
					</div>
				</div>
				<div class="nk-main new-nk-main-line">
					
					@include('customer.layouts.guest-header-bar') 
					<div class="nk-wrap new-line-wrep">
						<div class="cstm_nk_wrap">
							 @include('customer.layouts.sidebar_user')
							<!-- Page Content -->
							<div class="nk-content">
								<div class="container-fluid">
									<div class="nk-content-inner">
										<div class="nk-content-body">
											{{ $slot }}
										</div>
									</div>
								</div>
							</div>							
							<!-- Page Content -->
							
						</div>
					</div>
				</div> 
			</div>
			
			<!--<div class="nk-footer p-0">
				<div class="footer_nk_cust">
					<div class="container-fluid">
						<div class="nk-footer-wraps">
							<div class="row">
								<div class="col-lg-12 text-center">
									<div class="copyright_nk_footer"> 
										<p> Copyright © <script>document.write(new Date().getFullYear());</script> | All rights reserved </p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div> 
			</div>-->
		</div>
	</div>
	@include('customer.layouts.Kandor_user_footer')
	 
	
	<script src="{{ url('/') }}/assets/users/js/bundle.js"></script>
	<script src="{{ url('/') }}/assets/users/js/scripts.js"></script>
	<script src="{{ url('/') }}/assets/users/js/jquery.steps.js"></script>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.15.1/moment.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.7.14/js/bootstrap-datetimepicker.min.js"></script>
	<script src="{{ url('/') }}/assets/users/js/image-uploader.min.js"></script>
	




    <script type="text/javascript">
        $(function() {
           jQuery('#start_date_pic').datetimepicker({
                 format: 'L'
             });
			 jQuery('#end_date_pic').datetimepicker({
                 format: 'L'
             });
			 jQuery('#start_time_pic').datetimepicker({
                 format: 'LT'
             });
			 jQuery('#end_time_pic').datetimepicker({
                 format: 'LT'
             });
        });
    </script>
</body>
</html>

