<x-app-layout>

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

	<div class="service_booking_Sct">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<x-slot name="header">
						<h2 class="font-semibold text-xl text-gray-800 leading-tight">
						  Order History
						</h2>
					</x-slot>
				</div>
			</div>
		</div> 

		<!-- ============ service data start ========= -->
	
		<div class="cstm-service_book">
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
			<div class="innerboking_serv cstm_boxshadow border-gray-200">
				<div class="card-bordered custm_radius_spr p-3 mb-4">
					<div class="card_header mb-0 pb-0">  
						<div class="row align-items-center">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="business_Div">
									<h3 class="dasbord_titles">Order History</h3>
								</div>
							</div>
						</div>
					</div> 
				</div> 
				<div class="card-bordered custm_radius_spr">
					<div class="table-responsive">
						<table class="min-w-full border-collapse block min-w-full datatable" id="datatable">
							<thead class="table-header-group">
								<tr class="t_head_row">
									<th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Action</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Amount (£)</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Name</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Service Scheduled At</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Product Shipping Cost</th>

									<th class="p-2 border t-head bg-blue-600 text-white" style="min-width: 500px;">Subscription Details</th>

									<th class="p-2 border t-head bg-blue-600 text-white">User</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Address</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Created Date</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Transaction Id</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Customer's Card Payment Status</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Payment Status</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Discount Code</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Location</th>
								</tr>
							</thead>
							<tbody class="md:table-row-group">
								@if (count($orders) > 0 ) 
									@foreach($orders as $key => $order)
										<tr class="t_body_row">


											<!-- ============== S.No start ============== -->
											<td class="p-2 border t_body_cstm">ORD-{{$order->order_id}}</td>
											<!-- ============== S.No end ============== -->



											<!-- ============== Action start ============== -->
											@if($order->type != 'option4' && $order->bookingtable->is_subscription == 0)
												<td class="p-2 border t_body_cstm">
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
																Order Accepted By You

																@if($order->query_send == 1)
																	@if($order->dispute == 2)
																		<small>(Query Solved)</small>
																	@elseif($order->dispute == 1)
																		<small>(Query Raised)</small>
																	@endif
																@endif

															@endif		
															@if($order->bookingtable->is_accepted == 0)
																@if($order->bookingtable->is_cancelled == 0)
																<!-- ======== not direct checkout action start =========  -->
																<?php if( $order->slot_id != null && $order->slot_id != '') : ?>
																	<?php $order_date = new DateTime($order->booking_date.' '.$order->bookingtable->service_start.':00'); ?>
																	<?php $current_date_time = new DateTime(); ?> 
																	<?php $interval = $order_date->diff($current_date_time); ?>
																	<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																	<!-- accept / cancel button show till 48 hours before of the order date -->
																	<?php if($total_hours_diff > 48) : ?>
																		<!-- ======== accept / cancel button show ======== -->
																		<a href="<?php echo url("/acceptorder/{$order->order_id}"); ?>" class="btn btn-primary accept_order">Accept</a>
																		<a href="<?php echo url("/cancelorder/{$order->order_id}"); ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you sure you want to Cancel this order?');">Cancel</a>
																	<?php endif; ?>	
																<?php endif; ?>
																<!-- ======== not direct checkout action end =========  -->

																<!-- ======== direct checkout action start =========  -->
																<?php if( $order->slot_id == '') : ?>
																	<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																	<?php $current_date_time = new DateTime(); ?> 
																	<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																	<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																	<!-- accept / cancel button show within 48 hours of the order_created_at_date -->
																	<?php if($total_hours_diff < 48) : ?>
																		<!-- ======== accept / cancel button show ======== -->
																		<a href="<?php echo url("/acceptorder/{$order->order_id}"); ?>" class="btn btn-primary accept_order">Accept</a>
																		<a href="<?php echo url("/cancelorder/{$order->order_id}"); ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you sure you want to Cancel this order?');">Cancel</a>
																	<?php endif; ?>		
																<?php endif; ?>
																<!-- ======== direct checkout action end =========  -->
																@endif
															@endif
														@endif
													@else
														Card Payment Failure
													@endif
												</td> 
											@elseif($order->type == 'option4' && $order->bookingtable->is_subscription == 0)
												<td class="p-2 border t_body_cstm">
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
																Order Accepted By You

																@if($order->query_send == 1)
																	@if($order->dispute == 2)
																		<small>(Query Solved)</small>
																	@elseif($order->dispute == 1)
																		<small>(Query Raised)</small>
																	@endif
																@endif

															@endif		
															@if($order->bookingtable->is_accepted == 0)
																@if($order->bookingtable->is_cancelled == 0)
																<!-- ======== direct checkout action start =========  -->
																<?php if( $order->slot_id == '') : ?>
																	<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																	<?php $current_date_time = new DateTime(); ?> 
																	<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																	<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																	<!-- accept / cancel button show within 48 hours of the order_created_at_date -->
																	<?php if($total_hours_diff < 48) : ?>
																		<!-- ======== accept / cancel button show ======== -->
																		<a href="<?php echo url("/acceptorder/{$order->order_id}"); ?>" class="btn btn-primary accept_order">Accept</a>
																		<a href="<?php echo url("/cancelorder/{$order->order_id}"); ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you sure you want to Cancel this order?');">Cancel</a>
																	<?php endif; ?>		
																<?php endif; ?>
																<!-- ======== direct checkout action end =========  -->
																@endif
															@endif
														@endif	
													@else
														Card Payment Failure
													@endif
												</td>
											@endif
											<!-- ============== Action end ============== -->



											<!-- ============== Order Amount start ============== -->
											<td class="p-2 border t_body_cstm"><b>{{ $order->price }} GBP</b></td>
											<!-- ============== Order Amount end ============== -->



											<!-- ============== Order Name start ============== -->
											<td class="p-2 border t_body_cstm"> 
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
											<!-- ============== Order Name end ============== -->
											 


											<!-- ============== Service Scheduled At start ============== -->
											@if($order->type != 'option4' && $order->bookingtable->is_subscription == 0)
												@if($order->booking_date)
													<td class="p-2 border t_body_cstm">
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
													<td class="p-2 border t_body_cstm">NA</td>
												@endif
											@else
												<td class="p-2 border t_body_cstm">NA</td>						
											@endif
											<!-- ============== Service Scheduled At end ============== -->



											<!-- ============== Product Shipping Cost start ============== -->
											<td class="p-2 border t_body_cstm"><b></b>@if($order->bookingtable && $order->bookingtable->shipping_cost > 0){{$order->bookingtable->shipping_cost}} GBP @else NA @endif</td>
											<!-- ============== Product Shipping Cost end ============== -->



											<!-- ============== Subscription Details start ============== -->
											<td class="p-2 border t_body_cstm"> 

												@if($order->bookingtable->is_subscription == 1 && $order->bookingtable->parent_subscription_id == NULL) 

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
																<a href="<?php echo url("/renewal_subscription/{$order->bookingtable->subscription_id}");  ?>" class="text-black"><u>Check All Renewals</u></a>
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
																@else
																	NA	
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
											<!-- ============== Subscription Details end ============== -->



											<!-- ============== User start ============== -->
											<td class="p-2 border t_body_cstm">
												@if($order->user){{$order->user->firstname}} {{$order->user->lastname}} @endif <br>
												@if($order->user){{$order->user->email}} @endif <br>
												@if($order->user){{$order->user->business_phone_number}} @endif
											</td>
											<!-- ============== User end ============== -->



											<!-- ============== Address start ============== -->
											@if($order->checkout_address)
												<td class="p-2 border t_body_cstm">@if($order->checkout_address){{ $order->checkout_address }}@endif</td>
											@else
												<td class="p-2 border t_body_cstm">NA</td>
											@endif
											<!-- ============== Address end ============== -->



											<!-- ============== Order Created Date start ============== -->
											<td class="p-2 border t_body_cstm"><b>{{ date('M d, Y h:i:s',strtotime($order->created_at)) }}</b></td>
											<!-- ============== Order Created Date end ============== -->



											<!-- ============== Transaction Id start ============== -->
											<?php $card_pay= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('balance_transaction')->first(); ?>
											<td class="p-2 border t_body_cstm"><b>@if($card_pay){{ $card_pay }} @else NA @endif</b></td>
											<!-- ============== Transaction Id end ============== -->



											<!-- ============== Customer's Card Payment Status start ============== -->
											<?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); ?>
											<td class="p-2 border t_body_cstm text-capitalize"><b>@if($card_pay_status){{ $card_pay_status }} @else NA @endif</b></td>
											<!-- ============== Customer's Card Payment Status end ============== -->



											<!-- ============== Payment Status start ============== -->
											<td class="p-2 border t_body_cstm">
												<b>
													@if($show_action == 'yes')
														@if($order->bookingtable)
															@if($order->bookingtable->is_cancelled == 1)
																Cancelled 
															@else 
																{{ $order->bookingtable->status }} 
															@endif
														@endif
													@else
														Card Payment Failure
													@endif
												</b>
											</td>
											<!-- ============== Payment Status end ============== -->



											<!-- ============== Discount Code start ============== -->
											<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->discount_code != ''){{ $order->bookingtable->discount_code }} @else NA @endif</b></td>
											<!-- ============== Discount Code end ============== -->



											<!-- ============== Location start ============== -->
											<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->multi_location_postcode){{ $order->bookingtable->multi_location_postcode }}, {{ $order->bookingtable->multi_location_address }} @else NA @endif</b></td>
											<!-- ============== Location end ==============-->

										</tr>
									@endforeach
								@else
									<tr><td colspan="16" class="p-2 border t_body_cstm">No Record Found!</td></tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>





















	<div class="service_booking_Sct      d-none">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<x-slot name="header">
						<h2 class="font-semibold text-xl text-gray-800 leading-tight">
						  Services Order History
						</h2>
					</x-slot>
				</div>
			</div>
		</div> 

		<!-- ============ service data start ========= -->
	
		<div class="cstm-service_book">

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

			<div class="innerboking_serv cstm_boxshadow border-gray-200">
				<div class="card-bordered custm_radius_spr p-3 mb-4">
					<div class="card_header mb-0 pb-0">  
						<div class="row align-items-center">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="business_Div">
									<h3 class="dasbord_titles">Services Order History</h3>
								</div>
							</div>
						</div>
					</div> 
				</div> 
				
				<div class="card-bordered custm_radius_spr">
					<div class="table-responsive">
						<table class="min-w-full border-collapse block min-w-full datatable" id="datatable">
							<thead class="table-header-group">
								<tr class="t_head_row">
									<th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Amount (£)</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Action</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Name</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Scheduled for</th>
									<th class="p-2 border t-head bg-blue-600 text-white">User Name</th>
									<th class="p-2 border t-head bg-blue-600 text-white">User Email</th>
									<th class="p-2 border t-head bg-blue-600 text-white">User Phone</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Slot</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Service Day</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Service Address</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Date</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Transaction Id</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Customer's Card Payment Status</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Payment Status</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Discount Code</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Location</th>
								</tr>
							</thead>
							<tbody class="md:table-row-group">
								@if (count($orders) > 0 ) 
									@foreach($orders as $key => $order)
										@if($order->type != 'option4' && $order->bookingtable->is_subscription == 0)
											<tr class="t_body_row">
												<td class="p-2 border t_body_cstm">ORD-{{$order->order_id}}</td>
												<td class="p-2 border t_body_cstm"><b>{{ $order->price }} GBP</b></td>
												<td class="p-2 border t_body_cstm">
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
																Order Accepted By You

																@if($order->query_send == 1)
																	@if($order->dispute == 2)
																		<small>(Query Solved)</small>
																	@elseif($order->dispute == 1)
																		<small>(Query Raised)</small>
																	@endif
																@endif

															@endif		
															@if($order->bookingtable->is_accepted == 0)
																@if($order->bookingtable->is_cancelled == 0)
																<!-- ======== not direct checkout action start =========  -->
																<?php if( $order->slot_id != null && $order->slot_id != '') : ?>
																	<?php $order_date = new DateTime($order->booking_date.' '.$order->bookingtable->service_start.':00'); ?>
																	<?php $current_date_time = new DateTime(); ?> 
																	<?php $interval = $order_date->diff($current_date_time); ?>
																	<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																	<!-- accept / cancel button show till 48 hours before of the order date -->
																	<?php if($total_hours_diff > 48) : ?>
																		<!-- ======== accept / cancel button show ======== -->
																		<a href="<?php echo url("/acceptorder/{$order->order_id}"); ?>" class="btn btn-primary accept_order">Accept</a>
																		<a href="<?php echo url("/cancelorder/{$order->order_id}"); ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you sure you want to Cancel this order?');">Cancel</a>
																	<?php endif; ?>	
																<?php endif; ?>
																<!-- ======== not direct checkout action end =========  -->

																<!-- ======== direct checkout action start =========  -->
																<?php if( $order->slot_id == '') : ?>
																	<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																	<?php $current_date_time = new DateTime(); ?> 
																	<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																	<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																	<!-- accept / cancel button show within 48 hours of the order_created_at_date -->
																	<?php if($total_hours_diff < 48) : ?>
																		<!-- ======== accept / cancel button show ======== -->
																		<a href="<?php echo url("/acceptorder/{$order->order_id}"); ?>" class="btn btn-primary accept_order">Accept</a>
																		<a href="<?php echo url("/cancelorder/{$order->order_id}"); ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you sure you want to Cancel this order?');">Cancel</a>
																	<?php endif; ?>		
																<?php endif; ?>
																<!-- ======== direct checkout action end =========  -->
																@endif
															@endif
														@endif
													@else
														Card Payment Failure
													@endif

												</td> 
												<td class="p-2 border t_body_cstm"> <b>{{ $order->service_name }}</b></td>
												
												@if($order->booking_date)
													<td class="p-2 border t_body_cstm"><b>{{ date('M d, Y', strtotime($order->booking_date))}} @if($order->bookingtable){{$order->bookingtable->service_start}}@endif</b></td>
												@else
													<td class="p-2 border t_body_cstm"></td>
												@endif

												<td class="p-2 border t_body_cstm"><b></b>@if($order->user){{$order->user->firstname}} {{$order->user->lastname}} @endif</td>
												<td class="p-2 border t_body_cstm"><b></b>@if($order->user){{$order->user->email}} @endif</td>
												<td class="p-2 border t_body_cstm"><b></b>@if($order->user){{$order->user->business_phone_number}} @endif</td>

												@if($order->bookingtable->service_start)
													<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable){{$order->bookingtable->service_start}}-{{$order->bookingtable->service_end}}@endif</b></td>
												@else
													<td class="p-2 border t_body_cstm"></td>
												@endif

												@if($order->bookingtable->service_day)
													<td class="p-2 border t_body_cstm"><b></b>@if($order->bookingtable){{ $order->bookingtable->service_day }}@endif</td>
												@else
													<td class="p-2 border t_body_cstm"></td>
												@endif

												@if($order->checkout_address)
													<td class="p-2 border t_body_cstm">@if($order->checkout_address){{ $order->checkout_address }}@endif</td>
												@else
													<td class="p-2 border t_body_cstm"></td>
												@endif

												<td class="p-2 border t_body_cstm"><b>{{ date('M d, Y h:i:s',strtotime($order->created_at)) }}</b></td>
												<?php $card_pay= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('balance_transaction')->first(); ?>
												<td class="p-2 border t_body_cstm"><b>@if($card_pay){{ $card_pay }}@endif</b></td>

												<?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); ?>
												<td class="p-2 border t_body_cstm text-capitalize"><b>@if($card_pay_status){{ $card_pay_status }}@endif</b></td>

												<td class="p-2 border t_body_cstm">
													<b>
														@if($show_action == 'yes')
															@if($order->bookingtable)
																@if($order->bookingtable->is_cancelled == 1)
																	Cancelled 
																@else 
																	{{ $order->bookingtable->status }} 
																@endif
															@endif
														@else
															Card Payment Failure
														@endif
													</b>
												</td>

												<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->discount_code }}@endif</b></td>
												<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->multi_location_postcode){{ $order->bookingtable->multi_location_postcode }}, {{ $order->bookingtable->multi_location_address }} @endif</b></td>

											</tr>
										@endif	
									@endforeach
								@else
									<tr><td colspan="16" class="p-2 border t_body_cstm">No Record Found!</td></tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<!-- ============ service data end ========= -->

		<br><br>

		<!-- ============ product data start ========= -->

		<div class="cstm-service_book">
			<div class="innerboking_serv cstm_boxshadow border-gray-200">
				<div class="card-bordered custm_radius_spr p-3 mb-4">
					<div class="card_header mb-0 pb-0">  
						<div class="row align-items-center">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="business_Div">
									<h3 class="dasbord_titles">Product Order History</h3>
								</div>
							</div>
						</div>
					</div> 
				</div> 

				<div class="card-bordered custm_radius_spr">
					<div class="table-responsive">
						<table class="min-w-full border-collapse block min-w-full datatable" id="datatable">
							<thead class="table-header-group">
								<tr class="t_head_row">
									<th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Action</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Amount (£)</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Name</th>
									<th class="p-2 border t-head bg-blue-600 text-white">User Name</th>
									<th class="p-2 border t-head bg-blue-600 text-white">User Email</th>
									<th class="p-2 border t-head bg-blue-600 text-white">User Phone</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Address</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Date</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Shipping Cost</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Transaction Id</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Customer's Card Payment Status</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Payment Status</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Discount Code</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Location</th>
								</tr>
							</thead>
							<tbody class="md:table-row-group">
								@if (count($orders) > 0 ) 
									@foreach($orders as $key => $order)
										@if($order->type == 'option4' && $order->bookingtable->is_subscription == 0)
											<tr class="t_body_row">
												<td class="p-2 border t_body_cstm">ORD-{{$order->order_id}}</td>
												<td class="p-2 border t_body_cstm">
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
																Order Accepted By You

																@if($order->query_send == 1)
																	@if($order->dispute == 2)
																		<small>(Query Solved)</small>
																	@elseif($order->dispute == 1)
																		<small>(Query Raised)</small>
																	@endif
																@endif

															@endif		
															@if($order->bookingtable->is_accepted == 0)
																@if($order->bookingtable->is_cancelled == 0)
																<!-- ======== direct checkout action start =========  -->
																<?php if( $order->slot_id == '') : ?>
																	<?php $order_created_at_date = new DateTime($order->created_at); ?> 
																	<?php $current_date_time = new DateTime(); ?> 
																	<?php $interval = $current_date_time->diff($order_created_at_date); ?>
																	<?php $total_hours_diff = $interval->days * 24 + $interval->h; ?>
																	<!-- accept / cancel button show within 48 hours of the order_created_at_date -->
																	<?php if($total_hours_diff < 48) : ?>
																		<!-- ======== accept / cancel button show ======== -->
																		<a href="<?php echo url("/acceptorder/{$order->order_id}"); ?>" class="btn btn-primary accept_order">Accept</a>
																		<a href="<?php echo url("/cancelorder/{$order->order_id}"); ?>" class="btn btn-primary cancel_order" onclick="return confirm('Are you sure you want to Cancel this order?');">Cancel</a>
																	<?php endif; ?>		
																<?php endif; ?>
																<!-- ======== direct checkout action end =========  -->
																@endif
															@endif
														@endif	
													@else
														Card Payment Failure
													@endif
												</td>
												<td class="p-2 border t_body_cstm"><b>{{ $order->price }} GBP</b></td>
												<td class="p-2 border t_body_cstm"> <b>{{ $order->service_name }}</b></td>
												<td class="p-2 border t_body_cstm"><b></b>@if($order->user){{$order->user->firstname}} {{$order->user->lastname}} @endif</td>
												<td class="p-2 border t_body_cstm"><b></b>@if($order->user){{$order->user->email}} @endif</td>
												<td class="p-2 border t_body_cstm"><b></b>@if($order->user){{$order->user->business_phone_number}} @endif</td>

												@if($order->checkout_address)
													<td class="p-2 border t_body_cstm">@if($order->checkout_address){{ $order->checkout_address }}@endif</td>
												@else
													<td class="p-2 border t_body_cstm"></td>
												@endif

												<td class="p-2 border t_body_cstm"><b>{{ date('M d, Y h:i:s',strtotime($order->created_at)) }}</b></td>

												<td class="p-2 border t_body_cstm"><b></b>@if($order->bookingtable && $order->bookingtable->shipping_cost > 0){{$order->bookingtable->shipping_cost}} @endif</td>

												<?php $card_pay= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('balance_transaction')->first(); ?>
												<td class="p-2 border t_body_cstm"><b>@if($card_pay){{ $card_pay }}@endif</b></td>

												

												<?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); ?>
												<td class="p-2 border t_body_cstm text-capitalize"><b>@if($card_pay_status){{ $card_pay_status }}@endif</b></td>

												<td class="p-2 border t_body_cstm">
													<b>
														@if($show_action == 'yes')
															@if($order->bookingtable)
																@if($order->bookingtable->is_cancelled == 1)
																	Cancelled 
																@else 
																	{{ $order->bookingtable->status }} 
																@endif
															@endif
														@else
															Card Payment Failure
														@endif
													</b>
												</td>


												<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->discount_code }}@endif</b></td>
												<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->multi_location_postcode){{ $order->bookingtable->multi_location_postcode }}, {{ $order->bookingtable->multi_location_address }} @endif</b></td>

											</tr>
										@endif
									@endforeach
								@else
									<tr><td colspan="16" class="p-2 border t_body_cstm">No Record Found!</td></tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<!-- ============ product data end ========= -->

		<br><br>

		<!-- ============ subscription data start ========= -->

		<div class="cstm-service_book">
			<div class="innerboking_serv cstm_boxshadow border-gray-200">
				<div class="card-bordered custm_radius_spr p-3 mb-4">
					<div class="card_header mb-0 pb-0">  
						<div class="row align-items-center">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="business_Div">
									<h3 class="dasbord_titles">Subscription Order History</h3>
								</div>
							</div>
						</div>
					</div> 
				</div> 

				<div class="card-bordered custm_radius_spr">
					<div class="table-responsive">
						<table class="min-w-full border-collapse block min-w-full datatable" id="datatable">
							<thead class="table-header-group">
								<tr class="t_head_row">
									<th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Subscription ID</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Renewal Subscription</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Cancel Subscription</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Interval</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Subscription For</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Address</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Start Date</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Next Renewal Date</th>
									<th class="p-2 border t-head bg-blue-600 text-white">User</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Order Amount (£)</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Transaction Id</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Customer's Card Payment Status</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Payment Status</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Discount Code</th>
									<th class="p-2 border t-head bg-blue-600 text-white">Location</th>
								</tr>
							</thead>
							<tbody class="md:table-row-group">
								@if (count($orders) > 0 ) 
									@foreach($orders as $key => $order)
										@if($order->bookingtable->is_subscription == 1 && $order->bookingtable->parent_subscription_id == NULL)
											<tr class="t_body_row">
												<td class="p-2 border t_body_cstm">ORD-{{$order->order_id}}</td>
												<td class="p-2 border t_body_cstm">
													{{ $order->bookingtable->subscription_id }}	
												</td>

												<?php 
													$show_action = "yes";
													$card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first();
													if($card_pay_status && $card_pay_status != 'succeeded'){
														$show_action = "no";
													}  
												?>

												<td class="p-2 border t_body_cstm">
													@if($show_action == 'yes')
														<a href="<?php echo url("/renewal_subscription/{$order->bookingtable->subscription_id}");  ?>" class="btn btn-primary cancel_order">All Renewals</a>
													@else
														Card Payment Failure
													@endif	
												</td>

												<td class="p-2 border t_body_cstm">
													@if($show_action == 'yes')
														@if($order->bookingtable->is_subscription_cancelled == 1)
															Subscription Cancelled
														@else
															NA	
														@endif
													@else
														Card Payment Failure
													@endif
												</td>

												<td class="p-2 border t_body_cstm">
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
												<td class="p-2 border t_body_cstm"> 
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
													<td class="p-2 border t_body_cstm">@if($order->checkout_address){{ $order->checkout_address }}@endif</td>
												@else
													<td class="p-2 border t_body_cstm">NA</td>
												@endif

												<td class="p-2 border t_body_cstm">
													<b>{{ date('M d, Y',strtotime($order->bookingtable->subscription_start_date)) }}</b>
												</td>

												<td class="p-2 border t_body_cstm">
													<b>{{ date('M d, Y',strtotime($order->bookingtable->subscription_next_date)) }}</b>
												</td>

												<td class="p-2 border t_body_cstm">
													@if($order->user){{$order->user->firstname}} {{$order->user->lastname}} @endif <br>
													@if($order->user){{$order->user->email}} @endif <br>
													@if($order->user){{$order->user->business_phone_number}} @endif
												</td>

												<td class="p-2 border t_body_cstm"><b>{{ $order->price }} GBP</b></td>


												<?php $card_pay= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('balance_transaction')->first(); ?>
												<td class="p-2 border t_body_cstm"><b>@if($card_pay){{ $card_pay }}@endif</b></td>

												<?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first(); ?>
												<td class="p-2 border t_body_cstm text-capitalize"><b>@if($card_pay_status){{ $card_pay_status }}@endif</b></td>

												<td class="p-2 border t_body_cstm">
													<b>
														@if($show_action == 'yes')
															@if($order->bookingtable)
																@if($order->bookingtable->is_cancelled == 1)
																	Cancelled 
																@else 
																	{{ $order->bookingtable->status }} 
																@endif
															@endif
														@else
															Card Payment Failure
														@endif
													</b>
												</td>

												<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable){{ $order->bookingtable->discount_code }}@endif</b></td>
												<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable && $order->bookingtable->multi_location_postcode){{ $order->bookingtable->multi_location_postcode }}, {{ $order->bookingtable->multi_location_address }} @endif</b></td>

											</tr>
										@endif
									@endforeach
								@else
									<tr><td colspan="16" class="p-2 border t_body_cstm">No Record Found!</td></tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<!-- ============ subscription data end ========= -->
		

	</div>


</x-app-layout>
<script>
  	$(document).ready(function() {
    	$('.datatable').DataTable({
			"order": [[0, "desc"]]
		});
	});
</script>