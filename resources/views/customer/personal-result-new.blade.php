<?php
 
    $current_user = Auth::user();
    $current_user_id = $current_user->id;

    $pillar_data = [];

    $currentMonth = date('m-Y'); 

    $months = [];
	if ($current_user) {
		$startDate = \Carbon\Carbon::parse($current_user->created_at)->startOfMonth();
		$endDate = \Carbon\Carbon::now()->startOfMonth();
		while ($startDate->lte($endDate)) {
			$months[] = [
				'name' => $startDate->format('F'),
				'value' => $startDate->format('m-Y'),
				'year'  => $startDate->format('Y'),
			];
			$startDate->addMonth();
		}
	}

    function show_level_text($level){
        $text = '';
        if($level == 'level_1'){
            $text = '
            <div class="level_common level_1">
                <p class="mb-3">
                    <b>What this means:</b><br> You are in the Precontemplation stage of change. This suggests that you may not yet fully recognise the need for improvement in this area of your wellbeing. You might feel resistant to change or unaware of the potential benefits of improving this part of your life.
                </p>
                <p class="mb-3">
                    <b>Why:</b><br> Based on your answers, your score was between 0 and 10 (out of 50), which places you in the "Very Poor" category. This indicates that significant change is needed to move toward a healthier or more balanced lifestyle in this area.
                </p>
                <p>
                    <b>How to progress:</b><br> To move forward, start by reflecting on the potential benefits of change. Awareness is the first step. Explore resources or support systems to help you better understand why improving this area is important. Consider small steps, like reading more about the benefits of change. Start by talking with us, we are here to support you so click Request Support and we will be in touch within 48 hours. 
                </p>
            </div>
            ';
        }
        else if($level == 'level_2'){
            $text = '
            <div class="level_common level_2">
                <p class="mb-3">
                    <b>What this means:</b><br> You are in the Contemplation stage of change. This means you are aware that changes are needed, but you may still be unsure or hesitant about taking action. You’re thinking about making improvements, but you haven’t committed to any specific plans yet.
                </p>
                <p class="mb-3">
                    <b>Why:</b><br> Your score was between 11 and 20 (out of 50), which fits into the "Poor" category. This indicates that while you’ve recognised the need for change, there’s still work to be done to turn that awareness into action.
                </p>
                <p>
                    <b>How to progress:</b><br> The next step is to solidify your intentions. Take some time to reflect on the barriers holding you back from making changes. It can help to write down a few simple goals or strategies. Start by logging into your account and starting a search based on how you are feeling in this area of your wellbeing. 
                </p>
            </div>
            ';
        }
        else if($level == 'level_3'){
            $text = '
            <div class="level_common level_3">
                <p class="mb-3">
                    <b>What this means:</b><br> You are in the Preparation stage of change. You are getting ready to take action and may have already started planning how to improve this area of your wellbeing. You understand that change is necessary and are starting to put the pieces in place.
                </p>
                <p class="mb-3">
                    <b>Why:</b><br> Your score was between 21 and 30 (out of 50), which places you in the "Fair" category. This suggests that you’ve taken important first steps toward improving this area of your wellbeing, but there’s more progress to be made before significant changes occur.
                </p>
                <p>
                    <b>How to progress:</b><br> To advance from this stage, focus on putting your plans into action. Start by identifying one or two small, manageable changes you can implement immediately. Track your progress and celebrate small wins to build momentum. Support from a friend, colleague, wellbeing group can also help you stay on track as you transition into the action stage. We are also here to hold you accountable, click Request Support to get in touch.
                </p>
            </div>
            ';
        }
        else if($level == 'level_4'){
            $text = '
            <div class="level_common level_4">
                <p class="mb-3">
                    <b>What this means:</b><br> You are in the Action stage of change. You’ve begun making meaningful improvements in this area of your wellbeing. This shows that you are actively working on changes and have started integrating new, healthier behaviours into your routine.
                </p>
                <p class="mb-3">
                    <b>Why:</b><br> Your score was between 31 and 40 (out of 50), placing you in the "Good" category. You’ve taken action and made positive strides, but it’s important to stay consistent to keep progressing.
                </p>
                <p>
                    <b>How to progress:</b><br> The key now is to maintain consistency. Keep reinforcing the positive changes you’ve made and try to build on them over time. Continue tracking your progress and consider setting new, slightly more ambitious goals. It may also help to review what’s working well for you and adjust anything that feels challenging. Building long-term habits at this stage is crucial to moving into the final stage of sustained change. Start by checking out your personal recommendations below. 
                </p>
            </div>
            ';
        }
        else if($level == 'level_5'){
            $text = '
            <div class="level_common level_5">
                <p class="mb-3">
                    <b>What this means:</b><br> You are in the Maintenance stage of change. This is the highest level of wellbeing in this area, indicating that you have successfully made and maintained positive behaviour changes for a sustained period of time. You’re in a strong position and have likely built lasting habits that support your wellbeing.
                </p>
                <p class="mb-3">
                    <b>Why:</b><br> Your score was between 41 and 50 (out of 50), which puts you in the "Very Good" category. This reflects that you’ve not only made meaningful changes but have also been able to maintain these changes consistently over time.
                </p>
                <p>
                    <b>How to progress:</b><br> Your focus now is on sustaining the progress you’ve made and continuing to refine your approach as needed. Keep evaluating what’s working for you and make small adjustments to stay aligned with your wellbeing goals. Consider mentoring others or sharing your strategies with colleagues to reinforce your own progress while helping others along their journey.
                </p>
            </div>
            ';
        }
        return $text;
    }

    $out_of_score__final = $out_of_score;
    $get_final_point = $get_final_point;
