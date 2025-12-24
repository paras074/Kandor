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
    ?>

    <script src="https://code.jquery.com/jquery-1.10.2.min.js" type="text/javascript"></script>

    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}&callback=initAutocomplete&libraries=places&v=weekly" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- ======================= new AI response start ======================= -->

    <!-- ======== by default show london address in map start ==========  -->
    <?php
        $latitude = 51.5074; // Latitude for London
        $longitude = -0.1278; // Longitude for London
    ?>
    <script>
        var map;
        $(document).ready(function() {
            initMap();
        });
        function initMap() {
            var lat = '<?php echo $latitude; ?>';
            var lng = '<?php echo $longitude; ?>';
            var mapOptions = {
                center: new google.maps.LatLng(lat, lng),
                zoom: 11,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            };
            map = new google.maps.Map(document.getElementById("map-canvas"), mapOptions);
        }
    </script>
   <!-- ======== by default show london address in map end ==========  -->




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
    </form>

  

    <section class="overall_search overall_search_result_data" style="display: none;">
        <div class="container next-ext">
            <div class="row">
                <div class="col-lg-12 search_text_for_mobile">

                </div>
                <div class="col-lg-3 new-mob-col">	

				
                    <div class="f32cce5e38 f9aba2041d">
                        <div class="mobile-left-right">
                            <h2 class="eb73dc0c10">Sort By:</h2>
                            <div class="sort_dv sort_dvkandor">
                                <select class="cstmselectKandor" name="" id="priceSort">
                                    <option value="" selected>Sort</option>
                                    <option value="price_lh">Price (low to high)</option>
                                    <option value="price_hl">Price (high to low)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="top-filer-section mobile-view" id="targetDiv">
                            <div class="filter-sec">
                                <button id="filter_button" class="all-filter-tab">
                                    <span class="mobile-filter">Filter</span>
                                </button>
                            </div>
                        </div>
                    </div>
		
                    <div class="desktop-view parent-sticky" id="top-left-pnal">

                        <button id="filter_close_button" type="button" class="all-filter-tab_close">
                            <i class="fa fa-times"></i>
                            <span class="mobiles_filter">Close Filter</span>
                        </button>



                        <div id="filters-sidebar" class="f84c31c3f2 filters-sidebar-desktop">
                            <div id="filter_group_popular" class="d3fbb49541" >

                               
                                <div class="cstm_kandor_range">
                                    <div class="custom-search-add">
                                        <h3 class="ad3c4dc079">Enter Address</h3>
                                        <form class="right-side-cstm-f-s" action="#" method="GET">
                                            
                                            <div class="lft_form_cstm_filed">
                                                <div class="lft-category-form-group">
                                                    <div class="lft-category-location">
                                                        <a href="javascript:void(0)" id="curr-loc-ai__old" onclick="getLocation('normal_search_ai_cl')"><i class="fas fa-map-marker-alt"></i> </a>
                                                        <input type="text" id="keywords" class="main__address category_list_control search_text normal_search_ai_cl keywords_class_ai keywords_class_auto_google pac-target-input" required="" name="keyword" placeholder="Enter Postcode" value="" autocomplete="off" onkeyup="check_filled_or_not()">
                                                    </div>
                                                </div>
                                                <div class="lft_cstm_btnlist">
                                                    <div class="lft-categorynserch" onclick="nlp_search('not_reset', 'from_field')" name="submit" value="Search">
                                                        <svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M16.16 30.3C24.0964 30.3 30.53 23.8664 30.53 15.9301C30.53 7.99372 24.0964 1.56006 16.16 1.56006C8.2237 1.56006 1.79004 7.99372 1.79004 15.9301C1.79004 23.8664 8.2237 30.3 16.16 30.3Z" stroke="white" stroke-width="3" stroke-miterlimit="10"></path>
                                                            <path d="M26.0898 26.3201L37.6898 37.92" stroke="white" stroke-width="3" stroke-miterlimit="10"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <div id="filter_group_used_filters_r2ro" class="d3fbb49541 distance_filter mb-4" style="padding-left: 0; display: none;">
                                    <div class="f32cce5e38 e03f643b86" >
                                        <h3 class="ad3c4dc079">Distance in (miles)</h3>
                                    </div>

                                    <div class="kandor_range_slider">
                                        <div class="ranges_slider" id="sliderWrapper">
                                            <div id="tooltip1"></div>
                                            <input id="range1" class="rangeValue1" name="distance" type="range" step="1"  min="1" max="50" onchange="nlp_search('not_reset', 'from_field')">
                                        </div>
                                        <div class="cstm_slider_text">
                                            <span class="sliderTextLeft">1</span>
                                            <span class="sliderTextRight">50</span>
                                        </div>
                                        <script type="text/javascript">
                                            const range1 = document.getElementById('range1');
                                            const tooltip1 = document.getElementById('tooltip1');
                                            const sliderWrapper = document.getElementById('sliderWrapper');
                                            const setValue1 = () => {
                                                const newValue1 = Number((range1.value - range1.min) * 100 / (range1.max - range1.min));
                                                const newPosition1 = 16 - (newValue1 * 0.32);
                                                tooltip1.innerHTML = `<span>${range1.value}</span>`;
                                                tooltip1.style.left = `calc(${newValue1}% + (${newPosition1}px))`;
                                                // document.documentElement.style.setProperty("--range-progress", `calc(${newValue1}% + (${newPosition1}px))`);
                                                document.querySelector('.kandor_range_slider input.rangeValue1').style.setProperty("--range-progress", `calc(${newValue1}% + (${newPosition1}px))`);
                                            };
                                            document.addEventListener("DOMContentLoaded", setValue1);
                                            range1.addEventListener('input', setValue1);
                                        </script>
                                    </div>
                                    <small class="text-danger text-center d-block distance_err_text"></small>
                                </div>

                                    <div class="f32cce5e38 e03f643b86" >
                                        <h3 class="ad3c4dc079">Price/Budget (£)</h3>
                                    </div>
									<div class="kandor_range_slider">
										<div class="ranges_slider">
											<div id="tooltip"></div>
											<input id="range" class="rangeValue" type="range" step="1" value="{{$max_price}}" min="0" max="{{$max_price}}" onchange="nlp_search('not_reset', 'from_field')">
										</div>
										<div class="cstm_slider_text">
											<span class="sliderTextLeft">0</span>
											<span class="sliderTextRight">{{$max_price}}</span>
										</div>
										<script type="text/javascript">
											const
												range = document.getElementById('range'),
												tooltip = document.getElementById('tooltip'),
												setValue = ()=>{
													const
														newValue = Number( (range.value - range.min) * 100 / (range.max - range.min) ),
														newPosition = 16 - (newValue * 0.32);
													tooltip.innerHTML = `<span>${range.value}</span>`;
													tooltip.style.left = `calc(${newValue}% + (${newPosition}px))`;
													// document.documentElement.style.setProperty("--range-progress", `calc(${newValue}% + (${newPosition}px))`);
                                                    document.querySelector('.kandor_range_slider input.rangeValue').style.setProperty("--range-progress", `calc(${newValue}% + (${newPosition}px))`);
												};
											document.addEventListener("DOMContentLoaded", setValue);
											range.addEventListener('input', setValue);
										</script>
									</div> 
                                </div>
                                
                                <div class="main_filter mb-3">
                                    <div class="f32cce5e38 e03f643b86 mt-3" >
                                        <h3 class="ad3c4dc079">Popular filters</h3>
                                    </div>
                                    <div class="e2585683de">
                                        <input id="r2rs" class="f8f9295ba2" type="checkbox" name="type[]" value="option1" onchange="nlp_search('not_reset', 'from_field')">
                                        <label for="r2rs" class="adc8292e09">
                                            <div class="bb0e9c1100">Online Services</div>
                                        </label>
                                    </div>
                                    <div class="e2585683de">
                                        <input id="r2rs1" class="f8f9295ba2" type="checkbox" name="type[]" value="option3" onchange="nlp_search('not_reset', 'from_field')">
                                        <label for="r2rs1" class="adc8292e09">
                                            <div class="bb0e9c1100">Location Services</div>
                                        </label>
                                    </div>
                                    <div class="e2585683de">
                                        <input id="r2rs2" class="f8f9295ba2" type="checkbox" name="type[]" value="option2" onchange="nlp_search('not_reset', 'from_field')">
                                        <label for="r2rs2" class="adc8292e09">
                                            <div class="bb0e9c1100">Mobile Services</div>
                                        </label>
                                    </div>
                                    <div class="e2585683de">
                                        <input id="r2rs3" class="f8f9295ba2" type="checkbox" name="type[]" value="option4" onchange="nlp_search('not_reset', 'from_field')">
                                        <label for="r2rs3" class="adc8292e09">
                                            <div class="bb0e9c1100">Products</div> 
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="kandor_category_cstm">
                                    <div class="f32cce5e38 e03f643b86">
                                        <h3 class="ad3c4dc079">Categories</h3>
                                    </div>
									<div class="kandor_checkbox_cstm"> 
                                        @foreach($categories as $cat_key => $cat_value)        
                                            <div class="kandors_labels">
                                                <input class="f8f9295ba2" id="cat1_{{$cat_value->id}}" type="checkbox" name="category[]" value="{{$cat_value->id}}" onchange="nlp_search('not_reset', 'from_field')">
                                                <label for="cat1_{{$cat_value->id}}" class="kandor_labelsText">
                                                    <div class="bb0e9c1100">{{$cat_value->category_name}}</div>
                                                </label>
                                            </div>
                                        @endforeach
									</div>
                                </div>
                               
                            </div>
                        </div>
                        
                    </div>
					
                </div>
				
                <div class="col-lg-9">           
                    <div class="advance_search_results row slider-track" id="right-panal"> </div>
					
                </div>
            </div>
        </div>
    </section>
	 <!-- ======================= new AI response end ======================= -->
	  <!-- ======================= Map section strat ======================= -->
        <section>
            <div class="22343456">
                <div id="sticky-map" class="list_inner_map description-content" style="width: 100%;color: #fff;padding: 0px 0px !important;font-size: 2em;">
                    <div id="map-canvas" style="width: 100%; height: 500px;"></div>
                </div>
            </div>
        </section>
     <!-- ======================= Map section end ======================= -->

		<div class="other-products-search" style="display: none;">
			<div class="container">
				<div class="row">
					<div class="experience-new">
						<h2 class="text-capitalize">Recommendations Nearby</h2>
					</div>
					<div class="mind-experience-carosuel">
						<div class="owl-carousel">
							<div class="item">
								<div class="listing-card">
									<a class="clients_details_new" style="text-decoration: none;" href="#">
										<div class="product-item-category" style="background:#FAD200">
											<div class="product-category-image" style="background: #fff;">
												<img class="product-category-inner-image" src="{{url('/')}}/image/user_profile/659ef23ca1350.png">
											</div>
											<div class="product-category-content">
												<p class="business_category">Mind</p>
												<h3 class="product-category-heading">Sweet Tee’s Wellness & Beauty</h3>
												<p>Sweet Tee’s Wellness & Beauty, a division of the Sweet Tee’s Group, stands as one of London's premier destinations for health, wellness, and beauty services. This illustrious establishment boasts a comprehensive range of services, notably including specialized massages tailored to rejuvenate and relax. With a network of six well-established branches strategically located across London, Sweet Tee’s Wellness & Beauty ensures accessibility and convenience for its clientele. Additionally, select branches elevate the wellness experience by offering personal training (PT) sessions, catering to those seeking a more holistic approach to health and fitness. This blend of services underscores Sweet Tee’s commitment to comprehensive care and luxury in the wellness and beauty sector.</p>
												<span class="product-category-link" style="color: #9146FA;">More Information &gt;</span>
											</div>
										</div>
									</a>
								</div>
							</div>
							<div class="item">
								<div class="listing-card">
									<a class="clients_details_new" style="text-decoration: none;" href="#">
										<div class="product-item-category" style="background:#ff93a5">
											<div class="product-category-image" style="background: #fff;">
												<img class="product-category-inner-image" src="{{url('/')}}/image/user_profile/659ef23ca1350.png">
											</div>
											<div class="product-category-content">
												<p class="business_category">Mind</p>
												<h3 class="product-category-heading">Sweet Tee’s Wellness & Beauty</h3>
												<p>Sweet Tee’s Wellness & Beauty, a division of the Sweet Tee’s Group, stands as one of London's premier destinations for health, wellness, and beauty services. This illustrious establishment boasts a comprehensive range of services, notably including specialized massages tailored to rejuvenate and relax. With a network of six well-established branches strategically located across London, Sweet Tee’s Wellness & Beauty ensures accessibility and convenience for its clientele. Additionally, select branches elevate the wellness experience by offering personal training (PT) sessions, catering to those seeking a more holistic approach to health and fitness. This blend of services underscores Sweet Tee’s commitment to comprehensive care and luxury in the wellness and beauty sector.</p>
												<span class="product-category-link" style="color: #be3b5d;">More Information &gt;</span>
											</div>
										</div>
									</a>
								</div>
							</div>
							<div class="item">
								<div class="listing-card">
									<a class="clients_details_new" style="text-decoration: none;" href="#">
										<div class="product-item-category" style="background:#FF632C">
											<div class="product-category-image" style="background: #fff;">
												<img class="product-category-inner-image" src="{{url('/')}}/image/user_profile/659ef23ca1350.png">
											</div>
											<div class="product-category-content">
												<p class="business_category">Mind</p>
												<h3 class="product-category-heading">Sweet Tee’s Wellness & Beauty</h3>
												<p>Sweet Tee’s Wellness & Beauty, a division of the Sweet Tee’s Group, stands as one of London's premier destinations for health, wellness, and beauty services. This illustrious establishment boasts a comprehensive range of services, notably including specialized massages tailored to rejuvenate and relax. With a network of six well-established branches strategically located across London, Sweet Tee’s Wellness & Beauty ensures accessibility and convenience for its clientele. Additionally, select branches elevate the wellness experience by offering personal training (PT) sessions, catering to those seeking a more holistic approach to health and fitness. This blend of services underscores Sweet Tee’s commitment to comprehensive care and luxury in the wellness and beauty sector.</p>
												<span class="product-category-link" style="color: #FF632C;">More Information &gt;</span>
											</div>
										</div>
									</a>
								</div>
							</div>
							
							<div class="item">
								<div class="listing-card">
									<a class="clients_details_new" style="text-decoration: none;" href="#">
										<div class="product-item-category" style="background:#98ddda">
											<div class="product-category-image" style="background: #fff;">
												<img class="product-category-inner-image" src="{{url('/')}}/image/user_profile/659ef23ca1350.png">
											</div>
											<div class="product-category-content">
												<p class="business_category">Mind</p>
												<h3 class="product-category-heading">Sweet Tee’s Wellness & Beauty</h3>
												<p>Sweet Tee’s Wellness & Beauty, a division of the Sweet Tee’s Group, stands as one of London's premier destinations for health, wellness, and beauty services. This illustrious establishment boasts a comprehensive range of services, notably including specialized massages tailored to rejuvenate and relax. With a network of six well-established branches strategically located across London, Sweet Tee’s Wellness & Beauty ensures accessibility and convenience for its clientele. Additionally, select branches elevate the wellness experience by offering personal training (PT) sessions, catering to those seeking a more holistic approach to health and fitness. This blend of services underscores Sweet Tee’s commitment to comprehensive care and luxury in the wellness and beauty sector.</p>
												<span class="product-category-link" style="color: #be3b5d;">More Information &gt;</span>
											</div>
										</div>
									</a>
								</div>
							</div>
							<div class="item">
								<div class="listing-card">
									<a class="clients_details_new" style="text-decoration: none;" href="#">
										<div class="product-item-category" style="background:#a2bff9">
											<div class="product-category-image" style="background: #fff;">
												<img class="product-category-inner-image" src="{{url('/')}}/image/user_profile/659ef23ca1350.png">
											</div>
											<div class="product-category-content">
												<p class="business_category">Mind</p>
												<h3 class="product-category-heading">Sweet Tee’s Wellness & Beauty</h3>
												<p>Sweet Tee’s Wellness & Beauty, a division of the Sweet Tee’s Group, stands as one of London's premier destinations for health, wellness, and beauty services. This illustrious establishment boasts a comprehensive range of services, notably including specialized massages tailored to rejuvenate and relax. With a network of six well-established branches strategically located across London, Sweet Tee’s Wellness & Beauty ensures accessibility and convenience for its clientele. Additionally, select branches elevate the wellness experience by offering personal training (PT) sessions, catering to those seeking a more holistic approach to health and fitness. This blend of services underscores Sweet Tee’s commitment to comprehensive care and luxury in the wellness and beauty sector.</p>
												<span class="product-category-link" style="color: #9146FA;">More Information &gt;</span>
											</div>
										</div>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

   <!-- ================ Wellness Categories Component start ================ -->  
   <!-- #9146fa -->
   <section class="welness_listing" style="background-color: #ff284b;">   
      <x-kandor-wellness-categories />
      <img class="botm-img" src="/assets/Kandor_images/bat-we.png">
   </section>
   <!-- ================ Wellness Categories Component end ================ -->  
    <script>

        $(".all-filter-tab").click(function(){
            $(".parent-sticky").addClass("show_filter");
            $(".all-filter-tab_close").addClass("show_close_filter_button");
            $("body").addClass("no__scroll");
        });

        $("#filter_close_button").click(function(){
            $(".parent-sticky").removeClass("show_filter");
            $(".all-filter-tab_close").removeClass("show_close_filter_button");
            $("body").removeClass("no__scroll");
        });


        function sortCards() {
            var sortValue = document.getElementById('priceSort').value;
            if(sortValue != ''){
                var cards = Array.from(document.querySelectorAll('.search_result_card')); 
                cards.sort(function(a, b) {
                    var priceA = parseFloat(a.getAttribute('data-price'));
                    var priceB = parseFloat(b.getAttribute('data-price'));
                    if (sortValue === 'price_lh') {
                        return priceA - priceB; // Low to high
                    } else if (sortValue === 'price_hl') {
                        return priceB - priceA; // High to low
                    }
                    return 0;
                });
                var container = document.querySelector('.advance_search_results ');
                cards.forEach(function(card) {
                    container.appendChild(card);
                });
            }
        }

        document.getElementById('priceSort').addEventListener('change', function() {
            sortCards(); 
        });

        function nlp_search(if_reset = false, if_from_field = false) {

            $('.main__default__section').hide();
            $('.overall_search').show();

            // distance slider condition
            if($('input.rangeValue1').prop('disabled')){
                $('.distance_err_text').text('Please add the address/postcode');
            }else{
                $('.distance_err_text').text('');
            }

            var urlParams = new URLSearchParams(window.location.search);
            // var distance_from_filter = $('input[name="distance"]:checked').val() || '';
            var price = $('.rangeValue').val();
            
            var text_param = urlParams.get('query');
            var main_address_param = urlParams.get('address');

            if(if_from_field != 'from_field') {
                $('.search_text').val(text_param);
                $('.normal_search_ai_cl').val(main_address_param);
            }

            var text_from_field = $('.search_text').val();
            var address_from_field = $('.normal_search_ai_cl').val();

            if(text_from_field == ''){
                alert("Please enter your query in the search box to see the results.");
                return false;
            }else{
                text = text_from_field;
            }

            main_address = '';
            if(address_from_field != ''){
                main_address = address_from_field;
                if(main_address != ''){
                    $("input[name='distance']").prop('disabled', false);
                }
            }


            var selectedTypes = [];
            $("input[name='type[]']:checked").each(function () {
                selectedTypes.push($(this).val());
            });


            var distance_from_filter = $('input.rangeValue1').val() || '';
            if(distance_from_filter == ''){
                distance = urlParams.get('distance');
            }else{
                if (main_address != '') {
                    distance = distance_from_filter;
                }else{
                    distance = '';
                    // $("input[name='distance']").prop('disabled', true);
                }
            }

            var searchResultsSection = document.querySelector('.advance_search_results');
            var searchResultsSection_mobile = document.querySelector('.search_text_for_mobile');


            if (text === "") {
                searchResultsSection.innerHTML = `<div class="col-lg-12 text-center"><h5 class="my-4">Please enter your query to see the results.</h5></div>`;
                $('html, body').animate({ scrollTop: 0 }, 'fast');
                return false;
            }


            // Update URL without reloading the page
            if(main_address != ''){
                var newUrl = `/search-results?query=${encodeURIComponent(text_from_field)}&address=${encodeURIComponent(address_from_field)}`;
            }else{
                var newUrl = `/search-results?query=${encodeURIComponent(text_from_field)}`;
            }
            
            window.history.pushState({ path: newUrl }, '', newUrl);


            if($('#keywords').val() != ''){
                $('.distance_filter').show();
            }else{
                $('.distance_filter').hide();
            }

            searchResultsSection.innerHTML = `
                <div class="col-lg-12 text-center">
                    <div class="shimmer">
                        <div class="shimmer-wrapper mb-3">
                            <div class="image-card animated"></div>
                            <div class="line-side">
                                <div class="stroke animated title"></div>
                                <div class="stroke animated link"></div>
                                <div class="stroke animated description"></div>
                            </div>
                        </div>
                    </div>
                    <div style="margin:30px 0px;">
                    <div class="shimmer">
                        <div class="shimmer-wrapper mb-3">
                            <div class="image-card animated"></div>
                            <div class="line-side">
                                <div class="stroke animated title"></div>
                                <div class="stroke animated link"></div>
                                <div class="stroke animated description"></div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="shimmer">
                    <div class="shimmer-wrapper">
                        <div class="image-card animated"></div>
                        <div class="line-side">
                            <div class="stroke animated title"></div>
                            <div class="stroke animated link"></div>
                            <div class="stroke animated description"></div>
                        </div>
                    </div>
                    </div>
                    <h5 class="my-4"></h5>
                </div>
            `;

            // Construct the query string based on the input provided
            let queryString = '?';
            if (text !== '') {
                queryString += 'query=' + encodeURIComponent(text);
            }
            if (main_address !== '') {
                if (queryString.length > 1) {
                    queryString += '&';
                }
                queryString += 'address=' + encodeURIComponent(main_address);
            }

            if(if_reset == false || if_reset == 'not_reset'){
                if (distance !== '' && distance !== null) {
                    if (queryString.length > 1) {
                        queryString += '&';
                    }
                    queryString += 'distance=' + encodeURIComponent(distance);
                }

                if (price !== '') {
                    if (queryString.length > 1) {
                        queryString += '&';
                    }
                    queryString += 'price=' + encodeURIComponent(price);
                }

                var selectedCategories = Array.from(document.querySelectorAll('input[name="category[]"]:checked'))
                    .map(checkbox => checkbox.value);
                if (selectedCategories.length > 0) {
                    if (queryString.length > 1) {
                        queryString += '&';
                    }
                    queryString += 'category=' + encodeURIComponent(selectedCategories.join(','));
                }
            }
            if(if_reset == false || if_reset == 'not_reset' ){


                if (selectedTypes.length > 0) {
                    if (queryString.length > 1) {
                    queryString += '&';
                    }
                    queryString += 'type=' + encodeURIComponent(selectedTypes.join(','));
                }
            }

            if(if_reset == 'reset'){
                $("input[name='type[]']").prop('checked', false);
                $("input[name='distance']").prop('checked', false);
                $('.reset-btns-filter').hide();
                $('.distance_filter').hide();
            }

            var map;
            var geocoder;
            var marker;
            var people = new Array();
            var latlng;
            var infowindow;

            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            


            $.ajax({
                url: "https://bp.com/api/search_updated_new_qdrant" + queryString, // updated search
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function(response) {

                    console.log('Get Full Response: ', response);                    

                    $('.main__default__section').hide();

                    // let possibleCounts = [7, 8, 9, 10];
                    let possibleCounts = [12];
                    // Randomly select an element from the array
                    displayCount = possibleCounts[Math.floor(Math.random() * possibleCounts.length)];
                    

                    response = response['merged_search']
                    if (response && response.length > 0) {
                        initializeMapNew(response, displayCount);
                    } else {
                        initializeMapNew([], 0);
                    }

                    updateSearchResults(response, text, displayCount);
                },

                error: function(error) {
                    searchResultsSection.innerHTML = `
                    <div class="col-lg-12 text-center">
                        <h5 class="my-4">Something went wrong. Please try again.</h5>
                    </div>
                    `;
                    initializeMapNew([], 0);
                }
            });
        }

        function initializeMapNew(businesses, displayCount) {
            let mapOptions;      
            if (businesses.length == 0) {
                var lat = '<?php echo $latitude; ?>';
                var lng = '<?php echo $longitude; ?>';
                mapOptions = {
                    center: new google.maps.LatLng(51.5074, -0.1278),  // Latitude and Longitude for London
                    zoom: 10,
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                };
                map = new google.maps.Map(document.getElementById("map-canvas"), mapOptions);
            }else{
                var firstService = businesses[0].services[0];
                var lat = parseFloat(firstService.latitude);
                var lng = parseFloat(firstService.longitude);
                mapOptions = {
                    center: new google.maps.LatLng(lat, lng),
                    zoom: 10,
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                };
                map = new google.maps.Map(document.getElementById("map-canvas"), mapOptions);
                businesses.slice(0, displayCount).forEach(function(business) {
                    business.services.forEach(function(service) {
                    setMarker(business, service);
                    });
                });
            }

        }

        function setMarker(business, service) {
            infowindow = new google.maps.InfoWindow();

            var baseUrl = "{{ url('/') }}";

            var html = '<a class="partner_details" href="' + baseUrl + '/listing_detail/' + service.profile_id + '" target="_blank">' +
                    '<div class="card_cls">' +
                    '<span class="name_cls">' + business.business_name + '</span>' +
                    '</div></a>';
            var lat = parseFloat(service.latitude);
            var lng = parseFloat(service.longitude);

            if (isNaN(lat) || isNaN(lng)) {
                console.error("Invalid latitude or longitude for service: " + service.service_name);
                return;
            }

            var latlng = new google.maps.LatLng(lat, lng);
            var marker = new google.maps.Marker({
                position: latlng,
                map: map,
                draggable: false,
                html: html
            });
            google.maps.event.addListener(marker, 'click', function(event) {
                infowindow.setContent(this.html);
                infowindow.setPosition(event.latLng);
                infowindow.open(map, this);
            });
        }

        function updateSearchResults(results, searchText, count_show) {

            let is_company_user = <?php echo $company_pay_for_category == 1 ? 'true' : 'false'; ?>;
            let company_category = [];
            if (is_company_user) {
                company_category = <?php echo json_encode($company_category); ?>;
            }

            let searchResultsSection = document.querySelector('.advance_search_results');
            searchResultsSection.innerHTML = ''; 

            let searchResultsSection_mobile = document.querySelector('.search_text_for_mobile');
            searchResultsSection_mobile.innerHTML = ''; 

            let header = ``;

            searchResultsSection.insertAdjacentHTML('beforeend', header);  

            if (results.length > 0) {

                console.log('Show Response in Front: ', results);

                let allServices = [];
                let allServicesWithSameBusiness = [];

                // Extract all services with their business info
                results.forEach(result => {
                    if (Array.isArray(result.services) && result.services.length > 0) {
                        result.services.forEach(service => {
                            allServicesWithSameBusiness.push({
                                business_name: result.business_name,
                                id: service.profile_id,
                                service_name: service.service_name,
                                similarity: service.similarity,
                                price: service.price,
                                service_description: service.service_description,
                                image: service.image,
                                detail_url: service.detail_url,
                                service_category_id: service.service_category_id,
                                key: service.key,
                                gender_type: service.gender_type,
                                ser_status: service.ser_status,
                                profile_id: service.profile_id,
                                type: service.type,
                                calendar_sync: service.calendar_sync,
                                is_subscription: service.is_subscription,
                                search_description: service.search_description,
                                business_company_category: service.business_company_category,
                                card_bg: service.card_bg
                            });
                        });
                    }
                });

                // Sort all services by similarity score in descending order
                allServicesWithSameBusiness.sort((a, b) => b.similarity - a.similarity);


                // Keep track of the added business names
                let addedBusinessNames = new Set();
                // Extract all services with their business info
                results.forEach(result => {
                    if (Array.isArray(result.services) && result.services.length > 0) {
                        result.services.forEach(service => {
                            if (!addedBusinessNames.has(result.business_name)) {
                                allServices.push({
                                    business_name: result.business_name,
                                    id: service.profile_id,
                                    service_name: service.service_name,
                                    similarity: service.similarity,
                                    price: service.price,
                                    service_description: service.service_description,
                                    image: service.image,
                                    detail_url: service.detail_url,
                                    service_category_id: service.service_category_id,
                                    key: service.key,
                                    gender_type: service.gender_type,
                                    ser_status: service.ser_status,
                                    profile_id: service.profile_id,
                                    type: service.type,
                                    calendar_sync: service.calendar_sync,
                                    is_subscription: service.is_subscription,
                                    search_description: service.search_description,
                                    revenue_split: service.revenue_split,
                                    multilocation: service.multilocation,
                                    business_company_category: service.business_company_category,
                                    card_bg: service.card_bg
                                });
                                // Add the business name to the set to prevent duplicates
                                addedBusinessNames.add(result.business_name);
                            }
                        });
                    }
                });

                // Sort all services by similarity score in descending order
                allServices.sort((a, b) => b.similarity - a.similarity);

                let displayCount = allServices.length;

                if (allServices.length >= 12) {
                    displayCount = count_show
                }

                let current_user_gender = '<?php echo $current_user_gender ?>';
                let final_arr = [];
                allServices.forEach(service => {
                    let serviceGenderType = service.gender_type != 'no-preference' && service.gender_type != '' ? service.gender_type : "";
                    if (current_user_gender === "" || serviceGenderType === "" || current_user_gender === serviceGenderType) {
                        final_arr.push(service);
                    }
                });

                let customDiv = `<div class="custom-div custom-div-desktop"><h2 class="count-set">Search results for: <p class="serchrty-txt">${searchText}</p></h2></div>`;
                searchResultsSection.insertAdjacentHTML('beforeend', customDiv);

                let customDiv_mobile = `<div class="custom-div custom-div-mobile"><h2 class="count-set">Search results for: <p class="serchrty-txt">${searchText}</p></h2></div>`;
                searchResultsSection_mobile.insertAdjacentHTML('beforeend', customDiv_mobile);

                let mainHTML = '';

                let search_response = [];

                final_arr.slice(0, displayCount).forEach(service => {

                    search_response.push(service);

                    let serviceHTML = `
                        <div class="col-lg-3 col-md-4 col-6  search_result_card slide" data-price="${service.revenue_split && typeof service.revenue_split === "object" && !Array.isArray(service.revenue_split) ? `${service.revenue_split.actual_price}` : service.multilocation ? `${service.multilocation.cost}` : `${service.price}`}">
                            <div class="list_inner_right">
                                <div class="cards" type="button" onclick="redirect_to_detail('${service.detail_url}')">
                                    <div class="row m-0">
                                        <div class="seccc" style="background: ${service.card_bg}">

                                            <div class="main__listing ${service.type === 'option4' ? 'product__listing' : 'service__listing'}">
                                                <div class="services-filter-list-block">
                                                    <div class="services-filter-list-card">

                                                        <div class="services-filter-left-image">
                                                            <img src="${service.image}" alt="image">
                                                        </div>

                                                        <div class="services-filter-right-content">
																
                                                            <div class="a01fb363cc" data-testid="gallery-ribbon">
                                                                <a href="/listing_detail/${service.id}" target="_blank" onclick="event.stopPropagation();">
                                                                <div class="a5b120a1f7">
                                                                    ${service.business_name}
                                                                </div>
                                                                </a>
                                                                    ${
                                                                service.revenue_split && typeof service.revenue_split === "object" && !Array.isArray(service.revenue_split)
                                                                    ? `<p class="sale_perc">-${service.revenue_split.sale_perc}%</p>`
                                                                    : ``
                                                                }
                                                            </div>
																
                                                            <div class="services-filter-discription-block">
                                                                <div class="services-filter-titles">
                                                                    <h3>${service.service_name}</h3>
                                                                </div>
                                                                <div class="services-discription-data">
                                                                    <p>
                                                                        <span class="short-description">
                                                                            ${service.service_description.split(" ").slice(0, 10).join(" ")}
                                                                            ${service.service_description.split(" ").length > 10 ? '...' : ''} 
                                                                        </span>
                                                                        ${service.service_description.split(" ").length > 10 ? `
                                                                            <span class="full-description" style="display:none;">
                                                                            ${service.service_description}
                                                                            </span>
                                                                            <a href="javascript:void(0);" style="font-size: 13px;" class="read-more-st">Read More</a>
                                                                        ` : ''}
                                                                    </p>
                                                                </div>
                                                            </div>

                                                            <div class="right-col">
                                                                <div class="services-filter-price-block">
                                                                    <div class="services-price-range">
                                                                        <p class="price-filter-range">
                                                                            ${
                                                                                service.revenue_split && typeof service.revenue_split === "object" && !Array.isArray(service.revenue_split)
                                                                                    ? `<del class="me-1">£${service.revenue_split.full_price}</del> ${
                                                                                        Number(service.revenue_split.actual_price) === 0
                                                                                            ? "Free"
                                                                                            : `£${service.revenue_split.actual_price}`
                                                                                    }`
                                                                                    : service.multilocation
                                                                                    ? Number(service.multilocation.cost) === 0
                                                                                        ? "Free"
                                                                                        : `£${service.multilocation.cost}`
                                                                                    : Number(service.price) === 0
                                                                                    ? "Free"
                                                                                    : `£${service.price}`
                                                                            }
                                                                        </p>
                                                                    </div>
                                                                   
                                                                    ${is_company_user ? `
                                                                        ${service.service_category_id.split(",").some(id => company_category.includes(id.trim())) ? `
                                                                            <button type="button" class="btn cstmbookbtn order-now">
                                                                                ${service.is_subscription !== 0 ? 'More Information' : 'More Information'}
                                                                            </button>
                                                                        ` : `
                                                                            <span class="not_include">Not included in your wellness allowance</span>
                                                                        `}
                                                                    ` : `
                                                                        <button type="button" class="btn cstmbookbtn order-now">
                                                                            ${service.is_subscription !== 0 ? 'More Information' : 'More Information'}
                                                                        </button>
                                                                    `}

                                                                   
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    mainHTML += serviceHTML;

                });

                save_his_search('search', searchText, search_response);

                searchResultsSection.insertAdjacentHTML('beforeend', mainHTML);

                sortCards();

            } else {
                let noResultsHTML = `
                    <div class="col-lg-12 text-center">
                        <h5 class="my-4">No relevant results found. Please write some extra keywords to refine your search.</h5>
                    </div>
                `;
                initializeMapNew([], 0);

                save_his_search('search', searchText, []);

                searchResultsSection.insertAdjacentHTML('beforeend', noResultsHTML);
            }
        }

        function toggleDescription(element) {
            const shortDesc = element.previousElementSibling.previousElementSibling;
            const fullDesc = element.previousElementSibling;
            
            if (shortDesc.style.display === "none") {
                shortDesc.style.display = "inline";
                fullDesc.style.display = "none";
                element.textContent = "Read More";
            } else {
                shortDesc.style.display = "none";
                fullDesc.style.display = "inline";
                element.textContent = "Read Less";
            }
        }

        function pay_now(id,strue,amt,status,service_name,sp_id,option,calendar,subscription) {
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
            var option = option;
            var calendar = calendar;
            var calenderurl = `{{ url('calendar_view') }}`;
            var directcheckouturl = `{{ url('checkout') }}/`+'direct'+`?date=`+today+`&sp=`+sp_id+`&key=`+id+`&currency=`+currsymbolchar;

            if(status == true){
                if(option == 'option1' || option == 'option2'){
                    if(calendar == 'sync'){
                    if(subscription == 0){
                        $('#payForm').attr('action',calenderurl)
                        $('#payForm').submit();
                    }else{
                        $('#payForm').attr('action',directcheckouturl);
                        $('#payForm').submit();
                    }
                    }else{
                    $('#payForm').attr('action',directcheckouturl);
                    $('#payForm').submit();
                    }
                }
            }
            else if(status == false){
                if(profile_exist == 1){
                    window.location.href = `{{ url('homenew') }}`;
                }else{
                    $('#payForm').attr('action',directcheckouturl);
                    $('#payForm').submit();
                }
            }
        }

    </script>

    <script>
        function redirect_to_detail(url) {
            window.location.href = url;
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            nlp_search('not_reset', 'false');
        });
    </script>

    <script type="text/javascript">
        let autocomplete;
        let address1Field;
        function initAutocomplete() {
            address1Fields = document.querySelectorAll(".keywords_class_auto_google");

            address1Fields.forEach(function(address1Field) {
                autocomplete = new google.maps.places.Autocomplete(address1Field, {
                    fields: ["address_components", "geometry"],
                    types: ["geocode"],
                });
                // address1Field.focus();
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
            $('.distance_err_text').text('');
            $("input[name='distance']").prop('disabled', false);
            
            address1Field.value = address1;
        }
        window.initAutocomplete = initAutocomplete;
    </script>

    <script>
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


        window.addEventListener('scroll', function () {
            if (window.scrollY > 0) {
                document.body.classList.add('search-result-home');
            } else {
                document.body.classList.remove('search-result-home');
            }
        });


    </script>

    <script>
        $(document).ready(function() {
            $(".mind-experience-carosuel .owl-carousel").owlCarousel({
                autoplay: false,
                loop:true,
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
	

    <script>
        function check_filled_or_not(){
            var check_address = $('#keywords').val();
            if(check_address != ''){
                $('.distance_filter').show();
            }else{
                $('.distance_filter').hide();
            }
        }
    </script>

    <script>
        document.addEventListener("keydown", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
            }
        });
    </script>


        <script>
            function save_his_search(type, search_text, search_response){
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

                var current_email = '{{$current_user->email}}'
                if(current_email != 'guestuser321@yopmail.com' || current_email != 'tc2user2@yopmail.com' || current_email != 'tc1user1@yopmail.com'){

                    $.ajax({
                        url: "{{ route('front.save_user_history') }}",
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN, 
                            history_type: type,
                            search_text: search_text,
                            search_response: search_response,
                            user_id: '{{Auth::user()->id}}',
                        },
                        success: function (data) {
                            // console.log(data);
                        },
                        error: function (error) {
                            // console.log(error);
                        }
                    });

                }
            }
        </script>


        <script>
            function getPData(){
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                var search_data = $(".search_text").val();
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

 </x-kandoruser-layout> 

