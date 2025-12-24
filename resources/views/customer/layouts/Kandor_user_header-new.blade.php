
<!-- Front Home Page Header -->

<header id="myHeader" class="site-header user-header">
	<nav class="navbar navbar-expand-lg">
		<div class="container">
			<div class="d-flex w-100 justify-content-between align-items-center">
				<div class="header-logo-menu">
				
					<div class="main-menu mobile-menuss">
						<button class="btn navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
							<span></span>
							<span></span>
							<span></span>
						</button>
						
						<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
							<div class="offcanvas-header">
								<a class="navbar-brand" href="/">
									<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor-main-logo">
								</a>
								<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
							</div>
							<div class="offcanvas-body align-items-center"> 
								<div class="nav-menu">
							<ul class="navbar-nav ms-auto mb-lg-0 navmenuitems">
							   <li class="">
									<a href="{{url('/listing?business_company_category=movement')}}" style="background: #FF632C">
										Movement
									</a>
								</li>
								<li class="">
								   <a href="{{url('/listing?business_company_category=mind')}}"  style="background: #FAD200">
									   Mind 
									</a>
								</li>
								<li class="">
								   <a href="{{url('/listing?business_company_category=leisure')}}"  style="background: #FF284B">
									   Leisure 
									</a>
								</li>
								 <li class="">
								   <a href="{{url('/listing?business_company_category=learning')}}"  style="background: #9146FA;color: #fff;">
									   Learning 
									</a>
								</li>
								   <li class="">
								   <a href="{{url('/listing?business_company_category=health')}}"  style="background: #A0005A;color: #fff;">
									   Health 
									</a>
								</li>
							</ul>
								</div>
							</div>
						</div>
					</div>
					<a class="navbar-brand" href="/">
						<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor-main-logo">
					</a>
				</div>
				<div class="top-left-main">
					<div class="main-menu desktop-menuss">
						<button class="btn navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
							<span></span>
							<span></span>
							<span></span>
						</button>
						
						<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
							<div class="offcanvas-header">
								<a class="navbar-brand" href="/">
									<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor-main-logo">
								</a>
								<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
							</div>
							<div class="offcanvas-body align-items-center"> 
								<div class="nav-menu">
							<ul class="navbar-nav ms-auto mb-lg-0 navmenuitems">
							   <li class="">
									<a href="{{url('/listing?business_company_category=movement')}}" style="background: #FF632C">
										Movement
									</a>
								</li>
								<li class="">
								   <a href="{{url('/listing?business_company_category=mind')}}"  style="background: #FAD200">
									   Mind 
									</a>
								</li>
								<li class="">
								   <a href="{{url('/listing?business_company_category=leisure')}}"  style="background: #FF284B">
									   Leisure 
									</a>
								</li>
								 <li class="">
								   <a href="{{url('/listing?business_company_category=learning')}}"  style="background: #9146FA;color: #fff;">
									   Learning 
									</a>
								</li>
								   <li class="">
								   <a href="{{url('/listing?business_company_category=health')}}"  style="background: #A0005A;color: #fff;">
									   Health 
									</a>
								</li>
							</ul>
								</div>
							</div>
						</div>
					</div>
					<div class="Kendor-user-search-block">
							<div class="Kendor-user-block">
								<ul class="menu_navigation">
								@if (Route::has('login'))
								@auth
									@if(Auth::user()->roles =='sprovider')
									<li>
										<a href="{{ url('/dashboard') }}">
											My Account
										</a>
									</li>
									@endif
									<li class="dropdown mynav">
										<a href="#" class="main-menu-toggle"><i class="fa-solid fa-circle-user"></i> <i class="fa-solid fa-bars"></i></a>
										<ul class="dropdown-menu">
										<li><a href="javascript:void(0);" class="tpl">
										<i class="fa-solid fa-user"></i> {{Auth::user()->firstname}}
										</a>
										</li>
										<li>
											<a class="tpl" href="{{ url('/homenew') }}">
											<i class="fa fa-dashboard" aria-hidden="true"></i><span>Dashboard</span>
											</a>
											</li>

											<li>
											<a class="tpl" href="{{ url('/customer') }}/dashboard">
											<i class="fa-solid fa-circle-user" aria-hidden="true"></i> <span>Profile Settings</span>
											</a>
											</li>

											<li>
                                          <a class="tpl" href="{{ url('wishlist') }}">
                                             <i class="fa-solid fa-heart" aria-hidden="true"></i> <span>Wishlist</span>
                                          </a>
                                       </li>
									   
											<li>
											<a class="tpl" href="{{url('/customer')}}/order_history"><i class="fa fa-arrows-alt" aria-hidden="true"></i><span>Order history</span> </a>
											</li>
											@if(Auth::user()->email_verify =='1')
												@if(Auth::user()->user_status =='approved' )
													@if( !empty(Auth::user()->companyreferrel))
														<li>
													<a class="tpl" href="{{url('/customer')}}/company">
													<i class="fa fa-info-circle" aria-hidden="true"></i>
													<span>Account Information</span>
													</a></li>
														<li>
														<a class="tpl" href="{{url('/customer')}}/wallet_history">
														<i class="fa fa-history" aria-hidden="true"></i>
														<span>Wallet History<span>
														</a>
														</li>
													@endif
												@endif
											@endif
											
											<li>
											<a class="tpl" href="{{url('customer/user-faqs')}}">
											<i class="fa fa-question-circle" aria-hidden="true"></i>
											<span>FAQ’s</span></a>
											</li>
											<li>
											<a class="tpl" href="tel:+442080261021">
											<i class="fa fa-phone" aria-hidden="true"></i>
											<span>Contact</span> </a>
											</li>

											<li class="submenu">
												<form method="POST" action="{{ route('logout') }}">
													@csrf  
													<a class="tpl" href="{{route('logout')}}" onclick="event.preventDefault(); this.closest('form').submit();">
													<i class="fa fa-sign-out" aria-hidden="true"></i><span>Logout</span>
													</a>
												</form>
											</li>
										</ul>
									</li>
									@else
										<li><a href="{{ route('login') }}">Login</a></li>
										<li><a href="{{ route('user_register') }}">Register</a></li>
									@endauth
									@endif
								</ul> 
							</div>	
						</div>
					</div>
			</div>
		</div>
	</nav>
</header>
