<x-kandorguest-layout>

<!-----banner section start from here---> 

<section class="banner-section ternary-color new-banner-sec-part">
    <div class="container">
        <div class="row">
            <div class="col-md-7 col-12 d-flex align-items-center">
                <div class="banner-left-text"  data-animate-in="fadeIn" data-animate-in-delay="50">
                    <h1 class="text-white">Increase your <br> revenue for </br> <span style="color: #9146FA">free</span> with Kandor</h1>
					<p class="text-white">List your business on Kandor to put your brand <br> in front of corporate clients, connecting with thousands <br> of new customers and increase your revenue.</p>
                    <div class="banner-btn-container">
						<a href="https://meetings-eu1.hubspot.com/amarques/andre-video-call-kandor" target="_blank" class="employee-login cmnbtn primary-btn">Book a demo
							<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
							</svg>
						</a>
						<a href="{{url('register')}}" class="explore-product cmnbtn secondary-btn">Become a Partner 
							<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
							</svg>
						</a>
					</div>
					 <div class="already-account">
						<p class="text-white">Already have an account? <a href="{{ route('sp_login') }}" class="text-white">Log in here</a></p>
					 </div>
               </div>
            </div>
            <div class="col-md-5 col-12">
                <div class="right-banner-img" data-animate-in="right" data-animate-in-delay="50">
                    <img src="/assets/Kandor_images/banner-column-image.webp" alt="banner-img">
                </div>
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

<section class="healthy-section partner-healthy-section padd-80"  @if(Route::currentRouteName() == 'partners' ) id="What-we-do-partners" @else id="What-we-do" @endif >
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 col-12">
				<div class="health-text-column" data-animate-in="fadeIn" data-animate-in-delay="50">
				<h2>A Business is <br> Only as Healthy <br> as it's people.</h2>
					<p class="new-p-t">Kandor partners with corporate clients of all sizes to make sure their people show up feeling happy, healthy, and supported.</p>					
					<p class="new-p-t">We work one-to-one with every employee-connecting them to trusted brands that support real wellbeing: from mental health to movement, nutrition to finance, and better sleep.</p>
					 <div class="banner-btn-container">
					<a href="https://meetings-eu1.hubspot.com/amarques/andre-video-call-kandor" target="_blank" class="cmnbtn secondary-btn">Book a demo 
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
			 <div class="col-md-5 col-12">
				<div class="health-image-column" data-animate-in="fadeIn" data-animate-in-delay="50">
					<img src="/assets/Kandor_images/health-column-image.webp" alt="health-column-image">
				</div>
			</div>
		</div>
		<div class="row">
			<div class="health-purple-bg">
				<img src="/assets/Kandor_images/health-red-image.png" alt="health-red-image">
			</div>
		</div>
	</div>
</section>


<!---Steps Section---> 

