<?php
	$get_user = Auth::user();
	$user = Auth::user();
	if($get_user){
		$user_id = $get_user->id;
		$current_month = \Carbon\Carbon::now()->format('m-Y');
		$default_flows = [
			'stage_one_assessment_opened',
			'stage_one_assessment_done'
		];
		$expected_flow_map = [];
		$pending_pillar_id = [];
		$health_pillars = \App\Models\Health_pillar::where('have_stage_1_assessment', 1)->orderBy('order_by', 'ASC')->get();
		$health_pillars = $health_pillars->toArray();
		foreach ($health_pillars as $pillar) {
			$name = $pillar['name'];
			$expected_flow_map[$pillar['id']] = $default_flows;
		}
		$main_status = 'completed';
		foreach ($health_pillars as $pillar) {
			$pillarId = $pillar['id'];
			$pillar_name = $pillar['name'];
			$userFlows = \App\Models\Point_submission::where('user_id', $user_id)
				->where('pillar_id', $pillarId)
				->where('month', $current_month)
				->pluck('flow_name')
				->unique()
				->toArray();
			$expected_flows = $expected_flow_map[$pillarId];
			if (array_diff($expected_flows, $userFlows)) {
				$pending_pillar_id[] = $pillarId;
				$status = 'not_completed';
				$main_status = 'not_completed';
			} else {
				$status = 'completed';
			}
		}
	}

	if($main_status == 'not_completed'){
		?>
			@if(!Route::is('front.assessment'))
				<script>location.href = "{{url('homenew')}}";</script>
			@endif 
		<?php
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

	$get_all_main_categories = \App\Models\Main_categories::get();

?>

<!-- Front Home Page Header -->

<header id="myHeader" class="site-header user-header">
	<nav class="navbar navbar-expand-lg">
		<div class="container">
			<div class="d-flex w-100 justify-content-between align-items-center">
				<div class="header-logo">
					<a class="navbar-brand" href="/">
						<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor-main-logo">
					</a>
				</div>
				<div class="top-left-main">
				<div class="main-menu">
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

									@foreach($get_all_main_categories as $key => $value)
										<li class="">
											<a href="@if(!Route::is('front.assessment')){{url('/listing?business_company_category=')}}{{$value->slug}}@else javascript:void(0) @endif" style="color:{{$value->text_color}}; background:{{$value->primary_color}}">{{$value->name}}</a>
										</li>
									@endforeach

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
									<a href="#" class="main-menu-toggle"><i class="fa-solid fa-circle-user"></i>

									@if(!empty(Auth::user()->companyreferrel) && Auth::user()->user_wallets)
										<p class="gbp-user-i">£@if(Auth::user()->user_wallets){{Auth::user()->user_wallets->amount}}@else 0 @endif</p>
									@endif

									<i class="fa-solid fa-bars"></i></a>
									<ul class="dropdown-menu">

										<li>
											<a href="javascript:void(0);" class="tpl">
												<i class="fa-solid fa-user"></i> {{Auth::user()->firstname}}
											</a>
										</li>
										<li>
											<a class="tpl" href="{{ url('/homenew') }}">
												<i class="fa fa-dashboard" aria-hidden="true"></i><span>Home</span>
											</a>
										</li>
										<li>
											<a class="tpl" href="{{ url('/customer') }}/dashboard">
												<i class="fa-solid fa-circle-user" aria-hidden="true"></i> <span>Profile</span>
											</a>
										</li>
										<li>
											<a class="tpl" href="{{ url('wishlist') }}">
												<i class="fa-solid fa-heart" aria-hidden="true"></i> <span>Wishlist</span>
											</a>
										</li>
										@if(Auth::user()->email_verify =='1')
											@if(Auth::user()->user_status =='approved' )
												@if( !empty(Auth::user()->companyreferrel))
													<!-- <li>
														<a class="tpl" href="{{url('/customer')}}/company">
															<i class="fa fa-info-circle" aria-hidden="true"></i>
															<span>Account Information</span>
														</a>
													</li> -->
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
											<a class="tpl" href="{{url('/customer')}}/order_history"><i class="fa fa-arrows-alt" aria-hidden="true"></i><span>Order history</span> </a>
										</li>
											<li>
												<a class="tpl" href="{{url('/customer')}}/personal-result">
													<i class="fa-solid fa-heart" aria-hidden="true"></i>
													<span>My Scores</span>
												</a>
											</li>
											@if($show_chat)
											<li>
												<a class="tpl" href="{{url('customer/user-chat-history')}}">
													<i class="fa fa-comments-o" aria-hidden="true"></i>
													<span>Chat History</span>
												</a>
											</li>
										@endif

										@if($is_company_admin)
											<li>
												<a class="tpl" href="{{url('customer/view-company-report')}}/{{$company_id}}">
													<i class="fa fa-file-text-o" aria-hidden="true"></i>
													<span>View Company Report</span>
												</a>
											</li>
										@endif
										
										<li>
											<a class="tpl" href="{{url('customer/user-faqs')}}">
												<i class="fa fa-question-circle" aria-hidden="true"></i>
												<span>FAQ</span>
											</a>
										</li>

										<li>
											<a class="tpl" href="{{url('customer/help')}}">
												<i class="fa fa-handshake-o" aria-hidden="true"></i>
												<span>Help</span>
											</a>
										</li>

										<li>
											<a class="tpl" href="#" data-bs-toggle="modal" data-bs-target="#contactModal">
												<i class="fa fa-phone" aria-hidden="true"></i>
												<span>Contact</span> 
											</a>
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
