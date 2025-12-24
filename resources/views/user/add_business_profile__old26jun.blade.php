

<x-app-layout>
<link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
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

               $get_user_cat = App\Models\User_categories::leftJoin('ad_categories', 'user_categories.category_id', '=', 'ad_categories.id')
                  ->where('user_categories.user_id', $user->id)
                  ->select('ad_categories.category_name as category_name', 'ad_categories.id as category_id', 'user_categories.id as user_categories_id')
                  ->get();

               ?>
            <div class="card_cstm_profile">
                <div id="success_msg" class="alert" role="alert">
              
            </div>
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
                     
                     <div class="nk-wizard-head">
                        <h5>Main Profile</h5>
                     </div>
                     <div class="nk-wizard-content wizard_cstm_content">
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
                                 
                                    <input type="file" class="form-control cstm_input_files" id="pf_logo" name="pf_logo" accept="image/*"/>
                                    @if(!empty($p))@if($p->profile_logo!='')
                                    <input type="hidden" name ="hd_pf_logo" id="hd_pf_logo" value="{{ $p->profile_logo}}" />
                                    @else
                                    <input type="hidden" name ="hd_pf_logo" id="hd_pf_logo" value="" />
                                    @endif @else <input type="hidden" name ="hd_pf_logo" id="hd_pf_logo" value="" /> @endif
                                    <span id="logo-error" style="color: red;"></span>

                                   <?php 
                                    if(!empty($p) && $p->profile_logo!=''){ ?>
                                    <div style="position:relative;">
                                   <a href="<?php echo url("/destroyImage/{$p->id}");  ?>" type="text" class="close AClass">
                                      <span>&times;</span>
                                   </a>
                                   <img width="200" src="{{ url('/') }}/image/user_profile/{{ $p->profile_logo}}"/>
                                 </div>

                              <?php } ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-6 col-sm-6">
                              <div class="form-group">
							  <div class="inform-tool">
                                 <label class="form-label" for="pf_contact_name">Contact Name</label>
								  <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="This is the name that users will contact"></em>
								 </div>
								 
                                 <div class="form-control-wrap"><input type="text"  class="form-control cstm_input_form" id="pf_contact_name" value="@if(!empty($p)){{ $p->contact_name}}@endif" name="pf_contact_name" /></div>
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
                                 <div class="form-control-wrap">
                                    <input type="text" class="form-control form_control_cstm" id="insta_link" value="@if(!empty($p)){{ $p->insta_link}}@endif" name="insta_link" />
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
                                    <textarea name="description" class="form-control form-control-sm textarea_cstm_foerm " id="cf-default-textarea" placeholder="Describe your business, give us much information as you can. This is how user’s will learn about your business before booking." spellcheck="false">@if(!empty($p)){{ $p->profile_description}}@endif</textarea>
                                 </div>
                              </div>
                           </div>



                           <div class="col-md-12">
                               <div class="setps_cstm_btns">
                                  <button type="button" class="btn stepscstm step1" id="step1">Save </button>
                               </div>
                           </div>
                        </div>
                     </div>
                     <div class="nk-wizard-head">
                        <h5>Features</h5>
                     </div>

                     <div class="nk-wizard-content wizard_cstm_content">
					 	<div class="feature-heading">
                        <h5>Features</h5>
						 <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Select the features that you offer"></em>
                     </div>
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
                                 <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="facilities<?php echo $key;   ?>" name="facilities<?php echo $key;   ?>"  class="custom_checkboxs" style="" <?php echo $selected ; ?> autocomplete="off"> <span class="spantexts"><?php echo $faci->fac_name;  ?></span> <span class="checkmarks"></span> </label>
                           <?php } } }else{
                                 foreach ($facilities as $key=>$faci) {
                                   
                            ?>
                           <label class="wpbc-form-checkbox wpbc_checkbox checkboxs_wpbc" for="facilities<?php echo $key;   ?>">
                                 <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="facilities<?php echo $key;   ?>" name="facilities<?php echo $key;   ?>"  class="custom_checkboxs" style=""  autocomplete="off"> <span class="spantexts"><?php echo $faci->fac_name;  ?></span> <span class="checkmarks"></span> </label>
                           <?php } }  ?>
                           
                        </div>
                        <div class="col-md-12">
                            <div class="setps_cstm_btns">
                               <button type="button" class="btn stepscstm step2" id="step2">Save</button>
                            </div>
                        </div>
                     </div>
                     
                     
                     
                     <div class="nk-wizard-head">
                        <h5>Services & Products</h5>
                     </div>
                     <span class="services_error" style="color: red;"></span>
                     <div class="nk-wizard-content wizard_cstm_content">
					 
                        <div class="field_wrapper_falit_cat">
						<div class="">
                        <h5>Add up to 5 services/products</h5>
                     </div>
                            <?php 

                              if(!empty($p) && !empty($p->service_categories) ){
                                $cat=unserialize($p->service_categories);
                                if(!empty($cat)){
                                foreach($cat as $key=> $ca){

                                ?>
                                <div class="row gy-3 ser_name count_service">
                              <div class="col-md-6">
                                 <div class="form-group">
								 <div class="inform-tool">
                                    <label class="form-label" for="service_name">Service/Product Name</label>
									<em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What service/product are you offering?"></em>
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
                                    <div class="form-control-wrap"><input type="text"  class="form-control" id="service_name" value="<?php echo $ca['name'];  ?>" name="service_name[<?php echo $key  ?>][name]" />
                                 </div>
                                 </div>
                              </div>



                              <div class="col-lg-6 col-md-12">
                                 <div class="form-group">
								   <div class="inform-tool">
                                    <label class="form-label" for="service__cat">Category</label>
									<em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the category that the service/product fits into (e.g. Fitness for Personal Training)"></em>
									</div>
                                    
                                    <div class="form-control-wrap">
                                       <select class="form-control cstm_input_form" id="service__cat" name="service_name[<?php echo $key ?>][service__cat]">
                                          <option value="">Select</option>
                                          @foreach($get_user_cat as $category)
                                             <option <?= !empty($ca['service__cat']) && $ca['service__cat'] == $category->category_id ? 'selected' : ''; ?> value="{{$category->category_id}}">{{$category->category_name}}</option>
                                          @endforeach
                                       </select>
                                    </div>
                                 </div>
                              </div>


                              
                              <div class="col-md-12">
                                 <div class="form-group">
                                    <div class="inform-tool">
                                    <label class="form-label" for="service_name">Service/Product Description</label>
									<em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Give detail of the service/product eg. service/product length, goal, who’s it aimed at, what the user receives etc. Use key words that assist in AI searches."></em>
									</div>
                                        
                                        <div class="form-control-wrap">
                                            <textarea class="form-control cstm_input_form " name="service_name[<?php echo $key  ?>][service_desc]" id="service_name"><?= $ca['service_desc'] ?? '';  ?></textarea>
                                        </div>

                                 </div>
                              </div>





                              
                              						
					          <div class="col-lg-4 col-md-12 service__type_width">
                                 <div class="form-group">
									<div class="inform-tool">    
                                     <label class="form-label" for="service_name">Service/Product Type</label>
									<em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select how you deliver this service/product (e.g You come to me for a Gym Membership)"></em>
									</div>
                                    <div class="form-control-wrap">
                                        <select class="form-control cstm_input_form service__type" id="service_name" name="service_name[<?php echo $key  ?>][service_type]">
                                            <option value="">Select</option>
                                            <option <?= !empty($ca['service_type']) && $ca['service_type'] == 'option1' ? 'selected' : ''; ?> value="option1">I deliver online sessions</option>
                                            <option <?= !empty($ca['service_type']) && $ca['service_type'] == 'option2' ? 'selected' : ''; ?> value="option2">I travel to you </option>
                                            <option <?= !empty($ca['service_type']) && $ca['service_type'] == 'option3' ? 'selected' : ''; ?> value="option3">You travel to me </option>
                                            <option <?= !empty($ca['service_type']) && $ca['service_type'] == 'option4' ? 'selected' : ''; ?> value="option4">I send products to you </option>
                                            <!-- Add more options as needed -->
                                        </select>
                                    </div>

                                 </div>
                              </div>
                              
                              <div class="col-lg-4 col-md-6 service__dur">
                                 <div class="form-group ser_duration">
								 	<div class="inform-tool">    
                                     <label class="form-label services_class" for="service_length_<?php echo $key  ?>">Service/Product Duration</label>
									<em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the service/product?"></em>
									</div>
                                    
                                 <div class="form-control-wrap">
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
                                 <select name="service_name[<?php echo $key  ?>][minutes]" onchange="funminutes(this)" id="minutes_<?php echo $key  ?>" title="<?php echo $key  ?>">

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
                              <input type="hidden" class="form-control" id="service_cost_val_<?php echo $key  ?>" name="service_name[<?php echo $key  ?>][cost]" value="<?php echo $ca['price'];  ?>" />

                              <div class="col-lg-4 col-md-6">
                                 <div class="form-group">
								 	<div class="inform-tool">    
                                     <label class="form-label" for="service_cost">Service/Product Cost (£)</label>
									<em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How much is the service/product? £ in the left box and pennies in the right box)"></em>
									</div>
                                   
                                    <?php 
                                       // $num = number_format($ca['price'],1);
                                       // $parts = explode('.',$num);
                                       // $integerPart = $parts[0];
                                       // $decimalPart = $parts[1];

                                    ?>
                                    <div class="form-control-wrap"><input type="number" class="form-control" id="service_cost1_<?php echo $key;  ?>" name="service_name1[<?php echo $key  ?>][cost]" value="<?php echo $ca['price'];  ?>" onblur="sercost(<?php echo $key;  ?>)"/> <b>.</b> <input type="number" class="form-control" id="service_cost2_<?php echo $key  ?>" name="service_name2[<?php echo $key  ?>][cost]" onblur="sercost2(<?php echo $key  ?>)" value="<?php echo $ca['price2']  ?>" /></div>
                                 </div>
								 </div>
					<?php if($key==0){  ?>
                    <div class="cstm_AddRemove">
                    <a href="javascript:void(0);" class="add_button_cat" title="Add field">Add More <em class="icon ni ni-plus"></em></a></div>
                    <?php }else{ ?>
					    <div class="cstm-remove-btn">
                        <a href="javascript:void(0);" class="remove_button_cat"><em class="icon ni ni-trash"></em></a>
                        </div>
                    <?php } ?>
								 
								 
                              

                              
                           </div>

                            <?php }

                                }                           
                                
                                }else { ?>
                                <div class="row gy-3 ser_name count_service">
                              <div class="col-md-6">
                                 <div class="form-group">
                                        <div class="inform-tool">
										 <label class="form-label" for="service_name">Service/Product Name</label>
										 <em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What service/product are you offering?"></em></div>
                                        <div class="form-control-wrap">
                                            <input type="text" class="form-control cstm_input_form " id="service_name" name="service_name[0][name]"  />
                                            <!--<input type="checkbox" id="service_online_0" value="false" name="service_name[0][is_online]" onchange="seron(this,0)" >-->
                                        </div>

                                 </div>
                              </div>



                              <div class="col-lg-6 col-md-12">
                                 <div class="form-group">
								 <div class="inform-tool"><label class="form-label" for="service__cat">Category</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the category that the service/product fits into (e.g. Fitness for Personal Training)"></em></div>
                                    
                                    <div class="form-control-wrap">
                                       <select class="form-control cstm_input_form" id="service__cat" name="service_name[0][service__cat]">
                                          <option value="">Select</option>
                                          @foreach($get_user_cat as $category)
                                             <option value="{{$category->category_id}}">{{$category->category_name}}</option>
                                          @endforeach
                                       </select>
                                    </div>
                                 </div>
                              </div>

                              
                              <div class="col-md-12">
                                 <div class="form-group">
                                     <div class="inform-tool"><label class="form-label" for="service_name">Service/Product Description</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Give detail of the service/product eg. service/product length, goal, who’s it aimed at, what the user receives etc. Use key words that assist in AI searches."></em></div>
                                        
                                        <div class="form-control-wrap">
                                          <textarea class="form-control cstm_input_form " name="service_name[0][service_desc]" id="service_name"></textarea>

                                        </div>

                                 </div>
                              </div>



                             

                              
                              <div class="col-lg-4 col-md-12 service__type_width">
                                 <div class="form-group">
                                  <div class="inform-tool"><label class="form-label" for="service_name">Service/Product Type</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select how you deliver this service/product (e.g You come to me for a Gym Membership)"></em></div>
                                     
                                    <div class="form-control-wrap">
                                        <select class="form-control cstm_input_form service__type" id="service_name" name="service_name[0][service_type]">
                                            <option value="">Select</option>
                                            <option value="option1">I deliver online sessions</option>
                                            <option value="option2">I travel to you </option>
                                            <option value="option3">You travel to me </option>
                                            <option value="option4">I send products to you </option>
                                            <!-- Add more options as needed -->
                                        </select>
                                    </div>

                                 </div>
                              </div>
                              
                              <div class="col-lg-4 col-md-6 service__dur">
                                 <div class="form-group"> 
								 <div class="inform-tool"> <label class="form-label" for="service_length_0">Service/Product Duration</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the service/product?"></em></div>
                                    <div class="form-control-wrap">

                                    <input type="hidden" class="form-control cstm_input_form" id="service_length_0" name="service_name[0][length]" value="1"/>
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
                              <div class="col-lg-4 col-md-6">
                                 <input type="hidden" class="form-control" id="service_cost_val_0" name="service_name[0][cost]" value="0" />

                                 <div class="form-group">
								 <div class="inform-tool"> <label class="form-label" for="service_cost">Service/Product Cost (£)</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How much is the service/product? £ in the left box and pennies in the right box)"></em></div>
                                   
                                    <div class="form-control-wrap">
                                       <input type="number" class="form-control" id="service_cost1_0" name="service_name1[0][cost]" onblur="sercost('0')" /> <b>.</b> <input type="number" class="form-control" id="service_cost2_0" name="service_name2[0][cost]" onblur="sercost2('0')"/>

                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-12">
                              <div class="addcstm_busines pb-2">
                              <a href="javascript:void(0);" class="add_button_cat" title="Add field">Add More <em class="icon ni ni-plus"></em></a>
                              </div>
                              </div>
                           </div>
                           <?php } ?>

                           
                        </div>
                       
                        <div class="col-md-4">
                            <div class="setps_cstm_btns">
                               <button type="button" class="btn stepscstm step4" id="step4">Save</button>
                            </div>
                        </div>
                     </div>
                     


                     <!---->
                     
                     <div class="nk-wizard-head">
                        <h5>Opening Hours</h5>
                     </div> 

                     <div class="nk-wizard-content wizard_cstm_content">
                        <span class="startdate_error" style="color: red;"></span></br>
                        <span class="enddate_error" style="color: red;"></span></br>
                        <span class="startdate_error2" style="color: red;"></span>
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
                                                    if (in_array($day, $set_services_selected_day))
                                                 {
                                                $selected="checked='checked'";    
                                                
                                                 }else{
                                                  $selected="";
                                                 }    ?>
                                             <legend class="screen-reader-text"><span></span></legend>
                                             <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day<?php echo $key;   ?>">
                                             <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="set_services_selected_day<?php echo $key;   ?>" name="set_services_selected_day<?php echo $key;   ?>"  class="custom_checkbox" style="" <?php echo $selected ; ?> autocomplete="off"> 
                                             <span class="spantexts"><?php echo $day;  ?></span>
                                             <span class="checkmarks"></span>
                                             </label>
                                             <?php
                                                } } }else{ ?>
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
                                 <div id="timeslot_selected_id" class="ur-form-grid ur-grid-2" >
                                    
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
                                       <div style="<?php if(empty($service_timesloat['Thursday'])){  echo 'display:none';  }   ?>" id="days_div4" class="sunday_div">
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
                                       <div style="<?php if(empty($service_timesloat['Friday'])){  echo 'display:none';  }   ?>" id="days_div5" class="sunday_div">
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
                                       <div style="<?php if(empty($service_timesloat['Saturday'])){  echo 'display:none';  }   ?>" id="days_div6" class="sunday_div">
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
                                       <div style="<?php if(empty($service_timesloat['Saturday'])){  echo 'display:none';  }   ?>" id="days_div6" class="sunday_div">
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
                                       <?php }else{ ?>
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
                     <!---->


                     <!-- location display none start -->

                     
                     
                     <!-- location display none end -->
                     



                     <div class="nk-wizard-head">
                        <h5>Gallery </h5>
                     </div>
                     <span class="gallary_error" style="color: red;"></span>
                     
                     <div class="nk-wizard-content wizard_cstm_content">
                        <div class="re">
                           <p class="err_msgimg" style="color: red;"></p>
                       <p class="err_msg">
					   <div class="inform-tool"><span>Maximum upload file size is 5MB</span><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Add a minimum of 5 photos that show off your business"></em></div>
					   
					   
					   </p>
                     </div>
                        <div class="row gy-3">
                           <div class="col-md-12">
                              <div class="form-group">
                                 <!--label class="form-label" for="facilities_icon">Icon</label-->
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
                                  <button type="button" class="btn stepscstm step6" id="step6">Save</button>
                                </div> 
                           </div>  
                        </div>
                     </div>
                     
                     <div class="nk-wizard-head">
                        <h5>Information </h5>
                     </div>
                     <div class="nk-wizard-content wizard_cstm_content">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <div class="form-group">
								 <div class="inform-tool">  <label class="form-label" for="facilities_icon">How to prepare</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Tell your customer how they should get ready for your service/product including clothing, accessory, expectations. If you are a product please enter the delivery time."></em></div>
                                 <div class="form-control-wrap"><textarea  name="how_to_prepare" class="form-control form-control-sm textarea_cstm how_to_prepare" id="cf-default-textarea" placeholder="Include what to bring, what to wear, and anything else a customer should know. This information will be sent to customer who make a reservation.">@if(!empty($p)){{ $p->how_to_prepare}}@endif</textarea></div>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 
								  <div class="inform-tool">  <label class="form-label" for="facilities_icon">How to access my location</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Tell your customer how they should get to you. If you are online, type ‘I will send you video call links’. If you are a product, ignore."></em></div>
                                 <div class="form-control-wrap"><textarea  name="how_to_get_there" class="form-control form-control-sm textarea_cstm how_to_get_there" id="cf-default-textarea" placeholder="Add any notes to help customer easily find your location. This information will be sent to customer who make a reservation.">@if(!empty($p)){{ $p->how_to_get_there}}@endif</textarea></div>
                              </div>
                           </div>

                           <div class="col-md-12">
                              <div class="form-group">
							            <div class="inform-tool">
                                    <label class="form-label" for="facilities_icon">Add Search Keywords</label>
                                    <em class="card-hint icon ni ni-help-fill" data-bs-placement="right" data-toggle="tooltip" title="Add a minimum of 10 key words, these words should explain your business, these words help your business profile show up in AI search results. E.g A Personal Trainer may use – Fitness, Weight Training, Muscle Mass, Fat Loss, Exercise, HIIT, Personal Training, Cardio, Endurance etc."></em>
                                 </div>
                                 

                                 <div class="form-control-wrap searchkeywordsdiv">
                                    <div id="tags-container">
                                          @if(!empty($p))
                                             <?php
                                                $tagsString = $p->search_keyword;
                                                $tagsArray = explode(',', $tagsString);
                                                $tagsArray = array_map('trim', $tagsArray);
                                                if(!empty($tagsArray[0])){             
                                                   foreach($tagsArray as $keywords){  ?>
                                                      <div class="tag"><span>{{$keywords}}</span><button class="closebtn_cst">✖</button></div>
                                             <?php } } ?>								
                                          @endif
                                    </div>
                                 </div>
                                 <div class="cstm-input-div">
                                    <input type="text" id="tag-input" class="form-control form-control-sm cstm-in" placeholder="Type search keywords and click on Add Keyword" />
                                    <button id="add-tag-btn" class="btn btn-primary">Add Keyword</button>
                                 </div>
                                 <input type="hidden" id="id_search_keyword"  name="search_keyword" class="form-control form-control-sm search_keyword" value="@if(!empty($p)){{$p->search_keyword}}@endif"/>



                              </div>
                           </div>

                           <?php 
                           if(!empty($p) && $p->zoom_selected!=''){
                             $selected4 = "checked";
                              }else{
                                 $selected4 = "";
                              }
                           ?>


                           <!-- custom comment start -->

                             <!-- <div class="col-md-12">
                              <div class="form_labl_check">
                                 <div class="form-control-wrap"><input type="checkbox" id="zoom_selected" <?php // echo $selected4; ?> name="zoom_selected"> I work on zoom links.</div>
                              </div>
                           </div>  -->

                           <!-- custom comment end -->

                           

                           <div class="col-md-4">
                        <div class="setps_cstm_btns">
                          <button type="button" class="btn stepscstm step7" id="step7">Save</button>
                        </div> 
                           </div> 
                        </div>
                     </div>
                     <div class="nk-wizard-head">
                        <h5>Customer Terms of Use</h5>
                     </div>
                     <div class="nk-wizard-content wizard_cstm_content">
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
                           <div class="col-md-12 col-sm-12">
                              <div class="form-group">
                                 <label class="form-label" for="fw-mobile-number"></label>
                                 <div class="form-control-wrap">

                                    <!-- <textarea name="terms_title" class="form-control form-control-sm terms_title mb-3" id="cf-default-textarea" placeholder="Please add your cancellation policy and any terms and conditions that you feel appropriate" spellcheck="false">@if(!empty($p)){{ $p->terms_title}}@endif</textarea> -->

                                    <div class="custom__terms_con">
                                       <div class="cop">
                                          <h6 class="mb-2">Cooling Off Period:</h6>
                                          <span class="my-2">
                                             Customers can cancel their order free of charge and receive a full refund 
                                             <select class="cooling_off_period" name="cooling_off_period" id="cooling_off_period">
                                                <option value="">Select Hours</option>
                                                <?php
                                                   for ($i = 1; $i <= 48; $i++) {
                                                      $selected_cop = ($i == $hours_cop) ? 'selected' : '';
                                                      echo '<option value="Customers can cancel their order free of charge and receive a full refund ' . $i . ' hours after purchase." '.$selected_cop.'>' . $i . '</option>';
                                                   }
                                                ?>
                                             </select> 
                                             hours after purchase.
                                          </span>
                                       </div>
   
                                       <hr>
   
                                       <div class="cp">
                                          <h6 class="mb-2">Cancellation Policy (not applicable to products):</h6>
                                          <span>
                                             Customers can cancel their order free of charge 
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
   
                                       <div class="ref">
                                          <h6 class="mb-2">Refunds (products only):</h6>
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




                  </form>
               </div>
            </div>
      </div>
</x-app-layout>

<script type="text/javascript">
   setTimeout(() => {

      var bus_id  = $("#bus_id").val();
         var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

         $(document).on("click","#step1", function(){
            var bus_id  = $("#bus_id").val();
            if($("#hd_pf_logo").val() == ''){
                    if($('#pf_logo')[0].files.length == 0){
                        $("#logo-error").html("This field is required"); 
                        return false;
                    }else{
                        $("#logo-error").html("");
                    }
                    var file_size = $('#pf_logo')[0].files[0].size;
                    if(file_size>5000000) {
                        $("#logo-error").html("Please upload an image that is less than 5 MB in size.");
                        return false;
                    }else{
                        $("#logo-error").html("");
                    }
                }
                 var file_data = $('#pf_logo').prop('files')[0];
                 var hd_pf_logo = $("#hd_pf_logo").val();
                 var description = $(".textarea_cstm_foerm").val();
                 var pf_contact_name = $("#pf_contact_name").val();

                 var form_data = new FormData();
                 form_data.append("pf_logo",file_data );
                 form_data.append("hd_pf_logo",hd_pf_logo );
                 form_data.append("description",description );
                 form_data.append("pf_contact_name",pf_contact_name );
                 form_data.append("step", 0);
                 form_data.append("_token", CSRF_TOKEN);
                 form_data.append("bus_id", bus_id);
              
                 ajax_function(form_data, "first", 0);
         })

         $(document).on("click","#step2", function(){

            var count = $(".custom_checkboxs[type='checkbox']:checked").length;
                if(count > 0){
                    var form_data = new FormData();
                    $('.custom_checkboxs:checkbox:checked').each(function(i){
                        var facilities = $(this).attr('name');
                        form_data.append(facilities,'on' );
                    });
                 form_data.append("_token", CSRF_TOKEN);
                 form_data.append("bus_id", bus_id);
                 form_data.append("step", 1);

                 ajax_function(form_data, '' , 1);
                }else{
                    Swal.fire('Cancelled','Please select atleast one option','error')
                    return false;
                }
         })

         $(document).on("click","#step4", function(){


            var form_data = new FormData();
                var this_name = false;
                var this_type = false;
                var this_hours = false;
                var this_price = false;
                $(document).find('.ser_name').each(function(i) {
                    var ser_name = $(this).find('input[name="service_name['+i+'][name]"]').val();
                    var ser_length = $(this).find('input[name="service_name['+i+'][length]"]').val();
                    var ser_price = $(this).find('input[name="service_name1['+i+'][cost]"]').val();
                    var ser_price2 = $(this).find('input[name="service_name2['+i+'][cost]"]').val();
                    var service_desc = $(this).find('textarea[name="service_name['+i+'][service_desc]"]').val();
                    var service_type = $(this).find('select[name="service_name['+i+'][service_type]"]').val(); 
                    var service__cat = $(this).find('select[name="service_name['+i+'][service__cat]"]').val(); 
                    var service_hours = $(this).find('select[name="service_name['+i+'][hours]"]').val(); 
                    var service_minutes = $(this).find('select[name="service_name['+i+'][minutes]"]').val(); 
                    
                    if(ser_name === "" || ser_name === 0 ){
                      this_name = true;
                    }

                    if(service_type === ""){
                        this_type = true;
                    }
                    
                  //   if(service_hours === "" || service_hours === "00"){
                  //       this_hours = true;
                  //   }

                    if(service_hours === "" || service_hours === "00"){
                        if(service_minutes === "" || service_minutes === "00"){
                           this_hours = true;
                        }else{
                           this_hours = false;
                        }
                    }

                    if(ser_price === "" || ser_price === 0 ){
                        this_price = true;
                    }
                    
                    form_data.append("service_name["+i+"][name]", ser_name);
                    form_data.append("service_name["+i+"][length]", ser_length);
                    form_data.append("service_name["+i+"][cost]", ser_price);
                    form_data.append("service_name["+i+"][cost2]", ser_price2);
                    form_data.append("service_name["+i+"][service_desc]", service_desc);
                    form_data.append("service_name["+i+"][service_type]", service_type);
                    form_data.append("service_name["+i+"][service__cat]", service__cat);
                    form_data.append("service_name["+i+"][service_hours]", service_hours);
                    form_data.append("service_name["+i+"][service_minutes]", service_minutes);
                    
                })
                form_data.append("_token", CSRF_TOKEN);
                form_data.append("step", 2);
                form_data.append("bus_id", bus_id);

                if(this_name === true){
                    Swal.fire('Cancelled','Please fill service/product name','error')
                    return false;
                }
                if(this_price === true){
                    Swal.fire('Cancelled','Please fill service/product price','error')
                    return false;
                }
                if(this_type === true){
                    Swal.fire('Cancelled','Please fill service/product type','error')
                    return false;
                }
                if(this_hours === true){
                    Swal.fire('Cancelled','Please fill service/product duration','error')
                    return false;
                }
                ajax_function(form_data, '' , 2);
         })

         $(document).on("click","#step3", function(){


            var count = $(".cstmtime_slots input[type='checkbox']:checked").length;
                if(count > 0){

                    // sunday_div
                    // $(".sunday_div:visible").each(function () {
                    //     var that = $(this).find("input[type='time']").val();
                    //     console.log(that);
                    // });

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
                        Swal.fire('Cancelled','Please select start time','error')
                        return false;
                    }
                    if(end_time__){
                        Swal.fire('Cancelled','Please select end time','error')
                        return false;
                    }
                    if(isValidend){
                        Swal.fire('Cancelled','Start time must be less than end time.','error')
                        return false;
                    }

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
                                        overlap = true;break;
                                    }
                                }
                                if (overlap) {break;}
                            }
                        }
                    });
                    if (overlap) {
                        Swal.fire('Cancelled','Time overlap. Please adjust your time schedule.','error')
                        return false;
                    } 
                 

                    form_data.append("_token", CSRF_TOKEN);
                    form_data.append("step", 3);
                    form_data.append("bus_id", bus_id);
                    ajax_function(form_data, '' , 3);

                }else{
                    Swal.fire('Cancelled','Please select atleast one option','error')
                    return false;
                }
         })



      



         $(document).on("click","#step6", function(){

            
            var isValidimg = false;
                const totalImages = $("input[name*='gallery_images']")[0].files.length;
             
               var gallery_img_input = $(".gallery_img_input").val();
               if(gallery_img_input){
                    isValidimg = true;
               }else{
                    if(totalImages == 0){
                        isValidimg = false;
                    }else{
                        isValidimg = true;
                    }
               }

               if(isValidimg==false){
                Swal.fire('Cancelled','Please upload image','error')
                return false;
               }

               var form_data = new FormData();

               let images = $("input[name*='gallery_images']")[0];
               for (let i = 0; i < totalImages; i++) {
                 form_data.append('gallery_images['+i+']', images.files[i]);
               }
               form_data.append('totalImages', totalImages);

               form_data.append("_token", CSRF_TOKEN);
               form_data.append("step", 5);
               form_data.append("bus_id", bus_id);
               ajax_function(form_data, "gallery"  , 5);


         })


         $(document).on("click","#step7", function(){

            
            if($('#zoom_selected').is(':checked')){
                    var zoom_selected = $("#zoom_selected").val();
                }else{
                    var zoom_selected = '';
                }

                var how_to_prepare = $(".how_to_prepare").val();

                var search_keyword = $(".search_keyword").val();
                if(search_keyword==''){
                  Swal.fire('Cancelled','Please add some search keywords','error')
                  return false;
               }

                var how_to_get_there = $(".how_to_get_there").val();
                
                var form_data = new FormData();
                form_data.append("how_to_prepare",how_to_prepare );

                form_data.append("search_keyword",search_keyword );

                form_data.append("how_to_get_there",how_to_get_there );
                form_data.append("zoom_selected",zoom_selected );
                
                form_data.append("_token", CSRF_TOKEN);
                form_data.append("step", 6);
                form_data.append("bus_id", bus_id);



                ajax_function(form_data, '' , 6);

         })


         $(document).on("click","#step8", function(){

            var form_data = new FormData();
                var terms_title = $(".terms_title").val();

                var cooling_off_period = $(".cooling_off_period").val();

                form_data.append("terms_title",terms_title );

                form_data.append("cooling_off_period",cooling_off_period );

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


                        if(data){
                           var dataJsonResponse = JSON.parse(data);
                           if(dataJsonResponse.i_deliver_online_sessions__val != undefined){
                              // console.log('response data for i_deliver_online_sessions__val --- ', dataJsonResponse.i_deliver_online_sessions__val);
                              if(dataJsonResponse.i_deliver_online_sessions__val == 'true'){
                                 $('#i_deliver_online_sessions').val('true');
                                 $("#i_deliver_online_sessions").prop( "checked", true );
                              }else{
                                 $('#i_deliver_online_sessions').val('false');
                                 $("#i_deliver_online_sessions").prop( "checked", false );
                              }
                           }
                           if(dataJsonResponse.i_travel_to_you__val != undefined){
                              // console.log('response data for i_travel_to_you__val --- ', dataJsonResponse.i_travel_to_you__val);
                              if(dataJsonResponse.i_travel_to_you__val == 'true'){
                                 $('#i_travel_to_you').val('true');
                                 $("#i_travel_to_you").prop( "checked", true );
                              }else{
                                 $('#i_travel_to_you').val('false');
                                 $("#i_travel_to_you").prop( "checked", false );
                              }
                           }
                           if(dataJsonResponse.you_travel_to_me__val != undefined){
                              // console.log('response data for you_travel_to_me__val --- ', dataJsonResponse.you_travel_to_me__val);
                              if(dataJsonResponse.you_travel_to_me__val == 'true'){
                                 $('#you_travel_to_me').val('true');
                                 $("#you_travel_to_me").prop( "checked", true );
                              }else{
                                 $('#you_travel_to_me').val('false');
                                 $("#you_travel_to_me").prop( "checked", false );
                              }
                           }
                           if(dataJsonResponse.i_send_products_to_you__val != undefined){
                              // console.log('response data for i_send_products_to_you__val --- ', dataJsonResponse.i_send_products_to_you__val);
                              if(dataJsonResponse.i_send_products_to_you__val == 'true'){
                                 $('#i_send_products_to_you').val('true');
                                 $("#i_send_products_to_you").prop( "checked", true );
                              }else{
                                 $('#i_send_products_to_you').val('false');
                                 $("#i_send_products_to_you").prop( "checked", false );
                              }
                           }
                        }



                        if(data){
                            // setProgressBar(count_pr);
                            if(extra == "gallery"){
                                $(".gallery-img").html(data);
                                // $(".uploaded").html("");
                                // $(".image-uploader").removeClass("has-files") 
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
         console.log(current );
         // if(current == 'wizard-01-p-0'){setProgressBar(5);}


         // comment this start ====
         // if(current == 'wizard-01-p-1'){setProgressBar(22);}
         // if(current == 'wizard-01-p-2'){setProgressBar(33)}
         // if(current == 'wizard-01-p-3'){setProgressBar(44)}
         // if(current == 'wizard-01-p-4'){setProgressBar(58)}
         // if(current == 'wizard-01-p-5'){setProgressBar(70)}
         // if(current == 'wizard-01-p-6'){setProgressBar(80)}
         // if(current == 'wizard-01-p-7'){setProgressBar(89)}
         // if(current == 'wizard-01-p-8'){setProgressBar(94)}
         // comment this end ===== 


         // add comment start ===== 
         if(current == 'wizard-01-p-1'){setProgressBar(18)}
         if(current == 'wizard-01-p-2'){setProgressBar(35)}
         if(current == 'wizard-01-p-3'){setProgressBar(50)}
         if(current == 'wizard-01-p-4'){setProgressBar(68)}
         if(current == 'wizard-01-p-5'){setProgressBar(80)}
         if(current == 'wizard-01-p-6'){setProgressBar(94)}
         // add comment end  ====== 

         
      });
      

 
      $('a[href="#previous"').click(function(){
         let current = $(this).closest("div").prev().find("div[aria-hidden='false']").attr('id');
         console.log(current );
         // if(current == 'wizard-01-p-0'){setProgressBar(5)}

         // comment this start ====
         // if(current == 'wizard-01-p-1'){setProgressBar(22)}
         // if(current == 'wizard-01-p-2'){setProgressBar(33)}
         // if(current == 'wizard-01-p-3'){setProgressBar(44)}
         // if(current == 'wizard-01-p-4'){setProgressBar(58)}
         // if(current == 'wizard-01-p-5'){setProgressBar(70)}
         // if(current == 'wizard-01-p-6'){setProgressBar(80)}
         // if(current == 'wizard-01-p-7'){setProgressBar(89)}
         // if(current == 'wizard-01-p-8'){setProgressBar(94)}
         // comment this end ===== 


         // add comment start ===== 
         if(current == 'wizard-01-p-1'){setProgressBar(18)}
         if(current == 'wizard-01-p-2'){setProgressBar(35)}
         if(current == 'wizard-01-p-3'){setProgressBar(50)}
         if(current == 'wizard-01-p-4'){setProgressBar(68)}
         if(current == 'wizard-01-p-5'){setProgressBar(80)}
         if(current == 'wizard-01-p-6'){setProgressBar(94)}
         // add comment end  ====== 


         
      });


         
      
      
      if(currentStep == 0){
         var currentStep = parseInt(`{{$step}}`); 
      }else{
         var currentStep = parseInt(`{{$step}}`) + 1; 
      }
      console.log(currentStep);
      
      // comment this start ==== 

      // if(currentStep == 0){setProgressBar(5)}
      // if(currentStep == 1){setProgressBar(22)}
      // if(currentStep == 2){setProgressBar(33)}
      // if(currentStep == 3){setProgressBar(44)}
      // if(currentStep == 4){setProgressBar(58)}
      // if(currentStep == 5){setProgressBar(70)}
      // if(currentStep == 6){setProgressBar(80)}
      // if(currentStep == 7){setProgressBar(89)}
      // if(currentStep == 8){setProgressBar(94)}

      // comment this end ==== 


      // custom code start =====

      if(currentStep == 0){setProgressBar(5)}
      if(currentStep == 1){setProgressBar(18)}
      if(currentStep == 2){setProgressBar(35)}
      if(currentStep == 3){setProgressBar(50)}
      if(currentStep == 4){setProgressBar(68)}
      if(currentStep == 5){setProgressBar(80)}
      if(currentStep == 6){setProgressBar(94)}

      // custom code end =====
      
      $(function () {
         for ( var i = 0, l = currentStep; i < l; i++ ) {
            $("#wizard-01").steps("next");
         }
      });
      
         var cat_maxField = 5; 
         var cat_addButton = $('.add_button_cat'); 
         var cat_wrapper = $('.field_wrapper_falit_cat'); 
         var count_service = $('.count_service').length;
         // var z =count_service;
         $('.add_button_cat').click(function(){

            var get_parent_class_count = $(".count_service").length;
            var z = get_parent_class_count; 



           if(z < cat_maxField){ 

            var loophtml = '<div class="services_label"><label class="form-label" for="service_hours_'+z+'">Hours</label><select name="service_name['+z+'][hours]" onchange="funhours(this)" id="hours_'+z+'" title="'+z+'">'; 
            for ( var str = 0, l = 12; str <= l; str++ ) {
               str = str.toString();
               var val = str.length < 2 ? "0"+str : str;
               loophtml += '<option value="'+val+'">'+val+'</option>';
            }  
            loophtml += '</select></div> <div class="services_label"><label class="form-label" for="service_min_'+z+'">Minutes</label><select name="service_name['+z+'][minutes]" onchange="funminutes(this)" id="minutes_'+z+'" title="'+z+'">';

            for ( var str2 = 0, l2 = 59; str2 <= l2; str2++ ) {
               str2 = str2.toString();
               var val2 = str2.length < 2 ? "0"+str2 : str2;
               loophtml += '<option value="'+val2+'">'+val2+'</option>';
            }  
            loophtml += '</select></div>';

   			var cat_fieldHTML = '<div class="row gy-3 count_service ser_name relative mt-2"><div class="col-md-6"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name">Service/Product Name</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="What service/product are you offering?"></em></div><div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control required form_control_cstm" id="service_name" name="service_name['+z+'][name]" ></div></div></div>  <div class="col-lg-6 col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service__cat">Category</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select the category that the service/product fits into (e.g. Fitness for Personal Training)"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form" id="service__cat" name="service_name['+z+'][service__cat]"><option value="">Select</option>@foreach($get_user_cat as $category)<option value="{{$category->category_id}}">{{$category->category_name}}</option>@endforeach</select></div></div></div>   <div class="col-md-12"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name">Service/Product Description</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Give detail of the service/product eg. service/product length, goal, who’s it aimed at, what the user receives etc. Use key words that assist in AI searches."></em></div><div class="form-control-wrap"><textarea class="form-control cstm_input_form " id="service_name" name="service_name['+z+'][service_desc]"></textarea> </div></div></div>        <div class="col-lg-4 col-md-12 service__type_width"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_name">Service/Product Type</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="Select how you deliver this service/product (e.g You come to me for a Gym Membership)"></em></div><div class="form-control-wrap"><select class="form-control cstm_input_form service__type" id="service_name" name="service_name['+z+'][service_type]"><option value="">Select</option><option value="option1">I deliver online sessions</option><option value="option2">I travel to you </option><option value="option3">You travel to me </option><option value="option4">I send products to you </option></select></div></div></div><div class="col-lg-4 col-md-6 service__dur"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_length_'+z+'">Service Duration</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How long is the service/product?"></em></div><div class="form-control-wrap"><input type="hidden" class="form-control form_control_cstm" id="service_length_'+z+'" name="service_name['+z+'][length]" value="1">'+loophtml+'</div></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="hidden" class="form-control cstm_input_form" id="service_cost_val_'+z+'" name="service_name['+z+'][cost]" value="0"><div class="form-group"><div class="inform-tool"><label class="form-label" for="service_cost">Service/Product Cost (£)</label><em class="card-hint icon ni ni-help-fill" data-bs-placement="top" data-toggle="tooltip" title="How much is the service/product? £ in the left box and pennies in the right box)"></em></div><div class="form-control-wrap"><input type="number" class="form-control" id="service_cost1_'+z+'" name="service_name1['+z+'][cost]" onblur="sercost('+z+')"/> <b>.</b><input type="number" class="form-control" id="service_cost2_'+z+'" name="service_name2['+z+'][cost]" onblur="sercost2('+z+')" /></div></div></div></div><div class="cstm-remove-btn"><a href="javascript:void(0);" class="remove_button_cat"><em class="icon ni ni-trash"></em></a></div></div>';
			
			   $(function () {
      $('[data-toggle="tooltip"]').tooltip();
   });
   
            z++; //Increment field counter
            $(cat_wrapper).append(cat_fieldHTML); //Add field html
			   if(z>4){
               $(cat_addButton).hide();
            }
           }
       });

       $(cat_wrapper).on('click', '.remove_button_cat', function(e){
            e.preventDefault();
            $(this).closest('.count_service').remove();
            z--; 
            if(z<5){
               $(cat_addButton).show();
            }
       });

     jQuery('input[class="custom_checkbox"]:checked').each(function() {
       var inputValue = jQuery(this).attr("data-slectedday");
       jQuery("#days_div"+inputValue).show();
     });

    jQuery('input[class="custom_checkbox"]').click(function() {
        var inputValue = jQuery(this).attr("data-slectedday");
        jQuery("#days_div" + inputValue).toggle();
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
   


</script>





<script>
   $(document).ready(function() {

      $(".count_service").each(function() {
         var serviceTypeElement = $(this).find(".service__type");
         if (serviceTypeElement.val() === "option3" || serviceTypeElement.val() === "option4") {
            $(this).find(".service__dur").hide()
            $(this).find(".service__type_width").removeClass("col-lg-4").addClass("col-lg-4")
         }
      });

      $(document).on("change",".service__type",function() {
         var selectedValue = $(this).val();
         if(selectedValue == "option3" || selectedValue == "option4"){
            $(this).parents(".count_service").find(".service__dur").hide()
            var ty = $(this).parents(".count_service").find(".service__dur select")[0];
            $(ty).val("01");
            $(this).parents(".count_service").find(".service__type_width").removeClass("col-lg-4").addClass("col-lg-4")
         }else{
            $(this).parents(".count_service").find(".service__dur").show()
            $(this).parents(".count_service").find(".service__dur select").val("00")
            $(this).parents(".count_service").find(".service__type_width").removeClass("col-lg-4").addClass("col-lg-4")
         }
      });
      
   });

</script>
<script>
   //  $(document).ready(function () {
   //    const $tagsContainer = $('#tags-container');
   //    const $tagInput = $('#tag-input');
   //    const $hiddenInput = $('#id_search_keyword');

   //    $(document).on('keydown', function (event) {
   //       if (event.key === 'Enter' && $tagInput.is(':focus') && $tagInput.val().trim() === '') {
   //       event.preventDefault(); // Prevent the default behavior
   //       }
   //    });

   //    $tagInput.on('keydown', function (event) {
   //      if (event.key === 'Enter' && $tagInput.val().trim() !== '') {
   //       event.preventDefault(); // Prevent the default behavior
   //        const tagText = $tagInput.val().trim();
   //        addTag(tagText);
   //        $tagInput.val('');
   //        updateHiddenInput();
   //      }
   //    });

   //    // Close button event
   //    $tagsContainer.on('click', '.closebtn_cst', function (event) {
   //      event.stopPropagation();
   //      $(this).parent().remove();
   //      updateHiddenInput();
   //    });

   //    function addTag(text) {
   //      const $tag = $('<div class="tag"></div>')
   //        .append('<span>' + text + '</span>')
   //        .append('<button class="closebtn_cst">&#10006;</button>')
   //        .on('click', function () {
   //          $(this).remove();
   //          updateHiddenInput();
   //        });

   //      $tagsContainer.append($tag);
   //    }

   //    function updateHiddenInput() {
   //      const tagsArray = $tagsContainer.find('.tag span').map(function() {
   //        return $(this).text();
   //      }).get();
   //      $hiddenInput.val(tagsArray.join(','));
   //    }
   //  });



   $(document).ready(function () {
		const $tagsContainer = $('#tags-container');
		const $tagInput = $('#tag-input');
		const $hiddenInput = $('#id_search_keyword');
		const $addTagBtn = $('#add-tag-btn');

      $(document).on('keydown', function (event) {
			if (event.key === 'Enter' && $tagInput.is(':focus') && $tagInput.val().trim() === '') {
				event.preventDefault(); // Prevent the default behavior
			}
      });

		$tagInput.on('keydown', function (event) {
			if (event.key === 'Enter' && $tagInput.val().trim() !== '') {
				event.preventDefault();
			}
      });

		$addTagBtn.on('click', function (event) {
			event.preventDefault();
			const tagText = $tagInput.val().trim();
			if (tagText !== '') {
				addTag(tagText);
				$tagInput.val('');
				updateHiddenInput();
			}
		});

		$tagsContainer.on('click', '.closebtn_cst', function (event) {
			event.stopPropagation();
			$(this).parent().remove();
			updateHiddenInput();
		});

		function addTag(text) {
			const $tag = $('<div class="tag"></div>')
				.append('<span>' + text + '</span>')
				.append('<button class="closebtn_cst">&#10006;</button>')
				.on('click', function () {
					$(this).remove();
					updateHiddenInput();
				});
			$tagsContainer.append($tag);
		}

		function updateHiddenInput() {
			const tagsArray = $tagsContainer.find('.tag span').map(function() {
				return $(this).text();
			}).get();
			$hiddenInput.val(tagsArray.join(','));
		}
	});


  </script>





<script>
	function check__loc(checkbox){
		if(checkbox.id == 'i_deliver_online_sessions' && checkbox.value == 'false'){
			Swal.fire('Cancelled','You can not selected, because you did not pick this kind of service.','error')
			$('#i_deliver_online_sessions').prop("checked", false);
			return false;
		}
		if(checkbox.id == 'i_travel_to_you' && checkbox.value == 'false'){
			Swal.fire('Cancelled','You can not selected, because you did not pick this kind of service.','error')
			$('#i_travel_to_you').prop("checked", false);
			return false;
		}
		if(checkbox.id == 'you_travel_to_me' && checkbox.value == 'false'){
			Swal.fire('Cancelled','You can not selected, because you did not pick this kind of service.','error')
			$('#you_travel_to_me').prop("checked", false);
			return false;
		}
		if(checkbox.id == 'i_send_products_to_you' && checkbox.value == 'false'){
			Swal.fire('Cancelled','You can not selected, because you did not pick this kind of service.','error')
			$('#i_send_products_to_you').prop("checked", false);
			return false;
		}


		if(checkbox.id == 'i_deliver_online_sessions' && checkbox.value == 'true'){
			Swal.fire('Cancelled','You cannot deselect it since you have already chosen this type of service.','error')
			$('#i_deliver_online_sessions').prop("checked", true);
			return false;
		}
		if(checkbox.id == 'i_travel_to_you' && checkbox.value == 'true'){
			Swal.fire('Cancelled','You cannot deselect it since you have already chosen this type of service.','error')
			$('#i_travel_to_you').prop("checked", true);
			return false;
		}
		if(checkbox.id == 'you_travel_to_me' && checkbox.value == 'true'){
			Swal.fire('Cancelled','You cannot deselect it since you have already chosen this type of service.','error')
			$('#you_travel_to_me').prop("checked", true);
			return false;
		}
		if(checkbox.id == 'i_send_products_to_you' && checkbox.value == 'true'){
			Swal.fire('Cancelled','You cannot deselect it since you have already chosen this type of service.','error')
			$('#i_send_products_to_you').prop("checked", true);
			return false;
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
<!-- custom code end -->

 
<style type="text/css">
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

@media only screen and (max-width: 600px) {
	.cstm-in {
    	width: 100% ;
	}
	.cstm-input-div{
		justify-content: center;
	}
}
</style>