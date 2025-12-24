<x-app-layout>
	<div class="service_booking_Sct">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<x-slot name="header">
						<h2 class="font-semibold text-xl text-gray-800 leading-tight">
						  Services Booking History
						</h2>
					</x-slot>
				</div>
			</div>
		</div> 
	
		<div class="cstm-service_book py-4">
			<div class="container">
				<div class="row">
					<div class="col-lg-12"> 
						<div class="innerboking_serv cstm_boxshadow border-gray-200">
							<div class="card-bordered custm_radius_spr p-3 mb-4">
							<div class="card_header mb-0 pb-0">  
								<div class="row align-items-center">
									<div class="col-lg-6 col-md-6 col-sm-6">
										<div class="business_Div">
											<h3 class="dasbord_titles">Services Booking</h3>
										</div>
									</div>
								</div>
							</div> 
							</div> 
							<div class="card-bordered custm_radius_spr"> 
							<div class="table-responsive">
								<table class="servs_tabel_cstm min-w-full border-collapse block md:table">
									<thead class="block md:table-header-group">
										<tr class="t_head_row">
											<th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
											<th class="p-2 border t-head bg-blue-600 text-white">User Name</th>

											<th class="p-2 border t-head bg-blue-600 text-white">User Email</th>
											 

											<th class="p-2 border t-head bg-blue-600 text-white">Total Amount Paid</th>
											<th class="p-2 border t-head bg-blue-600 text-white">Amount In Wallet</th>
											<th class="p-2 border t-head bg-blue-600 text-white">Paid From Wallet</th>
											
											<th class="p-2 border t-head bg-blue-600 text-white">Remaining Balance In Wallet</th>
											
											<th class="p-2 border t-head bg-blue-600 text-white">Paid From Card</th>
											<th class="p-2 border t-head bg-blue-600 text-white">Date</th>

											<th class="p-2 border t-head bg-blue-600 text-white">Status</th>
										</tr>
									</thead>
									<tbody class="block md:table-row-group">
										@if (count($booking) > 0 ) 
									   @foreach($booking as $key =>$listview)
										<tr class="t_body_row">
											<td class="p-2 border t_body_cstm">
												<b></b>{{ ++$key }}</td>
												<td class="p-2 border t_body_cstm">
												<b></b>{{$listview->user->firstname}} {{$listview->user->lastname}}</td>
												<td class="p-2 border t_body_cstm">
												<b></b>{{$listview->user->email}}</td>
											   

												<td class="p-2 border t_body_cstm"> <b>{{ $listview->amt_to_be_paid }} GBP</b></td>                             
												<td class="p-2 border t_body_cstm"><b>{{ $listview->amt_in_wallet }} GBP</b></td>
												  <td class="p-2 border t_body_cstm"><b>{{ $listview->paid_from_wallet }} GBP</b></td>

												<td class="p-2 border t_body_cstm"><b>{{ $listview->remaining_in_wallet }} GBP</b></td>

												<td class="p-2 border t_body_cstm"><b>{{ $listview->paid_from_card }} GBP</b></td>
												<td class="p-2 border t_body_cstm"><b>{{ $listview->created_at }}</b></td>
												<td class="p-2 border t_body_cstm"><b>{{ $listview->status }}</b></td>

												
										</tr>
										 @endforeach
										 @else
										 <tr><td colspan="9" class="p-2 border t_body_cstm">No Record Found!</td></tr>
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
	</div>
</x-app-layout>