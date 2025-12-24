<x-app-layout>
	<div class="payment_paypal_Main">
		<x-slot name="header">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
				{{ __('payment') }}
			</h2>
		</x-slot>
	   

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
		<div class="paypal_block_cstm">
			<div class="row"> 
				<div class="col-lg-12">
					<form class="paypal_seting_Cstm" action="{{url('payment-detail')}}" method ="POST">
						<h2 class="payment_title mb-3">Setting Paypal</h2>
						 @csrf
						<div class="iner_paypal_cstm">
						<div class="cstm_check_Div">
						<input class="switch"  name="active_status" type="checkbox" id="myCheckbox"  <?php if( !empty($payment_details_show) &&  $payment_details_show->active_status=='on'){ echo 'checked'; } ?> >
						<label class="labalclass">Tick To Disable Paypal</label> 
						</div>
						 <input type="hidden"  value="paypal" name="payment_method" id="paypal">	
						 <input type="hidden"  value="@if(!empty ($payment_details_show->id)) {{$payment_details_show->id}} @endif" name="id" id="validatedForm">

						<div class="form-group">    
							<label class="form_label_strip" for="default-01">Enter Your Paypal id</label> 
						   <div class="form-control-wrap">      
								<input type="text" class="form-control cstm_input_form" name="account_id" class="account_id" id="account_id" placeholder="Eg: ca_XXXXXXXX" value="@if(!empty ($payment_details_show->account_id)) {{$payment_details_show->account_id}} @endif" >    
							</div>     
						</div>
						<button type="submit" name="submit" id="mybutton" class="btn cstm_paypal_btns" value="submit" >Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>

<style>
label.labalclass {
    margin-left: 14px;
}
</style>
