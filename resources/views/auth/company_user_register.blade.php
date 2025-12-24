<x-kandorguest-layout>

	<?php
		$show_email_domain = 'yes';
		if(isset($_GET['comp']) && $_GET['comp'] != '' && $_GET['comp'] == 'coppermakersquare'){
			$show_email_domain = 'no';
		}
	?>

	<style>
		header, footer {display: none}
		.is-invalid {border: 1px solid red !important;}
	</style>

	<div class="kandor-multistep-form">

		<div class="multistep-form-header">
			<div class="container">
				<div class="kandor-multi-flex">
					<div class="kandor-logo">
						<a href="#">
							<img class="circle-img" src="{{ url('/assets/Kandor_images/kandor-other-logo.png')}}">
						</a>
					</div>
					<div class="progress-wrapper">
						<div class="progress">
							<div class="progress-bar" id="progressBar" role="progressbar" style="width: 0%;"></div>
						</div>
						<div id="progressPointer" class="progress-pointer">
							<span class="percentage-counter ">0</span>
						</div>
					</div>
					<div class="step-login">
						<a class="cmnbtn primary-btn" href="{{url('login')}}">Login 
							<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
							</svg>
						</a>
					</div>
				</div>
			</div>
		</div>

		<div class="kandor-multistep-body">
			<div class="container">
				<form id="multiStepForm" class="wrapper-common">
					<?php
						$readonly = '';
						$get_company = '';
						if(isset($_REQUEST['comp'])){
							$get_company = \App\Models\Ad_company::select('*')->where('companyslug', $_REQUEST['comp'])->first();
						}
						if(isset($_REQUEST['comp']) && $get_company && $get_company != ''){
							$companyreferrel = Request::get('comp');
							$readonly = "readonly";
						?>
						<input type="hidden" value="{{$companies->companyname}}" name="companyname" />
						<input type="hidden" value="{{$companyreferrel}}" name="companyreferrel" />
						<input type="hidden" value="{{$companies->company_credit_type}}" name="companytype" />
						<input type="hidden" value="{{$companies->company_credit_amount}}" name="companyamt" />
						<?php
						} else {
						?>
						<input type="hidden" name="companyname" />
						<input type="hidden" name="companyreferrel" />
						<input type="hidden" name="companytype" />
						<input type="hidden" name="companyamt" />
					<?php
					}
					?>  

					<!-- Step 1 -->
					<div class="form-step active">
						<div class="form-block">
							<div class="heading-block">
								<h2>Welcome to Kandor - where real change starts.</h2>
								<p>Most people want to feel better — they just don’t always know where to start. That’s why your employer partnered with Kandor: we’re here to understand where you’re at, help you see what’s possible, and guide you every step of the way. This isn’t just access to support. <i>We are the support.</i></p>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<!-- Step 2 -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>Your employer partnered with Kandor for one reason: YOU.</h2>
								<p>This is your space to make progress in the areas that matter most to you — from fitness to lifestyle, sleep to finances. Explore support that fits your life, your way.</p>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<!-- Step 3 name -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What’s Your Full Name?</h2>
							</div>
							<div class="form-group">
								<div class="input-group">
									<input type="text" class="form-control" id="name" name="name" required>
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<!-- Step 3.1 User gender -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What is your gender?</h2>
							</div>
							<div class="form-group mulitcheck justify-content-center">
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="gender" id="male" value="male" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="male">Male</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="gender" id="female" value="female" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="female">Female</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="gender" id="no-preference" value="no-preference" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="no-preference">Non-Binary</label>
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<!-- Step 4 interested in -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What are you interested in?</h2>
							</div>
							<div class="form-group mulitcheck">
								@if(count($interested_in_data) > 0)
									@foreach($interested_in_data as $key=>$value)
										<div class="input-checkbox">
											<input type="checkbox" class="btn-check" id="i_{{$value->id}}" value="{{$value->id}}" name="interested_in[]" autocomplete="off" required>
											<label class="btn btn-outline-primary custom-toggle" for="i_{{$value->id}}">{{$value->name}}</label>
										</div>
									@endforeach
								@endif
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>
					
					<!-- Step 5 Mobile Number -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What’s Your Mobile Number?</h2>
							</div>
							<div class="form-group">
								<div class="input-group">
									<!--input type="text" class="form-control" id="mobile" name="mobile" required-->
									<div class="input_group_felx">
									  <div class="country-code">
										<!-- Country code dropdown will be handled automatically -->
										<input type="tel" class="form-control" id="mobile" name="mobile" required>
										<input type="hidden" name="country_code" id="country_code">
									  </div>
									</div>
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>	
					
					<!-- Step 6 looking to achieve -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What are you looking to achieve?</h2>
							</div>
							<div class="form-group mulitcheck">
								@if(count($looking_to_achieve_data) > 0)
									@foreach($looking_to_achieve_data as $key=>$value)
										<div class="input-checkbox">
											<input type="checkbox" class="btn-check" id="la_{{$value->id}}" name="looking_to_achieve[]" value="{{$value->id}}" autocomplete="off" required>
											<label class="btn btn-outline-primary custom-toggle" for="la_{{$value->id}}">{{$value->name}}</label>
										</div>
									@endforeach
								@endif
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<!-- Step 7 old are you -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>How old are you?</h2>
							</div>
							<div class="form-group mulitcheck">
								@if(count($year_old_data) > 0)
									@foreach($year_old_data as $key=>$value)
										<div class="input-checkbox">
											<input type="radio" class="btn-check" name="age_group" id="age_grp_{{$value->id}}" value="{{$value->id}}" autocomplete="off" required>
											<label class="btn btn-outline-primary custom-toggle" for="age_grp_{{$value->id}}">{{$value->name}}</label>
										</div>
									@endforeach
								@endif
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					@if($company_tier == 'kandor_advocate')
						<!-- Step 8 Advocate specific gender -->
						<div class="form-step">
							<div class="form-block">
								<div class="heading-block">
									<h2>Would you prefer your Advocate to be a specific gender?</h2>
								</div>
								<div class="form-group mulitcheck">
									@if(count($advocate_gender_data) > 0)
										@foreach($advocate_gender_data as $key=>$value)
											<div class="input-checkbox">
												<input type="radio" class="btn-check" name="prefered_advocate_gender" id="ag_{{$value->id}}" value="{{$value->id}}" autocomplete="off" required>
												<label class="btn btn-outline-primary custom-toggle" for="ag_{{$value->id}}">{{$value->name}}</label>
											</div>
										@endforeach
									@endif
								</div>
								<div class="buttons-group justify-content-center">
									<button type="button" class="cmnbtn primary-btn next-step">Next 
										<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
										</svg>
									</button>
								</div>
							</div>
						</div>
					@endif
					
					@if($company_tier == 'kandor_advocate')
						<!-- Step 9 support style -->
						<div class="form-step">
							<div class="form-block">
								<div class="heading-block">
									<h2>What kind of support style works best for you?</h2>
								</div>
								<div class="form-group mulitcheck">
									@if(count($support_style_data) > 0)
										@foreach($support_style_data as $key=>$value)
											<div class="input-checkbox">
												<input type="radio" class="btn-check" name="support_style" id="ss_{{$value->id}}" autocomplete="off" value="{{$value->id}}" required>
												<label class="btn btn-outline-primary custom-toggle" for="ss_{{$value->id}}">{{$value->name}}</label>
											</div>
										@endforeach
									@endif
								</div>
								<div class="buttons-group justify-content-center">
									<button type="button" class="cmnbtn primary-btn next-step">Next 
										<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
										</svg>
									</button>
								</div>
							</div>
						</div>
					@endif
					
					@if($company_tier == 'kandor_advocate')
						<!-- Step 10 communication method -->
						<div class="form-step">
							<div class="form-block">
								<div class="heading-block">
									<h2>What is your preferred communication method?</h2>
								</div>
								<div class="form-group mulitcheck">
									@if(count($communication_method_data) > 0)
										@foreach($communication_method_data as $key=>$value)
											<div class="input-checkbox">
												<input type="checkbox" class="btn-check" name="communication_method[]" id="cm_{{$value->id}}" value="{{$value->id}}" autocomplete="off" required>
												<label class="btn btn-outline-primary custom-toggle" for="cm_{{$value->id}}">{{$value->name}}</label>
											</div>
										@endforeach
									@endif
								</div>
								<div class="buttons-group justify-content-center">
									<button type="button" class="cmnbtn primary-btn next-step">Next 
										<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
										</svg>
									</button>
								</div>
							</div>
						</div>
					@endif
					
					@if($company_tier == 'kandor_advocate')
						<!-- Step 11 topics -->
						<div class="form-step">
							<div class="form-block">
								<div class="heading-block">
									<h2>Are there any topics you’d like your Advocate to have lived or personal experience in?</h2>
								</div>
								<div class="form-group mulitcheck">
									@if(count($topic_data) > 0)
										@foreach($topic_data as $key=>$value)
										<div class="input-checkbox">
											<input type="checkbox" class="btn-check" name="topic[]" id="tt_{{$value->id}}" value="{{$value->id}}" autocomplete="off" required>
											<label class="btn btn-outline-primary custom-toggle" for="tt_{{$value->id}}">{{$value->name}}</label>
										</div>
										@endforeach
									@endif
								</div>
								<div class="buttons-group justify-content-center">
									<button type="button" class="cmnbtn primary-btn next-step">Next 
										<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
										</svg>
									</button>
								</div>
							</div>
						</div>
					@endif
					
					<!-- Step 12 email -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What’s Your Email</h2>
							</div>
							<div class="form-group email">
								<div class="input-group">
									<input type="text" class="form-control" id="email" name="email" required autocomplete="off" required>
								</div>
								@if($show_email_domain == 'yes')
									<div class="domain-box">
										<p>{{isset($companies->company_email_domain) && $companies->company_email_domain != '' ? '@'.$companies->company_email_domain : '' }}</p>
									</div>
								@endif
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step"><span class="main_email_field_btn">Next</span> 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>
					
					<!-- Step 13 password -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>Choose a password & confirm a password</h2>
							</div>
							<div class="form-group Password d-block">
								<div class="input-group">
									<input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
									<button class="btn btn-outline-secondary" type="button" id="togglePassword">
										<i class="fa-solid fa-eye" id="eyeIcon"></i>
									</button>
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step"><span class="main_password_field_btn">Next</span>
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
								<!--<button type="submit" class="cmnbtn primary-btn btn-success">Submit</button>-->
							</div>
							<div class="terms-and-condition">
								<p>By proceeding, I accept the <a href="{{url('users-terms-and-conditions')}}">Terms and Conditions</a> and the <a href="{{url('users-privacy-policy')}}">Privacy Policy</a>.</p>
							</div>
						</div>
					</div>
					
					<!-- Step 14 -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<div class="user-icon">
									<i class="fa fa-user"></i>
								</div>
								<h2><span>Congratulations!</span><br>Your profile has been created</h2>
								<p>Verify your email and log in to get started with the features of your new account!</p>
								<span>We have sent a confirmation email to <b class="main_full_email">--</b></span>
								<span>Didn't get the email? Check your spam folder.</span>
							</div>
						</div>
					</div>
					
				</form>
			</div>
		</div>
	</div>


	<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
      <div id="toastMessage" class="toast align-items-center text-white bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
         <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
         </div>
      </div>
   	</div>
   <!--======== toast message ========-->


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css"/>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>

	<script>
		const input = document.querySelector("#mobile");
		const iti = window.intlTelInput(input, {
			initialCountry: "gb",
			separateDialCode: true,
			autoPlaceholder: "off",
			geoIpLookup: function (callback) {
			fetch("https://ipinfo.io/json?token=<YOUR_TOKEN>")
				.then((res) => res.json())
				.then((data) => callback(data.country))
				.catch(() => callback("uk"));
			},
			utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
		});
		// Set the initial country code on load
		function setCountryCode() {
			const dialCode = iti.getSelectedCountryData().dialCode;
			document.querySelector("#country_code").value = `+${dialCode}`;
		}
		// Set on load
		input.addEventListener("load", setCountryCode());
		// Set on country change
		input.addEventListener("countrychange", function () {
			setCountryCode();
		});
		// Also trigger it once after a slight delay in case geoIpLookup is async
		window.addEventListener('load', function () {
			setTimeout(setCountryCode, 500);
		});
	</script>





  
