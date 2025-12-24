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

	$bus_prof = \App\Models\Business_profile::where('user_id', $user_id)->where('profile_status', 'completed')->first();

	if ($bus_prof) {
		$get_integrate_payment = $bus_prof->integrate_payment;
		$get_integrate_calendar = $bus_prof->integrate_calendar;
		$get_integrate_zoom = $bus_prof->integrate_zoom;

		$get_integrate_normal_review = $bus_prof->integrate_normal_review;
		$get_integrate_google_review = $bus_prof->integrate_google_review;

		// echo $get_integrate_google_review;

		if ($get_integrate_payment == 1) {
			$get_is_payment_connected = \App\Models\Payment_detail::where('user_id', $user_id)->where('connect_stripe', 'connected')->first();
			if ($get_is_payment_connected) {
				$full_integrate_payment = 1;
			} else {
				$full_integrate_payment = 0;
			}
		} else {
			$full_integrate_payment = 1;
		}
		
		if ($get_integrate_calendar == 1) {
			$get_is_calendar_connected = \App\Models\Calendar_access_token::where('user_id', $user_id)->where('code', '!=', '')->where('refresh_token', '!=', '')->first();
			if ($get_is_calendar_connected) {
				$full_integrate_calendar = 1;
			} else {
				$full_integrate_calendar = 0;
			}
		} else {
			$full_integrate_calendar = 1;
		}
		
		if ($get_integrate_zoom == 1) {
			$get_is_zoom_connected = \App\Models\Zoom_access_token::where('user_id', $user_id)->where('connect_zoom', 'connected')->first();
			if ($get_is_zoom_connected) {
				$full_integrate_zoom = 1;
			} else {
				$full_integrate_zoom = 0;
			}
		} else {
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

<div class="nk-sidebar nk-sidebar-fixed is-dark " data-content="sidebarMenu">
	<div class="nk-sidebar-element nk-sidebar-head head_sidebar_nk">
		<div class="nk-menu-trigger">
			<a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu">
				<em class="icon ni ni-arrow-left"></em></a><a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em>
			</a>
		</div>
		<div class="nk-sidebar-brand">
			<a href="javascript:" class="logo-link nk-sidebar-logo">
				<h2 class="logo_txts d-none">Kandor</h2>
				<img class="das_logo_img" src="../assets/img/Kandor_Logo_Send.webp" alt="Icon" />
			</a>
		</div>
	</div>
	<div class="nk-sidebar-element nk-sidebar-body">
		<div class="nk-sidebar-content cstm_contant_sidebar">
			<div class="nk-sidebar-menu" data-simplebar>
				<ul class="nk-menu usr_nk_menu_list">
					<li class="nk-menu-item"><x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-dashlite"></em></span><span class="nk-menu-text">{{ __('Dashboard') }}</span></x-nav-link></li>
					<li class="nk-menu-item"><x-nav-link href="{{ url('/') }}/business_profile" :active="request()->routeIs('business_profile')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-growth"></em></span><span class="nk-menu-text">{{ __('Business Profile') }}</span></x-nav-link></li>
					@if(Auth::user()->email_verify =='1')
						@if(Auth::user()->user_status =='Approved' )
							@if( !empty(Auth::user()->Business_profile))
								@if(Auth::user()->Business_profile->profile_status == 'completed')

									<li class="nk-menu-item">
										<x-nav-link href="{{ url('/') }}/order-journey" :active="request()->routeIs('partner.order_journey')" class="nk-menu-link">
											<span class="nk-menu-icon"><em class="icon ni ni-swap"></em></span>
											<span class="nk-menu-text">{{ __('Order Journey') }}</span>
										</x-nav-link>
									</li>

									<li class="nk-menu-item">
										<x-nav-link href="{{ url('/') }}/services_order_detail" :active="request()->routeIs('services_order_detail')" class="nk-menu-link">
											<span class="nk-menu-icon"><em class="icon ni ni-layers"></em></span>
											<span class="nk-menu-text">{{ __('Order History') }}</span>
										</x-nav-link>
									</li>

									<li class="nk-menu-item">
										<x-nav-link href="{{ url('/') }}/business_gallery" :active="request()->routeIs('business_gallery')" class="nk-menu-link">
											<span class="nk-menu-icon"><em class="icon ni ni-img"></em></span>
											<span class="nk-menu-text">{{ __('Gallery') }}</span>
										</x-nav-link>
									</li>

									<li class="nk-menu-item">
										<x-nav-link href="{{ url('/') }}/accreditation" :active="request()->routeIs('accreditation')" class="nk-menu-link">
											<span class="nk-menu-icon"><em class="icon ni ni-table-view-fill"></em></span>
											<span class="nk-menu-text">{{ __('Accreditation') }}</span>
										</x-nav-link>
									</li>

									<!-- <li class="nk-menu-item @if($full_integrate_calendar == 0) integration_pending @endif ">
										<x-nav-link href="{{url('/')}}/google_calendar" :active="request()->routeIs('google_calendar')" class="nk-menu-link">
											<span class="nk-menu-icon"><em class="icon ni ni-calender-date"></em></span>
											<span class="nk-menu-text">{{ __('Google Calendar') }}</span>
										</x-nav-link>
										@if($full_integrate_calendar == 0) <span class="task-message">Task incomplete</span> @endif
									</li> -->

									<!-- <li class="nk-menu-item @if($full_integrate_zoom == 0) integration_pending @endif ">
										<x-nav-link href="{{url('/')}}/zoom" :active="request()->routeIs('zoom')" class="nk-menu-link">
											<span class="nk-menu-icon"><em class="icon ni ni-video"></em></span>
											<span class="nk-menu-text">{{ __('Zoom') }}</span>
										</x-nav-link>
										@if($full_integrate_zoom == 0) <span class="task-message">Task incomplete</span> @endif
									</li> -->

									<li class="nk-menu-item @if($taskpending == 1) integration_pending @endif">
										<x-nav-link href="{{url('/')}}/google_review" :active="request()->routeIs('google_review')" class="nk-menu-link">
											<span class="nk-menu-icon">
												<em class="icon ni ni-chat-circle-fill"></em>
											</span>
											<span class="nk-menu-text">{{ __('Reviews') }}</span>
										</x-nav-link>
										@if($taskpending == 1) <span class="task-message">Task incomplete</span> @endif
									</li>
									<li class="nk-menu-item"><x-nav-link href="{{ url('/reports') }}" :active="request()->routeIs('reports')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-pen2"></em></span><span class="nk-menu-text">{{ __('Order Summary') }}</span></x-nav-link></li>

									<li class="nk-menu-item"><x-nav-link href="{{ url('/summary_reports') }}" :active="request()->routeIs('summary_reports')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-growth"></em></span><span class="nk-menu-text">{{ __('Monthly Report') }}</span></x-nav-link></li>
									
									<li class="nk-menu-item"><x-nav-link href="{{ url('/bank-detail') }}" :active="request()->routeIs('bank_detail')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-table-view-fill"></em></span><span class="nk-menu-text">{{ __('Bank Details') }}</span></x-nav-link></li>
								@endif
							@endif
						@endif
					@endif
					
					

					<li class="nk-menu-item">
						<form class="ueserlogutcstm" method="POST" action="{{ route('logout') }}">
							@csrf
							<x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault();this.closest('form').submit();" class="nk-menu-link">
								<span class="nk-menu-icon"><em class="icon ni ni-signout"></em></span><span class="nk-menu-text">{{ __('Log Out') }}</span>
							</x-responsive-nav-link>
						</form>
					</li>
				</ul>
			</div>
		</div>
	</div>
</div>