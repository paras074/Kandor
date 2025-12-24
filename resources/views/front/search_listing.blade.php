<x-guest-layout> 
    <script src="https://code.jquery.com/jquery-1.10.2.min.js" type="text/javascript"></script>


    <!--    For slick slider-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
   
    <div class="map_listserch_main listing_page relative">
        <img class="list_banner" width="100%" src="../assets/images/yoga.webp" alt="Image" /> 
    </div>
	
    <div class="map_list_section">
        <div class="container">
            <div class="row">
               
                
                  <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

                <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
               
                <div class="col-lg-12 col-md-12" >
                    <div class="list_inner_right">
                        <div class="cards">
                            <div class="row inrmap_row">
                                @if(count($userlist) > 0)
                                @foreach($userlist as $userview)
                               
                                <?php
                                 $services = \App\Models\Ad_service::join('user_services', 'user_services.service_id', '=', 'ad_services.id')->join('users', 'users.id', '=', 'user_services.user_id')->where('user_services.user_id',$userview->user_id)->get();

                                 $categories = \App\Models\Ad_category::join('user_categories', 'user_categories.category_id', '=', 'ad_categories.id')->join('users', 'users.id', '=', 'user_categories.user_id')->where('user_categories.user_id',$userview->user_id)->get();

                                ?>
                                <div class="col-lg-12 listing-card">
                                    <a class="clients_details" href="<?php echo url("/listing_detail/{$userview->id}");  ?>">
                                        <div class="card_profiles com_shadow">
										<div class="inner_card"> 


                                            <div class="list_profile_img">@if ($userview->profile_logo!='')<img class="client_pic" src="{{ url('/') }}/image/user_profile/{{ $userview->profile_logo}}" /> @else <img class="deflt_pic" src="{{ url('/') }}/image/no_logo.png" /> @endif</div>

                                            <div class="pro_details_cstm">
											<div class="name_rate">
                                                <h3 class="clients_name">{{ $userview->business_name }}</h3> 
                                                <div class="avg_star_rate">
                                                    <?php
                                                    $reviews=\App\Models\Partner_review::select('partner_reviews.*',
                                                        'users.firstname',
                                                        'users.lastname',
                                                        'users.email',
                                                    )
                                                    ->leftJoin('users', 'partner_reviews.user_id', '=', 'users.id')
                                                    ->where('partner_reviews.partner_id', '=', $userview->user_id)
                                                    ->get();
                                                $totalRating = 0;
                                                $totalCount = 0;
                                                $totalReview = 0;
                                                foreach ($reviews as $data) {
                                                    if($data['comment'] != '' && $data['comment'] != null){
                                                        $totalReview++;
                                                    }
                                                    $totalCount++;
                                                    $totalRating += $data['rating'];
                                                }   
                                                if($totalCount > 0){
                                                    $avg_rating = number_format(min(($totalRating / ($totalCount * 5) * 5), 5),2);
                                               
                                                ?>
                                                             
                                                            <i class="active fa fa-star" aria-hidden="true" style="color: <?= $avg_rating >=1 ? '#eab11f':'#ddd' ?>"></i>
                                                            <i class="active fa fa-star" aria-hidden="true" style="color: <?= $avg_rating >=2 ? '#eab11f':'#ddd' ?>"></i>
                                                            <i class="active fa fa-star" aria-hidden="true" style="color: <?= $avg_rating >=3 ? '#eab11f':'#ddd' ?>"></i>
                                                            <i class="active fa fa-star" aria-hidden="true" style="color: <?= $avg_rating >=4 ? '#eab11f':'#ddd' ?>"></i>
                                                            <i class="active fa fa-star" aria-hidden="true" style="color: <?= $avg_rating >=5 ? '#eab11f':'#ddd' ?>"></i> <span class="ratee">{{ round($avg_rating, 2) }} </span> <br>
                                                            <!-- <small style="color: #a7a7a7;">{{ $totalRating }} Ratings & {{ $totalReview }} Reviews</small> -->
                                                        <?php } ?>
                                                        </div>
                                                     </div>
                                                       <div class="content_des"> 
                                                        
                                                           <h4 class="clients_emails"><i class="fa fa-envelope" aria-hidden="true"></i> {{ $userview->email }}</h4>
                                                           <h4 class="clients_emails"><i class="fa fa-phone" aria-hidden="true"></i> {{ $userview->business_phone_number }}</h4>

                                                <span class="clients_addres"><i class="fa fa-map-marker" aria-hidden="true"></i><h4> {{ $userview->business_address}},{{$userview->postcode}}</h4></span>
                                               
                                                

                                                    </div> 
                                            </div>
											 <div class="second-child">
											 
											 @if(count($categories) > 0)
												 <span class="services_addres"></span>
											<span class="clients_category">  <?php 
                                                    foreach($categories as $category){ ?><p class="cate_list" style="background: <?php echo $category->cat_color;?>;">{{$category->category_name}}</p> <?php  }
                                                  ?></span> @endif
											 </div>
											
											</div>
                                            <?php if(count($services) > 0){ ?>
										<div class="services_category">
										<div class="col-md-10 first_child">
										 <span class="services_addres">Services</span>
										    <ul class="services_lists"> 
                                                 <?php 

                                                    foreach($services as $service){ ?>

                                                           <li>{{ $service->service_name}}</li>
                                                   <?php  }
                                                  ?>
                                             </ul>
											 </div>
											<div class="col-md-2">
											<div>
											<button class="see_btn">See business</button>
											</div>
											</div>
											
										</div>
                                    <?php } ?>
                                        </div>
									
                                    </a>
                                </div>
                                @endforeach
                                @else
                                <div class="notfoundDiv search-res">
									<p class="notfoundListing">No Record Found!</p>
								</div> 
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
     
</x-guest-layout>
        
         <script src="{{ url('/') }}/assets/js/alert.js" type="text/javascript"></script>


