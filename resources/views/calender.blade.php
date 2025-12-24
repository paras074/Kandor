<x-kandoruser-layout> 
<style>
.booking-block {
display:none;
}
.footer {
    padding:  0 !important; 
    margin:  0 !important; 
}
</style>
<?php 
$users_data=$userlist;
$all_services = array();
$disabledays = array(); 
if(!empty($users_data->service_categories)){
    $all_services=unserialize($users_data->service_categories);
}
$disabledates = '["'.implode('","', $arr_date).'"];';
if(!empty($users_data->set_services_selected_day)){
    $disabledays=unserialize($users_data->set_services_selected_day);
}
$string_input="";
$days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

$all_disable_days = array_diff($days, $disabledays);
if(!empty($all_disable_days)){
    foreach ($all_disable_days as $key=>$day) {
    // if (in_array($day, $disabledays))
    // {
        if($string_input==""){
            $string_input .="day != ".$key;
        }else{
            $string_input .=" && day != ".$key; 
        }
   // }
}
}else{
    $string_input .="day != 7";
}


$OptionsArray = timezone_identifiers_list();

//$selected=$selected_timezone;
        $select= '<select onchange="select_timezone(this.value)" id="Selecttimezone_id" name="Selecttimezone">';
        //  while (list($i, $arg) = each($args)) { 
        // while (list ($key, $row) = each ($OptionsArray) ){
        foreach ($OptionsArray as $key => $row) {
            $select .='<option value="'.$row.'"';
            $select .= 'checked="checked"';
            $select .= '>'.$row.'</option>';
        } 
          
        $select .='</select>';

                            $currsymbol = 'GBP';
                            if(isset($_SESSION['currency'])){
                                if($_SESSION['currency'] == 'gbp'){
                                    $currsymbol = 'GBP';
                                }
                                if($_SESSION['currency'] == 'usd'){
                                    //1 gbp = 1.27 usd
                                    $currsymbol = 'USD';
                                }
                            }

?>

<!--User Profile Starts Here-->
<div class="banner_calender">
	<div class="calender_caption">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<div class="calendar_header">
						<h2 class="calendr_titles">Complete your booking</h2>
					</div> 
				</div>
			</div>
		</div>
	</div>
</div>

<!--User Profile Ends Here-->


<!--Calendar Starts Here-->

