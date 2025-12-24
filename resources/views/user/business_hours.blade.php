<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Profile ') }}
        </h2>
    </x-slot>

    <div class="py-12">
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
  <?php
  $user=Auth::user();
  $p=Auth::user()->Business_profile;
  
  $set_services_selected_day=unserialize($p->set_services_selected_day);
  
  $service_timesloat=unserialize($p->service_timesloat);

/* print_r($set_services_selected_day);
print_r($service_timesloat); */

  ?>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{Auth::user()->name}}'s Profile</div>
                
                <div class="card-body">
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
				   
				   @if($set_services_selected_day=='')
                    <form enctype="multipart/form-data" action="{{route('business_hours')}}" method="POST">
                    @csrf
                       
                        <div class="form-group">
                           <label for="email"><strong>Email:</strong></label>
                           <input type="text" class="form-control" id ="email" value="{{Auth::user()->email}}" name="email">
                       </div>
					   @csrf

            <!-- Name -->
            <div class="panel panel-primary setup-content" id="step-2">
		
            <div class="panel-heading">
                 <h3 class="panel-title">Schedule</h3>
            </div>
            <div class="panel-body">
			
              <div class="ur-form-row">
			<div id="unavailable_days" class="ur-form-grid ur-grid-1" >
				<div class="ur-field-item">
					<div class="form-row validate-required user-registration-validated" id="">
						<label for="user_login" class="ur-label">Available week days <abbr class="required" title="required">*</abbr></label>
						<fieldset>                    <legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox" for="set_services_selected_day0">
                        <input type="checkbox" data-slectedday="0" id="set_services_selected_day0" name="set_services_selected_day0"  class="custom_checkbox" style="" autocomplete="off"> Sunday</label>&nbsp; &nbsp; &nbsp;                                                <legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox" for="set_services_selected_day1">
                        <input type="checkbox" data-slectedday="1" id="set_services_selected_day1" name="set_services_selected_day1"  class="custom_checkbox" style="" autocomplete="off"> Monday</label>&nbsp; &nbsp; &nbsp;                                                <legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox" for="set_services_selected_day2">
                        <input type="checkbox" data-slectedday="2" id="set_services_selected_day2" name="set_services_selected_day2"  class="custom_checkbox" style="" autocomplete="off"> Tuesday</label>&nbsp; &nbsp; &nbsp;                                                <legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox" for="set_services_selected_day3">
                        <input type="checkbox" data-slectedday="3" id="set_services_selected_day3" name="set_services_selected_day3"  class="custom_checkbox" style="" autocomplete="off"> Wednesday</label>&nbsp; &nbsp; &nbsp;                                                <legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox"  for="set_services_selected_day4">
                        <input type="checkbox" data-slectedday="4" id="set_services_selected_day4" name="set_services_selected_day4"  class="custom_checkbox" style="" autocomplete="off"> Thursday</label>&nbsp; &nbsp; &nbsp;                                                <legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox" for="set_services_selected_day5">
                        <input type="checkbox" data-slectedday="5" id="set_services_selected_day5" name="set_services_selected_day5"  class="custom_checkbox" style="" autocomplete="off"> Friday</label>&nbsp; &nbsp; &nbsp;                                                <legend class="screen-reader-text"><span></span></legend>                    
                    <label class="wpbc-form-checkbox" for="set_services_selected_day6">
                        <input type="checkbox" data-slectedday="6" id="set_services_selected_day6" name="set_services_selected_day6" class="custom_checkbox" style=""  autocomplete="off"> Saturday</label>&nbsp; &nbsp; &nbsp;                                </fieldset></div>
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
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Sunday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Sunday][]">
						
						<button class="add_field_button">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				<div id="days_div1" class="sunday_div">
				<label>Monday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_mon">
												
						<input type="time" class="check_valid"  id="appt_timesloat" name="start_srv_timesloat[Monday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]">
						
						<button class="add_field_button_mon">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				<div id="days_div2" class="sunday_div">
				<label>Tuesday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_tue">
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]">
						
						<button class="add_field_button_tue">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
				<div id="days_div3" class="sunday_div">
				<label>Wednesday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_wed">
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]">
						
						<button class="add_field_button_wed">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div> 
				
				<div id="days_div4" class="sunday_div">
				<label>Thursday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_thurs">
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Thursday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Thursday][]">
						
						<button class="add_field_button_thurs">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
				<div id="days_div5" class="sunday_div">
				<label>Friday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_fri">
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Friday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Friday][]">
						
						<button class="add_field_button_fri">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
				
				<div id="days_div6" class="sunday_div">
				<label>Saturday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_sat">
												
						<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Saturday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Saturday][]">
						
						<button class="add_field_button_sat">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
					<div class=" form-row validate-required user-registration-validated" id="">
					 
					</div>
				</div>
				
			</div>
		</div>
			
        </div>


             
                  



		  


            <div class="flex items-center justify-end mt-4">
              <input type="hidden" value="yes" name="services_hours_add" />
              <input type="hidden" value="{{$user->id}}" name="user_id" />

                <x-button class="ml-4">
                    {{ __('Add Schedule') }}
                </x-button>
				
            </div>
                        <!--button class="btn btn-primary" type="submit"></button-->
                   </form>
				   @else
					   
				   <div class="action_edit">
				<span onclick="showField('schedule')" class="label wk_action" id="edit_link_schedule"> <em class="icon ni ni-edit"></em>
			</span>  

		
			<button id="update_button_schedule" class="button wk_mp_btn1" onclick="updateField('schedule','schedule_timeslot');" style="display:none" >
				<em class="icon ni ni-check-round"></em>
			</button>

			<button id="reset_button_schedule" type="reset" class="cancel" onclick="hideReset('schedule');" style="display:none">
				<em class="icon ni ni-cross-round"></em>
			</button>
			</div>
					<div id="view_schedule" class="panel-body">
			
              <div class="ur-form-row">
			<div id="unavailable_days" >
				
						<label for="user_login" class="ur-label"><span class="bld-txt">Available week days :</span>
						
						<?php 	echo implode(", ", $set_services_selected_day); ?></label>  
	             
			</div>
			
			<div id="timeslot_selected_id" >
			    
				<div class="ur-field-item">
				<label> <span class="bld-txt">Time Slot : </span>
				<?php 

