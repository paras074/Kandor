<x-app-layout>
<div class="updateprofile_main">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Profile ') }}
        </h2>
    </x-slot>

<div class="profile_update_sect">
<div class="container">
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
  @if(session()->get('error'))
  <div class="alert alert-danger" role="alert">
    <strong>Error: </strong>{{session()->get('error')}}
  </div>
  @endif
  <?php
  $p=Auth::user();
 
  
  $documention['document']=unserialize($p->business_documention);
  $documention['signature']=$p->signature;


  ?>
    <div class="py-4">
    <div class="cstm_BG_boxs">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="cstm_cards mb-2 p-0">
                <div class="card-header header_card border_bottom pb-4 mb-3">
				<h3 class="dasbord_titles">{{Auth::user()->name}}'s Profile</h3>
				</div>
                
                <div class="card_body_cstm"> 
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if($message = Session::get('success'))
                      <div class="alert alert-success">
                   <p>{{$message}}</p>
                      </div> 
                   @endif
                    <form enctype="multipart/form-data" action="{{route('profileupdate')}}" method="POST">
                    @csrf
                       
                        <div class="form-group">
                           <label class="forms_label_E" for="email"><strong>Email:</strong></label>
                           <input type="text" class="form-control form_cstm_contrl" id ="email" value="{{Auth::user()->email}}" name="email" readonly>
                       </div>
					   @csrf

            <!-- Name -->
            <div class="row"> 
                <x-label for="name" class="labelname" :value="__('Name')" />
				<input type="hidden" value="{{Auth::user()->id}}" name="user_id" id="user__id"  />
              <div class="col-lg-6">
                  <div class="form-group">
                 <x-input id="firstname" class="block mt-1 w-100 form_control_cstm " type="text" placeholder="First Name" name="firstname" value="{{Auth::user()->firstname}}" required autofocus />
				 </div>
				</div>
				<div class="col-lg-6">
				 <div class="form-group">
				 <x-input id="lastname" class="block mt-1 w-100 form_control_cstm " type="text" placeholder="Last Name" name="lastname" value="{{Auth::user()->lastname}}" required autofocus />
				 </div>
			 </div>
            </div>


             <div class="row">               
            <div class="col-lg-6">
                <div class="form-group">
                  <label class="forms_label" for="phone-no-1">Business Name</label>
                  <div class="form-control-wrap">
                    <input type="text" name="business_name" value="{{ Auth::user()->business_name }}" class="block mt-1 w-100 form_control_cstm" id="">
                  </div>
                </div>
              </div>
                            
                 <div class="col-lg-6">
                <div class="form-group">
                  <label class="forms_label" for="phone-no-1">Business Phone</label>
                  <div class="form-control-wrap">
                    <input type="text" name="business_phone_number" value="{{ Auth::user()->business_phone_number }}" class="block mt-1 w-100 form_control_cstm" id="">
                  </div>
                </div>
              </div>
			  </div>
                <div class="row">

                <div class="col-lg-3">
                    <div class="form_groups w-100">
                      <label class="forms_label" for="business_company_category">Company Categories</label>
                      <div class="form-control-wrap">

                        <?php
                            // get the business company category
                            $business_company_category = [];
                            $business_company_category_comma = \App\Models\User::where('id', Auth::user()->id)->select('business_company_category')->first();
                            if ($business_company_category_comma && $business_company_category_comma->business_company_category) {
                              $business_company_category = explode(',', $business_company_category_comma->business_company_category);
                            }
                        ?>

                        <select class="block form_control_select" id="business_company_category" name="business_company_category[]" multiple="multiple">
                            <option class="<?php echo in_array('movement', $business_company_category) ? 'unselectable' : ''; ?>" value="movement" {{ in_array('movement', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Movement</option>
                            <option class="<?php echo in_array('mind', $business_company_category) ? 'unselectable' : ''; ?>" value="mind" {{ in_array('mind', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Mind</option>
                            <option class="<?php echo in_array('leisure', $business_company_category) ? 'unselectable' : ''; ?>" value="leisure" {{ in_array('leisure', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Leisure</option>
                            <option class="<?php echo in_array('learning', $business_company_category) ? 'unselectable' : ''; ?>" value="learning" {{ in_array('learning', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Learning</option>
                            <option class="<?php echo in_array('health', $business_company_category) ? 'unselectable' : ''; ?>" value="health" {{ in_array('health', old('business_company_category', $business_company_category)) ? 'selected' : '' }}>Health</option>
                        </select>

                      </div>
                    </div>
                </div>


                    <div class="col-lg-3">
                        <div class="form-group">
                            <label class="forms_label" for="phone-no-2">Categories</label>
                            <div class="form-control-wrap">
                            <select class="form_control_select" id="business_category" name="business_category[]" multiple="multiple">
                                 @foreach($categories as $key=>$category)
                                  <?php
                                  $business_category= '';

                                    $usercategory = \App\Models\User_categories::where('user_id',Auth::user()->id)->get();
                                        $cat_array = array();
                                        if(!empty($usercategory)){
                                            $business_category= 'true';

                                            foreach($usercategory as $uc){

                                                if($uc->category_id == $category->id){
                                                    $cat_array[] = $category->id;
                                                }
                                            }
                                        }
                                   
                                        $unselectable = in_array($category->id, $unique_get__cat_id_1) ? 'unselectable' : '';
                                   
                                    ?>
                                    <option class="{{ $unselectable }}" <?php if(!empty($cat_array)){if($cat_array[0] == $category->id){ echo "selected";}}?> value="{{$category->id}}" >{{$category->category_name}}</option>
                                @endforeach   
                            </select> 
                            </div>
                        </div>
                    </div>


				<div class="col-lg-6">
					<div class="form-group">
                  <label class="forms_label" for="phone-no-1">Services</label>
                  <div class="form-control-wrap">
                    <select class="form_control_select" id="business_service" name="business_service[]" multiple="multiple">
                        
                        @foreach($services as $service)

                        <?php
                            $userservice = \App\Models\User_services::where('user_id',Auth::user()->id)->get();
                                $ser_array = array();
                                if(!empty($userservice)){
                                    foreach($userservice as $us){

                                        if($us->service_id == $service->id){
                                            $ser_array[] = $service->id;
                                        }
                                    }
                                }
                             
                           
                            ?>


						  <option  value="{{$service->id}}" <?php if(!empty($ser_array)){if($ser_array[0] == $service->id){ echo "selected";}}?> >{{$service->service_name}}</option>
						  @endforeach   
					</select> 
                  </div>
                </div>
				</div>
                            
                 
			  </div>

              <div class="col-lg-12">
                <div class="form-group">
                  <label class="forms_label" for="phone-no-1">Postcode</label>
                  <div class="form-control-wrap">
                 
                      <input type="text" id="Postcode" class="form-control form_control_cstm" name="postcode" value="{{ Auth::user()->postcode }}" />
                    
                  </div>
                </div>
              </div>  
				<div class="col-lg-12">
					<div class="form-group">
					  <label class="forms_label" for="phone-no-1">Business Address</label>
					  <div class="form-control-wrap">
					 
						  <textarea class="form-control textarea_cstm" id="address" name="business_address">{{ Auth::user()->business_address }}</textarea>
						
					  </div>
					</div> 
              </div>

              <div class="col-lg-12">
                    <div class="form-group">
                      <label class="forms_label" for="phone-no-1">Business Address Line 2</label>
                      <div class="form-control-wrap">
                     
                          <textarea class="form-control textarea_cstm" name="business_address_line2">{{ Auth::user()->business_address2 }}</textarea>
                        
                      </div>
                    </div> 
              </div>              

			  <div class="row">               
            <div class="col-lg-6">
                <div class="form-group">
                  <label class="forms_label" for="phone-no-1">City</label>
                  <div class="form-control-wrap">
                    <input type="text" name="city" value="{{ Auth::user()->city }}" class="block mt-1 w-100 form_control_cstm" id="city">
                  </div>
                </div>
              </div>
                            
                 <div class="col-lg-6">
                <div class="form-group">
                  <label class="forms_label" for="phone-no-1">Country</label>
                  <div class="form-control-wrap">
                    <select class="form_control_select block mt-1 w-100 form_control_cstm" name="country" id="country">
                        <option selected>Select Country</option>
                         @foreach($countries as $country)
                        <option  <?php if($country->name == Auth::user()->country){ echo "selected";}?> value="{{$country->name}}">{{$country->name}}</option>
                          @endforeach   
                    </select> 


                  </div>
                </div>
              </div>
              </div>

              <div class="row">               
            <div class="col-lg-6">
                <div class="form-group">
                  <label class="forms_label" for="phone-no-1">Website</label>
                  <div class="form-control-wrap">
                    <input type="text" name="website" value="{{ Auth::user()->website }}" class="block mt-1 w-100 form_control_cstm" id="">
                  </div>
                </div>
              </div>
                            
                 <div class="col-lg-6">
                <div class="form-group">
                  <label class="forms_label" for="phone-no-1">Instagram</label>
                  <div class="form-control-wrap">
                    <input type="text" name="instagram" value="{{ Auth::user()->instagram }}" class="block mt-1 w-100 form_control_cstm" id="">
                  </div>
                </div>
              </div>
              </div>


			
		  
            <!-- Email Address -->
            <!--div class="mt-4">
                <x-label for="email" :value="__('Email')" />

                <x-input id="email" class="block mt-1 w-full"  type="email" name="email" value="{{Auth::user()->email}}" required />
            </div>-->


            <div class="flex items-center justify-end mt-4">
              

                <x-button class="ml-4 update_profile_cstm">
                    {{ __('Update Profile') }}
                </x-button>
            </div>
                        <!--button class="btn btn-primary" type="submit"></button-->
                   </form>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
</div>
</div>
</div>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

    </x-app-layout>

<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.css">
<!-- Include plugin -->
<script src="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.js"></script>


<script
      src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_COMMON_API_KEY') }}&callback=initAutocomplete&libraries=places&v=weekly"
      defer
    ></script>

<script>

$("#business_company_category").multipleSelect({
                placeholder: "Select Business Category",  
                filter:true,
        });

    $("#business_category").multipleSelect({
                placeholder: "Select Category",  
                filter:true,
        });

    $(function(){
        $('select#business_category').change(function(){ 
            var categorySelect = $(this).val();
            var user_id = $('#user__id').val();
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
            form_data.append("user_id",user_id );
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


    // $(function(){
    //     $('select#business_category').change(function(){ 
    //         var categorySelect = $(this).val();
    //         if(categorySelect.length > 0){
    //             $("#business_service").multipleSelect({
    //                 placeholder: "Select Service",   
    //                 filter:true,
    //             });
    //             $("#business_service").multipleSelect('enable');
    //         }else{
    //             $("#business_service").multipleSelect('uncheckAll');
    //             $("#business_service").multipleSelect('disable');
    //         }
    //     });
    // })

    var business_category = '{{$business_category}}';
    if(business_category == 'true'){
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

    function img_upoad(id){
    	
    	jQuery('#doc'+id).hide();
    	jQuery('#input'+id).show();
    	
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
        	// types: ["address"],
        	types: ["geocode"],
      	});
    //   	address1Field2.focus();
     	autocomplete.addListener("place_changed", fillInAddress);
    }

    function fillInAddress() {
       	const place = autocomplete.getPlace();
		// console.log('place', place);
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
				  case "postal_code_prefix": {
					postcode = `${postcode}-${component.long_name}`;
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
.ms-parent.form_control_select {
    width: 100% !important;
}
.ms-choice > div {
    top: 14px;
    right: 0;
    width: 25px;
    height: 25px;
}
.ms-drop li label span {
    margin-left: 7px;
}
.ms-choice > span.placeholder {
    background: none;
    color: #000;
}
.ms-choice > span {
    top: 14px;
}
button.ms-choice {
    height: 55px;
}

.unselectable {
    pointer-events: none;
    color: #999;
}
</style>


