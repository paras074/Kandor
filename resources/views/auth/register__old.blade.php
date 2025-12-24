<x-guest-layout>
<div class="register_dashform reg_service_dashform">
<div class="form_bg_sec"></div>
	<div class="user_dashcstm_inner">
		<div class="container">
			<div class="row">
			<!--div class="col-xxl-4 col-xl-5 col-lg-6 col-md-6 d-none d-md-block d-lg-block d-xl-block d-xxl-block bg-color-15 pad-0 none-992 bg-img"></div-->
			<div class="offset-xxl-2 col-xxl-8 offset-xl-2 col-xl-8 offset-lg-1 col-lg-10 col-md-12 pad-0 form-info">
				<div class="login-box"> 
				<div class="form_section_cstm align-self-center">
					<x-auth-card>
						<x-slot name="logo">
							<div class="login-triangle"></div>
							<div class="admin_logos">
								<a href="/">
									<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
								</a>
								  
							</div>
						</x-slot>
						<?php session_start();
						$firstname = "";
						$email = "";
						$business_category= '';
						$cnt= '';
						if(isset($_SESSION['partnerinfo'])){
							$firstname = $_SESSION['partnerinfo']['firstname'];
							$email = $_SESSION['partnerinfo']['email'];
							$business_category = $_SESSION['partnerinfo']['business_category'];
							$cnt = $_SESSION['partnerinfo']['country'];
						}
						?>
						<!-- Validation Errors -->
						<x-auth-validation-errors class="mb-4" :errors="$errors" />

						<form class="regstform_cstms" enctype="multipart/form-data" method="POST" action="{{ route('register') }}">
							@csrf
							<div class="form_admin_inr pt-2 pb-10">
							<div class="admin_logos" style="width:100%;">
								<a class="cstm_form_logo" href="/">
									<x-application-logo class="w-20 h-20 fill-current text-gray-500" />
									<h2 class="logotitles d-none">Kandor</h2> 
									<img class="logos_login" src="../assets/img/corporate-logo.webp" alt="Icon"/>
								</a> 
								<h3 class="formtitles">Partner Registration</h3>
							</div>
							<!-- Name -->
							<div class="name_fileds">
								<div class="col_lablest">
									<x-label class="form_label_Cstm" for="name" :value="__('Name')" />
								</div>
								<div class="w-full">
								<div class="row">
									<div class="col-lg-6">
										<div class="mt-4">
											<input id="firstname" class="block mt-1 w-full form_control_cstm @error('firstname') is-invalid @enderror" type="text" placeholder="First Name" name="firstname" value="@if($firstname){{$firstname}}@else{{ old('firstname') }}@endif"  autofocus />
										</div>
									</div>
									<div class="col-lg-6">
										<div class="mt-4">
											<input id="lastname" class="block mt-1 w-full form_control_cstm @error('lastname') is-invalid @enderror" type="text" placeholder="Last Name" name="lastname" value="{{ old('lastname') }}"  autofocus />
										 </div>
									 </div>
								 </div>
								 </div>
							</div>

							<!-- Email Address -->
							<div class="mt-4">
								<x-label class="form_label_Cstm" for="email" :value="__('Email')" />

								<input id="email" class="block mt-1 w-full form_control_cstm @error('email') is-invalid @enderror" placeholder="Email" type="email" name="email" value="@if($email){{$email}}@else{{ old('email') }}@endif"  />
							</div>

							<!-- Password -->
							<div class="mt-4 relative">
								<x-label class="form_label_Cstm" for="password" :value="__('Password')" />
									
								<input id="password" placeholder="Password" class="block mt-1 w-full form_control_cstm @error('password') is-invalid @enderror"
												type="password"
												name="password" value="{{ old('password') }}"
												 autocomplete="new-password" />
								<i class="fa fa-eye errspan" onclick="eyeFunction()"></i>
							</div>

							<!-- Confirm Password -->
							<div class="mt-4">
								<x-label class="form_label_Cstm" for="password_confirmation" :value="__('Confirm Password')" />

								<input id="password_confirmation" placeholder="Confirm Password" class="block mt-1 w-full form_control_cstm @error('password_confirmation') is-invalid @enderror"
												type="password"
												name="password_confirmation"  />
												<i class="fa fa-eye errspan" onclick="eyePwdFunction()"></i>
							</div>

							  
							  <input id="userrole1" type="hidden" value="sprovider" name="userrole">

							 <div class="mt-4">
							   
								  <label class="form_label_Cstm" for="phone-no-1">Business Phone</label>
								  
									<input type="number" name="business_phone_number" placeholder="Phone" class="block mt-1 w-full form_control_cstm @error('business_phone_number') is-invalid @enderror" value="{{ old('business_phone_number') }}" />
								 
								
							  </div>

							  <div class="mt-4">
							   
								  <label class="form_label_Cstm" for="phone-no-1">Business Name</label>
								  
									<input type="text" name="business_name" placeholder="Business Name" class="block mt-1 w-full form_control_cstm @error('business_name') is-invalid @enderror" value="{{ old('business_name') }}">
								 
								
							  </div>

							<div class="row">
							
							  <div class="col-lg-6">
								<div class="form_groups mt-4">
								  <label class="form_label_Cstm" for="phone-no-1">Categories</label>
								  <div class="form-control-wrap">
									<select class="block mt-1 forms_control" id="business_category" name="business_category[]" multiple="multiple">
										 @foreach($categories as $category)
										<option <?php if($category->id == $business_category){ echo "selected";}?> value="{{$category->id}}">{{$category->category_name}}</option>
										  @endforeach   
									</select>
								  </div>
								</div>
							  </div>

							  <div class="col-lg-6">
								<div class="form_groups mt-4">
								  <label class="form_label_Cstm" for="phone-no-1">Services</label>
								  <div class="form-control-wrap" id="multi_services" disabled="true">
									<select class="block mt-1 forms_control" id="business_service" name="business_service[]" multiple="multiple">
										 @foreach($services as $service)
										<option value="{{$service->id}}">{{$service->service_name}}</option>
										  @endforeach   
									</select>
								  </div>
								</div>
							  </div>
							  </div>
							<div class="mt-4">
								<x-label class="form_label_Cstm" for="Postcode" :value="__('Postcode')" />
							  <input type="text" id="Postcode" class="form_control_cstm block mt-1 w-full @error('postcode') is-invalid @enderror" placeholder="Businesses Postcode" value="{{ old('postcode') }}" name="postcode"  /> 
							</div>
							<div class="mt-4">
								<x-label class="form_label_Cstm" for="address" :value="__('Businesses Address Line 1')" />
							  <textarea id="address" class="block mt-1 w-full form_textarea_cstm @error('business_address') is-invalid @enderror" placeholder="Businesses Address Line 1" name="business_address" >{{ old('business_address') }}</textarea>
							</div>

							<div class="mt-4">
								<x-label class="form_label_Cstm" for="address_line2" :value="__('Businesses Address Line 2')" />
							  <textarea id="address_line2" class="block mt-1 w-full form_textarea_cstm" placeholder="Businesses Address Line 2"  name="business_address_line2"  >{{ old('business_address_line2') }}</textarea>
							</div>

							<div class="mt-4">
								<x-label class="form_label_Cstm" for="city" :value="__('City')" />
							  <input type="text" id="city" class="form_control_cstm block mt-1 w-full @error('city') is-invalid @enderror" value="{{ old('city') }}" placeholder="City"  name="city"  /> 
							</div>

							

							<div class="mt-4">
								<x-label class="form_label_Cstm" for="country" :value="__('	Country')" />
								<select class="block mt-1 w-full forms_control @error('country') is-invalid @enderror" name="country" id="country">
									<option selected>Country</option>
									@foreach($countries as $country)
										<option <?php if($country->name == $cnt){ echo "selected";}?> value="{{$country->name}}">{{$country->name}}</option>
									@endforeach   
								</select>
							</div>

							<div class="mt-4">
								<x-label class="form_label_Cstm" for="website" :value="__('Website')" />
							  <input type="text" id="website" class="form_control_cstm block mt-1 w-full" placeholder="Website"  name="website" value="{{ old('website') }}" /> 
							</div>
							<div class="mt-4">
								<x-label class="form_label_Cstm" for="instagram" :value="__('Instagram')" />
							  <input type="text" id="instagram" class="form_control_cstm block mt-1 w-full" placeholder="Instagram"  name="instagram" value="{{ old('instagram') }}" /> 
							</div>
				
						
							</div>
							<div class="items-center justify-between heigth_btncstn">
								<x-button class="loginsbmt_btns mb-4">
									{{ __('Register') }}
								</x-button>
								
								<span class="cstmst_reg">Already a member? <a class="alredy_registr register_btnsd text-sm" href="{{ route('sp_login') }}">
									{{ __('Already registered?') }}
								</a> </span>
							</div>
						</form>
					</x-auth-card>
					<div class="social_list px-6 pb-4">
						<a href="#">
							<i class="fa fa-facebook"></i>
						</a>
						<a href="#">
							<i class="fa fa-twitter"></i>
						</a>
						<a href="#">
							<i class="fa fa-linkedin"></i>
						</a>
					</div>
				</div>
				</div>
			</div>
		</div>
		</div>
	</div>
