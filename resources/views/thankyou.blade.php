<x-kandoruser-layout>
   <style>
      .booking-block {display:none;}
      .footer {padding:  0 !important; margin:  0 !important; }
   </style>

   <!-- Hero Section Begin -->
   <section class="thankyou_section partners_banner_sct">
      <div class="partner_captions">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-12">
                  <div class="wrapup_form">
                     <div class="formsect_inner new_heading">
                        @if($order_journey == 0)

                           <h2>Thank you for your purchase! 🎉</h2>
                           <p><a class="partner-nby" href = "{{url('/listing_detail')}}/{{$partner_id}}"> {{$partner_business_name}} </a> will be handling your order manually.</p>
                           <p>We’ve sent your contact details and order information to <a class="partner-nby" href = "{{url('/listing_detail')}}/{{$partner_id}}"> {{$partner_business_name}}</a>, and they will reach out to you shortly to complete your order.</p>
                           <p>You’ll hear from them soon!</p>
                           <p class="nxt_p">If you need any help, feel free to contact <a class="partner-nby" href = "{{url('/listing_detail')}}/{{$partner_id}}"> {{$partner_business_name}} </a> directly or our support team.</a></p>
                        
                        @endif

                        @if($order_journey == 1 && $discount_code != '')

                           <h2>Thank you for your purchase! 🎉</h2>
                           <p class="un-l">You’ve unlocked a special offer from <a class="partner-nby" href = "{{url('/listing_detail')}}/{{$partner_id}}"> {{$partner_business_name}} </a>.</p> 
                           <p>Here is your discount code: <b>{{$discount_code}}</b></p>
                           <!-- <p>Simply click the link below to redeem it on their website/app: <br> -->
                           <p>Click the link to redeem:
                              @if($partner_website)
                                 <a class="nby-click" href="<?php echo str_contains($partner_website, '://') ? $partner_website : 'https://'.$partner_website ?>" target="_blank" style="background:#ff284b;color:#fff;padding:4px 10px;border-radius:14px;font-size: 16px;font-weight:600;text-decoration:none;">Redeem</a>
                              @endif
                           </p>
                           <p>Make sure to use your code at checkout to remove any charges and enjoy your offer.</p>
                           <p class="nxt_p">If you need any help, feel free to reach out to <a class="partner-nby" href = "{{url('/listing_detail')}}/{{$partner_id}}"> {{$partner_business_name}} </a> customer support.</a></p>
                        
                        @endif
                        <!--<a href="{{ url('/customer/order_history')}}">Click here to continue</a>-->
                        <div class="thankyou_BtnDivs">
                           <a class="thankyou_busnesBtns" href="{{ url('/homenew')}}">
                           <span class="listtext">Search more experiences!</span> 
                           </a>
                           <a class="thankyou_busnesBtns_desh" href="{{ url('/customer/dashboard')}}">
                           <span class="listtext">Go to my dashboard</span>
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section class="nearby-new">
      <div class="container">
         <!---------------------Nearby Section--------------------------->
         <div class="card_sec_cstm thank_you_section">
            @if(count($userlist)>0)
            <div class="card_heading">
               <h2 class="oth-h">Other business nearby</h2>
            </div>
            @endif
            <!-- Card deck -->
            <div class="owl-slider cstm_slider">
               <div class="card-deck row owl-carousel" id="carousel2">
                  @if(count($userlist)>0)
                  @foreach($userlist as $newuser)
                  <?php
                     $totalRating = 0;
                     $totalCount = 0;
                     $totalReview = 0;
                     
                     
                     $reviews=\App\Models\Partner_review::select('partner_reviews.*',
                     	'users.firstname',
                     	'users.lastname',
                     	'users.email',
                     )
                     ->leftJoin('users', 'partner_reviews.user_id', '=', 'users.id')
                     ->leftJoin('business_profiles', 'partner_reviews.partner_id', '=', 'business_profiles.user_id')
                     ->where('partner_reviews.partner_id', '=', $newuser->user_id)
                     ->where('business_profiles.integrate_normal_review', '=', 1)
                     ->get();
                     
                     
                     
                     foreach ($reviews as $data) {
                     if($data['comment'] != '' && $data['comment'] != null){
                     	$totalReview++;
                     }
                     $totalCount++;
                     $totalRating += $data['rating'];
                     }   
                     
                     
                     ?>
                  <a href="<?php echo url("/listing_detail/{$newuser->id}");  ?>">
                     <div class="item">
                        <div class="nby_img_wrapper">
                           <div class="new_user_img">
                              @if ($newuser->profile_logo!='')<img class="nearb-th" src="{{ url('/') }}/image/user_profile/{{ $newuser->profile_logo}}" /> @else <img src="{{ url('/') }}/image/no_logo.png" /> @endif
                           </div>
                           <div  class="nby-content-wrap">
                              <span class="nby-spn">{{$newuser->business_name}}</span>
                              <p class="nby-p"> {{round($newuser->distance,2)}} mi away</p>
                           </div>
                        </div>
                     </div>
                  </a>
                  @endforeach
                  @endif
               </div>
            </div>
            <!-- Card deck -->
         </div>
      </div>
   </section>
</x-kandoruser-layout>
<script>
   $("#carousel2").owlCarousel({
     autoplay: false,
     rewind: true, /* use rewind if you don't want loop */
    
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
         items: 3
       },
   
       1024: {
         items: 4
       },
   
       1366: {
         items: 4
       }
     }
   });
</script>