<div class="calender_date_cstm">
	<div class="container">
		<div class="row both_section">
			
            <!--Calendar Form Starts Here-->
			<div class="col-lg-6 col-md-12">	
				<div class="cal-new-left">			
						 <div class="user_prof_wraper" id="user-profile-wrapper">
								<div class="user_profile">
									<div class="ser-cls"></div>
									<div class="selectcstm_sct mb-4">
									<label class="block cstmdate_labl"> Select Service </label>
									<select class="dateservices" onchange="select_service(this.value)" id="Selectservice_id" name="Selectservice_id" style="pointer-events: none;">
										<option value="" > Select Service</option>
										@foreach($all_services as $key=>$service)
											<?php 
												$hours_in_minutes = intval($service['hours']) * 60;
												$total_minutes = $hours_in_minutes + intval($service['minutes']); 
												$service_interval = $total_minutes;
											?>
											@if ($service['service_type'] != 'option3' && $service['service_type'] != 'option4')
												<option data-interval="<?= $service_interval ?>"  data-val="<?= $service['service_type'] ?>" value="{{$key}}" id="service_name" <?php if($servicecat_id == $key){ echo "selected";}?>>{{$service['name']}}</option>
											@endif
										@endforeach
									</select>
									<input type="hidden" id="service_id" name="service_id" value="{{$servicecat_id}}">
									</div>
								</div>
							</div>							
							<div id="calendar-form-wrapper" class="wrapr_calen_frm">
								<div class="forms_calendr" id="calander_form" style="display:none" >
									<div class="req-cls"></div>
									<form class="payformcstm" id="payForm" method="post">
										@csrf
										<div class="col-md-12 booking_class">
											<span>Available Booking on </span>
										
										</div>
									
										<div class="row date_class"> 
										<div class="col-md-6">
										<p class="calndr_trty">Date</p>
										<span class="calndr_titles" id="selected_date">April 15, 2021</span>
										</div>
										
										<div class="col-md-6">
										
										<div class="booked-appt-list">
											<input type="hidden" id="service_amount" value="{{$servicecat_cost}}" name="service_amount">

											<input type="hidden" id="service_status" value="{{$servicecat_status}}" name="servicecat_status">



											<input type="hidden" id="service_currency" value="{{$currsymbol}}" name="service_currency">
											<div class="apoint_amount">
											<p class="calndr_trty">Amount</p>
												<span id="amount_display">{{$servicecat_cost}} {{$currsymbol}}</span>
											</div>   

										
											
										</div>
										</div>
										</div>
										
											<div class="booked_apointments">
												<div class="booked-appointment-details" data-appt-key="0">
													<p class="calndr_trty">Available Slots: </p>
													<div class="createcstm_slot" id="time_slot_create">
													 
													</div>
													<input type="hidden" id="user_calendar_id" name="user_calendar_id" value="<?php if(!empty($users_data)){ echo $users_data->id; }   ?>">
													<input type="hidden" id="selected_date_input" name="selected_date" value="">
													<input type="hidden" id="bookingservice_name" name="bookingservice_name" value="">

													<input type="hidden" id="select_timeslot_id" name="select_timeslot_id" value="">


												</div>
											</div>

											<div class="no-slot" style="display:none">
											<strong class="slot_titles">No Slots Found</strong>
											</div>
										<input type="hidden" name="action" value="user_booking_submit">
									</form>

									<div class="field_btncstm">
									
										@if (Auth::check())
										
										 @if(Auth::user()->roles =='guest')
											@if(Auth::user()->email_verify !='1')
											<h6 class="calndr_titles" style="color:red;"><span>Please Verify your email id.</span></h6>

											@else
												@if(Auth::user()->user_status =='unapproved')
												<h6 class="calndr_titles" style="color:red;"><span>Please wait For your account Active.</span></h6>
												@elseif(Auth::user()->user_status =='Rejected')
													<h6 class="calndr_titles" style="color:red;"><span>Your Account is rejected.</span></h6>
												@else
												<button class="btn requestbtn_cstm" id="submit-request-appointment" onclick='pay_now()'>Request Appointment</button>

												@endif
											 @endif
											 
										 @endif


										 @else
											<input type="hidden" id="user_id" name="user_id" value="">
												<a href="{{ route('login') }}" class="btn cstmloginr">Login for booking </a>
											@endif
										<a href="{{ url('pay_now') }}" class="btn paycheckout_cstm" id="submit-request-checkout" style="display: none;">Proceed to checkout</a>
									</div>
								</div>
							</div>
			</div>
			</div>
            <div class="reusecolm col-lg-6 col-md-12" style="display: none">
			    <div class="cal-new-right">
					<div class="wrapper_calendar" id="calendar-wrapper">
						<div id='calendar'></div>
					</div>
				</div>
            </div>
            <!--Calendar Ends Here-->
		</div>
	</div>
</div>
<!--Calendar Form Ends Here-->

</x-kandoruser-layout>

