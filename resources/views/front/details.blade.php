<x-kandoruser-layout>


	<style>
		.booking-block {display: none;}
		.footer {margin: 0; padding: 0;}
	</style>
   
    
    <div class="map_listserch_main listing_page relative listing-details"></div>

    <?php
        $loc_key = null;
        $is_valid = 1;
        $location_postcode = '';
        $location_address = '';
        if($is_multi_location_exist == 'yes'){
            if(isset($_GET['loc_key']) && $_GET['loc_key'] != ''){
                $loc_key = $_GET['loc_key'];
                if(isset($loc_key)){
                    if(isset($get_final_data['multi_location']['address'][$loc_key])){
                        $is_valid = 1;

                        $location_postcode = isset($get_final_data['multi_location']['address'][$loc_key]['postcode']) && $get_final_data['multi_location']['address'][$loc_key]['postcode'] != '' ? $get_final_data['multi_location']['address'][$loc_key]['postcode'] : '';

                        $location_address = isset($get_final_data['multi_location']['address'][$loc_key]['postcode']) && $get_final_data['multi_location']['address'][$loc_key]['postcode'] != '' ? $get_final_data['multi_location']['address'][$loc_key]['business_address'] . ', ' . $get_final_data['multi_location']['address'][$loc_key]['city'] . ', ' . $get_final_data['multi_location']['address'][$loc_key]['country'] . ', ' . $get_final_data['multi_location']['address'][$loc_key]['postcode'] : '';

                    }else{
                        $is_valid = 0;
                    }
                }else{
                    $is_valid = 0;
                }
            }else{
                $is_valid = 0;
            }
        }

        if($is_valid == 0){
            ?>
                <script>window.location.href = `{{ url('homenew') }}`;</script>
            <?php
        }

        // =========== recommendation logic: start ===========
        $is_recommended = 'not';
        $is_default_recommended = 'not';
        $rec = '';
        $pil = '';
        $mo = '';
        $def_rec = '';

        if(isset($_GET['rec']) && $_GET['rec'] == 1){
            $is_recommended = 'yes';
            $rec = $_GET['rec'];
        }
        if(isset($_GET['def_rec']) && $_GET['def_rec'] == 1){
            $is_default_recommended = 'yes';
            $def_rec = $_GET['def_rec'];
        }

        if($is_recommended == 'yes'){
            if( (isset($_GET['pil']) && $_GET['pil'] != '') && (isset($_GET['mo']) && $_GET['mo'] != '') ){
                $pil = $_GET['pil'];
                $mo = $_GET['mo'];
            }else{
                $is_recommended = 'not';
            }
        }

        if($is_default_recommended == 'yes'){
            if(isset($_GET['mo']) && $_GET['mo'] != ''){
                $mo = $_GET['mo'];
            }else{
                $is_default_recommended = 'not';
            }
        }

        // =========== recommendation logic: end ===========

    ?>

    <?php

        $total_images = 0;
        $img_0 = isset($get_final_data['product_image']) && $get_final_data['product_image'] ? url('/image/product').'/'.$get_final_data['product_image'] : '';
        $img_1 = isset($get_final_data['product_image_1']) && $get_final_data['product_image_1'] ? url('/image/product').'/'.$get_final_data['product_image_1'] : '';
        $img_2 = isset($get_final_data['product_image_2']) && $get_final_data['product_image_2'] ? url('/image/product').'/'.$get_final_data['product_image_2'] : '';
        $img_3 = isset($get_final_data['product_image_3']) && $get_final_data['product_image_3'] ? url('/image/product').'/'.$get_final_data['product_image_3'] : '';
        $img_4 = isset($get_final_data['product_image_4']) && $get_final_data['product_image_4'] ? url('/image/product').'/'.$get_final_data['product_image_4'] : '';

        if($img_0 != ''){
            $total_images += 1;
        }
        if($img_1 != ''){
            $total_images += 1;
        }
        if($img_2 != ''){
            $total_images += 1;
        }
        if($img_3 != ''){
            $total_images += 1;
        }
        if($img_4 != ''){
            $total_images += 1;
        }
        if($total_images == 0){
            $img_0 = url('/image/default-image.jpg');
        }
    ?>

    <?php
        $is_revenue_split_exist_for_product = 'no';
        if (isset($get_final_data['revenue_split']) && !empty($get_final_data['revenue_split'])) {
            $is_revenue_split_exist_for_product = 'yes';
        }

        // ================================================

        $sale_perc = '';
        $actual_price = '';
        $full_cut_price = '';
        if ($is_revenue_split_exist_for_product == 'yes') {
            $sale_perc = isset($get_final_data['revenue_split']) && $get_final_data['revenue_split'] != '' && isset($get_final_data['revenue_split']['sale_perc']) && $get_final_data['revenue_split']['sale_perc'] != '' ? $get_final_data['revenue_split']['sale_perc'] : '';

            $actual_price = isset($get_final_data['revenue_split']) && $get_final_data['revenue_split'] != '' && isset($get_final_data['revenue_split']['actual_price']) && $get_final_data['revenue_split']['actual_price'] != '' ? $get_final_data['revenue_split']['actual_price'] : '';

            $full_cut_price = isset($get_final_data['revenue_split']) && $get_final_data['revenue_split'] != '' && isset($get_final_data['revenue_split']['full_price']) && $get_final_data['revenue_split']['full_price'] != '' ? $get_final_data['revenue_split']['full_price'] : '';

            $curramt = $actual_price != '' ? $actual_price : '';

        } else {
            if ($is_multi_location_exist == 'yes') {

                if(isset($get_final_data['multi_location']['revenue_split'][$loc_key])){
                    if(isset($get_final_data['multi_location']['revenue_split'][$loc_key]['sale_perc']) && $get_final_data['multi_location']['revenue_split'][$loc_key]['sale_perc'] != ''){
                        $sale_perc = $get_final_data['multi_location']['revenue_split'][$loc_key]['sale_perc'];
                    }else{
                        $sale_perc = '';
                    }


                    if(isset($get_final_data['multi_location']['revenue_split'][$loc_key]['actual_price']) && $get_final_data['multi_location']['revenue_split'][$loc_key]['actual_price'] != ''){
                        $actual_price = $get_final_data['multi_location']['revenue_split'][$loc_key]['actual_price'];
                    }else{
                        $actual_price = '';
                    }


                    if(isset($get_final_data['multi_location']['revenue_split'][$loc_key]['full_price']) && $get_final_data['multi_location']['revenue_split'][$loc_key]['full_price'] != ''){
                        $full_cut_price = $get_final_data['multi_location']['revenue_split'][$loc_key]['full_price'];
                    }else{
                        $full_cut_price = '';
                    }

                    $curramt = $actual_price != '' ? $actual_price : '';

                }
                else if(isset($get_final_data['multi_location']['cost'][$loc_key])){
                    $sale_perc = '';
                    $actual_price = '';
                    $full_cut_price = '';
                    $curramt = isset($get_final_data['multi_location']['cost'][$loc_key]) && $get_final_data['multi_location']['cost'][$loc_key] != '' ? $get_final_data['multi_location']['cost'][$loc_key] : '';
                }
                else{
                    $sale_perc = '';
                    $actual_price = '';
                    $full_cut_price = '';
                    $curramt = $get_final_data['price'];
                }

            } else {
                $curramt = $get_final_data['price'];
            }
        }

        if($curramt == ""){
            $curramt = 0;
        }

        // =================================================

        $is_subscription = 0;
        $subscription_interval = '';
        if (isset($get_final_data['service_subscription']) && $get_final_data['service_subscription'] != '0') {
            $is_subscription = $get_final_data['service_subscription'];
            if ($is_subscription) { // subscription exist
                $is_subscription_enabled = 1;
                $subs = $is_subscription;
                if ($subs == 'monthly') {
                    $subscription_interval = "Every Month";
                } else if ($subs == 'days_28') {
                    $subscription_interval = "Every 28 Days";
                } else if ($subs == 'days_14') {
                    $subscription_interval = "Every 14 Days";
                } else if ($subs == 'days_7') {
                    $subscription_interval = "Every 7 Days";
                }
            }
        } else {
           $is_subscription = 0;
        }

        // ===================================================== 

        $order_journey = 'message_based_journey';
        $get_the_partner_order_journey = $order_journey_from_db;
        if ($get_the_partner_order_journey == 1) {
            $order_journey = 'discount_based_journey';
            $get_partner_discount_code_data = \App\Models\Partner_discount_code::where('partner_id', $partner_id)->where('status', 0)->orderBy('id', 'desc')->get();
            if (count($get_partner_discount_code_data) > 0) {
                $order_journey = 'discount_based_journey';
            } else {
                $order_journey = 'message_based_journey';
            }
        }

        // ========================================================

        $ser_status = 'false';
        if (isset($get_final_data['service_type']) && !empty($get_final_data['service_type'] && $get_final_data['service_type'] == 'option1')) {
            $ser_status = 'true';
        } else if (isset($get_final_data['service_type']) && !empty($get_final_data['service_type'] && $get_final_data['service_type'] == 'option2')) {
            $ser_status = 'true';
        }

        // ========================================================

        $calendar_sync = 'not_sync';
        $calendar_sync_or_not = \DB::table('calendar_access_tokens')->where('user_id', $partner_id)->get();
        if (count($calendar_sync_or_not) > 0) {
            $calendar_sync = 'not_sync';
            if ($calendar_sync_or_not[0]->code != '' && $calendar_sync_or_not[0]->refresh_token != '') {
                $calendar_sync = 'sync';
            }
        }

        $calendar_sync = 'not_sync'; // remove this is show actual calendar_sync

        $current_user = auth()->user();
        $current_user_id = $current_user->id;
        $current_user_companyreferrel = $current_user->companyreferrel;
        $company_pay_for_category = 0;
        $company_category = [];
        if ($current_user_companyreferrel) {
           $get_company = \App\Models\Ad_company::where('companyslug', $current_user_companyreferrel)->first();
           if ($get_company) {
              $get_company_category = $get_company['service_category'];
              if (($get_company_category != '' || $get_company_category != null)) {
                 $company_category = explode(',', $get_company['service_category']);
                 $company_pay_for_category = 1;
              } else {
                 $company_pay_for_category = 0;
                 $company_category = [];
              }
           }
        }

        // ========================================================

        $current_user = auth()->user();

        $current_user_gender = isset($current_user->gender) && $current_user->gender != '' && $current_user->gender != 'no-preference' ? $current_user->gender : "";

        $get_b_profile = \DB::table('business_profiles')->where('user_id', $current_user->id)->get();

        $profile_exist = 0;
        if (count($get_b_profile) > 0) {
            $profile_exist = 1;
        } else {
            $profile_exist = 0;
        }

        // =======================================================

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

        function check_wishlist_class($partner_id, $service_product_key){
            $class_state = '';
            $current_user = Auth::user();
            $current_user_id = $current_user->id;
            $get_wishlist_item = \App\Models\Wishlist::where('user_id', $current_user_id)->where('partner_id', $partner_id)->where('product_service_key', $service_product_key)->first();
            // dd($service_product_key);
            if($get_wishlist_item){
                $class_state = 'active';
            }else{
                $class_state = '';
            }
            return $class_state;
        }

        // dd($get_final_data);

    ?>

    <form id="payForm" method="post">
        @csrf
        <input type="hidden" id="service_id" name="servicecat_id">
        <input type="hidden" id="serivebook" name="serivebook">
        <input type="hidden" id="serivecost" name="serivecost">
        <input type="hidden" id="serivestatus" name="serivestatus">
        <input type="hidden" id="sp_id" name="sp_id">
        <input type="hidden" id="service_amount" name="service_amount">
        <input type="hidden" id="servicecat_status" name="servicecat_status">
        <input type="hidden" id="service_currency" name="service_currency">
        <input type="hidden" id="selected_date" name="selected_date">
        <input type="hidden" id="bookingservice_name" name="bookingservice_name">
        <input type="hidden" id="is_subscription" name="is_subscription">

        <input type="hidden" id="current_selected_address" name="current_selected_address" value="<?php echo $location_address ?>">
        <input type="hidden" id="current_selected_postcode" name="current_selected_postcode" value="<?php echo $location_postcode ?>">
        <input type="hidden" id="current_selected_address_key" name="current_selected_address_key" value="<?php echo $loc_key != null ? $loc_key : '' ?>">
        <input type="hidden" id="order_journey" name="order_journey" value="<?php echo $order_journey ?>">
    </form>

    <div class="kandor_detail_page bg-white">
		<div class="breadcrumbs">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="breadcrumbs-row">
                            <a href="{{ url('homenew') }}">
                                <img src="{{ url('assets/Kandor_images/left-arrow.svg') }}" alt="arrow"  class="arrow">
                            </a>
							<a href="{{ url('homenew') }}">Home</a>
							<span class="sperator"></span>
							<p>@if(isset($get_final_data['name']) && $get_final_data['name'] != '') {{$get_final_data['name']}} @endif</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="kandor_detail_main">
			<div class="container">
				<div class="row">
					<div class="col-xl-7 col-lg-7">
						<div class="vartical_section">
							<div class="content-carousel">
								<div class="owl-carousel">
                                    @if($img_0 != '')
									    <div><img src="{{$img_0}}" alt="Service/Product Image"></div>
                                    @endif

                                    @if($img_1 != '')
									    <div><img src="{{$img_1}}" alt="Service/Product Image"></div>
                                    @endif

                                    @if($img_2 != '')
									    <div><img src="{{$img_2}}" alt="Service/Product Image"></div>
                                    @endif

                                    @if($img_3 != '')
									    <div><img src="{{$img_3}}" alt="Service/Product Image"></div>
                                    @endif

                                    @if($img_4 != '')
									    <div><img src="{{$img_4}}" alt="Service/Product Image"></div>
                                    @endif
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-5 col-lg-5">
						<div class="product_section">
							<div class="product_titles_views">
								<div class="product_addres_cstm">
                                    @if(isset($get_final_data['business_company_category']) && $get_final_data['business_company_category'] != '')
                                        <div class="category-title">
                                            <p>
                                                @if(isset($get_final_data['business_company_category']) && $get_final_data['business_company_category'] != '') 
                                                    <?php
                                                        $category_names = '';
                                                        $business_company_category = $get_final_data['business_company_category'];
                                                        if($business_company_category != ''){
                                                            $category_ids = explode(',', $business_company_category);
                                                            $category_names = \App\Models\Main_categories::whereIn('id', $category_ids)->pluck('name')->toArray();
                                                        }
                                                        echo implode(', ', $category_names);
                                                    ?>
                                                @endif
                                            </p>

                                            <span class="how-works-book d-none">
                                                <svg width="20" height="20" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M17.5833 32.1667C19.4988 32.169 21.3958 31.7929 23.1655 31.0599C24.9351 30.3268 26.5425 29.2514 27.8952 27.8952C29.2514 26.5425 30.3268 24.9351 31.0599 23.1655C31.7929 21.3958 32.169 19.4988 32.1667 17.5833C32.169 15.6679 31.7929 13.7708 31.0599 12.0012C30.3268 10.2316 29.2514 8.6242 27.8952 7.27147C26.5425 5.91534 24.9351 4.83986 23.1655 4.10682C21.3958 3.37379 19.4988 2.99765 17.5833 3.00001C15.6679 2.99765 13.7708 3.37379 12.0012 4.10682C10.2316 4.83986 8.6242 5.91534 7.27147 7.27147C5.91534 8.6242 4.83986 10.2316 4.10682 12.0012C3.37379 13.7708 2.99765 15.6679 3.00001 17.5833C2.99765 19.4988 3.37379 21.3958 4.10682 23.1655C4.83986 24.9351 5.91534 26.5425 7.27147 27.8952C8.6242 29.2514 10.2316 30.3268 12.0012 31.0599C13.7708 31.7929 15.6679 32.169 17.5833 32.1667Z" stroke="#FF284B" stroke-width="5" stroke-linejoin="round"/>
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M17.5832 27.0625C18.0666 27.0625 18.5303 26.8704 18.8722 26.5285C19.214 26.1867 19.4061 25.723 19.4061 25.2395C19.4061 24.7561 19.214 24.2924 18.8722 23.9505C18.5303 23.6087 18.0666 23.4166 17.5832 23.4166C17.0997 23.4166 16.636 23.6087 16.2942 23.9505C15.9523 24.2924 15.7603 24.7561 15.7603 25.2395C15.7603 25.723 15.9523 26.1867 16.2942 26.5285C16.636 26.8704 17.0997 27.0625 17.5832 27.0625Z" fill="#FF284B"/>
                                                    <path d="M17.5835 8.83337V20.5" stroke="#FF284B" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span class="toggle-text" role="button" data-bs-toggle="modal" data-bs-target="#videoModalbook"> How to book </span>
                                            </span>

                                        </div>
                                    @endif
									
									
									
									<div class="product_view_titles">
										<h2>@if(isset($get_final_data['name']) && $get_final_data['name'] != '') {{$get_final_data['name']}} @endif</h2>
									
										<div class="d-flex product-price">
											<div>
												<h3>
                                                    @if($curramt == 0 || $curramt == 00 || $curramt == 00.00 || $curramt == 0.00 || $curramt == 0.0 || $curramt == "")
                                                        Free
                                                    @else
                                                        £{{$curramt}}
                                                    @endif
                                                </h3>

												<?php echo $is_subscription != 0 ? " <span class='sub_interval'> (" . $subscription_interval . ")</span>" : "" ?>
											</div>

											@if($full_cut_price != '')
												<p><del>£{{$full_cut_price}}<del></p>
											@endif    

											@if($sale_perc != '')
												<p>SALE - {{$sale_perc}}%</p>
											@endif
										</div>
									</div>
									
									@if(isset($get_final_data['service_desc']) && $get_final_data['service_desc'] != '')
										<div class="product-service-discription">
											<p>{!! $get_final_data['service_desc'] !!}</p>
										</div>
									@endif
									
									<div class="product_iconn">
										@if(($instagram && $instagram != '') || ($website && $website != ''))
											<p> Find out more info about this business</p>
										@endif
										<div class="image-flag d-flex">
                                            <a @if(isset($sp_id) && $sp_id != '') href="{{url('listing_detail/'.$sp_id)}}"  @else href="#"  @endif target="_blank">
                                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M14.167 0.5V4.625H21.5V21.5H0.5V4.625H7.83301V0.5H14.167ZM0.722656 21.125H21.2773V13.9375H12.9443V16H9.05566V13.9375H0.722656V21.125ZM9.27734 15.625H12.7227V11.875H9.27734V15.625ZM0.722656 13.5625H9.05566V11.5H12.9443V13.5625H21.2773V5H0.722656V13.5625ZM8.05566 4.625H13.9443V0.875H8.05566V4.625Z" stroke="#5F8670"/>
                                                </svg>
                                            </a>
											@if($instagram && $instagram != '')
												<a href="<?php echo str_contains($instagram, '://') ? $instagram : 'https://' . $instagram ?>" target="_blank">
                                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1 11C1 6.28632 1 3.92842 2.46421 2.46421C3.92842 1 6.28526 1 11 1C15.7137 1 18.0716 1 19.5358 2.46421C21 3.92842 21 6.28526 21 11C21 15.7137 21 18.0716 19.5358 19.5358C18.0716 21 15.7147 21 11 21C6.28632 21 3.92842 21 2.46421 19.5358C1 18.0716 1 15.7147 1 11Z" stroke="#5F8670" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M16.7979 5.21053H16.7874M15.7368 11C15.7368 12.2563 15.2378 13.4611 14.3494 14.3495C13.4611 15.2378 12.2563 15.7368 11 15.7368C9.74371 15.7368 8.53887 15.2378 7.65054 14.3495C6.76221 13.4611 6.26315 12.2563 6.26315 11C6.26315 9.74371 6.76221 8.53888 7.65054 7.65055C8.53887 6.76222 9.74371 6.26316 11 6.26316C12.2563 6.26316 13.4611 6.76222 14.3494 7.65055C15.2378 8.53888 15.7368 9.74371 15.7368 11Z" stroke="#5F8670" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
												</a>
											@endif
											@if($website && $website != '')
												<a href="<?php echo str_contains($website, '://') ? $website : 'https://' . $website ?>" target="_blank">
                                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <mask id="path-1-inside-1_48_7" fill="white">
                                                            <path d="M19.4071 18.0935C19.4121 18.0862 19.4194 18.0788 19.4243 18.0714C21.0326 16.1587 22 13.6935 22 11C22 8.30647 21.0326 5.84129 19.4268 3.92857C19.4219 3.92121 19.4145 3.91629 19.4096 3.90893C19.3826 3.87701 19.358 3.84754 19.331 3.81808C19.3212 3.8058 19.3114 3.79598 19.3016 3.78371L19.2009 3.6683L19.1984 3.66585C19.1616 3.62411 19.1223 3.58237 19.0855 3.54062L19.083 3.53817C19.0045 3.45469 18.9259 3.37121 18.8449 3.29018L18.8424 3.28772L18.7246 3.16987L18.7172 3.1625C18.6804 3.12567 18.6435 3.09129 18.6067 3.05692C18.5944 3.04464 18.5821 3.03237 18.5674 3.02009C18.5429 2.99554 18.5183 2.97344 18.4937 2.95134C18.4864 2.94397 18.4766 2.93661 18.4692 2.92679C16.5098 1.10982 13.885 0 11 0C8.11495 0 5.49018 1.10982 3.52835 2.92679C3.52098 2.93415 3.51116 2.94152 3.50379 2.95134C3.47924 2.97344 3.45469 2.99799 3.43013 3.02254C3.41786 3.03482 3.40558 3.0471 3.39085 3.05938C3.35402 3.09375 3.31719 3.13058 3.28036 3.16496L3.27299 3.17232L3.15513 3.29018L3.15268 3.29263C3.07165 3.37366 2.99308 3.45714 2.91451 3.54062L2.91205 3.54308C2.87277 3.58482 2.83594 3.62656 2.79911 3.6683L2.79665 3.67076C2.76228 3.70759 2.7279 3.74687 2.69598 3.78616C2.68616 3.79844 2.67634 3.80826 2.66652 3.82054C2.63951 3.85 2.61496 3.88192 2.58795 3.91138C2.58304 3.91875 2.57567 3.92366 2.57076 3.93103C0.967411 5.84129 0 8.30647 0 11C0 13.6935 0.967411 16.1587 2.57321 18.0714C2.57812 18.0788 2.58549 18.0862 2.5904 18.0935L2.66652 18.1844C2.67634 18.1967 2.68616 18.2065 2.69598 18.2188L2.79665 18.3342C2.79665 18.3366 2.79911 18.3366 2.79911 18.3391C2.83594 18.3808 2.87277 18.4225 2.91205 18.4618L2.91451 18.4643C2.99308 18.5478 3.07165 18.6312 3.15022 18.7123L3.15268 18.7147C3.19196 18.754 3.22879 18.7933 3.26808 18.8301L3.27545 18.8375C3.35647 18.9185 3.43996 18.9971 3.52344 19.0732C5.49018 20.8902 8.11495 22 11 22C13.885 22 16.5098 20.8902 18.4717 19.0732C18.5553 18.9965 18.6372 18.918 18.7172 18.8375L18.7246 18.8301C18.7638 18.7908 18.8031 18.754 18.84 18.7147L18.8424 18.7123C18.9234 18.6312 19.002 18.5478 19.0781 18.4643L19.0806 18.4618C19.1174 18.4201 19.1567 18.3808 19.1935 18.3391C19.1935 18.3366 19.196 18.3366 19.196 18.3342C19.2304 18.2973 19.2647 18.258 19.2967 18.2188C19.3065 18.2065 19.3163 18.1967 19.3261 18.1844C19.3539 18.1548 19.3809 18.1245 19.4071 18.0935ZM19.5078 14.5922C19.169 15.3926 18.7221 16.1342 18.177 16.8069C17.5631 16.2764 16.8919 15.816 16.1759 15.4344C16.4607 14.2828 16.6375 13.0183 16.6842 11.6875H20.2076C20.1339 12.6917 19.8982 13.6665 19.5078 14.5922ZM20.2076 10.3125H16.6842C16.6375 8.9817 16.4607 7.71719 16.1759 6.56562C16.8953 6.18259 17.5656 5.72098 18.177 5.19308C19.3619 6.6515 20.0707 8.43842 20.2076 10.3125ZM14.5922 2.49219C15.567 2.90469 16.4533 3.47433 17.2342 4.19129C16.7806 4.57751 16.2923 4.92107 15.7757 5.21763C15.3902 4.11272 14.8967 3.15268 14.3221 2.38415C14.4129 2.41853 14.5038 2.45536 14.5922 2.49219ZM12.3676 19.6944C12.1417 19.8712 11.9158 20.0063 11.6875 20.0971V15.5424C12.6618 15.6104 13.6198 15.8273 14.5283 16.1857C14.3246 16.7897 14.0888 17.3471 13.8163 17.8504C13.3891 18.646 12.8882 19.2819 12.3676 19.6944ZM13.8163 4.14955C14.0864 4.65536 14.3246 5.21272 14.5283 5.81429C13.6198 6.17266 12.6618 6.38962 11.6875 6.45759V1.90536C11.9134 1.99621 12.1417 2.12879 12.3676 2.30804C12.8882 2.71808 13.3891 3.35402 13.8163 4.14955ZM11.6875 14.165V11.6875H15.3092C15.2699 12.7728 15.1348 13.8261 14.9089 14.8254L14.9016 14.8549C13.8711 14.4642 12.7875 14.2315 11.6875 14.165ZM11.6875 10.3125V7.83504C12.8121 7.76629 13.8924 7.52812 14.9016 7.14509L14.9089 7.17455C15.1348 8.17388 15.2699 9.22478 15.3092 10.3125H11.6875ZM10.3125 11.6875V14.165C9.18795 14.2337 8.10759 14.4719 7.09844 14.8549L7.09107 14.8254C6.86518 13.8261 6.73013 12.7752 6.69085 11.6875H10.3125ZM6.69085 10.3125C6.73013 9.22723 6.86518 8.17388 7.09107 7.17455L7.09844 7.14509C8.10759 7.52812 9.18549 7.76629 10.3125 7.83504V10.3125H6.69085ZM10.3125 15.5424V20.0946C10.0866 20.0038 9.85826 19.8712 9.63237 19.692C9.11183 19.2819 8.60848 18.6435 8.18125 17.848C7.91116 17.3422 7.67299 16.7848 7.4692 16.1833C8.38259 15.8248 9.33281 15.6112 10.3125 15.5424ZM10.3125 6.45759C9.33824 6.38962 8.38015 6.17266 7.47165 5.81429C7.67545 5.21027 7.91116 4.6529 8.18371 4.14955C8.61094 3.35402 9.11183 2.71562 9.63482 2.30558C9.86071 2.12879 10.0866 1.99375 10.315 1.9029V6.45759H10.3125ZM7.40781 2.49219C7.49866 2.45536 7.58705 2.41853 7.6779 2.38415C7.10335 3.15268 6.60982 4.11272 6.22433 5.21763C5.70871 4.92299 5.22009 4.57924 4.76585 4.19129C5.54665 3.47433 6.43304 2.90469 7.40781 2.49219ZM2.49219 7.40781C2.83103 6.60737 3.2779 5.86585 3.82299 5.19308C4.43437 5.72098 5.10469 6.18259 5.82411 6.56562C5.53929 7.71719 5.3625 8.9817 5.31585 10.3125H1.79241C1.86607 9.30826 2.10179 8.33348 2.49219 7.40781ZM1.79241 11.6875H5.31585C5.3625 13.0183 5.53929 14.2828 5.82411 15.4344C5.10807 15.816 4.43687 16.2764 3.82299 16.8069C2.63811 15.3485 1.92934 13.5616 1.79241 11.6875ZM7.40781 19.5078C6.43304 19.0953 5.54665 18.5257 4.76585 17.8087C5.22009 17.4208 5.70871 17.0795 6.22433 16.7824C6.60982 17.8873 7.10335 18.8473 7.6779 19.6158C7.58705 19.5815 7.49621 19.5446 7.40781 19.5078ZM14.5922 19.5078C14.5013 19.5446 14.4129 19.5815 14.3221 19.6158C14.8967 18.8473 15.3902 17.8873 15.7757 16.7824C16.2913 17.077 16.7799 17.4208 17.2342 17.8087C16.4577 18.5227 15.5639 19.0975 14.5922 19.5078Z"/>
                                                        </mask>
                                                        <path d="M19.4071 18.0935C19.4121 18.0862 19.4194 18.0788 19.4243 18.0714C21.0326 16.1587 22 13.6935 22 11C22 8.30647 21.0326 5.84129 19.4268 3.92857C19.4219 3.92121 19.4145 3.91629 19.4096 3.90893C19.3826 3.87701 19.358 3.84754 19.331 3.81808C19.3212 3.8058 19.3114 3.79598 19.3016 3.78371L19.2009 3.6683L19.1984 3.66585C19.1616 3.62411 19.1223 3.58237 19.0855 3.54062L19.083 3.53817C19.0045 3.45469 18.9259 3.37121 18.8449 3.29018L18.8424 3.28772L18.7246 3.16987L18.7172 3.1625C18.6804 3.12567 18.6435 3.09129 18.6067 3.05692C18.5944 3.04464 18.5821 3.03237 18.5674 3.02009C18.5429 2.99554 18.5183 2.97344 18.4937 2.95134C18.4864 2.94397 18.4766 2.93661 18.4692 2.92679C16.5098 1.10982 13.885 0 11 0C8.11495 0 5.49018 1.10982 3.52835 2.92679C3.52098 2.93415 3.51116 2.94152 3.50379 2.95134C3.47924 2.97344 3.45469 2.99799 3.43013 3.02254C3.41786 3.03482 3.40558 3.0471 3.39085 3.05938C3.35402 3.09375 3.31719 3.13058 3.28036 3.16496L3.27299 3.17232L3.15513 3.29018L3.15268 3.29263C3.07165 3.37366 2.99308 3.45714 2.91451 3.54062L2.91205 3.54308C2.87277 3.58482 2.83594 3.62656 2.79911 3.6683L2.79665 3.67076C2.76228 3.70759 2.7279 3.74687 2.69598 3.78616C2.68616 3.79844 2.67634 3.80826 2.66652 3.82054C2.63951 3.85 2.61496 3.88192 2.58795 3.91138C2.58304 3.91875 2.57567 3.92366 2.57076 3.93103C0.967411 5.84129 0 8.30647 0 11C0 13.6935 0.967411 16.1587 2.57321 18.0714C2.57812 18.0788 2.58549 18.0862 2.5904 18.0935L2.66652 18.1844C2.67634 18.1967 2.68616 18.2065 2.69598 18.2188L2.79665 18.3342C2.79665 18.3366 2.79911 18.3366 2.79911 18.3391C2.83594 18.3808 2.87277 18.4225 2.91205 18.4618L2.91451 18.4643C2.99308 18.5478 3.07165 18.6312 3.15022 18.7123L3.15268 18.7147C3.19196 18.754 3.22879 18.7933 3.26808 18.8301L3.27545 18.8375C3.35647 18.9185 3.43996 18.9971 3.52344 19.0732C5.49018 20.8902 8.11495 22 11 22C13.885 22 16.5098 20.8902 18.4717 19.0732C18.5553 18.9965 18.6372 18.918 18.7172 18.8375L18.7246 18.8301C18.7638 18.7908 18.8031 18.754 18.84 18.7147L18.8424 18.7123C18.9234 18.6312 19.002 18.5478 19.0781 18.4643L19.0806 18.4618C19.1174 18.4201 19.1567 18.3808 19.1935 18.3391C19.1935 18.3366 19.196 18.3366 19.196 18.3342C19.2304 18.2973 19.2647 18.258 19.2967 18.2188C19.3065 18.2065 19.3163 18.1967 19.3261 18.1844C19.3539 18.1548 19.3809 18.1245 19.4071 18.0935ZM19.5078 14.5922C19.169 15.3926 18.7221 16.1342 18.177 16.8069C17.5631 16.2764 16.8919 15.816 16.1759 15.4344C16.4607 14.2828 16.6375 13.0183 16.6842 11.6875H20.2076C20.1339 12.6917 19.8982 13.6665 19.5078 14.5922ZM20.2076 10.3125H16.6842C16.6375 8.9817 16.4607 7.71719 16.1759 6.56562C16.8953 6.18259 17.5656 5.72098 18.177 5.19308C19.3619 6.6515 20.0707 8.43842 20.2076 10.3125ZM14.5922 2.49219C15.567 2.90469 16.4533 3.47433 17.2342 4.19129C16.7806 4.57751 16.2923 4.92107 15.7757 5.21763C15.3902 4.11272 14.8967 3.15268 14.3221 2.38415C14.4129 2.41853 14.5038 2.45536 14.5922 2.49219ZM12.3676 19.6944C12.1417 19.8712 11.9158 20.0063 11.6875 20.0971V15.5424C12.6618 15.6104 13.6198 15.8273 14.5283 16.1857C14.3246 16.7897 14.0888 17.3471 13.8163 17.8504C13.3891 18.646 12.8882 19.2819 12.3676 19.6944ZM13.8163 4.14955C14.0864 4.65536 14.3246 5.21272 14.5283 5.81429C13.6198 6.17266 12.6618 6.38962 11.6875 6.45759V1.90536C11.9134 1.99621 12.1417 2.12879 12.3676 2.30804C12.8882 2.71808 13.3891 3.35402 13.8163 4.14955ZM11.6875 14.165V11.6875H15.3092C15.2699 12.7728 15.1348 13.8261 14.9089 14.8254L14.9016 14.8549C13.8711 14.4642 12.7875 14.2315 11.6875 14.165ZM11.6875 10.3125V7.83504C12.8121 7.76629 13.8924 7.52812 14.9016 7.14509L14.9089 7.17455C15.1348 8.17388 15.2699 9.22478 15.3092 10.3125H11.6875ZM10.3125 11.6875V14.165C9.18795 14.2337 8.10759 14.4719 7.09844 14.8549L7.09107 14.8254C6.86518 13.8261 6.73013 12.7752 6.69085 11.6875H10.3125ZM6.69085 10.3125C6.73013 9.22723 6.86518 8.17388 7.09107 7.17455L7.09844 7.14509C8.10759 7.52812 9.18549 7.76629 10.3125 7.83504V10.3125H6.69085ZM10.3125 15.5424V20.0946C10.0866 20.0038 9.85826 19.8712 9.63237 19.692C9.11183 19.2819 8.60848 18.6435 8.18125 17.848C7.91116 17.3422 7.67299 16.7848 7.4692 16.1833C8.38259 15.8248 9.33281 15.6112 10.3125 15.5424ZM10.3125 6.45759C9.33824 6.38962 8.38015 6.17266 7.47165 5.81429C7.67545 5.21027 7.91116 4.6529 8.18371 4.14955C8.61094 3.35402 9.11183 2.71562 9.63482 2.30558C9.86071 2.12879 10.0866 1.99375 10.315 1.9029V6.45759H10.3125ZM7.40781 2.49219C7.49866 2.45536 7.58705 2.41853 7.6779 2.38415C7.10335 3.15268 6.60982 4.11272 6.22433 5.21763C5.70871 4.92299 5.22009 4.57924 4.76585 4.19129C5.54665 3.47433 6.43304 2.90469 7.40781 2.49219ZM2.49219 7.40781C2.83103 6.60737 3.2779 5.86585 3.82299 5.19308C4.43437 5.72098 5.10469 6.18259 5.82411 6.56562C5.53929 7.71719 5.3625 8.9817 5.31585 10.3125H1.79241C1.86607 9.30826 2.10179 8.33348 2.49219 7.40781ZM1.79241 11.6875H5.31585C5.3625 13.0183 5.53929 14.2828 5.82411 15.4344C5.10807 15.816 4.43687 16.2764 3.82299 16.8069C2.63811 15.3485 1.92934 13.5616 1.79241 11.6875ZM7.40781 19.5078C6.43304 19.0953 5.54665 18.5257 4.76585 17.8087C5.22009 17.4208 5.70871 17.0795 6.22433 16.7824C6.60982 17.8873 7.10335 18.8473 7.6779 19.6158C7.58705 19.5815 7.49621 19.5446 7.40781 19.5078ZM14.5922 19.5078C14.5013 19.5446 14.4129 19.5815 14.3221 19.6158C14.8967 18.8473 15.3902 17.8873 15.7757 16.7824C16.2913 17.077 16.7799 17.4208 17.2342 17.8087C16.4577 18.5227 15.5639 19.0975 14.5922 19.5078Z" fill="white" stroke="#5F8670" stroke-width="2" mask="url(#path-1-inside-1_48_7)"/>
                                                    </svg>
											    </a>
											@endif
										</div>
									</div>                        
                                    <?php if ($company_pay_for_category == 1 && isset($get_final_data['service__cat']) && !empty($get_final_data['service__cat'])) : ?>

                                        <?php if (count(array_intersect(explode(',', $get_final_data['service__cat']), $company_category)) > 0) : ?>

                                            <div class="Product_buy_now">
                                                <a class="buy_now_p" href="javascript:void(0)" onclick='pay_now(<?php echo $key ?>, "strue", <?php echo $curramt; ?>, <?php echo $ser_status; ?>, `<?php echo $get_final_data["name"] ?>`, <?php echo $sp_id ?>, `<?php echo $get_final_data["service_type"] ?>`, `<?php echo $calendar_sync ?>`, `<?php echo $is_subscription ?>`)'>
                                                    <img src="{{ url('image/buy_now.svg') }}">
                                                    <span class="exspanw"><?php echo $is_subscription != 0 ? "Order Now" : "Order Now" ?></span>
                                                </a>
                                                <div class="wishlist <?php echo check_wishlist_class($partner_id, $key); ?>">
                                                    <a href="{{ url('add-wishlist').'/'.$partner_id.'/'.$key}}">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </a>
                                                </div>
                                            </div>

                                        <?php else: ?>
                                    
                                            <div class="Product_buy_now">
                                                <a class="buy_now_p" href="javascript:void(0)" style="background-color: #979797;cursor: no-drop;">
                                                    <span class="exspanw"><?php echo $is_subscription != 0 ? "Not included in your wellness allowance!" : "Not included in your wellness allowance!" ?></span>
                                                </a>
                                                <div class="wishlist">
                                                    <a href="javascript:void(0)" style="background-color: #e3e3e3;cursor: no-drop;"><i class="fa-regular fa-heart"></i></a>
                                                </div>
                                            </div>

                                        <?php endif; ?>


                                    <?php else: ?>  

                                        <div class="Product_buy_now">
                                            <a class="buy_now_p" href="javascript:void(0)" onclick='pay_now(<?php echo $key ?>, "strue", <?php echo $curramt; ?>, <?php echo $ser_status; ?>, `<?php echo $get_final_data["name"] ?>`, <?php echo $sp_id ?>, `<?php echo $get_final_data["service_type"] ?>`, `<?php echo $calendar_sync ?>`, `<?php echo $is_subscription ?>`)'>
                                                <img src="{{ url('image/buy_now.svg') }}">
                                                <span class="exspanw"><?php echo $is_subscription != 0 ? "Order Now" : "Order Now" ?></span>
                                            </a>
                                            <div class="wishlist <?php echo check_wishlist_class($partner_id, $key); ?>">
                                                <a href="{{ url('add-wishlist').'/'.$partner_id.'/'.$key}}">
                                                    <i class="fa-regular fa-heart"></i>
                                                </a>
                                            </div>
                                        </div>
                                        
                                    <?php endif; ?>


									<div class="Product_acc">
										<div class="accordion" id="accordionExample">

											<!-- Product Overview -->
											<div class="accordion-item">
												<h2 class="accordion-header" id="headingOne">
													<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
														Product Overview Description
													</button>
												</h2>
												<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
													<div class="accordion-body">
														@if(isset($get_final_data['detail_feature']) && $get_final_data['detail_feature'] != '') 
															{!! $get_final_data['detail_feature'] !!} 
														@elseif(isset($get_final_data['service_desc']) && $get_final_data['service_desc'] != '')  
															{!! $get_final_data['service_desc'] !!}
                                                        @else   
                                                            No Description Found!
														@endif
													</div>
												</div>
											</div>

											<!-- Refunds -->
											@if(isset($get_final_data['refund']) && $get_final_data['refund'] != '')
												<div class="accordion-item">
													<h2 class="accordion-header" id="headingTwo">
														<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
															Refunds
														</button>
													</h2>
													<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
														<div class="accordion-body">
															@if(isset($get_final_data['refund']) && $get_final_data['refund'] != '') {!! $get_final_data['refund'] !!} @endif
														</div>
													</div>
												</div>
											@endif
											<!-- Shipping & Returns -->
											@if(isset($get_final_data['service_type']) && $get_final_data['service_type'] == 'option4')
                                                @if(isset($get_final_data['product_form']) && $get_final_data['product_form'] == 'physical')
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header" id="headingThree">
                                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                                Shipping & Returns
                                                            </button>
                                                        </h2>
                                                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                                            <div class="accordion-body">
                                                                @if(isset($get_final_data['shipping_return']) && $get_final_data['shipping_return'] != '') {!! $get_final_data['shipping_return'] !!} @endif

                                                                @if( (isset($get_final_data['shipping_minimum_days']) && $get_final_data['shipping_minimum_days'] != '') || (isset($get_final_data['shipping_maximum_days']) && $get_final_data['shipping_maximum_days'] != '') )
                                                                    <div class="s-r-block mt-3">
                                                                        <div class="shipping-block c-bb">
                                                                            <div class="s-r-icon">
                                                                                <img src="{{ url('/assets/Kandor_images/calendar.svg') }}" alt="calendar">
                                                                            </div>
                                                                            <div class="s-r-time">
                                                                                <label> Delivery Time</label>
                                                                                <p>
                                                                                    @if(isset($get_final_data['shipping_minimum_days']) && $get_final_data['shipping_minimum_days'] != '')
                                                                                        {{$get_final_data['shipping_minimum_days']}}
                                                                                    @endif

                                                                                    @if(isset($get_final_data['shipping_maximum_days']) && $get_final_data['shipping_maximum_days'] != '')
                                                                                        - {{$get_final_data['shipping_maximum_days']}}
                                                                                    @endif
                                                                                    
                                                                                    Working Days
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="Estimated-block c-bb">
                                                                            <div class="s-r-icon">
                                                                                <img src="{{ url('/assets/Kandor_images/truck.svg') }}" alt="truck">
                                                                            </div>
                                                                            <div class="s-r-time">
                                                                                <label>Estimated Arrival</label>
                                                                                <p>
                                                                                    @if(isset($get_final_data['shipping_minimum_days']) && $get_final_data['shipping_minimum_days'] != '')
                                                                                        {{ date('d M', strtotime('+' . $get_final_data['shipping_minimum_days'] . ' days', time())) }}
                                                                                    @endif 

                                                                                    @if(isset($get_final_data['shipping_maximum_days']) && $get_final_data['shipping_maximum_days'] != '')
                                                                                        - {{ date('d M', strtotime('+' . $get_final_data['shipping_maximum_days'] . ' days', time())) }}
                                                                                    @endif 
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
											@endif

											<!-- Purchase Information -->
											@if(isset($get_final_data['purchase_info']) && $get_final_data['purchase_info'] != '')
												<div class="accordion-item">
													<h2 class="accordion-header" id="headingFour">
														<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
															Purchase Information
														</button>
													</h2>
													<div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
														<div class="accordion-body">
															@if(isset($get_final_data['purchase_info']) && $get_final_data['purchase_info'] != '') {!! $get_final_data['purchase_info'] !!} @endif
														</div>
													</div>
												</div>
											@endif
											
											
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
       
        <!--=========================================slider review================================================-->

        @if ($get_all_google_reviews)
            @if (count($get_all_google_reviews['relevant']['reviews_relevant']) > 0)
                <div class="kandor_review_section">	
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="p-head">
                                    <h2>Rating & Reviews</h2>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="rating-flex">
                                    <div class="rating-left">
                                        <div class="ratings-tabs">
                                            <div class="rating-head">
                                                <p><span class="rate_number">{{$get_all_google_reviews['relevant']['rating_relevant']}}</span>/ 5</p>
                                                <div class="from-rating">
                                                    <span>
                                                        <img class="google_img" src="{{ url('image/google.svg') }}">
                                                    </span>
                                                    <span>(From {{$get_all_google_reviews['relevant']['user_ratings_total_relevant']}} Reviews)</span>
                                                    <!--<span class="d-flex justify-content-center last_five">Last 5 google reviews</span>-->
                                                </div>
                                            </div>
                                            <div class="rating-tab">
                                                <div class="tab">
                                                    <button class="tablinks active" onclick="openTabs(event, 'Relevant')">Most relevant</button>
                                                    <button class="tablinks" onclick="openTabs(event, 'Newest')">Newest</button>
                                                    <button class="tablinks" onclick="openTabs(event, 'Highest')">Highest rating</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="ratings-block">
                                    <!-- Tab content -->
                                    <div id="Relevant" class="tabcontent" style="display: block">
                                        @if(count($get_all_google_reviews['relevant']['reviews_relevant']) > 0)    
                                            <div id="carousel" class="owl-carousel rate-carusel">
                                                @foreach($get_all_google_reviews['relevant']['reviews_relevant'] as $review)
                                                    <div class="card custom_cards">
                                                        <div class="card-img-name">
                                                            <!--<img src="{{$review['profile_photo_url']}}">-->
                                                            <div class="star_name">
                                                                <h5>{{$review['author_name']}}</h5>
                                                                <div class="rating-time">
                                                                    <i data-star="{{$review['rating']}}"></i>
                                                                    <div class="date"><span> <?php echo date('d F, y', $review['time']) ?> </span></div>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                        <p>{{$review['text']}}</p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <div id="Newest" class="tabcontent">
                                        @if(count($get_all_google_reviews['newest']['reviews']) > 0) 
                                            <div id="carousel_new" class="owl-carousel rate-carusel">
                                                @foreach($get_all_google_reviews['newest']['reviews'] as $review)
                                                    <div class="card custom_cards">
                                                        <div class="card-img-name">
                                                            <!--<img src="{{$review['profile_photo_url']}}">-->
                                                            <div class="star_name">
                                                                <h5>{{$review['author_name']}}</h5>
                                                                <div class="rating-time">
                                                                    <i data-star="{{$review['rating']}}"></i>
                                                                    <div class="date"><span> <?php echo date('d F, y', $review['time']) ?> </span></div>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                        <p>{{$review['text']}}</p>
                                                    </div>
                                                @endforeach
                                            </div>  
                                        @endif 
                                    </div>

                                    <div id="Highest" class="tabcontent">
                                        @if(count($get_all_google_reviews['highest']['reviews_highest']) > 0) 
                                            <div id="carousel_high" class="owl-carousel rate-carusel">  
                                                @foreach($get_all_google_reviews['highest']['reviews_highest'] as $review)
                                                    <div class="card custom_cards">
                                                        <div class="card-img-name">
                                                            <!--<img src="{{$review['profile_photo_url']}}">-->
                                                            <div class="star_name">
                                                                <h5>{{$review['author_name']}}</h5>
                                                                <div class="rating-time">
                                                                    <i data-star="{{$review['rating']}}"></i>
                                                                    <div class="date"><span> <?php echo date('d F, y', $review['time']) ?> </span></div>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                        <p>{{$review['text']}}</p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                </div>

                                
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif
		
        @if(count($more_experience) > 0)
            <div class="other-products">
                <div class="container">
                    <div class="row">
                        <div class="experience">
                            <h2 class="text-capitalize">More @if(isset($get_final_data['business_company_category']) && $get_final_data['business_company_category'] != '') {{$get_final_data['business_company_category']}} @endif Experiences</h2>
                        </div>
                        <div class="mind-experience-carosuel">
                            <div class="owl-carousel">
                                @foreach($more_experience as $key => $value)
                                    <?php
                                        $service_product_gender_type = '';
                                        if(isset($value['gender_type']) && $value['gender_type'] != 'no-preference' && $value['gender_type'] != ''){
                                            $service_product_gender_type = $value['gender_type'];
                                        }
                                    ?>
                                    <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>
                                        <div class="item">
                                            <div class="listing-card" onclick="save_his_prod_ser('product_service', <?php echo $sp_id ?>, <?php echo $key ?>, 'non_rec')">
                                                <a class="clients_details_new" style="text-decoration: none;" href="{{ $value['detail_url'] }}">
                                                    <div class="product-item-category" style="background:<?php echo get_list_card_bg($value['business_company_category_id'])['list_card_color'] ?>">
                                                        <div class="product-category-image" style="background: #fff;">
                                                            <img class="product-category-inner-image" src="{{ $value['image'] }}">
                                                        </div>
                                                        <div class="product-category-content">
                                                            <p class="business_category">{{ $value['business_company_category'] }}</p>
                                                            <h3 class="product-category-heading">{{ $value['service_name'] }}</h3>
                                                            <p>{{ $value['service_description'] }}</p>
                                                            <span class="product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        
                                    <?php endif; ?>     
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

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

    <!-- Video Modal Start onclick -->
    <div class="modal fade video-modal" id="videoModalbook" tabindex="-1" aria-hidden="true">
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

