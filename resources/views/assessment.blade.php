<x-kandoruser-layout> 

	<style>
		.site-header {
			display: none;
	    }
	</style>

	<?php
		$current_user = Auth::user();
		$user = Auth::user();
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

<link rel="stylesheet" href="{{url('assets/Kandor_css/kandor-step-form.css')}}">

<style>
    .booking-block {display:none;}
    .footer {padding:  0 !important; margin:  0 !important; }
</style>

    <?php
        $bg_image = url('assets/Kandor_images/qst-1.webp');
        if($pillar_name != ''){
            $pillar_name_full = strtolower(str_replace(' ', '_', $pillar_name));
            if($pillar_name_full == 'low_mood_and_anxiety'){
                $bg_image = url('assets/Kandor_images/qst-1.webp');
            }
            elseif($pillar_name_full == 'physical_health'){
                $bg_image = url('assets/Kandor_images/qst-2.webp');
            } 
            elseif($pillar_name_full == 'financial_wellbeing'){
                $bg_image = url('assets/Kandor_images/qst-3.webp');
            } 
            elseif($pillar_name_full == 'sleep'){
                $bg_image = url('assets/Kandor_images/qst-4.webp');
            } 
            elseif($pillar_name_full == 'social_wellbeing'){
                $bg_image = url('assets/Kandor_images/qst-5.webp');
            } 
            elseif($pillar_name_full == 'nutritional_wellbeing'){
                $bg_image = url('assets/Kandor_images/qst-1.webp');
            } 
        }else{
            $bg_image = url('assets/Kandor_images/qst-1.webp');
        }
    ?>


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
							<span class="percentage-counter">0%</span>
						</div>
                    </div>
                    <div class="step-login">
                        <a class="cmnbtn primary-btn" href="javascript:void(0)" onclick="nextPrev(1)">Continue 
                            <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="questionnaire-container" style="background-image: url('{{ $bg_image }}');">

        <div class="main-question-section change-bg">
            <div class="container">
                @if(count($full_question_data) > 0) 
                    <form id="multiStepForm" method="post" action="#">
                        @csrf

                        <?php
                            $last_question_per_pillar = [];
                            foreach($full_question_data as $q) {
                                $last_question_per_pillar[$q['pillar_id']] = $q['main_question_id'];
                            }
                        ?>

                        @foreach($full_question_data as $key => $step) 

                            @if( !in_array($step['main_question_id'], $main_question_id) )

                                <?php
                                    $is_last_question = ($step['main_question_id'] == $last_question_per_pillar[$step['pillar_id']]) ? 'yes' : 'no';
                                ?>
                                <div class="step" data-count = "{{ $key + 1 }}">
                                    <input type="hidden" name="main_question_id[]" value="{{ $step['main_question_id'] ?? '' }}">
                                    {!! isset($step['main_question_text']) && $step['main_question_text'] != '' ? $step['main_question_text'] == '--' ? '' : '<h3>'.$step['main_question_text'].'</h3>' : '' !!}
                                    @if(isset($step['sub_question']) && count($step['sub_question']) > 0)
                                        <div class="sub_ques">
                                            @foreach($step['sub_question'] as $sub_question_key => $sub_question_value)
                                                <div class="sub_question_card">
                                                    <input type="hidden" name="sub_question_id[]" value="{{ $sub_question_value['sub_question_id'] ?? '' }}">
                                                    <h5 class="sub_question_text">{{$sub_question_key + 1}}. {{$sub_question_value['sub_question_text']}}</h5>
                                                    <div class="option_section">
                                                        @if(isset($sub_question_value['option']) && count($sub_question_value['option']) > 0)
                                                            @foreach($sub_question_value['option'] as $sub_question_option_key => $sub_question_option_value)
                                                                <label class="img-btn">
                                                                    <div class="img-c">
                                                                        <input 
                                                                            type="radio" 
                                                                            name="option_{{$key}}_{{$sub_question_key}}" 
                                                                            value="{{$sub_question_option_value['point']}}" 
                                                                            data_selected_option_id="{{$sub_question_option_value['option_id']}}" 
                                                                            data_selected_pillar_id="{{$step['pillar_id']}}"
                                                                            data_is_pillar_last_question="{{ $is_last_question }}"
                                                                        >
                                                                        <p class="style-4">{{$sub_question_option_value['option_text']}}</p>
                                                                        <div class="alpha"><span>{{ chr(65 + $sub_question_option_key) }}</span></div>
                                                                    </div>
                                                                </label>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                            @endif

                        @endforeach
                        <div class="buttons">
                            <button type="button" id="prevBtn" style="display: none;user-select: none;visibility: hidden;opacity: 0;" onclick="nextPrev(-1)">Back</button>
                            <button type="button" id="nextBtn" onclick="nextPrev(1)" style="display: none;">Next</button>
                        </div>   
                    </form>
                @else
                    <p class="text-center p-5">No questionnaire available!</p>    
                @endif 
            </div>
        </div>

    </section>  

    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <div id="formValidationToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
