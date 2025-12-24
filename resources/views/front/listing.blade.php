<x-kandoruser-layout>
    <?php
        $current_user = Auth::user();
        $current_user_id = $current_user->id;
        $current_user_companyreferrel = $current_user->companyreferrel;
        $service_distance = '';
        $get_company_postcode = '';
        $get_company_lat = '';
        $get_company_long = '';
        $services_around_company = 0;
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

        $category = isset($_GET['business_company_category']) ? $_GET['business_company_category'] : 'default';
        $textColor = ($category === 'learning' || $category === 'health') ? '#fff' : '#333333';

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

        function get_category_name($category_id){
            $name = 'All Wellness Partners';
            if($category_id != ""){
                $get_name = \App\Models\Ad_category::where('ad_categories.id', $category_id)->first();
                if($get_name){
                    $name = $get_name->category_name;
                }
            }else{
                $name = $name;
            }
            return $name;
        }

        $current_user_gender = isset($current_user->gender) && $current_user->gender != '' && $current_user->gender != 'no-preference' ? $current_user->gender : "";

    ?>

    <script src="https://code.jquery.com/jquery-1.10.2.min.js" type="text/javascript"></script>
    <!-- For slick slider-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}&callback=initAutocomplete&libraries=places&v=weekly" defer></script>

    <!-- ======== by default show london address in map start ==========  -->
    <script>
        var map;
        $(document).ready(function() {
            initMap();
        });
        function initMap() {
            var mapOptions = {
                center: new google.maps.LatLng(51.5074, -0.1278),
                zoom: 8,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            };
            map = new google.maps.Map(document.getElementById("map-canvas"), mapOptions);
        }
    </script>
    <!-- ======== by default show london address in map end ==========  -->

    <!-- ================ START SEARCH ================ -->
    <section class="category-main-section" style="background: {{ $bg_arr['list_bg_color'] }} ">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 d-flex align-items-center">
                    <div class="banner-left-text">
                        <h1 class="company-category" style="color: <?php echo $bg_arr['text_color']; ?>;">
                            <?php if (isset($_GET['business_company_category']) && $_GET['business_company_category'] != '') : ?>
                                <?php echo $_GET['business_company_category'] ?>
                            <?php elseif(isset($_GET['business_category']) && $_GET['business_category'] != ''): ?>  
                                <?php echo get_category_name($_GET['business_category']); ?>
                            <?php else : ?>
                                All Wellness Partners
                            <?php endif; ?>
                        </h1>
                        <p style="color: <?php echo $bg_arr['text_color']; ?>;">{{ $bg_arr['list_bg_description'] }}</p>
                    </div>
                </div>
                                
                <div class="col-lg-6 col-md-12 img-section-left">
                    <div class="category-right-banner-img">
                        <img src="{{ $bg_arr['list_bg_image'] ?? url('assets/Kandor_images/listire.webp') }}" alt="banner">
                    </div>
                </div>

                <div class="col-lg-12 search-secion">
                    <form class="category_search_formcstm" action="#" method="GET">
                        <div class="category-form-group first-list-group" >
                            <label>Search Anything</label>
                            <input class="category_list_control search_text" type="text" onkeyup="getPData()" name="search_text" required="" placeholder="E.g I want to run a half marathon" value="<?php echo isset($searchQuery) && $searchQuery ? $searchQuery : '' ?>" />

                            <div id="suggestion-box" class="suggestion-box suggestion-box-listing"></div>
                            
                        </div>
                        <div class="form_cstm_filed">
                            <!--<div class="category-form-group">
                                <label>Location</label>
                                <div class="category-location" >
                                    <a href="javascript:void(0)" id="curr-loc-ai__old" onclick="getLocation('normal_search_ai_cl')"><i class="fas fa-map-marker-alt"></i> </a>
                                    <input type="text" id="keywords" class="main__address category_list_control search_text normal_search_ai_cl keywords_class_ai keywords_class_auto_google" required="" name="keyword" placeholder="Enter Postcode" value='<?php // echo isset($ailoc) && $ailoc ? $ailoc : '' ?>' autocomplete="off">
                                </div>
                            </div>-->
                            <div class="cstm_btnlist">
                                <div class="categorynserch" onclick="nlp_search()" name="submit" value="Search">
                                    <svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.16 30.3C24.0964 30.3 30.53 23.8664 30.53 15.9301C30.53 7.99372 24.0964 1.56006 16.16 1.56006C8.2237 1.56006 1.79004 7.99372 1.79004 15.9301C1.79004 23.8664 8.2237 30.3 16.16 30.3Z" stroke="white" stroke-width="3" stroke-miterlimit="10"/>
                                        <path d="M26.0898 26.3201L37.6898 37.92" stroke="white" stroke-width="3" stroke-miterlimit="10"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- ================ END SEARCH ================ -->
        
    <!-- ======================= new start ========================== -->
    <!-- ======== show all services with map start ======== -->
    <?php
        $jsonarr = array();
        $jsoncode = array();
        $ml_exist = '0';
        $baseUrl = url('/');
      
        foreach ($userlist as $key => $userview) {
            if (!empty($userview->latitude) && !empty($userview->longitude)) {
                $jsonarr[] = [
                    'DisplayId' => $userview->id,
                    'DisplayText' => $userview->business_name,
                    'logo' => !empty($userview->profile_logo)
                        ? $baseUrl . '/image/user_profile/' . $userview->profile_logo
                        : $baseUrl . '/image/no_logo.png',
                    'LatitudeLongitude' => $userview->latitude . ' , ' . $userview->longitude
                ];
            }
      
            if (isset($userview->multiple_location) && $userview->multiple_location == 1 && !empty($userview->multiple_location_data)) {
                $get_multilocation_data = unserialize($userview->multiple_location_data);
                if (is_array($get_multilocation_data) && count($get_multilocation_data) > 0) {
                    foreach ($get_multilocation_data as $ml_value) {
                        if (!empty($ml_value['latitude']) && !empty($ml_value['longitude'])) {
                            $jsonarr[] = [
                                'DisplayId' => $userview->id,
                                'DisplayText' => $userview->business_name,
                                'logo' => !empty($userview->profile_logo)
                                    ? $baseUrl . '/image/user_profile/' . $userview->profile_logo
                                    : $baseUrl . '/image/no_logo.png',
                                'LatitudeLongitude' => $ml_value['latitude'] . ' , ' . $ml_value['longitude']
                            ];
                        }
                    }
                }
            }
        }
      
        $var = $jsonarr;
        $var2 = json_encode($jsonarr); 
    ?>

    <section class="filter-main-section">
        <div class="container">
            <?php
                if ($output != "") {
                    $latitude  = $output->results[0]->geometry->location->lat;
                    $longitude = $output->results[0]->geometry->location->lng;
                } else {
                    $latitude =  $lat;
                    $longitude =  $lng;
                }
            ?>

            <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
            <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

            <script>
                var map;
                var geocoder;
                var marker;
                var people = new Array();
                var latlng;
                var infowindow;
            
                $(document).ready(function() {
                    ViewCustInGoogleMap();
                });
            
                function ViewCustInGoogleMap() {
                    var lat = '<?php echo $latitude ?>';
                    var lgt = '<?php echo $longitude ?>';
                    var mapOptions = {
                        center: new google.maps.LatLng(lat, lgt),
                        zoom: 8,
                        mapTypeId: google.maps.MapTypeId.ROADMAP
                    };
                    map = new google.maps.Map(document.getElementById("map-canvas"), mapOptions);
                    var data = <?php echo json_encode($var) ?>;
                    var markers1 = JSON.stringify(data);
                    people = JSON.parse(markers1);
                    for (var i = 0; i < people.length; i++) {
                        setMarker(people[i]);
                    }
                }
            
                function setMarker(people) {
                    geocoder = new google.maps.Geocoder();
                    infowindow = new google.maps.InfoWindow();
                
                    var baseUrl = "{{ url('/') }}";
                
                    var html = '<a class="partner_details" href="' + baseUrl + '/listing_detail/' + people["DisplayId"] + '" target="_blank"><div class="card_cls"><span class="name_cls">' + people["DisplayText"] + '</span></ul></div></a>';
                
                    if ((people["LatitudeLongitude"] == null) || (people["LatitudeLongitude"] == 'null') || (people["LatitudeLongitude"] == '')) {
                        geocoder.geocode({
                            'address': people["Address"]
                        }, function(results, status) {
                            if (status == google.maps.GeocoderStatus.OK) {
                                latlng = new google.maps.LatLng(results[0].geometry.location.lat(), results[0].geometry.location.lng());
                                marker = new google.maps.Marker({
                                    position: latlng,
                                    map: map,
                                    draggable: false,
                                    html: html,
                                    icon: "images/marker/" + people["MarkerId"] + ".png"
                                });
                                google.maps.event.addListener(marker, 'click', function(event) {
                                    infowindow.setContent(this.html);
                                    infowindow.setPosition(event.latLng);
                                    infowindow.open(map, this);
                                });
                            } else {
                                alert(people["DisplayText"] + " -- " + people["Address"] + ". This address  ncouldn't be found");
                            }
                        });
                    } else {
                        var latlngStr = people["LatitudeLongitude"].split(",");
                        var lat = parseFloat(latlngStr[0]);
                        var lng = parseFloat(latlngStr[1]);
                        latlng = new google.maps.LatLng(lat, lng);
                        marker = new google.maps.Marker({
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
                }
            </script>

            <div class="row">
                <div class="col-md-12">
                    <p class="poperfilter">Popular filter</p>
                </div>
            </div>

            <form method="GET" id="partner__form">
                <input type="hidden" name="submit" value="search">

                <?php if ($show_all != 'show_all') : ?>
                    <div class="row filter-row-new">
                        <div class="col-md-2 custom-col-filter">
                            <input id="a1" class="asButton" type="radio" name="business_distance" value="5" onchange="partner_distance_search()">
                            <label for="a1">Within 5 Miles</label>
                        </div>
                        <div class="col-md-2 custom-col-filter">
                            <input id="b1" class="asButton" type="radio" name="business_distance" value="10" onchange="partner_distance_search()">
                            <label for="b1">Within 10 Miles</label>
                        </div>
                        <div class="col-md-2 custom-col-filter">
                            <input id="c1" class="asButton" type="radio" name="business_distance" value="20" onchange="partner_distance_search()" checked >
                            <label for="c1">Within 20 Miles</label>
                        </div>
                        <div class="col-md-2 custom-col-filter">
                            <input id="d1" class="asButton" type="radio" name="business_distance" value="25" onchange="partner_distance_search()">
                            <label for="d1">Within 25 Miles</label>
                        </div>
                        <div class="col-md-2 custom-col-filter">
                            <input id="e1" class="asButton" type="radio" name="business_distance" value="50" onchange="partner_distance_search()">
                            <label for="e1">Within 50 Miles</label>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($show_all == 'show_all') : ?>
                    <div class="row filter-row-new">
                        <div class="col-md-3 custom-col-filter">
                            <input id="a1" class="asButton" type="checkbox" name="search_i_deliver_online_sessions" value="false1" onchange="partner_search()">
                            <label for="a1">Online/Remote services that I do online</label>
                        </div>
                        <div class="col-md-3 custom-col-filter">
                            <input id="b1" class="asButton" type="checkbox" name="search_you_travel_to_me" value="false1" onchange="partner_search()">
                            <label for="b1">Location Services that I travel to</label>
                        </div>
                        <div class="col-md-3 custom-col-filter">
                            <input id="c1" class="asButton" type="checkbox" name="search_i_travel_to_you" value="false1" onchange="partner_search()">
                            <label for="c1">Mobile Serices that come to me</label>
                        </div>
                        <div class="col-md-3 custom-col-filter">
                            <input id="d1" class="asButton" type="checkbox" name="search_i_send_products_to_you" value="false1" onchange="partner_search()">
                            <label for="d1">Products that are sent to me</label>
                        </div>
                    </div>
                <?php endif; ?>

            </form>    

            <div class="row">
                <div class="col-lg-12 col-md-12 listing__right__main">
                    @if(count($userlist) > 0)
                        <div class="experience">
                            <?php if(isset($_GET['business_company_category']) && $_GET['business_company_category'] != '') : ?>
                                <h2 class="text-capitalize"><?php echo $_GET['business_company_category'] ?> experiences</h2>
                            <?php elseif(isset($_GET['business_category']) && $_GET['business_category'] != '') : ?>  
                                <h2 class="count-set"><?php echo get_category_name($_GET['business_category']) ; ?></h2>
                            <?php else : ?>
                                <h2 class="count-set">All Wellness Partners</h2>
                            <?php endif; ?>
                        </div>
                        <div class="list_inner_right">
                            <div class="row inrmap_row_new">
                                <div class="slick-carousel product-slick">
                                    @foreach($userlist as $userview)
                                        
                                        <?php
                                            $ser_service_cat = $userview->service_categories;
                                            $gender_arr = [];
                                            if ($ser_service_cat) {
                                                $unser_service_cat = unserialize($ser_service_cat);
                                                foreach ($unser_service_cat as $key => $value) {
                                                    $gender_arr[] = isset($value['gender_type']) && $value['gender_type'] != 'no-preference' && $value['gender_type'] != '' ? $value['gender_type'] : '';
                                                }
                                            }
                                            if (!array_filter($gender_arr)) {
                                                $gender_arr = [];
                                            }
                                        ?>

                                        <?php if ($current_user_gender === '' || $gender_arr == [] || in_array($current_user_gender, $gender_arr)) : ?>

                                            <div class="slide">
                                                <div class="col-sm-6 col-md-1-5 col-5th listing-card">
                                                    <a class="clients_details_new" href='{{ url("/listing_detail/{$userview->id}") }}' style="text-decoration: none;">
                                                        <?php
                                                            $all_business_cat = "";
                                                            $bg_card = $bg_arr['list_card_color'];
                                                            if(isset($_GET['business_company_category']) && $_GET['business_company_category'] != ''){
                                                                $bg_card = $bg_arr['list_card_color'];
                                                            }else{
                                                                $all_business_cat = explode(",", $userview->business_company_category);
                                                                $get_bg_form_business_cat = get_list_card_bg(trim($all_business_cat[0]));
                                                                if(isset($get_bg_form_business_cat['list_card_color']) && $get_bg_form_business_cat['list_card_color'] != ""){
                                                                    $bg_card = $get_bg_form_business_cat['list_card_color'];
                                                                }else{
                                                                    $bg_card = $bg_arr['list_card_color'];
                                                                }
                                                            }
                                                        ?>
                                                        <div class="product-item-category" style="background: <?php echo $bg_card; ?> ">
                                                            <div class="product-category-image" style="background: #fff;">
                                                                @if ($userview->profile_logo != '')
                                                                    <img class="product-category-inner-image" src="{{ url('/') }}/image/user_profile/{{ $userview->profile_logo }}">
                                                                @else
                                                                    <img class="deflt_pic product-category-inner-image" src="{{ url('/') }}/image/default-image.jpg" />
                                                                @endif
                                                            </div>
                                                            <div class="product-category-content">
                                                                <p class="business_category">
                                                                    <?php if (isset($_GET['business_company_category']) && $_GET['business_company_category'] != '') : ?>
                                                                        <?php echo $_GET['business_company_category'] ?>
                                                                    <?php else : ?>
                                                                        <?php
                                                                            $category_ids = explode(',', $userview->business_company_category);
                                                                            $category_names = \App\Models\Main_categories::whereIn('id', $category_ids)->pluck('name')->toArray();
                                                                            echo implode(', ', $category_names);
                                                                        ?>
                                                                    <?php endif ; ?>
                                                                </p>
                                                                <h3 class="product-category-heading">{{ $userview->business_name }}</h3>
                                                                <p>{{ $userview->profile_description }}</p>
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
                    @else
                        <h2 class="text-center pb-3 pt-4">No Record Found!</h2>
                    @endif
                </div>
            </div>
        </div>
    </section>
	
	<section class="map_list_section_new">
        <div class="col-lg-12">
            <div class="map-nnwe parent-sticky" id="top-left-pnal">
                <div class="new-kandor-map">
                    <div id="sticky-map" class="list_inner_map description-content">
                        <div id="map-canvas" style="width: 100%; height: 500px;border-radius: 7px;"></div>
                    </div>
                </div>
            </div>
        </div>
	</section>

    <section class="easily_section welness_listing">
        <x-kandor-wellness-categories />
        <img class="botm-img" src="/assets/Kandor_images/bat-we.png">
    </section>
   <!-- ======== show all services with map end ======== -->

   <!-- ======================= new end ========================== -->
   <!-- ======================= This code for after the new search end ========================== -->
</x-kandoruser-layout>

<script src="https://code.jquery.com/jquery-1.10.2.min.js" type="text/javascript"></script>
<script src="{{ url('/') }}/assets/js/alert.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js" referrerpolicy="no-referrer"></script>


<?php if(isset($_GET['submit'])) : ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const filterSection = document.querySelector(".filter-main-section");
            if (filterSection) {
                filterSection.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        });
    </script>
<?php endif; ?>

<script>
    document.addEventListener("keydown", function(event) {
        if (event.key === "Enter") {
            event.preventDefault();
        }
    });
</script>

<script>
    $(document).ready(function () {
        $('.slick-carousel').slick({
            slidesToShow: 5, 
            slidesToScroll: 1, 
            autoplay: false, 
            autoplaySpeed: 2000, 
            arrows: true, 
			centerMode: false,
            dots: false, 
            responsive: [
                {
                    breakpoint: 1024, 
                    settings: {
                        slidesToShow: 3, 
                        slidesToScroll: 1,
                        arrows: true,
						centerMode: false, 
                    }
                },
                {
                    breakpoint: 768, 
                    settings: {
                        slidesToShow: 2, 
                        slidesToScroll: 1,
                        arrows: true,
						centerMode: false, 
                    }
                },
                {
                    breakpoint: 480, 
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        arrows: true, 
						centerMode: false, 
                    }
                }
            ]
        });
    });
</script>

<script>
    function partner_search() {
        var inputs = document.querySelectorAll('#partner__form input');
        var params = new URLSearchParams(window.location.search);
    
        inputs.forEach(function(input) {
            if (input.type === 'checkbox') {
                params.set(input.name, input.checked ? 'true' : 'false1');
            }
        });
    
        params.set('submit', 'search1');
    
        var businessCategory = params.get('business_category');
        if (businessCategory) {
            params.set('business_category', businessCategory);
        }
    
        var baseUrl = window.location.origin + window.location.pathname;
        var newUrl = baseUrl + '?' + params.toString();
    
        window.location.href = newUrl;
    }
    
    function partner_distance_search() {
        var checkedDistance = document.querySelector('#partner__form input[name="business_distance"]:checked');
        var params = new URLSearchParams(window.location.search);
    
        if (checkedDistance) {
            params.set('business_distance', checkedDistance.value);
        } else {
            params.delete('business_distance'); 
        }
    
        params.set('submit', 'search');
    
        var businessCategory = params.get('business_category');
        if (businessCategory) {
            params.set('business_category', businessCategory);
        }
    
        var baseUrl = window.location.origin + window.location.pathname;
        var newUrl = baseUrl + '?' + params.toString();
    
        window.location.href = newUrl;
    }
    
    function setCheckboxesFromUrl() {
        var params = new URLSearchParams(window.location.search);
        var inputs = document.querySelectorAll('#partner__form input');
    
        inputs.forEach(function(input) {
            if (input.type === 'checkbox') {
                var paramValue = params.get(input.name);
                input.checked = (paramValue === 'true');
                input.value = input.checked ? 'true' : 'false1';
            } else if (input.type === 'radio') {
                
                if (input.name === 'business_distance') {
                    input.checked = (params.get('business_distance') === input.value);
                }
            }
        });
    }
   
    window.onload = function() {
        setCheckboxesFromUrl();
    };
</script>

<script>
    function nlp_search(if_reset = false) {
        const currentPath = window.location.pathname;
        if (currentPath !== '/search-results') {
            const text = $('.search_text').val();

            // const main_address = $('.main__address').val();
            // const distance = $('input[name="distance"]:checked').val() || '';
            // const selectedTypes = [];
            // $("input[name='type[]']:checked").each(function () {
            //     selectedTypes.push($(this).val());
            // });

            if (text === "") {
                alert("Please enter your query in the search box to see the results.");
                return false;
            }

            // if (main_address === "") {
            //     alert("Please enter the address.");
            //     return false;
            // }
            // let queryString = `/search-results?query=${encodeURIComponent(text)}&address=${encodeURIComponent(main_address)}`;

            let queryString = `/search-results?query=${encodeURIComponent(text)}`;

            // if (distance) {
            //     queryString += `&distance=${encodeURIComponent(distance)}`;
            // }
            // if (selectedTypes.length > 0) {
            //     queryString += `&type=${encodeURIComponent(selectedTypes.join(','))}`;
            // }

            window.location.href = queryString;
            return;
        }
    }
   
    function redirect_to_detail(url) {
        window.location.href = url;
    }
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
        address1Field.value = address1;
    }
    window.initAutocomplete = initAutocomplete;
