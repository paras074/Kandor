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
    ?>

    <style>
        .with_cross input.form-control.w-75.valid {
            text-align: center;
        }
        .multi-loc{
            padding: 10px;
            background: #FF632C;
            color: #fff;
        }
        .form-control-wrap.with_cross {
            align-items: center !important;
            flex-direction: row !important;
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
        .count_service input[type="file"] {
            height: auto;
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

        .top_custom_error {
            position: fixed;
            z-index: 999;
            background: #ffffff;
            top: 80px;
            color: red;
            margin: 0 auto;
            text-align: center;
            border: 1px solid;
            padding: 10px;
            display: none;
        }

        .main__edit .location_cross_col{
            display: flex;
            align-items: center;
            justify-content: center;
        }


        .main_edit_profile .remove_location{
            display: none;
        }


        .main_edit_profile .toolbar {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            display: inline-block;
        }

        .main_edit_profile .toolbar button {
            padding: 5px 10px;
            margin-right: 5px;
            font-size: 16px;
            cursor: pointer;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
        }

        .main_edit_profile .toolbar button:hover {
            background-color: #e0e0e0;
        }

        .main_edit_profile .editor {
            border: 1px solid #ccc;
            padding: 10px;
            min-height: 200px;
            width: 100%;
            background-color: #fff;
            font-family: Arial, sans-serif;
            outline: none;
            margin-bottom: 20px;
        }

        .main_edit_profile .editor:focus {
            border-color: #007bff;
        }

        .main_edit_profile .hidden-input {
            display: none;
        }

    </style>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/ui/trumbowyg.min.css" integrity="sha512-Fm8kRNVGCBZn0sPmwJbVXlqfJmPC13zRsMElZenX6v721g/H7OukJd8XzDEBRQ2FSATK8xNF9UYvzsCtUpfeJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<div class="cstm-business_profile main__edit">
		<x-slot name="header">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
				{{ __('Update Profile ') }}
			</h2>
		</x-slot>
		<div class="edit-profle-cstm">
			<div class="container">
			    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{$error}}</li>
                            @endforeach
                        </ul>
                    </div>
			    @endif
                @if(session()->get('message'))
                    <div class="alert alert-success" role="alert"><strong>Success: </strong>{{session()->get('message')}}</div>
                @endif
                @if(session()->get('error'))
                    <div class="alert alert-danger" role="alert"><strong>{{session()->get('error')}}</strong></div>
                @endif

			    <?php
                    $user=Auth::user();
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
                    if(!empty($profile) && $profile->i_send_products_to_you == "true"){
                        $show = 'no';
                        $title__text = 'Product';
                        $main__type = 'product';
                        if($profile->i_deliver_online_sessions == "true" || $profile->i_travel_to_you == "true" || $profile->you_travel_to_me == "true"){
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


			    ?>
			  
				<div class="row justify-content-center">

                    <div class="top_custom_error"></div>

					<div class="col-lg-12 py-4">
						<div class="cstm_card_profle border-gray-200">
							<div class="card_cstm-profile">

                                <form action="{{route('edit_business_profile')}}" enctype="multipart/form-data" method="POST" class="nk-wizard nk-wizard_simple is-alter edit_profile_form" id="wizard-01">
                                    @csrf

                                    <input type="hidden" id="get__main__type" value="<?= $main__type ?>">    
                                    
                                    <!-- ============= basic information start =============  -->
                                    <div class="card_cstm card-bordered custm_radius_spr p-3 mb-4 both__data">
                                        <div class="card_header mb-1">
                                            <h3 class="dasbord_titles">Main Profile</h3>
                                        </div>  
                                        <div class="card_inner_cstm">
                                            <div class="row gy-3">

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form_label_cstm" for="pf_business_name">Business Name</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your business name"></em>
                                                            </div>
                                                        <div class="form-control-wrap">
                                                        <input type="text"  class="form-control form_control_cstm" id="pf_business_name" value="{{$user->business_name}}" name="pf_business_name" /></div>
                                                    </div>
                                                </div>  

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form_label_cstm" for="pf_logo">Logo</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title=" Upload your business logo in PNG or JPG."></em>
                                                        </div>
                                                        <small class="dem_text"><b>The dimensions for the logo must be 500px * 500px and maximum upload file size is 5MB</b></small>
                                                        <div class="form-control-wrap">
                                                            <input type="file"  class="form-control form_file_cstm" id="pf_logo" name="pf_logo"    />
                                                            <input type="hidden" name ="hd_pf_logo" value="{{ $profile->profile_logo}}" />
                                                        </div>
                                                    </div>
                                                    <?php 
                                                        if($profile->profile_logo!=''){ ?>
                                                        <div style="position:relative;">
                                                            <a href="<?php echo url("/destroyImage/{$profile->id}");  ?>" type="text" class="close AClass">
                                                                <span>&times;</span>
                                                            </a>
                                                            <img width="200" src="{{ url('/') }}/image/user_profile/{{ $profile->profile_logo}}"/>
                                                        </div>
                                                    <?php } ?>

                                                    <div class="error-main-logo main_err"></div>
                                                </div>

                                                <div class="col-md-6 col-sm-6">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form-label" for="pf_contact_name">Contact Name</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="This is the name that users will contact"></em>
                                                        </div>
                                                        <div class="form-control-wrap"><input type="text"  class="form-control cstm_input_form" id="pf_contact_name" value="{{ $profile->contact_name}}" name="pf_contact_name" /></div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form_label_cstm" for="fb_link">Facebook Link</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your Facebook Link"></em>
                                                        </div>
                                                        <div class="form-control-wrap">
                                                            <input type="text" class="form-control form_control_cstm" id="fb_link" value="{{$profile->fb_link}}" name="fb_link" />
                                                        </div>
                                                    </div>
                                                </div>  	
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form_label_cstm" for="insta_link">Instagram Link</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your Instagram Link"></em>
                                                        </div>
                                                        <div class="form-control-wrap">
                                                            <input type="text" class="form-control form_control_cstm" id="insta_link" value="{{$profile->insta_link}}" name="insta_link" />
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
                                                            <input type="text" class="form-control form_control_cstm" id="in_link" value="{{$profile->in_link}}" name="in_link" />
                                                        </div>
                                                    </div>
                                                </div> 

                                                <div class="col-md-12 col-sm-6">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form_label_cstm" for="fw-mobile-number">Description</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Write at least 100 words, give as much detail as possible about your business mission, why and how you do it "></em>
                                                            </div>
                                                        <div class="form-control-wrap">
                                                            <textarea name="description" class=" main__description form-control form-control-sm textarea_cstm" id="cf-default-textarea">{{ $profile->profile_description}}</textarea>
                                                            <div class="error-main-desc main_err"></div>
                                                        </div>
                                                    </div>
                                                </div>


                                                <?php
                                                    if (!empty($profile) && $profile->i_deliver_online_sessions=='true') {
                                                        $i_deliver_online_sessions__val = "true";
                                                        $i_deliver_online_sessions__check = "checked";
                                                        if($profile->service_categories != ''){
                                                            $i_deliver_online_sessions__dataval = "true";
                                                        }else{
                                                            $i_deliver_online_sessions__dataval = "false";
                                                        }
                                                    }else{
                                                        $i_deliver_online_sessions__val = "false";
                                                        $i_deliver_online_sessions__check = "";
                                                        $i_deliver_online_sessions__dataval = "false";
                                                    }
                            
                                                    if (!empty($profile) && $profile->i_travel_to_you=='true') {
                                                        $i_travel_to_you__val = "true";
                                                        $i_travel_to_you__check = "checked";
                                                        if($profile->service_categories != ''){
                                                            $i_travel_to_you__dataval = "true";
                                                        }else{
                                                            $i_travel_to_you__dataval = "false";
                                                        }
                                                    }else{
                                                        $i_travel_to_you__val = "false";
                                                        $i_travel_to_you__check = "";
                                                        $i_travel_to_you__dataval = "false";
                                                    }
                            
                                                    if (!empty($profile) && $profile->you_travel_to_me=='true') {
                                                        $you_travel_to_me__val = "true";
                                                        $you_travel_to_me__check = "checked";
                                                        if($profile->service_categories != ''){
                                                            $you_travel_to_me__dataval = "true";
                                                        }else{
                                                            $you_travel_to_me__dataval = "false";
                                                        }
                                                    }else{
                                                        $you_travel_to_me__val = "false";
                                                        $you_travel_to_me__check = "";
                                                        $you_travel_to_me__dataval = "false";
                                                    }
                            
                                                    if (!empty($profile) && $profile->i_send_products_to_you=='true') {
                                                        $i_send_products_to_you__val = "true";
                                                        $i_send_products_to_you__check = "checked";
                                                        if($profile->service_categories != ''){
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
                                                    <h5 class="mb-2 mt-2">What best describes your business?</h5>
                                                </div>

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

                                                    <div class="error-business-describe main_err"></div>
                                                </div>



                                                <div class="col-md-12 col-sm-12">
                                                    <h5 class="mb-2 mt-2">What is your Order Journey?</h5>
                                                </div>
                                                <div class="row business_describe">
                                                    <div class="col-md-6 col-sm-6 mt-1">
                                                        <div class="form_labl_check">
                                                            <div class="form-control-wrap d-flex align-items-center gap-2 h-auto">
                                                                <input type="radio" id="manual_operation_order_journey" name="order_journey" value="0" <?php echo isset($user->order_journey) && $user->order_journey == 0 ? 'checked' : '' ?>  onchange="change_partner_order_journey(0)" >
                                                                <label for="manual_operation_order_journey">Option 1 (Manual Operation) <br>
                                                                    <small>This option is the Manual Operation, in which seller completes order manually</small>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-sm-6 mt-1">
                                                        <div class="form_labl_check">
                                                            <div class="form-control-wrap d-flex align-items-center gap-2 h-auto">
                                                                <input type="radio" id="discount_code_order_journey" name="order_journey" value="1" <?php echo isset($user->order_journey) && $user->order_journey == 1 ? 'checked' : '' ?>  onchange="change_partner_order_journey(1)">
                                                                <label for="discount_code_order_journey">Option 2 (Discount Code) <br>
                                                                    <small>In this option, seller provides 100% discount codes to the customers</small>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>




                                            </div>
                                        </div>
                                    </div>
                                    <!-- ============= basic information end =============  -->


                                    <!-- ============ Services / product start ============= -->
                                    <div class="card_cstm card-bordered custm_radius_spr p-3 mb-4 both__data">
                                        <div class="card_header edit-profile-tool">
                                            <h3 class="dasbord_titles"><?= $title__text ?></h3>
                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add <?= $title__text ?>"></em>
                                        </div>


                                        <div class="row justify-content-center mb-4">

                                            <div class="col-lg-12">
                                                <div class="error-main-add main_err mt-3"></div>
                                            </div>

                                            <?php 
                                                if($main__type == 'both' || $main__type == 'service'){
                                                    $service_style = "block"; // show service style block
                                                }else{ 
                                                    $service_style = "none"; // show service style none
                                                } 

                                                if($main__type == 'both' || $main__type == 'product'){
                                                    $product_style = "block"; // show product style block
                                                }else{
                                                    $product_style = "none"; // show product style none
                                                }
                                            ?>

                                            <div class="col-md-3 text-center" id="add_service_id" style="display: <?= $service_style ?>;">
                                                <div class="cstm_AddRemove1">
                                                    <a href="javascript:void(0);" class="add_button_cat service_only" title="Add field">Add Service <em class="icon ni ni-plus"></em></a>
                                                </div>
                                            </div>
                                        
                                            <div class="col-md-3 text-center" id="add_product_id" style="display: <?= $product_style ?>;">
                                                <div class="cstm_AddRemove1">
                                                    <a href="javascript:void(0);" class="add_button_cat product_only" title="Add field">Add Product <em class="icon ni ni-plus"></em></a>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="card_inner_cstm p-1 main_edit_profile">
                                            <div class="field_wrapper_falit_cat">
                                                <?php 
                                                $cat=unserialize($profile->service_categories);
                                                if(!empty($cat)){
                                                    foreach($cat as $key => $ca){
                                                        $title__text = $title__text;
                                                        if($ca['service_type'] == 'option4'){
                                                            $title__text = "Product";
                                                            $saved_type_in_db = "product";
                                                        }else{
                                                            $title__text = "Service";
                                                            $saved_type_in_db = "service";
                                                        }
                                                    ?> 
                                                    <div class="row gy-3 count_service ser_name main__box__<?= $saved_type_in_db ?> relative mt-1 <?= $key == 0 ? 'first__time' : '' ?>" style="<?= $key == 0 ? 'display: flex;' : '' ?>">

                                                        <input type="hidden" name="service_name[<?php echo $key ?>][is_vat_enabled_main]" value="<?php echo isset($ca['is_vat_enabled_main']) ? $ca['is_vat_enabled_main'] : 'yes' ?>">

                                                        <div class="col-md-12 col-sm-12">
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
                                                                <div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control required form_control_cstm edit-cstm" id="service_name" value="<?php echo $ca['name'];  ?>" name="service_name[<?php echo $key ?>][name]" required="" /></div>
                                                            </div>
                                                        </div>

                                                        
                                                        <div class="col-md-12 col-sm-12 redeem_url_val_dv" style="display: {{isset($user->order_journey) && $user->order_journey == 1 ? 'block' : 'none'}}">
                                                            <div class="form-group">
                                                                <div class="inform-tool">
                                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Code Redeem URL</label>
                                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Redeem URL for this <?= $title__text ?>"></em>
                                                                </div>
                                                                <div class="form-control-wrap">
                                                                    <input type="url" data-msg="Required" class="form-control required redeem_url_val" value="<?php echo isset($ca['redeem_url']) && $ca['redeem_url'] != '' ? $ca['redeem_url'] : ''; ?>" name="service_name[<?php echo $key ?>][redeem_url]" required="" />
                                                                </div>
                                                            </div>
                                                        </div>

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
                                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the category service"></em>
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

                                                        <div class="col-md-12 col-sm-12">
                                                            <div class="form-group">
                                                                <div class="inform-tool">
                                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Description</label>
                                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Give detail of the <?= $title__text ?> eg. <?= $title__text ?> length, goal, who’s it aimed at, what the user receives etc. Use key words that assist in AI searches."></em>
                                                                    </div>
                                                                <div class="form-control-wrap">
                                                                    <textarea class="form-control  form_control_cstm edit-cstm" name="service_name[<?php echo $key ?>][service_desc]" id="service_desc"><?php echo $ca['service_desc'] ?? '';  ?></textarea>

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
                                                                    <select class="required form-control cstm_input_form service__type" id="service_name" name="service_name[<?php echo $key ?>][service_type]">
                                                                        <option value="">Select</option>

                                                                            <?php 
                                                                                if (!empty($profile) && $profile->i_deliver_online_sessions == "true" && $saved_type_in_db == 'service'){
                                                                                    $i_deliver_online_sessions__style = "block";
                                                                                }else{$i_deliver_online_sessions__style = "none";}

                                                                                if (!empty($profile) && $profile->i_travel_to_you == "true" && $saved_type_in_db == 'service'){
                                                                                    $i_travel_to_you__style = "block";
                                                                                }else{$i_travel_to_you__style = "none";}

                                                                                if (!empty($profile) && $profile->you_travel_to_me == "true" && $saved_type_in_db == 'service'){
                                                                                    $you_travel_to_me__style = "block";
                                                                                }else{$you_travel_to_me__style = "none";}

                                                                                if (!empty($profile) && $profile->i_send_products_to_you == "true" && $saved_type_in_db == 'product'){
                                                                                    $i_send_products_to_you__style = "display";
                                                                                }else{$i_send_products_to_you__style = "none";}
                                                                            ?>

                                                                            <option class="i_deliver_online_sessions__class" style="display: <?= $i_deliver_online_sessions__style ?>;" <?= !empty($ca['service_type']) && $ca['service_type'] == 'option1' ? 'selected' : ''; ?> value="option1">I deliver online services</option>

                                                                            <option class="i_travel_to_you__class" style="display: <?= $i_travel_to_you__style ?>;" <?= !empty($ca['service_type']) && $ca['service_type'] == 'option2' ? 'selected' : ''; ?> value="option2">I travel to the customer for mobile services </option>
                                                                        
                                                                            <option class="you_travel_to_me__class" style="display: <?= $you_travel_to_me__style ?>;" <?= !empty($ca['service_type']) && $ca['service_type'] == 'option3' ? 'selected' : ''; ?> value="option3">The customer travels to me at my location </option>

                                                                            <option class="i_send_products_to_you__class" style="display: <?= $i_send_products_to_you__style ?>;" <?= !empty($ca['service_type']) && $ca['service_type'] == 'option4' ? 'selected' : ''; ?> value="option4">I send products to the customer </option>  
                                                                        
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        
                                                        <?php $show__service_dur = $main__type == 'service' ? 'block' : 'none' ?> 
                                                        <div class="col-lg-4 col-md-6 service__dur" style="display: <?= $show__service_dur ?>">
                                                            <div class="form-group">
                                                                <div class="inform-tool">    
                                                                    <label class="form-label" for="service_length_<?php echo $key ?>"><span class="main___title"><?= $title__text ?></span> Duration</label>
                                                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the <?= $title__text ?>?"></em>
                                                                </div>	
                                                                <div class="form-control-wrap">
                                                                    <div class="ser_hour_min" id="ser_hour_min_<?php echo $key ?>">
                                                                        <div class="services_label">
                                                                            <label class="form-label" for="service_hours_<?php echo $key ?>">Hours</label> 
                                                                            <select name="service_name[<?php echo $key ?>][hours]" onchange="funhours(this)" id="hours_<?php echo $key ?>" title="<?php echo $key ?>">
                                                                                <?php 
                                                                                    for($i=0; $i<=12; $i++){
                                                                                        $value = str_pad($i, 2, '0', STR_PAD_LEFT);
                                                                                        $selected = '';
                                                                                        $ca_hours = $ca['hours'] ?? '';
                                                                                        if($ca_hours){
                                                                                            if($value == $ca_hours){
                                                                                                $selected = 'selected';
                                                                                            }
                                                                                        }
                                                                                        echo "<option value=".$value." ".$selected.">".$value."</option>";
                                                                                    }
                                                                                ?> 
                                                                            </select>
                                                                        </div>
                                                                        <div class="services_label">											
                                                                            <label class="form-label" for="service_min_<?php echo $key ?>">Minutes</label> 
                                                                            <select name="service_name[<?php echo $key ?>][minutes]" id="minutes_<?php echo $key ?>" title="<?php echo $key ?>">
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

                                                        <!-- ================ Show normal price if multilocation not exist start ================ -->
                                                        <?php if($show_multilocation_data != 1): ?>
                                                            <input type="hidden" class="form-control" id="service_cost_val_<?php echo $key ?>" name="service_name[<?php echo $key ?>][cost]" value="<?php echo $ca['price'];  ?>" />

                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <div class="inform-tool">    
                                                                        <label class="form-label" for="service_cost"><span class="main___title"><?= $title__text ?></span> Cost (£)</label>
                                                                        <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How much is the <?= $title__text ?>? £ in the left box and pennies in the right box)"></em>
                                                                    </div>	
                                                                    <?php 
                                                                        if($ca['price'] == ''){
                                                                            $integerPart = '';
                                                                            $decimalPart = '';
                                                                        }else{
                                                                            $num = number_format($ca['price'],1);
                                                                            $parts = explode('.',$num);
                                                                            $integerPart = $parts[0];
                                                                            $decimalPart = $ca['price2'] ?? '';
                                                                        }
                                                                    ?>
                                                                    <div class="form-control-wrap">
                                                                        <div class="price_1_2" id="price_1_2_<?php echo $key;?>">
                                                                            <input type="number" class="required form-control" id="service_cost1_<?php echo $key;  ?>" name="service_name1[<?php echo $key ?>][cost]" value="<?php echo $integerPart;  ?>" onblur="sercost(<?php echo $key;  ?>)"/> 
                                                                            <b>.</b> 
                                                                            <input type="number" class="form-control" id="service_cost2_<?php echo $key ?>" name="service_name[<?php echo $key ?>][cost2]" onblur="sercost2(<?php echo $key ?>)" value="<?php echo $decimalPart;  ?>" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>    
                                                        <!-- ================ Show normal price if multilocation not exist end ================ -->


                                                        <!-- ================ Without multiple location revenue_split if exist start ================ -->
                                                        <?php if(isset($ca['is_multi_location_enabled']) && $ca['is_multi_location_enabled'] == 0) : ?>
                                                            <?php if (isset($ca['revenue_split']) && is_array($ca['revenue_split']) && !empty($ca['revenue_split'])): ?>
                                                                <input type="hidden" name="service_name[<?php echo $key ?>][revenue_split][partner_perc]" value="<?php echo isset($ca['revenue_split']['partner_perc']) && $ca['revenue_split']['partner_perc'] != '' ? $ca['revenue_split']['partner_perc'] : ''; ?>">
                                                                <input type="hidden" name="service_name[<?php echo $key ?>][revenue_split][boco_perc]" value="<?php echo isset($ca['revenue_split']['boco_perc']) && $ca['revenue_split']['boco_perc'] != '' ? $ca['revenue_split']['boco_perc'] : ''; ?>">
                                                                <input type="hidden" name="service_name[<?php echo $key ?>][revenue_split][sale_perc]" value="<?php echo isset($ca['revenue_split']['sale_perc']) && $ca['revenue_split']['sale_perc'] != '' ? $ca['revenue_split']['sale_perc'] : ''; ?>">
                                                                <input type="hidden" name="service_name[<?php echo $key ?>][revenue_split][full_price]" value="<?php echo isset($ca['revenue_split']['full_price']) && $ca['revenue_split']['full_price'] != '' ? $ca['revenue_split']['full_price'] : ''; ?>">
                                                                <input type="hidden" name="service_name[<?php echo $key ?>][revenue_split][actual_price]" value="<?php echo isset($ca['revenue_split']['actual_price']) && $ca['revenue_split']['actual_price'] != '' ? $ca['revenue_split']['actual_price'] : ''; ?>">
                                                                <input type="hidden" name="service_name[<?php echo $key ?>][revenue_split][partner_amount]" value="<?php echo isset($ca['revenue_split']['partner_amount']) && $ca['revenue_split']['partner_amount'] != '' ? $ca['revenue_split']['partner_amount'] : ''; ?>">
                                                                <input type="hidden" name="service_name[<?php echo $key ?>][revenue_split][bocoflex_amount]" value="<?php echo isset($ca['revenue_split']['bocoflex_amount']) && $ca['revenue_split']['bocoflex_amount'] != '' ? $ca['revenue_split']['bocoflex_amount'] : ''; ?>">
                                                                <input type="hidden" name="service_name[<?php echo $key ?>][revenue_split][is_vat_enabled]" value="<?php echo isset($ca['revenue_split']['is_vat_enabled']) && $ca['revenue_split']['is_vat_enabled'] != '' ? $ca['revenue_split']['is_vat_enabled'] : 'yes'; ?>">
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                        <!-- ================ Without multiple location revenue_split if exist end ================ -->
                                                        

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
                                                                            <input type="text" value="<?php echo isset($ca['multi_location']['cost'][$loc_key]) ? $ca['multi_location']['cost'][$loc_key] : ''; ?>" class="form-control w-75" min="0" name="service_name[<?php echo $key ?>][multi_location][cost][<?php echo $loc_key ?>]" required />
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

                                                                <!-- Add hidden input for revenue_split -->
                                                                <?php if(isset($ca['is_multi_location_enabled']) && $ca['is_multi_location_enabled'] == 1) : ?>
                                                                    <?php if(isset($ca['multi_location']['revenue_split']) && is_array($ca['multi_location']['revenue_split']) && !empty($ca['multi_location']['revenue_split']) ): ?>
                                                                        <input type="hidden" name="service_name[<?php echo $key; ?>][multi_location][revenue_split][<?php echo $loc_key; ?>][partner_perc]" value="<?php echo isset($ca['multi_location']['revenue_split'][$loc_key]['partner_perc']) && $ca['multi_location']['revenue_split'][$loc_key]['partner_perc'] != '' ? $ca['multi_location']['revenue_split'][$loc_key]['partner_perc'] : ''; ?>">
                                                                        <input type="hidden" name="service_name[<?php echo $key; ?>][multi_location][revenue_split][<?php echo $loc_key; ?>][boco_perc]" value="<?php echo isset($ca['multi_location']['revenue_split'][$loc_key]['boco_perc']) && $ca['multi_location']['revenue_split'][$loc_key]['boco_perc'] != '' ? $ca['multi_location']['revenue_split'][$loc_key]['boco_perc'] : ''; ?>">
                                                                        <input type="hidden" name="service_name[<?php echo $key; ?>][multi_location][revenue_split][<?php echo $loc_key; ?>][sale_perc]" value="<?php echo isset($ca['multi_location']['revenue_split'][$loc_key]['sale_perc']) && $ca['multi_location']['revenue_split'][$loc_key]['sale_perc'] != '' ? $ca['multi_location']['revenue_split'][$loc_key]['sale_perc'] : ''; ?>">
                                                                        <input type="hidden" name="service_name[<?php echo $key; ?>][multi_location][revenue_split][<?php echo $loc_key; ?>][full_price]" value="<?php echo isset($ca['multi_location']['revenue_split'][$loc_key]['full_price']) && $ca['multi_location']['revenue_split'][$loc_key]['full_price'] != '' ? $ca['multi_location']['revenue_split'][$loc_key]['full_price'] : ''; ?>">
                                                                        <input type="hidden" name="service_name[<?php echo $key; ?>][multi_location][revenue_split][<?php echo $loc_key; ?>][actual_price]" value="<?php echo isset($ca['multi_location']['revenue_split'][$loc_key]['actual_price']) && $ca['multi_location']['revenue_split'][$loc_key]['actual_price'] != '' ? $ca['multi_location']['revenue_split'][$loc_key]['actual_price'] : ''; ?>">
                                                                        <input type="hidden" name="service_name[<?php echo $key; ?>][multi_location][revenue_split][<?php echo $loc_key; ?>][partner_amount]" value="<?php echo isset($ca['multi_location']['revenue_split'][$loc_key]['partner_amount']) && $ca['multi_location']['revenue_split'][$loc_key]['partner_amount'] != '' ? $ca['multi_location']['revenue_split'][$loc_key]['partner_amount'] : ''; ?>">
                                                                        <input type="hidden" name="service_name[<?php echo $key; ?>][multi_location][revenue_split][<?php echo $loc_key; ?>][bocoflex_amount]" value="<?php echo isset($ca['multi_location']['revenue_split'][$loc_key]['bocoflex_amount']) && $ca['multi_location']['revenue_split'][$loc_key]['bocoflex_amount'] != '' ? $ca['multi_location']['revenue_split'][$loc_key]['bocoflex_amount'] : ''; ?>">
                                                                        <input type="hidden" name="service_name[<?php echo $key; ?>][multi_location][revenue_split][<?php echo $loc_key; ?>][is_vat_enabled]" value="<?php echo isset($ca['multi_location']['revenue_split'][$loc_key]['is_vat_enabled']) && $ca['multi_location']['revenue_split'][$loc_key]['is_vat_enabled'] != '' ? $ca['multi_location']['revenue_split'][$loc_key]['is_vat_enabled'] : 'yes'; ?>">
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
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
                                                                    <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[<?php echo $key ?>][detail_feature]" required><?php echo $ca['detail_feature'] ?? '';  ?></textarea>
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
                                                                    <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[<?php echo $key ?>][purchase_info]" required><?php echo $ca['purchase_info'] ?? '';  ?></textarea>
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
                                                                            <input type="number" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" id="shipping_minimum_days" value="<?php echo $ca['shipping_minimum_days'] ?? '';  ?>" name="service_name[<?php echo $key ?>][shipping_minimum_days]" required="" />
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
                                                                            <input type="number" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" id="shipping_maximum_days" value="<?php echo $ca['shipping_maximum_days'] ?? '';  ?>" name="service_name[<?php echo $key ?>][shipping_maximum_days]" required="" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-sm-12 mt-0 mb-4">
                                                                    <div class="form-group">
                                                                        <div class="inform-tool">
                                                                            <label class="form-label" for="shipping_chargeable">Is Shipping Chargeable?</label>
                                                                        </div>
                                                                        <div class="form-control-wrap">
                                                                            <select class="required form-control cstm_input_form shipping_chargeable" id="shipping_chargeable" name="service_name[<?php echo $key ?>][shipping_chargeable]">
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
                                                                            <input type="text" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" id="shipping_cost" value="<?php echo $ca['shipping_cost'] ?? '';  ?>" name="service_name[<?php echo $key ?>][shipping_cost]" required="" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>    
                                                        <!-- ================ show shipping fields end ================ -->


                                                    
                                                        <?php if($key==0 ){ ?>
                                                            <?php $add__more_remove_for_both = $main__type == 'both' ? 'none' : 'block' ?> 
                                                            <div class="cstm_AddRemove" style="display: <?= $add__more_remove_for_both ?>">
                                                                <?php 
                                                                    $add_extra_class = '';
                                                                    if($main__type == 'product'){
                                                                        $add_extra_class = 'product_only';
                                                                    }
                                                                    if($main__type == 'service'){
                                                                        $add_extra_class = 'service_only';
                                                                    }
                                                                ?>
                                                            </div>

                                                            <div class="cstm-remove-btn">
                                                                <a href="javascript:void(0);" class="remove_button_cat__first" onclick="clear_data_first()" ><em class="icon ni ni-trash"></em></a>
                                                            </div>
                                                        <?php } else { ?>
                                                            <div class="cstm-remove-btn">
                                                                <a href="javascript:void(0);" class="remove_button_cat">
                                                                    <span class="btntexts">Remove</span> 
                                                                    <em class="icon ni ni-trash"></em>
                                                                </a>
                                                            </div>
                                                        <?php } ?> 
                                                        
                                                    </div>
                                                <?php } } else { ?>
                                                    <?php $show__main_box = $main__type == 'both' ? 'none' : 'flex' ?> 
                                                    <div class="row gy-3 count_service ser_name first__time relative mt-2" style="display: <?= $show__main_box ?>" >

                                                        <div class="col-md-12 col-sm-12">
                                                            <div class="form-group">
                                                                <div class="inform-tool">
                                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Name</label>
                                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What <?= $title__text ?> are you offering?"></em>
                                                                </div>
                                                                <div class="form-control-wrap">
                                                                    <input type="text" data-msg="Required" class="form-control required form_control_cstm customm-class" id="service_name" name="service_name[0][name]" required="" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        
                                                        <div class="col-md-12 col-sm-12 redeem_url_val_dv" style="display: {{isset($user->order_journey) && $user->order_journey == 1 ? 'block' : 'none'}}">
                                                            <div class="form-group">
                                                                <div class="inform-tool">
                                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Code Redeem URL</label>
                                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Redeem URL for this <?= $title__text ?>"></em>
                                                                </div>
                                                                <div class="form-control-wrap">
                                                                    <input type="url" data-msg="Required" class="form-control required redeem_url_val" name="service_name[0][redeem_url]" required="" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                       

                                                        <?php $show__product_form = $main__type == 'product' ? 'block' : 'none' ?> 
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
                                                                    <select class="form-control cstm_input_form subscription__category" id="service__cat" name="service_name[0][service__cat][]" multiple>
                                                                        <option value="">Select</option>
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
                                                                    <select class="form-control cstm_input_form" id="service__ser" name="service_name[0][service__ser][]" multiple>
                                                                        <option value="">Select</option>
                                                                        @foreach($get_service_as_per_user_cat_arr as $ser)
                                                                            <option value="{{$ser['service_id']}}">{{$ser['service_name']}}</option>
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
                                                                    <textarea class="form-control cstm_input_form" name="service_name[0][service_desc]" id="service_name"></textarea>

                                                                    <input type="hidden" name="service_name[0][search_description]" >

                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6 col-md-12 service__type_width">
                                                            <div class="form-group">
                                                                <div class="inform-tool"> 
                                                                    <label class="form-label" for="service_name"><span class="main___title"><?= $title__text ?></span> Type</label>
                                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select how you deliver this <?= $title__text ?> (e.g You come to me for a Gym Membership)"></em>
                                                                </div>
                                                                <div class="form-control-wrap">
                                                                    <select class="required form-control cstm_input_form service__type" id="service_name" name="service_name[0][service_type]">
                                                                        <option value="">Select</option>
                                                                        <?php 
                                                                            if (!empty($profile) && $profile->i_deliver_online_sessions == "true"){
                                                                                $i_deliver_online_sessions__style = "block";
                                                                            }else{$i_deliver_online_sessions__style = "none";}

                                                                            if (!empty($profile) && $profile->i_travel_to_you == "true"){
                                                                                $i_travel_to_you__style = "block";
                                                                            }else{$i_travel_to_you__style = "none";}

                                                                            if (!empty($profile) && $profile->you_travel_to_me == "true"){
                                                                                $you_travel_to_me__style = "block";
                                                                            }else{$you_travel_to_me__style = "none";}

                                                                            if (!empty($profile) && $profile->i_send_products_to_you == "true"){
                                                                                $i_send_products_to_you__style = "block";
                                                                            }else{$i_send_products_to_you__style = "none";}
                                                                        ?>
                                                                        
                                                                        <option class="i_deliver_online_sessions__class" style="display: <?= $i_deliver_online_sessions__style ?>;" value="option1">I deliver online services</option>
                                                                    
                                                                        <option class="i_travel_to_you__class" style="display: <?= $i_travel_to_you__style ?>;"  value="option2">I travel to the customer for mobile services </option>
                                                                    
                                                                        <option class="you_travel_to_me__class" style="display: <?= $you_travel_to_me__style ?>;"  value="option3">The customer travels to me at my location </option>
                                                                    
                                                                        <option class="i_send_products_to_you__class" style="display: <?= $i_send_products_to_you__style ?>;" value="option4">I send products to the customer </option>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                            
                                                        <?php $show__service_dur = $main__type == 'service' ? 'block' : 'none' ?>  
                                                        <div class="col-lg-4 col-md-6 service__dur" style="display: <?= $show__service_dur ?>">
                                                            <div class="form-group">
                                                                <div class="inform-tool">
                                                                    <label class="form-label" for="service_length_0"><span class="main___title"><?= $title__text ?></span> Duration</label>
                                                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the <?= $title__text ?>?"></em>
                                                                </div>
                                                                <div class="form-control-wrap">
                                                                    <input type="hidden"  class="form-control" id="service_length_0" name="service_name[0][length]" value="1" />
                                                                    <div class="ser_hour_min" id="ser_hour_min_0">
                                                                        <div class="services_label">	
                                                                            <label class="form-label" for="service_hours_0">Hours</label> 
                                                                            <select  name="service_name[0][hours]" onchange="funhours(this)" id="hours_0" title="0">
                                                                                <?php 
                                                                                    for($i=0; $i<=12; $i++){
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
                                                                                    for($k=0; $k<=59; $k++){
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
                                                                            <input type="number" class="form-control required" id="service_cost1_0" name="service_name1[0][cost]" onblur="sercost('0')" /> <b>.</b> <input type="number" class="form-control" id="service_cost2_0" name="service_name[0][cost2]" onblur="sercost2('0')"/>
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
                                                                    <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[0][detail_feature]" required></textarea>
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
                                                                    <textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name[0][purchase_info]" required></textarea>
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
                                                                            <input type="number" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" name="service_name[0][shipping_minimum_days]" required />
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
                                                                            <input type="number" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" name="service_name[0][shipping_maximum_days]" required />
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
                                                                            <input type="text" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" id="shipping_cost" name="service_name[0][shipping_cost]" required />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                        <!-- ================ show shipping fields end ================ -->



                                                        <?php $add__more_remove_for_both = $main__type == 'both' ? 'none' : 'block' ?> 
                                                        <div class="cstm_AddRemove" style="display: <?= $add__more_remove_for_both ?>">
                                                            <?php 
                                                                $add_extra_class = '';
                                                                if($main__type == 'product'){
                                                                    $add_extra_class = 'product_only';
                                                                }
                                                                if($main__type == 'service'){
                                                                    $add_extra_class = 'service_only';
                                                                }
                                                            ?>
                                                        </div>
                                                        <div class="cstm-remove-btn">
                                                            <a href="javascript:void(0);" class="remove_button_cat__first" onclick="clear_data_first()" ><em class="icon ni ni-trash"></em></a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- ============ Services / product end ============= -->


                                    <!-- =========== features start ============== -->
                                    <?php 
                                        if ($show == 'yes'){
                                            $show_service__data__style = "block";
                                        } else{
                                            $show_service__data__style = "none";
                                        }
                                    ?>


                                    <div class="card_cstm card-bordered custm_radius_spr p-3 mb-4 service__data main__features" style="display: <?= $show_service__data__style ?>;">
                                        <div class="card_header mb-0 edit-profile-tool">
                                            <h3 class="dasbord_titles">Features</h3>
                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Select the features that you offer"></em>
                                        </div>  
                                        <div class="error-main-facilities main_err"></div>
                                        <div class="card_inner_cstm">
                                            <div class="field_wrapper_falit">
                                                <?php
                                                $fac=unserialize($profile->facilities);
                                                if(!empty($profile) && !empty($facilities) && !empty($fac)){
                                                    foreach ($facilities as $key=>$faci) {
                                                        if (!empty($faci->fac_name) && !empty($fac)){
                                                            if (in_array($faci->fac_name, $fac)){
                                                                $selected="checked='checked'";
                                                            }else{
                                                                $selected="";
                                                            }
                                                        ?>
                                                        <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="facilities<?php echo $key;?>">
                                                            <input type="checkbox" data-slectedday="<?php echo $key;?>" id="facilities<?php echo $key;?>" name="facilities<?php echo $key;?>"  class="custom_checkboxs" style="" <?php echo $selected;?> autocomplete="off"> 
                                                            <span class="spantexts"><?php echo $faci->fac_name;?></span> 
                                                            <span class="checkmarks"></span> 
                                                        </label>
                                                <?php } } } else { foreach ( $facilities as $key=>$faci) { ?>
                                                    <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="facilities<?php echo $key;   ?>">
                                                        <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="facilities<?php echo $key;   ?>" name="facilities<?php echo $key;   ?>"  class="custom_checkboxs" style=""  autocomplete="off"> <span class="spantexts"><?php echo $faci->fac_name;  ?></span> <span class="checkmarks"></span> 
                                                    </label>
                                                <?php } }  ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- =========== features end ============== -->


                                    <!-- =========== Opening Hours start =============  -->
                                    <div class="card_cstm card-bordered custm_radius_spr p-3 mb-4 service__data" style="display: <?= $show_service__data__style ?>;">
                                        <div class="card_header mb-0 edit-profile-tool">
                                            <h3 class="dasbord_titles">Opening Hours</h3>
                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What days and hours do you operate?"></em>
                                        </div>
                                        <div class="error-main-hours main_err"></div>
                                        <div class="card_inner_cstm">
                                            <div class="row gy-2">
                                                <div class="panel-body"> 
                                                    <div class="ur-form-row">
                                                        <div id="unavailable_days" class="ur-form-grid ur-grid-1" >
                                                            <div class="ur-field-item">
                                                                <div class="form-row validate-required user-registration-validated" id="">
                                                                    <label for="user_login" class="ur-label weeklabel">Available week days <abbr class="required" title="required">*</abbr></label>
                                                                    <fieldset class="cstmtime_slots">                                         
                                                                        <?php
                                                                        $set_services_selected_day=unserialize($profile->set_services_selected_day);
                                                                        $service_timesloat=unserialize($profile->service_timesloat);
                                                                        $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
                                                                        if(!empty($set_services_selected_day)){
                                                                            foreach ($days as $key=>$day) {
                                                                                if (in_array($day, $set_services_selected_day)){
                                                                                    $selected="checked='checked'";	  
                                                                                } else { 
                                                                                    $selected="";
                                                                                }	 
                                                                            ?>
                                                                                <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="set_services_selected_day<?php echo $key; ?>">
                                                                                    <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="set_services_selected_day<?php echo $key; ?>" name="set_services_selected_day<?php echo $key; ?>"  class="custom_checkbox" style="" <?php echo $selected ; ?> autocomplete="off"> 
                                                                                    <span class="spantexts"><?php echo $day; ?></span> 
                                                                                    <span class="checkmarks"></span> 
                                                                                </label>         
                                                                        <?php } } else { ?>

                                                                            <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="set_services_selected_day0">
                                                                                <input type="checkbox" data-slectedday="0" id="set_services_selected_day0" name="set_services_selected_day0"  class="custom_checkbox" style="" autocomplete="off" > 
                                                                                <span class="spantexts">Sunday</span>
                                                                                <span class="checkmarks"></span>
                                                                            </label>

                                                                            <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="set_services_selected_day1">
                                                                                <input type="checkbox" data-slectedday="1" id="set_services_selected_day1" name="set_services_selected_day1"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                                <span class="spantexts">Monday</span>
                                                                                <span class="checkmarks"></span>
                                                                            </label>

                                                                            <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="set_services_selected_day2">
                                                                                <input type="checkbox" data-slectedday="2" id="set_services_selected_day2" name="set_services_selected_day2"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                                <span class="spantexts">Tuesday</span>
                                                                                <span class="checkmarks"></span>
                                                                            </label>

                                                                            <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="set_services_selected_day3">
                                                                                <input type="checkbox" data-slectedday="3" id="set_services_selected_day3" name="set_services_selected_day3"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                                <span class="spantexts">Wednesday</span>
                                                                                <span class="checkmarks"></span>
                                                                            </label> 

                                                                            <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc"  for="set_services_selected_day4">
                                                                                <input type="checkbox" data-slectedday="4" id="set_services_selected_day4" name="set_services_selected_day4"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                                <span class="spantexts">Thursday</span>
                                                                                <span class="checkmarks"></span>
                                                                            </label>

                                                                            <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="set_services_selected_day5">
                                                                                <input type="checkbox" data-slectedday="5" id="set_services_selected_day5" name="set_services_selected_day5"  class="custom_checkbox" style="" autocomplete="off"> 
                                                                                <span class="spantexts">Friday</span>
                                                                                <span class="checkmarks"></span>
                                                                            </label>

                                                                            <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="set_services_selected_day6">
                                                                                <input type="checkbox" data-slectedday="6" id="set_services_selected_day6" name="set_services_selected_day6" class="custom_checkbox" style=""  autocomplete="off"> 
                                                                                <span class="spantexts">Saturday</span>
                                                                                <span class="checkmarks"></span>
                                                                            </label>

                                                                        <?php } ?>  
                                                                    </fieldset>
                                                                </div>
                                                            </div>
                                                        </div>
                                    
                                                        <div id="timeslot_selected_id" >
                                                            <div class="ur-field-item">

                                                                <div id="days_div0" style="<?php if(empty($service_timesloat['Sunday'])){ echo 'display:none'; } ?>" class="sunday_div">
                                                                    <label class="custm_days">Sunday</label>
                                                                    <div class="input_fields_wrap timeslotSunday">
                                                                        <div class="input_custom_field">
                                                                            <?php 
                                                                            if(!empty($service_timesloat['Sunday'])){
                                                                                foreach($service_timesloat['Sunday'] as $key=>$sun) {  
                                                                                ?>	
                                                                                <div class="cstm_filed_M count_sun">					
                                                                                    <input type="time" class="check_valid" value="<?php echo $sun['start_time']; ?>" id="appt_timesloat" name="start_srv_timesloat[Sunday][<?php echo $key ?>]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" value="<?php echo $sun['end_time']; ?>" id="appt_timesloat" name="end_srv_timesloat[Sunday][<?php echo $key ?>]" required="">  

                                                                                    <?php if($key!=0){  ?>
                                                                                        <a href="#" class="remove_field_sun">
                                                                                            <em class="icon ni ni-trash"></em>
                                                                                        </a>				
                                                                                    <?php  } ?>
                                                                                </div></br>
                                                                            <?php } ?>
                                                                            <?php } else { ?>
                                                                                <div class="cstm_filed_M count_sun">	
                                                                                    <input type="time" class="check_valid"  id="appt_timesloat_start"  name="start_srv_timesloat[Sunday][0]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_end" name="end_srv_timesloat[Sunday][0]" required="">
                                                                                </div>
                                                                            <?php } ?>    
                                                                            <button class="add_field_button"><em class="icon ni ni-plus"></em></button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                        
                                                                <div id="days_div1" style="<?php if(empty($service_timesloat['Monday'])){ echo 'display:none'; } ?>" class="sunday_div">
                                                                    <label class="custm_days">Monday</label>
                                                                    <div class="input_fields_wrap timeslotSunday">
                                                                        <div class="input_custom_field_mon">
                                                                            <?php 
                                                                            if(!empty($service_timesloat['Monday'])){ 
                                                                                foreach($service_timesloat['Monday'] as $key=>$mon){  
                                                                                    ?>
                                                                                    <div class="cstm_filed_M count_mon">
                                                                                        <input type="time" class="check_valid" value="<?php echo $mon['start_time']; ?>" id="appt_timesloat_mon_start" name="start_srv_timesloat[Monday][<?php echo $key ?>]" required="">
                                                                                        - 
                                                                                        <input type="time" value="<?php echo $mon['end_time'];  ?>" class="check_valid" id="appt_timesloat_mon_end" name="end_srv_timesloat[Monday][<?php echo $key ?>]" required=""> 
                                                                                        <?php if($key!=0){ ?>  
                                                                                            <a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a>		
                                                                                        <?php } ?>
                                                                                    </div>
                                                                                    </br>
                                                                            <?php } } else { ?>
                                                                                <div class="cstm_filed_M count_mon">
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_start" name="start_srv_timesloat[Monday][0]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_end" name="end_srv_timesloat[Monday][0]" required="">
                                                                                </div>
                                                                            <?php } ?>						
                                                                            <button class="add_field_button_mon"><em class="icon ni ni-plus"></em></button>											   						
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div id="days_div2" style="<?php if(empty($service_timesloat['Tuesday'])){ echo 'display:none'; } ?>" class="sunday_div">
                                                                    <label class="custm_days">Tuesday</label>
                                                                    <div class="input_fields_wrap timeslotSunday">
                                                                        <div class="input_custom_field_tue">
                                                                            <?php 
                                                                            if(!empty($service_timesloat['Tuesday'])){ 
                                                                                foreach($service_timesloat['Tuesday'] as $key=>$tue){  ?>
                                                                                    <div class="cstm_filed_M count_tue">
                                                                                        <input type="time" class="check_valid" value="<?php echo $tue['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Tuesday][<?php echo $key ?>]" required="">
                                                                                        - 
                                                                                        <input type="time" value="<?php echo $tue['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][<?php echo $key ?>]" required="">  
                                                                                        <?php if($key!=0){ ?>
                                                                                            <a href="#" class="remove_field_tue"><em class="icon ni ni-trash"></em></a>					
                                                                                        <?php } ?>
                                                                                    </div></br>
                                                                            <?php } } else { ?>
                                                                                <div class="cstm_filed_M count_tue">
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_start" name="start_srv_timesloat[Tuesday][0]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_end" name="end_srv_timesloat[Tuesday][0]" required="">
                                                                                </div>                            
                                                                            <?php } ?>							                                    
                                                                            <button class="add_field_button_tue"><em class="icon ni ni-plus"></em></button>						
                                                                        </div>
                                                                    </div>
                                                                </div>
                                        
                                                                <div id="days_div3" style="<?php if(empty($service_timesloat['Wednesday'])){ echo 'display:none'; } ?>" class="sunday_div">
                                                                    <label class="custm_days">Wednesday</label>
                                                                    <div class="input_fields_wrap timeslotSunday">
                                                                        <div class="input_custom_field_wed">
                                                                            <?php 
                                                                            if(!empty($service_timesloat['Wednesday'])){ 
                                                                                foreach($service_timesloat['Wednesday'] as $key=>$wed){ ?>				
                                                                                    <div class="cstm_filed_M count_wed">
                                                                                        <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $wed['start_time'];  ?>" name="start_srv_timesloat[Wednesday][<?php echo $key ?>]" required="">
                                                                                        - 
                                                                                        <input type="time" class="check_valid" value="<?php echo $wed['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Wednesday][<?php echo $key ?>]" required="">  
                                                                                        <?php if($key!=0){ ?>  
                                                                                            <a href="#" class="remove_field_wed"><em class="icon ni ni-trash"></em></a>				
                                                                                        <?php  } ?>
                                                                                    </div></br>                      
                                                                            <?php } } else { ?>
                                                                                <div class="cstm_filed_M count_wed">
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_start" name="start_srv_timesloat[Wednesday][0]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_end" name="end_srv_timesloat[Wednesday][0]" required="">
                                                                                </div>			
                                                                            <?php } ?>									
                                                                            <button class="add_field_button_wed"><em class="icon ni ni-plus"></em></button>						
                                                                        </div>
                                                                    </div>
                                                                </div> 
                                        
                                                                <div id="days_div4"  style="<?php if(empty($service_timesloat['Thursday'])){ echo 'display:none'; } ?>" class="sunday_div">
                                                                    <label class="custm_days">Thursday</label>
                                                                    <div class="input_fields_wrap timeslotSunday">
                                                                        <div class="input_custom_field_thurs">
                                                                            <?php 
                                                                            if(!empty($service_timesloat['Thursday'])){ 
                                                                                foreach($service_timesloat['Thursday'] as $key=>$thu){ ?>
                                                                                    <div class="cstm_filed_M count_thurs">
                                                                                        <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $thu['start_time']; ?>" name="start_srv_timesloat[Thursday][<?php echo $key ?>]" required="">
                                                                                        - 
                                                                                        <input type="time" class="check_valid" value="<?php echo $thu['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Thursday][<?php echo $key ?>]" required="">
                                                                                        
                                                                                        <?php 
                                                                                        if($key!=0){  ?>
                                                                                        <a href="#" class="remove_field_thurs"><em class="icon ni ni-trash"></em></a>
                                                                                        <?php } ?>
                                                                                    </div></br>  
                                                                            <?php } } else { ?>
                                                                                <div class="cstm_filed_M count_thurs">
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_start" name="start_srv_timesloat[Thursday][0]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_end" name="end_srv_timesloat[Thursday][0]" required="">
                                                                                </div>                
                                                                            <?php } ?>									
                                                                            <button class="add_field_button_thurs"><em class="icon ni ni-plus"></em></button>	 
                                                                        </div>
                                                                    </div>
                                                                </div>
                                        
                                                                <div id="days_div5" style="<?php if(empty($service_timesloat['Friday'])){ echo 'display:none'; } ?>" class="sunday_div">
                                                                    <label class="custm_days">Friday</label>
                                                                    <div class="input_fields_wrap timeslotSunday">
                                                                        <div class="input_custom_field_fri">                
                                                                            <?php 
                                                                            if(!empty($service_timesloat['Friday'])){ 
                                                                                foreach($service_timesloat['Friday'] as $key=>$fri){ ?>
                                                                                <div class="cstm_filed_M count_fri">
                                                                                    <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $fri['start_time'];  ?>" name="start_srv_timesloat[Friday][<?php echo $key ?>]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" value="<?php echo $fri['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Friday][<?php echo $key ?>]" required="">

                                                                                    <?php if($key!=0){ ?>
                                                                                        <a href="#" class="remove_field_fri"><em class="icon ni ni-trash"></em></a>				
                                                                                    <?php  } ?>
                                                                                </div></br>                                      
                                                                            <?php } } else { ?>
                                                                                <div class="cstm_filed_M count_fri">
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_start" name="start_srv_timesloat[Friday][0]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_end" name="end_srv_timesloat[Friday][0]" required="">                  
                                                                                </div>												
                                                                            <?php } ?>							
                                                                            <button class="add_field_button_fri"><em class="icon ni ni-plus"></em></button>						
                                                                        </div>
                                                                    </div>
                                                                </div>
                                        
                                                                <div id="days_div6" style="<?php if(empty($service_timesloat['Saturday'])){ echo 'display:none'; } ?>" class="sunday_div">
                                                                    <label class="custm_days">Saturday</label>
                                                                    <div class="input_fields_wrap timeslotSunday">
                                                                        <div class="input_custom_field_sat">
                                                                            <?php if(!empty($service_timesloat['Saturday'])){ foreach($service_timesloat['Saturday'] as $key=>$sat){  ?>		
                                                                                <div class="cstm_filed_M count_sat">
                                                                                    <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $sat['start_time'];  ?>" name="start_srv_timesloat[Saturday][<?php echo $key ?>]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" value="<?php echo $sat['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Saturday][<?php echo $key ?>]" required=""> 

                                                                                    <?php if($key!=0){ ?>
                                                                                        <a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a>
                                                                                    <?php  } ?>
                                                                                </div></br>    
                                                                            <?php } } else { ?>
                                                                                <div class="cstm_filed_M count_sat">
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_start" name="start_srv_timesloat[Saturday][0]" required="">
                                                                                    - 
                                                                                    <input type="time" class="check_valid" id="appt_timesloat_end" name="end_srv_timesloat[Saturday][0]" required="">
                                                                                </div>																
                                                                            <?php } ?>									         
                                                                            <button class="add_field_button_sat"><em class="icon ni ni-plus"></em></button>						
                                                                        </div>
                                                                    </div>
                                                                </div>
                                        
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- =========== Opening Hours end =============  -->
                                    

                                    <!-- =========== Information start =========== -->
                                    <div class="card_cstm card-bordered custm_radius_spr p-3 mb-4 service__data" style="display: <?= $show_service__data__style ?>;">
                                        <div class="card_header mb-3">
                                            <h3 class="dasbord_titles">Information</h3>
                                        </div>
                                        <div class="card_inner_cstm">
                                            <div class="row gy-3">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form-label" for="facilities_icon">How to prepare</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Tell your customer how they should get ready for your service/product including clothing, accessory, expectations. If you are a product please enter the delivery time."></em>
                                                        </div>
                                                        <div class="form-control-wrap">
                                                            <textarea name="how_to_prepare" class="how_to_prepare form-control form-control-sm textarea_cstm" id="cf-default-textarea" placeholder="Include what to bring, what to wear, and anything else a customer should know. This information will be sent to customer who make a reservation." >{{$profile->how_to_prepare}}</textarea>
                                                            <div class="error-main-how_to_prepare main_err"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <div class="inform-tool">
                                                            <label class="form-label" for="facilities_icon">How to access my location</label>
                                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Tell your customer how they should get to you. If you are online, type ‘I will send you video call links’. If you are a product, ignore."></em>
                                                        </div>
                                                            
                                                        <div class="form-control-wrap">
                                                            <textarea name="how_to_get_there" class="how_to_get_there form-control form-control-sm textarea_cstm" id="cf-default-textarea" placeholder="Add any notes to help customer easily find your location. This information will be sent to customer who make a reservation.">{{$profile->how_to_get_there}}</textarea>
                                                            <div class="error-main-how_to_get_there main_err"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- =========== Information end =========== -->


                                    <!-- =========== Customer Terms of Use start =========== -->
                                    <div class="card_cstm card-bordered custm_radius_spr p-3 mb-4 both__data">
                                        <div class="card_header mb-3 edit-profile-tool">
                                            <h3 class="dasbord_titles">Customer Terms of Use</h3>
                                            <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add your T&C’s, if you do not have any Kandor T&C’s apply "></em>
                                        </div>
                                        <div class="card_inner_cstm">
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
                                                if(!empty($profile)){
                                                    $content_term = $profile->terms_title;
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
                                                            preg_match('/refund (\d+) days/', $text_cop, $matches);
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
                                                        $cp_1 = $xpath->query("//span[contains(@class, 'new_term_point') and contains(@class, 'cp1')]");
                                                        $cp_2 = $xpath->query("//span[contains(@class, 'new_term_point') and contains(@class, 'cp2')]");

                                                        if ($cp_1->length > 0) {
                                                            $cancel_1 = "cancel_1";
                                                            $text_cancel_1 = $cp_1->item(0)->textContent;
                                                            preg_match('/charge (\d+) hours/', $text_cancel_1, $matches);
                                                            if (isset($matches[1])) {
                                                                $hours_cancel_1 = $matches[1];
                                                                $hours_cancel_1 = $hours_cancel_1;
                                                            } else {
                                                                $hours_cancel_1 = '';
                                                            }
                                                        }

                                                        if ($cp_2->length > 0) {
                                                            $cancel_2 = "cancel_2";
                                                            $text_cancel_2 = $cp_2->item(0)->textContent;
                                                            preg_match('/within (\d+) hours/', $text_cancel_2, $matches);
                                                            if (isset($matches[1])) {
                                                                $hours_cancel_2 = $matches[1];
                                                                $hours_cancel_2 = $hours_cancel_2;
                                                            } else {
                                                                $hours_cancel_2 = '';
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
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <div class="custom__terms_con">
                                                                <div class="cop">
                                                                    <h6 class="mb-2">Cooling Off Period:</h6>
                                                                    <span class="my-2">Customers can cancel their order free of charge and receive a full refund 24 hours after purchase.
                                                                        <input type="hidden" name="cooling_off_period" value="Customers can cancel their order free of charge and receive a full refund 24 hours after purchase." id="cooling_off_period">
                                                                    </span>
                                                                </div>
                                                                <hr>

                                                                <?php
                                                                    if($main__type != 'product' || $main__type == 'both' ){
                                                                        $show__cp__style = "block";
                                                                    }else{
                                                                        $show__cp__style = "none";
                                                                    }

                                                                    if($main__type == 'product'  || $main__type == 'both' ){
                                                                        $show__ref__style = "block";
                                                                    }else{
                                                                        $show__ref__style = "none";
                                                                    }
                                                                ?>
                                                               
                                                                <div class="cp" style="display: <?= $show__cp__style ?>;">
                                                                    <h6 class="mb-2">Cancellation Policy:</h6>
                                                                    <span>Customers can cancel their order free of charge 
                                                                        <select class="cancellation_policy_1" name="cancellation_policy_1" id="cancellation_policy_1">
                                                                            <option value="">Select Hours</option>
                                                                            <?php
                                                                                for ($i = 1; $i <= 48; $i++) {
                                                                                    $selected_cancel_1 = ($i == $hours_cancel_1) ? 'selected' : '';
                                                                                    echo '<option value="Customers can cancel their order free of charge ' . $i . ' hours prior to the booking time." '.$selected_cancel_1.'>' . $i . '</option>';
                                                                                }
                                                                            ?>
                                                                        </select>        
                                                                        hours prior to the booking time.
                                                                    </span>
                                                                    <br><br>
                                                                    <span>
                                                                        Customers will be charged in full if they cancel their order within 
                                                                        <select class="cancellation_policy_2" name="cancellation_policy_2" id="cancellation_policy_2">
                                                                            <option value="">Select Hours</option>
                                                                            <?php
                                                                                for ($i = 1; $i <= 48; $i++) {
                                                                                    $selected_cancel_2 = ($i == $hours_cancel_2) ? 'selected' : '';
                                                                                    echo '<option value="Customers will be charged in full if they cancel their order within ' . $i . ' hours prior to the booking time." '.$selected_cancel_2.'>' . $i . '</option>';
                                                                                }
                                                                            ?>
                                                                        </select>
                                                                        hours prior to the booking time.
                                                                    </span>
                                                                </div>
                                                                <hr>
                                                              
                                                                <div class="ref" style="display: <?= $show__ref__style ?>;">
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

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- =========== Customer Terms of Use end =========== -->



                                    <div class="card_cstm mb-2">
                                        <div class="card_inner_cstm">
                                            <div class="row gy-3">
                                                <div class="col-md-12">
                                                    <div class="flex items-center justify-end mt-4">
                                                        <input type="hidden" name="user_id" />
                                                        <button type="button" class="ml-4 update_profile_cstm" id="update_profile_cstm">
                                                            {{ __('Update profile') }}
                                                        </button> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </form>
		
	                        </div> 
                        </div>
                    </div>
	            </div>
	        </div>
        </div>
    </div>
</x-app-layout>

<style>
    .sunday_div {
        display:none;
    }
</style>



<script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js" integrity="sha512-YJgZG+6o3xSc0k5wv774GS+W1gx0vuSI/kr0E0UylL/Qg/noNspPtYwHPN9q6n59CTR/uhgXfjDXLTRI+uIryg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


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
        

        var get__main__type = $('#get__main__type').val();
        var error_element_width = $('.container').width();
        $('.top_custom_error').css('max-width', error_element_width);

        // validation start on blur ===================
        function countWords(str) {
            return str.trim().split(/\s+/).length;
        }
        $('.main__description').on('blur', function() {
            const description = $(this).val();
            const minWords = 100;
            // if (description.trim() === '' || countWords(description) < minWords) {
            if (description.trim() === '' || description.trim().length < minWords) {
                $('.error-main-desc').text('Please write the description and description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.');
                $('.main__description').css('border', '1px solid red');
                is_valid = false;
                return false;
            } else {
                $('.error-main-desc').text('');
                $('.main__description').css('border', '1px solid transparent');
                is_valid = true;
            }
        });
        // validation ends on blur ===================

        // validation start ===================
        $('#update_profile_cstm').click(function(){


            $('.top_custom_error').css('display', 'none');
            $('.top_custom_error').text('');


            var is_valid = true;
            // main description validation =======
            if($('.main__description').val() == ''){
                $('.error-main-desc').text('Please write the description and description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.');
                $('.main__description').css('border', '1px solid red');


                $('.top_custom_error').css('display', 'block');
                $('.top_custom_error').text('Please write the description and description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.');


                is_valid = false;
                return false;
            }else{
                $('.error-main-desc').text('');
                $('.main__description').css('border', '1px solid transparent');


                $('.top_custom_error').css('display', 'none');
                $('.top_custom_error').text('');


                is_valid = true;
            }
        
            if($('.main__description').val() != ''){
                // if($('.main__description').val().split(' ').length < 50){
                if($('.main__description').val().length < 100){
                    $('.error-main-desc').text('Description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.');
                    $('.main__description').css('border', '1px solid red');


                    $('.top_custom_error').css('display', 'block');
                    $('.top_custom_error').text('Description must be a minimum of 100 characters. Please be as detailed as possible about your business. Bullet points are not sufficient.');


                    is_valid = false;
                    return false;
                }
            }else{
                $('.error-main-desc').text(''); 
                $('.main__description').css('border', '1px solid transparent');


                $('.top_custom_error').css('display', 'none');
                $('.top_custom_error').text('');


                is_valid = true;
            }



        
            if( $('#i_deliver_online_sessions').val() == 'false' && $('#i_travel_to_you').val() == 'false' && $('#you_travel_to_me').val() == 'false' && $('#i_send_products_to_you').val() == 'false' ){
                $('.error-business-describe').text('Please select one of the box that describes your business');
                $('.business_describe').css('color', 'red');


                $('.top_custom_error').css('display', 'block');
                $('.top_custom_error').text('Please select one of the box that describes your business');


                is_valid = false;
                return false;
            }else{
                $('.error-business-describe').text('');
                $('.business_describe').css('color', 'unset');


                $('.top_custom_error').css('display', 'none');
                $('.top_custom_error').text('');


                is_valid = true;
            } 
            // main description validation =======



            // describes your business validation =======
            if( $('#i_deliver_online_sessions').val() == 'false' && $('#i_travel_to_you').val() == 'false' && $('#you_travel_to_me').val() == 'false' && $('#i_send_products_to_you').val() == 'false' ){
                $('.error-business-describe').text('Please select one of the box that describes your business');
                $('.business_describe').css('color', 'red');


                $('.top_custom_error').css('display', 'block');
                $('.top_custom_error').text('Please select one of the box that describes your business');


                is_valid = false;
                return false;
            }else{
                $('.error-business-describe').text('');
                $('.business_describe').css('color', 'unset');



                $('.top_custom_error').css('display', 'none');
                $('.top_custom_error').text('');


                is_valid = true;
            }   
            // describes your business validation =======



            // services and product validation =======
            var this_name = false;
            var this_redeem_url = false;
            var this_type = false;
            var this_hours = false;
            var this_price = false;
            var this_service_desc = false;
            var this_business_company_category = false;

            var is_business_company_category_exist = <?php echo $is_business_company_category_exist ?>;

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
                $('.error-main-add').text('Please add '+main_ser_title);
                is_valid = false;
                return false;
            }else{
                is_valid = true;
                $('.error-main-add').text('');

                $(document).find('.ser_name').each(function(i) {
                    if ($(this).hasClass('first__time') && $(this).css('display') === 'none') {
                        return true;
                    }
                    
                    var ser_name_input = $(this).find('input[name="service_name['+i+'][name]"]');
                    var ser_name = ser_name_input.val();

                    if($('input[name="order_journey"]:checked').val() == 1){
                        var ser_redeem_url_input = $(this).find('input[name="service_name['+i+'][redeem_url]"]');
                        var ser_redeem_url = ser_redeem_url_input.val();
                    }        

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

                    
                    if(is_business_company_category_exist == 1){
                        var business_company_category_input = $(this).find('select[name="service_name['+i+'][business_company_category]"]'); 
                        var business_company_category = business_company_category_input.val(); 
                    }

                    var service__cat_input = $(this).find('select[name="service_name['+i+'][service__cat]"]'); 
                    var service__cat = service__cat_input.val(); 

                    var service__ser_input = $(this).find('select[name="service_name['+i+'][service__ser]"]'); 
                    var service__ser = service__ser_input.val(); 

                    var ser_hour_min = $(this).find('#ser_hour_min_'+i);
                    var service_hours_input = $(this).find('select[name="service_name['+i+'][hours]"]'); 
                    var service_hours = service_hours_input.val(); 

                    var service_minutes_input = $(this).find('select[name="service_name['+i+'][minutes]"]'); 
                    var service_minutes = service_minutes_input.val(); 

                    var product_image_input = $(this).find('input[name="service_name['+i+'][product_image]"]');
                    var product_image = product_image_input.length > 0 ? product_image_input[0].files[0] : null;

                    var current_image_input = $(this).find('input[name="service_name['+i+'][current_image]"]');
                    var current_image = current_image_input.val();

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
                        
                        $('.top_custom_error').css('display', 'block');
                        $('.top_custom_error').text('Please fill ' + main_ser_title + ' name');
                        return false;
                
                    } else {
                        $(this).find('.error-ser-name').text('');
                        ser_name_input.css('border', '1px solid #eee');
                        
                        $('.top_custom_error').css('display', 'none');
                        $('.top_custom_error').text('');
                        
                    }


                    if($('input[name="order_journey"]:checked').val() == 1) {
                        if ($(this).find('.error-ser-redeem_url').length === 0) {
                            ser_redeem_url_input.after('<div class="error-ser-redeem_url main_err"></div>');
                        }
                        if(ser_redeem_url === "" || ser_redeem_url === 0 ){
                            this_redeem_url = true;
                            $(this).find('.error-ser-redeem_url').text('Please fill ' + main_ser_title + ' redeem url');
                            ser_redeem_url_input.css('border', '1px solid red');
                            
                            $('.top_custom_error').css('display', 'block');
                            $('.top_custom_error').text('Please fill ' + main_ser_title + ' redeem url');
                            return false;
                        } else {
                            $(this).find('.error-ser-redeem_url').text('');
                            ser_redeem_url_input.css('border', '1px solid #eee');
                            
                            $('.top_custom_error').css('display', 'none');
                            $('.top_custom_error').text('');
                        }
                    }


                    // comment this start

                    // if ($(this).find('.error-ser-desc').length === 0) {
                    //     service_desc_input.after('<div class="error-ser-desc main_err"></div>');
                    // }
                    // if(service_desc == "" || service_desc.split(' ').length < 25){
                    //     this_service_desc = true;
                    //     $(this).find('.error-ser-desc').text('Description must be a minimum of 25 characters. Please be as detailed as possible about your '+main_ser_title+'. Bullet points are not sufficient.');
                    //     service_desc_input.css('border', '1px solid red');
                        
                    //     $('.top_custom_error').css('display', 'block');
                    //     $('.top_custom_error').text('Description must be a minimum of 25 characters. Please be as detailed as possible about your '+main_ser_title+'. Bullet points are not sufficient.');
                    //     return false;
                        
                    // } else {
                    //     $(this).find('.error-ser-desc').text('');
                    //     service_desc_input.css('border', '1px solid #eee');
                        
                    //     $('.top_custom_error').css('display', 'none');
                    //     $('.top_custom_error').text('');
                        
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
                            
                            $('.top_custom_error').css('display', 'block');
                            $('.top_custom_error').text('Please select '+main_ser_title+' business category');
                            return false;
                            
                        } else {
                            $(this).find('.error-ser-type').text('');
                            business_company_category_input.css('border', '1px solid #eee');
                            
                            $('.top_custom_error').css('display', 'none');
                            $('.top_custom_error').text('');
                            
                        }
                    }



                    if ($(this).find('.error-ser-type').length === 0) {
                        service_type_input.after('<div class="error-ser-type main_err"></div>');
                    }
                    if(service_type === ""){
                        this_type = true;
                        $(this).find('.error-ser-type').text('Please select '+main_ser_title+' type');
                        service_type_input.css('border', '1px solid red');
                        
                        $('.top_custom_error').css('display', 'block');
                        $('.top_custom_error').text('Please select '+main_ser_title+' type');
                        return false;
                        
                    } else {
                        $(this).find('.error-ser-type').text('');
                        service_type_input.css('border', '1px solid #eee');
                        
                        $('.top_custom_error').css('display', 'none');
                        $('.top_custom_error').text('');
                        
                    }



                    // if ($(this).find('.error-service-hours').length === 0) {
                    //     ser_hour_min.after('<div class="error-service-hours main_err"></div>');
                    // }
                    // if(service_hours === "" || service_hours === "00"){
                    //     if(service_minutes === "" || service_minutes === "00"){
                    //         this_hours = true;
                    //         $(this).find('.error-service-hours').text('Please fill '+main_ser_title+' duration');
                    //         service_hours_input.css('border', '1px solid red');
                    //         service_minutes_input.css('border', '1px solid red');
                            
                    //         $('.top_custom_error').css('display', 'block');
                    //         $('.top_custom_error').text('Please fill '+main_ser_title+' duration');
                    //         return false;
                            
                    //     } else {
                    //         $(this).find('.error-service-hours').text('');
                    //         service_hours_input.css('border', '1px solid #eee');
                    //         service_minutes_input.css('border', '1px solid #eee');
                            
                    //         $('.top_custom_error').css('display', 'none');
                    //         $('.top_custom_error').text('');
                    //     }
                    // }else{
                    //     $(this).find('.error-service-hours').text('');
                    //     service_hours_input.css('border', '1px solid #eee');
                    //     service_minutes_input.css('border', '1px solid #eee');
                        
                    //     $('.top_custom_error').css('display', 'none');
                    //     $('.top_custom_error').text('');
                        
                    // }


                    // comment this start

                    // if ($(this).find('.error-ser-price').length === 0) {
                    //     price_1_2.after('<div class="error-ser-price main_err"></div>');
                    //     ser_price_input.css('border', '1px solid red');
                    //     ser_price2_input.css('border', '1px solid red');
                    // }
                    // if(ser_price === "" || ser_price === null || ser_price === undefined || ser_price == 0){
                    //     this_price = true;
                    //     $(this).find('.error-ser-price').text('Please fill '+main_ser_title+' price');
                        
                    //     $('.top_custom_error').css('display', 'block');
                    //     $('.top_custom_error').text('Please fill '+main_ser_title+' price');
                    //     return false;
                        
                    // } else {
                    //     $(this).find('.error-ser-price').text('');
                    //     ser_price_input.css('border', '1px solid #eee');
                    //     ser_price2_input.css('border', '1px solid #eee');
                        
                    //     $('.top_custom_error').css('display', 'none');
                    //     $('.top_custom_error').text('');
                    // }

                    // comment this start


                })

                if($('input[name="order_journey"]:checked').val() == 1) {
                    if(this_name === true || this_redeem_url === true || this_price === true || this_type === true || this_business_company_category === true || this_service_desc === true){
                        is_valid = false;
                        return false;
                    }else{
                        is_valid = true;
                    }
                }else{
                    if(this_name === true || this_price === true || this_type === true || this_business_company_category === true || this_service_desc === true){
                        is_valid = false;
                        return false;
                    }else{
                        is_valid = true;
                    }
                }
                
            }
            // services and product validation =======



            // Features validation =======
            if(get__main__type == 'service' || get__main__type == 'both'){
                var count = $(".custom_checkboxs[type='checkbox']:checked").length;
                if(count > 0){
                    $('.main__features .error-main-facilities').text('');
                    $('.main__features .checkboxs_wpbc').css('border', '1px solid #5F8670');


                    $('.top_custom_error').css('display', 'none');
                    $('.top_custom_error').text('');


                    is_valid = true;
                }else{
                    $('.main__features .error-main-facilities').text('Please select atleast one option');
                    $('.main__features .checkboxs_wpbc').css('border', '1px solid red');


                    $('.top_custom_error').css('display', 'block');
                    $('.top_custom_error').text('Please select atleast one Feature option');


                    is_valid = false;
                    return false;
                }
            }
            // Features validation =======



            // Opening Hours validation =======

            // Opening Hours validation =======
            


            // How to prepare and how to get there validation =======
            if(get__main__type == 'service' || get__main__type == 'both'){
                var how_to_prepare = $(".how_to_prepare").val();
                var how_to_get_there = $(".how_to_get_there").val();

                if(how_to_prepare == '' || how_to_prepare.split(' ').length < 15){
                    $(".error-main-how_to_prepare").text('Description must be a minimum of 15 characters. Please be as detailed as possible. Bullet points are not sufficient.')
                    $(".how_to_prepare").css('border', '1px solid red');


                    $('.top_custom_error').css('display', 'block');
                    $('.top_custom_error').text('Description must be a minimum of 15 characters. Please be as detailed as possible. Bullet points are not sufficient.');


                    is_valid = false;
                    return false;
                }else{
                    $(".error-main-how_to_prepare").text('')
                    $(".how_to_prepare").css('border', '1px solid #eee');


                    $('.top_custom_error').css('display', 'none');
                    $('.top_custom_error').text('');


                    is_valid = true;
                }




                if(how_to_get_there == '' || how_to_get_there.split(' ').length < 15){
                    $(".error-main-how_to_get_there").text('Description must be a minimum of 15 characters. Please be as detailed as possible. Bullet points are not sufficient.')
                    $(".how_to_get_there").css('border', '1px solid red');


                    $('.top_custom_error').css('display', 'block');
                    $('.top_custom_error').text('Description must be a minimum of 15 characters. Please be as detailed as possible. Bullet points are not sufficient.');


                    is_valid = false;
                    return false;
                }else{
                    $(".error-main-how_to_get_there").text('')
                    $(".how_to_get_there").css('border', '1px solid #eee');


                    $('.top_custom_error').css('display', 'none');
                    $('.top_custom_error').text('');


                    is_valid = true;
                }
            }
            // How to prepare and how to get there validation =======
            
            

            if(is_valid == false){
                Swal.fire('Cancelled','Please fill the required fields','error')
                return false;
            }else{
                $('#wizard-01').submit();
            }
        })

        // validation end =====================

        var fac_maxField = 10; //Input fields increment limitation
        var fac_addButton = $('.add_button_fac'); //Add button selector
        var fac_wrapper = $('.field_wrapper_falit'); //Input field wrapper
        
        var x = 1; //Initial field counter is 1
        
        //Once add button is clicked
        $(fac_addButton).click(function(){
            //Check maximum number of input fields
            if(x < fac_maxField){ 
            var fac_fieldHTML = '<div class="row gy-3"><div class="col-md-6"><div class="form-group"><label class="form-label" for="facilities_icon">Icon</label><div class="form-control-wrap"><input type="file" data-msg="Required" class="form-control form_file_cstm required" id="facilities_icon" name="facilities['+x+']" required="" /></div></div></div><div class="col-md-6"><div class="form-group"><label class="form-label" for="facilities_name">Name</label><div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control form_control_cstm required" id="facilities_name" name="facilities['+x+'][name]" required="" /></div></div></div><div class="col-lg-12"><div class="remove_cstm mb-2"><a href="javascript:void(0);" class="remove_button_fac">Remove <em class="icon ni ni-trash"></em></a></div></div></div>'; //New input field html 
                x++; //Increment field counter
                $(fac_wrapper).append(fac_fieldHTML); //Add field html
            }
        });
        
        //Once remove button is clicked
        $(fac_wrapper).on('click', '.remove_button_fac', function(e){
            e.preventDefault();
            $(this).parent('div').remove(); //Remove field html
            x--; //Decrement field counter
        });
        

        var cat_maxField = 100;
        var cat_addButton = $('.add_button_cat');
        var cat_wrapper = $('.field_wrapper_falit_cat');
        var count_service = $('.count_service').length;
        var z = count_service;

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


        function add_box(cat_maxField, cat_addButton, cat_wrapper, count_service, box_type = null){

            var show_service_duration = '';
            var show_product_form = '';
            var title__text = '';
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

            var is_business_company_category_exist = <?php echo $is_business_company_category_exist ?>;

            var get_parent_class_count = $(".count_service").length;
            var z = get_parent_class_count; 

            if(z < cat_maxField){

            var loophtml = '<div class="ser_hour_min" id="ser_hour_min_'+z+'"><div class="services_label"><label class="form-label" for="service_hours_'+z+'">Hours</label><select name="service_name['+z+'][hours]" onchange="funhours(this)" id="hours_'+z+'" title="'+z+'">'; 
                for ( var str = 0, l = 12; str <= l; str++ ) {
                        str = str.toString();
                        var val = str.length < 2 ? "0"+str : str;
                    loophtml += '<option value="'+val+'">'+val+'</option>';
                }	
                loophtml += '</select></div> <div class="services_label"><label class="form-label" for="service_min_'+z+'">Minutes</label> <select name="service_name['+z+'][minutes]" onchange="funminutes(this)" id="minutes_'+z+'" title="'+z+'">';

                for ( var str2 = 0, l2 = 59; str2 <= l2; str2++ ) {
                        str2 = str2.toString();
                        var val2 = str2.length < 2 ? "0"+str2 : str2;
                    loophtml += '<option value="'+val2+'">'+val2+'</option>';
                }	
                loophtml += '</select></div></div>';

                var cat_fieldHTML = '<div class="row gy-3 count_service ser_name main__box__'+show_option_type+' relative mt-2"><div class="col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">' +title__text+'</span> Name</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What '+title__text+' are you offering?"></em></div><div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control required form_control_cstm edit-cstm" id="service_name" name="service_name['+z+'][name]" required=""></div></div></div>';


                var show_order_journey = '';
                if ($('input[name="order_journey"]:checked').val() == 1) {
                    show_order_journey = 'style="display: block;"';
                } else {
                    show_order_journey = 'style="display: none;"';
                }
                cat_fieldHTML += '<div class="col-md-12 redeem_url_val_dv" ' + show_order_journey + ' ><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">' +title__text+'</span> Code Redeem URL</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Redeem URL for this '+title__text+'"></em></div><div class="form-control-wrap"><input type="url" data-msg="Required" class="form-control required form_control_cstm edit-cstm redeem_url_val" name="service_name['+z+'][redeem_url]" required=""></div></div></div>';


                cat_fieldHTML += '<div class="col-lg-6 col-md-12 product_form_sec" '+show_product_form+'><div class="form-group"><div class="inform-tool"><label class="form-label" for="product__form">Select <span class="main___title">' +title__text+'</span> Form</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the form of ' +title__text+'"></em></div><div class="form-control-wrap"><div class="w-100" id="prod_product_form_'+z+'"><div class="services_label"><select class="w-100 form-control cstm_input_form product_form_select" name="service_name['+z+'][product_form]" id="prod_product_'+z+'" title="'+z+'"><option value="physical">Physical Product</option><option value="non_physical">Non-physical Product</option></select></div></div></div></div></div>';

                
                cat_fieldHTML += '<div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="payment__type">Select <span class="main___title">'+title__text+'</span> Paymant Type</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the paymant Type of '+title__text+'"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form payment__type" id="payment__type" ><option value="one_time_payment">One Time Payment</option><option value="subscription_payment">Subscription/Recurring Payment</option></select></div></div></div>       <div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="gender_type">Select <span class="main___title">' +title__text+'</span> for Gender (if any)</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the ' +title__text+' for specific gender"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form gender_type" id="gender_type" name="service_name['+z+'][gender_type]"><option value="">--</option><option value="male">Male</option><option value="female">Female</option><option value="no-preference">No Preference</option></select></div></div></div>        <div class="col-lg-6 col-md-6 service__subscription" style="display: none;"><div class="form-group"><div class="inform-tool"><label class="form-label"><span class="main___title">' +title__text+'</span> Subscription Period</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What subscription period is applied for ' +title__text+'"></em></div><div class="form-control-wrap"><div class="ser_subscription w-100" id="ser_subscription_'+z+'"><div class="services_label"><select class="w-100" name="service_name['+z+'][service_subscription]" id="subscription_'+z+'" title="'+z+'"><option value="0">Select</option><option value="days_7">Every 7 Days</option><option value="days_14">Every 14 Days</option><option value="days_28">Every 28 Days</option><option value="monthly">Every Month</option></select></div></div></div></div></div>';  

                if(is_business_company_category_exist == 1){
                    cat_fieldHTML += '<div class="col-lg-6 col-md-6"><div class="form-group"><div class="inform-tool"><label class="form-label"><span class="main___title">'+title__text+'</span> Business Category</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What is the Business Category for this '+title__text+'"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form business_company_category text-capitalize" id="business_company_category" name="service_name['+z+'][business_company_category]"><option value="">Select</option>@foreach($business_company_category as $busi_category)<?php $get_b_name = ''; $get_b_name_data = App\Models\Main_categories::where('id', $busi_category)->first();if($get_b_name_data){ $get_b_name = $get_b_name_data->name;} ?><option  value="{{$busi_category}}">{{$get_b_name}}</option>@endforeach</select></div></div></div>'; 
                }
                
                cat_fieldHTML += '<div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service__cat">Category</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the category that the '+title__text+' fits into (e.g. Fitness for Personal Training)"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form  subscription__category cstm_multiselects_form" id="service__cat" name="service_name['+z+'][service__cat][]" multiple>@foreach($get_user_cat as $category)<option data-subscription-category="{{$category->subscription_category}}" value="{{$category->category_id}}">{{$category->category_name}}</option>@endforeach</select></div></div></div>';  

                cat_fieldHTML += '<div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service__ser">Service</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the service"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form cstm_multiselects_form" id="service__ser" name="service_name['+z+'][service__ser][]" multiple>@foreach($get_service_as_per_user_cat_arr as $ser)<option value="{{$ser["service_id"]}}">{{$ser["service_name"]}}</option>@endforeach</select></div></div></div>'; 
                
                
                cat_fieldHTML += '<div class="col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">' +title__text+'</span> Description</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Give detail of the '+title__text+' eg. '+title__text+' length, goal, who’s it aimed at, what the user receives etc. Use key words that assist in AI searches."></em></div><div class="form-control-wrap"><textarea class="form-control cstm_input_form edit-cstm" id="service_name" name="service_name['+z+'][service_desc]"></textarea>    <input type="hidden" name="service_name['+z+'][search_description]">    </div></div></div>   <div class="col-lg-4 col-md-12 service__type_width"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">' +title__text+'</span> Type</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select how you deliver this '+title__text+' (e.g You come to me for a Gym Membership)"></em></div><div class="form-control-wrap">';     
                
                if(show_option_type == 'service'){
                    cat_fieldHTML += '<select class="form-control cstm_input_form service__type" id="service_name" name="service_name['+z+'][service_type]"><option value="">Select</option>';
                    if ($('#i_deliver_online_sessions').val() == 'true') {
                        cat_fieldHTML += '<option style="display: block" class="i_deliver_online_sessions__class" value="option1">I deliver online services</option><option style="display: none" class="i_travel_to_you__class" value="option2">I travel to the customer for mobile services</option><option style="display: none" class="you_travel_to_me__class" value="option3">The customer travels to me at my location</option>';
                    }
                    if ($('#i_travel_to_you').val() == 'true') {
                        cat_fieldHTML += '<option style="display: none" class="i_deliver_online_sessions__class" value="option1">I deliver online services</option><option style="display: block" class="i_travel_to_you__class" value="option2">I travel to the customer for mobile services</option><option style="display: none" class="you_travel_to_me__class" value="option3">The customer travels to me at my location</option>';
                    }
                    if ($('#you_travel_to_me').val() == 'true') {
                        cat_fieldHTML += '<option style="display: none" class="i_deliver_online_sessions__class" value="option1">I deliver online services</option><option style="display: none" class="i_travel_to_you__class" value="option2">I travel to the customer for mobile services</option><option style="display: block" class="you_travel_to_me__class" value="option3">The customer travels to me at my location</option>';
                    }
                    cat_fieldHTML += '</select>';
                }

                if(show_option_type == 'product'){
                    cat_fieldHTML += '<select class="form-control cstm_input_form service__type" id="service_name" name="service_name['+z+'][service_type]"><option value="">Select</option>';
                    if ($('#i_send_products_to_you').val() == 'true') {
                        cat_fieldHTML += '<option class="i_send_products_to_you__class" value="option4">I send products to the customer</option>';
                    }
                    cat_fieldHTML += '</select>';
                }
                    
                cat_fieldHTML += '</div></div></div>       <div class="col-lg-4 col-md-6 service__dur" '+show_service_duration+'><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_length_'+z+'"><span class="main___title">' +title__text+'</span> Duration</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the '+title__text+'?"></em></div><div class="form-control-wrap"><input type="hidden" class="form-control form_control_cstm" id="service_length_'+z+'" name="service_name['+z+'][length]" value="1">'+loophtml+'</div></div></div>';         
                

                cat_fieldHTML += '<?php if($show_multilocation_data != 1): ?><div class="col-lg-4 col-md-6"><div class="form-group"><input type="hidden" class="form-control cstm_input_form" id="service_cost_val_'+z+'" name="service_name['+z+'][cost]" value="0"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_cost"><span class="main___title">' +title__text+'</span> Cost (£)</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How much is the '+title__text+'? £ in the left box and pennies in the right box)"></em></div><div class="form-control-wrap">    <div class="price_1_2" id="price_1_2_'+z+'"><input type="number" class="required form-control" id="service_cost1_'+z+'" name="service_name1['+z+'][cost]" onblur="sercost('+z+')"/> <b>.</b> <input type="number" class="form-control" id="service_cost2_'+z+'" name="service_name['+z+'][cost2]" onblur="sercost2('+z+')" /></div></div></div></div></div><?php endif; ?>';              
                    

                cat_fieldHTML += '<br> <?php if($show_multilocation_data == 1): ?><?php if(count($multi_location)>0) : ?> <h6 class="mt-4 mb-4 multi-loc">Multi-location Prices:</h6> <hr><?php endif; ?><input type="hidden" name="service_name['+z+'][is_multi_location_enabled]" value="1" /><?php foreach($multi_location as $loc_key => $location): ?><div class="col-lg-9 m-0"><p class="m-0"><b>Set Price for location:</b></p><p class="m-0"><small><?php echo $location['postcode'] ?> <br> <?php echo $location['business_address'] ?>, <?php echo $location['city'] ?><br><?php echo $location['country'] ?></small></p></div><div class="col-md-3 m-0"><div class="form-group"><label class="form-label"><span class="main___title">' +title__text+'</span> Cost (£)</label><div class="form-control-wrap with_cross"><input type="text" class="form-control w-75" min="0" name="service_name['+z+'][multi_location][cost][<?php echo $loc_key ?>]" /><div class="remove_location"><a href="javascript:void(0);" class="remove_location_cross"><em class="icon ni ni-cross"></em></a></div></div></div></div><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][full_address]" value="<?php echo isset($location['business_address']) && $location['business_address'] != '' ? $location['business_address'] .', '. $location['city'] .', '. $location['country'] .', '. $location['postcode'] : '' ?>" /><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][business_address]" value="<?php echo isset($location['business_address']) && $location['business_address'] !='' ? $location['business_address'] : '' ?>" /><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][city]" value="<?php echo isset($location['city']) && $location['city'] != '' ? $location['city'] : '' ?>" /><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][country]" value="<?php echo isset($location['country']) && $location['country'] != '' ? $location['country'] : '' ?>" /><input type="hidden" name="service_name['+z+'][multi_location][address][<?php echo $loc_key ?>][postcode]" value="<?php echo isset($location['postcode']) && $location['postcode'] != '' ? $location['postcode'] : ''; ?>" /><hr><?php endforeach; ?><?php else: ?><input type="hidden" name="service_name['+z+'][is_multi_location_enabled]" value="0"> <?php endif; ?>';
                    
                    

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 1</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image]" /></div></div></div>';   

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 2</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image_1]" /></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 3</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image_2]" /></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 4</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image_3]" /></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-4 col-md-6 product__image"><div class="form-group prod__ima prod__image"><div class="inform-tool"><label class="form-label" ><span class="main___title">'+title__text+'</span> Image 5</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add '+title__text+' Image"></em></div><div class="form-control-wrap"><input type="file" class="form-control cstm_input_form "  name="service_name['+z+'][product_image_4]" /></div></div></div>'; 




                cat_fieldHTML += '<div class="col-lg-12 detail_feature"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Details & Features</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Details & Features"></em></div><div class="form-control-wrap"><textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name['+z+'][detail_feature]" required></textarea></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-12 purchase_info"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Purchase Information</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Purchase Information"></em></div><div class="form-control-wrap"><textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name['+z+'][purchase_info]" required></textarea></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-12 refund" '+refund_field_visible+'><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Refunds</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add refund details"></em></div><div class="form-control-wrap"><textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name['+z+'][refund]"></textarea></div></div></div>'; 

                cat_fieldHTML += '<div class="col-lg-12 shipping_return" '+shipping_return_visible+'><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name"><span class="main___title">'+title__text+'</span> Shipping & Returns Details</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add Shipping & Returns Details"></em></div><div class="form-control-wrap"><textarea class="form-control form_control_cstm edit-cstm main_html_editor" name="service_name['+z+'][shipping_return]"></textarea></div></div></div>'; 


                if(show_option_type == 'product'){
                    
                    cat_fieldHTML += '<div class="row col-lg-12 shipping_fields">';

                    cat_fieldHTML += '<h6 class="mt-4 mb-4 multi-loc">Shipping:</h6>';

                    cat_fieldHTML += '<div class="col-md-2 col-sm-6 mt-0 mb-4"><div class="form-group"><div class="inform-tool"><label class="form-label" for="shipping_minimum_days">Min Days</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Write minimum number of days that the '+title__text+' will be shipped?"></em></div><div class="form-control-wrap"><input type="number" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" name="service_name['+z+'][shipping_minimum_days]" required /></div></div></div>';

                    cat_fieldHTML += '<div class="col-md-2 col-sm-6 mt-0 mb-4"><div class="form-group"><div class="inform-tool"><label class="form-label" for="shipping_maximum_days">Max Days</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Write maximum number of days that the '+title__text+' will be shipped?"></em></div><div class="form-control-wrap"><input type="number" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" name="service_name['+z+'][shipping_maximum_days]" required /></div></div></div>';

                    cat_fieldHTML += '<div class="col-md-4 col-sm-12 mt-0 mb-4"><div class="form-group"><div class="inform-tool"><label class="form-label" for="shipping_chargeable">Is Shipping Chargeable?</label></div><div class="form-control-wrap"><select class="required form-control cstm_input_form shipping_chargeable" id="shipping_chargeable" name="service_name['+z+'][shipping_chargeable]"><option value="0">No</option><option value="1">Yes</option></select></div></div></div>';

                    cat_fieldHTML += '<div class="col-md-4 col-sm-6 mt-0 mb-4 shipping_cost" style="display: none;"><div class="form-group"><div class="inform-tool"><label class="form-label" for="shipping_cost">Shipping Cost (£)</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What will be the cost of shipping for this '+title__text+'?"></em></div><div class="form-control-wrap"><input type="text" min="1" data-msg="Required" class="form-control required form_control_cstm edit-cstm" id="shipping_cost" name="service_name['+z+'][shipping_cost]" required /></div></div></div>';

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


        $(cat_addButton).click(function(){

            if ($(this).hasClass('product_only')) {
                var numberOfFlexElements = $('.ser_name').filter(function() {
                    return $(this).css('display') === 'flex';
                }).length;
                if(numberOfFlexElements == 0){ // box not exist so display box with style
                    $('.first__time').css('display', 'flex');
                    $('.first__time .product__image').css('display', 'block');
                    $('.first__time .service__dur').css('display', 'none');
                    $('.first__time .main___title').html('Product');

                    // $('.first__time .service__type option').css('display', 'block');
                    // $('.first__time .service__type option:nth-child(2)').css('display', 'none');
                    // $('.first__time .service__type option:nth-child(3)').css('display', 'none');
                    // $('.first__time .service__type option:nth-child(4)').css('display', 'none');

                }else{ // box exist so add new box
                    add_box(cat_maxField, cat_addButton, cat_wrapper, count_service, 'product');
                }
            } else if ($(this).hasClass('service_only')) {
                var numberOfFlexElements = $('.ser_name').filter(function() {
                    return $(this).css('display') === 'flex';
                }).length;
                if(numberOfFlexElements == 0){ // box not exist so display box with style
                    $('.first__time').css('display', 'flex');   
                    $('.first__time .product__image').css('display', 'block');
                    $('.first__time .service__dur').css('display', 'block');
                    $('.first__time .main___title').html('Service');

                    // $('.first__time .service__type option').css('display', 'block');
                    // $('.first__time .service__type option:nth-child(5)').css('display', 'none');

                }else{ // box exist so add new box
                    add_box(cat_maxField, cat_addButton, cat_wrapper, count_service, 'service');
                }
            } else {
                add_box(cat_maxField, cat_addButton, cat_wrapper, count_service);
            } 

        });
        

        $(cat_wrapper).on('click', '.remove_button_cat', function(e){
            e.preventDefault();
            $(this).closest('.count_service').remove(); 
            z--; 
            if( z < 100 ){
                $(cat_addButton).show();
            }

            get_all_type_and_update_checkbox();
        });

    });


    function seron(key,val){
        if(key.checked) {
            $('#service_online_'+val).val('true');
        }else{
            $('#service_online_'+val).val('false');
        }
    }

    function sercost(key){
        var cost1 = $("#service_cost1_"+key).val();

        var cost2 = $("#service_cost2_"+key).val();
        var val2 = 0;

        if(cost1 > 0){
            cost1 = cost1;
        }else{
            cost1 = 0;
        }

        if(cost2 > 0){
            val2 = cost1+'.'+cost2;
        }else{
            val2 = cost1;
        }
        $("#service_cost_val_"+key).val(val2)
    }

    function sercost2(key){
        var cost1 = $("#service_cost1_"+key).val();
        var cost2 = $("#service_cost2_"+key).val();
        var val2 = 0;

        if(cost1 > 0){
            cost1 = cost1;
        }else{
            cost1 = 0;
        }

        if(cost2 > 0){
            val2 = cost1+'.'+cost2;
        }else {
            val2 = cost1;
        }
        $("#service_cost_val_"+key).val(val2)
    }

    function funhours(key){
        var hours = key.value;
        var id= key.title
        var min = $("#minutes_"+id).val();
        var total  = hours * 60;
        var total_min = parseInt(total) + parseInt(min);
        $('#service_length_'+id).val(total_min)
    }

	function funminutes(key){
		var id= key.title
		var hours = $("#hours_"+id).val();
		var min = key.value;
		var total = hours * 60;
		var total_min = parseInt(total) + parseInt(min);
		$('#service_length_'+id).val(total_min)
	}


	var $=jQuery;
	jQuery(document).ready(function() {
		(function() {
            jQuery('input[class="custom_checkbox"]:checked').each(function() {
                var inputValue = jQuery(this).attr("data-slectedday");
                jQuery("#days_div"+inputValue).show();
            });
        })();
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
        var wrapper_sun   		= jQuery(".input_custom_field"); //Fields wrapper
        var wrapper_mon   		= jQuery(".input_custom_field_mon"); //Fields wrapper
        var wrapper_tue   		= jQuery(".input_custom_field_tue"); //Fields wrapper
        var wrapper_wed   		= jQuery(".input_custom_field_wed"); //Fields wrapper
        var wrapper_thurs   	= jQuery(".input_custom_field_thurs"); //Fields wrapper
        var wrapper_fri   		= jQuery(".input_custom_field_fri"); //Fields wrapper
        var wrapper_sat   		= jQuery(".input_custom_field_sat"); //Fields wrapper
        var add_button          = jQuery(".add_field_button"); //Add button ID
        var add_button_mon      = jQuery(".add_field_button_mon"); //Add button ID
        var add_button_tue      = jQuery(".add_field_button_tue"); //Add button ID
        var add_button_wed      = jQuery(".add_field_button_wed"); //Add button ID
        var add_button_thurs    = jQuery(".add_field_button_thurs"); //Add button ID
        var add_button_fri      = jQuery(".add_field_button_fri"); //Add button ID
        var add_button_sat      = jQuery(".add_field_button_sat"); //Add button ID
        
        var count_sun = $('.count_sun').length;
        var x =1;

        //var x = 1; //initlal text box count
        jQuery(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
                x++; //text box increment
                jQuery(wrapper_sun).append('<div class="input_custom_field"><div class="input_custom_field_inr inr_all count_sun"><input type="time" id="appt_timesloat_start" name="start_srv_timesloat[Sunday][]" required=""> - <input type="time" id="appt_timesloat_end" name="end_srv_timesloat[Sunday][]" required=""><a href="#" class="remove_field_sun"><em class="icon ni ni-trash" alt="Remove"></em></a></div></div>'); //add input box
        
            }
        });

        var count_mon = $('.count_mon').length;

        var y = 1; //initlal text box count
        jQuery(add_button_mon).click(function(e){ //on add input button click
            e.preventDefault();
            if(y < max_fields){ //max input box allowed
                y++; //text box increment
                jQuery(wrapper_mon).append('<div class="input_custom_field_mon_inr inr_all count_mon"><input type="time" id="appt_timesloat_start" name="start_srv_timesloat[Monday][]" required=""> - <input type="time" id="appt_timesloat_end" name="end_srv_timesloat[Monday][]" required=""><a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a></div>'); //add input box
        
            }
        });

        var count_tue = $('.count_tue').length;
        var z = 1; //initlal text box count
        jQuery(add_button_tue).click(function(e){ //on add input button click
            e.preventDefault();
            if(z < max_fields){ //max input box allowed
                z++; //text box increment
                jQuery(wrapper_tue).append('<div class="input_custom_field_tue_inr inr_all count_tue"><input type="time" id="appt_timesloat_start" name="start_srv_timesloat[Tuesday][]" required=""> - <input type="time" id="appt_timesloat_end" name="end_srv_timesloat[Tuesday][]" required=""><a href="#" class="remove_field_tue"><em class="icon ni ni-trash"></em></a></div>'); //add input box
        
            }
        });

        var count_wed = $('.count_wed').length;
        var t = 1; //initlal text box count
        jQuery(add_button_wed).click(function(e){ //on add input button click
            e.preventDefault();
            if(t < max_fields){ //max input box allowed
                t++; //text box increment
                jQuery(wrapper_wed).append('<div class="input_custom_field_wed_inr inr_all count_wed"><input type="time" id="appt_timesloat_start" name="start_srv_timesloat[Wednesday][]" required=""> - <input type="time" id="appt_timesloat_end" name="end_srv_timesloat[Wednesday][]" required=""><a href="#" class="remove_field_wed"><em class="icon ni ni-trash"></em></a></div>'); //add input box
        
            }
        });

        var count_thurs = $('.count_thurs').length;
        var k = 1; //initlal text box count
        jQuery(add_button_thurs).click(function(e){ //on add input button click
            e.preventDefault();
            if(k < max_fields){ //max input box allowed
                k++; //text box increment
                jQuery(wrapper_thurs).append('<div class="input_custom_field_thurs"><div class="input_custom_field_thurs_inr inr_all count_thurs"><input type="time" id="appt_timesloat_start" name="start_srv_timesloat[Thursday][]" required=""> - <input type="time" id="appt_timesloat_end" name="end_srv_timesloat[Thursday][]" required=""><a href="#" class="remove_field_thurs"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
        
            }
        });

        var count_fri = $('.count_fri').length;
        var m = 1; //initlal text box count
        jQuery(add_button_fri).click(function(e){ //on add input button click
            e.preventDefault();
            if(m < max_fields){ //max input box allowed
                m++; //text box increment
                jQuery(wrapper_fri).append('<div class="input_custom_field_fri_inr inr_all count_fri"><input type="time" id="appt_timesloat_start" name="start_srv_timesloat[Friday][]" required=""> - <input type="time" id="appt_timesloat_end" name="end_srv_timesloat[Friday][]" required=""><a href="#" class="remove_field_fri"><em class="icon ni ni-trash"></em></a></div>'); //add input box
        
            }
        });

        var count_sat = $('.count_sat').length;
        var n = 1; //initlal text box count
        jQuery(add_button_sat).click(function(e){ //on add input button click
            e.preventDefault();
            if(n < max_fields){ //max input box allowed
                n++; //text box increment
                jQuery(wrapper_sat).append('<div class="input_custom_field_sat_inr inr_all count_sat"><input type="time" id="appt_timesloat_start" name="start_srv_timesloat[Saturday][]" required=""> - <input type="time" id="appt_timesloat_end" name="end_srv_timesloat[Saturday][]" required=""><a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a></div>'); //add input box
        
            }
        });
	
        jQuery(wrapper_sun).on("click",".remove_field_sun", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); x--;
        });
        jQuery(wrapper_mon).on("click",".remove_field_mon", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); y--;
        });
        jQuery(wrapper_tue).on("click",".remove_field_tue", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); z--;
        });
        jQuery(wrapper_wed).on("click",".remove_field_wed", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); t--;
        });
        jQuery(wrapper_thurs).on("click",".remove_field_thurs", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); k--;
        });
        jQuery(wrapper_fri).on("click",".remove_field_fri", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); m--;
        });
        jQuery(wrapper_sat).on("click",".remove_field_sat", function(e){ //user click on remove text
            e.preventDefault(); jQuery(this).parent('div').remove(); n--;
        });
    });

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
    function change_partner_order_journey(type){
        if(type == 0){
            $('.redeem_url_val_dv .redeem_url_val').val('');
            $('.redeem_url_val_dv').hide();
        }else{
            $('.redeem_url_val_dv .redeem_url_val').val('');
            $('.redeem_url_val_dv').show();
        }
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
            if (checkbox.checked) {
                $('#add_service_id').show();
                $('.main__box__service .i_deliver_online_sessions__class').show();
            } else {
                $('.main__box__service  .i_deliver_online_sessions__class').hide();

                // remove or hide i_deliver_online_sessions box
                $('.service__type').each(function() {
                    var selectedValue = $(this).val();
                    if (selectedValue === 'option1') {
                        if ($(this).closest('.main__box__service').hasClass('first__time')) {

                            $mainBoxService = $(this).closest('.main__box__service');
                            $mainBoxService.css('display', 'none');
                            $mainBoxService.find('input[type="text"], input[type="number"], input[type="file"], textarea').val('');
                            $mainBoxService.find('select').val('');
                            $mainBoxService.find('.image__view').hide();

                        } else {
                            $(this).closest('.main__box__service').remove();
                        }
                    }
                });

            }
        }

        if (checkbox.id == 'i_travel_to_you') {
            $('#i_travel_to_you').val(checkbox.checked ? "true" : "false");
            if (checkbox.checked) {
                $('#add_service_id').show();
                $('.main__box__service .i_travel_to_you__class').show();
            } else {
                $('.main__box__service .i_travel_to_you__class').hide();

                // remove or hide i_travel_to_you box
                $('.service__type').each(function() {
                    var selectedValue = $(this).val();
                    if (selectedValue === 'option2') {
                        if ($(this).closest('.main__box__service').hasClass('first__time')) {
                            $(this).closest('.main__box__service').css('display', 'none');
                        } else {
                            $(this).closest('.main__box__service').remove();
                        }
                    }
                });

            }
        }

        if (checkbox.id == 'you_travel_to_me') {
            $('#you_travel_to_me').val(checkbox.checked ? "true" : "false");
            if (checkbox.checked) {
                $('#add_service_id').show();
                $('.main__box__service .you_travel_to_me__class').show();
            } else {
                $('.main__box__service .you_travel_to_me__class').hide();

                // remove or hide you_travel_to_me box
                $('.service__type').each(function() {
                    var selectedValue = $(this).val();
                    if (selectedValue === 'option3') {
                        if ($(this).closest('.main__box__service').hasClass('first__time')) {
                            $(this).closest('.main__box__service').css('display', 'none');
                        } else {
                            $(this).closest('.main__box__service').remove();
                        }
                    }
                });
                
            }
        }

        if (checkbox.id == 'i_send_products_to_you') {
            $('#i_send_products_to_you').val(checkbox.checked ? "true" : "false");
            if (checkbox.checked) {
                $('#add_product_id').show();
                $('.main__box__product .i_send_products_to_you__class').show();
                $('.ref').show();
            } else {
                $('#add_product_id').hide();
                $('.main__box__product .i_send_products_to_you__class').hide();
                $('.ref').hide();
                $('.main__box__product').each(function() {
                    if ($(this).hasClass('first__time')) {
                        $(this).css('display', 'none');

                        $(this).find('input[type="text"], input[type="number"], input[type="file"], textarea').val('');
                        $(this).find('select').val('');
                        $(this).find('.image__view').hide();

                    } else {
                        $(this).remove();
                    }
                });
            }
        }

        var show_other_field = 1;
        if($("#i_deliver_online_sessions").val() == 'true' || $("#i_travel_to_you").val() == 'true' || $("#you_travel_to_me").val() == 'true'){
            show_other_field = 1;
            $('.cp').show();
        }else{
            show_other_field = 0;
            $('.cp').hide();
        }

        if(show_other_field == 0){
            $('.service__data').hide();
        }else{
            $('.service__data').show();
        }

	}
</script>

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


<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip();
   })
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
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


<style type="text/css">
    .prod__image {
    background: #fff;
    padding: 7px; 
}
    .sunday_div {
        margin: 10px auto;
        background: #f2f2f2;
        padding: 10px 10px;
        border-radius: 20px;
    }
	.AClass{
        /* right:50%;
        position: absolute;*/
    }
    span#appt_timesloat_start-error {
        color: red;
        font-size: 12px;
        left: 9px;
        top: 50px;
        position: absolute;
    }
    span#appt_timesloat_end-error {
        color: red;
        font-size: 12px;
        left: 160px;
        top: 50px;
        position: absolute;
    }
    .inr_all {
        margin-top: 20px;
    }
    button#add-tag-btn {
        background-color: #FF284B;
        border-color: #FF284B;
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
    @media only screen and (max-width: 600px) {
        .cstm-in {
            width: 100% ;
        }
        .cstm-input-div{
            justify-content: center;
        }
    }
</style>