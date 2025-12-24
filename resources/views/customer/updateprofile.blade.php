<x-customer-layout>

	<?php
		$user = Auth::user();
		$selected_tier = '';
		if($user){
			if($user->companyreferrel != null || $user->companyreferrel != ''){
				$get_company_data = \App\Models\Ad_company::where('companyslug', $user->companyreferrel)->first();
				if($get_company_data){
					$get_tier = $get_company_data->tier;
					$selected_tier = $get_tier;
				}
			}
		}	
	?>


	<div class="cus_update_profile">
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
					$p=Auth::user();
					$documention['document']=unserialize($p->business_documention);
					$documention['signature']=$p->signature;
				?>
				<div class="cstm_shadow_boxes border-gray-200 customer-common-layout-again">
					<div class="row justify-content-center">
						<div class="col-md-12">
							<div class="card card-full profile_class">
								<div class="card_headers">
									<h2 class="title_addcust">Profile</h2>
								</div>
								
								<div class="card-inner mt-4">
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

									<form class="cust_profiles_frm" enctype="multipart/form-data" action="{{url('customer/profile_update')}}" method="POST">
										@csrf

										<div class="row g-3">
										
										  	<div class="col-lg-6">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">First Name</h6>
													</div>
													<div class="user-field-name">
														<input type="hidden" value="{{Auth::user()->id}}" name="user_id" />
														<x-input id="firstname" class="block mt-1 form_control_cstm w-full" type="text" placeholder="First Name" name="firstname" value="{{Auth::user()->firstname}}" required />
													</div>
												</div>
											</div>
											
											<div class="col-lg-6">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">Last Name</h6>
													</div>
													<div class="user-field-name">
														<x-input id="lastname" class="block mt-1 form_control_cstm w-full" type="text" placeholder="Last Name" name="lastname" value="{{Auth::user()->lastname}}" required />
													</div>
												</div>
										 	</div>

											<div class="col-lg-12">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">Company</h6>
													</div>
													<div class="user-field-name">
														<x-input id="companyname" class="block mt-1 form_control_cstm w-full" type="text" placeholder="Company" name="companyname" value="{{Auth::user()->companyname}}" readonly />
													</div>
												</div>
										 	</div>

											<div class="col-lg-6">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">Email</h6>
													</div>
													<div class="user-field-name">
														<input type="email" class="form_control_cstm w-full" id ="email" value="{{Auth::user()->email}}" name="email" readonly>
													</div>
												</div>
										 	</div>

											<div class="col-lg-6">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">Phone</h6>
													</div>
													<div class="user-field-name">
														<input type="tel" name="business_phone_number" value="{{ Auth::user()->business_phone_number }}" class="form-control form_control_cstm w-full" id="business_phone_number" required>
													</div>
												</div>
										 	</div>

											<?php if($selected_tier == "kandor_advocate"): ?>
												<div class="col-lg-12">
													<div class="user-field mb-3">
														<div class="user-field-label">
															<h6 class="title">Communication Preference</h6>
														</div>
														<div class="user-field-name comm_method" style="pointer-events: <?php echo Auth::user()->comm_method != '' ? 'none' : 'unset' ?>;">
															@if(count($communication_preference) > 0)
																@foreach($communication_preference as $key=>$value)
																	<div class="input-checkbox">
																		<input type="radio" class="btn-check" name="communication_method" id="cm_{{$value->id}}" value="{{$value->id}}" autocomplete="off" <?php echo Auth::user()->comm_method == $value->id ? 'checked  readonly' : '' ?> >
																		<label class="btn custom-toggle" for="cm_{{$value->id}}">{{$value->name}}</label>
																	</div>
																@endforeach
															@endif
														</div>
													</div>
												</div>
											<?php endif; ?>

											<div class="col-lg-12">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">Address</h6>
													</div>
													<div class="user-field-name">
														<textarea class="form-control textarea_cstm" name="business_address" required >{{ Auth::user()->business_address }}</textarea>
													</div>
												</div>
										  	</div>

											<div class="col-lg-6">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">Postcode</h6>
													</div>
													<div class="user-field-name">
														<input type="text" class="form-control form_control_cstm" name="postcode" value="{{ Auth::user()->postcode }}" required />
													</div>
												</div>
										  	</div> 

											<div class="col-lg-6">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">Country</h6>
													</div>
													<div class="user-field-name">
														<input type="text" class="form-control form_control_cstm" name="country" value="{{ Auth::user()->country }}" required />
													</div>
												</div>
										  	</div> 

											<div class="col-lg-12">
												<div class="user-field mb-3">
													<div class="user-field-label">
														<h6 class="title">Instagram</h6>
													</div>
													<div class="user-field-name">
														<input type="url" class="form-control form_control_cstm" name="instagram" value="{{ Auth::user()->instagram }}" required />
													</div>
												</div>
										  	</div>

										</div>			  

										<div class="flex items-center justify-end mt-4">
											<x-button class="ml-4 update_profile_custm">
												{{ __('Update Profile') }}
											</x-button>
										</div>
										
								   </form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<script>
function img_upoad(id){
	jQuery('#doc'+id).hide();
	jQuery('#input'+id).show();
}
</script>
</x-customer-layout>

