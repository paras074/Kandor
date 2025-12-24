<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ad_company;
use App\Models\Ad_category;
use App\Models\Value_user_level_perc;
use Validator;
use Mail;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User_wallet;
use App\Models\Wallet_history;
use App\Models\Questionnaire_submission;
use App\Models\Health_pillar;
use Carbon\Carbon;
use App\Traits\CommonTrait;

class CompanyController extends Controller
{
    use CommonTrait;

    public function index(){
        // dd(\Auth::guard('admin')->user()->hasRole('editor'));
        return view('admin.dashboard');
    }

    public function company_list(request $request){
        $companies = Ad_company::orderBy('created_at', 'asc')->get();
        if($companies->count()=='0'){
            $companies='';
        }
        return view('admin.sp.company_list',['companies'=>$companies]);
    }

    public function company_add(Request $request){
        if($_POST){
            try {
                $lat = null;
                $long = null;

                // ========== prepare calculator data: start ==========
                $ser_complete_data = '';
                $complete_data = [];
                $company_losses_data = [];
                $commercial_data = [];
                $roi_engine_settings_data = [];
                $stage_1_data = [];
                $stage_2_data = [];

                if(isset($request->stage_1_pillar_id) && count($request->stage_1_pillar_id) > 0){
                    foreach ($request->stage_1_pillar_id as $key => $pillar) {
                        $stage_1_data[] = [
                            'stage_1_pillar_id' => $pillar[0],
                            'stage_1_weighting_perc' => isset($request->stage_1_weighting_perc[$key][0]) ? $request->stage_1_weighting_perc[$key][0] : '',
                            'stage_1_total_roi_user_perc' => isset($request->stage_1_total_roi_user_perc[$key][0]) ? $request->stage_1_total_roi_user_perc[$key][0] : '',
                            'stage_1_value_user' => isset($request->stage_1_value_user[$key][0]) ? $request->stage_1_value_user[$key][0] : '',
                        ];
                    }
                }

                if(isset($request->stage_2_pillar_id) && count($request->stage_2_pillar_id) > 0){
                    foreach ($request->stage_2_pillar_id as $key => $pillar) {
                        $pillar_id = $pillar[0];
                        $weighting = isset($request->stage_2_weighting_perc[$key][0]) ? $request->stage_2_weighting_perc[$key][0] : null;
                        $levels = [];
                        if (isset($request->stage_2_pillar_id_with_level[$key])) {
                            foreach ($request->stage_2_pillar_id_with_level[$key] as $i => $p_id) {
                                $levels[] = [
                                    "pillar_id"       => $p_id,
                                    "level"           => $request->stage_2_pillar_id_level_with_level[$key][$i] ?? null,
                                    "value_user_perc" => $request->stage_2_value_user_perc_with_level[$key][$i] ?? null,
                                    "roi_user"        => $request->stage_2_roi_user_with_level[$key][$i] ?? null,
                                ];
                            }
                        }
                        $stage_2_data[] = [
                            "stage_2_pillar_id"    => $pillar_id,
                            "stage_2_weighting_perc" => $weighting,
                            "levels"               => $levels,
                        ];
                    }
                }
               
                $company_losses_data = [
                    'overhead_multiplier' => isset($request->overhead_multiplier) && $request->overhead_multiplier != '' ? $request->overhead_multiplier : '',
                    'headcount_total_employees' => isset($request->headcount_total_employees) && $request->headcount_total_employees != '' ? $request->headcount_total_employees : '',
                    'average_salary' => isset($request->average_salary) && $request->average_salary != '' ? $request->average_salary : '',
                    'fully_loaded_employee_cost' => isset($request->fully_loaded_employee_cost) && $request->fully_loaded_employee_cost != '' ? $request->fully_loaded_employee_cost : '',
                    'annual_turnover_rate_perc' => isset($request->annual_turnover_rate_perc) && $request->annual_turnover_rate_perc != '' ? $request->annual_turnover_rate_perc : '',
                    'replacement_cost_perc_of_salary' => isset($request->replacement_cost_perc_of_salary) && $request->replacement_cost_perc_of_salary != '' ? $request->replacement_cost_perc_of_salary : '',
                    'average_sick_days_employee_year' => isset($request->average_sick_days_employee_year) && $request->average_sick_days_employee_year != '' ? $request->average_sick_days_employee_year : '',
                    'presenteeism_perc' => isset($request->presenteeism_perc) && $request->presenteeism_perc != '' ? $request->presenteeism_perc : '',
                    'working_days_year' => isset($request->working_days_year) && $request->working_days_year != '' ? $request->working_days_year : '',
                    'turnover_wellbeing_linked_perc' => isset($request->turnover_wellbeing_linked_perc) && $request->turnover_wellbeing_linked_perc != '' ? $request->turnover_wellbeing_linked_perc : '',
                    'absenteeism_wellbeing_linked_perc' => isset($request->absenteeism_wellbeing_linked_perc) && $request->absenteeism_wellbeing_linked_perc != '' ? $request->absenteeism_wellbeing_linked_perc : '',
                    'presenteeism_wellbeing_linked_perc' => isset($request->presenteeism_wellbeing_linked_perc) && $request->presenteeism_wellbeing_linked_perc != '' ? $request->presenteeism_wellbeing_linked_perc : '',
                    'turnover_cost' => isset($request->turnover_cost) && $request->turnover_cost != '' ? $request->turnover_cost : '',
                    'absenteeism_cost' => isset($request->absenteeism_cost) && $request->absenteeism_cost != '' ? $request->absenteeism_cost : '',
                    'presenteeism_cost' => isset($request->presenteeism_cost) && $request->presenteeism_cost != '' ? $request->presenteeism_cost : '',
                    'total_annual_loss' => isset($request->total_annual_loss) && $request->total_annual_loss != '' ? $request->total_annual_loss : '',
                    'wellbeing_turnover_cost' => isset($request->wellbeing_turnover_cost) && $request->wellbeing_turnover_cost != '' ? $request->wellbeing_turnover_cost : '',
                    'wellbeing_absenteeism_cost' => isset($request->wellbeing_absenteeism_cost) && $request->wellbeing_absenteeism_cost != '' ? $request->wellbeing_absenteeism_cost : '',
                    'wellbeing_presenteeism_cost' => isset($request->wellbeing_presenteeism_cost) && $request->wellbeing_presenteeism_cost != '' ? $request->wellbeing_presenteeism_cost : '',
                    'wellbeing_linked_loss' => isset($request->wellbeing_linked_loss) && $request->wellbeing_linked_loss != '' ? $request->wellbeing_linked_loss : '',
                ];

                $commercial_data = [
                    'assess_licences'=>isset($request->assess_licences) && $request->assess_licences != '' ? $request->assess_licences : '',
                    'price_license_year_assess'=>isset($request->price_license_year_assess) && $request->price_license_year_assess != '' ? $request->price_license_year_assess : '',
                    'assess_revenue'=>isset($request->assess_revenue) && $request->assess_revenue != '' ? $request->assess_revenue : '',
                    'advocate_licences'=>isset($request->advocate_licences) && $request->advocate_licences != '' ? $request->advocate_licences : '',
                    'price_license_year_advocate'=>isset($request->price_license_year_advocate) && $request->price_license_year_advocate != '' ? $request->price_license_year_advocate : '',
                    'advocate_revenue'=>isset($request->advocate_revenue) && $request->advocate_revenue != '' ? $request->advocate_revenue : '',
                    'top_up_date'=>isset($request->top_up_date) && count($request->top_up_date) > 0 ? $request->top_up_date : [],
                    'top_up_description'=>isset($request->top_up_description) && count($request->top_up_description) > 0 ? $request->top_up_description : [],
                    'top_up_amount'=>isset($request->top_up_amount) && count($request->top_up_amount) > 0 ? $request->top_up_amount : [],
                ];

                $roi_engine_settings_data = [
                    'presenteeism_savings_perc'=>isset($request->presenteeism_savings_perc) && $request->presenteeism_savings_perc != '' ? $request->presenteeism_savings_perc : '',
                    'absenteeism_savings_perc'=>isset($request->absenteeism_savings_perc) && $request->absenteeism_savings_perc != '' ? $request->absenteeism_savings_perc : '',
                    'total_loss_employee'=>isset($request->total_loss_employee) && $request->total_loss_employee != '' ? $request->total_loss_employee : '',
                    'total_loss_employee_perc'=>isset($request->total_loss_employee_perc) && $request->total_loss_employee_perc != '' ? $request->total_loss_employee_perc : '',
                    'stage_1_loss'=>isset($request->stage_1_loss) && $request->stage_1_loss != '' ? $request->stage_1_loss : '',
                    'stage_1_loss_perc'=>isset($request->stage_1_loss_perc) && $request->stage_1_loss_perc != '' ? $request->stage_1_loss_perc : '',
                    'absenteeism_loss_perc'=>isset($request->absenteeism_loss_perc) && $request->absenteeism_loss_perc != '' ? $request->absenteeism_loss_perc : '',
                    'turnover_loss_perc'=>isset($request->turnover_loss_perc) && $request->turnover_loss_perc != '' ? $request->turnover_loss_perc : '',
                    'stage_2_loss'=>isset($request->stage_2_loss) && $request->stage_2_loss != '' ? $request->stage_2_loss : '',
                    'stage_2_loss_perc'=>isset($request->stage_2_loss_perc) && $request->stage_2_loss_perc != '' ? $request->stage_2_loss_perc : '',
                    'stage_1_plus_stage_2'=>isset($request->stage_1_plus_stage_2) && $request->stage_1_plus_stage_2 != '' ? $request->stage_1_plus_stage_2 : '',
                    'stage_1_plus_stage_2_difference'=>isset($request->stage_1_plus_stage_2_difference) && $request->stage_1_plus_stage_2_difference != '' ? $request->stage_1_plus_stage_2_difference : '',
                    'stage_1_data'=>$stage_1_data,
                    'stage_2_data'=>$stage_2_data
                ];

                $complete_data = [
                    'company_losses_data' => $company_losses_data,
                    'commercial_data' => $commercial_data,
                    'roi_engine_settings_data' => $roi_engine_settings_data
                ];

                $ser_complete_data = serialize($complete_data);
                // ========== prepare calculator data: end ==========


                if(isset($_POST['selected_categories'])){
                    $selected__categories = implode(',', $request->input(['selected_categories']));
                }else{  
                    $selected__categories = null;
                }
                $companyId = \DB::table('ad_companies')->insertGetId([   
                    'companyname' => $request->input('companyname'),
                    'companyslug' => str_replace(' ', '', strtolower($request->input(['companyname']))),
                    'company_credit_amount' => $request->input('company_credit_amount'),
                    'tier' => $request->input('tier'),
                    'company_credit_type' => $request->input('company_credit_type'),
                    'company_email_domain' => $request->input('company_email_domain'),
                    'industry_sector' => $request->input('industry_sector'),
                    'start_date' => $request->input('start_date'),
                    'duration' => $request->input('duration'),
                    'end_date' => $request->input('end_date'),
                    'complete_data' => $ser_complete_data,
                    'service_category' => $selected__categories
                ]);
                if ($request->has('postcode') && !is_null($request->input('postcode'))) {
                    $officeData = [];
                    foreach ($request->input('postcode') as $key => $postcode) {
                        if (!is_null($postcode)) {
                            $postcode_full = $postcode;
                            $postcode = str_replace(' ', '', $postcode);
                            $url = "https://maps.googleapis.com/maps/api/geocode/json?address=$postcode&key=".env('GOOGLE_COMMON_API_KEY');
                            $resp = json_decode( file_get_contents( $url ), true );
                            $lat = $resp['results'][0]['geometry']['location']['lat'] ?? null;
                            $long = $resp['results'][0]['geometry']['location']['lng'] ?? null; 
                            $officeData[] = [
                                'company_id' => $companyId,
                                'postcode_full' => $postcode_full,
                                'postcode' => $postcode,
                                'latitude' =>  $lat,
                                'longitude' => $long,
                                'service_distance' => $request->input('service_distance')[$key],
                            ];
                        }
                    }
                    \DB::table('company_office')->insert($officeData);
                }
                return redirect('/admin/company_list')->with('success', 'Company added successfully.');
            } catch (\Exception $e) {
                return "Error: " . $e->getMessage();
            }


        }

        $all_cat = Ad_category::get();
        $health_pillar = Health_pillar::OrderBy('order_by', 'asc')->get();
        $value_user_level_perc = Value_user_level_perc::get();
        return view('admin.sp.company_add', ['all_cat'=>$all_cat, 'health_pillar'=>$health_pillar, 'value_user_level_perc'=>$value_user_level_perc]);

    }