<section class="steps-section padd-80" id="how-it-works">
    <div class="container">
	
	<div class="row align-items-center">
			<div class="col-12">
				<div class="header-section mb-4">
					<h2 class="text-center">How employees<br><span>find you!</span></h2>
				</div>
			</div>
	
       </div> 
	
	<div class="row align-items-center">
			
            <div class="col-md-6 col-12">
				<div class="steps-text-column" data-animate-in="left" data-animate-in-delay="50">
					<div class="steps-top-part">
					
						<p class="subheading">STEP ONE</p>
						<h3>Take the simple<br> onboarding quiz</h3>
						<p>Employees take our clinically backed onboarding quiz that identifies the areas in which they need the most support. They're scored across six key areas - Social Wellbeing, Low Mood & Anxiety, Physical Health, Financial Wellbeing, Nutritional Wellbeing and Sleep Health.</p>
					</div>
					<div class="list-icons">
						<ul>
							<li><img src="/assets/Kandor_images/step-icon-1.svg" alt="step-icon"> <span><b>Clear & actionable data</b> understand employees needs and what impacts their ability to succeed in the workplace.</span></li>
							<li><img src="/assets/Kandor_images/step-icon-2.svg" alt="step-icon"> <span><b>Employee score </b> see the overall wellbeing of each employee. In the future, we see this as a key recruitment metric.</span></li>
							<li><img src="/assets/Kandor_images/step-icon-3.svg" alt="step-icon"> <span><b>Empower employees </b> Give employees the ability to understand their needs and act upon them.</span></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-12">
				<div class="steps-image-column" data-animate-in="fadeIn" data-animate-in-delay="50">
					<img src="/assets/Kandor_images/step-1.svg" alt="step-one">
				</div>
			</div>
			<div class="col-md-6 col-12  mt-5">
				<div class="steps-image-column" data-animate-in="fadeIn" data-animate-in-delay="50">
					<img src="/assets/Kandor_images/step-2.svg" alt="step-two" style="max-width: 90%;">
				</div>
			</div>
			<div class="col-md-6 col-12  mt-5">
				<div class="steps-text-column" data-animate-in="right" data-animate-in-delay="50">
					<div class="steps-top-part">
						<p class="subheading">STEP TWO</p>
						<h3>Boost Engagement<br> with assigned coach</h3>
						<p>Kandor Advocates are assigned to each employee, acting as wellbeing accountability partners. They ensure individuals select the interventions that are most likely to lead to improvements in their wellbeing.</p>
					</div>
					<div class="list-icons">
						<ul>
							<li><img src="/assets/Kandor_images/step-icon-1.svg" alt="step-icon"> <span><b>90%+ engagement</b> when supported by a Kandor Advocate</span></li>
							<li><img src="/assets/Kandor_images/step-icon-2.svg" alt="step-icon"> <span><b>No wasted spend</b> Employees select the most appropriate interventions</span></li>
							<li><img src="/assets/Kandor_images/step-icon-3.svg" alt="step-icon"> <span><b>+25% boost in wellbeing</b> when supported by a Kandor Advocate</span></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-12 mt-5">
				<div class="steps-text-column" data-animate-in="left" data-animate-in-delay="150">
					<div class="steps-top-part">
						<p class="subheading">STEP THREE</p>
						<h3>Monthly budget for<br> well-being progress</h3>
						<p>Employers assign a monthly budget to each employee, giving them the freedom to book interventions that have the highest impact on their wellbeing.</p>
					</div>
					<div class="list-icons">
						<ul>
							<li><img src="/assets/Kandor_images/step-icon-1.svg" alt="step-icon"> <span><b>93%+ engagement</b> when cost is removed as a barrier to action, employees engage at the highest level.</span></li> 
							<li><img src="/assets/Kandor_images/step-icon-2.svg" alt="step-icon"> <span><b>100% of employee wellness allowance funds </b>  are spent each month Kandor interventions</span></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-12  mt-5">
				<div class="steps-image-column" data-animate-in="fadeIn" data-animate-in-delay="150">
					<img src="/assets/Kandor_images/step-3.svg" alt="step-three">
				</div>
			</div>
			
		</div>
	</div>
</section>

<!---PLATFORM SEATURES SECTION---> 

<section class="platform-section padd-80 new-plateform-partner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5 col-12">
				<div class="platform-text-column" data-animate-in="fadeIn" data-animate-in-delay="50">
					<div class="platform-top-part">
						<p class="subheading">Platform Features</p>
						<h2>PROGRESS,<br> NOT PERKS</h2>
						<p>We differ from our competitors in the rewards and benefits sector as they are focused on solving the wrong problem. They're designed to give employees perks, that they appreciate, rather than driving the change they need to feel healthier and happier in the workplace.</p>
					</div>
					<div class="list-icons new-part-div">
						<ul>
							<li><img src="/assets/Kandor_images/platform-icon-1.svg" alt="platform-icon"> <span><b>90%+</b> platform engagement</span></li>
							<li><img src="/assets/Kandor_images/platform-icon-2.svg" alt="platform-icon"> <span><b>93%</b>  positive employee satisfaction</span></li>
							<li><img src="/assets/Kandor_images/platform-icon-3.svg" alt="platform-icon"> <span><b>Clear and actionable</b> data</span></li>
							<li><img src="/assets/Kandor_images/platform-icon-4.svg" alt="platform-icon"> <span><b>+improved well-being</b> reduces sick days</span></li> 
						</ul>
					</div>
				</div>
			</div>
			<div class="col-md-7 col-12">
				<div class="platform-image-column" data-animate-in="fadeIn" data-animate-in-delay="50">
					<img src="/assets/Kandor_images/platform-column-image.webp" alt="platform-column-image">
					<div class="platform-purple-bg">
						<img src="/assets/Kandor_images/platform-purple-image.svg" alt="platform-pruple-image">
					</div>
				</div>
			</div>
		</div>
		
	</div>
</section>




