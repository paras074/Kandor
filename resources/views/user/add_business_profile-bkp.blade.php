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
 

  ?>
    
	<div class="card_cstm_profile">
	<div class="profile_card_inner">
		<form action="{{route('business_profile')}}" enctype="multipart/form-data" method="POST" class="nk-wizard nk-wizard-simple is-alter tablist_forms" id="wizard-01">
		@csrf
			<div class="nk-wizard-head"><h5>Main Profile</h5></div> 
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
							<div class="form-control-wrap"><input type="file" data-msg="Required" class="form-control cstm_input_files required" id="pf_logo" name="pf_logo" required=""   /></div>
						</div>
					</div>
					
					
					<div class="col-md-12">
						<div class="form-group">
							<label class="form-label" for="fw-mobile-number">Description</label>
							<div class="form-control-wrap"><textarea name="description" class="form-control form-control-sm textarea_cstm_foerm " id="cf-default-textarea" placeholder="Body Corporate are a workplace wellbeing business that place wellbeing at the center of workplace culture. Our objective is to assist employees in the behaviour change process to live healthier and happier lifestyles. At Body Corporate we deliver a range of different services from in-house massages and engagement events to a worldwide wellness platform. You can select the packages that best suit your businesses needs and adjust your programme at anytime." spellcheck="false"></textarea></div>
						</div>
					</div>
					
				</div>
			</div>
			<div class="nk-wizard-head"><h5>Facilities</h5></div>
			<div class="nk-wizard-content wizard_cstm_content">
			<div class="field_wrapper_falit">
				<div class="row gy-3">
				
					<div class="col-md-6 col-sm-6">
						<div class="form-group">
							<label class="form-label" for="facilities_icon">Icon</label>
							<div class="form-control-wrap"><input type="file" data-msg="Required" class="form-control required cstm_input_files" id="facilities_icon" name="facilities[0]" required="" /></div>
						</div>
					</div>
					<div class="col-md-6 col-sm-6">
						<div class="form-group">
							<label class="form-label" for="facilities_name">Name</label>
							<div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control cstm_input_form required" id="facilities_name" name="facilities[0][name]" required="" /></div>
						</div> 
						
					</div>
					<div class="col-md-12">
						<div class="cstm_AddRemove">
							<a href="javascript:void(0);" class="add_button_fac" title="Add field">Add More <em class="icon ni ni-plus"></em></a>
						</div>
					</div>
			  </div> 
			  </div>
			</div>
			<div class="nk-wizard-head"><h5>Time Slot</h5></div>
			<div class="nk-wizard-content wizard_cstm_content">
				<div class="row gy-2">
					<div class="panel-body"> 
			
              <div class="ur-form-row">
			<div id="unavailable_days" class="ur-form-grid ur-grid-1" >
				<div class="ur-field-item tablist_filed_item">
					<div class="form-row validate-required user-registration-validated" id="">
						<label for="user_login" class="ur-label">Available week days <abbr class="required" title="required">*</abbr></label>
						<fieldset class="cstmtime_slots">
						<legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day0">
                        <input type="checkbox" data-slectedday="0" id="set_services_selected_day0" name="set_services_selected_day0"  class="custom_checkbox" style="" autocomplete="off"> 
						<span class="spantexts">Sunday</span>
						<span class="checkmarks"></span>
						</label><legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day1">
                        <input type="checkbox" data-slectedday="1" id="set_services_selected_day1" name="set_services_selected_day1"  class="custom_checkbox" style="" autocomplete="off"> 
						<span class="spantexts">Monday</span>
						<span class="checkmarks"></span>
						</label><legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day2">
                        <input type="checkbox" data-slectedday="2" id="set_services_selected_day2" name="set_services_selected_day2"  class="custom_checkbox" style="" autocomplete="off"> 
						<span class="spantexts">Tuesday</span>
						<span class="checkmarks"></span>
						</label><legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day3">
                        <input type="checkbox" data-slectedday="3" id="set_services_selected_day3" name="set_services_selected_day3"  class="custom_checkbox" style="" autocomplete="off"> 
						<span class="spantexts">Wednesday</span>
						<span class="checkmarks"></span>
						</label> <legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox checkboxs_wpbc"  for="set_services_selected_day4">
                        <input type="checkbox" data-slectedday="4" id="set_services_selected_day4" name="set_services_selected_day4"  class="custom_checkbox" style="" autocomplete="off"> 
						<span class="spantexts">Thursday</span>
						<span class="checkmarks"></span>
						</label><legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day5">
                        <input type="checkbox" data-slectedday="5" id="set_services_selected_day5" name="set_services_selected_day5"  class="custom_checkbox" style="" autocomplete="off"> 
						<span class="spantexts">Friday</span>
						<span class="checkmarks"></span>
						</label><legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox checkboxs_wpbc" for="set_services_selected_day6">
                        <input type="checkbox" data-slectedday="6" id="set_services_selected_day6" name="set_services_selected_day6" class="custom_checkbox" style=""  autocomplete="off"> 
						<span class="spantexts">Saturday</span>
						<span class="checkmarks"></span>
						</label></fieldset></div>
				</div> 
				
			</div>
			
			<div id="timeslot_selected_id" class="ur-form-grid ur-grid-2" >
			<!--div class="ur-field-item">
				
				<label>Select TimeZone</label>
				<div class="input_fields_wrap">
				<div class="">				
					<?php //echo $select;  ?> </div>
				
				
				</div>
				
				</div-->
				<div class="ur-field-item">
				<div id="days_div0" class="sunday_div">
				<label>Sunday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field">
				<div class="cstm_filed_M">
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Sunday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Sunday][]">
						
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
												
						<input type="time" class="check_valid"  id="appt_timesloat" name="start_srv_timesloat[Monday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]">
						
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
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]">
						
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
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]">
						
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
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Thursday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Thursday][]">
						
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
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Friday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Friday][]">
						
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
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Saturday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Saturday][]">
						
						<button class="add_field_button_sat"> <em class="icon ni ni-plus"></em></button>						
				</div>
				</div>
				
				
				</div>
				
				
				</div>
				
					<div class=" form-row validate-required user-registration-validated" id="">
					 
					</div>
				</div>
				
			</div>
		</div>
			
        </div>
				</div>
			</div>
			<div class="nk-wizard-head"><h5>Price</h5></div>
			<div class="nk-wizard-content wizard_cstm_content">
			
				<div class="row gy-3">
				
					<div class="col-md-6">
						<div class="form-group">
							<label class="form-label" for="service_price_per_hour">Price Per Hour</label>
							<div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control required" id="service_price_per_hour" name="service_price_per_hour" required="" /></div>
						</div>
					</div>
					
				
			  
			  </div>
			</div>
			
			
			<div class="nk-wizard-head"><h5>Gallery </h5></div>
			<div class="nk-wizard-content wizard_cstm_content">
			
				<div class="row gy-3">
				
					<div class="col-md-6">
						<div class="form-group">
							<label class="form-label" for="facilities_icon">Icon</label>
							<div class="form-control-wrap"><div class="input-images"></div></div>
						</div>
					</div>
					
				
			  
			  </div>
			</div>
			<!-- <div class="nk-wizard-head"><h5>Features </h5></div>
			<div class="nk-wizard-content wizard_cstm_content">
			
				<div class="field_wrapper_falit_fea">
				<div class="row gy-3">
				
					<div class="col-md-4">
						<div class="form-group">
							<label class="form-label" for="feature_icon">Icon</label>
							<div class="form-control-wrap"><input type="file" data-msg="Required" class="form-control required" id="feature_icon" name="feature[0]" required="" /></div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label class="form-label" for="feature_name">Title</label>
							<div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control required" id="feature_name" name="feature[0][name]" required="" /></div>
						</div>
						
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label class="form-label" for="feature_des">Description</label>
							<div class="form-control-wrap">
							<textarea data-msg="Required" name="feature[0][description]" class="form-control form-control-sm required" id="cf-default-textarea" placeholder="Write Description..." required="" ></textarea>
							</div>
						</div>
						
					</div>
					<a href="javascript:void(0);" class="add_button_fea" title="Add field">Add More <em class="icon ni ni-plus"></em></a>
				
			  </div>
			  </div>
			</div> -->
			<div class="nk-wizard-head"><h5>Information </h5></div>
			<div class="nk-wizard-content wizard_cstm_content">
			
				<div class="row gy-3">
				<div class="col-md-6">
						<div class="form-group">
							<label class="form-label" for="facilities_icon">How to prepare</label>
							<div class="form-control-wrap"><textarea  name="how_to_prepare" class="form-control form-control-sm " id="cf-default-textarea" placeholder="Include what to bring, what to wear, and anything else a member should know. This information will be sent to members who make a reservation." maxlength="1200"></textarea></div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label class="form-label" for="facilities_icon">How to get there</label>
							<div class="form-control-wrap"><textarea  name="how_to_get_there" class="form-control form-control-sm" id="cf-default-textarea" placeholder="Add any notes to help members easily find your location. This information will be sent to members who make a reservation." maxlength="1200"></textarea></div>
						</div>
					</div>
				
			  
			  </div>
			</div>

			<div class="nk-wizard-head"><h5>Service Categories </h5></div>
			<div class="nk-wizard-content wizard_cstm_content">
			
				<div class="field_wrapper_falit_cat">
				<div class="row gy-3">
				
					
					<div class="col-md-4">
						<div class="form-group">
							<label class="form-label" for="service_name">Title</label>
							<div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control required" id="service_name" name="service_name[0][name]" required="" /></div>
						</div>
						
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label class="form-label" for="service_time">Time</label>
					<input type="time" class="check_valid"  id="service_time"  name="service_name[0][service_start_time]">
						- 
						<input type="time" class="check_valid" id="service_time" name="service_name[0][service_end_time]">
					</div>
				</div>

					<a href="javascript:void(0);" class="add_button_cat" title="Add field">Add More <em class="icon ni ni-plus"></em></a>
				
			  </div>
			  </div>
			</div>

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
 
