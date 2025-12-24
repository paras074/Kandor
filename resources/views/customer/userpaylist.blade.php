<x-customer-layout>
	<div class="cus_history_sect py-4">
		<x-slot name="header">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
			  Payment History
			</h2>
		</x-slot>
	    <div class="histry_Wallt_cstm cstm_shadow_boxes border-gray-200">
			<div class="row">
				<div class="col-lg-12">
					<div class="tablhistry_inner card-bordered custm_radius_spr">
						<div class="table-responsive">
							<table class="bookhistry_tbl min-w-full border-collapse table mb-0">
								<thead class="book_histry_thead">
									<tr class="t_head_row">
										<th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
										<th class="p-2 border t-head bg-blue-600 text-white">Partner Name</th>
										<th class="p-2 border t-head bg-blue-600 text-white">Partner Email</th>
										<th class="p-2 border t-head bg-blue-600 text-white">Paid Amount</th>
										@if( !empty(Auth::user()->companyreferrel))
										@if(Auth::user()->user_wallets )

										<th class="p-2 border t-head bg-blue-600 text-white">Wallet Amount</th>
										<th class="p-2 border t-head bg-blue-600 text-white">Remaining Balance</th>
										@endif
										@endif
										<th class="p-2 border t-head bg-blue-600 text-white">Paid From Wallet</th>
										
										<th class="p-2 border t-head bg-blue-600 text-white">Paid From Card</th>
									</tr>
								</thead>
								<tbody class="book_histry_body">
									@if (count($booking) > 0) 

								   @foreach($booking as $key =>$listview)

									<tr class="t_body_row">
										<td class="p-2 border t_body_cstm">
											<b></b>{{ ++$key }}</td>
											<td class="p-2 border t_body_cstm">
											<b></b>@if($listview->supplier){{$listview->supplier->firstname}} {{$listview->supplier->lastname}}@endif</td>
											<td class="p-2 border t_body_cstm">
											<b></b>@if($listview->supplier){{$listview->supplier->email}}@endif</td>
											<td class="p-2 border t_body_cstm"> <b>{{ $listview->amt_to_be_paid }} GBP</b></td>
											@if( !empty(Auth::user()->companyreferrel))
										@if(Auth::user()->user_wallets )

											<td class="p-2 border t_body_cstm"><b>{{ $listview->amt_in_wallet }} GBP</b></td>
											<td class="p-2 border t_body_cstm"><b>{{ $listview->remaining_in_wallet }} GBP</b></td>

											@endif
											@endif
											  <td class="p-2 border t_body_cstm"><b>{{ $listview->paid_from_wallet }} GBP</b></td>

											

											<td class="p-2 border t_body_cstm"><b>{{ $listview->paid_from_card }} GBP</b></td>

											
									</tr>
									 @endforeach
									 @else
									  <tr class="t_body_row">
                                                
                                        <td colspan="15" class="p-2 border t_body_cstm no-record-found">
                                        No Record Found!
                                        </td>
                                        
                                        </tr>
									@endif
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-customer-layout>