?>

<x-customer-layout>

    <style>
        .new-css-parent .pillar_chart {
            height: 120px;
        }
        p.pillar_stage_result.looking_good {
            font-size: 16px !important;
            background: #29cf00 !important;
        }
    </style>
  
        

    <div class="container new-css-parent personal-rss">
        <div class="row justify-content-center flex-column-reverse flex-sm-row">
            <?php if($get_final_point && $get_final_point > 0) : ?>
                <?php
                    $next_assessment_date = date('Y-m-01', strtotime('first day of next month'));
                    $days_until_next_assessment = (strtotime($next_assessment_date) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);
                    $current_month = date('m-Y');
                ?>
                <div class="col-md-9">
                    <div class="banner-result-chart">
                        <div class="result_chart_kandor" id="chart-container" style="position: relative;">
                            <canvas id="final_chart" class="final__chart"></canvas>
                        </div>
                        <div class="result_score_text_kandor">
                            <div class="chart_kondor_text-upper" id="final_chart_text">
                                
                                <p class="assement-score">Wellbeing Score: <?php echo \DateTime::createFromFormat('m-Y', $month)->format('F Y');  ?> </p>
                                <div class="chart_kondor_text">
                                    <h3 class="initial-score">{{ $get_final_point }}</h3>
                                    <span>/</span>
                                    <h3 class="out_of_point_final">{{ $out_of_score__final }}</h3>
                                </div>
                            </div>
                            <div class="assement" >
                                <p class="assement-score">Your next assessment is in </p>
                                <h3><?php echo $days_until_next_assessment; ?> <?php echo $days_until_next_assessment == 1 ? "Day" : "Days"; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else : ?>
                <div class="col-md-9">
                    <div class="banner_result_chart_static">
                        <div class="result_chart_kandor_static">
                            <div class="kandor_header_cstm1">
                                <?php if($month == $currentMonth) : ?>
                                    <h2 class="find-kandorh">Find out your <br> <span class="wellness-sc">wellbeing score</span></h2>
                                    <a href="{{url('assessment')}}/{{$order_1_pillar_id}}?show_for=all" class="start_assessment_btn">Start Assessments</a>
                                <?php else : ?>
                                    <h2 class="find-kandorh">No Assessments filled in <br> 
                                        <span class="wellness-sc">
                                            <?php echo \DateTime::createFromFormat('m-Y', $month)->format('F Y'); ?>
                                        </span>
                                    </h2>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <div class="col-md-3">
                <div class="month_div_pr pt-4 pt-sm-0">
                    <h3 class="dasbord_titles_pr">Month</h3>
                    

                    <select class="text-capitalize form-select" name="month" id="month" onchange="change_month()">
						<?php foreach (array_reverse($months) as $m): ?>
							<option value="<?= $m['value'] ?>" <?= ($month == $m['value']) ? 'selected' : '' ?>>
								<?= strtoupper($m['name']) ?> - <?= strtoupper($m['year']) ?> 
							</option>
						<?php endforeach; ?>
					</select>
                    
                </div>
            </div>
        </div>
    </div>

    <h2 class="personal-rsh">Let's see how you're shaping up.</h2> 

    <div class="questionnaire_result_box new-css-parent personal-rs">
        <div class="right_part">
            <div class="pillar_data">
                <div class="row justify-content-center align-items-center text-center">
                    <?php $pillar_data = \App\Models\Health_pillar::orderBy('order_by', 'asc')->get(); ?>
                    @foreach($pillar_data as $item)
                        <?php
                            $flow_result = '';

                            $current_month =  date('m-Y');
                            $dt = \DateTime::createFromFormat('m-Y', $month);
                            $monthFormatted = $dt->format('Y-m');
                            $month_start = $dt->format('Y-m-01 00:00:00');
                            $month_end = $dt->format('Y-m-t 23:59:59');

                            $check_data_in_point_submission = \App\Models\Point_submission::whereBetween('created_at', [$month_start, $month_end])
                                ->where('user_id', $current_user_id)
                                ->where('pillar_id', $item->id)
                                ->pluck('flow_name')
                                ->toArray();
                            
                            $stage_one_assessment_opened = in_array('stage_one_assessment_opened', $check_data_in_point_submission);
                            $stage_one_assessment_done = in_array('stage_one_assessment_done', $check_data_in_point_submission); 
                            $stage_two_assessment_done = in_array('stage_two_assessment_done', $check_data_in_point_submission); 

                            $get_assessment_done_result_data = \App\Models\Point_submission::whereBetween('created_at', [$month_start, $month_end])
                                ->where('user_id', $current_user_id)
                                ->where('pillar_id', $item->id)
                                ->where('flow_name', 'stage_one_assessment_done')
                                ->first();
                            
                            if($get_assessment_done_result_data){
                                if($get_assessment_done_result_data->flow_submitted != ''){
                                    $get_assessment_done_result_uns = unserialize($get_assessment_done_result_data->flow_submitted);
                                    if(isset($get_assessment_done_result_uns['flow_result']) && $get_assessment_done_result_uns['flow_result'] != ''){
                                        $flow_result = $get_assessment_done_result_uns['flow_result'];
                                    }    
                                }
                            }   
                            
                            $get_point_system_data = \App\Models\Point_system::select('point_system.*', 'health_pillar.name as health_pillar_name') 
                                ->join('health_pillar', 'point_system.pillar_id', '=', 'health_pillar.id')
                                ->where('point_system.pillar_id', $item->id)
                                ->get()->toArray();
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 my-3">
                            <div class="pillar_box_kandor pillar_tab" id="<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_section_pillar_tab">
                                <!-- active-tab here -->
                                <div class="pillar_box">
                                    <div class="pillar_name_button">
                                        <div class="logo-with-chart">
                                            @if($item->image != '')
                                                <img src="{{ Storage::disk('s3')->url('image/health_pillar_image/'.$item->image) }}">
                                            @endif
                                            <?php if(!$stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                <p class="pillar_stage_result">--</p>
                                            <?php elseif($stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                <p class="pillar_stage_result">--</p>
                                            <?php elseif($stage_one_assessment_opened && $stage_one_assessment_done): ?>
                                            <?php
                                            if($item->name == $pillar_name_where_stage_2_not_applicable){
                                                if($flow_result == 'looking_good'){
                                                    $point_system_data_value_uns = '';    
                                                    
                                                    foreach($get_point_system_data as $point_system_data_key => $point_system_data_value){
                                                        if($point_system_data_value['health_pillar_name'] == $pillar_name_where_stage_2_not_applicable){
                                                            if($point_system_data_value['point'] != ''){
                                                                $point_system_data_value_uns = unserialize($point_system_data_value['point']);
                                                                if(isset($point_system_data_value_uns['made_booking_point'])){
                                                                    $out_of_score__final -= $point_system_data_value_uns['made_booking_point'];
                                                                }
                                                                
                                                                if(isset($point_system_data_value_uns['looking_good_point'])){
                                                                    $out_of_score__final += $point_system_data_value_uns['looking_good_point'];
                                                                }
                                                            }
                                                        }
                                                    }
                                                    
                                                }
                                            }
                                            ?>
                                            <?php if($stage_two_assessment_done) : ?>
                                                <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                            <?php else: ?>
                                                <?php if($item->name != $pillar_name_where_stage_2_not_applicable) : ?>
                                                    <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                                <?php else : ?>
                                                <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                                <?php endif; ?>    
                                            <?php endif; ?>     
                                            <?php else: ?>
                                                <p class="pillar_stage_result">--</p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="bootom-chart-cont">
                                            <h3 class="personal-heading-p">
                                                <?php 
                                                    if($item->name == 'Sleep' || $item->name == 'sleep'){
                                                        echo "Sleep Health";
                                                    }else{
                                                        echo str_replace('and', '&', $item->name); 
                                                    }
                                                ?>
                                            </h3>
                                            <div class="pillar_chart pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>" id="pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>" style="display: none;">
                                                <div class="chart-1">
                                                    <canvas id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_top_canvas" class=""></canvas>
                                                </div>
                                                <div class="chart_1_text personal-chart-text">LEVEL</br>
                                                    <span class="count-ment" id="pillar_chart_top_level_id_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="newsection-of-bttn">
                                            <?php if(!$stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                <?php if($month == $currentMonth) : ?>
                                                    <button class="seeMoreBtns" type="button" onclick="redirect_to_page(`{{url('assessment')}}/{{$item->id}}`)">Start Assessment</button> 
                                                <?php endif ; ?>
                                            <?php elseif($stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                <?php if($month == $currentMonth) : ?>
                                                    <button class="seeMoreBtns" type="button" onclick="redirect_to_page(`{{url('assessment')}}/{{$item->id}}`)">Start Assessment</button> 
                                                <?php endif ; ?>
                                            <?php elseif($stage_one_assessment_opened && $stage_one_assessment_done): ?>
                                            <?php
                                                if($item->name == $pillar_name_where_stage_2_not_applicable){
                                                    if($flow_result == 'looking_good'){
                                                        $point_system_data_value_uns = '';    
                                                        
                                                        foreach($get_point_system_data as $point_system_data_key => $point_system_data_value){
                                                            if($point_system_data_value['health_pillar_name'] == $pillar_name_where_stage_2_not_applicable){
                                                                if($point_system_data_value['point'] != ''){
                                                                    $point_system_data_value_uns = unserialize($point_system_data_value['point']);
                                                                    if(isset($point_system_data_value_uns['made_booking_point'])){
                                                                        $out_of_score__final -= $point_system_data_value_uns['made_booking_point'];
                                                                    }
                                                                    
                                                                    if(isset($point_system_data_value_uns['looking_good_point'])){
                                                                        $out_of_score__final += $point_system_data_value_uns['looking_good_point'];
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        
                                                    }
                                                }
                                            ?>
                                            <?php if($stage_two_assessment_done) : ?>
                                                <?php if($month == $currentMonth) : ?>
                                                    <button class="seeMoreBtns" type="button" onclick="show_pillar_section('<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_section_pillar', '<?php echo $flow_result ?>')">See More</button>
                                                <?php endif; ?>   
                                            <?php else: ?>
                                                <?php if($item->name != $pillar_name_where_stage_2_not_applicable) : ?>
                                                    <?php if($month == $currentMonth) : ?>
                                                        <button class="seeMoreBtns" type="button" onclick="redirect_to_page(`{{url('customer-questionnaire')}}/{{$item->id}}`)">Boost Your Score</button> 
                                                    <?php endif; ?>   
                                                <?php else : ?>
                                                    <?php if($month == $currentMonth) : ?>
                                                        <button class="seeMoreBtns" type="button" onclick="show_pillar_section('<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_section_pillar', '<?php echo $flow_result ?>')">See More</button>
                                                    <?php endif; ?> 
                                                <?php endif; ?>    
                                            <?php endif; ?>     
                                            <?php else: ?>
                                                <?php if($month == $currentMonth) : ?>
                                                    <button class="seeMoreBtns" type="button" onclick="redirect_to_page(`{{url('assessment')}}/{{$item->id}}`)">Start Assessment</button> 
                                                <?php endif; ?> 
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <?php 
                $current_month =  date("m-Y");
                $current_year =  date("Y");
                $pillar_data = \App\Models\Health_pillar::orderBy('order_by', 'asc')->get(); 
            ?>
            @foreach($pillar_data as $item)
            <?php

                $check_user_questionnaire_submission = \App\Models\Questionnaire_submission::where('user_id', $current_user_id)->whereBetween('created_at', [$month_start, $month_end])->where('is_submitted', 1)->where('pillar_id', $item->id)->orderBy('id', 'desc')->first();
            ?>
            <div class="pillar_result <?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar pillar_result_common_cls" id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar" style="display: none;">
                <?php if($check_user_questionnaire_submission):?>

                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="left-side-result">
                            @if($item->image != '')
                                <img class="circle-img" src="{{ Storage::disk('s3')->url('image/health_pillar_image/'.$item->image) }}">
                            @endif
                            <h2><?php echo $item->name ?></h2>
                            <div class="leve-result">
                                <p class="level-start">LEVEL 1</p>
                                <div class="container position-relative d-flex justify-content-center">
                                    <canvas id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_canvas" class=""></canvas>
                                </div>
                                <p class="lavel-end">LEVEL 5</p>
                                <div class="low-res-mob">
                                    <p class="level-start-mob">LEVEL 1</p>
                                    <p class="lavel-end-mob">LEVEL 5</p>
                                </div>
                            </div>
                            <div class="bottom-level-resut">
                                <div class="month-result">
                                    <h5>Month</h5>
                                    <h4 class="text-uppercase">{{ $current_month }} {{ $current_year }}</h4>
                                </div>
                                <div class="level-result">
                                    <h5 class="level-countn">LEVEL 
                                        @if(($check_user_questionnaire_submission->final_score / 5) >= 6 && ($check_user_questionnaire_submission->final_score / 5) <= 10)
                                        <span>1</span>
                                        @elseif(($check_user_questionnaire_submission->final_score / 5) >= 11 && ($check_user_questionnaire_submission->final_score / 5) <= 15)
                                        <span>2</span>
                                        @elseif(($check_user_questionnaire_submission->final_score / 5) >= 16 && ($check_user_questionnaire_submission->final_score / 5) <= 20)
                                        <span>3</span>
                                        @elseif(($check_user_questionnaire_submission->final_score / 5) >= 21 && ($check_user_questionnaire_submission->final_score / 5) <= 25)
                                        <span>4</span>
                                        @elseif(($check_user_questionnaire_submission->final_score / 5) >= 26 && ($check_user_questionnaire_submission->final_score / 5) <= 30)
                                        <span>5</span>
                                        @endif
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 right-pillar">

                        <div class="pillar_result_text">

                            @if( ($check_user_questionnaire_submission->final_score / 5) >= 6 && ($check_user_questionnaire_submission->final_score / 5) <= 10 )
                                <?php echo show_level_text('level_1'); ?>
                            @elseif( ($check_user_questionnaire_submission->final_score / 5) >= 11 && ($check_user_questionnaire_submission->final_score / 5) <= 15 )
                                <?php echo show_level_text('level_2'); ?>
                            @elseif( ($check_user_questionnaire_submission->final_score / 5) >= 16 && ($check_user_questionnaire_submission->final_score / 5) <= 20 )
                                <?php echo show_level_text('level_3'); ?>
                            @elseif( ($check_user_questionnaire_submission->final_score / 5) >= 21 && ($check_user_questionnaire_submission->final_score / 5) <= 25 )
                                <?php echo show_level_text('level_4'); ?>
                            @elseif( ($check_user_questionnaire_submission->final_score / 5) >= 26 && ($check_user_questionnaire_submission->final_score / 5) <= 30 )
                                <?php echo show_level_text('level_5'); ?>
                            @endif
                            
                        </div>
                        
                        <div class="request-suppot">
                            <a href="javascript:void(0)" class="request_btnlist" onclick="submit_wellbeing_enquiry('<?= $current_user_id ?>','<?= date('F Y') ?>','<?= $item->name ?>')">Request Support </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        @endforeach
    </div>

    <!-- toast message -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <div id="toastMessage" class="toast align-items-center text-white bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    </div>
    <!-- toast message -->

</x-customer-layout>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.6.2/chart.min.js"></script>

<script>
   $(document).ready(function () {
       $('.out_of_point_final').text('<?php echo round($out_of_score__final, 0) ?>');
   });
</script>

<script>

    function drawFullScore(get_point, out_of_point){
       var get_point_perc_value = ( get_point / out_of_point ) * 100;
       var out_of_point_perc_value = 100 - get_point_perc_value;
   
       var ctx = document.getElementById("final_chart").getContext("2d");
       var gaugeNeedle = {
           id: "gaugeNeedle",
           afterDatasetDraw(chart, args, options) {
               var {
                   ctx,
                   config,
                   data,
                   chartArea: { top, bottom, left, right, width, height },
               } = chart;
   
               ctx.save();
               var needleValue = data.datasets[0].needleValue;
               var meterValue = data.datasets[0].meterValue;
               var dataTotal = data.datasets[0].data.reduce((a, b) => a + b, 0);
               var angle = Math.PI + (1 / dataTotal) * needleValue * Math.PI;
   
               var cx = chart._metasets[0].data[0].x;
               var cy = chart._metasets[0].data[0].y;
               var outerRadius = chart._metasets[0].data[0].outerRadius;
               var innerRadius = chart._metasets[0].data[0].innerRadius;
   
               var gradient = ctx.createLinearGradient(cx, cy, cx + 150, cy);
               gradient.addColorStop(0, "#FFFFFF");
               gradient.addColorStop(1, "#FFFFFF");
   
               // ============= Calculate angle for the needle =============
               var angle = Math.PI + (needleValue / 100) * Math.PI;
               var cx = chart._metasets[0].data[0].x;
               var cy = chart._metasets[0].data[0].y;
               var outerRadius = chart._metasets[0].data[0].outerRadius;
   

               // Draw the needle
               ctx.translate(cx, cy);
               ctx.rotate(angle);
               ctx.beginPath();
               ctx.fillStyle = "#FFFFFF";
               ctx.fillRect(0, -2, outerRadius + 20, 4);
               ctx.restore();
   
               // Draw the center of the needle
               ctx.beginPath();
               ctx.fillStyle = "#FFFFFF";
               ctx.arc(cx, cy, 0, 0, 2 * Math.PI);
               ctx.fill();
               
   
               // Draw the outer circle
               var textRadius = 100;
               ctx.beginPath();
               ctx.arc(cx, cy + 0, textRadius, Math.PI, 2 * Math.PI);
               ctx.fillStyle = "#FF284B";
               ctx.fill();
   
   
               // Draw the meter value text
               ctx.font = "bold 66px sans-serif";
               ctx.fillStyle = "#ffffff";
               ctx.textAlign = "center";
               ctx.fillText(meterValue, cx, cy - 12);
   
               ctx.font = "12px sans-serif";
               ctx.fillStyle = "#898989";
               ctx.fillText("", cx + outerRadius + 35, cy - 18);
           },
       };
       var myChart = new Chart(ctx, {
           type: "doughnut",
           data: {
               labels: ["Score", "Maximum Score"],
               datasets: [
               {
                   label: "",
                   data: [get_point_perc_value, out_of_point_perc_value],
                   backgroundColor: ["#FF284B", "#FAD200"],
                   borderColor: ["#ffffff", "#ffffff"],
                   needleValue: get_point_perc_value,
                   meterValue: get_point,
                   borderWidth: 1,
                   cutout: "75%",
                   circumference: 180,
                   rotation: -90,
               },
               ],
           },
           options: {
               responsive: true,
               maintainAspectRatio: false,
               layout: {
                   padding: {
                       top: 0,
                       left: 0,
                       bottom: 0,
                       right: 0,
                   },
               },
               plugins: {
                   legend: {
                       display: false,
                   },
                   tooltip: {
                       enabled: false,
                   },
               },
               interaction: {
                   mode: 'none',
               },
               hover: {
                   mode: null,
               },
           },
           plugins: [gaugeNeedle],
   
       });
   
       // Redraw chart on resize
       window.addEventListener("resize", function () {
           myChart.resize();
       });
    }

    @if($get_final_point && $get_final_point > 0)
       drawFullScore(<?php echo round($get_final_point, 0) ?>, <?php echo round($out_of_score__final, 0) ?>);
    @endif 

    function getScoreDetailspillar(score) {
        if (score >= 6 && score <= 10) {
            return { label: 'Level_1', color: '#FF284B', level_value: 1 };
        } else if (score >= 11 && score <= 15) {
            return { label: 'Level_2', color: '#ff632c', level_value: 2 };
        } else if (score >= 16 && score <= 20) {
            return { label: 'Level_3', color: '#a0005a', level_value: 3 };
        } else if (score >= 21 && score <= 25) {
            return { label: 'Level_4', color: '#9146fa', level_value: 4 };
        } else if (score >= 26 && score <= 30) {
            return { label: 'Level_5', color: '#FAD200', level_value: 5 };
        } else {
            return { label: 'Invalid', color: '#CCCCCC', level_value: 'NA' };
        }
    }

    // pillar chart
    function drawPillarScore(get_point, out_of_point, canvas_id, section_class){
       var score = get_point;
   
       var scoreDetails = getScoreDetailspillar(score);
   
       var get_point_perc_value = ( get_point / out_of_point ) * 100;
       var out_of_point_perc_value = 100 - get_point_perc_value;
   
       var ctx = document.getElementById(canvas_id).getContext("2d");
       var gaugeNeedle = {
           id: "gaugeNeedle",
           afterDatasetDraw(chart, args, options) {
               var {
                   ctx,
                   config,
                   data,
                   chartArea: { top, bottom, left, right, width, height },
               } = chart;
   
               ctx.save();
               var needleValue = data.datasets[0].needleValue;
               var meterValue = data.datasets[0].meterValue;
               var dataTotal = data.datasets[0].data.reduce((a, b) => a + b, 0);
               var angle = Math.PI + (1 / dataTotal) * needleValue * Math.PI;
   
               var cx = chart._metasets[0].data[0].x;
               var cy = chart._metasets[0].data[0].y;
               var outerRadius = chart._metasets[0].data[0].outerRadius;
               var innerRadius = chart._metasets[0].data[0].innerRadius;
   
               var gradient = ctx.createLinearGradient(cx, cy, cx + 150, cy);
               gradient.addColorStop(0, "#FFFFFF");
               gradient.addColorStop(1, "#FFFFFF");
   
   
   
               // ============= Calculate angle for the needle =============
               var angle = Math.PI + (needleValue / 100) * Math.PI;
               var cx = chart._metasets[0].data[0].x;
               var cy = chart._metasets[0].data[0].y;
               var outerRadius = chart._metasets[0].data[0].outerRadius;
               
   
               // Draw the outer circle
               var textRadius = 100;
               ctx.beginPath();
               ctx.arc(cx, cy + 0, textRadius, Math.PI, 2 * Math.PI);
               ctx.fillStyle = "#323232";
               ctx.fill();
   
   
               // Draw the meter value text
               ctx.font = "bold 66px sans-serif";
               ctx.fillStyle = "#323232";
               ctx.textAlign = "center";
               ctx.fillText(meterValue, cx, cy - 12);
   
               ctx.font = "12px sans-serif";
               ctx.fillStyle = "#898989";
               ctx.fillText("", cx + outerRadius + 35, cy - 18);
           },
       };
       var myChart = new Chart(ctx, {
           type: "doughnut",
           data: {
               labels: ["Score", "Maximum Score"],
               datasets: [
               {
                   label: "",
                   data: [get_point_perc_value, out_of_point_perc_value],
                   backgroundColor: [scoreDetails.color, "#FFFFFF"],
                   borderColor: ["#323232", "#323232"],
                   needleValue: get_point_perc_value,
                   meterValue: get_point,
                   borderWidth: 1,
                   cutout: "75%",
                   circumference: 180,
                   rotation: -90,
               },
               ],
           },
           options: {
               responsive: true,
               maintainAspectRatio: false,
               layout: {
                   padding: {
                       top: 0,
                       left: 0,
                       bottom: 0,
                       right: 0,
                   },
               },
               plugins: {
                   legend: {
                       display: false,
                   },
                   tooltip: {
                       enabled: false,
                   },
               },
               interaction: {
                   mode: 'none',
               },
               hover: {
                   mode: null,
               },
           },
           plugins: [gaugeNeedle],
   
       });
   
       if(section_class != ''){
           $("." + section_class + " .level-result").css("background-color", scoreDetails.color)
           if(scoreDetails.label == "Level_3" || scoreDetails.label == "Level_4"){
               $("." + section_class + " .level-result .level-countn").css("color", "#ffffff")
           }
       }
   
       // Redraw chart on resize
       window.addEventListener("resize", function () {
           myChart.resize();
       });
    }

    function drawPillarTopScore(get_point, out_of_point, canvas_id, main_section_chart_id, level_id){
       
        $('.'+main_section_chart_id).show();
    
        var score = get_point;
    
        var scoreDetails = getScoreDetailspillar(score);
    
        var get_point_perc_value = ( get_point / out_of_point ) * 100;
        var out_of_point_perc_value = 100 - get_point_perc_value;
    
        var ctx = document.getElementById(canvas_id).getContext("2d");
        var gaugeNeedle = {
            id: "gaugeNeedle",
            afterDatasetDraw(chart, args, options) {
                var {
                    ctx,
                    config,
                    data,
                    chartArea: { top, bottom, left, right, width, height },
                } = chart;
    
                ctx.save();
                var needleValue = data.datasets[0].needleValue;
                var meterValue = data.datasets[0].meterValue;
                var dataTotal = data.datasets[0].data.reduce((a, b) => a + b, 0);
                var angle = Math.PI + (1 / dataTotal) * needleValue * Math.PI;
    
                var cx = chart._metasets[0].data[0].x;
                var cy = chart._metasets[0].data[0].y;
                var outerRadius = chart._metasets[0].data[0].outerRadius;
                var innerRadius = chart._metasets[0].data[0].innerRadius;
    
                var gradient = ctx.createLinearGradient(cx, cy, cx + 150, cy);
                gradient.addColorStop(0, "#FFFFFF");
                gradient.addColorStop(1, "#FFFFFF");
    
            },
        };
        var myChart = new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: ["Score", "Maximum Score"],
                datasets: [
                    {
                        label: "",
                        data: [get_point_perc_value, out_of_point_perc_value],
                        backgroundColor: [scoreDetails.color, "#cccccc"],
                        borderColor: ["#FFFFFF", "#FFFFFF"],
                        needleValue: get_point_perc_value,
                        meterValue: get_point,
                        borderWidth: 0,
                        cutout: "75%",
                        circumference: 180,
                        rotation: -90,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 0,
                        left: 0,
                        bottom: 0,
                        right: 0,
                    },
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        enabled: false,
                    },
                },
                interaction: {
                    mode: 'none',
                },
                hover: {
                    mode: null,
                },
            },
            plugins: [gaugeNeedle],
    
        });
   
        if(level_id != ''){
            $('#'+level_id).text(scoreDetails.level_value);
        }
   
        if(main_section_chart_id != ''){
            $('.'+main_section_chart_id+' .chart_1_text').css('color', scoreDetails.color);
        }
   
       // Redraw chart on resize
        window.addEventListener("resize", function () {
            myChart.resize();
        });
    }

    <?php 
        $current_month =  date("F");

        $dt = \DateTime::createFromFormat('m-Y', $month);
        $monthFormatted = $dt->format('Y-m');
        $month_start = $dt->format('Y-m-01 00:00:00');
        $month_end = $dt->format('Y-m-t 23:59:59');

        $pillar_data = \App\Models\Health_pillar::orderBy('order_by', 'asc')->get(); 
    ?>
    @foreach($pillar_data as $item)
        <?php
            $check_user_questionnaire_submission = \App\Models\Questionnaire_submission::where('user_id', $current_user_id)->whereBetween('created_at', [$month_start, $month_end])->where('is_submitted', 1)->where('pillar_id', $item->id)->orderBy('id', 'desc')->first();
        ?>
        @if($check_user_questionnaire_submission)
            drawPillarScore(<?php echo round($check_user_questionnaire_submission->final_score / 5, 0) ?>, 30, '<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_canvas', '<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar');
    
            drawPillarTopScore(<?php echo round($check_user_questionnaire_submission->final_score / 5, 0) ?>, 30, '<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_top_canvas', 'pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>', 'pillar_chart_top_level_id_<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>');
        @endif
    @endforeach


    function show_pillar_section(section_id, rec_section){
        $('.pillar_tab').removeClass('active-tab');
        $('#'+section_id+'_tab').addClass('active-tab');
   
        $('.pillar_result_common_cls').hide();
        $('.product_default_recom').hide();
        $('.pillar_recom_common').hide();
   
        // show the section pillar
        var $section_pillar =  $('#'+section_id);
        if ($section_pillar.html().trim()) {
            $section_pillar.show();
        }else{
            $section_pillar.hide();
        }
   
        // show the recommenedation section 
        $('#'+section_id+'_recom__'+rec_section).show();
   
        setTimeout(function() {
            document.getElementById(section_id).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }, 50);
    }

</script>

<script>
    function submit_wellbeing_enquiry(user_id, month, enquiry_type){
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        var payload = {
            _token: CSRF_TOKEN, 
            user_id: user_id,
            month: month,
            enquiry_type: enquiry_type
        };
		$.ajax({
			url: "{{ route('front.submit-wellbeing-enquiry') }}",
			type: 'POST',
			data: payload,
            success: function(response) {
                showToast(response.message, 'success');
            },
            error: function(xhr, status, error) {
                showToast("An error occurred. Please try again.", 'error');
            }
        });
    }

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
</script>

<script>
    function redirect_to_detail(url){
        window.location.href = url;
    }

    function redirect_to_page(url){
        if(url){
            window.location.href = url;
        }
    }

    function change_month(){
        var month = $('#month').val();
        window.location.href = '<?php echo url("customer/personal-result?month=")?>'+month;
    }
</script>