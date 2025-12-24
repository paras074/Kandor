
<x-kandorguest-layout>  

<!-----banner section start from here--->
 
<section class="pricing-section-new fpfirst">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 col-12">
                <div class="health-text-column new-pric-xs  text-center" data-animate-in="fadeIn" data-animate-in-delay="50">
                    <h1>Every company has a hidden story</h1>
                    <p style="max-width: 100%;">Most never see what it’s really costing them.</p>
                    <p style="max-width: 100%;">We built <b>Kandor</b> to help companies uncover that story — and prove, with real data, how wellbeing fuels performance.</p>
                    <p style="max-width: 100%;">This is your chance to join a small group of organisations getting <b>early access before launch.</b></p>
                   
                </div>
            </div>
            <div class="col-md-5 col-12">
                <div class="mob-video">
                    <div class="inner-mob">
                        <img src="/assets/Kandor_images/new-mob.png" alt="laptop-video">
                        <video id="laptopVideo" playsinline class="laptopVideo">
                            <source src="/assets/videos/Candice.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <button type="button" class="watch-button toggleVideoBtnone" id="toggleVideoBtnone">
                    <i class="fa fa-play"></i>
                    </button>
 
                </div>
            </div>
        </div>
        <div class="row">
            <div class="price-purple-bg">
                <img src="/assets/Kandor_images/pricing-overlap-bg.webp" alt="health-pruple-image">
            </div>
        </div>
    </div>
</section>

<!---TRUSTED PARTNERS---> 

<section class="trusted-by padd-80">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
				<div class="owl-carousel owl-theme trusted-slider" data-animate-in="fadeIn" data-animate-in-delay="50">
					
					<div class="item">
					  <div class="trusted-box">
						<img src="/assets/Kandor_images/burbery.svg" alt="burbery"  class="burbery">
					  </div>
					</div>
					<div class="item">
					  <div class="trusted-box">
						<img src="/assets/Kandor_images/amc.svg" alt="amc" class="amc">
					  </div>
					</div>
					<div class="item">
					  <div class="trusted-box">
						<img src="/assets/Kandor_images/puma.svg" alt="puma" class="puma">
					  </div>
					</div>
					
					<div class="item">
					  <div class="trusted-box">
						<img src="/assets/Kandor_images/cbre.svg" alt="cbre" class="cbre">
					  </div>
					</div>
					<div class="item o-two">
					  <div class="trusted-box">
						<img src="/assets/Kandor_images/o2.svg" alt="o2" class="o2">
					  </div>
					</div>
					<div class="item">
					  <div class="trusted-box">
						<img src="/assets/Kandor_images/patrizia.svg" alt="patrizia" class="patrizia">
					  </div>
					</div>
					<div class="item">
					  <div class="trusted-box">
						<img src="/assets/Kandor_images/nba.svg" alt="nba" class="nba">
					  </div>
					</div>
				</div>
				
			</div>
        </div>
    </div>
</section>

<!---HEALTH SECTION---> 


<!--Wellbeing  Section--->

<section class="padd-80 see-it-works-sec">
  <div class="container">
	
    <div class="row align-items-center">
	 <div class="col-md-6 col-12 mt-5 m-order-3">
        <div class="steps-image-column" data-animate-in="fadeIn" data-animate-in-delay="50">
          <img src="/assets/Kandor_images/yellow-bg-laptop.svg" alt="step-two" style="max-width: 90%;">
        </div>
      </div>

      <div class="col-md-6 col-12 mt-5 m-order-4">
        <div class="steps-text-column" data-animate-in="right" data-animate-in-delay="50">
          <div class="steps-top-part">
            <h3 class="text-white">Why we’re doing this</h3>
            <p class="text-white">Wellbeing shouldn’t be a guess — it should be measurable.</p>
			<p class="text-white m-0">9 out of 10 companies invest in wellbeing.</p>
			<p class="text-white">Only 1 in 10 can measure if it works.</p>
			<p class="text-white">Kandor changes that — combining science, data, and human support to show exactly how wellbeing impacts engagement, performance, and profit.</p>
			<p class="text-white">We’re partnering with forward-thinking companies to change workplace wellbeing — with evidence, not assumptions.</p>
		</div>
        </div>
      </div>
    </div>