</script>

<script>
    var get_search_type = '<?php echo $search__type ?>';
    var select__online_or_not = '<?php echo $select__online_or_not ?>';
    var show_all = '<?php echo $show_all ?>';
   
    // console.log('get_search_type - ', get_search_type);
    // console.log('select__online_or_not - ', select__online_or_not);
    // console.log('show_all - ', show_all);
   
    function get_current_zip() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                showCurrentPosition(position);
            });
        } else {
            console.log("Geolocation is not supported by this browser.");
        }
    }
   
    function showCurrentPosition(position) {
        var lat = position.coords.latitude;
        var lon = position.coords.longitude;
        var url = "/get-zip?lat=" + lat + "&lon=" + lon;
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.zipcode) {
                    // Get the current URL
                    var currentUrl = new URL(window.location.href);
    
                    // Check if 'lat' and 'lon' query parameters already exist
                    if (!currentUrl.searchParams.has('lat') || !currentUrl.searchParams.has('lon')) {
                        // Add or update the 'lat' and 'lon' query parameters
                        currentUrl.searchParams.set('lat', lat);
                        currentUrl.searchParams.set('lon', lon);
    
                        // Add or update the 'zip' query parameter
                        currentUrl.searchParams.set('zip', data.zipcode);
    
                        // Redirect to the updated URL
                        window.location.href = currentUrl.toString();
                    }
                }
            })
        .catch(error => console.error('Error:', error));
    }
   
    if (get_search_type != 'product' && select__online_or_not != 'online' && show_all != 'show_all') {
        get_current_zip();
    }
   
    function getLocation(htmlClass) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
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
                $('.' + html__class).val(data.zipcode);
            })
        .catch(error => console.error('Error:', error));
    }
</script>

<script>
    $(document).ready(function() {
        $('.show-tap-menu').click(function() {
            $('.tap-menu').slideToggle("slow");
        });
    });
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