<!--https://www.plus2net.com/jquery/msg-demo/date-picker-themes.php?type=16---->
<link href="https://code.jquery.com/ui/1.12.1/themes/redmond/jquery-ui.css" rel="stylesheet" />
<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/redmond/jquery-ui.css" rel="stylesheet" />
<!-- <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<link href="https://code.jquery.com/ui/1.12.1/themes/ui-lightness/jquery-ui.css" rel="stylesheet"/>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous" ></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"crossorigin="anonymous"referrerpolicy="no-referrer">
</script>
<script>

 
$(document).ready(function() {

$( "#calendar" ).datepicker({
    dateFormat: 'yy-mm-dd',
    minDate: "+1",
    maxDate:"+1m",
    beforeShowDay: function(date) {
        var day = date.getDay();
        var disabledDates = <?php echo $disabledates ?>;
        var dateString = jQuery.datepicker.formatDate('yy-mm-dd', date);
        var isDisabledDayOfWeek = <?php echo $string_input;  ?>;
        var isDisabledDate = ($.inArray(dateString, disabledDates) !== -1);
        return [
        isDisabledDayOfWeek && !isDisabledDate, 
        isDisabledDayOfWeek ? 'disabled-day-of-week' : '', 
        isDisabledDate ? 'disabled-date' : '' 
      ];

          //  return [(<?php echo $string_input;  ?>)];
        },
    onSelect: function(dateText) {
    
        var user_cal_id=jQuery("#user_calendar_id").val();
        var service_id=jQuery("#service_id").val();
        data_val = jQuery('#Selectservice_id  option:selected').attr("data-val");
        data_interval = jQuery('#Selectservice_id  option:selected').attr("data-interval");

        if(service_id == ''){
            $(".ser-cls").html('<p class="alert alert-danger" >Please select service!</p>');
            return false;
        }else{
            $(".ser-cls").html('')
        }
        
        // console.log(dateText)
        
        var form_data = new FormData();
        
        form_data.append("start_date",dateText );
        form_data.append("user_cal_id",user_cal_id );
        form_data.append("service_id",service_id );
        form_data.append("_token", '{{ csrf_token() }}');
        form_data.append("data_val", data_val);
        form_data.append("data_interval", data_interval);
        
        $.ajax({        
            url:"{{ url('user_booking_slot') }}",
            type: "POST",
             data : form_data,
            contentType: false,
            cache: false,
            processData: false,   
            success:function(response)
            {  
                jQuery("#time_slot_create").html(response);

               setTimeout(() => {
                    if (jQuery("#time_slot_create").find(".appointment-info").length > 0) {
                        $(".booked_apointments").show(); 
                        $(".field_btncstm").show(); 
                        $(".no-slot").hide(); 
                    }else{
                        $(".no-slot").show(); 
                        $(".booked_apointments").hide(); 
                        $(".field_btncstm").hide(); 
                    }
               }, 10);
                jQuery("#selected_date").html(dateText);
            
                jQuery("#selected_date_input").val(dateText);
                
                
                jQuery(".reusecolm").removeClass("col-md-12");
                jQuery(".reusecolm").addClass("col-md-12");
                jQuery("#calander_form").show();

                jQuery('input#slot_id').on('change', function() {
                    $('input[name="select_timeslot"]').not(this).prop('checked', false);
                });
            }
        });

    }
})

})

</script>


<script>

$(document).ready(function() {
    var Selectservice_id_val = $('#Selectservice_id').val();
    if(Selectservice_id_val != ''){
        select_service(Selectservice_id_val)
    }
});
    
