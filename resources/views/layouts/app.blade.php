<?php
	$user_id = Auth::user()->id;

	$get_integrate_payment = '';
	$get_integrate_calendar = '';
	$get_integrate_zoom = '';

	$get_integrate_normal_review = '';
	$get_integrate_google_review = '';
	$task_pending = '';


	$full_integrate_payment = '';
	$full_integrate_calendar = '';
	$full_integrate_zoom = '';

	$full_integrate_normal_review = '';
	$full_integrate_google_review = '';

	$taskpending = '';

	$bus_prof = \App\Models\Business_profile::where('user_id', $user_id)->where('profile_status', 'completed')->first();

	if($bus_prof){
		$get_integrate_payment = $bus_prof->integrate_payment;
		$get_integrate_calendar = $bus_prof->integrate_calendar;
		$get_integrate_zoom = $bus_prof->integrate_zoom;

		$get_integrate_normal_review = $bus_prof->integrate_normal_review;
		$get_integrate_google_review = $bus_prof->integrate_google_review;
		
		if ($get_integrate_payment == 1){
			$get_is_payment_connected = \App\Models\Payment_detail::where('user_id', $user_id)->where('connect_stripe', 'connected')->first();
			if($get_is_payment_connected){
				$full_integrate_payment = 1;
			}else{
				$full_integrate_payment = 0;
			}
		}else{
			$full_integrate_payment = 1;
		}
	
	
		if ($get_integrate_calendar == 1){
			$get_is_calendar_connected = \App\Models\Calendar_access_token::where('user_id', $user_id)->where('code', '!=', '')->where('refresh_token', '!=', '')->first();	
			if($get_is_calendar_connected){
				$full_integrate_calendar = 1;
			}else{
				$full_integrate_calendar = 0;
			}
		}else{
			$full_integrate_calendar = 1;
		}
	
		if ($get_integrate_zoom == 1){
			$get_is_zoom_connected = \App\Models\Zoom_access_token::where('user_id', $user_id)->where('connect_zoom', 'connected')->first();
			if($get_is_zoom_connected){
				$full_integrate_zoom = 1;
			}else{
				$full_integrate_zoom = 0;
			}
		}else{
			$full_integrate_zoom = 1;
		}


		// if google review integration is 1 then check their api and place id (if exist then taskpending = 0 else taskpending = 1)
		// uncomment below if want to show

		// if($get_integrate_google_review == 1){
		$get_api_and_placeid = 	\DB::table('partner_google_reviews')
			->where('user_id', $user_id)
			->where('status', 1)
			->whereNotNull('api_key')
			->whereNotNull('place_id')
			->first();

			if($get_api_and_placeid){
				$taskpending = 0;
			}else{
				$taskpending = 0; // make it 1 if it also required
			}

		// }else{
			// if($get_integrate_normal_review == 1){
			// 	$taskpending = 0;
			// }else{
				// $taskpending = 1;
			// }
		// }



	}

	$full_integrate_zoom = 1;
	$full_integrate_payment = 1;
	$full_integrate_calendar = 1;
	
?>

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
		<meta property="og:description"content="Real change starts with real insight. Kandor helps companies unlock performance by addressing what truly holds people back — with science, not surface-level perks." />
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
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Styles -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.7.14/css/bootstrap-datetimepicker.min.css">
        <link rel="stylesheet" href="{{ url('/') }}/assets/css/app.css">
        <link rel="stylesheet" href="{{ url('/') }}/assets/users/css/theme.css">
        <link rel="stylesheet" href="{{ url('/') }}/assets/users/css/custom.css?v=2.3">
        <link rel="stylesheet" href="{{ url('/') }}/assets/users/css/dashlite.css"> 
		<link rel="stylesheet" href="{{ url('/') }}/assets/users/css/custom-style.css?v=2.63">
        <link rel="stylesheet" href="{{ url('/') }}/assets/users/css/image-uploader.min.css">
		<link rel="stylesheet" href="{{ url('/') }}/assets/css/cstm-business-style.css?v=2.223">
		<link rel="stylesheet" href="{{ url('/') }}/assets/fonts/stylesheet.css?v=1">
		<link rel="stylesheet" href="{{ url('/') }}/assets/users/css/cstm-admin.css?v=2.5">
		<link rel="stylesheet" href="{{ url('/') }}/assets/users/css/partner.css?v=1.7">
		<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

		<!-- Daterangepicker -->
		<!-- Include Required Prerequisites -->
		<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />		
		<!-- Daterangepicker -->
		
        <!-- Scripts -->
        <script src="{{ url('/') }}/assets/js/app.js" defer></script>

    </head>
    
	<body class="nk-body bg-lighter npc-general has-sidebar ">
	<div class="cstm_app_root">
		<div class="container-fluid">
			<div class="nk-app-root">
				<div class="nk-main ">
					@include('layouts.top_header_user')
					 @include('layouts.guest-header-bar')
					<div class="nk-wrap">
						<div class="cstm_nk_wrap"> 
							 @include('layouts.sidebar_user')
							<!-- Page Content -->
							<div class="nk-content">
								<div class="container-fluid">
									<div class="nk-content-inner">


										@if($taskpending == 1 || $full_integrate_calendar == 0 || $full_integrate_zoom == 0)
											<div class="alert alert-danger message_info" role="alert">
												<strong>Your profile is incomplete, please complete the tasks highlighted in your toolbar.</strong>
											</div>
										@endif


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
			<div class="nk-footer p-0">
				<div class="footer_nk_user">
					<div class="container-fluid">
						<div class="nk-footer-wraps">
							<div class="row">
								<div class="col-lg-12 text-center">
									<div class="copyright_nk_footer"> 
										<p> Copyright © <script>document.write(new Date().getFullYear());</script> | All Rights Reserved </p>
									</div>
								</div>
							</div> 
						</div>
					</div>
				</div> 
			</div>
		</div>
	</div>
	
	 
	
	<script src="{{ url('/') }}/assets/users/js/bundle.js?v=1.5"></script>
	<script src="{{ url('/') }}/assets/users/js/scripts.js"></script>
	<script src="{{ url('/') }}/assets/users/js/jquery.steps.js?v=3.3"></script>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.15.1/moment.min.js"></script>
	<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script> -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.7.14/js/bootstrap-datetimepicker.min.js"></script>
	<script src="{{ url('/') }}/assets/users/js/image-uploader.min.js"></script>

	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    
</body>
</html>

