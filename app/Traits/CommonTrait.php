<?php

namespace App\Traits;

use App\Models\Point_system;
use App\Models\Point_submission;
use App\Models\Main_categories;
use App\Models\Default_recommendation;
use App\Models\User;
use App\Models\Health_pillar;
use App\Models\First_clicked;
use App\Models\Assessment_point;
use App\Models\User_wallet_history;
use App\Models\Ad_company;
use Carbon\Carbon;

trait CommonTrait
{
	// ========== max wellbeing scrore ==========
    public function total_wellbeing_points(){
        $out_of_score = 0;
		$get_point_system_data = Point_system::select('point_system.*', 'health_pillar.name') 
			->leftjoin('health_pillar', 'point_system.pillar_id', '=', 'health_pillar.id')
			->get()->toArray();	

		$stage_1_assessment_point = 0;
		$stage_1_assessment_point_looking_good = 0;
		$stage_1_assessment_point_need_attention = 0;
		$stage_2_assessment_point_level_1 = 0;
		$stage_2_assessment_point_level_2 = 0;
		$stage_2_assessment_point_level_3 = 0;
		$stage_2_assessment_point_level_4 = 0;
		$stage_2_assessment_point_level_5 = 0;
		$default_action = 0;
		$purchase_product_service_in_a_pillar = 0;
		$three_plus_purchases_in_one_pillar = 0;
		$subscribe_to_a_service_plan = 0;
		$rebook_a_previous_product_service = 0;
		$additional_bookings = 0;
		$weekly_logins = 0;
		$monthly_login_streak = 0;
		$click_content = 0;
		$post_purchase_feedback = 0;
		$public_review = 0;
		$marketplace_searches = 0;

		foreach ($get_point_system_data as $data) {
			if (isset($data['point_for']) && $data['point_for'] == 'stage_1_assessment_point') {
				$stage_1_assessment_point += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'stage_1_assessment_point_looking_good') {
				$stage_1_assessment_point_looking_good += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'stage_1_assessment_point_need_attention') {
				$stage_1_assessment_point_need_attention += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'stage_2_assessment_point_level_1') {
				$stage_2_assessment_point_level_1 += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'stage_2_assessment_point_level_2') {
				$stage_2_assessment_point_level_2 += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'stage_2_assessment_point_level_3') {
				$stage_2_assessment_point_level_3 += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'stage_2_assessment_point_level_4') {
				$stage_2_assessment_point_level_4 += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'stage_2_assessment_point_level_5') {
				$stage_2_assessment_point_level_5 += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'default_action') {
				$default_action += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'purchase_product_service_in_a_pillar') {
				$purchase_product_service_in_a_pillar += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'three_plus_purchases_in_one_pillar') {
				$three_plus_purchases_in_one_pillar += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'subscribe_to_a_service_plan') {
				$subscribe_to_a_service_plan += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'rebook_a_previous_product_service') {
				$rebook_a_previous_product_service += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'additional_bookings') {
				$additional_bookings += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'weekly_logins') {
				$weekly_logins += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'monthly_login_streak') {
				$monthly_login_streak += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'click_content') {
				$click_content += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'post_purchase_feedback') {
				$post_purchase_feedback += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'public_review') {
				$public_review += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
			if (isset($data['point_for']) && $data['point_for'] == 'marketplace_searches') {
				$marketplace_searches += (int) $data['point'] * (int) ($data['max_action'] ?? 1);
			}
		}

		$out_of_score += $stage_1_assessment_point + $stage_1_assessment_point_looking_good + $stage_1_assessment_point_need_attention + $stage_2_assessment_point_level_5 + $default_action + $purchase_product_service_in_a_pillar + $three_plus_purchases_in_one_pillar + $subscribe_to_a_service_plan + $rebook_a_previous_product_service + $additional_bookings + $weekly_logins + $monthly_login_streak + $click_content + $post_purchase_feedback + $public_review + $marketplace_searches;

        return $out_of_score;
    }

	// ======= get pillar name where stage 2 assessment is not applicable =======
	public function pillar_having_stage_2_not_applicable(){
		$pillar_name_where_stage_2_not_applicable = [];
		$stage_2_assessment_not_applicable = Health_pillar::select('name')->where('have_stage_2_assessment', 0)->orderBy('id', 'asc')->get();
		if(count($stage_2_assessment_not_applicable) > 0){
			foreach($stage_2_assessment_not_applicable as $key => $value){
				$pillar_name_where_stage_2_not_applicable[] = $value->name;
			}
		}
		return $pillar_name_where_stage_2_not_applicable;
	}

	// ======= get user first clicked or not =======
	public function get_user_is_first_clicked($user_id = null, $month = null){
		$is_first_clicked = 0;
		$get_first_clicked_data = First_clicked::where('user_id', $user_id)->where('current_month', $month)->get();
		if(count($get_first_clicked_data) > 0){
			$is_first_clicked = 1;
		}

		return $is_first_clicked;
	}

	// ======= get the user final wellbeing point =======
	public function get_final_point_of_user($user_id = null, $month = null){
		$get_final_point = 0;
		$get_final_point_data = Point_submission::where('user_id', $user_id)
			->where('month', $month)
			->whereIn('flow_name', ['stage_one_assessment_opened', 'stage_one_assessment_done', 'stage_two_assessment_opened', 'stage_two_assessment_done', 'marketplace_search_done', 'click_content_done', 'weekly_login_done', 'monthly_login_streak', 'default_action', 'additional_bookings', 'subscribe_to_a_service_plan', 'three_plus_purchases_in_one_pillar', 'rebook_a_previous_product_service', 'purchase_product_service_in_a_pillar'])
			->get();

		if(count($get_final_point_data) > 0){
			foreach($get_final_point_data as $point_key => $point_value){
				$get_final_point += $point_value->final_point;
			}
		}

		return $get_final_point;
	}

	// ======= get the default recommendations =======
	function get_list_card_bg($business_company_category){
		$card_color = [
			"list_bg_color" => "#FAD200",
			"list_card_color" => "#FAD200",
		];
		if($business_company_category != ""){
			$get_bg = Main_categories::where('main_categories.id', $business_company_category)->first();
			if($get_bg){
				$list_bg_color = $get_bg->primary_color;
				$list_card_color = $get_bg->secondary_color;
				$card_color = [
					"list_bg_color" => $list_bg_color,
					"list_card_color" => $list_card_color,
				];
			}
		}
		return $card_color;
	}
	public function default_recommendation_main(){
		$default_recommendation = [];
		$get_default_recommendation = Default_recommendation::select('default_recommendation.*', 'users.business_name', 'users.multiple_location', 'business_profiles.service_categories', 'business_profiles.profile_logo', 'business_profiles.id as business_profile_id')
			->join('users', 'users.id', '=', 'default_recommendation.partner_id')
			->join('business_profiles', 'business_profiles.user_id', '=', 'default_recommendation.partner_id')
			->orderBy('default_recommendation.id', 'desc')
			->limit(5)
			->get()->toArray(); 
		
		foreach ($get_default_recommendation as $rec) {
			$unique_key = implode('|', [
				$rec['partner_id'], 
				$rec['business_profile_id'], 
				$rec['service_product_key'], 
				$rec['multiple_location']
			]);
			if (isset($unique_attention[$unique_key])) {
				continue;
			}
			$unique_attention[$unique_key] = true;

			$service_categories = unserialize($rec['service_categories']);

			$service_product_name = isset($service_categories[$rec['service_product_key']]) ? $service_categories[$rec['service_product_key']]['name'] : '';

			$service_product_gender_type = '';
            if (isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['gender_type']) && $service_categories[$rec['service_product_key']]['gender_type'] != '') {
                $service_product_gender_type = $service_categories[$rec['service_product_key']]['gender_type'];
            }

			$service_product_description = isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['service_desc']) ? $service_categories[$rec['service_product_key']]['service_desc'] : '';
			$service_product_business_company_category = isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['business_company_category']) ? $service_categories[$rec['service_product_key']]['business_company_category'] : '';
			$service_business_image = isset($rec['profile_logo']) && $rec['profile_logo'] ? url('image/user_profile/').'/'.$rec['profile_logo'] : url('image/default-image.jpg');
			$service_product_image = isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['product_image']) && $service_categories[$rec['service_product_key']]['product_image'] != '' ? url('image/product/' . $service_categories[$rec['service_product_key']]['product_image']) : url('image/default-image.jpg');
			
			$get_b_name = '';
			if($service_product_business_company_category != ''){
				$get_b_name_data = Main_categories::where('id', $service_product_business_company_category)->first();
				if($get_b_name_data){ 
					$get_b_name = $get_b_name_data->name;
				}
			}

			$default_recommendation[] = [
				'id' => $rec['id'],
				'partner_id' => $rec['partner_id'],
				'business_profile_id' => $rec['business_profile_id'],
				'service_product_key' => $rec['service_product_key'],
				'multiple_location' => $rec['multiple_location'],
				'wellbeing_point' => $rec['wellbeing_point'],
				'service_product_name' => $service_product_name,
				'gender_type' => $service_product_gender_type,
				'service_product_description' => $service_product_description,
				'service_product_business_company_category' => $get_b_name,
				'business_name' => $rec['business_name'],
				'business_image' => $service_business_image,
				'product_image' => $service_product_image,
				'card_color' => $this->get_list_card_bg(trim($service_product_business_company_category))['list_card_color'],
				'created_at' => $rec['created_at'],
				'updated_at' => $rec['updated_at'],
			];
		}

		return $default_recommendation;
	}

	// ======= get partner created since days =======
	public function get_partner_since_created($days = null){
		$get_partners = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('user_status', '=','Approved')->where('users.acount_status', '=','true')->where('business_profiles.profile_status', '!=','in_progress')->where('users.roles', 'sprovider')->where('users.created_at','>=',Carbon::now()->subdays($days))->orderBy('users.id', 'desc')->get();

		return $get_partners;
	}

	// ======= get the main status of the user of stage 1 assessment =======
	public function get_user_stage_1_assessment_status($user_id = null, $month = null){
		$default_flows = [
			'stage_one_assessment_opened',
			'stage_one_assessment_done'
		];
		$expected_flow_map = [];
		$pending_pillar_id = [];
		$health_pillars = Health_pillar::where('have_stage_1_assessment', 1)->orderBy('order_by', 'ASC')->get();
		$health_pillars = $health_pillars->toArray();
		foreach ($health_pillars as $pillar) {
			$name = $pillar['name'];
			$expected_flow_map[$pillar['id']] = $default_flows;
		}
		$main_status = 'completed';
		foreach ($health_pillars as $pillar) {
			$pillarId = $pillar['id'];
			$pillar_name = $pillar['name'];
			$userFlows = Point_submission::where('user_id', $user_id)
				->where('pillar_id', $pillarId)
				->where('month', $month)
				->pluck('flow_name')
				->unique()
				->toArray();
			$expected_flows = $expected_flow_map[$pillarId];
			if (array_diff($expected_flows, $userFlows)) {
				$pending_pillar_id[] = $pillarId;
				$status = 'not_completed';
				$main_status = 'not_completed';
			} else {
				$status = 'completed';
			}
		}

		return $main_status;

	}

	function get_point($for = null, $pillar_id = null) {
		if($pillar_id != null){
			return Point_system::where('point_for', $for)->where('pillar_id', $pillar_id)->pluck('point')->first() ?? null;
		}else{
			return Point_system::where('point_for', $for)->pluck('point')->first() ?? null;
		}
	}

	function get_max_action($for = null, $pillar_id = null) {
		if($pillar_id != null){
			return Point_system::where('point_for', $for)->where('pillar_id', $pillar_id)->pluck('max_action')->first() ?? null;
		}else{
			return Point_system::where('point_for', $for)->pluck('max_action')->first() ?? null;
		}
	}

	function get_stage_1_value($user_ids, $month_start, $month_end, $s1){
		$get_stage_1_looking_good_data_month_start_month_end = point_submission::whereIn('user_id', $user_ids)
			->whereNotNull('pillar_id')
			->where('flow_name', 'stage_one_assessment_done')
			->whereBetween('created_at', [$month_start, $month_end])
			->get();
		$stage_1 = [];		
		$stage_1_full = [];		
		if(count($get_stage_1_looking_good_data_month_start_month_end) > 0){
			$value_per_user = 0;
			foreach($get_stage_1_looking_good_data_month_start_month_end as $key => $value){
				$unser_flow_submitted = unserialize($value->flow_submitted)['flow_result'];
				$user_id = $value->user_id;
				$pillar_id = $value->pillar_id;
				if($unser_flow_submitted == 'need_attention'){
					$value_per_user = 0;
				}
				if($unser_flow_submitted == 'looking_good'){
					foreach($s1 as $k1 => $v1){
						if($pillar_id == $v1['stage_1_pillar_id']){
							$value_per_user = $v1['stage_1_value_user'];
						}
					}
				}
				$stage_1[] = [
					'user_id' => $user_id,
					'pillar_id' => $pillar_id,
					'value_per_user' => $value_per_user
				];	
			}
		}
		$sum = 0;
		if(count($stage_1) > 0){
			$sum = collect($stage_1)->sum(function ($item) {
				return (float) $item['value_per_user'];
			});
		}
		$stage_1_full = [
			'total_value' => $sum,
			'stage_1' => $stage_1
		];
		return $stage_1_full;
	}

	function get_stage_2_value($user_ids, $month_start, $month_end, $s1){
		$get_stage_2_level_data = point_submission::whereIn('user_id', $user_ids)
			->whereNotNull('pillar_id')
			->where('flow_name', 'stage_two_assessment_done')
			->whereBetween('created_at', [$month_start, $month_end])
			->get();
		$stage_2 = [];		
		$stage_2_full = [];	
		if(count($get_stage_2_level_data) > 0){
			$value_per_user = 0;
			$level = '';
			foreach($get_stage_2_level_data as $key => $value){
				$unser_flow_level = unserialize($value->flow_submitted)['level'];
				$user_id = $value->user_id;
				$pillar_id = $value->pillar_id;
				if($unser_flow_level == 'level_1'){
					foreach($s1 as $k1 => $v1){
						if($pillar_id == $v1['stage_2_pillar_id']){
							$levels_data = $v1['levels'];
							foreach($levels_data as $lk => $lv){
								if($lv['level'] == $unser_flow_level){
									$level = $unser_flow_level;
									$value_per_user = $lv['roi_user'];
								}
							}
						}
					}
				}
				if($unser_flow_level == 'level_2'){
					foreach($s1 as $k1 => $v1){
						if($pillar_id == $v1['stage_2_pillar_id']){
							$levels_data = $v1['levels'];
							foreach($levels_data as $lk => $lv){
								if($lv['level'] == $unser_flow_level){
									$level = $unser_flow_level;
									$value_per_user = $lv['roi_user'];
								}
							}
						}
					}
				}
				if($unser_flow_level == 'level_3'){
					foreach($s1 as $k1 => $v1){
						if($pillar_id == $v1['stage_2_pillar_id']){
							$levels_data = $v1['levels'];
							foreach($levels_data as $lk => $lv){
								if($lv['level'] == $unser_flow_level){
									$level = $unser_flow_level;
									$value_per_user = $lv['roi_user'];
								}
							}
						}
					}
				}
				if($unser_flow_level == 'level_4'){
					foreach($s1 as $k1 => $v1){
						if($pillar_id == $v1['stage_2_pillar_id']){
							$levels_data = $v1['levels'];
							foreach($levels_data as $lk => $lv){
								if($lv['level'] == $unser_flow_level){
									$level = $unser_flow_level;
									$value_per_user = $lv['roi_user'];
								}
							}
						}
					}
				}
				if($unser_flow_level == 'level_5'){
					foreach($s1 as $k1 => $v1){
						if($pillar_id == $v1['stage_2_pillar_id']){
							$levels_data = $v1['levels'];
							foreach($levels_data as $lk => $lv){
								if($lv['level'] == $unser_flow_level){
									$level = $unser_flow_level;
									$value_per_user = $lv['roi_user'];
								}
							}
						}
					}
				}
				$stage_2[] = [
					'user_id' => $user_id,
					'pillar_id' => $pillar_id,
					'level' => $level,
					'value_per_user' => $value_per_user
				];	
			}
		}
		$sum = 0;
		if(count($stage_2) > 0){
			$sum = collect($stage_2)->sum(function ($item) {
				return (float) $item['value_per_user'];
			});
		}
		$stage_2_full = [
			'total_value' => $sum,
			'stage_2' => $stage_2
		];
		return $stage_2_full;
	}

	function roi_calculator($company_id = null){
		$all_calculation = [
			'baseline_loss_year' => '',
			'stage_1_roi' => '',
			'stage_2_roi' => '',
			'live_roi' => '',
			'ytd_roi' => '',
			'all_time_roi' => '',
			'fte_recovered_live' => '',
			'fte_recovered_ytd' => '',
			'fte_recovered_all_time' => '',
			'expected_presenteeism_savings_live' => '',
			'expected_presenteeism_savings_ytd' => '',
			'expected_presenteeism_savings_all_time' => '',
			'expected_absenteeism_savings_live' => '',
			'expected_absenteeism_savings_ytd' => '',
			'expected_absenteeism_savings_all_time' => '',
			'loss_recovered_perc_live' => '',
			'roi_multiple_vs_kandor_cost_ytd' => '',
			'remaining_risk' => '',
			'total_kandor_cost' => '',
			'total_kandor_cost_without_topup_assess_advocate' => '',
			'wellbeing_linked_loss' => ''
		];
		if($company_id != null){
			$get_company_data = Ad_company::where('id', $company_id)->first();
			if($get_company_data){
				if($get_company_data->complete_data != ''){
					date_default_timezone_set('Europe/London');
					$month = date('m-Y'); 
					$dt = \DateTime::createFromFormat('m-Y', $month);

					$month_start = $dt->format('Y-m-01 00:00:00');
					$month_end = $dt->format('Y-m-t 23:59:59');
					$company_start = $get_company_data->start_date.' 00:00:00';
					$company_end = $get_company_data->end_date.' 00:00:00';
					$company_end_date = $get_company_data->end_date;
					$ytd_start = Carbon::create($dt->format('Y'), 1, 1, 0, 0, 0);
					$ytd_end = $month_end;
					$months_count_for_ytd = (int) $dt->format('n');
					// $company_created_at = $dt->format($get_company_data->created_at);
					$company_created_at = Carbon::parse($get_company_data->created_at)->startOfDay()->format('Y-m-d H:i:s');


					$unser_company_data = unserialize($get_company_data->complete_data);
					
					// ======== Get the user data ========
					$check_company_users = User::where('email_verify', 1)->whereBetween('created_at', [$company_created_at, $month_end])->whereNotNull('companyreferrel')->where('companyreferrel', $get_company_data->companyslug)->get();


					// ======== Get the user ids ========
					$user_ids = $check_company_users->pluck('id')->toArray();

					// =========== get stage 1 & stage 2 values month start - month end ===========
					$stage_1_month_start_month_end = $this->get_stage_1_value($user_ids, $month_start, $month_end, $unser_company_data['roi_engine_settings_data']['stage_1_data']);		
					$stage_2_month_start_month_end = $this->get_stage_2_value($user_ids, $month_start, $month_end, $unser_company_data['roi_engine_settings_data']['stage_2_data']);
					
					// =========== get stage 1 & stage 2 values all time start - all time end ===========
					$stage_1_all_time_start_all_time_end = $this->get_stage_1_value($user_ids, $company_created_at, $month_end, $unser_company_data['roi_engine_settings_data']['stage_1_data']);		
					$stage_2_all_time_start_all_time_end = $this->get_stage_2_value($user_ids, $company_created_at, $month_end, $unser_company_data['roi_engine_settings_data']['stage_2_data']);
					
					// =========== get stage 1 & stage 2 values company start - company end ===========
					$stage_1_company_start_company_end = $this->get_stage_1_value($user_ids, $company_start, $company_end, $unser_company_data['roi_engine_settings_data']['stage_1_data']);		
					$stage_2_company_start_company_end = $this->get_stage_2_value($user_ids, $company_start, $company_end, $unser_company_data['roi_engine_settings_data']['stage_2_data']);		
					
					// =========== get stage 1 & stage 2 values ytd start - ytd end ===========
					$stage_1_ytd_start_ytd_end = $this->get_stage_1_value($user_ids, $ytd_start, $ytd_end, $unser_company_data['roi_engine_settings_data']['stage_1_data']);		
					$stage_2_ytd_start_ytd_end = $this->get_stage_2_value($user_ids, $ytd_start, $ytd_end, $unser_company_data['roi_engine_settings_data']['stage_2_data']);		
				
				
					$live_roi = $stage_1_month_start_month_end['total_value'] + $stage_2_month_start_month_end['total_value'];
					$ytd_roi = $stage_1_ytd_start_ytd_end['total_value'] + $stage_2_ytd_start_ytd_end['total_value'];
					$all_time_roi = $stage_1_all_time_start_all_time_end['total_value'] + $stage_2_all_time_start_all_time_end['total_value'];

					$fully_loaded_employee_cost = $unser_company_data['company_losses_data']['fully_loaded_employee_cost'];
					$presenteeism_savings_perc = $unser_company_data['roi_engine_settings_data']['presenteeism_savings_perc'];
					$absenteeism_savings_perc = $unser_company_data['roi_engine_settings_data']['absenteeism_savings_perc'];
					$baseline_loss_year = $unser_company_data['company_losses_data']['total_annual_loss'];
					$wellbeing_linked_loss = $unser_company_data['company_losses_data']['wellbeing_linked_loss'];

					$get_top_up_amount = 0;
					if(isset($unser_company_data['commercial_data']['top_up_amount']) && count($unser_company_data['commercial_data']['top_up_amount']) > 0){
						foreach($unser_company_data['commercial_data']['top_up_amount'] as $k => $v){
							$get_top_up_amount += $v;
						}
					}

					$get_purchasing = User_wallet_history::whereIn('user_id', $user_ids)
						->where('is_cancelled', 0)
						->whereBetween('created_at', [$month_start, $month_end])
						->sum('paid_from_wallet');	

					$get_purchasing_ytd = User_wallet_history::whereIn('user_id', $user_ids)
						->where('is_cancelled', 0)
						->whereBetween('created_at', [$ytd_start, $ytd_end])
						->sum('paid_from_wallet');	
						
					$kandor_cost = $get_top_up_amount + $unser_company_data['commercial_data']['assess_revenue'] + $unser_company_data['commercial_data']['advocate_revenue'];
					// $total_kandor_cost = $stage_1_month_start_month_end['total_value'] + $stage_2_month_start_month_end['total_value'] + $kandor_cost;
					// $total_kandor_cost_ytd = $stage_1_ytd_start_ytd_end['total_value'] + $stage_2_ytd_start_ytd_end['total_value'] + $kandor_cost;
					// $total_kandor_cost_without_topup_assess_advocate = $stage_1_month_start_month_end['total_value'] + $stage_2_month_start_month_end['total_value'];
					$total_kandor_cost = $stage_1_month_start_month_end['total_value'] + $stage_2_month_start_month_end['total_value'] + $get_purchasing;
					$total_kandor_cost_ytd = $stage_1_ytd_start_ytd_end['total_value'] + $stage_2_ytd_start_ytd_end['total_value'] + $get_purchasing_ytd;
					$total_kandor_cost_ytd_updated = $unser_company_data['commercial_data']['assess_revenue'] + $unser_company_data['commercial_data']['advocate_revenue'] + $get_purchasing_ytd;
					$total_kandor_cost_without_topup_assess_advocate = $get_purchasing_ytd;

					if (Carbon::today()->lte(Carbon::parse($company_end_date))) {
						$all_calculation = [
							'baseline_loss_year' => $baseline_loss_year,
							'stage_1_roi' => $stage_1_month_start_month_end['total_value'],
							'stage_2_roi' => $stage_2_month_start_month_end['total_value'],
							'live_roi' => $live_roi,
							'ytd_roi' =>  $ytd_roi,
							'all_time_roi' => $all_time_roi,
							'fte_recovered_live' => $fully_loaded_employee_cost > 0 ? round(($live_roi) / $fully_loaded_employee_cost, 2) : 0,
							'fte_recovered_ytd' => $fully_loaded_employee_cost > 0 ? round(($ytd_roi) / $fully_loaded_employee_cost, 2) : 0,
							'fte_recovered_all_time' => $fully_loaded_employee_cost > 0 ? round(($all_time_roi) / $fully_loaded_employee_cost, 2) : 0,
							'expected_presenteeism_savings_live' => round($live_roi * ($presenteeism_savings_perc / 100), 2),
							'expected_presenteeism_savings_ytd' => round($ytd_roi * ($presenteeism_savings_perc / 100), 2),
							'expected_presenteeism_savings_all_time' => round($all_time_roi * ($presenteeism_savings_perc / 100), 2),
							'expected_absenteeism_savings_live' => round($live_roi * ($absenteeism_savings_perc / 100), 2),
							'expected_absenteeism_savings_ytd' => round($ytd_roi * ($absenteeism_savings_perc / 100), 2),
							'expected_absenteeism_savings_all_time' => round($all_time_roi * ($absenteeism_savings_perc / 100), 2),
							'loss_recovered_perc_live' => $baseline_loss_year > 0 ? round(($live_roi / $baseline_loss_year) * 100, 2) : 0,
							'roi_multiple_vs_kandor_cost_ytd' => $total_kandor_cost_ytd_updated > 0 ? round($ytd_roi / $total_kandor_cost_ytd_updated, 2) : 0,
							'remaining_risk' => round($wellbeing_linked_loss - $ytd_roi, 2),
							'total_kandor_cost' => $total_kandor_cost,
							'total_kandor_cost_without_topup_assess_advocate' => $total_kandor_cost_without_topup_assess_advocate,
							'wellbeing_linked_loss' => $wellbeing_linked_loss
						];
					}
					else{
						$all_calculation = [
							'baseline_loss_year' => $baseline_loss_year,
							'stage_1_roi' => $stage_1_month_start_month_end['total_value'],
							'stage_2_roi' => $stage_2_month_start_month_end['total_value'],
							'live_roi' => $live_roi,
							'ytd_roi' => 0,
							'all_time_roi' => $all_time_roi,
							'fte_recovered_live' => $fully_loaded_employee_cost > 0 ? round(($live_roi) / $fully_loaded_employee_cost, 2) : 0,
							'fte_recovered_ytd' => 0,
							'fte_recovered_all_time' => $fully_loaded_employee_cost > 0 ? round(($all_time_roi) / $fully_loaded_employee_cost, 2) : 0,
							'expected_presenteeism_savings_live' => round($live_roi * ($presenteeism_savings_perc / 100), 2),
							'expected_presenteeism_savings_ytd' => 0,
							'expected_presenteeism_savings_all_time' => round($all_time_roi * ($presenteeism_savings_perc / 100), 2),
							'expected_absenteeism_savings_live' => round($live_roi * ($absenteeism_savings_perc / 100), 2),
							'expected_absenteeism_savings_ytd' => 0,
							'expected_absenteeism_savings_all_time' => round($all_time_roi * ($absenteeism_savings_perc / 100), 2),
							'loss_recovered_perc_live' => $baseline_loss_year > 0 ? round(($live_roi / $baseline_loss_year) * 100, 2) : 0,
							'roi_multiple_vs_kandor_cost_ytd' => $total_kandor_cost_ytd > 0 ? round(0 / $total_kandor_cost_ytd, 2) : 0,
							'remaining_risk' => round($wellbeing_linked_loss - 0, 2),
							'total_kandor_cost' => $total_kandor_cost,
							'total_kandor_cost_without_topup_assess_advocate' => 0,
							'wellbeing_linked_loss' => $wellbeing_linked_loss
						];
					}

				}
			}
		}
		return $all_calculation;
	}

}
