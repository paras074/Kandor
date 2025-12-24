<x-kandoruser-layout>
    <?php
        $current_user = auth()->user();
        $current_user_gender = isset($current_user->gender) && $current_user->gender != '' && $current_user->gender != 'no-preference' ? $current_user->gender : "";
    ?>

    @if($default_recommendation > 0)                        
        <section class="padd-80 product-slider-setion prod_recom product_default_recom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12 col-md-12" style="padding:0px">
                        <div class="product-service">
                            <div class="product-slider">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="recommened_heading_area text-center">
                                            <p class="recommened-subheading">Recommended Services</p>
                                            <h2>Recommended for you from your score</h2>
                                        </div>
                                    </div>
                                    @foreach($default_recommendation as $recommendation)
                                        <?php
                                            $service_product_gender_type = '';
                                            if(isset($recommendation['gender_type']) && $recommendation['gender_type'] != 'no-preference' && $recommendation['gender_type'] != ''){
                                                $service_product_gender_type = $recommendation['gender_type'];
                                            }
                                        ?>

                                        <?php if($current_user_gender === '' || $service_product_gender_type == '' || $current_user_gender == $service_product_gender_type) : ?>

                                            <?php
                                                $current_month =  date("F");
                                                $get_month_no = date("m");
                                                $redirect_url = '';
                                                if($recommendation['multiple_location'] == 1){
                                                    $redirect_url = url('details/'.$recommendation['business_profile_id'].'/'.$recommendation['service_product_key'].'?loc_key=0&def_rec=1&mo='.$get_month_no);
                                                }else{
                                                    $redirect_url = url('details/'.$recommendation['business_profile_id'].'/'.$recommendation['service_product_key'].'?def_rec=1&mo='.$get_month_no);
                                                }
                                            ?>
                                            <div class="col-lg-3 col-md-6 default-row">
                                                <div class="product-item" style="background: {{ $recommendation['card_color'] }} " onclick="redirect_to_detail('<?php echo $redirect_url ?>')">
                                                    <div class="product-image" style="background: #fff;">
                                                        <img class="product-inner-image" src="{{ $recommendation['product_image'] }}">
                                                    </div>
                                                    <div class="product-content">
                                                        <div class="points-display" style="background: #FF284B;">
                                                            <p class="point-plus">+10 Points</p>
                                                            <span class="boost-score">Boost Your Well-Being score</span>
                                                        </div>
                                                        <div class="inner-product-contain">	                 
                                                            <p class="category-list-info text-capitalize">{{ $recommendation['service_product_business_company_category'] !='' ? $recommendation['service_product_business_company_category'] : 'Kandor' }}</p>
                                                            <h3 class="product-heading" title="{{ $recommendation['service_product_name'] }}">{{ $recommendation['service_product_name'] }}</h3>
                                                            <p class="product-link-para">{{ $recommendation['service_product_description'] }}</p>
                                                            <span class="product-link" style="color: #9146FA;">More Information ></span>
                                                            <div class="affordable" style="display: none;">
                                                                <img class="aff-img" src="{{ url('assets/Kandor_images/affordable.svg') }}">
                                                                <p class="aff-para">Affordable Option</p>
                                                            </div>	
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endif; ?>

                                    @endforeach  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif  

        <!-- ================ Wellness Categories Component start ================ -->  
        <section class="welness_listing">
            <x-kandor-wellness-categories />
            <img class="botm-img" src="/assets/Kandor_images/bat-we.png">
        </section>
        <!-- ================ Wellness Categories Component end ================ -->  
		
</x-kandoruser-layout>

<script>
    function redirect_to_detail(url) {
        window.location.href = url;
    }
</script>