    public function company_edit(Request $request){
        if($_POST){
            $lat = null;
            $long = null;

            // ========== prepare calculator data: start ==========
            $ser_complete_data = '';
            $complete_data = [];
            $company_losses_data = [];
            $commercial_data = [];
            $roi_engine_settings_data = [];
            $stage_1_data = [];
            $stage_2_data = [];

            if(isset($request->stage_1_pillar_id) && count($request->stage_1_pillar_id) > 0){
                foreach ($request->stage_1_pillar_id as $key => $pillar) {
                    $stage_1_data[] = [
                        'stage_1_pillar_id' => $pillar[0],
                        'stage_1_weighting_perc' => isset($request->stage_1_weighting_perc[$key][0]) ? $request->stage_1_weighting_perc[$key][0] : '',
                        'stage_1_total_roi_user_perc' => isset($request->stage_1_total_roi_user_perc[$key][0]) ? $request->stage_1_total_roi_user_perc[$key][0] : '',
                        'stage_1_value_user' => isset($request->stage_1_value_user[$key][0]) ? $request->stage_1_value_user[$key][0] : '',
                    ];
                }
            }

            if(isset($request->stage_2_pillar_id) && count($request->stage_2_pillar_id) > 0){
                foreach ($request->stage_2_pillar_id as $key => $pillar) {
                    $pillar_id = $pillar[0];
                    $weighting = isset($request->stage_2_weighting_perc[$key][0]) ? $request->stage_2_weighting_perc[$key][0] : null;
                    $levels = [];
                    if (isset($request->stage_2_pillar_id_with_level[$key])) {
                        foreach ($request->stage_2_pillar_id_with_level[$key] as $i => $p_id) {
                            $levels[] = [
                                "pillar_id"       => $p_id,
                                "level"           => $request->stage_2_pillar_id_level_with_level[$key][$i] ?? null,
                                "value_user_perc" => $request->stage_2_value_user_perc_with_level[$key][$i] ?? null,
                                "roi_user"        => $request->stage_2_roi_user_with_level[$key][$i] ?? null,
                            ];
                        }
                    }
                    $stage_2_data[] = [
                        "stage_2_pillar_id"    => $pillar_id,
                        "stage_2_weighting_perc" => $weighting,
                        "levels"               => $levels,
                    ];
                }
            }
            
            $company_losses_data = [
                'overhead_multiplier' => isset($request->overhead_multiplier) && $request->overhead_multiplier != '' ? $request->overhead_multiplier : '',
                'headcount_total_employees' => isset($request->headcount_total_employees) && $request->headcount_total_employees != '' ? $request->headcount_total_employees : '',
                'average_salary' => isset($request->average_salary) && $request->average_salary != '' ? $request->average_salary : '',
                'fully_loaded_employee_cost' => isset($request->fully_loaded_employee_cost) && $request->fully_loaded_employee_cost != '' ? $request->fully_loaded_employee_cost : '',
                'annual_turnover_rate_perc' => isset($request->annual_turnover_rate_perc) && $request->annual_turnover_rate_perc != '' ? $request->annual_turnover_rate_perc : '',
                'replacement_cost_perc_of_salary' => isset($request->replacement_cost_perc_of_salary) && $request->replacement_cost_perc_of_salary != '' ? $request->replacement_cost_perc_of_salary : '',
                'average_sick_days_employee_year' => isset($request->average_sick_days_employee_year) && $request->average_sick_days_employee_year != '' ? $request->average_sick_days_employee_year : '',
                'presenteeism_perc' => isset($request->presenteeism_perc) && $request->presenteeism_perc != '' ? $request->presenteeism_perc : '',
                'working_days_year' => isset($request->working_days_year) && $request->working_days_year != '' ? $request->working_days_year : '',
                'turnover_wellbeing_linked_perc' => isset($request->turnover_wellbeing_linked_perc) && $request->turnover_wellbeing_linked_perc != '' ? $request->turnover_wellbeing_linked_perc : '',
                'absenteeism_wellbeing_linked_perc' => isset($request->absenteeism_wellbeing_linked_perc) && $request->absenteeism_wellbeing_linked_perc != '' ? $request->absenteeism_wellbeing_linked_perc : '',
                'presenteeism_wellbeing_linked_perc' => isset($request->presenteeism_wellbeing_linked_perc) && $request->presenteeism_wellbeing_linked_perc != '' ? $request->presenteeism_wellbeing_linked_perc : '',
                'turnover_cost' => isset($request->turnover_cost) && $request->turnover_cost != '' ? $request->turnover_cost : '',
                'absenteeism_cost' => isset($request->absenteeism_cost) && $request->absenteeism_cost != '' ? $request->absenteeism_cost : '',
                'presenteeism_cost' => isset($request->presenteeism_cost) && $request->presenteeism_cost != '' ? $request->presenteeism_cost : '',
                'total_annual_loss' => isset($request->total_annual_loss) && $request->total_annual_loss != '' ? $request->total_annual_loss : '',
                'wellbeing_turnover_cost' => isset($request->wellbeing_turnover_cost) && $request->wellbeing_turnover_cost != '' ? $request->wellbeing_turnover_cost : '',
                'wellbeing_absenteeism_cost' => isset($request->wellbeing_absenteeism_cost) && $request->wellbeing_absenteeism_cost != '' ? $request->wellbeing_absenteeism_cost : '',
                'wellbeing_presenteeism_cost' => isset($request->wellbeing_presenteeism_cost) && $request->wellbeing_presenteeism_cost != '' ? $request->wellbeing_presenteeism_cost : '',
                'wellbeing_linked_loss' => isset($request->wellbeing_linked_loss) && $request->wellbeing_linked_loss != '' ? $request->wellbeing_linked_loss : '',
            ];

            $commercial_data = [
                'assess_licences'=>isset($request->assess_licences) && $request->assess_licences != '' ? $request->assess_licences : '',
                'price_license_year_assess'=>isset($request->price_license_year_assess) && $request->price_license_year_assess != '' ? $request->price_license_year_assess : '',
                'assess_revenue'=>isset($request->assess_revenue) && $request->assess_revenue != '' ? $request->assess_revenue : '',
                'advocate_licences'=>isset($request->advocate_licences) && $request->advocate_licences != '' ? $request->advocate_licences : '',
                'price_license_year_advocate'=>isset($request->price_license_year_advocate) && $request->price_license_year_advocate != '' ? $request->price_license_year_advocate : '',
                'advocate_revenue'=>isset($request->advocate_revenue) && $request->advocate_revenue != '' ? $request->advocate_revenue : '',
                'top_up_date'=>isset($request->top_up_date) && count($request->top_up_date) > 0 ? $request->top_up_date : [],
                'top_up_description'=>isset($request->top_up_description) && count($request->top_up_description) > 0 ? $request->top_up_description : [],
                'top_up_amount'=>isset($request->top_up_amount) && count($request->top_up_amount) > 0 ? $request->top_up_amount : [],
            ];

            $roi_engine_settings_data = [
                'presenteeism_savings_perc'=>isset($request->presenteeism_savings_perc) && $request->presenteeism_savings_perc != '' ? $request->presenteeism_savings_perc : '',
                'absenteeism_savings_perc'=>isset($request->absenteeism_savings_perc) && $request->absenteeism_savings_perc != '' ? $request->absenteeism_savings_perc : '',
                'total_loss_employee'=>isset($request->total_loss_employee) && $request->total_loss_employee != '' ? $request->total_loss_employee : '',
                'total_loss_employee_perc'=>isset($request->total_loss_employee_perc) && $request->total_loss_employee_perc != '' ? $request->total_loss_employee_perc : '',
                'stage_1_loss'=>isset($request->stage_1_loss) && $request->stage_1_loss != '' ? $request->stage_1_loss : '',
                'stage_1_loss_perc'=>isset($request->stage_1_loss_perc) && $request->stage_1_loss_perc != '' ? $request->stage_1_loss_perc : '',
                'absenteeism_loss_perc'=>isset($request->absenteeism_loss_perc) && $request->absenteeism_loss_perc != '' ? $request->absenteeism_loss_perc : '',
                'turnover_loss_perc'=>isset($request->turnover_loss_perc) && $request->turnover_loss_perc != '' ? $request->turnover_loss_perc : '',
                'stage_2_loss'=>isset($request->stage_2_loss) && $request->stage_2_loss != '' ? $request->stage_2_loss : '',
                'stage_2_loss_perc'=>isset($request->stage_2_loss_perc) && $request->stage_2_loss_perc != '' ? $request->stage_2_loss_perc : '',
                'stage_1_plus_stage_2'=>isset($request->stage_1_plus_stage_2) && $request->stage_1_plus_stage_2 != '' ? $request->stage_1_plus_stage_2 : '',
                'stage_1_plus_stage_2_difference'=>isset($request->stage_1_plus_stage_2_difference) && $request->stage_1_plus_stage_2_difference != '' ? $request->stage_1_plus_stage_2_difference : '',
                'stage_1_data'=>$stage_1_data,
                'stage_2_data'=>$stage_2_data
            ];

            $complete_data = [
                'company_losses_data' => $company_losses_data,
                'commercial_data' => $commercial_data,
                'roi_engine_settings_data' => $roi_engine_settings_data
            ];

            $ser_complete_data = serialize($complete_data);
            // ========== prepare calculator data: end ==========

            if(isset($_POST['selected_categories'])){
                $selected__categories = implode(',', $_POST['selected_categories']);
            }else{  
                $selected__categories = null;
            }
            Ad_company::where('id',$request->id )->update([
                'companyname' => $request->companyname, 
                // 'companyslug' => str_replace(' ', '', strtolower($request->companyname)),
                // 'company_email_domain' => $request->company_email_domain,
                // 'password' => $request->password,
                'company_credit_amount' => $request->company_credit_amount,
                'tier' => $request->tier,
                'company_credit_type' => $request->company_credit_type, 
                'service_category' => $selected__categories,
                'industry_sector' => $request->industry_sector,
                'start_date' => $request->start_date,
                'duration' => $request->duration,
                'end_date' => $request->end_date,
                'complete_data' => $ser_complete_data,
            ]);  
            \DB::table('company_office')->where('company_id', $request->id)->delete();
            if ($request->has('postcode') && !is_null($request->input('postcode'))) {
                $officeData = [];
                foreach ($request->input('postcode') as $key => $postcode) {
                    if (!is_null($postcode)) {
                        $postcode_full = $postcode;
                        $postcode = str_replace(' ', '', $postcode);
                        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=$postcode&key=".env('GOOGLE_COMMON_API_KEY');
                        $resp = json_decode( file_get_contents( $url ), true );
                        $lat = $resp['results'][0]['geometry']['location']['lat'] ?? null;
                        $long = $resp['results'][0]['geometry']['location']['lng'] ?? null; 
                        $officeData[] = [
                            'company_id' => $request->id,
                            'postcode_full' => $postcode_full,
                            'postcode' => $postcode,
                            'latitude' =>  $lat,
                            'longitude' => $long,
                            'service_distance' => $request->input('service_distance')[$key],
                        ];
                    }
                }
                \DB::table('company_office')->insert($officeData);
            }

            return redirect('/admin/company_list')->with('success', 'Company Edit successfully.'); 
        }


        $companies = Ad_company::select('*')->where('id',$request->id)->first();
        $offices = \DB::table('company_office')->where('company_id',$request->id)->get();
        $all_cat = Ad_category::get();
        $health_pillar = Health_pillar::OrderBy('order_by', 'asc')->get();
        $value_user_level_perc = Value_user_level_perc::get();

        $complete_data = [];
        if($companies){
            $complete_data = unserialize($companies->complete_data);
        }

        $get_calculation = $this->roi_calculator($request->id);

        return view('admin.sp.company_edit',['companies'=>$companies, 'offices'=>$offices, 'all_cat'=>$all_cat, 'health_pillar'=>$health_pillar, 'value_user_level_perc', $value_user_level_perc, 'complete_data'=>$complete_data, 'get_calculation'=>$get_calculation ]);
    }

