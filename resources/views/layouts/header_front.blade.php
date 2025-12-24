
<!-- Header Starts Here -->
<header class="kandor-main-header">
	<nav class="navbar navbar-expand-lg">
		<div class="container header-top-bar">
			
					<a class="navbar-brand" href="/">
						<img src="/assets/front/kandor-img/kandor-logo.png" alt="Logo-Kandor">
					</a>
					
						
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
									</a></li>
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
										<!--<li>
										<a class="tpl" href="{{url('/customer')}}/give_review">
										<i class="fa fa-comments-o" aria-hidden="true"></i><span>Reviews</span> </a>
										</li>-->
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

					<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
						  <span></span>
						  <span></span>
						  <span></span>
						</button>
						
					<div class="collapse navbar-collapse" id="navbarSupportedContent"> 
						
						<ul class="navbar-nav ms-auto mb-lg-0 navmenuitems">
						   <li class="">
								<a href="{{url('/listing?business_company_category=movement')}}" style="background: #FFE9DF">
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
							   <a href="{{url('/listing?business_company_category=learning')}}"  style="background: #9146FA">
								   Learning 
								</a>
							</li>
							   <li class="">
							   <a href="{{url('/listing?business_company_category=health')}}"  style="background: #A0005A">
								   Health 
								</a>
							</li>
						</ul>
						
						
					</div>
				
					
			
		</div>
	</nav>
</header>

@if( Route::is('search-results') || Route::is('search-results-new'))
<section class="search-middle-home">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="form-search-bar">
                        <div class="kandor-ai-search">
                            <div class="kandor-top-search">
                                <form class="ai_search list_search_formcstm" action="#" method="GET">
                                    <!-- <input type="hidden" name="_token" value="9R0nwpHFV3sFaY43IeKP4AfigiK3kaEz6nLEFgW4"> -->
                                    <div class="form_cstm_filed_kandor">
                                        <div class="form-group_list" style="width: 100% !important;">
                                            <input class="list_control search_text" type="text" name="search_text" required
                                                placeholder="A bit anxious? Full of energy? Bored of being inside?"
                                                value="" />
                                        </div>
                                        <div class="filed_kandor_cstm">

                                            <div class="form-group_list">
                                                <input type="text" id="keywords"
                                                    class="main__address list_control keywords_class normal_search_ai_cl keywords_class_ai keywords_class_auto_google"
                                                    required name="keyword" placeholder="Postcode" value='' />
                                                <div class="my-location" onclick="getLocation('normal_search_ai_cl')"><a
                                                        href="javascript:void(0)" id="curr-loc-ai__old"><i
                                                            class="fas fa-map-marker-alt" style="color: #9146FA;"></i> My
                                                        Current Location</a></div>
                                            </div>

                                            <div class="cstm_btnlist">
                                                <input class="cstmadvancebtnserch" onclick="nlp_search('not_reset', 'from_field')" type="button"
                                                    name="submit" value="Search" />
                                                <svg width="8" height="11" viewBox="0 0 8 11" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z"
                                                        fill="white" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif



<section id="myHeader" class="header_section" style="display: none;">
	<style>
		@media only screen and (max-width: 575px) {
			nav.bottom_nav ul {
				flex-wrap: nowrap;
				display: flex;
				gap: 4px;
			}
			nav.bottom_nav li a{
				font-size: 12px;
			}
		}
	</style>
	<div class="mid_menu_header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-3 col-md-4 col-sm-3 col-4">
					<div class="header_logo text-left">
						<a class="headerlogo" href="{{ url('/homenew') }}">
							<h2 class="logotext d-none">Kandor</h2>
							<img class="logo_img" src="{{url('/assets/img/Kandor_Logo_Send.webp')}}" alt="Icon"/>
						</a> 
					</div>	
				</div>
				<div class="col-lg-9 col-md-8 col-sm-9 col-8">
					<div class="header_navigation">
						<form action="{{ url('/search_listing') }}" style="margin: 0px;">
							<div class="search_cstm_keyword">
								<div class="cstmsearch_inner" onclick="expand_field()">
									<input type="text" id="box_cstm" placeholder="Search business name..." class="search__box" name="search_key" required autocomplete="off" onkeyup="getPData()">
									<button type="submit">
										<i class="fas fa-search search__icon" id="icon"></i>
									</button>
								</div>  
								<div id="suggestion-box" class="suggestion-box">

								</div>
							</div>
						</form>
						<div class="header_innr_st">
							
							<div id="mySidenavs" class="sidenavs">
							  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
							  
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
										@if(Auth::user()->roles =='guest')
											
											@if(Auth::user()->email_verify =='1')
												@if(Auth::user()->user_status =='approved' )
													@if( !empty(Auth::user()->companyreferrel))
														@if(Auth::user()->user_wallets )
														<li>
															<a>
																<i class="fa fa-user-circle" style="margin: 0 3px 0 0;"></i>  
																@if(Auth::user()->user_wallets->amount == 0)
																	£0.00
																@else
																	£{{ Auth::user()->user_wallets->amount }}
																@endif
															</a>
														</li>
														@endif
													@endif
												@endif
											@endif
											
										@endif
		                      
										<li class="dropdown mynav">
											<a href="#" class="main-menu-toggle">
												{{Auth::user()->firstname}} <i class="fas fa-caret-down"></i>
											</a>
											<ul class="dropdown-menu">
												<li>
												<a class="tpl" href="{{ url('/customer') }}/dashboard">
												<i class="fa fa-dashboard" aria-hidden="true"></i><span>Dashboard</span>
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
												<!--<li>
												<a class="tpl" href="{{url('/customer')}}/give_review">
												<i class="fa fa-comments-o" aria-hidden="true"></i><span>Reviews</span> </a>
												</li>-->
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

							<span class="toggle_menu" onclick="openNav()">
							<i class="fa fa-bars" aria-hidden="true"></i></span>
						</div>
					</div>
				</div>
                 <div class="col-md-12">
                    <nav class="bottom_nav">
                        <ul>
                        <li class="list-btn">
                            <a href="{{url('/listing?business_company_category=movement')}}">
                                Movement
                            </a>
                        </li>
                        <li class="list-btn">
                           <a href="{{url('/listing?business_company_category=mind')}}">
                               Mind 
                            </a>
                        </li>
						<li class="list-btn">
                           <a href="{{url('/listing?business_company_category=leisure')}}">
                               Leisure 
                            </a>
                        </li>
						 <li class="list-btn">
                           <a href="{{url('/listing?business_company_category=learning')}}">
                               Learning 
                            </a>
                        </li>
						   <li class="list-btn">
                           <a href="{{url('/listing?business_company_category=health')}}">
                               Health 
                            </a>
                        </li>                        
                        </ul>
                    </nav>
                </div>
			</div>
		</div>
	</div>
</section>
	<script>
$(document).ready(function() {
    // Toggle dropdown menu on click
    $('.main-menu-toggle').click(function(e) {
        e.preventDefault();
        $(this).next('.dropdown-menu').stop(true, true).slideToggle(200);
    });

    // Close dropdown if clicked outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.mynav').length) {
            $('.dropdown-menu').slideUp(200);
        }
    });
});

</script>	
