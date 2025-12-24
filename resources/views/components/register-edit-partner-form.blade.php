<style>
    .partner-registeration .errspan {
        float: right;
        margin-right: 15px;
        margin-top: -30px;
        position: relative;
        z-index: 2;
        cursor: pointer;
        color: #5f8670;
    }

    .partner-registeration .ms-choice {
        max-width: 100% !important;
        width: 100% !important;
    }

    .partner-registeration .ms-parent.block.mt-1.forms_control {
        width: 100% !important;
    }

    .partner-registeration input.is-invalid {
        border-color: #dc3545;
    }

    .partner-registeration select.is-invalid {
        border-color: #dc3545 !important;
    }

    .partner-registeration textarea.is-invalid {
        border-color: #dc3545 !important;
    }

    .partner-registeration button.ms-choice {
        line-height: 36px !important;
        border: none !important;
    }

    .partner-registeration span.placeholder {
        cursor: inherit;
        color: #000000 !important;
    }

    .partner-registeration .ms-choice>div {
        top: 5px !important;
        right: 7px !important;
        width: 19px !important;
        height: 25px !important;
    }

    .partner-registeration .ms-drop ul li span {
        margin-left: 4px;
    }

    @media (min-width: 576px) {
        .partner-registeration .modal-dialog {
            max-width: 935px;
            margin: 1.75rem auto;
        }
    }

    .partner-registeration .showw {
        display: none
    }

    .partner-registeration .linke {
        text-decoration: underline;
    }

    .partner-registeration .ms-choice>span {
        background: transparent;
        padding-left: 15px;
        color: #424242 !important;
        opacity: 1;
    }

    .partner-registeration .ms-parent {
        display: block;
        padding: 10px 15px;
        font-size: 15px;
        outline: none;
        height: 40px;
        color: #424242;
        border-radius: 3px;
        border: 1px solid #eee;
        background: #fefefe;
    }

    .partner-registeration .ms-parent.forms_control button.ms-choice {
        border: none !important;
        padding: 0 !important;
        height: 26px !important;
        position: static;
    }

    .partner-registeration .ms-parent.forms_control button.ms-choice .placeholder {
        min-height: unset;
        font-size: 15px;
    }

    .partner-registeration select.block.forms_control {
        padding: 0px 15px;
        height: 40px;
    }

    .partner-registeration select.block.forms_control {
        border: 1px solid #eeeeee;
        background-color: #fff;
    }

    .partner-registeration textarea.form_textarea_cstm {
        border: 1px solid #eeeeee;
        background-color: #fff;
    }

    .partner-registeration .location_fields {
        background-color: #ebebeb;
        margin: 10px 0;
        border: 1px solid #d5d5d5;
        padding: 10px 6px;
        border-radius: 5px;
    }

    .partner-registeration .add-row-location {
        background-color: #5f8670
    }

    .partner-registeration .remove-row-location {
        background-color: #e85347
    }
    
    .partner-registeration .register_update_button{
        background: #5F8670 !important;
        box-shadow: 0 0 1px rgba(0, 0, 0, 0.2);
        font-size: 16px;
        border-radius: 3px;
        width: 100%;
        text-align: center;
        justify-content: center;
        min-height: 50px;
        text-transform: capitalize;
        letter-spacing: 0;
        border: none !important;
        margin-left: 0;
    }

    .partner-registeration .register_update_button:hover{
        background: #6aa785 !important;
    }

    .partner-registeration .offcanvas-backdrop.fade.show {
        pointer-events:none 
    }

    .partner-registeration .save_continue {
        padding: 12px !important;
        background-color: #ebebeb;
        border: 1px solid #d5d5d5;
        border-radius: 5px;
    }

    .partner-registeration .save_continue button {
        background-color: #5f8670;
    }

    .partner-registeration #location_container {
        overflow-y: auto;
        padding: 0 20px 0 0px;
        margin-bottom: 20px;
    }

    .partner-registeration .main_err {
        font-size: 14px;
        color: #ff2525;
        font-weight: 500 !important;
    }

</style>