    public function show_live_roi(Request $request, $id){
        $get_calculation = $this->roi_calculator($id);
        return view('admin.sp.show-live-roi', compact('get_calculation'));
    }

    public function make_company_admin(Request $request, $id){
        if($id){
            $get_user = User::where('id', $id)->first();
            if($get_user){
                User::where('id', $id)->update(['is_company_admin'=>1]);
                return redirect()->back()->with('success', 'Assigned Company Admin Successfully!'); 
            }else{
                return redirect()->back()->with('error', 'User Not Found!'); 
            }
        }else{
            return redirect()->back()->with('error', 'User Not Found!'); 
        }
    }

    public function remove_admin_role(Request $request, $id){
        if($id){
            $get_user = User::where('id', $id)->first();
            if($get_user){
                User::where('id', $id)->update(['is_company_admin'=>0]);
                return redirect()->back()->with('success', 'Removed Company Admin Role Successfully!'); 
            }else{
                return redirect()->back()->with('error', 'User Not Found!'); 
            }
        }else{
            return redirect()->back()->with('error', 'User Not Found!'); 
        }
    }

    public function company_delete(Request $request){       
        Ad_company::where('id',$request->id )->delete();  
        return redirect('/admin/company_list')->with('success', 'Company Deleted successfully.'); 
    }

