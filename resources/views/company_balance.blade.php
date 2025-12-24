<x-guest-layout> 
	<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Company Balance') }}
        </h2>
    </x-slot>
 
	<main class="main_checkout">
		<div class="banner_checkout">
			<img class="cart_hero" width="100%" src="../assets/front/images/aleksandr-lerov123.webp" alt="Image"/>
			<div class="calender_caption">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 text-center">
							<h2 class="calendr_titles">Company Balance</h2>
						</div>
					</div>
				</div>
			</div>
		</div> 
		<div class="cart_detail_cstm_sc">
		<div class="container">
		<div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 pr_cstm"> 
		      <div class="shownDiv">
                            <div class="table-responsive">
                                <table class="table tablecstm table-sm">
                                  <thead>
                                    <tr>
                                      <th class="p-2" scope="col">Company Name</th>
                                      <th class="p-2" scope="col">Company Credit Type</th>
                                      <th class="p-2" scope="col">Company Balance</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    @if(empty($companies))

                                <tr class="t_body_row">
                                                
                                        <td colspan="3" class="p-2 border t_body_cstm">
                                        No Record found....
                                        </td>
                                        
                                        </tr>

                        @else

                         @foreach($companies as $company)

                                    <tr>
                                      <td class="p-2">{{ $company->companyname }}</td> 
                                      <td class="p-2">@if($company->company_credit_type == 'monthly_deposite') Monthly Deposit @elseif($company->company_credit_type == 'monthly_increment') Monthly Increment @else Company Wallet @endif</td>
                                      <td class="p-2">{{ $company->company_credit_amount }} GBP
                                      </td>
                                      
                                    </tr>
                                    @endforeach
                                    @endif
                                   </tbody>
                                </table>
                            </div>
                        </div>
		</div>
		
    </div>
    </div>
</main>
         
      
   
	  </x-guest-layout>