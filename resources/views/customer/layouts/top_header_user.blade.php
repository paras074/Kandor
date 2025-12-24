<div class="nk-sidebar nk-sidebar-fixed is-dark " data-content="sidebarMenu">
				<div class="nk-sidebar-element nk-sidebar-head">
					<div class="nk-menu-trigger"><a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em class="icon ni ni-arrow-left"></em></a><a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a></div>
					<div class="nk-sidebar-brand">
						<a href="javascript:" class="logo-link nk-sidebar-logo"><!--img class="logo-light logo-img" src="images/logo.png" srcset="images/logo2x.png 2x" alt="logo"><img class="logo-dark logo-img" src="images/logo-dark.png" srcset="images/logo-dark2x.png 2x" alt="logo-dark"--><h2 class="logo_txts">Kandor</h2></a>
					</div>
				</div>
				<div class="nk-sidebar-element nk-sidebar-body">
					<div class="nk-sidebar-content">
						<div class="nk-sidebar-menu" data-simplebar>
							<ul class="nk-menu"> 
								<!--li class="nk-menu-heading">
									<h6 class="overline-title text-primary-alt">Use-Case Preview</h6></li-->
								<li class="nk-menu-item"><x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user-list"></em></span><span class="nk-menu-text">{{ __('Dashboard') }}</span></x-nav-link></li>
								
								@if(Auth::user()->email_verify =='1')
								@if(Auth::user()->user_status =='Approved' ) 
									
								<li class="nk-menu-item"><x-nav-link href="{{ url('/') }}/business_profile" :active="request()->routeIs('business_profile')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-growth"></em></span><span class="nk-menu-text">{{ __('Business Profile') }}</span></x-nav-link></li> 
							
							@if( !empty(Auth::user()->Business_profile))
							
							<li class="nk-menu-item"><x-nav-link href="{{ url('/') }}/business_gallery" :active="request()->routeIs('business_gallery')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-growth"></em></span><span class="nk-menu-text">{{ __('Gallery') }}</span></x-nav-link></li> 
							<li class="nk-menu-item"><x-nav-link href="{{url('/')}}/payment" :active="request()->routeIs('events')" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-growth"></em></span><span class="nk-menu-text">{{ __('Payment Method') }}</span></x-nav-link></li>
							
						
							
							@endif	
                            @endif	
							@endif									 
								
								<!--li class="nk-menu-item has-sub"><a href="javascript:" class="nk-menu-link nk-menu-toggle"><span class="nk-menu-icon"><em class="icon ni ni-file-docs"></em></span><span class="nk-menu-text">AML / KYCs</span></a>
									<ul class="nk-menu-sub">
										<li class="nk-menu-item"><a href="javascript:" class="nk-menu-link"><span class="nk-menu-text">KYC List - Regular</span></a></li>
										<li class="nk-menu-item"><a href="javascript:" class="nk-menu-link"><span class="nk-menu-text">KYC Details - Regular</span></a></li>
									</ul>
								</li-->
								<li class="nk-menu-item">
									<form method="POST" action="{{ route('logout') }}">
										@csrf
									<x-responsive-nav-link :href="route('logout')"
											onclick="event.preventDefault();
														this.closest('form').submit();" class="nk-menu-link">
										<span class="nk-menu-icon"><em class="icon ni ni-signout"></em></span><span class="nk-menu-text">{{ __('Log Out') }}</span>
									</x-responsive-nav-link>
								</form>
							</li>
							
							</ul>
						</div>
					</div>
				</div>
			</div>