    public function company_users(Request $request){       
        $company = Ad_company::where('id',$request->id )->first(); 
        $users = User::where('roles', 'guest')->where('companyreferrel','=', $company->companyslug)->orderBy('created_at', 'asc')->get();
        return view('admin.sp.companyUserslist',['users'=>$users,'company'=>$company]);
    }
    
    public function company_login(Request $request){       
		if(isset($_POST['company_name'])){
			$company_name = $_POST['company_name'] ?? '';
			$password = $_POST['password'] ?? '';
			if($company_name && $password){
				$companies = Ad_company::select('*')->where('companyslug',$company_name )->where('password',$password )->get();
				if(count($companies) > 0){
					session(['have_company_password' => $company_name]);
					return redirect(url('admin/companey_credit_details?comp=' . $company_name));
				}else{
					return redirect()->back()->with('error', 'Wrong Password'); 
				}
			}else{
				return redirect()->back()->with('error', 'Wrong Password'); 
			}
		}
    }

    // actual company report controller ===================
    public function companey_credit_details(Request $request){       


        // ====================================================================================
        // ================================= new code start ===================================
        // ====================================================================================
        
        $company_slug = $request->comp;

        if(isset($company_slug) && $company_slug){
            $get_company = Ad_company::select('*')->where( 'companyslug', $company_slug )->get();
            if(count($get_company) == 0){
                return redirect()->back()->with('error', 'Something went wrong!'); 
            }
        }else{
            return redirect()->back()->with('error', 'Something went wrong!'); 
        }

        $companies = Ad_company::select('*')->where( 'companyslug', $company_slug )->get();
        

        // ============ current_month start =====================

        $date = date("Y-m-d H:i:s");
        if(isset($_GET['month']) && $_GET['month']){
            $date = urldecode($_GET['month']);
        }else{
            $date = date("Y-m-d H:i:s");
        }

        $date_carbon = Carbon::parse($date);
        $current_month = $date_carbon->format('F');


        $month_start = $date_carbon->copy()->startOfMonth();
        $month_end = $date_carbon->copy()->endOfMonth();
        // ============ current_month end =====================

        $company_customers = User::where('companyreferrel', $company_slug)->get();

        // =========== Questionnaire Submission start ===================
        $company_user_questionnaire_submission = [];
        $total_final_score = '';
        $questionnaire_submission_data_final = [];
        $total_user_who_submit = '';
        $pillar_totals = [];
        $average_pillars = [];
        if ($company_customers->isNotEmpty()) {
            $company_user_questionnaire_submission = Questionnaire_submission::whereIn('user_id', $company_customers->pluck('id'))->where('is_submitted', 1)->where('month', $current_month)->orderBy('id', 'desc')->get()->toArray();
            $total_final_score = Questionnaire_submission::whereIn('user_id', $company_customers->pluck('id'))->where('is_submitted', 1)->where('month', $current_month)->sum('final_score');
            $total_user_who_submit = count($company_user_questionnaire_submission);

            $pillar_totals = [];
            $average_pillars = [];

            foreach ($company_user_questionnaire_submission as $submission) {
                $pillar_data = unserialize($submission['pillar_data']);
                foreach ($pillar_data as $pillar) {
                    $pillar_id = $pillar['pillar_id'];
                    $total_point = $pillar['total_point'];

                    if (!isset($pillar_totals[$pillar_id])) {
                        $pillar_totals[$pillar_id] = 0;
                    }
                    $pillar_totals[$pillar_id] += $total_point;
                }
            }

            foreach ($pillar_totals as $pillar_id => $pillar_total) {
                $pillar_id_sum_divisible_5 = $pillar_total / 5;
                $average_score = $pillar_id_sum_divisible_5 / $total_user_who_submit;
                $pillar = Health_pillar::find($pillar_id);
                $average_pillars[] = [
                    'pillar_id' => $pillar_id,
                    'pillar_name' => $pillar ? $pillar->name : 'Unknown Pillar',
                    'average_score' => $average_score
                ];
            }

            if(isset($total_final_score) && $total_final_score > 0){
                $questionnaire_submission_data_final = [
                    'total_user_who_submit' => $total_user_who_submit,
                    'average_final_score' => $total_final_score / $total_user_who_submit,
                    'average_pillar_score' => $average_pillars,
                ];
            }
        }

        // =========== Questionnaire Submission end ===================

        $company_customers_ids = [];
        $company_customers_ids_only = [];
        foreach($company_customers as $cc){
            $company_customers_ids[] = [
                'id' => $cc->id,	
                'name' => $cc->firstname . ' ' . $cc->lastname,	
                'email' => $cc->email,	
            ];
        }
        foreach($company_customers as $cc){
            $company_customers_ids_only[] = $cc->id;
        }
        
        $all_bookings = \DB::table('booking_table')
            ->leftJoin('user_wallet_history', 'booking_table.order_id', '=', 'user_wallet_history.id')
            ->where('user_wallet_history.is_cancelled', 0)
            ->whereIn('booking_table.user_id', $company_customers_ids_only)
            ->whereBetween('booking_table.booking_date', [$month_start->format('Y-m-d'), $month_end->format('Y-m-d')])
            ->get();

        // =========== Unique Users start ===================
        // $new_user = User::where('companyreferrel', $company_slug)->whereBetween('created_at', [$month_start, $month_end])->count();
        $new_user = User::where('companyreferrel', $company_slug)->where('created_at', '<=', $month_end)->count();
        $total_user = User::where('companyreferrel', $company_slug)->where('created_at', '<=', $month_end)->count();
        // =========== Unique Users end ===================


        // =========== Wellness Allowance start ===================
        $wellness_allowance = '';if(count($companies) > 0){$wellness_allowance = $companies[0]->company_credit_amount;}
        // =========== Wellness Allowance end ===================

        // =========== Total Budget start ===================
        $total_budget = $total_user * $wellness_allowance;
        // =========== Total Budget end ===================


        // =========== Total Spend start ===================
        $total_spend = \DB::table('booking_table')
            ->leftJoin('user_wallet_history', 'booking_table.order_id', '=', 'user_wallet_history.id')
            ->where('user_wallet_history.paid_from_wallet', '>' ,0)
            ->whereIn('booking_table.user_id', $company_customers_ids_only)
            ->where('user_wallet_history.is_cancelled', 0)
            ->whereBetween('booking_table.booking_date', [date("Y-m-d", strtotime($month_start)), date("Y-m-d", strtotime($month_end))])
            ->sum('price');
        // =========== Total Spend end ===================


        // =========== engagement_rate_data start ===================
        $total_no_of_users = User::where('companyreferrel', $company_slug)->where('created_at', '<', $month_end)->get();
        $all_bookings_with_unique_user = \DB::table('booking_table')
            ->leftJoin('user_wallet_history', 'booking_table.order_id', '=', 'user_wallet_history.id')
            ->whereIn('booking_table.user_id', $company_customers_ids_only)
            ->where('user_wallet_history.is_cancelled', 0)
            ->whereBetween('booking_table.booking_date', [$month_start->format('Y-m-d'), $month_end->format('Y-m-d')])
            ->groupBy('booking_table.user_id')
            ->get();

        $total_users_count = count($total_no_of_users);
        if ($total_users_count > 0) {
            $engagement_rate = count($all_bookings_with_unique_user) / $total_users_count * 100;
            $engagement_rate = round($engagement_rate, 2);
        } else {
            $engagement_rate = 0;
        }

        // $engagement_rate = count($all_bookings_with_unique_user) / count($total_no_of_users) * 100;
        // $engagement_rate = round($engagement_rate, 2);
        
        // =========== engagement_rate_data end ===================


        // =========== bookings_by_date data start ===================
        function calculatePercentage($bookings, $total_bookings) {
            if ($total_bookings == 0) {return 0;}
            return (count($bookings) / $total_bookings) * 100;
        }
        function filterBookingsByDateRange($bookings, $startDay, $endDay) {
            return $bookings->filter(function ($booking) use ($startDay, $endDay) {
                $bookingDay = date('d', strtotime($booking->booking_date));
                return $bookingDay >= $startDay && $bookingDay <= $endDay;
            });
        }
        $total_bookings = count($all_bookings);
        $percentage_1_to_10 = calculatePercentage(filterBookingsByDateRange($all_bookings, 1, 10), $total_bookings);
        $percentage_11_to_20 = calculatePercentage(filterBookingsByDateRange($all_bookings, 11, 20), $total_bookings);
        $percentage_21_to_monthend = calculatePercentage(filterBookingsByDateRange($all_bookings, 21, cal_days_in_month(CAL_GREGORIAN, date('m'), date('Y'))), $total_bookings);
        $bookings_by_date = [
            'percentage_1_to_10' => round($percentage_1_to_10, 2),
            'percentage_11_to_20' => round($percentage_11_to_20, 2),
            'percentage_21_to_monthend' => round($percentage_21_to_monthend, 2),
        ];
        // =========== bookings_by_date data end ===================


        // =========== map data start ===================
        $map_current_month = [];
        foreach ($all_bookings as $bbb1) {
            $partner_lat_long = User::select(\DB::raw("CONCAT('[', latitude, ', ', longitude, ']') AS lat_long"))->where('users.id', $bbb1->profile_id)->first()->lat_long;
            $map_current_month[] = ['latlong' => $partner_lat_long];
        }
        // =========== map data end ===================


        // =========== Order by Category start ===========
        $company_cat_comma_sap = Ad_company::where('companyslug', $company_slug)->first();
        $company_cat_comma_sap_exp = [];
        if($company_cat_comma_sap){
            $company_cat_comma_sap_exp = explode(',', $company_cat_comma_sap->service_category);
        }
        
        $category_info = [];
        foreach ($company_cat_comma_sap_exp as $category_id) {
            $category_info[$category_id] = [
                'count' => 0,
                'name' => \DB::table('ad_categories')->where('id', $category_id)->value('category_name')
            ];
        }
        
        foreach ($all_bookings as $booking) {
            $b_profile = \DB::table('business_profiles')->where('user_id', $booking->profile_id)->first();
            $cat_id = '';
            if ($b_profile && !empty($b_profile->service_categories)) {
                $uns_service_categories = unserialize($b_profile->service_categories);
                foreach ($uns_service_categories as $service) {
                    if ($service['name'] == $booking->service_name) {
                        $cat_id = $service['service__cat'];
                        break;
                    }
                }
            }
        
            if ($cat_id && isset($category_info[$cat_id])) {
                $category_info[$cat_id]['count']++;
            }
        }
        
        $total_category_count = array_sum(array_column($category_info, 'count'));

        foreach ($category_info as $category_id => $info) {
            if ($total_category_count > 0) {
                $category_info[$category_id]['percentage'] = round(($info['count'] / $total_category_count) * 100, 2);
            } else {
                $category_info[$category_id]['percentage'] = 0;
            }
        }
        
        $order_by_category = $category_info;
        // =========== Order by Category end ===========


        // ========== top overall service start ===========
        $company_cat_comma_sap = Ad_company::where('companyslug', $company_slug)->first();
        $company_cat_comma_sap_exp = [];
        if ($company_cat_comma_sap) {
            $company_cat_comma_sap_exp = explode(',', $company_cat_comma_sap->service_category);
        }

        $category_info = [];
        foreach ($company_cat_comma_sap_exp as $category_id) {
            $category_info[$category_id] = [
                'count' => 0,
                'name' => \DB::table('ad_categories')->where('id', $category_id)->value('category_name')
            ];
        }

        $services_info = [];
        foreach ($all_bookings as $booking) {
            $b_profile = \DB::table('business_profiles')->where('user_id', $booking->profile_id)->first();
            $service_id = '';
            $cat_id = '';

            if ($b_profile && !empty($b_profile->service_categories)) {
                $uns_service_categories = unserialize($b_profile->service_categories);
                foreach ($uns_service_categories as $service) {
                    if ($service['name'] == $booking->service_name) {
                        $service_id = $service['service__ser'];
                        $cat_id = $service['service__cat'];
                        break;
                    }
                }
            }

            if ($cat_id && isset($category_info[$cat_id])) {
                $category_info[$cat_id]['count']++;
            }

            if ($service_id) {
                if (array_key_exists($service_id, $services_info)) {
                    $services_info[$service_id]['count']++;
                } else {
                    $services_info[$service_id] = [
                        'count' => 1,
                        'service_name' => \DB::table('ad_services')->where('id', $service_id)->value('service_name'),
                        'category_name' => \DB::table('ad_categories')->where('id', $cat_id)->value('category_name')
                    ];
                }
            }
        }

        $total_category_count = array_sum(array_column($category_info, 'count'));
        $total_service_count = array_sum(array_column($services_info, 'count'));

        foreach ($category_info as $category_id => $info) {
            if ($total_category_count > 0) {
                $category_info[$category_id]['percentage'] = ($info['count'] / $total_category_count) * 100;
            } else {
                $category_info[$category_id]['percentage'] = 0;
            }
        }

        foreach ($services_info as $service_id => $info) {
            if ($total_service_count > 0) {
                $services_info[$service_id]['percentage'] = ($info['count'] / $total_service_count) * 100;
            } else {
                $services_info[$service_id]['percentage'] = 0;
            }
        }

        $services_info = collect($services_info)->sortByDesc('count')->take(10);
        $order_by_category = $category_info;
        $top_services_overall = $services_info->values()->toArray();
        // ========== top overall service end ===========


        // ========== employee funded service start ===========
        $all_bookings_by_card = \DB::table('booking_table')
            ->leftJoin('user_wallet_history', 'booking_table.order_id', '=', 'user_wallet_history.id')
            ->where('user_wallet_history.is_cancelled', 0)
            ->where('user_wallet_history.is_wallet', 0)
            ->whereIn('booking_table.user_id', $company_customers_ids_only)
            ->whereBetween('booking_table.booking_date', [$month_start->format('Y-m-d'), $month_end->format('Y-m-d')])
            ->get();

        $company_cat_comma_sap = Ad_company::where('companyslug', $company_slug)->first();
        $company_cat_comma_sap_exp = [];
        if ($company_cat_comma_sap) {
            $company_cat_comma_sap_exp = explode(',', $company_cat_comma_sap->service_category);
        }

        $category_info_by_card = [];
        foreach ($company_cat_comma_sap_exp as $category_id) {
            $category_info_by_card[$category_id] = [
                'count' => 0,
                'name' => \DB::table('ad_categories')->where('id', $category_id)->value('category_name')
            ];
        }

        $services_info_by_card = [];

        foreach ($all_bookings_by_card as $booking) {
            $b_profile = \DB::table('business_profiles')->where('user_id', $booking->profile_id)->first();
            $service_id = '';
            $cat_id = '';

            if ($b_profile && !empty($b_profile->service_categories)) {
                $uns_service_categories = unserialize($b_profile->service_categories);
                foreach ($uns_service_categories as $service) {
                    if ($service['name'] == $booking->service_name) {
                        $service_id = $service['service__ser'];
                        $cat_id = $service['service__cat'];
                        break;
                    }
                }
            }

            if ($cat_id && isset($category_info_by_card[$cat_id])) {
                $category_info_by_card[$cat_id]['count']++;
            }

            if ($service_id) {
                if (array_key_exists($service_id, $services_info_by_card)) {
                    $services_info_by_card[$service_id]['count']++;
                } else {
                    $services_info_by_card[$service_id] = [
                        'count' => 1,
                        'service_name' => \DB::table('ad_services')->where('id', $service_id)->value('service_name'),
                        'category_name' => \DB::table('ad_categories')->where('id', $cat_id)->value('category_name')
                    ];
                }
            }
        }

        $total_category_count_by_card = array_sum(array_column($category_info_by_card, 'count'));
        $total_service_count_by_card = array_sum(array_column($services_info_by_card, 'count'));

        foreach ($category_info_by_card as $category_id => $info) {
            if ($total_category_count_by_card > 0) {
                $category_info_by_card[$category_id]['percentage'] = ($info['count'] / $total_category_count_by_card) * 100;
            } else {
                $category_info_by_card[$category_id]['percentage'] = 0;
            }
        }

        foreach ($services_info_by_card as $service_id => $info) {
            if ($total_service_count_by_card > 0) {
                $services_info_by_card[$service_id]['percentage'] = ($info['count'] / $total_service_count_by_card) * 100;
            } else {
                $services_info_by_card[$service_id]['percentage'] = 0;
            }
        }

        $services_info_by_card = collect($services_info_by_card)->sortByDesc('count')->take(10);

        $order_by_category_by_card = $category_info_by_card;
        $emp_funded_service = $services_info_by_card->values()->toArray();
        // ============ employee funded end ==============

        
        return view('admin.sp.company_report', ['companies' => $companies , 'comp' => $company_slug, 'all_bookings' => $all_bookings , 'new_user' => $new_user, 'wellness_allowance' => $wellness_allowance, 'total_budget' => $total_budget, 'total_spend' => $total_spend, 'engagement_rate' => $engagement_rate, 'current_month' => $current_month, 'order_by_category' => $order_by_category, 'bookings_by_date' => $bookings_by_date, 'map_current_month' => $map_current_month, 'top_services_overall' => $top_services_overall, 'emp_funded_service' => $emp_funded_service, 'questionnaire_submission_data_final' => $questionnaire_submission_data_final]);

        // ====================================================================================
        // ================================= new code end =====================================
        // ====================================================================================


    }

