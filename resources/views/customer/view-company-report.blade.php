<x-customer-layout> 

<?php
	$current_user = Auth::user();
    $current_user_id = $current_user->id;
	$currentMonth = date('m-Y'); 
	$months = [];
	$company_id = '';
	$get_company_data = \App\Models\Ad_company::where('companyslug', $current_user->companyreferrel)->first();
	if ($current_user && $get_company_data) {
		$company_id = $get_company_data->id;
		$startDate = \Carbon\Carbon::parse($get_company_data->created_at)->startOfMonth();
		$endDate = \Carbon\Carbon::now()->startOfMonth();
		while ($startDate->lte($endDate)) {
			$months[] = [
				'name' => $startDate->format('F'),
				'value' => $startDate->format('m-Y'),
				'year'  => $startDate->format('Y'),
			];
			$startDate->addMonth();
		}
	}
?>

	<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.6.2/chart.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>


    <div class="cus_history_sect service_booking_Sct customer-common-layout faq-section new-graph-section">
	    <div class="cstm-service_book">
			<div class="container-fluid p-0">
				<div class="row">

					<div class="col-lg-12">
						<div class="cards_compny bg-white">	
							<div class="card-bordered custm_radius_spr">
								<div class="card_header mb-0 pb-0">  
									<div class="row align-items-center">
										<div class="col-12 allowance-information-top">
											<div class="business_Div">
												<h2 class="title_addcust">Company Report: {{$get_company_data->companyname}}</h3>  
											</div>
											<div class="month_div_pr pt-4 pt-sm-0">
												<h3 class="dasbord_titles_pr">Month</h3>
												<select class="text-capitalize form-select" name="month" id="month" onchange="change_month()">
													<?php foreach (array_reverse($months) as $m): ?>
													<option value="<?= $m['value'] ?>" <?= ($month == $m['value']) ? 'selected' : '' ?>>
														<?= strtoupper($m['name']) ?> - <?= strtoupper($m['year']) ?> 
													</option>
													<?php endforeach; ?>
												</select>
											</div>
										</div>
									</div>
								</div> 
							</div> 
						</div>
					</div>

					<!--======== ROI Information ========-->
					<div class="col-lg-12 kandorAssess_cstm">
						<div class="main_report_data">
							<h4>ROI Information</h4>
						</div>
						<div class="row">
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Total Wellbeing-Linked Loss:</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['wellbeing_linked_loss'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Remaining Risk:</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['remaining_risk'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> ROI Multiple vs Kandor Cost (YTD):</h5>
										</div>
										<div class="report-budget-data">
											{{ round($get_calculation['roi_multiple_vs_kandor_cost_ytd'], 1) }}<span>x</span>
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Live ROI:</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['live_roi'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> YTD ROI:</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['ytd_roi'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> All‑Time ROI:</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['all_time_roi'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Expected Presenteeism Savings (Live):</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['expected_presenteeism_savings_live'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Expected Presenteeism Savings (YTD):</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['expected_presenteeism_savings_ytd'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Expected Presenteeism Savings (All time):</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['expected_presenteeism_savings_all_time'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Expected Absenteeism Savings (Live):</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['expected_absenteeism_savings_live'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Expected Absenteeism Savings (YTD):</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['expected_absenteeism_savings_ytd'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Expected Absenteeism Savings (All time):</h5>
										</div>
										<div class="report-budget-data">
											<span>£</span>{{ number_format($get_calculation['expected_absenteeism_savings_all_time'], 0) }}
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> FTE Recovered (Live):</h5>
										</div>
										<div class="report-budget-data">
											@if(round($get_calculation['fte_recovered_live'], 1) == 0)
												{{ round($get_calculation['fte_recovered_live'], 2) }}
											@else
												{{ round($get_calculation['fte_recovered_live'], 1) }}
											@endif
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> FTE Recovered (YTD):</h5>
										</div>
										<div class="report-budget-data">
											@if(round($get_calculation['fte_recovered_ytd'], 1) == 0)
												{{ round($get_calculation['fte_recovered_ytd'], 2) }}
											@else			
												{{ round($get_calculation['fte_recovered_ytd'], 1) }}
											@endif	
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> FTE Recovered (All‑Time):</h5>
										</div>
										<div class="report-budget-data">
											@if(round($get_calculation['fte_recovered_all_time'], 1) == 0)
												{{ round($get_calculation['fte_recovered_all_time'], 2) }}
											@else
												{{ round($get_calculation['fte_recovered_all_time'], 1) }}
											@endif
										</div>
									</div>
								</div>						
							</div>
						</div>
					</div>									





					<!--======== Kandor Assess Information ========-->
					<div class="col-lg-12 kandorAssess_cstm">
						<div class="main_report_data">
							<h4>Kandor Assess</h4>
						</div>
						<div class="row">
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-users" aria-hidden="true"></i> Total registered users:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['total_registered_users']) && $final_data['assess_information']['total_registered_users'] != '')
											    {{ $final_data['assess_information']['total_registered_users'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-globe" aria-hidden="true"></i> Platform visits:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['platform_visit']) && $final_data['assess_information']['platform_visit'] != '')
											{{ $final_data['assess_information']['platform_visit'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-line" aria-hidden="true"></i> Overall wellbeing score:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['overall_wellbeing_score']) && $final_data['assess_information']['overall_wellbeing_score'] != '')
											{{ $final_data['assess_information']['overall_wellbeing_score'] }}<span>/600</span>
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg justify-content-start gap-3 mb-0">
										<div class="report-budget-head">
											<h5><i class="fa fa-user-check" aria-hidden="true"></i> % Who completed full onboarding:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['percentage_who_completed_full_onboarding_formatted']) && $final_data['assess_information']['percentage_who_completed_full_onboarding_formatted'] != '')
											{{ $final_data['assess_information']['percentage_who_completed_full_onboarding_formatted'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-hourglass-half" aria-hidden="true"></i> Average onboarding time:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['average_onboarding_time']) && $final_data['assess_information']['average_onboarding_time'] != '')
											{{ $final_data['assess_information']['average_onboarding_time'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg justify-content-start gap-3 mb-0">
										<div class="report-budget-head">
											<h5><i class="fa fa-file-alt" aria-hidden="true"></i> Assessment completion rate:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['assessment_completion_rate_formatted']) && $final_data['assess_information']['assessment_completion_rate_formatted'] != '')
											{{ $final_data['assess_information']['assessment_completion_rate_formatted'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg justify-content-start gap-3 mb-0">
										<div class="report-budget-head">
											<h5><i class="fa fa-sort-numeric-up-alt" aria-hidden="true"></i> Number of active users this month:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['number_of_active_users_this_month']) && $final_data['assess_information']['number_of_active_users_this_month'] != '')
											{{ $final_data['assess_information']['number_of_active_users_this_month'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg justify-content-start gap-3 mb-0">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-bar" aria-hidden="true"></i> Change in average wellbeing score:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['change_in_average_wellbeing_score_month_on_month']['percentage_formatted']) && $final_data['assess_information']['change_in_average_wellbeing_score_month_on_month']['percentage_formatted'] != '')
											{{ $final_data['assess_information']['change_in_average_wellbeing_score_month_on_month']['percentage_formatted'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-12 mb-4">
								<div class="report-data h-100">
									<div class="report-bg justify-content-start gap-3 mb-0">
										<div class="report-budget-head">
											<h5><i class="fa fa-eye" aria-hidden="true"></i> Range of wellbeing scores:</h5>
										</div>
										<div class="report-budget-data d-flex align-items-center new-rbd">
										    @if(isset($final_data['assess_information']['range_of_wellbeing_scores']['min']) && $final_data['assess_information']['range_of_wellbeing_scores']['min'] != '')
    											<span>
    												{{ $final_data['assess_information']['range_of_wellbeing_scores']['min'] }}<span>/600</span>
    											</span>
											@else
											--
											@endif
											
											<span class="line-borders"></span>
											
											@if(isset($final_data['assess_information']['range_of_wellbeing_scores']['max']) && $final_data['assess_information']['range_of_wellbeing_scores']['max'] != '')
    											<span>
    												{{ $final_data['assess_information']['range_of_wellbeing_scores']['max'] }}<span>/600</span>
    											</span>
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg justify-content-start gap-3 mb-0">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-bar" aria-hidden="true"></i> % of users needing attention (by pillar):</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['percentage_of_users_needing_attention_by_pillar']) && count($final_data['assess_information']['percentage_of_users_needing_attention_by_pillar']) > 0)
											<canvas id="attentionChart" width="100%" height="60"></canvas>
											@else
    											--
											@endif
											
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg justify-content-start gap-3 mb-0">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-bar" aria-hidden="true"></i> Most viewed services/products:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['most_viewed_services_products']) && count($final_data['assess_information']['most_viewed_services_products']) > 0)
											<canvas id="mostViewedServiceProductChart" width="100%" height="60"></canvas>
											@else
    											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="report-data">
									<div class="report-bg">
										<div class="report-budget-head">
											<h5><i class="fa fa-stopwatch" aria-hidden="true"></i> Popular times/days for usage:</h5>
										</div>
										<div class="report-budget-data">
											<div class="pillar-level-charts mt-2">
												<div class="row justify-content-between half-chart">
													<div class="col-12 col-sm-6 col-lg-3 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_morning" width="240" height="150"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">Morning</p>
													</div>
													<div class="col-12 col-sm-6 col-lg-3 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_afternoon" width="240" height="150"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">Afternoon</p>
													</div>
													<div class="col-12 col-sm-6 col-lg-3 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_evening" width="240" height="150"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">Evening</p>
													</div>
													<div class="col-12 col-sm-6 col-lg-3 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_midnight" width="240" height="150"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">Midnight</p>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="h-100 report-data">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-pie" aria-hidden="true"></i> Areas of need:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['areas_of_need']) && count($final_data['assess_information']['areas_of_need']) > 0)
											<canvas id="areasOfNeedPieChart" width="300" height="300"></canvas>
											@else
    											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="h-100 report-data">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-pie" aria-hidden="true"></i> Areas of interest:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['assess_information']['areas_of_interest']) && count($final_data['assess_information']['areas_of_interest']) > 0)
											<canvas id="areasOfInterestPieChart" width="300" height="300"></canvas>
											@else
    											--
											@endif  
										</div> 
									</div>
								</div>
							</div>
							
							<div class="col-lg-4 col-md-6 col-sm-12 mb-4">
								<div class="h-100 report-data">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-heart" aria-hidden="true"></i> Wishlist Adds: 
											    @if(isset($final_data['assess_information']['wishlist_adds']['total']) && $final_data['assess_information']['wishlist_adds']['total'] != '')
											    {{ $final_data['assess_information']['wishlist_adds']['total'] }}
											    @else
    											--
    											@endif
										    </h5>
										</div>
										<div class="report-budget-data cat_count_main">
											<div class="report_budget_height">
												@if(isset($final_data['assess_information']['wishlist_adds']['by_category']) && count($final_data['assess_information']['wishlist_adds']['by_category']) > 0)
													@foreach($final_data['assess_information']['wishlist_adds']['by_category'] as $key=>$value)
														<div class="cat_count my-2">
															<p class="m-0 text-dark"><b>Category:</b> {{$value['category_name']}}</p>
															<p class="m-0 text-dark"><b>Total Count:</b> {{$value['total']}}</p>
														</div>
													@endforeach
    											@else
    											--
												@endif
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-12 col-md-6 col-sm-12">
								<div class="report-data">
									<div class="report-bg">
										<div class="report-budget-head">
											<h5><i class="fa fa-cubes" aria-hidden="true"></i> Overall level of each wellbeing pillar:</h5>
										</div>
										<div class="report-budget-data">
											<div class="pillar-level-charts mt-2">
												<div class="row  @if(isset($final_data['assess_information']['overall_level_of_each_wellbeing_pillar']) && count($final_data['assess_information']['overall_level_of_each_wellbeing_pillar']) > 0)  justify-content-md-between   @else   justify-content-center   @endif">
												    @if(isset($final_data['assess_information']['overall_level_of_each_wellbeing_pillar']) && count($final_data['assess_information']['overall_level_of_each_wellbeing_pillar']) > 0)
    													@foreach($final_data['assess_information']['overall_level_of_each_wellbeing_pillar'] as $pillar)
    														<div class="col-lg-2 col-md-6 col-sm-4 col-6 text-center cstmColm-flex">
    															<div class="text-center justify-content-center listd-can">
    																<canvas id="gauge_chart_{{ $pillar['pillar_id'] }}"  ></canvas>
    															</div>
    															<p class="pillar-name m-0 pt-3 pb-3 text-dark">{{ $pillar['pillar_name'] }}</p>
    														</div>
    													@endforeach
    												@else
        											--
    												@endif
												</div>
											</div>
										</div> 
									</div>
								</div>
							</div>
						</div>
					</div>
					<!--=============================================-->
					
					
					<!--======= Kandor Amplify Information ========-->
					<div class="col-lg-12 amplify-section">
						<div class="main_report_data">
							<h4>Kandor Amplify</h4>
						</div>
						<div class="row">
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="h-100 report-data">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-credit-card" aria-hidden="true"></i> MTD Total spend through Kandor:</h5>
										</div>
										<div class="report-budget-data">
											@if(isset($final_data['amplify_information']['mtd_total_spend_through_kandor_monthly_plus_ytd']['monthly']) && $final_data['amplify_information']['mtd_total_spend_through_kandor_monthly_plus_ytd']['monthly'] != '')
											{{ $final_data['amplify_information']['mtd_total_spend_through_kandor_monthly_plus_ytd']['monthly'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill" aria-hidden="true"></i> YTD Total spend through Kandor:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['amplify_information']['ytd_total_spend_through_kandor']) && $final_data['amplify_information']['ytd_total_spend_through_kandor'] != '')
											{{ $final_data['amplify_information']['ytd_total_spend_through_kandor'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>						
							</div>
							
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-user" aria-hidden="true"></i> Average spend per employee:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['amplify_information']['average_spend_per_employee']) && $final_data['amplify_information']['average_spend_per_employee'] != '')
											{{ $final_data['amplify_information']['average_spend_per_employee'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-users" aria-hidden="true"></i> % of users who have spent (vs. total active users):</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['amplify_information']['percentage_of_users_who_have_spent_vs_total_active_users']['percentage_formatted']) && $final_data['amplify_information']['percentage_of_users_who_have_spent_vs_total_active_users']['percentage_formatted'] != '')
											{{ $final_data['amplify_information']['percentage_of_users_who_have_spent_vs_total_active_users']['percentage_formatted'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-percentage" aria-hidden="true"></i> Conversion rate from view → purchase:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['amplify_information']['conversion_rate_from_view_purchase']['percentage_formatted']) && $final_data['amplify_information']['conversion_rate_from_view_purchase']['percentage_formatted'] != '')
											{{ $final_data['amplify_information']['conversion_rate_from_view_purchase']['percentage_formatted'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-repeat" aria-hidden="true"></i> Repeat purchases / return usage rate:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['amplify_information']['repeat_purchases_return_usage_rate']['percent_formatted']) && $final_data['amplify_information']['repeat_purchases_return_usage_rate']['percent_formatted'] != '')
											{{ $final_data['amplify_information']['repeat_purchases_return_usage_rate']['percent_formatted'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-shopping-bag" aria-hidden="true"></i> Most purchased categories:</h5>
										</div>
										<div class="report-budget-data">
											<div class="reports_budgets_height">
												@if(isset($final_data['amplify_information']['most_purchased_categories']) && count($final_data['amplify_information']['most_purchased_categories']) > 0)
													@foreach($final_data['amplify_information']['most_purchased_categories'] as $key=>$value)
														<div class="cat_count my-2">
															<p class="m-0 text-dark"><b>Category:</b> {{$value['category_name']}}</p>
															<p class="m-0 text-dark"><b>Total Count:</b> {{$value['count']}}</p>
														</div>
													@endforeach
												@else
											    --
												@endif
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> Average spend per category:</h5>
										</div>
										<div class="report-budget-data">
											<div class="reports_budgets_height">
												@if(isset($final_data['amplify_information']['average_spend_per_category']) && count($final_data['amplify_information']['average_spend_per_category']) > 0)
													@foreach($final_data['amplify_information']['average_spend_per_category'] as $key=>$value)
														<div class="cat_count my-2">
															<p class="m-0 text-dark"><b>Category:</b> {{$value['category_name']}}</p>
															<p class="m-0 text-dark"><b>Average Spend:</b> {{$value['average_spend_formatted']}}</p>
														</div>
													@endforeach
    											@else
    											--
												@endif
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-cubes" aria-hidden="true"></i> Most common pillar combinations:</h5>
										</div>
										<div class="report-budget-data">
											<div class="reports_budgets_height">
    											@if(isset($final_data['amplify_information']['most_common_pillar_combinations']) && count($final_data['amplify_information']['most_common_pillar_combinations']) > 0)
    												@foreach($final_data['amplify_information']['most_common_pillar_combinations'] as $key=>$value)
    													<div class="cat_count my-2">
    														<p class="m-0 text-dark">{{$value['category_and_pillar']}}</p>
    													</div>
    												@endforeach
    											@else
    											--
    											@endif
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-lg-6 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-shopping-cart" aria-hidden="true"></i> Top 10 most purchased services/products:</h5>
										</div>
										<div class="report-budget-data">
											<div class="reports_budgets_height">
    											@if(isset($final_data['amplify_information']['top_10_most_purchased_services_products']) && count($final_data['amplify_information']['top_10_most_purchased_services_products']) > 0)
    												@foreach($final_data['amplify_information']['top_10_most_purchased_services_products'] as $key=>$value)
    													<div class="cat_count my-2">
    														<p class="m-0 text-dark">Product/Service: {{$value['product_service_name_formatted']}}</p>
    														<p class="m-0 text-dark"><b>Purchase Count:</b> {{$value['count']}}</p>
    													</div>
    												@endforeach
    											@else
    											--
    											@endif
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-handshake" aria-hidden="true"></i> Most viewed partner listings:</h5>
										</div>
										<div class="report-budget-data">
										    <div class="reports_budgets_height">
    											@if(isset($final_data['amplify_information']['most_viewed_partner_listings']) && count($final_data['amplify_information']['most_viewed_partner_listings']) > 0)
    												@foreach($final_data['amplify_information']['most_viewed_partner_listings'] as $key=>$value)
    													<div class="cat_count my-2 d-flex align-items-center gap-3">
    													    <div class="w-25">
    													        @if($value['logo'] != '')
    													            <img class="mvpl" src = "{{url('image/user_profile')}}/{{$value['logo']}}">
    													        @else
    													        
    													        @endif
    													    </div>
    													    <div class="w-75">
        														<p class="m-0 text-dark"><b>Business:</b> {{$value['business_name']}}</p>
        														<p class="m-0 text-dark"><b>View Count:</b> {{$value['count']}}</p>
    													    </div>
    													</div>
    												@endforeach
    											@else
    											--
    											@endif
										    </div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-heart" aria-hidden="true"></i> Most wishlisted but unpurchased items:</h5>
										</div>
										<div class="report-budget-data">
										    <div class="reports_budgets_height">
    											@if(isset($final_data['amplify_information']['most_wishlisted_but_unpurchased_items']) && count($final_data['amplify_information']['most_wishlisted_but_unpurchased_items']) > 0)
    												@foreach($final_data['amplify_information']['most_wishlisted_but_unpurchased_items'] as $key=>$value)
    													<div class="cat_count my-2">
    														<p class="m-0 text-dark">{{$value['product_service_name_formatted']}}</p>
    													</div>
    												@endforeach
    											@else
    											--
    											@endif
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-comment-dots" aria-hidden="true"></i> Self-reported benefit post-purchase:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['amplify_information']['self_reported_benefit_post_purchase']) && $final_data['amplify_information']['self_reported_benefit_post_purchase'] != '')
											{{ $final_data['amplify_information']['self_reported_benefit_post_purchase'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-lg-4 col-md-12 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-line" aria-hidden="true"></i> Change in wellbeing score post-solution:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['amplify_information']['change_in_wellbeing_score_post_solution']['percentage_formatted']) && $final_data['amplify_information']['change_in_wellbeing_score_post_solution']['percentage_formatted'] != '')
											{{ $final_data['amplify_information']['change_in_wellbeing_score_post_solution']['percentage_formatted'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-lg-12 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-dollar-sign" aria-hidden="true"></i> % of orders by price:</h5>
										</div>
										<div class="report-budget-data">
											<div class="pillar-level-charts mt-2">
												<div class="row justify-content-between half-chart">
													<div class="col-12 col-sm-6 col-lg-2 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_free" width="150" height="100"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">FREE</p>
													</div>
													<div class="col-12 col-sm-6 col-lg-2 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_0_10" width="150" height="100"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">£0–£10</p>
													</div>
													<div class="col-12 col-sm-6 col-lg-2 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_11_25" width="150" height="100"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">£11–£25</p>
													</div>
													<div class="col-12 col-sm-6 col-lg-2 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_26_50" width="150" height="100"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">£26–£50</p>
													</div>
													<div class="col-12 col-sm-6 col-lg-2 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_51_100" width="150" height="100"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">£51–£100</p>
													</div>
													<div class="col-12 col-sm-6 col-lg-2 text-center">
														<div class="text-center d-flex justify-content-center">
															<canvas id="gauge_chart_101_plus" width="150" height="100"></canvas>
														</div>
														<p class="pillar-name m-0 pt-3 text-dark">£101+</p>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-lg-6 col-md-6 col-sm-6 mb-4">
								<div class="h-100 report-data">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-people-group" aria-hidden="true"></i> Category popularity by age:</h5>
										</div>
										<div class="report-budget-data">
											<div class="reports_budgets_height">
											    @if(isset($final_data['amplify_information']['category_popularity_by_age']) && count($final_data['amplify_information']['category_popularity_by_age']) > 0)
    												@foreach($final_data['amplify_information']['category_popularity_by_age'] as $age_group => $categories)
    													<div class="age_and_cat">
    														<p class="m-0 main_age_grp">Age Group: {{ $age_group }}</p>
    														<ul class="main_age_cat">
    															@foreach($categories as $category)
    																<li class="cat_summary">
    																	<p class="m-0 text-dark"><b>Category: </b>{{ $category['category_name'] }}</p>
    																	<p class="m-0 text-dark"><b>Total Count: </b>{{ $category['count'] }}</p>
    																</li>
    															@endforeach
    														</ul>
    													</div>
    												@endforeach
    											@else
    											--
												@endif
											</div>
										</div>
									</div> 
								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6 mb-4">
								<div class="h-100 report-data">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-bar" aria-hidden="true"></i> Breakdown by source:</h5>
										</div>
										<div class="report-budget-data">
											<canvas id="breakdownBySource" width="300" height="280"></canvas>
										</div>  
									</div>
								</div>
							</div> 
							<div class="col-lg-12">
								<div class="report-data">
									<div class="report-bg justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-chart-bar" aria-hidden="true"></i> Purchase behaviour by time of month:</h5>
										</div>
										<div class="report-budget-data">
											<canvas id="purchaseBehaviorChart" height="100"></canvas>
										</div>
									</div>
								</div>
							</div>
							
						</div>
					</div>
					<!--=============================================-->
					

					<!--======= Kandor Allowance Information ========-->
					<div class="col-lg-12 allowance-section">
						<div class="main_report_data">
							<h4>Kandor Allowance Information</h4>
						</div>
						<div class="row">
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-calculator" aria-hidden="true"></i> Total budget:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['allowance_information']['total_budget']) && $final_data['allowance_information']['total_budget'] != '')
											    {{ $final_data['allowance_information']['total_budget'] }}
										    @else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-hand-holding-usd" aria-hidden="true"></i> Current spend:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['allowance_information']['current_spend_wallet']) && $final_data['allowance_information']['current_spend_wallet'] != '')
											    {{ $final_data['allowance_information']['current_spend_wallet'] }}
										    @else
											--
											@endif
										</div>
									</div>
								</div>						
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-credit-card" aria-hidden="true"></i> Remaining budget:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['allowance_information']['remaining_budget']) && $final_data['allowance_information']['remaining_budget'] != '')
											    {{ $final_data['allowance_information']['remaining_budget'] }}
										    @else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-check-alt" aria-hidden="true"></i> % of total allowance used:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['allowance_information']['percentage_total_allowance_used']) && $final_data['allowance_information']['percentage_total_allowance_used'] != '')
											    {{ $final_data['allowance_information']['percentage_total_allowance_used'] }}
										    @else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-money-bill-wave" aria-hidden="true"></i> % of users who’ve used allowance:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['allowance_information']['percentage_of_user_who_used_allowance']) && $final_data['allowance_information']['percentage_of_user_who_used_allowance'] != '')
											    {{ $final_data['allowance_information']['percentage_of_user_who_used_allowance'] }}
										    @else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-6 mb-4">
								<div class="report-data h-100">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-balance-scale" aria-hidden="true"></i> Average allowance spend per user:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['allowance_information']['avg_allowance_spend_per_user']) && $final_data['allowance_information']['avg_allowance_spend_per_user'] != '')
											    {{ $final_data['allowance_information']['avg_allowance_spend_per_user'] }}
										    @else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-12 mb-4">
								<div class="h-100 report-data">
									<div class="report-bg mb-0 justify-content-start gap-3">
										<div class="report-budget-head">
											<h5><i class="fa fa-hourglass-end" aria-hidden="true"></i> YTD unused wellness allowance:</h5>
										</div>
										<div class="report-budget-data">
										    @if(isset($final_data['allowance_information']['ytd_unused_wellness_allowance']['final_unused_amount']) && $final_data['allowance_information']['ytd_unused_wellness_allowance']['final_unused_amount'] != '')
											    {{ $final_data['allowance_information']['ytd_unused_wellness_allowance']['final_unused_amount'] }}
											@else
											--
											@endif
										</div>
									</div>
								</div>
							</div>
							
						</div>
					</div>
					<!--=============================================-->

				</div>
			</div>
		</div>
	</div>
	
	<script>
		function change_month(){
			var month = $('#month').val();
			var company_id = '<?php echo $company_id ?>';
			window.location.href = '<?php echo url("customer/view-company-report") ?>'+'/'+company_id+'?month='+month;
		}
		function generateColors(count) {
			const colors = [];
			const baseColors = ['#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0', '#9966ff', '#ff9f40'];
			for (let i = 0; i < count; i++) {
				colors.push(baseColors[i % baseColors.length]);
			}
			return colors;
		}
	</script>


    @if(isset($final_data['assess_information']['percentage_of_users_needing_attention_by_pillar']) && count($final_data['assess_information']['percentage_of_users_needing_attention_by_pillar']) > 0)
	<!-- % of users needing attention (by pillar) chart -->
	<script>
		var labels = {!! json_encode(array_column($final_data['assess_information']['percentage_of_users_needing_attention_by_pillar'], 'pillar_name')) !!};
		var data = {!! json_encode(array_column($final_data['assess_information']['percentage_of_users_needing_attention_by_pillar'], 'percentage')) !!};
		var ctx = document.getElementById('attentionChart').getContext('2d');
		new Chart(ctx, {
			type: 'bar',
			data: {
				labels: labels,
				datasets: [{
					label: '% of Users Needing Attention',
					data: data,
					backgroundColor: [
						'#FF6384',
						'#36A2EB',
						'#FFCE56',
						'#4BC0C0',
						'#9966FF',
						'#FF9F40'
					],
					borderWidth: 1
				}]
			},
			options: {
				indexAxis: 'y',
				scales: {
					x: {
						min: 0,
						max: 100,
						ticks: {
							callback: function (value) {
								return value + "%";
							}
					}
					},
					y: {
						ticks: {
							font: {
								size: 10 
							}
						}
					}
				},
				plugins: {
					tooltip: {
						callbacks: {
							label: function(context) {
								return context.raw + '% of users';
							}
						}
					}
				}
			}
		});
	</script>
	@endif
	<!-- ============================================== -->


	<!-- Overall level of each wellbeing pillar Chart -->
	<script>
		var pillarData = @json($final_data['assess_information']['overall_level_of_each_wellbeing_pillar']);

		var levelColors = {
			"Level 1": "#FAD200",
			"Level 2": "#ff632c",
			"Level 3": "#a0005a",
			"Level 4": "#9146fa",
			"Level 5": "#FAD200"
		};
		var levelCenterText = {
			id: "levelCenterText",
			afterDraw(chart) {
				var { ctx, chartArea: { width, height } } = chart;
				var text = chart.data.datasets[0].levelLabel;
				ctx.save();
				ctx.font = "bold 24px ZT Talk";
				ctx.fillStyle = "#323232";
				ctx.textAlign = "center";
				ctx.textBaseline = "middle";
				ctx.fillText(text, chart.width / 2, chart.height / 2);
				ctx.restore();
			}
		};
		pillarData.forEach(pillar => {
			var canvasId = `gauge_chart_${pillar.pillar_id}`;
			var ctx = document.getElementById(canvasId).getContext("2d");
			var value = pillar.average_score;
			var percentage = (value / 30) * 100;
			var remaining = 100 - percentage;
			var level = pillar.overall_level;
			var color = levelColors[level] || "#cccccc";
			new Chart(ctx, {
				type: "doughnut",
				data: {
					labels: ["Score", "Remaining"],
					datasets: [{
						data: [percentage, remaining],
						backgroundColor: [color, "#e0e0e0"],
						borderWidth: 0,
						levelLabel: level,
						cutout: "75%"
					}]
				},
				options: {
					responsive: false,
					maintainAspectRatio: false,
					plugins: {
						legend: { display: false },
						tooltip: { enabled: false }
					},
					interaction: { mode: 'none' },
					hover: { mode: null }
				},
				plugins: [levelCenterText]
			});
		});
	</script>
	<!-- ============================================== -->

    @if(isset($final_data['assess_information']['areas_of_need']) && count($final_data['assess_information']['areas_of_need']) > 0)
	<!-- Areas of need Chart -->
	<script>
		var areasOfNeed = @json(array_values($final_data['assess_information']['areas_of_need']));

		var labels = areasOfNeed.map(p => p.pillar_name);
		var data = areasOfNeed.map(p => p.normalized_percent);
		var backgroundColors = generateColors(areasOfNeed.length);

		new Chart(document.getElementById('areasOfNeedPieChart'), {
			type: 'pie',
			data: {
				labels: labels,
				datasets: [{
					data: data,
					backgroundColor: backgroundColors,
					borderWidth: 0
				}]
			},
			options: {
				responsive: true,
				plugins: {
					legend: {
						position: 'bottom',
					},
					title: {
						display: false,
						text: 'Areas of Need'
					},
					tooltip: {
						callbacks: {
							label: function(context) {
								var label = context.label || '';
								var value = context.parsed || 0;
								return `${label}: ${value.toFixed(1)}%`;
							}
						}
					},
					datalabels: {
						color: '#fff',
						font: {
							weight: 'bold',
							size: 14
						},
						formatter: function(value) {
							return value.toFixed(1) + '%';
						}
					}
				}
			},
			plugins: [ChartDataLabels] 
		});
	</script>
	<!-- ============================================== -->
	@endif

    @if(isset($final_data['assess_information']['areas_of_interest']) && count($final_data['assess_information']['areas_of_interest']) > 0)
	<!-- Areas of interest Chart -->
	<script>
		var areasOfInterest = @json(array_values($final_data['assess_information']['areas_of_interest']));

		var labels = areasOfInterest.map(p => p.category_name);
		var data = areasOfInterest.map(p => p.percentage);
		var backgroundColors = generateColors(areasOfInterest.length);

		new Chart(document.getElementById('areasOfInterestPieChart'), {
			type: 'pie',
			data: {
				labels: labels,
				datasets: [{
					data: data,
					backgroundColor: backgroundColors,
					borderWidth: 0
				}]
			},
			options: {
				responsive: true,
				plugins: {
					legend: {
						position: 'bottom',
					},
					title: {
						display: false,
						text: 'Areas of Interest'
					},
					tooltip: {
						callbacks: {
							label: function(context) {
								var label = context.label || '';
								var value = context.parsed || 0;
								return `${label}: ${value.toFixed(1)}%`;
							}
						}
					},
					datalabels: {
						color: '#fff',
						font: {
							weight: 'bold',
							size: 14
						},
						formatter: function(value) {
							return value.toFixed(1) + '%';
						}
					}
				}
			},
			plugins: [ChartDataLabels] 
		});
	</script>
	<!-- ============================================== -->
	@endif

    @if(isset($final_data['assess_information']['most_viewed_services_products']) && count($final_data['assess_information']['most_viewed_services_products']) > 0)
	<!-- Most Viewed Services/Products chart -->
	<script>
		var labels = {!! json_encode(array_column($final_data['assess_information']['most_viewed_services_products'], 'formatted_name')) !!};
		var data = {!! json_encode(array_column($final_data['assess_information']['most_viewed_services_products'], 'count')) !!};
		var ctx = document.getElementById('mostViewedServiceProductChart').getContext('2d');
		new Chart(ctx, {
			type: 'bar',
			data: {
				labels: labels,
				datasets: [{
					label: 'Most Viewed Services/Products',
					data: data,
					backgroundColor: [
						'#FF6384',
						'#36A2EB',
						'#FFCE56',
						'#4BC0C0',
						'#9966FF',
						'#FF9F40'
					],
					borderWidth: 1
				}]
			},
			options: {
				indexAxis: 'y',
				scales: {
					x: {
						min: 0,
						ticks: {
							callback: function (value) {
								return value;
							}
					}
					},
					y: {
						ticks: {
                            font: {
                                size: 10
                            },
                            callback: function (value) {
                                let label = this.getLabelForValue(value);
                                return label.length > 15 ? label.substring(0, 15) + '...' : label;
                            }
                        }
					}
				},
				
				plugins: {
					tooltip: {
						callbacks: {
							label: function(context) {
								return context.raw + ' Viewed';
							}
						}
					}
				}
			}
		});
	</script>
	@endif
	<!-- ============================================== -->


	<!-- Popular times/days for usage: -->
	<script>
		function day_time_chart(type, perc){
			var levelCenterText = {
				id: "levelCenterText",
				afterDraw(chart) {
					var { ctx, chartArea: { width, height } } = chart;
					var text = chart.data.datasets[0].levelLabel;
					ctx.save();
					ctx.font = "bold 34px ZT Talk";
					ctx.fillStyle = "#323232";
					ctx.textAlign = "center";
					ctx.textBaseline = "middle";
					ctx.fillText(text, chart.width / 2, chart.height / 1.3);
					ctx.restore();
				}
			};
			var canvasId = `gauge_chart_`+type;
			var ctx = document.getElementById(canvasId).getContext("2d");
			var percentage = perc;
			var remaining = 100 - percentage;
			var level = perc+"%";
			var color = '#a0005a' || "#cccccc";
			new Chart(ctx, {
				type: "doughnut",
				data: {
					labels: ["Score", "Remaining"],
					datasets: [{
						data: [percentage, remaining],
						backgroundColor: [color, "#e0e0e0"],
						borderWidth: 0,
						levelLabel: level,
						cutout: "70%",
						circumference: 180,
						rotation: -90,
					}]
				},
				options: {
					responsive: false,
					maintainAspectRatio: false,
					plugins: {
						legend: { display: false },
						tooltip: { enabled: false }
					},
					interaction: { mode: 'none' },
					hover: { mode: null }
				},
				plugins: [levelCenterText]
			});
		}
		day_time_chart('morning','<?php echo $final_data['assess_information']['popular_times_days_for_usage']['percentage']['morning'] ?? '' ?>')
		day_time_chart('afternoon','<?php echo $final_data['assess_information']['popular_times_days_for_usage']['percentage']['afternoon'] ?? '' ?>')
		day_time_chart('evening','<?php echo $final_data['assess_information']['popular_times_days_for_usage']['percentage']['evening'] ?? '' ?>')
		day_time_chart('midnight','<?php echo $final_data['assess_information']['popular_times_days_for_usage']['percentage']['midnight'] ?? '' ?>')
	</script>
	<!-- ============================================== -->






	<!-- breakdownBySource Chart -->
	<script>
		var labels = ['Employer Funded', 'Employee Funded', 'Mixed Payments'];
		var data = [
			parseFloat('<?php echo $final_data['amplify_information']['breakdown_by_source']['wallet_percentage'] ?? '' ?>'),
			parseFloat('<?php echo $final_data['amplify_information']['breakdown_by_source']['card_percentage'] ?? '' ?>'),
			parseFloat('<?php echo $final_data['amplify_information']['breakdown_by_source']['both_percentage'] ?? '' ?>')
		];

		var backgroundColors = ['#4CAF50', '#2196F3', '#FFC107']; // Wallet, Card, Both

		new Chart(document.getElementById('breakdownBySource'), {
			type: 'bar',
			data: {
				labels: labels,
				datasets: [{
					label: 'Percentage',
					data: data,
					backgroundColor: backgroundColors,
					borderWidth: 1
				}]
			},
			options: {
				responsive: true,
				scales: {
					y: {
						beginAtZero: true,
						max: 100,
						ticks: {
							callback: function(value) {
								return value + '%';
							}
						},
						title: {
							display: false,
							text: 'Percentage (%)'
						}
					},
					x: {
						title: {
							display: false,
							text: 'Payment Source'
						}
					}
				},
				plugins: {
					legend: {
						display: false
					},
					title: {
						display: false,
						text: 'Payment Breakdown by Source'
					},
					tooltip: {
						callbacks: {
							label: function(context) {
								var label = context.dataset.label || '';
								var value = context.parsed.y || 0;
								return `${label}: ${value.toFixed(2)}%`;
							}
						}
					},
					datalabels: {
						anchor: 'end',
						align: 'top',
						color: '#000',
						font: {
							weight: 'bold',
							size: 14
						},
						formatter: function(value) {
							return value.toFixed(2) + '%';
						}
					}
				}
			},
			plugins: [ChartDataLabels]
		});
	</script>


	<!-- Purchase behaviour by time of month: Chart -->
	<script>
		var rawData = {!! json_encode($final_data['amplify_information']['purchase_behaviour_by_time_of_month']) !!};

		var dayLabels = Object.keys(rawData); // ["1", "2", ..., "31"]
		var dayData = Object.values(rawData); // [0, 0, ..., 1, ..., 0]

		var ctx = document.getElementById('purchaseBehaviorChart').getContext('2d');
		new Chart(ctx, {
			type: 'bar',
			data: {
				labels: dayLabels,
				datasets: [{
					label: 'Transactions by Day',
					data: dayData,
					backgroundColor: 'rgba(54, 162, 235, 0.7)',
					borderRadius: 4
				}]
			},
			options: {
				responsive: true,
				plugins: {
					title: {
						display: false,
						text: 'Purchase Behaviour by Day of Month'
					},
					tooltip: {
						callbacks: {
							label: context => `Transactions: ${context.parsed.y}`
						}
					},
					legend: { display: false }
				},
				scales: {
					x: {
						title: { display: true, text: 'Day of Month' }
					},
					y: {
						beginAtZero: true,
						title: { display: true, text: 'Number of Transactions' }
					}
				}
			}
		});
	</script>


    

	<script>
		function price_chart(type, perc){
			var levelCenterText = {
				id: "levelCenterText",
				afterDraw(chart) {
					var { ctx, chartArea: { width, height } } = chart;
					var text = chart.data.datasets[0].levelLabel;
					ctx.save();
					ctx.font = "bold 28px ZT Talk";
					ctx.fillStyle = "#323232";
					ctx.textAlign = "center";
					ctx.textBaseline = "middle";
					ctx.fillText(text, chart.width / 2, chart.height / 1.2);
					ctx.restore();
				}
			};
			var canvasId = `gauge_chart_`+type;
			var ctx = document.getElementById(canvasId).getContext("2d");
			var percentage = perc;
			var remaining = 100 - percentage;
			var level = perc+"%";
			var color = '#a0005a' || "#cccccc";
			new Chart(ctx, {
				type: "doughnut",
				data: {
					labels: ["Score", "Remaining"],
					datasets: [{
						data: [percentage, remaining],
						backgroundColor: [color, "#e0e0e0"],
						borderWidth: 0,
						levelLabel: level,
						cutout: "70%",
						circumference: 180,
						rotation: -90,
					}]
				},
				options: {
					responsive: false,
					maintainAspectRatio: false,
					plugins: {
						legend: { display: false },
						tooltip: { enabled: false }
					},
					interaction: { mode: 'none' },
					hover: { mode: null }
				},
				plugins: [levelCenterText]
			});
		}
		price_chart('free','<?php echo $final_data['amplify_information']['percentage_of_orders_by_price'][0]['percentage'] ?? '' ?>')
		price_chart('0_10','<?php echo $final_data['amplify_information']['percentage_of_orders_by_price'][1]['percentage'] ?? '' ?>')
		price_chart('11_25','<?php echo $final_data['amplify_information']['percentage_of_orders_by_price'][2]['percentage'] ?? '' ?>')
		price_chart('26_50','<?php echo $final_data['amplify_information']['percentage_of_orders_by_price'][3]['percentage'] ?? '' ?>')
		price_chart('51_100','<?php echo $final_data['amplify_information']['percentage_of_orders_by_price'][4]['percentage'] ?? '' ?>')
		price_chart('101_plus','<?php echo $final_data['amplify_information']['percentage_of_orders_by_price'][5]['percentage'] ?? '' ?>')
	</script>


	<!-- ============================================== -->
	
</x-customer-layout>

