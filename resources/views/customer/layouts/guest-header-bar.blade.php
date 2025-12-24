<?php
// Set timezone to UK
    $now = \Carbon\Carbon::now('Europe/London');  
    $hour = $now->format('H');  

    // Determine the greeting
    if ($hour >= 5 && $hour < 12) {
        $greeting = "Good Morning";
    } elseif ($hour >= 12 && $hour < 17) {
        $greeting = "Good Afternoon";
    } elseif ($hour >= 17 && $hour < 21) {
        $greeting = "Good Evening";
    } else {
        $greeting = "Good Evening";
    }

	$user = Auth::user();
	$noti_count = 0;
	if($user){
		$chat = \App\Models\Chat::where('user_id', $user->id)->where('is_read', 0)->where('message_for', 'user')->get();
		$noti_count += count($chat);
	}

	$show_chat = false;
	$is_company_admin = false;
	$selected_tier = '';
	$company_id = '';
	if($user){
		if($user->companyreferrel != null || $user->companyreferrel != ''){
			$get_company_data = \App\Models\Ad_company::where('companyslug', $user->companyreferrel)->first();

			$company_id = $get_company_data->id;

			if($user->deactivate == 0){
				if($user->is_company_admin == 1){
					$is_company_admin = true;
				}else{
					$is_company_admin = false;
				}
			}else{
				$is_company_admin = false;
			}

			if($get_company_data){
				$get_tier = $get_company_data->tier;
				if($get_tier == 'kandor_advocate'){
					$selected_tier = 'Kandor Advocate Plan';
					$show_chat = true;
				}else{
					$selected_tier = 'Kandor Assess Plan';
				}
			}
		}
	}


?>

  
 
<div class="nk-sidebar-element nk-sidebar-head head_sidebar_nk new-linehead">
	<div class="nk-menu-trigger">
		<a href="#" class="nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu"><em class="icon ni ni-arrow-left">
			<img class="menu-icon" src="{{url('/assets/Kandor_images/left-arrow.svg')}}" alt="Icon"></em>
		</a>
		<!--<a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>-->
	</div>
	<!--<div class="nk-sidebar-brand">
		<a href="{{url('homenew')}}" class="logo-link nk-sidebar-logo">
		<h2 class="logo_txts d-none">Kandor</h2>
		<img class="das_logo_img" src="{{url('/assets/img/Kandor_Logo_Send.webp')}}" alt="Icon"> 
		</a>
	</div>-->
