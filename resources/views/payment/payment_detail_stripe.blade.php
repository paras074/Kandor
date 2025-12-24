<x-app-layout>
	<div class="payment_stripe_Main py-4">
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
		
		@if(session()->has('error'))
		<div class="alert alert-danger">
			{{ session()->get('error') }}
		</div>
		@endif
		<ul class="error">
			@foreach($errors->all() as $error)
			<li>{{ $error }}</li>
			@endforeach
		</ul>
		<div class="stripe_block_cstm">
			<div class="row">
				<div class="col-lg-12">
					<form class="stripe_seting_Cstm" action="{{url('payment-detail')}}" method ="POST">
					
					<div class="card-bordered custm_radius_spr p-3 mb-4 img_validation">
					<h2 class="payment_title">Setting Stripe</h2>
								<a href="{{url('stripe_doc')}}" target="_blank" class="btn addimage_btn"><span>Click here to check Stripe settings</span><em class="icon ni ni-arrow-right"></em></a>
							</div>
					 @csrf
					<div class="iner_stripe_cstm card-bordered" style="margin-bottom: 20px;">
						<div class="cstm_check_Div">
						<input class="switch" name="active_status" <?php if( !empty($payment_details_show) &&  $payment_details_show->active_status=='on'){ echo 'checked'; } ?> type="checkbox" id="myCheckbox"      >
						<label class="labalclass">Tick To Disable Stripe</label>
<?php if(!empty($payment_details_show) && $payment_details_show->connect_stripe == 'connected'){  
$enter="";
}else{
	$enter="Enter";
}  ?>
						</div>
						<input type="hidden"  value="stripe" name="payment_method" id="stripe">	
						<input type="hidden"  value="@if(!empty ($payment_details_show->id)) {{$payment_details_show->id}} @endif" name="id" id="validatedForm">

					<div class="form-group">    
						<label class="form_label_strip" for="default-01">{{$enter}} Your account id:</label> 
					   <div class="form-control-wrap">      
							<input  type="text" class="form-control cstm_input_form <?php if(!empty($payment_details_show) && $payment_details_show->connect_stripe == 'connected'){ echo 'field_readonly';}?>" name="account_id" class="account_id" id="account_id" placeholder="Eg: acc_XXXXXXXX" value="@if(!empty($payment_details_show->account_id)){{$payment_details_show->account_id}}@endif" <?php if(!empty($payment_details_show) && $payment_details_show->connect_stripe == 'connected'){ echo 'readonly';}?>>    
						</div>     
					</div>
					<div class="form-group">    
						<label class="form_label_strip" for="default-01">{{$enter}} Your Stripe Key:</label> 
					   <div class="form-control-wrap">      
							<input  type="text" class="form-control cstm_input_form <?php if(!empty($payment_details_show) && $payment_details_show->connect_stripe == 'connected'){ echo 'field_readonly';}?>" name="stripe_key" class="stripe_key" id="stripe_key" placeholder="Eg: pk_live_XXXXXXXX" value="@if(!empty($payment_details_show->stripe_key)){{$payment_details_show->stripe_key}}@endif" <?php if(!empty($payment_details_show) && $payment_details_show->connect_stripe == 'connected'){ echo 'readonly';}?>>    
						</div>     
					</div>
					<div class="form-group">    
						<label class="form_label_strip" for="default-01">{{$enter}} Your Stripe Secret Key: </label> 
					   <div class="form-control-wrap">      
							<input  type="text" class="form-control cstm_input_form <?php if(!empty($payment_details_show) && $payment_details_show->connect_stripe == 'connected'){ echo 'field_readonly';}?>" name="stripe_secret_key" class="stripe_secret_key" id="stripe_secret_key" placeholder="Eg: sk_live_XXXXXXXX" value="@if(!empty($payment_details_show->stripe_secret_key)){{$payment_details_show->stripe_secret_key}}@endif" <?php if(!empty($payment_details_show) && $payment_details_show->connect_stripe == 'connected'){ echo 'readonly';}?>>    
						</div>     
					</div>
					
		
				@if(!empty($payment_details_show)&& isset($payment_details_show->connect_stripe) ) 
					<?php if( !empty($payment_details_show) &&  $payment_details_show->connect_stripe=='connect'){  ?>
                     <div class='card mt-5' style='width: 12rem;'>
							<a href='{{ $connectUri }}' class="img-gradient">
								<img src="{{ asset('images/Stripe_button.png') }}" class='img-thumbnail' alt='Connect With Stripe' />
							</a>
						</div>
					<?php   }else if($payment_details_show->connect_stripe=='unauthorized'){   ?> 
					<div class="edit_stripe_btn">
					<button type="submit" name="update" id="mybutton" class="btn bstm_stripe_btns" value="submit" >Edit</button> 
					
					<?php }else{ ?>
					<div class="icon_section">
					<span class="connect_icon">
                     <em class="icon ni ni-circle-fill"></em></span>
					 <span class="connect-txt">connected</span>
					</div>
					
					
					</div>
					
					<div class="edit_acc_id">
					<button type="button" name="update" id="mybutton_read" class="btn bstm_stripe_btns" value="button" >Edit Stripe Details</button> 
					<button type="submit" name="update" id="mybutton2" class="btn bstm_stripe_btns" value="submit" style="display: none;">Update Stripe Details</button>
				      </div>
						<?php } ?>
 
				@else
				<button type="submit" name="submit" id="mybutton" class="btn bstm_stripe_btns" value="submit" >Next</button> 	
					
                    @endif
					 
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
<script type="text/javascript">
	
	$("#mybutton_read").click(function(){
		$("#mybutton_read").hide();
		$(".cstm_input_form").removeClass('field_readonly');
		$("#account_id").removeAttr('readonly')
		$("#stripe_key").removeAttr('readonly')
		$("#stripe_secret_key").removeAttr('readonly')
		$("#mybutton2").show();

	})
</script>

