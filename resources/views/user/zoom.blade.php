<x-app-layout>
<?php 
	$get_integrate_zoom = \App\Models\Business_profile::where('user_id', Auth::user()->id)->first()->integrate_zoom;
?>	
	<div class="payment-method_Dv">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="addpabel-image">


					<div class="integration_req pt-2">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" id="zoom_integration_not" onchange="zoom_integration_not()" @if($get_integrate_zoom == 0) checked @endif>
							<label class="form-check-label" for="zoom_integration_not">
								I do not need this integration (I do not deliver online services)
							</label>
						</div>
					</div>


					<x-slot name="header">     
					<h2 class="font-semibold text-xl text-gray-800 leading-tight"> {{ __('Zoom') }} </h2>  
				      </x-slot>
						<div class="py-4">
							<div class="custm_boxshadow border-gray-200 cstm-img_Add">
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
							<div class="card-bordered custm_radius_spr p-3 mb-4 img_validation">
							<h2 class="payment_title mb-3">Zoom Connect</h2>
								<a href="{{url('zoom_doc')}}" target="_blank" class="btn addimage_btn"><span>Click here to check zoom settings</span><em class="icon ni ni-arrow-right"></em></a>
							</div>
		                 
		             	 @if(!empty($zoom_details_shows) && $zoom_details_shows->connect_zoom == 'connected')
					<div class="nk-block">
			            <div class="row g-gs">

			            	<div class="col-md-12"><div class="card card-bordered card-full" style="background: #f0f0f0;">
			            		<div class="card-inner">
			            			<div class="card-title-group align-start mb-0"><div class="card-title">
			            				<h6 class="subtitle">you are connected with </h6></div>
			            				</div>
			            				<div class="card-amount">
			            					<span class="amount amt_sec">{{$userzoom_email}}</span>
			            				</div>
			            			</div>
			            		</div>
			            	</div>
						</div>
		          	</div>
          		@endif
				<form class="stripe_seting_Cstm" action="{{url('zoom')}}" method ="POST">
					<ul class="error">
						@foreach($errors->all() as $error)
						<li>{{ $error }}</li>
						@endforeach
					</ul>
				

					 @csrf
					<div class="iner_stripe_cstm">
					
						<!-- <input type="hidden"  value="stripe" name="payment_method" id="stripe">	
						<input type="hidden"  value="" name="id" id="validatedForm"> -->
						<input type="hidden"  value="@if(!empty ($zoom_details_shows->id)) {{$zoom_details_shows->id}} @endif" name="id" id="validatedForm">
<?php if($userzoom_email){
	$enter="";
	$class="field_readonly";
}else{
	$enter="Enter";
	$class="";
}  ?>
	                <div class="form-group">    
						<label class="form_label_strip" for="default-01"><?php echo $enter;  ?> Account ID:</label> 
					   	<div class="form-control-wrap">      
							<input  type="text" class="form-control cstm_input_form <?php echo $class;  ?>" name="account_id" class="account_id" id="account_id" placeholder="Eg: acc_XXXXXXXX" value="@if(!empty($zoom_details_shows->account_id)){{$zoom_details_shows->account_id}}@endif" <?php if(!empty($userzoom_email)){ echo 'readonly';}?>>    
						</div>     
					</div>

					<div class="form-group">    
						<label class="form_label_strip" for="default-01"><?php echo $enter;  ?> Client ID:</label> 
					   	<div class="form-control-wrap">      
							<input  type="text" class="form-control cstm_input_form <?php echo $class;  ?>" name="client_id" class="client_id" id="client_id" placeholder="Eg: ca_XXXXXXXX" value="@if(!empty($zoom_details_shows->client_id)){{$zoom_details_shows->client_id}}@endif" <?php if(!empty($userzoom_email)){ echo 'readonly';}?>>    
						</div>     
					</div>
					<div class="form-group">    
						<label class="form_label_strip" for="default-01"><?php echo $enter;  ?> Client Secret:</label> 
					   	<div class="form-control-wrap">      
						
							<input  type="text" class="form-control cstm_input_form <?php echo $class;  ?>" name="client_secret" class="client_secret" id="client_secret" placeholder="Eg: ca_XXXXXXXX" value="@if(!empty($zoom_details_shows->client_secret)){{$zoom_details_shows->client_secret}}@endif" <?php if(!empty($userzoom_email)){ echo 'readonly';}?>>    
						</div>     
					</div>
					<div class="row inercstm">
      <?php if(!empty($zoom_details_shows) && $zoom_details_shows->connect_zoom == 'connected'){  ?>
				<div class="icon_section">
					<span class="connect_icon">
                     <em class="icon ni ni-circle-fill"></em></span>
					 <span class="connect-txt">connected</span>
					</div>
					<div class="edit_acc_id">
					<button type="button"  id="mybutton_read" class="btn bstm_stripe_btns" value="button" >Edit Zoom Details</button> 
					<button type="submit" name="submit" id="mybutton2" class="btn bstm_stripe_btns" value="submit" style="display: none;">Update Zoom Details</button>
				      </div>
	  <?php  }else{

        
		  ?>
		  @if(empty($zoom_details_shows))
		  <div class="col-md-6 col-sm-6">
							<div class="cstmcontect_btns">
							<button type="submit" name="submit" id="mybutton" class="btn bstm_stripe_btns" value="submit" >Submit</button>
							</div>
						</div>	
         @else
			 @if(!empty($zoom_details_shows) && $zoom_details_shows->connect_zoom == 'connect')
		 <div class="col-md-6 col-sm-6">
							<div class="cstmcontect_btns">
							<button type="submit" name="submit" id="mybutton" class="btn bstm_stripe_btns" value="submit" >Update</button>
							</div>
						</div>	
						@endif
		@endif
	  <?php } ?>
					
						
						@if(!empty($zoom_details_shows) && $zoom_details_shows->connect_zoom == 'unauthorized')
						<div class="col-md-6 col-sm-6">
							<div class="cstmcontect_btns">
							<a href="{{url('zoom_connect')}}" class="btn btn-cstm-blue">Check Credentials</a>
							</div>
						</div>
						@endif
					</div>
					

					   
						</div>
					</form>
		
		
							</div>
						</div>
					</div>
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
		$("#client_id").removeAttr('readonly')
		$("#client_secret").removeAttr('readonly')
		$("#mybutton2").show();

	})
</script>

<script>
	function zoom_integration_not(){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var zoom_integration_not = '';
		if($('#zoom_integration_not').is(":checked")){
			zoom_integration_not = 0;
		}else{
			zoom_integration_not = 1;
		}
		$.ajax({
			url: "{{ url('zoom_integration_not') }}",
			type: 'POST',
			data: {
            _token: CSRF_TOKEN, 
            zoom_integration_not: zoom_integration_not,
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