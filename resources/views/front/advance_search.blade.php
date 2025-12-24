<x-guest-layout>

    <style>
        .listing-card{
            margin: 15px 0 15px 0 !important;
        }

        .advance_search {
            margin-top: -28px;
            z-index: 1;
            position: relative;
            padding: 0 0 30px 0;
        }

        .advance_search input:hover,
        .advance_search input:focus {
            outline: none;
            box-shadow: none;
        }

        .input-box {
            position: relative;
            height: 76px;
            max-width: 900px;
            width: 100%;
            background: #fff;
            margin: 0 20px;
            border-radius: 8px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .input-box i,
        .input-box .button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }

        .input-box i {
            left: 26px;
            font-size: 18px;
            color: #a3a3a3;
        }

        .input-box input {
            height: 100%;
            width: 100%;
            outline: none;
            font-size: 18px;
            font-weight: 400;
            border: none;
            padding: 0 155px 0 65px;
            background-color: transparent;
        }

        .input-box .button {
            right: 20px;
            font-size: 16px;
            font-weight: 400;
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            background-color: #ecbd00;
            cursor: pointer;
        }

        .input-box .button.clicked {
            transform: translateY(-50%) scale(0.98);
        }

        .sear_text{
            font-size: 20px;
        }

        /* Responsive */
        @media screen and (max-width: 500px) {
            .input-box {
                height: 66px;
                margin: 0 8px;
            }

            .input-box i {
                left: 12px;
                font-size: 25px;
            }

            .input-box input {
                padding: 0 112px 0 50px;
            }

            .input-box .button {
                right: 12px;
                font-size: 14px;
                padding: 8px 18px;
            }
        }
    </style>

    <div class="map_listserch_main listing_page relative">
        <img class="list_banner" width="100%" src="../assets/images/yoga.webp" alt="Image">
    </div>

    <section class="advance_search">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="search_box">
                        <form action="{{route('advance_search')}}" method="POST">
                            @csrf
                            <div class="input-box m-auto">
                                <i class="fa fa-search"></i>
                                <input type="text" name="search_text" required placeholder="Search here..." value="<?php echo isset($searchQuery) && $searchQuery ? $searchQuery : '' ?>" />
                                <button class="button">Search</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (isset($searchQuery) && $searchQuery){ ?>
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h5 class="sear_text mb-3">Search results for: <?php echo $searchQuery ?></h5> 
                    </div>
                </div>
            </div>
        </section>
    <?php } ?>

    @if(isset($all_result))
    <section class="advance_search_results">
        <div class="container">
            <div class="row">
                @if(count($all_result) > 0)
                <div class="col-lg-12">
                    <div class="list_inner_right">
                        <div class="cards">
                            <div class="row">
                                @foreach($all_result as $userview)
                                    <?php
                                        $services = \App\Models\Ad_service::join('user_services', 'user_services.service_id', '=', 'ad_services.id')->join('users', 'users.id', '=', 'user_services.user_id')->where('user_services.user_id',$userview->id)->get();

                                        $categories = \App\Models\Ad_category::join('user_categories', 'user_categories.category_id', '=', 'ad_categories.id')->join('users', 'users.id', '=', 'user_categories.user_id')->where('user_categories.user_id',$userview->id)->get();
                                    ?>
                                    <div class="col-lg-6 listing-card">
                                        <a class="clients_details" href="<?php echo url("/listing_detail/{$userview->business_profile_id}");  ?>">
                                            <div class="card_profiles com_shadow">
                                                <div class="inner_card">
                                                    <div class="list_profile_img">
                                                        @if ($userview->profile_logo!='')
                                                            <img class="client_pic" src="{{ url('/') }}/image/user_profile/{{ $userview->profile_logo}}" /> 
                                                        @else 
                                                            <img class="deflt_pic" src="{{ url('/') }}/image/no_logo.png" /> 
                                                        @endif
                                                    </div>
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
                                                                    ->where('partner_reviews.partner_id', '=', $userview->id)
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
                                                                        <i class="active fa fa-star" aria-hidden="true" style="color: <?= $avg_rating >=5 ? '#eab11f':'#ddd' ?>"></i> 
                                                                        <span class="ratee">{{ round($avg_rating, 2) }} </span> <br>
                                                                        <!-- <small style="color: #a7a7a7;">{{ $totalRating }} Ratings & {{ $totalReview }} Reviews</small> -->
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                        <div class="content_des"> 
                                                            <h4 class="clients_emails"><i class="fa fa-envelope" aria-hidden="true"></i> {{ $userview->email }}</h4>
                                                            <h4 class="clients_emails"><i class="fa fa-phone" aria-hidden="true"></i> {{ $userview->business_phone_number }}</h4>
                                                            <span class="clients_addres">
                                                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                                                <h4> {{ $userview->business_address}},{{$userview->postcode}}</h4>
                                                            </span>
                                                        </div> 
                                                    </div>
                                                    <div class="second-child">
                                                        @if(count($categories) > 0)
                                                            <span class="services_addres"></span>
                                                            <span class="clients_category">  
                                                                <?php foreach($categories as $category){ ?>
                                                                    <p class="cate_list" style="background: <?php echo $category->cat_color;?>;">{{$category->category_name}}</p> 
                                                                <?php } ?>
                                                            </span> 
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="services_category">
                                                    <?php if(count($services) > 0){ ?>
                                                        <div class="col-md-12 col-sm-12 first_child">
                                                            <span class="services_addres">Services</span>
                                                            <ul class="services_lists">
                                                                <?php foreach($services as $service){ ?><li>{{ $service->service_name}}</li><?php } ?>
                                                            </ul>
                                                        </div>
                                                    <?php } ?>
                                                    <div class="col-md-4">
                                                        <div>
                                                            <button class="see_btn">See business</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="col-lg-12 text-center">
                    <h5 class="mb-4">No relevant results found. Please write some extra keywords to refine your search.</h5>
                </div>
                @endif  
            </div>
        </div>
    </section>
    @endif
</x-guest-layout>

@if(isset($all_result) && count($all_result) > 0)
<script>
    console.log(<?php print_r(json_encode($resultArray)) ?>)
</script>
@endif