<x-kandorguest-layout>
	<style>
		header, footer {display: none}
	</style>

	<?php
		$current_user = Auth::user();
		$user = Auth::user();

		$is_user_previous_submitted_data = \App\Models\Point_submission::where('user_id', $current_user->id)
			->whereIn('flow_name', [
				'stage_one_assessment_opened',
				'stage_one_assessment_done',
				'stage_two_assessment_opened',
				'stage_two_assessment_done'
			])
			->get();
		if(count($is_user_previous_submitted_data) > 0){
			$is_user_previous_submitted = 'yes';
		}else{
			$is_user_previous_submitted = 'no';
		}

		$current_user_id = $current_user->id;
		$user_id = $current_user->id;
		$get_tier = '';
		if($current_user){
			if($user->companyreferrel != null || $user->companyreferrel != ''){
				$get_company_data = \App\Models\Ad_company::where('companyslug', $user->companyreferrel)->first();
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
				}
			}
		}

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
	?>

	<?php
		$intros = [
			'intro_1' => [
				'screen_1' => [
					'main_heading' => 'Oh hey, look who it is!',
					'content' => "You're here — and that matters. Let's roll and see how we can have some fun together this month"
				],
				'screen_2' => [
					'main_heading' => 'Fresh month. Let’s make it a good one.',
					'content' => 'A quick moment to tune in — then we’re off.'
				]
			],
			'intro_2' => [
				'screen_1' => [
					'main_heading' => 'Back for more? We love to see it.',
					'content' => 'Let’s take a beat, see what’s new, and keep things feeling good.'
				],
				'screen_2' => [
					'main_heading' => 'New month, same mission.',
					'content' => 'Feel good, move forward, do it your way.'
				]
			],
			'intro_3' => [
				'screen_1' => [
					'main_heading' => 'Hey, you made it.',
					'content' => 'Another month in the mix — let’s make it count (without overthinking it).'
				],
				'screen_2' => [
					'main_heading' => 'Little steps. Big shifts.',
					'content' => 'Let’s get in, check where things are at, and keep the good stuff going.'
				]
			],
			'intro_4' => [
				'screen_1' => [
					'main_heading' => 'Well, well, look who’s back.',
					'content' => 'You keep showing up — and that’s kind of brilliant.'
				],
				'screen_2' => [
					'main_heading' => 'Same journey, new chapter.',
					'content' => 'Let’s check in, shake off the dust, and see what this month brings.'
				]
			],
		];

		// Map months to intros
		$month_to_intro = [
			1 => 'intro_1',   // Jan
			2 => 'intro_2',   // Feb
			3 => 'intro_3',   // Mar
			4 => 'intro_4',   // Apr
			5 => 'intro_1',   // May
			6 => 'intro_2',   // Jun
			7 => 'intro_3',   // Jul
			8 => 'intro_4',   // Aug
			9 => 'intro_1',   // Sep
			10 => 'intro_2',  // Oct
			11 => 'intro_3',  // Nov
			12 => 'intro_4',  // Dec
		];

		$current_month = now()->month;
		$current_intro_key = $month_to_intro[$current_month];
		$current_intro = $intros[$current_intro_key];

		// dd($current_intro);
	?>


	<div class="get-started">
		<div class="kandor-multistep-form">
			<div class="multistep-form-header">
				<div class="container">
					<div class="kandor-multi-flex">
						<div class="kandor-logo">
							<a href="#">
								<img class="circle-img" src="{{ url('assets/Kandor_images/kandor-other-logo.png')}}">
							</a>
						</div>

						<div class="progress-wrapper">
							<div class="progress">
								<div class="progress-bar" id="progressBar" role="progressbar" style="width: 0%;"></div>
							</div>
							<div id="progressPointer" class="progress-pointer">
								<span class="percentage-counter">0%</span>
							</div>
						</div>

						<div class="step-login">
							<a class="cmnbtn primary-btn" href="javascript:void(0)" onclick="first_clicked('start')">Continue 
								<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
								</svg>
							</a>
						</div>
					</div>
				</div>
			</div>
			
			<div class="kandor-multistep-body">
				<form id="multiStepForm" class="wrapper-common">

					@if($main_status != 'completed')
						<div class="form-step @if($main_status != 'completed') active @endif ">
							<div class="kandor-logo text-center">
								<a href="#">
									<img class="circle-img" src="{{ url('assets/Kandor_images/k-logo.svg')}}">
								</a>
							</div>
							<div class="form-block">
								<div class="heading-block">
									<h2>Start with insight. Stay for impact.</h2>

										<!-- Video Section Start -->
									  	<div class="video-wrapper-assement d-none"> 
											<iframe
											src="/assets/videos/Candice.mp4"
											title="YouTube video player"
											allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
											allowfullscreen>
											</iframe>
									  	</div>
									  <!-- Video Section End -->

									<p>You’ll take a short wellbeing check-in, get your personal wellbeing score, and unlock access to services, products and unbeatable human support tailored to you.</p>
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

					<div class="form-step @if($main_status == 'completed') active @endif ">
						<div class="kandor-logo text-center">
							<a href="#">
								<img class="circle-img" src="{{ url('assets/Kandor_images/k-logo.svg')}}">
							</a>
						</div>
						<div class="form-block">
							<div class="heading-block">
								<h2>{{ $current_intro['screen_1']['main_heading'] }}</h2>
								<p>{!! $current_intro['screen_1']['content'] !!}</p>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="cmnbtn primary-btn next-step">Next 
									<svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
									</svg>
								</button>
							</div>
						</div>
					</div>

					<div class="form-step">
						<div class="kandor-logo text-center">
							<a href="#">
								<img class="circle-img" src="{{ url('assets/Kandor_images/k-logo.svg')}}">
							</a>
						</div>
						<div class="form-block">
							<div class="heading-block">
								<h2>{{ $current_intro['screen_2']['main_heading'] }}</h2>
								<p>{!! $current_intro['screen_2']['content'] !!}</p>
							</div>
							<div class="buttons-group justify-content-center">
								<button type="button" class="acccstmbtn cmnbtn primary-btn" onclick="first_clicked('start')">Get Started <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
							</svg></button>
							</div>
						</div>
					</div>

				</form>
			</div>
			
			
			
			
			
		
		</div>
	</div>

