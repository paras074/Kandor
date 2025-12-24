<x-kandoruser-layout>  

    <?php
        $current_user = Auth::user();
        
        $current_user_id = $current_user->id;
        $current_user_companyreferrel = $current_user->companyreferrel;
        $services_around_company = 0;
        $service_distance = '';
        $get_company_postcode = '';
        $get_company_lat = '';
        $get_company_long = '';
        if($current_user_companyreferrel){
            $get_company = \App\Models\Ad_company::where('companyslug', $current_user_companyreferrel)->first();
            if($get_company){
                $get_company_office = \DB::table('company_office')->where('company_id', $get_company['id'])->get();
                if(count($get_company_office) > 0){
                    $office_list = [];
                    foreach($get_company_office as $office){
                        if(($office->longitude != '' || $office->longitude != null) && ($office->latitude != '' || $office->latitude != null)){
                            $office_list[] = [
                                'id' => $office->id,
                                'company_id' => $office->company_id,
                                'postcode_full' => $office->postcode_full,
                                'postcode' => $office->postcode,
                                'latitude' => $office->latitude,
                                'longitude' => $office->longitude,
                                'service_distance' => $office->service_distance
                            ];
                            $services_around_company = 1;
                        }else{
                            $services_around_company = 0;
                        }
                    }
                }else{
                    $services_around_company = 0;
                }
            }
        }
        
        $current_user = auth()->user();

        $current_user_gender = isset($current_user->gender) && $current_user->gender != '' && $current_user->gender != 'no-preference' ? $current_user->gender : "";

        $current_user_id = $current_user->id;
        $current_user_companyreferrel = $current_user->companyreferrel;
        $company_pay_for_category = 0;
        $company_category = [];
        if($current_user_companyreferrel){
            $get_company = \App\Models\Ad_company::where('companyslug', $current_user_companyreferrel)->first();
            if($get_company){
                $get_company_category = $get_company['service_category'];
                if(($get_company_category != '' || $get_company_category != null)){
                    $company_category = explode(',', $get_company['service_category']);
                    $company_pay_for_category = 1;
                }else{
                    $company_pay_for_category = 0;
                    $company_category = [];
                }
            }
        }
        
        $get_b_profile = \DB::table('business_profiles')->where('user_id',$current_user->id)->get();
        
        $profile_exist = 0;
        if(count($get_b_profile) > 0) {
            $profile_exist = 1;
        }else{
            $profile_exist = 0;
        }
        
        $final_score = '';
        $pillar_data = [];
        $days_until_next_assessment = '';
        $inc_desc = '';
        $inc_desc_point = '';
        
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
        
        function get_list_card_bg($business_company_category){
            $card_color = [
                "list_bg_color" => "#FAD200",
                "list_card_color" => "#FAD200",
            ];
            if($business_company_category != ""){
                $get_bg = \App\Models\Main_categories::where('main_categories.id', $business_company_category)->first();
                if($get_bg){
                    $list_bg_color = $get_bg->primary_color;
                    $list_card_color = $get_bg->secondary_color;
                    $card_color = [
                        "list_bg_color" => $list_bg_color,
                        "list_card_color" => $list_card_color,
                    ];
                }
            }
            return $card_color;
        }
        
        function show_recommended_service_product($pillar_id_param, $level_param, $main_level_name = null) {
            // Fetch all health pillars
            $health_pillar = \App\Models\Health_pillar::get();
        
            // Get all active business profiles
            $all_active_profiles = \App\Models\Business_profile::select('business_profiles.*', 'users.business_name', 'users.assign_payment as perc', 'users.multiple_location')
                ->join('users', 'users.id', '=', 'business_profiles.user_id')
                ->where('business_profiles.profile_status', 'completed')
                ->where('users.roles', '=', 'sprovider')
                ->where('users.acount_status', 'true')
                ->get();
        
            // Prepare partner service product data array
            $partner_service_product_data = [];
            foreach ($all_active_profiles as $profile) {
                $service_products = unserialize($profile->service_categories); // Deserialize service categories
                $formatted_service_products = [];
        
                // Format service products with key and name
                foreach ($service_products as $key => $service_product) {
                    $formatted_service_products[] = [
                        'service_product_key' => $key,
                        'name' => $service_product['name']
                    ];
                }
        
                // Add formatted services to partner data
                $partner_service_product_data[] = [
                    'business_profile_id' => $profile->id,
                    'partner_id' => $profile->user_id,
                    'business_name' => $profile->business_name,
                    'service_product' => $formatted_service_products
                ];
            }
        
            // Initialize grouped recommendations array
            $grouped_recommendations = [];
            $unique_attention = [];
        
            // Fetch recommendations with additional details
            $get_recommendation = \App\Models\General_recommendation::select('general_recommendation.*', 'users.business_name', 'users.multiple_location', 'health_pillar.name as pillar_name', 'business_profiles.service_categories', 'business_profiles.id as business_profile_id')
                ->join('users', 'users.id', '=', 'general_recommendation.partner_id')
                ->join('health_pillar', 'health_pillar.id', '=', 'general_recommendation.health_pillar_id')
                ->join('business_profiles', 'business_profiles.user_id', '=', 'general_recommendation.partner_id')
                ->where('users.acount_status', 'true')
                ->where('general_recommendation.health_pillar_id', $pillar_id_param)
                ->when(isset($main_level_name) && $main_level_name != '', function ($query) use ($main_level_name) {
                    return $query->where('general_recommendation.level', $main_level_name);
                })
                ->where('general_recommendation.question_result', $level_param)
                ->limit(5)
                ->get()->toArray(); 
        
            // Group recommendations by pillar and level
            foreach ($get_recommendation as $rec) {
        
                // ==== for unique recommendations: start ==== 
                $unique_key = implode('|', [
                    $rec['partner_id'], 
                    $rec['business_profile_id'], 
                    $rec['service_product_key'], 
                    $rec['multiple_location']
                ]);
                if (isset($unique_attention[$unique_key])) {
                    continue;
                }
                $unique_attention[$unique_key] = true;
                // ==== for unique recommendations: end ==== 
        
        
                $service_categories = unserialize($rec['service_categories']);
                
                // Get service product details or use default if not found
                $service_product_name = $service_categories[$rec['service_product_key']]['name'] ?? '';

                $service_product_gender_type = '';
                if (isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['gender_type']) && $service_categories[$rec['service_product_key']]['gender_type'] != '') {
                    $service_product_gender_type = $service_categories[$rec['service_product_key']]['gender_type'];
                }
                
                $service_product_description = $service_categories[$rec['service_product_key']]['service_desc'] ?? '';
                $service_product_business_company_category = isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['business_company_category']) ? $service_categories[$rec['service_product_key']]['business_company_category'] : '';
                $service_product_image = isset($service_categories[$rec['service_product_key']]['product_image']) && !empty($service_categories[$rec['service_product_key']]['product_image'])
                    ? url('/image/product/' . $service_categories[$rec['service_product_key']]['product_image'])
                    : url('/image/default-image.jpg');
        
                // Set up health pillar and question_result structure
                $pillar_id = $rec['health_pillar_id'];
                $question_result = $rec['question_result'];
                if (!isset($grouped_recommendations[$pillar_id])) {
                    $grouped_recommendations[$pillar_id] = [
                        'pillar_id' => $pillar_id,
                        'pillar_name' => $rec['pillar_name'],
                        'question_results' => []
                    ];
                }
                if (!isset($grouped_recommendations[$pillar_id]['question_results'][$question_result])) {
                    $grouped_recommendations[$pillar_id]['question_results'][$question_result] = [];
                }
        
                $get_b_name = '';
                if($service_product_business_company_category != ''){
                    $get_b_name_data = \App\Models\Main_categories::where('id', $service_product_business_company_category)->first();
                    if($get_b_name_data){ 
                        $get_b_name = $get_b_name_data->name;
                    }
                }

                // Add recommendation details to the question_result
                $grouped_recommendations[$pillar_id]['question_results'][$question_result][] = [
                    'id' => $rec['id'],
                    'partner_id' => $rec['partner_id'],
                    'business_profile_id' => $rec['business_profile_id'],
                    'service_product_key' => $rec['service_product_key'],
                    'multiple_location' => $rec['multiple_location'],
                    'service_product_image' => $service_product_image,
                    'service_product_name' => $service_product_name,
                    'gender_type' => $service_product_gender_type,
                    'service_product_business_company_category' => $get_b_name,
                    'service_product_description' => $service_product_description,
                    'card_color' => get_list_card_bg(trim($service_product_business_company_category))['list_card_color'],
                    'created_at' => $rec['created_at'],
                    'updated_at' => $rec['updated_at'],
                    'business_name' => $rec['business_name'],
                ];
                
            }
        
            // Return the grouped recommendations array
            return $grouped_recommendations;
        }
        
        $out_of_score__final = $out_of_score;
        $get_final_point = $get_final_point;


        $pillar_data = \App\Models\Health_pillar::where('show_in_front', 1)->orderBy('order_by', 'asc')->get();
      
    ?>
    
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}&callback=initAutocomplete&libraries=places&v=weekly" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.6.2/chart.min.js"></script>

    <div class="kandor-main-content new-css-parent after-change-css">
      <!-- ================ top hero Section Start ================ -->
        <section class="kandor-search-chart-section new-section-kan">
            <div class="new-kan-background-color-top">

                <!-- <div class="new-link-dy" > 
                    <span class="click-hide" id="togglegraph">
                            <svg class="arrow-icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.33468 3.33333C9.33468 2.96617 9.6326 2.66847 9.99972 2.66829C10.367 2.66829 10.6648 2.96606 10.6648 3.33333V15.0609L15.363 10.3626L15.4675 10.2777C15.7255 10.1074 16.0762 10.1357 16.3034 10.3626C16.5631 10.6223 16.5631 11.0443 16.3034 11.304L10.4704 17.137C10.2108 17.3967 9.7897 17.3966 9.52999 17.137L3.69601 11.304L3.61105 11.1995C3.44054 10.9414 3.46874 10.5899 3.69601 10.3626C3.92328 10.1354 4.27479 10.1072 4.53292 10.2777L4.63741 10.3626L9.33468 15.0599V3.33333Z"></path>
                            </svg>
                        <span class="toggle-text">Hide</span>
                    </span>
                </div> -->

                <!-- ===== Original View ===== -->
				<div class="container original_view" id="section1" style="display: none;">
                    <div class="row align-items-end">
                        <div class="col-md-5">
                            <div class="kandor-banner-left_flex">
                                <div class="kandor-banner-left">
                                    <div class="kandor-banner-heading-search">
                                        <h1 class="new-he-kan">Welcome back, <br><em class="new-emts">{{$user_name_home->firstname}}</em></h1>
                                    </div>
                                    <?php if($get_final_point && $get_final_point > 0) : ?>
                                        <?php
                                            $next_assessment_date = date('Y-m-01', strtotime('first day of next month'));
                                            $days_until_next_assessment = (strtotime($next_assessment_date) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);
                                            $current_month = date('F');
                                            $current_year = date('Y');
                                        ?>
                                        <div class="banner-result-chart">
                                            <div class="result_chart_kandor" id="chart-container" style="position: relative;">
                                                <canvas id="final_chart" class="final__chart"></canvas>
                                            </div>
                                            <div class="result_score_text_kandor">
                                                <div class="chart_kondor_text-upper new-upper-kantxt" id="final_chart_text">
                                                    <p class="assement-score">Wellbeing Score: {{ $current_month }} {{ $current_year }} </p>
                                                    <div class="chart_kondor_text">
                                                        <h3 class="initial-score">{{ $get_final_point }}</h3>
                                                        <span>/</span>
                                                        <h3 class="out_of_point_final">{{ $out_of_score__final }}</h3>
                                                    </div>
                                                </div>
                                                <div class="chart_kondor_text-upper new-upper-kantxt">
                                                    <p class="assement-score">Your next assessment is in </p>
                                                    <div class="chart_kondor_text">
                                                        <h3 class="initial-score"><?php echo $days_until_next_assessment; ?> <?php echo $days_until_next_assessment == 1 ? "Day" : "Days"; ?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php else : ?>
                                        <div class="banner_result_chart_static">
                                            <div class="result_chart_kandor_static">
                                                <div class="kandor_header_cstm1">
                                                    <h2 class="find-kandorh">Find out your <br> <span class="wellness-sc">wellbeing score</span></h2>
                                                    <a href="{{url('assessment')}}" class="start_assessment_btn">Start Assessments</a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="new-lvl-sl level-slider1 row">
                                @php $stage2DivAdded = false; @endphp
                                @foreach($pillar_data as $item)
                                    <?php
                                        $flow_result = '';
                                        $current_month =  date("m-Y");
                                        $check_data_in_point_submission = \App\Models\Point_submission::where('month', $current_month)
                                        ->where('user_id', $current_user_id)
                                        ->where('pillar_id', $item->id)
                                        ->pluck('flow_name')
                                        ->toArray();
                                        
                                        $stage_one_assessment_opened = in_array('stage_one_assessment_opened', $check_data_in_point_submission);
                                        $stage_one_assessment_done = in_array('stage_one_assessment_done', $check_data_in_point_submission); 
                                        $stage_two_assessment_done = in_array('stage_two_assessment_done', $check_data_in_point_submission); 
                                        
                                        $get_assessment_done_result_data = \App\Models\Point_submission::where('month', $current_month)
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
                                    ?>

                                    @if($item->have_stage_2_assessment == 1 && !$stage2DivAdded)
                                        <div class="col-md-12 mobile-res d-none d-md-block"></div>
                                        @php $stage2DivAdded = true; @endphp
                                    @endif

                                    <div class="col-md-4 new-col mobile-res">
                                        <div class="pillar_box_kandor pillar_tab new-piler-col" id="<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_section_pillar_tab">
                                        
                                            <div class="pillar_box">
                                                <div class="pillar_name_button">
                                                    <?php
                                                        static $connect_flow_result, $connect_stage_one_opened, $connect_stage_one_done;
                                                        if ($item->name == 'Connect') {
                                                            $connect_flow_result = $flow_result;
                                                            $connect_stage_one_opened = $stage_one_assessment_opened;
                                                            $connect_stage_one_done = $stage_one_assessment_done;
                                                        }
                                                        if ($item->name == 'Social' && isset($connect_flow_result)) {
                                                            $flow_result = $connect_flow_result;
                                                            $stage_one_assessment_opened = $connect_stage_one_opened;
                                                            $stage_one_assessment_done = $connect_stage_one_done;
                                                        }
                                                    ?>
                                                    <div class="logo-with-chart">
                                                        @if($item->image != '')
                                                            <img src="{{ Storage::disk('s3')->url('image/health_pillar_image/'.$item->image) }}">
                                                        @endif
                                                        <?php if(!$stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                            <p class="pillar_stage_result">--</p>
                                                        <?php elseif($stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                            <p class="pillar_stage_result">--</p>
                                                        <?php elseif($stage_one_assessment_opened && $stage_one_assessment_done): ?>
                                                            <?php if($stage_two_assessment_done) : ?>
                                                                @if($item->show_stage_1_result_in_front == 1)
                                                                    <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                                                @endif
                                                            <?php else: ?>
                                                                <?php if(!in_array($item->name, $pillar_name_where_stage_2_not_applicable)) : ?> 
                                                                    @if($item->show_stage_1_result_in_front == 1)
                                                                        <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                                                    @endif
                                                                <?php else : ?>
                                                                    @if($item->show_stage_1_result_in_front == 1)
                                                                        <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                                                    @endif
                                                                <?php endif; ?>    
                                                            <?php endif; ?>     
                                                        <?php else: ?>
                                                            <p class="pillar_stage_result">--</p>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="bootom-chart-cont new-bt-ch-kan">
                                                        <h3><?php echo str_replace('and', '&', $item->name); ?></h3>
                                                        <div class="pillar_chart newpiller-ch-kan pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>" id="pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>" style="display: none;">
                                                            <div class="chart-1">
                                                                <canvas id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_top_canvas" class=""></canvas>
                                                            </div>
                                                            <div class="chart_1_text">LEVEL</br>
                                                                <span class="count-ment" id="pillar_chart_top_level_id_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>"></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="newsection-of-bttn">
                                                        <?php if(!$stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                            <button class="seeMoreBtns new-see-more" type="button" onclick="redirect_to_page(`{{url('assessment')}}`)">Start Assessment
                                                            </button> 
                                                        <?php elseif($stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                            <button class="seeMoreBtns new-see-more" type="button" onclick="redirect_to_page(`{{url('assessment')}}`)">Start Assessment
                                                            </button> 
                                                        <?php elseif($stage_one_assessment_opened && $stage_one_assessment_done): ?>
                                                            <?php if($stage_two_assessment_done) : ?>
                                                                <button class="seeMoreBtns new-see-more" type="button" onclick="show_pillar_section('<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_dynamic_off_canvas', '<?php echo $flow_result ?>')">See More</button>
                                                            <?php else: ?>
                                                                <?php if(!in_array($item->name, $pillar_name_where_stage_2_not_applicable)) : ?> 
                                                                    <button class="seeMoreBtns new-see-more" type="button" onclick="redirect_to_page(`{{url('customer-questionnaire')}}/{{$item->id}}?fr={{$flow_result}}`)">Boost Your Score</button>    
                                                                <?php else : ?>
                                                                    <button class="seeMoreBtns new-see-more" type="button" onclick="show_pillar_section('<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_dynamic_off_canvas', '<?php echo $flow_result ?>')">See More</button>
                                                                <?php endif; ?>    
                                                            <?php endif; ?>     
                                                        <?php else: ?>
                                                            <button class="seeMoreBtns new-see-more" type="button" onclick="redirect_to_page(`{{url('assessment')}}`)">Start Assessment</button> 
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== Compact View ===== -->                                            
                <div class="container compact_view new_compact_view" id="section2">				
                    <div class="row align-items-end">
                        <div class="col-lg-12">
                            <div class="kandor-banner-heading-search">
                                <h1 class="new-he-kan">Welcome back, <em class="new-emts">{{$user_name_home->firstname}}</em></h1>
                            </div>
                        </div>
                        <div class="col-lg-4 new-compact-ch">
                            <div class="kandor-banner-left_flex">
                                <div class="kandor-banner-left">
                                    <?php if($get_final_point && $get_final_point > 0) : ?>
                                        <?php
                                            $next_assessment_date = date('Y-m-01', strtotime('first day of next month'));
                                            $days_until_next_assessment = (strtotime($next_assessment_date) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);
                                            $current_month = date('F');
                                            $current_year = date('Y');
                                        ?>
                                        <div class="banner-result-chart">
                                            <div class="result_chart_kandor" id="chart-container" style="position: relative; height: 210px;">
                                                <canvas id="final_chart_compact" class="final__chart__compact"></canvas>
                                            </div>
                                            <div class="result_score_text_kandor pt-1">
                                                <div class="chart_kondor_text-upper new-upper-kantxt" id="final_chart_text">
                                                    <p class="assement-score">Wellbeing Score: {{ $current_month }} {{ $current_year }} </p>
                                                    <div class="chart_kondor_text">
                                                        <h3 class="initial-score">{{ $get_final_point }}</h3>
                                                        <span>/</span>
                                                        <h3 class="out_of_point_final">{{ $out_of_score__final }}</h3>
                                                    </div>
                                                </div>
                                                <div class="chart_kondor_text-upper new-upper-kantxt">
                                                    <p class="assement-score">Your next assessment is in </p>
                                                    <div class="chart_kondor_text">
                                                        <h3 class="initial-score"><?php echo $days_until_next_assessment; ?> <?php echo $days_until_next_assessment == 1 ? "Day" : "Days"; ?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php else : ?>
                                        <div class="banner_result_chart_static">
                                            <div class="result_chart_kandor_static">
                                                <div class="kandor_header_cstm1">
                                                    <h2 class="find-kandorh">Find out your <br> <span class="wellness-sc">wellbeing score</span></h2>
                                                    <a href="{{url('assessment')}}" class="start_assessment_btn">Start Assessments</a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <span class="how-woks d-none">
                                <svg width="20" height="20" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-top:-3px;">
                                    <path d="M17.5833 32.1667C19.4988 32.169 21.3958 31.7929 23.1655 31.0599C24.9351 30.3268 26.5425 29.2514 27.8952 27.8952C29.2514 26.5425 30.3268 24.9351 31.0599 23.1655C31.7929 21.3958 32.169 19.4988 32.1667 17.5833C32.169 15.6679 31.7929 13.7708 31.0599 12.0012C30.3268 10.2316 29.2514 8.6242 27.8952 7.27147C26.5425 5.91534 24.9351 4.83986 23.1655 4.10682C21.3958 3.37379 19.4988 2.99765 17.5833 3.00001C15.6679 2.99765 13.7708 3.37379 12.0012 4.10682C10.2316 4.83986 8.6242 5.91534 7.27147 7.27147C5.91534 8.6242 4.83986 10.2316 4.10682 12.0012C3.37379 13.7708 2.99765 15.6679 3.00001 17.5833C2.99765 19.4988 3.37379 21.3958 4.10682 23.1655C4.83986 24.9351 5.91534 26.5425 7.27147 27.8952C8.6242 29.2514 10.2316 30.3268 12.0012 31.0599C13.7708 31.7929 15.6679 32.169 17.5833 32.1667Z" stroke="white" stroke-width="5" stroke-linejoin="round"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M17.5832 27.0625C18.0666 27.0625 18.5303 26.8704 18.8722 26.5285C19.214 26.1867 19.4061 25.723 19.4061 25.2395C19.4061 24.7561 19.214 24.2924 18.8722 23.9505C18.5303 23.6087 18.0666 23.4166 17.5832 23.4166C17.0997 23.4166 16.636 23.6087 16.2942 23.9505C15.9523 24.2924 15.7603 24.7561 15.7603 25.2395C15.7603 25.723 15.9523 26.1867 16.2942 26.5285C16.636 26.8704 17.0997 27.0625 17.5832 27.0625Z" fill="white"/>
                                    <path d="M17.5835 8.83337V20.5" stroke="white" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span class="toggle-text" role="button" data-bs-toggle="modal" data-bs-target="#videoModalclick"> How the Dashboard Works </span>
                            </span>
                        </div>
                        <div class="col-lg-8">
                            
                            <div class="new-lvl-sl level-slider1 row lvl-nvy">
                                @php $stage2DivAdded = false; @endphp
                                @foreach($pillar_data as $item)
                                    <?php
                                        $flow_result = '';
                                        $main_level = '';
                                        $current_month =  date("m-Y");
                                        $check_data_in_point_submission = \App\Models\Point_submission::where('month', $current_month)
                                        ->where('user_id', $current_user_id)
                                        ->where('pillar_id', $item->id)
                                        ->pluck('flow_name')
                                        ->toArray();
                                        
                                        $stage_one_assessment_opened = in_array('stage_one_assessment_opened', $check_data_in_point_submission);
                                        $stage_one_assessment_done = in_array('stage_one_assessment_done', $check_data_in_point_submission); 
                                        $stage_two_assessment_done = in_array('stage_two_assessment_done', $check_data_in_point_submission); 
                                        
                                        $get_assessment_done_result_data = \App\Models\Point_submission::where('month', $current_month)
                                        ->where('user_id', $current_user_id)
                                        ->where('pillar_id', $item->id)
                                        ->where('flow_name', 'stage_one_assessment_done')
                                        ->first();

                                        $get_assessment_2_done_result_data = \App\Models\Point_submission::where('month', $current_month)
                                        ->where('user_id', $current_user_id)
                                        ->where('pillar_id', $item->id)
                                        ->where('flow_name', 'stage_two_assessment_done')
                                        ->first();
                                        
                                        if($get_assessment_done_result_data){
                                            if($get_assessment_done_result_data->flow_submitted != ''){
                                                $get_assessment_done_result_uns = unserialize($get_assessment_done_result_data->flow_submitted);
                                                if(isset($get_assessment_done_result_uns['flow_result']) && $get_assessment_done_result_uns['flow_result'] != ''){
                                                    $flow_result = $get_assessment_done_result_uns['flow_result'];
                                                }    
                                            }
                                        } 
                                        
                                        if($get_assessment_2_done_result_data){
                                            if($get_assessment_2_done_result_data->flow_submitted != ''){
                                                $get_assessment_2_done_result_uns = unserialize($get_assessment_2_done_result_data->flow_submitted);
                                                if(isset($get_assessment_2_done_result_uns['level']) && $get_assessment_2_done_result_uns['level'] != ''){
                                                    $main_level = $get_assessment_2_done_result_uns['level'];
                                                }    
                                            }
                                        } 
                                    ?>
                                    @if($item->have_stage_2_assessment == 1 && !$stage2DivAdded)
                                        <div class="col-md-12 d-none d-md-block"></div>
                                        @php $stage2DivAdded = true; @endphp
                                    @endif
                                    <div class="col-6 col-lg-5th new-col">
                                        <div class="pillar_box_kandor pillar_tab new-piler-col" id="<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_section_pillar_tab">
                                            <div class="pillar_box">
                                                <div class="pillar_name_button">
                                                    <?php
                                                        static $connect_flow_result, $connect_stage_one_opened, $connect_stage_one_done;
                                                        if ($item->name == 'Connect') {
                                                            $connect_flow_result = $flow_result;
                                                            $connect_stage_one_opened = $stage_one_assessment_opened;
                                                            $connect_stage_one_done = $stage_one_assessment_done;
                                                        }
                                                        if ($item->name == 'Social' && isset($connect_flow_result)) {
                                                            $flow_result = $connect_flow_result;
                                                            $stage_one_assessment_opened = $connect_stage_one_opened;
                                                            $stage_one_assessment_done = $connect_stage_one_done;
                                                        }
                                                    ?>
                                                    <div class="logo-with-chart">
                                                        @if($item->image != '')
                                                            <img src="{{ Storage::disk('s3')->url('image/health_pillar_image/'.$item->image) }}">
                                                        @endif
                                                        <?php if(!$stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                            <p class="pillar_stage_result">--</p>
                                                        <?php elseif($stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                            <p class="pillar_stage_result">--</p>
                                                        <?php elseif($stage_one_assessment_opened && $stage_one_assessment_done): ?>
                                                            <?php if($stage_two_assessment_done) : ?>
                                                                @if($item->show_stage_1_result_in_front == 1)
                                                                    <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                                                @endif
                                                            <?php else: ?>
                                                                <?php if(!in_array($item->name, $pillar_name_where_stage_2_not_applicable)) : ?> 
                                                                    @if($item->show_stage_1_result_in_front == 1)
                                                                        <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                                                    @endif
                                                                <?php else : ?>
                                                                    @if($item->show_stage_1_result_in_front == 1)
                                                                        <p class="pillar_stage_result text-capitalize {{$flow_result}}">{{ str_replace('need attention', 'needs attention', str_replace('_', ' ', $flow_result)) }}</p>
                                                                    @endif  
                                                                <?php endif; ?>    
                                                            <?php endif; ?>     
                                                        <?php else: ?>
                                                            <p class="pillar_stage_result">--</p>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="bootom-chart-cont new-bt-ch-kan">
                                                        <h3><?php echo str_replace('and', '&', $item->name); ?></h3>
                                                        <div class="pillar_chart newpiller-ch-kan pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>" id="pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>" style="display: none;">
                                                            <div class="chart-1">
                                                                <canvas id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_top_canvas_compact" class=""></canvas>
                                                            </div>
                                                            <div class="chart_1_text">LEVEL</br>
                                                                <span class="count-ment" id="pillar_chart_top_level_id_<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_compact"></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="newsection-of-bttn">
                                                        <?php if(!$stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                            <button class="seeMoreBtns new-see-more" type="button" onclick="redirect_to_page(`{{url('assessment')}}`)">Start Assessment</button> 
                                                        <?php elseif($stage_one_assessment_opened && !$stage_one_assessment_done): ?>
                                                            <button class="seeMoreBtns new-see-more" type="button" onclick="redirect_to_page(`{{url('assessment')}}`)">Start Assessment</button> 
                                                        <?php elseif($stage_one_assessment_opened && $stage_one_assessment_done): ?>
                                                            <?php if($stage_two_assessment_done) : ?>
                                                                <button class="seeMoreBtns new-see-more" type="button" onclick="show_pillar_section('<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_dynamic_off_canvas', '<?php echo $flow_result ?>', '<?php echo $main_level ?>')">See More</button>
                                                            <?php else: ?>
                                                                <?php if(!in_array($item->name, $pillar_name_where_stage_2_not_applicable)) : ?> 
                                                                    <button class="seeMoreBtns new-see-more" type="button" onclick="redirect_to_page(`{{url('customer-questionnaire')}}/{{$item->id}}?fr={{$flow_result}}`)">Boost Your Score</button>    
                                                                <?php else : ?>
                                                                    <button class="seeMoreBtns new-see-more" type="button" onclick="show_pillar_section('<?php echo strtolower(str_replace(' ', '_', $item->name)); ?>_dynamic_off_canvas', '<?php echo $flow_result ?>')">See More</button>
                                                                <?php endif; ?>    
                                                            <?php endif; ?>     
                                                        <?php else: ?>
                                                            <button class="seeMoreBtns new-see-more" type="button" onclick="redirect_to_page(`{{url('assessment')}}`)">Start Assessment</button> 
                                                        <?php endif; ?>
                                                    </div>

                                                </div>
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
        <!-- ================ top hero Section end ================ -->
		
		
        <!-- ========== Search section ============== ---->
        <section class="kandor-search-chart-section new-section-kan">
            <div class="new-hm-sech-background-top">
                <div class="container">
                    <div class="kandor-ai-search new-fls-kan compect-with">
                        <div class="row new-kan-sr align-items-center">
                            <div class="col-md-12">
                                <p class="kandor_text_desc new-sech-test">How are you feeling?</p>
                                <span class="kan-ne-s-t ntc-s">Let us know, and we'll search for queries that help you to keep building your well being soon </span>
                            </div>
                            <div class="col-md-12">

                                <div class="use-search d-none">  
                                    <svg width="20" height="20" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17.5833 32.1667C19.4988 32.169 21.3958 31.7929 23.1655 31.0599C24.9351 30.3268 26.5425 29.2514 27.8952 27.8952C29.2514 26.5425 30.3268 24.9351 31.0599 23.1655C31.7929 21.3958 32.169 19.4988 32.1667 17.5833C32.169 15.6679 31.7929 13.7708 31.0599 12.0012C30.3268 10.2316 29.2514 8.6242 27.8952 7.27147C26.5425 5.91534 24.9351 4.83986 23.1655 4.10682C21.3958 3.37379 19.4988 2.99765 17.5833 3.00001C15.6679 2.99765 13.7708 3.37379 12.0012 4.10682C10.2316 4.83986 8.6242 5.91534 7.27147 7.27147C5.91534 8.6242 4.83986 10.2316 4.10682 12.0012C3.37379 13.7708 2.99765 15.6679 3.00001 17.5833C2.99765 19.4988 3.37379 21.3958 4.10682 23.1655C4.83986 24.9351 5.91534 26.5425 7.27147 27.8952C8.6242 29.2514 10.2316 30.3268 12.0012 31.0599C13.7708 31.7929 15.6679 32.169 17.5833 32.1667Z" stroke="white" stroke-width="5" stroke-linejoin="round"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M17.5832 27.0625C18.0666 27.0625 18.5303 26.8704 18.8722 26.5285C19.214 26.1867 19.4061 25.723 19.4061 25.2395C19.4061 24.7561 19.214 24.2924 18.8722 23.9505C18.5303 23.6087 18.0666 23.4166 17.5832 23.4166C17.0997 23.4166 16.636 23.6087 16.2942 23.9505C15.9523 24.2924 15.7603 24.7561 15.7603 25.2395C15.7603 25.723 15.9523 26.1867 16.2942 26.5285C16.636 26.8704 17.0997 27.0625 17.5832 27.0625Z" fill="#ffffff"/>
                                        <path d="M17.5835 8.83337V20.5" stroke="#ffffff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span class="usetext" role="button" data-bs-toggle="modal" data-bs-target="#videoModaluse"> How to Use the Search </span>
                                </div>

								<form class="new_main_form_custom" action="#" method="GET">
									<div class="new_form_custom_group new_form_list_group" >
										<label>Search Anything</label>
										<input class="new_form_list_control search_text search_text text_search_main" id="pervent-enter" type="text" onkeyup="getPData()" name="search_text" required="" placeholder="Tell us what's challenging you right now, no judgements here: 'I'm a little overwhelmed / my energy is super low / I need a break / I'm having money problems / I slept badly last night" value="" />
										<div id="suggestion-box" class="suggestion-box new_suggestion_box_listing" ></div>
										
									</div>
									<div class="new_form_cstm_filed" >
										<div class="new_cstm_btnlist_stc" >
											<div class="new_categoryn_serch_stc" onclick="nlp_search()" name="submit" value="Search">
												<svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M16.16 30.3C24.0964 30.3 30.53 23.8664 30.53 15.9301C30.53 7.99372 24.0964 1.56006 16.16 1.56006C8.2237 1.56006 1.79004 7.99372 1.79004 15.9301C1.79004 23.8664 8.2237 30.3 16.16 30.3Z" stroke="white" stroke-width="3" stroke-miterlimit="10"></path>
													<path d="M26.0898 26.3201L37.6898 37.92" stroke="white" stroke-width="3" stroke-miterlimit="10"></path>
												</svg>
											</div>
										</div>
									</div>
								</form>
                            </div>
                        </div>
                    </div>
                </div>                          

            </div>
        </section>

                <!-- ========== Search section ============== ---->
        <section class="kandor-search-chart-section new-section-kan">
            <div class="new-hm-sech-background-ch">
                <!-- ================ After 90 days Section Start ================ -->
                @if(count($newusers) > 0)
                    <div class="slider_wrapper new_user-90">
                        <div class="container px-md-0">
                            <div class="heading_area">
                                <p class="kandor_text_desc new-sech-test">New on Kandor</p>
                                <h2></h2>
                            </div>
                            <div id="slider_category-90" class="slider_box">
                                @foreach($newusers as $newuser)
                                    <?php
                                        $usercategory = \App\Models\User_categories::where('user_id',$newuser->user_id)->first();
                                        $listcategory = array(); 
                                        if(!empty($usercategory)){
                                            $listcategory = \App\Models\Ad_category::where('id',$usercategory->category_id)->first();
                                        }
                                    ?>
                                    <a href="<?php echo url("/listing_detail/{$newuser->id}"); ?>">
                                        <div class="item">
                                            <div class="product-item-category-90" style="background: #ff93a5 " >
                                                <div class="product-category-image-90" style="background: #fff;" >
                                                    @if ($newuser->profile_logo!='')<img class="product-category-inner-image-90" src="{{ url('/') }}/image/user_profile/{{ $newuser->profile_logo}}">@endif
                                                </div>
                                                <div class="product-category-content-90" style="background-color: @if(isset($listcategory->cat_color)) {{ $listcategory->cat_color}};  @endif" >
                                                    <p class="business_category-90">{{$newuser->business_name}}</p>
                                                    <h3 class="product-category-heading-90"> @if($listcategory){{$listcategory->category_name}}@endif</h3>
                                                    <span class="product-category-link-90" href="<?php echo url("/listing_detail/{$newuser->id}"); ?>">More Information &gt;</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif                                        

            </div>
        </section>

        <?php 
            $current_month =  date("m-Y");
            $current_year =  date("Y");
        ?>
        @foreach($pillar_data as $item)
            <?php
                $check_user_questionnaire_submission = \App\Models\Questionnaire_submission::where('user_id', $current_user_id)->where('month', $current_month)->where('is_submitted', 1)->where('pillar_id', $item->id)->orderBy('id', 'desc')->first();
            ?>
            <style>.offcanvas{width:650px !important}</style>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_dynamic_off_canvas" aria-labelledby="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_dynamic_off_canvas_label">
                <div class="offcanvas-header justify-content-end">
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body" id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_dynamic_off_canvas_content">
                
                    <div class="pillar_result <?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar mt-0 pillar_result_common_cls" id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar">

                        <?php if($check_user_questionnaire_submission):?>
                            <div class="container">
                                <div class="row">
                                
                                    <div class="col-lg-12 col-md-12 mob-grp-sec">
                                        <div class="left-side-result">
                                            @if($item->image != '')
                                                <img class="circle-img" src="{{ Storage::disk('s3')->url('image/health_pillar_image/'.$item->image) }}">
                                            @endif
                                            <h2><?php echo $item->name ?></h2>
                                            <div class="leve-result-new">
                                                <div class="offcanvas-slid-map">
                                                    <canvas id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_canvas" class=""></canvas>
                                                </div>
                                                <div class="line-lvl">
                                                    <p class="level-start-new">LEVEL 1</p>
                                                    <p class="lavel-end-new">LEVEL 5</p>
                                                </div>
                                            </div>
                                            <div class="bottom-level-resut new-btm">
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
                                        <div class="inner-vids">
                                            <div class="video-wrapper-assement d-none"> 
                                                <div class="ratio ratio-16x9">
                                                    <video class="w-100 h-100" controls playsinline preload="metadata">
                                                        <source src="/assets/videos/SampleVideo.mp4" type="video/mp4" />
                                                        Your browser does not support the video tag.
                                                    </video>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 right-pillar new-r-pl">
                                            <div class="pillar_result_text">
                                                @if(($check_user_questionnaire_submission->final_score / 5) >= 6 && ($check_user_questionnaire_submission->final_score / 5) <= 10)
                                                    <?php echo show_level_text('level_1') ?>
                                                @elseif(($check_user_questionnaire_submission->final_score / 5) >= 11 && ($check_user_questionnaire_submission->final_score / 5) <= 15)
                                                    <?php echo show_level_text('level_2') ?>
                                                @elseif(($check_user_questionnaire_submission->final_score / 5) >= 16 && ($check_user_questionnaire_submission->final_score / 5) <= 20)
                                                    <?php echo show_level_text('level_3') ?>
                                                @elseif(($check_user_questionnaire_submission->final_score / 5) >= 21 && ($check_user_questionnaire_submission->final_score / 5) <= 25)
                                                    <?php echo show_level_text('level_4') ?>
                                                @elseif(($check_user_questionnaire_submission->final_score / 5) >= 26 && ($check_user_questionnaire_submission->final_score / 5) <= 30)
                                                    <?php echo show_level_text('level_5') ?>
                                                @endif
                                            </div>
                                            <div class="request-suppot">
                                                <a href="javascript:void(0)" class="request_btnlist" onclick="submit_wellbeing_enquiry('<?= $current_user_id ?>','<?= date('F Y') ?>','<?= $item->name ?>')">Request Support </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>     
                </div>
            </div>		
        @endforeach     
					 
		
		
        <!-- ================ Defaults Recommenedation: Start ================ -->
        @if($default_recommendation > 0)                       
            <section class="padd-80 product-slider-setion prod_recom product_default_recom">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-md-12">
                            <div class="recommened_heading_area">
                                <p class="recommened-subheading">Recommended Services</p>
                                <h2>Recommended for you from your score</h2>
                                <!-- <p class="expertw">Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit</p> -->
                                <div class="seemore_btnlist">
                                    <a href="{{ url('default-recommendation') }}" class="update_btnlist">
                                        See More
                                        <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-12" style="padding:0px">
                            <div class="product-carosule">
                                <div class="owl-carousel owl-theme product-slider">
                                    @foreach($default_recommendation as $recommendation)
                                    <?php
                                        $service_product_gender_type = '';
                                        if(isset($recommendation['gender_type']) && $recommendation['gender_type'] != 'no-preference' && $recommendation['gender_type'] != ''){
                                            $service_product_gender_type = $recommendation['gender_type'];
                                        }
                                    ?>
                                    <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>

                                        <?php
                                            $current_month =  date("m-Y");
                                            $get_month_no = date("m");
                                            $redirect_url = '';
                                            if($recommendation['multiple_location'] == 1){
                                                $redirect_url = url('details/'.$recommendation['business_profile_id'].'/'.$recommendation['service_product_key'].'?loc_key=0&def_rec=1&mo='.$get_month_no);
                                            }else{
                                                $redirect_url = url('details/'.$recommendation['business_profile_id'].'/'.$recommendation['service_product_key'].'?def_rec=1&mo='.$get_month_no);
                                            }
                                        ?>
                                        <div class="product-item" style="background: {{ $recommendation['card_color'] }} " onclick="redirect_to_detail('<?php echo $redirect_url ?>');">
                                            <div class="product-image" style="background: #fff;">
                                                <img class="product-inner-image" src="{{ $recommendation['product_image'] }}">
                                            </div>
                                            <div class="product-content">
                                                <div class="points-display" style="background: #FF284B;">
                                                    <p class="point-plus">+10 Points</p>
                                                    <span class="boost-score">Boost Your Well-Being score</span>
                                                </div>
                                                <div class="inner-product-contain">
                                                    <p class="category-list-info text-capitalize">{{ $recommendation['service_product_business_company_category'] !='' ? $recommendation['service_product_business_company_category'] : 'Kandor' }}</p>
                                                    <h3 class="product-heading" title="{{ $recommendation['service_product_name'] }}">{{ $recommendation['service_product_name'] }}</h3>
                                                    <p class="product-link-para">{{ $recommendation['service_product_description'] }}</p>
                                                    <span class="product-link" style="color: #9146FA;">More Information ></span>
                                                    <div class="affordable" style="display: none;">
                                                        <img class="aff-img" src="{{ url('assets/Kandor_images/affordable.svg') }}">
                                                        <p class="aff-para">Affordable Option</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php endif; ?>  
                                    @endforeach  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif     
        <!-- ================ Defaults Recommenedation: End ================ -->  
		
		
        <!-- ================ Pillar Recommenedatio: Start ================ -->
        <?php 
            $current_month =  date("m-Y"); 
            $level_arr = ['level_1', 'level_2', 'level_3', 'level_4', 'level_5'];                                
        ?>

        @foreach($pillar_data as $item)

            @if(isset($item->have_stage_2_assessment) && $item->have_stage_2_assessment == 1)
            
                <!-- ========== need_attention recommendations with levels: start ========== -->
                @foreach($level_arr as $l_key=>$l_value) 
                    <?php
                        $current_month =  date("m-Y");
                        $get_month_no = date("m");
                        $pillar_id = $item->id;
                        $question_result = 'need_attention';
                        $main_level_name = $l_value;
                        $recommendations = show_recommended_service_product($pillar_id, $question_result, $main_level_name);
                        $question_result_data_for_need_attention = $recommendations[$pillar_id]['question_results'][$question_result] ?? [];
                    ?>
                    <section class="padd-80 product-slider-setion prod_recom pillar_recom_common" id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_dynamic_off_canvas_recom__need_attention_<?php echo $l_value; ?>" style="display: none;">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-4 col-md-12">
                                    <div class="recommened_heading_area">
                                        <p class="recommened-subheading">Recommended Services</p>
                                        <h2>Recommended for you from your score</h2>
                                        @if(count($question_result_data_for_need_attention) > 0)
                                        <div class="seemore_btnlist">
                                            <a href="{{ url('health-pillar-recommendation?pi=').$pillar_id.'&res='.$question_result.'&level='.$l_value }}" class="update_btnlist">
                                                See More
                                                <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
                                                </svg>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-12" style="padding:0px">
                                    @if(count($question_result_data_for_need_attention) > 0)
                                        <div class="product-carosule">
                                            <div class="owl-carousel owl-theme product-slider">
                                                @foreach($question_result_data_for_need_attention as $key => $value)

                                                    <?php
                                                        $service_product_gender_type = '';
                                                        if(isset($value['gender_type']) && $value['gender_type'] != 'no-preference' && $value['gender_type'] != ''){
                                                            $service_product_gender_type = $value['gender_type'];
                                                        }
                                                    ?>

                                                    <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>  

                                                        <?php
                                                            $redirect_url = '';
                                                            if($value['multiple_location'] == 1){
                                                                $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?loc_key=0&rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                                            }else{
                                                                $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                                            }
                                                            ?>
                                                        <div class="product-item" style="background: {{ $value['card_color'] }}" onclick="redirect_to_detail('<?php echo $redirect_url ?>')">
                                                            <div class="product-image" style="background: #fff;">
                                                                <img class="product-inner-image" src="{{ $value['service_product_image'] }}">
                                                            </div>
                                                            <div class="product-content">
                                                                <div class="inner-product-contain">
                                                                    <p class="category-list-info text-capitalize">{{ $value['service_product_business_company_category'] != '' ? $value['service_product_business_company_category'] : 'Kandor' }}</p>
                                                                    <h3 class="product-heading" title="Plant based Omega 3 DHA">{{ $value['service_product_name'] }}</h3>
                                                                    <p class="product-link-para">{{ $value['service_product_description'] }}</p>
                                                                    <span class="product-link" style="color: #9146FA;">More Information &gt;</span>
                                                                    <div class="affordable" style="display: none;">
                                                                        <img class="aff-img" src="{{url('/')}}/assets/Kandor_images/affordable.svg">
                                                                        <p class="aff-para">Affordable Option</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    <?php endif; ?> 

                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <h5 class="text-center text-danger">No recommendations found for {{$item->name}} (Needs Attention) - {{strtoupper(str_replace('_', ' ', $l_value))}}</h5>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>
                @endforeach                            
                <!-- ========== need_attention recommendations with levels: end ============ -->


                <!-- ========== looking_good recommendations with level: start ============= -->
                @foreach($level_arr as $key=>$value)
                    <?php 
                        $current_month =  date("m-Y");
                        $get_month_no = date("m");
                        $pillar_id = $item->id;
                        $question_result = 'looking_good';
                        $main_level_name = $l_value;
                        $recommendations = show_recommended_service_product($pillar_id, $question_result, $main_level_name);
                        $question_result_data_for_looking_good = $recommendations[$pillar_id]['question_results'][$question_result] ?? [];
                    ?>
                    <section class="padd-80 product-slider-setion prod_recom pillar_recom_common" id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_dynamic_off_canvas_recom__looking_good_<?php echo $l_value; ?>" style="display: none;">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-4 col-md-12">
                                    <div class="recommened_heading_area">
                                        <p class="recommened-subheading">Recommened Services</p>
                                        <h2>Recommened for you from your score</h2>
                                        <!-- <p class="expertw">Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit</p> -->
                                        @if(count($question_result_data_for_looking_good) > 0)
                                        <div class="seemore_btnlist">
                                            <a href="{{ url('health-pillar-recommendation?pi=').$pillar_id.'&res='.$question_result.'&level='.$l_value }}" class="update_btnlist">
                                                See More
                                                <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
                                                </svg>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-12" style="padding:0px">
                                    @if(count($question_result_data_for_looking_good) > 0)
                                        <div class="product-carosule">
                                            <div class="owl-carousel owl-theme product-slider">
                                                @foreach($question_result_data_for_looking_good as $key => $value)

                                                    <?php
                                                        $service_product_gender_type = '';
                                                        if(isset($value['gender_type']) && $value['gender_type'] != 'no-preference' && $value['gender_type'] != ''){
                                                            $service_product_gender_type = $value['gender_type'];
                                                        }
                                                    ?>

                                                    <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>  

                                                        <?php
                                                            $redirect_url = '';
                                                            if($value['multiple_location'] == 1){
                                                                $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?loc_key=0&rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                                            }else{
                                                                $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                                            }
                                                            ?>
                                                        <div class="product-item" style="background: {{ $value['card_color'] }} " onclick="redirect_to_detail('<?php echo $redirect_url ?>')">
                                                            <div class="product-image" style="background: #fff;">
                                                                <img class="product-inner-image" src="{{ $value['service_product_image'] }}">
                                                            </div>
                                                            <div class="product-content">
                                                                <div class="inner-product-contain">
                                                                    <p class="category-list-info text-capitalize">{{ $value['service_product_business_company_category'] != '' ? $value['service_product_business_company_category'] : 'Kandor' }}</p>
                                                                    <h3 class="product-heading" title="Plant based Omega 3 DHA">{{ $value['service_product_name'] }}</h3>
                                                                    <p class="product-link-para">{{ $value['service_product_description'] }}</p>
                                                                    <span class="product-link" style="color: #9146FA;">More Information &gt;</span>
                                                                    <div class="affordable" style="display: none;">
                                                                        <img class="aff-img" src="{{url('/')}}/assets/Kandor_images/affordable.svg">
                                                                        <p class="aff-para">Affordable Option</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    <?php endif; ?> 

                                                @endforeach
                                            </div>
                                        </div>
                                    @else      
                                        <h5 class="text-center text-danger">No recommendations found for {{$item->name}} (Looking Good) - {{strtoupper(str_replace('_', ' ', $l_value))}}</h5>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>
                @endforeach 
                <!-- ============= looking_good recommendations with level: end ============ -->

            @else

                <!-- ========== need_attention recommendations: start ========== -->
                <?php
                    $current_month =  date("m-Y");
                    $get_month_no = date("m");
                    $pillar_id = $item->id;
                    $question_result = 'need_attention';
                    $recommendations = show_recommended_service_product($pillar_id, $question_result);
                    $question_result_data_for_need_attention = $recommendations[$pillar_id]['question_results'][$question_result] ?? [];
                ?>
                <section class="padd-80 product-slider-setion prod_recom pillar_recom_common" id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_dynamic_off_canvas_recom__need_attention" style="display: none;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-4 col-md-12">
                                <div class="recommened_heading_area">
                                    <p class="recommened-subheading">Recommended Services</p>
                                    <h2>Recommended for you from your score</h2>
                                    @if(count($question_result_data_for_need_attention) > 0)
                                    <div class="seemore_btnlist">
                                        <a href="{{ url('health-pillar-recommendation?pi=').$pillar_id.'&res='.$question_result }}" class="update_btnlist">
                                            See More
                                            <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
                                            </svg>
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-12" style="padding:0px">
                                @if(count($question_result_data_for_need_attention) > 0)
                                    <div class="product-carosule">
                                        <div class="owl-carousel owl-theme product-slider">
                                            @foreach($question_result_data_for_need_attention as $key => $value)

                                                <?php
                                                    $service_product_gender_type = '';
                                                    if(isset($value['gender_type']) && $value['gender_type'] != 'no-preference' && $value['gender_type'] != ''){
                                                        $service_product_gender_type = $value['gender_type'];
                                                    }
                                                ?>

                                                <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>  

                                                    <?php
                                                        $redirect_url = '';
                                                        if($value['multiple_location'] == 1){
                                                            $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?loc_key=0&rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                                        }else{
                                                            $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                                        }
                                                        ?>
                                                    <div class="product-item" style="background: {{ $value['card_color'] }}" onclick="redirect_to_detail('<?php echo $redirect_url ?>')">
                                                        <div class="product-image" style="background: #fff;">
                                                            <img class="product-inner-image" src="{{ $value['service_product_image'] }}">
                                                        </div>
                                                        <div class="product-content">
                                                            <div class="inner-product-contain">
                                                                <p class="category-list-info text-capitalize">{{ $value['service_product_business_company_category'] != '' ? $value['service_product_business_company_category'] : 'Kandor' }}</p>
                                                                <h3 class="product-heading" title="Plant based Omega 3 DHA">{{ $value['service_product_name'] }}</h3>
                                                                <p class="product-link-para">{{ $value['service_product_description'] }}</p>
                                                                <span class="product-link" style="color: #9146FA;">More Information &gt;</span>
                                                                <div class="affordable" style="display: none;">
                                                                    <img class="aff-img" src="{{url('/')}}/assets/Kandor_images/affordable.svg">
                                                                    <p class="aff-para">Affordable Option</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                <?php endif; ?> 

                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <h5 class="text-center text-danger">No recommendations found for {{$item->name}} (Needs Attention)</h5>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
                <!-- ========== need_attention recommendations: end ========== -->


                <!-- ========== looking_good recommendations: start ========== -->
                <?php 
                    $current_month =  date("m-Y");
                    $get_month_no = date("m");
                    $pillar_id = $item->id;
                    $question_result = 'looking_good';
                    $recommendations = show_recommended_service_product($pillar_id, $question_result);
                    $question_result_data_for_looking_good = $recommendations[$pillar_id]['question_results'][$question_result] ?? [];
                ?>
                <section class="padd-80 product-slider-setion prod_recom pillar_recom_common" id="<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_dynamic_off_canvas_recom__looking_good" style="display: none;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-4 col-md-12">
                                <div class="recommened_heading_area">
                                    <p class="recommened-subheading">Recommened Services</p>
                                    <h2>Recommened for you from your score</h2>
                                    <!-- <p class="expertw">Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit</p> -->
                                    @if(count($question_result_data_for_looking_good) > 0)
                                    <div class="seemore_btnlist">
                                        <a href="{{ url('health-pillar-recommendation?pi=').$pillar_id.'&res='.$question_result }}" class="update_btnlist">
                                            See More
                                            <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/>
                                            </svg>
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-12" style="padding:0px">
                                @if(count($question_result_data_for_looking_good) > 0)
                                    <div class="product-carosule">
                                        <div class="owl-carousel owl-theme product-slider">
                                            @foreach($question_result_data_for_looking_good as $key => $value)

                                                <?php
                                                    $service_product_gender_type = '';
                                                    if(isset($value['gender_type']) && $value['gender_type'] != 'no-preference' && $value['gender_type'] != ''){
                                                        $service_product_gender_type = $value['gender_type'];
                                                    }
                                                ?>

                                                <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>  

                                                    <?php
                                                        $redirect_url = '';
                                                        if($value['multiple_location'] == 1){
                                                            $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?loc_key=0&rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                                        }else{
                                                            $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                                        }
                                                        ?>
                                                    <div class="product-item" style="background: {{ $value['card_color'] }} " onclick="redirect_to_detail('<?php echo $redirect_url ?>')">
                                                        <div class="product-image" style="background: #fff;">
                                                            <img class="product-inner-image" src="{{ $value['service_product_image'] }}">
                                                        </div>
                                                        <div class="product-content">
                                                            <div class="inner-product-contain">
                                                                <p class="category-list-info text-capitalize">{{ $value['service_product_business_company_category'] != '' ? $value['service_product_business_company_category'] : 'Kandor' }}</p>
                                                                <h3 class="product-heading" title="Plant based Omega 3 DHA">{{ $value['service_product_name'] }}</h3>
                                                                <p class="product-link-para">{{ $value['service_product_description'] }}</p>
                                                                <span class="product-link" style="color: #9146FA;">More Information &gt;</span>
                                                                <div class="affordable" style="display: none;">
                                                                    <img class="aff-img" src="{{url('/')}}/assets/Kandor_images/affordable.svg">
                                                                    <p class="aff-para">Affordable Option</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                <?php endif; ?> 

                                            @endforeach
                                        </div>
                                    </div>
                                @else      
                                    <h5 class="text-center text-danger">No recommendations found for {{$item->name}} (Looking Good)</h5>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
                <!-- ========== looking_good recommendations: end ========== -->

            @endif

        @endforeach                        
        <!-- ================ Pillar Recommenedatio: End ================== -->


        <!-- ================ Wellness Categories Component start ================ -->  
        <section class="welness_listing">
            <x-kandor-wellness-categories />
            <img class="botm-img" src="/assets/Kandor_images/bat-we.png">
        </section>
        <!-- ================ Wellness Categories Component end ================ -->  
         

        <!--======== toast message ========-->
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
            <div id="toastMessage" class="toast align-items-center text-white bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body"></div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <!--======== toast message ========-->
    </div>

    <!-- Video Modal Start autoload -->
    <div class="modal fade video-modal" id="videoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn closebtns" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                    <div class="ratio ratio-16x9">
                        <video
                            class="custom-video w-100 h-100"
                            playsinline
                            controls
                            preload="metadata"
                        >
                            <source src="/assets/videos/SampleVideo.mp4" type="video/mp4" />
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modal Start onclick dashboard -->
    <div class="modal fade video-modal" id="videoModalclick" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn closebtns" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                    <div class="ratio ratio-16x9">
                        <video
                            class="custom-video w-100 h-100"
                            playsinline
                            controls
                            preload="metadata"
                        >
                            <source src="/assets/videos/SampleVideo.mp4" type="video/mp4" />
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modal Start onclick search -->
    <div class="modal fade video-modal" id="videoModaluse" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn closebtns" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                    <div class="ratio ratio-16x9">
                        <video
                            class="custom-video w-100 h-100"
                            playsinline
                            controls
                            preload="metadata"
                        >
                            <source src="/assets/videos/SampleVideo.mp4" type="video/mp4" />
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-kandoruser-layout>


<script>
    window.addEventListener("load", () => {
        const videoModal = new bootstrap.Modal(document.getElementById("videoModal1"));
        videoModal.show();
        const iframe = document.getElementById("youtubeIframe");
        document.getElementById("videoModal").addEventListener("hidden.bs.modal", function () {
            iframe.src = "";
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modals = document.querySelectorAll(".video-modal");
        modals.forEach((modalEl) => {
            const video = modalEl.querySelector(".custom-video");
            modalEl.addEventListener("hidden.bs.modal", function () {
                video.pause();
                video.currentTime = 0;
            });
        });
    });
</script>


<!-- For slick slider -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js" referrerpolicy="no-referrer"></script>
	

<script> 
    $('.slider_box').slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: false,
        autoplaySpeed: 2000,
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 3, 
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }, 
        ]
    });
    
</script>


<script>
    $(document).ready(function () {
        $('.out_of_point_final').text('<?php echo round($out_of_score__final, 0) ?>');
    });
</script>


<script>
    $(document).ready(function () {
        $('.level-slider').owlCarousel({
            loop: false,
            margin: 10,
            nav: true,
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
                768: {
                    items: 3
                },
                820: {
                    items: 3
                },
                1024: {
                    items: 4
                },
                1366: {
                    items: 6
                }
            }
        });
    });
</script>


<script>
    $(document).ready(function () {
        $('.product-slider').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            dots: false,
            autoplay: false,
            autoplayTimeout: 5000,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2.5
                },
                1024: {
                    items: 2
                },
                1366: {
                    items: 3.5
                },
                1500: {
                    items: 3.5
                }
            }
        });
    });