    // fake company report controller ===================
    public function companey_credit_details_main(Request $request){ 
        
        $company_slug = $request->comp;

        if(isset($company_slug) && $company_slug){
            $get_company = Ad_company::select('*')->where( 'companyslug', $company_slug )->get();
            if(count($get_company) == 0){
                return redirect()->back()->with('error', 'Something went wrong!'); 
            }
        }else{
            return redirect()->back()->with('error', 'Something went wrong!'); 
        }

        $companies = Ad_company::select('*')->where( 'companyslug', $company_slug )->get();
        

        // ============ current_month start =====================
        // $date = "2024-05-25 00:00:00";

        $date = date("Y-m-d H:i:s");
        if(isset($_GET['month']) && $_GET['month']){
            $date = urldecode($_GET['month']);
        }else{
            $date = date("Y-m-d H:i:s");
        }

        $date_carbon = Carbon::parse($date);
        $current_month = $date_carbon->format('F');

        $month_start = $date_carbon->copy()->startOfMonth();
        $month_end = $date_carbon->copy()->endOfMonth();
        // ============ current_month end =====================

        $all_bookings = \DB::table('all_bookings')->whereBetween('booking_date', [$month_start->format('Y-m-d'), $month_end->format('Y-m-d')])->get();



        // =========== Unique Users start ===================
        // $new_user = User::where('companyreferrel', $company_slug)->whereBetween('created_at', [$month_start, $month_end])->count();
        $new_user = User::where('companyreferrel', $company_slug)->where('created_at', '<=', $month_end)->count();
        $total_user = User::where('companyreferrel', $company_slug)->where('created_at', '<=', $month_end)->count();
        // =========== Unique Users end ===================


        // =========== Wellness Allowance start ===================
        $wellness_allowance = '';if(count($companies) > 0){$wellness_allowance = $companies[0]->company_credit_amount;}
        // =========== Wellness Allowance end ===================

        // =========== Total Budget start ===================
        $total_budget = $total_user * $wellness_allowance;
        // =========== Total Budget end ===================


        // =========== Total Spend start ===================
        $total_spend = \DB::table('all_bookings')->where('paid_from', 'wallet')->whereBetween('booking_date', [date("Y-m-d", strtotime($month_start)), date("Y-m-d", strtotime($month_end))])->sum('price');
        // =========== Total Spend end ===================


        // =========== engagement_rate_data start ===================
        $total_no_of_users = User::where('companyreferrel', $company_slug)->where('created_at', '<', $month_end)->get();
        $all_bookings_with_unique_user = \DB::table('all_bookings')->whereBetween('booking_date', [$month_start->format('Y-m-d'), $month_end->format('Y-m-d')])->groupBy('user_id')->get();
        $engagement_rate = count($all_bookings_with_unique_user) / count($total_no_of_users) * 100;
        $engagement_rate = round($engagement_rate, 2);
        // =========== engagement_rate_data end ===================


        // =========== bookings_by_date data start ===================
        function calculatePercentage($bookings, $total_bookings) {
            if ($total_bookings == 0) {return 0;}
            return (count($bookings) / $total_bookings) * 100;
        }
        function filterBookingsByDateRange($bookings, $startDay, $endDay) {
            return $bookings->filter(function ($booking) use ($startDay, $endDay) {
                $bookingDay = date('d', strtotime($booking->booking_date));
                return $bookingDay >= $startDay && $bookingDay <= $endDay;
            });
        }
        $total_bookings = count($all_bookings);
        $percentage_1_to_10 = calculatePercentage(filterBookingsByDateRange($all_bookings, 1, 10), $total_bookings);
        $percentage_11_to_20 = calculatePercentage(filterBookingsByDateRange($all_bookings, 11, 20), $total_bookings);
        $percentage_21_to_monthend = calculatePercentage(filterBookingsByDateRange($all_bookings, 21, cal_days_in_month(CAL_GREGORIAN, date('m'), date('Y'))), $total_bookings);
        $bookings_by_date = [
            'percentage_1_to_10' => round($percentage_1_to_10, 2),
            'percentage_11_to_20' => round($percentage_11_to_20, 2),
            'percentage_21_to_monthend' => round($percentage_21_to_monthend, 2),
        ];		
        // =========== bookings_by_date data end ===================


        // =========== map data start ===================
        $map_current_month = [];
        foreach ($all_bookings as $bbb1) {
            $partner_id = Business_profile::select('business_profiles.user_id')->where('id', $bbb1->profile_id)->first()->user_id;
            $partner_lat_long = User::select(\DB::raw("CONCAT('[', latitude, ', ', longitude, ']') AS lat_long"))->where('users.id', $partner_id)->first()->lat_long;
            $map_current_month[] = ['latlong' => $partner_lat_long];
        }
        // =========== map data end ===================


        // =========== Order by Category start ===========
        $company_cat_comma_sap = Ad_company::where('companyslug', $company_slug)->first();
        $company_cat_comma_sap_exp = [];
        if($company_cat_comma_sap){
            $company_cat_comma_sap_exp = explode(',', $company_cat_comma_sap->service_category);
        }
        $total_comp_cat = count($company_cat_comma_sap_exp);
        $category_info = [];
        foreach ($all_bookings as $booking) {
            $category_id = $booking->category_id;
            if (array_key_exists($category_id, $category_info)) {
                $category_info[$category_id]['count']++;
            } else {
                $category_info[$category_id] = [
                    'count' => 1,
                    'name' => \DB::table('ad_categories')->where('id', $category_id)->value('category_name')
                ];
            }
        }
        $total_category_count = array_sum(array_column($category_info, 'count'));
        foreach ($category_info as $category_id => $info) {
            $category_info[$category_id]['percentage'] = round(($info['count'] / $total_comp_cat) * 100, 2);
        }
        $order_by_category = $category_info;
        // =========== Order by Category end ===========

        // ========== top overall service start ===========
        $services_with_counts_query = \DB::table('all_bookings')
            ->select('ad_services.id as service_id', 'ad_services.service_name', 'ad_categories.category_name', \DB::raw('count(*) as count'))
            ->join('ad_services', 'all_bookings.service_id', '=', 'ad_services.id')
            ->join('ad_categories', 'ad_services.cat_id', '=', 'ad_categories.id')
            ->whereBetween('all_bookings.booking_date', [$month_start->format('Y-m-d'), $month_end->format('Y-m-d')])
            ->groupBy('ad_services.id', 'ad_services.service_name', 'ad_categories.category_name');
        
        $services_with_counts = $services_with_counts_query->get();
        $services_with_counts = $services_with_counts->sortByDesc('count');
        
        $total_services_count = $services_with_counts->count();
        if ($total_services_count > 10) {
            $services_with_counts = $services_with_counts->take(10);
        }
        
        $top_services_overall = $services_with_counts->map(function($service) {
            return [
                'service_id' => $service->service_id,
                'service_name' => $service->service_name,
                'category_name' => $service->category_name,
                'count' => $service->count
            ];
        })->values()->toArray();
        // ========== top overall service end ===========


        // ========== employee funded service start ===========
        $services_with_card_payments_query = \DB::table('all_bookings')
            ->select('ad_services.id as service_id', 'ad_categories.category_name', \DB::raw('count(*) as count'))
            ->join('ad_services', 'all_bookings.service_id', '=', 'ad_services.id')
            ->join('ad_categories', 'ad_services.cat_id', '=', 'ad_categories.id')
            ->whereBetween('all_bookings.booking_date', [$month_start->format('Y-m-d'), $month_end->format('Y-m-d')])
            ->where('all_bookings.paid_from', 'card')
            ->groupBy('ad_services.id', 'ad_categories.category_name');
        
        $services_with_card_payments = $services_with_card_payments_query->get();
        
        $services_with_card_payments = $services_with_card_payments->sortByDesc('count');
        
        $service_ids_card_payments = $services_with_card_payments->pluck('service_id');
        
        $services_card_payments = \DB::table('ad_services')->whereIn('id', $service_ids_card_payments)->get()->keyBy('id');
        
        $services_with_card_payments = $services_with_card_payments->map(function ($service) use ($services_card_payments) {
            return [
                'service_id' => $service->service_id,
                'service_name' => $services_card_payments[$service->service_id]->service_name ?? 'Unknown',
                'category_name' => $service->category_name ?? 'Unknown',
                'count' => $service->count
            ];
        });
        
        $emp_funded_service = $services_with_card_payments;
    
        // ============ employee funded end ==============

        
        return view('company_report_main', ['companies' => $companies , 'comp' => $company_slug, 'all_bookings' => $all_bookings , 'new_user' => $new_user, 'wellness_allowance' => $wellness_allowance, 'total_budget' => $total_budget, 'total_spend' => $total_spend, 'engagement_rate' => $engagement_rate, 'current_month' => $current_month, 'order_by_category' => $order_by_category, 'bookings_by_date' => $bookings_by_date, 'map_current_month' => $map_current_month, 'top_services_overall' => $top_services_overall, 'emp_funded_service' => $emp_funded_service]);

        // ====================================================================================
        // ================================= new code end =====================================
        // ====================================================================================


    
    }

    public function add_value_user_level_perc(Request $request){
        $level_data = ['level_1', 'level_2', 'level_3', 'level_4', 'level_5'];
        $pillar_data = Health_pillar::orderBy('order_by', 'asc')->where('have_stage_2_assessment', 1)->get();
        if($_POST){
            $pillar_ids   = $request->stage_2_pillar_id_with_level;
            $levels       = $request->stage_2_level;
            $percentages  = $request->stage_2_value_user_perc_with_level;
            foreach ($pillar_ids as $index => $pillar_id) {
                $data = [
                    'pillar_id'        => $pillar_id,
                    'level'            => $levels[$index],
                    'percentage_value' => $percentages[$index],
                ];
                Value_user_level_perc::create($data);
            }
            return redirect('/admin/add-value-user-level-perc')->with('success', 'Saved successfully.'); 
        }
        return view('admin.add-value-user-level-perc', compact('level_data', 'pillar_data'));
      
    }
    
}
