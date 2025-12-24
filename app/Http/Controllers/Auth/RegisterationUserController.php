<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Uregisteration;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use App\Models\Business_profile;
use App\Models\Ad_company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Mail;
use App\Models\User_wallet;
use App\Models\Wallet_history;
use App\Models\Ad_category;
use App\Models\User_categories;
use Swift_RfcComplianceException;
use Exception;
use Session;

class RegisterationUserController extends Controller
{
	 
		public function create()
		{   
			$categories = Ad_category::orderBy('created_at', 'asc')->get();
			$advocate_gender_data = \DB::table('advocate_gender_data')->select('*')->orderBy('id', 'asc')->get();
			$communication_method_data = \DB::table('communication_method_data')->select('*')->orderBy('id', 'asc')->get();
			$interested_in_data = \DB::table('interested_in_data')->select('*')->orderBy('id', 'asc')->get();
			$looking_to_achieve_data = \DB::table('looking_to_achieve_data')->select('*')->orderBy('id', 'asc')->get();
			$support_style_data = \DB::table('support_style_data')->select('*')->orderBy('id', 'asc')->get();
			$topic_data = \DB::table('topic_data')->select('*')->orderBy('id', 'asc')->get();
			$year_old_data = \DB::table('year_old_data')->select('*')->orderBy('id', 'asc')->get();

			$assessment_1_count = 0;
			$stage_one_main_question_count = \DB::table('stage_one_main_question')->select('id')->get()->count();
			if($stage_one_main_question_count > 0){
				$assessment_1_count = $stage_one_main_question_count;
			}


			if (isset($_GET['comp'])) {
				$comp_slug = $_REQUEST['comp'];
				$companies = Ad_company::select('*')->where('companyslug', $comp_slug)->first();
			} else {
				$companies = '';
			}
			$a = rand(1, 10);
			$b = rand(1, 10);
			session(['math_captcha_result' => $a + $b]);

			if (Auth::check()) {
				return redirect('/homenew');
			} else {

				if($companies != ''){
					$company_tier = '';
					if($companies->tier == 'kandor_advocate'){
						$company_tier = 'kandor_advocate';
					}else{
						$company_tier = 'kandor_assess';
					}
					return view('auth.company_user_register', [
						'companies' => $companies,
						'categories' => $categories,
						'advocate_gender_data' => $advocate_gender_data,
						'communication_method_data' => $communication_method_data,
						'interested_in_data' => $interested_in_data,
						'looking_to_achieve_data' => $looking_to_achieve_data,
						'support_style_data' => $support_style_data,
						'topic_data' => $topic_data,
						'year_old_data' => $year_old_data,
						'company_tier' => $company_tier,
						'assessment_1_count' => $assessment_1_count,
					]);
				}else{

					// return view('auth.user_register', [
					// 	'companies' => $companies,
					// 	'categories' => $categories,
					// 	'a' => $a,
					// 	'b' => $b
					// ]);

					return redirect('/');
				}


			}
		}