</script>


<script>
    $(document).ready(function () {
        $('#pervent-enter').on('keypress', function (e) {
            if (e.which === 13) {
                e.preventDefault(); // Prevent Enter key
            }
        });
    });
    let autocomplete;
    let address1Field;
   
    function initAutocomplete() {
        address1Fields = document.querySelectorAll(".keywords_class_auto_google");
        address1Fields.forEach(function(address1Field) {
            autocomplete = new google.maps.places.Autocomplete(address1Field, {
                fields: ["address_components", "geometry"],
                types: ["geocode"],
            });
            autocomplete.addListener("place_changed", fillInAddress);
        });
    }
   
    function fillInAddress() {
        const place = autocomplete.getPlace();
        let address1 = "";
        for (const component of place.address_components) {
            const componentType = component.types[0];
            address1 = `${component.long_name} ${address1}`;
        }
        address1Field.value = address1;
    }
    window.initAutocomplete = initAutocomplete;
   
    function nlp_search(if_reset = false) {
        const currentPath = window.location.pathname;
        if (currentPath !== '/search-results') {
            const text = $('.search_text').val();
            if (text === "") {
                alert("Please enter your query in the search box to see the results.");
                return false;
            }
            let queryString = `/search-results?query=${encodeURIComponent(text)}`;

            window.location.href = queryString;
            return;
        }
    }
   
    function redirect_to_detail(url) {
        window.location.href = url;
    }
   
    function getLocation(htmlClass){
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position){
                showPosition(position, htmlClass);
            });
        } else {
            console.log("Geolocation is not supported by this browser.");
        }
    }
   
    function showPosition(position, html__class) {
        var lat = position.coords.latitude;
        var lon = position.coords.longitude;
        var url = "/get-zip?lat=" + lat + "&lon=" + lon;
        fetch(url)
            .then(response => response.json())
            .then(data => {
                $('.'+html__class).val(data.zipcode);
            })
        .catch(error => console.error('Error:', error));
    }
   
    function redirect_to_page(url){
        if(url){
            window.location.href = url;
        }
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
   
    function show_pillar_section(section_id, rec_section, get_level_name = ''){
        $('.pillar_tab').removeClass('active-tab');
        $('#'+section_id+'_tab').addClass('active-tab');
        
        <?php
            $conditions = array_map(function($pillar) {
                return 'section_id != "' . strtolower(str_replace(' ', '_', $pillar)) . '_dynamic_off_canvas"';
            }, $pillar_name_where_stage_2_not_applicable);
            $js_condition = implode(' && ', $conditions);
        ?>

        if (<?= $js_condition ?>) {
            var off_canvas = new bootstrap.Offcanvas(document.getElementById(section_id));
            off_canvas.show();
        }

        $('.product_default_recom').hide();
        $('.pillar_recom_common').hide();
   
        // show the recommenedation section 
        if(get_level_name != ''){
            $('#'+section_id+'_recom__'+rec_section+'_'+get_level_name).show();
        }else{
            $('#'+section_id+'_recom__'+rec_section).show();
        }
   
        setTimeout(function() {
            document.getElementById(section_id).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }, 50);
    }
   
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
    
    
                // ============= Draw the gradient arc for the score start =============
                var textRadius;
                var deviceWidth = window.innerWidth;
                if (deviceWidth > 1399) {
                    textRadius = outerRadius - 114;
                }
                else if(deviceWidth >= 1200 && deviceWidth <= 1398){
                    textRadius = outerRadius - 114;
                }
                else if(deviceWidth >= 992 && deviceWidth <= 1199){
                    textRadius = outerRadius - 113;
                }
                else if(deviceWidth >= 960 && deviceWidth <= 991){
                    textRadius = outerRadius - 109;
                }
                else if(deviceWidth >= 920 && deviceWidth <= 959){
                    textRadius = outerRadius - 109;
                }
                else if(deviceWidth >= 870 && deviceWidth <= 919){
                    textRadius = outerRadius - 110;
                }
                else if(deviceWidth >= 845 && deviceWidth <= 869){
                    textRadius = outerRadius - 110;
                }
                else if(deviceWidth >= 820 && deviceWidth <= 844){
                    textRadius = outerRadius - 110;
                }
                else if(deviceWidth >= 790 && deviceWidth <= 819){
                    textRadius = outerRadius - 110;
                }
                else if(deviceWidth >= 768 && deviceWidth <= 789){
                    textRadius = outerRadius - 108;
                }
                else if(deviceWidth >= 647 && deviceWidth <= 767){
                    textRadius = outerRadius - 140;
                }
                else if(deviceWidth >= 634 && deviceWidth <= 646){
                    textRadius = outerRadius - 176;
                }
                else if(deviceWidth >= 625 && deviceWidth <= 633){
                    textRadius = outerRadius - 177;
                }
                else if(deviceWidth >= 615 && deviceWidth <= 624){
                    textRadius = outerRadius - 178;
                }
                else if(deviceWidth >= 599 && deviceWidth <= 614){
                    textRadius = outerRadius - 179;
                }
                else if(deviceWidth >= 575 && deviceWidth <= 598){
                    textRadius = outerRadius - 182;
                }
                else if(deviceWidth >= 570 && deviceWidth <= 575){
                    textRadius = outerRadius - 182;
                }
                else if(deviceWidth >= 550 && deviceWidth <= 569){
                    textRadius = outerRadius - 186;
                }
                else if(deviceWidth >= 540 && deviceWidth <= 549){
                    textRadius = outerRadius - 189;
                }
                else if(deviceWidth >= 525 && deviceWidth <= 539){
                    textRadius = outerRadius - 181;
                }
                else if(deviceWidth >= 493 && deviceWidth <= 524){
                    textRadius = outerRadius - 184;
                }
                else if(deviceWidth >= 487 && deviceWidth <= 492){
                    textRadius = outerRadius - 192;
                }
                else if(deviceWidth >= 473 && deviceWidth <= 486){
                    textRadius = outerRadius - 194;
                }
                else if(deviceWidth >= 465 && deviceWidth <= 472){
                    textRadius = outerRadius - 194;
                }
                else if(deviceWidth >= 440 && deviceWidth <= 464){
                    textRadius = outerRadius - 196;
                }
                else if(deviceWidth >= 427 && deviceWidth <= 439){
                    textRadius = outerRadius - 192;
                }				
                else if(deviceWidth >= 417 && deviceWidth <= 426){
                    textRadius = outerRadius - 195;
                }
                else if(deviceWidth >= 410 && deviceWidth <= 416){
                    textRadius = outerRadius - 145;
                }
                else if(deviceWidth >= 394 && deviceWidth <= 409){
                    textRadius = outerRadius - 143;
                }
                else if(deviceWidth >= 377 && deviceWidth <= 393){
                    textRadius = outerRadius - 141;
                }
                else if(deviceWidth >= 368 && deviceWidth <= 376){
                    textRadius = outerRadius - 140;
                }			
                else if(deviceWidth >= 360 && deviceWidth <= 367){
                    textRadius = outerRadius - 138;
                } 
                else if(deviceWidth >= 352 && deviceWidth <= 359){
                    textRadius = outerRadius - 138;
                }	
                else if(deviceWidth >= 335 && deviceWidth <= 351){
                    textRadius = outerRadius - 136;
                }
                else if(deviceWidth >= 318 && deviceWidth <= 334){
                    textRadius = outerRadius - 134;
                }								
                else{
                    textRadius = outerRadius - 114;
                }
                if (textRadius <= 0) {
                    textRadius = 1;
                }
                var gradient = ctx.createLinearGradient(cx, cy - outerRadius, cx, cy + outerRadius);
                gradient.addColorStop(0, "#FAD200");
                gradient.addColorStop(0.7, "#FF284B");
                gradient.addColorStop(1, "#FF284B");
                ctx.beginPath();
                ctx.arc(
                    cx,
                    cy,
                    textRadius,
                    Math.PI,
                    Math.PI + (needleValue / 100) * Math.PI
                );
                if (deviceWidth > 1399) {
                    ctx.lineWidth = 100;
                }
                else if(deviceWidth >= 1200 && deviceWidth <= 1398){
                    ctx.lineWidth = 118;
                }
                else if(deviceWidth >= 992 && deviceWidth <= 1199){
                    ctx.lineWidth = 135;
                }
                else if(deviceWidth >= 960 && deviceWidth <= 991){
                    ctx.lineWidth = 130;
                }
                else if(deviceWidth >= 920 && deviceWidth <= 959){
                    ctx.lineWidth = 135;
                }
                else if(deviceWidth >= 870 && deviceWidth <= 919){
                    ctx.lineWidth = 140;
                }				
                else if(deviceWidth >= 845 && deviceWidth <= 869){
                    ctx.lineWidth = 143;
                }
                else if(deviceWidth >= 820 && deviceWidth <= 844){
                    ctx.lineWidth = 145;
                }
                else if(deviceWidth >= 790 && deviceWidth <= 819){
                    ctx.lineWidth = 148;
                }
                else if(deviceWidth >= 768 && deviceWidth <= 789){
                    ctx.lineWidth = 150;
                }
                else if(deviceWidth >= 647 && deviceWidth <= 767){
                    ctx.lineWidth = 185;
                }
                else if(deviceWidth >= 634 && deviceWidth <= 646){
                    ctx.lineWidth = 255;
                }
                else if(deviceWidth >= 625 && deviceWidth <= 633){
                    ctx.lineWidth = 257;
                }
                else if(deviceWidth >= 615 && deviceWidth <= 624){
                    ctx.lineWidth = 260;
                }
                else if(deviceWidth >= 599 && deviceWidth <= 614){
                    ctx.lineWidth = 264;
                }
                else if(deviceWidth >= 575 && deviceWidth <= 598){
                    ctx.lineWidth = 269;
                }
                else if(deviceWidth >= 570 && deviceWidth <= 575){
                    ctx.lineWidth = 270;
                }
                else if(deviceWidth >= 550 && deviceWidth <= 569){
                    ctx.lineWidth = 275;
                }
                else if(deviceWidth >= 540 && deviceWidth <= 549){
                    ctx.lineWidth = 282;
                }
                else if(deviceWidth >= 525 && deviceWidth <= 539){
                    ctx.lineWidth = 265;
                }
                else if(deviceWidth >= 493 && deviceWidth <= 524){
                    ctx.lineWidth = 270;
                }
                else if(deviceWidth >= 487 && deviceWidth <= 492){
                    ctx.lineWidth = 287;
                }
                else if(deviceWidth >= 473 && deviceWidth <= 486){
                    ctx.lineWidth = 290;
                }
                else if(deviceWidth >= 465 && deviceWidth <= 472){
                    ctx.lineWidth = 290;
                }
                else if(deviceWidth >= 440 && deviceWidth <= 464){
                    ctx.lineWidth = 295;
                }				
                else if(deviceWidth >= 427 && deviceWidth <= 439){
                    ctx.lineWidth = 290;
                }
                else if(deviceWidth >= 417 && deviceWidth <= 426){
                    ctx.lineWidth = 290;
                }
                else if(deviceWidth >= 410 && deviceWidth <= 416){
                    ctx.lineWidth = 200;
                }
                else if(deviceWidth >= 394 && deviceWidth <= 409){
                    ctx.lineWidth = 200;
                }
                else if(deviceWidth >= 377 && deviceWidth <= 393){
                    ctx.lineWidth = 200;
                }
                else if(deviceWidth >= 368 && deviceWidth <= 376){
                    ctx.lineWidth = 200;
                }								
                else if(deviceWidth >= 360 && deviceWidth <= 367){
                    ctx.lineWidth = 200;
                }  
                else if(deviceWidth >= 352 && deviceWidth <= 359){
                    ctx.lineWidth = 200;
                }		
                else if(deviceWidth >= 335 && deviceWidth <= 351){
                    ctx.lineWidth = 200;
                }
                else if(deviceWidth >= 318 && deviceWidth <= 334){
                    ctx.lineWidth = 200;
                }								
                else{
                    ctx.lineWidth = 100;
                }
                ctx.strokeStyle = gradient;
                ctx.stroke();
                // ============= Draw the gradient arc for the score end =============
    
    
    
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
                ctx.fillStyle = "#FAD200";
                ctx.fill();
    
    
                // Draw the meter value text
                ctx.font = "bold 60px ZT Talk";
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
                    backgroundColor: ["#FAD200", "#FFF"],
                    borderColor: ["#fad200", "#FF284B"],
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

    function drawFullScore_compact(get_point, out_of_point){
        var get_point_perc_value = ( get_point / out_of_point ) * 100;
        var out_of_point_perc_value = 100 - get_point_perc_value;
    
        var ctx = document.getElementById("final_chart_compact").getContext("2d");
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
                ctx.fillRect(2, -2, outerRadius + 20, 4);
                ctx.restore();
    
                // Draw the center of the needle
                ctx.beginPath();
                ctx.fillStyle = "#FFFFFF";
                ctx.arc(cx, cy, 0, 0, 2 * Math.PI);
                ctx.fill();
                
                // Draw the outer circle
                var textRadius = 90;
                ctx.beginPath();
                ctx.arc(cx, cy + 0, textRadius, Math.PI, 2 * Math.PI);
                ctx.fillStyle = "#FAD200";
                ctx.fill();
    
                // Draw the meter value text
                ctx.font = "bold 60px ZT Talk";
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
                        backgroundColor: ["#FAD200", "#FFF"],
                        borderColor: ["#fad200", "#FF284B"],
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
        drawFullScore_compact(<?php echo round($get_final_point, 0) ?>, <?php echo round($out_of_score__final, 0) ?>);
    @endif 
   
   
    function getScoreDetailspillar(score) {
        if (score >= 6 && score <= 10) {
            return { label: 'Level_1', color: '#FAD200', level_value: 1 };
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
    
    
                // ============= Draw the gradient arc for the score start =============
                var textRadius;
                var deviceWidth = window.innerWidth;
                if (deviceWidth > 1399) {
                    textRadius = outerRadius - 112;
                }
                else if(deviceWidth >= 1200 && deviceWidth <= 1398){
                    textRadius = outerRadius - 131;
                }
                else if(deviceWidth >= 992 && deviceWidth <= 1199){
                    textRadius = outerRadius - 122;
                }
                else if(deviceWidth >= 970 && deviceWidth <= 991){
                    textRadius = outerRadius - 118;
                }
                else if(deviceWidth >= 960 && deviceWidth <= 969){
                    textRadius = outerRadius - 117;
                }
                else if(deviceWidth >= 948 && deviceWidth <= 959){
                    textRadius = outerRadius - 180;
                }
                else if(deviceWidth >= 920 && deviceWidth <= 947){
                    textRadius = outerRadius - 180;
                }
                else if(deviceWidth >= 895 && deviceWidth <= 919){
                    textRadius = outerRadius - 185;
                }                
                else if(deviceWidth >= 884 && deviceWidth <= 894){
                    textRadius = outerRadius - 185;
                }
                else if(deviceWidth >= 870 && deviceWidth <= 883){
                    textRadius = outerRadius - 187;
                }               
                else if(deviceWidth >= 859 && deviceWidth <= 869){
                    textRadius = outerRadius - 187;
                }               
                else if(deviceWidth >= 830 && deviceWidth <= 858){
                    textRadius = outerRadius - 189;
                }               
                else if(deviceWidth >= 810 && deviceWidth <= 829){
                    textRadius = outerRadius - 190;
                }
                else if(deviceWidth >= 800 && deviceWidth <= 809){
                    textRadius = outerRadius - 190;
                }
                else if(deviceWidth >= 790 && deviceWidth <= 799){
                    textRadius = outerRadius - 190;
                }
                else if(deviceWidth >= 779 && deviceWidth <= 789){
                    textRadius = outerRadius - 192;
                }
                else if(deviceWidth >= 769 && deviceWidth <= 778){
                    textRadius = outerRadius - 195;
                }
                else if(deviceWidth >= 759 && deviceWidth <= 768){
                    textRadius = outerRadius - 195;
                }
                else if(deviceWidth >= 749 && deviceWidth <= 758){
                    textRadius = outerRadius - 195;
                }
                else if(deviceWidth >= 739 && deviceWidth <= 748){
                    textRadius = outerRadius - 196;
                }
                else if(deviceWidth >= 729 && deviceWidth <= 738){
                    textRadius = outerRadius - 198;
                } 
                else if(deviceWidth >= 719 && deviceWidth <= 728){
                    textRadius = outerRadius - 200;
                } 
                else if(deviceWidth >= 709 && deviceWidth <= 718){
                    textRadius = outerRadius - 200;
                } 
                else if(deviceWidth >= 700 && deviceWidth <= 708){
                    textRadius = outerRadius - 200;
                }				
                else if(deviceWidth >= 688 && deviceWidth <= 699){ 
                    textRadius = outerRadius - 202;
                }
                else if(deviceWidth >= 678 && deviceWidth <= 687){ 
                    textRadius = outerRadius - 202;
                }
                else if(deviceWidth >= 668 && deviceWidth <= 677){ 
                    textRadius = outerRadius - 204;
                }
                else if(deviceWidth >= 658 && deviceWidth <= 667){ 
                    textRadius = outerRadius - 204;
                }
                else if(deviceWidth >= 648 && deviceWidth <= 657){ 
                    textRadius = outerRadius - 206;
                }
                else if(deviceWidth >= 638 && deviceWidth <= 647){ 
                    textRadius = outerRadius - 206;
                }
                else if(deviceWidth >= 628 && deviceWidth <= 637){ 
                    textRadius = outerRadius - 206;
                }
                else if(deviceWidth >= 618 && deviceWidth <= 627){ 
                    textRadius = outerRadius - 202;
                }
                else if(deviceWidth >= 608 && deviceWidth <= 617){ 
                    textRadius = outerRadius - 198;
                }
                else if(deviceWidth >= 598 && deviceWidth <= 607){ 
                    textRadius = outerRadius - 196;
                }					
                else if(deviceWidth >= 588 && deviceWidth <= 597){ 
                    textRadius = outerRadius - 192;
                }
                else if(deviceWidth >= 578 && deviceWidth <= 587){ 
                    textRadius = outerRadius - 188;
                }
                else if(deviceWidth >= 568 && deviceWidth <= 577){ 
                    textRadius = outerRadius - 185;
                }
                else if(deviceWidth >= 558 && deviceWidth <= 567){ 
                    textRadius = outerRadius - 178;
                }
                else if(deviceWidth >= 548 && deviceWidth <= 557){ 
                    textRadius = outerRadius - 176;
                }
                else if(deviceWidth >= 538 && deviceWidth <= 547){ 
                    textRadius = outerRadius - 172;
                }
                else if(deviceWidth >= 528 && deviceWidth <= 537){ 
                    textRadius = outerRadius - 169;
                }
                else if(deviceWidth >= 518 && deviceWidth <= 527){ 
                    textRadius = outerRadius - 165;
                }
                else if(deviceWidth >= 508 && deviceWidth <= 517){ 
                    textRadius = outerRadius - 160;
                }
                else if(deviceWidth >= 498 && deviceWidth <= 507){ 
                    textRadius = outerRadius - 157;
                }
                else if(deviceWidth >= 488 && deviceWidth <= 497){ 
                     textRadius = outerRadius - 157;
                }
                else if(deviceWidth >= 478 && deviceWidth <= 487){ 
                    textRadius = outerRadius - 150;
                }
                else if(deviceWidth >= 469 && deviceWidth <= 477){ 
                    textRadius = outerRadius - 148;
                }
                else if(deviceWidth >= 458 && deviceWidth <= 468){ 
                    textRadius = outerRadius - 152;
                }
                else if(deviceWidth >= 448 && deviceWidth <= 457){ 
                    textRadius = outerRadius - 152;
                }
                else if(deviceWidth >= 438 && deviceWidth <= 447){ 
                    textRadius = outerRadius - 150;
                }
                else if(deviceWidth >= 428 && deviceWidth <= 437){ 
                    textRadius = outerRadius - 149;
                }
                else if(deviceWidth >= 418 && deviceWidth <= 427){ 
                    textRadius = outerRadius - 147;
                }
                else if(deviceWidth >= 408 && deviceWidth <= 417){ 
                    textRadius = outerRadius - 145;
                }               
                else if(deviceWidth >= 398 && deviceWidth <= 407){ 
                    textRadius = outerRadius - 145;
                }
                else if(deviceWidth >= 388 && deviceWidth <= 397){ 
                    textRadius = outerRadius - 143;
                }               
                else if(deviceWidth >= 378 && deviceWidth <= 387){ 
                    textRadius = outerRadius - 143;
                }
                else if(deviceWidth >= 368 && deviceWidth <= 377){ 
                    textRadius = outerRadius - 137;
                }
                else if(deviceWidth >= 365 && deviceWidth <= 367){ 
                    textRadius = outerRadius - 141;
                }                              
                else if(deviceWidth >= 355 && deviceWidth <= 364){ 
                    textRadius = outerRadius - 135;
                }
                else if(deviceWidth >= 338 && deviceWidth <= 354){ 
                    textRadius = outerRadius - 135;
                }
                else if(deviceWidth >= 328 && deviceWidth <= 337){ 
                    textRadius = outerRadius - 135;
                }
                else{
                    textRadius = outerRadius - 114;
                }
                if (textRadius <= 0) {
                    textRadius = 1;
                }
                var gradient = ctx.createLinearGradient(cx, cy - outerRadius, cx, cy + outerRadius);
                gradient.addColorStop(0, scoreDetails.color);
                gradient.addColorStop(0.5, "#323232");
                gradient.addColorStop(1, "#323232");
                ctx.beginPath();
                ctx.arc(
                    cx,
                    cy,
                    textRadius,
                    Math.PI,
                    Math.PI + (needleValue / 100) * Math.PI
                );
                if (deviceWidth > 1399) {
                    ctx.lineWidth = 90;
                }
                else if(deviceWidth >= 1200 && deviceWidth <= 1398){
                    ctx.lineWidth = 127;
                }
                else if(deviceWidth >= 992 && deviceWidth <= 1199){
                    ctx.lineWidth = 108;
                }
                else if(deviceWidth >= 970 && deviceWidth <= 991){
                    ctx.lineWidth = 108;
                }
                else if(deviceWidth >= 960 && deviceWidth <= 969){
                    ctx.lineWidth = 108;
                }				
                else if(deviceWidth >= 948 && deviceWidth <= 959){
                    ctx.lineWidth = 230;
                }				
                else if(deviceWidth >= 920 && deviceWidth <= 947){
                    ctx.lineWidth = 234;
                }				
                else if(deviceWidth >= 895 && deviceWidth <= 919){
                    ctx.lineWidth = 239;
                }				
                else if(deviceWidth >= 884 && deviceWidth <= 894){
                    ctx.lineWidth = 241;
                }				
                else if(deviceWidth >= 870 && deviceWidth <= 883){
                    ctx.lineWidth = 244;
                }				
                else if(deviceWidth >= 859 && deviceWidth <= 869){
                    ctx.lineWidth = 246;
                }				
                else if(deviceWidth >= 830 && deviceWidth <= 858){
                    ctx.lineWidth = 247;
                }				
                else if(deviceWidth >= 810 && deviceWidth <= 829){
                    ctx.lineWidth = 250;
                }
                else if(deviceWidth >= 800 && deviceWidth <= 809){
                    ctx.lineWidth = 253;
                } 				
                else if(deviceWidth >= 790 && deviceWidth <= 799){
                    ctx.lineWidth = 255;
                }  				
                else if(deviceWidth >= 779 && deviceWidth <= 789){
                    ctx.lineWidth = 257;
                } 				
                else if(deviceWidth >= 769 && deviceWidth <= 778){
                    ctx.lineWidth = 260;
                } 
                else if(deviceWidth >= 759 && deviceWidth <= 768){
                    ctx.lineWidth = 261;
                } 
                else if(deviceWidth >= 749 && deviceWidth <= 758){
                    ctx.lineWidth = 263;
                } 
                else if(deviceWidth >= 739 && deviceWidth <= 748){
                    ctx.lineWidth = 265;
                } 
                else if(deviceWidth >= 729 && deviceWidth <= 738){
                    ctx.lineWidth = 268;
                } 
                else if(deviceWidth >= 719 && deviceWidth <= 728){
                    ctx.lineWidth = 270;
                } 
                else if(deviceWidth >= 709 && deviceWidth <= 718){
                    ctx.lineWidth = 270;
                } 
                else if(deviceWidth >= 700 && deviceWidth <= 708){
                    ctx.lineWidth = 272;
                }
                else if(deviceWidth >= 688 && deviceWidth <= 699){ 
                    ctx.lineWidth = 274;
                }
                else if(deviceWidth >= 678 && deviceWidth <= 687){ 
                    ctx.lineWidth = 276;
                }
                else if(deviceWidth >= 668 && deviceWidth <= 677){ 
                    ctx.lineWidth = 278;
                }
                else if(deviceWidth >= 658 && deviceWidth <= 667){ 
                    ctx.lineWidth = 280;
                }
                else if(deviceWidth >= 648 && deviceWidth <= 657){ 
                    ctx.lineWidth = 282;
                }
                else if(deviceWidth >= 638 && deviceWidth <= 647){ 
                    ctx.lineWidth = 284;
                }
                else if(deviceWidth >= 628 && deviceWidth <= 637){ 
                    ctx.lineWidth = 286;
                }
                else if(deviceWidth >= 618 && deviceWidth <= 627){ 
                    ctx.lineWidth = 282;
                }
                else if(deviceWidth >= 608 && deviceWidth <= 617){ 
                    ctx.lineWidth = 276;
                }
                else if(deviceWidth >= 598 && deviceWidth <= 607){ 
                    ctx.lineWidth = 272;
                }
                else if(deviceWidth >= 588 && deviceWidth <= 597){ 
                    ctx.lineWidth = 267;
                }
                else if(deviceWidth >= 578 && deviceWidth <= 587){ 
                    ctx.lineWidth = 265;
                }
                else if(deviceWidth >= 568 && deviceWidth <= 577){ 
                    ctx.lineWidth = 258;
                }
                else if(deviceWidth >= 558 && deviceWidth <= 567){ 
                    ctx.lineWidth = 245;
                }
                else if(deviceWidth >= 548 && deviceWidth <= 557){ 
                    ctx.lineWidth = 245;
                }
                else if(deviceWidth >= 538 && deviceWidth <= 547){ 
                    ctx.lineWidth = 240;
                }
                else if(deviceWidth >= 528 && deviceWidth <= 537){ 
                    ctx.lineWidth = 235;
                }				
                else if(deviceWidth >= 518 && deviceWidth <= 527){ 
                    ctx.lineWidth = 230;
                }
                else if(deviceWidth >= 508 && deviceWidth <= 517){ 
                    ctx.lineWidth = 225;
                }
                else if(deviceWidth >= 498 && deviceWidth <= 507){ 
                    ctx.lineWidth = 220;
                }				
                else if(deviceWidth >= 488 && deviceWidth <= 497){ 
                    ctx.lineWidth = 220;
                }
                else if(deviceWidth >= 478 && deviceWidth <= 487){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 469 && deviceWidth <= 477){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 458 && deviceWidth <= 468){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 448 && deviceWidth <= 457){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 438 && deviceWidth <= 447){ 
                    ctx.lineWidth = 210;
                }				
                else if(deviceWidth >= 428 && deviceWidth <= 437){ 
                    ctx.lineWidth = 210;
                }				
                else if(deviceWidth >= 418 && deviceWidth <= 427){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 408 && deviceWidth <= 417){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 398 && deviceWidth <= 407){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 388 && deviceWidth <= 397){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 378 && deviceWidth <= 387){ 
                    ctx.lineWidth = 210;
                }
                else if(deviceWidth >= 368 && deviceWidth <= 377){ 
                    ctx.lineWidth = 200;
                }				
                else if(deviceWidth >= 365 && deviceWidth <= 367){ 
                    ctx.lineWidth = 210;
                }                   
                else if(deviceWidth >= 355 && deviceWidth <= 364){ 
                    ctx.lineWidth = 200;
                }
                else if(deviceWidth >= 338 && deviceWidth <= 354){ 
                    ctx.lineWidth = 200;
                }
                else if(deviceWidth >= 328 && deviceWidth <= 337){ 
                    ctx.lineWidth = 200;
                }
                else{
                    ctx.lineWidth = 100;
                }
                ctx.strokeStyle = gradient;
                ctx.stroke();
                // ============= Draw the gradient arc for the score end =============
    
    
                // Draw the needle
                ctx.translate(cx, cy);
                ctx.rotate(angle);
                ctx.beginPath();
                ctx.fillStyle = "#FFFFFF";
                ctx.fillRect(2, -2, outerRadius + 20, 4);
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
                        // borderRadius: [5, 0]
                        // circumference: 180,
                        // rotation: -90,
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


    function drawPillarTopScore_compact(get_point, out_of_point, canvas_id, main_section_chart_id, level_id){
        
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
            $('#'+level_id+'_compact').text(scoreDetails.level_value);
        }
    
        if(main_section_chart_id != ''){
            $('.'+main_section_chart_id+' .chart_1_text').css('color', scoreDetails.color);
        }
    
        // $('.logo-with-chart .pillar_chart').hide();
        // $('#'+main_section_chart_id).show();
    
        // Redraw chart on resize
        window.addEventListener("resize", function () {
            myChart.resize();
        });
    }
   
    <?php 
        $current_month =  date("m-Y");
    ?>
    @foreach($pillar_data as $item)
        <?php
        $check_user_questionnaire_submission = \App\Models\Questionnaire_submission::where('user_id', $current_user_id)->where('month', $current_month)->where('is_submitted', 1)->where('pillar_id', $item->id)->orderBy('id', 'desc')->first();
        ?>
        @if($check_user_questionnaire_submission)

            drawPillarScore(<?php echo round($check_user_questionnaire_submission->final_score / 5, 0) ?>, 30, '<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_canvas', '<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar');

    
            drawPillarTopScore(<?php echo round($check_user_questionnaire_submission->final_score / 5, 0) ?>, 30, '<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_top_canvas', 'pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>', 'pillar_chart_top_level_id_<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>');

            drawPillarTopScore_compact(<?php echo round($check_user_questionnaire_submission->final_score / 5, 0) ?>, 30, '<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>_section_pillar_top_canvas_compact', 'pillar_chart_top_cls_<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>', 'pillar_chart_top_level_id_<?php echo strtolower(str_replace(' ', '_', $item->name)) ?>');

        @endif
    @endforeach
   
</script>


<script>
	function getPData(){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var search_data = $(".text_search_main").val();
        if(search_data != ''){
            $.ajax({
                url: "{{ url('get_partner_data') }}",
                type: 'POST',
                data: {_token: CSRF_TOKEN, search_data:search_data},
                dataType: 'JSON',
                success: function (result) { 
                    var suggestionBox = document.getElementById("suggestion-box");
                    if(result.data != ''){
						suggestionBox.style.display = "flex";
                        suggestionBox.innerHTML = "";
                        var listGroup = document.createElement("div");
                        listGroup.className = "list-group";
                        listGroup.id = "suggestion-list";
                        suggestionBox.appendChild(listGroup);
                        result.data.forEach(function(item) {
                            var listItem = document.createElement("a");
                            listItem.href = "{{ url('listing_detail') }}" + '/' + item.id;
                            listItem.className = "list-group-item list-group-item-action";
                            listItem.innerText = item.business_name;
                            listGroup.appendChild(listItem);
                        });
                    }else{
						 suggestionBox.style.display = "none";
                        $("#suggestion-list").remove();
                    }
                }
            }); 
        }else{
            suggestionBox.style.display = "none";
            $("#suggestion-list").remove();
        }
	}
</script>


<script>
    // $(document).ready(function () {
    //     let showingSection1 = true;

    //     $('#togglegraph').click(function () {
    //         if (showingSection1) {
    //             $('#section1').slideUp();
    //             $('#section2').slideDown();
    //             $('.toggle-text').text('Show');
    //             $('.arrow-icon').addClass('rotate');
    //         } else {
    //             $('#section2').slideUp();
    //             $('#section1').slideDown();
    //             $('.toggle-text').text('Hide');
    //             $('.arrow-icon').removeClass('rotate');
    //         }
    //         showingSection1 = !showingSection1;
    //     });

    // });
</script>