<x-app-layout>
	<div class="service_booking_Sct">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<x-slot name="header">
						<h2 class="font-semibold text-xl text-gray-800 leading-tight">
						  Renewal
						</h2>
					</x-slot>
				</div>
			</div>
		</div> 

		<!-- ============ subscription data start ========= -->

		<div class="cstm-service_book">
			<div class="innerboking_serv cstm_boxshadow border-gray-200">
				<div class="card-bordered custm_radius_spr p-3 mb-4">
					<div class="card_header mb-0 pb-0">  
						<div class="row align-items-center">
							<div class="col-lg-6 col-md-6 col-sm-6">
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
                                <th class="p-2 border t-head bg-blue-600 text-white">Interval</th>
                                <th class="p-2 border t-head bg-blue-600 text-white">Subscription For</th>
                                <th class="p-2 border t-head bg-blue-600 text-white">Start Date</th>
                                <th class="p-2 border t-head bg-blue-600 text-white">Next Renewal Date</th>
                                <th class="p-2 border t-head bg-blue-600 text-white">User</th>
                                <th class="p-2 border t-head bg-blue-600 text-white">Order Amount (£)</th>
                                <th class="p-2 border t-head bg-blue-600 text-white">Transaction Id</th>
                                <th class="p-2 border t-head bg-blue-600 text-white">Customer's Card Payment Status</th>
                                <th class="p-2 border t-head bg-blue-600 text-white">Payment Status</th>
								</tr>
							</thead>
							<tbody class="md:table-row-group">
                            @if (count($orders) > 0 ) 
                                @foreach($orders as $key => $order)
                                    @if($order->bookingtable->is_subscription == 1)
                                        <tr class="t_body_row">
                                            <td class="p-2 border t_body_cstm">ORD-{{$order->bookingtable->order_id}}</td>
                                            <td class="p-2 border t_body_cstm">
                                                {{ $order->parent_subscription_id }}	
                                            </td>

                                            <?php 
                                                $show_action = "yes";
                                                $card_pay_status= App\Models\CardPayment::where('order_id',$order->order_id)->pluck('payment_status')->first();
                                                if($card_pay_status && $card_pay_status != 'succeeded'){
                                                    $show_action = "no";
                                                }  
                                            ?>


                                            <td class="p-2 border t_body_cstm">
                                                <span class="badge badge-success" style="background: #5f8670;">Recurring</span><br>
                                                @switch($order->subscription_period)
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

                                            <td class="p-2 border t_body_cstm">
                                                @if($order->user){{$order->user->firstname}} {{$order->user->lastname}} @endif <br>
                                                @if($order->user){{$order->user->email}} @endif <br>
                                                @if($order->user){{$order->user->business_phone_number}} @endif
                                            </td>

                                            <td class="p-2 border t_body_cstm"><b>{{ $order->bookingtable->price }} GBP</b></td>


                                            <?php $card_pay= App\Models\CardPayment::where('order_id',$order->bookingtable->order_id)->pluck('balance_transaction')->first(); ?>
                                            <td class="p-2 border t_body_cstm"><b>@if($card_pay){{ $card_pay }}@endif</b></td>

                                            <?php $card_pay_status= App\Models\CardPayment::where('order_id',$order->bookingtable->order_id)->pluck('payment_status')->first(); ?>
                                            <td class="p-2 border t_body_cstm text-capitalize"><b>@if($card_pay_status){{ $card_pay_status }}@endif</b></td>

                                            <td class="p-2 border t_body_cstm">
                                                <b>
                                                    @if($show_action == 'yes')
                                                        @if($order->bookingtable)
                                                            @if($order->is_cancelled == 1)
                                                                Cancelled 
                                                            @else 
                                                                {{ $order->status }} 
                                                            @endif
                                                        @endif
                                                    @else
                                                        Card Payment Failure
                                                    @endif
                                                </b>
                                            </td>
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
    $('.datatable').DataTable();
} );
 </script>