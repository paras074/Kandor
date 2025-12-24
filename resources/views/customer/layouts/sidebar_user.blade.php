

		<div class="nk-header nk-header-fixed is-light" style="display: none;"> 
			<div class="container-fluid">
				<div class="nk-header-wrap">
					<div class="nk-menu-trigger d-xl-none ms-n1"><a href="#" class="nktabcstm_toggle nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a></div>
					<div class="nk-header-brand d-xl-none">
						<a href="javascript:" class="logo-link">
						<!--img class="logo-light logo-img" src="images/logo.png" srcset="images/logo2x.png 2x" alt="logo"><img class="logo-dark logo-img" src="images/logo-dark.png" srcset="images/logo-dark2x.png 2x" alt="logo-dark"-->
						<h2 class="logo_txts d-none">Kandor</h2>
						<img class="das_logo_img" src="../assets/img/Kandor_Logo_Send.webp" alt="Icon"></a> 
					</div>
					<div class="nk-header-news d-xl-block">
						<div class="nk-news-list">
					<a href="{{url('/homenew')}}" class="top-search">
						<div class="search-exp">
							  <span class="nk-menu-icon">
							<em class="icon ni ni-b-opera"style="color: #FFE9DF;"></em></span>
							<span class="nk-menu-text tstx">Go to Home and Start Searching...</span> 
						</div>
						</a>
						</div>
					</div>
					<div class="nk-header-tools">
						<ul class="nk-quick-nav">
							<li class="dropdown user-dropdown">
								<a href="javascript:" class="paylink dropdown-toggle" data-bs-toggle="dropdown">
									<div class="user-card">
										<div class="user-avatar"><span>{{substr(Auth::user()->firstname, 0, 1)}}{{substr(Auth::user()->lastname, 0, 1)}}</span></div>
										<div class="user-info "><span class="lead-text">{{ Auth::user()->name }}</span><span class="sub-text dropdown-indicator">{{ Auth::user()->email }}</span></div>
									</div>
								</a>
								<div class="dropdown-menu dropdown-menu-md dropdown-menu-end dropdown-menu-s1">
									<!--div class="dropdown-inner user-card-wrap bg-lighter d-none d-md-block">
										<div class="user-card">
											<div class="user-avatar"><span>PL</span></div>
											<div class="user-info"><span class="lead-text">{{ Auth::user()->name }}</span><span class="sub-text">{{ Auth::user()->email }}</span></div>
										</div>
									</div-->
									<div class="dropdown-inner">
										<ul class="link-list">
											<li><a href="{{url('/customer/updateprofile')}}"><em class="icon ni ni-user-alt"></em><span>View Profile</span></a></li>
										
											<li>
												<x-slot name="trigger">
													<button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
														<div>{{ Auth::user()->name }}</div>

														<div class="ml-1">
															<svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
																<path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
															</svg>
														</div>
													</button>
												</x-slot>
											</li>
											
											<li>
												<x-slot name="content">
													<!-- Authentication -->
													<form method="POST" action="{{ route('logout') }}">
														@csrf

														<a href="route('logout')"
																onclick="event.preventDefault();
																			this.closest('form').submit();">
															<span class="nk-menu-icon"><em class="icon ni ni-signout"></em></span><span class="nk-menu-text">{{ __('Log Out') }}</span>
														</a>
													</form>
												</x-slot>
												
											</li>
										</ul>
									</div>
									<div class="dropdown-inner">
										<ul class="link-list">
											<li>
												<form method="POST" action="{{ route('logout') }}">
													@csrf

													<a href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
														<span class="nk-menu-icon"><em class="icon ni ni-signout"></em></span><span class="nk-menu-text">{{ __('Log Out') }}</span>
													</a>
												</form>
											</li>
										</ul>
									</div>
								</div>
							</li>
							<!--li class="dropdown notification-dropdown me-n1">
								<a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown">
									<div class="icon-status icon-status-info"><em class="icon ni ni-bell"></em></div>
								</a>
								<div class="dropdown-menu dropdown-menu-xl dropdown-menu-end dropdown-menu-s1">
									<div class="dropdown-head"><span class="sub-title nk-dropdown-title">Notifications</span><a href="#">Mark All as Read</a></div>
									<div class="dropdown-body">
										<div class="nk-notification">
											<div class="nk-notification-item dropdown-inner">
												<div class="nk-notification-icon"><em class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em></div>
												<div class="nk-notification-content">
													<div class="nk-notification-text">You have requested to <span>Widthdrawl</span></div>
													<div class="nk-notification-time">2 hrs ago</div>
												</div>
											</div>
											<div class="nk-notification-item dropdown-inner">
												<div class="nk-notification-icon"><em class="icon icon-circle bg-success-dim ni ni-curve-down-left"></em></div>
												<div class="nk-notification-content">
													<div class="nk-notification-text">Your <span>Deposit Order</span> is placed</div>
													<div class="nk-notification-time">2 hrs ago</div>
												</div>
											</div>
										</div>
									</div>
									<div class="dropdown-foot center"><a href="#">View All</a></div>
								</div>
							</li-->
						</ul>
					</div>
				</div>
			</div>
		</div>
		
		
				