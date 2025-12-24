<x-kandoruser-layout> 
<style>
    .booking-block {display:none;}
    .footer {padding:  0 !important; margin:  0 !important; }
    .questionnaire-container #multiStepForm label.question_section {text-align: center;}
</style>

    <?php
        $active_question = 0;
        if($submission_data){
            if($submission_data['submission']){
                if($submission_data['submission']){
                    if($submission_data['submission']->questionnaire_data != ''){
                        $unserialize_submission = unserialize($submission_data['submission']->questionnaire_data);
                        $active_question = count($unserialize_submission);
                    }else{
                        $active_question = 0;
                    }
                }else{
                    $active_question = 0;
                }
            }else{
                $active_question = 0;
            }
        }else{
            $active_question = 0;
        }

        if($is_count_valid == 'invalid'){
            $active_question = 0;
        }else{
            $active_question = $active_question;
        }
    ?>
    @if(count($result) > 0)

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

        <section class="questionnaire-container" style="background-image: url('{{ $bg_image }}');">
            
            <div class="main-question-section change-bg">
                <div class="container">
                    <form id="multiStepForm" method="post" action="{{route('front.questionnaire.submit')}}" >
                        @csrf
                        @foreach($result as $key => $step) 
                            <div class="step">
                                <input type="hidden" name="question_id[]" value="{{$step['question_id']}}">
                                <input type="hidden" name="pillar_id[]" value="{{$step['pillar_id']}}">
                                <input type="hidden" name="question_type[]" value="{{$step['question_type']}}">
                                <h6>Question <span class="step-rst">{{$key + 1}}</span> of {{count($result)}}</h6> 
                                <h3 class="question">{{$step['question']}}</h3>
								<div class="customer-new-section">
									<div class="option_section @if($step['question_type'] == 'image') img_sec_qa @endif">
										@if($step['question_type'] == 'sliding_scale')
											@php
												$initialOption = $step['options'][0];
												$initialValue = $initialOption['interpretation_id'];
												$optionId = $initialOption['id'];
												$initialZeroValue = (int) $initialOption['option_name'];
											@endphp
											<div class="range-slider">
												<input 
													type="range" 
													class="form-range" 
													min="0" 
													max="10" 
													step="1" 
													value="{{ $initialZeroValue }}" 
													data-options="{{ json_encode($step['options']) }}"
													oninput="updateRangeValue('<?= $key ?>', this.value, {{ json_encode($step['options']) }})" 
												>
												<div class="range_label">
													<span>0</span>
													<span class="rangeValue" id="rangeValue_{{$key}}">{{ $initialZeroValue }}</span>
													<span>10</span>
												</div>
												<input type="hidden" name="selected_option_interpretation_id[]" id="interpretationIdInput_{{$key}}" value="{{ $initialValue }}">
												<input type="hidden" name="selected_option_id[]" id="SelectedOptionIdInput_{{$key}}" value="{{ $optionId  }}">
											</div>
										@elseif($step['question_type'] == 'image') 
											@foreach($step['options'] as $op_key => $option)        
												<label class="img-btn">
													<div class="img-c">
														<input type="radio" name="selected_option_interpretation_id[]" value="{{$option['interpretation_id']}}" data_selected_option_id = "{{$option['id']}}" >
														<img class="cstm-i" src="{{$option['option_name']}}" alt="Questionnaire Image">
														<div class="alpha"><span>{{ chr(65 + $op_key) }}</span></div>
													</div>
												</label>
											@endforeach 
                                        @elseif($step['question_type'] == 'multiple_image_text') 
											@foreach($step['options'] as $op_key1 => $option1)        
												<label class="img-btn">
													<div class="img-c">
														<input type="radio" name="selected_option_interpretation_id[]" value="{{$option1['interpretation_id']}}" data_selected_option_id = "{{$option1['id']}}" >
                                                        <p class="style-4">{{$option1['option_name']}}</p>
														<div class="alpha"><span>{{ chr(65 + $op_key1) }}</span></div>
													</div>
												</label>
											@endforeach        
										@endif
									</div>
								</div>
                            </div>    
                        @endforeach
                        <div class="buttons">
                            <button type="button" id="prevBtn" style="display: none;user-select: none;visibility: hidden;opacity: 0;" onclick="nextPrev(-1)">Back</button>
                            <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>    
    @else
        <p class="text-center p-5">No questionnaire available!</p>    
    @endif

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
    let currentStep = <?php echo $active_question ?>;
    showStep(currentStep);

    function showStep(step) {
        const steps = document.querySelectorAll(".step");
        steps.forEach((el, index) => {
            el.classList.remove("active", "prev");
            if (index === step) {
                el.classList.add("active");
            } else if (index < step) {
                el.classList.add("prev"); 
            }
        });

        document.getElementById("prevBtn").style.display = step === 0 ? "none" : "none";
        document.getElementById("nextBtn").textContent = step === steps.length - 1 ? "Submit" : "Next";
    }



    function nextPrev(n) {
        const steps = document.querySelectorAll(".step");
        disableButtons(true);

        if (n === 1 && !validateForm()) {
            disableButtons(false);
            return;
        }

        const currentStepElement = steps[currentStep];
        const questionId = currentStepElement.querySelector('input[name="question_id[]"]').value;
        const pillarId = currentStepElement.querySelector('input[name="pillar_id[]"]').value;
        const questionType = currentStepElement.querySelector('input[name="question_type[]"]').value;
        const selectedOptionIds = [];
        let selectedInterpretationId = null;


        currentStepElement.querySelectorAll('input[type="radio"]:checked, input[type="checkbox"]:checked').forEach(input => {
            // Collect option IDs from the input
            selectedOptionIds.push(input.getAttribute('data_selected_option_id'));

            if (input.type === 'checkbox') {
                // Only set the interpretation ID if it's not already set
                if (selectedInterpretationId === null) {
                    const interpretationInput = currentStepElement.querySelector(
                        'input[name="selected_option_interpretation_id[]"].selected_option_interpretation_class'
                    );
                    if (interpretationInput) {
                        selectedInterpretationId = interpretationInput.value; // Store the first interpretation ID found
                    }
                }
            } else {
                // For radio buttons, directly store the interpretation ID
                selectedInterpretationId = input.value; // This will overwrite for the last selected radio
            }
        });

        // Convert interpretation ID to an array for consistency in output
        const selectedInterpretationIds = selectedInterpretationId ? [selectedInterpretationId] : [];

        console.log('Selected Option IDs:', selectedOptionIds);
        console.log('Selected Interpretation IDs:', selectedInterpretationIds);


        const rangeInput = currentStepElement.querySelector('input[type="range"]');
        if (rangeInput) {
            const rangeValue = rangeInput.value;
            const options = JSON.parse(rangeInput.getAttribute('data-options'));
            const matchingOption = options.find(opt => opt.option_name === rangeValue);
            if (matchingOption) {
                selectedInterpretationIds.push(matchingOption.interpretation_id);
                selectedOptionIds.push(matchingOption.id);
            }
        }

        var currenQuestionNo = currentStep + 1;
        var totalQuestion = steps.length;
        const isLastQuestion = currenQuestionNo === totalQuestion ? 'yes' : 'not';

        submit_answer(questionId, pillarId, questionType, selectedOptionIds, selectedInterpretationIds, isLastQuestion)
            .done(response => {
                if (response.success) {
                    steps[currentStep].classList.remove("active");
                    currentStep += n;
                    if (currentStep >= steps.length) {
                        jQuery('.questionnaire-container .container').html('<h2 class="text-center sub">Submitting...</h2>');
                        window.location.href = "{{ url('homenew') }}";
                        return;
                    }
                    showStep(currentStep);
                } else {
                    $('.toast-body').text('');
                    $('.toast-body').text('There was an error saving the data. Please try again.');
                    var toastEl = document.getElementById('formValidationToast');
                    var toast = new bootstrap.Toast(toastEl);
                    toast.show();
                    return false;
                }
            })
            .fail(error => {
                console.log('Error:', error);
                $('.toast-body').text('');
                $('.toast-body').text('An error occurred. Please try again.');
                var toastEl = document.getElementById('formValidationToast');
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
                return false;
            })
            .always(() => {
                disableButtons(false);
            });

    }

    function validateForm() {
        const step = document.querySelectorAll(".step")[currentStep];
        const noneOptionCheckbox = step.querySelector('.none_option input[type="checkbox"]');
        const checkedOtherOptions = step.querySelectorAll('input[type="checkbox"]:not(.none_option input):checked');

        if (noneOptionCheckbox && noneOptionCheckbox.checked && checkedOtherOptions.length > 0) {
            showToastMessage('You cannot select "None" and other options together.');
            return false;
        }

        const inputs = step.querySelectorAll("input");
        for (let input of inputs) {
            if ((input.type === "radio" || input.type === "checkbox") && input.checked) {
                return true;
            }
            if (input.type === "range" && input.value) {
                return true;
            }
        }

        showToastMessage('Please select an option.');
        return false;
    }

    function showToastMessage(message) {
        $('.toast-body').text(message);
        var toastEl = document.getElementById('formValidationToast');
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    function updateRangeValue(id, value, options) {
        document.getElementById('rangeValue_' + id).textContent = value;
        const option = options.find(opt => opt.option_name == value);
        if (option) {
            document.getElementById('interpretationIdInput_' + id).value = option.interpretation_id;
            document.getElementById('SelectedOptionIdInput_' + id).value = option.id;
        } else {
            document.getElementById('interpretationIdInput_' + id).value = 'N/A';
            document.getElementById('SelectedOptionIdInput_' + id).value = 'N/A';
        }
    }

    function submit_answer(question_id, pillar_id, question_type, selected_option_ids, selected_interpretation_ids, is_last_question){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        var payload = {
            _token: CSRF_TOKEN, 
            user_id: '{{ Auth::user()->id }}',
            pillar_id: '{{ $pillar_id }}',
            is_last_question: is_last_question,
            questions: []
        };
        var questionData = {
            question_id: question_id,
            pillar_id: pillar_id,
            question_type: question_type,
            selected_option_ids: selected_option_ids,
            selected_interpretation_ids: selected_interpretation_ids,
        };
        payload.questions.push(questionData);
		return $.ajax({
			url: "{{ route('front.questionnaire.submit') }}",
			type: 'POST',
			data: payload,
        });
	}

    function disableButtons(disable) {
        document.getElementById('prevBtn').disabled = disable;
        document.getElementById('nextBtn').disabled = disable;
    }

    function checkbox_check(){
        var interpretationData = JSON.parse($('.step.active .selected_option_interpretation_class').attr('data_all_interpretation'));
        var checkboxes = document.querySelectorAll('.step.active .option-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateInterpretationValue();
            });
        });
        function updateInterpretationValue() {
            var checkedCheckboxes = document.querySelectorAll('.step.active input[type="checkbox"]:checked');
            var checkedCount = checkedCheckboxes.length;
            let selectedInterpretation = interpretationData.find(intData => {
                if (checkedCount === 1 && intData.multiple_check === 'only_1') return true;
                if (checkedCount === 2 && intData.multiple_check === 'only_2') return true;
                if (checkedCount === 3 && intData.multiple_check === 'only_3') return true;
                if (checkedCount >= 4 && intData.multiple_check === 'four_or_plus') return true;
                return false;
            });
            if (document.querySelector('.step.active .none_option input[type="checkbox"]:checked')) {                
                selectedInterpretation = interpretationData.find(intData => intData.multiple_check === 'noa');
            }
            if(selectedInterpretation){
                $('.step.active .selected_option_interpretation_class').val(selectedInterpretation.id)
            }else{
                $('.step.active .selected_option_interpretation_class').val('');
            }
        }
    }


    function redirect_to_page(url){
        if(url){
            window.location.href = url;
        }
    }
</script>