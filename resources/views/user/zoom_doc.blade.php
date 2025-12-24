<x-app-layout>   
<div class="payment-method_Dv">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
			<div class="addpabel-image">
				<x-slot name="header">     
					<h2 class="font-semibold text-xl text-gray-800 leading-tight"> {{ __('Zoom Documentaion') }} </h2>  
				</x-slot>
			     <div class="py-4">
				<div class="custm_boxshadow border-gray-200 cstm-img_Add">
				
				 <div class="stripe_google_cstm">
		<div class="card-bordered custm_radius_spr p-3">
			<div class="row"> 
				<div class="col-lg-12">
				<h2 class="payment_title mb-3">Zoom Documentation</h2>
				<div class="firds_sec">
				<h5>1. Create a Zoom Server-to-Server OAuth App:</h5>
				<ul>
					<li>a.) First Login or Sign Up to your zoom account.<br>
				  	</li>

				  <li>b.) Go to the Zoom App Marketplace Developer Dashboard.<br>
				  	<a href="https://marketplace.zoom.us/" target="_blank">https://marketplace.zoom.us/</a>
				  
				</li>
				  <li>c.) Select "Build App" and choose "Server-to-Server OAuth" as the app type and submit all details.</li>
				  <li>d.) Add all meeting scopes and user scopes.</li>

				</ul>
				</div>
				<br>
				<div class="info_img"><img  src="{{ url('/') }}/images/zoom_1.png" /></div>
				<div class="info_img"><img src="{{ url('/') }}/images/zoom_2.png" /></div>
				<div class="info_img"><img  src="{{ url('/') }}/images/zoom_3.png" /></div>
				<div class="info_img"><img  src="{{ url('/') }}/images/zoom_4.png" /></div>
				<div class="info_img"><img  src="{{ url('/') }}/images/zoom_5.png" /></div>
				<div class="info_img"><img  src="{{ url('/') }}/images/zoom_9.png" /></div>
				<div class="info_img"><img  src="{{ url('/') }}/images/zoom_6.png" /></div>
				<div class="info_img"><img  src="{{ url('/') }}/images/zoom_7.png" /></div>
               <div class="secnd_sec">
				<h5>2. Retrieve OAuth Client ID and Client Secret:</h5>
				<ul>
				  <li>a.) Once your Server-to-Server OAuth app is created, you will be provided with a Client ID , a Client Secret and Account Id. Keep these credentials secure as you will need them for authentication.</li>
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