</div>
<div class="nk-sidebar nk-sidebar-fixed is-dark user-sidecdt" data-content="sidebarMenu">
	
	<div class="nk-sidebar-element nk-sidebar-body">
		<div class="nk-sidebar-content cstm_contant_sidebar">
			<div class="nk-sidebar-menu">
				<div class="side-menuss">
					<div class="username-wish">
						<div class="time-zone t">
							<h5><?php echo $greeting ?></h5>
							<h4 class="username">{{ Auth::user()->name }}</h4>
							@if($selected_tier != '')<small class="plan-symbol">{{$selected_tier}}</small>@endif
						</div>
					</div>
					<ul class="nk-menu usr_nk_menu_list">   
						<!--li class="nk-menu-heading">
							<h6 class="overline-title text-primary-alt">Use-Case Preview</h6></li-->
						<li class="nk-menu-item"><x-nav-link href="{{ url('/homenew') }}" class="nk-menu-link">
							<span class="nk-menu-icon"> <img class="menu-icon" src="{{url('/assets/Kandor_images/dashboard-icon.svg')}}" alt="Icon"> </span>
							<span class="nk-menu-text">{{ __('Home') }}</span></x-nav-link></li>

						<li class="nk-menu-item"><x-nav-link href="{{ url('/customer') }}/dashboard" :active="request()->routeIs('dashboard')" class="nk-menu-link">
							<span class="nk-menu-icon"> <img class="menu-icon" src="{{url('/assets/Kandor_images/user.svg')}}" alt="Icon"></span>
							<span class="nk-menu-text"></em>{{ __('Profile') }}</span></x-nav-link></li> 
							
						<li class="nk-menu-item"><x-nav-link href="{{ url('/wishlist') }}" class="nk-menu-link">
							<span class="nk-menu-icon"> <img class="menu-icon" src="{{url('/assets/Kandor_images/heart.svg')}}" alt="Icon"> </span>
							<span class="nk-menu-text">{{ __('Wishlist') }}</span></x-nav-link></li>
						

						@if(Auth::user()->email_verify =='1')
						@if(Auth::user()->user_status =='Approved' ) 
							
						<li class="nk-menu-item"><x-nav-link href="{{ url('/') }}/business_profile" :active="request()->routeIs('business_profile')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-growth"></em> </span><span class="nk-menu-text">{{ __('Business Profile') }}</span></x-nav-link></li> 
						
					<li class="nk-menu-item"><x-nav-link href="{{ url('/') }}/business_gallery" :active="request()->routeIs('business_gallery')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-img"></em></span><span class="nk-menu-text">{{ __('Gallery') }}</span></x-nav-link></li> 
					
					<li class="nk-menu-item"><x-nav-link href="{{url('/')}}/payment" :active="request()->routeIs('events')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-cc-alt2"> </em></span><span class="nk-menu-text">{{ __('Payment Method') }}</span></x-nav-link></li>
					
					@if( !empty(Auth::user()->Business_profile))
					
					<li class="nk-menu-item"><x-nav-link href="{{ url('/') }}/business_gallery" :active="request()->routeIs('business_gallery')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-img"></em></span><span class="nk-menu-text">{{ __('Gallery') }}</span></x-nav-link></li> 

					<li class="nk-menu-item"><x-nav-link href="{{url('/')}}/payment" :active="request()->routeIs('events')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-cc-alt2"> </em></span><span class="nk-menu-text">{{ __('Payment Method') }}</span></x-nav-link></li>

					@endif	
					@endif
					@if(Auth::user()->user_status =='approved' )
						@if( !empty(Auth::user()->companyreferrel))
						<!-- <li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/company" :active="request()->routeIs('events')" class="nk-menu-link">
							<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/account-information.svg')}}" alt="Icon"></span>
							<span class="nk-menu-text">{{ __('Account Information') }}</span></x-nav-link></li> -->
						@if(Auth::user()->user_wallets )
						<li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/wallet_history" :active="request()->routeIs('events')" class="nk-menu-link">
							<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/wallet-history.svg')}}" alt="Icon"></span>
							<span class="nk-menu-text">{{ __('Wallet History') }}</span></x-nav-link></li>
						@endif
						@endif
						<li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/order_history" :active="request()->routeIs('order_history')" class="nk-menu-link">
							<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/order-history.svg')}}" alt="Icon"></span>
							<span class="nk-menu-text">{{ __('Order History') }}</span></x-nav-link></li>


						<li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/personal-result" :active="request()->routeIs('customer.personal-result')" class="nk-menu-link">
							<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/heart.svg')}}" alt="Icon"></span>
							<span class="nk-menu-text">{{ __('My Scores') }}</span></x-nav-link></li>

						<!-- <li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/give_review" :active="request()->routeIs('give_review')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-chat-circle-fill"></em></span><span class="nk-menu-text">{{ __('Reviews') }}</span></x-nav-link></li> -->
						
					@endif	
					@endif		
						
						@if($show_chat)
							<li class="nk-menu-item"><x-nav-link href="{{url('customer/user-chat-history')}}" :active="request()->routeIs('user_chat_history')" class="nk-menu-link">
							<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/order-history.svg')}}" alt="Icon"></span>
							<span class="nk-menu-text">{{ __('Chat History') }} {{ $noti_count > 0 ? '('.$noti_count.')' : '' }}</span></x-nav-link></li>
						@endif
						
						@if($is_company_admin)
							<li class="nk-menu-item"><x-nav-link href="{{url('customer/view-company-report')}}/{{$company_id}}" :active="request()->routeIs('view_company_report')" class="nk-menu-link">
							<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/account-information.svg')}}" alt="Icon"></span>
							<span class="nk-menu-text">{{ __('View Company Report') }}</span></x-nav-link></li>
						@endif
						
						<li class="nk-menu-item"><x-nav-link href="{{url('customer/user-faqs')}}" :active="request()->routeIs('homenew')" class="nk-menu-link">
						<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/faq.svg')}}" alt="Icon"></span>
						<span class="nk-menu-text">{{ __('FAQ') }}</span></x-nav-link></li>

						<li class="nk-menu-item"><x-nav-link href="{{url('customer/help')}}" :active="request()->routeIs('help')" class="nk-menu-link">
						<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/help.svg')}}" alt="Icon"></span>
						<span class="nk-menu-text">{{ __('Help') }}</span></x-nav-link></li>

						<li class="nk-menu-item"><x-nav-link href="#" :active="request()->routeIs('homenew')" class="nk-menu-link" data-bs-toggle="modal" data-bs-target="#contactModal">
						<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/catalog.svg')}}" alt="Icon"></span>
						<span class="nk-menu-text">{{ __('Contact') }}</span></x-nav-link></li>
					
						<!--<li class="nk-menu-item"><x-nav-link href="{{url('/homenew')}}" :active="request()->routeIs('homenew')" class="nk-menu-link">
						<span class="nk-menu-icon">
						<em class="icon ni ni-b-opera"></em></em></span><span class="nk-menu-text">{{ __('Search Experiences') }}</span></x-nav-link></li>-->

						

						<li class="nk-menu-item logout">
							<form class="ueserlogutcstm" method="POST" action="{{ route('logout') }}">
								@csrf
							<x-responsive-nav-link :href="route('logout')"
									onclick="event.preventDefault();
												this.closest('form').submit();" class="nk-menu-link">
								<span class="nk-menu-icon"><img class="menu-icon" src="{{url('/assets/Kandor_images/logout.svg')}}" alt="Icon"></span>
								<span class="nk-menu-text">{{ __('Log Out') }}</span>
							</x-responsive-nav-link>
						</form>
					</li>
					
					</ul>
				</div>
				@if(Auth::user()->email_verify =='1')
				@if(Auth::user()->user_status =='approved' )
				@if( !empty(Auth::user()->companyreferrel))
				@if(Auth::user()->user_wallets )
				<div class="nk-sidebar-contentt" style="">
					<div class="walletbalnc">
					<p class="waltbalnc"><span>Wallet Balance</span>  {{ Auth::user()->user_wallets->amount }} GBP </p>
					<p class="waltuser"><span>End Date</span> {{ date('d M, Y', strtotime(Auth::user()->user_wallets->end_date)) }} </p></div></div>
					@endif
					@endif
					@endif
					@endif
			</div> 
		</div>

	</div>
	<!--div class="nk-sidebar-element nk-sidebar-footer">
	<div class="nk-sidebar-content">test</div>
	</div-->
</div>
<!-- Contact Info Modal -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered common-modal-popup">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="contactModalLabel">Contact Us</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
				<ul class="list-unstyled mb-0">
				  <li><i class="fa fa-phone"></i><strong>Phone:</strong> <a href="tel:+442039665819">+442039665819</a></li>
				  <li><i class="fa fa-envelope"></i><strong>Email:</strong> <a href="mailto:usersupport@k.works">usersupport@k.works</a></li>
				  <li><i class="fa fa-whatsapp"></i><strong>WhatsApp:</strong> <a href="https://wa.me/442039665819" target="_blank">+442039665819</a></li>
				</ul>
			</div>

		</div>
	</div>
</div>