</x-kandorguest-layout>



<script>
	function first_clicked(click_type){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		const currentDate = new Date();
		const currentMonth = `${String(currentDate.getMonth() + 1).padStart(2, '0')}-${currentDate.getFullYear()}`;
		var user_id = '<?php echo $current_user_id ?>';

		$('.acccstmbtn').text('Starting...')
		$.ajax({        
			url:"{{ route('first-clicked') }}",
			type: "POST",
			data: {
				user_id: user_id,
				click_type: click_type,
				current_month: currentMonth,
				_token: CSRF_TOKEN,
			},      

			success:function(data){   
				if(data.status == 'success' && data.url != ''){
					window.location.href = data.url;
				}
			}
		});

	}

	var currentStep;
	var currentStep_new;
	var final_step_count;

	var tier = "<?php echo $get_tier ?>";
	var main_status = "<?php echo $main_status ?>";
	var is_user_previous_submitted = "<?php echo $is_user_previous_submitted ?>";

	if(main_status != 'completed'){
		if(tier == 'kandor_advocate'){
			currentStep = 14;
			currentStep_new = 14;
			final_step_count = 25 + 2 + 11;
		}else{
			currentStep = 10;
			currentStep_new = 10;
			final_step_count = 21 + 2 + 11;
		}
	}else{
		if(tier == 'kandor_advocate'){
			currentStep = 0;
			currentStep_new = 0;
			final_step_count = 10 + 2 + 11 - 1;
		}else{
			currentStep = 0;
			currentStep_new = 0;
			final_step_count = 10 + 2 + 11 - 1;
		}
	}
</script>

<script>
    const steps = document.querySelectorAll('.form-step');
    const nextBtns = document.querySelectorAll('.next-step');
    const progressBar = document.getElementById('progressBar');
	const progressPointer = document.getElementById("progressPointer");
    const progressWrapper = document.querySelector(".progress");
    currentStep = currentStep;
	var ups;
	var ups_new;
    function updateStep() {
		steps.forEach((step, index) => {
			if(is_user_previous_submitted == 'no'){
				ups = currentStep_new + index;
				index = currentStep + index;
				step.classList.toggle('active', ups === currentStep);
			}else{
				step.classList.toggle('active', index === currentStep);
			}
		});
		const percent = (currentStep / (final_step_count - 1)) * 100;

	  	$('.percentage-counter').text(parseInt(percent) + "%");
		progressBar.style.width = percent + "%";
		const wrapperWidth = progressWrapper.offsetWidth;
		const left = (wrapperWidth * percent) / 100;
		progressPointer.style.left = `calc(${left}px - 1.5px)`;
    }
    nextBtns.forEach(btn => {
		btn.addEventListener('click', () => {
			ups_new = 0;
			if(is_user_previous_submitted == 'no'){
				ups_new = currentStep_new;
			}else{
				ups_new = 0;
			}
			if (currentStep < (ups_new + steps.length) - 1) {
				currentStep++;
				updateStep();
			}
		});
    });
    updateStep();
  </script>