foreach($service_timesloat as $key=>$slot){
	if (in_array($key, $set_services_selected_day))
  {
 ?>
				<div class="time-right-col">
				<label><?php echo  $key; ?>:</label>
				     <?php if(!empty($slot)){ foreach($slot as $slots){
						 echo $slots["start_time"].' - '.$slots["end_time"]."</br>";
					 }
					 }else{
						echo '9:00 - 18:00'; 
					 }  ?>
				</div>
  <?php } } ?>
  </label>
		</div>
				
			</div>
		</div>
			 </div>   
				<div id="edit_schedule" style="display:none;" class="panel-body">
			<form enctype="multipart/form-data" action="{{route('business_hours')}}" method="POST">
			@csrf
              <div class="ur-form-row">
			<div id="unavailable_days" >
				<div class="ur-field-item">
					<div class="form-row validate-required user-registration-validated" id="">
						<label for="user_login" class="ur-label">Available week days <abbr class="required" title="required">*</abbr></label>
						<fieldset>                    <legend class="screen-reader-text"><span></span></legend>
						
						<?php $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
foreach ($days as $key=>$day) {
		if (in_array($day, $set_services_selected_day))
  {
$selected="checked='checked'";	  

  }else{
	  $selected="";
  }	  ?>
	  
	 <label class="wpbc-form-checkbox" for="set_services_selected_day<?php echo $key;   ?>">
                        <input type="checkbox" data-slectedday="<?php echo $key;   ?>" id="set_services_selected_day<?php echo $key;   ?>" name="set_services_selected_day<?php echo $key;   ?>"  class="custom_checkbox" style="" <?php echo $selected ; ?> autocomplete="off"> <?php echo $day;  ?></label>  
	 <?php
 
  }  ?>  </fieldset></div>
				</div>
				
			</div>
			
			<div id="timeslot_selected_id" >
			
				<div class="ur-field-item">
				
				
				<div id="days_div0" style="<?php if(empty($service_timesloat['Sunday'])){  echo 'display:none';  }   ?>" class="sunday_div">
				<label>Sunday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field">
						<?php if(!empty($service_timesloat['Sunday'])){ foreach($service_timesloat['Sunday'] as $sun){  ?>						
						<input type="time" class="check_valid" value="<?php echo $sun['start_time'];  ?>" id="appt_timesloat"  name="start_srv_timesloat[Sunday][]">
						- 
						<input type="time" class="check_valid" value="<?php echo $sun['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Sunday][]"></br>
						<?php  } }else{ ?>

            <input type="time" class="check_valid"  id="appt_timesloat"  name="start_srv_timesloat[Sunday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Sunday][]">

						<?php  } ?>
						<button class="add_field_button">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
				
				
				<div id="days_div1" style="<?php if(empty($service_timesloat['Monday'])){  echo 'display:none';  }   ?>" class="sunday_div">
				<label>Monday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_mon">
