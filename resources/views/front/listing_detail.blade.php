<x-kandoruser-layout>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
   <div class="map_listserch_main listing_page relative listing-details"></div>

     <section class="prof_detail_info relative">
	 <div class="left-dynamic-section" style="background: #99DDD8;"></div>
      <div class="container first">

         <?php
            // id of the service provider
            $bbb = $user->id;

            $get_bb_user_data = \App\Models\User::where('id', $bbb)->first();
            $get_bb_user_status = $get_bb_user_data->acount_status; // get the acount_status of service provider

            // get the service provider discount code information if order journey is 1
            $order_journey = 'message_based_journey';
            $get_the_partner_order_journey = $get_bb_user_data->order_journey;
            if ($get_the_partner_order_journey == 1) {
               $order_journey = 'discount_based_journey';
               $get_partner_discount_code_data = \App\Models\Partner_discount_code::where('partner_id', $bbb)->where('status', 0)->orderBy('id', 'desc')->get();
               if (count($get_partner_discount_code_data) > 0) {
                  $order_journey = 'discount_based_journey';
               } else {
                  $order_journey = 'message_based_journey';
               }
            }

            // calendar_sync_or_not
            $calendar_sync = 'not_sync';
            $calendar_sync_or_not = \DB::table('calendar_access_tokens')->where('user_id', $bbb)->get();
            if (count($calendar_sync_or_not) > 0) {
               $calendar_sync = 'not_sync';
               if ($calendar_sync_or_not[0]->code != '' && $calendar_sync_or_not[0]->refresh_token != '') {
                  $calendar_sync = 'sync';
               }
            }

            // if acount_status is false then redirect to home
            if ($get_bb_user_status == 'false') {
            ?>
               <!-- <script>window.location.href = `{{ url('homenew') }}`;</script> -->
               <?php
            }

            $current_user = auth()->user();
            $current_user_gender = isset($current_user->gender) && $current_user->gender != '' && $current_user->gender != 'no-preference' ? $current_user->gender : "";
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

            $get_b_profile = \DB::table('business_profiles')->where('user_id', $current_user->id)->get();
            $profile_exist = 0;
            if (count($get_b_profile) > 0) {
               $profile_exist = 1;
            } else {
               $profile_exist = 0;
            }

            $p = $userlist;
            $set_services_selected_day = unserialize($p->set_services_selected_day);

            $service_timesloat = unserialize($p->service_timesloat);

            $show = 'yes';
            $title__text = 'Service/Product';
            $main__type = 'both';
            if (!empty($p) && $p->i_send_products_to_you == "true") {
               $show = 'no';
               $title__text = 'Product';
               $main__type = 'product';
               if ($p->i_deliver_online_sessions == "true" || $p->i_travel_to_you == "true" || $p->you_travel_to_me == "true") {
                  $show = 'yes';
                  $title__text = 'Service/Product';
                  $main__type = 'both';
               } else {
                  $show = 'no';
                  $title__text = 'Product';
                  $main__type = 'product';
               }
            } else {
               $show = 'yes';
               $title__text = 'Service';
               $main__type = 'service';
            }

            $ser = unserialize($p->service_categories);

            // =============================================================
            // ================== multiple location start ==================
            // =============================================================
            $partner_multiple_location_postcode_with_address = [];
            $partner_multiple_location_for_service_product = [];
            $final_locations = [];
            $is_multi_location_exist = 'no';

            $is_partner_has_multiple_location = $get_bb_user_data->multiple_location; // partner multiple location while register himself
            if ($is_partner_has_multiple_location == 1) {
               $is_multi_location_exist = 'yes';
               if ($get_bb_user_data->multiple_location_data != '') {
                  $partner_multiple_location = unserialize($get_bb_user_data->multiple_location_data);
                  if (count($partner_multiple_location) > 0) {
                     $partner_multiple_location_postcode = [];
                     foreach ($partner_multiple_location as $partner_location) {
                        $partner_multiple_location_postcode_with_address[] = [
                           'postcode' => $partner_location['postcode'],
                           'full_address' => $partner_location['business_address'] . ', ' . $partner_location['city'] . ', ' . $partner_location['country'] . ', ' . $partner_location['postcode']
                        ];
                     }
                  }
               }

               // ================== partner multiple location when adding product and services ==================
               foreach ($ser as $service_product) {
                  if ($service_product['is_multi_location_enabled'] == 1) {
                     if (count($service_product['multi_location']['address']) > 0) {
                        foreach ($service_product['multi_location']['address'] as $address) {
                           $partner_multiple_location_for_service_product[] = [
                              'postcode' => $address['postcode'],
                              'full_address' => $address['business_address'] . ', ' . $address['city'] . ', ' . $address['country'] . ', ' . $address['postcode']
                           ];
                        }
                     }
                  }
               }

               // ================== final multiple location which exist is both, while register and adding product and services ==================
               foreach ($partner_multiple_location_for_service_product as $service_location) {
                  foreach ($partner_multiple_location_postcode_with_address as $postcode_location) {
                     if ($service_location['postcode'] === $postcode_location['postcode']) {
                        // Use postcode as the key to ensure uniqueness
                        $final_locations[$service_location['postcode']] = [
                           'postcode' => $service_location['postcode'],
                           'trimmed_postcode' => str_replace(' ', '', trim($service_location['postcode'])),
                           'full_address' => $service_location['full_address'],
                        ];
                        break;
                     }
                  }
               }
               $final_locations = array_values($final_locations);

               if (count($final_locations) > 0) {
                  $location_found = false;
                  if (isset($_GET['location']) && $_GET['location'] != '') {
                     foreach ($final_locations as $location) {
                        if ($_GET['location'] == $location['trimmed_postcode']) {
                           $location_found = true;
                           break;
                        }
                     }
                  }

                  // Redirect to the home page if location is not found
                  if (!$location_found && isset($_GET['location']) && $_GET['location'] != '') {
                  ?> <script>window.location.href = '{{ url('homenew ') }}';</script> 
                  <?php } 
               }

               // get the location from url if exists otherwise take final_location first address as the default location 
               $location = isset($_GET['location']) ? str_replace(' ', '', $_GET['location']) : $final_locations[0]['trimmed_postcode'];
               $location_data = [];
               if ($location) {
                  foreach ($ser as $service) {
                     if ($service['is_multi_location_enabled'] && !empty($service['multi_location']['address'])) {
                        foreach ($service['multi_location']['address'] as $index => $address) {
                           $address_postcode = str_replace(' ', '', $address['postcode']);
                           if ($address_postcode === $location) {
                              $cost = $service['multi_location']['cost'][$index];

                              // Default values for revenue split
                              $actual_price = $cost;
                              $partner_added_price = $cost;
                              $sale_perc = '';
                              $full_cut_price = '';
                              $partner_perc = '';
                              $boco_perc = '';

                              // Check if revenue_split exists and is not empty
                              if (!empty($service['multi_location']['revenue_split'][$index])) {
                                 $revenue_split = $service['multi_location']['revenue_split'][$index];
                                 $actual_price = $revenue_split['actual_price'];
                                 $sale_perc = $revenue_split['sale_perc'];
                                 $full_cut_price = $revenue_split['full_price'];
                                 $partner_perc = $revenue_split['partner_perc'];
                                 $boco_perc = $revenue_split['boco_perc'];
                              }

                              $location_data[] = [
                                 'product_image' => $service['product_image'],
                                 'name' => $service['name'],
                                 'gender_type' => isset($service['gender_type']) && $service['gender_type'] ? $service['gender_type'] : '',
                                 'hours' => $service['hours'],
                                 'minutes' => $service['minutes'],
                                 'price' => $service['price'],
                                 'price2' => $service['price2'],
                                 'length' => $service['length'],
                                 'service_desc' => $service['service_desc'],
                                 'service_type' => $service['service_type'],
                                 'service__cat' => $service['service__cat'],
                                 'service__ser' => $service['service__ser'],
                                 'search_description' => $service['search_description'],
                                 'service_subscription' => $service['service_subscription'],
                                 'product_form' => $service['product_form'],
                                 'business_company_category' => $service['business_company_category'],
                                 'is_multi_location_enabled' => $service['is_multi_location_enabled'],
                                 'location_details' => [
                                    'address' => $address['full_address'],
                                    'cost' => $actual_price,
                                    'partner_added_price' => $partner_added_price,
                                    'sale_perc' => $sale_perc,
                                    'full_cut_price' => $full_cut_price,
                                    'partner_perc' => $partner_perc,
                                    'boco_perc' => $boco_perc,
                                 ],
                              ];
                           }
                        }
                     }
                  }

                  $ser = $location_data;
                  $prod = $location_data;

               }
            }
            // =============================================================
            // =================== multiple location end ===================
            // =============================================================
            else {
               $ser = unserialize($p->service_categories);
               $prod = unserialize($p->service_categories);
            }

         ?>

         <div class="row">
            <div class="col-xl-6 col-lg-6">
               <div id="sidebar_profile" class="pro_sidebar_cstm d-flex">
                  <div class="view_log_sc" id="logo_view">
                     @if ($p->profile_logo!='') <img src="{{ url('/') }}/image/user_profile/{{ $p->profile_logo}}" /> @else <img src="{{ url('/') }}/image/no_logo.png" /> @endif
                  </div>
                  <div class="titles_views" id="title_view">
                     <span id="title_view_val" class="val_view_titles">
                        <h3>{{ $user->business_name}}</h3>
                     </span>
                     <p class="business-paragraph">{{ \Illuminate\Support\Str::words($p->profile_description, 20, '...') }}</p>
					 
                     <div class="addres_cstm">
					 
							<div class="diraction-scetion d-flex align-items-center one-side">
							   <div class="icon-svg">
								  <svg width="30" height="40" viewBox="0 0 45 60" fill="none" xmlns="http://www.w3.org/2000/svg">
									 <path d="M44.845 23.0487C45.0808 26.775 43.8094 30.5252 41.6465 33.8436C36.161 42.1837 30.4757 50.3919 24.8144 58.612C23.5549 60.4432 21.396 60.4672 20.1485 58.656C14.4192 50.3199 8.35407 42.1797 3.1685 33.5118C-5.16759 19.5823 3.82819 2.01056 19.8447 0.159433C33.3024 -1.42383 44.845 8.9713 44.845 23.0487ZM22.0556 55.4335L22.8553 55.4735C28.4526 46.9868 34.05 38.4961 39.6474 30.0014C40.1361 29.2067 40.4863 28.3347 40.6829 27.4226C44.0453 13.4012 32.4388 1.34288 18.2934 4.12158C6.67086 6.40451 -0.293877 20.4699 5.67532 30.6451C10.693 39.1492 16.5702 47.1654 22.0636 55.4095L22.0556 55.4335Z" fill="#5F8670" />
									 <path d="M33.603 22.3769C33.6305 23.8427 33.367 25.2994 32.8276 26.6626C32.2882 28.0258 31.4838 29.2684 30.4608 30.3186C29.4378 31.3687 28.2166 32.2054 26.868 32.7803C25.5194 33.3552 24.0701 33.6568 22.6041 33.6676C21.1212 33.6943 19.6479 33.4239 18.2712 32.8722C16.8944 32.3206 15.6421 31.4989 14.5879 30.4555C13.5338 29.4122 12.6992 28.1684 12.1334 26.7974C11.5676 25.4264 11.282 23.956 11.2934 22.4729C11.2829 21.0065 11.5626 19.5526 12.1164 18.1949C12.6703 16.8371 13.4873 15.6024 14.5205 14.5618C15.5536 13.5212 16.7825 12.6953 18.1362 12.1318C19.49 11.5682 20.9418 11.2781 22.4082 11.2781C23.8742 11.2638 25.3285 11.5405 26.6869 12.092C28.0453 12.6435 29.2808 13.459 30.3219 14.4912C31.363 15.5234 32.1891 16.7518 32.7523 18.1054C33.3155 19.459 33.6046 20.9108 33.603 22.3769ZM30.0286 22.5128C30.0064 20.5291 29.2217 18.6299 27.8372 17.209C26.4528 15.788 24.5746 14.9542 22.5921 14.8804C20.5734 14.885 18.6362 15.6773 17.1928 17.0886C15.7494 18.4999 14.9137 20.4188 14.8637 22.4369C14.8928 24.4555 15.709 26.383 17.1384 27.8087C18.5678 29.2344 20.4974 30.0455 22.5162 30.0693C24.4998 30.0173 26.3871 29.2031 27.7861 27.7959C29.1851 26.3887 29.9882 24.4967 30.0286 22.5128Z" fill="#5F8670" />
								  </svg>
							   </div>
							   <div class="contact-list">
								  <span>
								  <?php if ($is_multi_location_exist == 'yes') : ?>
								  <?php if (count($ser) > 0 && $ser[0]['location_details']['address'] != ''): ?>
								  <?= $ser[0]['location_details']['address'] ?>
								  <?php else: ?>
								  <?php endif; ?>
								  <?php else : ?>
								  {{ $user->business_address }}, {{ $user->postcode }}
								  <?php endif; ?>
								  </span>
							   </div>
							</div>
							
							@if($user->website)
							<div class="diraction-scetion d-flex align-items-center one-side">
							   <div class="icon-svg">
								  <svg width="30" height="40" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
									 <path fill-rule="evenodd" clip-rule="evenodd" d="M0 30C-5.87054e-08 33.9397 0.775973 37.8407 2.28361 41.4805C3.79125 45.1203 6.00104 48.4274 8.7868 51.2132C11.5726 53.999 14.8797 56.2087 18.5195 57.7164C22.1593 59.224 26.0603 60 30 60C33.9397 60 37.8407 59.224 41.4805 57.7164C45.1203 56.2087 48.4274 53.999 51.2132 51.2132C53.999 48.4274 56.2087 45.1203 57.7164 41.4805C59.224 37.8407 60 33.9397 60 30C60 22.0435 56.8393 14.4129 51.2132 8.7868C45.5871 3.16071 37.9565 0 30 0C22.0435 0 14.4129 3.16071 8.7868 8.7868C3.16071 14.4129 1.18561e-07 22.0435 0 30ZM56.4706 30C56.4706 37.0204 53.6817 43.7533 48.7175 48.7175C43.7533 53.6817 37.0204 56.4706 30 56.4706C22.9796 56.4706 16.2467 53.6817 11.2825 48.7175C6.31827 43.7533 3.52941 37.0204 3.52941 30C3.52941 22.9796 6.31827 16.2467 11.2825 11.2825C16.2467 6.31827 22.9796 3.52941 30 3.52941C37.0204 3.52941 43.7533 6.31827 48.7175 11.2825C53.6817 16.2467 56.4706 22.9796 56.4706 30Z" fill="#5F8670" />
									 <path fill-rule="evenodd" clip-rule="evenodd" d="M17.6484 29.9999C17.6484 45.5152 22.7378 58.2352 30.0014 58.2352C37.2649 58.2352 42.3543 45.5152 42.3543 29.9999C42.3543 14.4846 37.2649 1.76465 30.0014 1.76465C22.7378 1.76465 17.6484 14.4846 17.6484 29.9999ZM38.8249 29.9999C38.8249 43.7258 34.4308 54.7058 30.0014 54.7058C25.572 54.7058 21.1778 43.7258 21.1778 29.9999C21.1778 16.2741 25.572 5.29406 30.0014 5.29406C34.4308 5.29406 38.8249 16.2741 38.8249 29.9999Z" fill="#5F8670" />
									 <path d="M7.88915 13.454L10.2539 10.8352C10.6315 11.174 11.0339 11.5058 11.4644 11.827C16.1162 15.314 23.4574 17.4387 31.4586 17.4387C38.2809 17.4387 44.648 15.8964 49.2997 13.2387C50.3715 12.6323 51.3842 11.9269 52.3245 11.1317L54.6186 13.814C53.5668 14.714 52.3739 15.5434 51.0539 16.2987C45.8409 19.2811 38.8703 20.9681 31.4586 20.9681C22.7409 20.9681 14.6515 18.6281 9.3468 14.6505C8.84275 14.2731 8.35635 13.8762 7.88915 13.454ZM7.88915 46.5881L10.2539 49.1999C10.6315 48.8611 11.0339 48.5293 11.4644 48.2117C16.1162 44.7246 23.4574 42.5999 31.4586 42.5999C38.2809 42.5999 44.648 44.1387 49.2997 46.7999C50.4327 47.4493 51.4456 48.1552 52.3245 48.9034L54.6186 46.2211C53.5106 45.2833 52.3171 44.4514 51.0539 43.7364C45.8409 40.7576 38.8703 39.0705 31.4586 39.0705C22.7409 39.0705 14.6515 41.4105 9.3468 45.3846C8.83151 45.7729 8.34445 46.1752 7.88915 46.5881ZM1.76562 31.7646V28.2352H58.2362V31.7646H1.76562Z" fill="#5F8670" />
								  </svg>
							   </div>
							   <div class="contact-list" >
								  <span>
								  {{-- @if($user->email)<a href="mailto:{{$user->email}}">{{$user->email}}</a>@endif --}}
								  @if($user->website)<a href="<?php echo str_contains($user->website, '://') ? $user->website : 'https://' . $user->website ?>" target="_blank" style="text-decoration: underline"> Business Website <i class="fa fa-external-link" style="font-size: 18px"></i> </a>@endif
								  </span>
							   </div>
							</div>
							
							@endif
							
							@if($user->instagram)
							<div class="diraction-scetion d-flex align-items-center one-side">
							   <div class="icon-svg">
								  <svg width="30" height="40" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
									 <circle cx="16.6959" cy="16.6959" r="15.9459" stroke="#5F8670" stroke-width="1.5" />
									 <path d="M16.6906 10.1256C18.831 10.1256 19.0825 10.1355 19.9277 10.1731C20.7106 10.2082 21.1335 10.3389 21.4164 10.4505C21.7646 10.5785 22.0797 10.7829 22.3386 11.0485C22.6185 11.3277 22.793 11.5947 22.9366 11.9701C23.0445 12.2537 23.1783 12.6759 23.2128 13.4582C23.251 14.3046 23.2609 14.5555 23.2609 16.6959C23.2609 18.8363 23.251 19.0878 23.2128 19.9336C23.1783 20.7158 23.0476 21.1387 22.9366 21.4217C22.8086 21.7699 22.6043 22.085 22.3386 22.3439C22.0806 22.6106 21.7652 22.8151 21.4164 22.9419C21.1328 23.0498 20.71 23.1835 19.9277 23.2187C19.0819 23.2563 18.8304 23.2662 16.6906 23.2662C14.5503 23.2662 14.2987 23.2563 13.453 23.2187C12.6707 23.1835 12.2478 23.0529 11.9648 22.9413C11.6166 22.8133 11.3015 22.6089 11.0426 22.3433C10.776 22.0854 10.5715 21.7702 10.4446 21.4217C10.3367 21.1381 10.203 20.7158 10.1678 19.9336C10.1296 19.0872 10.1204 18.8363 10.1204 16.6959C10.1204 14.5555 10.1296 14.304 10.1678 13.4582C10.203 12.6759 10.3337 12.2531 10.4452 11.9701C10.5731 11.622 10.7772 11.3069 11.0426 11.0479C11.3007 10.7812 11.616 10.5767 11.9648 10.4499C12.2484 10.342 12.6707 10.2082 13.453 10.1731C14.2987 10.1318 14.5533 10.1256 16.6906 10.1256ZM16.6906 8.68188C14.5151 8.68188 14.242 8.69113 13.3864 8.72935C12.5338 8.76819 11.9519 8.90443 11.4433 9.1017C10.9087 9.30272 10.4247 9.61858 10.0254 10.027C9.61849 10.4276 9.30268 10.9112 9.0995 11.4449C8.90223 11.9541 8.76538 12.536 8.72716 13.3917C8.68893 14.2442 8.67969 14.5173 8.67969 16.6928C8.67969 18.8677 8.68893 19.1414 8.72716 19.9971C8.76538 20.849 8.90223 21.4309 9.0995 21.9432C9.30293 22.4709 9.57972 22.916 10.0248 23.3611C10.4254 23.768 10.909 24.0838 11.4427 24.287C11.9519 24.4843 12.5338 24.6211 13.3895 24.6594C14.2451 24.697 14.5151 24.7068 16.6937 24.7068C18.8723 24.7068 19.1423 24.697 19.9979 24.6587C20.8505 24.6211 21.4318 24.4843 21.9441 24.287C22.4787 24.086 22.9627 23.7701 23.362 23.3617C23.769 22.9609 24.0848 22.4771 24.2879 21.9432C24.4852 21.434 24.622 20.8521 24.6602 19.9971C24.6985 19.1414 24.7077 18.8714 24.7077 16.6928C24.7077 14.5142 24.6985 14.2442 24.6602 13.3886C24.622 12.536 24.4852 11.9541 24.2879 11.4424C24.087 10.9076 23.7711 10.4234 23.3626 10.0239C22.9619 9.61723 22.4783 9.30163 21.9447 9.09861C21.4355 8.90135 20.8536 8.76449 19.9979 8.72627C19.1392 8.69113 18.8655 8.68188 16.6906 8.68188Z" fill="#5F8670" />
									 <path d="M16.6933 12.5814C16.1528 12.5814 15.6176 12.688 15.1183 12.8949C14.619 13.1018 14.1653 13.405 13.7832 13.7873C13.4011 14.1695 13.098 14.6233 12.8912 15.1227C12.6844 15.6221 12.578 16.1573 12.5781 16.6978C12.5782 17.2383 12.6847 17.7735 12.8917 18.2728C13.0986 18.7721 13.4018 19.2258 13.7841 19.6079C14.1663 19.9901 14.6201 20.2932 15.1195 20.4999C15.6188 20.7067 16.1541 20.8131 16.6946 20.813C17.7861 20.8128 18.8329 20.379 19.6047 19.6071C20.3764 18.8351 20.8099 17.7881 20.8097 16.6966C20.8096 15.605 20.3758 14.5582 19.6038 13.7864C18.8318 13.0147 17.7849 12.5812 16.6933 12.5814ZM16.6933 19.3643C16.3392 19.3697 15.9875 19.3046 15.6587 19.1729C15.3299 19.0411 15.0307 18.8453 14.7783 18.5968C14.5259 18.3482 14.3255 18.052 14.1887 17.7253C14.0518 17.3986 13.9813 17.048 13.9813 16.6938C13.9813 16.3396 14.0517 15.9889 14.1884 15.6622C14.3252 15.3355 14.5255 15.0392 14.7778 14.7906C15.0302 14.5421 15.3294 14.3461 15.6581 14.2143C15.9869 14.0825 16.3386 14.0173 16.6927 14.0226C17.394 14.0333 18.063 14.3194 18.5552 14.8191C19.0474 15.3188 19.3233 15.9921 19.3233 16.6935C19.3233 17.3949 19.0474 18.0681 18.5552 18.5678C18.063 19.0676 17.394 19.3536 16.6927 19.3643H16.6933ZM20.9703 13.376C21.0965 13.376 21.2214 13.3511 21.3379 13.3029C21.4544 13.2546 21.5603 13.1839 21.6495 13.0947C21.7387 13.0055 21.8094 12.8996 21.8577 12.7831C21.9059 12.6665 21.9308 12.5417 21.9308 12.4155C21.9308 12.2894 21.9059 12.1645 21.8577 12.048C21.8094 11.9315 21.7387 11.8256 21.6495 11.7364C21.5603 11.6472 21.4544 11.5765 21.3379 11.5282C21.2214 11.4799 21.0965 11.4551 20.9703 11.4551C20.7156 11.4551 20.4713 11.5563 20.2912 11.7364C20.1111 11.9165 20.0099 12.1608 20.0099 12.4155C20.0099 12.6703 20.1111 12.9145 20.2912 13.0947C20.4713 13.2748 20.7156 13.376 20.9703 13.376Z" fill="#5F8670" />
								  </svg>
							   </div>
								   <div class="contact-list">
									  <span>
									  @if($user->instagram)<a href="<?php echo str_contains($user->instagram, '://') ? $user->instagram : 'https://' . $user->instagram ?>" target="_blank">{{$user->instagram}}</a>@endif
									  </span>
								   </div>
							</div>
							@endif
						
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-xl-6 col-lg-6 ">
               <div class="boco_gallry_sec">
                  <div class="owl-slider cstm_slider">
                     <?php if ($gallery->count() > 0) {
                        $counter = 0; ?>
                     <div id="carousel" class="owl-carousel">
                        @foreach ($allgallery as $g1)
                        <main class="gallery my_cstm_gallery" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                           <div class="item">
                              <img src="{{ url('/') }}/image/user_profile/{{$g1->img_name}}" alt=" ">
                           </div>
                        </main>
                        @endforeach
                     </div>
                     <?php } ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
	  </section>
	  
	  
     <section class="abotus-section-kandor">  
      <!-- ========================== about business start ========================== -->
      <div class="container">
         <div class="col-lg-12 new_section">
            @if ($p->profile_description!='')
               <div class="profile_detail_decs mb-4 mt-4">
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="desc_content justify-content-center d-flex align-items-center text-center flex-column">
                           <h3 class="titles_desc">About the business</h3>
                           <div id="description_view">
                              <span id="description_view_val">
                                 <p> {{ $p->profile_description}}</p>
                              </span>
                              <div class="learn-more-new" id="collapsed_button">
                                 <a class="learn-more-new toggle-link">Learn More</a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            @endif
         </div>
      </div>
      <!-- ========================== about business end ========================== -->  

      <!-- ========================== basic detail start ========================== -->
      <div class="collapsed_data" id="collapsed_data" style="display: none;">
         <div class="container">
            <div class="col-lg-12 new_section">
               @if ($p->profile_description!='' )
                  <div class="profile_detail_decs">
                     <div class="row">
                        <div class="col-lg-12">
                           <div class="desc_content justify-content-center d-flex align-items-center text-center flex-column">
                              <?php
                              $services = \App\Models\Ad_service::join('user_services', 'user_services.service_id', '=', 'ad_services.id')->join('users', 'users.id', '=', 'user_services.user_id')->where('user_services.user_id', $p->user_id)->get();
                              if (count($services) > 0) { ?>
                                 <ul class="service_lists" id="serv_list">
                                    <?php
                                    foreach ($services as $service) {   ?>
                                       <li><h5>{{ $service->service_name}}</h5></li>
                                    <?php } ?>
                                 </ul>
                              <?php } ?>
                           </div>
                        </div>
                     </div>
                  </div>
               @endif
            </div>
         </div>
   
         <?php if ($main__type != 'product') : ?>
            <div class="container">
               <!---three container-->
               <?php $fac = unserialize($p->facilities);
               if ($fac) { ?>
                  <div class="Pro_feat_aminities mb-4 feature_sec">
                     <div class="row">
                        <div class="col-lg-12 col-md-12">
                           <div class="amenities_header">
                              <h3 class="titles_desc text-center">Features & Amenities</h3>
                           </div>
                           <ul class="facilities_lists">
                              <?php
                              foreach ($fac as $fa) {
                                 $fac_img = \App\Models\Ad_facility::where('fac_name', $fa)->first();
                              ?>
                                 <li>
                                    <div class="feature_img_sec">
                                       <?php if ($fac_img->image) { ?>
                                          <span class="ami-round">
                                             <img src="{{ Storage::disk('s3')->url('image/facilities/'.$fac_img->image) }}" />
                                          </span>
                                       <?php } else { ?>
                                          <span>
                                             <img src="{{ url('/') }}/image/default icon.png/" />
                                          </span>
                                       <?php } ?>
                                       <h5><?php echo $fa;  ?></h5>
                                    </div>
                                 </li>
                              <?php  } ?>
                           </ul>
                        </div>
                     </div>
                  </div>
               <?php } ?>
            </div>
         <?php endif; ?>
   
         <?php if ($main__type !=  'product') : ?>
            <div class="slot-section mb-4 mt-4">
               <div class="container">
                  <div class="amenities_header">
                     <h3 class="titles_desc text-center">Opening Hours</h3>
                  </div>
                  <div class="col-lg-12" style="margin: 0 auto;">
                     <div class="compny_timezonee">
                        <div class="timezone_slote">
                           <div class="top-slot-txt d-flex" style="justify-content: space-between;padding: 0px 3px;">
                              <h4 class="slot-txt">Day of this Week</h4>
                              <h4 class="slot-txt">Hours of Open</h4>
                           </div>
                           <div class="inner-timezone">
                              <?php
                              $iCostPerHour = $p->service_price_per_hour;
                              $timespent = '08:15:00';
   
                              $timeparts = explode(':', $timespent);
                              $pay = $timeparts[0] * $iCostPerHour + $timeparts[1] / 60 * $iCostPerHour;
                              if ($service_timesloat) {
                                 foreach ($service_timesloat as $key => $slot) {
                                    if (in_array($key, $set_services_selected_day)) {
                              ?>
                                 <div class="VenueOpeningTimes-module--open--e78b75">
                                    <div class="Inline-module_inline" id="heading<?php echo  $key; ?>">
                                       <div class="Inline-module_inline__1aHBb">
                                          <span class="Text-module_body"><?php echo  $key; ?></span>
                                       </div>
                                       <div class="Inline-module_xs">
                                          <?php if ($slot) { ?>
                                             <span class="Text-module_body__2lxF8">{{$slot[0]["start_time"]}}</span>
                                             <span class="Text-module_body__2lxF8">–</span>
                                             <span class="Text-module_body__2lxF8">{{$slot[0]["end_time"]}}</span>
                                             <span class="Text-module_body__2lxF8 last_child show-1-yes accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo  $key; ?>" aria-expanded="false" aria-controls="collapse<?php echo  $key; ?>">
                                                <i class="fa-solid fa-chevron-down"></i></span>
                                             <span class="Text-module_body__2lxF8 last_child hide-1-yes">
                                                <i class="fa-solid fa-chevron-up"></i></span>
                                          <?php } ?>
                                       </div>
                                    </div>
									
                                    <div id="collapse<?php echo  $key; ?>" class="collapse" aria-labelledby="heading<?php echo  $key; ?>" data-bs-parent="#accordionExample">
                                       <ul>
                                          <?php if ($slot) {
                                             foreach ($slot as $slots) {
                                                $dateTimeObject1 = date_create($slots["start_time"]);
                                                $dateTimeObject2 = date_create($slots["end_time"]);
                                                $interval = date_diff($dateTimeObject1, $dateTimeObject2);
   
                                                $timetotal = $interval->h . ':' . $interval->i . ':' . $interval->s;
                                                $timeparts = explode(':', $timetotal);
                                                $pay = round($timeparts[0] * $iCostPerHour + $timeparts[1] / 60 * $iCostPerHour);
                                                echo "<li>" . $slots["start_time"] . ' - ' . $slots["end_time"] . "</li>";
                                          ?>
   
                                          <?php }
                                          } ?>
                                       </ul>
                                    </div>
                                 </div>
                              <?php }
                                 }
                              } ?>
                           </div>
   
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         <?php endif; ?>
   
         <div class="container">
            <?php if ($main__type != 'product') : ?>
               <div class="profile_prepare_sc mb-4">
                  <div class="row justify-content-center">
                     @if($p->how_to_prepare)
                        <div class="col-lg-6 mt-3">
                           <div class="prepare_content">
							   <div class="shine-prepare-box">
								  <img class="pres-img" src="/assets/Kandor_images/prepare-icon.svg">
								</div>
                              <h3 class="titles_desc" style="color: #323232 !important;">How to prepare</h3>
                              <p class="add-read-more show-less-content">{{$p->how_to_prepare}}</p>
                           </div>
                        </div>
                     @endif
   
                     @if($p->how_to_get_there)
                        <div class="col-lg-6 mt-3">
                           <div class="prepareget_content">
								<div class="shine-prepare-box">
								   <img class="pres-img" src="/assets/Kandor_images/prepare-icon.svg">
								</div>
                              <h3 class="titles_desc" style="color: #323232 !important;">How to access my location</h3>
                              <p class="add-read-more show-less-content">{{$p->how_to_get_there}}</p>
                           </div>
                        </div>
                     @endif
                  </div>
               </div>
            <?php endif; ?>
   
            @if($p->terms_title)
               <div class="profile_get_sc">
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="prepareget_content" style="height: auto;">
							<div class="shine-prepare-box">
                               <img class="pres-img" src="/assets/Kandor_images/prepare-icon.svg">
                            </div>
                           <h3 class="titles_desc" style="color: #323232 !important;">Customer terms of use</h3>
                           <div class="new_term_class">{!! $p->terms_title !!}</div>
                        </div>
                     </div>
                  </div>
               </div>
            @endif
         </div>
      </div>
      <!-- ========================== basic detail end ========================== -->

	  </section>

	<section class="map-kandor-section ">
      <!-- ========================== map start ========================== -->
      <div class="col-lg-12">
         <div class="pro_detail_map">
            <?php
               $user__ip = '101.167.184.0';
               $locationdata = \Location::get($user__ip);
               $lat = $locationdata->latitude;
               $lng = $locationdata->longitude;

               $latitude = $user->latitude != '' && $user->latitude != null ? $user->latitude : $lat;
               $longitude = $user->longitude != '' && $user->longitude != null ? $user->longitude : $lng;
            ?>

            <?php if ($is_multi_location_exist == 'yes') : ?>

               <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}"></script>
               <div id="map" style="position: relative; width: 100%; height: 600px;"></div>
               <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" onclick="openGoogleMapsURL('<?= urlencode($final_locations[0]['full_address']) ?>')"></div>
               <script>
                  function initMap() {
                     var map = new google.maps.Map(document.getElementById('map'), { zoom: 9, center: {lat: 0, lng: 0} });
                     var addresses = [<?php foreach($final_locations as $address): ?>'<?= addslashes($address['full_address']) ?>', <?php endforeach; ?>];
                     var geocoder = new google.maps.Geocoder();
                     addresses.forEach(function(address) { geocodeAddress(geocoder, map, address);});
                  }
                  function geocodeAddress(geocoder, map, address) {
                     geocoder.geocode({'address': address}, function(results, status) {
                        if (status === 'OK') { var marker = new google.maps.Marker({ map: map, position: results[0].geometry.location}); map.setCenter(results[0].geometry.location);
                        } else {
                           console.error('Geocode was not successful for the following reason: ' + status);
                        }
                     });
                  }
                  window.onload = function() {initMap();};
               </script>

            <?php else: ?>

               <div style="position: relative; width: 100%; height: 100%; cursor: pointer;">
                  <iframe class="map_custm" src="//maps.google.com/maps?q=<?= $latitude ?>,<?= $longitude ?>&amp;z=15&amp;output=embed" width="100%" height="100%" style="position: absolute; top: 0; left: 0;"></iframe>
                  <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" onclick="openGoogleMaps(<?= $latitude ?>, <?= $longitude ?>)"></div>
               </div>

            <?php endif; ?>

         </div>
      </div>
      <!-- ========================== map end ========================== -->
      </section>


    <section class="all-list-product-services overflow-hidden">
      <!-- ========================== Multiple location start ========================== -->
      <?php if (count($final_locations) > 0): ?>
         <div class="multiple_location_section " id="multiple_location_section">
            <div class="container">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="location_dropdown services_heading">
                        <label class="ml_dropdown" for="ml_dropdown">Select Location</label>
                        <div class="map_icon">
                           <i class="fas fa-map-marker-alt location-filter-new"></i>
                           <select name="location" id="ml_dropdown" onchange="change_location()">
                              <?php foreach ($final_locations as $loc_key => $location) : ?>
                                 <?php
                                 $selected = '';
                                 if (isset($_GET['location']) && $_GET['location'] != '') {
                                    if ($_GET['location'] == $location['trimmed_postcode']) {
                                       $selected = 'selected';
                                    }
                                 } else {
                                    if ($loc_key == 0) {
                                       $selected = 'selected';
                                    }
                                 }
                                 ?>
                                 <option data-loc-key="<?php echo $loc_key ?>" data-trimmed-postcode="<?php echo $location['trimmed_postcode'] ?>" <?php echo $selected; ?> value="<?php echo $location['postcode']; ?>"><?php echo $location['full_address']; ?></option>
                              <?php endforeach; ?>
                           </select>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      <?php endif; ?>
      <!-- ========================== Multiple location End ========================== -->





      <!-- ========== show service list start =========== -->
      <?php if ($main__type !=  'product') : ?>
         <?php if ($p->i_deliver_online_sessions == 'true' || $p->i_travel_to_you == 'true' || $p->you_travel_to_me == 'true') : ?>

            <?php $ss = !empty($ser) ? count(array_filter($ser, fn($sr) => in_array($sr['service_type'], ['option1', 'option2', 'option3']))) : 0;?>

            <?php if($ss > 0) : ?>
			
               <div class="Product-list-section services-list-section " id="servicesListSection">
                  <div class="container">
                     <div class="products_heading main_service_heading">
                        <h3 class="titles_description text-center">Service List</h3>
                     </div>

                     <div class="row services-list-block profile-product-block">
                        <div id="services-carousel" class="owl-carousel">
                           <?php if (!empty($ser)) : ?>
                              <?php foreach ($ser as $key => $sr) : ?>
                                 
                                 <?php if ($sr['service_type'] == 'option1' || $sr['service_type'] == 'option2' || $sr['service_type'] == 'option3') : ?>
                                    <?php

                                       $is_revenue_split_exist_for_service = 'no';
                                       if (isset($sr['revenue_split']) && !empty($sr['revenue_split'])) {
                                          $is_revenue_split_exist_for_service = 'yes';
                                       }

                                       $detail_url = url('/details').'/'.$sp_id.'/'.$key;
                                       $ml_enable = 0;
                                       if (count($final_locations) > 0){
                                          $ml_enable = 1; 
                                       }

                                       $sale_perc = '';
                                       $actual_price = '';
                                       $full_cut_price = '';
                                       if ($is_revenue_split_exist_for_service == 'yes') {
                                          $sale_perc = isset($sr['revenue_split']) && $sr['revenue_split'] != '' && $sr['revenue_split']['sale_perc'] != '' ? $sr['revenue_split']['sale_perc'] : '';

                                          $actual_price = isset($sr['revenue_split']) && $sr['revenue_split'] != '' && $sr['revenue_split']['actual_price'] != '' ? $sr['revenue_split']['actual_price'] : '';

                                          $full_cut_price = isset($sr['revenue_split']) && $sr['revenue_split'] != '' && $sr['revenue_split']['full_price'] != '' ? $sr['revenue_split']['full_price'] : '';

                                          $curramt = $actual_price != '' ? $actual_price : '';
                                       } else {
                                          if ($is_multi_location_exist == 'yes') {
                                             if ($sr['location_details']['cost'] != '') {
                                                $curramt = $sr['location_details']['cost'];
                                             } else {
                                                $curramt = '';
                                             }

                                             if ($sr['location_details']['sale_perc'] != '') {
                                                $sale_perc = $sr['location_details']['sale_perc'];
                                             } else {
                                                $sale_perc = '';
                                             }

                                             if ($sr['location_details']['full_cut_price'] != '') {
                                                $full_cut_price = $sr['location_details']['full_cut_price'];
                                             } else {
                                                $full_cut_price = '';
                                             }
                                          } else {
                                             $curramt = $sr['price'];
                                          }
                                       }

                                       $ser_status = 'false';
                                       if (isset($sr['service_type']) && !empty($sr['service_type'] && $sr['service_type'] == 'option1')) {
                                          $ser_status = 'true';
                                       } else if (isset($sr['service_type']) && !empty($sr['service_type'] && $sr['service_type'] == 'option2')) {
                                          $ser_status = 'true';
                                       }
                                       $currsymbol = '£';
                                       $currsymbolchar = 'GBP';

                                       $is_subscription = 0;
                                       $subscription_interval = '';
                                       if (isset($sr['service_subscription']) && $sr['service_subscription'] != '0') {
                                          $is_subscription = $sr['service_subscription'];
                                          if ($is_subscription) {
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
                                    ?>

                                    <?php
                                       $service_product_gender_type = '';
                                       if(isset($sr['gender_type']) && $sr['gender_type'] != 'no-preference' && $sr['gender_type'] != ''){
                                          $service_product_gender_type = $sr['gender_type'];
                                       }
                                    ?>
                                    <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>

                                       <div class="col-md-3 col-lg-3 col-sm-6 services-listing-card main_service" onclick="redirect_to_detail('<?php echo $detail_url ?>', '<?php echo $ml_enable ?>')">
                                          <div class="services-product-item-category">
                                             <div class="services-product-category-image">
                                                <?php if (isset($sr['product_image']) && $sr['product_image'] && $sr['product_image'] != '') : ?>
                                                   <img  class="services-product-category-inner-image" src="{{ url('image/product/' . $sr['product_image']) }}">
                                                <?php else : ?>
                                                   <img class="services-product-category-inner-image"  src="{{ url('image/default-image.jpg') }}">
                                                <?php endif; ?>
                                             </div>

                                             <div class="services-product-category-content">
                                                <h3 class="services-product-category-heading"><?php echo $sr['name']; ?></h3>
                                                <?php
                                                   if (isset($sr['service_desc'])) {
                                                      $service_desc = $sr['service_desc'];
                                                      if (strlen($service_desc) > 100) {
                                                         $short_desc = substr($service_desc, 0, 100) . '...';
                                                         echo "<span class='short-desc'>$short_desc</span>";
                                                      } else {
                                                         echo "<p class='k-note'>$service_desc</p>";
                                                      }
                                                   }
                                                ?>

                                                <div class="services-durationn">
                                                   <?php
                                                      $time__ = '';
                                                      if (!empty($sr['hours'])) {
                                                         $time__ = $sr['hours'];
                                                      }
                                                      if ($sr['hours'] && $sr['minutes']) {
                                                         $time__ = $sr['hours'] . ":" . $sr['minutes'];
                                                      }
                                                   ?>

                                                   <p class="kn-time"><?php echo $time__ ?> Hours</p>
                                                   <p class="kn-notes">
                                                      <?php $service_type = $sr['service_type'];
                                                         if ($service_type == 'option1') {
                                                            echo 'Online (I deliver online sessions)';
                                                         } elseif ($service_type == 'option2') {
                                                            echo 'Mobile (I travel to you)';
                                                         } elseif ($service_type == 'option3') {
                                                            echo 'Location (You travel to me)';
                                                         } elseif ($service_type == 'option4') {
                                                            echo 'Product (I send products to you)';
                                                         }
                                                      ?>
                                                   </p>
                                                </div>
                                          
                                                <?php echo $is_subscription != 0 ? "<div class='sub_interval_dv'><span class='sub_interval'> (" . $subscription_interval . ")</span></div>" : "<div class='sub_interval1_dv'><span class='sub_interval1'>---</span></div>" ?>
                                          
                                                <?php if ($company_pay_for_category == 1 && isset($sr['service__cat']) && !empty($sr['service__cat'])) : ?>
                                                   
                                                   <?php if (count(array_intersect(explode(',', $sr['service__cat']), $company_category)) > 0) : ?>

                                                      <div class="pr-btn">
                                                         @if (Auth::check())
                                                            <span class="services-product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                         @else
                                                            <span class="services-product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                         @endif
                                                      </div>

                                                   <?php else: ?>
                                                      <p class="text-danger">Not included in your wellness allowance</p>
                                                   <?php endif; ?>

                                                <?php else: ?>
                                                   
                                                   @if (Auth::check())
                                                      <span class="services-product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                   @else
                                                      <span class="services-product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                   @endif

                                                <?php endif; ?>

                                                <?php if ($sale_perc != '') : ?>

                                                   <div class="dis-price">
                                                      <span class='sub_sale'>SALE - {{$sale_perc}}%</span>
                                                   </div>

                                                <?php endif; ?>
                                       
                                                <div class="services-price-range">
                                                   <div class="with_salse_price">
                                                      <p class="current-proce-new">
                                                         @if($curramt == 0 || $curramt == 00 || $curramt == 00.00 || $curramt == 0.00 || $curramt == 0.0 || $curramt == "")
                                                            Free
                                                         @else
                                                            <?php echo $currsymbol . $curramt; ?>
                                                         @endif
                                                      </p> 
                                                      <?php if ($full_cut_price != '') : ?>
                                                         <p class="sale-pricess">£{{$full_cut_price}}</p>
                                                      <?php endif; ?>    
                                                   </div>
                                                </div>

                                                <!-- badge condition start -->
                                                <?php if($curramt > 0.01 && $curramt < 25): ?>
                                                   <div class="affordable new-badge">
                                                      <img class="aff-img" src="{{ url('assets/Kandor_images/affordable.svg') }}">
                                                      <p class="aff-para">Affordable Option</p>
                                                   </div>
                                                <?php elseif($curramt == 0 || $curramt == 00 || $curramt == 00.00 || $curramt == 0.00 || $curramt == 0.0 || $curramt == ""): ?>
                                                   <div class="affordable new-badge">
                                                      <img class="aff-img" src="{{ url('assets/Kandor_images/affordable.svg') }}">
                                                      <p class="aff-para">Free Option</p>
                                                   </div>
                                                <?php endif; ?>   
                                                <!-- badge condition end -->
                                             </div>
                                          </div>
                                       </div>

                                    <?php endif; ?>
                           
                           
                                 <?php endif; ?>

                              <?php endforeach; ?>
                           <?php endif; ?>
                        </div>
                     </div>
					
                  </div>
               </div>
			   
            <?php endif; ?>
         <?php endif; ?>
      <?php endif; ?>
      <!-- ========== show service list end =========== -->




      <!-- ========== show product list start =========== -->
      <?php if ($main__type ==  'product' || $main__type ==  'both') : ?>
         <?php if ($p->i_send_products_to_you == 'true') : ?>

            <?php $pd = !empty($prod) ? count(array_filter($prod, fn($pr) => $pr['service_type'] == 'option4')) : 0; ?>

            <?php if($pd > 0) : ?>
               <div class="Product-list-section healthy-section ">
                  <div class="container">
                     <div class="products_heading main_product_heading">
                        <h3 class="titles_description text-center">Product List</h3>
                     </div>

                     <div class="row profile-product-block">
                        <div id="product-carousel" class="owl-carousel">
                           <?php if (!empty($prod)) : ?>
                              <?php foreach ($prod as $key => $pr) : ?>
                                 <?php if ($pr['service_type'] == 'option4') : ?>
                                    <?php
                                       $is_revenue_split_exist_for_product = 'no';
                                       if (isset($pr['revenue_split']) && !empty($pr['revenue_split'])) {
                                          $is_revenue_split_exist_for_product = 'yes';
                                       }

                                       $detail_url = url('/details').'/'.$sp_id.'/'.$key;
                                       $ml_enable = 0;
                                       if (count($final_locations) > 0){
                                          $ml_enable = 1; 
                                       }

                                       $sale_perc = '';
                                       $actual_price = '';
                                       $full_cut_price = '';
                                       if ($is_revenue_split_exist_for_product == 'yes') {
                                          $sale_perc = isset($pr['revenue_split']) && $pr['revenue_split'] != '' && isset($pr['revenue_split']['sale_perc']) && $pr['revenue_split']['sale_perc'] != '' ? $pr['revenue_split']['sale_perc'] : '';

                                          $actual_price = isset($pr['revenue_split']) && $pr['revenue_split'] != '' && isset($pr['revenue_split']['actual_price']) && $pr['revenue_split']['actual_price'] != '' ? $pr['revenue_split']['actual_price'] : '';

                                          $full_cut_price = isset($pr['revenue_split']) && $pr['revenue_split'] != '' && isset($pr['revenue_split']['full_price']) && $pr['revenue_split']['full_price'] != '' ? $pr['revenue_split']['full_price'] : '';

                                          $curramt = $actual_price != '' ? $actual_price : '';
                                       } else {
                                          if ($is_multi_location_exist == 'yes') {
                                             if (isset($pr['location_details']['cost']) && $pr['location_details']['cost'] != '') {
                                                $curramt = $pr['location_details']['cost'];
                                             } else {
                                                $curramt = '';
                                             }

                                             if (isset($pr['location_details']['sale_perc']) && $pr['location_details']['sale_perc'] != '') {
                                                $sale_perc = $pr['location_details']['sale_perc'];
                                             } else {
                                                $sale_perc = '';
                                             }

                                             if (isset($pr['location_details']['full_cut_price']) && $pr['location_details']['full_cut_price'] != '') {
                                                $full_cut_price = $pr['location_details']['full_cut_price'];
                                             } else {
                                                $full_cut_price = '';
                                             }
                                          } else {
                                             $curramt = $pr['price'];
                                          }
                                       }

                                       $ser_status = 'false';
                                       if (isset($pr['service_type']) && !empty($pr['service_type'] && $pr['service_type'] == 'option1')) {
                                          $ser_status = 'true';
                                       } else if (isset($pr['service_type']) && !empty($pr['service_type'] && $pr['service_type'] == 'option2')) {
                                          $ser_status = 'true';
                                       }
                                       $currsymbol = '£';
                                       $currsymbolchar = 'GBP';

                                       $is_subscription = 0;
                                       if (isset($pr['service_subscription']) && $pr['service_subscription'] != '0') {
                                          $is_subscription = $pr['service_subscription'];
                                          if ($is_subscription) {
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
                                    ?>

                                    <?php
                                       $service_product_gender_type = '';
                                       if(isset($pr['gender_type']) && $pr['gender_type'] != 'no-preference' && $pr['gender_type'] != ''){
                                          $service_product_gender_type = $pr['gender_type'];
                                       }
                                    ?>
                                    <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>

                                       <div class="col-md-3 col-lg-3 col-sm-6 services-listing-card main_product" onclick="redirect_to_detail('<?php echo $detail_url ?>', '<?php echo $ml_enable ?>')">
                                          <div class="services-product-item-category">
                                             <div class="services-product-category-image">
                                                <?php if (isset($pr['product_image']) && $pr['product_image'] && $pr['product_image'] != '') : ?>
                                                   <img  class="services-product-category-inner-image" src="{{ url('image/product/' . $pr['product_image']) }}">
                                                <?php else : ?>
                                                   <img class="services-product-category-inner-image"  src="{{ url('image/default-image.jpg') }}">
                                                <?php endif; ?>
                                             </div>
                                             <div class="services-product-category-content">
                                                <h3 class="services-product-category-heading"><?php echo $pr['name']; ?></h3>
                                                <?php
                                                   if (isset($pr['service_desc'])) {
                                                      $service_desc = $pr['service_desc'];
                                                      if (strlen($service_desc) > 100) {
                                                         $short_desc = substr($service_desc, 0, 100) . '...';
                                                         echo "<span class='short-desc'>$short_desc</span>";
                                                      } else {
                                                         echo "<p class='k-note'>$service_desc</p>";
                                                      }
                                                   }
                                                ?>
                                          
                                                <?php echo $is_subscription != 0 ? "<div class='sub_interval_dv'><span class='sub_interval'> (" . $subscription_interval . ")</span></div>" : "<div class='sub_interval1_dv'><span class='sub_interval1'>---</span></div>" ?>
                                          
                                                <?php if ($company_pay_for_category == 1 && isset($pr['service__cat']) && !empty($pr['service__cat'])) : ?>
                                                   <?php if (in_array($pr['service__cat'], $company_category)) : ?>
                                                      <div class="pr-btn">
                                                         @if (Auth::check())
                                                            <span class="services-product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                         @else
                                                            <span class="services-product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                         @endif
                                                      </div>
                                                   <?php else: ?>
                                                      <p>Not included in your wellness allowance</p>
                                                   <?php endif; ?>
                                                <?php else: ?>
                                                   @if (Auth::check())
                                                      <span class="services-product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                   @else
                                                      <span class="services-product-category-link" style="color: #9146FA;">More Information &gt;</span>
                                                   @endif
                                                <?php endif; ?>
                                                <?php if ($sale_perc != '') : ?>
                                                   <div class="dis-price">
                                                      <span class='sub_sale'>SALE - {{$sale_perc}}%</span>
                                                   </div>
                                                <?php endif; ?>
                                                <div class="services-price-range">
                                                   <div class="with_salse_price">
                                                      <p class="current-proce-new">
                                                         @if($curramt == 0 || $curramt == 00 || $curramt == 00.00 || $curramt == 0.00 || $curramt == 0.0 || $curramt == "")
                                                            Free
                                                         @else
                                                            <?php echo $currsymbol . $curramt; ?>
                                                         @endif
                                                      </p> 
                                                      <?php if ($full_cut_price != '') : ?>
                                                         <p class="sale-pricess">£{{$full_cut_price}}</p>
                                                      <?php endif; ?>    
                                                   </div>
                                                </div>
                                                <!-- badge condition start -->
                                                <?php if($curramt > 0.01 && $curramt < 25): ?>
                                                   <div class="affordable new-badge">
                                                      <img class="aff-img" src="{{ url('assets/Kandor_images/affordable.svg') }}">
                                                      <p class="aff-para">Affordable Option</p>
                                                   </div>
                                                <?php elseif($curramt == 0 || $curramt == 00 || $curramt == 00.00 || $curramt == 0.00 || $curramt == 0.0 || $curramt == ""): ?>
                                                   <div class="affordable new-badge">
                                                      <img class="aff-img" src="{{ url('assets/Kandor_images/affordable.svg') }}">
                                                      <p class="aff-para">Free Option</p>
                                                   </div>
                                                <?php endif; ?>   
                                                <!-- badge condition end -->
                                             </div>
                                          </div>
                                       </div>

                                    <?php endif; ?>               
                                 <?php endif; ?>
                              <?php endforeach; ?>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
            <?php endif; ?>

         <?php endif; ?>
      <?php endif; ?>
      <!-- ========== show product list end =========== -->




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
         <input type="hidden" id="current_selected_address" name="current_selected_address">
         <input type="hidden" id="current_selected_postcode" name="current_selected_postcode">
         <input type="hidden" id="current_selected_address_key" name="current_selected_address_key">
         <input type="hidden" id="order_journey" name="order_journey" value="<?php echo $order_journey ?>">
      </form>
   </section>
   
    @if ($get_all_google_reviews)
   @if (count($get_all_google_reviews['reviews']) > 0)
   <section class="google-review-section">
     <div class="container">
                 
					  <div class="row">
						<div class="col-lg-12 boco-google-review mb-4 mt-4">
							<div class="amenities_header">
							   <h3 class="titles_description text-center">Google Reviews</h3>
							</div>
						</div>
						</div>
                        <div class="row review_box">
                           <div class="col-md-8">
                              @foreach($get_all_google_reviews['reviews'] as $key => $g_review)
                              <div class="rr_box_1">
                                 <div class="review_r d-flex mb-4">
                                    <div class="cus_image me-3">
                                       <img src="<?= $g_review['profile_photo_url'] ?>" alt="">
                                    </div>
                                    <div class="msg">
                                       <div class="name-date d-flex">
                                          <div class="name">
                                             <h4>{{$g_review['author_name']}}</h4>
                                          </div>
                                          <div class="date"><span> <?php echo date('d F, y', $g_review['time']) ?> </span></div>
                                       </div>
                                       <i data-star="{{$g_review['rating']}}"></i>
                                       <p>{{$g_review['text']}}</p>
                                    </div>
                                 </div>
                              </div>
                              @endforeach
                           </div>
   
                           <div class="col-md-4">
                              <div class="top-all-review">
                                 <div class="all-reviews">
                                    <div class="top-rates">
                                       <span class="rest-rate">{{$get_all_google_reviews['rating']}}</span>
                                       <span class="all-rate">/5</span>
                                    </div>
                                    <div class="star_rr star-r">
                                       <span><i data-star="{{$get_all_google_reviews['rating']}}"></i></span>
                                    </div>
                                    <span style="color: #656565;margin: 10px auto;">From {{$get_all_google_reviews['user_ratings_total'] }} Reviews</span>
                                 </div>
                              </div>
                           </div>
                        </div>
					 </div>
				   </section>
					@endif
					@endif
	
	
	
	
	
      <!-- ================Let See Shaping Up Section Start ================ -->
      @if($userlist->show_accreditation == 1 && count($accreditation) > 0) 
         <section class="let_see_kandor_sect-new" id="complete_your_assessment">
            <div class="container">
               <div class="kandor_row_cstm">
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="kandor_header_cstm">
                           <!-- <h2>Lorem Ipsum</br><span style="color: #fff;"> ut labore et dolore.</span></h2> -->
                           <h2><span style="color: #fff;">Our Accreditations</span></h2>
                        </div>
                     </div>
                  </div>
                  <div class="questionnaire_kandor_cstm new_result_box">
                     <!-- =================== questionnaire results section start =================== -->
                     <div class="questionnaire_result_box">
                        <div class="right_part">
                           <div class="pillar_data">
                              <div class="row justify-content-center align-items-center text-center">
                                 <div class="owl-carousel owl-theme level-slider">
                                    @if(count($accreditation) > 0)   
                                       @foreach($accreditation as $key=>$value)
                                          <div class="col-lg-2 col-md-4 col-sm-6 loop-item-kendor">
                                             <div class="pillar_box_kandor pillar_tab" id="section_pillar_tab">
                                                <div class="pillar_box">
                                                   <img class="certificate-background-img" src="{{ url('/') }}/image/accreditation/{{$value->img_name}}">
                                                   <span class="iso-no">{{$value->accreditation_text}}</span>
                                                </div>
                                             </div>
                                          </div>
                                       @endforeach
                                    @endif       
                                 </div>
                              </div>
                           </div>
                        </div>
                  
                     </div>
                  </div>
                  <!-- =================== questionnaire results section end ===================-->
               </div>
            </div>
         </section>
      @endif
      <!-- ================Let See Shaping Up Section End ================ -->


	<section class="welness_listing"    @if($userlist->show_accreditation == 1 && count($accreditation) > 0) style="background-color: #9d54fc;position: relative;"   @endif >
	   <!-- Wellness Categories Component -->  
	   <x-kandor-wellness-categories />
	   <img class="botm-img" src="/assets/Kandor_images/bat-we.png">
	</section>

   <!-- Modal -->
   <div class="modal fade image_model" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title header_title" id="staticBackdropLabel">{{ $user->business_name}}</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               <div class="container-fluid">
                  <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12">
                        @if($allgallery->count() > 0)
                           <div class="containerr">
                              @foreach ($allgallery as $g1)
                              <div class="itemm">
                                 <a href="{{ url('/') }}/image/user_profile/{{$g1->img_name}}" data-fancybox="gallery"> <img src="{{ url('/') }}/image/user_profile/{{$g1->img_name}}" /></a>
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
   </div>

</x-kandoruser-layout>

   <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-table/1.18.3/bootstrap-table.min.css" rel="stylesheet">
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-table/1.18.3/bootstrap-table.min.js"></script>

   <script> 
      $(document).ready(function(){
         $("#collapsed_button").click(function(){
            $("#collapsed_data").slideToggle("slow");
         });
      });
   </script>

   <script>
      function openGoogleMaps(latitude, longitude) {
         window.open('https://www.google.com/maps?q=' + latitude + ',' + longitude, '_blank');
      }

      function openGoogleMapsURL(address){
         window.open('https://www.google.com/maps?q=' + address, '_blank');      
      }
   </script>

   <script>
      function profile_preview() {
         $.ajax({
            url: "{{ route('business_profile_preview') }}",
            type: "GET",

            beforeSend: function() {
               //$('#preview').html("<label class='text-success'>Image Uploading...</label>");
            },
            success: function(data) {
               $("#modal-body").html(data);
               $("#modalDefault").modal('show');
            }
         });
      }
   </script>

   <script>
      document.addEventListener('DOMContentLoaded', (event) => {
         let urlParams = new URLSearchParams(window.location.search);
         if (urlParams.has('location')) {
            let targetElement = document.getElementById('serv_list');
            if (targetElement) {
               targetElement.scrollIntoView({
                  behavior: 'smooth'
               });
            }
         }
      });

      function change_location() {
         let selectedOption = document.getElementById('ml_dropdown').options[document.getElementById('ml_dropdown').selectedIndex];
         let trimmed_post_code = selectedOption.getAttribute('data-trimmed-postcode');
         let current_url = new URL(window.location.href);
         current_url.searchParams.set('location', trimmed_post_code);
         window.location.href = current_url;
      }
   </script>

   <script>
      function redirect_to_detail(basic_url, is_ml_enable){
         var url = basic_url;
         if(is_ml_enable == 1){
            var selectedOption = document.getElementById('ml_dropdown').options[document.getElementById('ml_dropdown').selectedIndex];
            var loc_key = selectedOption.getAttribute('data-loc-key');
            var final_loc_key = loc_key;

            url += '?loc_key='+final_loc_key
         }
         window.location.href = url;
      }
   </script>

   <script>
      $(".gallery_owl_main img").click(function() {
         $(".maxi").attr("src", $(this).attr("src").replace("100x100", "400x400"));
      });

      var locationValue = "";
      var locationText = "";
      var trimmedPostcode = "";
      var address_key = "";

      var locationDropdown = document.getElementById('ml_dropdown');
      if (locationDropdown) {
         var selectedOption = locationDropdown.options[locationDropdown.selectedIndex];
         locationValue = selectedOption.value;
         locationText = selectedOption.text;
         trimmedPostcode = selectedOption.getAttribute('data-trimmed-postcode');
         address_key = selectedOption.getAttribute('data-loc-key');
      } else {
         locationValue = "";
         locationText = "";
         trimmedPostcode = "";
         address_key = "";
      }

      $('#current_selected_postcode').val(locationValue);
      $('#current_selected_address').val(locationText);
      $('#current_trimmed_postcode').val(trimmedPostcode);
      $('#current_selected_address_key').val(address_key);


      function pay_now(id, strue, amt, status, service_name, sp_id, option, calendar, subscription) {

         var profile_exist = <?php echo $profile_exist ?>;
         var today = new Date();
         var dd = String(today.getDate()).padStart(2, '0');
         var mm = String(today.getMonth() + 1).padStart(2, '0');
         var yyyy = today.getFullYear();
         today = yyyy + '-' + mm + '-' + dd;
         var currsymbolchar = '£';
         var user_id = '{{$user->id}}';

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

         var calenderurl = `{{ url('calendar_view') }}`;
         var directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar;

         if (get_address_key != '') {
            directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&lockey=` + get_address_key + `&currency=` + currsymbolchar;
            calenderurl = `{{ url('calendar_view') }}` + `?lockey=` + get_address_key;
         } else {
            directcheckouturl = `{{ url('checkout') }}/` + 'direct' + `?date=` + today + `&sp=` + sp_id + `&key=` + id + `&currency=` + currsymbolchar;
            calenderurl = `{{ url('calendar_view') }}`;
         }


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
      function fixDiv() {
         var $div = $("#sidebar_profile");
         if ($(window).scrollTop() > $div.data("top")) {
            $('#sidebar_profile').css({
               'position': 'sticky',
               'top': '0',
               'width': '100%'
            });
         } else {
            $('#sidebar_profile').css({
               'position': 'relative',
               'top': 'auto',
               'width': '100%'
            });
         }
      }

      $("#sidebar_profile").data("top", $("#sidebar_profile").offset().top); // set original position on load
      $(window).scroll(fixDiv);
   </script>

   <script>
      $('#services-carousel').owlCarousel({
         loop: false,
         autoplay: false,
         //margin: 10,
         nav: true,
         dots: false,
         items: 4,
         responsive: {
            0: {
               items: 1
            },
            480: {
               items: 1
            },
            767: {
               items: 2
            },
            992: {
               items: 3
            },
			1024: {
               items: 3
            },
			1200: {
               items: 4
            }
         }
      })
   </script>
      <script>
      $('#product-carousel').owlCarousel({
         loop: false,
         autoplay: false,
         //margin: 10,
         nav: true,
         dots: false,
         items: 4,
         responsive: {
            0: {
               items: 1
            },
            480: {
               items: 1
            },
            767: {
               items: 2
            },
			768: {
               items: 2
            },
            992: {
               items: 3
            },
			1024: {
               items: 3
            },
			1200: {
               items: 4
            }
			
         }
      })
   </script>
   
      <script>
      $('.gallery_owl_main').owlCarousel({
         loop: true,
         autoplay: true,
         margin: 20,
         nav: true,
         dots: false,
         items: 3,
         responsive: {
            0: {
               items: 2
            },
            480: {
               items: 2
            },
            767: {
               items: 2
            },
            992: {
               items: 3
            }
         }
      })
   </script>

   <script>
      Fancybox.bind("[data-fancybox]", {});
   </script>

   <script>
      $(document).ready(function() {
         $(".rr_box").slice(0, 1).show();
         if ($(".rr_box").length < 1) {
            $("#seeMore").css("display", "none");
         } else {
            $("#seeMore").css("display", "block");
         }
         $("#seeMore").click(function(e) {
            e.preventDefault();
            $(".rr_box:hidden").slice(0, 1).fadeIn("slow");

            if ($(".rr_box:hidden").length == 0) {
               $("#seeMore").fadeOut("slow");
            }
         });

         $(".itemm").click(function() {
            $('#staticBackdrop').modal('toggle');
         })
      })
   </script>

   <script>
      $("#carousel").owlCarousel({
         autoplay: false,
         rewind: true,
         /* use rewind if you don't want loop */
         margin: 10,

         /*
      animateOut: 'fadeOut',
      animateIn: 'fadeIn',
      */
         responsiveClass: true,
         autoHeight: true,
         autoplayTimeout: 7000,
         smartSpeed: 800,
         nav: false,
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
   </script>

   <script>
      $(document).ready(function() {
         function AddReadMore() {
            var carLmt = 170;
            var readMoreTxt = " ...Read More";
            var readLessTxt = " Read Less";
            $(".add-read-more").each(function() {
               if ($(this).find(".first-section").length)
                  return;

               var allstr = $(this).text();
               if (allstr.length > carLmt) {
                  var firstSet = allstr.substring(0, carLmt);
                  var secdHalf = allstr.substring(carLmt, allstr.length);
                  var strtoadd = firstSet + "<span class='second-section'>" + secdHalf + "</span><span class='read-more'  title='Click to Show More'>" + readMoreTxt + "</span><span class='read-less' title='Click to Show Less'>" + readLessTxt + "</span>";
                  $(this).html(strtoadd);
               }
            });
            $(document).on("click", ".read-more,.read-less", function() {
               $(this).closest(".add-read-more").toggleClass("show-less-content show-more-content");
            });
         }

         AddReadMore();
      });
   </script>

   <script>
      $(document).ready(function() {
         function adjustTableSettings() {
            var isMobile = $(window).width() < 768; // Define mobile width
            $('#table').bootstrapTable('destroy').bootstrapTable({
               cardView: isMobile
            });
         }

         adjustTableSettings(); // Adjust on load
         $(window).resize(adjustTableSettings); // Adjust on window resize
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
   var service_count = $('.main_service').length;
   var product_count = $('.main_product').length;
   if(service_count == 0){
      $('.main_service_heading').hide();
   }
   if(product_count == 0){
      $('.main_product_heading').hide();
   }
   
</script>