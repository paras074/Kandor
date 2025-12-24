<x-kandoruser-layout>

    <?php

        $current_user = auth()->user();
        $current_user_gender = isset($current_user->gender) && $current_user->gender != '' && $current_user->gender != 'no-preference' ? $current_user->gender : "";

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
                ->when(isset($main_level_name) && $main_level_name != '', function ($query) use ($main_level_name) {
                    return $query->where('general_recommendation.level', $main_level_name);
                })
                ->where('general_recommendation.health_pillar_id', $pillar_id_param)
                ->where('general_recommendation.question_result', $level_param)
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

        $current_month =  date("F");
        $get_month_no = date("m");
        $pillar_id = isset($_GET['pi']) && $_GET['pi'] != '' ? $_GET['pi'] : '';
        $question_result = isset($_GET['res']) && $_GET['res'] != '' ? $_GET['res'] : '';
        $level = isset($_GET['level']) && $_GET['level'] != '' ? $_GET['level'] : '';
        if($level != ''){
            $recommendations = show_recommended_service_product($pillar_id, $question_result, $level);
        }else{
            $recommendations = show_recommended_service_product($pillar_id, $question_result);
        }

        if($pillar_id != '' && $question_result != ''){
            if($question_result == 'need_attention' || $question_result == 'looking_good'){
                $question_result_data = $recommendations[$pillar_id]['question_results'][$question_result] ?? [];
            }else{
                ?><script>window.location.href = `{{ url('homenew') }}`;</script><?php
            }
        }else{
            ?><script>window.location.href = `{{ url('homenew') }}`;</script><?php
        }
    ?>

    <section class="padd-80 product-slider-setion prod_recom pillar_recom_common">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-md-12" style="padding:0px">
                    @if(count($question_result_data) > 0)
                        <div class="product-service">
                            <div class="product-slider">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="recommened_heading_area text-center">
                                            <p class="recommened-subheading">Recommended Services</p>
                                            <h2>Recommended for you from your score</h2>
                                        </div>
                                    </div>
                                    @foreach($question_result_data as $key => $value)
                                        <?php
                                            $service_product_gender_type = '';
                                            if(isset($value['gender_type']) && $value['gender_type'] != 'no-preference' && $value['gender_type'] != ''){
                                                $service_product_gender_type = $value['gender_type'];
                                            }
                                        ?>
                                        <?php
                                            $redirect_url = '';
                                            if($value['multiple_location'] == 1){
                                                $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?loc_key=0&rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                            }else{
                                                $redirect_url = url('details/'.$value['business_profile_id'].'/'.$value['service_product_key'].'?rec=1&pil='.$pillar_id.'&mo='.$get_month_no);
                                            }
                                        ?>

                                        <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>    
                                        
                                            <div class="col-lg-3 col-md-6 default-row">
                                                <div class="product-item" style="background: {{ $value['card_color'] }} " onclick="save_his_prod_ser('product_service', <?php echo $value['business_profile_id'] ?>, <?php echo $value['service_product_key'] ?>, 'rec'); redirect_to_detail('<?php echo $redirect_url ?>')">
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
                                                                <img class="aff-img" src="{{ url('assets/Kandor_images/affordable.svg') }}">
                                                                <p class="aff-para">Affordable Option</p>
                                                            </div>	
                                                        </div>
                                                    </div>
                                                </div> 
                                            </div>

                                        <?php endif; ?> 
                                    @endforeach    
                                </div>
                            </div>
                        </div>
                    @else      
                        <h5 class="text-center text-danger">No recommendations found!</h5>            
                    @endif
                </div>
            </div>
        </div>
        
    </section>

    <!-- ================ Wellness Categories Component start ================ -->  
    <section class="welness_listing">
    <x-kandor-wellness-categories />
        <img class="botm-img" src="/assets/Kandor_images/bat-we.png">
    </section>
    <!-- ================ Wellness Categories Component end ================ -->  

</x-kandoruser-layout>

<script>
    function redirect_to_detail(url) {
        window.location.href = url;
    }
</script>