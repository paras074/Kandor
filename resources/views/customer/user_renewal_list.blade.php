<x-customer-layout>
    <div class="cus_history_sect service_booking_Sct">
        <div class="cstm-service_book">
            <div class="container">
                <!-- ============ renewal data start ========= -->
                <div class="row">
					<div class="col-lg-12">
						<div class="cards_compny bg-white p-4">	
							<div class="card-bordered custm_radius_spr p-3 mb-4">
								<div class="card_header mb-0 pb-0">  
									<div class="row align-items-center">
										<div class="col-lg-12 col-md-6 col-sm-6">
											<div class="business_Div">
												<h3 class="dasbord_titles_renval">All Renewal of: <span class="has-id">#{{$id}}</span></h3>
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
												<th class="p-2 border t-head bg-blue-600 text-white">Parent Subscription ID</th>
												<th class="p-2 border t-head bg-blue-600 text-white">Subscription For</th>
												<th class="p-2 border t-head bg-blue-600 text-white">Start Date</th>
												<th class="p-2 border t-head bg-blue-600 text-white">Next Renewal Date</th>
												<th class="p-2 border t-head bg-blue-600 text-white">Total Amount Paid</th>
												@if( !empty(Auth::user()->companyreferrel))
													@if(Auth::user()->user_wallets )
														<th class="p-2 border t-head bg-blue-600 text-white">Wallet Amount</th>
														<th class="p-2 border t-head bg-blue-600 text-white">Balance In Wallet</th>
														<th class="p-2 border t-head bg-blue-600 text-white">Paid Wallet</th>
													@endif
												@endif
												<th class="p-2 border t-head bg-blue-600 text-white">Paid Card</th>
												<th class="p-2 border t-head bg-blue-600 text-white">Transaction Id</th>
											</tr>
										</thead>
										<tbody class="md:table-row-group">
											@if (count($orders) > 0) 
												@foreach($orders as $key => $order)
													@if($order->is_subscription == 1)					
														<tr class="t_body_row">
															<td class="p-2 border t_body_cstm">ORD-{{ $order->bookingtable->order_id }}</td>
															<td class="p-2 border t_body_cstm">
																{{ $order->parent_subscription_id }}
															</td>
															<td class="p-2 border t_body_cstm"> 
																<span class="badge badge-success" style="background: #5f8670;">{{ $order->subscription_for }}</span>
																@if($order->subscription_product_type != 0 && $order->subscription_product_type != null)
																	<span class="badge badge-success" style="background: #5f8670;">
																		@if($order->subscription_product_type == 'physical')
																			Physical
																		@endif
																		@if($order->subscription_product_type == 'non_physical')
																			Non-physical
																		@endif
																	</span>
																@endif
																<br>					
																<b>{{ $order->bookingtable->service_name }}</b>
															</td>  

															<td class="p-2 border t_body_cstm">
																<b>{{ date('M d, Y',strtotime($order->subscription_start_date)) }}</b>
															</td>

															<td class="p-2 border t_body_cstm">
																<b>{{ date('M d, Y',strtotime($order->subscription_next_date)) }}</b>
															</td>

															<td class="p-2 border t_body_cstm"><b>{{ $order->bookingtable->price }} GBP</b></td>

															@if( !empty(Auth::user()->companyreferrel))
																@if(Auth::user()->user_wallets )
																	<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable){{ $order->amt_in_wallet }} GBP @endif </b></td>
																	<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable){{ $order->remaining_in_wallet }} GBP @endif</b></td>
																	<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable){{ $order->paid_from_wallet }} GBP @endif</b></td>
																@endif
															@endif

															
															<td class="p-2 border t_body_cstm"><b>@if($order->bookingtable){{ $order->paid_from_card }} GBP @endif</b></td> 

															<?php $card_pay= App\Models\CardPayment::where('order_id',$order->bookingtable->order_id)->pluck('balance_transaction')->first(); ?>

															<td class="p-2 border t_body_cstm"><b>@if($card_pay){{ $card_pay }} @else NA @endif</b></td>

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
                <!-- ============ renewal data start ========= -->
            </div>
        </div>
    </div>
</x-customer-layout>

<script>
  	$(document).ready(function() {
    	$('.datatable').DataTable();
	});
</script>