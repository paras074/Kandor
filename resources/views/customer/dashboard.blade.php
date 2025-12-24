<x-customer-layout> 

	<?php

		$name_check 					= $user->name != '' ? $user->name : '';
		$firstname_check 				= $user->firstname != '' ? $user->firstname : '';
		$lastname_check 				= $user->lastname != '' ? $user->lastname : '';
		$company_check 					= $user->companyreferrel != '' ? $user->companyreferrel : '';
		$email_check 					= $user->email != '' ? $user->email : '';
		$gender_check 					= $user->gender != '' ? $user->gender : '';
		$phone_number_check 			= $user->business_phone_number != '' ? $user->business_phone_number : '';
		$communication_preference_check = $user->comm_method != '' ? $user->comm_method : '';
		$address_check 					= $user->business_address != '' ? $user->business_address : '';
		$post_code_check 				= $user->postcode != '' ? $user->postcode : '';
		$country_check 					= $user->country != '' ? $user->country : '';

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

		$is_profile_completed = false;
		if($selected_tier == "kandor_advocate"){
			$is_profile_completed = false;
			if($name_check != '' && $gender_check != '' && $firstname_check != '' && $lastname_check != '' && $company_check != '' && $email_check != '' && $phone_number_check != '' && $communication_preference_check != '' && $address_check != '' && $post_code_check != '' && $country_check != ''){
				$is_profile_completed = true;
			}else{
				$is_profile_completed = false;
			}
		}

		if($selected_tier == "kandor_assess"){
			$is_profile_completed = false;
			if($name_check != '' && $gender_check != '' && $firstname_check != '' && $lastname_check != '' && $company_check != '' && $email_check != '' && $phone_number_check != '' && $address_check != '' && $post_code_check != '' && $country_check != ''){
				$is_profile_completed = true;
			}else{
				$is_profile_completed = false;
			}
		}


	?>

    <x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight"> 
			{{ __('Dashboard') }}
		</h2>
	</x-slot>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
		<div class="bg-white overflow-hidden sm:rounded-lg">
			<div class="p-6 bg-white border-b border-gray-200">
				@if(Auth::user()->email_verify !='1')
					Please verify your email id.
				@else

					@if(Auth::user()->user_status =='unapproved')
						Please wait for your account active.
					@elseif(Auth::user()->user_status =='Rejected')
						Your account is rejected.
					@elseif(Auth::user()->user_status =='Wait')
						Your account is not active. 
						<p>{{Auth::user()->accountverify_message}}</p>
						<p><a href="{{ url('/') }}/updateprofile">Click here</a> to update profile. </p> 
			
					@else
						<div class="nk-content">
							<div class="container-fluid p-0">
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


								<div class="nk-content-inner customer-common-layout">
									<div class="nk-content-body">
										<div class="custm_company_sct">
											<div class="row justify-content-center">
												<div class="nk-block">

													<div class="row g-gs">
														<div class="col-12">
															<?php
																$p=Auth::user();
																$documention['document']=unserialize($p->business_documention);
																$documention['signature']=$p->signature;
															?>
															<div class="cstm_shadow_boxes border-gray-200 customer-common-layout-again">
																<div class="row justify-content-center">
																	<div class="col-md-12">
																		<div class="card card-full profile_class">
																			<div class="card_headers d-flex justify-content-between">
																				<h2 class="title_addcust">Profile</h2>
																				<div class="error-show">
																					<?php if(!$is_profile_completed): ?>
																						<p class="errors-message"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Incomplete</p>
																					<?php else: ?>
																						<p class="success-message"><i class="fa fa-check" aria-hidden="true"></i> Completed</p>
																					<?php endif; ?>
																				</div>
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

																						<div class="col-lg-3">
																							<div class="user-field mb-3">
																								<div class="user-field-label">
																									<h6 class="title">Gender</h6>
																								</div>
																								<div class="user-field-name">
																									<select name="gender" id="gender" class="block mt-1 form_control_cstm w-full">
																										<option value="">--</option>
																										<option {{Auth::user()->gender == 'male' ? 'selected' : ''}} value="male">Male</option>
																										<option {{Auth::user()->gender == 'female' ? 'selected' : ''}} value="female">Female</option>
																										<option {{Auth::user()->gender == 'no-preference' ? 'selected' : ''}} value="no-preference">Non-Binary</option>
																									</select>
																								</div>
																							</div>
																						</div>

																						<div class="col-lg-9">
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
																											@php
																												$selected_methods = explode(',', Auth::user()->comm_method);
																											@endphp
																											@foreach($communication_preference as $key=>$value)
																												<div class="input-checkbox">
																													<input type="checkbox" class="btn-check" name="communication_method[]" id="cm_{{$value->id}}" value="{{$value->id}}" autocomplete="off" {{ in_array($value->id, $selected_methods) ? 'checked readonly' : '' }}  >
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
																									<input type="url" class="form-control form_control_cstm" name="instagram" value="{{ Auth::user()->instagram }}" />
																									<!-- <div class="input-group mb-3 insta_group_input">
																										<span class="input-group-text" id="basic-addon3">https://www.instagram.com/</span>
																										<input type="text" class="form-control form_control_cstm" name="instagram" value="{{ Auth::user()->instagram }}" aria-describedby="basic-addon3">
																									</div> -->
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

													<div class="row g-gs change-af">
														<div class="col-md-6 col-12">
															<div class="card card-full">

																@if(!empty(Auth::user()->companyreferrel) && Auth::user()->user_wallets)
																	<div class="card_headers">
																		<h2 class="title_addcust mb-1">Your Available Funds </h4>
																	</div>
																	<div class="funds-balacnce mb-3">
																		<div class="card-amount">
																			<span class="amount"> @if(Auth::user()->user_wallets ) {{ Auth::user()->user_wallets->amount }} @else 0 @endif <span class="currency currency-usd">GBP</span></span>
																		</div>
																	</div>
																@else
																	<div class="card card-full available">
																		<div class="card-tools"><em class="card-hint icon ni ni-help-fill" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Total Deposited" data-bs-original-title="This is the amount available for the user to spend from their company"></em>
																		</div>
																		<div class="card-inner">
																			<div class="card-detail-button">
																				<a href="{{url('/customer/card_detail')}}" class="btn withdraw">Card Detail</a>
																			</div>
																		</div>
																	</div>							
																@endif

																@if(!empty(Auth::user()->companyreferrel))
																	<div class="card_headers">
																		<h2 class="title_addcust">Company Profile</h2>  
																	</div>
																	<div class="card-inner">
																		<div class="user-field">
																			<div class="user-field-label">
																				<h6 class="title w-100">Company Name</h6>
																			</div>
																			<div class="user-field-name">
																				<p class="subtitle">{{$company->companyname}}</p>
																			</div>
																		</div>

																		<div class="user-field">
																			<div class="user-field-label">
																				<h6 class="title w-100">Company Credit Type</h6>
																			</div>
																			<div class="user-field-name">
																				<p class="subtitle">@if($company->company_credit_type == 'monthly_deposite') Monthly Deposit @elseif($company->company_credit_type == 'monthly_increment') Monthly Increment @else Company Wallet @endif</p>
																			</div>
																		</div>
																	</div>
																@endif
																	
																@if(!empty(Auth::user()->companyreferrel))
																	@if(Auth::user()->user_wallets )
																		<div class="user-field">
																			<div class="user-field-label">
																				<h6 class="title w-100">Company Credit Amount</h6>
																			</div>
																			<div class="user-field-name">
																				<p class="subtitle">{{$company->company_credit_amount}} GBP</p>
																			</div>
																		</div>
																	@endif
																@endif

															</div>
														</div>
														
														<div class="col-md-6 col-12">
															<div class="card card-full available">
																<div class="card-inner">
																	<div class="card_headers">
																		<h2 class="title_addcust">Change Password</h4>
																	</div>
																	<form action="{{url('/customer/password_update')}}" method="post" enctype="multipart/form-data" class="newpaas-form">
																		   @csrf
																			<div class="user-field mb-3">
																				<div class="user-field-label">
																					<h6 class="title">Current Password</h6>
																				</div>
																				<div class="user-field-name cust_profiles_frm">
																					<input type="text" id="curpassword" name="current_password" class="block mt-1 form_control_cstm w-full" placeholder="Current Password" required />
																				</div>
																			</div>
	
																			<div class="user-field mb-3">
																				<div class="user-field-label">
																					<h6 class="title">New password</h6>
																				</div>
																				<div class="user-field-name cust_profiles_frm">
																					<input type="password" id="password" name="password" class="block mt-1 form_control_cstm w-full" placeholder="New password" required />
																				</div>
																			</div>
	
																			<div class="user-field mb-3">
																				<div class="user-field-label">
																					<h6 class="title">Confirm Password</h6>
																				</div>
																				<div class="user-field-name cust_profiles_frm">
																					<input type="password" id="conpassword" name="password_confirmation" class="block mt-1 form_control_cstm w-full" placeholder="Confirm Password" required />
																				</div>
																			</div>
	
																		   <div class="dashboard-button">
																			   <button type="submit" class="btn btn-dark mb-2 waves-effect waves-light"><i class='bx bx-reset'></i> Change Password</button>
																		   </div>
																	</form>
																</div>
															</div>
														</div> 
													</div>
					
														
														
												

													<div class="row g-gs">
														<div class="col-12">
															<div class="common-tables">
																<div class="common-header">
																	<h2 class="title_addcust">Bookings</h2>
																	<a href="{{url('/customer/order_history')}}" class="link  d-sm-inline">See History</a>
																</div>
																<div class="table-responsive">
																	<table>
																		<thead>
																			<tr>
																				<th class="nk-tb-col one">
																					<span>S No.</span>
																				</th>
																				<th class="nk-tb-col two">
																					<span>Business Name</span>
																				</th>
																				<th class="nk-tb-col three">
																					<span>Scheduled</span>
																				</th>
																				<th class="nk-tb-col four">
																					<span>Order Name</span>
																				</th>
																				<th class="nk-tb-col five">
																					<span>Amount</span>
																				</th>
																				<th class="nk-tb-col six">
																					<span class="d-none d-sm-inline">Status</span>
																				</th>
																			</tr>
																		</thead>
																		
																	
																		@if(count($booking_table) > 0)
																			<tbody>
																				@foreach($booking_table as $key=>$order)
																					<tr>
																						<td class="nk-tb-col one">
																							<span class="tb-lead">
																								<a href="#">{{ ++$key }}</a>
																							</span>
																						</td>
																						<td class="nk-tb-col two">
																							@if($order->supplier)
																								<div class="userr-card">
																									<div class="user-bg">
																										<div class="user-avatar user-avatar-sm bg-purple">
																											<span>{{substr($order->supplier->business_name, 0, 2)}}</span>
																										</div>
																									</div>
																									<div class="user-main">
																										<div class="user-name">
																											<span class="tb-lead">{{$order->supplier->business_name}}</span>
																										</div>
																									</div>
																								</div>
																							@endif
																						</td>
																						
																						<td class="nk-tb-col three">	
																							<span class="tb-sub">{{ $order->booking_date }} @if($order->bookingtable){{$order->bookingtable->service_start}}@endif</span>
																						</td>
																						
																						<td class="nk-tb-col four">
																							<span class="tb-sub text-primary">{{ $order->service_name }}</span>
																						</td>

																						<td class="nk-tb-col five">
																							<span class="tb-sub tb-amount">{{ $order->price }} <span>GBP</span>
																						</td>

																						<td class="nk-tb-col six">
																							<div class="nk-tb-col">
																								@if($order->bookingtable) 
																									@if($order->bookingtable->is_cancelled == 1) 
																										Cancelled 
																									@else {{ $order->bookingtable->status }} 
																									@endif 
																								@endif
																							</div>
																						</td>
																						
																					</tr>
																				@endforeach
																			</tbody>
																		@else		
																			<tfoot>
																				<tr>
																					<td colspan="6">
																						<div class="nk-tb-item">
																							<div class="nk-tb-col text-center">
																								<span class="tb-lead">
																									No Record Found! 
																								</span>
																							</div>
																						</div>
																					</td>
																				</tr>
																			</tfoot>
																		@endif 
																		
																	</table>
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
					@endif

				@endif
			</div>
		</div>
    </div>

</x-customer-layout>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
   <div class="modal-dialog ">
      <div class="modal-content">
         <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Password</h1>
            <button type="button" class="btn-close new-btn-cls" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form action="{{url('/customer/password_update')}}" method="post" enctype="multipart/form-data" class="newpaas-form">
               @csrf
               <div class="col-md-12 mt-3">
                  <div class="md-form">
                     <input type="text" id="curpassword" name="current_password" class="form-control pass-input" value="" placeholder = "Current password" required>
                  </div>
               </div>
               <div class="col-md-12 mt-3">
                  <div class="md-form">
                     <input type="password" id="password" name="password" class="form-control pass-input" value="" placeholder = "New password" required>
                  </div>
               </div>
               <div class="col-md-12 mt-3">
                  <div class="md-form">
                     <input type="password" id="conpassword" name="password_confirmation" class="form-control pass-input" value="" placeholder = "Confirm password"  required>
                  </div>
               </div>
               <div class="col-md-12 mt-3">
                  <input type="submit" class="btn btn-primary mb-2 waves-effect waves-light change-pwd" name ="updatepassword" value="Update Password">
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
                   
				