<!-- PLAN SECTION -->
<section class="kandor-block-section padd-80"  >
	<div class="k-first-block">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-12">
					<div class="header-section mb-4">
						<h3 class="text-center text-white">DESIGNED FOR IMPACT. <br> SUPPORT PEOPLE & GROW YOUR BRAND</h3>
					</div>
				</div>
			</div> 
			<div class="row">
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="t-block-image designed">
							<img src="/assets/Kandor_images/impact-imgs-3.png" alt="platform-icon">
						</div>
						<div class="tblock-content">
							<h4>Reach engaged, budget-backed users</h4>
							<p>Get discovered by employees actively seeking support — with wellbeing budgets ready to spend</p>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="t-block-image designed"> 
							<img src="/assets/Kandor_images/impact-imgs-2-n.png" alt="platform-icon">
						</div>
						<div class="tblock-content">
							<h4>Be part of trusted workplace wellbeing</h4>
							<p>Join a curated network of quality-first brands supporting mental, physical, emotional, and financial health — all backed by employer endorsement</p>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="t-block-image designed last-sec">
														<div class="colg-center-box">
							
							<div class="logo-colg">
                            <div class="log-clg"> 
							    <img src="/assets/Kandor_images/h-img1.png" alt="platform-icon">
                            </div>
						<div class="log-clg" > 
							<img src="/assets/Kandor_images/h-img2.png" alt="platform-icon">
							</div></div>
						<div class="logo-colg">
                            <div class="log-clg"> 
							    <img src="/assets/Kandor_images/h-img3.png" alt="platform-icon">
                            </div>
							<div class="log-clg"> 
							<img src="/assets/Kandor_images/h-img4.png" alt="platform-icon">
							</div><div class="log-clg" > 
							<img src="/assets/Kandor_images/h-img5.png" alt="platform-icon">
							</div></div><div class="logo-colg" >
                            <div class="log-clg" > 
							    <img src="/assets/Kandor_images/h-img6.png" alt="platform-icon">
                            </div>
							<div class="log-clg"> 
							<img src="/assets/Kandor_images/h-img7.png" alt="platform-icon">
							</div>
							</div>
							</div>
						</div>
						<div class="tblock-content">
							<h4>Brand credibility and context</h4>
							<p>Be discovered as part of a trusted ecosystem — not a noisy marketplace. Kandor puts your brand where it belongs: alongside purpose-led, proven partners</p>
						</div>
					</div>
				</div>
			</div>
	   </div>
	</div>
	
	<div class="k-second-block" @if(Route::currentRouteName() == 'partners' ) id="how-it-works-partners" @else id="how-it-works" @endif>
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="header-section mb-4">
						<h3 class="text-center text-dark">How it works</h3>
						<p class="text-dark">Kandor work directly one-to-one with employees to assist them into purchasing the solutions that are best for them, with their monthly wellness allowance</p>
					</div>
				</div>
			</div> 
			<div class="row ">
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="t-block-image for-how-works">
							<img src="/assets/Kandor_images/new-img-lap-1.png" alt="platform-icon">
						</div>
						<div class="tblock-content">
							<h4 class="text-black">Step 1: Submit your listing request and await approval</h4>
							<p class="text-black">Apply to join Kandor, create your business profile, and list your product or service. We’ll review and approve it — fast.</p>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="t-block-image for-how-works">
							<img src="/assets/Kandor_images/new-img-lap-2.png" alt="platform-icon">
						</div>
						<div class="tblock-content">
							<h4 class="text-black">Step 2: Get discovered by fully funded employees</h4>
							<p class="text-black">Once live, your offering is visible to employees across our partner companies. They can order directly using their wellbeing budgets</p>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="t-block-image for-how-works">
							<img src="/assets/Kandor_images/new-img-lap-3.png" alt="platform-icon">
						</div>
						<div class="tblock-content">
							<h4 class="text-black">Step 3: Make an impact and scale with ease</h4>
							<p class="text-black">You receive orders, deliver your service or product, and manage everything from your partner dashboard — with full support from our team.</p>
						</div>
					</div>
				</div>
			</div>
	   </div>
	</div>
	
	<div class="k-third-block">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="header-section mb-4">
						<h3 class="text-center text-white mb-4">THE KANDOR EFFECT</h3>
					</div>
				</div>
			</div> 
			<div class="row align-items-center">
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="tblock-content">
							<h4 class="number-point">2500+</h4>
							<p>Fully funded employees actively investing in their wellbeing</p>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="tblock-content">
							<h4 class="number-point">£1.5m</h4>
							<p>Spent annually through Kandor by wellness-focused users</p>
						</div>
					</div>
				</div>
				<div class="col-md-4 col-12">
					<div class="three-block">
						<div class="tblock-content">
							<h4 class="number-point">60%</h4>
							<p>Growth rate — expanding access and opportunity for our partners</p>
						</div>
					</div>
				</div>
			</div>
	   </div>
	</div>
	
	 
</section>


<!---WELNESS CATEGORIES SECTION---> 

