<x-customer-layout> 
    <div class="custm_company_sct  customer-common-layout">
		<div class="row justify-content-center">
			<div class="col-lg-12">
				<div class="cards_compny bg-white">
					<div class="carda_innercstm">
						<div class="row gy-3">
							<div class="col-md-6">
								<div class="card card-full">
									<div class="card_headers">
										<h2 class="title_addcust">Company Profile</h2>  
									</div>
									<div class="card-inner">
										<div class="user-field">
											<div class="user-field-label">
												<h6 class="title">Company Name</h6>
											</div>
											<div class="user-field-name">
												<p class="subtitle">{{$company->companyname}}</p>
											</div>
										</div>
										<div class="user-field">
											<div class="user-field-label">
												<h6 class="title">Company Credit Type</h6>
											</div>
											<div class="user-field-name">
												<p class="subtitle">@if($company->company_credit_type == 'monthly_deposite') Monthly Deposit @elseif($company->company_credit_type == 'monthly_increment') Monthly Increment @else Company Wallet @endif</p>
											</div>
										</div>
									</div>
								</div>
							</div>
							@if( !empty(Auth::user()->companyreferrel))
							@if(Auth::user()->user_wallets )
							<div class="col-md-6">
								<div class="card card-full">
									<div class="card_headers">
										<h2 class="title_addcust">Company Credit Amount</h2>
									</div>
									<div class="card-inner">
										<div class="funds-balacnce">
											<div class="card-amount">
												<span class="amount"> {{$company->company_credit_amount}} GBP</span></span>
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
			</div>
		</div>
    </div>
</x-customer-layout>


