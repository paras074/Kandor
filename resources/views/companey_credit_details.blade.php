<x-guest-layout> 
	<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">

        </h2>
    </x-slot>
 
 
 <main class="main_checkout banner_checkout_credit_main">
		<div class="banner_checkout_credit">
			<img class="cart_hero" width="100%" src="../assets/front/images/aleksandr-lerov123.webp" alt="Image"/>
			<div class="calender_caption">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 text-center">
							<h2 class="calendr_titles">{{$companies[0]->companyname}} Company Report</h2>
						</div>
					</div>
				</div>
			</div>
		</div> 

@php
if(isset($_GET['comp'])){
$session_exist = Session::get('have_company_password');

if(empty($session_exist) ||  $comp != $session_exist){
@endphp
<div class="company-login-divs">
 <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Login</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('company_login') }}">
                            @csrf
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <input type="hidden" class="form-control" name="company_name" value="<?= $comp ?>" required>
                            </div>
                            <div class="text-center mt-3">
                                <button type="submit" name="submit"  class="company-login-btn btn btn-primary">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    @php } else { 
        $total_amount = 0;
    @endphp


    @php
		$categories_usage = 0;
        $all_users = 0;

        if($user){
            $all_users = count($user);
        }
        
        $all_users1 = 0;
        if($user1){
            $all_users1 = count($user1);
        }
    
        $company_credit_amount = $companies[0]->company_credit_amount;
        $company_credit_type = $companies[0]->company_credit_type;
    
        $total_amount1 = 0;
    @endphp
    
    @if (count($wallet_history1) > 0)
        @foreach ($wallet_history1 as $key => $history1)
            @php
                $total_amount1 += $history1->ref_amount; 
            @endphp
        @endforeach
    @endif

	<div class="custm_budget_sec">
		<div class="container">

        <div class='text-center budget_header'><h3>Summary</h3></div>
        <div class="row mb-5 ">
            <div class="col-lg-4">
                <div class="card mb-3">
				<div class="user-count">
                    <h4>User Count</h4>
                    <div class="left-st"><p>{{$all_users}}</p></div>
					</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mb-3">
				<div class="user-count">
                    <h4>New Users</h4>
                    <div class="left-st"><p>{{$all_users1}}</p></div>
					</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mb-3">
				<div class="user-count">
                    <h4>Budget</h4>
                     <div class="left-st"><p>{{$company_credit_amount}}</p></div>
					</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mb-3">
				<div class="user-count">
                    <h4>Spend / Month</h4>
                     <div class="left-st"><p>{{$total_amount1}}</p></div>
					</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mb-3">
				<div class="user-count">
                    <h4>Remaining / Month</h4>
                    <div class="left-st"><p>{{$retaining1}}</p></div>
					</div>
                </div>
            </div>
            <!-- <div class="col-lg-4">
                <div class="card mb-3">
				<div class="user-count">
                    <h4>Categories Usage</h4>
                     <div class="left-st"><p>{{$categories_usage}}</p></div> 
					</div>
                </div>
            </div> -->

            <div class="col-lg-12 mt-4 mb-2">
                <div class='text-center budget_header'><h3>Categories Usage</h3></div>
            </div>

            @foreach ($categoryData as $category)
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="user-count">
                        <h4>{{ $category['category_name'] }}</h4>
                        <div class="left-st">
                            <p>{{ $category['percentage'] }}%</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>


	<!--	<div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 pr_cstm"> 
		      <div class="shownDiv">
                <div class="table-responsive">
                    
                @php
                if($company_credit_type){
                    $words = explode('_', $company_credit_type);
                    $outputString = implode(' ', array_map('ucwords', $words));
                    /* echo "<div class='text-center budget_header'><h3>$outputString</h3></div>"; */
                }
                @endphp

                    <table class="table tablecstm table-sm">
                      <thead>
                        <tr>
                          <th class="p-2" scope="col">Users Count</th>
                          <th class="p-2" scope="col">Budget</th>
                          <th class="p-2" scope="col">Spent</th>
                          <th class="p-2" scope="col">Remaining</th>
                          <th class="p-2" scope="col">Categories Booked Percentage</th>
                        </tr>
                      </thead>
                      <tbody>
                        @if(empty($wallet_history))
                            <tr class="t_body_row">
                                <td colspan="5" class="p-2 border t_body_cstm">
                                No Record found....
                                </td>
                            </tr>
                        @else
                        
                            @foreach($wallet_history as $key => $history)
                                @php
                                    $total_amount += $history->ref_amount; 
                                @endphp
                            @endforeach

                            <tr>
                                <td class="p-2">{{$all_users}}</td> 
                                <td class="p-2">{{$company_credit_amount}}</td> 
                                <td class="p-2">{{$total_amount}}</td>
                                <td class="p-2">{{$retaining}}</td>
                                <td class="p-2"></td>
                            </tr>
                        @endif
                       </tbody>
                    </table>
                </div>
            </div>
		</div>
		
    </div>-->
    </div>
    </div>

@php }
}
@endphp

	
</main>
         
</x-guest-layout>