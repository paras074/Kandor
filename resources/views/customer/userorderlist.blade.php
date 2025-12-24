<x-customer-layout> 

	<?php
		function get_redeem_url($partner_id, $order_id, $product_service_key_table){
			$order_data = \App\Models\User_wallet_history::where('id', $order_id)->first();
			$userinfo1 = \App\Models\User::where('id', $partner_id)->first();
			$product_service_key = '';
			$r_url = str_contains($userinfo1->website, '://') ? $userinfo1->website : 'https://'.$userinfo1->website;
			$redeem_url = $r_url;
			if(isset($order_data->product_service_key) && $order_data->product_service_key != ''){
				$product_service_key = $order_data->product_service_key;
				if($product_service_key != ''){
					$check_profile_data = \App\Models\Business_profile::select('business_profiles.*', 'users.id as partner_id', 'users.instagram', 'users.website', 'users.multiple_location', 'users.order_journey')
						->join('users', 'users.id', '=', 'business_profiles.user_id')
						->where('business_profiles.profile_status', 'completed')
						->where('users.roles', '=', 'sprovider')
						->where('users.order_journey', 1)
						->where('business_profiles.user_id', $partner_id)
						->first();
					if($check_profile_data){
						if($check_profile_data->service_categories != ''){
							$service_product_data = unserialize($check_profile_data->service_categories);
							if(isset($service_product_data[$product_service_key])){
								$get_final_data = $service_product_data[$product_service_key];
								$redeem_url = $get_final_data['redeem_url'];
							}else{
								$redeem_url = $r_url;
							}
						}else{
							$redeem_url = $r_url;
						}
					}else{
						$redeem_url = $r_url;
					}
				}else{
					$redeem_url = $r_url;
				}
			}

			return $redeem_url;
		}

	?>

	<style>
		strong.main_type{
			background: #e9e9e9;
			padding: 4px 6px 2px 6px;
			border-radius: 4px;
			border: 1px solid #dbdbdb;
			margin-bottom: 3px;
			display: inline-block;
			font-size: 12px;
			letter-spacing: 0.5px;
		}
	</style>
	

	<div class="cus_history_sect service_booking_Sct customer-common-layout service-history"> 
		<x-slot name="header">
			<h2 class="title_addcust"> Order History</h2>
		</x-slot>



		<div class="cstm-service_book">
			<div class="container-fluid p-0">

				<!-- ============ service data start ========= -->

				<div class="row">
					<div class="col-lg-12">

							@if(session()->get('message'))
								<div class="alert alert-success" role="alert">
									<strong>Success: </strong>{{session()->get('message')}}
								</div>
							@endif
							@if(session()->get('error'))
								<div class="alert alert-danger" role="alert">
									<strong>{{session()->get('error')}}</strong>
								</div>
							@endif

						<div class="cards_compny bg-white">	
							<div class="card-bordered custm_radius_spr p-3 mb-4">
								<div class="card_header mb-0 pb-0">  
									<div class="row align-items-center">
										<div class="col-12 p-0">
											<div class="business_Div">
												<h2 class="title_addcust">Order History</h2>
											</div>
										</div>
									</div>
								</div> 
							</div> 

							<style>
								.service-history .common-tables th.sshead{
									min-width: 360px !important;
								}
							</style>
							
							<div class="card-bordered custm_radius_spr">
							
								<div class="common-tables @if (count($orders) == 0) no-record-table @endif">
									<table class="min-w-full border-collapse block min-w-full datatable" id="datatable"> 
										<thead class="table-header-group">
											<tr class="t_head_row">
												<th class="nk-tb-col one">S.No</th>
												<th class="nk-tb-col two">Action</th>
												<th class="nk-tb-col three">Order Created Date</th>
												<th class="nk-tb-col four">Business Name</th>
												<th class="nk-tb-col six">Order Name</th>
												<th class="nk-tb-col seven">Service Scheduled At</th>
												<th class="nk-tb-col seven">Product Shipping Cost</th>
												<th class="nk-tb-col seven sshead">Subscription Details</th>
												<th class="nk-tb-col nine">Address</th>
												<th class="nk-tb-col ten">Total Amount Paid</th>
												@if( !empty(Auth::user()->companyreferrel))
													@if(Auth::user()->user_wallets )
														<th class="nk-tb-col one">Wallet Amount</th>
														<th class="nk-tb-col two">Balance In Wallet</th>
														<th class="nk-tb-col three">Paid Wallet</th>
													@endif
												@endif
												<th class="nk-tb-col one">Paid Card</th>
												<th class="nk-tb-col two">Transaction Id</th>
												<th class="nk-tb-col three">Card Payment Status</th>
												<th class="nk-tb-col four">Your Discount Code</th>
												<th class="nk-tb-col five">Location</th>
											</tr>
										</thead>
										<tbody class="md:table-row-group">
											@if (count($orders) > 0) 
												@foreach($orders as $key =>$order)
													
													<tr class="t_body_row">

														<!-- S.No -->
														<td class="nk-tb-col one t_body_cstm">ORD-{{ $order->order_id }}</td>



														<!-- Action -->
														@if($order->type != 'option4' && $order->is_subscription == 0)
															<td class="nk-tb-col two t_body_cstm">
																<?php 
																	$show_action = "yes";
																	$card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); 
																	if($card_pay_status && $card_pay_status != 'succeeded'){
																		$show_action = "no";
																	}
																?>
																@if($show_action == 'yes')
																	@if($order->bookingtable->is_cancelled == 1)
																		Order Cancelled
																	@else
																		@if($order->bookingtable->is_accepted == 1)
																			Order Accepted
																			@if($order->bookingtable->discount_code == '' || $order->bookingtable->discount_code == null)
																				
																				@if($order->query_send == 1)
																					@if($order->dispute == 2)
																						<small>(Query Solved)</small>
																					@else
																						<small>(Query Raised)</small>
																					@endif
																				@endif

																				@if($order->query_send == 0)
																					<!-- ======== show query button for not direct checkout if order is accepted start  =========  -->
																					<?php if( $order->slot_id != null && $order->slot_id != '') : ?>
																						<?php $order_date = new DateTime($order->booking_date.' '.$order->bookingtable->service_start.':00'); ?>
																						<?php $current_date_time = new DateTime(); ?> 
																						<!-- Add 5 days to the $order_date -->
																						<?php $order_date->modify('+5 days'); ?>
																						<?php $interval = $order_date->diff($current_date_time); ?>
																						<?php if ($interval->days <= 5 && $interval->days != 0) : ?>
																							<!-- Show the query button -->
																							<a class="btn btn-danger query_order mt-1" data="" data-bs-toggle="modal" data-booking_id="{{$order->id}}" data-bs-target="#staticQuery">Send Query</a>
																						<?php endif; ?>
																					<?php endif; ?>
																					<!-- ======== show query button for not direct checkout if order is accepted end =========  -->


																					<!-- ======== show query button for direct checkout if order is accepted start =========  -->
																					<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																					<!-- Check if the difference is less than or equal to 5 days -->
																					<?php if ($interval->days <= 5) : ?>
																						<!-- Show the query button -->
																						<a class="btn btn-danger query_order mt-1" data="" data-bs-toggle="modal" data-booking_id="{{$order->id}}" data-bs-target="#staticQuery">Send Query</a> 
																					<?php endif; ?>
																					<!-- ======== show query button for direct checkout if order is accepted end =========  -->
																				@endif
																			@endif
																		@else
																			@if($order->bookingtable->is_accepted == 0)
																				@if($order->bookingtable->is_cancelled == 0)
																				<!-- ======== not direct checkout action start =========  -->
																				<?php if( $order->slot_id != null && $order->slot_id != '') : ?>
																					<?php $order_date = new DateTime($order->booking_date.' '.$order->bookingtable->service_start.':00'); ?>
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $order_date->diff($current_date_time); ?>
																					<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																					<!-- cancel button show till 24 hours before of the booking date -->
																					<?php if($total_hours_diff > 24) : ?>
																						<!-- ======== cancel button show ======== -->
																						<a href="<?php echo url("/customer/cancelorder/{$order->order_id}");  ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you confirm to cancel the order?');">Cancel</a>
																					<?php endif; ?>	
																				<?php endif; ?>
																				<!-- ======== not direct checkout action end =========  -->

																				<!-- ======== direct checkout action start =========  -->
																				<?php if( $order->slot_id == '') : ?>
																					<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																					<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																					<!-- cancel button show within 24 hours of the order_created_at_date -->
																					<?php if($total_hours_diff < 24) : ?>
																						<!-- ======== cancel button show ======== -->
																						<a href="<?php echo url("/customer/cancelorder/{$order->order_id}");  ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you confirm to cancel the order?');">Cancel</a>
																					<?php endif; ?>		
																				<?php endif; ?>
																				<!-- ======== direct checkout action end =========  -->
																				@endif
																			@endif
																		@endif
																	@endif
																@else
																	Card Payment Failure
																@endif
															</td>
														@elseif($order->type == 'option4' && $order->is_subscription == 0)
															<td class="nk-tb-col t_body_cstm">
																<?php 
																	$show_action = "yes";
																	$card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); 
																	if($card_pay_status && $card_pay_status != 'succeeded'){
																		$show_action = "no";
																	}
																?>
																@if($show_action == 'yes')
																	@if($order->bookingtable->is_cancelled == 1)
																		Order Cancelled
																	@else
																		@if($order->bookingtable->is_accepted == 1)
																			Order Accepted
																			@if($order->bookingtable->discount_code == '' || $order->bookingtable->discount_code == null)

																				@if($order->query_send == 1)
																					@if($order->dispute == 2)
																						<small>(Query Solved)</small>
																					@else
																						<small>(Query Raised)</small>
																					@endif
																				@endif

																				@if($order->query_send == 0)
																					<!-- ======== show query button for direct checkout if order is accepted start =========  -->
																					<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																					<!-- Check if the difference is less than or equal to 5 days -->
																					<?php if ($interval->days <= 5) : ?>
																						<!-- Show the query button -->
																						<a class="btn btn-danger query_order mt-1" data="" data-bs-toggle="modal" data-booking_id="{{$order->id}}" data-bs-target="#staticQuery">Send Query</a> 
																					<?php endif; ?>
																					<!-- ======== show query button for direct checkout if order is accepted end =========  -->
																				@endif
																			@endif
																		@else
																			@if($order->bookingtable->is_accepted == 0)
																				@if($order->bookingtable->is_cancelled == 0)
																				<!-- ======== direct checkout action start =========  -->
																				<?php if( $order->slot_id == '') : ?>
																					<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																					<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																					<!-- cancel button show within 24 hours of the order_created_at_date -->
																					<?php if($total_hours_diff < 24) : ?>
																						<!-- ======== cancel button show ======== -->
																						<a href="<?php echo url("/customer/cancelorder/{$order->order_id}");  ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you confirm to cancel the order?');">Cancel</a>
																					<?php endif; ?>		
																				<?php endif; ?>
																				<!-- ======== direct checkout action end =========  -->
																				@endif
																			@endif
																		@endif
																	@endif
																@else
																	Card Payment Failure
																@endif

															</td>			
														@endif



														<!-- Order Created Date -->
														<td class="nk-tb-col three t_body_cstm"><b>{{ date('M d, Y h:i:s',strtotime($order->created_at)) }}</b></td>



														<!-- Business Name -->
														<td class="nk-tb-col five t_body_cstm"><b></b>@if($order->supplier){{$order->supplier->business_name}}@endif</td>



														<!-- Order Name -->
														<td class="nk-tb-col t_body_cstm"> 
															@if($order->type != 'option4' && $order->bookingtable->is_subscription == 0)
																<strong class="main_type">Service Order</strong>	
															@elseif($order->type == 'option4' && $order->bookingtable->is_subscription == 0)
																<strong class="main_type">Product Order</strong>	
															@elseif($order->bookingtable->is_subscription == 1 && $order->bookingtable->parent_subscription_id == NULL)
																<strong class="main_type">Subscription Order</strong>	
																<span class="badge badge-success" style="background: #ff284b;">{{ $order->bookingtable->subscription_for }}</span>
																@if($order->bookingtable->subscription_product_type != 0 && $order->bookingtable->subscription_product_type != null)
																	<span class="badge badge-success" style="background: #ff284b;">
																		@if($order->bookingtable->subscription_product_type == 'physical')
																			Physical
																		@endif
																		@if($order->bookingtable->subscription_product_type == 'non_physical')
																			Non-physical
																		@endif
																	</span>
																@endif
															@endif
															<div><b>{{ $order->service_name }}</b></div>
														</td>  



														<!-- Service Scheduled At -->
														@if($order->type != 'option4' && $order->bookingtable->is_subscription == 0)
															@if($order->booking_date)
																<td class="p-2 t_body_cstm">
																	<b class="d-block">
																		{{ date('M d, Y', strtotime($order->booking_date))}} 
																		@if($order->bookingtable){{$order->bookingtable->service_start}}@endif
																	</b>
																	@if($order->bookingtable && $order->bookingtable->service_day != '') 
																		<b class="d-block"> {{ $order->bookingtable->service_day }} </b> 
																	@endif
																	@if($order->bookingtable && $order->bookingtable->service_start != '') 
																		<b class="d-block"> {{$order->bookingtable->service_start}}-{{$order->bookingtable->service_end}} </b> 
																	@endif
																</td>
															@else
																<td class="p-2 t_body_cstm">NA</td>
															@endif
														@else
															<td class="p-2 t_body_cstm">NA</td>						
														@endif



														<!-- Product Shipping Cost -->
														<td class="nk-tb-col t_body_cstm">@if($order->bookingtable && $order->bookingtable->shipping_cost > 0){{$order->bookingtable->shipping_cost}} GBP @else NA @endif</td>



														<!-- Subscription Details -->
														<td class="nk-tb-col t_body_cstm">


															@if($order->is_subscription == 1 && $order->bookingtable->parent_subscription_id == NULL)		
															
																<div>
																	<span>Subscription ID: </span> 
																	<span>{{ $order->bookingtable->subscription_id }}</span>
																</div>

																<hr>

																<?php 
																	$show_action = "yes";
																	$card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first();
																	if($card_pay_status && $card_pay_status != 'succeeded'){
																		$show_action = "no";
																	}  
																?>
																<div>
																	<span>Renewal Subscription: </span> 
																	<span>
																		@if($show_action == 'yes')
																			<a href="<?php echo url("/customer/renewal_subscription/{$order->bookingtable->subscription_id}");  ?>" class="text-black"><u>Check All Renewals</u></a>
																		@else
																			Card Payment Failure
																		@endif
																	</span>
																</div>
																
																<hr>

																<div>
																	<span>Cancel Subscription: </span> 
																	<span>
																		@if($show_action == 'yes')
																			@if($order->bookingtable->is_subscription_cancelled == 1)
																				Subscription Cancelled
																			@endif
																			@if($order->bookingtable->is_subscription_cancelled == 0)
																				<a href="<?php echo url("/customer/cancel_subscription/{$order->bookingtable->subscription_id}");  ?>" class="text-black" onclick="return confirm('Are you confirm to cancel the subscription?');"><u>Cancel Now</u></a>
																			@endif
																		@else
																			Card Payment Failure
																		@endif
																	</span>
																</div>

																<hr>

																<div>
																	<span>Subscription Interval: </span> 
																	<span>
																		<span class="badge badge-success" style="background: #ff284b;">Recurring</span><br>
																		@switch($order->bookingtable->subscription_period)
																			@case('monthly')
																				Every Month
																				@break

																			@case('days_7')
																				Every 7 Days
																				@break

																			@case('days_14')
																				Every 14 Days
																				@break	
																		
																			@case('days_28')
																				Every 28 Days
																				@break
																		@endswitch
																	</span>
																</div>

																<hr>

																<div>
																	<span>Subscription For: </span> 
																	<span>
																		<span class="badge badge-success" style="background: #ff284b;">{{ $order->bookingtable->subscription_for }}</span>
																		@if($order->bookingtable->subscription_product_type != 0 && $order->bookingtable->subscription_product_type != null)
																			<span class="badge badge-success" style="background: #ff284b;">
																				@if($order->bookingtable->subscription_product_type == 'physical')
																					Physical
																				@endif
																				@if($order->bookingtable->subscription_product_type == 'non_physical')
																					Non-physical
																				@endif
																			</span>
																		@endif
																		<br>					
																		<b>{{ $order->service_name }}</b>
																	</span>
																</div>

																<hr>

																<div>
																	<span>Subscription Start Date: </span> 
																	<span>{{ date('M d, Y',strtotime($order->bookingtable->subscription_start_date)) }}</span>
																</div>

																<hr>

																<div>
																	<span>Subscription Next Renewal Date: </span> 
																	<span>{{ date('M d, Y',strtotime($order->bookingtable->subscription_next_date)) }}</span>
																</div>

															@else 
																NA 
															@endif
														</td>



														<!-- Address -->
														@if($order->checkout_address)
															<td class="nk-tb-col t_body_cstm"><b>{{ $order->checkout_address }}</b></td>
														@else
															<td class="nk-tb-col t_body_cstm">NA</td>
														@endif



														<!-- Total Amount Paid -->
														<td class="nk-tb-col t_body_cstm"><b>{{ $order->price }} GBP</b></td>



														<!-- companyreferrel -->
														@if( !empty(Auth::user()->companyreferrel))
															@if(Auth::user()->user_wallets )
																<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->amt_in_wallet }}	GBP	@endif </b></td>
																<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->remaining_in_wallet }} GBP @endif</b></td>
																<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->paid_from_wallet }} GBP @endif</b></td>
															@endif
														@endif



														<!-- Paid Card -->
														<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->paid_from_card }} GBP @endif</b></td> 



														<!-- Transaction Id -->
														<?php $card_pay= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('balance_transaction')->first(); ?>
														<td class="nk-tb-co t_body_cstm"><b>@if($card_pay){{ $card_pay }} @else NA @endif</b></td>



														<!-- Card Payment Status -->
														<?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); ?>
														<td class="nk-tb-co t_body_cstm text-capitalize"><b>@if($card_pay_status){{ $card_pay_status }} @else NA @endif</b></td>



														<!-- Your Discount Code -->
														<td class="nk-tb-co t_body_cstm">
															<b>
																@if($order->bookingtable && $order->bookingtable->discount_code != '')
																	{{ $order->bookingtable->discount_code }} 
																@else 
																	NA 
																@endif
															</b>
															@if($order->bookingtable && $order->bookingtable->discount_code != '')
																<br>
																<b>
																	<?php
																		$product_service_key = '';
																		if (isset($order->bookingtable->product_service_key) && $order->bookingtable->product_service_key != '') {
																			$product_service_key = $order->bookingtable->product_service_key;
																		}
																		$redeem_url = get_redeem_url($order->bookingtable->supplier_id, $order->order_id, $product_service_key);
																	?>
																	<a target="_blank" href="<?php echo $redeem_url; ?>"><u>Redeem URL</u></a>
																</b>
															@endif
														</td>



														<!-- Location -->
														<td class="nk-tb-co t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->multi_location_postcode){{ $order->bookingtable->multi_location_postcode }}, {{ $order->bookingtable->multi_location_address }} @else NA @endif</b></td>


													</tr>
													
												@endforeach
											@else
												<tr class="t_body_row"><td colspan="15" class="p-2 border t_body_cstm no-record-found">No Record Found!</td></tr>
											@endif
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>




		



	    <div class="cstm-service_book      d-none">
			<div class="container-fluid p-0">

				<!-- ============ service data start ========= -->

				<div class="row">
					<div class="col-lg-12">

							@if(session()->get('message'))
								<div class="alert alert-success" role="alert">
									<strong>Success: </strong>{{session()->get('message')}}
								</div>
							@endif
							@if(session()->get('error'))
								<div class="alert alert-danger" role="alert">
									<strong>{{session()->get('error')}}</strong>
								</div>
							@endif

						<div class="cards_compny bg-white">	
							<div class="card-bordered custm_radius_spr p-3 mb-4">
								<div class="card_header mb-0 pb-0">  
									<div class="row align-items-center">
										<div class="col-12 p-0">
											<div class="business_Div">
												<h2 class="title_addcust">Service Order History</h2>
											</div>
										</div>
									</div>
								</div> 
							</div> 
							
							<div class="card-bordered custm_radius_spr">
							
								<div class="common-tables @if (count($orders) == 0) no-record-table @endif">
									<table class="min-w-full border-collapse block min-w-full datatable" id="datatable"> 
										<thead class="table-header-group">
											<tr class="t_head_row">
												<th class="nk-tb-col one">S.No</th>
												<th class="nk-tb-col two">Action</th>
												<th class="nk-tb-col three">Order Date</th>
												<th class="nk-tb-col four">Business Name</th>
												<th class="nk-tb-col six">Service Name</th>
												<th class="nk-tb-col seven">Slot</th>
												<th class="nk-tb-col eight">Service Day</th>
												<th class="nk-tb-col nine">Service Address</th>
												<th class="nk-tb-col ten">Total Amount Paid</th>
												<th class="nk-tb-col eleven">Service Start Date</th>
												@if( !empty(Auth::user()->companyreferrel))
													@if(Auth::user()->user_wallets )
														<th class="nk-tb-col one">Wallet Amount</th>
														<th class="nk-tb-col two">Balance In Wallet</th>
														<th class="nk-tb-col three">Paid Wallet</th>
													@endif
												@endif
												<th class="nk-tb-col one">Paid Card</th>
												<th class="nk-tb-col two">Transaction Id</th>
												<th class="nk-tb-col three">Card Payment Status</th>
												<th class="nk-tb-col four">Your Discount Code</th>
												<th class="nk-tb-col five">Location</th>
											</tr>
										</thead>
										<tbody class="md:table-row-group">
											@if (count($orders) > 0) 
												@foreach($orders as $key =>$order)
													@if($order->type != 'option4' && $order->is_subscription == 0)
														<tr class="t_body_row">
															<td class="nk-tb-col one t_body_cstm">ORD-{{ $order->order_id }}</td>
															<td class="nk-tb-col two t_body_cstm">

																<?php 
																	$show_action = "yes";
																	$card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); 
																	if($card_pay_status && $card_pay_status != 'succeeded'){
																		$show_action = "no";
																	}
																?>



																@if($show_action == 'yes')
																	@if($order->bookingtable->is_cancelled == 1)
																		Order Cancelled
																	@else
																		@if($order->bookingtable->is_accepted == 1)
																			Order Accepted
																			@if($order->bookingtable->discount_code == '' || $order->bookingtable->discount_code == null)
																				
																				@if($order->query_send == 1)
																					@if($order->dispute == 2)
																						<small>(Query Solved)</small>
																					@else
																						<small>(Query Raised)</small>
																					@endif
																				@endif

																				@if($order->query_send == 0)
																					<!-- ======== show query button for not direct checkout if order is accepted start  =========  -->
																					<?php if( $order->slot_id != null && $order->slot_id != '') : ?>
																						<?php $order_date = new DateTime($order->booking_date.' '.$order->bookingtable->service_start.':00'); ?>
																						<?php $current_date_time = new DateTime(); ?> 
																						<!-- Add 5 days to the $order_date -->
																						<?php $order_date->modify('+5 days'); ?>
																						<?php $interval = $order_date->diff($current_date_time); ?>
																						<?php if ($interval->days <= 5 && $interval->days != 0) : ?>
																							<!-- Show the query button -->
																							<a class="btn btn-danger query_order mt-1" data="" data-bs-toggle="modal" data-booking_id="{{$order->id}}" data-bs-target="#staticQuery">Send Query</a>
																						<?php endif; ?>
																					<?php endif; ?>
																					<!-- ======== show query button for not direct checkout if order is accepted end =========  -->


																					<!-- ======== show query button for direct checkout if order is accepted start =========  -->
																					<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																					<!-- Check if the difference is less than or equal to 5 days -->
																					<?php if ($interval->days <= 5) : ?>
																						<!-- Show the query button -->
																						<a class="btn btn-danger query_order mt-1" data="" data-bs-toggle="modal" data-booking_id="{{$order->id}}" data-bs-target="#staticQuery">Send Query</a> 
																					<?php endif; ?>
																					<!-- ======== show query button for direct checkout if order is accepted end =========  -->
																				@endif
																			@endif
																		@else
																			@if($order->bookingtable->is_accepted == 0)
																				@if($order->bookingtable->is_cancelled == 0)
																				<!-- ======== not direct checkout action start =========  -->
																				<?php if( $order->slot_id != null && $order->slot_id != '') : ?>
																					<?php $order_date = new DateTime($order->booking_date.' '.$order->bookingtable->service_start.':00'); ?>
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $order_date->diff($current_date_time); ?>
																					<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																					<!-- cancel button show till 24 hours before of the booking date -->
																					<?php if($total_hours_diff > 24) : ?>
																						<!-- ======== cancel button show ======== -->
																						<a href="<?php echo url("/customer/cancelorder/{$order->order_id}");  ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you confirm to cancel the order?');">Cancel</a>
																					<?php endif; ?>	
																				<?php endif; ?>
																				<!-- ======== not direct checkout action end =========  -->

																				<!-- ======== direct checkout action start =========  -->
																				<?php if( $order->slot_id == '') : ?>
																					<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																					<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																					<!-- cancel button show within 24 hours of the order_created_at_date -->
																					<?php if($total_hours_diff < 24) : ?>
																						<!-- ======== cancel button show ======== -->
																						<a href="<?php echo url("/customer/cancelorder/{$order->order_id}");  ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you confirm to cancel the order?');">Cancel</a>
																					<?php endif; ?>		
																				<?php endif; ?>
																				<!-- ======== direct checkout action end =========  -->
																				@endif
																			@endif
																		@endif
																	@endif
																@else
																	Card Payment Failure
																@endif
															</td>
															<td class="nk-tb-col three t_body_cstm"><b>{{ date('M d, Y h:i:s',strtotime($order->created_at)) }}</b></td>
															<td class="nk-tb-col five t_body_cstm"><b></b>@if($order->supplier){{$order->supplier->business_name}}@endif</td>
															<td class="nk-tb-col t_body_cstm"> <b>{{ $order->service_name }}</b></td>  

															@if($order->bookingtable->service_start)
																<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{$order->bookingtable->service_start}}-{{$order->bookingtable->service_end}}@endif</b></td>
															@else
																<td class="nk-tb-col t_body_cstm"></td>
															@endif

															@if($order->bookingtable->service_day)
																<td class="nk-tb-col t_body_cstm"><b></b>@if($order->bookingtable){{ $order->bookingtable->service_day }}@endif</td>
															@else
																<td class="nk-tb-col t_body_cstm"></td>
															@endif

															@if($order->checkout_address)
																<td class="nk-tb-col t_body_cstm"><b>{{ $order->checkout_address }}</b></td>
															@else
																<td class="nk-tb-col t_body_cstm"></td>
															@endif

															<td class="nk-tb-col t_body_cstm"><b>{{ $order->price }} GBP</b></td>

															@if($order->booking_date)
																<td class="nk-tb-col t_body_cstm"><b>{{ date('M d, Y', strtotime($order->booking_date))}}</b></td>
															@else
																<td class="nk-tb-col t_body_cstm"></td>
															@endif

															@if( !empty(Auth::user()->companyreferrel))
																@if(Auth::user()->user_wallets )
																	<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->amt_in_wallet }}	GBP	@endif </b></td>
																	<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->remaining_in_wallet }} GBP @endif</b></td>
																	<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->paid_from_wallet }} GBP @endif</b></td>
																@endif
															@endif

															<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->paid_from_card }} GBP @endif</b></td> 
															<?php $card_pay= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('balance_transaction')->first(); ?>
															<td class="nk-tb-co t_body_cstm"><b>@if($card_pay){{ $card_pay }}@endif</b></td>

															<?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); ?>
															<td class="nk-tb-co t_body_cstm text-capitalize"><b>@if($card_pay_status){{ $card_pay_status }}@endif</b></td>

															<td class="nk-tb-co t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->discount_code }}@endif</b></td>
															<td class="nk-tb-co t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->multi_location_postcode){{ $order->bookingtable->multi_location_postcode }}, {{ $order->bookingtable->multi_location_address }} @endif</b></td>

														</tr>
													@endif
												@endforeach
											@else
												<tr class="t_body_row"><td colspan="15" class="p-2 border t_body_cstm no-record-found">No Record Found!</td></tr>
											@endif
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- ============ service data end ========= -->

				<br><br>														

				<!-- ============ product data start ========= -->

				<div class="row">
					<div class="col-lg-12">
						<div class="cards_compny bg-white">	
							<div class="card-bordered custm_radius_spr p-0 mb-4">
								<div class="card_header mb-0 pb-0">  
									<div class="row align-items-center">
										<div class="col-12">
											<div class="business_Div">
												<h2 class="title_addcust">Product Order History</h3>
											</div>
										</div>
									</div>
								</div> 
							</div> 
							
							<div class="card-bordered custm_radius_spr">
								<div class="common-tables @if (count($orders) == 0) no-record-table @endif">
									<table class="min-w-full border-collapse block min-w-full datatable" id="datatable">
										<thead class="table-header-group">
											<tr class="t_head_row">
												<th class="nk-tb-col">S.No</th>
												<th class="nk-tb-col">Action</th>
												<th class="nk-tb-col">Business Name</th>
												<th class="nk-tb-col">Product Name</th>
												<th class="nk-tb-col">Address</th>
												<th class="nk-tb-col">Total Amount Paid</th>
												<th class="nk-tb-col">Order Date</th>
												@if( !empty(Auth::user()->companyreferrel))
													@if(Auth::user()->user_wallets )
														<th class="nk-tb-col">Wallet Amount</th>
														<th class="nk-tb-col">Balance In Wallet</th>
														<th class="nk-tb-col">Paid Wallet</th>
													@endif
												@endif
												<th class="nk-tb-col">Paid Card</th>
												<th class="nk-tb-col">Shipping Cost</th>
												<th class="nk-tb-col">Transaction Id</th>
												<th class="nk-tb-col">Card Payment Status</th>
												<th class="nk-tb-col">Your Discount Code</th>
												<th class="nk-tb-col">Location</th>
											</tr>
										</thead>
										<tbody class="md:table-row-group">
											@if (count($orders) > 0) 
												@foreach($orders as $key => $order)
													@if($order->type == 'option4' && $order->is_subscription == 0)					
														<tr class="t_body_row">
															<td class="nk-tb-col t_body_cstm">ORD-{{ $order->order_id }}</td>
															<td class="nk-tb-col t_body_cstm">

																<?php 
																	$show_action = "yes";
																	$card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); 
																	if($card_pay_status && $card_pay_status != 'succeeded'){
																		$show_action = "no";
																	}
																?>

																@if($show_action == 'yes')
																	@if($order->bookingtable->is_cancelled == 1)
																		Order Cancelled
																	@else
																		@if($order->bookingtable->is_accepted == 1)
																			Order Accepted
																			@if($order->bookingtable->discount_code == '' || $order->bookingtable->discount_code == null)

																				@if($order->query_send == 1)
																					@if($order->dispute == 2)
																						<small>(Query Solved)</small>
																					@else
																						<small>(Query Raised)</small>
																					@endif
																				@endif

																				@if($order->query_send == 0)
																					<!-- ======== show query button for direct checkout if order is accepted start =========  -->
																					<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																					<!-- Check if the difference is less than or equal to 5 days -->
																					<?php if ($interval->days <= 5) : ?>
																						<!-- Show the query button -->
																						<a class="btn btn-danger query_order mt-1" data="" data-bs-toggle="modal" data-booking_id="{{$order->id}}" data-bs-target="#staticQuery">Send Query</a> 
																					<?php endif; ?>
																					<!-- ======== show query button for direct checkout if order is accepted end =========  -->
																				@endif
																			@endif
																		@else
																			@if($order->bookingtable->is_accepted == 0)
																				@if($order->bookingtable->is_cancelled == 0)
																				<!-- ======== direct checkout action start =========  -->
																				<?php if( $order->slot_id == '') : ?>
																					<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																					<?php $current_date_time = new DateTime(); ?> 
																					<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																					<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																					<!-- cancel button show within 24 hours of the order_created_at_date -->
																					<?php if($total_hours_diff < 24) : ?>
																						<!-- ======== cancel button show ======== -->
																						<a href="<?php echo url("/customer/cancelorder/{$order->order_id}");  ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you confirm to cancel the order?');">Cancel</a>
																					<?php endif; ?>		
																				<?php endif; ?>
																				<!-- ======== direct checkout action end =========  -->
																				@endif
																			@endif
																		@endif
																	@endif
																@else
																	Card Payment Failure
																@endif

															</td>


															<td class="nk-tb-col t_body_cstm"><b></b>@if($order->supplier){{$order->supplier->business_name}}@endif</td>
															
															<td class="nk-tb-col t_body_cstm"> <b>{{ $order->service_name }}</b></td>  

															@if($order->checkout_address)
																<td class="nk-tb-col t_body_cstm"><b>{{ $order->checkout_address }}</b></td>
															@else
																<td class="nk-tb-col t_body_cstm"></td>
															@endif

															<td class="nk-tb-col t_body_cstm"><b>{{ $order->price }} GBP</b></td>

															<td class="nk-tb-col t_body_cstm"><b>{{ date('M d, Y h:i:s',strtotime($order->created_at)) }}</b></td>

															@if( !empty(Auth::user()->companyreferrel))
																@if(Auth::user()->user_wallets )
																	<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->amt_in_wallet }}	GBP	@endif </b></td>
																	<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->remaining_in_wallet }} GBP @endif</b></td>
																	<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->paid_from_wallet }} GBP @endif</b></td>
																@endif
															@endif

															
															<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->paid_from_card }} GBP @endif</b></td> 

															<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->shipping_cost > 0){{ $order->bookingtable->shipping_cost }} GBP @endif</b></td>

															<?php $card_pay= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('balance_transaction')->first(); ?>
															<td class="nk-tb-col t_body_cstm"><b>@if($card_pay){{ $card_pay }}@endif</b></td>

															
															
															<?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); ?>
															<td class="nk-tb-col t_body_cstm text-capitalize"><b>@if($card_pay_status){{ $card_pay_status }}@endif</b></td>

															<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->discount_code }}@endif</b></td>
															<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->multi_location_postcode){{ $order->bookingtable->multi_location_postcode }}, {{ $order->bookingtable->multi_location_address }} @endif</b></td>
													
														</tr>
													@endif
												@endforeach
											@else
												<tr class="t_body_row"><td colspan="15" class="p-2 border t_body_cstm no-record-found">No Record Found!</td></tr>
											@endif
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- ============ product data end ========= -->

				<br><br>	

				<!-- ============ subscription data start ========= -->

				<div class="row">
					<div class="col-lg-12">
						<div class="cards_compny bg-white">	
							<div class="card-bordered custm_radius_spr">
								<div class="card_header mb-0 pb-0">  
									<div class="row align-items-center">
										<div class="col-12">
											<div class="business_Div">
												<h2 class="title_addcust">Subscription Order History</h3>
											</div>
										</div>
									</div>
								</div> 
							</div> 
							
							<div class="card-bordered custm_radius_spr">
								<div class="common-tables @if (count($orders) == 0) no-record-table @endif">
									<table class="min-w-full border-collapse block min-w-full datatable" id="datatable">
										<thead class="table-header-group">
											<tr class="t_head_row">
												<th class="nk-tb-col">S.No</th>
												<th class="nk-tb-col">Subscription ID</th>
												<th class="nk-tb-col">Renewal Subscription</th>
												<th class="nk-tb-col">Cancel Subscription</th>
												<th class="nk-tb-col">Interval</th>
												<th class="nk-tb-col">Subscription For</th>
												<th class="nk-tb-col">Address</th>
												<th class="nk-tb-col">Start Date</th>
												<th class="nk-tb-col">Next Renewal Date</th>
												<th class="nk-tb-col">Business Name</th>
												<th class="nk-tb-col t-head ">Total Amount Paid</th>
												@if( !empty(Auth::user()->companyreferrel))
													@if(Auth::user()->user_wallets )
														<th class="nk-tb-col">Wallet Amount</th>
														<th class="nk-tb-col">Balance In Wallet</th>
														<th class="nk-tb-col">Paid Wallet</th>
													@endif
												@endif
												<th class="nk-tb-col">Paid Card</th>
												<th class="nk-tb-col">Transaction Id</th>
												<th class="nk-tb-col">Card Payment Status</th>
												<th class="nk-tb-col">Status</th>
												<th class="nk-tb-col">Your Discount Code</th>
												<th class="nk-tb-col">Location</th>
											</tr>
										</thead>
										<tbody class="md:table-row-group">
											@if (count($orders) > 0) 
												@foreach($orders as $key => $order)
													@if($order->is_subscription == 1 && $order->bookingtable->parent_subscription_id == NULL)					
														<tr class="t_body_row">
															<td class="nk-tb-col t_body_cstm">ORD-{{ $order->order_id }}</td>
															<td class="nk-tb-col t_body_cstm">
																{{ $order->bookingtable->subscription_id }}
															</td>

															<?php 
																$show_action = "yes";
																$card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first();
																if($card_pay_status && $card_pay_status != 'succeeded'){
																	$show_action = "no";
																} 
															?>

															<td class="nk-tb-col t_body_cstm text-capitalize">
																@if($show_action == 'yes')
																	<a href="<?php echo url("/customer/renewal_subscription/{$order->bookingtable->subscription_id}");  ?>" class="btn btn-primary cancel_order">All Renewals</a>
																@else
																	Card Payment Failure
																@endif
															</td>

															<td class="nk-tb-col t_body_cstm text-capitalize">
																@if($show_action == 'yes')
																	@if($order->bookingtable->is_subscription_cancelled == 1)
																		Subscription Cancelled
																	@endif
																	@if($order->bookingtable->is_subscription_cancelled == 0)
																		<a href="<?php echo url("/customer/cancel_subscription/{$order->bookingtable->subscription_id}");  ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you confirm to cancel the subscription?');">Cancel</a>
																	@endif
																@else
																	Card Payment Failure
																@endif
															</td>

															<td class="nk-tb-col t_body_cstm">
																<span class="badge badge-success" style="background: #5f8670;">Recurring</span><br>
																@switch($order->bookingtable->subscription_period)
																	@case('monthly')
																		Every Month
																		@break

																	@case('days_7')
																		Every 7 Days
																		@break

																	@case('days_14')
																		Every 14 Days
																		@break	
																
																	@case('days_28')
																		Every 28 Days
																		@break
																@endswitch
															</td>

															<td class="nk-tb-col t_body_cstm"> 
																<span class="badge badge-success" style="background: #5f8670;">{{ $order->bookingtable->subscription_for }}</span>
																@if($order->bookingtable->subscription_product_type != 0 && $order->bookingtable->subscription_product_type != null)
																	<span class="badge badge-success" style="background: #5f8670;">
																		@if($order->bookingtable->subscription_product_type == 'physical')
																			Physical
																		@endif
																		@if($order->bookingtable->subscription_product_type == 'non_physical')
																			Non-physical
																		@endif
																	</span>
																@endif
																<br>					
																<b>{{ $order->service_name }}</b>
															</td>
															  
															@if($order->checkout_address)
																<td class="nk-tb-col t_body_cstm"><b>{{ $order->checkout_address }}</b></td>	
															@else
																<td class="nk-tb-col t_body_cstm">NA</td>
															@endif

															<td class="nk-tb-col t_body_cstm">
																<b>{{ date('M d, Y',strtotime($order->bookingtable->subscription_start_date)) }}</b>
															</td>

															<td class="nk-tb-col t_body_cstm">
																<b>{{ date('M d, Y',strtotime($order->bookingtable->subscription_next_date)) }}</b>
															</td>

															<td class="nk-tb-col t_body_cstm">
																@if($order->supplier){{$order->supplier->business_name}}@endif 
															</td>

															<td class="nk-tb-col t_body_cstm"><b>{{ $order->price }} GBP</b></td>

															

															@if( !empty(Auth::user()->companyreferrel))
																@if(Auth::user()->user_wallets )
																	<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->amt_in_wallet }} GBP @endif </b></td>
																	<td class="nk-tb-colt_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->remaining_in_wallet }} GBP @endif</b></td>
																	<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->paid_from_wallet }} GBP @endif</b></td>
																@endif
															@endif

															
															<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->paid_from_card }} GBP @endif</b></td> 

															<?php $card_pay= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('balance_transaction')->first(); ?>
															<td class="nk-tb-col t_body_cstm"><b>@if($card_pay){{ $card_pay }} @else NA @endif</b></td>

															<?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); ?>
															<td class="nk-tb-col t_body_cstm"><b>@if($card_pay_status){{ $card_pay_status }} @else NA @endif</b></td>

															<td class="nk-tb-col t_body_cstm text-capitalize">{{ $order->bookingtable->subscription_status }}</td>

															<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->discount_code }}@endif</b></td>
															<td class="nk-tb-col t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->multi_location_postcode){{ $order->bookingtable->multi_location_postcode }}, {{ $order->bookingtable->multi_location_address }} @endif</b></td>

														</tr>
													@endif
												@endforeach
											@else
												<tr class="t_body_row"><td colspan="15" class="p-2 border t_body_cstm no-record-found">No Record Found!</td></tr>
											@endif
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- ============ subscription data end ========= -->



			</div>
		</div>

																		


	</div>
