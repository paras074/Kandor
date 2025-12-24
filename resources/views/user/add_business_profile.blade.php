<x-app-layout>

    <?php
        $is_business_company_category_exist = 0;
        if(count($business_company_category) > 0){
            $is_business_company_category_exist = 1;
            $business_company_category = $business_company_category;
        }

        $show_multilocation_data = 0;
        if($is_multi_location_exist == 1){
            if($multi_location != '' && count($multi_location) > 0){
                $show_multilocation_data = 1;
            }
        }

        // dd($show_multilocation_data);
    ?>

    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/ui/trumbowyg.min.css" integrity="sha512-Fm8kRNVGCBZn0sPmwJbVXlqfJmPC13zRsMElZenX6v721g/H7OukJd8XzDEBRQ2FSATK8xNF9UYvzsCtUpfeJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>

        .remove_location{
            display: none;
        }

        .multi-loc{
            padding: 10px;
            background: #FF632C;
            color: #fff;
        }

        .image__view {
            width: 33%;
            height: 58%;
            border: 1px solid #FF632C;
            padding: 5px;
            display: inline-block;
        }
        .image__view img {
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        a.remove_button_cat__first {
            border-radius: 6px;
            border: 1px solid;
            font-size: 17px;
            font-weight: 400;
            color: #e92446;
            transition: 0.4s;
            padding: 8px;
            background: rgba(0, 0, 0, 0.04);
        }
        .main_err{
            color: #e92446;
        }
        .count_service .form-control-wrap {
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            gap: 5px;
            flex-direction: column;
        }

        .ser_hour_min, .price_1_2 {
            gap: 5px;
            display: flex;
        }


        /* <!------------------------editer css-----------------> */
        .trumbowyg-button-pane, 
        .trumbowyg-editor-box  
        {
            background: #fff;
        }
        .trumbowyg-editor ul li {
            list-style: disc;
        }
        .trumbowyg-editor ul, 
        .trumbowyg-editor ol {
            padding-left: 20px;
        }
        .trumbowyg-editor ol li {
            list-style: auto;
        }
        .trumbowyg-editor {
            padding: 12px;
        }
        .trumbowyg-editor p {
            margin-bottom: 5px;
        }
        .trumbowyg-box.trumbowyg-editor-visible.trumbowyg-en.trumbowyg{
            min-height: 200px;
        }
		
		
        /* <!------------------------editer css end-----------------> */
    </style>




    <div class="addbusiness_Main">
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Update Profile ') }}
            </h2>
        </x-slot>
    
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                <li>
                    {{$error}}
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session()->get('message'))
        <div class="alert alert-success" role="alert">
            <strong>Success: </strong>{{session()->get('message')}}
        </div>
        @endif
            
        <?php
            $user=Auth::user();
            $p=Auth::user()->Business_profile;
            if(!empty($p)){
                $step = $p->step;
            }else{
                $step = '';
            }
            $user_selected_cat = [];
            $get_user_cat = App\Models\User_categories::leftJoin('ad_categories', 'user_categories.category_id', '=', 'ad_categories.id')
            ->where('user_categories.user_id', $user->id)
            ->select('ad_categories.category_name as category_name', 'ad_categories.subscription_category', 'ad_categories.id as category_id', 'user_categories.id as user_categories_id')
            ->get();
            foreach ($get_user_cat as $guc){
                $user_selected_cat[] = [
                    'category_name' => $guc->category_name,
                    'category_id' => $guc->category_id,
                ];
            }
            $get_service_as_per_user_cat_arr = [];
            if (count($user_selected_cat) > 0) {
                $category_ids = array_column($user_selected_cat, 'category_id');
                $get_service_as_per_user_cat = App\Models\Ad_service::leftJoin('ad_categories', 'ad_categories.id', '=', 'ad_services.cat_id')
                    ->whereIn('cat_id', $category_ids)
                    ->select('ad_services.*', 'ad_categories.category_name as category_name')
                    ->get();
                foreach ($get_service_as_per_user_cat as $user_ser){
                    $get_service_as_per_user_cat_arr[] = [
                        'service_id' => $user_ser->id,
                        'service_name' => $user_ser->service_name . ' (' .  $user_ser->category_name . ')',
                        'category_id' => $user_ser->cat_id,
                    ];
                }
            } else {
                $get_service_as_per_user_cat_arr = [];
            }


            $show = 'yes';
            $title__text = 'Service/Product';
            $main__type = 'both';
            if(!empty($p) && $p->i_send_products_to_you == "true"){
                $show = 'no';
                $title__text = 'Product';
                $main__type = 'product';
                if($p->i_deliver_online_sessions == "true" || $p->i_travel_to_you == "true" || $p->you_travel_to_me == "true"){
                    $show = 'yes';
                    $title__text = 'Service/Product';
                    $main__type = 'both';
                }else{
                    $show = 'no';
                    $title__text = 'Product';
                    $main__type = 'product';
                }
            }else{
                $show = 'yes';
                $title__text = 'Service';
                $main__type = 'service';
            }  
            
            

        $show_multilocation_data = 0;
        if($is_multi_location_exist == 1){
            if($multi_location != '' && count($multi_location) > 0){
                $show_multilocation_data = 1;
            }
        }    
        ?>

        <div class="card_cstm_profile">
            <div id="success_msg" class="alert" role="alert"></div>

            <div class="progress main-progress-bar">
                <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <div class="profile_card_inner">
                <form action="{{route('business_profile')}}" enctype="multipart/form-data" method="POST" class="nk-wizard nk-wizard-simple is-alter tablist_forms" id="wizard-01">
                    @csrf

                    <?php
                        if(!empty($p) && $p->id !=''){ ?>
                        <input type="hidden" name="bus_id" id="bus_id" value="{{ $p->id}}">
                        <?php }else{ ?>
                        <input type="hidden" name="bus_id" id="bus_id" value="">
                    <?php }  ?>
                    

                    <input type="hidden" id="get__main__type" value="<?= $main__type ?>">        
                    <input type="hidden" id="is_business_company_category_exist" value="<?= $is_business_company_category_exist ?>">        
                    <input type="hidden" id="main__mode" value="create">        

                    <!-- ============== Main Profile Start ================= Step 0 -->
                    <div class="nk-wizard-head step0__heading both__data">
                        <h5>Main Profile</h5>
                    </div>
                    <div class="nk-wizard-content wizard_cstm_content step0__data both__data">
                        <div class="row gy-3">
                            <div class="col-md-6 col-sm-6">
                                <input type="hidden" id="token" name="token" value="{{ csrf_token() }}">
                                <div class="form-group">
                                    <div class="inform-tool">
                                        <label class="form-label" for="pf_business_name">Business Name</label>
                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your business name"></em>
                                    </div>
                                    <div class="form-control-wrap"><input type="text"  class="form-control cstm_input_form" id="pf_business_name" value="{{$user->business_name}}" name="pf_business_name" readonly /></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <div class="inform-tool">
                                        <label class="form-label" for="pf_logo">Logo</label>
                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title=" Upload your business logo in PNG or JPG."></em>
                                    </div>
                                    <small class="dem_text"><b>The dimensions for the logo must be 500px * 500px and maximum upload file size is 5MB</b></small>
                                    <div class="form-control-wrap">
                                        <input type="file" class="form-control cstm_input_files logo__main" id="pf_logo" name="pf_logo" accept="image/*"/>
                                        @if(!empty($p))@if($p->profile_logo!='')
                                        <input type="hidden" name ="hd_pf_logo" id="hd_pf_logo" value="{{ $p->profile_logo}}" />
                                        @else
                                        <input type="hidden" name ="hd_pf_logo" id="hd_pf_logo" value="" />
                                        @endif @else <input type="hidden" name ="hd_pf_logo" id="hd_pf_logo" value="" /> @endif
                                        <span id="logo-error" style="color: red;"></span>
                                        <?php 
                                            if(!empty($p) && $p->profile_logo!=''){ ?>
                                            <div style="position:relative;">
                                                <a href="<?php echo url("/destroyImage/{$p->id}");  ?>" type="text" class="close AClass"><span>&times;</span></a>
                                                <img width="200" src="{{ url('/') }}/image/user_profile/{{ $p->profile_logo}}"/>
                                            </div>
                                        <?php } ?>

                                        <div class="error-main-logo main_err"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                <div class="inform-tool">
                                    <label class="form-label" for="pf_contact_name">Contact Name</label>
                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="This is the name that users will contact"></em>
                                    </div>
                                    <?php
                                        $b_contact_name = '';
                                        if(!empty($p)){
                                            if(isset($p->contact_name) && $p->contact_name != ''){
                                                $b_contact_name = $p->contact_name;
                                            }
                                        }
                                        if($b_contact_name == ''){
                                            $b_contact_name = $user->firstname .' '. $user->lastname;
                                        }
                                    ?>
                                    <div class="form-control-wrap"><input type="text"  class="form-control cstm_input_form" id="pf_contact_name" value="@if($b_contact_name != ''){{ $b_contact_name }}@endif" name="pf_contact_name" /></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="inform-tool">
                                        <label class="form_label_cstm" for="fb_link">Facebook Link</label>
                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your Facebook Link"></em>
                                    </div>
                                    <div class="form-control-wrap">
                                        <input type="text" class="form-control form_control_cstm" id="fb_link" value="@if(!empty($p)){{ $p->fb_link}}@endif" name="fb_link" />
                                    </div>
                                </div>
                            </div>  	
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="inform-tool">
                                        <label class="form_label_cstm" for="insta_link">Instagram Link</label>
                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your Instagram Link"></em>
                                    </div>
                                    <?php
                                        $b_insta_link = '';
                                        if(!empty($p)){
                                            if(isset($p->insta_link) && $p->insta_link != ''){
                                                $b_insta_link = $p->insta_link;
                                            }
                                        }
                                        if($b_insta_link == ''){
                                            $b_insta_link = $user->instagram;
                                        }
                                    ?>
                                    <div class="form-control-wrap">
                                        <input type="text" class="form-control form_control_cstm" id="insta_link" value="@if($b_insta_link != ''){{ $b_insta_link }}@endif" name="insta_link" />
                                    </div>
                                </div>
                            </div> 
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="inform-tool">
                                        <label class="form_label_cstm" for="in_link">Linkedin Link</label>
                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your Linkedin Link"></em>
                                    </div>
                                    <div class="form-control-wrap">
                                        <input type="text" class="form-control form_control_cstm" id="in_link" value="@if(!empty($p)){{ $p->in_link}}@endif" name="in_link" />
                                    </div>
                                </div>
                            </div> 
                            <div class="col-md-12 col-sm-6">
                                <div class="form-group">
                                    <div class="inform-tool">
                                        <label class="form-label" for="fw-mobile-number">Description</label>
                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Write at least 100 words, give as much detail as possible about your business mission, why and how you do it "></em>
                                    </div>
                                    <div class="form-control-wrap">
                                        <textarea name="description" class="form-control form-control-sm textarea_cstm_foerm main__description" id="cf-default-textarea" spellcheck="false">@if(!empty($p)){{ $p->profile_description}}@endif</textarea>
                                        <div class="error-main-desc main_err"></div>
                                    </div>
                                </div>
                            </div>

                            <?php

                                $option_arr = [];    
                                if(!empty($p)){
                                    if($p->service_categories != ''){
                                        $get_uns_cat_data = unserialize($p->service_categories);
                                        foreach ($get_uns_cat_data as $data) {
                                            $option_arr[] = $data['service_type'];
                                        }
                                    }
                                }  

                                // dd($option_arr);       

                                if (!empty($p) && $p->i_deliver_online_sessions=='true') {
                                    $i_deliver_online_sessions__val = "true";
                                    $i_deliver_online_sessions__check = "checked";
                                    if(in_array('option1', $option_arr)){
                                        $i_deliver_online_sessions__dataval = "true";
                                    }else{
                                        $i_deliver_online_sessions__dataval = "false";
                                    }
                                }else{
                                    $i_deliver_online_sessions__val = "false";
                                    $i_deliver_online_sessions__check = "";
                                    $i_deliver_online_sessions__dataval = "false";
                                }
        
                                if (!empty($p) && $p->i_travel_to_you=='true') {
                                    $i_travel_to_you__val = "true";
                                    $i_travel_to_you__check = "checked";
                                    if(in_array('option2', $option_arr)){
                                        $i_travel_to_you__dataval = "true";
                                    }else{
                                        $i_travel_to_you__dataval = "false";
                                    }
                                }else{
                                    $i_travel_to_you__val = "false";
                                    $i_travel_to_you__check = "";
                                    $i_travel_to_you__dataval = "false";
                                }
        
                                if (!empty($p) && $p->you_travel_to_me=='true') {
                                    $you_travel_to_me__val = "true";
                                    $you_travel_to_me__check = "checked";
                                    if(in_array('option3', $option_arr)){
                                        $you_travel_to_me__dataval = "true";
                                    }else{
                                        $you_travel_to_me__dataval = "false";
                                    }
                                }else{
                                    $you_travel_to_me__val = "false";
                                    $you_travel_to_me__check = "";
                                    $you_travel_to_me__dataval = "false";
                                }
        
                                if (!empty($p) && $p->i_send_products_to_you=='true') {
                                    $i_send_products_to_you__val = "true";
                                    $i_send_products_to_you__check = "checked";
                                    if(in_array('option4', $option_arr)){
                                        $i_send_products_to_you__dataval = "true";
                                    }else{
                                        $i_send_products_to_you__dataval = "false";
                                    }
                                }else{
                                    $i_send_products_to_you__val = "false";
                                    $i_send_products_to_you__check = "";
                                    $i_send_products_to_you__dataval = "false";
                                }
                            ?>


                            <div class="col-md-12 col-sm-12">
                                <h5>What best describes your business?</h5>
                            </div>

                            <div class="business-describe--sec">
                                <div class="row business_describe">
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form_labl_check">
                                            <div class="form-control-wrap"><input type="checkbox" id="i_deliver_online_sessions" data-value="<?php echo $i_deliver_online_sessions__dataval ?>" name="i_deliver_online_sessions" <?php echo $i_deliver_online_sessions__check; ?> onchange="check__loc(this)" value="false" >I deliver online services</div>
                                        </div>
                                        <div class="form_labl_check">
                                            <div class="form-control-wrap"><input type="checkbox" id="i_travel_to_you" data-value="<?php echo $i_travel_to_you__dataval ?>" name="i_travel_to_you" <?php echo $i_travel_to_you__check; ?> onchange="check__loc(this)" value="false" >I travel to the customer for mobile services</div>
                                        </div>
                                    </div>
        
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form_labl_check">
                                            <div class="form-control-wrap"><input type="checkbox" id="you_travel_to_me" data-value="<?php echo $you_travel_to_me__dataval ?>" name="you_travel_to_me" <?php echo $you_travel_to_me__check; ?> onchange="check__loc(this)" value="false" >The customer travels to me at my location </div>
                                        </div>
                                        <div class="form_labl_check">
                                            <div class="form-control-wrap"><input type="checkbox" id="i_send_products_to_you" data-value="<?php echo $i_send_products_to_you__dataval ?>" name="i_send_products_to_you" <?php echo $i_send_products_to_you__check; ?> onchange="check__loc(this)" value="false" >I send products to the customer </div>
                                        </div>
                                    </div>
                                </div>
    
                                <div class="error-business-describe main_err"></div>


                                <div class="col-md-12 col-sm-12 mt-4">
                                    <h5 class="mb-2 mt-2">What is your Order Journey?</h5>
                                </div>
                                <div class="row business_describe">
                                    <div class="col-md-6 col-sm-6 mt-1">
                                        <div class="form_labl_check">
                                            <div class="form-control-wrap d-flex align-items-center gap-2 h-auto">
                                                <input type="radio" id="manual_operation_order_journey" name="order_journey" value="0" <?php echo isset($user->order_journey) && $user->order_journey == 0 ? 'checked' : '' ?> >
                                                <label for="manual_operation_order_journey">Option 1 (Manual Operation) <br>
                                                    <small>This option is the Manual Operation, in which seller completes order manually</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 mt-1">
                                        <div class="form_labl_check">
                                            <div class="form-control-wrap d-flex align-items-center gap-2 h-auto">
                                                <input type="radio" id="discount_code_order_journey" name="order_journey" value="1" <?php echo isset($user->order_journey) && $user->order_journey == 1 ? 'checked' : '' ?> >
                                                <label for="discount_code_order_journey">Option 2 (Discount Code) <br>
                                                    <small>In this option, seller provides 100% discount codes to the customers</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-md-12">
                                    <div class="setps_cstm_btns">
                                        <button type="button" class="btn stepscstm step0" id="step0">Save </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- ============== Main Profile End ================= Step 0 -->





                    <!-- ============== Services & Products Start ================= Step 1 -->
                    <div class="nk-wizard-head step1__heading both__data">
                        <input type="hidden" id="partner_order_journey" value="{{isset($user->order_journey) && $user->order_journey == 1 ? 1 : 0}}">
                        <?php 
                            $tab_title = "Services & Products";
                            if($main__type == 'service'){
                                $tab_title = "Services";
                            }
                            if($main__type == 'product'){
                                $tab_title = "Products";
                            }
                            if($main__type == 'both'){
                                $tab_title = "Services & Products";
                            }
                        ?>
                        <h5><?= $tab_title ?></h5>
                    </div>
                    <div class="nk-wizard-content wizard_cstm_content step1__data both__data">
                        <div class="field_wrapper_falit_cat">

                            <span class="services_error" style="color: red;"></span>
                            <?php // $show__two_button = $main__type == 'both' ? 'flex' : 'none' ?> 
                            <!-- <div class="row justify-content-center mb-4" style="display: <?php // echo $show__two_button ?>">
                                <div class="col-md-3 text-right">
                                    <div class="cstm_AddRemove1">
                                        <a href="javascript:void(0);" class="add_button_cat service_only" title="Add field">Add Service <em class="icon ni ni-plus"></em></a>
                                    </div>
                                </div>
                                <div class="col-md-3 text-left">
                                    <div class="cstm_AddRemove1">
                                        <a href="javascript:void(0);" class="add_button_cat product_only" title="Add field">Add Product <em class="icon ni ni-plus"></em></a>
                                    </div>
                                </div>
                            </div> -->

                            <div class="row justify-content-center mb-4">

                                <?php if($main__type == 'both' || $main__type == 'service'): ?>
                                    <div class="col-md-3 text-center">
                                        <div class="cstm_AddRemove1">
                                            <a href="javascript:void(0);" class="add_button_cat service_only" title="Add field">Add Service <em class="icon ni ni-plus"></em></a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if($main__type == 'both' || $main__type == 'product'): ?>
                                    <div class="col-md-3 text-center">
                                        <div class="cstm_AddRemove1">
                                            <a href="javascript:void(0);" class="add_button_cat product_only" title="Add field">Add Product <em class="icon ni ni-plus"></em></a>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="col-lg-12">
                                    <div class="error-main-add main_err mt-3"></div>
                                </div>

                            </div>


                            <?php $show__main_title = $main__type == 'both' ? 'none' : 'block' ?> 
                            <div class="" style="display: <?= $show__main_title ?>" >
                                <h5>Add <?= $title__text ?></h5>
                            </div>

                            <?php 
                                if(!empty($p) && !empty($p->service_categories) ){
                                    $cat=unserialize($p->service_categories);
                                    if(!empty($cat)){
                                    foreach($cat as $key=> $ca){
                                        $title__text = $title__text;
                                        if($ca['service_type'] == 'option4'){
                                            $title__text = "Product";
                                            $saved_type_in_db = "product";
                                        }else{
                                            $title__text = "Service";
                                            $saved_type_in_db = "service";
                                        }
                                    ?>
                                    <div class="row cstm_multiselects_blocks gy-3 ser_name  main__box__<?= $saved_type_in_db ?> count_service <?= $key == 0 ? 'first__time' : '' ?>" style="<?= $key == 0 ? 'display: flex;' : '' ?>" >

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Name</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What <?= $title__text ?> are you offering?"></em>
                                                </div>
                                                <?php 
                                                    if( isset($ca['is_online']) && $ca['is_online']!='false'){
                                                        $selected_ser = "checked";
                                                        $value4 = $ca['is_online'];
                                                    }else{
                                                        $selected_ser = "";
                                                        $value4 = "false";
                                                    }
                                                ?>
                                                <div class="form-control-wrap"><input type="text"  class="form-control" id="service_name" value="<?php echo $ca['name']; ?>" name="service_name[<?php echo $key  ?>][name]" /></div>
                                            </div>
                                        </div>

                                        @if(isset($user->order_journey) && $user->order_journey == 1)
                                            <div class="col-md-12 redeem_url_val_dv">
                                                <div class="form-group">
                                                    <div class="inform-tool">
                                                        <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Code Redeem URL</label>
                                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Redeem URL for this <?= $title__text ?>"></em>
                                                    </div>
                                                    <div class="form-control-wrap">
                                                        <input type="url" class="form-control redeem_url_val" value="<?php echo isset($ca['redeem_url']) && $ca['redeem_url'] != '' ? $ca['redeem_url'] : ''; ?>" name="service_name[<?php echo $key ?>][redeem_url]" />
                                                    </div>
                                                </div>
                                            </div>  
                                        @endif

                                        <?php $show__product_form = $saved_type_in_db == 'product' ? 'block' : 'none' ?> 
                                        <div class="col-lg-6 col-md-12 product_form_sec" style="display: <?= $show__product_form ?>">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="product__form">Select <span class="main___title"><?= $title__text ?></span> Form</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the form of <?= $title__text ?>"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <div class="w-100" id="prod_product_form_<?php echo $key ?>">
                                                        <div class="services_label">
                                                            <select class="w-100 form-control cstm_input_form product_form_select" name="service_name[<?php echo $key ?>][product_form]" id="prod_product_<?php echo $key ?>" title="<?php echo $key ?>">
                                                                <option <?php echo isset($ca['product_form']) && $ca['product_form'] == 'physical' ? 'selected' : '' ?> value="physical">Physical Product</option>
                                                                <option <?php echo isset($ca['product_form']) && $ca['product_form'] == 'non_physical' ? 'selected' : '' ?> value="non_physical">Non-physical Product</option> 
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-lg-6 col-md-12">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="payment__type">Select <span class="main___title"><?= $title__text ?></span> Paymant Type</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the paymant Type of <?= $title__text ?>"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <select class="form-control cstm_input_form payment__type" id="payment__type" >
                                                        <option <?php echo isset($ca['service_subscription']) && $ca['service_subscription'] == '0' ? 'selected' : '' ?> value="one_time_payment">One Time Payment</option>
                                                        <option <?php echo isset($ca['service_subscription']) && $ca['service_subscription'] != '0' ? 'selected' : '' ?> value="subscription_payment">Subscription/Recurring Payment</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-12">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="gender_type">Select <span class="main___title"><?= $title__text ?></span> for Gender (if any)</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the <?= $title__text ?> for specific gender"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <select class="form-control cstm_input_form gender_type" id="gender_type" name="service_name[<?php echo $key ?>][gender_type]">
                                                        <option value="">--</option>
                                                        <option <?php echo isset($ca['gender_type']) && $ca['gender_type'] == 'male' ? 'selected' : '' ?> value="male">Male</option>
                                                        <option <?php echo isset($ca['gender_type']) && $ca['gender_type'] == 'female' ? 'selected' : '' ?> value="female">Female</option>
                                                        <option <?php echo isset($ca['gender_type']) && $ca['gender_type'] == 'no-preference' ? 'selected' : '' ?> value="no-preference">No Preference</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>




                                        <div class="col-lg-6 col-md-6 service__subscription" style="display: none;">
                                            <div class="form-group">
                                                <div class="inform-tool">    
                                                    <label class="form-label"><span class="main___title"><?= $title__text ?></span> Subscription Period</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What subscription period is applied for <?= $title__text ?>"></em>
                                                </div>	
                                                <div class="form-control-wrap">
                                                    <div class="ser_subscription w-100" id="ser_subscription_<?php echo $key ?>">
                                                        <div class="services_label">
                                                            <select class="w-100 form-control cstm_input_form " name="service_name[<?php echo $key ?>][service_subscription]" id="subscription_<?php echo $key ?>" title="<?php echo $key ?>">
                                                                <option <?php echo isset($ca['service_subscription']) && $ca['service_subscription'] == '0' ? 'selected' : '' ?> value="0">Select</option>
                                                                <option <?php echo isset($ca['service_subscription']) && $ca['service_subscription'] == 'days_7' ? 'selected' : '' ?> value="days_7">Every 7 Days</option> 
                                                                <option <?php echo isset($ca['service_subscription']) && $ca['service_subscription'] == 'days_14' ? 'selected' : '' ?> value="days_14">Every 14 Days</option> 
                                                                <option <?php echo isset($ca['service_subscription']) && $ca['service_subscription'] == 'days_28' ? 'selected' : '' ?> value="days_28">Every 28 Days</option> 
                                                                <option <?php echo isset($ca['service_subscription']) && $ca['service_subscription'] == 'monthly' ? 'selected' : '' ?> value="monthly">Every Month</option> 
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> 


                                        <?php if($is_business_company_category_exist == 1) : ?>

                                            <div class="col-lg-6 col-md-6">
                                                <div class="form-group">
                                                    <div class="inform-tool">    
                                                        <label class="form-label"><span class="main___title"><?= $title__text ?></span> Business Category</label>
                                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Business Category for this <?= $title__text ?>"></em>
                                                    </div>	
                                                    <div class="form-control-wrap">
                                                        <select class="form-control cstm_input_form business_company_category text-capitalize" id="business_company_category" name="service_name[<?php echo $key ?>][business_company_category]">
                                                            <option value="">Select</option>
                                                            @foreach($business_company_category as $busi_category)
                                                                <?php
                                                                    $get_b_name = '';
                                                                    $get_b_name_data = App\Models\Main_categories::where('id', $busi_category)->first();
                                                                    if($get_b_name_data){
                                                                        $get_b_name = $get_b_name_data->name;
                                                                    }
                                                                ?>
                                                                <option <?= !empty($ca['business_company_category']) && $ca['business_company_category'] == $busi_category ? 'selected' : ''; ?> value="{{$busi_category}}">{{$get_b_name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div> 

                                        <?php endif; ?>


                                        <div class="col-lg-6 col-md-12">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service__cat">Category</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the category that the <?= $title__text ?> fits into (e.g. Fitness for Personal Training)"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    @php
                                                        $selected_categories = !empty($ca['service__cat']) ? explode(',', $ca['service__cat']) : [];
                                                    @endphp
                                                    <select class="form-control cstm_input_form subscription__category cstm_multiselects_form" id="service__cat" name="service_name[<?php echo $key ?>][service__cat][]" multiple>
                                                        
                                                        @foreach($get_user_cat as $category)
                                                            <option data-subscription-category="{{$category->subscription_category}}" <?= in_array($category['category_id'], $selected_categories) ? 'selected' : '' ?> value="{{$category->category_id}}">{{$category->category_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div> 

                                        <div class="col-lg-6 col-md-12">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service__ser">Service</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the service"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    @php
                                                        $selected_services = !empty($ca['service__ser']) ? explode(',', $ca['service__ser']) : [];
                                                    @endphp
                                                    <select class="form-control cstm_input_form cstm_multiselects_form" id="service__ser" name="service_name[<?php echo $key ?>][service__ser][]" multiple>
                                                        
                                                        @foreach($get_service_as_per_user_cat_arr as $ser)
                                                            <option <?= in_array($ser['service_id'], $selected_services) ? 'selected' : '' ?> value="{{$ser['service_id']}}">{{$ser['service_name']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div> 

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Description</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Give detail of the <?= $title__text ?> eg. <?= $title__text ?> length, goal, who’s it aimed at, what the user receives etc. Use key words that assist in AI searches."></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <textarea class="form-control cstm_input_form " id="service_name" name="service_name[<?php echo $key  ?>][service_desc]" ><?= $ca['service_desc'] ?? '';  ?></textarea>

                                                    <input type="hidden" name="service_name[<?php echo $key ?>][search_description]" value="<?php echo isset($ca['search_description']) && $ca['search_description'] != '' ? $ca['search_description'] : '';  ?>">

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-12 service__type_width">
                                            <div class="form-group">
                                                <div class="inform-tool">    
                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Type</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select how you deliver this <?= $title__text ?> (e.g You come to me for a Gym Membership)"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <select class="form-control cstm_input_form service__type" id="service_name" name="service_name[<?php echo $key  ?>][service_type]">
                                                        <option value="">Select</option>

                                                        <?php if (!empty($p) && $p->i_deliver_online_sessions == "true" && $saved_type_in_db == 'service') : ?>
                                                            <option <?= !empty($ca['service_type']) && $ca['service_type'] == 'option1' ? 'selected' : ''; ?> value="option1">I deliver online services</option>
                                                        <?php endif; ?>

                                                        <?php if (!empty($p) && $p->i_travel_to_you == "true" && $saved_type_in_db == 'service') : ?>
                                                            <option <?= !empty($ca['service_type']) && $ca['service_type'] == 'option2' ? 'selected' : ''; ?> value="option2">I travel to the customer for mobile services </option>
                                                        <?php endif; ?>    

                                                        <?php if (!empty($p) && $p->you_travel_to_me == "true" && $saved_type_in_db == 'service') : ?>    
                                                            <option <?= !empty($ca['service_type']) && $ca['service_type'] == 'option3' ? 'selected' : ''; ?> value="option3">The customer travels to me at my location </option>
                                                        <?php endif; ?>

                                                        <?php if (!empty($p) && $p->i_send_products_to_you == "true" && $saved_type_in_db == 'product') : ?>    
                                                            <option <?= !empty($ca['service_type']) && $ca['service_type'] == 'option4' ? 'selected' : ''; ?> value="option4">I send products to the customer </option>
                                                        <?php endif; ?>

                                                        <?php if (!empty($p) && ($p->i_deliver_online_sessions != "true" && $p->i_travel_to_you != "true" && $p->you_travel_to_me != "true" && $p->i_send_products_to_you != "true")) : ?>
                                                            <option value="option1">I deliver online services</option>
                                                            <option value="option2">I travel to the customer for mobile services</option>
                                                            <option value="option3">The customer travels to me at my location</option>
                                                            <option value="option4">I send products to the customer</option>
                                                        <?php endif; ?>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <?php $show__service_dur = $main__type == 'service' ? 'block' : 'none' ?> 
                                        <div class="col-lg-4 col-md-6 service__dur" style="display: <?= $show__service_dur ?>" >
                                            <div class="form-group ser_duration">
                                                <div class="inform-tool">    
                                                    <label class="form-label services_class" for="service_length_<?php echo $key  ?>"><span class="main___title"><?= $title__text ?></span> Duration</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the <?= $title__text ?>?"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <div class="ser_hour_min" id="ser_hour_min_<?php echo $key ?>">
                                                        <div class="services_label">
                                                            <label class="form-label" for="service_hours_<?php echo $key  ?>">Hours</label> 
                                                            <select name="service_name[<?php echo $key  ?>][hours]" onchange="funhours(this)" id="hours_<?php echo $key  ?>" title="<?php echo $key  ?>">
                                                                <?php 
                                                                    for($i=0; $i<=12; $i++)
                                                                    {
                                                                        $value = str_pad($i, 2, '0', STR_PAD_LEFT);
                                                                        $selected = '';
                                                                        $_ca_hours = $ca['hours'] ?? '';
                                                                        if($_ca_hours){
                                                                            if($value == $_ca_hours){
                                                                                $selected = 'selected';
                                                                            }
                                                                        }
                                                                        echo "<option value=".$value." ".$selected.">".$value."</option>";
                                                                    }
                                                                ?> 
                                                            </select> 
                                                        </div>
                                                        <div class="services_label">                                
                                                            <label class="form-label" for="service_min_<?php echo $key  ?>">Minutes</label> 
                                                            <select name="service_name[<?php echo $key  ?>][minutes]" onchange="funminutes(this)" id="minutes_<?php echo $key  ?>" title="<?php echo $key ?>">
                                                                <?php 
                                                                    for($k=0; $k<=59; $k++)
                                                                    {
                                                                        $value1 = str_pad($k, 2, '0', STR_PAD_LEFT);
                                                                        $selected1 = '';
                                                                        $ca_minut = $ca['minutes'] ?? '';
                                                                        if($ca_minut){
                                                                            if($value1 == $ca_minut){
                                                                                $selected1 = 'selected';
                                                                            }
                                                                        }
                                                                        echo "<option value=".$value1." ".$selected1.">".$value1."</option>";
                                                                    }
                                                                ?> 
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                       

                                        <?php if($show_multilocation_data != 1): ?>

                                            <input type="hidden" class="form-control" id="service_cost_val_<?php echo $key  ?>" name="service_name[<?php echo $key  ?>][cost]" value="<?php echo $ca['price'];  ?>" />

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <div class="inform-tool">    
                                                        <label class="form-label" for="service_cost"><span class="main___title"><?= $title__text ?></span> Cost (£)</label>
                                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How much is the <?= $title__text ?>? £ in the left box and pennies in the right box)"></em>
                                                    </div>
                                                    <div class="form-control-wrap">
                                                        <div class="price_1_2" id="price_1_2_<?php echo $key;?>">
                                                            <input type="number" class="form-control" id="service_cost1_<?php echo $key;  ?>" name="service_name1[<?php echo $key ?>][cost]" value="<?php echo $ca['price'];  ?>" onblur="sercost(<?php echo $key;  ?>)" /> 
                                                            <b>.</b> 
                                                            <input type="number" class="form-control" id="service_cost2_<?php echo $key  ?>" name="service_name2[<?php echo $key  ?>][cost]" onblur="sercost2(<?php echo $key  ?>)" value="<?php echo $ca['price2']  ?>" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endif; ?> 



                                        <!-- ================ show multilocation price fields start ================ -->
                                        <br>
                                        <?php if($show_multilocation_data == 1): ?>
                                            <?php if(count($multi_location) > 0) : ?>  <h6 class="mt-4 mb-4 multi-loc">Multi-location Prices:</h6> <hr><?php endif; ?>
                                            <input type="hidden" name="service_name[<?php echo $key ?>][is_multi_location_enabled]" value="1" />
                                            <?php foreach($multi_location as $loc_key => $location): ?>
                                                <div class="col-lg-9 m-0">
                                                    <p class="m-0"><b>Set Price for location:</b></p>
                                                    <p class="m-0"><small><?php echo $location['postcode'] ?> <br> <?php echo $location['business_address'] ?>, <?php echo $location['city'] ?><br><?php echo $location['country'] ?></small></p>
                                                </div>
                                                <div class="col-md-3 m-0">
                                                    <div class="form-group">
                                                        <label class="form-label"><span class="main___title"><?= $title__text ?></span> Cost (£)</label>
                                                        <div class="form-control-wrap with_cross">
                                                            <!-- Add cost input -->
                                                            <input type="text" value="<?php echo $ca['multi_location']['cost'][$loc_key]; ?>" class="form-control w-75" min="0" name="service_name[<?php echo $key ?>][multi_location][cost][<?php echo $loc_key ?>]" />
                                                            <div class="remove_location">
                                                                <a href="javascript:void(0);" class="remove_location_cross"><em class="icon ni ni-cross"></em></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Add hidden input for each part of the address -->
                                                <input type="hidden" name="service_name[<?php echo $key ?>][multi_location][address][<?php echo $loc_key ?>][full_address]" value="<?php echo isset($location['business_address']) && $location['business_address'] != '' ? $location['business_address'] .', '. $location['city'] .', '. $location['country'] .', '. $location['postcode'] : '' ?>" />
                                                            
                                                <input type="hidden" name="service_name[<?php echo $key ?>][multi_location][address][<?php echo $loc_key ?>][business_address]" value="<?php echo isset($location['business_address']) && $location['business_address'] != '' ? $location['business_address'] : '' ?>" />
                                                
                                                <input type="hidden" name="service_name[<?php echo $key ?>][multi_location][address][<?php echo $loc_key ?>][city]" value="<?php echo isset($location['city']) && $location['city'] != '' ? $location['city'] : '' ?>" />
                                                
                                                <input type="hidden" name="service_name[<?php echo $key ?>][multi_location][address][<?php echo $loc_key ?>][country]" value="<?php echo isset($location['country']) && $location['country'] != '' ? $location['country'] : '' ?>" /> 
                                                
                                                <input type="hidden" name="service_name[<?php echo $key ?>][multi_location][address][<?php echo $loc_key ?>][postcode]" value="<?php echo isset($location['postcode']) && $location['postcode'] != '' ? $location['postcode'] : ''  ?>" />

                                                <hr>
                                            <?php endforeach; ?>   
                                        <?php else: ?>
                                            <input type="hidden" name="service_name[<?php echo $key ?>][is_multi_location_enabled]" value="0">
                                        <?php endif; ?>    
                                        <!-- ================ show multilocation price fields end ================ -->


                                     
                                        <!-- ================= show image fields start ================= -->

                                        <!-- image 0 -->
                                        <div class="col-lg-4 col-md-6 product__image">
                                            <div class="upload-wrapper">
                                            <div class="form-group prod__ima">
                                                <div class="inform-tool-image">
                                                <div class="inner-upload" >
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                                    <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 1</label>
                                                </div>
                                                    <?php if(isset($ca['product_image']) && $ca['product_image'] != '') : ?>
                                                <div class="image__view">
                                                    <img src="{{ url('image/product/' . $ca['product_image']) }}">
                                                </div>
                                            <?php endif; ?>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <input type="file" class="form-control cstm_input_form "  name="service_name[<?php echo $key ?>][product_image]" value="<?= $ca['product_image'] ?? '';  ?>" />
                                                    <input type="hidden" name="service_name[<?php echo $key ?>][current_image]" value="<?= $ca['product_image'] ?? ''; ?>" />
                                                </div>
                                            </div> 
                                            </div> 
                                        </div>

                                        <!-- image 1 -->
                                        <div class="col-lg-4 col-md-6 product__image">
                                            <div class="upload-wrapper">
                                            <div class="form-group prod__ima">
                                                <div class="inform-tool-image">
                                                <div class="inner-upload" >
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 2</label>
                                                </div>
                                                <?php if(isset($ca['product_image_1']) && $ca['product_image_1'] != '') : ?>
                                                    <div class="image__view">
                                                        <img src="{{ url('image/product/' . $ca['product_image_1']) }}">
                                                    </div>
                                                <?php endif; ?> 
                                                </div>
                                                <div class="form-control-wrap">
                                                <input type="file" class="form-control cstm_input_form "  name="service_name[<?php echo $key ?>][product_image_1]" value="<?= $ca['product_image_1'] ?? '';  ?>" />
                                                
                                                <input type="hidden" name="service_name[<?php echo $key ?>][current_image_1]" value="<?= $ca['product_image_1'] ?? ''; ?>" />
                                            </div>
                                            </div> 
                                            </div> 
                                        </div>

                                        <!-- image 2 -->
                                        <div class="col-lg-4 col-md-6 product__image">
                                            <div class="upload-wrapper">
                                            <div class="form-group prod__ima">
                                                <div class="inform-tool-image">
                                                <div class="inner-upload" >
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 3</label>
                                                </div>
                                                <?php if(isset($ca['product_image_2']) && $ca['product_image_2'] != '') : ?>
                                                <div class="image__view">
                                                    <img src="{{ url('image/product/' . $ca['product_image_2']) }}">
                                                </div>
                                                    <?php endif; ?> 
                                                </div>
                                                <div class="form-control-wrap">
                                                    <input type="file" class="form-control cstm_input_form " name="service_name[<?php echo $key ?>][product_image_2]" value="<?= $ca['product_image_2'] ?? '';  ?>" />
                                                    
                                                    <input type="hidden" name="service_name[<?php echo $key ?>][current_image_2]" value="<?= $ca['product_image_2'] ?? ''; ?>" />
                                                </div>
                                            </div> 
                                            </div> 
                                        </div>

                                        <!-- image 3 -->
                                        <div class="col-lg-4 col-md-6 product__image">
                                            <div class="upload-wrapper">
                                            <div class="form-group prod__ima">
                                                <div class="inform-tool-image">
                                                <div class="inner-upload" >
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 4</label>
                                                </div>
                                                <?php if(isset($ca['product_image_3']) && $ca['product_image_3'] != '') : ?>
                                                <div class="image__view">
                                                    <img src="{{ url('image/product/' . $ca['product_image_3']) }}">
                                                </div>
                                                    <?php endif; ?> 
                                                </div>
                                                <div class="form-control-wrap">
                                                    <input type="file" class="form-control cstm_input_form " name="service_name[<?php echo $key ?>][product_image_3]" value="<?= $ca['product_image_3'] ?? '';  ?>" />
                                                    
                                                    <input type="hidden" name="service_name[<?php echo $key ?>][current_image_3]" value="<?= $ca['product_image_3'] ?? ''; ?>" />
                                                </div>
                                            </div> 
                                            </div> 
                                        </div>
                                        
                                        <!-- image 4 -->
                                        <div class="col-lg-4 col-md-6 product__image">
                                            <div class="upload-wrapper">
                                            <div class="form-group prod__ima">
                                                <div class="inform-tool-image">
                                                <div class="inner-upload" >
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 5</label>
                                                </div>
                                                <?php if(isset($ca['product_image_4']) && $ca['product_image_4'] != '') : ?>
                                                <div class="image__view">
                                                    <img src="{{ url('image/product/' . $ca['product_image_4']) }}">
                                                </div>
                                                <?php endif; ?>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <input type="file" class="form-control cstm_input_form "  name="service_name[<?php echo $key ?>][product_image_4]" value="<?= $ca['product_image_4'] ?? '';  ?>" />
                                                    
                                                    <input type="hidden" name="service_name[<?php echo $key ?>][current_image_4]" value="<?= $ca['product_image_4'] ?? ''; ?>" />
                                                </div>
                                            </div> 
                                            </div> 
                                        </div>

                                        <!-- ================= show image fields end ================= -->


                                        <!-- ================= show extra fields start ================= -->

                                        <div class="col-lg-12 detail_feature">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Details & Features</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Details & Features"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[<?php echo $key ?>][detail_feature]"><?php echo $ca['detail_feature'] ?? '';  ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 purchase_info">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Purchase Information</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Purchase Information"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[<?php echo $key ?>][purchase_info]"><?php echo $ca['purchase_info'] ?? '';  ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 refund">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Refunds</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add refund details"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[<?php echo $key ?>][refund]"><?php echo $ca['refund'] ?? '';  ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 shipping_return" style="display: none;">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Shipping & Returns Details</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Shipping & Returns Details"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[<?php echo $key ?>][shipping_return]"><?php echo $ca['shipping_return'] ?? '';  ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ================= show extra fields end ================= -->

                                        
                                        
                                        <!-- ================ show shipping fields start ================ -->
                                        <?php if($saved_type_in_db == 'product' ) : ?>  
                                            <div class="row col-lg-12 shipping_fields">
                                                <h6 class="mt-4 mb-4 multi-loc">Shipping:</h6>
                                                <div class="col-md-2 col-sm-6 mt-0 mb-4">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form-label" for="shipping_minimum_days">Min Days</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Write minimum number of days that the <?= $title__text ?> will be shipped?"></em>
                                                        </div>
                                                        <div class="form-control-wrap">
                                                            <input type="number" min="1" class="form-control form_control_cstm edit-cstm" id="shipping_minimum_days" value="<?php echo $ca['shipping_minimum_days'] ?? '';  ?>" name="service_name[<?php echo $key ?>][shipping_minimum_days]" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-6 mt-0 mb-4">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form-label" for="shipping_maximum_days">Max Days</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Write maximum number of days that the <?= $title__text ?> will be shipped?"></em>
                                                        </div>
                                                        <div class="form-control-wrap">
                                                            <input type="number" min="1" class="form-control form_control_cstm edit-cstm" id="shipping_maximum_days" value="<?php echo $ca['shipping_maximum_days'] ?? '';  ?>" name="service_name[<?php echo $key ?>][shipping_maximum_days]" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-12 mt-0 mb-4">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form-label" for="shipping_chargeable">Is Shipping Chargeable?</label>
                                                        </div>
                                                        <div class="form-control-wrap">
                                                            <select class="form-control cstm_input_form shipping_chargeable" id="shipping_chargeable" name="service_name[<?php echo $key ?>][shipping_chargeable]">
                                                                <option <?php echo isset($ca['shipping_chargeable']) && $ca['shipping_chargeable'] == 0 ? 'selected' : '' ?> value="0">No</option>
                                                                <option <?php echo isset($ca['shipping_chargeable']) && $ca['shipping_chargeable'] == 1 ? 'selected' : '' ?> value="1">Yes</option>              
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-6 mt-0 mb-4 shipping_cost" style="display: none;">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form-label" for="shipping_cost">Shipping Cost (£)</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What will be the cost of shipping for this <?= $title__text ?>?"></em>
                                                        </div>
                                                        <div class="form-control-wrap">
                                                            <input type="text" min="1" class="form-control form_control_cstm edit-cstm" id="shipping_cost" value="<?php echo $ca['shipping_cost'] ?? '';  ?>" name="service_name[<?php echo $key ?>][shipping_cost]" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>    
                                        <!-- ================ show shipping fields end ================ -->








                                        
                                        <?php if($key==0){ ?>
                                            <?php $add__more_remove_for_both = $main__type == 'both' ? 'none' : 'block' ?> 
                                            <div class="cstm_AddRemove" style="display: <?= $add__more_remove_for_both ?>" >
                                                <?php 
                                                    $add_extra_class = '';
                                                    if($main__type == 'product'){
                                                        $add_extra_class = 'product_only';
                                                    }
                                                    if($main__type == 'service'){
                                                        $add_extra_class = 'service_only';
                                                    }
                                                ?>
                                                <!-- <a href="javascript:void(0);" class="add_button_cat <?= $add_extra_class ?>" title="Add field">Add More <em class="icon ni ni-plus"></em></a> -->
                                            </div>

                                            <div class="cstm-remove-btn">
                                                <a href="javascript:void(0);" class="remove_button_cat__first" onclick="clear_data_first()" ><em class="icon ni ni-trash"></em></a>
                                            </div>

                                        <?php } else { ?>
                                            <div class="cstm-remove-btn">
                                                <a href="javascript:void(0);" class="remove_button_cat"><em class="icon ni ni-trash"></em></a>
                                            </div>
                                        <?php } ?>

                                    </div>
                            <?php } } } else { ?>
                                <?php $show__main_box = $main__type == 'both' ? 'none' : 'flex' ?>
                                <?php
                                    $add_main_box_class = '';
                                    if($main__type == 'product'){
                                        $add_main_box_class = 'main__box__product';  
                                    }elseif($main__type == 'service'){
                                        $add_main_box_class = 'main__box__service'; 
                                    }
                                ?>
                                <div class="row gy-3 ser_name count_service   first__time   <?= $add_main_box_class ?>  " style="display: <?= $show__main_box ?>" >

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Name</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What <?= $title__text ?> are you offering?"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <input type="text" class="form-control cstm_input_form " id="service_name" name="service_name[0][name]"  />
                                            </div>
                                        </div>
                                    </div>

                                    @if(isset($user->order_journey) && $user->order_journey == 1)
                                        <div class="col-md-12 redeem_url_val_dv">
                                            <div class="form-group">
                                                <div class="inform-tool">
                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Code Redeem URL</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Redeem URL for this <?= $title__text ?>"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <input type="url" class="form-control redeem_url_val" name="service_name[0][redeem_url]" />
                                                </div>
                                            </div>
                                        </div>  
                                    @endif 

                                    <?php $show__product_form = $main__type == 'product' || $main__type == 'both' ? 'block' : 'none' ?> 
                                    <div class="col-lg-6 col-md-12 product_form_sec" style="display: <?= $show__product_form ?>">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="product__form">Select <span class="main___title"><?= $title__text ?></span> Form</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the form of <?= $title__text ?>"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <div class="w-100" id="prod_product_form_0">
                                                    <div class="services_label">
                                                        <select class="w-100 form-control cstm_input_form product_form_select" name="service_name[0][product_form]" id="prod_product_0" title="0">
                                                            <option value="physical">Physical Product</option>
                                                            <option value="non_physical">Non-physical Product</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="col-lg-6 col-md-12">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="payment__type">Select <span class="main___title"><?= $title__text ?></span> Paymant Type</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the paymant Type of <?= $title__text ?>"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <select class="form-control cstm_input_form payment__type" id="payment__type_0" >
                                                    <option value="one_time_payment">One Time Payment</option>
                                                    <option value="subscription_payment">Subscription/Recurring Payment</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-lg-6 col-md-12">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="gender_type">Select <span class="main___title"><?= $title__text ?></span> for Gender (if any)</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the <?= $title__text ?> for specific gender"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <select class="form-control cstm_input_form gender_type" id="gender_type" name="service_name[0][gender_type]">
                                                    <option value="">--</option>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                    <option value="no-preference">No Preference</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-lg-6 col-md-6 service__subscription" style="display: none;">
                                        <div class="form-group">
                                            <div class="inform-tool">    
                                                <label class="form-label"><span class="main___title"><?= $title__text ?></span> Subscription Period</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What subscription period is applied for <?= $title__text ?>"></em>
                                            </div>	
                                            <div class="form-control-wrap">
                                                <div class="ser_subscription w-100" id="ser_subscription_0">
                                                    <div class="services_label">
                                                        <select class="w-100" name="service_name[0][service_subscription]" id="subscription_0" title="0">
                                                            <option value="0">Select</option>
                                                            <option value="days_7">Every 7 Days</option> 
                                                            <option value="days_14">Every 14 Days</option> 
                                                            <option value="days_28">Every 28 Days</option> 
                                                            <option value="monthly">Every Month</option> 
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <?php if($is_business_company_category_exist == 1) : ?>

                                        <div class="col-lg-6 col-md-6">
                                            <div class="form-group">
                                                <div class="inform-tool">    
                                                    <label class="form-label"><span class="main___title"><?= $title__text ?></span> Business Category</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Business Category for this <?= $title__text ?>"></em>
                                                </div>	
                                                <div class="form-control-wrap">
                                                    <select class="form-control cstm_input_form business_company_category text-capitalize" id="business_company_category" name="service_name[0][business_company_category]">
                                                        <option value="">Select</option>
                                                        @foreach($business_company_category as $busi_category)
                                                            <?php
                                                                $get_b_name = '';
                                                                $get_b_name_data = App\Models\Main_categories::where('id', $busi_category)->first();
                                                                if($get_b_name_data){
                                                                    $get_b_name = $get_b_name_data->name;
                                                                }
                                                            ?>
                                                            <option value="{{$busi_category}}">{{$get_b_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div> 

                                    <?php endif; ?>


                                    <div class="col-lg-6 col-md-12">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="service__cat">Category</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the category that the <?= $title__text ?> fits into (e.g. Fitness for Personal Training)"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <select class="form-control cstm_input_form cstm_multiselects_form" id="service__cat" name="service_name[0][service__cat][]" multiple>
                                                    @foreach($get_user_cat as $category)
                                                        <option data-subscription-category="{{$category->subscription_category}}" value="{{$category->category_id}}">{{$category->category_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-12">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="service__ser">Service</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the service"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <select class="form-control cstm_input_form cstm_multiselects_form" id="service__ser" name="service_name[0][service__ser][]" multiple>
                                                    @foreach($get_service_as_per_user_cat_arr as $ser)
                                                        <option value="{{$ser['service_id']}}">{{$ser['service_name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Description</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Give detail of the <?= $title__text ?> eg. <?= $title__text ?> length, goal, who’s it aimed at, what the user receives etc. Use key words that assist in AI searches."></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <textarea class="form-control cstm_input_form " id="service_name" name="service_name[0][service_desc]" ></textarea>

                                                <input type="hidden" name="service_name[0][search_description]" >

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-12 service__type_width">
                                        <div class="form-group">
                                            <div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Type</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select how you deliver this <?= $title__text ?> (e.g You come to me for a Gym Membership)"></em></div>
                                            <div class="form-control-wrap">
                                                <select class="form-control cstm_input_form service__type" id="service_name" name="service_name[0][service_type]">
                                                    <option value="">Select</option>
                                                    <?php if (!empty($p) && $p->i_deliver_online_sessions == "true") : ?>
                                                        <option value="option1">I deliver online services</option>
                                                    <?php endif; ?>
                                                    <?php if (!empty($p) && $p->i_travel_to_you == "true") : ?>
                                                        <option value="option2">I travel to the customer for mobile services</option>
                                                    <?php endif; ?>
                                                    <?php if (!empty($p) && $p->you_travel_to_me == "true") : ?>
                                                        <option value="option3">The customer travels to me at my location</option>
                                                    <?php endif; ?>
                                                    <?php if (!empty($p) && $p->i_send_products_to_you == "true") : ?>
                                                        <option value="option4">I send products to the customer</option>
                                                    <?php endif; ?>
                                                    <?php if (!empty($p) && ($p->i_deliver_online_sessions != "true" && $p->i_travel_to_you != "true" && $p->you_travel_to_me != "true" && $p->i_send_products_to_you != "true")) : ?>
                                                        <option value="option1">I deliver online services</option>
                                                        <option value="option2">I travel to the customer for mobile services</option>
                                                        <option value="option3">The customer travels to me at my location</option>
                                                        <option value="option4">I send products to the customer</option>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <?php $show__service_dur = $main__type == 'service' ? 'block' : 'none' ?>            
                                    <div class="col-lg-4 col-md-6 service__dur" style="display: <?php echo $show__service_dur ?>" >
                                        <div class="form-group"> 
                                            <div class="inform-tool"> <label class="form-label" for="service_length_0"><span class="main___title"><?= $title__text ?></span> Duration</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the <?= $title__text ?>?"></em></div>
                                            <div class="form-control-wrap">
                                                <input type="hidden" class="form-control cstm_input_form" id="service_length_0" name="service_name[0][length]" value="1"/>
                                                <div class="ser_hour_min" id="ser_hour_min_0">
                                                    <div class="services_label">  
                                                        <label class="form-label" for="service_hours_0">Hours</label>
                                                        <select name="service_name[0][hours]" onchange="funhours(this)" id="hours_0" title="0">
                                                            <?php 
                                                                for($i=0; $i<=12; $i++)
                                                                {
                                                                    $value = str_pad($i, 2, '0', STR_PAD_LEFT);
                                                                    echo "<option value=".$value.">".$value."</option>";
                                                                }
                                                            ?> 
                                                        </select> 
                                                    </div>
                                                    <div class="services_label">  
                                                        <label class="form-label" for="service_min_0">Minutes</label> 
                                                        <select name="service_name[0][minutes]" onchange="funminutes(this)" id="minutes_0" title="0">
                                                            <?php 
                                                                for($k=0; $k<=59; $k++)
                                                                {
                                                                    $value1 = str_pad($k, 2, '0', STR_PAD_LEFT);
                                                                    echo "<option value=".$value1.">".$value1."</option>";
                                                                }
                                                            ?> 
                                                        </select>
                                                    </div>
                                                </div>                
                                            </div>
                                        </div>
                                    </div>


                                     <!-- ================ Show normal price if multilocation not exist start ================ -->
                                     <?php if($show_multilocation_data != 1): ?>                              
                                        <div class="col-lg-4 col-md-6">
                                            <input type="hidden" class="form-control" id="service_cost_val_0" name="service_name[0][cost]" value="0" />
                                            <div class="form-group">
                                                <div class="inform-tool"> 
                                                    <label class="form-label" for="service_cost"><span class="main___title"><?= $title__text ?></span> Cost (£)</label>
                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How much is the <?= $title__text ?>? £ in the left box and pennies in the right box)"></em>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <div class="price_1_2" id="price_1_2_0">
                                                        <input type="number" class="form-control" id="service_cost1_0" name="service_name1[0][cost]" onblur="sercost('0')" /> 
                                                        <b>.</b> 
                                                        <input type="number" class="form-control" id="service_cost2_0" name="service_name2[0][cost]" onblur="sercost2('0')"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>    
                                    <!-- ================ Show normal price if multilocation not exist end ================ -->   


                                    <!-- ================ show multilocation price fields start ================ -->
                                    <br> 
                                    <?php if($show_multilocation_data == 1): ?>
                                        <?php if(count($multi_location)>0) : ?>  <h6 class="mt-4 mb-4 multi-loc">Multi-location Prices:</h6> <hr><?php endif; ?>
                                        <input type="hidden" name="service_name[0][is_multi_location_enabled]" value="1" />
                                        <?php foreach($multi_location as $loc_key => $location): ?>
                                            <div class="col-lg-9 m-0">
                                                <p class="m-0"><b>Set Price for location:</b></p>
                                                <p class="m-0"><small><?php echo $location['postcode'] ?> <br> <?php echo $location['business_address'] ?>, <?php echo $location['city'] ?><br><?php echo $location['country'] ?></small></p>
                                            </div>
                                            <div class="col-md-3 m-0">
                                                <div class="form-group">
                                                    <label class="form-label"><span class="main___title"><?= $title__text ?></span> Cost (£)</label>
                                                    <div class="form-control-wrap with_cross">
                                                        <!-- Add cost input -->
                                                        <input type="text" class="form-control w-75" min="0" name="service_name[0][multi_location][cost][<?php echo $loc_key ?>]" />
                                                        <div class="remove_location">
                                                            <a href="javascript:void(0);" class="remove_location_cross"><em class="icon ni ni-cross"></em></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Add hidden input for each part of the address -->
                                            <input type="hidden" name="service_name[0][multi_location][address][<?php echo $loc_key ?>][full_address]" value="<?php echo isset($location['business_address']) && $location['business_address'] != '' ? $location['business_address'] .', '. $location['city'] .', '. $location['country'] .', '. $location['postcode'] : '' ?>" />
                                            <input type="hidden" name="service_name[0][multi_location][address][<?php echo $loc_key ?>][business_address]" value="<?php echo isset($location['business_address']) && $location['business_address'] != '' ? $location['business_address'] : '' ?>" />
                                            <input type="hidden" name="service_name[0][multi_location][address][<?php echo $loc_key ?>][city]" value="<?php echo isset($location['city']) && $location['city'] != '' ? $location['city'] : '' ?>" />
                                            <input type="hidden" name="service_name[0][multi_location][address][<?php echo $loc_key ?>][country]" value="<?php echo isset($location['country']) && $location['country'] != '' ? $location['country'] : '' ?>" />
                                            <input type="hidden" name="service_name[0][multi_location][address][<?php echo $loc_key ?>][postcode]" value="<?php echo isset($location['postcode']) && $location['postcode'] != '' ? $location['postcode'] : '' ?>" />
                                            <hr>
                                        <?php endforeach; ?>   
                                    <?php else: ?>
                                        <input type="hidden" name="service_name[0][is_multi_location_enabled]" value="0">    
                                    <?php endif; ?> 
                                    <!-- ================ show multilocation price fields end ================ --> 






                                    <!-- ================= show image fields start ================= -->

                                    <!-- image 1 -->
                                    <div class="col-lg-4 col-md-6 product__image">
                                        <div class="form-group prod__ima prod__image">
                                            <div class="inform-tool">
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 1</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <input type="file" class="form-control cstm_input_form "  name="service_name[0][product_image]" />
                                                <input type="hidden" name="service_name[0][current_image]" />
                                            </div>
                                        </div>   
                                    </div>

                                    <!-- image 2 -->
                                    <div class="col-lg-4 col-md-6 product__image">
                                        <div class="form-group prod__ima prod__image">
                                            <div class="inform-tool">
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 2</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <input type="file" class="form-control cstm_input_form "  name="service_name[0][product_image_1]" />
                                                <input type="hidden" name="service_name[0][current_image_1]" />
                                            </div>
                                        </div>   
                                    </div>

                                    <!-- image 3 -->
                                    <div class="col-lg-4 col-md-6 product__image">
                                        <div class="form-group prod__ima prod__image">
                                            <div class="inform-tool">
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 3</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <input type="file" class="form-control cstm_input_form "  name="service_name[0][product_image_2]" />
                                                <input type="hidden" name="service_name[0][current_image_2]" />
                                            </div>
                                        </div>   
                                    </div>

                                    <!-- image 4 -->
                                    <div class="col-lg-4 col-md-6 product__image">
                                        <div class="form-group prod__ima prod__image">
                                            <div class="inform-tool">
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 4</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <input type="file" class="form-control cstm_input_form "  name="service_name[0][product_image_3]" />
                                                <input type="hidden" name="service_name[0][current_image_3]" />
                                            </div>
                                        </div>   
                                    </div>

                                    <!-- image 5 -->
                                    <div class="col-lg-4 col-md-6 product__image">
                                        <div class="form-group prod__ima prod__image">
                                            <div class="inform-tool">
                                                <label class="form-label" ><span class="main___title"><?= $title__text ?></span> Image 5</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add <?= $title__text ?> Image"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <input type="file" class="form-control cstm_input_form "  name="service_name[0][product_image_4]" />
                                                <input type="hidden" name="service_name[0][current_image_4]" />
                                            </div>
                                        </div>   
                                    </div>

                                    <!-- ================= show image fields end ================= -->



                                    <!-- ================= show extra fields start ================= -->

                                    <div class="col-lg-12 detail_feature">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Details & Features</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Details & Features"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[0][detail_feature]"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 purchase_info">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Purchase Information</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Purchase Information"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[0][purchase_info]"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 refund">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Refunds</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add refund details"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[0][refund]"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 shipping_return" style="display: none;">
                                        <div class="form-group">
                                            <div class="inform-tool">
                                                <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Shipping & Returns Details</label>
                                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Shipping & Returns Details"></em>
                                            </div>
                                            <div class="form-control-wrap">
                                                <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[0][shipping_return]"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ================= show extra fields end ================= -->   


                                    <!-- ================ show shipping fields start ================ -->
                                    <?php if($main__type == 'product' || $main__type == 'both') : ?>  
                                        <div class="row col-lg-12 shipping_fields" style="display: none;">
                                            <h6 class="mt-4 mb-4 multi-loc">Shipping:</h6>
                                            <div class="col-md-2 col-sm-6 mt-0 mb-4">
                                                <div class="form-group">
                                                    <div class="inform-tool">
                                                        <label class="form-label" for="shipping_minimum_days">Min Days</label>
                                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Write minimum number of days that the <?= $title__text ?> will be shipped?"></em>
                                                    </div>
                                                    <div class="form-control-wrap">
                                                        <input type="number" min="1" class="form-control form_control_cstm edit-cstm" name="service_name[0][shipping_minimum_days]" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-sm-6 mt-0 mb-4">
                                                <div class="form-group">
                                                    <div class="inform-tool">
                                                        <label class="form-label" for="shipping_maximum_days">Max Days</label>
                                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Write maximum number of days that the <?= $title__text ?> will be shipped?"></em>
                                                    </div>
                                                    <div class="form-control-wrap">
                                                        <input type="number" min="1" class="form-control form_control_cstm edit-cstm" name="service_name[0][shipping_maximum_days]" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12 mt-0 mb-4">
                                                <div class="form-group">
                                                    <div class="inform-tool">
                                                        <label class="form-label" for="shipping_chargeable">Is Shipping Chargeable?</label>
                                                    </div>
                                                    <div class="form-control-wrap">
                                                        <select class="required form-control cstm_input_form shipping_chargeable" id="shipping_chargeable" name="service_name[0][shipping_chargeable]">
                                                            <option value="0">No</option>
                                                            <option value="1">Yes</option>              
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 shipping_cost col-sm-6 mt-0 mb-4" style="display: none;">
                                                <div class="form-group">
                                                    <div class="inform-tool">
                                                        <label class="form-label" for="shipping_cost">Shipping Cost (£)</label>
                                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What will be the cost of shipping for this <?= $title__text ?>?"></em>
                                                    </div>
                                                    <div class="form-control-wrap">
                                                        <input type="text" min="1" class="form-control form_control_cstm edit-cstm" id="shipping_cost" name="service_name[0][shipping_cost]" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <!-- ================ show shipping fields end ================ -->


                                   
                                    <?php $add__more_remove_for_both = $main__type == 'both' ? 'none' : 'block' ?> 
                                    <div class="cstm_AddRemove" style="display: <?= $add__more_remove_for_both ?>" >
                                        <?php 
                                            $add_extra_class = '';
                                            if($main__type == 'product'){
                                                $add_extra_class = 'product_only';
                                            }
                                            if($main__type == 'service'){
                                                $add_extra_class = 'service_only';
                                            }
                                        ?>
                                        <!-- <a href="javascript:void(0);" class="add_button_cat <?= $add_extra_class ?>" title="Add field">Add More <em class="icon ni ni-plus"></em></a> -->
                                    </div>

                                    <div class="cstm-remove-btn">
                                        <a href="javascript:void(0);" class="remove_button_cat__first" onclick="clear_data_first()" ><em class="icon ni ni-trash"></em></a>
                                    </div>

                                </div>
                        <?php } ?>
                        </div>
                        <div class="col-md-4">
                            <div class="setps_cstm_btns">
                            <button type="button" class="btn stepscstm step1" id="step1">Save</button>
                            </div>
                        </div>
                    </div>
                    <!-- ============== Services & Products End ================= Step 1 -->




                    @php $show_features = 0; @endphp                         
                    @if($show_features == 1)                        
                        <!-- ============== Features Start ================= Step 2 -->
                        <?php if ($show == 'yes') : ?>
                            <div class="nk-wizard-head step2__heading service__data" >
                                <h5>Features</h5>
                            </div>
                            <div class="nk-wizard-content wizard_cstm_content step2__data service__data main__features">
                                <div class="feature-heading">
                                    <h5>Features</h5>
                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Select the features that you offer"></em>
                                </div>
                                <div class="error-main-facilities main_err"></div>
                                <div class="field_wrapper_falit">
                                    <?php 
                                        if(!empty($p) && !empty($p->facilities) ){
                                            $fac=unserialize($p->facilities);
                                            if(!empty($facilities)){
                                            foreach ($facilities as $key=>$faci) {
                                                if (in_array($faci->fac_name, $fac))
                                                {
                                                    $selected="checked='checked'";     
                                                }else{
                                                    $selected="";
                                                }
                                            ?>
                                            <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="facilities<?php echo $key;   ?>">
                                                <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="facilities<?php echo $key;   ?>" name="facilities<?php echo $key;   ?>"  class="custom_checkboxs" style="" <?php echo $selected ; ?> autocomplete="off"> <span class="spantexts"><?php echo $faci->fac_name;  ?></span> <span class="checkmarks"></span> 
                                            </label>
                                    <?php } } } else {
                                        foreach ($facilities as $key=>$faci) {   
                                    ?>
                                        <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="facilities<?php echo $key;   ?>">
                                            <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="facilities<?php echo $key;   ?>" name="facilities<?php echo $key;   ?>"  class="custom_checkboxs" style=""  autocomplete="off"> <span class="spantexts"><?php echo $faci->fac_name;  ?></span> <span class="checkmarks"></span> 
                                        </label>
                                <?php } }  ?>
                                </div>
                                <div class="col-md-12">
                                    <div class="setps_cstm_btns">
                                    <button type="button" class="btn stepscstm step2" id="step2">Save</button>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <!-- ============== Features End ================= Step 2 -->
                    @endif
                    
                    

                    @php $show_opening_hours = 0; @endphp     
                    @if($show_opening_hours == 1)                    
                        <!-- ============== Opening Hours Start ================= Step 3 -->
                        <?php if ($show == 'yes') : ?>
                            <div class="nk-wizard-head step3__heading service__data">
                                <h5>Opening Hours</h5>
                            </div> 
                            <div class="nk-wizard-content wizard_cstm_content step3__data service__data">
                                <div class="error-main-hours main_err"></div>
                                <div class="row gy-2">
                                    <div class="panel-body">
                                        <div class="ur-form-row">
                                            <div id="unavailable_days" class="ur-form-grid ur-grid-1" >
                                                <div class="ur-field-item tablist_filed_item">
                                                    <div class="form-row validate-required user-registration-validated" id="">
                                                        <div class="inform-tool"><label for="user_login" class="ur-label_lblcstm">Available week days <abbr class="required" title="required">*</abbr></label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What days and hours do you operate?"></em></div>
                                                        <fieldset class="cstmtime_slots">
                                                            <?php
                                                                if(!empty($p) && !empty(unserialize($p->set_services_selected_day)) ){
                                                                    $set_services_selected_day=unserialize($p->set_services_selected_day);
                                                                    $service_timesloat=unserialize($p->service_timesloat);
                                                                    $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
                                                                    if(!empty($set_services_selected_day)){
                                                                        foreach ($days as $key=>$day) {
                                                                            if (in_array($day, $set_services_selected_day)){
                                                                                $selected="checked='checked'";    
                                                                            }else{
                                                                                $selected="";
                                                                            }    
                                                            ?>
                                                            <legend class="screen-reader-text"><span></span></legend>
                                                                <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day<?php echo $key;   ?>">
                                                                    <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="set_services_selected_day<?php echo $key;   ?>" name="set_services_selected_day<?php echo $key;   ?>"  class="custom_checkbox" style="" <?php echo $selected ; ?> autocomplete="off"> 
                                                                    <span class="spantexts"><?php echo $day;  ?></span>
                                                                    <span class="checkmarks"></span>
                                                                </label>
                                                            <?php
                                                                } } } else { 
                                                            ?>
                                                            <legend class="screen-reader-text"><span></span></legend>
                                                                <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day0">
                                                                <input type="checkbox" data-slectedday="0" id="set_services_selected_day0" name="set_services_selected_day0"  class="custom_checkbox" style="" autocomplete="off" > 
                                                                <span class="spantexts">Sunday</span>
                                                                <span class="checkmarks"></span>
                                                            </label>

                                                            <legend class="screen-reader-text"><span></span></legend>
                                                            <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day1">
                                                                <input type="checkbox" data-slectedday="1" id="set_services_selected_day1" name="set_services_selected_day1"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                <span class="spantexts">Monday</span>
                                                                <span class="checkmarks"></span>
                                                            </label>

                                                            <legend class="screen-reader-text"><span></span></legend>
                                                                <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day2">
                                                                <input type="checkbox" data-slectedday="2" id="set_services_selected_day2" name="set_services_selected_day2"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                <span class="spantexts">Tuesday</span>
                                                                <span class="checkmarks"></span>
                                                            </label>

                                                            <legend class="screen-reader-text"><span></span></legend>
                                                            <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day3">
                                                                <input type="checkbox" data-slectedday="3" id="set_services_selected_day3" name="set_services_selected_day3"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                <span class="spantexts">Wednesday</span>
                                                                <span class="checkmarks"></span>
                                                            </label> 

                                                            <legend class="screen-reader-text"><span></span></legend>
                                                            <label class="wpbc-form-checkbox checkboxs_wpbc"  for="set_services_selected_day4">
                                                                <input type="checkbox" data-slectedday="4" id="set_services_selected_day4" name="set_services_selected_day4"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                <span class="spantexts">Thursday</span>
                                                                <span class="checkmarks"></span>
                                                            </label>

                                                            <legend class="screen-reader-text"><span></span></legend>
                                                            <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day5">
                                                                <input type="checkbox" data-slectedday="5" id="set_services_selected_day5" name="set_services_selected_day5"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                <span class="spantexts">Friday</span>
                                                                <span class="checkmarks"></span>
                                                            </label>

                                                            <legend class="screen-reader-text"><span></span></legend>
                                                                <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day6">
                                                                <input type="checkbox" data-slectedday="6" id="set_services_selected_day6" name="set_services_selected_day6" class="custom_checkbox" style=""  autocomplete="off"> 
                                                                <span class="spantexts">Saturday</span>
                                                                <span class="checkmarks"></span>
                                                            </label>

                                                        <?php } ?>

                                                        </fieldset>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="timeslot_selected_id" class="ur-form-grid ur-grid-2">
                                                <div class="ur-field-item">
                                                    <?php
                                                        if(!empty($p) && !empty($p->service_timesloat) ){ ?>
                                                            <div id="days_div0" style="<?php if(empty($service_timesloat['Sunday'])){  echo 'display:none';  }   ?>" class="sunday_div">
                                                                <label class="custm_days">Sunday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field">
                                                                        <div class="cstm_filed_M">
                                                                        <?php if(!empty($service_timesloat['Sunday'])){ foreach($service_timesloat['Sunday'] as $sun){  ?>
                                                                            <div>
                                                                        <input type="time" class="check_valid" value="<?php echo $sun['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Sunday][]">
                                                                        - 
                                                                        <input type="time" value="<?php echo $sun['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Sunday][]">   <a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a></br>
                                                                        </div>
                                                                        <?php  } }else{ ?>
                                                                            <div>
                                                                        <input type="time" class="check_valid"   id="appt_timesloat" name="start_srv_timesloat[Sunday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Sunday][]" >
                                                                        </div>
                                                                        <?php } ?>                       
                                                                        <button class="add_field_button"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div1" style="<?php if(empty($service_timesloat['Monday'])){  echo 'display:none';  }   ?>" class="sunday_div">
                                                                <label class="custm_days">Monday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_mon">
                                                                        <div class="cstm_filed_M">
                                                                        <?php if(!empty($service_timesloat['Monday'])){ foreach($service_timesloat['Monday'] as $mon){  ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" value="<?php echo $mon['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Monday][]" >
                                                                        - 
                                                                        <input type="time" value="<?php echo $mon['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]" >   <a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a></br>
                                                                        </div>
                                                                        <?php  } }else{ ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid"   id="appt_timesloat" name="start_srv_timesloat[Monday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]" >
                                                                        </div>
                                                                        <?php } ?>                       
                                                                        <button class="add_field_button_mon"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div2" style="<?php if(empty($service_timesloat['Tuesday'])){  echo 'display:none';  }   ?>" class="sunday_div">
                                                                <label class="custm_days">Tuesday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_tue">
                                                                        <div class="cstm_filed_M">
                                                                        <?php if(!empty($service_timesloat['Tuesday'])){ foreach($service_timesloat['Tuesday'] as $tue){  ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" value="<?php echo $tue['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]">
                                                                        - 
                                                                        <input type="time" value="<?php echo $tue['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]" >  <a href="#" class="remove_field_tue"><em class="icon ni ni-trash"></em></a>   </br>
                                                                        </div>
                                                                        <?php  } }else{ ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]" >
                                                                        </div>
                                                                        <?php } ?>                           
                                                                        <button class="add_field_button_tue"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div3" style="<?php if(empty($service_timesloat['Wednesday'])){  echo 'display:none';  }   ?>" class="sunday_div">
                                                                <label class="custm_days">Wednesday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_wed">
                                                                        <div class="cstm_filed_M">
                                                                        <?php if(!empty($service_timesloat['Wednesday'])){ foreach($service_timesloat['Wednesday'] as $wed){  ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $wed['start_time'];  ?>" name="start_srv_timesloat[Wednesday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" value="<?php echo $wed['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]" >    <a href="#" class="remove_field_wed"><em class="icon ni ni-trash"></em></a></br>
                                                                        </div>
                                                                        <?php  } }else{ ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]" >
                                                                        </div>
                                                                        <?php } ?>                                   
                                                                        <button class="add_field_button_wed"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div4" style="<?php if(empty($service_timesloat['Thursday'])){  echo 'display:none';  }   ?>"  class="sunday_div">
                                                                <label class="custm_days">Thursday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_thurs">
                                                                        <div class="cstm_filed_M">
                                                                        <?php if(!empty($service_timesloat['Thursday'])){ foreach($service_timesloat['Thursday'] as $thu){  ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $thu['start_time'];  ?>" name="start_srv_timesloat[Thursday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" value="<?php echo $thu['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Thursday][]" ><a href="#" class="remove_field_thu"><em class="icon ni ni-trash"></em></a></br>
                                                                        </div>
                                                                        <?php  } }else{ ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Thursday][]">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Thursday][]" >
                                                                        </div>
                                                                        <?php } ?>                                   
                                                                        <button class="add_field_button_thurs"><em class="icon ni ni-plus"></em></button>                        
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div5" style="<?php if(empty($service_timesloat['Friday'])){  echo 'display:none';  }   ?>"  class="sunday_div">
                                                                <label class="custm_days">Friday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_fri">
                                                                        <div class="cstm_filed_M">
                                                                        
                                                                        <?php if(!empty($service_timesloat['Friday'])){ foreach($service_timesloat['Friday'] as $fri){  ?>
                                                                        <div>
                                                                        <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $fri['start_time'];  ?>" name="start_srv_timesloat[Friday][]">
                                                                        - 
                                                                        <input type="time" class="check_valid" value="<?php echo $fri['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Friday][]" ><a href="#" class="remove_field_fri"><em class="icon ni ni-trash"></em></a></br>
                                                                        </div>
                                                                        <?php  } }else{ ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Friday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Friday][]" >
                                                                        </div>
                                                                        <?php } ?>                           
                                                                        <button class="add_field_button_fri"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div6" style="<?php if(empty($service_timesloat['Saturday'])){  echo 'display:none';  }   ?>"  class="sunday_div">
                                                                <label class="custm_days">Saturday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_sat">
                                                                        <div class="cstm_filed_M">
                                                                        <?php if(!empty($service_timesloat['Saturday'])){ foreach($service_timesloat['Saturday'] as $sat){  ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $sat['start_time'];  ?>" name="start_srv_timesloat[Saturday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" value="<?php echo $sat['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Saturday][]" > <a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a></br>
                                                                        </div>
                                                                        <?php  } }else{ ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Saturday][]">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Saturday][]">
                                                                        </div>
                                                                        <?php } ?>                                   
                                                                        <button class="add_field_button_sat"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div6" style="<?php if(empty($service_timesloat['Saturday'])){  echo 'display:none';  }   ?>"  class="sunday_div">
                                                                <label class="custm_days">Saturday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_sat">
                                                                        <div class="cstm_filed_M">
                                                                        <?php if(!empty($service_timesloat['Saturday'])){ foreach($service_timesloat['Saturday'] as $sat){  ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $sat['start_time'];  ?>" name="start_srv_timesloat[Saturday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" value="<?php echo $sat['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Saturday][]" > <a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a></br>
                                                                        </div>
                                                                        <?php  } }else{ ?>
                                                                            <div>
                                                                            <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Saturday][]" >
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Saturday][]">
                                                                        </div>
                                                                        <?php } ?>                                   
                                                                        <button class="add_field_button_sat"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    <?php } else { ?>
                                                            <div id="days_div0" class="sunday_div">
                                                                <label class="custm_days">Sunday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field">
                                                                        <div class="cstm_filed_M">
                                                                        <input type="time" class="check_valid" id="appt_timesloat_start" name="start_srv_timesloat[Sunday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat_end" name="end_srv_timesloat[Sunday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        <button class="add_field_button"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div1" class="sunday_div">
                                                                <label class="custm_days">Monday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_mon">
                                                                        <div class="cstm_filed_M">
                                                                        <input type="time" class="check_valid"  id="appt_timesloat" name="start_srv_timesloat[Monday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        <button class="add_field_button_mon"> <em class="icon ni ni-plus"></em></button>                     
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div2" class="sunday_div">
                                                                <label class="custm_days">Tuesday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_tue">
                                                                        <div class="cstm_filed_M">
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        <button class="add_field_button_tue"><em class="icon ni ni-plus"></em></button>                      
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div3" class="sunday_div">
                                                                <label class="custm_days">Wednesday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_wed">
                                                                        <div class="cstm_filed_M">
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        <button class="add_field_button_wed"> <em class="icon ni ni-plus"></em></button>                     
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div4" class="sunday_div">
                                                                <label class="custm_days">Thursday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_thurs">
                                                                        <div class="cstm_filed_M">
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Thursday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Thursday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        <button class="add_field_button_thurs"> <em class="icon ni ni-plus"></em></button>                       
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div5" class="sunday_div">
                                                                <label class="custm_days">Friday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_fri">
                                                                        <div class="cstm_filed_M">
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Friday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Friday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        <button class="add_field_button_fri"> <em class="icon ni ni-plus"></em></button>                     
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="days_div6" class="sunday_div">
                                                                <label class="custm_days">Saturday</label>
                                                                <div class="input_fields_wrap timeslotSunday">
                                                                    <div class="input_custom_field_sat">
                                                                        <div class="cstm_filed_M">
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Saturday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        - 
                                                                        <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Saturday][]" data-msg="Required" class="form-control cstm_input_form required">
                                                                        <button class="add_field_button_sat"> <em class="icon ni ni-plus"></em></button>                     
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    <?php } ?>
                                                    <div class=" form-row validate-required user-registration-validated" id="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="setps_cstm_btns">
                                                    <button type="button" class="btn stepscstm step3" id="step3">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <!-- ============== Opening Hours End ================= Step 3 -->
                    @endif




                    <!-- ============== Gallery Start ================= Step 4 -->
                    <div class="nk-wizard-head step4__heading both__data">
                        <h5>Gallery </h5>
                    </div>
                    <span class="gallary_error" style="color: red;"></span>
                    <div class="nk-wizard-content wizard_cstm_content step4__data both__data">
                        <div class="error-main-gallery main_err"></div>
                        <div class="re">
                            <p class="err_msgimg" style="color: red;"></p>
                            <p class="err_msg">
                                <div class="inform-tool"><span>Maximum upload file size is 5MB</span><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add a minimum of 5 photos that show off your business"></em></div>
                            </p>
                        </div>
                        <div class="row gy-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="form_cstm_upload">
                                        <input type="hidden" name="gallary_count" id="gallary_count">
                                        <div class="form-control-wrap">
                                            <div class="input-images"></div>
                                        </div>
                                    </div> 
                                    <div class="gallery-img-pr">
                                        <div class="gallery-img">
                                            <?php
                                                $destinationPath = url("image/user_profile");
                                                foreach ($gallery as $key => $value) {
                                                    $img_name = $destinationPath ."/" . $value['img_name'];
                                            ?>
                                                <img src="<?= $img_name ?>" width="100" height="100">
                                                <input type="hidden" class="gallery_img_input" value="<?= $img_name ?>">
                                            <?php  } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="setps_cstm_btns">
                                    <button type="button" class="btn stepscstm step4" id="step4">Save</button>
                                </div> 
                            </div>  
                        </div>
                    </div>
                    <!-- ============== Gallery End ================= Step 4 -->




                    <!-- ============== Information Start ================= Step 5 -->
                    <?php if ($show == 'yes') : ?>
                        <div class="nk-wizard-head step5__heading service__data">
                            <h5>Information </h5>
                        </div>
                        <div class="nk-wizard-content wizard_cstm_content step5__data service__data">
                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="inform-tool">  <label class="form-label" for="facilities_icon">How to prepare</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Tell your customer how they should get ready for your <?= $title__text ?> including clothing, accessory, expectations. If you are a product please enter the delivery time."></em></div>
                                        <div class="form-control-wrap"><textarea  name="how_to_prepare" class="form-control form-control-sm textarea_cstm how_to_prepare" id="cf-default-textarea" placeholder="Include what to bring, what to wear, and anything else a customer should know. This information will be sent to customer who make a reservation.">@if(!empty($p)){{ $p->how_to_prepare}}@endif</textarea></div>
                                        <div class="error-main-how_to_prepare main_err"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="inform-tool">  <label class="form-label" for="facilities_icon">How to access my location</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Tell your customer how they should get to you. If you are online, type ‘I will send you video call links’. If you are a product, ignore."></em></div>
                                        <div class="form-control-wrap"><textarea  name="how_to_get_there" class="form-control form-control-sm textarea_cstm how_to_get_there" id="cf-default-textarea" placeholder="Add any notes to help customer easily find your location. This information will be sent to customer who make a reservation.">@if(!empty($p)){{ $p->how_to_get_there}}@endif</textarea></div>
                                        <div class="error-main-how_to_get_there main_err"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="setps_cstm_btns">
                                        <button type="button" class="btn stepscstm step5" id="step5">Save</button>
                                    </div> 
                                </div> 
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- ============== Information End ================= Step 5 -->




                    <!-- ============== Customer Terms of Use ================= Step 6 -->
                    <div class="nk-wizard-head step6__heading both__data">
                        <h5>Customer Terms of Use </h5>
                    </div>
                    <div class="nk-wizard-content wizard_cstm_content step6__data both__data">
                        <div class="feature-heading">
                            <h5>Customer Terms of Use</h5>
                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your T&C’s, if you do not have any Kandor T&C’s apply "></em>
                        </div>

                        <?php
                            $content_term = '';
                            $colling_off_period = '';
                            $hours_cop = '';

                            $cancel_1 = '';
                            $cancel_2 = '';
                            $hours_cancel_1 = '';
                            $hours_cancel_2 = '';
                            $refund_1 = '';
                            $refund_2 = '';
                            $hours_refund_2 = '';
                            if(!empty($p)){
                                $content_term = $p->terms_title;
                                if($content_term != ''){
                                    $doc = new DOMDocument();  
                                    $doc->loadHTML($content_term);
                                    $xpath = new DOMXPath($doc);
    
                                    // cop ==============
                                    $colling_off_period = '';
                                    $hours_cop = '';
                                    $cop = $xpath->query("//span[contains(@class, 'new_term_point') and contains(@class, 'cop')]");
    
                                    if ($cop->length > 0) {
                                        $colling_off_period = "cop";
                                        $text_cop = $cop->item(0)->textContent;
                                        preg_match('/refund (\d+) hours/', $text_cop, $matches);
                                        if (isset($matches[1])) {
                                            $hours_cop = $matches[1];
                                            $hours_cop = $hours_cop;
                                        } else {
                                            $hours_cop = '';
                                        }
                                    }
    

                                    // cancelation policy ==========
                                    $cancel_1 = '';
                                    $cancel_2 = '';
                                    $hours_cancel_1 = '';
                                    $hours_cancel_2 = '';
                                    $cancel_1_main_type = '';
                                    $cancel_2_main_type = '';
                                    $cp_1 = $xpath->query("//span[contains(@class, 'new_term_point') and contains(@class, 'cp1')]");
                                    $cp_2 = $xpath->query("//span[contains(@class, 'new_term_point') and contains(@class, 'cp2')]");
                                    // ========== Cancel 1 ==========
                                    if ($cp_1->length > 0) {
                                        $cancel_1 = "cancel_1";
                                        $text_cancel_1 = $cp_1->item(0)->textContent;
                                        preg_match('/charge (\d+) hours/', $text_cancel_1, $matches_hours);
                                        preg_match('/charge (\d+) days/', $text_cancel_1, $matches_days);
                                        if (isset($matches_hours[1])) {
                                            $hours_cancel_1 = $matches_hours[1];
                                            $cancel_1_main_type = 'hours';
                                        }
                                        if (isset($matches_days[1])) {
                                            $hours_cancel_1 = $matches_days[1];
                                            $cancel_1_main_type = 'days';
                                        }
                                    }
                                    // ========== Cancel 2 ==========
                                    if ($cp_2->length > 0) {
                                        $cancel_2 = "cancel_2";
                                        $text_cancel_2 = $cp_2->item(0)->textContent;
                                        preg_match('/within (\d+) hours/', $text_cancel_2, $matches_hours);
                                        preg_match('/within (\d+) days/', $text_cancel_2, $matches_days);
                                        if (isset($matches_hours[1])) {
                                            $hours_cancel_2 = $matches_hours[1];
                                            $cancel_2_main_type = 'hours';
                                        }
                                        if (isset($matches_days[1])) {
                                            $hours_cancel_2 = $matches_days[1];
                                            $cancel_2_main_type = 'days';
                                        }
                                    }


    
                                    // refund ===========
                                    $refund_1 = '';
                                    $refund_2 = '';
                                    $hours_refund_2 = '';
                                    $rf_1 = $xpath->query("//span[contains(@class, 'new_term_point') and contains(@class, 'rf1')]");
                                    $rf_2 = $xpath->query("//span[contains(@class, 'new_term_point') and contains(@class, 'rf2')]");
    
                                    if ($rf_1->length > 0) {
                                        $refund_1 = "refund_1";
                                    }
    
                                    if ($rf_2->length > 0) {
                                        $refund_2 = "refund_2";
                                        $text_refund_2 = $rf_2->item(0)->textContent;
                                        preg_match('/within (\d+) days/', $text_refund_2, $matches);
                                        if (isset($matches[1])) {
                                            $hours_refund_2 = $matches[1];
                                            $hours_refund_2 = $hours_refund_2;
                                        } else {
                                            $hours_refund_2 = '';
                                        }
                                    }
                                }
                            }
                        ?>

                        <div class="row gy-3">
                            <div class="col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label class="form-label" for="fw-mobile-number"></label>
                                    <div class="form-control-wrap">
                                        <div class="custom__terms_con">
                                            <div class="cop">
                                                <h6 class="mb-2">Cooling Off Period:</h6>
                                                <span class="my-2">
                                                    Customers can cancel their order free of charge and receive a full refund 24 hours after purchase.
                                                    <input type="hidden" name="cooling_off_period" value="Customers can cancel their order free of charge and receive a full refund 24 hours after purchase." id="cooling_off_period">
                                                </span>
                                            </div>
                                            <hr>

                                            <?php if($main__type != 'product' || $main__type == 'both' ) : ?>
                                                <div class="cp">
                                                    <h6 class="mb-2">Cancellation Policy:</h6>
                                                    <span>
                                                        Customers can cancel their order free of charge 
                                                        <select class="cancellation_policy_1" name="cancellation_policy_1" id="cancellation_policy_1">
                                                            <option value="">--</option>
                                                            <?php
                                                                // hours loop
                                                                for ($i = 1; $i <= 48; $i++) {
                                                                    $selected = (isset($cancel_1_main_type) && $cancel_1_main_type === 'hours' && $i == $hours_cancel_1) ? 'selected' : '';
                                                                    echo '<option data-main-type="hours" value="Customers can cancel their order free of charge ' . $i . ' hours prior to the booking time." ' . $selected . '>' . $i . ' hours</option>';
                                                                }
                                                                // days loop
                                                                for ($i = 3; $i <= 30; $i++) {
                                                                    $selected = (isset($cancel_1_main_type) && $cancel_1_main_type === 'days' && $i == $hours_cancel_1) ? 'selected' : '';
                                                                    echo '<option data-main-type="days" value="Customers can cancel their order free of charge ' . $i . ' days prior to the booking time." ' . $selected . '>' . $i . ' days</option>';
                                                                }
                                                            ?>
                                                        </select>        
                                                        prior to the booking time.
                                                    </span>
                                                    <br><br>
                                                    <span>
                                                        Customers will be charged in full if they cancel their order within 
                                                        <select class="cancellation_policy_2" name="cancellation_policy_2" id="cancellation_policy_2">
                                                            <option value="">--</option>
                                                            <?php
                                                                // hours loop
                                                                for ($i = 1; $i <= 48; $i++) {
                                                                    $selected = (isset($cancel_2_main_type) && $cancel_2_main_type === 'hours' && $i == $hours_cancel_2) ? 'selected' : '';
                                                                    echo '<option value="Customers will be charged in full if they cancel their order within ' . $i . ' hours prior to the booking time." '.$selected.'>' . $i . ' hours</option>';
                                                                }
                                                                // days loop
                                                                for ($i = 3; $i <= 30; $i++) {
                                                                    $selected = (isset($cancel_2_main_type) && $cancel_2_main_type === 'days' && $i == $hours_cancel_2) ? 'selected' : '';
                                                                    echo '<option value="Customers will be charged in full if they cancel their order within ' . $i . ' days prior to the booking time." '.$selected.'>' . $i . ' days</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                        prior to the booking time.
                                                    </span>
                                                </div>
                                                <hr>
                                            <?php endif; ?>

                                            <?php if($main__type == 'product'  || $main__type == 'both' ) : ?>
                                                <div class="ref">
                                                    <h6 class="mb-2">Refunds:</h6>
                                                    <span>
                                                        <input onchange="refund_show('refund_1')" class="refund_1" type="checkbox" id="nonref" name="refund_1" value="Items are non-refundable" <?php echo $refund_1 == 'refund_1' ? 'checked' : ''  ?>>
                                                        <label class="ml-1" for="nonref"> Items are non-refundable</label>
                                                    </span>
                                                    <div class="my-2">or</div>
                                                    <span>
                                                        Customers can return items and request a refund within 
                                                        <select class="refund_2" name="refund_2" id="refund_2" onchange="refund_show('refund_2')">
                                                            <option value="">Select Days</option>
                                                            <?php
                                                            for ($i = 1; $i <= 14; $i++) {
                                                                $selected_refund_2 = ($i == $hours_refund_2) ? 'selected' : '';
                                                                echo '<option value="Customers can return items and request a refund within ' . $i . ' days after the day the item is received." '.$selected_refund_2.'>' . $i . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                        days after the day the item is received.
                                                    </span>
                                                </div>
                                                
                                            <?php endif; ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-4">
                            <div class="setps_cstm_btns">
                                <button type="button" class="btn stepscstm step6" id="step6">Save</button>
                            </div> 
                        </div>  
                    </div>          
                    <!-- ============== Keywords End ================= Step 6 -->





                    <!-- ============== Accreditation Start ================= Step 7 -->
                    <div class="nk-wizard-head step7__heading both__data">
                        <h5>Accreditation</h5>
                    </div>
                    <div class="nk-wizard-content wizard_cstm_content step7__data both__data">
                        <div class="row">
                            <div class="feature-heading">
                                <h5>Accreditation</h5>
                                <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your accreditation if needed"></em>
                            </div>
                            <span>
                                <input class="show_accreditation" type="checkbox" id="show_accreditation" name="show_accreditation" value="@if(isset($accreditation_data) && $accreditation_data){{$accreditation_data->show_accreditation}}@endif" @if(isset($accreditation_data) && $accreditation_data) @if($accreditation_data->show_accreditation == 1) checked @endif @endif >
                                <label class="ml-1" for="show_accreditation"> Show/Enable Accreditation</label>
                            </span>

                            <div class="mt-3 accreditation_sec">
                                <div class="row">
                                    <div id="container">
                                        <div class="col-lg-12">

                                            @if(count($accreditation) > 0)
                                                @foreach($accreditation as $key => $value)
                                                    <div class="row mt-2 add-edit-button">	
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <div class="form-control-wrap mb-2">
                                                                    <input type="text" name="accreditation_text[]" class="accreditation_text form-control border-1" placeholder = "Accreditation Text" value="{{$value->accreditation_text}}" />
                                                                </div>	
                                                            </div>	
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class="form-group">
                                                                <div class="form-control-wrap mb-2">
                                                                    <input type="file" name="img_name[]" class="img_name form-control border-1" />
                                                                </div>	
                                                            </div>	
                                                        </div>
                                                        <div class="col-lg-4 mb-2">
                                                            <button type="button" class="btn btn-success add-row" style="background: #ff284b;border: 1px solid #ff284b;">Add More</button>
                                                            <button type="button" class="btn btn-danger remove-row" @if($key == 0) style="display:none;" @endif>Remove</button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="row mt-2 add-edit-button">	
                                                    <div class="col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap mb-2">
                                                                <input type="text" name="accreditation_text[]" class="accreditation_text form-control border-1" placeholder = "Accreditation Text" />
                                                            </div>	
                                                        </div>	
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap mb-2">
                                                                <input type="file" name="img_name[]" class="img_name form-control border-1" />
                                                            </div>	
                                                        </div>	
                                                    </div>
                                                    <div class="col-lg-4 mb-2">
                                                        <button type="button" class="btn btn-success add-row" style="background: #ff284b;border: 1px solid #ff284b;">Add More</button>
                                                        <button type="button" class="btn btn-danger remove-row" style="display:none;">Remove</button>
                                                    </div>
                                                </div>
                                            @endif                

                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>






                    </div>
                    <!-- ============== Customer Terms of Use End ================= Step 7 -->



                </form>
            </div>
        </div>

    </div>
</x-app-layout>



<script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js" integrity="sha512-YJgZG+6o3xSc0k5wv774GS+W1gx0vuSI/kr0E0UylL/Qg/noNspPtYwHPN9q6n59CTR/uhgXfjDXLTRI+uIryg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<script>
    $(document).ready(function(){
        function toggleAccreditationSection() {
            if ($("#show_accreditation").prop("checked")) {
                $(".accreditation_sec").show();
            } else {
                $(".accreditation_sec").hide();
            }
        }
        toggleAccreditationSection();
        $("#show_accreditation").on("change click", function() {
            toggleAccreditationSection();
        });
        $(".add-row").click(function(){
            var clone = $("#container .row:first").clone(true);
            clone.find("input").val("");
            clone.find(".remove-row").show();
            $("#container").append(clone);
        });
        $(document).on("click", ".remove-row", function(){
            $(this).closest(".row").remove();
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        let opts = {
        btns: [
                // ['strong', 'em'],
                ['unorderedList', 'orderedList'],
            ],
        }
        $('.main_html_editor').trumbowyg(opts)
        .on('tbwinit', () => {
            //on init
        })
        .on('tbwchange', () => {
            //on change
        })
        .on('keypress', (event) => {
            //on keypress
        });
    });
</script>

<script type="text/javascript">

    var get__main__type = $('#get__main__type').val();
    var is_business_company_category_exist = $('#is_business_company_category_exist').val();

    setTimeout(() => {

        var bus_id  = $("#bus_id").val();
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

        $(document).on("click","#step0", function(){
            if($("#hd_pf_logo").val() == ''){
                if ($('#pf_logo')[0].files.length > 0) {
                    var file = $('#pf_logo')[0].files[0];
                    var file_size = file.size;
                    var file_type = file.type.toLowerCase();
                    var allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml', 'image/webp'];
                    if (file_size > 5000000) {
                        // Swal.fire('Cancelled', 'Please upload an image that is less than 5 MB in size.', 'error');
                        $('.error-main-logo').text('Please upload an image that is less than 5 MB in size.');
                        $('.logo__main').css('border', '1px solid red');
                        return false;
                    } else if (allowed_types.indexOf(file_type) === -1) {
                        // Swal.fire('Cancelled', 'Please upload an image of type: JPEG, PNG, JPG, GIF, SVG, or WebP.', 'error');
                        $('.error-main-logo').text('Please upload an image of type: JPEG, PNG, JPG, GIF, SVG, or WebP.');
                        $('.logo__main').css('border', '1px solid transparent');
                        return false;
                    } else {
                        $("#logo-error").html("");
                    }
                }
            }

            // === uc start ====
            // if($('.main__description').val() == ''){
            //     // Swal.fire('Cancelled', 'Please write the description and description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.', 'error');
            //     $('.error-main-desc').text('Please write the description and description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.');
            //     $('.main__description').css('border', '1px solid red');
            //     return false;
            // }else{
            //     $('.error-main-desc').text('');
            //     $('.main__description').css('border', '1px solid transparent');
            // }

            // if($('.main__description').val() != ''){
            //     // if($('.main__description').val().split(' ').length < 100){
            //     if($('.main__description').val().length < 100){
            //         // Swal.fire('Cancelled', 'Description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.', 'error');
            //         $('.error-main-desc').text('Description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.');
            //         $('.main__description').css('border', '1px solid red');
            //         return false;
            //     }
            // }else{
            //     $('.error-main-desc').text(''); 
            //     $('.main__description').css('border', '1px solid transparent');
            // }
            // === uc end ====

            if( $('#i_deliver_online_sessions').val() == 'false' && $('#i_travel_to_you').val() == 'false' && $('#you_travel_to_me').val() == 'false' && $('#i_send_products_to_you').val() == 'false' ){
                // Swal.fire('Cancelled', 'Please select one of the box that describes your business', 'error');
                $('.error-business-describe').text('Please select one of the box that describes your business');
                $('.business_describe').css('color', 'red');
                return false;
            }else{
                $('.error-business-describe').text('');
                $('.business_describe').css('color', 'unset');
            }   
            

            var file_data = $('#pf_logo').prop('files')[0];
            var hd_pf_logo = $("#hd_pf_logo").val();
            var description = $(".textarea_cstm_foerm").val();
            var pf_contact_name = $("#pf_contact_name").val();
            var fb_link = $("#fb_link").val();
            var insta_link = $("#insta_link").val();
            var in_link = $("#in_link").val();
            var i_deliver_online_sessions = $("#i_deliver_online_sessions").val();
            var i_travel_to_you = $("#i_travel_to_you").val();
            var you_travel_to_me = $("#you_travel_to_me").val();
            var i_send_products_to_you = $("#i_send_products_to_you").val();
            var order_journey = $('input[name="order_journey"]:checked').val();  
            var form_data = new FormData();
            if(file_data == undefined || file_data == '' || file_data == null) {
                form_data.append("pf_logo",'' );
            }else{
                form_data.append("pf_logo",file_data );
            }
            form_data.append("hd_pf_logo",hd_pf_logo );
            form_data.append("description",description );
            form_data.append("pf_contact_name",pf_contact_name );
            form_data.append("fb_link",fb_link );
            form_data.append("insta_link",insta_link );
            form_data.append("in_link",in_link );
            form_data.append("i_deliver_online_sessions",i_deliver_online_sessions );
            form_data.append("i_travel_to_you",i_travel_to_you );
            form_data.append("you_travel_to_me",you_travel_to_me );
            form_data.append("i_send_products_to_you",i_send_products_to_you );
            form_data.append("order_journey",order_journey );
            form_data.append("step", 0);
            form_data.append("_token", CSRF_TOKEN);
            form_data.append("bus_id", bus_id);
            ajax_function(form_data, "first", 0);
        })

        $(document).on("click","#step1", function(){
            var form_data = new FormData();
            var this_name = false;
            var this_cat = false;
            var this_redeem_url = false;
            var this_type = false;
            var this_hours = false;
            var this_price = false;
            var this_service_desc = false;

            var this_business_company_category = false;

            var is_business_company_category_exist = is_business_company_category_exist;

            var main_ser_title = "Service/Product";
            if(get__main__type == 'service'){
                main_ser_title = "Service";
            }
            else if(get__main__type == 'product'){
                main_ser_title = "Product";
            }else{
                main_ser_title = "Service/Product";
            }

            var box_length = $('.ser_name:visible').length;

            if(box_length == 0){
                // Swal.fire('Cancelled','Please add '+main_ser_title,'error')
                $('.error-main-add').text('Please add '+main_ser_title);
                return false;
            }else{

                $('.error-main-add').text('');

                $(document).find('.ser_name').each(function(i) {

                    if ($(this).hasClass('first__time') && $(this).css('display') === 'none') {
                        return true;
                    }
                    
                    var ser_name_input = $(this).find('input[name="service_name['+i+'][name]"]');
                    var ser_name = ser_name_input.val();

                    var ser_gender_type_input = $(this).find('select[name="service_name['+i+'][gender_type]"]');
                    var ser_gender_type = ser_gender_type_input.val();

                    @if(isset($user->order_journey) && $user->order_journey == 1)           
                        var ser_redeem_url_input = $(this).find('input[name="service_name['+i+'][redeem_url]"]');
                        var ser_redeem_url = ser_redeem_url_input.val();
                    @endif

                    var ser_length_input = $(this).find('input[name="service_name['+i+'][length]"]');
                    var ser_length = ser_length_input.val();

                    var price_1_2 = $(this).find('#price_1_2_'+i);
                    var ser_price_input = $(this).find('input[name="service_name1['+i+'][cost]"]');
                    var ser_price = ser_price_input.val();

                    var ser_price2_input = $(this).find('input[name="service_name2['+i+'][cost]"]');
                    var ser_price2 = ser_price2_input.val();

                    var service_desc_input = $(this).find('textarea[name="service_name['+i+'][service_desc]"]');
                    var service_desc = service_desc_input.val();

                    var service_type_input = $(this).find('select[name="service_name['+i+'][service_type]"]'); 
                    var service_type = service_type_input.val(); 

                    var business_company_category = '';
                    if(is_business_company_category_exist == 1){
                        var business_company_category_input = $(this).find('select[name="service_name['+i+'][business_company_category]"]'); 
                        business_company_category = business_company_category_input.val(); 
                    }

                    var service__cat_input = $(this).find('select[name="service_name['+i+'][service__cat][]"]'); 
                    var service__cat = service__cat_input.val(); 

                    var service__ser_input = $(this).find('select[name="service_name['+i+'][service__ser][]"]'); 
                    var service__ser = service__ser_input.val(); 

                    var ser_hour_min = $(this).find('#ser_hour_min_'+i);
                    var service_hours_input = $(this).find('select[name="service_name['+i+'][hours]"]'); 
                    var service_hours = service_hours_input.val(); 

                    var service_minutes_input = $(this).find('select[name="service_name['+i+'][minutes]"]'); 
                    var service_minutes = service_minutes_input.val(); 


                    var service__subscription_input = $(this).find('select[name="service_name['+i+'][service_subscription]"]'); 
                    var service__subscription = service__subscription_input.length > 0 ? service__subscription_input.val() : 0; 

                    var service__search_description_input = $(this).find('select[name="service_name['+i+'][search_description]"]'); 
                    var service__search_description = service__search_description_input.length > 0 ? service__search_description_input.val() : ''; 


                    var product__form_input = $(this).find('select[name="service_name['+i+'][product_form]"]'); 
                    var product__form = product__form_input.length > 0 ? product__form_input.val() : 0; 



                    var detail__feature_input = $(this).find('textarea[name="service_name['+i+'][detail_feature]"]'); 
                    var detail__feature = detail__feature_input.length > 0 ? detail__feature_input.val() : ''; 

                    var purchase__info_input = $(this).find('textarea[name="service_name['+i+'][purchase_info]"]'); 
                    var purchase__info = purchase__info_input.length > 0 ? purchase__info_input.val() : ''; 

                    var refund_input = $(this).find('textarea[name="service_name['+i+'][refund]"]'); 
                    var refund = refund_input.length > 0 ? refund_input.val() : '';
                    
                    var shipping__return_input = $(this).find('textarea[name="service_name['+i+'][shipping_return]"]'); 
                    var shipping__return = shipping__return_input.length > 0 ? shipping__return_input.val() : '';
                    
                    
                    var shipping_minimum_days_input = $(this).find('input[name="service_name['+i+'][shipping_minimum_days]"]'); 
                    var shipping_minimum_days = shipping_minimum_days_input.length > 0 ? shipping_minimum_days_input.val() : ''; 

                    var shipping_maximum_days_input = $(this).find('input[name="service_name['+i+'][shipping_maximum_days]"]'); 
                    var shipping_maximum_days = shipping_maximum_days_input.length > 0 ? shipping_maximum_days_input.val() : '';
                    
                    var shipping_chargeable_input = $(this).find('select[name="service_name['+i+'][shipping_chargeable]"]'); 
                    var shipping_chargeable = shipping_chargeable_input.length > 0 ? shipping_chargeable_input.val() : ''; 

                    var shipping_cost_input = $(this).find('input[name="service_name['+i+'][shipping_cost]"]'); 
                    var shipping_cost = shipping_cost_input.length > 0 ? shipping_cost_input.val() : ''; 




                    // image 1

                    var product_image_input = $(this).find('input[name="service_name['+i+'][product_image]"]');
                    var product_image = product_image_input.length > 0 ? product_image_input[0].files[0] : null;

                    var current_image_input = $(this).find('input[name="service_name['+i+'][current_image]"]');
                    var current_image = current_image_input.val();

                    // image 2

                    var product_image_input_1 = $(this).find('input[name="service_name['+i+'][product_image_1]"]');
                    var product_image_1 = product_image_input_1.length > 0 ? product_image_input_1[0].files[0] : null;

                    var current_image_input_1 = $(this).find('input[name="service_name['+i+'][current_image_1]"]');
                    var current_image_1 = current_image_input_1.val();

                    // image 3

                    var product_image_input_2 = $(this).find('input[name="service_name['+i+'][product_image_2]"]');
                    var product_image_2 = product_image_input_2.length > 0 ? product_image_input_2[0].files[0] : null;

                    var current_image_input_2 = $(this).find('input[name="service_name['+i+'][current_image_2]"]');
                    var current_image_2 = current_image_input_2.val();

                    // image 4

                    var product_image_input_3 = $(this).find('input[name="service_name['+i+'][product_image_3]"]');
                    var product_image_3 = product_image_input_3.length > 0 ? product_image_input_3[0].files[0] : null;

                    var current_image_input_3 = $(this).find('input[name="service_name['+i+'][current_image_3]"]');
                    var current_image_3 = current_image_input_3.val();

                    // image 5

                    var product_image_input_4 = $(this).find('input[name="service_name['+i+'][product_image_4]"]');
                    var product_image_4 = product_image_input_4.length > 0 ? product_image_input_4[0].files[0] : null;

                    var current_image_input_4 = $(this).find('input[name="service_name['+i+'][current_image_4]"]');
                    var current_image_4 = current_image_input_4.val();


                    if(get__main__type == 'both'){
                        var nearestTitleElement = $(this).find('.main___title').first();
                        if (nearestTitleElement.length) {
                            main_ser_title = nearestTitleElement.text();
                        }else{
                            main_ser_title = main_ser_title;
                        }
                    }

                    
                    if ($(this).find('.error-ser-name').length === 0) {
                        ser_name_input.after('<div class="error-ser-name main_err"></div>');
                    }
                    if(ser_name === "" || ser_name === 0 ){
                        this_name = true;
                        $(this).find('.error-ser-name').text('Please fill ' + main_ser_title + ' name');
                        ser_name_input.css('border', '1px solid red');
                    } else {
                        $(this).find('.error-ser-name').text('');
                        ser_name_input.css('border', '1px solid #eee');
                    }


                    @if(isset($user->order_journey) && $user->order_journey == 1)  
                        if ($(this).find('.error-ser-redeem_url').length === 0) {
                            ser_redeem_url_input.after('<div class="error-ser-redeem_url main_err"></div>');
                        }
                        if(ser_redeem_url === "" || ser_redeem_url === 0 ){
                            this_redeem_url = true;
                            $(this).find('.error-ser-redeem_url').text('Please fill ' + main_ser_title + ' redeem url');
                            ser_redeem_url_input.css('border', '1px solid red');
                        } else {
                            $(this).find('.error-ser-redeem_url').text('');
                            ser_redeem_url_input.css('border', '1px solid #eee');
                        }
                    @endif




                    // if(service_desc == "" || service_desc.split(' ').length < 25){
                    //     this_service_desc = true;
                    // }

                    // comment this start

                    // if ($(this).find('.error-ser-desc').length === 0) {
                    //     service_desc_input.after('<div class="error-ser-desc main_err"></div>');
                    // }
                    // if(service_desc == "" || service_desc.split(' ').length < 25){
                    //     this_service_desc = true;
                    //     $(this).find('.error-ser-desc').text('Description must be a minimum of 25 characters. Please be as detailed as possible about your '+main_ser_title+'. Bullet points are not sufficient.');
                    //     service_desc_input.css('border', '1px solid red');
                    // } else {
                    //     $(this).find('.error-ser-desc').text('');
                    //     service_desc_input.css('border', '1px solid #eee');
                    // }

                    // comment this end

                    if(is_business_company_category_exist == 1){
                        if ($(this).find('.error-ser-business_company_category').length === 0) {
                            business_company_category_input.after('<div class="error-ser-business_company_category main_err"></div>');
                        }
                        if(business_company_category === ""){
                            this_business_company_category = true;
                            $(this).find('.error-ser-business_company_category').text('Please select '+main_ser_title+' business category');
                            business_company_category_input.css('border', '1px solid red');
                        } else {
                            $(this).find('.error-ser-type').text('');
                            business_company_category_input.css('border', '1px solid #eee');
                        }
                    }

                    if ($(this).find('.error-ser-cat-name').length === 0) {
                        service__cat_input.after('<div class="error-ser-cat-name main_err"></div>');
                    }
                    if(service__cat.length === 0 ){
                        this_cat = true;
                        $(this).find('.error-ser-cat-name').text('Please select at-least one ' + main_ser_title + ' category');
                        service__cat_input.css('border', '1px solid red');
                    } else {
                        $(this).find('.error-ser-cat-name').text('');
                        service__cat_input.css('border', '1px solid #eee');
                    }


                    // if(service_type === ""){
                    //     this_type = true;
                    // }
                    if ($(this).find('.error-ser-type').length === 0) {
                        service_type_input.after('<div class="error-ser-type main_err"></div>');
                    }
                    if(service_type === ""){
                        this_type = true;
                        $(this).find('.error-ser-type').text('Please fill '+main_ser_title+' type');
                        service_type_input.css('border', '1px solid red');
                    } else {
                        $(this).find('.error-ser-type').text('');
                        service_type_input.css('border', '1px solid #eee');
                    }




                    // // if(service_hours === "" || service_hours === "00"){
                    // //     if(service_minutes === "" || service_minutes === "00"){
                    // //        this_hours = true;
                    // //     }else{
                    // //        this_hours = false;
                    // //     }
                    // // }
                    // if ($(this).find('.error-service-hours').length === 0) {
                    //     ser_hour_min.after('<div class="error-service-hours main_err"></div>');
                    // }
                    // if(service_hours === "" || service_hours === "00"){
                    //     if(service_minutes === "" || service_minutes === "00"){
                    //         this_hours = true;
                    //         $(this).find('.error-service-hours').text('Please fill '+main_ser_title+' duration');
                    //         service_hours_input.css('border', '1px solid red');
                    //         service_minutes_input.css('border', '1px solid red');
                    //     } else {
                    //         $(this).find('.error-service-hours').text('');
                    //         service_hours_input.css('border', '1px solid #eee');
                    //         service_minutes_input.css('border', '1px solid #eee');
                    //     }
                    // }else{
                    //     $(this).find('.error-service-hours').text('');
                    //     service_hours_input.css('border', '1px solid #eee');
                    //     service_minutes_input.css('border', '1px solid #eee');
                    // }




                    // if(ser_price === "" || ser_price === 0 ){
                    //     this_price = true;
                    // }

                    // comment this start

                    // if ($(this).find('.error-ser-price').length === 0) {
                    //     price_1_2.after('<div class="error-ser-price main_err"></div>');
                    //     ser_price_input.css('border', '1px solid red');
                    //     ser_price2_input.css('border', '1px solid red');
                    // }
                    // if(ser_price === "" || ser_price === 0 ){
                    //     this_price = true;
                    //     $(this).find('.error-ser-price').text('Please fill '+main_ser_title+' price');
                    // } else {
                    //     $(this).find('.error-ser-price').text('');
                    //     ser_price_input.css('border', '1px solid #eee');
                    //     ser_price2_input.css('border', '1px solid #eee');
                    // }

                    // comment this end

                    form_data.append("service_name["+i+"][name]", ser_name);
                    form_data.append("service_name["+i+"][gender_type]", ser_gender_type);
                    
                    @if(isset($user->order_journey) && $user->order_journey == 1)  
                        form_data.append("service_name["+i+"][redeem_url]", ser_redeem_url);
                    @endif

                    form_data.append("service_name["+i+"][length]", ser_length);
                    form_data.append("service_name["+i+"][cost]", ser_price);
                    form_data.append("service_name["+i+"][cost2]", ser_price2);
                    form_data.append("service_name["+i+"][service_desc]", service_desc);
                    form_data.append("service_name["+i+"][service_type]", service_type);
                    form_data.append("service_name["+i+"][service__cat]", service__cat);
                    form_data.append("service_name["+i+"][service__ser]", service__ser);
                    form_data.append("service_name["+i+"][service_hours]", service_hours);
                    form_data.append("service_name["+i+"][service_minutes]", service_minutes);
                    form_data.append("service_name["+i+"][search_description]", service__search_description);
                    form_data.append("service_name["+i+"][service_subscription]", service__subscription);
                    form_data.append("service_name["+i+"][product_form]", product__form);
                    form_data.append("service_name["+i+"][detail_feature]", detail__feature);
                    form_data.append("service_name["+i+"][purchase_info]", purchase__info);
                    form_data.append("service_name["+i+"][refund]", refund);
                    form_data.append("service_name["+i+"][shipping_return]", shipping__return);

                    form_data.append("service_name["+i+"][shipping_minimum_days]", shipping_minimum_days);
                    form_data.append("service_name["+i+"][shipping_maximum_days]", shipping_maximum_days);
                    form_data.append("service_name["+i+"][shipping_chargeable]", shipping_chargeable);
                    form_data.append("service_name["+i+"][shipping_cost]", shipping_cost);


                    $('input[name^="service_name[' + i + '][multi_location][cost]"]').each(function(costIndex) {
                        var cost = $(this).val() || '';
                        form_data.append("service_name[" + i + "][multi_location][cost][" + costIndex + "]", cost);
                        // Retrieve and add the associated address fields using the index
                        var full_address = $('input[name="service_name[' + i + '][multi_location][address][' + costIndex + '][full_address]"]').val() || '';
                        var business_address = $('input[name="service_name[' + i + '][multi_location][address][' + costIndex + '][business_address]"]').val() || '';
                        var city = $('input[name="service_name[' + i + '][multi_location][address][' + costIndex + '][city]"]').val() || '';
                        var country = $('input[name="service_name[' + i + '][multi_location][address][' + costIndex + '][country]"]').val() || '';
                        var postcode = $('input[name="service_name[' + i + '][multi_location][address][' + costIndex + '][postcode]"]').val() || '';
                    
                        // Append address data for this location
                        form_data.append("service_name[" + i + "][multi_location][address][" + costIndex + "][full_address]", full_address);
                        form_data.append("service_name[" + i + "][multi_location][address][" + costIndex + "][business_address]", business_address);
                        form_data.append("service_name[" + i + "][multi_location][address][" + costIndex + "][city]", city);
                        form_data.append("service_name[" + i + "][multi_location][address][" + costIndex + "][country]", country);
                        form_data.append("service_name[" + i + "][multi_location][address][" + costIndex + "][postcode]", postcode);
                    });



                    form_data.append("service_name["+i+"][business_company_category]", business_company_category);


                    if (product_image) {
                        form_data.append("service_name[" + i + "][product_image]", product_image);
                    }else{
                        form_data.append("service_name[" + i + "][current_image]", current_image);
                    }

                    if (product_image_1) {
                        form_data.append("service_name[" + i + "][product_image_1]", product_image_1);
                    }else{
                        form_data.append("service_name[" + i + "][product_image_1]", current_image_1);
                    }

                    if (product_image_2) {
                        form_data.append("service_name[" + i + "][product_image_2]", product_image_2);
                    }else{
                        form_data.append("service_name[" + i + "][product_image_2]", current_image_2);
                    }

                    if (product_image_3) {
                        form_data.append("service_name[" + i + "][product_image_3]", product_image_3);
                    }else{
                        form_data.append("service_name[" + i + "][product_image_3]", current_image_3);
                    }

                    if (product_image_4) {
                        form_data.append("service_name[" + i + "][product_image_4]", product_image_4);
                    }else{
                        form_data.append("service_name[" + i + "][product_image_4]", current_image_4);
                    }

                })
            }


            form_data.append("_token", CSRF_TOKEN);
            form_data.append("step", 1);
            form_data.append("bus_id", bus_id);

            // if(this_name === true){
            //     Swal.fire('Cancelled','Please fill '+main_ser_title+' name','error')
            //     return false;
            // }

            // if(this_price === true){
            //     Swal.fire('Cancelled','Please fill '+main_ser_title+' price','error')
            //     return false;
            // }

            // if(this_type === true){
            //     Swal.fire('Cancelled','Please fill '+main_ser_title+' type','error')
            //     return false;
            // }

            // if(this_hours === true){
            //     Swal.fire('Cancelled','Please fill service duration','error')
            //     return false;
            // }

            // if(this_service_desc === true){
            //     Swal.fire('Cancelled','Description must be a minimum of 25 characters. Please be as detailed as possible about your '+main_ser_title+'. Bullet points are not sufficient.','error')
            //     return false;
            // }

            @if(isset($user->order_journey) && $user->order_journey == 1)  
                if(this_name === true || this_redeem_url === true || this_price === true || this_type === true || this_business_company_category === true || this_service_desc === true){
                    return false;
                }
            @else
                if(this_name === true || this_price === true || this_type === true || this_business_company_category === true || this_service_desc === true){
                    return false;
                }
            @endif

            ajax_function(form_data, '' , 1);
        })

        var show_features = 0;
        if(show_features == 1){
            // ======= features start =======
            $(document).on("click","#step2", function(){
                var count = $(".custom_checkboxs[type='checkbox']:checked").length;
                if(count > 0){
                    $('.main__features .error-main-facilities').text('');
                    $('.main__features .checkboxs_wpbc').css('border', '1px solid #5F8670');
    
                    var form_data = new FormData();
                    $('.custom_checkboxs:checkbox:checked').each(function(i){
                        var facilities = $(this).attr('name');
                        form_data.append(facilities, 'on');
                    });
                    form_data.append("_token", CSRF_TOKEN);
                    form_data.append("bus_id", bus_id);
                    form_data.append("step", 2);
                    ajax_function(form_data, '' , 2);
                }else{
                    // Swal.fire('Cancelled','Please select atleast one option','error')
                    $('.main__features .error-main-facilities').text('Please select atleast one option');
                    $('.main__features .checkboxs_wpbc').css('border', '1px solid red');
                    return false;
                }
            })
            // ======= features end =======
        }

        var show_time_slots = 0;
        if(show_time_slots == 1){
            // ======= time slots start =======
            $(document).on("click","#step3", function(){
                $('.error-main-hours').text('');
                var count = $(".cstmtime_slots input[type='checkbox']:checked").length;
                if(count > 0){
                    var form_data = new FormData();
                    var arr = [];
                    var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    var start_time__ = false;
                    var end_time__ = false;
                    var start_time_count = 0; 
                    var isValidend = false; 
                    $.each(days, function(i, day) {
                        var hop = 0
                        $('.sunday_div:visible input[name="start_srv_timesloat['+day+'][]"]').each(function(x){
                            var start_time = $(this).val();
                            var end_time = $('input[name="end_srv_timesloat['+day+'][]"]').eq(hop).val();
                            if (start_time >= end_time) {
                                isValidend = true;
                            }
                            if(start_time === 0 || start_time === "" ){
                                start_time__ = true;                          
                            }
                            hop++
                            start_time_count++;
                            form_data.append("start_srv_timesloat["+day+"]["+x+"]",start_time );
                        })
                        $('.sunday_div:visible input[name="end_srv_timesloat['+day+'][]"]').each(function(x){
                            var end_time = $(this).val();
                            if(end_time === 0 || end_time === "" ){
                                end_time__ = true;                          
                            }
                            form_data.append("end_srv_timesloat["+day+"]["+x+"]",end_time );
                        })
                    })
                    form_data.append("start_time_count",start_time_count );
                    $('.custom_checkbox:checkbox:checked').each(function(i){
                        var set_services_selected_day = $(this).attr('name');
                        form_data.append(set_services_selected_day,'on' );
                    })
                    var weeks = [];
                    $('.custom_checkbox:checkbox:checked').each(function(i){
                        var week = $(this).next('.spantexts').html();
                        weeks.push(week);;
                    })
                    var weeksString = weeks.join(',');
                    form_data.append('weeks', weeksString);

                    if(start_time__){
                        // Swal.fire('Cancelled','Please select start time','error')
                        $('.error-main-hours').text('Please select start time');
                        return false;
                    }else{$('.error-main-hours').text('');}

                    if(end_time__){
                        // Swal.fire('Cancelled','Please select end time','error')
                        $('.error-main-hours').text('Please select end time');
                        return false;
                    }else{$('.error-main-hours').text('');}

                    if(isValidend){
                        // Swal.fire('Cancelled','Start time must be less than end time.','error')
                        $('.error-main-hours').text('Start time must be less than end time.');
                        return false;
                    }else{$('.error-main-hours').text('');}

                    var overlap = false;
                    $('.sunday_div:visible').each(function(x) {
                        var arr_start = [];
                        var end_start = [];
                        var log_start = $(this).find('[name*="start_srv_timesloat"]');
                        var log_end = $(this).find('[name*="end_srv_timesloat"]');
                        console.log(log_start.length)
                        if (log_start.length > 1) {
                            for (let i = 0; i < log_start.length; i++) {
                                var startValue1 = log_start.eq(i).val();
                                var endValue1 = log_end.eq(i).val();                   
                                arr_start.push(startValue1);
                                end_start.push(endValue1);
                            }
                            for (var i = 0; i < arr_start.length; i++) {
                                for (var j = 0; j < arr_start.length; j++) {
                                    if (i !== j && (
                                        (arr_start[i] >= arr_start[j] && arr_start[i] < end_start[j]) ||
                                        (arr_start[i] <= arr_start[j] && end_start[i] > arr_start[j])
                                    )) {
                                        overlap = true;
                                        break;
                                    }
                                }
                                if (overlap) {
                                    break;
                                }
                            }
                        }
                    });

                    if (overlap) {
                        // Swal.fire('Cancelled','Time overlap. Please adjust your time schedule.','error')
                        $('.error-main-hours').text('Time overlap. Please adjust your time schedule.');
                        return false;
                    }else{$('.error-main-hours').text('');} 

                    form_data.append("_token", CSRF_TOKEN);
                    form_data.append("step", 3);
                    form_data.append("bus_id", bus_id);
                    ajax_function(form_data, '' , 3);
                }else{
                    // Swal.fire('Cancelled','Please select atleast one option','error')
                    $('.error-main-hours').text('Please select atleast one option');
                    return false;
                }
            })
            // ======= time slots end =======
        }


        $(document).on("click","#step4", function(){
            var isValidimg = false;
            const totalImages = $("input[name*='gallery_images']")[0].files.length;
            var gallery_img_input = $(".gallery_img_input").val();
            if(gallery_img_input){
                isValidimg = true;
            }else{
                if(totalImages == 0 || totalImages < 3){
                    isValidimg = false;
                }else{
                    isValidimg = true;
                }
            }
            // === uc start ====
            // if(isValidimg==false){
            //     // Swal.fire('Cancelled','Please upload image','error')
            //     $('.error-main-gallery').text('Gallery requires a minimum of 3 images. You must upload at least 3 images to continue');
            //     $('.form_cstm_upload .input-images').css('border', '1px solid red');
            //     return false;
            // }else{
            //     $('.error-main-gallery').text('');
            //     $('.form_cstm_upload .input-images').css('border', '1px solid #eee');
            // }
            // === uc end ====
            var form_data = new FormData();
            let images = $("input[name*='gallery_images']")[0];
            for (let i = 0; i < totalImages; i++) {
                form_data.append('gallery_images['+i+']', images.files[i]);
            }
            form_data.append('totalImages', totalImages);
            form_data.append("_token", CSRF_TOKEN);
            form_data.append("step", 4);
            form_data.append("bus_id", bus_id);
            ajax_function(form_data, "gallery"  , 4);
        })

        $(document).on("click","#step5", function(){
            var how_to_prepare = $(".how_to_prepare").val();
            var how_to_get_there = $(".how_to_get_there").val();

            // === uc start ====
            // if(how_to_prepare == '' || how_to_prepare.split(' ').length < 15){
            //     $(".error-main-how_to_prepare").text('Description must be a minimum of 15 characters. Please be as detailed as possible. Bullet points are not sufficient.')
            //     $(".how_to_prepare").css('border', '1px solid red');
            //     return false;
            // }else{
            //     $(".error-main-how_to_prepare").text('')
            //     $(".how_to_prepare").css('border', '1px solid #eee');
            // }

            // if(how_to_get_there == '' || how_to_get_there.split(' ').length < 15){
            //     $(".error-main-how_to_get_there").text('Description must be a minimum of 15 characters. Please be as detailed as possible. Bullet points are not sufficient.')
            //     $(".how_to_get_there").css('border', '1px solid red');
            //     return false;
            // }else{
            //     $(".error-main-how_to_get_there").text('')
            //     $(".how_to_get_there").css('border', '1px solid #eee');
            // }
            // === uc end ====

            var form_data = new FormData();
            form_data.append("how_to_prepare",how_to_prepare );
            form_data.append("how_to_get_there",how_to_get_there );
            form_data.append("_token", CSRF_TOKEN);
            form_data.append("step", 5);
            form_data.append("bus_id", bus_id);
            ajax_function(form_data, '' , 5);
        })

        $(document).on("click","#step6", function(){
            var form_data = new FormData();
            var terms_title = $(".terms_title").val();
            // add custom terms start ====
            var cooling_off_period = $(".cooling_off_period").val();
            var cancellation_policy_1 = $(".cancellation_policy_1").val();
            var cancellation_policy_2 = $(".cancellation_policy_2").val();
            var refund_1 = $(".refund_1").val();
            var refund_2 = $(".refund_2").val();
            // add custom terms end ====
            form_data.append("terms_title",terms_title );
            // add custom terms start ====
            form_data.append("cooling_off_period",cooling_off_period);
            form_data.append("cancellation_policy_1",cancellation_policy_1);
            form_data.append("cancellation_policy_2",cancellation_policy_2);
            form_data.append("refund_1",refund_1);
            form_data.append("refund_2",refund_2);
            // add custom terms end ====
            
            form_data.append("_token", CSRF_TOKEN);
            form_data.append("step", 6);
            form_data.append("bus_id", bus_id);
            ajax_function(form_data, '' , 6);
        })

        $(document).on("click","#step7", function(){
            // accreditation start ======
            var show_accreditation = $('#show_accreditation').is(':checked') ? 1 : 0;
            form_data.append('show_accreditation', show_accreditation);
            $('.accreditation_text').each(function(index) {
                const textValue = $(this).val();
                form_data.append(`accreditation[${index}][text]`, textValue);
            });
            $('.img_name').each(function(index) {
                const fileInput = $(this)[0];
                if (fileInput.files.length > 0) {
                    form_data.append(`accreditation[${index}][img]`, fileInput.files[0]);
                }
            });
            // accreditation end =====
            form_data.append("_token", CSRF_TOKEN);
            form_data.append("step", 7);
            form_data.append("bus_id", bus_id);
            ajax_function(form_data, '' , 7);
        })

        function ajax_function(form_data , extra = '',count_pr = ''){
            $.ajax({        
                url:"/multistep_data",
                type: "POST",
                data: form_data,    
                contentType: false,
                cache: false,
                processData: false,   
                beforeSend: function() {
                    if(extra == "first"){
                        $("#step1").css("pointer-events", "none");    
                        $(".actions").css("pointer-events", "none");    
                    }                    
                },
                success:function(data){

                    if(count_pr == 0){
                        location.reload();
                    }

                    if(data){
               
                        if(extra == "gallery"){
                            $(".gallery-img").html(data);
                            $(".delete-image").trigger("click")
                        }

                        if(extra == "first"){
                            $("#bus_id").val(data);
                            $(".actions").removeAttr("style");
                            $("#step1").removeAttr("style");
                        }
                        if(extra == "last"){
                            setProgressBar(100)
                            location.reload();
                        }

                    $(".show-loader").remove();
                        $("#success_msg").addClass('alert-success').html("profile updated")
                        setTimeout(function(){ $('#success_msg').removeClass('alert-success').html(""); }, 5000);
                    }
                },

                error: function(xhr, status, error) {
                    $(".actions").removeAttr("style");
                    $.each(xhr.responseJSON.errors, function (key, item) {
                        $("#success_msg").addClass('alert-danger').html(item)
                        setTimeout(function(){ $('#success_msg').removeClass('alert-danger').html(""); }, 5000);
                    });
                    return false;
                }
            });
        }

        function setProgressBar(curStep){ 
            percent = curStep;
            console.log(percent);
            $(".progress-bar")
            .css("width",percent+"%")
            .html(percent+"%");   
        }

        $('a[href="#next"').click(function(){
            let current = $(this).closest("div").prev().find("div[aria-hidden='false']").attr('id');
            console.log('current next ' , current);

            var show_features = 0;
            var show_time_slots = 0;

            // add comment start =====
            if(get__main__type == 'product'){
                if(current == 'wizard-01-p-0'){setProgressBar(2)}
                if(current == 'wizard-01-p-1'){setProgressBar(25)}
                if(current == 'wizard-01-p-2'){setProgressBar(48)}
                if(current == 'wizard-01-p-3'){setProgressBar(72)}
                if(current == 'wizard-01-p-4'){setProgressBar(96)}
            }else{
                if(show_features == 0 && show_time_slots == 0){
                    if(current == 'wizard-01-p-0'){setProgressBar(2)}
                    if(current == 'wizard-01-p-1'){setProgressBar(25)}
                    if(current == 'wizard-01-p-2'){setProgressBar(48)}
                    if(current == 'wizard-01-p-3'){setProgressBar(65)}
                    if(current == 'wizard-01-p-4'){setProgressBar(80)}
                    if(current == 'wizard-01-p-5'){setProgressBar(96)}
                }else{
                    if(current == 'wizard-01-p-0'){setProgressBar(2)}
                    if(current == 'wizard-01-p-1'){setProgressBar(13)}
                    if(current == 'wizard-01-p-2'){setProgressBar(28)}
                    if(current == 'wizard-01-p-3'){setProgressBar(40)}
                    if(current == 'wizard-01-p-4'){setProgressBar(56)}
                    if(current == 'wizard-01-p-5'){setProgressBar(70)}
                    if(current == 'wizard-01-p-6'){setProgressBar(82)}
                    if(current == 'wizard-01-p-7'){setProgressBar(96)}
                }
            } 
            // add comment end  ====== 
        });
      
 
        $('a[href="#previous"').click(function(){
            let current = $(this).closest("div").prev().find("div[aria-hidden='false']").attr('id');
            console.log('current previous ' , current);
            // add comment start ===== 
            if(get__main__type == 'product'){
                if(current == 'wizard-01-p-0'){setProgressBar(2)}
                if(current == 'wizard-01-p-1'){setProgressBar(25)}
                if(current == 'wizard-01-p-2'){setProgressBar(48)}
                if(current == 'wizard-01-p-3'){setProgressBar(72)}
                if(current == 'wizard-01-p-4'){setProgressBar(96)}
            }else{

                var show_features = 0;
                var show_time_slots = 0;

                if(show_features == 0 && show_time_slots == 0){
                    if(current == 'wizard-01-p-0'){setProgressBar(2)}
                    if(current == 'wizard-01-p-1'){setProgressBar(25)}
                    if(current == 'wizard-01-p-2'){setProgressBar(48)}
                    if(current == 'wizard-01-p-3'){setProgressBar(65)}
                    if(current == 'wizard-01-p-4'){setProgressBar(80)}
                    if(current == 'wizard-01-p-5'){setProgressBar(96)}
                }else{
                    if(current == 'wizard-01-p-0'){setProgressBar(2)}
                    if(current == 'wizard-01-p-1'){setProgressBar(13)}
                    if(current == 'wizard-01-p-2'){setProgressBar(28)}
                    if(current == 'wizard-01-p-3'){setProgressBar(40)}
                    if(current == 'wizard-01-p-4'){setProgressBar(56)}
                    if(current == 'wizard-01-p-5'){setProgressBar(70)}
                    if(current == 'wizard-01-p-6'){setProgressBar(82)}
                    if(current == 'wizard-01-p-7'){setProgressBar(96)}
                }

            }

            // add comment end  ====== 
        });

        if(currentStep == 0){
            var currentStep = parseInt(`{{$step}}`); 
        }else{
            var currentStep = parseInt(`{{$step}}`) + 1; 
        }
        console.log('currentStep ' , currentStep);

        // custom code start =====

        var show_features = 0;
        var show_time_slots = 0;

        if(show_features == 0 && show_time_slots == 0){
            if(currentStep == 0){setProgressBar(2)}
            if(currentStep == 1){setProgressBar(25)}
            if(currentStep == 4){setProgressBar(48)}
            if(currentStep == 5){setProgressBar(65)}
            if(currentStep == 6){setProgressBar(80)}
            if(currentStep == 7){setProgressBar(96)}
        }else{
            if(currentStep == 0){setProgressBar(2)}
            if(currentStep == 1){setProgressBar(13)}
            if(currentStep == 2){setProgressBar(28)}
            if(currentStep == 3){setProgressBar(40)}
            if(currentStep == 4){setProgressBar(56)}
            if(currentStep == 5){setProgressBar(70)}
            if(currentStep == 6){setProgressBar(82)}
            if(currentStep == 7){setProgressBar(96)}
        }

        // custom code end =====
        
        $(function () {
            for ( var i = 0, l = currentStep; i < l; i++ ) {
                $("#wizard-01").steps("next");
            }
        });
      
        var cat_maxField = 100; 
        var cat_addButton = $('.add_button_cat'); 
        var cat_wrapper = $('.field_wrapper_falit_cat'); 
        var count_service = $('.count_service').length;

        function get_all_type_and_update_checkbox(){
            var serviceTypeValues = [];
            var serviceTypeElements = document.querySelectorAll('.service__type');
            serviceTypeElements.forEach(function(element) {
                serviceTypeValues.push(element.value);
            });
            console.log("serviceTypeValues ", serviceTypeValues);
            if(serviceTypeValues.length === 0 || serviceTypeValues[0] === ''){
                console.log('all false');
                $('#i_deliver_online_sessions').attr('data-value', 'false');
                $('#i_travel_to_you').attr('data-value', 'false');
                $('#you_travel_to_me').attr('data-value', 'false');
                $('#i_send_products_to_you').attr('data-value', 'false');
            }
            else if (serviceTypeValues.includes("option1")) {
                $('#i_deliver_online_sessions').attr('data-value', 'true');
            }
            else if (serviceTypeValues.includes("option2")) {
                $('#i_travel_to_you').attr('data-value', 'true');
            }
            else if (serviceTypeValues.includes("option3")) {
                $('#you_travel_to_me').attr('data-value', 'true');
            }
            else if (serviceTypeValues.includes("option4")) {
                $('#i_send_products_to_you').attr('data-value', 'true');
            }
        }

        function add_box(cat_maxField, cat_addButton, cat_wrapper, count_service, box_type = null) {

            var show_service_duration = '';
            var show_product_form = '';
            var title__text = '';
            var show_option_type = '';
            if (box_type != null && box_type == 'product') {
                title__text = 'Product';
                show_option_type = 'product';
                show_product_form = 'style="display: block;"';

                refund_field_visible = 'style="display: none;"';
                shipping_return_visible = 'style="display: block;"';
            } else {
                show_product_form = 'style="display: none;"';

                refund_field_visible = 'style="display: block;"';
                shipping_return_visible = 'style="display: none;"';
            }

            if (box_type != null && box_type == 'service') {
                title__text = 'Service';
                show_option_type = 'service';
                show_service_duration = 'style="display: block;"';
            } else {
                show_service_duration = 'style="display: none;"';
            }

            var is_business_company_category_exist = $('#is_business_company_category_exist').val();

            var get_parent_class_count = $(".count_service").length;
            var z = get_parent_class_count; 
            
            if(z < cat_maxField){ 

                var loophtml = '<div class="ser_hour_min" id="ser_hour_min_'+z+'"><div class="services_label"><label class="form-label" for="service_hours_'+z+'">Hours </label><select name="service_name['+z+'][hours]" onchange="funhours(this)" id="hours_'+z+'" title="'+z+'">'; 
                for ( var str = 0, l = 12; str <= l; str++ ) {
                    str = str.toString();
                    var val = str.length < 2 ? "0"+str : str;
                    loophtml += '<option value="'+val+'">'+val+'</option>';
                }  
                loophtml += '</select></div> <div class="services_label"><label class="form-label" for="service_min_'+z+'">Minutes </label><select name="service_name['+z+'][minutes]" onchange="funminutes(this)" id="minutes_'+z+'" title="'+z+'">';

                for ( var str2 = 0, l2 = 59; str2 <= l2; str2++ ) {
                    str2 = str2.toString();
                    var val2 = str2.length < 2 ? "0"+str2 : str2;
                    loophtml += '<option value="'+val2+'">'+val2+'</option>';
                }  
                loophtml += '</select></div></div>';

                var cat_fieldHTML = '<div class="row gy-3 count_service ser_name  main__box__'+show_option_type+'  relative mt-2"><div class="col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">' +title__text+'</span> Name</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What '+title__text+' are you offering?"></em></div><div class="form-control-wrap"><input type="text"  class="form-control form_control_cstm" id="service_name" name="service_name['+z+'][name]" ></div></div></div>';      
                

                @if(isset($user->order_journey) && $user->order_journey == 1) 
                    cat_fieldHTML += '<div class="col-md-12 redeem_url_val_dv"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">' +title__text+'</span> Code Redeem URL</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Redeem URL for this '+title__text+'"></em></div><div class="form-control-wrap"><input type="url" class="form-control form_control_cstm redeem_url_val" name="service_name['+z+'][redeem_url]" ></div></div></div>';  
                @endif    
                
                
                cat_fieldHTML += '<div class="col-lg-6 col-md-12 product_form_sec" '+show_product_form+'><div class="form-group"><div class="inform-tool"><label class="form-label" for="product__form">Select <span class="main___title">' +title__text+'</span> Form</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the form of ' +title__text+'"></em></div><div class="form-control-wrap"><div class="w-100" id="prod_product_form_'+z+'"><div class="services_label"><select class="w-100 form-control cstm_input_form product_form_select" name="service_name['+z+'][product_form]" id="prod_product_'+z+'" title="'+z+'"><option value="physical">Physical Product</option><option value="non_physical">Non-physical Product</option></select></div></div></div></div></div>';


                cat_fieldHTML += '<div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="payment__type">Select <span class="main___title">'+title__text+'</span> Paymant Type</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the paymant Type of '+title__text+'"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form payment__type" id="payment__type" ><option value="one_time_payment">One Time Payment</option><option value="subscription_payment">Subscription/Recurring Payment</option></select></div></div></div>       <div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="gender_type">Select <span class="main___title"> '+title__text+'</span> for Gender (if any)</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the '+title__text+' for specific gender"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form gender_type" id="gender_type" name="service_name['+z+'][gender_type]"><option value="">--</option><option value="male">Male</option><option value="female">Female</option><option value="no-preference">No Preference</option></select></div></div></div>       <div class="col-lg-6 col-md-6 service__subscription" style="display: none;"><div class="form-group"><div class="inform-tool"><label class="form-label"><span class="main___title">' +title__text+'</span> Subscription Period</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What subscription period is applied for ' +title__text+'"></em></div><div class="form-control-wrap"><div class="ser_subscription w-100" id="ser_subscription_'+z+'"><div class="services_label"><select class="w-100" name="service_name['+z+'][service_subscription]" id="subscription_'+z+'" title="'+z+'"><option value="0">Select</option><option value="days_7">Every 7 Days</option><option value="days_14">Every 14 Days</option><option value="days_28">Every 28 Days</option><option value="monthly">Every Month</option></select></div></div></div></div></div>';  


                if(is_business_company_category_exist == 1){
                    cat_fieldHTML += '<div class="col-lg-6 col-md-6"><div class="form-group"><div class="inform-tool"><label class="form-label"><span class="main___title">'+title__text+'</span> Business Category</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Business Category for this '+title__text+'"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form business_company_category text-capitalize" id="business_company_category" name="service_name['+z+'][business_company_category]"><option value="">Select</option>@foreach($business_company_category as $busi_category)<?php $get_b_name = ''; $get_b_name_data = App\Models\Main_categories::where('id', $busi_category)->first();if($get_b_name_data){ $get_b_name = $get_b_name_data->name;} ?><option  value="{{$busi_category}}">{{$get_b_name}}</option>@endforeach</select></div></div></div>'; 
                }


                cat_fieldHTML += '<div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service__cat">Category</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the category that the '+title__text+' fits into (e.g. Fitness for Personal Training)"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form  subscription__category cstm_multiselects_form" id="service__cat" name="service_name['+z+'][service__cat][]" multiple>@foreach($get_user_cat as $category)<option data-subscription-category="{{$category->subscription_category}}" value="{{$category->category_id}}">{{$category->category_name}}</option>@endforeach</select></div></div></div>'; 


                cat_fieldHTML += '<div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service__ser">Service</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the service"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form cstm_multiselects_form" id="service__ser" name="service_name['+z+'][service__ser][]" multiple>@foreach($get_service_as_per_user_cat_arr as $ser)<option value="{{$ser["service_id"]}}">{{$ser["service_name"]}}</option>@endforeach</select></div></div></div>'; 
                
                
                cat_fieldHTML += '<div class="col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Description</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Give detail of the '+title__text+' eg. '+title__text+' length, goal, who’s it aimed at, what the user receives etc. Use key words that assist in AI searches."></em></div><div class="form-control-wrap"><textarea class="form-control cstm_input_form " id="service_name" name="service_name['+z+'][service_desc]"></textarea>    <input type="hidden" name="service_name['+z+'][search_description]">    </div></div></div>   <div class="col-lg-4 col-md-12 service__type_width"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Type</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select how you deliver this '+title__text+' (e.g You come to me for a Gym Membership)"></em></div><div class="form-control-wrap">';  

                
                if(show_option_type == 'service'){
                    cat_fieldHTML += '<select class="form-control cstm_input_form service__type" id="service_name" name="service_name['+z+'][service_type]"><option value="">Select</option><?php if (!empty($p) && $p->i_deliver_online_sessions == "true") : ?><option value="option1">I deliver online services</option><?php endif; ?><?php if (!empty($p) && $p->i_travel_to_you == "true") : ?><option value="option2">I travel to the customer for mobile services</option><?php endif; ?><?php if (!empty($p) && $p->you_travel_to_me == "true") : ?><option value="option3">The customer travels to me at my location</option><?php endif; ?><?php if (!empty($p) && ($p->i_deliver_online_sessions != "true" && $p->i_travel_to_you != "true" && $p->you_travel_to_me != "true" && $p->i_send_products_to_you != "true")) : ?><option value="option1">I deliver online services</option><option value="option2">I travel to the customer for mobile services</option><option value="option3">The customer travels to me at my location</option><option value="option4">I send products to the customer</option><?php endif; ?></select>';
                }

                if(show_option_type == 'product'){
                    cat_fieldHTML += '<select class="form-control cstm_input_form service__type" id="service_name" name="service_name['+z+'][service_type]"><option value="">Select</option><?php if (!empty($p) && $p->i_send_products_to_you == "true") : ?><option value="option4">I send products to the customer</option><?php endif; ?><?php if (!empty($p) && ($p->i_deliver_online_sessions != "true" && $p->i_travel_to_you != "true" && $p->you_travel_to_me != "true" && $p->i_send_products_to_you != "true")) : ?><option value="option1">I deliver online services</option><option value="option2">I travel to the customer for mobile services</option><option value="option3">The customer travels to me at my location</option><option value="option4">I send products to the customer</option><?php endif; ?></select>';
                }
                    
                cat_fieldHTML += '</div></div></div>       <div class="col-lg-4 col-md-6 service__dur" '+show_service_duration+'><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_length_'+z+'"><span class="main___title">' +title__text+'</span> Duration</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the '+title__text+'?"></em></div><div class="form-control-wrap"><input type="hidden" class="form-control form_control_cstm" id="service_length_'+z+'" name="service_name['+z+'][length]" value="1">'+loophtml+'</div></div></div>';         
                

                cat_fieldHTML += '<?php if($show_multilocation_data != 1): ?><div class="col-lg-4 col-md-6"><div class="form-group"><input type="hidden" class="form-control cstm_input_form" id="service_cost_val_'+z+'" name="service_name['+z+'][cost]" value="0"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_cost"><span class="main___title">' +title__text+'</span> Cost (£)</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How much is the '+title__text+'? £ in the left box and pennies in the right box)"></em></div><div class="form-control-wrap">    <div class="price_1_2" id="price_1_2_'+z+'"><input type="number" class="form-control" id="service_cost1_'+z+'" name="service_name1['+z+'][cost]" onblur="sercost('+z+')"/> <b>.</b> <input type="number" class="form-control" id="service_cost2_'+z+'" name="service_name2['+z+'][cost]" onblur="sercost2('+z+')" /></div></div></div></div></div><?php endif; ?>';              
                    

                cat_fieldHTML += '<br> <?php if($show_multilocation_data == 1): ?><?php if(count($multi_location)>0) : ?> <h6 class="mt-4 mb-4 multi-loc">Multi-location Prices:</h6> <hr><?php endif; ?><input type="hidden" name="service_name['+z+'][is_multi_location_enabled]" value="1" /><?php foreach($multi_location as $loc_key => $location): ?><div class="col-lg-9 m-0"><p class="m-0"><b>Set Price for location:</b></p><p class="m-0"><small><?php echo $location['postcode'] ?> <br> <?php echo $location['business_address'] ?>, <?php echo $location['city'] ?><br><?php echo $location['country'] ?></small></p></div><div class="col-md-3 m-0"><div class="form-group"><label class="form-label"><span class="main___title">' +title__text+'</span> Cost (£)</label><div class="form-control-wrap with_cross"><input type="text" class="form-control w-75" min="0" name="service_name['+z+'][multi_location][cost][<?php echo $loc_key ?>]" /><div class="remove_location"><a href="javascript:void(0);" class="remove_location_cross"><em class="icon ni ni-cross"></em></a></div></div></div></div><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][full_address]" value="<?php echo isset($location['business_address']) && $location['business_address'] != '' ? $location['business_address'] .', '. $location['city'] .', '. $location['country'] .', '. $location['postcode'] : '' ?>" /><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][business_address]" value="<?php echo isset($location['business_address']) && $location['business_address'] !='' ? $location['business_address'] : '' ?>" /><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][city]" value="<?php echo isset($location['city']) && $location['city'] != '' ? $location['city'] : '' ?>" /><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][country]" value="<?php echo isset($location['country']) && $location['country'] != '' ? $location['country'] : '' ?>" /><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][postcode]" value="<?php echo isset($location['postcode']) && $location['postcode'] != '' ? $location['postcode'] : ''; ?>" /><hr><?php endforeach; ?><?php else: ?><input type="hidden" name="service_name['+z+'][is_multi_location_enabled]" value="0"> <?php endif; ?>';
                    
                    

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 1</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image]" /></div></div></div>';   

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 2</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image_1]" /></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 3</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image_2]" /></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 4</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image_3]" /></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 5</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image_4]" /></div></div></div>'; 




                cat_fieldHTML += '<div class="col-lg-12 detail_feature"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Details & Features</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Details & Features"></em></div><div class="form-control-wrap"><textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name['+z+'][detail_feature]"></textarea></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-12 purchase_info"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Purchase Information</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Purchase Information"></em></div><div class="form-control-wrap"><textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name['+z+'][purchase_info]"></textarea></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-12 refund" '+refund_field_visible+'><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Refunds</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add refund details"></em></div><div class="form-control-wrap"><textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name['+z+'][refund]"></textarea></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-12 shipping_return" '+shipping_return_visible+'><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Shipping & Returns Details</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Shipping & Returns Details"></em></div><div class="form-control-wrap"><textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name['+z+'][shipping_return]"></textarea></div></div></div>'; 


                if(show_option_type == 'product'){
                    
                    cat_fieldHTML += '<div class="row col-lg-12 shipping_fields">';

                    cat_fieldHTML += '<h6 class="mt-4 mb-4 multi-loc">Shipping:</h6>';

                    cat_fieldHTML += '<div class="col-md-2 col-sm-6 mt-0 mb-4"><div class="form-group"><div class="inform-tool"><label class="form-label" for="shipping_minimum_days">Min Days</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Write minimum number of days that the '+title__text+' will be shipped?"></em></div><div class="form-control-wrap"><input type="number" min="1" class="form-control form_control_cstm edit-cstm" name="service_name['+z+'][shipping_minimum_days]" /></div></div></div>';

                    cat_fieldHTML += '<div class="col-md-2 col-sm-6 mt-0 mb-4"><div class="form-group"><div class="inform-tool"><label class="form-label" for="shipping_maximum_days">Max Days</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Write maximum number of days that the '+title__text+' will be shipped?"></em></div><div class="form-control-wrap"><input type="number" min="1" class="form-control form_control_cstm edit-cstm" name="service_name['+z+'][shipping_maximum_days]" /></div></div></div>';

                    cat_fieldHTML += '<div class="col-md-4 col-sm-12 mt-0 mb-4"><div class="form-group"><div class="inform-tool"><label class="form-label" for="shipping_chargeable">Is Shipping Chargeable?</label></div><div class="form-control-wrap"><select class=" form-control cstm_input_form shipping_chargeable" id="shipping_chargeable" name="service_name['+z+'][shipping_chargeable]"><option value="0">No</option><option value="1">Yes</option></select></div></div></div>';

                    cat_fieldHTML += '<div class="col-md-4 col-sm-6 mt-0 mb-4 shipping_cost" style="display: none;"><div class="form-group"><div class="inform-tool"><label class="form-label" for="shipping_cost">Shipping Cost (£)</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What will be the cost of shipping for this '+title__text+'?"></em></div><div class="form-control-wrap"><input type="text" min="1" class="form-control form_control_cstm edit-cstm" id="shipping_cost" name="service_name['+z+'][shipping_cost]" /></div></div></div>';

                    cat_fieldHTML += '</div>';

                }



                cat_fieldHTML += '<div class="cstm-remove-btn"><a href="javascript:void(0);" class="remove_button_cat"><span class="btntexts">Remove </span><em class="icon ni ni-trash"></em></a></div></div></div>'; 


                $(function () {
                    $('[data-toggle="tooltip"]').tooltip();
					let $newSelects = $('.cstm_multiselects_form').slice(-2);

					// Loop through both and initialize
					$newSelects.each(function () {
						let $select = $(this);
						if ($select.data('multipleSelect')) {
							$select.multipleSelect('destroy');
						}
						$select.multipleSelect({
							placeholder: "Select",
							filter: true,
						});
					});
                });

                var opts = {
                btns: [
                        // ['strong', 'em'],
                        ['unorderedList', 'orderedList'],
                    ],
                }

                $(function () {
                    $('.main_html_editor').trumbowyg(opts)
                });

                z++;
                $(cat_wrapper).append(cat_fieldHTML);
                    if(z > 99){
                    $(cat_addButton).hide();
                }
            }

        }
        
        $(document).on('click', '.add_button_cat', function() {
            // console.log('asd1');
            if ($(this).hasClass('product_only')) {
                // console.log('asd2');
                var numberOfFlexElements = $('.ser_name').filter(function() {
                    return $(this).css('display') === 'flex';
                }).length;
                if(numberOfFlexElements == 0){ // box not exist so display box with style
                    // console.log('asd3');
                    $('.first__time').css('display', 'flex');
                    $('.first__time').addClass('main__box__product');
                    $('.first__time .product__image').css('display', 'block');
                    $('.first__time .service__dur').css('display', 'none');
                    $('.first__time .product_form_sec').css('display', 'block');
                    $('.first__time .shipping_fields').css('display', 'flex');
                    $('.first__time .refund').css('display', 'none');
                    $('.first__time .shipping_return').css('display', 'block');
                    $('.first__time .main___title').html('Product');

                    $('.first__time .service__type option').css('display', 'block');
                    $('.first__time .service__type option[value="option1"]').css('display', 'none');
                    $('.first__time .service__type option[value="option2"]').css('display', 'none');
                    $('.first__time .service__type option[value="option3"]').css('display', 'none');

                }else{ // box exist so add new box
                    // console.log('asd4');
                    add_box(cat_maxField, cat_addButton, cat_wrapper, count_service, 'product');
                }
            } else if ($(this).hasClass('service_only')) {
                // console.log('asd5');
                var numberOfFlexElements = $('.ser_name').filter(function() {
                    return $(this).css('display') === 'flex';
                }).length;
                if(numberOfFlexElements == 0){ // box not exist so display box with style
                    // console.log('asd6');
                    $('.first__time').css('display', 'flex');   
                    $('.first__time').addClass('main__box__service');
                    $('.first__time .product__image').css('display', 'block');
                    $('.first__time .service__dur').css('display', 'block');
                    $('.first__time .product_form_sec').css('display', 'none');
                    $('.first__time .main___title').html('Service');

                    $('.first__time .refund').css('display', 'block');
                    $('.first__time .shipping_return').css('display', 'none');

                    $('.first__time .service__type option').css('display', 'block');
                    $('.first__time .service__type option[value="option4"]').css('display', 'none');

                }else{ // box exist so add new box
                    // console.log('asd7');
                    add_box(cat_maxField, cat_addButton, cat_wrapper, count_service, 'service');
                }
            } else {
                // console.log('asd8');
                add_box(cat_maxField, cat_addButton, cat_wrapper, count_service);
            }   
            

        });

        $(cat_wrapper).on('click', '.remove_button_cat', function(e){
            e.preventDefault();
            $(this).closest('.count_service').remove();
            z--; 
            if(z < 100){
               $(cat_addButton).show();
            }

            get_all_type_and_update_checkbox();
        });

        jQuery('input[class="custom_checkbox"]:checked').each(function() {
            var inputValue = jQuery(this).attr("data-slectedday");
            jQuery("#days_div"+inputValue).show();
        });

        jQuery('input[class="custom_checkbox"]').click(function() {
            var inputValue = jQuery(this).attr("data-slectedday");
            // jQuery("#days_div" + inputValue).toggle(); // previous code

            var targetDiv = jQuery("#days_div" + inputValue); // new code
            targetDiv.toggle();
            if (targetDiv.css("display") === "none") {
                targetDiv.find('input').val('');
            }
        });
       
        var max_fields          = 100; //maximum input boxes allowed
        var wrapper_sun         = jQuery(".input_custom_field"); //Fields wrapper
        var wrapper_mon         = jQuery(".input_custom_field_mon"); //Fields wrapper
        var wrapper_tue         = jQuery(".input_custom_field_tue"); //Fields wrapper
        var wrapper_wed         = jQuery(".input_custom_field_wed"); //Fields wrapper
        var wrapper_thurs       = jQuery(".input_custom_field_thurs"); //Fields wrapper
        var wrapper_fri         = jQuery(".input_custom_field_fri"); //Fields wrapper
        var wrapper_sat         = jQuery(".input_custom_field_sat"); //Fields wrapper
        var add_button          = jQuery(".add_field_button"); //Add button ID
        var add_button_mon      = jQuery(".add_field_button_mon"); //Add button ID
        var add_button_tue      = jQuery(".add_field_button_tue"); //Add button ID
        var add_button_wed      = jQuery(".add_field_button_wed"); //Add button ID
        var add_button_thurs    = jQuery(".add_field_button_thurs"); //Add button ID
        var add_button_fri      = jQuery(".add_field_button_fri"); //Add button ID
        var add_button_sat      = jQuery(".add_field_button_sat"); //Add button ID

        var x = 1; //initlal text box count
        jQuery(add_button).on('click keydown', function(e) { //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
                x++; //text box increment
                jQuery(wrapper_sun).append('<div class="input_custom_field"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Sunday][]" data-msg="Required" class="form-control cstm_input_form" > - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Sunday][]" data-msg="Required" class="form-control cstm_input_form" ><a href="#" class="remove_field"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
            }
        });
        var y = 1; //initlal text box count
        jQuery(add_button_mon).click(function(e){ //on add input button click
            e.preventDefault();
            if(y < max_fields){ //max input box allowed
                y++; //text box increment
                jQuery(wrapper_mon).append('<div class="input_custom_field_mon"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Monday][]" data-msg="Required" class="form-control cstm_input_form" > - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Monday][]" data-msg="Required" class="form-control cstm_input_form" ><a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
            }
        });
        var z = 1; //initlal text box count
        jQuery(add_button_tue).click(function(e){ //on add input button click
            e.preventDefault();
            if(z < max_fields){ //max input box allowed
                z++; //text box increment
                jQuery(wrapper_tue).append('<div class="input_custom_field_tue"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]" data-msg="Required" class="form-control cstm_input_form" > - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]" data-msg="Required" class="form-control cstm_input_form" ><a href="#" class="remove_field_tue"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
            }
        });
        var t = 1; //initlal text box count
        jQuery(add_button_wed).click(function(e){ //on add input button click
            e.preventDefault();
            if(t < max_fields){ //max input box allowed
                t++; //text box increment
                jQuery(wrapper_wed).append('<div class="input_custom_field_wed"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]" data-msg="Required" class="form-control cstm_input_form" > - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]" data-msg="Required" class="form-control cstm_input_form" ><a href="#" class="remove_field_wed"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
            }
        });
        var t = 1; //initlal text box count
        jQuery(add_button_thurs).click(function(e){ //on add input button click
            e.preventDefault();
            if(t < max_fields){ //max input box allowed
                t++; //text box increment
                jQuery(wrapper_thurs).append('<div class="input_custom_field_thurs"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Thursday][]" data-msg="Required" class="required"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Thursday][]" data-msg="Required" class="form-control cstm_input_form" ><a href="#" class="remove_field_thurs"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
            }
        });
        var t = 1; //initlal text box count
        jQuery(add_button_fri).click(function(e){ //on add input button click
            e.preventDefault();
            if(t < max_fields){ //max input box allowed
                t++; //text box increment
                jQuery(wrapper_fri).append('<div class="input_custom_field_fri"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Friday][]" data-msg="Required" class="form-control cstm_input_form" > - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Friday][]" data-msg="Required" class="form-control cstm_input_form" ><a href="#" class="remove_field_fri"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
            }
        }); 
        var t = 1; //initlal text box count
        jQuery(add_button_sat).click(function(e){ //on add input button click
            e.preventDefault();
            if(t < max_fields){ //max input box allowed
                t++; //text box increment
                jQuery(wrapper_sat).append('<div class="input_custom_field_sat"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Saturday][]" data-msg="Required" class="form-control cstm_input_form" > - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Saturday][]" data-msg="Required" class="form-control cstm_input_form" ><a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
            }
        });

        jQuery(document).on("click",".remove_field_mon",function(e) {
            e.preventDefault(); 
            jQuery(this).parent().remove();
        });

        jQuery(wrapper_sun).on("click",".remove_field", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); x--;
        });
        jQuery(wrapper_mon).on("click",".remove_field_mon", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); x--;
        });
        jQuery(wrapper_tue).on("click",".remove_field_tue", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); x--;
        });
        jQuery(wrapper_wed).on("click",".remove_field_wed", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); x--;
        });
        jQuery(wrapper_thurs).on("click",".remove_field_thurs", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); x--;
        });
        jQuery(wrapper_fri).on("click",".remove_field_fri", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); x--;
        });
        jQuery(wrapper_sat).on("click",".remove_field_sat", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); x--;
        });
        
        $('.input-images').imageUploader({
            imagesInputName: 'gallery_images',
            extensions: ['.jpg', '.jpeg', '.png', '.gif', '.svg'],
            mimes: ['image/jpeg', 'image/jpg' , 'image/png', 'image/gif', 'image/svg+xml'],
            maxSize: 5 * 1024 * 1024,
        });
        $('#gallary_count').val('');

        $("input[name*='gallery_images']").click(function() {
            $('#gallary_count').val($(this).val());
        })

    }, 50);
   

    function get_all_type_and_update_checkbox__first(){
        var serviceTypeValues = [];
        var serviceTypeElements = document.querySelectorAll('.service__type');
        serviceTypeElements.forEach(function(element) {
            serviceTypeValues.push(element.value);
        });
        console.log("serviceTypeValues ", serviceTypeValues);
        if(serviceTypeValues.length === 0 || serviceTypeValues[0] === ''){
            console.log('all false');
            $('#i_deliver_online_sessions').attr('data-value', 'false');
            $('#i_travel_to_you').attr('data-value', 'false');
            $('#you_travel_to_me').attr('data-value', 'false');
            $('#i_send_products_to_you').attr('data-value', 'false');
        }
        else if (serviceTypeValues.includes("option1")) {
            $('#i_deliver_online_sessions').attr('data-value', 'true');
        }
        else if (serviceTypeValues.includes("option2")) {
            $('#i_travel_to_you').attr('data-value', 'true');
        }
        else if (serviceTypeValues.includes("option3")) {
            $('#you_travel_to_me').attr('data-value', 'true');
        }
        else if (serviceTypeValues.includes("option4")) {
            $('#i_send_products_to_you').attr('data-value', 'true');
        }
    }


    function clear_data_first(){
        $('.first__time input').val('');
        $('.first__time input[type="text"]').val('');
        $('.first__time select').val('');
        $('.first__time input[type="number"]').val('');
        $('.first__time input[type="file"]').val('');
        $('.first__time textarea').val('');
        $('.first__time .image__view').hide();
        $('.first__time').hide();

        get_all_type_and_update_checkbox__first();
    }


</script>



<script>
    $(document).ready(function() {
        function handleSubscriptionDisplay(serviceTypeElement, paymentType, subscriptionCategory, isOption4) {
            var countService = serviceTypeElement.parents(".count_service");
            var serviceDur = countService.find(".service__dur");
            var serviceDurElement = countService.find(".service__dur select")[0];
            var serviceSubscription = countService.find(".service__subscription");
            var subscriptionCategoryElement = countService.find(".subscription__category select");

            if (paymentType == "subscription_payment") {
                serviceDur.hide();
                $(serviceDurElement).val("01");

                serviceSubscription.show();

                // Set the "0" option as selected
                subscriptionCategoryElement.val("0").prop("selected", true);

                // Manually update the dropdown display
                subscriptionCategoryElement.find("option[value='0']").prop("selected", true);
                subscriptionCategoryElement.trigger("change");
            } else {
                serviceDur.show();
                serviceSubscription.hide().find("select").val("0").prop("selected", true);
                subscriptionCategoryElement.trigger("change");
            }

            if (isOption4) {
                serviceDur.hide();
                $(serviceDurElement).val("01");
                serviceSubscription.toggle(paymentType == "subscription_payment");
            }
        }

        $(".count_service").each(function() {
            var serviceTypeElement = $(this).find(".service__type");
            var paymentType = $(this).find(".payment__type").val();
            var subscriptionCategory = $(this).find(".subscription__category option:selected").data("subscription-category");
            
            var isOption4 = $(this).hasClass("main__box__product");
            handleSubscriptionDisplay(serviceTypeElement, paymentType, subscriptionCategory, isOption4);
        });

        $(document).on("change", ".service__type, .payment__type, .subscription__category", function() {
            var countService = $(this).closest('.count_service');
            var serviceTypeElement = countService.find(".service__type");
            var paymentType = countService.find(".payment__type").val();
            var subscriptionCategory = countService.find(".subscription__category option:selected").data("subscription-category");

            var isOption4 = countService.hasClass("main__box__product");
            handleSubscriptionDisplay(serviceTypeElement, paymentType, subscriptionCategory, isOption4);
        });


        $(".count_service.main__box__product").each(function() {
            var productFormElement = $(this).find(".product_form_sec");
            var countService = productFormElement.parents(".count_service");
            var productFormValue = countService.find(".product_form_select").val();

            var shippingReturn = countService.find(".shipping_return");
            var shippingReturnTextarea = countService.find(".shipping_return textarea");
            var refund = countService.find(".refund");
            var refundTextarea = countService.find(".refund textarea");

            var ShippingField = countService.find(".shipping_fields");
            var ShippingFieldInput = countService.find(".shipping_fields input");

            // if physical product then show Shipping & Returns and hide Refund
            if(productFormValue == 'physical'){
                shippingReturn.show();
                refund.hide();
                refundTextarea.val('');

                ShippingField.show();
                ShippingFieldInput.show();
            }else{
                refund.show();
                shippingReturn.hide();
                shippingReturnTextarea.val('');

                ShippingField.hide();
                ShippingFieldInput.val('');
            }
        });

        $(document).on("change", ".product_form_select", function() {
            var countService = $(this).closest('.count_service.main__box__product');
            var productFormElement = countService.find(".product_form_sec");
            var productFormValue = countService.find(".product_form_select").val();

            var shippingReturn = countService.find(".shipping_return");
            var shippingReturnTextarea = countService.find(".shipping_return textarea");
            var refund = countService.find(".refund");
            var refundTextarea = countService.find(".refund textarea");

            var ShippingField = countService.find(".shipping_fields");
            var ShippingFieldInput = countService.find(".shipping_fields input");

            // if physical product then show Shipping & Returns and hide Refund
            if(productFormValue == 'physical'){
                shippingReturn.show();
                refund.hide();
                refundTextarea.val('');

                ShippingField.show();
                ShippingFieldInput.show();
            }else{
                refund.show();
                shippingReturn.hide();
                shippingReturnTextarea.val('');

                ShippingField.hide();
                ShippingFieldInput.val('');
            }
        });





        $(".count_service.main__box__product").each(function() {
            var productFormElement = $(this).find(".product_form_sec");
            var countService = productFormElement.parents(".count_service");
            var productFormValue = countService.find(".product_form_select").val();
            var isShippingChargeableValue = countService.find(".shipping_chargeable").val();

            // if physical product then show Shipping fields and Chargeable condition
            if(productFormValue == 'physical'){
                if(isShippingChargeableValue == 1){
                    countService.find(".shipping_fields .shipping_cost").show();
                }else{
                    countService.find(".shipping_fields .shipping_cost input").val('');
                    countService.find(".shipping_fields .shipping_cost").hide();
                }
            }else{
                countService.find(".shipping_fields .shipping_cost input").val('');
                countService.find(".shipping_fields .shipping_cost").hide();
            }
        });

        $(document).on("change", ".shipping_chargeable", function() {
            var countService = $(this).closest('.count_service.main__box__product');
            var productFormElement = countService.find(".product_form_sec");
            var productFormValue = countService.find(".product_form_select").val();
            var isShippingChargeableValue = countService.find(".shipping_chargeable").val();

            // if physical product then show Shipping fields and Chargeable condition
            if(productFormValue == 'physical'){
                if(isShippingChargeableValue == 1){
                    countService.find(".shipping_fields .shipping_cost").show();
                }else{
                    countService.find(".shipping_fields .shipping_cost input").val('');
                    countService.find(".shipping_fields .shipping_cost").hide();
                }
            }else{
                countService.find(".shipping_fields .shipping_cost input").val('');
                countService.find(".shipping_fields .shipping_cost").hide();
            }
        });




    });
</script>


<script>
    if ($('#i_deliver_online_sessions').prop('checked')) {
        $('#i_deliver_online_sessions').val("true");
    }else{
        $('#i_deliver_online_sessions').val("false");
    }

    if ($('#i_travel_to_you').prop('checked')) {
        $('#i_travel_to_you').val("true");
    }else{
        $('#i_travel_to_you').val("false");
    }

    if ($('#you_travel_to_me').prop('checked')) {
        $('#you_travel_to_me').val("true");
    }else{
        $('#you_travel_to_me').val("false");
    }

    if ($('#i_send_products_to_you').prop('checked')) {
        $('#i_send_products_to_you').val("true");
    }else{
        $('#i_send_products_to_you').val("false");
    }

	function check__loc(checkbox){

        if (checkbox.id == 'i_deliver_online_sessions') {
            $('#i_deliver_online_sessions').val(checkbox.checked ? "true" : "false");
        }

        if (checkbox.id == 'i_travel_to_you') {
            $('#i_travel_to_you').val(checkbox.checked ? "true" : "false");
        }

        if (checkbox.id == 'you_travel_to_me') {
            $('#you_travel_to_me').val(checkbox.checked ? "true" : "false");
        }

        if (checkbox.id == 'i_send_products_to_you') {
            $('#i_send_products_to_you').val(checkbox.checked ? "true" : "false");
        }


	}
</script>

<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    })
</script>


<!-- custom code start -->
<script>

    if($('.refund_1').is(':checked')){
        $('.refund_1').val("Items are non-refundable");
    }else{
        $('.refund_1').val("");
    }

    function refund_show(sec){
        var section = sec
        if(section == 'refund_1'){
            $('.refund_2').val("");
            if($('.refund_1').is(':checked')){
                $('.refund_1').val("Items are non-refundable");
            }else{
                $('.refund_1').val("");
            }
        }else{
            $('.refund_1').prop("checked", false);
            $('.refund_1').val("");
        }
    }
</script>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script> -->
<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.css">
<script src="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.js"></script>

<script>
    $(document).ready(function () {
        $(".cstm_multiselects_form").multipleSelect({
            placeholder: "Select",
            filter: true,
        });
    });
</script>

<!-- custom code end -->

<style type="text/css">
    .product__image input[type="file"] {
        height: auto;
    }
    .ser_name {
        border-radius: 20px;
        padding-bottom: 20px;
        background: #f2f2f2;
        margin-top: 15px !important;
    }
    input#service_cost{
        height:40px;
    }
    input#service_name {
        height: 40px;
    }
    .main-progress-bar{height: 20px;}
    .sunday_div {
    display:none;
    }
    .invalid{
        color:red;
    }
    #pf_logo-error {
        display: none!important;
    }
    .sunday_div {
        display:none;
    }
    button#add-tag-btn {
        background-color: #5F8670;
        border-color: #5F8670;
    }
    .cstm-input-div{
        flex-wrap: wrap;
        gap: 10px;
        display: flex;
        align-items: center;;
    }
    .cstm-in {
        width: 60%;
        border: 1px solid #ddd !important;
        outline: 0;
        margin: 20px 0px!important;
        box-shadow: none;
        padding: 10px 5px;
    }
    .custom__terms_con select {
        border: 1px solid #e7e7e7;
        border-radius: 12px;
        padding: 0px 30px 0px 10px;
    }
    .services_label {
        display: flex;
        flex-direction: column-reverse;
        align-items: center;
        justify-content: center;
    }
    .upload-wrapper {
        background: #fff;
        padding: 10px;
    }
    .inform-tool-image {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin: 7px auto;
    }
    .inner-upload {
        line-height: 16px;
    }
    .prod__image {
        background: #fff;
        padding: 7px; 
    }
    @media only screen and (max-width: 600px) {
        .cstm-in {
            width: 100% ;
        }
        .cstm-input-div{
            justify-content: center;
        }
    }
</style>