<script>
	function openTabs(evt, tabsName) {
	  // Declare all variables
	  var i, tabcontent, tablinks;

	  // Get all elements with class="tabcontent" and hide them
	  tabcontent = document.getElementsByClassName("tabcontent");
	  for (i = 0; i < tabcontent.length; i++) {
		tabcontent[i].style.display = "none";
	  }

	  // Get all elements with class="tablinks" and remove the class "active"
	  tablinks = document.getElementsByClassName("tablinks");
	  for (i = 0; i < tablinks.length; i++) {
		tablinks[i].className = tablinks[i].className.replace(" active", "");
	  }

	  // Show the current tab, and add an "active" class to the button that opened the tab
	  document.getElementById(tabsName).style.display = "block";
	  evt.currentTarget.className += " active";
	}
</script>	

<script>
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

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif

    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif

    function pay_now(id, strue, amt, status, service_name, sp_id, option, calendar, subscription) {

        var profile_exist = <?php echo $profile_exist ?>;
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var yyyy = today.getFullYear();
        today = yyyy + '-' + mm + '-' + dd;
        var currsymbolchar = '£';

        $("#service_id").val(id)
        $("#sp_id").val(sp_id)
        $("#serivebook").val(strue)
        $("#serivecost").val(amt)
        $("#serivestatus").val(status)
        $("#service_amount").val(amt)
        $("#servicecat_status").val(status)
        $("#service_currency").val(currsymbolchar)
        $("#selected_date").val(today)
        $("#bookingservice_name").val(service_name)
        $("#is_subscription").val(subscription)

        var get_address_key = $('#current_selected_address_key').val();

        var option = option;
        var calendar = calendar;

        var is_recommended = '{{$is_recommended}}';
        var is_default_recommended = '{{$is_default_recommended}}';
        var rec = '{{$rec}}';
        var def_rec = '{{$def_rec}}';
        var pil = '{{$pil}}';
        var mo = '{{$mo}}';


        // if(is_recommended == 'yes'){
        //     var calenderurl = `{{ url('calendar_view') }}` + `?rec=` + rec + `&pil=` + pil + `&mo=` + mo;
        //     var directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar + `&rec=` + rec + `&pil=` + pil + `&mo=` + mo;
        // }else{
        //     var calenderurl = `{{ url('calendar_view') }}`;
        //     var directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar;
        // }


        // if(is_default_recommended == 'yes'){
        //     var calenderurl = `{{ url('calendar_view') }}` + `?def_rec=` + def_rec + `&mo=` + mo;
        //     var directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar + `&def_rec=` + def_rec + `&mo=` + mo;
        // }else{
        //     var calenderurl = `{{ url('calendar_view') }}`;
        //     var directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar;
        // }



        // if (get_address_key != '') {

        //     if(is_recommended == 'yes'){
        //         directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&lockey=` + get_address_key + `&currency=` + currsymbolchar + `&rec=` + rec + `&pil=` + pil + `&mo=` + mo;
        //         calenderurl = `{{ url('calendar_view') }}` + `?lockey=` + get_address_key + `&rec=` + rec + `&pil=` + pil + `&mo=` + mo;
        //     }else{
        //         directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&lockey=` + get_address_key + `&currency=` + currsymbolchar;
        //         calenderurl = `{{ url('calendar_view') }}` + `?lockey=` + get_address_key;
        //     }


        //     if(is_default_recommended == 'yes'){
        //         directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&lockey=` + get_address_key + `&currency=` + currsymbolchar + `&def_rec=` + def_rec + `&mo=` + mo;
        //         calenderurl = `{{ url('calendar_view') }}` + `?lockey=` + get_address_key + `&def_rec=` + def_rec + `&mo=` + mo;
        //     }else{
        //         directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&lockey=` + get_address_key + `&currency=` + currsymbolchar;
        //         calenderurl = `{{ url('calendar_view') }}` + `?lockey=` + get_address_key;
        //     }


        // } else {

        //     if(is_recommended == 'yes'){
        //         directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar + `&rec=` + rec + `&pil=` + pil + `&mo=` + mo;
        //         calenderurl = `{{ url('calendar_view') }}` + `?rec=` + rec + `&pil=` + pil + `&mo=` + mo;
        //     }else{
        //         directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar;
        //         calenderurl = `{{ url('calendar_view') }}`;
        //     }


        //     if(is_default_recommended == 'yes'){
        //         directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar + `&def_rec=` + def_rec + `&mo=` + mo;
        //         calenderurl = `{{ url('calendar_view') }}` + `?def_rec=` + def_rec + `&mo=` + mo;
        //     }else{
        //         directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar;
        //         calenderurl = `{{ url('calendar_view') }}`;
        //     }

        // }



        let calenderurl = `{{ url('calendar_view') }}`;
        let directcheckouturl = `{{ url('checkout') }}/direct?date=${today}&sp=${sp_id}&key=${id}&currency=${currsymbolchar}`;
        let params = new URLSearchParams();

        if (get_address_key) {
            params.append('lockey', get_address_key);
        }

        if (is_recommended === 'yes') {
            params.append('rec', rec);
            params.append('pil', pil);
            params.append('mo', mo);
        }

        if (is_default_recommended === 'yes') {
            params.append('def_rec', def_rec);
            params.append('mo', mo);
        }

        // Append parameters if any exist
        let paramString = params.toString();
        if (paramString) {
            calenderurl += `?${paramString}`;
            directcheckouturl += `&${paramString}`;
        }



        // console.log(directcheckouturl, calenderurl);
        // return false;


        if (status == true) {
            if (option == 'option1' || option == 'option2') {
                if (calendar == 'sync') {
                    if (subscription == 0) {
                        $('#payForm').attr('action', calenderurl)
                        $('#payForm').submit();
                    } else {
                        $('#payForm').attr('action', directcheckouturl);
                        $('#payForm').submit();
                    }
                } else {
                    $('#payForm').attr('action', directcheckouturl);
                    $('#payForm').submit();
                }
            }
        } else if (status == false) {
            if (profile_exist == 1) {
                window.location.href = `{{ url('homenew') }}`;
            } else {
                $('#payForm').attr('action', directcheckouturl);
                $('#payForm').submit();
            }
        }
    }
