<x-guest-layout>


    <script src="https://code.jquery.com/jquery-1.10.2.min.js" type="text/javascript"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}&sensor=true" type="text/javascript"></script>

    <!--    For slick slider-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
   
    
    <div class="map_listserch_main relative">
        <img class="list_banner" width="100%" src="../assets/front/images/banner_boco.webp" alt="Image" />
        <div class="maplist_caption">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="caption_map_text">
                            <h2>Find your happy place.  <br>Find your wellness.  </h2>
                            <a class="explrwelnts" href="{{url('/listing')}}"><span class="exspanw">Explore wellness partners</span></a>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mapsearch_listsection">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="listsecrh_caption">
                        <?php 
                            $jsoncode=array();
                            foreach($userlist as $key=> $userview){
                               $jsoncode[]=$userview->postcode;
                               $jsoncode[]=$userview->business_address;
                            }

                            $var2 = json_encode($jsoncode);
                         
                        ?>
                        <form class="list_search_formcstm" action="{{ url('/listing') }}">
                            <div class="form_cstm_filed">
                                <div class="form-group_list">
                                    <input type="text" id="keywords" class="list_control" name="keyword" placeholder="Enter Your Postcode / ZIP code" value="<?php if(isset($_GET['keyword'])){ echo $_GET['keyword']; } ?>" />
                                </div>
                                <div class="form-group_list">
                                    <label class="form_list_label d-none" for="phone-no-1">Services</label>
                                    <div class="form-control-wrap">
                                        <select class="list_map_control" name="business_service">
                                            <option value="" selected>Select Service</option>
                                            @foreach($services as $service)
                                            <option <?php if(isset($_GET['business_service']) && $_GET['business_service']== $service->id ){ echo 'selected' ; } ?> value="{{$service->id}}">{{$service->service_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group_list">
                                    <label class="form_list_label d-none" for="phone-no-1">Distance</label>
                                    <div class="form-control-wrap">
                                        <select class="distance_control" name="business_distance">
                                            <option value="">Distance (miles)</option>
                                            <option value="5">5</option>
                                            <option value="10">10</option>
                                            <option value="20">20</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="search_location_services" name="search_location_services">
                            <input type="hidden" id="search_come_to_me_services" name="search_come_to_me_services">
                            <div class="cstm_btnlist">
                                <input class="cstmbtnserch" type="submit" name="submit" value="Search" />
                                <a class="resetbtns" href="{{url('listing')}}">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="banner_form"><div class="form_wr"><input type="checkbox" name="with_a_location_services" id="with_a_location_services"> I’m looking for services with a location</div>
                <div class="form_wr"><input type="checkbox" id="come_to_me_services" name="come_to_me_services"> I’m looking for services to come to me</div></div>
        </div> 
    </div>



    <section class="easily_section inner_listing">
        <div class="container">
            <div class="easily_found_sc d-none">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="easily_cstm_text">
                            <h2 class="easily_titles">Easily be found by users</h2>
                            <p>We help our clients find you, we understand their needs and requirements and recommend your business and services to them. </p>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p> 
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="easily_logo_cstm">
                            <img width="100%" src="../assets/img/partners/massage-banner.webp" alt="Image" />
                        </div>
                    </div>
                </div>
            </div>
            @if(count($newusers) > 0)
            <div class="slider_wrapper new_user">
                <div class="container px-md-0">
                    <div class="heading_area">
                        <h2>New on Kandor</h2>
                    </div>
                    <div id="slider_category" class="slider_box">
                        @foreach($newusers as $newuser)
                        <a href="<?php echo url("/listing_detail/{$newuser->id}");  ?>">
                        <div class="item">
                            <div class="img_wrapper">
                                <div class="new_user_img">
                                    @if ($newuser->profile_logo!='')<img src="{{ url('/') }}/image/user_profile/{{ $newuser->profile_logo}}" /> @else <img src="{{ url('/') }}/image/no_logo.png" /> @endif

                                </div>
                                <div class="content-wrap">
                                    <h3>{{$newuser->name}}</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                       @endforeach
                      
                    
                    </div>
                </div>
            </div>
            @endif


            <div class="slider_wrapper second_par cstm_pad_top">
                <div class="container px-md-0">
                    <div class="heading_area">
                        <h2>Browse by category</h2>
                    </div>
                    <div id="slider_category" class="slider_box">
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/personal_tarining.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Fitness</h3> 
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/yoga.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Mental Health</h3>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/pilot-se.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Nutrition</h3>

                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/therpy_session.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Therapeutic </h3>

                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/Nutrition_c.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Beauty</h3>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/spa.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Physical Therapy/Rehabilitation</h3>
                                </div>
                            </div>
                        </div>
                     
                    </div>
                </div>
            </div> 



			    <!--slider area-->
    <div class="slider_wrapper second_par cstm_pad_top">
        <div class="container">
		<div class="heading_area">
                        <h2>Browse by service</h2>
                    </div>
            <div class="slider_list">
                @foreach($services as $service)
                
                   <div class="box_wrap service_box">
                    <a href="{{ url('/listing?business_service='.$service->id) }}">
                    <div class="box">
                        @if($service->id == 3)
                        <i class="fa-solid fa-user-doctor"></i>
                        
                        @elseif($service->id == 16)
                        <i class="fa-sharp fa-solid fa-user-nurse"></i>
                         @elseif($service->id == 13)
                         <i class="fa-solid fa-user"></i>
                         @elseif($service->id == 14)
                         <i class="fa-solid fa-dumbbell"></i>
                         @elseif($service->id == 9)
                         <i class="fa-solid fa-person-praying"></i>
                         @elseif($service->id == 12)
                         <i class="fa-solid fa-brain"></i>
                         @elseif($service->id == 4)
                         <i class="fa-solid fa-scissors"></i>
                         @elseif($service->id == 15)
                         <i class="fa-solid fa-person-dress"></i>
                         @elseif($service->id == 2)
                         <i class="fa-solid fa-spa"></i>
                         @else
                         <i class="fa-solid fa-dumbbell"></i>
                        @endif
                        <h4>{{$service->service_name}}</h4>
                    </div>
                    </a>
                </div>
            
                @endforeach 
            </div>
        </div>
    </div>
    <!--    end of slider area-->
		 <div class="slider_wrapper">
                <div class="container px-md-0">
                    <div class="heading_area">
                        <h2>Browse by Offer</h2>
                    </div>
                    <div id="slider_category" class="slider_box">
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/train_service.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Fitness</h3>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/Nutrition.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Nutrition</h3>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/phy.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Psychology</h3>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/image2.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Relaxation</h3>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/banner-detail.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Languages & Travel</h3>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
			
            <div class="slider_wrapper third_par cstm_pad_top">
                <div class="container px-0">
                    <div class="heading_area">
                        <h2>Browse by Location</h2>
                    </div>
                    <div id="slider_category" class="slider_box">
                        <a href="{{ url('/listing?business_city=london') }}">
                            <div class="item">
                                <div class="box_wrapper">
                                    <div class="img_wrap">
                                        <img src="../assets/img/partners/london.webp">
                                    </div>
                                    <div class="content-wrap">
                                        <h3>London</h3> 
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="{{ url('/listing?business_city=liverpool') }}">
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/liver.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Liverpool</h3> 
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="{{ url('/listing?business_city=manchester') }}">
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/manc.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Manchester</h3> 
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="{{ url('/listing?business_city=dublin') }}">
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/Dublin.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Dublin</h3> 
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="{{ url('/listing?business_city=birmingham') }}">
                        <div class="item">
                            <div class="box_wrapper">
                                <div class="img_wrap">
                                    <img src="../assets/img/partners/bar.webp">
                                </div>
                                <div class="content-wrap">
                                    <h3>Birmingham</h3> 
                                </div>
                            </div>
                        </div>
                        </a> 
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="wellnessAreaSct">
        <div class="formSelectWellness">
        <div class="wellnessCountry">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="welnes_header pb-4">
                            <h2>Want more wellness experiences in your area? <br>Please select your country and city and hit submit! </h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="welnes_forms_sct">
                            <form class="formSelectWellness" method="post" action="{{ url('/query_form') }}">
                            @csrf 
                                <div class="row"> 
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="cstmSelect_col">
                                            <select class="form_select country_Select" name="country" id="country">
                                                <option value="">Country</option>
                                                        @foreach($countries as $country)
                                                        <option value="{{$country->id}}">{{$country->name}}</option>
                                                        
                                                        @endforeach
                                                
                                            </select>
                                        </div>
                                    </div>
                                     <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="cstmSelect_col">
                                            <select class="form_select state_Select" name="state" id="statelist">
                                                <option value="">State</option> 
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="cstmSelect_col">
                                            <select class="form_select city_Select" name="city" id="citylist">
                                                <option value="">City</option> 
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                          <div class="cstmSelect_col">
                                           <input type="email" name="email" placeholder="Enter email" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn_holder">  
                                        <button class="listbusnesBtns" type="submit"><span class="listtext"> Submit</span></button> 
                                </div>
                             </form> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="listBusinessDiv">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="businesBtnDivs">
                            <a class="listbusnesBtns" href="{{url('register')}}"><span class="listtext">List your business</span></a>
                           

                        </div>
                    </div>
                </div>
            </div>
        </div>
		
		
		
    </div>
    </section>
    <!-- Select2 CSS --> 
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> 


<!-- Select2 JS --> 
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
    <script> 
        $('.slider_box').slick({
            slidesToShow: 4,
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
              breakpoint: 600,
              settings: {
                slidesToShow: 2,
                slidesToScroll: 2
              }
            }, 
          ]
       
        });
       
    </script>
    <script type="text/javascript">
         $("#country").select2();
         $("#statelist").select2();
        $("#citylist").select2();

        $('.country_Select').change(function() { 
            var country = $(this).val();
            var form_data = new FormData();
            form_data.append("country",country );
            form_data.append("_token", '{{ csrf_token() }}');
            $.ajax({        
                url:"{{ url('get_states') }}",
                type: "POST",
                data: form_data,    
                contentType: false,
                cache: false,
                processData: false,   
                success:function(data)
                {   
                    $('.state_Select').html(data)
                   // window.location.href = "{{ url('listing') }}";
                   // location.reload();
                }
            });

            
         });
            $('.state_Select').change(function() { 
                var state = $(this).val();
                var form_data = new FormData();
                form_data.append("state",state );
                form_data.append("_token", '{{ csrf_token() }}');  
                $.ajax({        
                url:"{{ url('get_cities') }}",
                type: "POST",
                data: form_data,    
                contentType: false,
                cache: false,
                processData: false,   
                success:function(data)
                {   
                    $('.city_Select').html(data)
                   // window.location.href = "{{ url('listing') }}";
                   // location.reload();
                }
            });
            })

            $('#with_a_location_services').change(function() {
            if(this.checked) {
                $('#search_location_services').val(this.checked);
            }else{
                $('#search_location_services').val('');
            }
                    
        });

            $('#come_to_me_services').change(function() {
                if(this.checked) {
                    $('#search_come_to_me_services').val(this.checked);
                }else{
                    $('#search_come_to_me_services').val('');
                }
                    
    });

    </script>

    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

                <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
                <script type="text/javascript">
                    $( function() {
                        var availableTags = <?php echo $var2; ?>;
                        // $( "#keywords" ).autocomplete({
                        //   source: availableTags
                        // });
                      } );
                </script>

</x-guest-layout>
