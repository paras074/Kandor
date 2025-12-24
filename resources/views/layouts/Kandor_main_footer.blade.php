<!-- Front Home Page Header -->


@if(Route::currentRouteName() == 'partners')
<footer class="footer">
	<div class="booking-block" data-animate-in="fadeIn" data-animate-in-delay="150">
		<div class="container">
			<div class="col-12">
				<div class="booking-header-block">
					<div class="booking-block-inner">
						<h4>If you agree with the Kandor message and believe that we, as health professionals, can support employees with your solution, join the revolution</h4>
						<p>Join a growing list of phenomenal partners around the world that are changing employees lives for the better, one journey at a time</p>
						<div class="demo-button-new-p">
							<a href="https://meetings-eu1.hubspot.com/amarques/andre-video-call-kandor" target="_blank" class="employee-login cmnbtn primary-btn">Book a demo
								<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
								</svg>
							</a>
							
								<a href="{{url('register')}}" target="_blank" class="employee-login cmnbtn primary-btn">Become a partner 
								<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
								</svg>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-block" data-animate-in="fadeIn" data-animate-in-delay="150">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-12">
					<div class="footer-blocks">
						<div class="footer-mail-logo">
							<div class="footer-logo">
								<a href="">
									<img src="/assets/Kandor_images/k-logo.svg" alt="kandor logo">
								</a>
							</div>
							<div class="footer-mail">
								<h4>Get in touch</h4>
								<a href="mailto:hello@k.works">hello@k.works</a>  
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-12">
					<div class="footer-blocks">
						<h5>Support</h5>
						<div class="ft-links">
							<p>
								<a href="tel:+442039665819"><i class="fa-solid fa-phone"></i> +442039665819</a>
								<a href="mailto:usersupport@k.works"><i class="fa-solid fa-envelope"></i>usersupport@k.works</a>
								<a href="mailto:partnersupport@k.works"><i class="fa-solid fa-envelope"></i>partnersupport@k.works</a>
							</p>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-12">
					<div class="footer-blocks">
						<h5>PRODUCT</h5>
						<ul>
							<li>
								<a href="/#how-it-works">How It Works</a>
							</li>
							<li>
								<a href="/#pricing">Pricing</a>
							</li>
							<li>
								<a href="#">Privacy Policy</a>
							</li>
							<li>
								<a href="#">Terms Of Service</a>
							</li>
						</ul>
						<div class="social-block">
							<a href="https://www.linkedin.com/company/kandorworks/"><i class="fa-brands fa-linkedin-in"></i></a>
							<a href="https://www.instagram.com/k.works/"><i class="fa-brands fa-instagram"></i></a>
						</div>
					</div>
				</div>
			</div>
			<hr>
			<div class="row pb-5 align-items-center">
				<div class="col-md-6 col-12">
					<div class="kandor-copyrightlogo">
						<a href="">
							<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo">
						</a>
					</div>
				</div>
				<div class="col-md-6 col-12">
					<div class="kandor-copyright ">
						<p>Kandor &copy; I 2025 All rights reserved</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>


@elseif(Route::currentRouteName() == 'home__page')

<?php

	$logic_class = "";

	if(Route::currentRouteName() == 'login' || Route::currentRouteName() == 'sp_login' || Route::currentRouteName() == 'partner.register.partner_register_or_edit' || Route::currentRouteName() == 'password.request'  || Route::currentRouteName() == 'advocate-login' ||  Route::currentRouteName() == 'users_privacy_policy'   || Route::currentRouteName() == 'partners_privacy_policy'   || Route::currentRouteName() == 'users_terms_and_conditions'   || Route::currentRouteName() == 'partners_terms_and_conditions'){
		$logic_class = "login_register";
	}

?>

<footer class="footer <?= $logic_class ?>">
	<div class="booking-block" data-animate-in="fadeIn" data-animate-in-delay="150">
		<div class="container">
			<div class="col-12">
				<div class="booking-header-block">
					<div class="booking-block-inner">
						<h4>Join companies nationwide achieving<br> 90%  employee satisfaction with Kandor.</h4>
						<p>Kandor is the wellbeing engine that drives real change — not just offers perks. We activate progress through personalised support and measurable insight, helping you benchmark wellbeing and boost performance, productivity, and retention.</p>
						<div class="demo-button">
							<a href="https://meetings.hubspot.com/vincent335" target="_blank" class="employee-login cmnbtn primary-btn">Book a demo
								<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
								</svg>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-block" data-animate-in="fadeIn" data-animate-in-delay="150">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-12">
					<div class="footer-blocks">
						<div class="footer-mail-logo">
							<div class="footer-logo">
								<a href="">
									<img src="/assets/Kandor_images/k-logo.svg" alt="kandor logo">
								</a>
							</div>
							<div class="footer-mail">
								<h4>Get in touch</h4>
								<a href="mailto:hello@k.works">hello@k.works</a>  
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-12">
					<div class="footer-blocks">
						<h5>Support</h5>
						<div class="ft-links">
							<p>
								<a href="tel:+442039665819"><i class="fa-solid fa-phone" ></i> +442039665819</a>
								<a href="mailto:usersupport@k.works"><i class="fa-solid fa-envelope"></i>usersupport@k.works</a>
								<a href="mailto:partnersupport@k.works"><i class="fa-solid fa-envelope"></i>partnersupport@k.works</a>
							</p>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-12">
					<div class="footer-blocks">
						<h5>PRODUCT</h5>
						<ul>
							<li>
								<a href="/#how-it-works">How It Works</a>
							</li>
							<li>
								<a href="/#pricing">Pricing</a>
							</li>
							<li>
								<a href="#">Privacy Policy</a>
							</li>
							<li>
								<a href="#">Terms Of Service</a>
							</li>
						</ul>
						<div class="social-block">
							<a href="https://www.linkedin.com/company/kandorworks/"  target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
							<a href="https://www.instagram.com/k.works/"  target="_blank"><i class="fa-brands fa-instagram"></i></a>
						</div>
					</div>
				</div>
			</div>
			<hr>
			<div class="row pb-5 align-items-center">
				<div class="col-md-6 col-12">
					<div class="kandor-copyrightlogo">
						<a href="">
							<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo">
						</a>
					</div>
				</div>
				<div class="col-md-6 col-12">
					<div class="kandor-copyright ">
						<p>Kandor &copy; I 2025 All rights reserved</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>