<form class="regstform_cstms partner-registeration" method="POST" action="#">
    @csrf
    <input type="hidden" name="partner_id" id="partner_id" value="@if($partner_info && $partner_info->id != ''){{$partner_info->id}}@endif">
    <input type="hidden" name="form_location" id="form_location" value="@if($form_location && $form_location != ''){{$form_location}}@endif">
    <div class="form_admin_inr py-2">
        <div class="fileds">
            <div class="w-full">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input id="firstname" class="block mt-1 w-full form_control_cstm" type="text" placeholder="First Name" name="firstname" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->firstname != ''){{$partner_info->firstname}}@endif"/>
                            <p class="main_err firstname_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input id="lastname" class="block mt-1 w-full form_control_cstm" type="text" placeholder="Last Name" name="lastname" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->lastname != ''){{$partner_info->lastname}}@endif"/>
                            <p class="main_err lastname_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input id="email" class="block mt-1 w-full form_control_cstm" placeholder="Email" type="email" name="email" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->email != ''){{$partner_info->email}}@endif" @if($form_location == 'edit_partner') readonly style="pointer-events: none;" @endif/>
                            <p class="main_err email_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input type="text" id="business_name" name="business_name" placeholder="Business Name" class="block mt-1 w-full form_control_cstm" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->business_name != ''){{$partner_info->business_name}}@endif"/>
                            <p class="main_err business_name_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input type="text" id="business_phone_number" name="business_phone_number" placeholder="Phone" class="block mt-1 w-full form_control_cstm" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->business_phone_number != ''){{$partner_info->business_phone_number}}@endif"/>
                            <p class="main_err business_phone_number_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input type="text" id="website" class="form_control_cstm block mt-1 w-full" placeholder="Website" name="website" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->website != ''){{$partner_info->website}}@endif"/>
                            <p class="main_err website_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input type="text" id="instagram" class="form_control_cstm block mt-1 w-full" placeholder="Instagram" name="instagram" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->instagram != ''){{$partner_info->instagram}}@endif"/>
                            <p class="main_err instagram_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <?php
                                $business_company_category = [];
                                if($partner_info && $partner_info->business_company_category != ''){
                                    $business_company_category_comma = \App\Models\User::where('id', $partner_info->id)->select('business_company_category')->first();
                                    if ($business_company_category_comma && $business_company_category_comma->business_company_category) {
                                        $business_company_category = explode(',', $business_company_category_comma->business_company_category);
                                    }
                                }
                            ?>
                            <select class="block mt-1 w-full forms_control form-control select_control_addsp" id="business_company_category" name="business_company_category[]" multiple="multiple">
                                <option value="movement" {{ in_array('movement', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Movement</option>
                                <option value="mind" {{ in_array('mind', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Mind</option>
                                <option value="leisure" {{ in_array('leisure', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Leisure</option>
                                <option value="learning" {{ in_array('learning', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Learning</option>
                                <option value="health" {{ in_array('health', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Health</option>
                            </select>
                            <p class="main_err business_company_category_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <select class="block mt-1 w-full forms_control form-control select_control_addsp" id="business_category" name="business_category[]" multiple="multiple">
                                @foreach($categories as $category)
                                <?php
                                    $business_category= '';
                                    if($partner_info && $partner_info->id != ''){
                                        $partner_category = \App\Models\User_categories::where('user_id', $partner_info->id)->get();
                                        $cat_array = array();
                                        if(!empty($partner_category)){
                                            $business_category= 'true';
                                            foreach($partner_category as $pc){
                                                if($pc->category_id == $category->id){
                                                    $cat_array[] = $category->id;
                                                }
                                            }
                                        }
                                    }        
                                ?>
                                <option <?php if(!empty($cat_array)){if($cat_array[0] == $category->id){ echo "selected"; }} ?> value="{{$category->id}}" >{{$category->category_name}}</option>
                                @endforeach
                            </select>
                            <p class="main_err business_category_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <select class="block mt-1 w-full forms_control form-control select_control_addsp" id="business_service" name="business_service[]" multiple="multiple">
                                @foreach($services as $service)
                                <?php
                                    if($partner_info && $partner_info->id != ''){
                                        $partner_service = \App\Models\User_services::where('user_id', $partner_info->id)->get();
                                        $ser_array = array();
                                        if(!empty($partner_service)){
                                            foreach($partner_service as $ps){
                                                if($ps->service_id == $service->id){
                                                    $ser_array[] = $service->id;
                                                }
                                            }
                                        }
                                    }    
                                ?>
                               <option <?php if(!empty($ser_array)){if($ser_array[0] == $service->id){ echo "selected"; }}?> value="{{$service->id}}" >{{$service->service_name}}</option>
                                @endforeach
                            </select>
                            <p class="main_err business_service_err"></p>
                        </div>
                    </div>

                    @if(($form_location != '' && $form_location == 'register_partner') || $form_location != '' && $form_location == 'register_partner_in_admin')
                        <div class="col-lg-4">
                            <div class="mt-2">
                                <input id="pass_word" placeholder="Password" class="block mt-1 w-full form_control_cstm" type="password" name="pass_word" autocomplete="new-password" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()"/>
                                <i class="fa fa-eye errspan" onclick="eyeFunction()"></i>
                                <p class="main_err pass_word_err"></p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mt-2">
                                <input id="pass_word_confirmation" placeholder="Confirm Password" class="block mt-1 w-full form_control_cstm" type="password" name="pass_word_confirmation" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()"/>
                                <i class="fa fa-eye errspan" onclick="eyePwdFunction()"></i>
                                <p class="main_err pass_word_confirmation_err"></p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
        <div class="multilocation_check">
            <div class="w-full">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mt-4 mb-3">
                            <?php
                                $checked = '';
                                if($partner_info && $partner_info->multiple_location != ''){
                                    if($partner_info->multiple_location == 1){
                                        $checked = 'checked';
                                    }
                                } 
                            ?>
                            <input class="mr-2" type="checkbox" id="check_multiple_location" <?php echo $checked ?> name="check_multiple_location" ><label for="check_multiple_location">Have the multiple locations?</label>
                            <span id="multi_location_offcanvas_link" type="button" class="ml-2" onclick="show_multi_location_offcanvas()" style="display: none;">(Show my multiple locations)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="address-fields default_location">
            <div class="w-full">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input type="text" id="default_postcode" class="form_control_cstm block mt-1 w-full" placeholder="Postcode" name="default_postcode" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->postcode != ''){{$partner_info->postcode}}@endif"/>
                            <p class="main_err default_postcode_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <input type="text" id="default_city" class="form_control_cstm block mt-1 w-full" placeholder="City" name="default_city" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="@if($partner_info && $partner_info->city != ''){{$partner_info->city}}@endif"/>
                            <p class="main_err default_city_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mt-2">
                            <select class="block mt-1 w-full forms_control form-control select_control_addsp" name="default_country" id="default_country">
                                <option value="">Country</option>
                                    @foreach($countries as $country)
                                        <?php
                                            $selected = '';
                                            if($partner_info && $partner_info->country != ''){
                                                if($country->name == $partner_info->country){
                                                    $selected  = 'selected';
                                                }
                                            }   
                                        ?>
                                        <option <?php echo $selected; ?> value="{{$country->name}}">{{$country->name}}</option>
                                    @endforeach
                            </select>
                            <p class="main_err default_country_err"></p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mt-2">
                            <textarea id="default_business_address" class="block mt-1 w-full form_textarea_cstm form-control form_textarea_addsp" placeholder="Businesses Address Line 1" name="default_business_address" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()">@if($partner_info && $partner_info->business_address != ''){{$partner_info->business_address}}@endif</textarea>
                            <p class="main_err default_business_address_err"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="address-fields">
            <div class="w-full">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mt-4">
                            <input class="mr-2" type="checkbox" id="check_confirm" name="check_confirm" checked style="pointer-events: none;">I have read and agree to the Kandor <a class="linke" href="{{route('partners_terms_and_conditions')}}" target="_blank">terms & conditions</a>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mt-4">
                            <div class="items-center justify-between heigth_btncstn">
                                <button type="button" class="loginsbmt_btns mb-4 register_update_button text-white" onclick="main_register()">@if( ($form_location != '' && $form_location == 'register_partner') || ($form_location != '' && $form_location == 'register_partner_in_admin') ) Submit @else Update @endif</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="form_success_msg text-center" style="color: #5f8670 !important;font-weight: 600 !important;"></p>

        <!-- ============ Offcanvas start ============ -->
        <div class="offcanvas offcanvas-end offcanvas-size-xl" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel" style="width: <?php echo $form_location != '' && $form_location == 'register_partner' ? '60%' : '70%' ?> ">
            <div class="offcanvas-header">
                <h5 id="offcanvasRightLabel">Multiple Locations</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close" onclick="close_offcanvas()"></button>
            </div>
            <div class="offcanvas-body">
                <div class="w-full">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mt-1 mb-3">
                                <span type="button" data-bs-dismiss="offcanvas" aria-label="Close" onclick="do_not_have_multiple_location()">Do not have the multiple locations?</span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $locations = $partner_info && $partner_info->multiple_location_data != '' ? unserialize($partner_info->multiple_location_data) : []; ?>

                <div id="location_container" style="height: <?php echo $form_location != '' && $form_location == 'register_partner' ? '64vh' : '50vh' ?> ">

                    <!-- ============ If multiple locations exists start ============ -->
                    @foreach($locations as $index => $location)
                        <?php 
                            if (is_string($location)) {
                                $location_data = json_decode($location, true);
                            } elseif (is_array($location)) {
                                $location_data = $location;
                            } else {
                                $location_data = [];
                            }
                        ?>
                        <div class="row location_fields">
                            <div class="col-lg-4">
                                <div class="mt-2">
                                    <input type="text" class="form_control_cstm block mt-1 w-full" placeholder="Postcode" name="postcode[]" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="{{ $location_data['postcode'] ?? '' }}"/>
                                    <p class="main_err postcode_err"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mt-2">
                                    <input type="text" class="form_control_cstm block mt-1 w-full" placeholder="City" name="city[]" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()" value="{{ $location_data['city'] ?? '' }}"/>
                                    <p class="main_err city_err"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mt-2">
                                    <select class="block mt-1 w-full forms_control form-control select_control_addsp" name="country[]">
                                        <option value="">Country</option>
                                        @foreach($countries as $country)
                                            <?php
                                                $selected = '';
                                                if($location_data['country']){
                                                    if($country->name == $location_data['country']){
                                                        $selected = 'selected';
                                                    }
                                                }
                                            ?>
                                            <option <?php echo $selected ?> value="{{$country->name}}">{{$country->name}}</option>
                                        @endforeach
                                    </select>
                                    <p class="main_err country_err"></p>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mt-2">
                                    <textarea class="block mt-3 w-full form_textarea_cstm form-control form_textarea_addsp" placeholder="Businesses Address Line 1" name="business_address[]" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()">{{ $location_data['business_address'] ?? '' }}</textarea>
                                    <p class="main_err business_address_err"></p>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-2 mt-3">
                                <button type="button" class="btn btn-success add-row-location">Add More</button>
                                <button type="button" class="btn btn-danger remove-row-location" @if($index == 0) style="display:none;" @endif >Remove</button>
                            </div>
                        </div>
                    @endforeach
                    <!-- ============ If multiple locations exists end ============ -->

                    <!-- ============ If multiple locations not exists start ============ -->
                    @if (empty($locations))
                        <div class="row location_fields">
                            <div class="col-lg-4">
                                <div class="mt-2">
                                    <input type="text" class="form_control_cstm block mt-1 w-full" placeholder="Postcode" name="postcode[]" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()"/>
                                    <p class="main_err postcode_err"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mt-2">
                                    <input type="text" class="form_control_cstm block mt-1 w-full" placeholder="City" name="city[]" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()"/>
                                    <p class="main_err city_err"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mt-2">
                                    <select class="block mt-1 w-full forms_control form-control select_control_addsp" name="country[]">
                                        <option value="">Country</option>
                                        @foreach($countries as $country)
                                            <option value="{{$country->name}}">{{$country->name}}</option>
                                        @endforeach
                                    </select>
                                    <p class="main_err country_err"></p>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mt-2">
                                    <textarea class="block mt-3 w-full form_textarea_cstm form-control form_textarea_addsp" placeholder="Businesses Address Line 1" name="business_address[]" onkeydown="this.value = this.value.trim()" onkeyup="this.value = this.value.trim()"></textarea>
                                    <p class="main_err business_address_err"></p>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-2 mt-3">
                                <button type="button" class="btn btn-success add-row-location">Add More</button>
                                <button type="button" class="btn btn-danger remove-row-location" style="display:none;">Remove</button>
                            </div>
                        </div>
                    @endif
                    <!-- ============ If multiple locations not exists end ============ -->

                </div>
                <div class="save_continue">
                    <div class="col-lg-12">
                        <div>
                            <button type="button" id="check_multi_location_button" class="btn btn-success w-100 text-center justify-content-center"  onclick="check_multi_location()">Validate the above records</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============ Offcanvas end ============ -->

    </div>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
@if($form_location != '' && $form_location == 'register_partner')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.css">
    <script src="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.js"></script>

    <script>
        $("#business_company_category").multipleSelect({
            placeholder: "Select Company Category",
            filter: true,
        });

        $("#business_category").multipleSelect({
            placeholder: "Select Category",
            filter: true,
        });

        $("#business_service").multipleSelect({
            placeholder: "Select Service",
            filter: true,
        });
    </script>
@endif
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}&callback=initAutocomplete&libraries=places&v=weekly" defer></script>

<script>


    function check_multi_location() {
        // Validate multiple locations
        var is_valid = 1;

        $('#check_multi_location_button').text('Add Above Location and Continue');

        // Clear previous multi-location error messages
        $('.postcode_err, .city_err, .country_err, .business_address_err').text('');

        // Arrays to track postcodes and detect duplicates
        var postcodes = [];
        var duplicatePostcodes = new Set(); // Use a Set to track duplicate postcodes

        $('.location_fields').each(function() {
            var postcodeField = $(this).find('input[name="postcode[]"]');
            var postcode = postcodeField.val();
            var city = $(this).find('input[name="city[]"]').val();
            var country = $(this).find('select[name="country[]"]').val();
            var business_address = $(this).find('textarea[name="business_address[]"]').val();

            // Check for empty fields
            is_valid = postcode === '' ? ($(this).find('.postcode_err').text('Please enter postcode'), 0) : is_valid;
            is_valid = city === '' ? ($(this).find('.city_err').text('Please enter city'), 0) : is_valid;
            is_valid = country === '' ? ($(this).find('.country_err').text('Please select country'), 0) : is_valid;
            is_valid = business_address === '' ? ($(this).find('.business_address_err').text('Please enter business address'), 0) : is_valid;

            // Collect postcodes for uniqueness check
            if (postcode !== '') {
                if (postcodes.includes(postcode)) {
                    duplicatePostcodes.add(postcode); // Track duplicate postcodes
                } else {
                    postcodes.push(postcode);
                }
            }
        });

        // Display error message only for duplicate postcodes
        if (duplicatePostcodes.size > 0) {
            $('.location_fields').each(function() {
                var postcodeField = $(this).find('input[name="postcode[]"]');
                var postcode = postcodeField.val();
                
                if (duplicatePostcodes.has(postcode)) {
                    $(this).find('.postcode_err').text('Postcode must be unique across all locations.');
                    is_valid = 0;
                }
            });
        }

        if (is_valid === 1) {
            $('#check_multi_location_button').attr("data-bs-dismiss", "offcanvas").attr("aria-label", "Close");
            $('#multi_location_offcanvas_link').show();
        } else {
            $('#check_multi_location_button').removeAttr('data-bs-dismiss');
            $('#check_multi_location_button').removeAttr('aria-label');
        }

        return is_valid;
    }





    function main_register(){
        var firstname                   = $('#firstname').val();
        var lastname                    = $('#lastname').val();
        var email                       = $('#email').val();
        var business_name               = $('#business_name').val();
        var business_phone_number       = $('#business_phone_number').val();
        var website                     = $('#website').val();
        var instagram                   = $('#instagram').val();
        var business_company_category   = $('#business_company_category').val();
        var business_category           = $('#business_category').val();
        var business_service            = $('#business_service').val();
        var pass_word                   = $('#pass_word').val();
        var pass_word_confirmation      = $('#pass_word_confirmation').val();

        var is_valid = 1;
        var check_multi_location_is_valid = 1;

        // Clear previous error messages
        $('.firstname_err, .lastname_err, .email_err, .business_name_err, .business_phone_number_err, .website_err, .instagram_err, .business_company_category_err, .business_category_err, .business_service_err, .pass_word_err, .pass_word_confirmation_err, .default_postcode_err, .default_city_err, .default_country_err, .default_business_address_err').text('');

        // Validate individual fields
        is_valid = firstname === '' ? ($('.firstname_err').text('Please enter first name'), 0) : is_valid;
        is_valid = lastname === '' ? ($('.lastname_err').text('Please enter last name'), 0) : is_valid;
        is_valid = email === '' ? ($('.email_err').text('Please enter email'), 0) : is_valid;
        is_valid = business_name === '' ? ($('.business_name_err').text('Please enter business name'), 0) : is_valid;
        is_valid = business_phone_number === '' ? ($('.business_phone_number_err').text('Please enter business phone number'), 0) : is_valid;
        is_valid = website === '' ? ($('.website_err').text('Please enter website'), 0) : is_valid;
        is_valid = instagram === '' ? ($('.instagram_err').text('Please enter Instagram'), 0) : is_valid;

        // Multi-select validation
        is_valid = $('#business_company_category option:selected').length === 0 ? ($('.business_company_category_err').text('Please select at least one business company category'), 0) : is_valid;
        is_valid = $('#business_category option:selected').length === 0 ? ($('.business_category_err').text('Please select at least one business category'), 0) : is_valid;
        is_valid = $('#business_service option:selected').length === 0 ? ($('.business_service_err').text('Please select at least one business service'), 0) : is_valid;

        // Password validation
        if (pass_word === '') {
            $('.pass_word_err').text('Please enter password');
            is_valid = 0;
        } else if (pass_word_confirmation === '') {
            $('.pass_word_confirmation_err').text('Please confirm your password');
            is_valid = 0;
        } else if (pass_word !== pass_word_confirmation) {
            $('.pass_word_confirmation_err').text('Passwords do not match');
            is_valid = 0;
        } else {
            $('.pass_word_err').text('');
            $('.pass_word_confirmation_err').text('');
        }

        // Check multiple locations is selected
        var multiple_locations_checked = $('#check_multiple_location').is(':checked') ? 1 : 0;

        if(multiple_locations_checked === 0){
            // Check default locations
            var default_postcode           = $('#default_postcode').val();
            var default_city               = $('#default_city').val();
            var default_country            = $('#default_country').val();
            var default_business_address   = $('#default_business_address').val();

            // Clear previous error messages
            $('.default_postcode_err, .default_city_err, .default_country_err, .default_business_address_err').text('');

            // Validate individual fields
            is_valid = default_postcode === '' ? ($('.default_postcode_err').text('Please enter postcode'), 0) : is_valid;
            is_valid = default_city === '' ? ($('.default_city_err').text('Please enter city'), 0) : is_valid;
            is_valid = default_country === '' ? ($('.default_country_err').text('Please enter country'), 0) : is_valid;
            is_valid = default_business_address === '' ? ($('.default_business_address_err').text('Please enter business address'), 0) : is_valid;
        }else{
            check_multi_location_is_valid = check_multi_location();
        }

        // If all fields are valid
        if (is_valid === 1) {
            if(check_multi_location_is_valid === 0){
                show_multi_location_offcanvas();
            }else{
                var formData = new FormData();

                // Add individual fields
                formData.append('partner_id', $('#partner_id').val());
                formData.append('form_location', $('#form_location').val());
                formData.append('firstname', firstname);
                formData.append('lastname', lastname);
                formData.append('email', email);
                formData.append('business_name', business_name);
                formData.append('business_phone_number', business_phone_number);
                formData.append('website', website);
                formData.append('instagram', instagram);
                formData.append('pass_word', pass_word);
                formData.append('pass_word_confirmation', pass_word_confirmation);
                formData.append('multiple_location', multiple_locations_checked);

                // Add multiple select fields as arrays
                $('#business_company_category option:selected').each(function() {
                    formData.append('business_company_category[]', $(this).val());
                });

                $('#business_category option:selected').each(function() {
                    formData.append('business_category[]', $(this).val());
                });

                $('#business_service option:selected').each(function() {
                    formData.append('business_service[]', $(this).val());
                });

                // Check if multiple locations is selected
                if (multiple_locations_checked === 0) {
                    formData.append('default_postcode', default_postcode);
                    formData.append('default_city', default_city);
                    formData.append('default_country', default_country);
                    formData.append('default_business_address', default_business_address);
                } else {
                    // Loop through each multi-location field
                    $('.location_fields').each(function(index) {
                        var locationData = {
                            postcode: $(this).find('input[name="postcode[]"]').val(),
                            city: $(this).find('input[name="city[]"]').val(),
                            country: $(this).find('select[name="country[]"]').val(),
                            business_address: $(this).find('textarea[name="business_address[]"]').val(),
                        };
                        // Append multi-location data as JSON string
                        formData.append(`locations[${index}]`, JSON.stringify(locationData));
                    });
                }

                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                $('.register_update_button').text('Please Wait...');

                $.ajax({
                    url: "{{route('partner.register.submit_partner_register_or_edit')}}", 
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken 
                    },
                    success: function(response) {
                        
                        if(response.form_location == 'register_partner'){
                            $('.register_update_button').text('Register');
                            window.location.href = '{{route("sp_login")}}?type=register-success';
                        }

                        if(response.form_location == 'register_partner_in_admin'){
                            $('.register_update_button').text('Register');
                            $('.form_success_msg').text('Partner Added Successfully!');
                            setTimeout(() => {
                                window.location.href = '{{url("/admin/splist__clone")}}';
                            }, "2000")
                        }  
                        
                        if(response.form_location == 'edit_partner'){
                            $('.register_update_button').text('Update');
                            $('.form_success_msg').text('Partner Updated Successfully!');
                        }

                        if(response.form_location == 'edit_partner_in_admin'){
                            $('.register_update_button').text('Update');
                            $('.form_success_msg').text('Partner Updated Successfully!');
                        }
                        
                    },
                    error: function() {
                        console.log('Form submission failed');
                    }
                });
                
            }
        }

    }



    function eyeFunction() {
        var x = document.getElementById("pass_word");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
   
    function eyePwdFunction() {
        var x = document.getElementById("pass_word_confirmation");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }


    function do_not_have_multiple_location() {
        $('#multi_location_offcanvas_link').hide();
        show_default_location();
        if ($('#check_multiple_location').is(':checked')) {
            $('#check_multiple_location').prop('checked', false);   
        }
    }
    
    function hide_default_location(){
        $('.default_location').hide();
        $('.default_location input').val('');
        $('.default_location select').val('');
        $('.default_location textarea').val('');
    }

    function show_default_location(){
        $('#location_container .row.location_fields').not(':first').remove();
        $('#location_container .row.location_fields:first').find('input').val('');
        $('#location_container .row.location_fields:first').find('textarea').val('');
        $('#location_container .row.location_fields:first').find('select').val('');

        $('.default_location').show();
    }

    function show_multi_location_offcanvas(){
        var offcanvasElement = document.getElementById('offcanvasRight');
        var offcanvas = new bootstrap.Offcanvas(offcanvasElement);
        offcanvas.show(); 
    }

    function close_offcanvas(){
        $('.postcode_err, .city_err, .country_err, .business_address_err').text('');
        $('#multi_location_offcanvas_link').show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        var checkBox = document.getElementById('check_multiple_location');
        var offcanvasElement = document.getElementById('offcanvasRight');
        var offcanvas = new bootstrap.Offcanvas(offcanvasElement);

        function handle_on_checkbox_change(show_off_canvas_initially = false) {
            $('.default_postcode_err, .default_city_err, .default_country_err, .default_business_address_err').text('');
            $('.postcode_err, .city_err, .country_err, .business_address_err').text('');
            $('#check_multi_location_button').removeAttr('data-bs-dismiss');
            $('#check_multi_location_button').removeAttr('aria-label');
            if (checkBox.checked) {
                if(show_off_canvas_initially === 'no'){
                    hide_default_location();
                    $('#multi_location_offcanvas_link').show();
                }else{
                    offcanvas.show();
                    hide_default_location();
                }
            } else {
                offcanvas.hide();
                show_default_location();
                $('#multi_location_offcanvas_link').hide();
            }
        }
        // Handle checkbox change event
        checkBox.addEventListener('change', handle_on_checkbox_change);
        // Handle page load
        var partner_multiple_location_exist = <?php echo $partner_info && $partner_info->multiple_location != '' ? 1 : 0; ?>;
        if(partner_multiple_location_exist == 1){
            handle_on_checkbox_change('no')
        }else{
            handle_on_checkbox_change();
        }
    });

  
    $(document).on("click", ".row .add-row-location", function(){
        var clone = $("#location_container .row:first").clone(true);
        clone.find("input").val("");
        clone.find("textarea").val("");
        clone.find("select").val("");
        clone.find('.postcode_err, .city_err, .country_err, .business_address_err').text('');
        clone.find(".remove-row-location").show();
        $("#location_container").append(clone);
        $('#check_multi_location_button').removeAttr('data-bs-dismiss');
        $('#check_multi_location_button').removeAttr('aria-label');
    });

    $(document).on("click", ".row .remove-row-location", function(){
        $(this).closest(".row").remove();
    });
    
</script>



<script type="text/javascript">
    let autocompleteInstances = [];

    function initAutocomplete() {
        // Initialize Autocomplete for static fields (default_postcode, default_business_address)
        let defaultPostcodeField = document.querySelector("#default_postcode");
        if (defaultPostcodeField) {
            initializeAutocomplete(defaultPostcodeField, 'static');
        }

        // Initialize Autocomplete for all dynamic postcode fields (postcode[])
        document.querySelectorAll("input[name='postcode[]']").forEach((inputField, index) => {
            initializeAutocomplete(inputField, index);
        });
    }

    function initializeAutocomplete(inputField, index) {
        const autocomplete = new google.maps.places.Autocomplete(inputField, {
            fields: ["address_components", "geometry"],
            types: ["geocode"],
        });

        // Store the autocomplete instance for future reference
        autocompleteInstances[index] = autocomplete;

        // Add listener for place changed event
        autocomplete.addListener("place_changed", function () {
            fillInAddress(autocomplete, index);
        });
    }

    function fillInAddress(autocomplete, index) {
        const place = autocomplete.getPlace();
        const latitude = place.geometry.location.lat();
        const longitude = place.geometry.location.lng();

        // Call Geocoding API with latitude and longitude to fetch detailed address components
        fetchAddressFromLatLng(latitude, longitude, index);
    }

    async function fetchAddressFromLatLng(lat, lng, index) {

        var GOOGLE_MAPS_API_KEY = "{{ env('GOOGLE_COMMON_API_KEY') }}";
        const geocodeURL = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${lat},${lng}&key=${GOOGLE_MAPS_API_KEY}`;

        try {
            const response = await fetch(geocodeURL);
            const data = await response.json();

            if (data.status === "OK") {
                let address1 = "";
                let postcode = "";
                let postal_town = "";
                let country = "";

                data.results[0].address_components.forEach((component) => {
                    const componentType = component.types[0];

                    switch (componentType) {
                        case "postal_town":
                            postal_town = component.long_name;
                            break;
                        case "street_number":
                            address1 = `${component.long_name} ${address1}`;
                            break;
                        case "route":
                            address1 += component.short_name;
                            break;
                        case "postal_code":
                            postcode = component.long_name;
                            break;
                        case "country":
                            country = component.long_name;
                            break;
                    }
                });

                const formattedAddress = `${address1}, ${postal_town}, ${country}, ${postcode}`;

                // Set the postcode and business address for the respective fields
                if (index === 'static') {
                    document.querySelector("#default_postcode").value = postcode;
                    document.querySelector("#default_business_address").value = formattedAddress;
                } else {
                    document.querySelectorAll("input[name='postcode[]']")[index].value = postcode;
                    document.querySelectorAll("textarea[name='business_address[]']")[index].value = formattedAddress;
                }
            } else {
                console.error("Geocoding API error: ", data.status);
            }
        } catch (error) {
            console.error("Error fetching address: ", error);
        }
    }

    // Handle dynamically added fields using event delegation
    document.addEventListener("click", function (event) {
        if (event.target.classList.contains("add-row-location")) {
            setTimeout(() => {
                // Re-initialize the autocomplete for the new dynamic field
                const newPostcodeIndex = document.querySelectorAll("input[name='postcode[]']").length - 1;
                const newPostcodeField = document.querySelectorAll("input[name='postcode[]']")[newPostcodeIndex];
                initializeAutocomplete(newPostcodeField, newPostcodeIndex);
            }, 100);
        }
    });

    // Initialize the Autocomplete when the page loads
    window.initAutocomplete = initAutocomplete;
</script>