<section class="category-section padd-80">
	<div class="container">
        <div class="row align-items-center">
            <div class="col-md-5 col-12">
				<div class="category-text-column" data-animate-in="fadeIn" data-animate-in-delay="50">
					<div class="category-top-part">
						<p class="subheading">Wellness Categories</p>
						<h2>Fast set-up,<br>easy integration</h2>
						<div class="category-image-column">  
							<div class="slick-carousel">
								<div class="category-list">
									<h3>Health</h3>
								</div>
								<div class="category-list">
									<h3>Fitness</h3>
								</div>
								<div class="category-list">
									<h3>Food</h3>
								</div>
								<div class="category-list">
									<h3>Physio</h3>
								</div>
								<div class="category-list">
									<h3>Massage</h3>
								</div>
								<div class="category-list">
									<h3>Yoga</h3>
								</div>
								<div class="category-list">
									<h3>Activities</h3>
								</div>
								<div class="category-list">
									<h3>Nutrition</h3>
								</div>
								<div class="category-list">
									<h3>Beauty</h3>
								</div>
								<div class="category-list">
									<h3>Languages</h3>
								</div>
								<div class="category-list">
									<h3>Finance</h3>
								</div>
								<div class="category-list">
									<h3>Supplements</h3>
								</div>
								<div class="category-list">
									<h3>Family Planning</h3>
								</div>
								<div class="category-list">
									<h3>Mental Health</h3>
								</div>
							</div>
						</div>
						<p class="choice-para">We make it simple to get started.
						Once your listing is approved, your brand is live on the Kandor platform — visible to thousands of employees across our corporate clients.
						There’s no complex tech. No lengthy onboarding.
						You’ll receive orders directly, and manage everything from your dedicated partner dashboard.
						</p>
					</div>
                    <div class="banner-btn-container">
						<a href="https://meetings-eu1.hubspot.com/amarques/andre-video-call-kandor" target="_blank" class="employee-login cmnbtn primary-btn">Book a demo
							<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
							</svg>
						</a>
						<a href="{{url('register')}}" class="explore-product cmnbtn secondary-btn">Become a Partner 
							<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
							</svg>
						</a>
					</div>
				</div>
			</div>
			<div class="col-md-7 col-12">
				<div class="category-image-column">
					<div class="slick-carousel">
						<div class="category-list">
							<h3>Health</h3>
						</div>
						<div class="category-list">
							<h3>Fitness</h3>
						</div>
						<div class="category-list">
							<h3>Food</h3>
						</div>
						<div class="category-list">
							<h3>Physio</h3>
						</div>
						<div class="category-list">
							<h3>Massage</h3>
						</div>
						<div class="category-list">
							<h3>Yoga</h3>
						</div>
						<div class="category-list">
							<h3>Activities</h3>
						</div>
						<div class="category-list">
							<h3>Nutrition</h3>
						</div>
						<div class="category-list">
							<h3>Beauty</h3>
						</div>
						<div class="category-list">
							<h3>Languages</h3>
						</div>
						<div class="category-list">
							<h3>Finance</h3>
						</div>
						<div class="category-list">
							<h3>Supplements</h3>
						</div>
						<div class="category-list">
							<h3>Family Planning</h3>
						</div>
						<div class="category-list">
							<h3>Mental Health</h3>
						</div>
					</div>
				</div>
			</div>
		</div>	
	</div>
	<div class="category-pink-bg"> 
		<img src="/assets/Kandor_images/category-pinkc.webp" alt="category-image">
	</div>
</section>



<!---FAQ SECTION---> 

