<!-- Front Home Page Header -->
<header id="myHeader" class="site-header">
	<nav class="navbar navbar-expand-lg">
		<div class="container">
			<div class="d-flex w-100 justify-content-between align-items-center">
				<div class="header-logo">
					<a class="navbar-brand" href="/">
						<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor-main-logo">
					</a>
				</div>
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
								@if(Route::currentRouteName() == 'partners' || Route::currentRouteName() == 'home__page')
									<ul>
										<li class="nav-item">
											<a class="nav-link active" aria-current="page" @if(Route::currentRouteName() == 'partners' )  href="#What-we-do-partners"   @else href="/#What-we-do" @endif>What We Do</a>
										</li>
										
										<li class="nav-item">
										  <a class="nav-link" @if(Route::currentRouteName() == 'partners' )  href="#how-it-works-partners"   @else href="/#how-it-works" @endif >
											How It Works
										  </a>
										</li>
										
										<li class="nav-item">
										  <a class="nav-link"  @if(Route::currentRouteName() == 'partners' )  href="#pricing-partners"   @else href="/#pricing" @endif >Pricing</a> 
										</li>
										<!--<li class="nav-item">
										  <a class="nav-link" href="#faq">FAQ</a>
										</li>-->
										<li class="nav-item">
											<a class="nav-link partner-login" href="{{ route('sp_login') }}">Partner Login</a>
										</li>
									</ul>
									
								@else 
									<ul>
										<li class="nav-item">
										  <a class="nav-link active"  href="{{ route('landing_page_new') }}">Home</a>
										</li>
										
										<li class="nav-item">
										  <a class="nav-link"  href="{{ route('howitworks') }}">How It works</a>
										</li>
										
										<li class="nav-item">
											<a class="nav-link" href="{{ route('employers') }}" >For employers	</a>
										</li>
										
										<li class="nav-item">
										  <a class="nav-link"  href="{{ route('employee_experience') }}" >Employee experience</a> 
										</li>
										<li class="nav-item">
										  <a class="nav-link"  href="{{ route('pricing') }}" >Pricing</a> 
										</li>
									</ul>
								@endif
								
							</div>
							
							@if(Route::currentRouteName() == 'login' )
								
								
							<div class="login-button auth-buttons">
								<ul>
									<li class="">
										<a class="cmnbtn primary-btn" href="{{url('user_register')}}">Request Information
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
											</svg>
										</a>
									</li>

									<li class="">
										<a class="cmnbtn secondary-btn" href="{{ route('sp_login') }}">Partner Login
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/></svg>
										</a>
									</li>
								</ul>
							</div>
								
							@elseif(Route::currentRouteName() == 'sp_login')
							
							<div class="login-button auth-buttons newtest">
								<ul>
									<li class="">
										<a class="cmnbtn primary-btn" href="{{url('login')}}">Employee Login 
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
											</svg>
										</a>
									</li>
									<li class="">
										<a class="cmnbtn secondary-btn" href="{{url('register')}}">Become a Partner 
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
											</svg>
										</a>
									</li>
								
								</ul>
							</div>
							
							@elseif(Route::currentRouteName() == 'advocate-login')
							<div class="login-button d-none" >
								<ul>
									
									<li class="">
										<a class="employee-login cmnbtn primary-btn" href="{{url('login')}}">Employee Login 
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
											</svg>
										</a>
									</li>
								</ul>
							</div>
							
							@elseif(Route::currentRouteName() == 'partners')
							<div class="login-button" >
								<ul>
									
									<li class="">
										<a class="employee-login cmnbtn primary-btn" href="{{url('register')}}">Become a Partner 
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
											</svg>
										</a>
									</li>
								</ul>
							</div>
							
							@elseif(Route::currentRouteName() == 'seeitworks')
								
							<div class="login-button">
								<ul>
									<li class="">
										<a class="employee-login cmnbtn primary-btn" href="{{url('checkfreetrialform')}}">CHECK FREE TRIAL ELIGIBILITY
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
											</svg>
										</a>
									</li>
									<li class="">
										<a href="https://meetings.hubspot.com/vincent335" target="_blank" class="header-bookdemo">Book a demo 
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
											</svg>
										</a>
									</li>
								</ul>
							</div>
							
							
							@else
							<div class="login-button">
								<ul>
									<li class="">
										<a class="employee-login cmnbtn primary-btn" href="{{url('login')}}">Employee Login 
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
											</svg>
										</a>
									</li>
									<li class="">
										<a href="https://meetings.hubspot.com/vincent335" target="_blank" class="header-bookdemo">Book a demo 
											<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
											</svg>
										</a>
									</li>
								</ul>
							</div>
								
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
	</nav>
	

</header>


	
