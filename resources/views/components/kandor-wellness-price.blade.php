    <div class="container">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="plans-tabs" data-animate-in="fadeIn" data-animate-in-delay="50">
					<div class="header-section">
						<p class="subheading">Join the revolution</p>
						<h2>Find the right plan. </br><span>One Step at a time<span></h2>
					</div>
                    <!--<div class="tab-switch">
                        <div class="tab-labels">
                           <span id="yearlyLabel">Billed Yearly</span>
							<label class="switch">
								<input type="checkbox" id="tabToggle" onclick="toggleSwitch(this)" checked>
								<span class="slider"></span>
							</label>
							<span id="monthlyLabel" class="active">Billed Monthly</span>
                        </div>
                    </div>-->

                    <!-- Tab content -->
					
				<!-- current root name price section --->
				@if(Route::currentRouteName() === 'pricing')
					<div class="plan-block">
						<div id="monthly" class="tabcontent" style="display: block;">
							<div class="col-12">
								<div class="row justify-content-center">
									<div class="col-md-4 col-12">
										<div class="plan-tier-block">
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<h4 class="new-price-head"><img class="hover-hide" src="/assets/Kandor_images/kandor-red-logo.webp" alt="kandor logo"> <img class="hover-show" src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo"> Assess</h4>
													<p class="best-for-new"><span class="bst-sp">Best for</span></br> Companies starting wellbeing support with limited internal resource.</p>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Behavioural science-backed onboarding</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Personal wellbeing scores across 6 core pillars</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Data-driven suggestions & service recommendations</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Email-based support (24-hour turnaround)</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Company-level reporting dashboard</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Access to full Kandor Marketplace (self-pay or funded)</li>
													</ul>
												</div>
												<div class="plan-button price-btns">
													<h5 class="price-pg-txt"><span>£9</span> / month / employee </span></h5>
													<a href="https://meetings.hubspot.com/vincent335" target="_blank"  class="cmnbtn primary-btn">Book a demo</a>
												</div>
												
											</div>
										</div>
									</div>
									<div class="col-md-4 col-12">
										<div class="plan-tier-block">
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<h4 class="new-price-head"><img class="hover-hide" src="/assets/Kandor_images/kandor-red-logo.webp" alt="kandor logo"> <img class="hover-show" src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo"> Advocate</h4>
													<p class="best-for-new"><span class="bst-sp">Best for</span></br> Companies that want a wellbeing function with real accountability and outcomes.</p>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Named Advocate matched to each employee</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Weekly touchpoints by call, message or voice note</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Goal setting, tracking and motivation</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Monthly user progress summary</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Support across all pillars (not just fitness or mental health)</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Fully managed setup, no admin required</li>
													</ul>
												</div>
												<div class="plan-button price-btns">
													<h5 class="price-pg-txt"><span>£25</span> / month / employee</span></h5>
													<a href="https://meetings.hubspot.com/vincent335" target="_blank"  class="cmnbtn primary-btn">Book a demo</a>
												</div>
												
											</div>
										</div>
									</div>
									<div class="col-md-4 col-12">
										<div class="plan-tier-block">
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<h4 class="new-price-head">Optional: Wellness Allowance Add-on</h4>
													<p class="best-for-new"><span class="bst-sp">Best for</span></br>Employers who want employees to take action with no personal cost barrier.</p>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Fully customisable per employee or department</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Use-it-or-lose-it or rollover options</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Track spend by category, rating and outcome</li>
													</ul>
												</div>
												<div class="plan-button price-btns">
													<h5 class="price-pg-txt">Flexible — you choose the amount.</h5>
													<a href="https://meetings.hubspot.com/vincent335" target="_blank"  class="cmnbtn primary-btn">Book a demo</a>
												</div>
												
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- current root name price section end--->
					
					
					@else
					<div class="plan-block">
						<div id="yearly" class="tabcontent" style="display: none;">
							<div class="col-12">
								<div class="row justify-content-center">
									<div class="col-md-4 col-12">
										<div class="plan-tier-block"> 
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<p class="subheading">Yearly Tier One</p>
													<h4><img class="hover-hide" src="/assets/Kandor_images/kandor-red-logo.webp" alt="kandor logo"> <img class="hover-show" src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo">Assess</h4>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Access to the Kandor well-being assessment</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Unique Kandor well-being score for each employee</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Company-wide well-being score</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Access to Kandor activation platform, with suggested interventions to improve overall well-being score</li>
														
													</ul>
												</div>
												<div class="plan-button">
													<a href="#" onclick="add_plan_to_popup('Yearly Tier One Kandor Asseses')" class="cmnbtn primary-btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><span>£36</span> per user p/y</a>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-4 col-12"> 
										<div class="plan-tier-block">
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<p class="subheading">Yearly Tier Two</p>
													<h4><img class="hover-hide" src="/assets/Kandor_images/kandor-red-logo.webp" alt="kandor logo"> <img class="hover-show" src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo"> Advocate</h4>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Kandor-trained well-being Advocate for each employee</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Monthly check-ins to drive consistent engagement and improved well-being</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Access to Kandor assessment and platform.</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Increased engagement of up to 25%</li>
													</ul>
												</div>
												<div class="plan-button">
													<a href="#" onclick="add_plan_to_popup('Yearly Tier Two Kandor Advocate')" class="cmnbtn primary-btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><span>£180</span> per user p/y</a>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-4 col-12">
										<div class="plan-tier-block">
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<p class="subheading">Yearly Tier Three</p>
													<h4><img class="hover-hide" src="/assets/Kandor_images/kandor-red-logo.webp" alt="kandor logo"> <img class="hover-show" src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo"> Amplify</h4>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Individual budget allocated to each employee</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Kandor advocate for each employee</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Access to Kandor assessment and platform.</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Increased engagement of up to 25%</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Increased well-being score of ~50%</li>
														
													</ul>
												</div>
												<div class="plan-button">
													<a href="#" onclick="add_plan_to_popup('Yearly Tier Three Kandor Amplify')" class="cmnbtn primary-btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><span>£300<sup>*</sup></span> per user p/y</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div id="monthly" class="tabcontent" style="display: block;">
							<div class="col-12">
								<div class="row justify-content-center">
									<div class="col-md-4 col-12">
										<div class="plan-tier-block">
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<p class="subheading">Tier One</p>
													<h4><img class="hover-hide" src="/assets/Kandor_images/kandor-red-logo.webp" alt="kandor logo"> <img class="hover-show" src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo"> Assess</h4>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Identify strength of each employees wellbeing pillars</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Unique Kandor wellbeing score for each employee</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Behavioural insights and extensive reporting</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">AI generated solutions and recommendations</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Access to free and affordable wellbeing solutions</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">24 hour live chat and email support</li>

														
													</ul>
												</div>
												<!--<div class="plan-button">
													<a href="#" onclick="add_plan_to_popup('Monthly Tier One Kandor Asseses')" class="cmnbtn primary-btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><span>£3</span> per user p/m</a>
												</div>-->
												
												<div class="plan-button">
													<h5><span>£9</span> / month / user</span></h5>
													<a href="https://meetings.hubspot.com/vincent335" target="_blank"  class="cmnbtn primary-btn">Book a demo</a>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-4 col-12">
										<div class="plan-tier-block">
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<p class="subheading">Tier Two</p>
													<h4><img class="hover-hide" src="/assets/Kandor_images/kandor-red-logo.webp" alt="kandor logo"> <img class="hover-show" src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo"> Advocate</h4>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">All Kandor Assess features</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">An assigned wellbeing advocate for each employee</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Full access to Kandor Advocate Hub</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Weekly employee check-ins and monthly meetings with advocate</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Goal setting and personal challenges arranged</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Daily 121 human support</li>
													</ul>
												</div>
												<!--<div class="plan-button">
													<a href="#" onclick="add_plan_to_popup('Monthly Tier Two Kandor Advocate')" class="cmnbtn primary-btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><span>£15</span> per user p/m</a>
												</div>-->
												<div class="plan-button">
													<h5><span>£25</span> / month / user</span></h5>
													<a href="https://meetings.hubspot.com/vincent335" target="_blank"  class="cmnbtn primary-btn">Book a demo</a>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-4 col-12">
										<div class="plan-tier-block">
											<div class="plan-tier plan_tier_flex">
												<div class="plan_tier_text">
													<p class="subheading">Tier Three</p>
													<h4><img class="hover-hide" src="/assets/Kandor_images/kandor-red-logo.webp" alt="kandor logo"> <img class="hover-show" src="/assets/Kandor_images/kandor-main-logo.png" alt="kandor logo"> Amplify</h4>
													<ul>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">All Kandor Assess features</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">All Kandor Advocate features</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Individual budget allocated to each employee</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Budget rollover or top-up options</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Adjust your budget at anytime</li>
														<li><img src="/assets/Kandor_images/plan-arrow.svg" alt="plan icon">Cancel anytime</li>
													</ul>
												</div>
												<div class="plan-button">
													<h5>Custom pricing</h5>
													<a href="https://meetings.hubspot.com/vincent335" target="_blank"  class="cmnbtn primary-btn">Book a demo</a>
												</div>
												<!--<div class="plan-button">
													<a href="#" onclick="add_plan_to_popup('Monthly Tier Three Kandor Amplify')" class="cmnbtn primary-btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><span>£25<sup>*</sup></span> per user p/m</a>
												</div>-->
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					@endif
					
					
                </div>
            </div>
        </div>
    </div>
	
	<!-- Vertically centered modal -->
	
	<!-- Modal -->
	<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">Fill your details</h3>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<form method="POST" action="{{ url('/plan_enquiry') }}">
						@csrf
						<input type="hidden" id="plan" name="plan">
						<div class="form-group">
							<label for="exampleInputEmail1">Name</label>
							<input type="text" class="form-control" id="exampleInputName" name="name" placeholder="Enter your name" required>
						</div>
						<div class="form-group">
							<label for="exampleInputEmail1">Email address</label>
							<input type="email" class="form-control" id="exampleInputEmail1" name="email" aria-describedby="emailHelp" placeholder="Enter email" required>
						</div>
						<div class="form-group">
							<label for="exampleInputPassword1">Phone Number</label>
							<input type="tel" class="form-control" id="examplephoneNumber" name="phone" placeholder="Phone Number" required>
						</div>
						<button type="submit" class="cmnbtn primary-btn">Submit</button>
					</form>
				</div>
			</div>
		</div>
	</div>


	<script>
		function add_plan_to_popup(plan_name){
			$('#plan').val('');
			$('#plan').val(plan_name);
		}
	</script>