<script>

	var show_email_domain =  '<?php echo $show_email_domain ?>';

	function showToast(message, type) {
		var toastElement = $('#toastMessage');
		var toastBody = toastElement.find('.toast-body');
		toastBody.text(message);
		if (type === 'success') {
			toastElement.removeClass('bg-danger').addClass('bg-success');
		} else {
			toastElement.removeClass('bg-success').addClass('bg-danger');
		}
		var toast = new bootstrap.Toast(toastElement[0]);
		toast.show();
	}


	document.getElementById("mobile").addEventListener("input", function (e) {
		this.value = this.value.replace(/[^0-9()+\s]/g, '');
	});


    const steps = document.querySelectorAll(".form-step");
    const nextBtns = document.querySelectorAll(".next-step");
    const prevBtns = document.querySelectorAll(".prev-step");
    const progressBar = document.getElementById("progressBar");
    const progressPointer = document.getElementById("progressPointer");
    const progressWrapper = document.querySelector(".progress");

    let currentStep = 0;

	function updateStepDisplay() {

		var main_step_count = steps.length;
		var get_started_page_count = 1 + 2;
		var assessment_1_count = '<?php echo $assessment_1_count; ?>';
		var final_step_count = parseInt(main_step_count) + parseInt(get_started_page_count) + parseInt(assessment_1_count) + 1;


		var last_number = '';
		var company_tier = '<?php echo $company_tier ?>';
		if(company_tier == 'kandor_advocate'){
			last_number = 15 - 1; // 14 is the last active screen for advocate tier
		}else{
			last_number = 11 - 1; // 10 is the last active screen for assess tier
		}

		if(currentStep == last_number){ 

			var companyreferrel 			= $('input[name="companyreferrel"]').val();
			var companytype 				= $('input[name="companytype"]').val();
			var companyamt 					= $('input[name="companyamt"]').val();
			var companyname 				= $('input[name="companyname"]').val();
			var user_fullname 				= $('input[name="name"]').val();
			var user_gender 				= $('input[name="gender"]').val();
			var user_interested_in 			= $('input[name="interested_in[]"]:checked').map(function(){return this.value;}).get().join(',');
			var user_mobile 				= $('input[name="mobile"]').val();
			var country_code 				= $('input[name="country_code"]').val();
			var user_looking_to_achieve 	= $('input[name="looking_to_achieve[]"]:checked').map(function(){return this.value;}).get().join(',');
			var user_old 					= $('input[name="age_group"]').val();
			if(show_email_domain == 'yes'){
				var user_email					= $('input[name="email"]').val()+'@'+'<?php echo $companies->company_email_domain ?>';
			}else{
				var user_email					= $('input[name="email"]').val();
			}
			var user_password 				= $('input[name="password"]').val();
			var main_data = [];
			
			if(company_tier == 'kandor_advocate'){
				var user_advocate_gender 		= $('input[name="prefered_advocate_gender"]').val();
				var user_support_style 			= $('input[name="support_style"]').val();
				var user_communication_method 	= $('input[name="communication_method[]"]:checked').map(function(){return this.value;}).get().join(',');
				var user_topic 					= $('input[name="topic[]"]:checked').map(function(){return this.value;}).get().join(',');
				main_data = {
					_token                      : "{{ csrf_token() }}",
					companyreferrel 			: companyreferrel,
					companytype 				: companytype,
					companyamt 				    : companyamt,
					companyname 				: companyname,
					company_tier 				: company_tier,
					user_fullname 			    : user_fullname,
					user_gender 			    : user_gender,
					user_interested_in 		    : user_interested_in,
					user_mobile 				: user_mobile,
					country_code 				: country_code,
					user_looking_to_achieve 	: user_looking_to_achieve,
					user_old 					: user_old,
					user_email 				    : user_email,
					user_password 			    : user_password,
					user_advocate_gender 		: user_advocate_gender,
					user_support_style 		    : user_support_style,
					user_communication_method   : user_communication_method,
					user_topic 				    : user_topic,
				}
			}else{
				main_data = {
					_token                      : "{{ csrf_token() }}",
					companyreferrel 			: companyreferrel,
					companytype 				: companytype,
					companyamt 				    : companyamt,
					companyname 				: companyname,
					company_tier 				: company_tier,
					user_fullname 			    : user_fullname,
					user_gender 			    : user_gender,
					user_interested_in 		    : user_interested_in,
					user_mobile 				: user_mobile,
					country_code 				: country_code,
					user_looking_to_achieve 	: user_looking_to_achieve,
					user_old 					: user_old,
					user_email 				    : user_email,
					user_password 			    : user_password,
				}
			}

			$('.main_password_field_btn').text('Submitting...');

			$.ajax({
				url: "{{route('front.company_user_register')}}",
				type: 'POST',
				data: main_data,
				success: function (data) {
					if(data.status == 'success'){

						$('.main_full_email').text(user_email);

						steps.forEach((step, index) => {
							step.classList.toggle("active", index === currentStep);
						});
						// const percent = (currentStep / (steps.length - 1)) * 100;
						const percent = (currentStep / (final_step_count - 1)) * 100;

						$('.percentage-counter').text(parseInt(percent) + "%");

						progressBar.style.width = percent + "%";
						const wrapperWidth = progressWrapper.offsetWidth;
						const left = (wrapperWidth * percent) / 100;
						progressPointer.style.left = `calc(${left}px - 1.5px)`;

					}
					else if(data.status == 'error'){
						console.log(data.message);
						$('.main_password_field_btn').text('Next');
					}
				},
				error: function (error) {
					$('.main_password_field_btn').text('Next');
					showToast("Error: ", error);
				},
				complete: function () {
					console.log('completed...');
				}
			});
			
		}else{

			steps.forEach((step, index) => {
				step.classList.toggle("active", index === currentStep);
			});
			// const percent = (currentStep / (steps.length - 1)) * 100;
			const percent = (currentStep / (final_step_count - 1)) * 100;

			$('.percentage-counter').text(parseInt(percent) + "%");

			progressBar.style.width = percent + "%";
			const wrapperWidth = progressWrapper.offsetWidth;
			const left = (wrapperWidth * percent) / 100;
			progressPointer.style.left = `calc(${left}px - 1.5px)`;
			
		}
		
	}

    nextBtns.forEach(btn => {

		btn.addEventListener("click", () => {
			const currentInputs = steps[currentStep].querySelectorAll("input, textarea, select");
			let isValid = true;
			let pendingAjax = false;

			const proceedToNextStep = () => {
				if (isValid && currentStep < steps.length - 1) {
					currentStep++;
					updateStepDisplay();
				}
			};

			currentInputs.forEach(input => {
				if ((input.type === "text" || input.type === "number" || input.tagName === "TEXTAREA" || input.tagName === "SELECT") && input.required && !input.value.trim()) {
					isValid = false;
					input.classList.add("is-invalid");
				} 
				else if (input.type === "checkbox" && input.required) {
					const checkboxGroup = steps[currentStep].querySelectorAll(`input[type="checkbox"][name="${input.name}"]`);
					const oneChecked = Array.from(checkboxGroup).some(cb => cb.checked);
					if (!oneChecked) {
						isValid = false;
						checkboxGroup.forEach(cb => {
							cb.classList.add("is-invalid");
							const label = steps[currentStep].querySelector(`label[for="${cb.id}"]`);
							if (label) label.classList.add("is-invalid");
						});
					} else {
						checkboxGroup.forEach(cb => {
							cb.classList.remove("is-invalid");
							const label = steps[currentStep].querySelector(`label[for="${cb.id}"]`);
							if (label) label.classList.remove("is-invalid");
						});
					}
				} 
				else if (input.type === "radio" && input.required) {
					const radioGroup = steps[currentStep].querySelectorAll(`input[type="radio"][name="${input.name}"]`);
					const oneChecked = Array.from(radioGroup).some(r => r.checked);

					if (!oneChecked) {
						isValid = false;
						radioGroup.forEach(r => {
							r.classList.add("is-invalid");
							const label = steps[currentStep].querySelector(`label[for="${r.id}"]`);
							if (label) label.classList.add("is-invalid");
						});
					} else {
						radioGroup.forEach(r => {
							r.classList.remove("is-invalid");
							const label = steps[currentStep].querySelector(`label[for="${r.id}"]`);
							if (label) label.classList.remove("is-invalid");
						});
					}
				}
				else if (input.name === "password" && input.required) {
					$('.main_password_field_btn').text('Please Wait...');
					const passwordValue = input.value.trim();
					const isTooShort = passwordValue.length < 6;
					const hasUppercase = /[A-Z]/.test(passwordValue);
					const hasNumber = /[0-9]/.test(passwordValue);
					const isValidPassword = passwordValue && !isTooShort && hasUppercase && hasNumber;
					if (!isValidPassword) {
						isValid = false;
						input.classList.add("is-invalid");
						let errorMsg = input.closest(".Password").querySelector(".password-error");
						if (!errorMsg) {
							$('.main_password_field_btn').text('Next');
							errorMsg = document.createElement("div");
							errorMsg.className = "text-danger password-error";
							input.closest(".Password").appendChild(errorMsg);
						}
						$('.main_password_field_btn').text('Next');
						errorMsg.textContent = "Password must be at least 6 characters, include an uppercase letter and a number.";
					} else {
						$('.main_password_field_btn').text('Next');
						input.classList.remove("is-invalid");
						const errorMsg = input.closest(".Password").querySelector(".password-error");
						if (errorMsg) errorMsg.remove();
					}
				}
				else if (input.name === "email" && input.required) {

					$('.main_email_field_btn').text('Checking...');

					var final_email = ''
					if(show_email_domain == 'yes'){
						final_email = $('input[name="email"]').val() + '@' + `{{ $companies->company_email_domain }}`;
					}else{
						final_email = $('input[name="email"]').val();
					}

					const main_data = {
						_token: "{{ csrf_token() }}",
						email: final_email
					};

					pendingAjax = true; // Mark that an async request is pending

					$.ajax({
						url: "{{ route('front.check_email_exist') }}",
						type: 'POST',
						data: main_data,
						success: function (data) {
							if (data.status === 'success') {
								isValid = true;
								proceedToNextStep();
							} else {
								$('.main_email_field_btn').text('Next');
								isValid = false;
								showToast(data.message, 'error');
							}
						},
						error: function (error) {
							$('.main_email_field_btn').text('Next');
							console.log('Error: ', error);
							isValid = false;
						},
						complete: function () {
							$('.main_email_field_btn').text('Next');
							pendingAjax = false;
						}
					});
				}
				else {
					input.classList.remove("is-invalid");
				}
			});

			// Handle the normal case (no AJAX or everything already validated)
			if (!pendingAjax) {
				proceedToNextStep();
			}
		});


    });

    // Initialize
    updateStepDisplay();
	
	//Pawword-protected//
	const passwordInput = document.getElementById("password");
	const togglePassword = document.getElementById("togglePassword");
	const eyeIcon = document.getElementById("eyeIcon");
	const clearBtn = document.getElementById("clearPassword");

	togglePassword.addEventListener("click", function () {
		const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
		passwordInput.setAttribute("type", type);
		eyeIcon.classList.toggle("fa-eye");
		eyeIcon.classList.toggle("fa-eye-slash");
	});
  
</script>

</x-kandorguest-layout>