@if(count($faq_category) > 0)
	<section class="faq-section padd-80" id="faq">
		<div class="container">
			<div class="row ">
				<div class="col-12">
					<div class="faq-header" data-animate-in="fadeIn" data-animate-in-delay="50">
						<h2>Faqs</h2>
					</div>
				</div>
				<div class="col-md-4 col-12">
					<div class="faq-tabs" data-animate-in="fadeIn" data-animate-in-delay="50">
						<ul class="nav nav-fill nav-tabs" role="tablist">
							@foreach($faq_category as $key => $value)
								<li class="nav-item" role="presentation">
									<a class="nav-link @if($key==0) active @endif" id="fill-tab-{{ $value->id }}" data-bs-toggle="tab" href="#fill-tabpanel-{{ $value->id }}" role="tab" aria-controls="fill-tabpanel-{{ $value->id }}" aria-selected="true">
										<span>
											@if($value->name == 'Usage')
												<img src="/assets/Kandor_images/euro.svg" alt="faq icons">
											@elseif($value->name == 'Spend')	
												<img src="/assets/Kandor_images/watch.svg" alt="faq icons">
											@else
												<img src="/assets/Kandor_images/question.svg" alt="faq icons">
											@endif
										</span> 
										{{ $value->name }}
									</a>
								</li>
							@endforeach
						</ul>
					</div>
				</div>
				<div class="col-md-8 col-12">
					<div class="faq-inner">
						<div class="tab-content" id="tab-content">
							@foreach($faq_category as $key => $value)
								<?php $get_faq = \App\Models\Faq::where('faq_category_id', $value->id)->orderBy("id","ASC")->get(); ?>
								<div class="tab-pane @if($key==0) active @endif" id="fill-tabpanel-{{ $value->id }}" role="tabpanel" aria-labelledby="fill-tab-{{ $value->id }}">
									<div class="faq-main">
										<div class="accordion accordion-flush" id="accordionFlushExample_{{ $value->id }}">
											@foreach($get_faq as $faq_key => $faq_value)
											    @if($faq_value->faq_for == 2)
    												<div class="accordion-item">
    													<h2 class="accordion-header">
    														<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne_{{ $faq_value->id }}" aria-expanded="false" aria-controls="flush-collapseOne">
    															{{ $faq_value->question }}
    														</button>
    													</h2>
    													<div id="flush-collapseOne_{{ $faq_value->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample_{{ $value->id }}">
    														<div class="accordion-body">{{ $faq_value->answer }}</div>
    													</div>
    												</div>
    											@endif	
											@endforeach
										</div>
									</div>
								</div>
							@endforeach
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endif

<!---NEW SECTION---> 
<section class="pb-0"  >
	<div class="pricingsection-new"  @if(Route::currentRouteName() == 'partners' ) id="pricing-partners" @else id="pricing" @endif>
		<div class="container">
             <div class="row">
				<div class="new-header-block">
					<div class="new-block-inner">
						<h3>Kandor is free, there are<br> no costs to join Kandor</h3>
						<div class="demo-button-new-p">
							<a href="https://meetings-eu1.hubspot.com/amarques/andre-video-call-kandor" class="explore-product cmnbtn secondary-btn">Book a demo
								<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
								</svg>
							</a>
							<a href="{{url('register')}}" class="explore-product cmnbtn secondary-btn">Become a Partner 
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
</section>
<!---NEW SECTION END---> 
<!---TESTIMONIAL SECTION---> 

@if(count($testimonial) > 0)
	<section class="testimonial-section padd-80">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-12">
					<div class="testimonial-text-column" data-animate-in="fadeIn" data-animate-in-delay="50">
						<div class="testimonial-carosule">
							<div class="owl-carousel owl-theme testimonials-slider">
								@foreach($testimonial as $key => $value)
								 @if($value->testi_for == 2)
									<div class="testimonial-item">
										<div class="testimonial-image">
											@if($value->image != '')
												<img src="{{ url('/') }}/image/testimonial/{{ $value->image}}" alt="kandor testimonial">
											@endif
										</div>
										<div class="testimonial-body partners">
										<p class="rtys">What partners say</p>
											<div class="testimonial-content">
												<p>{{ $value->message }}</p>
											</div>
											<div class="testimonial-author">
												<p class="subheading">{{ $value->name_position }}</p>
											</div>
										</div>
									</div>
									@endif
								@endforeach
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endif



<!---LOOK AFTER SECTION---> 

<section class="lookafter-section padd-80">
	<div class="container">
        <div class="row align-items-center">
			<div class="col-md-6 col-12">
				<div class="lookafter-header" data-animate-in="right" data-animate-in-delay="100">
					<h2>Look after<br> your own<br> <span>and they'll<br> look after you.</span></h2>
				</div>
			</div>
			<div class="col-md-6 col-12">
				<div class="lookafter-content" data-animate-in="fadeIn" data-animate-in-delay="100">
					<p>At Kandor, this isn't just about reducing sick days or increasing productivity - we believe we are taking a step towards fixing a functional error in the structure of most businesses.</p>
					<p>If we want our businesses to excel, we need our people to be at their best - and for our people to be at their best, health must be repositioned at the heart of company culture.</p>
					<p>Well-being must become a core business function.</p>
					<p><b>And for that to happen, we must learn to talk with Kandor...</b></p>
				</div>
			</div>
			<div class="col-12">
				<div class="footer-kandor-logo">
					<img src="/assets/Kandor_images/kandor-main-logo.png" alt="faq icons">
				</div>
			</div>
		</div>
	</div>
</section>


</x-kandorguest-layout>