</x-kandoruser-layout> 


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>	
<script>

    function scroll_to_top(){
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    var main_count = {{ (int) ($main_question_submission_count ?? 0) }};
    let currentStep = main_count;

    var check_is_already_submitted = '<?php echo $is_already_submitted ?>';
    if(check_is_already_submitted != 'yes'){
        showStep(currentStep);
    }

    function showStep(step) {
        const steps = document.querySelectorAll(".step");
        steps.forEach((el, index) => {
            el.classList.remove("active", "prev");
            if (index === step) {
                el.classList.add("active");
                
                progress_bar($('.step.active').attr('data-count'));

                $("#nextBtn").show();
            } else if (index < step) {
                el.classList.add("prev"); 
            }
        });

        document.getElementById("prevBtn").style.display = step === 0 ? "none" : "none";
        document.getElementById("nextBtn").textContent = step === steps.length - 1 ? "Submit" : "Next";
    }

    function nextPrev(n) {

        scroll_to_top();
        
        const steps = document.querySelectorAll(".step");

        if (n === 1 && !validateForm()) return;

        const currentStepElement = steps[currentStep];
        const mainQuestionId = currentStepElement.querySelector("input[name='main_question_id[]']").value;
        const subQuestions = currentStepElement.querySelectorAll(".sub_question_card");

        var currenQuestionNo = currentStep + 1;
        var totalQuestion = steps.length;

        const is_stage_1_assessment_finish = currenQuestionNo === totalQuestion ? 'yes' : 'no';


        let answers = [];
        let pillar_id_1 = '';
        let isLastQuestion = '';

        subQuestions.forEach((subQuestion) => {
            const subQuestionId = subQuestion.querySelector("input[name='sub_question_id[]']").value;
            const selectedOption = subQuestion.querySelector("input[type='radio']:checked");

            if (selectedOption) {
                const currentDate = new Date();
                const formattedDate = currentDate.toISOString().split('T')[0];
                const currentMonth = `${String(currentDate.getMonth() + 1).padStart(2, '0')}-${currentDate.getFullYear()}`;
                answers.push({
                    pillar_id: selectedOption.getAttribute("data_selected_pillar_id"),
                    main_question_id: mainQuestionId,
                    sub_question_id: subQuestionId,
                    option_id: selectedOption.getAttribute("data_selected_option_id"),
                    point: selectedOption.value,
                    user_id: '{{Auth::user()->id}}',
                    date: formattedDate,
                    month: currentMonth,
                });
                pillar_id_1 = selectedOption.getAttribute("data_selected_pillar_id");
                isLastQuestion = selectedOption.getAttribute("data_is_pillar_last_question");
            }
        });

        submit_answer(answers, pillar_id_1, isLastQuestion, is_stage_1_assessment_finish); // submit ajax request

        // Move to the next or previous step
        currentStepElement.classList.remove("active");
        currentStep += n;

        if (currentStep >= steps.length) {
            // jQuery('.questionnaire-container .container').html('<h2 class="text-center sub">Submitting...</h2>');
            return false;
        }
        showStep(currentStep);
    }

    function validateForm() {
        const step = document.querySelectorAll(".step")[currentStep];
        const subQuestions = step.querySelectorAll(".sub_question_card");
        let allAnswered = true;

        subQuestions.forEach((subQuestion) => {
            const options = subQuestion.querySelectorAll("input[type='radio']");
            const isAnswered = Array.from(options).some((option) => option.checked);
            if (!isAnswered) {
                allAnswered = false;
            }
        });

        if (!allAnswered) {
            showToastMessage('Please answer all questions.');
        }

        return allAnswered;
    }

    function showToastMessage(message) {
        $('.toast-body').text(message);
        var toastEl = document.getElementById('formValidationToast');
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    function submit_answer(answers, pillar_id_1, isLastQuestion, is_stage_1_assessment_finish){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        
        // Show loader
        var loader = $('<div class="form_loader"></div>');
        $('body .main-question-section .container').append(loader);

        $('#multiStepForm').css('opacity', '0');

		$.ajax({
			url: "{{route('front.assessment_submit')}}",
			type: 'POST',
			data: {
                _token: CSRF_TOKEN,
                answer: answers,
                is_last_question: isLastQuestion,
                is_stage_1_assessment_finish: is_stage_1_assessment_finish,
                user_id: '{{Auth::user()->id}}',
                pillar_id: pillar_id_1
            },
            success: function (data) {
                if(data.status == 'success'){
                    if(data.url != ''){
                        jQuery('.questionnaire-container .container').html('');
                        jQuery('.questionnaire-container .container').html('<div class="form_loader1"></div>');
                        window.location.href = data.url
                    }
                }
            },
            error: function (error) {
                showToastMessage(error)
            },
            complete: function () {
                // Remove loader
                $('.form_loader').remove();
                $('#multiStepForm').css('opacity', '1');
            }
        });
	}
    
    function redirect_to_page(url){
        if(url){
            window.location.href = url;
        }
    }

    $(window).on('load', function() {
        scroll_to_top();
    });
    
    

    function progress_bar(step_count){
            
    	var currentStep;
        var final_step_count;  
        
    	var tier = "<?php echo $get_tier ?>";
    	var main_status = "<?php echo $main_status ?>";
    
    	if(main_status != 'completed'){
    		if(tier == 'kandor_advocate'){
    			currentStep = 15 + 2;
    			final_step_count = 26 + 2 + 11;
    		}else{
    			currentStep = 11 + 2;
    			final_step_count = 22 + 2 + 11;
    		}
    	}else{
    		if(tier == 'kandor_advocate'){
    			currentStep = 0 + 2 - 1;
    			final_step_count = 11 + 2 + 11 - 1;
    		}else{
    			currentStep = 0 + 2 - 1;
    			final_step_count = 11 + 2 + 11 - 1;
    		}
    	}
        
        let currentStep_final = parseInt(step_count) + currentStep;
        final_step_count = final_step_count;
        const progressBar = document.getElementById("progressBar");
        const progressPointer = document.getElementById("progressPointer");
        const progressWrapper = document.querySelector(".progress");
        const percent = (currentStep_final / (final_step_count - 1)) * 100;

        $('.percentage-counter').text(parseInt(percent) + "%");

        progressBar.style.width = percent + "%";
        const wrapperWidth = progressWrapper.offsetWidth;
        const left = (wrapperWidth * percent) / 100;
        progressPointer.style.left = `calc(${left}px - 1.5px)`;
    }


</script>