function select_service(service){
    
    var user_cal_id=jQuery("#user_calendar_id").val();
    data_val = jQuery('#Selectservice_id  option:selected').attr("data-val");
    data_interval = jQuery('#Selectservice_id  option:selected').attr("data-interval");
    var service_id=jQuery("#service_id").val();
    var currsymbol= `{{$currsymbol}}`;
    var form_data = new FormData();
    form_data.append("user_cal_id",user_cal_id );
    form_data.append("service_id",service );
    form_data.append("_token", '{{ csrf_token() }}');
    form_data.append("data_val", data_val);
    form_data.append("data_interval", data_interval);

    $('input[name="service_id"]').val(service)
    $.ajax({        
            url:"{{ url('user_service_slot') }}",
            type: "POST",
            dataType:'json',
            data : form_data,
            contentType: false,
            cache: false,
            processData: false,   
            success:function(response)
            {  
                var amt = response.selected_price+" "+currsymbol;
                jQuery("#service_amount").val(response.selected_price);
                jQuery("#amount_display").html(amt);
                jQuery("#time_slot_create").html("");
                // console.log(response);
                if(response.selected_type === true){
                    $(".reusecolm").show();
                }else{
                     $(".reusecolm").hide();                     
                     var op = $(".disabled-day-of-week[data-month]")[0].click();                     
                }
            
             }
        });
}


  function pay_now() {
        var price = $("#service_amount").val();
        var serviceid = $("#service_id").val();
        var profile_id=jQuery("#user_calendar_id").val();
        var booking_date=jQuery("#selected_date_input").val();
        var slot_id = jQuery("input[name='select_timeslot']:checked").val();
        if(jQuery("input[name='select_timeslot']:checked").length == 0){
            $(".req-cls").html('<p class="alert alert-danger" >Please select slot!</p>');
            return false;
        }

        if(jQuery("input[name='select_timeslot']:checked").length > 1){
            $(".req-cls").html('<p class="alert alert-danger" >Please select only one slot at a time!</p>');
            return false;
        }
		var currsymbol= `{{$currsymbol}}`;

		var lockey= `{{$lockey}}`;
		var rec= `{{$rec}}`;
		var def_rec= `{{$def_rec}}`;
		var pil= `{{$pil}}`;
		var mo= `{{$mo}}`;

		var service = jQuery('#Selectservice_id :selected').text();
        //var service = jQuery("#service_name").text();
        var service_name=jQuery("#bookingservice_name").val(service);
           
        sessionStorage.setItem("select_timeslot_id", slot_id);

        // if(rec == 1){
        //     var url = `{{ url('checkout') }}/`+slot_id+`?date=`+booking_date+`&sp=`+profile_id+`&key=`+serviceid+`&currency=`+currsymbol+`&rec=`+rec+`&pil=`+pil+`&mo=`+mo;
        // }else{
        //     var url = `{{ url('checkout') }}/`+slot_id+`?date=`+booking_date+`&sp=`+profile_id+`&key=`+serviceid+`&currency=`+currsymbol;
        // }


        // if(def_rec == 1){
        //     var url = `{{ url('checkout') }}/`+slot_id+`?date=`+booking_date+`&sp=`+profile_id+`&key=`+serviceid+`&currency=`+currsymbol+`&def_rec=`+def_rec+`&mo=`+mo;
        // }else{
        //     var url = `{{ url('checkout') }}/`+slot_id+`?date=`+booking_date+`&sp=`+profile_id+`&key=`+serviceid+`&currency=`+currsymbol;
        // }


        // if(lockey != ''){

        //     if(rec == 1){
        //         var url = `{{ url('checkout') }}/`+slot_id+`?date=`+booking_date+`&sp=`+profile_id+`&key=`+serviceid+`&lockey=`+lockey+`&currency=`+currsymbol+`&rec=`+rec+`&pil=`+pil+`&mo=`+mo;
        //     }else{
        //         var url = `{{ url('checkout') }}/`+slot_id+`?date=`+booking_date+`&sp=`+profile_id+`&key=`+serviceid+`&lockey=`+lockey+`&currency=`+currsymbol;
        //     }

        //     if(def_rec == 1){
        //         var url = `{{ url('checkout') }}/`+slot_id+`?date=`+booking_date+`&sp=`+profile_id+`&key=`+serviceid+`&lockey=`+lockey+`&currency=`+currsymbol+`&def_rec=`+def_rec+`&mo=`+mo;
        //     }else{
        //         var url = `{{ url('checkout') }}/`+slot_id+`?date=`+booking_date+`&sp=`+profile_id+`&key=`+serviceid+`&lockey=`+lockey+`&currency=`+currsymbol;
        //     }

        // }



        let baseUrl = `{{ url('checkout') }}/${slot_id}`;
        let params = new URLSearchParams();

        params.append('date', booking_date);
        params.append('sp', profile_id);
        params.append('key', serviceid);
        params.append('currency', currsymbol);

        // Conditionally add parameters
        if (lockey) {
            params.append('lockey', lockey);
        }

        if (rec == 1) {
            params.append('rec', rec);
            params.append('pil', pil);
            params.append('mo', mo);
        }

        if (def_rec == 1) {
            params.append('def_rec', def_rec);
            params.append('mo', mo);
        }

        // Final URL
        let url = `${baseUrl}?${params.toString()}`;

        // console.log(url);
        // return false;

        $('#payForm').attr('action',url)
        $('#payForm').submit()
    }
</script>
<script>

    $('input#slot_id').on('change', function() {
        $('input[name="select_timeslot"]').not(this).prop('checked', false);
    });


</script>