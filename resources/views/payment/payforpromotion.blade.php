<x-app-layout>   
<?php 
	$get_integrate_payment = \App\Models\Business_profile::where('user_id', Auth::user()->id)->first()->integrate_payment;
?>	
<div class="payment-method_Dv">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<x-slot name="header">     
					<h2 class="font-semibold text-xl text-gray-800 leading-tight"> {{ __('payment') }} </h2>  
				</x-slot>
			</div>
		</div>
			@if ($message = Session::get('success'))
<div class="font-medium text-green-600 msg_txt">
	
        <strong>{{ $message }}</strong>
</div>
@endif

@if ($error = Session::get('error'))
<div class="font-medium text-red-600 ">
    
        <strong>{{ $error }}</strong>
</div>
@endif



		
			<div class="paymnt_stripe border-gray-200">

			<div class="integration_req pt-2 pb-2">
				<div class="form-check">
					<input class="form-check-input" type="checkbox" id="payment_integration_not" onchange="payment_integration_not()" @if($get_integrate_payment == 0) checked @endif>
					<label class="form-check-label" for="payment_integration_not">
						I do not need this integration (pay me monthly via bank transfer)
					</label>
				</div>
			</div>



			<div class="nk-block">
             <div class="row">

            	<div class="col-md-6 pb-2 pt-2">
					<div class="card card-bordered card-full">
            		<div class="card-inner">
            			<div class="card-title-group align-start mb-0"><div class="card-title">
            				<h6 class="subtitle">Pending funds</h6></div>
            				<div class="card-tools"><em class="card-hint icon ni ni-help-fill" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Total Deposited" data-bs-original-title="This is the balance that is pending, soon to be in your available funds.">
            					
            				</em></div></div>
            				<div class="card-amount">
            					<span class="amount"> {{$pending_amt}} <span class="currency currency-usd">GBP</span></span>
            				</div>
            			</div>
            		</div>
            	</div>

            	<div class="col-md-6 pb-2 pt-2">
					<div class="card card-bordered card-full">
            		<div class="card-inner">
            			<div class="card-title-group align-start mb-0"><div class="card-title">
            				<h6 class="subtitle">Stripe Available Funds</h6></div>
            				<div class="card-tools"><em class="card-hint icon ni ni-help-fill" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Total Deposited" data-bs-original-title="This is the balance of your account, you can withdraw this amount at any time.">
            					
            				</em></div></div>
            				
							<div class="card-amount withdraw_main">
            					<span class="amount"> {{$available_balance}} <span class="currency currency-usd">GBP</span></span>
                      @if($available_balance)
				                  <a href="{{url('withdraw')}}" class="btn withdraw">Withdraw</a>
                          @endif
            				</div>
            			</div>
            		</div>
            	</div>
            </div>
          </div>


				<div class="row">
					<div class="col-lg-6 col-md-6">
						<div class="div2_strip border card-bordered text-center p-4">    
							 <h2 class="stripe_head">Stripe</h2>     
							 <p class="stripe_para">Please manage your Stripe</p>        
							 <!--<input class="switch" name="checkbox" type="checkbox" value="on">  -->   
							 <div class="flex-col py-3">          
								<a href="{{url('payment-detail')}}" class="btn btn-cstm-blue">Manage</a>        
							 </div>      
						 </div>
					</div>
					@if($stripe_email)
				  <div class="col-lg-6 col-md-6">
						<div class="div2_strip border card-bordered text-center p-4 mail_sec">  
							 <p>You are currently connected to</p>
							<h6> {{$stripe_email}}</h6>
						 </div>
					</div>
					@endif
				</div>
			</div>
		
	</div>
</div>

 </x-app-layout>

 <script>
	function payment_integration_not(){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var payment_integration_not = '';
		if($('#payment_integration_not').is(":checked")){
			payment_integration_not = 0;
		}else{
			payment_integration_not = 1;
		}
		$.ajax({
			url: "{{ url('payment_integration_not') }}",
			type: 'POST',
			data: {
            _token: CSRF_TOKEN, 
            payment_integration_not: payment_integration_not,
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