<?php if(!empty($service_timesloat['Monday'])){ foreach($service_timesloat['Monday'] as $mon){  ?>
<input type="time" class="check_valid" value="<?php echo $mon['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Monday][]">
						- 
						<input type="time" value="<?php echo $mon['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]"></br>
<?php  } }else{ ?>
<input type="time" class="check_valid"   id="appt_timesloat" name="start_srv_timesloat[Monday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Monday][]">

<?php } ?>						
						
						
						<button class="add_field_button_mon">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				<div id="days_div2" style="<?php if(empty($service_timesloat['Tuesday'])){  echo 'display:none';  }   ?>" class="sunday_div">
				<label>Tuesday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_tue">
					<?php if(!empty($service_timesloat['Tuesday'])){ foreach($service_timesloat['Tuesday'] as $tue){  ?>
       <input type="time" class="check_valid" value="<?php echo $tue['start_time'];  ?>" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]">
						- 
						<input type="time" value="<?php echo $tue['end_time'];  ?>" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]"></br>
						
<?php  } }else{ ?>

<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]">
						
<?php } ?>							
						
						<button class="add_field_button_tue">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
				<div id="days_div3" style="<?php if(empty($service_timesloat['Wednesday'])){  echo 'display:none';  }   ?>" class="sunday_div">
				<label>Wednesday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_wed">
					<?php if(!empty($service_timesloat['Wednesday'])){ foreach($service_timesloat['Wednesday'] as $wed){  ?>
      <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $wed['start_time'];  ?>" name="start_srv_timesloat[Wednesday][]">
						- 
						<input type="time" class="check_valid" value="<?php echo $wed['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]"></br>
						
						
<?php  } }else{ ?>

<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]">
						
<?php } ?>									
						
						<button class="add_field_button_wed">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div> 
				
				<div style="<?php if(empty($service_timesloat['Thursday'])){  echo 'display:none';  }   ?>" id="days_div4" class="sunday_div">
				<label>Thursday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_thurs">
					<?php if(!empty($service_timesloat['Thursday'])){ foreach($service_timesloat['Thursday'] as $thu){  ?>
    <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $thu['start_time'];  ?>" name="start_srv_timesloat[Thursday][]">
						- 
						<input type="time" class="check_valid" value="<?php echo $thu['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Thursday][]"></br>
						
						
<?php  } }else{ ?>

<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Thursday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Thursday][]">
											
<?php } ?>									
						
						<button class="add_field_button_thurs">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
				<div style="<?php if(empty($service_timesloat['Friday'])){  echo 'display:none';  }   ?>" id="days_div5" class="sunday_div">
				<label>Friday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_fri">
								<?php if(!empty($service_timesloat['Friday'])){ foreach($service_timesloat['Friday'] as $fri){  ?>
   <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $fri['start_time'];  ?>" name="start_srv_timesloat[Friday][]">
						- 
						<input type="time" class="check_valid" value="<?php echo $fri['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Friday][]"></br>
						
				
						
						
<?php  } }else{ ?>

<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Friday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Friday][]">
						
															
<?php } ?>							
								<button class="add_field_button_fri">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
				
				<div style="<?php if(empty($service_timesloat['Saturday'])){  echo 'display:none';  }   ?>" id="days_div6" class="sunday_div">
				<label>Saturday</label>
				<div class="input_fields_wrap timeslotSunday">
				<div class="input_custom_field_sat">
					<?php if(!empty($service_timesloat['Saturday'])){ foreach($service_timesloat['Saturday'] as $sat){  ?>
   <input type="time" class="check_valid" id="appt_timesloat" value="<?php echo $sat['start_time'];  ?>" name="start_srv_timesloat[Saturday][]">
						- 
						<input type="time" class="check_valid" value="<?php echo $sat['end_time'];  ?>" id="appt_timesloat" name="end_srv_timesloat[Saturday][]"></br>
						
				
						
						
<?php  } }else{ ?>

<input type="time" class="check_valid" id="appt_timesloat" name="start_srv_timesloat[Saturday][]">
						- 
						<input type="time" class="check_valid" id="appt_timesloat" name="end_srv_timesloat[Saturday][]">
																			
<?php } ?>									
						
						<button class="add_field_button_sat">Add More</button>						
					 </div>
				
				
				</div>
				
				
				</div>
				
				 <div class="flex items-center justify-end mt-4">
              <input type="hidden" value="yes" name="services_hours_add" />
              <input type="hidden" value="{{$user->id}}" name="user_id" />

                <x-button class="ml-4">
                    {{ __('Update Shedule') }}
                </x-button>
				
            </div>
				
					
				</div>
				
			</div>
		</div>
		</form>
			 </div>  
				  
				  
				  
				  
				  
				  
				   
				   @endif
                </div>
            </div>
        </div>
    </div>