		public function store(Request $request)
		{
			// Terms & Conditions Checkbox
			$term_condition = isset($request->term) && $request->term ? 1 : 0;

			// Email Existence Check
			$check = User::where('email', $request->email)->first();
			if ($check) {
				if ($check->roles == 'sprovider') {
					$customMessages = ['email.unique' => 'The email has already been taken as a partner'];
				} elseif ($check->roles == 'guest') {
					if (!empty($check->companyreferrel)) {
						$customMessages = ['email.unique' => 'The email has already been taken as a company user'];
					} else {
						$customMessages = ['email.unique' => 'The email has already been taken as a guest user'];
					}
				}
				if($check->roles == 'advocate'){
					$customMessages = [
						'email.unique' => 'The email has already been taken as a advocate'
					];
				}
			} else {
				$customMessages = ['email.unique' => 'The email has already been taken.'];
			}

			// Additional Custom Messages
			$customMessages += [
				'pass_word.regex' => 'The password must contain at least one uppercase letter and one number.',
				'pass_word.required' => 'The password field is required.',
				'pass_word.min' => 'The password must be at least 6 characters.',
				'pass_word_confirmation.same' => 'The password confirmation and password must match.',
				'pass_word_confirmation.required' => 'The password confirmation field is required.',
				'pass_word_confirmation.min' => 'The password confirmation must be at least 6 characters.',
				'captcha_answer.required' => 'Please answer the CAPTCHA question.',
			];

			// Validation Rules
			$rules = [
				'firstname' => ['required', 'string'],
				'lastname' => ['required', 'string', 'max:255'],
				'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
				'phone_number' => ['required', 'numeric'],
				'pass_word' => ['required', 'min:6', 'max:100', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
				'pass_word_confirmation' => 'required|same:pass_word|min:6',
				'business_category' => 'required',
				'captcha_answer' => [
					'required',
					function ($attribute, $value, $fail) {
						if ((int) $value !== session('math_captcha_result')) {
							$fail('The CAPTCHA answer is incorrect.');
						}
					}
				]
			];

			// Validate the request
			$this->validate($request, $rules, $customMessages);
			session()->forget('math_captcha_result'); 

			// Determine user status
			// $user_status = !empty($request->companyreferrel) ? 'approved' : 'unapproved';
			$user_status = !empty($request->companyreferrel) ? 'approved' : 'approved';

			// Capture user device/IP/location
			$ser_user_data = null;
			try {
				$user_agent = $request->header('User-Agent');
				$ip = $request->header('X-Forwarded-For') ?? $request->header('x-real-ip') ?? $request->ip();
				// Detect Browser & Version
				$browser = 'Unknown';
				$browser_version = '';
				if (preg_match('/CriOS\/([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Chrome (iOS)';
					$browser_version = $matches[1];
				} elseif (preg_match('/FxiOS\/([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Firefox (iOS)';
					$browser_version = $matches[1];
				} elseif (preg_match('/EdgiOS\/([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Edge (iOS)';
					$browser_version = $matches[1];
				} elseif (preg_match('/OPiOS\/([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Opera (iOS)';
					$browser_version = $matches[1];
				} elseif (preg_match('/Edg\/([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Edge';
					$browser_version = $matches[1];
				} elseif (preg_match('/OPR\/([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Opera';
					$browser_version = $matches[1];
				} elseif (preg_match('/Chrome\/([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Chrome';
					$browser_version = $matches[1];
				} elseif (preg_match('/Firefox\/([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Firefox';
					$browser_version = $matches[1];
				} elseif (preg_match('/Version\/([0-9\.]+).*Safari/', $user_agent, $matches)) {
					$browser = 'Safari';
					$browser_version = $matches[1];
				} elseif (preg_match('/MSIE ([0-9\.]+)/', $user_agent, $matches) || preg_match('/Trident\/.*rv:([0-9\.]+)/', $user_agent, $matches)) {
					$browser = 'Internet Explorer';
					$browser_version = $matches[1];
				}
				// Detect Platform / OS
				$platform = 'Unknown OS';
				if (stripos($user_agent, 'iPhone') !== false || stripos($user_agent, 'iPad') !== false) {
					$platform = 'iOS';
				} elseif (stripos($user_agent, 'Android') !== false) {
					$platform = 'Android';
				} elseif (stripos($user_agent, 'Windows NT') !== false) {
					$platform = 'Windows';
				} elseif (stripos($user_agent, 'Macintosh') !== false || stripos($user_agent, 'Mac OS X') !== false) {
					$platform = 'macOS';
				} elseif (stripos($user_agent, 'Linux') !== false) {
					$platform = 'Linux';
				}
				// Detect Device Type
				$device_type = 'desktop';
				if (preg_match('/Tablet|iPad/i', $user_agent)) {
					$device_type = 'tablet';
				} elseif (preg_match('/Mobile|Android|iP(hone|od)/i', $user_agent)) {
					$device_type = 'mobile';
				}
				// Location (uses stevebauman/location or similar)
				$locationdata = \Location::get($ip);
				$user_data = [
					'user_agent' => $user_agent,
					'ip' => $ip,
					'device_type' => $device_type,
					'platform' => $platform,
					'browser' => $browser,
					'browser_version' => $browser_version,
					'city' => $locationdata->cityName ?? '',
					'state' => $locationdata->regionName ?? '',
					'country' => $locationdata->countryName ?? '',
				];
				$ser_user_data = serialize($user_data);
			} catch (Exception $e) {
				$ser_user_data = null;
			}

			// Create user
			$user = User::create([
				'name' => $request->firstname,
				'firstname' => $request->firstname,
				'lastname' => $request->lastname,
				'email' => trim($request->email),
				'password' => Hash::make($request->pass_word),
				'companyname' => $request->companyname,
				'companyreferrel' => $request->companyreferrel ?? null,
				'business_phone_number' => $request->phone_number,
				'roles' => $request->userrole,
				'user_status' => $user_status,
				'term_condition' => $term_condition,
				'user_detail' => $ser_user_data,
			]);

			// Save business categories
			if (!empty($request->business_category)) {
				foreach ($request->business_category as $cat_id) {
					User_categories::create([
						'user_id' => $user->id,
						'category_id' => $cat_id
					]);
				}
			}

			// Assign wallet if company referred
			if (!empty($request->companyreferrel)) {
				$a_date = date("Y-m-d");
				if ($request->companytype !== 'company_balance') {
					User_wallet::create([
						'user_id' => $user->id,
						'company_ref' => $user->companyreferrel,
						'date_created' => $a_date,
						'end_date' => date("Y-m-t", strtotime($a_date)),
						'amount' => $request->companyamt
					]);

					Wallet_history::create([
						'user_id' => $user->id,
						'companyref' => $user->companyreferrel,
						'start_date' => $a_date,
						'end_date' => date("Y-m-t", strtotime($a_date)),
						'ref_amount' => $request->companyamt,
						'status' => 0
					]);
				}
			}

			// Send welcome email
			// $data_wel = [
			// 	'subject' => 'Welcome to Kandor – Let’s get started',
			// 	'email' => trim($request->email),
			// 	'user_firstname' => $request->firstname
			// ];
			// try {
			// 	Mail::send(['html' => 'email.user.user_welcome_email_template'], $data_wel, function ($message) use ($data_wel) {
			// 		$message->to($data_wel['email'])->subject($data_wel['subject']);
			// 	});
			// } catch (\Swift_RfcComplianceException $e) {
			// 	\Log::error('Welcome email RFC error: ' . $e->getMessage());
			// }
			//  catch (\Exception $e) {
			// 	\Log::error('General welcome email error: ' . $e->getMessage());
			// }


			// ====== new user created email sent start ======
			$data_uc = [
				'subject' => 'New User Created',
				'email' => env('KANDOR_EMAIL'),
				'user_name' => $request->firstname.' '.$request->lastname,
				'user_email' => $request->email,
				'created_at'=> date('d M, Y', strtotime($user->created_at))
			];
			try {
				Mail::send(['html' => 'email.user.user_created'], $data_uc, function ($message) use ($data_uc) {
					$message->to($data_uc['email'])->subject($data_uc['subject']);
				});
			} catch (\Swift_RfcComplianceException $e) {
				\Log::error('New User Created email RFC error: ' . $e->getMessage());
			}
			 catch (\Exception $e) {
				\Log::error('General New User Created email error: ' . $e->getMessage());
			}
            // ====== new user created email sent end ======


			// Send verification email
			$verify_link = url('verifyaccount?uid=' . $user->id . '&email=' . $user->email);
			$data_verify = [
				'subject' => 'Please verify your email',
				'email' => trim($request->email),
				'user_firstname' => $request->firstname,
				'verify_link_user' => $verify_link
			];
			try {
				Mail::send(['html' => 'email.user.user_verify_email_template'], $data_verify, function ($message) use ($data_verify) {
					$message->to($data_verify['email'])->subject($data_verify['subject']);
				});
				return redirect("login")->withSuccess('Your account has been successfully created. Please verify your email address and login.');
			} catch (\Swift_RfcComplianceException $e) {
				\Log::error('Verification email RFC error: ' . $e->getMessage());
				return redirect("login");
			}
			 catch (\Exception $e) {
				\Log::error('General welcome email error: ' . $e->getMessage());
				return redirect("login");
			}
		}

}
