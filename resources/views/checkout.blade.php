<?php
    $currentPath = $_SERVER['REQUEST_URI'];
    $checkout_type = '';
    if (strpos($currentPath, 'direct') !== false) {
        $checkout_type = 'direct';
    } else {
        $checkout_type = 'not_direct';
    }

    $main_class = '';
    if(isset($_SESSION['userinfo']['amount'])){
        if($_SESSION['userinfo']['amount'] == 0 || $_SESSION['userinfo']['amount'] == 0.0 || $_SESSION['userinfo']['amount'] == 0.00 || $_SESSION['userinfo']['amount'] == 00.00 || $_SESSION['userinfo']['amount'] == ""){
            if(isset($_SESSION['userinfo']['shipping_cost'])){
                if($_SESSION['userinfo']['shipping_cost'] == 0 || $_SESSION['userinfo']['shipping_cost'] == 0.0 || $_SESSION['userinfo']['shipping_cost'] == 0.00 || $_SESSION['userinfo']['shipping_cost'] == 00.00){
                    $main_class = 'not_show';
                }
            }
        }
    }
?>

<style>
    .booking-block{display:none}
    .footer{padding:0 !important;margin:0 !important}
    .not_show {visibility: hidden !important;height: 0 !important;padding: 0 !important;margin: 0 !important;max-height: 0 !important;}
    .not_show.mb-4 {margin: 0 !important;}
</style>

