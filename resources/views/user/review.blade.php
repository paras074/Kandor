<x-app-layout>
<?php 
	$get_enable_reviews = \App\Models\Business_profile::where('user_id', Auth::user()->id)->first()->integrate_normal_review;
?>
	<div class="service_booking_Sct">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<x-slot name="header">
						<h2 class="font-semibold text-xl text-gray-800 leading-tight">
						  All Reviews
						</h2>
					</x-slot>
				</div>
			</div>
		</div> 


	
		          <div class="cstm-service_book">



						<div class="innerboking_serv cstm_boxshadow border-gray-200">

						<div class="integration_req pt-1 mb-3">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" id="normal_review_integration_not" onchange="normal_review_integration_not()" @if($get_enable_reviews == 1) checked @endif>
								<label class="form-check-label" for="normal_review_integration_not">
									Enable Reviews
								</label>
							</div>
						</div>

							<div class="card-bordered custm_radius_spr p-3 mb-4">
    							<div class="card_header mb-0 pb-0">  
    								<div class="row align-items-center">
    									<div class="col-lg-12 col-md-12 col-sm-12 top_div">
    										<div class="business_Div">
    											<h3 class="dasbord_titles">All Reviews</h3>
    										</div>
    										<div class="review_Div">
    											<a href="{{url('partneraddreview')}}" class="btn addimage_btn"><span>Add Reviews</span><em class="icon ni ni-plus"></em></a>
    										</div>
    									</div>
    								</div>
    							</div> 
							</div> 
							
							<div class="card-bordered custm_radius_spr">

								<div class="table-responsive">
								<table class="min-w-full border-collapse min-w-full" id="datatable">
									<thead class="table-header-group">
										<tr class="t_head_row">
											<th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
											<th class="p-2 border t-head bg-blue-600 text-white">Customer Name</th>
											<th class="p-2 border t-head bg-blue-600 text-white">Service</th>
											<th class="p-2 border t-head bg-blue-600 text-white">Rating</th>
											<th class="p-2 border t-head bg-blue-600 text-white">Comment</th>
											<th class="p-2 border t-head bg-blue-600 text-white">Date</th>
										</tr>
									</thead>
									<tbody class="md:table-row-group">
										 @if (count($review) > 0 ) 
									   @foreach($review as $key =>$listview)
											<tr class="t_body_row">
												<td class="p-2 border t_body_cstm"><b></b>{{ ++$key }}</td>
												@if($listview->firstname)
												<td class="p-2 border t_body_cstm"><b>{{$listview->firstname}} {{$listview->lastname}}</b> <br>
													<b>{{$listview->email}}</b>
												</td>
												@else
												<td class="p-2 border t_body_cstm"><b>@if($listview->customer_name){{ $listview->customer_name }}@else -- @endif</b></td>
												@endif
												<td class="p-2 border t_body_cstm"><b>@if($listview->service_name){{$listview->service_name}}@else -- @endif</b></td>
												<td class="p-2 border t_body_cstm"><b>@if($listview->rating){{ $listview->rating }}@endif</b></td>
												<td class="p-2 border t_body_cstm"><b></b>@if($listview->comment){{ $listview->comment }}@endif</td>
												<td class="p-2 border t_body_cstm"><b><?= date('M d, Y', strtotime($listview->created_at)) ?></b></td>
											</tr>
										 @endforeach
										 @else
										 <tr><td colspan="9" class="p-2 border t_body_cstm ">No Record Found!</td></tr>
										 @endif
									</tbody>
								</table>
							</div>
							</div>
						</div>
		</div>
	</div>
</x-app-layout>
<script>
  $(document).ready(function() {
    $('#datatable').DataTable();
} );
 </script>

<script>
	function normal_review_integration_not(){
		var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
		var normal_review_integration_not = '';
		if($('#normal_review_integration_not').is(":checked")){
			normal_review_integration_not = 1;
		}else{
			normal_review_integration_not = 0;
		}
		$.ajax({
			url: "{{ url('normal_review_integration_not') }}",
			type: 'POST',
			data: {
            _token: CSRF_TOKEN, 
            normal_review_integration_not: normal_review_integration_not,
            user_id: '{{Auth::user()->id}}',
		},
		success: function (data) {
			location.reload();
		},
		error: function (error) {

		}
      });
	}
</script>