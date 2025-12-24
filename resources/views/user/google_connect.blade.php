<x-app-layout>   
<?php 
	$get_integrate_calendar = \App\Models\Business_profile::where('user_id', Auth::user()->id)->first()->integrate_calendar;
?>	
<div class="payment-method_Dv">
	<div class="container">
		<div class="row">


			<div class="integration_req pt-2">
				<div class="form-check">
					<!-- if 0 then check -->
					<input class="form-check-input" type="checkbox" id="calendar_integration_not" onchange="calendar_integration_not()" @if($get_integrate_calendar == 0) checked @endif>
					<label class="form-check-label" for="calendar_integration_not">
						I do not need this integration (I will contact customers directly)
					</label>
				</div>
			</div>


			<div class="col-lg-12">
				<x-slot name="header">     
					<h2 class="font-semibold text-xl text-gray-800 leading-tight"> {{ __('Google Calendar') }} </h2>  
				</x-slot>
			</div>
		</div>
		@if(session()->has('message'))
		<div class="alert alert-success">
			{{ session()->get('message') }}
		</div>
		@endif
		<ul class="error">
			@foreach($errors->all() as $error)
			<li>{{ $error }}</li>
			@endforeach
		</ul>

		<div class="py-4">
			<div class="paymnt_stripe border-gray-200">
				<div class="row">
					<div class="col-lg-6 col-md-6">
						<div class="div2_strip border card-bordered text-center p-4">    
							 <h2 class="stripe_head">Google Calendar</h2>     
							 <p class="stripe_para">Please manage your google calendar</p>
							 @if($connectUri !='')   
							 <div class="flex-col py-3">
								<a href="{{ $connectUri }}" class="btn btn-cstm-blue">Connect</a>        
							 </div>
							 @else
							 <div class="flex-col py-3">
								<a href="{{url('cal_disconnect')}}" onclick="return confirm('Are you sure you want to disconnect account?');" class="btn btn-cstm-blue">Disconnect</a>        
							 </div>
							
							 @endif      
						 </div>
					</div>
					
                   <div class="col-lg-6 col-md-6">
						<div class="div2_strip border card-bordered text-center p-4 mail_sec">
						@if($connected_email)  
							 <p>You are currently connected to</p>
							 <h6> {{$connected_email}} </h6>
							 @else
							 <p>You are currently not connected</p>
							 @endif
						 </div>
					</div>
				
				</div>
			</div>
		</div>
	</div>
</div>

 </x-app-layout>

 <script>
	function calendar_integration_not(){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var calendar_integration_not = '';
		if($('#calendar_integration_not').is(":checked")){
			calendar_integration_not = 0;
		}else{
			calendar_integration_not = 1;
		}
		$.ajax({
			url: "{{ url('calendar_integration_not') }}",
			type: 'POST',
			data: {
            _token: CSRF_TOKEN, 
            calendar_integration_not: calendar_integration_not,
            user_id: '{{Auth::user()->id}}',
		},
		success: function (data) {
			location.reload();
		},
		error: function (error) {

		}
      });
	}

</script>

