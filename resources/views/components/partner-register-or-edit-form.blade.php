@if( ($form_location == 'partner_register_only_in_admin') || ($form_location == 'partner_update_in_admin') || ($form_location == 'partner_update') )

<style>
    .regstform_cstms .auth-button {
        margin: 20px 00  0;
    }
    .regstform_cstms .cmnbtn {
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 50px;
        font-size: 18px;
        text-transform: uppercase;
        padding: 8px 20px;
        font-weight: 600;
        min-width: 170px;
        justify-content: center;
    }
    .regstform_cstms .primary-btn {
        background: #9146FA;
        color: #FFE8DE;
    }
    .regstform_cstms .w-full {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 2%;
        width: 100%;
    }
    .regstform_cstms .multilocation_check {
        margin-bottom: 10px;
        margin-top: 10px;
    }
    .regstform_cstms .fa-eye {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        right: 5px;
        cursor: pointer;
    }
    .regstform_cstms  button.ms-choice {
        border: none;
    }
    .regstform_cstms button.ms-choice>span {
        line-height: 36px;
    }
    .regstform_cstms button.ms-choice>span.placeholder {
        background-color: transparent;
    }
    .regstform_cstms button.ms-choice.disabled {
        background-color: transparent;
    }
    .regstform_cstms button.ms-choice>div {
        bottom: 0;
        background-position: 3% 6px;
    }
    .regstform_cstms .password_input_new .form-input {
        width: 100%;
        position: relative;
    }
    .regstform_cstms .ms-drop input[type="checkbox"] {
        margin-right: 5px;
    }
    .regstform_cstms .new_fg .input-group {
        flex-direction: column;
    }
    .regstform_cstms .new_fg .input-group .select_control_addsp {
        width: 100% !important;
    }
    .regstform_cstms .form-group {
        width: 32.0%;
    }
    .regstform_cstms .offcanvas-body .auth-button {
        display: flex;
        gap: 20px;
        margin: 20px 0;
    }
    .regstform_cstms .offcanvas-body .auth-button .secondary-btn {
        background: #FFE8DE
    }
    @media screen and (max-width: 767px) {
        .regstform_cstms .form-group {
            width: 49.0%;
        }
    } 
</style>

@endif