</script>

<script>
    const carouselIds = ['#carousel', '#carousel_new', '#carousel_high'];

    carouselIds.forEach(id => {
        $(id).owlCarousel({
            autoplay: false,
            rewind: true,
            responsiveClass: true,
            autoHeight: false,
            autoplayTimeout: 7000,
            smartSpeed: 800,
            loop: true,
            nav: true,
            dots: true,
            navText: [
                "<i class='fa-solid fa-arrow-left'></i>",
                "<i class='fa-solid fa-arrow-right'></i>"
            ],
            responsive: {
                0: {
                    items: 1
                },

                600: {
                    items: 1
                },

                1024: {
                    items: 1
                },

                1366: {
                    items: 1
                }
            }
        });
    });
</script>
<script>
$(document).ready(function() {
    $(".content-carousel").each(function() {
        let $carouselContainer = $(this);
        let $carousel = $carouselContainer.find(".owl-carousel");

			$carousel.owlCarousel({
				items: 1,
				margin: 60,
				autoplay: false,
				autoWidth: false, 

				loop: @if($total_images > 1) true @else false @endif,
				dots: @if($total_images > 1) true @else false @endif,
                center: true, 
				responsive: {
                1366: {
                    autoWidth: true ,
                    items: 1
                },
				 1025: {
						autoWidth: true ,
                        items: 1
					},
                600: {
                        items: 1
					},
                0: {
                        items: 1
					},
				},
                
			});

        let dotcount = 1;
        $carouselContainer.find('.owl-dot').each(function() {
            $(this).addClass('dotnumber' + dotcount);
            $(this).attr('data-info', dotcount);
            dotcount++;
        });

        let slidecount = 1;
        $carouselContainer.find('.owl-item').not('.cloned').each(function() {
            $(this).addClass('slidenumber' + slidecount);
            slidecount++;
        });

        let thumbContainer = $("<div class='owl-thumbnail-dots'></div>");
        $carouselContainer.find('.owl-dots').after(thumbContainer);

        $carouselContainer.find('.owl-dot').each(function() {
            let grab = $(this).data('info');
            let slidegrab = $carouselContainer.find('.slidenumber' + grab + ' img').attr('src');
            
            let thumbDot = $("<div class='thumbnail-dot'></div>")
                .css("background-image", "url(" + slidegrab + ")")
                .attr("data-slide", grab);

            thumbContainer.append(thumbDot);
        });

        function updateActiveThumbnail(event) {
            let currentIndex = (event.item.index - event.relatedTarget._clones.length / 2 + 1) % event.item.count;
            if (currentIndex < 1) {
                currentIndex = 1;
            }
            $carouselContainer.find(".thumbnail-dot, .owl-dot").removeClass('active');
            $carouselContainer.find(".thumbnail-dot[data-slide='" + currentIndex + "'], .owl-dot[data-info='" + currentIndex + "']").addClass("active");
        }

        $carousel.on('changed.owl.carousel', function(event) {
            updateActiveThumbnail(event);
        });

        $carouselContainer.find('.thumbnail-dot, .owl-dot').click(function() {
            let index = $(this).attr('data-slide') || $(this).attr('data-info');
            $carousel.trigger('to.owl.carousel', [index - 1, 300]);
            $carouselContainer.find(".thumbnail-dot, .owl-dot").removeClass("active");
            $carouselContainer.find(".thumbnail-dot[data-slide='" + index + "'], .owl-dot[data-info='" + index + "']").addClass("active");
        });

        setTimeout(function () {
            $carouselContainer.find(".thumbnail-dot, .owl-dot").removeClass("active");
            $carouselContainer.find(".thumbnail-dot[data-slide='1'], .owl-dot[data-info='1']").addClass("active");
        }, 500);
    });
});
</script>

<script>
    $(document).ready(function() {
        $(".mind-experience-carosuel .owl-carousel").owlCarousel({
            autoplay: false,
			loop:false,
			margin: 15,
            rewind: false, // Use rewind instead of loop if needed
            responsiveClass: true,
            autoHeight: true,
            autoplayTimeout: 7000,
            smartSpeed: 800,
            nav: true,
            dots: true,
            navText: [
                "",
                ""
            ],
            responsive: {
                0: {
                    items: 1.2
                },
                600: {
                    items: 2
                },
                1024: {
                    items: 4
                },
                1366: {
                    items: 5
                }
            }
        });
    });
</script>

<!--=========================================Will be move form there=================================================-->
