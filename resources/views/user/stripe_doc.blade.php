<x-app-layout>   
<div class="payment-method_Dv">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
			<div class="addpabel-image">
				<x-slot name="header">     
					<h2 class="font-semibold text-xl text-gray-800 leading-tight"> {{ __('Stripe Documentaion') }} </h2>  
				</x-slot>
			     <div class="py-4">
				<div class="custm_boxshadow border-gray-200 cstm-img_Add">
				<div class="card-bordered custm_radius_spr p-3 mb-4 img_validation">
			<a href="{{url('zoom')}}" class="btn addimage_btn"><span>Go Back</span><em class="icon ni ni-arrow-left"></em></a>
		</div>
				 <div class="stripe_google_cstm">
		<div class="card-bordered custm_radius_spr p-3">
			<div class="row"> 
				<div class="col-lg-12">
				<h2 class="payment_title mb-3">Stripe Documentaion</h2>
				<div class="firds_sec">
				<h5>1. Create a Account On Stripe</h5>
				<ul>
					<li>a.) First Login or Sign Up to your Stripe account.<br>
				  	</li>

				  <li>b.) Go to the Stripe Dashboard.<br>
				  	<a href="https://dashboard.stripe.com/apikeys" target="_blank">https://dashboard.stripe.com/apikeys</a>
				  
				</li>
				  <li>c.) Create a secret key</li>
				  <li>d.) Then copy your secret key and publishable key to safe place</li>

				</ul>
				</div>
				<br>
				<div class="info_img"><img  src="{{ url('/') }}/images/image-1.png" /></div>
				<div class="info_img"><img src="{{ url('/') }}/images/image-2.png" /></div>
				<div class="info_img"><img  src="{{ url('/') }}/images/image-3.png" /></div>
               <div class="secnd_sec">
				<h5>2. Get your api key</h5>
				<ul>
				  <li>a.) Once you get your api key </li>
				  <li>b.) you can connect you account </li>
				  <li>c.) go to your profile dashboard </li>
				</ul>
             </div>
				</div>
			</div>
		</div>
				
				
				</div>
				</div>
			</div>	
			</div>
		</div>
	</div>
</div>

 </x-app-layout>
