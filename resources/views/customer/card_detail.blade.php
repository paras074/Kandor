<x-customer-layout> 
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight"> 
			Card Details
		</h2>
	</x-slot> 
	<div class="nk-content customer-common-layout">
		<div class="container-fluid">
			<div class="nk-content-inner">
				<div class="nk-content-body">
					<div class="custm_company_sct">
						<div class="row justify-content-center">
							<div class="nk-block">
								<div class="row g-gs">
									@if (count($card) > 0)
									@foreach($card as $card_detail)
							
									<div class="card card-full profile_class">
										<div class="card_headers">
											<h2 class="title_addcust">Card Details</h4>
										</div>
										<div class="card-inner">
											<div class="user-field">
												<div class="user-field-label">
													<h6 class="title">Full name (on the card)</h6>
												</div>
												<div class="user-field-name">
													<p class="subtitle">{{$card_detail->card_name}}</p>
												</div>
											</div>
											<div class="user-field">
												<div class="user-field-label">
													<h6 class="title">Card Number</h6>
												</div>
												<div class="user-field-name">
													<p class="subtitle">{{$card_detail->card_number}}</p>
												</div>
											</div>
											<div class="user-field">
												<div class="user-field-label">
													<h6 class="title">Expiration</h6>
												</div>
												<div class="user-field-name">
													<p class="subtitle">{{$card_detail->exp_month}}/ {{$card_detail->exp_year}}</p>
												</div>
											</div>
											<div class="user-field">
												<div class="user-field-label">
													<h6 class="title">CVV</h6>
												</div>
												<div class="user-field-name">
													<p class="subtitle">{{$card_detail->cvv}}</p>
												</div>
											</div>
											
											
											</div>
										</div>
									   @endforeach
									   @else
										<div class="col-lg-12 col-sm-12">
											<div class="card card-bordered card-full profile_class">
												<div class="card-inner">
													<div class="card-title-group align-start mb-0 pt-top">
														<div class="card-title">
															<h2 class="title_addcust"> No card detail saved!</h6>
														</div>
													
													</div>
												</div>
											</div>
										</div>
								  
									@endif
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> 
	</div>
 
</x-customer-layout>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

<script src="https://jqueryvalidation.org/files/dist/additional-methods.min.js"></script>
	<script>
    $(document).ready(function(){
        $( "#paymentForm" ).validate({
          rules: {
                fullName: {
                    required: true
                },
                creditcard: {
                    required: true,
                    creditcard: true
                },
                month: "required",
                year: "required",
                cvv: {
                    required: true,
                    minlength: 3,
                    maxlength: 3
                }
            }
        });
    });
</script>
                    