</section>

<section class="padd-80 founding-form">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<h3>Calculate your company’s hidden wellbeing inefficiencies</h3>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="kandor-multistep-form">
					<div class="kandor-multistep-body">
						
						<form id="multiStepForm" class="wrapper-common">
							<div class="form-step active">
								<div class="form-block">
									<div class="heading-block">
										<h2>How many employees do you have?</h2>
									</div>
									<div class="form-group">
										<input type="text" id="no_of_employees" class="form-control" placeholder="Enter number of employees" required>
									</div>
									<div class="buttons-group justify-content-center">
										<button type="button" class="cmnbtn primary-btn next-step">Next</button>
									</div>
								</div>
							</div>
							<div class="form-step">
								<div class="form-block">
									<div class="heading-block">
										<h2>What is the average salary of your employees?</h2>
									</div>
									<div class="form-group left_pound">
										<span class="seperatr">£</span>
										<input type="text" id="average_salary" class="form-control" placeholder="Average annual salary (£)" required>
									</div>
									<div class="buttons-group justify-content-center">
										<button type="button" class="cmnbtn primary-btn next-step">Next</button>
									</div>
								</div>
							</div>
							<div class="form-step">
								<div class="form-block">
									<div class="heading-block">
										<h2>What is your annual turnover rate?</h2>
									</div>
									<div class="form-group sepflex">
										<input type="text" id="annual_turnover" class="form-control" value="10" required>
										<span class="seperatr">%</span>
									</div>
									<div class="buttons-group justify-content-center">
										<button type="button" class="cmnbtn primary-btn next-step">Next</button>
									</div>
								</div>
							</div>
							<div class="form-step">
								<div class="form-block">
									<div class="heading-block">
										<h2>What is your average number of sick days per employee?</h2>
									</div>
									<div class="form-group sepflex">
										<input type="text" id="sick_days" class="form-control" value="7.8" required>
										<span class="seperatr">days</span>
									</div>
									<div class="buttons-group justify-content-center">
										<button type="button" class="cmnbtn primary-btn next-step">Next</button>
									</div>
								</div>
							</div>
							<div class="form-step">
								<div class="form-block">
									<div class="heading-block">
										<h2>Tell us about you</h2>
									</div>
									<div class="form-group">
										<input type="text" id="full_name" class="form-control" placeholder="Full Name" required>
									</div>
									<div class="form-group">
										<input type="email" id="email" class="form-control" placeholder="Email" required>
									</div>
									<div class="form-group">
										<input type="tel" id="phone" class="form-control" placeholder="Phone" required>
									</div>
									<div class="form-group">
										<input type="text" id="company_name" class="form-control" placeholder="Company Name" required>
									</div>
									<div class="buttons-group justify-content-center">
										<button type="button" id="last_submit_btn" class="cmnbtn primary-btn next-step">Submit</button>
									</div>
								</div>
							</div>
							<div class="form-step last_step" style="display: none;">
								<h5 class="wait_sec" style="display: none;">Please Wait...</h5>
								<h5 class="something_wrong text-danger" style="display: none;">Something went wrong!</h5>
								<div class="form-block calculate_block main_loss_sec" style="display: none;">
									<h2>Your Estimated Hidden Loss</h2>
									<p id="resultText"></p>
									<p>That’s money already leaving your business — through absenteeism, presenteeism, and avoidable turnover.</p>
									<p><strong>Kandor helps you measure it, reduce it, and turn wellbeing into ROI.</strong></p>
								</div>
							</div>
						</form>

					</div>
				</div>
			</div>
		</div>
	</div>
</section>



	<section class="pb-0">
		<div class="pricing-0section-new foundingp">
			<div class="container">
				<div class="row">
					<div class="new-header-block">
						<div class="new-block-inner">
							<h3 style="margin-bottom: 10px;">Let’s find your company’s hidden story</h3>
							<p class="new-price-qote">Book a short call and we’ll walk you through your potential wellbeing ROI — and show you how to become a <b>Founding Member at 50% off</b> before launch.</p>
							<p class="new-price-qote">Limited early-access spots available until 31 October.</p>
							<div class="demo-button-new-p">
								<a target="_blank" href="https://meetings.hubspot.com/vincent335" class="explore-product cmnbtn secondary-btn">Book Your Call
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>