<form class="regstform_cstms partner-registeration" method="POST" action="#">
    @csrf
    <input type="hidden" name="partner_id" id="partner_id" value="@if($partner_info && $partner_info->id != ''){{$partner_info->id}}@endif">
    <input type="hidden" name="form_location" id="form_location" value="@if($form_location && $form_location != ''){{$form_location}}@endif">

    <div class="form_admin_inr">
       
		<div class="w-full">
			
				<div class="form-group">
					<div class="input-group">
						<label>First Name</label>
						<input id="firstname" class="block mt-1 w-full form_control_cstm" type="text" placeholder="First Name" name="firstname"  value="@if($partner_info && $partner_info->firstname != ''){{$partner_info->firstname}}@endif"   @if($form_location == 'partner_update') disabled @endif/>
						<p class="main_err firstname_err"></p>
					</div>
				</div>
				<div class="form-group">
					<div class="input-group">
						<label>Last Name</label>
						<input id="lastname" class="block mt-1 w-full form_control_cstm" type="text" placeholder="Last Name" name="lastname"  value="@if($partner_info && $partner_info->lastname != ''){{$partner_info->lastname}}@endif"    @if($form_location == 'partner_update') disabled @endif/>
						<p class="main_err lastname_err"></p>
					</div>
				</div>
				<div class="form-group">
					<div class="input-group">
						<label>Email</label>
						<input id="email" class="block mt-1 w-full form_control_cstm" placeholder="Email" type="email" name="email"  value="@if($partner_info && $partner_info->email != ''){{$partner_info->email}}@endif" @if($form_location == 'partner_update') readonly style="pointer-events: none;" @endif/>
						<p class="main_err email_err"></p>
					</div>
				</div>
				<div class="form-group">
					<div class="input-group">
						<label>Business Name</label>
						<input type="text" id="business_name" name="business_name" placeholder="Business Name" class="block mt-1 w-full form_control_cstm"  value="@if($partner_info && $partner_info->business_name != ''){{$partner_info->business_name}}@endif"   @if($form_location == 'partner_update') disabled @endif/>
						<p class="main_err business_name_err"></p>
					</div>
				</div>
				<div class="form-group">
					<div class="input-group">
						<label>Phone</label>
						<input type="text" id="business_phone_number" name="business_phone_number" placeholder="Phone" class="block mt-1 w-full form_control_cstm"  value="@if($partner_info && $partner_info->business_phone_number != ''){{$partner_info->business_phone_number}}@endif"    @if($form_location == 'partner_update') disabled @endif/>
						<p class="main_err business_phone_number_err"></p>
					</div>
				</div>
				<div class="form-group">
					<div class="input-group">
						<label>Website</label>
						<input type="text" id="website" class="form_control_cstm block mt-1 w-full" placeholder="Website" name="website"  value="@if($partner_info && $partner_info->website != ''){{$partner_info->website}}@endif"    @if($form_location == 'partner_update') disabled @endif/>
						<p class="main_err website_err"></p>
					</div>
				</div>
				<div class="form-group">
					<div class="input-group">
						<label>Instagram</label>
						<input type="text" id="instagram" class="form_control_cstm block mt-1 w-full" placeholder="Instagram" name="instagram"  value="@if($partner_info && $partner_info->instagram != ''){{$partner_info->instagram}}@endif"   @if($form_location == 'partner_update') disabled @endif/>
						<p class="main_err instagram_err"></p>
					</div>
				</div>
				<div class="form-group new_fg">
					<div class="input-group">
						<?php
							$business_company_category = [];
							if($partner_info && $partner_info->id != ''){
								if($partner_info && $partner_info->business_company_category != ''){
									$business_company_category_comma = \App\Models\User::where('id', $partner_info->id)->select('business_company_category')->first();
									if ($business_company_category_comma && $business_company_category_comma->business_company_category) {
										$business_company_category = explode(',', $business_company_category_comma->business_company_category);
									}
								}
							}

						?>
						<label>Select Company Category</label>
						<select class="block mt-1 w-full forms_control form-control select_control_addsp" id="business_company_category" name="business_company_category[]" multiple="multiple"    @if($form_location == 'partner_update') disabled @endif>
                            @foreach($main_categories as $key => $value)
                                <option value="{{$value->id}}" 
                                    {{in_array($value->id, old('business_company_category', $business_company_category ?? [])) ? 'selected' : ''}}>
                                    {{$value->name}}
                                </option>
                            @endforeach
						</select>
						<p class="main_err business_company_category_err"></p>
					</div>
				</div>
				<div class="form-group new_fg">
					<div class="input-group">
						<label>Select Category</label>
						<select class="block mt-1 w-full forms_control form-control select_control_addsp" id="business_category" name="business_category[]" multiple="multiple"     @if($form_location == 'partner_update') disabled @endif>
							@foreach($categories as $category)
							<?php
								$business_category= '';
								$unselectable= '';
								if($partner_info && $partner_info->id != ''){

									$check_profile_cat_1 = \App\Models\Business_profile::where('user_id', $partner_info->id)->first();
									$uns_data_1 = [];
									if(isset($check_profile_cat_1)){
										if($check_profile_cat_1->service_categories != ''){
											$uns_data_1 = unserialize($check_profile_cat_1->service_categories);
										}else{
											$uns_data_1 = [];
										}
									}

									$get__cat_id_1 = [];
									foreach($uns_data_1 as $data_1){
										if (isset($data_1['service__cat'])) {
											$get__cat_id_1[] = $data_1['service__cat'];
										}
									}
								
									$unique_get__cat_id_1 = [];
									if(isset($get__cat_id_1)){
										$unique_get__cat_id_1 = array_unique($get__cat_id_1);
									}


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
									$unselectable = in_array($category->id, $unique_get__cat_id_1) ? 'unselectable' : '';
								}        
							?>
							<option class="{{$unselectable}}" <?php if(!empty($cat_array)){if($cat_array[0] == $category->id){ echo "selected"; }} ?> value="{{$category->id}}" >{{$category->category_name}}</option>
							@endforeach
						</select>
						<p class="main_err business_category_err"></p>
					</div>
				</div>
				<div class="form-group new_fg">
					<div class="input-group">
						<label>Select Services</label>
						<select class="block mt-1 w-full forms_control form-control select_control_addsp" id="business_service" name="business_service[]" multiple="multiple"     @if($form_location == 'partner_update') disabled @endif>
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

				@if(($form_location != '' && $form_location == 'partner_register_only') || $form_location != '' && $form_location == 'partner_register_only_in_admin')
					<div class="form-group">
						<div class="input-group password_input_new">
							<label>Password</label>
							<div class="form-input">
								<input id="pass_word" placeholder="Password" class="block mt-1 w-full form_control_cstm" type="password" name="pass_word" autocomplete="new-password" />
								<i class="fa fa-eye errspan" onclick="eyeFunction()"></i>
							</div>
							<p class="main_err pass_word_err"></p>
						</div>
					</div>
					<div class="form-group">
						<div class="input-group password_input_new">
							<label>Confirm Password</label>
							<div class="form-input">
								<input id="pass_word_confirmation" placeholder="Confirm Password" class="block mt-1 w-full form_control_cstm" type="password" name="pass_word_confirmation" />
								<i class="fa fa-eye errspan" onclick="eyePwdFunction()"></i>
							</div>
							
							<p class="main_err pass_word_confirmation_err"></p>
						</div>
					</div>
				@endif

			
		</div>

        <div class="multilocation_check">
            <div class="w-full">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="checkboxxxed">
                            <?php
                                $checked = '';
                                if($partner_info && $partner_info->multiple_location != ''){
                                    if($partner_info->multiple_location == 1){
                                        $checked = 'checked';
                                    }
                                } 
                            ?>

                            <input class="mr-2" type="checkbox" id="check_multiple_location" <?php echo $checked ?> name="check_multiple_location" @if($form_location == 'partner_update') disabled @endif>
                            <label for="check_multiple_location">Have the multiple locations?</label>

                            <span id="multi_location_offcanvas_link" type="button" class="ml-2" onclick="show_multi_location_offcanvas()" style="display: none;">(Show my multiple locations)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="address-fields default_location">
            <div class="w-full">
                
					<div class="form-group">
                       <div class="input-group">
                            <input type="text" id="default_postcode" class="form_control_cstm block mt-1 w-full" placeholder="Postcode" name="default_postcode"  value="@if($partner_info && $partner_info->postcode != ''){{$partner_info->postcode}}@endif"    @if($form_location == 'partner_update') disabled @endif/>
                            <p class="main_err default_postcode_err"></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" id="default_city" class="form_control_cstm block mt-1 w-full" placeholder="City" name="default_city"  value="@if($partner_info && $partner_info->city != ''){{$partner_info->city}}@endif"     @if($form_location == 'partner_update') disabled @endif/>
                            <p class="main_err default_city_err"></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <select class="block mt-1 w-full forms_control form-control select_control_addsp" name="default_country" id="default_country"      @if($form_location == 'partner_update') disabled @endif>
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
                    <div class="form-group w-100">
                       <div class="input-group">
                            <textarea id="default_business_address" class="block mt-1 w-full form_textarea_cstm form-control form_textarea_addsp" placeholder="Businesses Address Line 1" name="default_business_address"      @if($form_location == 'partner_update') disabled @endif>@if($partner_info && $partner_info->business_address != ''){{$partner_info->business_address}}@endif</textarea>
                            <p class="main_err default_business_address_err"></p>
                        </div>
                    </div>
               
            </div>
        </div>
        <div class="address-fields terms">
            <div class="w-full">
              
                @if(($form_location != '' && $form_location == 'partner_register_only'))
                        <div class="form-group w-100">
                            <div class="input-group">
                            <input class="mr-2" type="checkbox" id="check_confirm" name="check_confirm" checked style="pointer-events: none;">I have read and agree to the Kandor <a class="linke" href="{{route('partners_terms_and_conditions')}}" target="_blank">terms & conditions</a>
                        </div>
                    </div>
                @endif


                <div class="form-group w-100">

                    @if($form_location != 'partner_update')

                        <div class="auth-button">
                            <button type="button" class="cmnbtn primary-btn kandor-login-btn " onclick="main_register()">
                                @if( ($form_location != '' && $form_location == 'partner_register_only') || ($form_location != '' && $form_location == 'partner_register_only_in_admin') ) 
                                    Submit 
                                @else 
                                    Update 
                                @endif
                                <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.32473 3.6182C4.44985 3.44099 3.71473 1.13223 3.70652 0H0.0390894C-0.315342 2.10693 1.82768 4.5207 2.9435 5.46423C0.501826 7.16065 -0.0101379 9.74825 0.0390894 10.83H3.75575C3.91328 8.05358 6.20071 7.31025 7.32473 7.28564V3.6182Z" fill="white"/></svg></button>
                        </div>

                    @endif

                </div>
                
            </div>
        </div>

        <div class="form_success_msg text-center" style="color: #383838 !important;font-weight: 600 !important;"></div>
        <div class="form_error_msg text-center mt-2" style="color: #383838 !important;font-weight: 600 !important;"></div>

        <!-- ============ Offcanvas start ============ -->
        <div class="offcanvas offcanvas-end " tabindex="-1" id="offcanvasRightone" aria-labelledby="offcanvasRightLabel" style="width: <?php echo $form_location != '' && $form_location == 'partner_register_only' ? '60%' : '70%' ?> ">
            <div class="offcanvas-header">
                <h5 id="offcanvasRightLabel">Multiple Locations</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close" onclick="close_offcanvas()"></button>
            </div>
            <div class="offcanvas-body">
                <div class="w-full">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mt-1 mb-3">

                                @if($form_location != 'partner_update')
                                    <span type="button" data-bs-dismiss="offcanvas" aria-label="Close" onclick="do_not_have_multiple_location()">Do not have the multiple locations?</span>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>

                <?php $locations = $partner_info && $partner_info->multiple_location_data != '' ? unserialize($partner_info->multiple_location_data) : []; ?>

                <div id="location_container" style="height: <?php // echo $form_location != '' && $form_location == 'partner_register_only' ? '64vh' : '50vh' ?> ">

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
                            <div class="form-group">
                               <div class="input-group">
									<label>Postcode</label>
                                    <input type="text" class="form_control_cstm block mt-1 w-full" placeholder="Postcode" name="postcode[]"  value="{{ $location_data['postcode'] ?? '' }}"     @if($form_location == 'partner_update') disabled @endif/>
                                    <p class="main_err postcode_err"></p>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="input-group">
									<label>City</label>
                                    <input type="text" class="form_control_cstm block mt-1 w-full" placeholder="City" name="city[]"  value="{{ $location_data['city'] ?? '' }}"      @if($form_location == 'partner_update') disabled @endif/>
                                    <p class="main_err city_err"></p>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="input-group">
									<label>Country</label>
                                    <select class="block mt-1 w-full forms_control form-control select_control_addsp" name="country[]"     @if($form_location == 'partner_update') disabled @endif>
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
                            <div class="form-group w-100">
                               <div class="input-group">
									<label>Businesses Address Line 1</label>
                                    <textarea class="block mt-3 w-full form_textarea_cstm form-control form_textarea_addsp" placeholder="Businesses Address Line 1" name="business_address[]"     @if($form_location == 'partner_update') disabled @endif>{{ $location_data['business_address'] ?? '' }}</textarea>
                                    <p class="main_err business_address_err"></p>
                                </div>
                            </div>

                            @if($form_location != 'partner_update')
                                <div class="form-group">
                                    <div class="auth-button">
                                        <button type="button" class="add-row-location cmnbtn primary-btn">Add More</button>
                                        <button type="button" class=" remove-row-location cmnbtn secondary-btn" @if($index == 0) style="display:none;" @endif >Remove</button>
                                    </div>
                                </div>
                            @endif

                            @if($form_location == 'partner_update')
                            <br><hr><br>
                            @endif

                        </div>


                    @endforeach
                    <!-- ============ If multiple locations exists end ============ -->

                    <!-- ============ If multiple locations not exists start ============ -->
                    @if (empty($locations))
                        <div class="row location_fields">
                            <div class="form-group">
                                <div class="input-group">
									<label>Postcode</label>
                                    <input type="text" class="form_control_cstm block mt-1 w-full" placeholder="Postcode" name="postcode[]" />
                                    <p class="main_err postcode_err"></p>
                                </div>
                            </div>
                            <div class="form-group">
                                 <div class="input-group">
									<label>City</label>
                                    <input type="text" class="form_control_cstm block mt-1 w-full" placeholder="City" name="city[]" />
                                    <p class="main_err city_err"></p>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="input-group">
									<label>Country</label>
                                    <select class="block mt-1 w-full forms_control form-control select_control_addsp" name="country[]">
                                        <option value="">Country</option>
                                        @foreach($countries as $country)
                                            <option value="{{$country->name}}">{{$country->name}}</option>
                                        @endforeach
                                    </select>
                                    <p class="main_err country_err"></p>
                                </div>
                            </div>
                            <div class="form-group w-100">
                                <div class="input-group">
									<label>Businesses Address Line 1</label>
                                    <textarea class="block mt-3 w-full form_textarea_cstm form-control form_textarea_addsp" placeholder="Businesses Address Line 1" name="business_address[]" ></textarea>
                                    <p class="main_err business_address_err"></p>
                                </div>
                            </div>

                            @if($form_location != 'partner_update')
                                <div class="form-group">
                                    <div class="auth-button">
                                        <button type="button" class="cmnbtn primary-btn add-row-location">Add More</button>
                                        <button type="button" class="cmnbtn secondary-btn remove-row-location" style="display:none;">Remove</button>
                                    </div>
                                </div>
                            @endif   

                        </div>
                    @endif
                    <!-- ============ If multiple locations not exists end ============ -->

                </div>


                @if($form_location != 'partner_update')
                    <div class="save_continue">
                        <div class="form-group w-100">
                            <div class="auth-button">
                                <button type="button" id="check_multi_location_button" class="cmnbtn primary-btn w-100 text-center justify-content-center"  onclick="check_multi_location()">Validate the above records</button>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
        <!-- ============ Offcanvas end ============ -->

    </div>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