</div>
</div>

</x-app-layout>
 @if($set_services_selected_day=='')
<style>
.sunday_div {
	display:none;
}
</style>
@endif
<script>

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
			jQuery(wrapper).append('<div class="input_custom_field"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Sunday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Sunday][]"><a href="#" class="remove_field">Remove</a></div>'); //add input box
	
		}
	});
	var y = 1; //initlal text box count
	jQuery(add_button_mon).click(function(e){ //on add input button click
		e.preventDefault();
		if(y < max_fields){ //max input box allowed
			y++; //text box increment
			jQuery(wrapper_mon).append('<div class="input_custom_field_mon"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Monday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Monday][]"><a href="#" class="remove_field_mon">Remove</a></div>'); //add input box
	
		}
	});
	var z = 1; //initlal text box count
	jQuery(add_button_tue).click(function(e){ //on add input button click
		e.preventDefault();
		if(z < max_fields){ //max input box allowed
			z++; //text box increment
			jQuery(wrapper_tue).append('<div class="input_custom_field_tue"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Tuesday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Tuesday][]"><a href="#" class="remove_field_tue">Remove</a></div>'); //add input box
	
		}
	});
	var t = 1; //initlal text box count
	jQuery(add_button_wed).click(function(e){ //on add input button click
		e.preventDefault();
		if(t < max_fields){ //max input box allowed
			t++; //text box increment
			jQuery(wrapper_wed).append('<div class="input_custom_field_wed"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Wednesday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Wednesday][]"><a href="#" class="remove_field_wed">Remove</a></div>'); //add input box
	
		}
	});
	var t = 1; //initlal text box count
	jQuery(add_button_thurs).click(function(e){ //on add input button click
		e.preventDefault();
		if(t < max_fields){ //max input box allowed
			t++; //text box increment
			jQuery(wrapper_thurs).append('<div class="input_custom_field_thurs"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Thursday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Thursday][]"><a href="#" class="remove_field_thurs">Remove</a></div>'); //add input box
	
		}
	});
	var t = 1; //initlal text box count
	jQuery(add_button_fri).click(function(e){ //on add input button click
		e.preventDefault();
		if(t < max_fields){ //max input box allowed
			t++; //text box increment
			jQuery(wrapper_fri).append('<div class="input_custom_field_fri"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Friday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Friday][]"><a href="#" class="remove_field_fri">Remove</a></div>'); //add input box
	
		}
	});
	var t = 1; //initlal text box count
	jQuery(add_button_sat).click(function(e){ //on add input button click
		e.preventDefault();
		if(t < max_fields){ //max input box allowed
			t++; //text box increment
			jQuery(wrapper_sat).append('<div class="input_custom_field_sat"><input type="time" id="appt_timesloat" name="start_srv_timesloat[Saturday][]"> - <input type="time" id="appt_timesloat" name="end_srv_timesloat[Saturday][]"><a href="#" class="remove_field_sat">Remove</a></div>'); //add input box
	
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

var $wk_jq=jQuery.noConflict();

			function hideReset(section_div) {
                var edit_section='#edit_'+ section_div;
                var view_section='#view_'+ section_div;

                var editLink="#edit_link_"+ section_div;
                var updateButton="#update_button_"+ section_div;
                var resetButton="#reset_button_"+ section_div;

                $wk_jq(edit_section).hide();
                $wk_jq(view_section).show();
                $wk_jq(editLink).show();
                $wk_jq(updateButton).hide();
                $wk_jq(resetButton).hide();
            }
			
            function showField(section_div)
            {
                var edit_section='#edit_'+ section_div;
                var view_section='#view_'+ section_div;

                var editLink="#edit_link_"+ section_div;
                var updateButton="#update_button_"+ section_div;
                var resetButton="#reset_button_"+ section_div;

                $wk_jq(edit_section).show();
                $wk_jq(view_section).hide();

                $wk_jq(editLink).hide();
                $wk_jq(updateButton).show();
                $wk_jq(updateButton).prop('disabled', false);//just in case
                $wk_jq(resetButton).show();
				 }


</script>
