<x-customer-layout>
	<div class="cus_history_sect service_booking_Sct customer-common-layout wallet-histrory"> 
		<x-slot name="header">  
			<h2 class="title_addcust"> 
			  Wallet History
			</h2>
		</x-slot>
	    <div class="cstm-service_book">
			<div class="container-fluid p-0">
				<div class="row">
				<div class="col-lg-12">
			       <div class="cards_compny bg-white">	
						<div class="card-bordered custm_radius_spr">
							<div class="card_header mb-0 pb-0">  
								<div class="row align-items-center">
									<div class="col-12">
										<div class="business_Div">
											<h2 class="title_addcust"> Wallet History</h2> 
										</div>
									</div>
								</div>
							</div> 
							</div> 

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
					<div class="card-bordered custm_radius_spr">
						<div class="common-tables">
							<table class="min-w-full border-collapse" id="datatable">
								<thead class="table-header-group">
									<tr class="t_head_row">
										<th class="nk-tb-col one">S.No</th>
										<th class="nk-tb-col two">Company Ref.</th>
										<th class="nk-tb-col three">Referral Amount</th>
										<th class="nk-tb-col four">Start Date</th>
										<th class="nk-tb-col five">End Date</th>
									</tr>
								</thead>
								<tbody class="md:table-row-group">
									@if (!empty($wallethistory)) 

								   @foreach($wallethistory as $key =>$listview)
								  
									<tr class="t_body_row">
										<td class="nk-tb-col one t_body_cstm">
											<span class="tb-lead">{{ ++$key }}</span></td>
											<td class="nk-tb-col two t_body_cstm">
											{{$listview->companyref}}</td>
											<td class="nk-tb-col three t_body_cstm">
											<span class="tb-sub text-primary">{{$listview->ref_amount}} GBP</span></td>
											<td class="nk-tb-col four t_body_cstm"> <b>{{ date('M d, Y', strtotime($listview->start_date))}} </b></td>
											<td class="nk-tb-col five t_body_cstm">{{ date('M d, Y', strtotime($listview->end_date))}}</td>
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
			</div>
		</div>
	</div>
</x-customer-layout>
<script>
  $(document).ready(function() {
    $('#datatable').DataTable();
	$(".dataTable ").wrap("<div class='table-wrapper'></div>");
	} );
 </script>