@if($form_location != '' && $form_location == 'partner_register_only')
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
        // === uc start ====
        // is_valid = business_phone_number === '' ? ($('.business_phone_number_err').text('Please enter business phone number'), 0) : is_valid;
        // is_valid = website === '' ? ($('.website_err').text('Please enter website'), 0) : is_valid;
        // is_valid = instagram === '' ? ($('.instagram_err').text('Please enter Instagram'), 0) : is_valid;
        // === uc end ====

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
                    // formData.append('default_business_address', default_business_address);
                    formData.append('default_business_address', default_business_address.replace(/\r?\n|\r/g, ' '));
                } else {
                    // Loop through each multi-location field
                    $('.location_fields').each(function(index) {
                        var locationData = {
                            postcode: $(this).find('input[name="postcode[]"]').val(),
                            city: $(this).find('input[name="city[]"]').val(),
                            country: $(this).find('select[name="country[]"]').val(),
                            // business_address: $(this).find('textarea[name="business_address[]"]').val(),
                            business_address: $(this).find('textarea[name="business_address[]"]').val().replace(/\r?\n|\r/g, ' '),
                        };
                        // Append multi-location data as JSON string
                        formData.append(`locations[${index}]`, JSON.stringify(locationData));
                    });
                }

                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                $('.kandor-login-btn').text('Please Wait...');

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

                        $('.form_success_msg').text('');
                        $('.form_error_msg').text('');

                        if(response.form_location == 'partner_register_only'){
                            $('.kandor-login-btn').text('Register');
                            window.location.href = '{{route("sp_login")}}?type=register-success';
                        }

                        if(response.form_location == 'partner_register_only_in_admin'){
                            $('.kandor-login-btn').text('Register');
                            $('.form_success_msg').text('Partner Added Successfully!');
                            setTimeout(() => {
                                window.location.href = '{{url("/admin/splist")}}';
                            }, "2000")
                        }  
                        
                        if(response.form_location == 'partner_update'){
                            $('.kandor-login-btn').text('Update');
                            if(response.error){
                                $('.form_error_msg').text(response.error);
                            }
                            if(response.success){
                                $('.form_success_msg').text('Partner Updated Successfully!');
                            }
                        }

                        if(response.form_location == 'partner_update_in_admin'){
                            $('.kandor-login-btn').text('Update');
                            if(response.error){
                                $('.form_error_msg').text(response.error);
                            }
                            if(response.success){
                                $('.form_success_msg').text('Partner Updated Successfully!');
                            }
                        }
                        
                    },
                    error: function(xhr) {

                        $('.form_success_msg').text('');
                        $('.form_error_msg').text('');

                        if($('#form_location').val() == 'partner_register_only' || $('#form_location').val() == 'partner_register_only_in_admin'){
                            $('.kandor-login-btn').text('Register');
                        }else{
                            $('.kandor-login-btn').text('Update');
                        }   

                        // Check if the response has validation errors
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            let errorMessage = '';
                            // for (const [key, value] of Object.entries(errors)) {
                            //     errorMessage += value.join(', ') + '<br>';
                            // }
                            for (const key in errors) {
                                if (errors.hasOwnProperty(key)) {
                                    errorMessage += errors[key].map(err => (typeof err === 'object' ? Object.values(err).join(', ') : err)).join(', ') + '<br>';
                                }
                            }
                            $('.form_error_msg').html(errorMessage);
                        } else {
                            $('.form_error_msg').text('An unknown error occurred.');
                        }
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
        var offcanvasElement = document.getElementById('offcanvasRightone');
        var offcanvas = new bootstrap.Offcanvas(offcanvasElement);
        offcanvas.show(); 
    }

    function close_offcanvas(){	
        $('.postcode_err, .city_err, .country_err, .business_address_err').text('');
        $('#multi_location_offcanvas_link').show();
        $('#check_multi_location_button').text('Validate the above records');
    }

    document.addEventListener('DOMContentLoaded', function() {
        var checkBox = document.getElementById('check_multiple_location');
        var offcanvasElement = document.getElementById('offcanvasRightone');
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
                $('#check_multi_location_button').text('Validate the above records');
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