</x-customer-layout>

<script>
  	$(document).ready(function() {
    	$('.datatable').DataTable({
			"order": [[0, "desc"]]
		});
		$(".dataTable ").wrap("<div class='table-wrapper'></div>");
	});
</script>

<div class="modal fade" id="staticQuery" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title h4" id="myLargeModalLabel">Please Submit Query </h5>
				<button type="button" class="close waves-effect waves-light" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<span id="msg"></span>
				<form action="" method="post" enctype="multipart/form-data"> 
					@csrf
					<input type="hidden" name="booking_id" value="">
					<div class="col-md-12 mt-3">
						<div class="md-form">
							<input type="text" id="Subject" name="subject" class="form-control" value="" placeholder = "Subject" >
							<span id="subject_error"></span>
						</div>
					</div>
					<div class="col-md-12 mt-3">
						<div class="md-form">
							<textarea id="query" name="query" class="form-control" placeholder = "Write us" rows="4" cols="50" ></textarea>
							<span id="query_error"></span>
						</div>
					</div>
					<div class="col-md-12 mt-3">
						<input type="button" class="btn btn-primary mb-2 waves-effect waves-light change-pwd send_query_btn" name ="submit" value="Send">
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(".close").click(function(){
		$('#staticQuery').modal('toggle');
	});
	$(".query_order").click(function(){
		var booking_id =$(this).data('booking_id');
		$("input[name=booking_id]").val(booking_id)
	});

	$(".send_query_btn").click(function(){
	
		var form_data = new FormData();
		var valid=true;

		if($("input[name=subject]").val()==''){
			$("#subject_error").html('Subject is required!');
			$("#subject_error").addClass('invalid');
			valid=false;	
		}else{
			valid=true;	
			$("#subject_error").html('');
			$("#subject_error").removeClass('invalid');
		}

		if($("#query").val()==''){
			$("#query_error").html('Query is required!');
			$("#query_error").addClass('invalid');
			valid=false;	
		}else{
			valid=true;	
			$("#query_error").html('');
			$("#query_error").removeClass('invalid');
		}

		if(valid==true){	
			form_data.append("booking_id",$("input[name=booking_id]").val());
			form_data.append("subject",$("input[name=subject]").val());
			form_data.append("query",$("#query").val());
			form_data.append("_token", '{{ csrf_token() }}');
			$.ajax({        
				url:"{{ url('customer/send_query') }}",
				type: "POST",              
				data: form_data,    
				contentType: false,
				cache: false,
				processData: false,   
				success:function(data)
				{
					if(data=='done'){
						$("#msg").html('<p class="cst_msg">Successfully Submit</p>'); 
						setTimeout(() => {
							$('#staticQuery').modal('toggle');
						}, "1000"); 
					}
				}
			});
		}    
	});
</script>
