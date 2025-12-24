<x-app-layout>
   <div class="addbusiness_Main">
      <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Profile ') }}
         </h2>
      </x-slot>
      <div class="business_section_tabs">
         <div class="container-fluid">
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
               	$step = 1;
               }
               ?>
            <div class="card_cstm_profile">
            	<div class="alert alert-success save_exit" role="alert" style="display: none;">
               <strong>Success: </strong>Profile saved.
            </div>

            <div id="progress-bar-container">
              <div id="progress-bar">11%</div>
            </div>


           <!--  <div id="progressBar">
              <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
            </div> -->
            <div id="success_msg" class="alert" role="alert">
              
            </div>

               <div class="profile_card_inner">
                  <form action="{{route('business_profile')}}" enctype="multipart/form-data" method="POST" id="wizard-01" class="tablist_forms">
                     @csrf

                       <h5 class="nk-wizard-head">Main Profile</h5> 
                     
                    <fieldset>
                      <div class="nk-wizard-content wizard_cstm_content">
                        <div class="row gy-3">
                           <div class="col-md-6 col-sm-6">
                              <div class="form-group">
                                 <label class="form-label" for="pf_business_name">Business Name</label>
                                 <div class="form-control-wrap"><input type="text"  class="form-control cstm_input_form" id="pf_business_name" value="{{$user->business_name}}" name="pf_business_name" readonly /></div>
                              </div>
                           </div>
                           <div class="col-md-6 col-sm-6">
                              <div class="form-group">
                                 <label class="form-label" for="pf_logo">Logo</label>
                                 <div class="form-control-wrap">
                                    <?php 
                                    if(!empty($p) && $p->profile_logo!=''){
                                        $required = "";
                                    }else{
                                        $required = "required";
                                    }
                                    ?>
                                    <input type="file" data-msg="Required" class="form-control cstm_input_files <?php echo $required; ?>" id="pf_logo" name="pf_logo" <?php echo $required; ?>/>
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
                                 <label class="form-label" for="pf_contact_name">Contact Name</label>
                                 <div class="form-control-wrap"><input type="text"  class="form-control cstm_input_form" id="pf_contact_name" value="@if(!empty($p)){{ $p->contact_name}}@endif" name="pf_contact_name" /></div>
                              </div>
                           </div>
                           <div class="col-md-6 col-sm-6">
                              <div class="form-group">
                                 <label class="form-label" for="fw-mobile-number">Description</label>
                                 <div class="form-control-wrap"><textarea name="description" class="form-control form-control-sm textarea_cstm_foerm " id="cf-default-textarea" placeholder="Describe your business, give us much information as you can. This is how user’s will learn about your business before booking." spellcheck="false">@if(!empty($p)){{ $p->profile_description}}@endif</textarea></div>
                              </div>
                           </div>
                           <div class="col-md-12">
                               <div class="setps_cstm_btns">
                                  <button type="button" class="btn stepscstm step1" id="step1">Save & Exit</button>
                               </div>
                           </div>
                        </div>
                     </div>
  </fieldset>
  <h5>Features</h5>
  <fieldset>
    <div class="nk-wizard-content wizard_cstm_content">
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
  </fieldset>
  
  <h5>Opening Hours</h5>
  <fieldset>
   <span class="startdate_error" style="color: red;"></span>
    <div class="nk-wizard-content wizard_cstm_content">
                        <div class="row gy-2">
                           <div class="panel-body">
                              <div class="ur-form-row">
                                 <div id="unavailable_days" class="ur-form-grid ur-grid-1" >
                                    <div class="ur-field-item tablist_filed_item">
                                       <div class="form-row validate-required user-registration-validated" id="">
                                          <label for="user_login" class="ur-label_lblcstm">Available week days <abbr class="required" title="required">*</abbr></label>
                                          <div class="cstmtime_slots">
                                             <?php
                                            
                                                if(!empty($p) && !empty(unserialize($p->set_services_selected_day)) ){

                                                 $set_services_selected_day=unserialize($p->set_services_selected_day);
                                                  
                                                 $service_timesloat=unserialize($p->service_timesloat);
                                                
                                                
                                                               $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

                                                               if(!empty($set_services_selected_day)){
                                                foreach ($days as $key=>$day) {
                                                   $selected="";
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
                                          </div>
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
                                                   <input type="time" class="check_valid" value="<?php echo $sun['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Sunday][]">
                                                   - 
                                                   <input type="time" value="<?php echo $sun['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Sunday][]">   <a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a></br>
                                                   <?php  } }else{ ?>
                                                   <input type="time" class="check_valid"   id="appt_timesloat" name="start_srv_timesloat[Sunday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Sunday][]" >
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
                                                   <input type="time" class="check_valid" value="<?php echo $mon['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Monday][]" >
                                                   - 
                                                   <input type="time" value="<?php echo $mon['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]" >   <a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a></br>
                                                   <?php  } }else{ ?>
                                                   <input type="time" class="check_valid"   id="appt_timesloat" name="start_srv_timesloat[Monday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]" >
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
                                                   <input type="time" class="check_valid" value="<?php echo $tue['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]">
                                                   - 
                                                   <input type="time" value="<?php echo $tue['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]" >  <a href="#" class="remove_field_tue"><em class="icon ni ni-trash"></em></a>   </br>
                                                   <?php  } }else{ ?>
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]" >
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
                                                   <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $wed['start_time'];  ?>" name="start_srv_timesloat[Wednesday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" value="<?php echo $wed['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]" >    <a href="#" class="remove_field_wed"><em class="icon ni ni-trash"></em></a></br>
                                                   <?php  } }else{ ?>
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]" >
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
                                                   <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $thu['start_time'];  ?>" name="start_srv_timesloat[Thursday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" value="<?php echo $thu['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Thursday][]" ><a href="#" class="remove_field_thu"><em class="icon ni ni-trash"></em></a></br>
                                                   <?php  } }else{ ?>
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Thursday][]">
                                                   - 
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Thursday][]" >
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
                                                   <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $fri['start_time'];  ?>" name="start_srv_timesloat[Friday][]">
                                                   - 
                                                   <input type="time" class="check_valid" value="<?php echo $fri['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Friday][]" ><a href="#" class="remove_field_fri"><em class="icon ni ni-trash"></em></a></br>
                                                   <?php  } }else{ ?>
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Friday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Friday][]" >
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
                                                   <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $sat['start_time'];  ?>" name="start_srv_timesloat[Saturday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" value="<?php echo $sat['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Saturday][]" > <a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a></br>
                                                   <?php  } }else{ ?>
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Saturday][]">
                                                   - 
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Saturday][]">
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
                                                   <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $sat['start_time'];  ?>" name="start_srv_timesloat[Saturday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" value="<?php echo $sat['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Saturday][]" > <a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a></br>
                                                   <?php  } }else{ ?>
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Saturday][]" >
                                                   - 
                                                   <input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Saturday][]">
                                                   <?php } ?>                                   
                                                   <button class="add_field_button_sat"><em class="icon ni ni-plus"></em></button>                      
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <?php }else{ ?>
                                       <div id="days_div0" class="sunday_div">
                                          <label>Sunday</label>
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
                                          <label>Monday</label>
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
                                          <label>Tuesday</label>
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
                                          <label>Wednesday</label>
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
                                          <label>Thursday</label>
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
                                          <label>Friday</label>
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
                                          <label>Saturday</label>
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
                  </fieldset>
                  <h5>Price</h5>
                  <fieldset>
                     <span class="services_error" style="color: red;"></span>
                     <div class="nk-wizard-content wizard_cstm_content">
                        <div class="field_wrapper_falit_cat">
                            <?php 
                              if(!empty($p) && !empty($p->service_categories) ){
                                $cat=unserialize($p->service_categories);
                                if(!empty($cat)){
                                foreach($cat as $key=> $ca){
                              
                                ?>
                                <div class="row gy-3 ser_name count_service">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label class="form-label" for="service_name">Service Name</label>
                                    <div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control" id="service_name" value="<?php echo $ca['name'];  ?>" name="service_name[<?php echo $key  ?>][name]" required="" /></div>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label class="form-label" for="service_length_<?php echo $key  ?>">Service Duration</label>
                                    <div class="form-control-wrap">
                                       <?php
                                 if($ca['length']){
                                    $cat_len = $ca['length'];
                                 }else{
                                    $cat_len = 1;
                                 }
                                 ?>
                                       <input type="hidden" class="form-control" id="service_length_<?php echo $key  ?>" name="service_name[<?php echo $key  ?>][length]" value="<?php echo $cat_len;  ?>" />

                                       <?php 
                                 $minutes=$cat_len;

                                 $hours = intdiv($minutes, 60).':'. ($minutes % 60);
                                 
                                 $t_hours = intdiv($minutes, 60);
                                 $t_min = ($minutes % 60);
                                 $ts_hours = str_pad($t_hours, 2, '0', STR_PAD_LEFT);
                                 $ts_min = str_pad($t_min, 2, '0', STR_PAD_LEFT);

                                 ?>
                                 <select name="hours" onchange="funhours(this)" id="hours_<?php echo $key  ?>" title="<?php echo $key  ?>">

                                 <?php 

                                 for($i=0; $i<=12; $i++)
                                 {

                                    $value = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    
                                    if($value == $ts_hours){
                                       $selected = 'selected';
                                    }else{
                                       $selected = '';
                                    }
                                     echo "<option value=".$value." ".$selected.">".$value."</option>";
                                 }
                                 ?> 
                                 </select> 
                                 <select name="minutes" onchange="funminutes(this)" id="minutes_<?php echo $key  ?>" title="<?php echo $key  ?>">

                                 <?php 

                                 for($k=0; $k<=59; $k++)
                                 {
                                    $value1 = str_pad($k, 2, '0', STR_PAD_LEFT);
                                    if($value1 == $ts_min){
                                       $selected1 = 'selected';
                                    }else{
                                       $selected1 = '';
                                    }

                                     echo "<option value=".$value1." ".$selected1.">".$value1."</option>";
                                 }
                                 ?> 
                                 </select>



                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label class="form-label" for="service_cost">Service Cost (£)</label>
                                    <div class="form-control-wrap"><input type="number" data-msg="Required" class="form-control required" id="service_cost" name="service_name[<?php echo $key  ?>][cost]" value="<?php echo $ca['price'];  ?>" /></div>
                                 </div>
                              </div>
                                <?php if($key==0){  ?>
                    <div class="cstm_AddRemove">
                    <a href="javascript:void(0);" class="add_button_cat" title="Add field">Add More <em class="icon ni ni-plus"></em></a></div>
                    <?php }else{ ?>
                        <a href="javascript:void(0);" class="remove_button_cat">Remove <em class="icon ni ni-trash"></em></a>
                        
                    <?php } ?>
                              
                           </div>

                            <?php }

                                }                           }else { ?>
                                <div class="row gy-3 ser_name count_service">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label class="form-label" for="service_name">Service Name</label>
                                    <div class="form-control-wrap">

                                    <input type="text" data-msg="Required" class="form-control cstm_input_form required" id="service_name" name="service_name[0][name]" required="" /></div>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label class="form-label" for="service_length_0">Service Duration</label>
                                    <div class="form-control-wrap">

                                    <input type="hidden" class="form-control cstm_input_form" id="service_length_0" name="service_name[0][length]" value="1"/>
                           <select name="hours" onchange="funhours(this)" id="hours_0" title="0">

                                 <?php 

                                 for($i=0; $i<=12; $i++)
                                 {

                                    $value = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    
                                     echo "<option value=".$value.">".$value."</option>";
                                 }
                                 ?> 
                                 </select> 
                                 <select name="minutes" onchange="funminutes(this)" id="minutes_0" title="0">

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
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label class="form-label" for="service_cost">Service Cost (£)</label>
                                    <div class="form-control-wrap">
                                    <input type="number" data-msg="Required" class="form-control cstm_input_form required" id="service_cost" name="service_name[0][cost]" required="" /></div>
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
                  </fieldset>
                  <h5>Location</h5>
                  <fieldset>
                      <?php 
                        if(!empty($p) && $p->with_a_location_services!=''){
                           
                           $selected = "checked";
                        }else{
                           $selected = "";
                        }
                      
                        if(!empty($p) && $p->come_to_me_services!=''){
                           $selected2 = "checked";
                           
                        }else{
                            $selected2 = "";
                           
                        }

                        if(!empty($p) && $p->online_services!=''){
                          $selected3 = "checked";
                        }else{
                           $selected3 = "";
                        }

                     ?>

                     <div class="nk-wizard-content wizard_cstm_content">
                        <div class="row gy-3">
                           <div class="col-md-6 col-sm-6">
                              <div class="form_labl_check">
                                 <div class="form-control-wrap"><input type="checkbox" id="mobile" value="mobile" <?php echo $selected; ?> name="mobile"> I travel to the customer</div>
                              </div>
                           </div>
                           
                           <div class="col-md-6 col-sm-6">
                              <div class="form_labl_check">
                                 <div class="form-control-wrap"><input type="checkbox" id="fixed" value="fixed" <?php echo $selected2; ?> name="fixed"> I have a fixed location where customers come to me</div>
                              </div>
                           </div>
                           <div class="col-md-6 col-sm-6">
                              <div class="form_labl_check">
                                 <div class="form-control-wrap"><input type="checkbox" id="online" value="online" <?php echo $selected3; ?> name="online"> I work online/remotely </div>
                              </div>
                           </div>

                           
                           <div class="col-md-12">
                           <div class="setps_cstm_btns">
                           <button type="button" class="btn stepscstm step5" id="step5">Save</button>
                        </div>
                           </div>
                        </div>
                     </div>

                  </fieldset>


                        <h5>Gallery </h5>
                        <fieldset>
                     <div class="nk-wizard-content wizard_cstm_content">
                        <div class="row gy-3">
                           <div class="col-md-12">
                              <div class="form-group">
                                 <!--label class="form-label" for="facilities_icon">Icon</label-->
                                 <div class="form_cstm_upload">
                                     <div class="form-control-wrap">
                                        <div class="input-images"></div>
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
                     </fieldset>
                        <h5>Information</h5>
                        <fieldset>
                     <div class="nk-wizard-content wizard_cstm_content">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label class="form-label" for="facilities_icon">How to prepare</label>
                                 <div class="form-control-wrap"><textarea  name="how_to_prepare" class="form-control form-control-sm textarea_cstm how_to_prepare" id="cf-default-textarea" placeholder="Include what to bring, what to wear, and anything else a customer should know. This information will be sent to customer who make a reservation." maxlength="1200">@if(!empty($p)){{ $p->how_to_prepare}}@endif</textarea></div>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label class="form-label" for="facilities_icon">How to access my location</label>
                                 <div class="form-control-wrap"><textarea  name="how_to_get_there" class="form-control form-control-sm textarea_cstm how_to_get_there" id="cf-default-textarea" placeholder="Add any notes to help customer easily find your location. This information will be sent to customer who make a reservation." maxlength="1200">@if(!empty($p)){{ $p->how_to_get_there}}@endif</textarea></div>
                              </div>
                           </div>
                           <?php 
                           if(!empty($p) && $p->zoom_selected!=''){
                             $selected4 = "checked";
                              }else{
                                 $selected4 = "";
                              }
                           ?>
                              <div class="col-md-12">
                              <div class="form_labl_check">
                                 <div class="form-control-wrap"><input type="checkbox" id="zoom_selected" <?php echo $selected4; ?> name="zoom_selected"> I work on zoom links.</div>
                              </div>
                           </div> 
                           <div class="col-md-4">
                        <div class="setps_cstm_btns">
                          <button type="button" class="btn stepscstm step7" id="step7">Save</button>
                        </div> 
                           </div> 
                        </div>
                     </div>
                  </fieldset>
                        <h5>Customer Terms of Use</h5>
                        <fieldset>
                     <div class="nk-wizard-content wizard_cstm_content">
                        <div class="row gy-3">
                           <div class="col-md-12 col-sm-12">
                              <div class="form-group">
                                 <label class="form-label" for="fw-mobile-number">Title</label>
                                 <div class="form-control-wrap"><textarea name="terms_title" class="form-control form-control-sm terms_title " id="cf-default-textarea" placeholder="Customer Terms of Use" spellcheck="false">@if(!empty($p)){{ $p->terms_title}}@endif</textarea></div>
                              </div>
                           </div>
                           
                           <div class="col-md-12">
                           <div class="setps_cstm_btns">
                           <button type="button" class="btn stepscstm step8" id="step8">Save</button>
                        </div>
                           </div>
                        </div>
                     </div>
                  </fieldset>
                        <h5>Kandor Agreement</h5>
                        <fieldset>
                     <div class="nk-wizard-content wizard_cstm_content">
                        <div class="row gy-3">
                           <div class="col-md-12 col-sm-12">
                              <div class="form-group">
                                 <label class="form-label" for="fw-mobile-number">Terms & Conditions</label>
                                 <div class="form-control-wrap"><textarea name="agreement" class="form-control form-control-sm agreement " id="cf-default-textarea" placeholder="Terms & Conditions" spellcheck="false" readonly>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.Lorem Ipsum.Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</textarea></div>
                              </div>
                           </div>
                           <div class="col-md-12">
                              <div class="form_labl_check">
                                 <div class="form-control-wrap">
                                 
                              <div class="error_msgs">
                                 <input type="checkbox" id="check_confirm" name="check_confirm" required> By ticking this box, I have read and agree to the terms and conditions above</br>
                                 <span id="check_confirm_error" style="color: red;"></span>
                                 </div>
                                 
                                 
                                 </div>
                              </div>
                           </div> 
                           
                        </div>
                     </div>

                     </fieldset>
                  </form>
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

<script type="text/javascript">
   $(document).ready(function() {
      var form = $("#wizard-01").steps({
      headerTag: "h5",
      bodyTag: "fieldset",
      autoFocus: true,
      onFinishing: function () {
         if ($('#check_confirm').prop("checked")) {
            $('#wizard-01').submit();
         }else{
            $("#check_confirm_error").html("This field is required")
         }

        
      },
      onStepChanging:function (event, currentIndex, newIndex) {
      //alert(newIndex);alert(currentIndex);
         if (currentIndex === 0) { 
           return validateStepOne(0); 
         }
         if (currentIndex === 2) { 
            return validateStepTwo(2); 
         }
         if (currentIndex === 3) { 
            return validateStepThree(3); 
         }
         multi_steps(currentIndex)
         updateProgressBar(currentIndex);
      
         return true;   
      }
    });

     
   var progressBar = $('#progress-bar');
   //progressBar.css('width', 0 + '%').html(0+"%");
   function updateProgressBar(currentIndex) {
       
      var totalSteps = form.find('fieldset').length - 1;
      var progressPercentage = (currentIndex / (totalSteps - 1)) * 100;

      progressPercentage = progressPercentage.toFixed();

      progressBar.css('width', progressPercentage + '%').html(progressPercentage+"%");
   }
  
   function validateStepOne(currentIndex) {
      var isValid = true;
      var file_data = $('#pf_logo').prop('files')[0];
         var hd_pf_logo = $("#hd_pf_logo").val();
         if(!$("#hd_pf_logo").val()){
            if($('#pf_logo')[0].files.length == 0){
                $("#logo-error").html("This field is required"); 
               isValid = false;
            }else{
              
               var file_size = $('#pf_logo')[0].files[0].size;
               if(file_size>2000000) {
                  $("#logo-error").html("File size is greater than 2MB");
                  isValid = false;
               }else{
                  $('#logo-error').html('');
                  isValid = true;
               } 
            }
         } else{
            $('#logo-error').html('');
            isValid = true; 
         }
         if(isValid==true){
            updateProgressBar(currentIndex);
             multi_steps(currentIndex);
         }
      return isValid;
   }

   function validateStepTwo(currentIndex) {
      var isValidDay = false;
      var selected_day=[];
      $('.custom_checkbox:checkbox:checked').each(function(i){
        var set_services_selected_day = $(this).attr('name');
         selected_day.push(set_services_selected_day);
         isValidDay = true;
      })
      var arr = [];
      var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
      var isValidstart = true;
      if(isValidDay==true){
         $.each(selected_day, function(i, day) {
          
           var res = day.slice(-1);
            var day1= days[res];
           
            $('input[name="start_srv_timesloat['+day1+'][]"]').each(function(x){
               var start_time = $(this).val();
               
                  if(!start_time){
                      isValidstart = false;  
                 
               }
            })

            $('input[name="end_srv_timesloat['+day1+'][]"]').each(function(x){
               var end_time = $(this).val();
              
                  if(!end_time){
                     isValidstart = false;  
                  }
              
            })
         })
          if(isValidstart==false){
             $('.startdate_error').html('All start date and end date fields are required.');
          }else{
            updateProgressBar(currentIndex);
               multi_steps(currentIndex);
             $('.startdate_error').html('');
         }
      }
     return isValidstart;
  }

   function validateStepThree(currentIndex) {
      var isValidDay = false;
      $('.ser_name').each(function(i){
         var ser_name = $(this).find('input[name="service_name['+i+'][name]"]').val();
         var ser_price = $(this).find('input[name="service_name['+i+'][cost]"]').val();
        
         if(!ser_name){
            isValidDay = false; 
         }else{
            isValidDay = true; 
         } 
         if(!ser_price){
           
            isValidDay = false;
         }else{
            isValidDay = true; 
         }
      })

      if(isValidDay==false){
         $('.services_error').html('All fields are required.');
      }else{
         updateProgressBar(currentIndex);
         multi_steps(currentIndex);
         $('.services_error').html('');
      }
      return isValidDay;
  }


   $(".step1").click(function(){
      var step_count = 0;
      return validateStepOne(step_count); 
      //multi_steps(step_count);
   });

    $(".step2").click(function(){
      var step_count = 1;
      multi_steps(step_count);
    })

    $(".step3").click(function(){
      var step_count = 2;
      return validateStepTwo(step_count); 
     // multi_steps(step_count);
    })

    $(".step4").click(function(){
      var step_count = 3;
      return validateStepThree(step_count);
     // multi_steps(step_count);
    })

    $(".step5").click(function(){
      var step_count = 4;
      multi_steps(step_count);
    })
    $(".step6").click(function(){
      var step_count = 5;
      multi_steps(step_count);
    })
    $(".step7").click(function(){
      var step_count = 6;
      multi_steps(step_count);
    })
    $(".step8").click(function(){
      var step_count = 7;
      multi_steps(step_count);
    })




   function multi_steps(step_count){
      console.log(step_count)
      if($('#mobile').is(':checked')){
            var mobile = $("#mobile").val();
         }else{
            var mobile = '';
         }

         if($('#fixed').is(':checked')){
            var fixed = $("#fixed").val();
         }else{
            var fixed = '';
         }

         if($('#online').is(':checked')){
            var online = $("#online").val();
         }else{
            var online = '';
         }

         if($('#zoom_selected').is(':checked')){
            var zoom_selected = $("#zoom_selected").val();
         }else{
            var zoom_selected = '';
         }


         var description = $(".textarea_cstm_foerm").val();
         var how_to_prepare = $(".how_to_prepare").val();
         var how_to_get_there = $(".how_to_get_there").val();
         var terms_title = $(".terms_title").val();
         
         var pf_contact_name = $("#pf_contact_name").val();
         var file_data = $('#pf_logo').prop('files')[0];
         var hd_pf_logo = $("#hd_pf_logo").val();
     
      

      var form_data = new FormData();
       form_data.append("pf_logo",file_data );
       form_data.append("description",description );
       form_data.append("hd_pf_logo",hd_pf_logo );
       form_data.append("pf_contact_name",pf_contact_name );
       form_data.append("mobile",mobile );
       form_data.append("fixed",fixed );
       form_data.append("online",online );
       form_data.append("zoom_selected",zoom_selected );
       form_data.append("terms_title",terms_title );
       $('.custom_checkboxs:checkbox:checked').each(function(i){
         var facilities = $(this).attr('name');
         form_data.append(facilities,'on' );
      })
       var selected_day=[];
      $('.custom_checkbox:checkbox:checked').each(function(i){
         var set_services_selected_day = $(this).attr('name');
         form_data.append(set_services_selected_day,'on' );
      })
       var step = `{{$step}}`;
      var arr = [];
      var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
      $.each(days, function(i, day) {
         $('input[name="start_srv_timesloat['+day+'][]"]').each(function(x){
            var start_time = $(this).val();
           
            form_data.append("start_srv_timesloat["+day+"]["+x+"]",start_time );
         })
   
         $('input[name="end_srv_timesloat['+day+'][]"]').each(function(x){
            var end_time = $(this).val();
           
            form_data.append("end_srv_timesloat["+day+"]["+x+"]",end_time );
         })
      })

      $('.ser_name').each(function(i){
         var ser_name = $(this).find('input[name="service_name['+i+'][name]"]').val();
         var ser_length = $(this).find('input[name="service_name['+i+'][length]"]').val();
         var ser_price = $(this).find('input[name="service_name['+i+'][cost]"]').val();
     

         form_data.append("service_name["+i+"][name]", ser_name);
         form_data.append("service_name["+i+"][length]", ser_length);
         form_data.append("service_name["+i+"][cost]", ser_price);
      })
       form_data.append("step", step);
       form_data.append("step_count", step_count);
       form_data.append("how_to_prepare",how_to_prepare );
       form_data.append("how_to_get_there",how_to_get_there );
       form_data.append("_token", '{{ csrf_token() }}');

          $.ajax({        
               url:"{{ url('multistep') }}",
               type: "POST",
              
               data: form_data,    
               contentType: false,
               cache: false,
               processData: false,   
               success:function(data)
               {
                  if(data=="true"){
                     $("#success_msg").addClass('alert-success').html("profile updated")
                     setTimeout(function(){ $('#success_msg').removeClass('alert-success').html(""); }, 5000);
                  }
              
               }
           });
          
   }
   
   var currentStep = `{{$step}}`;

     $(function () {
      for ( var i = 0, l = currentStep; i < l; i++ ) {
         $("#wizard-01").steps("next");
      }
   });


  
   
 
  });
</script>
<script type="text/javascript">
   $(document).ready(function(){
   	$('.input-images').imageUploader({
   		imagesInputName: 'gallery_images'
   	});

      var fac_maxField = 10; //Input fields increment limitation
       var fac_addButton = $('.add_button_fac'); //Add button selector
       var fac_wrapper = $('.field_wrapper_falit'); //Input field wrapper
       
       var x = 1; //Initial field counter is 1
       
       //Once add button is clicked
       $(fac_addButton).click(function(){
           //Check maximum number of input fields
           if(x < fac_maxField){ 
   		var fac_fieldHTML = '<div class="row fac_name"><div class="col-md-6 col-sm-6"><div class="form-group"><label class="form-label" for="facilities_icon">Icon</label><div class="form-control-wrap"><input type="file" data-msg="Required" class="form-control cstm_input_files required" id="facilities_icon" name="facilities['+x+']" required="" /></div></div></div><div class="col-md-6 col-sm-6"><div class="form-group"><label class="form-label" for="facilities_name">Name</label><div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control cstm_input_form required" id="facilities_name" name="facilities['+x+'][name]" required="" /></div></div></div><div class="col-md-12 my-3"><div class="cstm_AddRemoves"><a href="javascript:void(0);" class="remove_button_fac">Remove <em class="icon ni ni-trash"></em></a></div></div></div>'; //New input field html 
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
   	
   	// ----------FEATURE FILEDS ADD MORE  ///
   	 var fea_maxField = 10; //Input fields increment limitation
       var fea_addButton = $('.add_button_fea'); //Add button selector
       var fea_wrapper = $('.field_wrapper_falit_fea'); //Input field wrapper
       
       var y = 1; //Initial field counter is 1
       
       //Once add button is clicked
       $(fea_addButton).click(function(){
           //Check maximum number of input fields
           if(y < fea_maxField){ 
   		var fea_fieldHTML = '<div class="row gy-3"><div class="col-md-6 col-sm-6"><div class="form-group"><label class="form-label" for="feature_icon">Icon</label><div class="form-control-wrap"><input type="file" data-msg="Required" class="form-control required" id="feature_icon" name="feature['+y+']" required=""></div></div></div><div class="col-md-6 col-sm-6"><div class="form-group"><label class="form-label" for="feature_name">Title</label><div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control required" id="feature_name" name="feature['+y+'][name]" required=""></div></div></div> <div class="col-md-12"><div class="form-group"><label class="form-label" for="feature_des">Description</label><div class="form-control-wrap"><textarea data-msg="Required" name="feature['+y+'][description]" class="form-control form-control-sm required" id="cf-default-textarea" placeholder="Write Description..." required=""></textarea></div></div></div><a href="javascript:void(0);" class="remove_button_fea">Remove</a></div>'; //New input field html 
               y++; //Increment field counter
               $(fea_wrapper).append(fea_fieldHTML); //Add field html
           }
       });
       
       //Once remove button is clicked
       $(fea_wrapper).on('click', '.remove_button_fea', function(e){
           e.preventDefault();
           $(this).parent('div').remove(); //Remove field html
           y--; //Decrement field counter
       });
   
   
   
   
       // ----------SERVICES FILEDS ADD MORE  ///
   	 var cat_maxField = 4; //Input fields increment limitation
       var cat_addButton = $('.add_button_cat'); //Add button selector
      var cat_wrapper = $('.field_wrapper_falit_cat'); //Input field wrapper
      var count_service = $('.count_service').length;
          var z =count_service;
       //var z = 1; //Initial field counter is 1
       
       //Once add button is clicked
       $(cat_addButton).click(function(){
           //Check maximum number of input fields
           if(z < cat_maxField){ 

            var loophtml = '<select name="hours" onchange="funhours(this)" id="hours_'+z+'" title="'+z+'">'; 
         for ( var str = 0, l = 12; str <= l; str++ ) {
               str = str.toString();
               var val = str.length < 2 ? "0"+str : str;
            loophtml += '<option value="'+val+'">'+val+'</option>';
         }  
         loophtml += '</select><select name="minutes" onchange="funminutes(this)" id="minutes_'+z+'" title="'+z+'">';

         for ( var str2 = 0, l2 = 59; str2 <= l2; str2++ ) {
               str2 = str2.toString();
               var val2 = str2.length < 2 ? "0"+str2 : str2;
            loophtml += '<option value="'+val2+'">'+val2+'</option>';
         }  
         loophtml += '</select>';


   		var cat_fieldHTML = '<div class="row gy-3 count_service ser_name"><div class="col-md-4"><div class="form-group"><label class="form-label" for="service_name">Service Name</label><div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control cstm_input_form required" id="service_name" name="service_name['+z+'][name]" required=""></div></div></div><div class="col-md-4"><div class="form-group"><label class="form-label" for="service_length_'+z+'">Service Duration</label><div class="form-control-wrap"><input type="hidden" class="form-control cstm_input_form" id="service_length_'+z+'" name="service_name['+z+'][length]" value="1">'+loophtml+'</div></div></div><div class="col-md-4"><div class="form-group"><label class="form-label" for="service_cost">Service Cost (£)</label><div class="form-control-wrap"><input type="number" data-msg="Required" class="form-control cstm_input_form required" id="service_cost" name="service_name['+z+'][cost]" required=""></div></div></div> <div class="col-md-12"><div class="cstmbtnd_busines pb-2"><a href="javascript:void(0);" class="remove_button_cat">Remove</a></div></div></div>'; 
   
   
   		 //New input field html 
               z++; //Increment field counter
               $(cat_wrapper).append(cat_fieldHTML); //Add field html
           }
       });
       
       //Once remove button is clicked
       $(cat_wrapper).on('click', '.remove_button_cat', function(e){
           e.preventDefault();
           $(this).closest('.count_service').remove();
           //$(this).parent('div').remove(); //Remove field html
           z--; //Decrement field counter
       });
   
   
   
   
   	
   });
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
   		jQuery("#days_div" + inputValue).toggle();
   	});
             
   	var max_fields      = 100; //maximum input boxes allowed
   	var wrapper_sun   		= jQuery(".input_custom_field"); //Fields wrapper
   	var wrapper_mon   		= jQuery(".input_custom_field_mon"); //Fields wrapper
   	var wrapper_tue   		= jQuery(".input_custom_field_tue"); //Fields wrapper
   	var wrapper_wed   		= jQuery(".input_custom_field_wed"); //Fields wrapper
   	var wrapper_thurs   		= jQuery(".input_custom_field_thurs"); //Fields wrapper
   	var wrapper_fri   		= jQuery(".input_custom_field_fri"); //Fields wrapper
   	var wrapper_sat   		= jQuery(".input_custom_field_sat"); //Fields wrapper
   	var add_button          = jQuery(".add_field_button"); //Add button ID
   	var add_button_mon      = jQuery(".add_field_button_mon"); //Add button ID
   	var add_button_tue      = jQuery(".add_field_button_tue"); //Add button ID
   	var add_button_wed      = jQuery(".add_field_button_wed"); //Add button ID
   	var add_button_thurs    = jQuery(".add_field_button_thurs"); //Add button ID
   	var add_button_fri      = jQuery(".add_field_button_fri"); //Add button ID
   	var add_button_sat      = jQuery(".add_field_button_sat"); //Add button ID
   	
   
   	var x = 1; //initlal text box count
   	jQuery(add_button).click(function(e){ //on add input button click
   		e.preventDefault();
   		if(x < max_fields){ //max input box allowed
   			x++; //text box increment
   			jQuery(wrapper_sun).append('<div class="input_custom_field"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Sunday][]" data-msg="Required" class="form-control cstm_input_form required" required=""> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Sunday][]" data-msg="Required" class="form-control cstm_input_form required" required=""><a href="#" class="remove_field"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
   	
   		}
   	});
   	var y = 1; //initlal text box count
   	jQuery(add_button_mon).click(function(e){ //on add input button click
   		e.preventDefault();
   		if(y < max_fields){ //max input box allowed
   			y++; //text box increment
   			jQuery(wrapper_mon).append('<div class="input_custom_field_mon"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Monday][]" data-msg="Required" class="form-control cstm_input_form required" required=""> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Monday][]" data-msg="Required" class="form-control cstm_input_form required" required=""><a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
   	
   		}
   	});
   	var z = 1; //initlal text box count
   	jQuery(add_button_tue).click(function(e){ //on add input button click
   		e.preventDefault();
   		if(z < max_fields){ //max input box allowed
   			z++; //text box increment
   			jQuery(wrapper_tue).append('<div class="input_custom_field_tue"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]" data-msg="Required" class="form-control cstm_input_form required" required=""> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]" data-msg="Required" class="form-control cstm_input_form required" required=""><a href="#" class="remove_field_tue"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
   	
   		}
   	});
   	var t = 1; //initlal text box count
   	jQuery(add_button_wed).click(function(e){ //on add input button click
   		e.preventDefault();
   		if(t < max_fields){ //max input box allowed
   			t++; //text box increment
   			jQuery(wrapper_wed).append('<div class="input_custom_field_wed"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]" data-msg="Required" class="form-control cstm_input_form required" required=""> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]" data-msg="Required" class="form-control cstm_input_form required" required=""><a href="#" class="remove_field_wed"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
   	
   		}
   	});
   	var t = 1; //initlal text box count
   	jQuery(add_button_thurs).click(function(e){ //on add input button click
   		e.preventDefault();
   		if(t < max_fields){ //max input box allowed
   			t++; //text box increment
   			jQuery(wrapper_thurs).append('<div class="input_custom_field_thurs"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Thursday][]" data-msg="Required" class="required"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Thursday][]" data-msg="Required" class="form-control cstm_input_form required" required=""><a href="#" class="remove_field_thurs"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
   	
   		}
   	});
   	var t = 1; //initlal text box count
   	jQuery(add_button_fri).click(function(e){ //on add input button click
   		e.preventDefault();
   		if(t < max_fields){ //max input box allowed
   			t++; //text box increment
   			jQuery(wrapper_fri).append('<div class="input_custom_field_fri"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Friday][]" data-msg="Required" class="form-control cstm_input_form required" required=""> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Friday][]" data-msg="Required" class="form-control cstm_input_form required" required=""><a href="#" class="remove_field_fri"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
   	
   		}
   	}); 
   	var t = 1; //initlal text box count
   	jQuery(add_button_sat).click(function(e){ //on add input button click
   		e.preventDefault();
   		if(t < max_fields){ //max input box allowed
   			t++; //text box increment
   			jQuery(wrapper_sat).append('<div class="input_custom_field_sat"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Saturday][]" data-msg="Required" class="form-control cstm_input_form required" required=""> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Saturday][]" data-msg="Required" class="form-control cstm_input_form required" required=""><a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
   	
   		}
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
   });

 </script>
<style type="text/css">
   /*#wizard-01 div.wizard_cstm_content:not(:first-of-type) {
   display: none;
   }
   */
   .main-progress-bar{height: 20px;}

   .AClass{
    right:50%;
    position: absolute;
}
.sunday_div {
   display:none;
}
.invalid{
	   color:red;
   }
#progress-bar-container {
  background-color: #f0f0f0;
  height: 20px;
  margin-bottom: 20px;
}

#progress-bar {
   width: 11%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    overflow: hidden;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    transition: var(--bs-progress-bar-transition);
    background-color: #4caf50;
    height: 100%;
}
h5.title {
    display: none;
}
form.tablist_forms ul[role="tablist"] li a {
    font-family: 'Inter' !important;
    font-weight: 500;
    font-size: 15px !important;
    text-transform: capitalize !important;
    color: #000 !important;
    display: inline-flex;
    align-items: center;
    width: 100%;
    justify-content: center;
    padding: 7px 17px;
    transition: 0.4s;
}
form.tablist_forms ul[role="tablist"] li.current a, form.tablist_forms ul[role="tablist"] li:hover a {
    color: #fff !important;
}
</style>
