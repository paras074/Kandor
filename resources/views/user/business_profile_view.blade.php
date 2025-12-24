<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="<?php echo url('assets/css/owl.carousel.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <?php

        $bbb = auth()->user()->id;
        $get_bb_user_data = \App\Models\User::where('id', $bbb)->first();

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
                if (!$location_found && isset($_GET['location']) && $_GET['location'] != '') {?> <script>
                    window.location.href = '{{ url('homenew ') }}';</script> <?php
                }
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

                //   dd($ser);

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

    <div class="sp_view_profile">

        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-5">
                <div id="sidebar_profile" class="pro_sidebar_cstm justify-content-center d-flex">
                    <div class="view_log_sc" id="logo_view">@if ($p->profile_logo!='') <img src="{{ url('/') }}/image/user_profile/{{ $p->profile_logo}}" /> @else <img src="{{ url('/') }}/image/no_logo.png" /> @endif
                        <span class="badge">
                            <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 34 32" width="34" height="32">
                                <style>
                                    .s0 {
                                        fill: #ffffff
                                    }
                                    .s1 {
                                        fill: #FAD200
                                    }
                                </style>
                                <path id="Shape 1" class="s0" d="m5 10.6h22v11.2h-22z"></path>
                                <path id="Layer" fill-rule="evenodd" class="s1" d="m12.2 31.8l-2.8-4.7-5.3-1.2 0.5-5.4-3.6-4.2 3.6-4.1-0.5-5.4 5.3-1.2 2.8-4.7 5 2.1 5-2.1 2.8 4.7 5.3 1.2-0.5 5.4 3.6 4.1-3.6 4.2 0.5 5.4-5.3 1.2-2.8 4.7-5-2.1zm3.5-10.3l8.3-8.3-2.1-2.1-6.2 6.2-3.2-3.1-2.1 2.1z"></path>
                            </svg>
                        </span>
                    </div>

                    <div class="titles_views" id="title_view">
                        <div class="addres_cstm">
                            <span id="title_view_val" class="val_view_titles">
                                <h3>{{ $user->business_name}}</h3>
                            </span>
                            <div class="iconn d-flex justify-content-center">
                                <p>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.18901 15.4364H8.56358V11.3127H14.7491V13.7704L17.8941 10.6254L14.7491 7.45293V9.93814H8.29966C7.98443 9.93814 7.72051 10.0435 7.50791 10.2543C7.29531 10.4651 7.18901 10.7262 7.18901 11.0378V15.4364ZM12.0055 23.9999C11.7287 23.9999 11.4552 23.945 11.1849 23.835C10.9155 23.7232 10.669 23.5564 10.4454 23.3346L0.665333 13.5546C0.44357 13.3329 0.27679 13.0882 0.164992 12.8206C0.0531943 12.553 -0.00178841 12.2813 4.43406e-05 12.0055C0.00187709 11.7297 0.0568598 11.4561 0.164992 11.1849C0.273125 10.9136 0.439905 10.6671 0.665333 10.4454L10.4454 0.665333C10.6671 0.44357 10.9118 0.27679 11.1794 0.164992C11.447 0.0531943 11.7187 -0.00178841 11.9945 4.43406e-05C12.2703 0.00187709 12.5439 0.0568598 12.8151 0.164992C13.0864 0.273125 13.3329 0.439905 13.5546 0.665333L23.3346 10.4454C23.5564 10.6671 23.7232 10.9118 23.835 11.1794C23.9468 11.447 24.0018 11.7187 23.9999 11.9945C23.9981 12.2703 23.9431 12.5439 23.835 12.8151C23.7269 13.0864 23.5601 13.3329 23.3346 13.5546L13.5546 23.3346C13.3329 23.5564 13.0882 23.7232 12.8206 23.835C12.553 23.9468 12.2813 24.0018 12.0055 23.9999ZM6.50173 17.4982L11.4185 22.4151C11.5771 22.5736 11.7709 22.6529 12 22.6529C12.2291 22.6529 12.4229 22.5736 12.5814 22.4151L22.4151 12.5814C22.5736 12.4229 22.6529 12.2291 22.6529 12C22.6529 11.7709 22.5736 11.5771 22.4151 11.4185L12.5814 1.58492C12.4229 1.42638 12.2291 1.34712 12 1.34712C11.7709 1.34712 11.5771 1.42638 11.4185 1.58492L1.58492 11.4185C1.42638 11.5771 1.34712 11.7709 1.34712 12C1.34712 12.2291 1.42638 12.4229 1.58492 12.5814L6.50173 17.4982Z" fill="#FF284B" />
                                    </svg>

                                    <?php if ($is_multi_location_exist == 'yes') : ?>

                                        <?php if (count($ser) > 0 && $ser[0]['location_details']['address'] != ''): ?>
                                            <?= $ser[0]['location_details']['address'] ?>
                                        <?php else: ?>

                                        <?php endif; ?>

                                    <?php else : ?>

                                    {{ $user->business_address }}, {{ $user->postcode }}
                                </p>

                            <?php endif; ?>
                            </p>
                            </div>

                            <!-- <div class="address_rate mb-2 mt-2">
                                <div class="avg_star_rate d-flex justify-content-center align-items-center" style="gap:9px;">
                                        <?php
                                        //$avg_rating = round($avg_rating, 2);
                                        ?>
                                    <img src="{{ url('/') }}/image/one_star.png">
                                    <span class="rateing_top">{{ $totalRating }} ({{ $totalReview }} Reviews)</span>
                                </div>
                            </div> -->

                            @if ($get_all_google_reviews)
                                @if (count($get_all_google_reviews['reviews']) > 0)
                                <div class="address_rate mb-2 mt-2">
                                    <div class="avg_star_rate d-flex justify-content-center align-items-center" style="gap:9px;">
                                        <img src="{{ url('/') }}/image/one_star.png">
                                        <span class="rateing_top">{{$get_all_google_reviews['rating']}} ({{ $get_all_google_reviews['user_ratings_total'] }} Reviews)</span>
                                    </div>
                                </div>
                                @endif
                            @endif

                            <div class="social-section d-flex justify-content-center align-items-center" style="gap:10px; margin: 15px 0px;">

                                {{-- @if($p->insta_link)
                                    <a href="<?php // echo str_contains($p->insta_link, '://') ? $p->insta_link : 'https://'.$p->insta_link 
                                                ?>" target="_blank">
                                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="16.6959" cy="16.6959" r="15.9459" stroke="#FF284B" stroke-width="1.5"/>
                                            <path d="M16.6906 10.1256C18.831 10.1256 19.0825 10.1355 19.9277 10.1731C20.7106 10.2082 21.1335 10.3389 21.4164 10.4505C21.7646 10.5785 22.0797 10.7829 22.3386 11.0485C22.6185 11.3277 22.793 11.5947 22.9366 11.9701C23.0445 12.2537 23.1783 12.6759 23.2128 13.4582C23.251 14.3046 23.2609 14.5555 23.2609 16.6959C23.2609 18.8363 23.251 19.0878 23.2128 19.9336C23.1783 20.7158 23.0476 21.1387 22.9366 21.4217C22.8086 21.7699 22.6043 22.085 22.3386 22.3439C22.0806 22.6106 21.7652 22.8151 21.4164 22.9419C21.1328 23.0498 20.71 23.1835 19.9277 23.2187C19.0819 23.2563 18.8304 23.2662 16.6906 23.2662C14.5503 23.2662 14.2987 23.2563 13.453 23.2187C12.6707 23.1835 12.2478 23.0529 11.9648 22.9413C11.6166 22.8133 11.3015 22.6089 11.0426 22.3433C10.776 22.0854 10.5715 21.7702 10.4446 21.4217C10.3367 21.1381 10.203 20.7158 10.1678 19.9336C10.1296 19.0872 10.1204 18.8363 10.1204 16.6959C10.1204 14.5555 10.1296 14.304 10.1678 13.4582C10.203 12.6759 10.3337 12.2531 10.4452 11.9701C10.5731 11.622 10.7772 11.3069 11.0426 11.0479C11.3007 10.7812 11.616 10.5767 11.9648 10.4499C12.2484 10.342 12.6707 10.2082 13.453 10.1731C14.2987 10.1318 14.5533 10.1256 16.6906 10.1256ZM16.6906 8.68188C14.5151 8.68188 14.242 8.69113 13.3864 8.72935C12.5338 8.76819 11.9519 8.90443 11.4433 9.1017C10.9087 9.30272 10.4247 9.61858 10.0254 10.027C9.61849 10.4276 9.30268 10.9112 9.0995 11.4449C8.90223 11.9541 8.76538 12.536 8.72716 13.3917C8.68893 14.2442 8.67969 14.5173 8.67969 16.6928C8.67969 18.8677 8.68893 19.1414 8.72716 19.9971C8.76538 20.849 8.90223 21.4309 9.0995 21.9432C9.30293 22.4709 9.57972 22.916 10.0248 23.3611C10.4254 23.768 10.909 24.0838 11.4427 24.287C11.9519 24.4843 12.5338 24.6211 13.3895 24.6594C14.2451 24.697 14.5151 24.7068 16.6937 24.7068C18.8723 24.7068 19.1423 24.697 19.9979 24.6587C20.8505 24.6211 21.4318 24.4843 21.9441 24.287C22.4787 24.086 22.9627 23.7701 23.362 23.3617C23.769 22.9609 24.0848 22.4771 24.2879 21.9432C24.4852 21.434 24.622 20.8521 24.6602 19.9971C24.6985 19.1414 24.7077 18.8714 24.7077 16.6928C24.7077 14.5142 24.6985 14.2442 24.6602 13.3886C24.622 12.536 24.4852 11.9541 24.2879 11.4424C24.087 10.9076 23.7711 10.4234 23.3626 10.0239C22.9619 9.61723 22.4783 9.30163 21.9447 9.09861C21.4355 8.90135 20.8536 8.76449 19.9979 8.72627C19.1392 8.69113 18.8655 8.68188 16.6906 8.68188Z" fill="#FF284B"/>
                                            <path d="M16.6933 12.5814C16.1528 12.5814 15.6176 12.688 15.1183 12.8949C14.619 13.1018 14.1653 13.405 13.7832 13.7873C13.4011 14.1695 13.098 14.6233 12.8912 15.1227C12.6844 15.6221 12.578 16.1573 12.5781 16.6978C12.5782 17.2383 12.6847 17.7735 12.8917 18.2728C13.0986 18.7721 13.4018 19.2258 13.7841 19.6079C14.1663 19.9901 14.6201 20.2932 15.1195 20.4999C15.6188 20.7067 16.1541 20.8131 16.6946 20.813C17.7861 20.8128 18.8329 20.379 19.6047 19.6071C20.3764 18.8351 20.8099 17.7881 20.8097 16.6966C20.8096 15.605 20.3758 14.5582 19.6038 13.7864C18.8318 13.0147 17.7849 12.5812 16.6933 12.5814ZM16.6933 19.3643C16.3392 19.3697 15.9875 19.3046 15.6587 19.1729C15.3299 19.0411 15.0307 18.8453 14.7783 18.5968C14.5259 18.3482 14.3255 18.052 14.1887 17.7253C14.0518 17.3986 13.9813 17.048 13.9813 16.6938C13.9813 16.3396 14.0517 15.9889 14.1884 15.6622C14.3252 15.3355 14.5255 15.0392 14.7778 14.7906C15.0302 14.5421 15.3294 14.3461 15.6581 14.2143C15.9869 14.0825 16.3386 14.0173 16.6927 14.0226C17.394 14.0333 18.063 14.3194 18.5552 14.8191C19.0474 15.3188 19.3233 15.9921 19.3233 16.6935C19.3233 17.3949 19.0474 18.0681 18.5552 18.5678C18.063 19.0676 17.394 19.3536 16.6927 19.3643H16.6933ZM20.9703 13.376C21.0965 13.376 21.2214 13.3511 21.3379 13.3029C21.4544 13.2546 21.5603 13.1839 21.6495 13.0947C21.7387 13.0055 21.8094 12.8996 21.8577 12.7831C21.9059 12.6665 21.9308 12.5417 21.9308 12.4155C21.9308 12.2894 21.9059 12.1645 21.8577 12.048C21.8094 11.9315 21.7387 11.8256 21.6495 11.7364C21.5603 11.6472 21.4544 11.5765 21.3379 11.5282C21.2214 11.4799 21.0965 11.4551 20.9703 11.4551C20.7156 11.4551 20.4713 11.5563 20.2912 11.7364C20.1111 11.9165 20.0099 12.1608 20.0099 12.4155C20.0099 12.6703 20.1111 12.9145 20.2912 13.0947C20.4713 13.2748 20.7156 13.376 20.9703 13.376Z" fill="#FF284B"/>
                                        </svg>
                                    </a>
                                @endif

                                @if($p->fb_link)
                                    <a href="<?php // echo str_contains($p->fb_link, '://') ? $p->fb_link : 'https://'.$p->fb_link 
                                                ?>" target="_blank">
                                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="16.6959" cy="16.6959" r="15.9459" stroke="#FF284B" stroke-width="1.5"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M14.8908 24.7099H18.0637V17.5324H20.5314L20.9347 14.6782H18.0631V12.7074C18.0631 12.2518 18.1539 11.9171 18.3355 11.7032C18.5566 11.4523 18.98 11.3314 19.5844 11.3314H21.2059V8.80271C20.6022 8.71887 19.8061 8.68188 18.8397 8.68188C17.641 8.68188 16.684 9.00738 15.9694 9.66761C15.2441 10.3272 14.8908 11.2476 14.8908 12.438V14.6973H12.293V17.5515H14.8908V24.7099Z" fill="#FF284B"/>
                                        </svg>
                                    </a>
                                @endif

                                @if($p->in_link)
                                    <a href="<?php // echo str_contains($p->in_link, '://') ? $p->in_link : 'https://'.$p->in_link 
                                                ?>" target="_blank">
                                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="16.6959" cy="16.6959" r="15.9459" stroke="#FF284B" stroke-width="1.5"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M17.5939 13.6151H14.1759V24.7099H17.734V19.3571C17.734 17.9422 18.0129 16.5764 19.8667 16.5764C21.6906 16.5764 21.7204 18.1911 21.7204 19.4467V24.7099H25.2793V18.7694C25.2793 15.8586 24.6113 13.6164 21.0127 13.6164C19.2791 13.6164 18.1224 14.5035 17.6444 15.3607H17.5946L17.5939 13.6151ZM9.87073 12.3901C10.3622 12.3894 10.8333 12.1939 11.1808 11.8464C11.5283 11.4989 11.7238 11.0278 11.7245 10.5363C11.724 10.0447 11.5284 9.57328 11.1808 9.22562C10.8331 8.87796 10.3617 8.68241 9.87007 8.68188C9.37852 8.68241 8.90724 8.87787 8.5596 9.22539C8.21195 9.5729 8.01633 10.0441 8.01562 10.5357C8.01633 11.0272 8.21195 11.4984 8.5596 11.8459C8.90724 12.1935 9.37852 12.3889 9.87007 12.3894L9.87073 12.3901ZM11.7245 13.6164H8.02558V24.7099H11.7238V13.6151L11.7245 13.6164Z" fill="#FF284B"/>
                                        </svg>
                                    </a>
                                @endif --}}

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if ($gallery->count() > 0) : ?>
                <div class="col-xl-7 col-lg-7">
                    <div class="boco_gallry_sec">
                        <span class="bg_details"></span>
                        <div class="owl-slider cstm_slider details_img">
                            <?php if ($gallery->count() > 0) {
                                $counter = 0; ?>
                                <div id="carousel" class="owl-carousel">
                                    @foreach ($allgallery as $g1)
                                    <main class="gallery my_cstm_gallery" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                        <div class="item"><img src="{{ url('/') }}/image/user_profile/{{$g1->img_name}}" alt=" "></div>
                                    </main>
                                    @endforeach
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="container">
            <div class="d-flex align-items-center mb-5 mt-5 main-reach-section_details flex-wrap justify-content-center">
                <div class="col-md-12 col-sm-12 new-flex-details">
                    <h3 class="reach-txt_details">Check Us Out</h3>

                    <div class="diraction-scetion d-flex align-items-center justify-content-center one-side_details">
                        <div class="icon-svg">
                            <svg width="40" height="60" viewBox="0 0 45 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M44.845 23.0487C45.0808 26.775 43.8094 30.5252 41.6465 33.8436C36.161 42.1837 30.4757 50.3919 24.8144 58.612C23.5549 60.4432 21.396 60.4672 20.1485 58.656C14.4192 50.3199 8.35407 42.1797 3.1685 33.5118C-5.16759 19.5823 3.82819 2.01056 19.8447 0.159433C33.3024 -1.42383 44.845 8.9713 44.845 23.0487ZM22.0556 55.4335L22.8553 55.4735C28.4526 46.9868 34.05 38.4961 39.6474 30.0014C40.1361 29.2067 40.4863 28.3347 40.6829 27.4226C44.0453 13.4012 32.4388 1.34288 18.2934 4.12158C6.67086 6.40451 -0.293877 20.4699 5.67532 30.6451C10.693 39.1492 16.5702 47.1654 22.0636 55.4095L22.0556 55.4335Z" fill="#FF284B" />
                                <path d="M33.603 22.3769C33.6305 23.8427 33.367 25.2994 32.8276 26.6626C32.2882 28.0258 31.4838 29.2684 30.4608 30.3186C29.4378 31.3687 28.2166 32.2054 26.868 32.7803C25.5194 33.3552 24.0701 33.6568 22.6041 33.6676C21.1212 33.6943 19.6479 33.4239 18.2712 32.8722C16.8944 32.3206 15.6421 31.4989 14.5879 30.4555C13.5338 29.4122 12.6992 28.1684 12.1334 26.7974C11.5676 25.4264 11.282 23.956 11.2934 22.4729C11.2829 21.0065 11.5626 19.5526 12.1164 18.1949C12.6703 16.8371 13.4873 15.6024 14.5205 14.5618C15.5536 13.5212 16.7825 12.6953 18.1362 12.1318C19.49 11.5682 20.9418 11.2781 22.4082 11.2781C23.8742 11.2638 25.3285 11.5405 26.6869 12.092C28.0453 12.6435 29.2808 13.459 30.3219 14.4912C31.363 15.5234 32.1891 16.7518 32.7523 18.1054C33.3155 19.459 33.6046 20.9108 33.603 22.3769ZM30.0286 22.5128C30.0064 20.5291 29.2217 18.6299 27.8372 17.209C26.4528 15.788 24.5746 14.9542 22.5921 14.8804C20.5734 14.885 18.6362 15.6773 17.1928 17.0886C15.7494 18.4999 14.9137 20.4188 14.8637 22.4369C14.8928 24.4555 15.709 26.383 17.1384 27.8087C18.5678 29.2344 20.4974 30.0455 22.5162 30.0693C24.4998 30.0173 26.3871 29.2031 27.7861 27.7959C29.1851 26.3887 29.9882 24.4967 30.0286 22.5128Z" fill="#FF284B" />
                            </svg>
                        </div>
                        <div class="contact-list_details">
                            <span>
                                <?php if ($is_multi_location_exist == 'yes') : ?>

                                    <?php if (count($ser) > 0 && $ser[0]['location_details']['address'] != ''): ?>
                                        <?= $ser[0]['location_details']['address'] ?>
                                    <?php else: ?>

                                    <?php endif; ?>

                                <?php else : ?>

                                    {{ $user->business_address }}, {{ $user->postcode }}</p>

                                <?php endif; ?>
                            </span>
                        </div>
                    </div>

                    @if($user->website)
                    <div class="diraction-scetion d-flex align-items-center justify-content-center one-side_details">
                        <div class="icon-svg">
                            <svg width="40" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 30C-5.87054e-08 33.9397 0.775973 37.8407 2.28361 41.4805C3.79125 45.1203 6.00104 48.4274 8.7868 51.2132C11.5726 53.999 14.8797 56.2087 18.5195 57.7164C22.1593 59.224 26.0603 60 30 60C33.9397 60 37.8407 59.224 41.4805 57.7164C45.1203 56.2087 48.4274 53.999 51.2132 51.2132C53.999 48.4274 56.2087 45.1203 57.7164 41.4805C59.224 37.8407 60 33.9397 60 30C60 22.0435 56.8393 14.4129 51.2132 8.7868C45.5871 3.16071 37.9565 0 30 0C22.0435 0 14.4129 3.16071 8.7868 8.7868C3.16071 14.4129 1.18561e-07 22.0435 0 30ZM56.4706 30C56.4706 37.0204 53.6817 43.7533 48.7175 48.7175C43.7533 53.6817 37.0204 56.4706 30 56.4706C22.9796 56.4706 16.2467 53.6817 11.2825 48.7175C6.31827 43.7533 3.52941 37.0204 3.52941 30C3.52941 22.9796 6.31827 16.2467 11.2825 11.2825C16.2467 6.31827 22.9796 3.52941 30 3.52941C37.0204 3.52941 43.7533 6.31827 48.7175 11.2825C53.6817 16.2467 56.4706 22.9796 56.4706 30Z" fill="#FF284B" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.6484 29.9999C17.6484 45.5152 22.7378 58.2352 30.0014 58.2352C37.2649 58.2352 42.3543 45.5152 42.3543 29.9999C42.3543 14.4846 37.2649 1.76465 30.0014 1.76465C22.7378 1.76465 17.6484 14.4846 17.6484 29.9999ZM38.8249 29.9999C38.8249 43.7258 34.4308 54.7058 30.0014 54.7058C25.572 54.7058 21.1778 43.7258 21.1778 29.9999C21.1778 16.2741 25.572 5.29406 30.0014 5.29406C34.4308 5.29406 38.8249 16.2741 38.8249 29.9999Z" fill="#FF284B" />
                                <path d="M7.88915 13.454L10.2539 10.8352C10.6315 11.174 11.0339 11.5058 11.4644 11.827C16.1162 15.314 23.4574 17.4387 31.4586 17.4387C38.2809 17.4387 44.648 15.8964 49.2997 13.2387C50.3715 12.6323 51.3842 11.9269 52.3245 11.1317L54.6186 13.814C53.5668 14.714 52.3739 15.5434 51.0539 16.2987C45.8409 19.2811 38.8703 20.9681 31.4586 20.9681C22.7409 20.9681 14.6515 18.6281 9.3468 14.6505C8.84275 14.2731 8.35635 13.8762 7.88915 13.454ZM7.88915 46.5881L10.2539 49.1999C10.6315 48.8611 11.0339 48.5293 11.4644 48.2117C16.1162 44.7246 23.4574 42.5999 31.4586 42.5999C38.2809 42.5999 44.648 44.1387 49.2997 46.7999C50.4327 47.4493 51.4456 48.1552 52.3245 48.9034L54.6186 46.2211C53.5106 45.2833 52.3171 44.4514 51.0539 43.7364C45.8409 40.7576 38.8703 39.0705 31.4586 39.0705C22.7409 39.0705 14.6515 41.4105 9.3468 45.3846C8.83151 45.7729 8.34445 46.1752 7.88915 46.5881ZM1.76562 31.7646V28.2352H58.2362V31.7646H1.76562Z" fill="#FF284B" />
                            </svg>
                        </div>
                        <div class="contact-list_details">
                            <span>
                                {{-- @if($user->email)<a href="mailto:{{$user->email}}">{{$user->email}}</a>@endif --}}
                                @if($user->website)<a href="<?php echo str_contains($user->website, '://') ? $user->website : 'https://' . $user->website ?>" target="_blank">{{$user->website}}</a>@endif
                            </span>

                        </div>
                    </div>
                    @endif

                    @if($user->instagram)
                    <div class="diraction-scetion d-flex align-items-center justify-content-center one-side_details">
                        <div class="icon-svg">
                            <svg width="40" height="60" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="16.6959" cy="16.6959" r="15.9459" stroke="#FF284B" stroke-width="1.5" />
                                <path d="M16.6906 10.1256C18.831 10.1256 19.0825 10.1355 19.9277 10.1731C20.7106 10.2082 21.1335 10.3389 21.4164 10.4505C21.7646 10.5785 22.0797 10.7829 22.3386 11.0485C22.6185 11.3277 22.793 11.5947 22.9366 11.9701C23.0445 12.2537 23.1783 12.6759 23.2128 13.4582C23.251 14.3046 23.2609 14.5555 23.2609 16.6959C23.2609 18.8363 23.251 19.0878 23.2128 19.9336C23.1783 20.7158 23.0476 21.1387 22.9366 21.4217C22.8086 21.7699 22.6043 22.085 22.3386 22.3439C22.0806 22.6106 21.7652 22.8151 21.4164 22.9419C21.1328 23.0498 20.71 23.1835 19.9277 23.2187C19.0819 23.2563 18.8304 23.2662 16.6906 23.2662C14.5503 23.2662 14.2987 23.2563 13.453 23.2187C12.6707 23.1835 12.2478 23.0529 11.9648 22.9413C11.6166 22.8133 11.3015 22.6089 11.0426 22.3433C10.776 22.0854 10.5715 21.7702 10.4446 21.4217C10.3367 21.1381 10.203 20.7158 10.1678 19.9336C10.1296 19.0872 10.1204 18.8363 10.1204 16.6959C10.1204 14.5555 10.1296 14.304 10.1678 13.4582C10.203 12.6759 10.3337 12.2531 10.4452 11.9701C10.5731 11.622 10.7772 11.3069 11.0426 11.0479C11.3007 10.7812 11.616 10.5767 11.9648 10.4499C12.2484 10.342 12.6707 10.2082 13.453 10.1731C14.2987 10.1318 14.5533 10.1256 16.6906 10.1256ZM16.6906 8.68188C14.5151 8.68188 14.242 8.69113 13.3864 8.72935C12.5338 8.76819 11.9519 8.90443 11.4433 9.1017C10.9087 9.30272 10.4247 9.61858 10.0254 10.027C9.61849 10.4276 9.30268 10.9112 9.0995 11.4449C8.90223 11.9541 8.76538 12.536 8.72716 13.3917C8.68893 14.2442 8.67969 14.5173 8.67969 16.6928C8.67969 18.8677 8.68893 19.1414 8.72716 19.9971C8.76538 20.849 8.90223 21.4309 9.0995 21.9432C9.30293 22.4709 9.57972 22.916 10.0248 23.3611C10.4254 23.768 10.909 24.0838 11.4427 24.287C11.9519 24.4843 12.5338 24.6211 13.3895 24.6594C14.2451 24.697 14.5151 24.7068 16.6937 24.7068C18.8723 24.7068 19.1423 24.697 19.9979 24.6587C20.8505 24.6211 21.4318 24.4843 21.9441 24.287C22.4787 24.086 22.9627 23.7701 23.362 23.3617C23.769 22.9609 24.0848 22.4771 24.2879 21.9432C24.4852 21.434 24.622 20.8521 24.6602 19.9971C24.6985 19.1414 24.7077 18.8714 24.7077 16.6928C24.7077 14.5142 24.6985 14.2442 24.6602 13.3886C24.622 12.536 24.4852 11.9541 24.2879 11.4424C24.087 10.9076 23.7711 10.4234 23.3626 10.0239C22.9619 9.61723 22.4783 9.30163 21.9447 9.09861C21.4355 8.90135 20.8536 8.76449 19.9979 8.72627C19.1392 8.69113 18.8655 8.68188 16.6906 8.68188Z" fill="#FF284B" />
                                <path d="M16.6933 12.5814C16.1528 12.5814 15.6176 12.688 15.1183 12.8949C14.619 13.1018 14.1653 13.405 13.7832 13.7873C13.4011 14.1695 13.098 14.6233 12.8912 15.1227C12.6844 15.6221 12.578 16.1573 12.5781 16.6978C12.5782 17.2383 12.6847 17.7735 12.8917 18.2728C13.0986 18.7721 13.4018 19.2258 13.7841 19.6079C14.1663 19.9901 14.6201 20.2932 15.1195 20.4999C15.6188 20.7067 16.1541 20.8131 16.6946 20.813C17.7861 20.8128 18.8329 20.379 19.6047 19.6071C20.3764 18.8351 20.8099 17.7881 20.8097 16.6966C20.8096 15.605 20.3758 14.5582 19.6038 13.7864C18.8318 13.0147 17.7849 12.5812 16.6933 12.5814ZM16.6933 19.3643C16.3392 19.3697 15.9875 19.3046 15.6587 19.1729C15.3299 19.0411 15.0307 18.8453 14.7783 18.5968C14.5259 18.3482 14.3255 18.052 14.1887 17.7253C14.0518 17.3986 13.9813 17.048 13.9813 16.6938C13.9813 16.3396 14.0517 15.9889 14.1884 15.6622C14.3252 15.3355 14.5255 15.0392 14.7778 14.7906C15.0302 14.5421 15.3294 14.3461 15.6581 14.2143C15.9869 14.0825 16.3386 14.0173 16.6927 14.0226C17.394 14.0333 18.063 14.3194 18.5552 14.8191C19.0474 15.3188 19.3233 15.9921 19.3233 16.6935C19.3233 17.3949 19.0474 18.0681 18.5552 18.5678C18.063 19.0676 17.394 19.3536 16.6927 19.3643H16.6933ZM20.9703 13.376C21.0965 13.376 21.2214 13.3511 21.3379 13.3029C21.4544 13.2546 21.5603 13.1839 21.6495 13.0947C21.7387 13.0055 21.8094 12.8996 21.8577 12.7831C21.9059 12.6665 21.9308 12.5417 21.9308 12.4155C21.9308 12.2894 21.9059 12.1645 21.8577 12.048C21.8094 11.9315 21.7387 11.8256 21.6495 11.7364C21.5603 11.6472 21.4544 11.5765 21.3379 11.5282C21.2214 11.4799 21.0965 11.4551 20.9703 11.4551C20.7156 11.4551 20.4713 11.5563 20.2912 11.7364C20.1111 11.9165 20.0099 12.1608 20.0099 12.4155C20.0099 12.6703 20.1111 12.9145 20.2912 13.0947C20.4713 13.2748 20.7156 13.376 20.9703 13.376Z" fill="#FF284B" />
                            </svg>
                        </div>
                        <div class="contact-list_details">
                            <span>
                                @if($user->instagram)<a href="<?php echo str_contains($user->instagram, '://') ? $user->instagram : 'https://' . $user->instagram ?>" target="_blank">{{$user->instagram}}</a>@endif
                            </span>
                        </div>
                    </div>
                    @endif
                </div>

            </div>
        </div>

        <div class="col-lg-12">
            <!---map section -->
            <div class="pro_detail_map mb-4">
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
                <div id="map" style="position: relative; width: 100%; height: 400px;"></div>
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
        <!--map section end-->

        <div class="container">
            <!--second container -->
            <div class="col-lg-12 new_section">
                @if ($p->profile_description!='' )
                <div class="profile_detail_decs mb-4 mt-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="desc_content justify-content-center d-flex align-items-center text-center flex-column">
                                <h3 class="titles_desc">About the business</h3>
                                <div id="description_view">
                                    <span id="description_view_val">
                                        <p> {{ $p->profile_description}}</p>
                                    </span>
                                </div>
                                <?php
                                $services = \App\Models\Ad_service::join('user_services', 'user_services.service_id', '=', 'ad_services.id')->join('users', 'users.id', '=', 'user_services.user_id')->where('user_services.user_id', $p->user_id)->get();
                                if (count($services) > 0) { ?>
                                    <ul class="service_lists_new">
                                        <?php
                                        foreach ($services as $service) {   ?>
                                            <li>
                                                <h5>{{ $service->service_name}}</h5>
                                            </li>
                                        <?php  } ?>
                                    </ul>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- ========================== Multiple location start ========================== -->
        <?php if (count($final_locations) > 0): ?>
            <div class="multiple_location_section py-5" id="multiple_location_section">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="location_dropdown services_heading">
                                <label class="ml_dropdown" for="ml_dropdown">Select Location</label>
                                <div class="map_icon">
                                    <i class="fas fa-map-marker-alt" style="color: #9146FA;font-size: 20px;"></i>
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
                    <div class="services-list-section" id="servicesListSection">
                        <div class="container">
                            <div class="services_heading_1">
                                <h3 class="titles_description">Service List</h3>
                            </div>
                            <div class="services-list-block">
                                <?php if (!empty($ser)) : ?>
                                    <?php foreach ($ser as $key => $sr) : ?>
                                        <?php if ($sr['service_type'] == 'option1' || $sr['service_type'] == 'option2' || $sr['service_type'] == 'option3') : ?>

                                            <?php
                                            $is_revenue_split_exist_for_service = 'no';
                                            if (isset($sr['revenue_split']) && !empty($sr['revenue_split'])) {
                                                $is_revenue_split_exist_for_service = 'yes';
                                            }
                                            ?>

                                            <div class="services-list-card">
                                                <div class="services-left-image">
                                                    <?php if (isset($sr['product_image']) && $sr['product_image'] && $sr['product_image'] != '') : ?>
                                                        <img src="{{ url('image/product/' . $sr['product_image']) }}">
                                                    <?php else : ?>
                                                        <img src="{{ url('image/default-image.jpg') }}">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="services-right-content">
                                                    <div class="services-discription-block">
                                                        <div class="services-titles">
                                                            <h3><?php echo $sr['name'];  ?></h3>
                                                        </div>
                                                        <div class="services-durationn">
                                                            <?php
                                                            $time__ = '';
                                                            if (!empty($sr['hours'])) {
                                                                $time__ = $sr['hours'];
                                                            }
                                                            if ($sr['hours'] && $sr['minutes']) {
                                                                $time__ = $sr['hours'] . ":" . $sr['minutes'];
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

                                                            if($curramt == ""){
                                                                $curramt = 0;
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

                                                            ?>

                                                            <p><?php echo $time__ ?> Hours</p>
                                                            <p>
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
                                                        <div class="services-discription-data">
                                                            <?php
                                                            if (isset($sr['service_desc'])) {
                                                                $service_desc = $sr['service_desc'];
                                                                if (strlen($service_desc) > 150) {
                                                                    $short_desc = substr($service_desc, 0, 150) . '...';
                                                                    echo "<p><span class='short-desc'>$short_desc</span><span class='long-desc' style='display:none;'>$service_desc</span><a href='#' class='read-more'>Read more</a></p>";
                                                                } else {
                                                                    echo "<p>$service_desc</p>";
                                                                }
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <div class="services-price-block">
                                                        <div class="services-price-range">
                                                            <div class="with_salse_price">
                                                                <p>
                                                                    @if($curramt == 0 || $curramt == 00 || $curramt == 00.00 || $curramt == 0.00 || $curramt == 0.0 || $curramt == "")
                                                                        Free
                                                                    @else
                                                                        <?php echo $currsymbol . $curramt; ?>
                                                                    @endif
                                                                    <?php echo $is_subscription != 0 ? " <span class='sub_interval'> (" . $subscription_interval . ")</span>" : "" ?>
                                                                </p>

                                                                <?php if ($full_cut_price != '') : ?>
                                                                    <p style="color: #00000078;  text-decoration-line: line-through;">£{{$full_cut_price}} </p>
                                                                <?php endif; ?>

                                                            </div>

                                                            <?php if ($sale_perc != '') : ?>
                                                                <span style="font-size: 14px; font-weight: 600 !important; color: red;">SALE - {{$sale_perc}}%</span>
                                                            <?php endif; ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>


            <?php endif; ?>
        <?php endif; ?>

        <script>
            $(document).ready(function() {
                $('.read-more').click(function(event) {
                    event.preventDefault();
                    var $this = $(this);
                    var $parent = $this.parent();
                    var $shortDesc = $parent.find('.short-desc');
                    var $longDesc = $parent.find('.long-desc');

                    if ($shortDesc.is(':visible')) {
                        $shortDesc.hide();
                        $longDesc.show();
                        $this.text('...Read less');
                    } else {
                        $shortDesc.show();
                        $longDesc.hide();
                        $this.text('Read more');
                    }
                });
            });
        </script>
        <!-- ========== show service list end =========== -->



        <!-- ========== show product list start =========== -->
        <?php if ($main__type ==  'product' || $main__type ==  'both') : ?>
            <?php if ($p->i_send_products_to_you == 'true') : ?>

                <?php $pd = !empty($prod) ? count(array_filter($prod, fn($pr) => $pr['service_type'] == 'option4')) : 0; ?>

                <?php if($pd > 0) : ?>
                    <div class="Product-list-section">
                        <div class="container">
                            <div class="products_heading">
                                <h3 class="titles_description text-center">Product List</h3>
                            </div>
                            <div class="profile-product-block">
                                <?php if (!empty($prod)) : ?>
                                    <?php foreach ($prod as $key => $pr) : ?>

                                        <?php if ($pr['service_type'] == 'option4') : ?>

                                            <?php


                                            $is_revenue_split_exist_for_product = 'no';
                                            if (isset($pr['revenue_split']) && !empty($pr['revenue_split'])) {
                                                $is_revenue_split_exist_for_product = 'yes';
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
                                                    if ($pr['location_details']['cost'] != '') {
                                                        $curramt = $pr['location_details']['cost'];
                                                    } else {
                                                        $curramt = '';
                                                    }

                                                    if ($pr['location_details']['sale_perc'] != '') {
                                                        $sale_perc = $pr['location_details']['sale_perc'];
                                                    } else {
                                                        $sale_perc = '';
                                                    }

                                                    if ($pr['location_details']['full_cut_price'] != '') {
                                                        $full_cut_price = $pr['location_details']['full_cut_price'];
                                                    } else {
                                                        $full_cut_price = '';
                                                    }
                                                } else {
                                                    $curramt = $pr['price'];
                                                }
                                            }

                                            if($curramt == ""){
                                                $curramt = 0;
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
                                            ?>

                                            <div class="profile-product-list">

                                                <div class="profile-product-image">
                                                    <?php if (isset($pr['product_image']) && $pr['product_image'] && $pr['product_image'] != '') : ?>
                                                        <img src="{{ url('image/product/' . $pr['product_image']) }}">
                                                    <?php else : ?>
                                                        <img src="{{ url('image/default-image.jpg') }}">
                                                    <?php endif; ?>
                                                </div>


                                                <div class="profile-product-discription">
                                                    <div class="p-product-title">
                                                        <h3><?php echo $pr['name'];  ?></h3>
                                                        <p class="p-discription">
                                                            <?php
                                                            if (isset($pr['service_desc'])) {
                                                                $service_desc = $pr['service_desc'];
                                                                if (strlen($service_desc) > 100) {
                                                                    $short_desc = substr($service_desc, 0, 100) . '...';
                                                                    echo "<p><span class='short-desc-pr'>$short_desc</span><span class='long-desc-pr' style='display:none;'>$service_desc</span><a href='#' class='read-more-pr'>Read more</a></p>";
                                                                } else {
                                                                    echo "<p>$service_desc</p>";
                                                                }
                                                            }
                                                            ?>
                                                        </p>

                                                    </div>
                                                    <?php echo $is_subscription != 0 ? " <span class='sub_interval_details'> (" . $subscription_interval . ")</span>" :"<span class='sub_interval1'>---</span>" ?> 
                                                    <div class="new_sale_btn_details">
                                                        <div class="every-price-details">
                                                            <h6 class="product-pricess-details">
                                                                @if($curramt == 0 || $curramt == 00 || $curramt == 00.00 || $curramt == 0.00 || $curramt == 0.0 || $curramt == "")
                                                                    Free
                                                                @else
                                                                    <?php echo $currsymbol . $curramt; ?>
                                                                @endif
                                                                <?php if ($full_cut_price != '') : ?>
                                                                    <p class="sale-pricess-details">£{{$full_cut_price}}</p>
                                                                <?php endif; ?>
                                                            </h6>
                                                        </div>
                                                        <?php if ($sale_perc != '') : ?>
                                                            <span class="sub_sale_details">SALE - {{$sale_perc}}%</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>


            <?php endif; ?>
        <?php endif; ?>

        <script>
            $(document).ready(function() {
                $('.read-more-pr').click(function(event) {
                    event.preventDefault();
                    var $this = $(this);
                    var $parent = $this.parent();
                    var $shortDesc = $parent.find('.short-desc-pr');
                    var $longDesc = $parent.find('.long-desc-pr');

                    if ($shortDesc.is(':visible')) {
                        $shortDesc.hide();
                        $longDesc.show();
                        $this.text('...Read less');
                    } else {
                        $shortDesc.show();
                        $longDesc.hide();
                        $this.text('Read more');
                    }
                });
            });
        </script>
        <!-- ========== show product list end =========== -->



        <?php if ($main__type !=  'product') : ?>
            <div class="container">
                <!---three container-->
                <?php $fac = unserialize($p->facilities);
                if ($fac) { ?>
                    <div class="Pro_feat_aminities mb-4 feature_sec">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="amenities_header">
                                    <h3 class="titles_desc">Features & Amenities</h3>
                                </div>
                                <ul class="facilities_lists_new">
                                    <?php
                                    foreach ($fac as $fa) {
                                        $fac_img = \App\Models\Ad_facility::where('fac_name', $fa)->first();

                                    ?>
                                        <li>
                                            <div class="feature_img_sec">
                                                <?php if ($fac_img->image) { ?>
                                                    <span>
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


                @if ($get_all_google_reviews)
                    @if (count($get_all_google_reviews['reviews']) > 0)
                    <div class="col-lg-12 boco-google-review mb-4 mt-4">
                        <div class="amenities_header">
                            <h3 class="titles_desc">Google Reviews</h3>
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
                    @endif
                @endif

                <!-- make it greater then if want to show normal review -->
                @if (count($reviews) < 0)
                    <div class="col-lg-12  mb-4 mt-4">
                        <div class="amenities_header"><h3 class="titles_desc">All Reviews</h3></div>
                        <style>.rr_box {display: none;}</style>
                        <div class="row review_box">
                            @if (count($reviews) > 0)
                                <div class="col-md-8">
                                    @if (count($reviews) > 0)
                                    @foreach($reviews as $key => $review)
                                    <div class="rr_box">
                                        <div class="review_r d-flex mb-4">
                                            <div class="cus_image me-3">
                                                <i class="fa-regular fa-user cstm_user"></i>
                                            </div>
                                            <div class="msg">
                                                <div class="name-date d-flex">
                                                    <div class="name">
                                                        @if($review->firstname)
                                                        <h4>{{$review->firstname}} {{$review->lastname}}</h4>
                                                        @else
                                                        @if($review->customer_name)
                                                        <h4>{{$review->customer_name}}</h4>
                                                        @else
                                                        <h4>--</h4>
                                                        @endif
                                                        @endif
                                                    </div>
                                                    <div class="date">
                                                        <span><?php echo date('d F, y', strtotime($review->created_at)) ?></span>
                                                    </div>
                                                </div>
                                                <div class="star-rate">
                                                    <div>
                                                        <i data-star="{{$review->rating}}"></i>
                                                    </div>
                                                    <div class="all-rating">
                                                        ({{$review->rating}}/5)
                                                    </div>
                                                </div>
                                                <p>{{$review->comment}}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif
                                </div>

                                <?php $avg_rating = round($avg_rating, 1); ?>

                                <div class="col-md-4">
                                    <div class="top-all-review">
                                        <div class="all-reviews" style="border-bottom: 1px solid #808080;">
                                            <div class="top-rates">
                                                <span class="rest-rate">{{$avg_rating}}</span>
                                                <span class="all-rate">/5</span>
                                            </div>
                                            <div class="star_rr star-r">
                                                <i data-star="{{$avg_rating}}"></i>
                                            </div>
                                            <span style="color: #656565;margin: 10px auto;">From {{ $totalReview }} reviews</span>
                                        </div>


                                        <div class="grab-rate">
                                            <div class="five">
                                                <span>5</span>
                                                <svg height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg" width="15">
                                                    <path d="M4.2075 21L5.995 13.2355L0 8.01316L7.92 7.32237L11 0L14.08 7.32237L22 8.01316L16.005 13.2355L17.7925 21L11 16.8829L4.2075 21Z" fill="#F7B712"></path>
                                                </svg>
                                            </div>
                                            <div class="main-progress">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: {{$ratingsCount[5] ? ($ratingsCount[5] / $totalReview * 100) : 0}}%; background-color: #F6B712;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="rate-number">
                                                @if($ratingsCount) {{$ratingsCount[5]}} @endif
                                            </div>
                                        </div>

                                        <div class="grab-rate">
                                            <div class="five">
                                                <span>4</span>
                                                <svg height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg" width="15">
                                                    <path d="M4.2075 21L5.995 13.2355L0 8.01316L7.92 7.32237L11 0L14.08 7.32237L22 8.01316L16.005 13.2355L17.7925 21L11 16.8829L4.2075 21Z" fill="#F7B712"></path>
                                                </svg>
                                            </div>
                                            <div class="main-progress">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: {{$ratingsCount[4] ? ($ratingsCount[4] / $totalReview * 100) : 0}}%; background-color: #F6B712;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="rate-number">
                                                @if($ratingsCount) {{$ratingsCount[4]}} @endif
                                            </div>
                                        </div>

                                        <div class="grab-rate">
                                            <div class="five">
                                                <span>3</span>
                                                <svg height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg" width="15">
                                                    <path d="M4.2075 21L5.995 13.2355L0 8.01316L7.92 7.32237L11 0L14.08 7.32237L22 8.01316L16.005 13.2355L17.7925 21L11 16.8829L4.2075 21Z" fill="#F7B712"></path>
                                                </svg>
                                            </div>
                                            <div class="main-progress">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: {{$ratingsCount[3] ? ($ratingsCount[3] / $totalReview * 100) : 0}}%; background-color: #F6B712;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="rate-number">
                                                @if($ratingsCount) {{$ratingsCount[3]}} @endif
                                            </div>
                                        </div>

                                        <div class="grab-rate">
                                            <div class="five">
                                                <span>2</span>
                                                <svg height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg" width="15">
                                                    <path d="M4.2075 21L5.995 13.2355L0 8.01316L7.92 7.32237L11 0L14.08 7.32237L22 8.01316L16.005 13.2355L17.7925 21L11 16.8829L4.2075 21Z" fill="#F7B712"></path>
                                                </svg>
                                            </div>
                                            <div class="main-progress">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: {{$ratingsCount[2] ? ($ratingsCount[2] / $totalReview * 100) : 0}}%; background-color: #F6B712;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="rate-number">
                                                @if($ratingsCount) {{$ratingsCount[2]}} @endif
                                            </div>
                                        </div>

                                        <div class="grab-rate">
                                            <div class="five">
                                                <span>1</span>
                                                <svg height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg" width="15">
                                                    <path d="M4.2075 21L5.995 13.2355L0 8.01316L7.92 7.32237L11 0L14.08 7.32237L22 8.01316L16.005 13.2355L17.7925 21L11 16.8829L4.2075 21Z" fill="#F7B712"></path>
                                                </svg>
                                            </div>
                                            <div class="main-progress">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: {{$ratingsCount[1] ? ($ratingsCount[1] / $totalReview * 100) : 0}}%; background-color: #F6B712;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="rate-number">
                                                @if($ratingsCount) {{$ratingsCount[1]}} @endif
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="show-btn">
                                    <button class="see-more-two" type="button" data-bs-toggle="offcanvas" data-bs-target="#rightOffcanvas" aria-controls="rightOffcanvas">
                                        Show More
                                    </button>
                                </div>

                                <div class="offcanvas offcanvas-end right_off_canvas" tabindex="-1" id="rightOffcanvas" aria-labelledby="rightOffcanvasLabel">
                                    <div class="offcanvas-header">
                                        <h5 class="offcanvas-title" id="rightOffcanvasLabel">Guest reviews
                                            <?php $avg_rating = round($avg_rating, 2); ?>
                                            <span class="ratee">{{ $avg_rating }}</span>
                                        </h5>
                                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                    </div>
                                    <div class="offcanvas-body">
                                        @if (count($reviews) > 0)
                                        @foreach($reviews as $key =>$review)
                                        <div class="rr_box1">
                                            <div class="review_r d-flex mb-4">
                                                <div class="cus_image me-3">
                                                    <i class="fa-regular fa-user cstm_user"></i>
                                                </div>
                                                <div class="msg">
                                                    @if($review->firstname)
                                                    <h4>{{$review->firstname}} {{$review->lastname}}</h4>
                                                    @else

                                                    @if($review->customer_name)
                                                    <h4>{{$review->customer_name}}</h4>
                                                    @else

                                                    <h4>--</h4>
                                                    @endif
                                                    @endif
                                                    <i data-star="{{$review->rating}}"></i>
                                                    <p>{{$review->comment}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        @endif
                                    </div>
                                </div>
                            @else
                                <p>No reviews</p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        <?php endif; ?>


        <?php if ($main__type != 'product' && $main__type != 'service' && $main__type != 'both') : ?>
            <div class="slot-section mb-4 mt-4 deatils_list_time">
                <div class="container">
                    <div class="amenities_header">
                        <h3 class="titles_desc">Opening Hours</h3>
                    </div>
                    <div class="col-lg-8" style="margin: 0 auto;">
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


        <?php if ($main__type != 'product' && $main__type != 'service' && $main__type != 'both') : ?>
            <div class="container">
                <?php if($main__type != 'product') : ?>
                    <div class="profile_prepare_sc mb-4">
                        <div class="row justify-content-center">
                            @if($p->how_to_prepare)
                                <div class="col-lg-6 mt-3">
                                    <div class="prepare_content">
                                        <h3 class="titles_desc" style="color: #FAD200 !important;">How to prepare</h3>
                                        <p class="add-read-more show-less-content">{{$p->how_to_prepare}}</p>
                                    </div>
                                </div>
                            @endif
                            @if($p->how_to_get_there)
                                <div class="col-lg-6 mt-3">
                                    <div class="prepareget_content">
                                        <h3 class="titles_desc" style="color: #FAD200 !important;">How to access my location</h3>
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
                                    <h3 class="titles_desc" style="color: #FAD200 !important;">Customer terms of use</h3>
                                    <div class="new_term_class">{!! $p->terms_title !!}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        <?php endif; ?>

    </div>


</x-app-layout>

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
                        <div class="col-lg-10 col-md-12 col-sm-12">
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
                        <div class="col-lg-2 col-md-12 col-sm-12 left_sec">
                            
                            @if ($get_all_google_reviews)
                                @if (count($get_all_google_reviews['reviews']) > 0)
                                    <div class="top_reate">
                                        <div class="avg_star_rate new_sec">
                                            <?php
                                                $avg_rating = round($avg_rating, 2);
                                            ?>
                                            <span class="ratee">{{ $avg_rating }}</span>
                                            <span class="rateing">{{ $totalReview }} Reviews</span>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <div class="cat_down">
                                <h1 style="text-align: center;">Service List</h1>
                                <?php
                                $services = \App\Models\Ad_service::join('user_services', 'user_services.service_id', '=', 'ad_services.id')->join('users', 'users.id', '=', 'user_services.user_id')->where('user_services.user_id', $p->user_id)->get();

                                if (count($services) > 0) { ?>
                                    <div class="Pro_feat_aminities services_sec">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12">
                                                <ul class="service_lists">
                                                    <?php
                                                    foreach ($services as $service) {   ?>
                                                        <li style="position: relative; margin: 0px;flex: inherit;padding: 2px 3px;border: none;text-align: center;">
                                                            <h5>{{ $service->service_name}}</h5>
                                                        </li>
                                                    <?php  } ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--<div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>-->
        </div>
    </div>
</div>


<script src=" {{ url('assets/js/owl.carousel.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

<script>
    $(".gallery_owl_main img").click(function() {
        $(".maxi").attr("src", $(this).attr("src").replace("100x100", "400x400"));
    });

    $("#carousel").owlCarousel({
        autoplay: false,
        rewind: true,
        /* use rewind if you don't want loop */
        margin: 1,

        /*
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        */
        responsiveClass: true,
        autoHeight: true,
        autoplayTimeout: 7000,
        smartSpeed: 800,
        nav: true,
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

<script type="text/javascript">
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
    $(document).ready(function() {
        $('.read-more').click(function(event) {
            event.preventDefault();
            var $this = $(this);
            var $parent = $this.parent();
            var $shortDesc = $parent.find('.short-desc');
            var $longDesc = $parent.find('.long-desc');

            if ($shortDesc.is(':visible')) {
                $shortDesc.hide();
                $longDesc.show();
                $this.text('...Read less');
            } else {
                $shortDesc.show();
                $longDesc.hide();
                $this.text('Read more');
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('.read-more-pr').click(function(event) {
            event.preventDefault();
            var $this = $(this);
            var $parent = $this.parent();
            var $shortDesc = $parent.find('.short-desc-pr');
            var $longDesc = $parent.find('.long-desc-pr');

            if ($shortDesc.is(':visible')) {
                $shortDesc.hide();
                $longDesc.show();
                $this.text('...Read less');
            } else {
                $shortDesc.show();
                $longDesc.hide();
                $this.text('Read more');
            }
        });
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
   function openGoogleMaps(latitude, longitude) {
      window.open('https://www.google.com/maps?q=' + latitude + ',' + longitude, '_blank');
   }

   function openGoogleMapsURL(address){
      window.open('https://www.google.com/maps?q=' + address, '_blank');      
   }
</script>
<style>
    /* will move form there */
  
    .sub_interval_details {
    font-size: 12px;
    font-weight: 600 !important;
}
    span.sub_interval1 {
    user-select: none;
    visibility: hidden;
}
    .one-side_details:last-child {
        border: none;
    }

    

    .contact-list_details {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .new-flex-details {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }



    label.ml_dropdown {
        padding-left: 10px;
        border-left: 6px solid #9146FA;
        font-size: 20px;
    }

    .map_icon {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
    }

    .services-price-range {
        flex-direction: column;
        align-items: end;
        display: flex;
        width: 100%;
        justify-content: space-between;
    }

    .with_salse_price {
        gap: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    div#multiple_location_section {
        display: flex;
        align-items: center;
        gap: 2px;
    }

    select#ml_dropdown {
        --tw-ring-shadow: none;
        outline: none;
        border-radius: 5px;
        border: 1px solid #FF284B;
        font-size: 14px;
        padding: 10px 35px 10px 15px;
    }
        .short-desc{
            color: #323232;
        }
        .addres_cstm .iconn svg path{
            fill: #323232
        }
    .services_heading {
        align-items: center;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        padding: 12px 0px;
        gap: 40px;
    }

    .main-reach-section {
        padding: 36px 12px !important;
    }

    .contact-list span {
        word-wrap: break-word;
    }

    .profile-product-block {
        justify-content: center;
    }

    .one-side:after {
        margin-left: 20px;
        content: "";
    }

    .new-flex .one-side:last-child {
        border: none;
    }

    .p-product-title p {
        font-size: 14px;
    }

    a.read-more, .read-more-pr {
    color: #9146FA;
    font-weight: bold !important;
}
    .p-product-title h3 {
    color: #323232;
    font-size: 25px;
    }
    .profile-product-discription {
        padding: 8px;
    }

    .product-pricess {
        font-size: 17px;
        text-align: left;
    }

    .new_sale_btn_details {
        display: flex;
        align-items: center;
        margin: 0px 0px 8px 0px;
        justify-content: space-between;
    }

    .product-pricess-details {
        background: #FAD200;
        padding: 5px 10px;
        color: #fff;
        border-radius: 10px 10px 10px 0px;
        font-weight: 600 !important;
        text-shadow: 1px 1px 2px rgb(0 0 0 / .5);
        font-size: 15px;
        text-align: left;
        gap: 10px;
        align-items: end;
        display: flex;
    }
    .icon-svg svg path  {
    fill: #9146FA;
}
.icon-svg svg circle{
    stroke: #9146FA;
}

    p.sale-pricess-details { 
        font-size: 14px;
        font-weight: 500 !important;
        text-shadow: none;
        text-decoration: line-through;
    }

    span.sub_sale_details {
        font-size: 12px;
        font-weight: 600 !important;
        text-shadow: none;
        color: red;
    }

    .profile-product-image img {
        width: 100%;
        height: 200px;
    }

    .with_salse_price p {
    margin: 0px;
    font-size: 16px !important;
}
.term__new h6{
    color: #323232;
}
    .profile-product-list {
        background: #FFE9DF;
        border: 1px solid #e7e7e7 !important;
        border-radius: 15px;
        box-shadow: 0 0 10px 0 rgb(95 134 112 / .2) !important;
        width: 31%;
        position: relative;
        padding: 8px;
        align-items: flex-start !important;
    }

    .profile-product-image {
        width: 100%;
        border-radius: 16px;
    }

    .new-flex {
        display: flex;
        justify-content: space-evenly;
        align-items: center;
        flex-wrap: wrap;
    }


    .service_lists li h5 {
        color: #FF284B;
        font-size: 14px;
        font-weight: 400;
    }

    .badge svg {
        height: 40px;
        max-width: 40px;
    }

    .table-overflow {
        border: 1px solid #fff;
    }

    .services_table tr:last-child {
        border-bottom: 0;
    }

    .table-overflow .services_table th:last-child,
    .table-overflow .services_table td:last-child {
        border-right: 0;
    }

    .table-overflow .table th:first-child,
    .table-overflow .table td:first-child {
        border-left: 0;
    }

    .facilities_lists li:hover {
        background: #FAD200;
    }

    .facilities_lists li:hover h5 {
        color: #000 !important;
    }

    .prof_detail_info {
        padding: 0px 0px 100px 0px !important;
    }

    .first {
        position: relative;
        padding: 100px 0px;
    }

    .prof_detail_info .first::before {
        content: "";
        background: #FAD200;
        top: 0;
        right: -99%;
        bottom: 0;
        position: absolute;
        height: 100%;
        width: 100%;
    }

    .profile_prepare_sc {
        padding-bottom: 0px !important;
    }

    .bg_details {
        position: absolute;
        top: 9px;
        bottom: 40px;
        right: 0;
        width: 24%;
        background: #FAD200;
        border-bottom-left-radius: 40px;
    }

    .main-progress {
        width: 90%;
    }

    .badge {
        position: absolute;
        top: 9px;
        right: 30px;
        height: 20px;
        border: none;
        width: 20px;
        display: block;
    }

    .addres_cstm .iconn svg {
        width: auto !important;
        height: auto !important;
        display: inline;
        margin-right: 10px;
    }

    .progress {
        width: 100%;
        height: 8px;
    }

    .grab-rate {
        display: flex;
        align-items: center;
        margin: 10px 20px;
        gap: 20px;
    }

    .five {
        display: flex;
        align-items: center;
        gap: 2px;
    }

    .see-more-two {
        margin: 0 auto;
        display: block;
        padding: 10px 40px !important;
        font-size: 16px !important;
    }

    .show-btn {
        margin: 30px 0px;
        position: relative;
    }

    .star-r i.active.fa.fa-star.rte {
        font-size: 26px;
    }

    .top-all-review {
        border: 1px solid #D2D2D2;
        padding: 20px 20px 40px 20px;
    }

    .rest-rate {
        font-size: 70px;
        color: #FF284B;
        font-weight: 600 !important;
    }

    .star-r {
        margin-top: -16px;
    }

    .all-rate {
        font-size: 25px;
        position: relative;
        top: 20px;
        font-weight: 600 !important;
    }

    .top-rates {
        display: flex;
        justify-content: center;
    }

    .date span {
        color: #808080;
    }

    .msg {
        width: 100%;
    }

    .name-date {
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
    }

    .star-rate {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .all-rating {
        color: #B3B3B3;
    }

    .review_r {
        border: 1px solid #D2D2D2;
        padding: 20px;
    }

    .slot-txt {
        color: #9146FA;
        font-size: 22px;
        font-weight: 400 !important;
    }

    .compny_timezonee {
        background: #fff !important;
        border: 1px solid #FF284B !important;
        box-shadow: 0 0 10px 0 rgba(95, 134, 112, 0.2) !important;
        padding: 20px !important;
    }

    .services_table {
        margin: 0px;
        color: #fff !important;
    }



    .main-reach-section_details {
        border: 1px solid #FAD200;
        border-radius: 10px;
        box-shadow: 0 0 15px 0 rgba(236, 189, 70, 0.3);
        padding: 20px;
    }

    .reach-txt_details {
        font-size: 18px !important;
        color: #FF284B !important;
    }

    #description_view_val p {
        color: #323232 !important;
    }

    .val_view_titles h3 {
        margin: 10px 0px !important;
        font-size: 30px !important;
        color: #FF284B !important;
    }

    .pro_sidebar_cstm {
        width: 100%;
        position: relative;
        flex-direction: column;
        text-align: center;
    }

    .view_log_sc {
        max-width: 200px !important;
        width: 100% !important;
        height: 200px;
        display: block;
        text-align: center;
        margin: 0 auto;
        position: relative;
        /* background: #575535; */
        border-radius: 100%;
        border: 1px solid #FAD200;
    }

    .view_log_sc img {
        max-width: 200px !important;
        width: 100% !important;
        min-height: 200px !important;
        object-fit: scale-down !important;
        border-radius: 100% !important;
        height: 200px !important;
    }

    .addres_cstm p {
        font-weight: 500;
        font-size: 18px !important;
        line-height: nomal;
        color: #323232 !important;
    }

    .rateing_top {
        font-size: 18px !important;
        background: none !important;
        color: #323232 !important;
        border-bottom: 1px solid !important;
        line-height: 13px !important;
    }

    h3.titles_desc {
        color: #FF284B !important;
        background: none !important;
        border-bottom: none !important;
        font-size: 23px !important;
        text-align: center !important;
        padding: 10px !important;
        margin-bottom: 10px !important;
    }

    .prepare_content,
    .prepareget_content {
        border: 1px solid #FAD200;
        border-radius: 10px;
        box-shadow: 0 0 15px 0 rgba(236, 189, 70, 0.3);
        padding: 30px;
    }

    .prepareget_content p,
    .prepare_content p {
        background: none !important;
        color: #323232 !important;
        padding: 0px !important;
        text-align: center;
    }

    .add-read-more.show-less-content .second-section,
    .add-read-more.show-less-content .read-less {
        display: none;
    }

    .add-read-more.show-more-content .read-more {
        display: none;
    }

    .add-read-more .read-more,
    .add-read-more .read-less {
        font-weight: bold !important;
        margin-left: 2px;
        color: #9146FA;
        cursor: pointer;
    }

    .add-read-more {
        max-width: 600px;
        width: 100%;
        margin: 0 auto;
    }

    .contact-list_details span {
        font-size: 13px;
        font-weight: 400 !important;
        color: #323232;
    }

    .icon-svg svg {
        height: 20px;
        width: 60px;
    }

    .contact-list_details a {
        color: #323232;
    }

    /* will move from there end */
    .all-reviews {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin: 20px;
    }

    .pro_detail_map {
        height: 400px !important;
    }

    iframe.map_custm {
        outline: none !important;
    }

    .prof_detail_info .inner-timezone ul {
        margin: 0px !important;
    }

    .Inline-module_inline {
        background: #FF284B30 !important;
        padding: 7px !important;
        border-radius: 5px !important;
    }

    .Text-module_body,
    .Text-module_body__2lxF8 {
        color: #FF284B;
    }

    .last_child {
        background: none !important;
    }

    .new_term_class {
        color: #323232;
        text-align: center;
    }

    .term__new_cop,
    .term__new_cp {
        margin-bottom: 10px;
    }

    .cus_image img {
        height: 40px;
        max-width: 40px;
    }

    [data-star] {
        text-align: left;
        font-style: normal;
        display: inline-block;
        position: relative;
        unicode-bidi: bidi-override;
        top: 1px;
    }

    [data-star]::before {
        display: block;
        content: '★★★★★';
        color: #ddd;
        font-size: 18px;
    }

    [data-star]::after {
        white-space: nowrap;
        position: absolute;
        top: 0;
        left: 0;
        content: '★★★★★';
        width: 0;
        color: #eab11f;
        overflow: hidden;
        height: 100%;
        font-size: 18px;
    }

    [data-star^="0.1"]::after {
        width: 2%
    }

    [data-star^="0.2"]::after {
        width: 4%
    }

    [data-star^="0.3"]::after {
        width: 6%
    }

    [data-star^="0.4"]::after {
        width: 8%
    }

    [data-star^="0.5"]::after {
        width: 10%
    }

    [data-star^="0.6"]::after {
        width: 12%
    }

    [data-star^="0.7"]::after {
        width: 14%
    }

    [data-star^="0.8"]::after {
        width: 16%
    }

    [data-star^="0.9"]::after {
        width: 18%
    }

    [data-star^="1"]::after {
        width: 20%
    }

    [data-star^="1.1"]::after {
        width: 22%
    }

    [data-star^="1.2"]::after {
        width: 24%
    }

    [data-star^="1.3"]::after {
        width: 26%
    }

    [data-star^="1.4"]::after {
        width: 28%
    }

    [data-star^="1.5"]::after {
        width: 30%
    }

    [data-star^="1.6"]::after {
        width: 32%
    }

    [data-star^="1.7"]::after {
        width: 34%
    }

    [data-star^="1.8"]::after {
        width: 36%
    }

    [data-star^="1.9"]::after {
        width: 38%
    }

    [data-star^="2"]::after {
        width: 40%
    }

    [data-star^="2.1"]::after {
        width: 42%
    }

    [data-star^="2.2"]::after {
        width: 44%
    }

    [data-star^="2.3"]::after {
        width: 46%
    }

    [data-star^="2.4"]::after {
        width: 48%
    }

    [data-star^="2.5"]::after {
        width: 50%
    }

    [data-star^="2.6"]::after {
        width: 52%
    }

    [data-star^="2.7"]::after {
        width: 54%
    }

    [data-star^="2.8"]::after {
        width: 56%
    }

    [data-star^="2.9"]::after {
        width: 58%
    }

    [data-star^="3"]::after {
        width: 60%
    }

    [data-star^="3.1"]::after {
        width: 62%
    }

    [data-star^="3.2"]::after {
        width: 64%
    }

    [data-star^="3.3"]::after {
        width: 66%
    }

    [data-star^="3.4"]::after {
        width: 68%
    }

    [data-star^="3.5"]::after {
        width: 70%
    }

    [data-star^="3.6"]::after {
        width: 72%
    }

    [data-star^="3.7"]::after {
        width: 74%
    }

    [data-star^="3.8"]::after {
        width: 76%
    }

    [data-star^="3.9"]::after {
        width: 78%
    }

    [data-star^="4"]::after {
        width: 80%
    }

    [data-star^="4.1"]::after {
        width: 82%
    }

    [data-star^="4.2"]::after {
        width: 84%
    }

    [data-star^="4.3"]::after {
        width: 86%
    }

    [data-star^="4.4"]::after {
        width: 88%
    }

    [data-star^="4.5"]::after {
        width: 90%
    }

    [data-star^="4.6"]::after {
        width: 92%
    }

    [data-star^="4.7"]::after {
        width: 94%
    }

    [data-star^="4.8"]::after {
        width: 96%
    }

    [data-star^="4.9"]::after {
        width: 98%
    }

    [data-star^="5"]::after {
        width: 100%
    }

    .profile_detail_decs {
        position: relative;
        padding: 0px;
    }

    .star_rr [data-star]::after {
        font-size: 26px;
    }

    .star_rr [data-star]::before {
        font-size: 26px;
    }


    .facilities_lists li h5 {
        color: #323232 !important;
        font-size: 15px !important;
        font-weight: 400 !important;
    }

    .services_table tr:hover td {
        color: #fff !important;
    }

    .table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-views .card-view:first-child {
        padding: 10px 13px !important;
        background-color: #eab11f;
    }

    .table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-views .card-view:first-child .card-view-title,
    .table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-views .card-view:first-child .card-view-value {
        color: #000;
    }

    .table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-view:not(.table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-view:first-child) {
        margin: 0 4%;
    }

    .table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-view:last-child {
        border: none;
    }

    .table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-view:last-child .card-view-title {
        display: none;
    }

    .table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-view {
        display: flex;
        flex-direction: column;
        margin: 0 0 10px 0;
        text-align: left;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.4);
    }

    .table-overflow .bootstrap-table .fixed-table-container .table tbody tr .card-view .card-view-title {
        font-weight: 700;
        display: inline-block;
        min-width: 30%;
        width: auto !important;
        text-align: left !important;
        color: #eab11f;
        font-weight: 800 !important;
        margin: 0;
    }

    ul.facilities_lists {
        gap: 20px 2%;
    }

    .facilities_lists li {
        width: 10.7%;
        min-height: 110px;
        display: flex;
        align-content: center;
        justify-content: center;
    }

    .facilities_lists li {
        border-radius: 0px;
        position: relative;
        margin: 3px 4px;
        flex: inherit;
        padding: 18px;
        text-align: center;
        box-shadow: 0 0 15px 0 rgba(0, 0, 0, 0.1);
        border: none;
        cursor: pointer;
    }

    .one-side_details {
        gap: 10px;
        width: 25%;
        border-right: 1px solid #FAD20080;
    }

    .card-views {
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    @media only screen and (max-width: 767px) {
        .Product-list-section {
            padding: 30px 0;
        }
        .facilities_lists_new li {
            max-width: 100% !important;
            width: 45%;
        }
        .compny_timezonee .accordion-button{
            padding: 0px;
        }
        .Text-module_body, .Text-module_body__2lxF8{
            font-size: 14px;
        }
        .compny_timezonee{
            padding: 7px !important
        }
        .review_box .col-md-8, .profile_prepare_sc .col-lg-6 {
        padding: 0px;
        }
        select#ml_dropdown{
            width: 200px;
        }
        .profile-product-list{
            width: 100%;
        }
        .services-price-range{
            flex-direction: row;
        }
        .services_table.table td {
            padding: 0 5px;
            width: 100% !important;
            display: inline-block;
        }

        .table-overflow {
            border: none;
        }

        .services_table tr {
            margin-bottom: 20px;
            display: block;
            border: none;
        }

        .diraction-scetion {
            flex-direction: column;
            align-items: flex-start !important;
            justify-content: flex-start !important;
        }

        .move {
            padding: 60px 0px !important;
        }

        .main-reach-section_details {
            justify-content: flex-start !important;
            padding: 20px;
        }

        .one-side_details {
            width: 100%;
            border-right: none;
        }

        .facilities_lists li {
            width: 32%;
            min-height: 103px;
            display: flex;
            align-content: center;
            justify-content: center;
        }

        .feature_img_sec {
            gap: 10px;
            align-items: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        ul.facilities_lists {
            gap: 5px 2%;
            padding: 0 0 20px 0px;
        }

        .facilities_lists li {
            margin: 0 !important;
        }

        .new_term_class {
            padding: 0 !important;
        }

        .icon-svg svg {
            width: 20px;
        }

        .table-overflow .table th,
        .table-overflow .table td {
            min-width: 175px !important;
        }

        .prof_detail_info {
            padding: 0px 0px 50px 0px !important;
        }

        .reach-txt_details {
            padding: 0 0 10px 0;
        }
    }
</style>