$(document).ready(function(){
	$('.input-images').imageUploader({
		imagesInputName: 'gallery_images'
	});
$('a[href="#finish"]').click(function(){
 $('#wizard-01').submit();
});
    var fac_maxField = 10; //Input fields increment limitation
    var fac_addButton = $('.add_button_fac'); //Add button selector
    var fac_wrapper = $('.field_wrapper_falit'); //Input field wrapper
    
    var x = 1; //Initial field counter is 1
    
    //Once add button is clicked
    $(fac_addButton).click(function(){
        //Check maximum number of input fields
        if(x < fac_maxField){ 
		var fac_fieldHTML = '<div class="row"><div class="col-md-6 col-sm-6"><div class="form-group"><label class="form-label" for="facilities_icon">Icon</label><div class="form-control-wrap"><input type="file" data-msg="Required" class="form-control cstm_input_files required" id="facilities_icon" name="facilities['+x+']" required="" /></div></div></div><div class="col-md-6 col-sm-6"><div class="form-group"><label class="form-label" for="facilities_name">Name</label><div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control cstm_input_form required" id="facilities_name" name="facilities['+x+'][name]" required="" /></div></div></div><div class="col-md-12 my-3"><div class="cstm_AddRemoves"><a href="javascript:void(0);" class="remove_button_fac">Remove <em class="icon ni ni-trash"></em></a></div></div></div>'; //New input field html 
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
	 var cat_maxField = 10; //Input fields increment limitation
    var cat_addButton = $('.add_button_cat'); //Add button selector
    var cat_wrapper = $('.field_wrapper_falit_cat'); //Input field wrapper
    
    var z = 1; //Initial field counter is 1
    
    //Once add button is clicked
    $(cat_addButton).click(function(){
        //Check maximum number of input fields
        if(z < cat_maxField){ 
		var cat_fieldHTML = '<div class="row gy-3"><div class="col-md-4"><div class="form-group"><label class="form-label" for="service_name">Title</label><div class="form-control-wrap"><input type="text" data-msg="Required" class="form-control required" id="service_name" name="service_name['+z+'][name]" required=""></div></div></div><div class="col-md-4"><div class="form-group"><label class="form-label" for="service_time">Time</label><div class="form-control-wrap"><input type="time" data-msg="Required" class="form-control required" id="service_time" name="service_name['+z+'][service_start_time]" required=""> - <input type="time" data-msg="Required" class="form-control required" id="service_time" name="service_name['+z+'][service_end_time]" required=""></div></div></div> <a href="javascript:void(0);" class="remove_button_cat">Remove</a></div>'; //New input field html 
            z++; //Increment field counter
            $(cat_wrapper).append(cat_fieldHTML); //Add field html
        }
    });
    
    //Once remove button is clicked
    $(cat_wrapper).on('click', '.remove_button_cat', function(e){
        e.preventDefault();
        $(this).parent('div').remove(); //Remove field html
        z--; //Decrement field counter
    });




	
});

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
	var wrapper   		= jQuery(".input_custom_field"); //Fields wrapper
	var wrapper_mon   		= jQuery(".input_custom_field_mon"); //Fields wrapper
	var wrapper_tue   		= jQuery(".input_custom_field_tue"); //Fields wrapper
	var wrapper_wed   		= jQuery(".input_custom_field_wed"); //Fields wrapper
	var wrapper_thurs   		= jQuery(".input_custom_field_thurs"); //Fields wrapper
	var wrapper_fri   		= jQuery(".input_custom_field_fri"); //Fields wrapper
	var wrapper_sat   		= jQuery(".input_custom_field_sat"); //Fields wrapper
	var add_button      = jQuery(".add_field_button"); //Add button ID
	var add_button_mon      = jQuery(".add_field_button_mon"); //Add button ID
	var add_button_tue      = jQuery(".add_field_button_tue"); //Add button ID
	var add_button_wed      = jQuery(".add_field_button_wed"); //Add button ID
	var add_button_thurs      = jQuery(".add_field_button_thurs"); //Add button ID
	var add_button_fri      = jQuery(".add_field_button_fri"); //Add button ID
	var add_button_sat      = jQuery(".add_field_button_sat"); //Add button ID
	

	var x = 1; //initlal text box count
	jQuery(add_button).click(function(e){ //on add input button click
		e.preventDefault();
		if(x < max_fields){ //max input box allowed
			x++; //text box increment
			jQuery(wrapper).append('<div class="input_custom_field"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Sunday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Sunday][]"><a href="#" class="remove_field"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
	
		}
	});
	var y = 1; //initlal text box count
	jQuery(add_button_mon).click(function(e){ //on add input button click
		e.preventDefault();
		if(y < max_fields){ //max input box allowed
			y++; //text box increment
			jQuery(wrapper_mon).append('<div class="input_custom_field_mon"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Monday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Monday][]"><a href="#" class="remove_field_mon"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
	
		}
	});
	var z = 1; //initlal text box count
	jQuery(add_button_tue).click(function(e){ //on add input button click
		e.preventDefault();
		if(z < max_fields){ //max input box allowed
			z++; //text box increment
			jQuery(wrapper_tue).append('<div class="input_custom_field_tue"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]"><a href="#" class="remove_field_tue"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
	
		}
	});
	var t = 1; //initlal text box count
	jQuery(add_button_wed).click(function(e){ //on add input button click
		e.preventDefault();
		if(t < max_fields){ //max input box allowed
			t++; //text box increment
			jQuery(wrapper_wed).append('<div class="input_custom_field_wed"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]"><a href="#" class="remove_field_wed"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
	
		}
	});
	var t = 1; //initlal text box count
	jQuery(add_button_thurs).click(function(e){ //on add input button click
		e.preventDefault();
		if(t < max_fields){ //max input box allowed
			t++; //text box increment
			jQuery(wrapper_thurs).append('<div class="input_custom_field_thurs"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Thursday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Thursday][]"><a href="#" class="remove_field_thurs"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
	
		}
	});
	var t = 1; //initlal text box count
	jQuery(add_button_fri).click(function(e){ //on add input button click
		e.preventDefault();
		if(t < max_fields){ //max input box allowed
			t++; //text box increment
			jQuery(wrapper_fri).append('<div class="input_custom_field_fri"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Friday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Friday][]"><a href="#" class="remove_field_fri"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
	
		}
	}); 
	var t = 1; //initlal text box count
	jQuery(add_button_sat).click(function(e){ //on add input button click
		e.preventDefault();
		if(t < max_fields){ //max input box allowed
			t++; //text box increment
			jQuery(wrapper_sat).append('<div class="input_custom_field_sat"><div class="input_cstm_field_days"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Saturday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Saturday][]"><a href="#" class="remove_field_sat"><em class="icon ni ni-trash"></em></a></div></div>'); //add input box
	
		}
	});
	
	jQuery(wrapper).on("click",".remove_field", function(e){ //user click on remove text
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