</div> 
</x-guest-layout>
 <script
      src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}&callback=initAutocomplete&libraries=places&v=weekly"
      defer
    ></script>
<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.css">
<!-- Include plugin -->
<script src="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.js"></script>

<script type="text/javascript">
	function eyeFunction() {
	  var x = document.getElementById("password");
	  if (x.type === "password") {
	    x.type = "text";
	  } else {
	    x.type = "password";
	  }
	}

	function eyePwdFunction() {
	  var x = document.getElementById("password_confirmation");
	  if (x.type === "password") {
	    x.type = "text";
	  } else {
	    x.type = "password";
	  }
	}

	$("#business_category").multipleSelect({
			  	placeholder: "Select Category",	 
	        	filter:true,
	    });

	$(function(){
	    $('select#business_category').change(function(){ 
			var categorySelect = $(this).val();
	        if(categorySelect.length > 0){
		       	$("#business_service").multipleSelect({
				  	placeholder: "Select Service",	 
		        	filter:true,
		    	});
		    	$("#business_service").multipleSelect('enable');
	        }else{
	        	$("#business_service").multipleSelect('uncheckAll');
				$("#business_service").multipleSelect('disable');
	        }
	        var form_data = new FormData();
            form_data.append("category",categorySelect );
            form_data.append("_token", '{{ csrf_token() }}');
            $.ajax({        
                url:"{{ url('get_categories') }}",
                type: "POST",
                data: form_data,    
                contentType: false,
                cache: false,
                processData: false,   
                success:function(data)
                {   
                    $('#business_service').html(data)
                   	$("#business_service").multipleSelect('refresh');
				}
            });
            
	    });
	})

	var business_category = '{{$business_category}}';
	if(business_category){
		$("#business_service").multipleSelect({
			  	placeholder: "Select Service",	 
	        	filter:true,
	    });	
	}else{
		$("#business_service").multipleSelect({
			  placeholder: "Select Service",	 
	        filter:true,
	    });
	    $("#business_service").multipleSelect('disable');
	}
