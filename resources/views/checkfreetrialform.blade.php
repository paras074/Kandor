<x-kandorguest-layout>

	<style>
		header, footer {display: none}
		.is-invalid {border: 1px solid red !important;}
		
		
		
		
	</style>

	<div class="kandor-multistep-form checkfreetrial">

		<div class="multistep-form-header">
			<div class="container">
				<div class="kandor-multi-flex">
					<div class="kandor-logo">
						<a href="//k.works/">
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
				<form id="multiStepForm" class="wrapper-common" method="post" action="{{route('submit_free_trial')}}">
					@csrf
					<!-- Step 1 -->
					<div class="form-step active">
						<div class="form-block">
							<div class="heading-block">
								<h2>What is your company size?</h2>
							</div>
							<div class="form-group mulitcheck justify-content-center">
								<div class="input-checkbox"> 
									<input type="radio" class="btn-check" name="size" id="size1" value="0-10" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="size1">0-10</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="size" id="size2" value="11–25" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="size2">11–25</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="size" id="size3" value="26–50" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="size3">26–50</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="size" id="size4" value="51–200" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="size4">51–200</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="size" id="size5" value="200–1,000" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="size5">200–1,000</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="size" id="size6" value="1,000+" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="size6">1,000+</label>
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

					<!-- Step 2 -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What is your role?</h2>
							</div>
							<div class="form-group">
								<div class="input-group">
									<input type="text" class="form-control" id="role" name="role" required>
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn prev-step">
									<svg style="transform: none;" width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.675269 7.3818C3.55015 7.55901 4.28527 9.86777 4.29348 11H7.96091C8.31534 8.89307 6.17232 6.4793 5.0565 5.53577C7.49817 3.83935 8.01014 1.25175 7.96091 0.17H4.24425C4.08672 2.94642 1.79929 3.68975 0.675269 3.71436V7.3818Z" fill="white"></path>
									</svg> Back
								</button>
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<!-- Step 3-->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What are the biggest hidden costs that you would like to tackle?</h2>
							</div>
							<div class="form-group mulitcheck justify-content-center">
								<div class="input-checkbox"> 
									<input type="checkbox" class="btn-check" name="cost[]" id="Absenteeism" value="Absenteeism (sickness absence)" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Absenteeism">Absenteeism (sickness absence)</label>
								</div>
								<div class="input-checkbox">
									<input type="checkbox" class="btn-check" name="cost[]" id="Presenteeism" value="Presenteeism (working while unwell)" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Presenteeism">Presenteeism (working while unwell)</label>
								</div>
								<div class="input-checkbox">
									<input type="checkbox" class="btn-check" name="cost[]" id="Engagement" value="Engagement & morale" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Engagement">Engagement & morale</label>
								</div>
								<div class="input-checkbox">
									<input type="checkbox" class="btn-check" name="cost[]" id="Retention" value="Turnover & recruitment costs" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Retention">Turnover & recruitment costs</label>
								</div>
								<div class="input-checkbox">
									<input type="checkbox" class="btn-check" name="cost[]" id="Culture" value="Culture & reputation" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Culture">Culture & reputation</label>
								</div>
								<div class="input-checkbox">
									<input type="checkbox" class="btn-check" name="cost[]" id="Productivity" value="Productivity & performance" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Productivity">Productivity & performance</label>
								</div>
								<div class="input-checkbox">
									<input type="checkbox" class="btn-check" name="cost[]" id="Not-sure" value="Not sure" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Not-sure">Not sure</label>
								</div>
							</div>

							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn prev-step">
									<svg style="transform: none;" width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.675269 7.3818C3.55015 7.55901 4.28527 9.86777 4.29348 11H7.96091C8.31534 8.89307 6.17232 6.4793 5.0565 5.53577C7.49817 3.83935 8.01014 1.25175 7.96091 0.17H4.24425C4.08672 2.94642 1.79929 3.68975 0.675269 3.71436V7.3818Z" fill="white"></path>
									</svg> Back 
								</button>
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<!-- Step 4 -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>Do you have budget influence or ownership?</h2>
							</div>
							<div class="form-group mulitcheck justify-content-center">
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="budget_influence" id="Yes" value="1" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Yes">Yes</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="budget_influence" id="No" value="0" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="No">No</label>
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn prev-step">
									<svg style="transform: none;" width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.675269 7.3818C3.55015 7.55901 4.28527 9.86777 4.29348 11H7.96091C8.31534 8.89307 6.17232 6.4793 5.0565 5.53577C7.49817 3.83935 8.01014 1.25175 7.96091 0.17H4.24425C4.08672 2.94642 1.79929 3.68975 0.675269 3.71436V7.3818Z" fill="white"></path>
									</svg> Back 
								</button>
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<!-- Step 5 -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>Are you open to a short call to see how it works?</h2>
							</div>
							<div class="form-group mulitcheck justify-content-center">
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="short_call" id="Yes1" value="1" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="Yes1">Yes</label>
								</div>
								<div class="input-checkbox">
									<input type="radio" class="btn-check" name="short_call" id="No1" value="0" autocomplete="off" required>
									<label class="btn btn-outline-primary custom-toggle" for="No1">No</label>
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn prev-step">
									<svg style="transform: none;" width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.675269 7.3818C3.55015 7.55901 4.28527 9.86777 4.29348 11H7.96091C8.31534 8.89307 6.17232 6.4793 5.0565 5.53577C7.49817 3.83935 8.01014 1.25175 7.96091 0.17H4.24425C4.08672 2.94642 1.79929 3.68975 0.675269 3.71436V7.3818Z" fill="white"></path>
									</svg> Back 
								</button>
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>
					
					<!-- Step 6-->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What is your full name?</h2>
							</div>
							<div class="form-group">
								<div class="input-group">
									<input type="text" class="form-control" id="name" name="fullname" required >
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn prev-step">
									<svg style="transform: none;" width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.675269 7.3818C3.55015 7.55901 4.28527 9.86777 4.29348 11H7.96091C8.31534 8.89307 6.17232 6.4793 5.0565 5.53577C7.49817 3.83935 8.01014 1.25175 7.96091 0.17H4.24425C4.08672 2.94642 1.79929 3.68975 0.675269 3.71436V7.3818Z" fill="white"></path>
									</svg> Back 
								</button>
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>	

					<!-- Step 7 -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What is your work email? </h2>
							</div>
							<div class="form-group email">
								<div class="input-group">
									<input type="email" class="form-control" id="email" name="email" autocomplete="off" required >
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn prev-step">
									<svg style="transform: none;" width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.675269 7.3818C3.55015 7.55901 4.28527 9.86777 4.29348 11H7.96091C8.31534 8.89307 6.17232 6.4793 5.0565 5.53577C7.49817 3.83935 8.01014 1.25175 7.96091 0.17H4.24425C4.08672 2.94642 1.79929 3.68975 0.675269 3.71436V7.3818Z" fill="white"></path>
									</svg> Back 
								</button>
								<button type="button" class="cmnbtn primary-btn next-step"><span class="main_email_field_btn">Next</span> 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>
					
					<!-- Step 8 -->
					<div class="form-step">
						<div class="form-block">
							<div class="heading-block">
								<h2>What is your phone number? </h2>
							</div>
							<div class="form-group country-code">
								<div class="input-group">
									<div class="input_group_felx">
									  <div class="country-code">
										<!-- Country code dropdown will be handled automatically -->
										<input type="tel" class="form-control" id="phone-number" name="phone" required>
										<input type="hidden" name="country_code" id="country_code">
									  </div>
									</div>
								</div>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn prev-step">
									<svg style="transform: none;" width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.675269 7.3818C3.55015 7.55901 4.28527 9.86777 4.29348 11H7.96091C8.31534 8.89307 6.17232 6.4793 5.0565 5.53577C7.49817 3.83935 8.01014 1.25175 7.96091 0.17H4.24425C4.08672 2.94642 1.79929 3.68975 0.675269 3.71436V7.3818Z" fill="white"></path>
									</svg> Back 
								</button>
								<button type="button" class="cmnbtn primary-btn" id="main_submit" onclick="main_form_submit()">Check if I qualify 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>	
				</form>
			</div>
		</div>
	</div>
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css"/>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
	<script>
		const input = document.querySelector("#phone-number");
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
		const steps = document.querySelectorAll('.form-step');
		const nextBtns = document.querySelectorAll('.next-step');
		const prevBtns = document.querySelectorAll('.prev-step');
		const progressBar = document.getElementById('progressBar');
		const progressPointer = document.getElementById('progressPointer');
		const progressWrapper = document.querySelector(".progress");
		let currentStep = 0;

		function updateStep() {
			steps.forEach((step, index) => {
				step.classList.toggle('active', index === currentStep);
			});
			const percent = Math.floor(((currentStep) / steps.length) * 100);
			$('.percentage-counter').text(parseInt(percent) + "%");
			progressBar.style.width = percent + "%";
			const wrapperWidth = progressWrapper.offsetWidth;
			const left = (wrapperWidth * percent) / 100;
			progressPointer.style.left = `calc(${left}px - 1.5px)`;
		}

		nextBtns.forEach(btn => {
			btn.addEventListener('click', () => {
				const currentInputs = steps[currentStep].querySelectorAll("input, textarea, select");
				let isValid = true;

				currentInputs.forEach(input => {
					if ((input.type === "text" || input.type === "number" || input.type === "email" || input.tagName === "TEXTAREA" || input.tagName === "SELECT") && input.required && !input.value.trim()) {
						if(input.type === "email"){
							const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
							if (!emailPattern.test(input.value.trim())) {
								isValid = false;
								input.classList.add("is-invalid");
							}
						}else{
							isValid = false;
							input.classList.add("is-invalid");
						}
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
				});

				if (isValid && currentStep < steps.length - 1) {
					currentStep++;
					updateStep();
				}

			});
		});
		prevBtns.forEach(btn => {
		btn.addEventListener('click', () => {
			if (currentStep > 0) {
				currentStep--;
				updateStep();
			}
		});
	});

		updateStep(); // initialize

	</script>


	<script>
		function main_form_submit(){

			if($('#phone-number').val() == ''){
				$('#phone-number').addClass('is-invalid');
			}else{
				$('#phone-number').removeClass('is-invalid');
				$('#main_submit').text('Submitting...')
				
				$('#progressBar').css('width', '100%');
				$('#progressPointer').css('left', '100%');
				$('.percentage-counter').text(parseInt(100) + "%");
				
				setTimeout(function(){ 
					$('#multiStepForm').submit();
				}, 200);
			}
		}

	document.getElementById("phone-number").addEventListener("input", function (e) {
		this.value = this.value.replace(/[^0-9()+\s]/g, '');
	});

	</script>

</x-kandorguest-layout> 