@else

<?php

	$logic_class = "";

	if(Route::currentRouteName() == 'login' || Route::currentRouteName() == 'sp_login' || Route::currentRouteName() == 'partner.register.partner_register_or_edit' || Route::currentRouteName() == 'password.request'  || Route::currentRouteName() == 'advocate-login' ||  Route::currentRouteName() == 'users_privacy_policy'   || Route::currentRouteName() == 'partners_privacy_policy'   || Route::currentRouteName() == 'users_terms_and_conditions'   || Route::currentRouteName() == 'partners_terms_and_conditions'){
		$logic_class = "login_register";
	}

?>

<footer class="footer <?= $logic_class ?>">
	<div class="booking-block" data-animate-in="fadeIn" data-animate-in-delay="150">
		<div class="container">
			<div class="col-12">
				<div class="booking-header-block">
					<div class="booking-block-inner">
						<h4>Join companies nationwide achieving<br> 90%  employee satisfaction with Kandor.</h4>
						<p>Kandor is the wellbeing engine that drives real change — not just offers perks. We activate progress through personalised support and measurable insight, helping you benchmark wellbeing and boost performance, productivity, and retention.</p>
						<div class="demo-button">
							<a href="https://meetings.hubspot.com/vincent335" target="_blank" class="employee-login cmnbtn primary-btn">Book a demo
								<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
								</svg>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-block" data-animate-in="fadeIn" data-animate-in-delay="150">
		<div class="container">
			<div class="row">
				<div class="col-md-5 col-12 col-md-flx5">
					<div class="footer-blocks">
						<div class="footer-mail-logo">
							<div class="footer-logo">
								<a href="">
									<img src="/assets/Kandor_images/k-logo.svg" alt="kandor logo">
								</a>
							</div>
							<div class="footer-mail">
								<h4>Get in touch</h4>
								<a href="mailto:hello@k.works">hello@k.works</a>  
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-12 col-md-flx5">
					<div class="footer-blocks">
						<h5>Support</h5>
						<div class="ft-links">
							<p>
								<a href="tel:+442039665819"><i class="fa-solid fa-phone" ></i> +442039665819</a>
								<a href="mailto:usersupport@k.works"><i class="fa-solid fa-envelope"></i>usersupport@k.works</a>
								<a href="mailto:partnersupport@k.works"><i class="fa-solid fa-envelope"></i>partnersupport@k.works</a>
							</p>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-12 col-md-flx10">
					<div class="footer-blocks">
						<h5>Kandor</h5>
						<div class="menu-footer-flex">
							<ul class="left-right-list">
								<li>
								   <a href="{{url('/howitworks')}}">How it works</a>
								</li>
								<li>
									<a href="{{url('/employers')}}">For employers</a>
								</li>
								<li>
									<a href="{{url('/employee_experience')}}">Employee experience</a>
								</li>
								<li>
									<a href="{{url('/pricing')}}">Pricing</a>
								</li>
							
							</ul>
							<ul class="left-right-list">
								<li>
									<a href="{{url('/login')}}">Employee login</a>
								</li>
								<li>
									<a href="{{url('/sp_login')}}">Partner login</a>
								</li>
								<li>
									<a href="#">Privacy policy</a>
								</li>
								<li>
									<a href="#">Terms of service</a>
								</li>
							
							</ul>
							
						</div>
						<div class="social-block">
							<a href="https://www.linkedin.com/company/kandorworks/"  target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
							<a href="https://www.instagram.com/k.works/"  target="_blank"><i class="fa-brands fa-instagram"></i></a>
						</div>
					</div>
				</div>
			</div>
			<hr>
			<div class="row pb-5 align-items-center">
				<div class="col-md-6 col-12">
					<div class="kandor-copyrightlogo">
						<a href="">
							<img src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo">
						</a>
					</div>
				</div>
				<div class="col-md-6 col-12">
					<div class="kandor-copyright ">
						<p>Kandor &copy; I 2025 All rights reserved</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>


@endif