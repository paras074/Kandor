<style>
.user-sidecdt{
	z-index: 0;
}
.booking-block {
display:none;
}
.footer {
    padding:  0 !important; 
    margin:  0 !important;  
}
</style>   
<div class="nk-sidebar nk-sidebar-fixed is-dark user-sidecdt" data-content="sidebarMenu">
				<div class="nk-sidebar-element nk-sidebar-head head_sidebar_nk">
					<div class="nk-menu-trigger"><a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em class="icon ni ni-arrow-left"></em></a><a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a></div>
					<div class="nk-sidebar-brand">
						<a href="{{url('homenew')}}" class="logo-link nk-sidebar-logo">
						<h2 class="logo_txts d-none">Kandor</h2>
						<img class="das_logo_img" src="{{url('/assets/img/Kandor_Logo_Send.webp')}}" alt="Icon">
						</a>
					</div>
				</div>
				<div class="nk-sidebar-element nk-sidebar-body">
					<div class="nk-sidebar-content cstm_contant_sidebar">
						<div class="nk-sidebar-menu" data-simplebar>
							<ul class="nk-menu usr_nk_menu_list"> 
								<!--li class="nk-menu-heading">
									<h6 class="overline-title text-primary-alt">Use-Case Preview</h6></li-->
								<li class="nk-menu-item"><x-nav-link href="{{ url('/customer') }}/dashboard" :active="request()->routeIs('dashboard')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-dashlite"></em></span><span class="nk-menu-text">{{ __('Profile Settings') }}</span></x-nav-link></li>

								<li class="nk-menu-item"><x-nav-link href="{{ url('/homenew') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-activity"></em></span><span class="nk-menu-text">{{ __('Dashboard') }}</span></x-nav-link></li>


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
                            	<li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/company" :active="request()->routeIs('events')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-puzzle"></em></span><span class="nk-menu-text">{{ __('Account Information') }}</span></x-nav-link></li>
                            	@if(Auth::user()->user_wallets )
                            	<li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/wallet_history" :active="request()->routeIs('events')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-money"></em></span><span class="nk-menu-text">{{ __('Wallet History') }}</span></x-nav-link></li>
                            	@endif
                            	@endif
                            	<li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/order_history" :active="request()->routeIs('order_history')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user-list"></em></span><span class="nk-menu-text">{{ __('Order History') }}</span></x-nav-link></li>

								<li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/personal-result" :active="request()->routeIs('customer.personal-result')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-opt-dot"></em></span><span class="nk-menu-text">{{ __('Personal Results') }}</span></x-nav-link></li>

                            	<!-- <li class="nk-menu-item"><x-nav-link href="{{url('/customer')}}/give_review" :active="request()->routeIs('give_review')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-chat-circle-fill"></em></span><span class="nk-menu-text">{{ __('Reviews') }}</span></x-nav-link></li> -->
                            	
                            @endif	
							@endif									 
								
								<li class="nk-menu-item"><x-nav-link href="{{url('customer/user-faqs')}}" :active="request()->routeIs('homenew')" class="nk-menu-link"><span class="nk-menu-icon">
								<em class="icon ni ni-question"></em></span><span class="nk-menu-text">{{ __('FAQ') }}</span></x-nav-link></li>
								
								<li class="nk-menu-item"><x-nav-link href="tel:+442080261021" :active="request()->routeIs('homenew')" class="nk-menu-link"><span class="nk-menu-icon">
								<em class="icon ni ni-contact"></em></span><span class="nk-menu-text">{{ __('Contact') }}</span></x-nav-link></li>
							
								<!--<li class="nk-menu-item"><x-nav-link href="{{url('/homenew')}}" :active="request()->routeIs('homenew')" class="nk-menu-link">
								<span class="nk-menu-icon">
								<em class="icon ni ni-b-opera"></em></em></span><span class="nk-menu-text">{{ __('Search Experiences') }}</span></x-nav-link></li>-->

								

								<li class="nk-menu-item">
									<form class="ueserlogutcstm" method="POST" action="{{ route('logout') }}">
										@csrf
									<x-responsive-nav-link :href="route('logout')"
											onclick="event.preventDefault();
														this.closest('form').submit();" class="nk-menu-link">
										<span class="nk-menu-icon"><em class="icon ni ni-signout"></em></span><span class="nk-menu-text">{{ __('Log Out') }}</span>
									</x-responsive-nav-link>
								</form>
							</li>
							
							</ul>
							@if(Auth::user()->email_verify =='1')
							@if(Auth::user()->user_status =='approved' )
							@if( !empty(Auth::user()->companyreferrel))
							@if(Auth::user()->user_wallets )
							<div class="nk-sidebar-contentt" style="">
								<div class="walletbalnc">
								<p class="waltbalnc">Wallet Balance : {{ Auth::user()->user_wallets->amount }} GBP </p>
								<p class="waltuser">End Date : {{ Auth::user()->user_wallets->end_date }} </p></div></div>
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