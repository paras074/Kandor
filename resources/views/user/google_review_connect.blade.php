<x-app-layout>   
	
<div class="payment-method_Dv">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<x-slot name="header">     
					<h2 class="font-semibold text-xl text-gray-800 leading-tight"> {{ __('Google Review') }} </h2>  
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
							 <h2 class="stripe_head">Google Review</h2>     
							 <p class="stripe_para">Please manage your google review</p>
							 @if($connectUri !='')   
							 <div class="flex-col py-3">
								<a href="{{ $connectUri }}" class="btn btn-cstm-blue">Connect</a>        
							 </div>
							 @else
							 <div class="flex-col py-3">
								<a href="{{url('review_disconnect')}}" onclick="return confirm('Are you sure you want to disconnect account?');" class="btn btn-cstm-blue">Disconnect</a>        
							 </div>
							
							 @endif      
						 </div>
					</div>
					
                   <div class="col-lg-6 col-md-6">
						<div class="div2_strip border card-bordered text-center p-4 mail_sec">
						
					</div>
				
				</div>
			</div>
		</div>
	</div>
</div>

 </x-app-layout>