<x-kandoruser-layout>
	<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('paymentuser') }}
        </h2>
    </x-slot>
 
	<main class="main_checkout"> 
		<div class="cart_detail_cstm_sc">
            <div class="container">
                <div class="row">

                    <?php if($_SESSION['userinfo']){ ?>
                        <div class="col-xl-6 col-lg-6 col-md-6 pr_cstm"> 
                            <aside class="asidecart_paymnt" style="height: auto;">  
                                <article class="card_cart_payment booking_summery_div">
                                    <div class="carts_detail_info">
                                        <div class="tab-content">
                                            <div class="tab-pane fade show active" id="nav-tab-card">
                                                @foreach (['danger', 'success'] as $status)
                                                    @if(Session::has($status))
                                                        <p class="alert alert-{{$status}}">{{ Session::get($status) }}</p>
                                                    @endif
                                                @endforeach
												<h5 class="booking_title">Booking Summary</h5>
                                                <div class="form_group_cart">
                                                    <p class="namcstm">
                                                        <label class="sp_nam"><?php echo $_SESSION['userinfo']['business_name']; ?> </label>
                                                        <label  class="sp_nam">-</label>
                                                    </p>
                                                </div>
												<div class="form_group_cart">
													<div class="card new_cstm_dark">
														<img src="<?php echo $_SESSION['userinfo']['service_product_image'] ?>" class="card-img-top" alt="...">
														<div class="card-body ">
                                                            <div class="text-section">
                                                                <h5 class="card-title"><?php echo $_SESSION['userinfo']['service_name']; ?></h5>
                                                                <?php
                                                                    $is_subscription_enabled = 0;
                                                                    $subscription_interval = '';
                                                                    if($_SESSION['userinfo']['is_subscription'] != 0){ // subscription exist
                                                                        $is_subscription_enabled = 1;
                                                                        $subs = $_SESSION['userinfo']['is_subscription'];
                                                                        if($subs == 'monthly'){
                                                                            $subscription_interval = "Every Month";
                                                                        } else if($subs == 'days_28'){
                                                                            $subscription_interval = "Every 28 Days";
                                                                        } else if($subs == 'days_14'){
                                                                            $subscription_interval = "Every 14 Days";
                                                                        } else if($subs == 'days_7'){
                                                                            $subscription_interval = "Every 7 Days";
                                                                        }
                                                                    }
                                                                ?>
                                                                <div class="price_next_new">
                                                                    @if($main_class != '')
                                                                        <?php echo "Free"; ?>
                                                                    @else
                                                                        <?php echo '£'.$_SESSION['userinfo']['amount']; ?>
                                                                    @endif    
                                                                    <?php echo $is_subscription_enabled == 1 ? "<span class='subs_period'>(". $subscription_interval .")</span>" : "" ?>
                                                                </div>

                                                                <p class="card-text">
                                                                    <?php if($_SESSION['userinfo']['is_subscription'] != 0)  : ?>
                                                                        <span class="dts">Subscription Date: <?php echo date("d M, Y", strtotime($_SESSION['userinfo']["date"])); ?></span>
                                                                    <?php endif; ?>

                                                                    <?php
                                                                        if($_SESSION['userinfo']['service_status'] == 'true'){
                                                                            ?>
                                                                            <?php if($_SESSION['userinfo']['is_subscription'] == 0)  : ?>
                                                                                <span class="dts">Date: <?php echo  date("d M, Y", strtotime($_SESSION['userinfo']["date"])); ?></span>
                                                                            <?php endif; ?>

                                                                            <?php if($_SESSION['userinfo']["start_time"] != '') : ?>
                                                                                <span class="dtps">Time: <?php echo $_SESSION['userinfo']["start_time"].' - '.$_SESSION['userinfo']["end_time"]; ?></span>
                                                                            <?php endif; ?>
                                                                        <?php
                                                                        }else{
                                                                            ?>
                                                                            <?php if($_SESSION['userinfo']['is_subscription'] == 0)  : ?>
                                                                                <span class="dts">Date: <?php echo  date("d M, Y", strtotime($_SESSION['userinfo']["date"])); ?></span>
                                                                            <?php endif; ?>
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                </p>
                                                            </div>
														</div>
												    </div>
											    </div>
											  

                                               <!-- <div class="form_group_cart">
                                                    <p class="namcstm">
                                                        <label class="sp_nam"><?php // echo $_SESSION['userinfo']['is_subscription'] != 0 ? "Subscription For: " : "Booking For: " ?> </label>
                                                        <span><?php // echo $_SESSION['userinfo']['service_name']; ?></span>
                                                    </p>
                                                </div>-->

                                                <?php if($_SESSION['userinfo']['is_subscription'] != 0)  : ?>
                                                    <!-- <div class="form_group_cart">
                                                        <p class="namcstm">
                                                            <label class="sp_nam">Subscription Date:</label>
                                                            <span><?php // echo  date("d M, Y", strtotime($_SESSION['userinfo']["date"])); ?></span>
                                                        </p>
                                                    </div> -->
                                                <?php endif; ?>

                                                <?php
                                                    if($_SESSION['userinfo']['service_status'] == 'true'){
                                                        ?>
                                                        <?php if($_SESSION['userinfo']["start_time"] != '') : ?>
                                                            <!-- <div class="form_group_cart">
                                                                <p class="namcstm">
                                                                    <label class="sp_nam">Time Slot: </label>
                                                                    <span class="time_show"><?php // echo $_SESSION['userinfo']["start_time"].' - '.$_SESSION['userinfo']["end_time"]; ?></span>
                                                                </p>
                                                            </div> -->
                                                        <?php endif; ?>

                                                        <?php if($_SESSION['userinfo']['is_subscription'] == 0)  : ?>
                                                            <!-- <div class="form_group_cart">
                                                                <p class="namcstm">
                                                                    <label class="sp_nam">Date: </label>
                                                                    <span><?php // echo  date("d M, Y", strtotime($_SESSION['userinfo']["date"])); ?> </span>
                                                                </p>
                                                            </div> -->
                                                        <?php endif; ?>
                                                    <?php
                                                    }
                                                ?>

                                                <div class="cart_form_group">
                                                    <div class="row">
                                                        <?php
                                                            if($_SESSION['userinfo']['service_status'] == 'true'){
                                                            ?>
                                                                <?php if($_SESSION['userinfo']['day'] != '') : ?>
                                                                    <div class="col-sm-12">
                                                                        <div class="form_cart">
                                                                            <p class="namcstm">
                                                                                <label class="sp_nam">Day: </label>
                                                                                <span><?php echo $_SESSION['userinfo']['day']; ?></span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>   
                                                            <?php
                                                            }
                                                        ?>
                                                        <div class="col-sm-12">
                                                            <div class="form_cart">
                                                                <p class="namcstm">
                                                                    <label class="sp_nam"><?php echo $_SESSION['userinfo']['is_subscription'] != 0 ? "Subscription Price: " : "Price: " ?>  </label>

                                                                    <?php
                                                                        $is_subscription_enabled = 0;
                                                                        $subscription_interval = '';
                                                                        if($_SESSION['userinfo']['is_subscription'] != 0){ // subscription exist
                                                                            $is_subscription_enabled = 1;
                                                                            $subs = $_SESSION['userinfo']['is_subscription'];
                                                                            if($subs == 'monthly'){
                                                                                $subscription_interval = "Every Month";
                                                                            } else if($subs == 'days_28'){
                                                                                $subscription_interval = "Every 28 Days";
                                                                            } else if($subs == 'days_14'){
                                                                                $subscription_interval = "Every 14 Days";
                                                                            } else if($subs == 'days_7'){
                                                                                $subscription_interval = "Every 7 Days";
                                                                            }
                                                                        }
                                                                    ?>

                                                                    <span class="gbp_show">
                                                                        @if($main_class != '')
                                                                            Free
                                                                        @else
                                                                            <?php echo '£'.$_SESSION['userinfo']['amount']; ?> 
                                                                        @endif
                                                                    </span>
                                                                </p>
                                                            </div>

                                                            <?php if(isset($_SESSION['userinfo']['shipping_cost']) && $_SESSION['userinfo']['shipping_cost'] > 0) : ?>
                                                                <div class="form_cart">
                                                                    <p class="namcstm">
                                                                        <label class="sp_nam">Shipping Cost: </label>
                                                                        <span class="gbp_show">
                                                                            <?php echo '£'.$_SESSION['userinfo']['shipping_cost']; ?> 
                                                                        </span>
                                                                    </p>
                                                                </div>

                                                                <div class="form_cart">
                                                                    <p class="namcstm">
                                                                        <label class="sp_nam">Total: </label>
                                                                        <span class="gbp_show">
                                                                            <?php echo '£'.$_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']; ?> 
                                                                        </span>
                                                                    </p>
                                                                </div>
                                                            <?php endif ; ?>
                                                        </div>
                                                    </div>
                                                </div>

                                                <?php
                                                    $usercategory = \App\Models\Business_profile::where('user_id',$_SESSION['userinfo']['user_id'])->first();
                                                    $get_service_name = $_SESSION['userinfo']['service_name'];
                                                    $service_categories_unserialize = unserialize($usercategory->service_categories);
                                                    $service_type = null;
                                                    foreach ($service_categories_unserialize as $service_category) {
                                                        if ($service_category['name'] === $get_service_name) {
                                                            $service_type = $service_category['service_type'];
                                                            break;
                                                        }
                                                    }
                                                    if ($service_type !== null) {
                                                        $service_type = $service_type ;
                                                    } else {
                                                        $service_type = null;
                                                    }
                                                    // echo $service_type;
                                                ?>

                                                <?php 
                                                    if($service_type == "option1"){
                                                        echo '<input  id="online__services" name="online__services"  type="hidden" value="option1" >';
                                                    }elseif($service_type == "option2"){                                    
                                                        echo '<input  id="online__services" name="online__services"  type="hidden" value="option2" >';
                                                    }elseif($service_type == "option3"){                                    
                                                        echo '<input  id="online__services" name="online__services"  type="hidden" value="option3" >';
                                                    }elseif($service_type == "option4"){                                    
                                                        echo '<input  id="online__services" name="online__services"  type="hidden" value="option4" >';
                                                    }
                                                    // $service_type = "option2";
                                                    if( $service_type == "option2" || ( $service_type == "option4" && $_SESSION['userinfo']['product_form'] == "physical" ) ){ // option 2 is mobile services or option 4 is product 
                                                ?>

                                              
                                                    <div class="row checkout_address">
                                                        <div class="col-lg-12">
														<h5 class="delivery_title">Delivery Address</h5>
                                                            <div class="mb-3">
                                                                <?php if($service_type == "option4" && $_SESSION['userinfo']['product_form'] == "physical") : ?>
                                                                    <label for="checkout_address" class="form-label">Enter your shipping address <span>*</span></label>
                                                                <?php endif; ?>   

                                                                <?php if($service_type == "option2") : ?>
                                                                    <label for="checkout_address" class="form-label">Enter the address where you would like the service to take place <span>*</span></label>
                                                                <?php endif; ?>

                                                                <div class="row">

                                                                    <div class="col-lg-12 my-2">
                                                                        <label class="form_label_Cstm" for="Name_customer">Your Name *</label>
                                                                        <input type="text" id="Name_customer" name="name_customer" class="form_control_cstm block mt-1 w-full" placeholder="" value="{{ isset(Auth::user()->firstname) && Auth::user()->firstname != '' ? Auth::user()->firstname : '' }} {{ isset(Auth::user()->lastname) && Auth::user()->lastname != '' ? Auth::user()->lastname : '' }}" /> 
                                                                        <p class="Name_error_customer text-danger m-0 ps-2" id="Name_error_customer"></p>
                                                                    </div>

                                                                    <div class="col-lg-12 my-2">
                                                                        <label class="form_label_Cstm" for="Email_customer">Email *</label>
                                                                        <input type="email" id="Email_customer" name="email_customer" class="form_control_cstm block mt-1 w-full" placeholder="" value="{{ isset(Auth::user()->email) && Auth::user()->email != '' ? Auth::user()->email : '' }}" /> 
                                                                        <p class="Email_error_customer text-danger m-0 ps-2" id="Email_error_customer"></p>
                                                                    </div>

                                                                    <div class="col-lg-12 my-2">
                                                                        <label class="form_label_Cstm" for="Phone_customer">Phone *</label>
                                                                        <input type="text" id="Phone_customer" name="phone_customer" class="form_control_cstm block mt-1 w-full" placeholder="" value="{{ isset(Auth::user()->business_phone_number) && Auth::user()->business_phone_number != '' ? Auth::user()->business_phone_number : '' }}" /> 
                                                                        <p class="Phone_error_customer text-danger m-0 ps-2" id="Phone_error_customer"></p>
                                                                    </div>

                                                                    <div class="col-lg-6 my-2">
                                                                        <label class="form_label_Cstm" for="Postcode_customer">Postcode *</label>
                                                                        <input type="text" id="Postcode_customer" class="form_control_cstm block mt-1 w-full" placeholder="" name="postcode_customer"  />
                                                                        <p class="Postcode_error_customer text-danger m-0 ps-2" id="Postcode_error_customer"></p>
                                                                    </div>

                                                                    <div class="col-lg-6 my-2">
                                                                        <label class="form_label_Cstm" for="City_customer">City *</label>
                                                                        <input type="text" id="City_customer" class="form_control_cstm block mt-1 w-full" placeholder="" name="city_customer"  /> 
                                                                        <p class="City_error_customer text-danger m-0 ps-2" id="City_error_customer"></p>
                                                                    </div>

                                                                    <div class="col-lg-12 my-2">
                                                                        <label class="form_label_Cstm" for="Address_customer">Address *</label>
                                                                        <input type="text" id="Address_customer" class="form_control_cstm block mt-1 w-full" placeholder="" name="address_customer"  /> 
                                                                        <p class="Address_error_customer text-danger m-0 ps-2" id="Address_error_customer"></p>
                                                                    </div>

                                                                    <div class="col-lg-12 my-2">
                                                                        <label class="form_label_Cstm" for="Country_customer">Country *</label>
                                                                        <input type="text" id="Country_customer" class="form_control_cstm block mt-1 w-full" placeholder="" name="country_customer"  />
                                                                        <p class="Country_error_customer text-danger m-0 ps-2" id="Country_error_customer"></p> 
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    
                                                    <?php if($service_type == "option4" && $_SESSION['userinfo']['product_form'] == "physical") : ?>
                                                        <h5 class="delivery_title">Postage & Delivery</h5>
														    <div class="new-post-d">
                                                                <div class="accordion-item">												
                                                                    <div id="collapseThree" class="accordion-collapse collapse show" aria-labelledby="headingThree" data-bs-parent="#accordionExample" style="">
                                                                        <div class="accordion-body">
                                                                            <div class="s-r-block">
                                                                                <div class="shipping-block c-bb">
                                                                                    <div class="s-r-icon">
                                                                                        <img src="{{url('/')}}/assets/Kandor_images/calendar.svg" alt="calendar">
                                                                                    </div>
                                                                                    <div class="s-r-time">
                                                                                        <label> Delivery Time</label>
                                                                                        <p>
                                                                                            @if(isset($_SESSION['userinfo']['shipping_minimum_days']) && $_SESSION['userinfo']['shipping_minimum_days'] != '')
                                                                                                {{$_SESSION['userinfo']['shipping_minimum_days']}}
                                                                                            @endif

                                                                                            @if(isset($_SESSION['userinfo']['shipping_maximum_days']) && $_SESSION['userinfo']['shipping_maximum_days'] != '')
                                                                                                - {{$_SESSION['userinfo']['shipping_maximum_days']}}
                                                                                            @endif
                                                                                            
                                                                                            Working Days
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="Estimated-block c-bb">
                                                                                    <div class="s-r-icon">
                                                                                        <img src="{{url('assets/Kandor_images/truck.svg')}}" alt="truck">
                                                                                    </div>
                                                                                    <div class="s-r-time">
                                                                                        <label>Estimated Arrival</label>
                                                                                        <p>
                                                                                            @if(isset($_SESSION['userinfo']['shipping_minimum_days']) && $_SESSION['userinfo']['shipping_minimum_days'] != '')
                                                                                                {{ date('d M', strtotime('+' . $_SESSION['userinfo']['shipping_minimum_days'] . ' days', time())) }}
                                                                                            @endif 

                                                                                            @if(isset($_SESSION['userinfo']['shipping_maximum_days']) && $_SESSION['userinfo']['shipping_maximum_days'] != '')
                                                                                                - {{ date('d M', strtotime('+' . $_SESSION['userinfo']['shipping_maximum_days'] . ' days', time())) }}
                                                                                            @endif 
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
															</div>
														
                                                        <!--<div class="adcard-section" style="height: auto;">
                                                            <div class="ad-dft" >
                                                                <h5 class="ad_title">Address</h5>
                                                                <span class="btn-ads">99 cambridge street, London, SW1V 4PR</span>
                                                            </div>
                                                            <article class="card_pay_cart">
                                                                <div class="card_body_ad_cart">
                                                                    <div class="tab-content">
                                                                        <div class="tab-pane fade show active" id="nav-tab-card">
                                                                        <label class="shipping-option">
                                                                            <div class="nt-rad">
                                                                                <input type="radio" name="shipping" value="royal-mail">
                                                                                    <div class="shipping-details">
                                                                                        <span>Royal Mail - 7-10 Days</span>
                                                                                    </div>
                                                                                </div>
                                                                                <span class="shipping-price">Free</span>
                                                                            </label>
                                                                            
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </article>
                                                        </div>-->

                                                    <?php endif; ?>    


                                                <?php } ?>
                                                    
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </aside>  
                        </div>
                    <?php } ?>

                    <div class="col-xl-6 col-lg-6 col-md-6 pl_cstm">
                        
                        <style>
                            section.payment_type_top{
                                height: auto;
                                display: flex;
                                align-items: center;
                                gap: 20px;
                            }
                            .payment_type_top .tile{
                                height: 116px;
                                width: 150px;
                                position: relative;
                            }
                            .payment_type_top input[type="checkbox"]{
                                -webkit-appearance: none;
                                position: relative;
                                height: 100%;
                                width: 100%;
                                background-color: #ffffff;
                                border-radius: 10px;
                                cursor: pointer;
                                border: 3px solid #eeeeee;
                                outline: none;
                            }
                            .payment_type_top input[type="checkbox"]:after{
                                position: absolute;
                                font-family: "Font Awesome 5 Free";
                                font-weight: 400;
                                content: "\f111";
                                font-size: 22px;
                                top: 10px;
                                left: 10px;
                                color: #e2e6f3;
                            }
                            .payment_type_top input[type="checkbox"]:checked{
                                border: 3px solid #9146fa;
                                background-color: #f6f6f6;
                            }
                            .payment_type_top input[type="checkbox"]:checked:after{
                                font-weight: 900;
                                content: "\f058";
                                color: #9146fa;
                            }
                            .payment_type_top label{
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                justify-content: center;
                                gap: 20px;
                                height: 80%;
                                width: 100%;
                                position: absolute;
                                bottom: 0;
                                cursor: pointer;
                            }
                            .payment_type_top label .fa{
                                font-size: 32px;
                                color: #2c2c51;
                            }
                            .payment_type_top label h6{
                                font-family: "Poppins",sans-serif;
                                font-size: 15px;
                                font-weight: 400;
                                color: #7b7b93;
                            }
                            @media screen and (max-width: 767px) {
                                .payment_type_top {
                                    margin-top: 10px;
                                }
                                .payment_type_top label .fa {
                                    font-size: 22px;
                                    color: #2c2c51;
                                }
                                .payment_type_top_heading{
                                    margin-top: 30px;
                                }
                            }
                        </style>

                        <h5 class="payment_type_top_heading {{$main_class}}"><b>Choose Payment Method</b></h5>
                        <section class="payment_type_top mb-4 {{$main_class}}">
                            <?php if(!empty($user_company)) : ?>
                                <div class="tile" id="wallet_type_box">
                                    <input type="checkbox" name="payment_method_type" id="wallet_type">
                                    <label for="wallet_type">
                                        <i class="fa fa-wallet"></i>
                                        <h6>Wallet</h6>
                                    </label>
                                </div>
                            <?php endif ; ?>
                            <div class="tile" id="card_type_box">
                                <input type="checkbox" name="payment_method_type" id="card_type" class="checkboxCardCheckBox">
                                <label for="card_type">
                                    <i class="fa fa-credit-card-alt"></i>
                                    <h6>Card</h6>
                                </label>
                            </div>
                            <div class="tile" id="apple_pay_type_box" style="display:none;">
                                <input type="checkbox" name="payment_method_type" id="apple_pay_type">
                                <label for="apple_pay_type">
                                    <i class="fa fa-apple"></i>
                                    <h6>Apple Pay</h6>
                                </label>
                            </div>
                        </section>
                               

                        <?php 
                            // $amt = abs(round($wallet_amt-$_SESSION['userinfo']['amount'], 2));
                            $amt = round($wallet_amt-($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']), 2);
                            if($amt > 0){
                                $card_amt = 0;
                                $remain = $amt;
                            }else{
                                $card_amt = $amt;
                                $remain = 0;
                            } 
                            $wallet_deduction = abs(round(($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost'])-abs($card_amt), 2));
                            $also_wallet = 0; 

                            if(!empty($user_company)){
                                $also_wallet = 1;    
                            ?>

							    <aside class="paymnt_cart_detail_top company_wallet shownDiv" id="" style="height: auto;">
                                    <?php 
                                    if(!empty($user_company)){ 
                                        if($user_company->company_credit_type != 'company_balance'){ ?>
                                            <div class="wallet_main">
                                                <label class="sp_waltnam">Wallet Balance: </label>
                                                <p class="wallet_p">£{{ $wallet_amt }} </p>
                                            </div>
                                        <?php } else { ?>
                                    <?php } } ?>	                                 
                                </aside>

                                <aside class="paymnt_cart_detail company_wallet shownDiv" id="" style="height: auto;">

                                    <div class="shownDivf">

                                        <div class="form_group_cart {{$main_class}}">
                                            <p class="namcstm">
                                                <label class="sp_nam">Amount: </label>
                                                <span class="gbp_show">£<?php echo $_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']; ?></span>
                                            </p>
                                        </div>
                                    
                                        <?php if(!empty($user_company)){ if($user_company->company_credit_type != 'company_balance'){ ?>
                                            <div class="cart_form_group {{$main_class}}">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form_group_cart">
                                                            <p class="namcstm">
                                                                <label class="sp_nam">Amount In Wallet: </label>
                                                                <?php if(!empty($user_company)){ if($user_company->company_credit_type != 'company_balance'){ ?>
                                                                    <span class="gbp_show">£{{ $wallet_amt }}</span>
                                                                <?php } } ?>     
                                                            </p>
                                                        </div>
                                                        <div class="form_group_cart">
                                                            <p class="namcstm">
                                                                <label class="sp_nam">Remaining Balance: </label>
                                                                <span class="gbp_show">£{{abs($remain)}}</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } } ?>

                                        <div class="form_cart {{$main_class}}">
                                            <p class="namcstm">
                                                <label class="sp_nam">Remaining To Be Paid: </label>
                                                <span class="gbp_show">£{{abs($card_amt)}}</span>
                                            </p>
                                        </div>

                                        <!-- ============== if the order is of subscription type then save and validate the card first ============== -->
                                        <?php if($_SESSION['userinfo']['is_subscription'] != 0) : ?>
                                            <article class="card_pay_cart sub_card_save subs_type_card">
                                                <p class="saved__text text-center text-danger">Please fill the card details for this subscription</p>
                                                <div class="card_body_cart p-0">
                                                    <div class="tab-content">
                                                        <div class="tab-pane fade show active" id="nav-tab-card_sub_card_save">
                                                            <form role="form" method="POST" id="paymentForm_sub_card_save" action="#">
                                                                @csrf
                                                                <div class="formcart_detail">
                                                                    <p class="mb-3 text-danger" id="stripe_token_error_sub_card_save"></p>
                                                                    <input type='hidden' name='stripeToken_sub_card_save' id='stripe-token-id_sub_card_save'>
                                                                    <label for="username">Full name (on the card)</label>
                                                                    <input type="text" class="form-control fullName_sub_card_save" name="fullName_sub_card_save" placeholder="Full Name" value="<?php echo isset($cart_detail->card_name) && $cart_detail->card_name != '' ? $cart_detail->card_name : '' ?>" style="pointer-events: <?php echo isset($cart_detail->card_name) && $cart_detail->card_name != '' ? 'none' : 'auto' ?>">
                                                                </div>

                                                                <div class="detailcart_form">
                                                                    <div class="row">
                                                                        <div class="col-lg-6 col-md-12">
                                                                            <div class="cart_group">
																				<div class="formcart_detail">
																					<label for="cardNumber">Card number</label>
																					<div class="card_section">
																						<div class="newuiyt">
																							<input type="text" class="form-control cardNumber_sub_card_save" name="cardNumber_sub_card_save" id="cardNumber_sub_card_save" placeholder="Card Number" value="<?php echo isset($cart_detail->card_number) && $cart_detail->card_number != '' ? $cart_detail->card_number : '' ?>" style="pointer-events: <?php echo isset($cart_detail->card_number) && $cart_detail->card_number != '' ? 'none' : 'auto' ?>">
																						</div>
																					</div>
																				</div>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        <div class="col-lg-6 col-md-12">
                                                                            <div class="new-pay-subs">
                                                                                <div class="row">
                                                                                    <div class="col-md-12 col-sm-12">
                                                                                        <div class="cart_group">
                                                                                            <label><span class="hidden-xs">Expiration</span></label>
                                                                                            <div class="year_month_sub_card_save" style="display:flex;">
                                                                                                <div class="year-class">
                                                                                                    <select class="form-control" name="month_sub_card_save" id="card__month_sub_card_save" style="pointer-events: <?php echo isset($cart_detail->exp_month) && $cart_detail->exp_month != '' ? 'none' : 'auto' ?>">
                                                                                                        <option value="">MM</option>
                                                                                                        @foreach(range(1, 12) as $month)
                                                                                                            <option <?php echo isset($cart_detail->exp_month) && $cart_detail->exp_month == $month ? 'selected' : '' ?> value="{{$month}}">{{$month}}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                                <div class="year-class">
                                                                                                    <select class="form-control" name="year_sub_card_save" id="card__year_sub_card_save" style="pointer-events: <?php echo isset($cart_detail->exp_year) && $cart_detail->exp_year != '' ? 'none' : 'auto' ?>">
                                                                                                        <option value="">YYYY</option>
                                                                                                        @foreach(range(date('Y'), date('Y') + 10) as $year)
                                                                                                            <option <?php echo isset($cart_detail->exp_year) && $cart_detail->exp_year == $year ? 'selected' : '' ?> value="{{$year}}">{{$year}}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                                <div class="cvvv">
                                                                                                    <input id="uk_cvv_sub_card_save" type="text" class="form-control cvv" placeholder="CVV" name="cvv_sub_card_save" value="<?php echo isset($cart_detail->cvv) && $cart_detail->cvv != '' ? $cart_detail->cvv : '' ?>" style="pointer-events: <?php echo isset($cart_detail->cvv) && $cart_detail->cvv != '' ? 'none' : 'auto' ?>">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
																			</div>
                                                                        </div>
                                                                        
                                                                    </div>
                                                                </div> 
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </article>
                                        <?php endif; ?>    
				                        <!-- ======================================================================================================= -->

                                        <div class="pay_action_new">
                                            <div class="cart_form_group">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form_cart mt-3" id="wallet__action">
                                                            <p class="namcstmm">
                                                                <!--<label class="sp_nam" id="pay_now_wallet" >Action : </label>-->
                                                                <?php
                                                                    $wallet_deduction = abs(round(($_SESSION['userinfo']['amount']+ $_SESSION['userinfo']['shipping_cost'])-abs($card_amt), 2));
                                                                ?>
                                                                <span class="time_show" id="pay_now_wallet2">
                                                                    <button class="btn btn-paycstm pay_btn">@if($main_class != '') Order Now (Free) @else Pay @endif</button>
                                                                    <div id="loader" style="display: none;">Loading...</div>
                                                                </span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <p class="text-success text-center card_validate_success m-0"></p>
                                        </div>
                                        
                                    </div>  

                                </aside>

                        <?php } ?>

                        <aside class="paymnt_cart_detail carditcard-section mt-3" id="card_payment" style="display: none; height: auto;">

						    <div class="payment-dft">
							    <h5 class="paym_title">Pay With <span class="payment_type_text_final">Card</span></h5>
							</div>

                            <article class="card_pay_cart">
                                <div class="card_body_cart">
                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="nav-tab-card">
										  
                                            <form role="form" method="POST" id="paymentForm" action="{{ url('/cardpayment')}}">
                                                @csrf
                                                <input type="hidden" name="supplier_id" value="<?php echo $_SESSION['userinfo']['user_id']; ?>">
                                                <?php
                                                    if($service_type == "option1"){
                                                        echo '<input  id="online__services" name="online__services"  type="hidden" value="option1" >';
                                                    }elseif($service_type == "option2"){                                    
                                                        echo '<input  id="online__services" name="online__services"  type="hidden" value="option2" >';
                                                    }elseif($service_type == "option3"){                                    
                                                        echo '<input  id="online__services" name="online__services"  type="hidden" value="option3" >';
                                                    }elseif($service_type == "option4"){                                    
                                                        echo '<input  id="online__services" name="online__services"  type="hidden" value="option4" >';
                                                    }
                                                ?>
                                                <input type="hidden" name="service_day" id="service_day" value="<?php echo $_SESSION['userinfo']['day']; ?>">
                                                <input type="hidden" name="service_status" id="service_status" value="<?php echo $_SESSION['userinfo']['service_status']; ?>">
                                                <input type="hidden" name="service_start_slot" id="service_start_slot" value="<?php echo $_SESSION['userinfo']["start_time"]; ?>">
                                                <input type="hidden" name="service_end_slot" id="service_end_slot" value="<?php echo $_SESSION['userinfo']['end_time']; ?>">
                                                <input type="hidden" id="amount_pay" name="amount_pay" value="<?php echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?>">
                                                <input type="hidden" id="amount_wallet" name="amount_wallet" value="0">
                                                <input type="hidden" id="checked_or_not" name="checked_or_not" value="notchecked">
                                                <input type="hidden" name="slot_id2" id="slot_id2" value="<?php echo $_SESSION['userinfo']['slot_id']; ?>">
                                                <input type="hidden" name="service_name2" id="service_name2" value="<?php echo $_SESSION['userinfo']['service_name']; ?>">
                                                <input type="hidden" name="duration" id="duration" value="<?php echo $_SESSION['userinfo']['duration']; ?>">
                                                <input type="hidden" name="bookeddate" id="bookeddate" value="<?php echo $_SESSION['userinfo']['date']; ?>">
                                                <input type="hidden" name="company_credit_type" id="company_credit_type" value="<?php if(!empty($user_company)){echo $user_company->company_credit_type;} ?>">
                                                <input type="hidden" name="company_id" id="company_id" value="<?php if(!empty($user_company)){ echo $user_company->id; }?>">
                                                <input type="hidden" name="currency" id="currency" value="<?php echo '£'; ?>">
                                                <input type="hidden" name="is_subscription" id="is_subscription" value="<?php echo $_SESSION['userinfo']['is_subscription']; ?>">
                                                <input type="hidden" name="product_form" id="product_form" value="<?php echo $_SESSION['userinfo']['product_form']; ?>">
                                                <input type="hidden" name="shipping_cost" id="shipping_cost" value="<?php echo $_SESSION['userinfo']['shipping_cost']; ?>">
                                                <input type="hidden" name="order_journey" id="order_journey" value="<?php echo $_SESSION['userinfo']['order_journey']; ?>">
                                                <input type="hidden" name="r_url" id="r_url" value="<?php echo $_SESSION['userinfo']['r_url']; ?>">

                                                <input type="hidden" name="partner_perc" id="partner_perc" value="<?php echo $_SESSION['userinfo']['partner_perc']; ?>">
                                                <input type="hidden" name="boco_perc" id="boco_perc" value="<?php echo $_SESSION['userinfo']['boco_perc']; ?>">
                                                <input type="hidden" name="partner_amount" id="partner_amount" value="<?php echo $_SESSION['userinfo']['partner_amount']; ?>">
                                                <input type="hidden" name="bocoflex_amount" id="bocoflex_amount" value="<?php echo $_SESSION['userinfo']['bocoflex_amount']; ?>">
                                                <input type="hidden" name="product_service_key" id="product_service_key" value="<?php echo $_SESSION['userinfo']['product_service_key']; ?>">

                                                <input type="hidden" name="rec" id="rec" value="<?php echo $_SESSION['userinfo']['rec']; ?>">
                                                <input type="hidden" name="def_rec" id="def_rec" value="<?php echo $_SESSION['userinfo']['def_rec']; ?>">
                                                <input type="hidden" name="pil" id="pil" value="<?php echo $_SESSION['userinfo']['pil']; ?>">
                                                <input type="hidden" name="mo" id="mo" value="<?php echo $_SESSION['userinfo']['mo']; ?>">

                                                <input type="hidden" name="multi_location_postcode" id="multi_location_postcode" value="<?php echo $_SESSION['userinfo']['multi_location_postcode']; ?>">
                                                <input type="hidden" name="multi_location_address" id="multi_location_address" value="<?php echo $_SESSION['userinfo']['multi_location_address']; ?>">
                                                <input type="hidden" name="checkout_address_card" id="checkout_address_card" value="0">
                                                <input type="hidden" name="checkout_type" id="checkout_type" value="<?php echo $checkout_type ?>">
                                                <input type="hidden" name="final_mode_name" id="final_mode_name" value="">

                                                <div class="card-img-list input-group-append card_main_section card_final_section">
                                                    <span class="card-displaycomp">Credit Card</span>

                                                    <div class="card-pay-sec">
                                                        <span class="input-group-text text-muted">
                                                            <div class="rot-one">
                                                                <!-- <input type="radio" name="apple-card" value="apple-card" disabled> -->
                                                                <img src="{{ url('/') }}/assets/Kandor_images/visa.webp" class="card-pay-new" />
                                                            </div>	
                                                            <div class="rot-one">
                                                                <!-- <input type="radio" name="apple-card" value="apple-card" disabled> -->
                                                                <img src="{{ url('/') }}/assets/Kandor_images/mastercard.webp" class="card-pay-new" />
                                                            </div>
                                                            <div class="rot-one">
                                                                <!-- <input type="radio" name="apple-card" value="apple-card" disabled> -->
                                                                <img src="{{ url('/') }}/assets/Kandor_images/AX.webp" class="card-pay-new" />
                                                            </div>	
                                                        </span>

                                                        <div class="card_field_showing">
                                                            <div class="formcart_detail mb-3">
                                                                <p class="mb-3 text-danger" id="stripe_token_error"></p>
                                                                <input type='hidden' name='stripeToken' id='stripe-token-id'>
                                                                <label for="username">Full name (on the card)</label>
                                                                <input type="text" class="form-control fullName" name="fullName" placeholder="Full Name">
                                                            </div>
            
                                                            <div class="card-bts mb-3">
                                                                <div class="rows_cstms"> 

                                                                    <!-- ================ from stripe start ================ -->
                                                                    <div id="card-element"></div>
                                                                    <!-- ================ from stripe end ================ -->

                                                                    <!-- ================ mannual card fields start ================ -->

                                                                    <!-- <div class="col-lg-6 col-md-12">
                                                                        <div class="formcart_detail">
                                                                            <label for="cardNumber">Card number</label>
                                                                            <div class="card_section">
                                                                                <div class="">
                                                                                    <input type="text" class="form-control cardNumber" name="cardNumber" id="cardNumber" placeholder="Card Number">
                                                                                </div>
            
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-6 col-md-12">
                                                                        <div class="detailcart_form">
                                                                            <div class="row m-0">
                                                                                <div class="col-md-12 col-sm-12 p-0">
                                                                                    <div class="cart_group">
                                                                                        <label><span class="hidden-xs">Expiration</span> </label>
                                                                                        <div class="year_month left-card-ymc">
                                                                                            <div class="year-class">
                                                                                                <select class="form-control" name="month" id="card__month">
                                                                                                    <option value="">MM</option>
                                                                                                    @foreach(range(1, 12) as $month)
                                                                                                        <option value="{{$month}}">{{$month}}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                            <div class="year-class">
                                                                                                <select class="form-control" name="year" id="card__year">
                                                                                                    <option value="">YYYY</option>
                                                                                                    @foreach(range(date('Y'), date('Y') + 10) as $year)
                                                                                                        <option value="{{$year}}">{{$year}}</option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </div>
                                                                                            <div class="cvvv-class">
                                                                                                <div class="cart_group">
                                                                                                    <input  id="uk_cvv" type="text" class="form-control cvv" placeholder="CVV" name="cvv">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>  -->

                                                                    <!-- ================ mannual card fields end ================ -->

                                                                </div>
                                                            </div>
            


                                                            <!-- <div class="formcart_detail savecard">
                                                                <label for="cardNumber"></label>
                                                                <div class="card_section"> -->
                                                                    <?php
                                                                        // if(!empty($cart_detail)){ 
                                                                    ?>
                                                                        <!-- <div class="faster-check">
                                                                            <input type="checkbox" id="get_save_cart_detail" class="input-sec" name="get_save_cart_detail" <?php // echo $_SESSION['userinfo']['is_subscription'] != 0 ? 'checked' : '' ?> >Get Saved card deatils for faster checkout.
                                                                        </div> -->
                                                                    <?php 
                                                                        // } else {  
                                                                    ?>
                                                                        <!-- <div class="faster-check">
                                                                            <input type="checkbox" class="form-control input-sec" name="save_cart_detail" <?php // echo $_SESSION['userinfo']['is_subscription'] != 0 ? 'checked' : '' ?> >Save card for faster checkout<?php // echo $_SESSION['userinfo']['is_subscription'] == 0 ? ', This is optional.' : '' ?>
                                                                        </div>	 -->
                                                                    <?php 
                                                                    // } 
                                                                    ?>
                                                                <!-- </div>
                                                            </div> -->


            
                                                            <div class="cardpaid_sct">
                                                                <a href="javascript:void(0)" class="becardbtn"> To Be Paid From Card: <span>£</span><span id="card_amt"><?php echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?></span></a>
                                                            </div>

                                                        </div>

                                                    </div>


                                                    @if (Auth::check())
                                                        <div class="mx-3 mb-3">
                                                            <input type="hidden"id="user_id" name="user_id" value="{{Auth::user()->id}}">
                                                            <!-- <button class="subscribe btn btn-confirm_pay" type="submit"> Confirm </button> -->
                                                            <!-- <button class="subscribe btn btn-confirm_pay" type="button" onclick="card_payment_btn()"> Confirm </button> -->
                                                            <button class="subscribe btn btn-confirm_pay" type="submit"> Confirm </button>
                                                        </div>
                                                    @else
                                                        <div class="mx-3 mb-3">
                                                            <input type="hidden" id="user_id" name="user_id" value="">
                                                            <a href="{{ route('login') }}" class="btn cstmlogincrt">Log in</a>
                                                        </div>
                                                    @endif

                                                </div>


                                                <div class="card-img-list input-group-append border-0" style="border-radius: 0 !important;">
                                                    <div class="apple-pay-sec border-0 apple_pay_final_section" style="visibility: hidden;height: 0;">


                                                        <div class="cardpaid_sct text-center py-2">
                                                            <a href="javascript:void(0)" class="becardbtn"> To Be Paid From Apple Pay: <span>£</span><span id="card_amt_ap"><?php echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?></span></a>
                                                        </div>

                                                        <!-- ================ from stripe start ================ -->
                                                        <div class="apple_pay_button" id="payment-request-button"></div>
                                                        <!-- ================ from stripe end ================ -->

                                                    </div>
                                                </div>

                                                

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </article>

                        </aside>
                        
                    </div>

                </div>
            </div>
        </div>
    </main>

</x-kandoruser-layout>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}&callback=initAutocomplete&libraries=places&v=weekly" defer></script>
      
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        // Initialize Stripe
        const stripe = Stripe("{{ env('STRIPE_KEY') }}");
        const elements = stripe.elements();

        // Create a Card Element
        const cardElement = elements.create('card', {
            hidePostalCode: true,
        });
        cardElement.mount('#card-element');




        function setupPaymentRequest() {
            const amount = Math.round(parseFloat($('#amount_pay').val()) * 100);

            // console.log('amountamount: ', amount);

            const paymentRequest = stripe.paymentRequest({
                country: 'GB',
                currency: 'gbp',
                total: {
                    label: 'Total Amount',
                    amount: amount
                },
                requestPayerName: true,
                requestPayerEmail: true
            });

            paymentRequest.canMakePayment().then(function(result) {
                if (result && result.applePay) {

                    console.log('apple pay running....');

                    const prButton = elements.create('paymentRequestButton', { paymentRequest });
                    prButton.mount('#payment-request-button');
                    // document.getElementById('or_text').style.display = 'block';
                    
                    document.getElementById('apple_pay_type_box').style.display = 'block';
                } else {

                    console.log('apple pay not running....');

                    document.getElementById('payment-request-button').style.display = 'none';
                    document.querySelector('.apple_pay_final_section').style.height = '0px';
                    document.querySelector('.apple_pay_final_section').style.visibility = 'hidden';
                    document.getElementById('apple_pay_type_box').style.display = 'none';
                }
            });

            paymentRequest.on('paymentmethod', async function(ev) {
                try {
                    handleToken(ev.paymentMethod, 'by_apple');
                    ev.complete('success');
                } catch (error) {
                    ev.complete('fail');
                    document.getElementById('stripe_token_error').textContent = error.message;
                }
            });
        }

        setTimeout(() => {
            setupPaymentRequest();
        }, 1000);




        // Handle Form Submission (Card Payment)
        const form = document.getElementById('paymentForm');
        form.addEventListener('submit', async function(event) {
            event.preventDefault();

            const { token, error } = await stripe.createToken(cardElement);

            if (error) {
                // Display error message
                document.getElementById('stripe_token_error').textContent = error.message;
            } else {
                // Send the token to your server
                handleToken(token, 'by_card');
            }
        });

        // Send Token to Server
        function handleToken(token, mode) {
            document.getElementById('stripe-token-id').value = token.id;

            card_payment_btn(mode)
            
            // alert(mode);
            // form.submit();
        }
    </script>

                                                                        



    <script src="https://js.stripe.com/v2/"></script>                                     

    <script>
        var is_previous_charge_exist = '<?php echo $prevoius_charge_exist ?>';
        var is_customer_id_payment_id_exist = '<?php echo $customer_id_payment_id_exist ?>';
        var wallet__balance = <?php echo $wallet_amt ?>;
        var subs__amount = <?php echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?>;
        var is_wallet_balance_greater = "no";

        if(wallet__balance > subs__amount){
            is_wallet_balance_greater = "yes";
        }else{
            is_wallet_balance_greater = "no";
        }


        function save_wallet_txn(card_condition, customer_payment_condition, card_token){

            var main_card_token = '';
            if(customer_payment_condition == 'create_customer_id_payment_id'){ // create customer id and payment id
                main_card_token = card_token;
            }

            var is_card_required = "not_required";
            var card_name = "";
            var card_number = "";
            var exp_year = "";
            var exp_month = "";
            var cvv = "";

            if(card_condition == 'save_card'){
                // save the card information
                is_card_required = "required";
                card_name = $('.fullName_sub_card_save').val();
                card_number = $('#cardNumber_sub_card_save').val();
                exp_month = $('#card__month_sub_card_save').val();
                exp_year = $('#card__year_sub_card_save').val();
                cvv = $('#uk_cvv_sub_card_save').val();
            }

            var Name_customer = "";
            var Email_customer = "";
            var Phone_customer = "";
            var Postcode_customer = "";
            var City_customer = "";
            var Address_customer = "";
            var Country_customer = "";
            var checkout_address_value = "0";

            var checkout_address_option = "<?php echo $service_type ?>";
            var product_form = "<?php echo $_SESSION['userinfo']['product_form']; ?>";
            if(checkout_address_option == "option2" || (checkout_address_option == "option4" && product_form == "physical")){ 

                $("#Name_error_customer").text("");
                $("#Email_error_customer").text("");
                $("#Phone_error_customer").text("");
                $("#Postcode_error_customer").text("");
                $("#City_error_customer").text("");
                $("#Address_error_customer").text("");
                $("#Country_error_customer").text("");
                $("#checkout_address_error").text("");

                Name_customer = $("#Name_customer").val();
                Email_customer = $("#Email_customer").val();
                Phone_customer = $("#Phone_customer").val();
                Postcode_customer = $("#Postcode_customer").val();
                City_customer = $("#City_customer").val();
                Address_customer = $("#Address_customer").val();
                Country_customer = $("#Country_customer").val();

                if(Name_customer == ''){
                    $("#Name_customer").val('');
                    $("#Name_error_customer").text("Please enter your name!");
                    return false;
                }

                else if(Email_customer == ''){
                    $("#Email_customer").val('');
                    $("#Email_error_customer").text("Please enter your email!");
                    return false;
                }

                else if(Phone_customer == ''){
                    $("#Phone_customer").val('');
                    $("#Phone_error_customer").text("Please enter your phone!");
                    return false;
                }

                else if(Postcode_customer == ''){
                    $("#Postcode_customer").val('');
                    $("#Postcode_error_customer").text("Please enter your postcode!");
                    return false;
                }

                else if(City_customer == ''){
                    $("#City_customer").val('');
                    $("#City_error_customer").text("Please enter your city!");
                    return false;
                }

                else if(Address_customer == ''){
                    $("#Address_customer").val('');
                    $("#Address_error_customer").text("Please enter your address!");
                    return false;
                }

                else if(Country_customer == ''){
                    $("#Country_customer").val('');
                    $("#Country_error_customer").text("Please enter your country!");
                    return false;
                }

                else{

                    $("#Name_error_customer").text("");
                    $("#Email_error_customer").text("");
                    $("#Phone_error_customer").text("");
                    $("#Postcode_error_customer").text("");
                    $("#City_error_customer").text("");
                    $("#Address_error_customer").text("");
                    $("#Country_error_customer").text("");
                    $("#checkout_address_error").text("");

                    Name_customer = Name_customer;
                    Email_customer = Email_customer;
                    Phone_customer = Phone_customer;
                    Postcode_customer = Postcode_customer;
                    City_customer = City_customer;
                    Address_customer = Address_customer;
                    Country_customer = Country_customer;
                    checkout_address_value = "Name: " + Name_customer + " || Email: " + Email_customer + " || Phone: " + Phone_customer + " || Postcode: " + Postcode_customer + " || City: " + City_customer + " || Address: " + Address_customer + " || Country: " + Country_customer;
                }
            }else{
                Name_customer = "";
                Email_customer = "";
                Phone_customer = "";
                Postcode_customer = "";
                City_customer = "";
                Address_customer = "";
                Country_customer = "";
                checkout_address_value = "0";
            }

            var amt = <?php echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?>;
            var product_form = '<?php echo $_SESSION['userinfo']['product_form']; ?>';
            var supplier_id = <?php echo $_SESSION['userinfo']['user_id']; ?>;
            var service_day = $('#service_day').val();
            var service_status = $('#service_status').val();
            var partner_id = <?php echo $_SESSION['userinfo']["partner_id"]; ?>;
            var service_start = $('#service_start_slot').val();
            var service_end = $('#service_end_slot').val();
            var user_id = $('#user_id').val();
            var is_wallet = 'checked';
            var card_amt = 0;

            var total_wallet_amt = `{{abs($wallet_amt)}}`;

            var wallet_deduction = `{{abs($wallet_deduction)}}`;

            var remain_in_wallet = `{{abs($remain)}}`;

            var date = <?php echo "'".$_SESSION['userinfo']['date']."'"; ?>;
            var slot_id = <?php echo $_SESSION['userinfo']['slot_id']; ?>;
            var service_name = <?php echo "'".$_SESSION['userinfo']['service_name']."'"; ?>;
            var duration = <?php echo "'".$_SESSION['userinfo']['duration']."'"; ?>;
            var company_credit_type = $("#company_credit_type").val();
            var company_id = $("#company_id").val();
            var currency = '<?php echo "£"; ?>';
            var online__services = $("#online__services").val();
            var checkout_type = '<?php echo $checkout_type ?>';
            var subscription = '<?php echo $_SESSION['userinfo']['is_subscription']; ?>';
            var order_journey = '<?php echo $_SESSION['userinfo']['order_journey']; ?>';
            var r_url = '<?php echo $_SESSION['userinfo']['r_url']; ?>';

            var partner_perc = '<?php echo $_SESSION['userinfo']['partner_perc']; ?>';
            var boco_perc = '<?php echo $_SESSION['userinfo']['boco_perc']; ?>';
            var partner_amount = '<?php echo $_SESSION['userinfo']['partner_amount']; ?>';
            var bocoflex_amount = '<?php echo $_SESSION['userinfo']['bocoflex_amount']; ?>';
            var product_service_key = '<?php echo $_SESSION['userinfo']['product_service_key']; ?>';

            var rec = '<?php echo $_SESSION['userinfo']['rec']; ?>';
            var def_rec = '<?php echo $_SESSION['userinfo']['def_rec']; ?>';
            var pil = '<?php echo $_SESSION['userinfo']['pil']; ?>';
            var mo = '<?php echo $_SESSION['userinfo']['mo']; ?>';


            var multi_location_address = '<?php echo $_SESSION['userinfo']['multi_location_address']; ?>';
            var multi_location_postcode = '<?php echo $_SESSION['userinfo']['multi_location_postcode']; ?>';
            var shipping_cost = '<?php echo $_SESSION['userinfo']['shipping_cost']; ?>';


            var form_data = new FormData();
            form_data.append("amount", amt );
            form_data.append("order_journey", order_journey );
            form_data.append("r_url", r_url );

            form_data.append("partner_perc", partner_perc );
            form_data.append("boco_perc", boco_perc );
            form_data.append("partner_amount", partner_amount );
            form_data.append("bocoflex_amount", bocoflex_amount );
            form_data.append("product_service_key", product_service_key );

            form_data.append("rec", rec );
            form_data.append("def_rec", def_rec );
            form_data.append("pil", pil );
            form_data.append("mo", mo );

            form_data.append("multi_location_address", multi_location_address );
            form_data.append("multi_location_postcode", multi_location_postcode );
            form_data.append("user_id",user_id );
            form_data.append("supplier_id",supplier_id );
            form_data.append("is_wallet",is_wallet );
            form_data.append("card_amt",card_amt );
            form_data.append("currency",currency );
            form_data.append("total_wallet_amt",total_wallet_amt );
            form_data.append("wallet_deduction",wallet_deduction );
            form_data.append("remain_in_wallet",remain_in_wallet );
            form_data.append("service_day",service_day );
            form_data.append("service_status",service_status );
            form_data.append("service_start",service_start );
            form_data.append("service_end",service_end );
            form_data.append("date",date );
            form_data.append("slot_id",slot_id );
            form_data.append("service_name",service_name );
            form_data.append("duration",duration );
            form_data.append("company_credit_type",company_credit_type );
            form_data.append("company_id",company_id );
            form_data.append("online__services",online__services );
            form_data.append("checkout_type",checkout_type );
            form_data.append("checkout_address",checkout_address_value);
            form_data.append("is_subscription",subscription);
            form_data.append("product_form",product_form);
            form_data.append("shipping_cost",shipping_cost);
            form_data.append("is_card_required",is_card_required);
            form_data.append("card_name",card_name);
            form_data.append("card_number",card_number);
            form_data.append("exp_month",exp_month);
            form_data.append("exp_year",exp_year);
            form_data.append("cvv",cvv);
            form_data.append("main_card_token",main_card_token);

            form_data.append("_token", '{{ csrf_token() }}');

            $("#loader").show();
            $(".pay_btn").attr("disabled", true);

            $.ajax({        
                url:"{{ url('pay_now_wallet') }}",
                type: "POST",
                data: form_data,    
                contentType: false,
                cache: false,
                processData: false,   
                success:function(data)
                {  
                    if(data.order.oid){
                        window.location.href = `{{ url('thankyou') }}/`+partner_id+'?oid='+data.order.oid;
                    }else{
                        window.location.href = `{{ url('thankyou') }}/`+partner_id;
                    }
                    // location.reload();
                }
            }); 
        }



                            
        // document.addEventListener('DOMContentLoaded', function () {
        //     const checkboxes = document.querySelectorAll('input[name="payment_method_type"]');

        //     checkboxes.forEach(function (checkbox) {
        //         checkbox.addEventListener('click', function (e) {
        //             if (this.checked && this.dataset.locked === "true") {
        //                 console.log(this.id);
                        
        //                 console.log('qqqqqqq');
        //                 e.preventDefault();
        //                 e.stopImmediatePropagation();
        //                 return false;
        //             }

        //             console.log('aaaa - ',this.checked);
        //             console.log('bbbb - ',this.dataset.locked);
                    
        //             if (this.disabled) return;

        //             console.log('1111');
        //             console.log(this.id);

        //             checkboxes.forEach(cb => {
        //                 console.log('4444');
        //                 console.log(this.id);
        //                 if (cb !== this && !cb.disabled) {
        //                     console.log('5555');
        //                     console.log(this.id);
        //                     cb.checked = false;
        //                     cb.dataset.locked = "false";
        //                 }
        //             });

        //             this.checked = true;
        //             this.dataset.locked = "true";

        //             console.log("main_id: ", this.id);

        //             if(this.id == 'apple_pay_type'){

        //             }
        //         });
        //     });
        // });






        function main_box_function(type){
            // console.log('asd4');

            var also_wallet = <?php echo $also_wallet ?>;
            var card_amt = `{{abs($card_amt)}}`;
            var wallet_amt = `{{abs($wallet_deduction)}}`;
            var check_prod_ser_is_sub = `{{ $_SESSION['userinfo']['is_subscription'] }}`

            // console.log('card_amt: ', card_amt);



            if(type == "checked"){
                // console.log('yes checked');
            }else{
                // console.log('not checked');
            }



            setTimeout(() => {
                setupPaymentRequest();
            }, 1000);

            // $('#card_payment').toggle();
            // $('.shownDiv').toggle();

            if(type == "checked"){

                // console.log('asd5');

                if($('#card_payment').css('display') == 'none'){
                    // console.log('toggel run to show card');
                    
                    $('#card_payment').toggle();
                    $('.shownDiv').toggle();
                }
                

                $('#card_amt').html(<?php echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?>) // show card amount only show
                $('#card_amt_ap').html(<?php echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?>) // show card amount only show
                $('#amount_pay').val(<?php echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?>) // card payment amount
                $('#checked_or_not').val("notchecked")

                if(parseFloat(card_amt) > 0){

                    // console.log('asd6');
                    // console.log('card_amt ----- : ', card_amt);
                    
                    $('#amount_wallet').val(wallet_amt)
                    $('#amount_pay').val(card_amt)
                    $('#card_amt').html(card_amt)
                    $('#card_amt_ap').html(card_amt)
                    $('#checked_or_not').val("checked")
                    $('#wallet__action').hide()

                    // $('#card_payment').toggle()

                    $('.checkboxCard').css('visibility', 'hidden')
                    $('.checkboxCard').css('padding', '0')
                    $('.checkboxCard').css('height', '0')
                }
            }else{

                // console.log('asd7');

                if($('#card_payment').css('display') != 'none'){
                    // console.log('toggel run to hide card');

                    $('#card_payment').toggle();
                    $('.shownDiv').toggle();
                }

                $('#card_amt').html(card_amt)
                $('#card_amt_ap').html(card_amt)
                $('#amount_pay').val(card_amt)
                $('#checked_or_not').val("checked")
            }
        }


        $(document).ready(function () {
            const $checkboxes = $('input[name="payment_method_type"]');

            // Set initial locked state if checked
            $checkboxes.each(function () {
                if ($(this).is(':checked')) {
                    $(this).attr('data-locked', 'true');
                } else {
                    $(this).attr('data-locked', 'false');
                }
            });

            $checkboxes.on('click', function (e) {
                const $this = $(this);

                // Skip if disabled
                if ($this.prop('disabled')) return;

                // If already checked and locked, prevent unchecking
                if ($this.is(':checked') && $this.attr('data-locked') === 'true') {
                    // console.log('Already locked. Preventing uncheck.');
                    e.preventDefault();
                    return false;
                }

                // Otherwise, uncheck all others and lock this one
                $checkboxes.not($this).each(function () {
                    if (!$(this).prop('disabled')) {
                        $(this).prop('checked', false).attr('data-locked', 'false');
                    }
                });

                $this.prop('checked', true).attr('data-locked', 'true');



                if(this.id == "apple_pay_type" || this.id == "card_type"){

                    if(this.id == "apple_pay_type"){
                        $('.apple_pay_final_section').css('height', 'auto')
                        $('.apple_pay_final_section').css('visibility', 'visible')

                        $('.card_final_section').css('height', '0px')
                        $('.card_final_section').css('visibility', 'hidden')

                        document.querySelector('.apple_pay_final_section').style.height = 'auto';
                        document.querySelector('.apple_pay_final_section').style.visibility = 'visible';

                        $('.payment_type_text_final').text('Apple Pay')
                    }

                    if(this.id == "card_type"){
                        $('.apple_pay_final_section').css('height', '0px')
                        $('.apple_pay_final_section').css('visibility', 'hidden')

                        $('.card_final_section').css('height', 'auto')
                        $('.card_final_section').css('visibility', 'visible')

                        $('.payment_type_text_final').text('Card')
                    }

                    main_box_function('checked'); // card logic checked
                }else{
                    main_box_function('not_checked');
                }


                


            });
        });

                      






        $(document).ready(function() {

            var also_wallet = <?php echo $also_wallet ?>;
            
            var card_amt = `{{abs($card_amt)}}`;
            var wallet_amt = `{{abs($wallet_deduction)}}`;
            var check_prod_ser_is_sub = `{{ $_SESSION['userinfo']['is_subscription'] }}`


            // console.log('card_amt: ', card_amt);
            

            if(also_wallet == 0){ // only card user
                $('.checkboxCard').hide();
                $('#card_payment').toggle();

                // console.log('asd1');
                $('#wallet_type_box').hide();
                $('#card_type').prop('checked', true); $('#card_type').attr('data-locked', 'true');
                $('#apple_pay_type').prop('checked', false); $('#apple_pay_type').attr('data-locked', 'false');

            }else{ // for both card and wallet user

                // console.log('asd2');
                $('#wallet_type').prop('checked', true); $('#wallet_type').attr('data-locked', 'true');
                $('#card_type').prop('checked', false); $('#card_type').attr('data-locked', 'false');
                $('#apple_pay_type').prop('checked', false); $('#apple_pay_type').attr('data-locked', 'false');

                $('#checked_or_not').val("checked")
                if(parseFloat(card_amt) > 0){

                    // console.log('asd3');

                    $('#wallet_type').prop('checked', true);
                    $('#wallet_type').prop('disabled', true); 
                    $('#wallet_type').css('pointer-events', 'none');
                    $('#wallet_type').attr('data-locked', 'true')

                    $('#card_type').prop('checked', true);
                    $('#card_type').attr('data-locked', 'true');

                    $('#apple_pay_type').prop('checked', false); 
                    $('#apple_pay_type').attr('data-locked', 'false');


                    $('#amount_wallet').val(wallet_amt)
                    $('#amount_pay').val(card_amt)
                    $('#card_amt').html(card_amt)
                    $('#card_amt_ap').html(card_amt)
                    $('#checked_or_not').val("checked")
                    $('#wallet__action').hide()
                    $('#card_payment').toggle()
                    $('.checkboxCard').css('visibility', 'hidden')
                    $('.checkboxCard').css('padding', '0')
                    $('.checkboxCard').css('height', '0')

                    if(check_prod_ser_is_sub != 0){
                        $('.sub_card_save').css('display', 'none');
                    }

                }









            




                // $('.checkboxCardCheckBox').on('change', function(){

                //     console.log('asd4');

                //     if($('.checkboxCardCheckBox').is(':checked')){
                //         console.log('yes checked');
                //     }else{
                //         console.log('not checked');
                //     }

                //     setTimeout(() => {
                //         setupPaymentRequest();
                //     }, 1000);

                //     $('#card_payment').toggle();
                //     $('.shownDiv').toggle();

                //     if($('.checkboxCardCheckBox').is(':checked')){

                //         console.log('asd5');

                //         $('#card_amt').html(<?php // echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?>) // show card amount only show
                //         $('#amount_pay').val(<?php // echo ($_SESSION['userinfo']['amount'] + $_SESSION['userinfo']['shipping_cost']); ?>) // card payment amount
                //         $('#checked_or_not').val("notchecked")

                //         if(parseFloat(card_amt) > 0){

                //             console.log('asd6');
                            
                //             $('#amount_wallet').val(wallet_amt)
                //             $('#amount_pay').val(card_amt)
                //             $('#card_amt').html(card_amt)
                //             $('#checked_or_not').val("checked")
                //             $('#wallet__action').hide()
                //             $('#card_payment').toggle()
                //             $('.checkboxCard').css('visibility', 'hidden')
                //             $('.checkboxCard').css('padding', '0')
                //             $('.checkboxCard').css('height', '0')
                //         }
                //     }else{

                //         console.log('asd7');

                //         $('#card_amt').html(card_amt)
                //         $('#amount_pay').val(card_amt)
                //         $('#checked_or_not').val("checked")
                //     }

                // })


            }


            $(".pay_btn").click(function(){

                // console.log('asdasasas454554=====');
                

                var is_subscription = '<?php echo $_SESSION['userinfo']['is_subscription']; ?>';
                if (is_subscription != 0) {
                    // validate Card for subscription
                    var numberCardSubscription = document.getElementById('cardNumber_sub_card_save').value;
                    var exp_monthCardSubscription = document.getElementById('card__month_sub_card_save').value;
                    var exp_yearCardSubscription = document.getElementById('card__year_sub_card_save').value;
                    var cvcCardSubscription = document.getElementById('uk_cvv_sub_card_save').value;

                    var valid_card = 'invalid';

                    if(numberCardSubscription == '' ){
                        valid_card = 'invalid';
                        $('#stripe_token_error_sub_card_save').text('Please enter a valid card number');
                        return false;
                    }else{
                        valid_card = 'valid';
                        number_card = numberCardSubscription;
                    }

                    if(exp_monthCardSubscription == '' ){
                        valid_card = 'invalid';
                        $('#stripe_token_error_sub_card_save').text('Please select expiry month of the card');
                        return false;
                    }else{
                        valid_card = 'valid';
                        exp_month_card = exp_monthCardSubscription;
                    }

                    if(exp_yearCardSubscription == '' ){
                        valid_card = 'invalid';
                        $('#stripe_token_error_sub_card_save').text('Please select expiry year of the card');
                        return false;
                    }else{
                        valid_card = 'valid';
                        exp_year_card = exp_yearCardSubscription;
                    }

                    if(cvcCardSubscription == '' ){
                        valid_card = 'invalid';
                        $('#stripe_token_error_sub_card_save').text('Please enter valid cvv of the card');
                        return false;   
                    }else{
                        valid_card = 'valid';
                        cvc_card = cvcCardSubscription;
                    }

                    if(valid_card == 'valid'){
                        createTokenCardSubscription(number_card, exp_month_card, exp_year_card, cvc_card, is_previous_charge_exist, is_customer_id_payment_id_exist, is_wallet_balance_greater)
                    }
                    
                } else {
                    save_wallet_txn('not_save_card', 'not_customer_id_payment_id', 'not_card_token');
                }
            });

        });


        function card_payment_btn(final_mode){

            var final_mode_name = 'stripe_card';
            if(final_mode == '' || final_mode == 'by_card'){
                final_mode_name = 'stripe_card';
            }
            else if(final_mode == 'by_apple'){
                final_mode_name = 'stripe_apple_pay';
            }else{
                final_mode_name = 'stripe_card';
            }

            $("#final_mode_name").val(final_mode_name);

            var is_card_exist = 0;
            <?php if(!empty($cart_detail)){ ?>
                is_card_exist = 1;
            <?php } ?>

            
            var card_required = 0;
            var is_subscription = "<?php echo $_SESSION['userinfo']['is_subscription']; ?>";

            if(is_subscription != 0){
                card_required = 1;
            }else{
                card_required = 0;
            }


            var Name_customer_card = "";
            var Email_customer_card = "";
            var Phone_customer_card = "";
            var Postcode_customer_card = "";
            var City_customer_card = "";
            var Address_customer_card = "";
            var Country_customer_card = "";
            var checkout_address_value_card = "0";


            var checkout_address_option_card = "<?php echo $service_type ?>";
            var product_form_card = "<?php echo $_SESSION['userinfo']['product_form']; ?>";
            if(checkout_address_option_card == "option2" || (checkout_address_option_card == "option4" && product_form_card == "physical")){ 

                $("#Name_error_customer").text("");
                $("#Email_error_customer").text("");
                $("#Phone_error_customer").text("");
                $("#Postcode_error_customer").text("");
                $("#City_error_customer").text("");
                $("#Address_error_customer").text("");
                $("#Country_error_customer").text("");
                $("#checkout_address_error").text("");

                Name_customer_card = $("#Name_customer").val();
                Email_customer_card = $("#Email_customer").val();
                Phone_customer_card = $("#Phone_customer").val();
                Postcode_customer_card = $("#Postcode_customer").val();
                City_customer_card = $("#City_customer").val();
                Address_customer_card = $("#Address_customer").val();
                Country_customer_card = $("#Country_customer").val();

                if(Name_customer_card == ''){
                    $("#Name_customer").val('');
                    $("#Name_error_customer").text("Please enter your name!");
                    return false;
                }

                else if(Email_customer_card == ''){
                    $("#Email_customer").val('');
                    $("#Email_error_customer").text("Please enter your email!");
                    return false;
                }

                else if(Phone_customer_card == ''){
                    $("#Phone_customer").val('');
                    $("#Phone_error_customer").text("Please enter your phone!");
                    return false;
                }

                else if(Postcode_customer_card == ''){
                    $("#Postcode_customer").val('');
                    $("#Postcode_error_customer").text("Please enter your postcode!");
                    return false;
                }

                else if(City_customer_card == ''){
                    $("#City_customer").val('');
                    $("#City_error_customer").text("Please enter your city!");
                    return false;
                }

                else if(Address_customer_card == ''){
                    $("#Address_customer").val('');
                    $("#Address_error_customer").text("Please enter your address!");
                    return false;
                }

                else if(Country_customer_card == ''){
                    $("#Country_customer").val('');
                    $("#Country_error_customer").text("Please enter your country!");
                    return false;
                }

                else{
                    $("#Name_error_customer").text("");
                    $("#Email_error_customer").text("");
                    $("#Phone_error_customer").text("");
                    $("#Postcode_error_customer").text("");
                    $("#City_error_customer").text("");
                    $("#Address_error_customer").text("");
                    $("#Country_error_customer").text("");
                    $("#checkout_address_error").text("");

                    Name_customer_card = Name_customer_card;
                    Email_customer_card = Email_customer_card;
                    Phone_customer_card = Phone_customer_card;
                    Postcode_customer_card = Postcode_customer_card;
                    City_customer_card = City_customer_card;
                    Address_customer_card = Address_customer_card;
                    Country_customer_card = Country_customer_card;
                    checkout_address_value_card = "Name: " + Name_customer_card + " || Email: " + Email_customer_card + " || Phone: " + Phone_customer_card + " || Postcode: " + Postcode_customer_card + " || City: " + City_customer_card + " || Address: " + Address_customer_card + " || Country: " + Country_customer_card;
                }
            }
            else{
                Name_customer_card = "";
                Email_customer_card = "";
                Phone_customer_card = "";
                Postcode_customer_card = "";
                City_customer_card = "";
                Address_customer_card = "";
                Country_customer_card = "";
                checkout_address_value_card = "0";
            }

            $("#Name_customer").val(Name_customer_card);
            $("#Email_customer").val(Email_customer_card);
            $("#Phone_customer").val(Phone_customer_card);
            $("#Postcode_customer").val(Postcode_customer_card);
            $("#City_customer").val(City_customer_card);
            $("#Address_customer").val(Address_customer_card);
            $("#Country_customer").val(Country_customer_card);
            $("#checkout_address_card").val(checkout_address_value_card);

            $("#Name_error_customer").text("");
            $("#Email_error_customer").text("");
            $("#Phone_error_customer").text("");
            $("#Postcode_error_customer").text("");
            $("#City_error_customer").text("");
            $("#Address_error_customer").text("");
            $("#Country_error_customer").text("");
            $("#checkout_address_error").text("");


            if(card_required == 1){


                // var card__number = $("#cardNumber").val();
                // var card__month = $("#card__month").val();
                // var card__year = $("#card__year").val();
                // var uk_cvv = $("#uk_cvv").val();
                // if(card__number != '' && card__month != '' && card__year != '' && uk_cvv != ''){
                //     if(is_card_exist == 1){
                //         createToken()
                //     }else{
                //         var isChecked = $('input[name="save_cart_detail"]').is(':checked');
                //         if (isChecked) {
                //             createToken()
                //         }else{
                //             alert("Please save the Card Details for this Subscription");
                //         }
                //     }
                // }else{
                //     alert("Please Enter Card Details");
                // }

                $("#paymentForm").submit();


            }else{

                // createToken()

                $("#paymentForm").submit();

            }
        }


        // validate card details for the subscription start ========
        function createTokenCardSubscription(number_card, exp_month_card, exp_year_card, cvc_card, is_previous_charge_exist, is_customer_id_payment_id_exist, is_wallet_balance_greater) {
            Stripe.setPublishableKey("{{ env('STRIPE_KEY') }}");
            Stripe.createToken({
                number: number_card,
                exp_month: exp_month_card,
                exp_year: exp_year_card,
                cvc: cvc_card
            }, function(status, response) {
                stripeResponseHandlerCardSubscription(status, response, is_previous_charge_exist, is_customer_id_payment_id_exist, is_wallet_balance_greater);
            });
        }


        function stripeResponseHandlerCardSubscription(status, response, is_previous_charge_exist, is_customer_id_payment_id_exist, is_wallet_balance_greater) {
            if (response.error) {
                $('#stripe_token_error_sub_card_save').text(response.error.message);
                $('#stripe-token-id_sub_card_save').val('');
                return false; // Stop the execution here
            } else {
                var tokenCardSubscription = response['id'];
                $('#stripe-token-id_sub_card_save').val(tokenCardSubscription);
                // check if wallet balance is greater than subscription amount
                if(is_wallet_balance_greater == 'yes') {
                    // check previous charge exist
                    if(is_previous_charge_exist == 0){
                        // check customer and payment id is saved 
                        if(is_customer_id_payment_id_exist == 0){
                            // create new customer and payment id
                            save_wallet_txn('save_card', 'create_customer_id_payment_id', tokenCardSubscription);
                        }else{
                            save_wallet_txn('save_card', 'not_customer_id_payment_id', 'not_card_token');
                        }
                    }else{
                        save_wallet_txn('save_card', 'not_customer_id_payment_id', 'not_card_token');
                    }
                }else{
                    save_wallet_txn('save_card', 'not_customer_id_payment_id', 'not_card_token');
                }
            }
        }
        // validate card details for the subscription end ========


        function createToken(){
            Stripe.setPublishableKey("{{ env('STRIPE_KEY') }}");
            Stripe.createToken({
                number: document.getElementById('cardNumber').value,
                exp_month: document.getElementById('card__month').value,
                exp_year: document.getElementById('card__year').value,
                cvc: document.getElementById('uk_cvv').value
            }, stripeResponseHandler);
        }


        function stripeResponseHandler(status, response) {
            if (response.error) {
                $('#stripe_token_error').text(response.error.message);
                $('#stripe-token-id').val('');
            } else {
                var token = response['id'];
                $('#stripe-token-id').val(token);
                $("#paymentForm").submit();
                // document.getElementById('paymentForm').submit();
            }
        }


        $(document).ready(function() {
            $('#uk_cvv').on('input', function() {
                // Remove non-numeric characters
                $(this).val($(this).val().replace(/\D/g, ''));

                // Ensure the length is not more than 4 digits
                if ($(this).val().length > 4) {
                    $(this).val($(this).val().substr(0, 4));
                }
            });
            $('#cardNumber').on('input', function() {
                // Remove non-numeric characters
                $(this).val($(this).val().replace(/\D/g, ''));

                // Ensure the length is not more than 4 digits
                if ($(this).val().length > 16) {
                    $(this).val($(this).val().substr(0, 16));
                }
            });


            $('#uk_cvv_sub_card_save').on('input', function() {
                // Remove non-numeric characters
                $(this).val($(this).val().replace(/\D/g, ''));

                // Ensure the length is not more than 4 digits
                if ($(this).val().length > 4) {
                    $(this).val($(this).val().substr(0, 4));
                }
            });
            $('#cardNumber_sub_card_save').on('input', function() {
                // Remove non-numeric characters
                $(this).val($(this).val().replace(/\D/g, ''));

                // Ensure the length is not more than 4 digits
                if ($(this).val().length > 16) {
                    $(this).val($(this).val().substr(0, 16));
                }
            });

        });

    </script>

    <script type="text/javascript">
        let autocomplete;
        let address1Field;
        let address1Field2;
        function initAutocomplete() {
            address1Field = document.querySelector("#Postcode_customer");
            address1Field2 = document.querySelector("#checkout_address");
            autocomplete = new google.maps.places.Autocomplete(address1Field, {
                fields: ["address_components", "geometry"],
                types: ["geocode"],
            });
            autocomplete.addListener("place_changed", fillInAddress);
        }
        function fillInAddress() {
            const place = autocomplete.getPlace();
            let address1 = "";
            let postcode = "";
            let postal_town = "";
            let country = "";
            let address2 = `${place.address_components[0].long_name}`;
            for (const component of place.address_components) {
                const componentType = component.types[0];
                switch (componentType) {
                    case "postal_town": {
                        postal_town = `${component.long_name} ${postal_town}`;
                        break;
                    }
                    case "street_number": {
                        address1 = `${component.long_name} ${address1}`;
                        break;
                    }
                    case "country": {
                        country = `${component.long_name} ${country}`;
                        break;
                    }
                    case "route": {
                        address1 += component.short_name;
                        break;
                    }
                    case "postal_code": {
                        postcode = `${component.long_name}${postcode}`;
                        break;
                    }
                    case "postal_code_prefix": {
                        postcode = `${postcode}-${component.long_name}`;
                        break;
                    }
                    case "postal_code_suffix": {
                        postcode = `${postcode}-${component.long_name}`;
                        break;
                    }
                    case "locality":
                    document.querySelector("#city_customer").value = component.long_name;
                    break;

                    case "country":
                    document.querySelector("#country_customer").value = component.long_name;
                    break;
                }
            }
            var data_address =  country + "  \n" + postal_town  + "  \n" + postcode;
            address1Field.value = postcode;

            document.querySelector("#Country_customer").value = country
            document.querySelector("#City_customer").value = postal_town


            const latitude = place.geometry.location.lat();
            const longitude = place.geometry.location.lng();
            getAddressFromCoordinates(latitude, longitude, data_address);
        }
        window.initAutocomplete = initAutocomplete;
        async function getAddressFromCoordinates(lat, lng , data_address) {
            const apiKey = "<?php echo env('GOOGLE_COMMON_API_KEY') ?>";
            const url = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${lat},${lng}&key=${apiKey}`;
            try {
                const response = await fetch(url);
                const data = await response.json();
                if (data.status === 'OK') {
                    const addressComponents = data.results[0].address_components;
                    let streetNumber = '';
                    let route = '';
                    for (const component of addressComponents) {
                        const componentType = component.types[0];
                        switch (componentType) {
                        case "street_number":
                            streetNumber = component.long_name;
                            break;
                        case "route":
                            route = component.long_name;
                            break;
                        }
                    }
                    const fullAddress = `${streetNumber} ${route}`.trim();

                    document.querySelector("#Address_customer").value = fullAddress

                    var addField = document.querySelector("#checkout_address");
                    addField.innerHTML = fullAddress + "  \n" + data_address;
                    return fullAddress;
                } else {
                    console.error('Geocode was not successful for the following reason:', data.status);
                }
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        }
    </script>
    