</script>
<script type="text/javascript">
    let autocomplete;
    let address1Field;
    let address1Field2;

    function initAutocomplete() {
      	address1Field = document.querySelector("#Postcode");
      	address1Field2 = document.querySelector("#address");
      	autocomplete = new google.maps.places.Autocomplete(address1Field, {
        	fields: ["address_components", "geometry"],
        	types: ["address"],
      	});
      	address1Field2.focus();
     	autocomplete.addListener("place_changed", fillInAddress);
    }

    function fillInAddress() {
       	const place = autocomplete.getPlace();
       	let address1 = "";
       	let postcode = "";
       	let address2 = `${place.address_components[0].long_name}`;;
		for (const component of place.address_components) {
        	const componentType = component.types[0];
        	address1 = `${component.long_name} ${address1}`;
        	switch (componentType) {
			      case "street_number": {
			        address1 = `${component.long_name} ${address1}`;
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
			      case "postal_code_suffix": {
			        postcode = `${postcode}-${component.long_name}`;
			        break;
			      }
			      case "locality":
			        document.querySelector("#city").value = component.long_name;
			        break;
			      case "country":
			        document.querySelector("#country").value = component.long_name;
			        break;
			    }
		}
		address1Field2.value = address1;
		address1Field.value = postcode;
    }
    window.initAutocomplete = initAutocomplete;

</script>

<style>
   .errspan {
        float: right;
        margin-right: 15px;
        margin-top: -34px;
        position: relative;
        z-index: 2;
    }
	.ms-choice{
		max-width:100% !important;
		width: 100% !important;
	}
	.ms-parent.block.mt-1.forms_control {
    width: 100% !important;
}
	input.is-invalid {
    border-color: #dc3545; /* Red border color */
	}

	button.ms-choice {
		line-height: 36px !important;
	    border: none !important;
	}
	span.placeholder {
		cursor: inherit;
	    color: #000000 !important;
	}
	.ms-choice > div{
	    top: 5px !important;
	    right: 7px !important;
	    width: 19px !important;
	    height: 25px !important;
	}
	.ms-drop ul li span {
    margin-left: 4px;
}

	@media (min-width: 576px){
	.modal-dialog {
	    max-width: 935px;
	    margin: 1.75rem auto;
		}}.showw{display:none}
</style>