</x-kandorguest-layout> 



<script>

	function calculate_cost(sick_days, annual_turnover, average_salary, no_of_employees){
		var overhead_multiplier = 1.3;
		var headcount_total_employees = no_of_employees;
		var average_salary = average_salary;
		var fully_loaded_employee_cost = average_salary * overhead_multiplier;
		var annual_turnover_rate_perc = annual_turnover;
		var replacement_cost_perc_of_salary = 30;
		var average_sick_days_employee_year = sick_days;
		var presenteeism_perc = 10;
		var working_days_year = 252;

		var turnover_wellbeing_linked_perc = 39;
		var absenteeism_wellbeing_linked_perc = 57;
		var presenteeism_wellbeing_linked_perc = 67;

		var turnover_cost = '';
		var absenteeism_cost = '';
		var presenteeism_cost = '';
		var total_annual_loss = '';

		var wellbeing_turnover_cost = '';
		var wellbeing_absenteeism_cost = '';
		var wellbeing_presenteeism_cost = '';


		// =======================================================================
		// ============ calcualate total wellbeing linked loss: start ============
		// =======================================================================


		// ============ calculate fully_loaded_employee_cost ============
		if(
			average_salary !== '' && !isNaN(parseFloat(average_salary)) &&
			overhead_multiplier !== '' && !isNaN(parseFloat(overhead_multiplier))
		){
			var result_1 = parseFloat(average_salary) * parseFloat(overhead_multiplier);
			result_1 = result_1.toFixed(2);
		}else{
			var result_1 = '';
		}
		fully_loaded_employee_cost = result_1;
		

		// ============ calculate turnover_cost ============
		if(
			headcount_total_employees !== '' && !isNaN(parseFloat(headcount_total_employees)) &&
			annual_turnover_rate_perc !== '' && !isNaN(parseFloat(annual_turnover_rate_perc)) &&
			fully_loaded_employee_cost !== '' && !isNaN(parseFloat(fully_loaded_employee_cost)) &&
			replacement_cost_perc_of_salary !== '' && !isNaN(parseFloat(replacement_cost_perc_of_salary))
		){
			var result_2 = (parseFloat(headcount_total_employees) * (parseFloat(annual_turnover_rate_perc) / 100)) * (parseFloat(fully_loaded_employee_cost) * (parseFloat(replacement_cost_perc_of_salary) / 100));
			result_2 = result_2.toFixed(2);
		}else{
			var result_2 = '';
		}
		turnover_cost = result_2;

		
		// ============ calculate absenteeism_cost ============
		if(
			fully_loaded_employee_cost !== '' && !isNaN(parseFloat(fully_loaded_employee_cost)) &&
			working_days_year !== '' && !isNaN(parseFloat(working_days_year)) &&
			average_sick_days_employee_year !== '' && !isNaN(parseFloat(average_sick_days_employee_year)) &&
			headcount_total_employees !== '' && !isNaN(parseFloat(headcount_total_employees))
		){
			var result_3 = (parseFloat(fully_loaded_employee_cost) / parseFloat(working_days_year)) * parseFloat(average_sick_days_employee_year) * parseFloat(headcount_total_employees);
			result_3 = result_3.toFixed(2);
		}else{
			var result_3 = '';
		}
		absenteeism_cost = result_3;


		// ============ calculate presenteeism_cost ============
		if(
			fully_loaded_employee_cost !== '' && !isNaN(parseFloat(fully_loaded_employee_cost)) &&
			presenteeism_perc !== '' && !isNaN(parseFloat(presenteeism_perc)) &&
			headcount_total_employees !== '' && !isNaN(parseFloat(headcount_total_employees))
		){
			var result_4 = ((parseFloat(fully_loaded_employee_cost) / parseFloat(presenteeism_perc)) * parseFloat(headcount_total_employees));
			result_4 = result_4.toFixed(2);
		}else{
			var result_4 = '';
		}
		presenteeism_cost = result_4;


		// ============ calculate total_annual_loss ============
		if(
			turnover_cost !== '' && !isNaN(parseFloat(turnover_cost)) &&
			absenteeism_cost !== '' && !isNaN(parseFloat(absenteeism_cost)) &&
			presenteeism_cost !== '' && !isNaN(parseFloat(presenteeism_cost))
		){
			var result_5 = parseFloat(turnover_cost) + parseFloat(absenteeism_cost) + parseFloat(presenteeism_cost);
			result_5 = result_5.toFixed(2);
		}else{
			var result_5 = '';
		}
		total_annual_loss = result_5;


		// ============ calculate wellbeing_turnover_cost ============
		if(
			turnover_cost !== '' && !isNaN(parseFloat(turnover_cost)) &&
			turnover_wellbeing_linked_perc !== '' && !isNaN(parseFloat(turnover_wellbeing_linked_perc))
		){
			var result_6 = parseFloat(turnover_cost) * (parseFloat(turnover_wellbeing_linked_perc) / 100);
			result_6 = result_6.toFixed(2);
		}else{
			var result_6 = '';
		}
		wellbeing_turnover_cost = result_6;


		// ============ calculate wellbeing_absenteeism_cost ============
		if(
			absenteeism_cost !== '' && !isNaN(parseFloat(absenteeism_cost)) &&
			absenteeism_wellbeing_linked_perc !== '' && !isNaN(parseFloat(absenteeism_wellbeing_linked_perc))
		){
			var result_7 = parseFloat(absenteeism_cost) * (parseFloat(absenteeism_wellbeing_linked_perc) / 100);
			result_7 = result_7.toFixed(2);
		}else{
			var result_7 = '';
		}
		wellbeing_absenteeism_cost = result_7;


		// ============ calculate wellbeing_presenteeism_cost ============
		if(
			presenteeism_cost !== '' && !isNaN(parseFloat(presenteeism_cost)) &&
			presenteeism_wellbeing_linked_perc !== '' && !isNaN(parseFloat(presenteeism_wellbeing_linked_perc))
		){
			var result_8 = parseFloat(presenteeism_cost) * (parseFloat(presenteeism_wellbeing_linked_perc) / 100);
			result_8 = result_8.toFixed(2);
		}else{
			var result_8 = '';
		}
		wellbeing_presenteeism_cost = result_8;


		// ============ calculate wellbeing_linked_loss ============
		if(
			wellbeing_turnover_cost !== '' && !isNaN(parseFloat(wellbeing_turnover_cost)) &&
			wellbeing_absenteeism_cost !== '' && !isNaN(parseFloat(wellbeing_absenteeism_cost)) &&
			wellbeing_presenteeism_cost !== '' && !isNaN(parseFloat(wellbeing_presenteeism_cost))
		){
			var result_9 = parseFloat(wellbeing_turnover_cost) + parseFloat(wellbeing_absenteeism_cost) + parseFloat(wellbeing_presenteeism_cost);
			result_9 = result_9.toFixed(2);
			
		}else{
			var result_9 = '';
		}
		wellbeing_linked_loss = result_9;

		var total_wellbeing_linked_loss = wellbeing_linked_loss;

		return total_wellbeing_linked_loss;
	}


	function final_submit(){

		$('.last_step').show();
		$('.wait_sec').show();

		$('#last_submit_btn').hide();

		var total_loss = calculate_cost($('#sick_days').val(), $('#annual_turnover').val(), $('#average_salary').val(), $('#no_of_employees').val()); // sick_days, annual_turnover, average_salary, no_of_employees
		var main_data = {
			_token                      : "{{ csrf_token() }}",
			no_of_employees 			: $('#no_of_employees').val(),
			average_salary 				: $('#average_salary').val(),
			annual_turnover 			: $('#annual_turnover').val(),
			sick_days 					: $('#sick_days').val(),
			full_name 					: $('#full_name').val(),
			email 			    		: $('#email').val(),
			phone 			    		: $('#phone').val(),
			company_name 			    : $('#company_name').val(),
			total_loss					: total_loss
		}

		$.ajax({
			url: "{{route('front.company_hidden_wellbeing_inefficiencies')}}",
			type: 'POST',
			data: main_data,
			success: function (data) {
				if(data.status == 'success'){
					$('.wait_sec').hide();
					$('.main_loss_sec').show();
					$('#resultText').text('£' + total_loss);
				}
				else if(data.status == 'error'){
					$('.wait_sec').hide();
					$('.main_loss_sec').hide();
					$('#resultText').text('--');
					$('.something_wrong').show();
				}
			},
			error: function (error) {
				$('.wait_sec').hide();
				$('.main_loss_sec').hide();
				$('#resultText').text('--');
				$('.something_wrong').show();
				console.log("Error: ", error);
			},
			complete: function () {
				$('.wait_sec').hide();
				console.log('completed...');
			}
		});
	}


	document.addEventListener("DOMContentLoaded", function () {
		const form = document.getElementById("multiStepForm");
		const steps = document.querySelectorAll(".form-step");
		let currentStep = 0;
		function showStep(index) {
			steps.forEach((step, i) => step.classList.toggle("active", i === index));
			if(index === 5){
				final_submit();
			}
		}
		function validateStep(stepIndex) {
			const inputs = steps[stepIndex].querySelectorAll("input[required]");
			let valid = true;
			for (let input of inputs) {
				const value = input.value.trim();
				let isValid = true;
				let errorMessage = "";
				const fieldNames = {
					no_of_employees: "Number of Employees",
					average_salary: "Average Salary",
					annual_turnover: "Annual Turnover",
					sick_days: "Sick Days",
					full_name: "Full Name",
					email: "Email Address",
					phone: "Phone Number",
					company_name: "Company Name"
				};
				const fieldName = fieldNames[input.id] || "This field";
				switch (input.id) {
					case "no_of_employees":
					case "annual_turnover":
						if (!/^\d+$/.test(value)) {
							isValid = false;
							errorMessage = `Please enter a valid value for ${fieldName}.`;
						}
						break;
					case "average_salary":
					case "sick_days":
						if (!/^\d+(\.\d+)?$/.test(value)) {
							isValid = false;
							errorMessage = `Please enter a valid value for ${fieldName}.`;
						}
						break;
					case "email":
						if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
							isValid = false;
							errorMessage = `Please enter a valid ${fieldName}.`;
						}
						break;
					case "full_name":
					case "phone":
					case "company_name":
						if (value === "") {
							isValid = false;
							errorMessage = `${fieldName} is required.`;
						}
						break;
				}
				if (!isValid) {
					input.classList.add("error-border");
					alert(errorMessage);
					input.focus();
					valid = false;
					break;
				} else {
					input.classList.remove("error-border");
				}
			}
			return valid;
		}
		document.querySelectorAll(".next-step").forEach((btn) => {
			btn.addEventListener("click", () => {
				if (!validateStep(currentStep)) return;
				currentStep++;
				if (currentStep < steps.length) {
					showStep(currentStep);
				} else {
					
				}
			});
		});
		form.addEventListener("submit", (e) => {
			e.preventDefault();
			alert("Form submitted successfully!");
		});
		form.querySelectorAll("input").forEach((input) => {
			input.addEventListener("input", () => {
				input.classList.remove("error-border");
			});
		});
	});

</script>


<script>
document.querySelectorAll('.toggleVideoBtnone').forEach(btn => {
  const icon  = btn.querySelector('i');
  const video = btn.closest('.mob-video').querySelector('.laptopVideo');
 

  video.muted = true;
  video.play().catch(() => {});
  icon.classList.replace('fa-play', 'fa-pause');
 
  video.addEventListener('ended', () => {
    icon.classList.replace('fa-pause', 'fa-play');
  });
 
  function toggle(e) {
    if (e.type === 'touchstart') e.preventDefault();  
    if (video.paused) {
      video.muted = false;      
      video.play().catch(() => {});  
      icon.classList.replace('fa-play', 'fa-pause');
    } else {
      video.pause();
      icon.classList.replace('fa-pause', 'fa-play');
    }
  }
 
  btn.addEventListener('click', toggle);
  btn.addEventListener('touchstart', toggle, { passive:false });
});
 
 
</script>

<style>.error-border {border: 2px solid red !important;}</style>
