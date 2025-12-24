<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Business_profile;
use App\Models\Ad_service;
use App\Models\Payment_receipt;
use App\Models\Partner_review;
use App\Models\Main_categories;
use App\Mail\WelcomeEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Business_gallery;
use App\Models\Default_recommendation;
use Stripe\OAuth;
use Stripe\Stripe;
use Stripe\StripeClient;
use App\Models\Payment_history;
use App\Models\User_wallet;
use App\Models\User_wallet_history;
use App\Models\Interpretation;
use App\Models\User_slot;
use App\Models\Booking_table;
use App\Models\Health_pillar;
use App\Models\Stage_one_main_question;
use App\Models\Stage_one_sub_question;
use App\Models\Stage_one_general_option;
use App\Models\Stage_one_sub_question_option;
use App\Models\First_clicked;
use App\Models\Point_submission;
use App\Models\Assessment_point;
use App\Models\Accreditation;
use App\Models\Point_system;
use App\Models\Country;
use App\Models\Questionnaire_submission;
use App\Models\Ad_company;
use App\Models\Company_history;
use App\Models\User_history;
use App\Models\Chat;
use App\Models\Advocate;
use App\Models\Calendar_access_token;
use App\Models\Faq_category;
use App\Models\Wishlist;
use App\Services\GoogleCalendarApi;
use App\Models\City;
use App\Models\Query_submit;
use App\Models\Zoom_access_token;
use Illuminate\Support\Facades\Http;
use App\Models\Zoom_data;
use App\Models\User_services;
use App\Models\Tbl_country;
use App\Models\Tbl_city;
use App\Models\Tbl_state;
use App\Models\Wellbeing_enquiry;
use App\Models\Partner_discount_code;
use App\Models\Partner_discount_condition;
use Carbon\Carbon;
use App\Models\Ad_category;
use App\Models\Currency;
use DB;
use PDF;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use App\Models\Card_detail;
use App\Models\Wallet_history;
use App\Models\Questionnaire;
use App\Models\Questionnaire_option;
use App\Models\Payment_detail;
use App\Models\CardPayment;
use App\Models\Testimonial;
use App\Models\Payment;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;
use Swift_RfcComplianceException;
use Stripe\Customer;
use Stripe\PaymentMethod;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Traits\CommonTrait;

class FrontController extends Controller{

	use CommonTrait;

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

	function get_partner_review($key = null, $place_id = null){ // google review function
		$g_reviews = [];
		$user_ratings_total = '';
		$rating = '';
		if($key != null && $place_id != null){
			$placeId = $place_id;
			$apiKey = $key;
			$clientss = new Client();
			$response = $clientss->request('GET', 'https://maps.googleapis.com/maps/api/place/details/json?placeid='.$placeId.'&key='.$apiKey.'&fields=rating,reviews,user_ratings_total&reviews_sort=newest');

			$g_reviews = [];
			$user_ratings_total = '';
			$rating = '';
			if ($response->getStatusCode() == 200) {
				$body = json_decode($response->getBody()->getContents(), true);
				$g_reviews = $body['result']['reviews'] ?? [];
				$user_ratings_total = $body['result']['user_ratings_total'] ?? '';
				$rating = $body['result']['rating'] ?? '';
			}
		}
		
		return [
			'reviews' => $g_reviews,
			'user_ratings_total' => $user_ratings_total,
			'rating' => $rating,
		];

	}

	public function get_all_service_list(){
		$categories = \DB::table('ad_categories')->pluck('category_name', 'id')->all();
		$all_active_profiles = Business_profile::select('business_profiles.*', 'users.business_address as address', 'users.city as city',  'users.multiple_location_data as multiple_location_data', 'users.country as country', 'users.postcode as postcode', 'users.latitude as latitude', 'users.longitude as longitude', 'users.business_name as business_name')
			->join('users', 'users.id', '=', 'business_profiles.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.roles', '=', 'sprovider')
			->where('users.acount_status', 'true')
			->orderBy('business_profiles.id', 'DESC')
			->get();
		$data = [];

		foreach ($all_active_profiles as $item) {
			$calendar_sync = 'not_sync';
			$calendar_sync_or_not = \DB::table('calendar_access_tokens')->where('user_id', $item->user_id)->get(); 
			if (count($calendar_sync_or_not) > 0) {
				$calendar_sync = 'not_sync';
				if ($calendar_sync_or_not[0]->code != '' && $calendar_sync_or_not[0]->refresh_token != '') {
					$calendar_sync = 'sync';
				}
			}

			// Deserialize multi_location_data from the users table
			$multi_location_data = !empty($item->multiple_location_data) ? unserialize($item->multiple_location_data) : [];

			// dd($multi_location_data);
		
			$services = $item->service_categories != '' ? unserialize($item->service_categories) : [];
			$filtered_services = [];
			foreach ($services as $key => $service) {
				$category_ids = explode(',', $service['service__cat']);
				$category_names = [];
				foreach ($category_ids as $id) {
					$id = trim($id);
					if (isset($categories[$id])) {
						$category_names[] = $categories[$id];
					}
				}
				$category_name = implode(',', $category_names);
				$time__ = '';
				if (!empty($service['hours'])) {
					$time__ = $service['hours'];
				}
				if ($service['hours'] && $service['minutes']) {
					$time__ = $service['hours'] . ":" . $service['minutes'];
				}
		
				$ser_status = 'false';     
				if (isset($service['service_type']) && !empty($service['service_type'] && ($service['service_type'] == 'option1' || $service['service_type'] == 'option2'))) {
					$ser_status = 'true';
				}
		
				$search_description = isset($service['search_description']) && !empty($service['search_description']) ? $service['search_description'] : $service['name'];
		
				$is_subscription = isset($service['service_subscription']) && $service['service_subscription'] != 0 ? $service['service_subscription'] : 0;
		
				$product_form = isset($service['product_form']) && $service['product_form'] != '' && $service['product_form'] != '0' ? $service['product_form'] : 0;
		
				$business_company_category = isset($service['business_company_category']) && $service['business_company_category'] != '' ? $service['business_company_category'] : '';
		
				$revenue_split = isset($service['revenue_split']) && $service['revenue_split'] != '' ? $service['revenue_split'] : '';
		
				$multilocation = isset($service['multi_location']) && !empty($service['multi_location']) ? $service['multi_location'] : [];

				$max_price = isset($service['revenue_split']) && !empty($service['revenue_split']['actual_price']) ? $service['revenue_split']['actual_price'] : $service['price'];
		
				if (!empty($multilocation)) {
					foreach ($multilocation['address'] as $index => $location) {
						// Initialize latitude and longitude with empty values
						$latitude = '';
						$longitude = '';


						// Match address with multi_location_data to get latitude and longitude
						foreach ($multi_location_data as $multi_loc_data) {
							if ($multi_loc_data['business_address'] === $location['business_address']) {
								$latitude = $multi_loc_data['latitude'];
								$longitude = $multi_loc_data['longitude'];
								break;  // Exit loop once a match is found
							}
						}

						// If no match is found, use empty values or whatever logic you want
						// The following assumes latitude/longitude from multi_location if present, or fallback to defaults
						$latitude = !empty($latitude) ? $latitude : ($location['latitude'] ?? '');
						$longitude = !empty($longitude) ? $longitude : ($location['longitude'] ?? '');


						$filtered_services[] = [
							'service_name' => $service['name'],
							'gender_type' => isset($service['gender_type']) && $service['gender_type'] != '' ? $service['gender_type'] : '',
							'service_description' => $service['service_desc'],
							'image' => !empty($service['product_image']) ? url('/image/product/' . $service['product_image']) : url('/image/default-image.jpg'),
							'price' => $service['price'],
							'max_price' => $max_price,
							'key' => $key,
							'profile_id' => $item->id,
							'user_id' => $item->user_id,
							'ser_status' => $ser_status,
							'duration' => $time__ . ' Hours',
							'service_category' => $category_name,
							'service_category_id' => $service['service__cat'],
							'type' => $service['service_type'],
							'calendar_sync' => $calendar_sync,
							'search_description' => $search_description,
							'is_subscription' => $is_subscription,
							'product_form' => $product_form,
							'latitude' => $latitude,
                    		'longitude' => $longitude,
							'address' => $location['business_address'],
							'city' => $location['city'],
							'country' => $location['country'],
							'postcode' => $location['postcode'],
							'business_company_category' => $business_company_category,
							'business_company_category_id' => $business_company_category,
							'card_bg' => $this->get_list_card_bg($business_company_category)['list_card_color'],
							'detail_url' => url('details').'/'.$item->id.'/'.$key.'?loc_key='.$index,
							'revenue_split' => $multilocation['revenue_split'][$index] ?? [],
							'multilocation' => [
								'cost' => $multilocation['cost'][$index] ?? [],
								'multilocation_key' => $index
							]
						];
					}
				} else {
					$filtered_services[] = [
						'service_name' => $service['name'],
						'gender_type' => isset($service['gender_type']) && $service['gender_type'] != '' ? $service['gender_type'] : '',
						'service_description' => $service['service_desc'],
						'image' => !empty($service['product_image']) ? url('/image/product/' . $service['product_image']) : url('/image/default-image.jpg'),
						'price' => $service['price'],
						'max_price' => $max_price,
						'key' => $key,
						'profile_id' => $item->id,
						'user_id' => $item->user_id,
						'ser_status' => $ser_status,
						'duration' => $time__ . ' Hours',
						'service_category' => $category_name,
						'service_category_id' => $service['service__cat'],
						'type' => $service['service_type'],
						'calendar_sync' => $calendar_sync,
						'search_description' => $search_description,
						'is_subscription' => $is_subscription,
						'product_form' => $product_form,
						'address' => $item->address,
						'city' => $item->city,
						'country' => $item->country,
						'postcode' => $item->postcode,
						'latitude' => $item->latitude,
						'longitude' => $item->longitude,
						'business_company_category' => $business_company_category,
						'business_company_category_id' => $business_company_category,
						'card_bg' => $this->get_list_card_bg($business_company_category)['list_card_color'],
						'revenue_split' => $revenue_split,
						'multilocation' => '',
						'detail_url' => url('details').'/'.$item->id.'/'.$key
					];
				}
			}
		
			$business_description_main = $item->business_description ?? $item->profile_description;
		
			$data[] = [
				'id' => $item->id,
				'user_id' => $item->user_id,
				'business_name' => $item->business_name,
				'business_description' => $business_description_main,
				'calendar_sync' => $calendar_sync,
				'search_keyword' => $item->search_keyword,
				'address' => $item->address,
				'city' => $item->city,
				'country' => $item->country,
				'postcode' => $item->postcode,
				'latitude' => $item->latitude,
				'longitude' => $item->longitude,
				'services' => $filtered_services
			];
		}
		

		return response()->json($data);

		// return view('get_all_service_list', compact('data'));
	}


	public function get_all_service_list_new(Request $request){

		$categories = \DB::table('ad_categories')->pluck('category_name', 'id')->all();
		$all_active_profiles = Business_profile::select('business_profiles.*', 'users.business_address as address', 'users.city as city',  'users.multiple_location_data as multiple_location_data', 'users.country as country', 'users.postcode as postcode', 'users.latitude as latitude', 'users.longitude as longitude', 'users.business_name as business_name')
			->join('users', 'users.id', '=', 'business_profiles.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.roles', '=', 'sprovider')
			->where('users.acount_status', 'true')
			// ->where('users.id', '2')
			->orderBy('business_profiles.id', 'DESC')
			->get();
		$data = [];

		foreach ($all_active_profiles as $item) {
			$calendar_sync = 'not_sync';
			$calendar_sync_or_not = \DB::table('calendar_access_tokens')->where('user_id', $item->user_id)->get(); 
			if (count($calendar_sync_or_not) > 0) {
				$calendar_sync = 'not_sync';
				if ($calendar_sync_or_not[0]->code != '' && $calendar_sync_or_not[0]->refresh_token != '') {
					$calendar_sync = 'sync';
				}
			}

			// Deserialize multi_location_data from the users table
			$multi_location_data = !empty($item->multiple_location_data) ? unserialize($item->multiple_location_data) : [];

			// dd($multi_location_data);
		
			$services = $item->service_categories != '' ? unserialize($item->service_categories) : [];
			$filtered_services = [];
			foreach ($services as $key => $service) {

				$category_name = isset($categories[$service['service__cat']]) ? $categories[$service['service__cat']] : '';
				$time__ = '';
				if (!empty($service['hours'])) {
					$time__ = $service['hours'];
				}
				if ($service['hours'] && $service['minutes']) {
					$time__ = $service['hours'] . ":" . $service['minutes'];
				}
		
				$ser_status = 'false';     
				if (isset($service['service_type']) && !empty($service['service_type'] && ($service['service_type'] == 'option1' || $service['service_type'] == 'option2'))) {
					$ser_status = 'true';
				}
		
				$search_description = isset($service['search_description']) && !empty($service['search_description']) ? $service['search_description'] : $service['name'];
		
				$is_subscription = isset($service['service_subscription']) && $service['service_subscription'] != 0 ? $service['service_subscription'] : 0;
		
				$product_form = isset($service['product_form']) && $service['product_form'] != '' && $service['product_form'] != '0' ? $service['product_form'] : 0;
		
				$business_company_category = isset($service['business_company_category']) && $service['business_company_category'] != '' ? $service['business_company_category'] : '';
		
				$revenue_split = isset($service['revenue_split']) && $service['revenue_split'] != '' ? $service['revenue_split'] : '';
		
				$multilocation = isset($service['multi_location']) && !empty($service['multi_location']) ? $service['multi_location'] : [];

				$max_price = isset($service['revenue_split']) && !empty($service['revenue_split']['actual_price']) ? $service['revenue_split']['actual_price'] : $service['price'];


				$sd = str_replace(["\r\n", "\r", "\n"], " ", $search_description);

				$filtered_services[] = [
					'service_name' => $service['name'],
					'search_description' => str_replace("  ", " ", $sd) 
				];

			}
		
			$business_description_main = $item->business_description ?? $item->profile_description;
		
			$data[] = [
				'id' => $item->id,
				'user_id' => $item->user_id,
				'business_name' => $item->business_name,
				'services' => $filtered_services
			];
		}
		
		return response()->json($data);
	}


	public function show_accreditation(Request $request){
		$partner_id = $request->partner_id;
		$show_accreditation = $request->show_accreditation;
		$update = Business_profile::where('user_id', $partner_id)->update(['show_accreditation'=>$show_accreditation]);
		if($update){
			$response = [
				'status' => 'success',
			];
			return response()->json($response);
		}
	}


	public function start_assessment__old(){
		return view('start-assessment__old');
	}


    public function start_assessment(){
		return view('start-assessment');
	}


    public function assessment_copy(){
		return view('assessment-copy');
	}


	public function submit_free_trial(Request $request){
		date_default_timezone_set('Europe/London');
		$data_uc = [
			'subject' => 'New free trial entry submitted',
			'email' => env('VINCENT_EMAIL'),
			'size' => $request->size,
			'role' => $request->role,
			'cost' => implode(', ', $request->cost),
			'budget_influence' => $request->budget_influence == 1 ? 'Yes' : 'No',
			'short_call' => $request->short_call == 1 ? 'Yes' : 'No',
			'fullname' => $request->fullname,
			'email' => $request->email,
			'phone' => $request->country_code.' '.$request->phone,
			'created_at'=> date('d M, Y h:i:s', strtotime(now()))
		];

		// dd($data_uc);

		try {
			Mail::send(['html' => 'email.admin.send_free_trial'], $data_uc, function ($message) use ($data_uc) {
				$message->to($data_uc['email'])->subject($data_uc['subject']);
			});
		} catch (\Swift_RfcComplianceException $e) {
			\Log::error('free_trial RFC error: ' . $e->getMessage());
		}
			catch (\Exception $e) {
			\Log::error('free_trial email error: ' . $e->getMessage());
		}

		return redirect()->route('freetrialthankyou');

	}

    
	public function home__page(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('homepage1', compact('testimonial', 'faq_category'));
		}
		return view('homepage1', compact('testimonial', 'faq_category'));
	}


	public function landing_page_new(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('landing_page_new', compact('testimonial', 'faq_category'));
		}
		return view('landing_page_new', compact('testimonial', 'faq_category'));
	}


	public function employers(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('employers', compact('testimonial', 'faq_category'));
		}
		return view('employers', compact('testimonial', 'faq_category'));
	}


	public function how_it_works(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('howitworks', compact('testimonial', 'faq_category'));
		}
		return view('howitworks', compact('testimonial', 'faq_category'));
	}
	

	public function pricing(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('pricing', compact('testimonial', 'faq_category'));
		}
		return view('pricing', compact('testimonial', 'faq_category'));
	}
	

	public function result(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('result', compact('testimonial', 'faq_category'));
		}
		return view('result', compact('testimonial', 'faq_category'));
	}


	public function employee_experience(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('employee_experience', compact('testimonial', 'faq_category'));
		}
		return view('employee_experience', compact('testimonial', 'faq_category'));
	}


	public function fundraise(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('fundraise', compact('testimonial', 'faq_category'));
		}
		return view('fundraise', compact('testimonial', 'faq_category'));
	}

	public function calculator(){
        return view('calculator');
    }


	public function seeitworks(){
		return view('seeitwork');
	}

	
	public function foundingpartnersoffer(){
        return view('foundingpartnersoffer');
    }


	public function company_hidden_wellbeing_inefficiencies(Request $request){

		// ====== new user created email sent start ======
		$data_uc = [
			'subject' 						=> 'New Company’s Hidden Wellbeing Inefficiencies Entry Submitted',
			'subject_user' 					=> 'Check Your Hidden Wellbeing Inefficiencies.',
			'email' 						=> env('VINCENT_EMAIL'),
			'email_user' 					=> trim($request->email),
			'no_of_employees' 				=> $request->no_of_employees,
			'average_salary' 				=> $request->average_salary,
			'annual_turnover' 				=> $request->annual_turnover,
			'sick_days' 					=> $request->sick_days,
			'full_name' 					=> $request->full_name,
			'user_email' 					=> trim($request->email),
			'phone' 						=> $request->phone,
			'company_name' 					=> $request->company_name,
			'total_loss' 					=> $request->total_loss,
			'wellbeing_turnover_cost' 		=> $request->wellbeing_turnover_cost,
			'wellbeing_absenteeism_cost' 	=> $request->wellbeing_absenteeism_cost,
			'wellbeing_presenteeism_cost' 	=> $request->wellbeing_presenteeism_cost,
			'total_loss_mul_by_50_perc' 	=> $request->total_loss_mul_by_50_perc,
		];

		// ============== uncomment below ==============

		try {
			Mail::send(['html' => 'email.admin.company_hidden_wellbeing_inefficiencies'], $data_uc, function ($message) use ($data_uc) {
				$message->to($data_uc['email'])->subject($data_uc['subject']);
			});
		} catch (\Swift_RfcComplianceException $e) {
			\Log::error('company_hidden_wellbeing_inefficiencies email RFC error: ' . $e->getMessage());
		}
			catch (\Exception $e) {
			\Log::error('company_hidden_wellbeing_inefficiencies email error: ' . $e->getMessage());
		}

		// ============== uncomment above ==============


		try {
			Mail::send(['html' => 'email.user.company_hidden_wellbeing_inefficiencies'], $data_uc, function ($message) use ($data_uc) {
				$message->to($data_uc['email_user'])->subject($data_uc['subject_user']);
			});
		} catch (\Swift_RfcComplianceException $e) {
			\Log::error('user_company_hidden_wellbeing_inefficiencies email RFC error: ' . $e->getMessage());
		}
			catch (\Exception $e) {
			\Log::error('user_company_hidden_wellbeing_inefficiencies email error: ' . $e->getMessage());
		}

		return response()->json(['status' => 'success', 'message' => 'User Submitted!']);

		
	}
	

	public function checkfreetrial(){
		return view('checkfreetrialform');
	}
	

	public function freetrialthankyou(){
		return view('freetrialthankyou');
	}


	public function company_user_register(Request $request){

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

		$full_name = trim($request->user_fullname);
		$name_parts = explode(' ', $full_name, 2);

		$first_name = $name_parts[0];
		$last_name = isset($name_parts[1]) ? $name_parts[1] : $name_parts[0];

		// Create user
		$user = User::create([
			'name' => $full_name,
			'firstname' => $first_name,
			'lastname' => $last_name,
			'email' => trim($request->user_email),
			'password' => Hash::make($request->user_password),
			'companyname' => $request->companyname,
			'companyreferrel' => $request->companyreferrel ?? null,
			'business_phone_number' => $request->user_mobile,
			'country_code' => $request->country_code,
			// 'gender' => $request->user_gender == 'no-preference' ? null : $request->user_gender,
			'gender' => $request->user_gender,
			'roles' => 'guest',
			'user_status' => $user_status,
			'term_condition' => 1,
			'user_detail' => $ser_user_data,
			'interested_in' => isset($request->user_interested_in) && $request->user_interested_in != '' ? $request->user_interested_in : null,
			'looking_to_achieve' => isset($request->user_looking_to_achieve) && $request->user_looking_to_achieve != '' ? $request->user_looking_to_achieve : null,
			'year_old' => isset($request->user_old) && $request->user_old != '' ? $request->user_old : null,
			'advocate_preference' => isset($request->user_advocate_gender) && $request->user_advocate_gender != '' ? $request->user_advocate_gender : null,
			'support_style' => isset($request->user_support_style) && $request->user_support_style != '' ? $request->user_support_style : null,
			'comm_method' => isset($request->user_communication_method) && $request->user_communication_method != '' ? $request->user_communication_method : null,
			'topic' => isset($request->user_topic) && $request->user_topic != '' ? $request->user_topic : null,
		]);

		// Assign wallet if company referred

		// ============== uncomment below ==============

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

		// ============== uncomment above ==============


		// ====== new user created email sent start ======
		$data_uc = [
			'subject' => 'New User Created',
			'email' => env('KANDOR_EMAIL'),
			'user_name' => $full_name,
			'company_name' => $request->companyname,
			'user_email' => trim($request->user_email),
			'created_at'=> date('d M, Y', strtotime($user->created_at))
		];

		// ============== uncomment below ==============

		// try {
		// 	Mail::send(['html' => 'email.user.user_created'], $data_uc, function ($message) use ($data_uc) {
		// 		$message->to($data_uc['email'])->subject($data_uc['subject']);
		// 	});
		// } catch (\Swift_RfcComplianceException $e) {
		// 	\Log::error('New User Created email RFC error: ' . $e->getMessage());
		// }
		// 	catch (\Exception $e) {
		// 	\Log::error('General New User Created email error: ' . $e->getMessage());
		// }

		// ============== uncomment above ==============

		// ====== new user created email sent end ======

		


		// Send verification email
		$verify_link = url('verifyaccount?uid=' . $user->id . '&email=' . $user->email . '&type=comp');
		$data_verify = [
			'subject' => 'Please verify your email',
			'email' => trim($request->user_email),
			'user_firstname' => $first_name,
			'verify_link_user' => $verify_link
		];
		$status = '';
		$message = '';
		try {
			Mail::send(['html' => 'email.user.user_verify_email_template'], $data_verify, function ($message) use ($data_verify) {
				$message->to($data_verify['email'])->subject($data_verify['subject']);
			});
			$status = 'success';
			$message = 'User registered successfully!';
		} catch (\Swift_RfcComplianceException $e) {
			$status = 'error';
			$message = 'Verification email RFC error: ' . $e->getMessage();
		} catch (\Exception $e) {
			$status = 'error';
			$message = 'General welcome email error: ' . $e->getMessage();
		}

		return response()->json(['status' => $status, 'message' => $message]);
	}


	public function check_email_exist(Request $request){
		if(isset($request->email) && $request->email != ''){
			$get_email = User::where('email', $request->email)->first();
			if($get_email){
				return response()->json(['status' => 'error', 'message' => 'Email is already exist! try with an another email!']);
			}else{
				return response()->json(['status' => 'success', 'message' => 'Email is not exist']);
			}
		}else{
			return response()->json(['status' => 'error', 'message' => 'Email not submitted!']);
		}
	}


	public function home_kandor(){
		return view('home-kandor');
	}


	public function orignal_home(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();

		return view('orignal_home', compact('testimonial', 'faq_category'));
	}


	public function search_results(){
		$all_categories_id_selected_by_partners = [];
		$all_active_profiles = Business_profile::select('business_profiles.*')
			->join('users', 'users.id', '=', 'business_profiles.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.roles', '=', 'sprovider')
			->where('users.acount_status', 'true')
			->get();
		// ======= get all the categories id selected by partner when they create their profile, services, products  start =========
		if($all_active_profiles){
			foreach ($all_active_profiles as $profile) {
				if($profile->service_categories){
					$service_categories = unserialize($profile->service_categories);
					if($service_categories){
						foreach ($service_categories as $category) {
							// $all_categories_id_selected_by_partners[] = $category['service__cat'];
							$category_ids = explode(',', $category['service__cat']);
							$all_categories_id_selected_by_partners = array_merge($all_categories_id_selected_by_partners, $category_ids);
						}
					}
				}
			}
		}
		if(count($all_categories_id_selected_by_partners) > 0){
			$all_categories_id_selected_by_partners = array_unique($all_categories_id_selected_by_partners);
			$all_categories_id_selected_by_partners = array_filter($all_categories_id_selected_by_partners);
		}else{
			$all_categories_id_selected_by_partners = [];
		}

		$categories = [];
		if(count($all_categories_id_selected_by_partners) > 0){
			$categories = Ad_category::select('ad_categories.*')->whereIn('id', $all_categories_id_selected_by_partners)->get();
		}else{
			$categories = Ad_category::select('ad_categories.*')
				->orderBy('ad_categories.order_no', 'asc')
				->join('user_categories', 'ad_categories.id', '=', 'user_categories.category_id')
				->join('business_profiles', 'business_profiles.user_id', '=', 'user_categories.user_id')
				->join('users', 'users.id', '=', 'user_categories.user_id')
				->where('business_profiles.profile_status', 'completed')
				->where('users.acount_status', '=', 'true')
				->where('users.roles', '=', 'sprovider')
				->groupBy('user_categories.category_id')
				->get();
		}

		// ======= get all the categories id selected by partner when they create their profile, services, products end =========
		$max_price = 0; 
		foreach ($all_active_profiles as $item) {
			$services = $item->service_categories != '' ? unserialize($item->service_categories) : [];
			$filtered_services = [];
			foreach ($services as $key => $service) {
				$revenue_split = isset($service['revenue_split']) && $service['revenue_split'] != '' ? $service['revenue_split'] : '';
				$multilocation = isset($service['multi_location']) && !empty($service['multi_location']) ? $service['multi_location'] : [];
				if (!empty($multilocation)) {
					foreach ($multilocation['address'] as $index => $location) {
						$current_price = isset($multilocation['revenue_split'][$index]['actual_price']) 
							? $multilocation['revenue_split'][$index]['actual_price'] 
							: $service['price'];
						
						$filtered_services[] = [
							'price' => $current_price,
							'revenue_split' => $multilocation['revenue_split'][$index] ?? [],
						];
						
						if ($current_price > $max_price) {
							$max_price = $current_price;
						}
					}
				} else {
					$current_price = isset($revenue_split['actual_price']) 
						? $revenue_split['actual_price'] 
						: $service['price'];
					
					$filtered_services[] = [
						'price' => $current_price,
						'revenue_split' => $revenue_split,
					];
					
					if ($current_price > $max_price) {
						$max_price = $current_price;
					}
				}
			}
		}
		
		return view('search-results', compact('categories', 'max_price'));
	}

	
	public function listing(Request $request){

		$select__online_or_not = '';
		$show_all = '';
		$search__type = '';
		$bg_arr = [
			"list_bg_color" => "#FAD200",
			"list_card_color" => "#FAD200",
			"text_color" => "#000000",
			"list_bg_image" => url('assets/Kandor_images/listire.webp'),
			"list_bg_description" => ""
		];

		$all_categories_id_selected_by_partners = [];
		$partner_selected_online_service_category_id = [];
		$search_type_text_for_debug = '';
		$all_active_profiles = Business_profile::select('business_profiles.*')
			->join('users', 'users.id', '=', 'business_profiles.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.roles', '=', 'sprovider')
			->where('users.acount_status', 'true')
			->get();

		// get the online service categories start ==========================================
		if($all_active_profiles){
			foreach ($all_active_profiles as $profile) {
				if($profile->service_categories){
					$service_categories = unserialize($profile->service_categories);
					if($service_categories){
						foreach ($service_categories as $category) {
							if ($category['service_type'] === 'option1') { // option1 is for online service
								$partner_selected_online_service_category_id[] = $category['service__cat'];
							}
						}
					}
				}
			}
		}
		
		if(count($partner_selected_online_service_category_id) > 0){
			$partner_selected_online_service_category_id = array_unique($partner_selected_online_service_category_id);
			$partner_selected_online_service_category_id = array_filter($partner_selected_online_service_category_id);
		}else{
			$partner_selected_online_service_category_id = [];
		}

		
		if(isset($_GET['business_category']) && in_array($_GET['business_category'], $partner_selected_online_service_category_id)) {
			$select__online_or_not = 'online';
		} else {
			$select__online_or_not = '';
		}

		// get the online service categories end ==========================================

		$category__id = '';
		if(isset($_GET['business_category']) && !empty($_GET['business_category']) && $_GET['business_category'] ){
			$search__type = '';
			$category__id = trim($_GET['business_category']);
			if($category__id){
				$search__type = '';
				$get__category__detail = Ad_category::where('id', $category__id)->first();
				if($get__category__detail->type != '' && $get__category__detail->type != null){
					$search__type = $get__category__detail->type;
				}
			}
		}

		$user = auth()->user();

		$circle_radius = 3959;
		$max_distance = 20;

		if(isset($_GET['lat']) && $_GET['lat'] != '' && isset($_GET['lon']) && $_GET['lon'] != ''){
			$lat = $_GET['lat'];
			$lng = $_GET['lon'];
		}else{
			$ip = '101.167.184.0';
			$locationdata = \Location::get($ip); 
			$lat = $locationdata->latitude;
			$lng = $locationdata->longitude;
		}
		
	  	$output = '';

		if(isset($_GET['submit']) && $_GET['submit']=='search'){
		  	
			if(isset($_GET['business_distance']) && $_GET['business_distance'] != ''){
				$max_distance = $_GET['business_distance'];	
			}else{
				$max_distance = 200000;	
			}

			$userlist = [];
			$search_type_text_for_debug = '';
			// ========= add the product condition ============ 
			if($search__type == "product" || $select__online_or_not == "online"){
				$search_type_text_for_debug = 'product search';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->join('user_services', 'user_services.user_id', '=', 'users.id')
				->join('user_categories', 'user_categories.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', '!=','in_progress')
				->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id');
			  	$user->groupBy('business_profiles.user_id');

				if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
				  isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
				  isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
				  isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
				   $user->where(function ($query) {
					   $query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
					   ->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
					   ->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
					   ->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
				   });
				}
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
				if(isset($_GET['business_company_category']) && !empty($_GET['business_company_category'])){
					$business_company_category = $_GET['business_company_category'];
					$get_bu_cat_id = Main_categories::where('main_categories.slug', $business_company_category)->first();
					$user->where('users.business_company_category', 'LIKE', "%{$get_bu_cat_id->id}%");
				}
				$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);
			}else{
				$search_type_text_for_debug = 'normal search';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->join('user_services', 'user_services.user_id', '=', 'users.id')
				->join('user_categories', 'user_categories.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', '!=','in_progress')
				->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
			  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
			  	if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
				   	isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
				   	isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
				   	isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
						$user->where(function ($query) {
							$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
							->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
							->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
							->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
						});
			  		}
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
				if(isset($_GET['business_company_category']) && !empty($_GET['business_company_category'])){
					$business_company_category = $_GET['business_company_category'];
					$get_bu_cat_id = Main_categories::where('main_categories.slug', $business_company_category)->first();
					$user->where('users.business_company_category', 'LIKE', "%{$get_bu_cat_id->id}%");

				}
				$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);
			}
	  	}
		
		elseif(isset($_GET['business_category'])){
			
			if($search__type == "product" || $select__online_or_not == "online"){
			
				$search_type_text_for_debug = 'not_location_based';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_categories', 'user_categories.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id');
				$user->groupBy('business_profiles.user_id');
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
			}else{
				$search_type_text_for_debug = 'location_based';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_categories', 'user_categories.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
				$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
			}
			$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']); 

			// save history start
			$refresh_button_pressed = isset($_SERVER['HTTP_CACHE_CONTROL']) && $_SERVER['HTTP_CACHE_CONTROL'] === 'max-age=0';
			if(!$refresh_button_pressed){
				$get_setting = \DB::table('user_history_setting')->where('setting_type', 'category')->first();
				if($get_setting && $get_setting->save_or_not == 1){
					User_history::create([
						'user_id' => auth()->user()->id,
						'category_id' => $_GET['business_category']
					]);
				}
			}

			$start_of_month = Carbon::now()->startOfMonth()->toDateString();
			$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
			$user_click_content_data = Point_submission::where('flow_name', 'click_content_done')
				->whereBetween('created_at', [$start_of_month, $end_of_month])
				->get();
			$current_month = Carbon::now()->format('m-Y');
			if(count($user_click_content_data) < $this->get_max_action('click_content') ){
				$flow_submitted = [
					'type' => 'click_content_done',
					'is_submit' => 'yes',
					'flow_result' => 'marketplace_search_done',
					'flow_point' => $this->get_point('click_content'),
					'date' => date('Y-m-d H:i:s'),
					'month' => $current_month,
				];
				$save_points = Point_submission::create([
					'user_id' 			=> auth()->user()->id,
					'pillar_id' 		=> null,
					'flow_name' 		=> 'click_content_done',
					'flow_submitted' 	=> serialize($flow_submitted),
					'final_point' 		=> $this->get_point('click_content'),
					'month' 			=> $current_month
				]);
			}
			// save history end
		}

		elseif(isset($_GET['business_company_category'])){

			$business_company_category = $_GET['business_company_category'];
						
			$user = User::query();
			$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_categories', 'user_categories.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');

			$user->selectRaw('*,business_profiles.id as id');
			$user->groupBy('business_profiles.user_id');
			if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
				isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
				isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
				isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
					$user->where(function ($query) {
						$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
						->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
						->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
						->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
					});
				}
			$show_all = "show_all";

			if(isset($_GET['business_company_category']) && !empty($_GET['business_company_category'])){
				$get_bu_cat_id = Main_categories::where('main_categories.slug', $business_company_category)->first();
				$user->where('users.business_company_category', 'LIKE', "%{$get_bu_cat_id->id}%");
			}
			$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']); 

			if(isset($_GET['business_company_category']) && !empty($_GET['business_company_category'])){
				$get_bg = Main_categories::where('main_categories.slug', $_GET['business_company_category'])->first();
				if($get_bg){

					// save history start
					$refresh_button_pressed = isset($_SERVER['HTTP_CACHE_CONTROL']) && $_SERVER['HTTP_CACHE_CONTROL'] === 'max-age=0';
					if(!$refresh_button_pressed){
						$get_setting = \DB::table('user_history_setting')->where('setting_type', 'main_category')->first();
						if($get_setting && $get_setting->save_or_not == 1){
							User_history::create([
								'user_id' => auth()->user()->id,
								'main_category_name' => $get_bg->id
							]);
						}
					}
					$start_of_month = Carbon::now()->startOfMonth()->toDateString();
					$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
					$user_click_content_data = Point_submission::where('flow_name', 'click_content_done')
						->whereBetween('created_at', [$start_of_month, $end_of_month])
						->get();
					$current_month = Carbon::now()->format('m-Y');
					if(count($user_click_content_data) < $this->get_max_action('click_content') ){
						$flow_submitted = [
							'type' => 'click_content_done',
							'is_submit' => 'yes',
							'flow_result' => 'marketplace_search_done',
							'flow_point' => $this->get_point('click_content'),
							'date' => date('Y-m-d H:i:s'),
							'month' => $current_month,
						];
						$save_points = Point_submission::create([
							'user_id' 			=> auth()->user()->id,
							'pillar_id' 		=> null,
							'flow_name' 		=> 'click_content_done',
							'flow_submitted' 	=> serialize($flow_submitted),
							'final_point' 		=> $this->get_point('click_content'),
							'month' 			=> $current_month
						]);
					}
					// save history end

					$list_bg_color = $get_bg->primary_color;
					$list_card_color = $get_bg->secondary_color;
					$text_color = $get_bg->text_color;
					$list_bg_image = Storage::disk('s3')->url('image/main_categories/'.$get_bg->image);
					$list_bg_description = $get_bg->description;
					$bg_arr = [
						"list_bg_color" => $list_bg_color,
						"list_card_color" => $list_card_color,
						"text_color" => $text_color,
						"list_bg_image" => $list_bg_image,
						"list_bg_description" => $list_bg_description
					];
				}
			}
		}

		else{
			$show_all = "show_all";
			$search_type_text_for_debug = 'not location based show all';
			$user = User::query();
			$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
			->join('user_services', 'user_services.user_id', '=', 'users.id')
			->join('user_categories', 'user_categories.user_id', '=', 'users.id')
			->where('business_profiles.profile_status', '!=','in_progress')
			->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
			$user->selectRaw('*,business_profiles.id as id');
			$user->groupBy('business_profiles.user_id');
			if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
				isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
				isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
				isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
					$user->where(function ($query) {
						$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
						->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
						->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
						->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
					});
				}
			$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);		
	  	}

	  	return view('front.listing',compact('userlist','output','lat','lng','search__type','select__online_or_not', 'show_all','search_type_text_for_debug','bg_arr')); 

	}
	

  	public function listingDetail(Request $request){




		$sp_id = $request->id;
	  	session_start();
	  	$_SESSION['sp_id'] = $request->id;
	  	$userlist = Business_profile::where('id',$request->id)->where('profile_status', '!=','in_progress')->first();


		if($userlist == null){
			return redirect()->route('home');
		}


	   	$gallery=Business_gallery::where('user_id',$userlist->user_id)->paginate(8);
	   	$allgallery=Business_gallery::where('user_id',$userlist->user_id)->get();




		$totalRating = 0;
		$totalCount = 0;
		$totalReview = 0;



	   	$reviews=Partner_review::select('partner_reviews.*',
				'users.firstname',
				'users.lastname',
				'users.email'
			)->leftJoin('users', 'partner_reviews.user_id', '=', 'users.id')
			->leftJoin('business_profiles', 'partner_reviews.partner_id', '=', 'business_profiles.user_id')
			->where('partner_reviews.partner_id', '=', $userlist->user_id)
			->where('business_profiles.integrate_normal_review', '=', 1)
			->orderBy('id', 'desc')
			->get();
		

		
		
			
		$get_user_goo_rev_intg = Business_profile::where('id',$request->id)->where('profile_status', '!=','in_progress')->first()->integrate_google_review;
		$get_gr_details = \DB::table('partner_google_reviews')->select('partner_google_reviews.*')->where('user_id', '=', $userlist->user_id)->first();
		$get_all_google_reviews = [];
		// if($get_gr_details && $get_gr_details->status == 1 && $get_user_goo_rev_intg == 1){
		if($get_gr_details && $get_gr_details->status == 1){
			$get_all_google_reviews = $this->get_partner_review($get_gr_details->api_key, $get_gr_details->place_id);
		}




		foreach ($reviews as $data) {
			if($data['comment'] != '' && $data['comment'] != null){
				$totalReview++;
			}

			$totalCount++;
			$totalRating += $data['rating'];
		}	

		if($totalCount > 0){
			$avg_rating = min(($totalRating / ($totalCount * 5) * 5), 5);
		}else{
			$avg_rating = 0;
		}


	   	$user = $userlist->user;



        // make it clone 
        
 		// return view('front.listing_detail',compact('userlist','gallery','allgallery','user','sp_id','reviews','avg_rating','totalRating','totalReview','get_all_google_reviews')); 
		return view('front.listing_detail_clone',compact('userlist','gallery','allgallery','user','sp_id','reviews','avg_rating','totalRating','totalReview','get_all_google_reviews')); 

  	}


  	public function payNow(Request $request){


		

		if($request->id == 'direct'){
			$partner_id = $request->sp;
		}else{
			$slotlist = User_slot::where('id',$request->id)->first();
			$partner_id = $request->sp;
		}

		$supplier = Business_profile::where('id',$partner_id)->first();

		if($supplier == null){
			return abort(404);
		}

		$get_key = $request->key;

		if(!isset($get_key)){
			return abort(404);
		}

		if($get_key == null || $get_key  == ''){
			return abort(404);
		}

		$selected_current_service = unserialize($supplier->service_categories);
		$selected_current_service_count = count($selected_current_service);
		$key_should_be = $selected_current_service_count - 1;

		if($get_key > $key_should_be || $get_key < 0){
			return abort(404);
		}

		$userinfo1 = User::where('id', $supplier->user_id)->first();

		// get the service provider discount code information if order journey is 1
		$order_journey = 'message_based_journey';
		$get_the_partner_order_journey = $userinfo1->order_journey;
		if($get_the_partner_order_journey == 1){
		   $order_journey = 'discount_based_journey';
			$common_discount_code = 1;
			$check_common_code_condition = Partner_discount_condition::where('partner_id', $supplier->user_id)->first();
			if($check_common_code_condition){
				$common_discount_code = $check_common_code_condition->common_discount_code;
			}

			if($common_discount_code == 0){ 
				$get_partner_discount_code_data = Partner_discount_code::where('partner_id', $supplier->user_id)->where('service_product_key', $get_key)->where('status', 0)->orderBy('id', 'desc')->get();
			}else{ 
				$get_partner_discount_code_data = Partner_discount_code::where('partner_id', $supplier->user_id)->where('status', 0)->orderBy('id', 'desc')->get();
			}

			if(count($get_partner_discount_code_data) > 0){
				$order_journey = 'discount_based_journey';
			}else{
				$order_journey = 'message_based_journey';
			}
		}

		$product_service_key = $get_key;

		$selected_current_service_unserialize = unserialize($supplier->service_categories)[$request->key];

		$amt = '';
		$postcode = '';
		$address = '';

		$partner_perc = '';
		$boco_perc = '';
		$sale_perc = '';
		$full_price = '';
		$actual_price = '';
		$partner_amount = '';
		$bocoflex_amount = '';



		if (isset($request->lockey)) {
			$lockey = $request->lockey;

			if (isset($selected_current_service_unserialize['multi_location']['address'][$lockey])
				&& !empty($selected_current_service_unserialize['multi_location']['address'][$lockey])) {
				$postcode = $selected_current_service_unserialize['multi_location']['address'][$lockey]['postcode'];
				$address = $selected_current_service_unserialize['multi_location']['address'][$lockey]['full_address'];
			} 

			if (isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey])
				&& !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey])) {
				$amt = $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['actual_price'];

				$partner_perc = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_perc']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_perc']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_perc'] : '';

				$boco_perc = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['boco_perc']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['boco_perc']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['boco_perc'] : '';
				
				$sale_perc = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['sale_perc']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['sale_perc']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['sale_perc'] : '';
				
				$full_price = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['full_price']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['full_price']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['full_price'] : '';
				
				$actual_price = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['actual_price']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['actual_price']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['actual_price'] : '';
				
				$partner_amount = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_amount']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_amount']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_amount'] : '';
				
				$bocoflex_amount = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['bocoflex_amount']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['bocoflex_amount']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['bocoflex_amount'] : '';
				
			} 
			elseif (isset($selected_current_service_unserialize['multi_location']['cost'][$lockey])
				&& !empty($selected_current_service_unserialize['multi_location']['cost'][$lockey])) {
				$amt = $selected_current_service_unserialize['multi_location']['cost'][$lockey];
			} 
			else {
				$amt = $selected_current_service_unserialize['price'];
			}
		} 
		elseif (isset($selected_current_service_unserialize['revenue_split']) 
			&& !empty($selected_current_service_unserialize['revenue_split'])
			&& isset($selected_current_service_unserialize['revenue_split']['actual_price'])) {
			$amt = $selected_current_service_unserialize['revenue_split']['actual_price'];

			$partner_perc = isset($selected_current_service_unserialize['revenue_split']['partner_perc']) && !empty($selected_current_service_unserialize['revenue_split']['partner_perc']) ? $selected_current_service_unserialize['revenue_split']['partner_perc'] : '';

			$boco_perc = isset($selected_current_service_unserialize['revenue_split']['boco_perc']) && !empty($selected_current_service_unserialize['revenue_split']['boco_perc']) ? $selected_current_service_unserialize['revenue_split']['boco_perc'] : '';
			
			$sale_perc = isset($selected_current_service_unserialize['revenue_split']['sale_perc']) && !empty($selected_current_service_unserialize['revenue_split']['sale_perc']) ? $selected_current_service_unserialize['revenue_split']['sale_perc'] : '';
			
			$full_price = isset($selected_current_service_unserialize['revenue_split']['full_price']) && !empty($selected_current_service_unserialize['revenue_split']['full_price']) ? $selected_current_service_unserialize['revenue_split']['full_price'] : '';
			
			$actual_price = isset($selected_current_service_unserialize['revenue_split']['actual_price']) && !empty($selected_current_service_unserialize['revenue_split']['actual_price']) ? $selected_current_service_unserialize['revenue_split']['actual_price'] : '';
			
			$partner_amount = isset($selected_current_service_unserialize['revenue_split']['partner_amount']) && !empty($selected_current_service_unserialize['revenue_split']['partner_amount']) ? $selected_current_service_unserialize['revenue_split']['partner_amount'] : '';
			
			$bocoflex_amount = isset($selected_current_service_unserialize['revenue_split']['bocoflex_amount']) && !empty($selected_current_service_unserialize['revenue_split']['bocoflex_amount']) ? $selected_current_service_unserialize['revenue_split']['bocoflex_amount'] : '';
		} 
		else {
			$amt = $selected_current_service_unserialize['price'];
		}


		$final_duration = '';

		if($selected_current_service_unserialize['hours']){
			$final_duration = $selected_current_service_unserialize['hours'] . ' Hours';
		}

		if($selected_current_service_unserialize['hours'] && $selected_current_service_unserialize['minutes']){
			$final_duration = $selected_current_service_unserialize['hours'] .':'.$selected_current_service_unserialize['minutes'] . ' Hours';
		}

		$is_subscription = 0;
		if(isset($selected_current_service_unserialize['service_subscription']) && $selected_current_service_unserialize['service_subscription'] != 0){
			$is_subscription = $selected_current_service_unserialize['service_subscription'];
		}else{
			$is_subscription = 0;
		}

		
		$r_url = str_contains($userinfo1->website, '://') ? $userinfo1->website : 'https://'.$userinfo1->website;
		if(isset($selected_current_service_unserialize['redeem_url']) && $selected_current_service_unserialize['redeem_url'] != ''){
			$r_url = str_contains($selected_current_service_unserialize['redeem_url'], '://') ? $selected_current_service_unserialize['redeem_url'] : 'https://'.$selected_current_service_unserialize['redeem_url'];
		}else{
			$r_url = str_contains($userinfo1->website, '://') ? $userinfo1->website : 'https://'.$userinfo1->website;
		}


		$product_form = 0;
		if(isset($selected_current_service_unserialize['product_form']) && $selected_current_service_unserialize['product_form'] != 0 && $selected_current_service_unserialize['product_form'] != ''){
			$product_form = $selected_current_service_unserialize['product_form'];
		}else{
			$product_form = 0;
		}

		$amt = $amt;

		$service_product_image = url('/image/default-image.jpg');
		if(isset($selected_current_service_unserialize['product_image']) && $selected_current_service_unserialize['product_image'] !=''){
			$service_product_image = url('/image/product/' . $selected_current_service_unserialize['product_image']);
		}
		$service_name = $selected_current_service_unserialize['name'];
		$get_service_status = $selected_current_service_unserialize['service_type'];

		if($get_service_status == 'option1' || $get_service_status == 'option2'){
			$service_status = 'true';
		}

		elseif($get_service_status == 'option3'){
			$service_status = 'false';
		}

		elseif($get_service_status == 'option4'){
			$service_status = 'false';
		}
		
	  	$book_date = '';
	  	if($request->selected_date){
	  		$book_date = $request->selected_date;
	  	}else{
	  		if(isset($_GET['date'])){
	  			$book_date = $_GET['date'];
	  		}
	  	}


	  	$service_currency = 'GBP';
	  	if($request->service_currency){
	  		$service_currency = $request->service_currency;
	  	}else{
	  		if(isset($_GET['currency'])){
	  			$service_currency = $_GET['currency'];
	  		}
	  	}


		$shipping_minimum_days = '';
		$shipping_maximum_days = '';
		$shipping_cost = 0;

		if(isset($selected_current_service_unserialize['shipping_minimum_days']) && $selected_current_service_unserialize['shipping_minimum_days'] != ''){
			$shipping_minimum_days = $selected_current_service_unserialize['shipping_minimum_days'];
		}else{
			$shipping_minimum_days = '';
		}

		if(isset($selected_current_service_unserialize['shipping_maximum_days']) && $selected_current_service_unserialize['shipping_maximum_days'] != ''){
			$shipping_maximum_days = $selected_current_service_unserialize['shipping_maximum_days'];
		}else{
			$shipping_maximum_days = '';
		}

		if(isset($selected_current_service_unserialize['shipping_cost']) && $selected_current_service_unserialize['shipping_cost'] != ''){
			$shipping_cost = $selected_current_service_unserialize['shipping_cost'];
		}else{
			$shipping_cost = 0;
		}


		$rec = '';
		$def_rec = '';
		$pil = '';
		$mo = '';
		if(isset($request->rec) && $request->rec == 1){
			$rec = $request->rec;
		}
		if(isset($request->def_rec) && $request->def_rec == 1){
			$def_rec = $request->def_rec;
		}
		if(isset($request->pil) && $request->pil != ''){
			$pil = $request->pil;
		}
		if(isset($request->mo) && $request->mo != ''){
			$mo = $request->mo;
		}


		session_start();
		$userinfo = array();

		if($request->id == 'direct'){
			$userinfo['start_time'] = null;
			$userinfo['end_time'] = null;
			$userinfo['day'] = null;
			$userinfo['slot_id'] = 0;
		}else{
			$userinfo['start_time'] = $slotlist->start_time;
			$userinfo['end_time'] = $slotlist->end_time;
			$userinfo['day'] = $slotlist->day;
			$userinfo['slot_id'] = $slotlist->id;
		}

		// dd($userinfo);

		$userinfo['amount'] = $amt == "" ? 0 : $amt;
		$userinfo['order_journey'] = $order_journey;
		$userinfo['r_url'] = $r_url;

		$userinfo['bocoflex_amount'] = $bocoflex_amount;
		$userinfo['partner_amount'] = $partner_amount;
		$userinfo['actual_price'] = $actual_price;
		$userinfo['full_price'] = $full_price;
		$userinfo['sale_perc'] = $sale_perc;
		$userinfo['boco_perc'] = $boco_perc;
		$userinfo['partner_perc'] = $partner_perc;

		$userinfo['multi_location_postcode'] = $postcode;
		$userinfo['multi_location_address'] = $address;
		$userinfo['user_id'] = $supplier->user_id;
		$userinfo['user_name'] = isset($userinfo1)?$userinfo1->firstname .' '.$userinfo1->lastname:'';
		$userinfo['business_name'] = isset($userinfo1) ? $userinfo1->business_name : '';
		$userinfo['date'] = $book_date;
		$userinfo['service_name'] = $service_name;
		$userinfo['service_product_image'] = $service_product_image;
		$userinfo['is_subscription'] = $is_subscription;
		$userinfo['product_form'] = $product_form;
		$userinfo['shipping_minimum_days'] = $shipping_minimum_days;
		$userinfo['shipping_maximum_days'] = $shipping_maximum_days;
		$userinfo['shipping_cost'] = $shipping_cost;
		$userinfo['duration'] = $final_duration;
		$userinfo['service_status'] = $service_status;
		$userinfo['currency'] = $service_currency;
		$userinfo['partner_id'] = $supplier->id;
		$userinfo['product_service_key'] = $product_service_key;
		$userinfo['rec'] = $rec;
		$userinfo['def_rec'] = $def_rec;
		$userinfo['mo'] = $mo;
		$userinfo['pil'] = $pil;

		$_SESSION['userinfo'] = $userinfo;

		$authuser = auth()->user();
		$user_company = Ad_company::where('companyslug',$authuser->companyreferrel)->first();

		if(!empty($user_company)){
			if($user_company->company_credit_type != 'company_balance'){
				if($service_currency == 'USD'){
					$wallet_amt = isset($authuser->user_wallets)?$authuser->user_wallets->amount * 1.27:0;
				}else{
					$wallet_amt = isset($authuser->user_wallets)?$authuser->user_wallets->amount:0;
				}
			}else{
				if($service_currency == 'USD'){
					$wallet_amt = isset($user_company->company_credit_amount)?$user_company->company_credit_amount* 1.27:0;
				}else{
					$wallet_amt = isset($user_company->company_credit_amount)?$user_company->company_credit_amount:0;
				}
			}
		}else{
			$wallet_amt = 0;
		}


		$customer_id_payment_id_exist = 0;
		$cart_detail="";
        $Card_detail = Card_detail::where('user_id',$authuser->id)->first();

		if(!empty($Card_detail)){
			$cart_detail=$Card_detail;
			if($cart_detail->customer_id != '' && $cart_detail->payment_id != '' && $cart_detail->customer_id != null && $cart_detail->payment_id != null){
				$customer_id_payment_id_exist = 1;
			}else{
				$customer_id_payment_id_exist = 0;
			}
		}

		$prevoius_charge_exist = 0;
		$user__id = $authuser->id;
		$check_charge = CardPayment::where('user_id', $user__id)->orderBy('id', 'desc')->first();
		if($check_charge){
			$prevoius_charge_exist = 1; 
		}else{
			$prevoius_charge_exist = 0;
		}

		// save history start
		$rec_or_non_rec = null;
		if(isset($rec) && $rec == 1){
			$rec_or_non_rec = 'rec';
		}
		if(isset($def_rec) && $def_rec == 1){
			$rec_or_non_rec = 'def_rec';
		}	
		$get_setting = \DB::table('user_history_setting')->where('setting_type', 'checkout')->first();
		if($get_setting && $get_setting->save_or_not == 1){
			$check_previous = User_history::where('user_id', auth()->user()->id)
				->where('history_type', 'checkout')
				->where('profile_id', $partner_id)
				->where('prod_ser_key', $product_service_key)
				->where('rec_or_non_rec', $rec_or_non_rec)
				->first();
			if(!$check_previous){
				User_history::create([
					'user_id' => auth()->user()->id,
					'history_type' => 'checkout',
					'profile_id' => $partner_id,
					'prod_ser_key' => $product_service_key,
					'rec_or_non_rec' => $rec_or_non_rec,
				]);
			}		
		}
		// save history end

		return view('checkout',compact('wallet_amt','user_company','cart_detail', 'customer_id_payment_id_exist', 'prevoius_charge_exist'));
  	}


	public function pay_now_wallet(Request $request){

		if($request->checkout_type == 'direct'){
			$checkout_process = 'direct';
		}else{
			$checkout_process = 'not_direct';
		}

		$supplier_id = $request->supplier_id;
		$order_journey = $request->order_journey;

		$serialized_revenue_split = null;
		$partner_amount = isset($request->partner_amount) && $request->partner_amount != '' ? $request->partner_amount : null;
		if(isset($request->partner_perc) && $request->partner_perc != '' && isset($request->boco_perc) && $request->boco_perc != ''){
			$current_revenue_split = [
				'partner_perc' => isset($request->partner_perc) && $request->partner_perc != '' ? $request->partner_perc : '',
				'boco_perc' => isset($request->boco_perc) && $request->boco_perc != '' ? $request->boco_perc : '',
				'bocoflex_amount' => isset($request->bocoflex_amount) && $request->bocoflex_amount != '' ? $request->bocoflex_amount : '',
				'partner_amount' => isset($request->partner_amount) && $request->partner_amount != '' ? $request->partner_amount : '',
			];
			$serialized_revenue_split = serialize($current_revenue_split);
		}else{
			$serialized_revenue_split = null;
		}

		$user_id = $request->user_id;
		$user = User::where('id',$user_id)->first();

		$is_subscription = 0;
        $subscription_period = null;
		$subscription_id = null;
		$parent_subscription = null;
		$subscription_for = null;
		$subscription_product_type = null;
		$subscription_start_date = null;
		$subscription_next_date = null;
		$parent_subscription_id = null;
		$is_subscription_cancelled = null;
		$subscription_status = null;

		$customer_id = null;
		$payment_method_id = null;

        if($request->is_subscription != 0){ // subscription exist
            $is_subscription = 1;
            $subscription_period = $request->is_subscription;
			$subscription_id = 'sub_'.rand(10000, 99999).time(); // random generated
			$parent_subscription = 1;	
			$subscription_for = $request->online__services == "option4" ? "Product" : "Service";
			$subscription_product_type = $request->product_form;
			$subscription_start_date = Carbon::parse($request->date)->setTime(now()->hour, now()->minute, now()->second);	
			if($subscription_period == 'monthly'){
				$subscription_next_date = $subscription_start_date->copy()->addMonth();
			}
			if($subscription_period == 'days_7'){
				$subscription_next_date = $subscription_start_date->copy()->addDays(7);
			}
			if($subscription_period == 'days_14'){
				$subscription_next_date = $subscription_start_date->copy()->addDays(14);
			}
			if($subscription_period == 'days_28'){
				$subscription_next_date = $subscription_start_date->copy()->addDays(28);
			}
			$subscription_start_date = $subscription_start_date->toDateTimeString();
			$subscription_next_date = $subscription_next_date->toDateTimeString();
			$parent_subscription_id = null;
			$is_subscription_cancelled = 0;
			$subscription_status = 'active';

			// save the user card
			$check_is_card_saved = Card_detail::where('user_id', $request->user_id)->get();
			if(count($check_is_card_saved) > 0){
				// card is already saved 
			}else{
				$carddetail = Card_detail::create([
					'user_id' => $request->user_id,
					'card_name' => $request->card_name,
					'card_number' => $request->card_number,
					'exp_year' => $request->exp_year,
					'exp_month' => $request->exp_month,
					'cvv' => $request->cvv,
				]);
			}

			// if required - create the customer id and payment id from card token 
			if($request->main_card_token != ''){
				$main_card_token = $request->main_card_token; // get the here here

				// Set your Stripe secret key
				Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

				$sub_user_email = $user->email;
				try {
					// Step 1: Search for the customer in Stripe by email
					$existingCustomers = Customer::all([
						'email' => $sub_user_email,
						'limit' => 1, // To minimize results, as emails are not guaranteed to be unique in Stripe
					]);
					// Check if a customer already exists
					if (count($existingCustomers->data) > 0) {
						$customer = $existingCustomers->data[0]; // Use the existing customer
					} else {
						// Step 2: Create a new customer in Stripe
						$customer = Customer::create([
							'description' => 'Customer for ' . $sub_user_email,
							'email' => $sub_user_email,
						]);
					}
					// Step 3: Create a payment method using the token
					$paymentMethod = PaymentMethod::create([
						'type' => 'card',
						'card' => [
							'token' => $main_card_token, // Card token
						],
					]);
					// Step 4: Attach the payment method to the customer
					$paymentMethod->attach(['customer' => $customer->id]);
					// Step 5: Save the customer ID and payment method ID to the Card_detail table
					$customer_id = $customer->id;
					$payment_method_id = $paymentMethod->id;
					Card_detail::where('user_id', $request->user_id )->update([
						'customer_id' => $customer_id,
						'payment_id' => $payment_method_id
					]);
				} catch (\Exception $e) {
					return response()->json(['error' => $e->getMessage()], 500);
				}
			}
        }

		if($request->checkout_address == "0"){
			$checkout_address_indb = null;
		}else{
			$checkout_address_indb = $request->checkout_address;
		}

	  	if($request->currency == 'USD'){
	  		$amount = round($request->amount * 0.78);
	  		$currency = 'usd';
	  		$card_amt = round($request->card_amt * 0.78);
		  	$total_wallet_amt = round($request->total_wallet_amt * 0.78);
		  	$wallet_deduction = round($request->wallet_deduction * 0.78);
		  	$remain_in_wallet = round($request->remain_in_wallet * 0.78);
	  	}else{
	  		$amount = $request->amount;
	  		$currency = 'gbp';
	  		$card_amt = $request->card_amt;
		  	$total_wallet_amt = $request->total_wallet_amt;
		  	$wallet_deduction = $request->wallet_deduction;
		  	$remain_in_wallet = $request->remain_in_wallet;
	  	}

	  	$user_id = $request->user_id;

	  	$duration = $request->duration;
	  	$is_wallet = $request->is_wallet;
	  	$service_status =$request->servicecat_status;
	  	$service_end = $request->service_end;
	  	$service_start = $request->service_start;
	  	$service_day = $request->service_day;
	  	$company_credit_type = $request->company_credit_type;
	  	$company_id = $request->company_id;

	  	$multi_location_address = $request->multi_location_address;
	  	$multi_location_postcode = $request->multi_location_postcode;

	  	$user = User::where('id',$user_id)->first();
		$supplier_data = User::where('id',$supplier_id)->first();

		$partners = Business_profile::where('user_id',$supplier_id)->first();
		
		$get_data = User_wallet::where('user_id',$user_id )->first();

		if($checkout_process != 'direct'){
			$cal_details_shows  = Calendar_access_token::where('user_id', '=', $supplier_id)->first();
		}

		if($company_credit_type == 'company_balance'){
	  		$amt = abs(round($amount-$total_wallet_amt, 2));
	  		$wallet = Ad_company::where('id',$company_id )->update([
				'company_credit_amount' => $amt
			]);
	  		$company_history = new Company_history;
		    $company_history->user_id = $user_id; 
		    $company_history->company_id = $company_id;
		    $company_history->credit_amt = $amount;
		    $company_history->save();
		}else{
  			$amt = abs(round($amount-$get_data->amount, 2));
			$wallet = User_wallet::where('user_id',$user_id )->update([
				'amount' => $amt
			]);
  		}

		if($wallet){

			$slot_data = [];
			if($request->service_start){
				$slot_data['service_start_time'] = $request->service_start;
				$slot_data['service_end_time'] = $request->service_end;
				$slot_data['service_date'] = $request->date;
			}

			// =============== data saved in User_wallet_history start ===============

	  		$payment_history = new User_wallet_history;
	      	$payment_history->user_id = $user_id;
	      	$payment_history->supplier_id = $supplier_id;
	      	$payment_history->amt_to_be_paid = $amount;
	      	$payment_history->amt_in_wallet = $total_wallet_amt;
	      	$payment_history->remaining_in_wallet = $remain_in_wallet; 
	      	$payment_history->paid_from_card = $card_amt;
	      	$payment_history->shipping_cost = $request->shipping_cost > 0 ? $request->shipping_cost : null;

	      	$payment_history->rec = isset($request->rec) && $request->rec == 1 ? 1 : null;
	      	$payment_history->pillar_id = isset($request->pil) && $request->pil != '' ? $request->pil : null;    

	      	$payment_history->product_service_key = $request->product_service_key != '' ? $request->product_service_key : null;
	      	$payment_history->paid_from_wallet = $amount;
	      	$payment_history->is_wallet = ($is_wallet == 'checked')?1:0; 
	      	$payment_history->service_day = $service_day;
	      	$payment_history->service_start = $service_start;
	      	$payment_history->service_end = $service_end;

	      	$payment_history->multi_location_postcode = $multi_location_postcode;
	      	$payment_history->multi_location_address = $multi_location_address;

	      	$payment_history->revenue_split = $serialized_revenue_split;
			$payment_history->partner_amount = $partner_amount;

	      	$payment_history->status = 'pending';

			$payment_history->is_subscription = $is_subscription;
			$payment_history->subscription_period = $subscription_period;
			$payment_history->subscription_id = $subscription_id;
			$payment_history->parent_subscription = $parent_subscription;
			$payment_history->subscription_for = $subscription_for;
			$payment_history->subscription_product_type = $subscription_product_type;
			$payment_history->subscription_start_date = $subscription_start_date;
			$payment_history->subscription_next_date = $subscription_next_date;
			$payment_history->parent_subscription_id = $parent_subscription_id;
			$payment_history->is_subscription_cancelled = $is_subscription_cancelled;
			$payment_history->subscription_status = $subscription_status;


			if($is_subscription == 1){ // auto acceped for subscription	
				$payment_history->is_accepted = 1;
			}

	      	$payment_history->save();
			// =============== data saved in User_wallet_history end ===============

			$service_product_key = $request->product_service_key;

			if($order_journey == 'discount_based_journey'){

				// check the partner discount code condition
				$common_discount_code = 1;
				$check_common_code_condition = Partner_discount_condition::where('partner_id', $supplier_id)->first();
				if($check_common_code_condition){
					$common_discount_code = $check_common_code_condition->common_discount_code;
				}

				if($common_discount_code == 0){ // check the discount code with service_product_key
					$get_partner_discount_code_data = Partner_discount_code::where('partner_id', $supplier_id)->where('service_product_key', $service_product_key)->where('status', 0)->orderBy('id', 'desc')->get();
				}else{ // check the discount code without service_product_key
					$get_partner_discount_code_data = Partner_discount_code::where('partner_id', $supplier_id)->where('status', 0)->orderBy('id', 'desc')->get();
				}

				if(count($get_partner_discount_code_data) > 0){
					$selected_discount_code = $get_partner_discount_code_data->first();

					User_wallet_history::where('id', $payment_history->id)->update(['discount_code' => $selected_discount_code->discount_code, 'is_accepted' => 1]);
	
					$selected_discount_code->status = 1;
					$selected_discount_code->save();
				}
			}

			if($checkout_process != 'direct'){
				$custm_date = $request->date;
				$custm_slot_id = $request->slot_id;
			}else{
				$custm_date = $request->date;
				$custm_slot_id = null;
			}

			if(isset($request->online__services) && $request->online__services){
			    $ser__type = $request->online__services;
			}else{
			    $ser__type = '';
			}

			// =============== data saved in Booking_table start ===============
	      	$userlist = Booking_table::create([
  				'order_id' => $payment_history->id,
  				'is_subscription' => $is_subscription,
				'user_id' => $user_id,
				'profile_id' => $supplier_id,
				'price' => $amount,
				'shipping_cost' => $request->shipping_cost > 0 ? $request->shipping_cost : null,
				'product_service_key' => $request->product_service_key != '' ? $request->product_service_key : null,
				'type' => $ser__type,
				'booking_date' => $custm_date,
				'slot_id' => $custm_slot_id,
				'service_name' => $request->service_name,
				'checkout_address' => $checkout_address_indb,
				'is_booked' => 1,
				'currency' => $currency,
				'slot_data' => serialize($slot_data),
			]);
			// =============== data saved in Booking_table end ===============

			// =============== data saved in payment_receipt table start ===============
			if($is_subscription == 1){
				$item_name = $request->service_name . ' ('.$subscription_for.' subscription #'.$subscription_id.')';
			}else{
				$item_name = $request->service_name;
			}
			$receipt = Payment_receipt::create([
				'user_id' => $user_id,
				'partner_id' => $supplier_id,
				'receipt_no' => 'REC-ORD-'.$payment_history->id,
				'payment_date' => date('Y-m-d H:i:s'),
				'partner_name' => $supplier_data->firstname,
				'item_name' => $item_name,
				'wallet_amount' => $amount,
				'card_amount' => $card_amt,
				'billing_address' => $checkout_address_indb
		 	]);
			// =============== data saved in payment_receipt table end ===============

			// ========================================================================
			// =========================== save point: start ==========================
			// ========================================================================
		
			$user_id = $request->user_id;
			$rec = ''; 
			$def_rec = ''; 
			$mo = ''; 
			$pil = ''; 

			if(isset($request->rec) && $request->rec == 1){
				$rec = $request->rec;
			}
			if(isset($request->def_rec) && $request->def_rec == 1){
				$def_rec = $request->def_rec;
			}
			if(isset($request->mo) && $request->mo != ''){
				$mo = $request->mo;
				$month_name = \DateTime::createFromFormat('m', $mo)->format('m-Y');
			}
			if(isset($request->pil) && $request->pil != ''){
				$pil = $request->pil; 
			}

			// ======== Save default_action point ========
			if($def_rec == 1){
				$default_action_point = $this->get_point('default_action');
				$start_of_month = Carbon::now()->startOfMonth()->toDateString();
				$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
				$user_default_action_data = Point_submission::where('flow_name', 'default_action')
					->whereBetween('created_at', [$start_of_month, $end_of_month])
					->get();
				$current_month = Carbon::now()->format('m-Y');
				if(count($user_default_action_data) < $this->get_max_action('default_action') ){
					$flow_submitted = [];
					$flow_submitted = [
						'type' => 'default_action',
						'is_submit' => 'yes',
						'flow_result' => 'default_action',
						'flow_point' => $default_action_point,
						'date' => date('Y-m-d H:i:s'),
						'month' => $current_month,
					];
					$save_points = Point_submission::create([
						'user_id' 			=> $user_id,
						'pillar_id' 		=> null,
						'flow_name' 		=> 'default_action',
						'flow_submitted' 	=> serialize($flow_submitted),
						'final_point' 		=> $default_action_point,
						'month' 			=> $current_month
					]);
				}
			}

			// ======== Save additional_bookings point ========
			if($rec == '' && $def_rec == '' && $pil == ''){
				$additional_bookings_point = $this->get_point('additional_bookings');
				$start_of_month = Carbon::now()->startOfMonth()->toDateString();
				$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
				$user_additional_bookings_data = Point_submission::where('flow_name', 'additional_bookings')
					->whereBetween('created_at', [$start_of_month, $end_of_month])
					->get();
				$current_month = Carbon::now()->format('m-Y');
				if(count($user_additional_bookings_data) < $this->get_max_action('additional_bookings') ){
					$flow_submitted = [];
					$flow_submitted = [
						'type' => 'additional_bookings',
						'is_submit' => 'yes',
						'flow_result' => 'additional_bookings',
						'flow_point' => $additional_bookings_point,
						'date' => date('Y-m-d H:i:s'),
						'month' => $current_month,
					];
					$save_points = Point_submission::create([
						'user_id' 			=> $user_id,
						'pillar_id' 		=> null,
						'flow_name' 		=> 'additional_bookings',
						'flow_submitted' 	=> serialize($flow_submitted),
						'final_point' 		=> $additional_bookings_point,
						'month' 			=> $current_month
					]);
				}
			}

			// ======== Save subscribe_to_a_service_plan point ========
			if($request->is_subscription != 0){
				$subscribe_to_a_service_plan_point = $this->get_point('subscribe_to_a_service_plan');
				$start_of_month = Carbon::now()->startOfMonth()->toDateString();
				$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
				$user_subscribe_to_a_service_plan_data = Point_submission::where('flow_name', 'subscribe_to_a_service_plan')
					->whereBetween('created_at', [$start_of_month, $end_of_month])
					->get();
				$current_month = Carbon::now()->format('m-Y');
				if(count($user_subscribe_to_a_service_plan_data) < 1 ){
					$flow_submitted = [];
					$flow_submitted = [
						'type' => 'subscribe_to_a_service_plan',
						'is_submit' => 'yes',
						'flow_result' => 'subscribe_to_a_service_plan',
						'flow_point' => $subscribe_to_a_service_plan_point,
						'date' => date('Y-m-d H:i:s'),
						'month' => $current_month,
					];
					$save_points = Point_submission::create([
						'user_id' 			=> $user_id,
						'pillar_id' 		=> null,
						'flow_name' 		=> 'subscribe_to_a_service_plan',
						'flow_submitted' 	=> serialize($flow_submitted),
						'final_point' 		=> $subscribe_to_a_service_plan_point,
						'month' 			=> $current_month
					]);
				}
			}

			// ======== Save three_plus_purchases_in_one_pillar point ========
			// ======== Save purchase_product_service_in_a_pillar point ========
			if($pil != '' && $rec != ''){
				$start_of_month = Carbon::now()->startOfMonth()->toDateString();
				$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
				$get_user_pillar_purchase_data = User_wallet_history::where('user_id', $user_id)
					->whereNotNull('pillar_id')
					->where('pillar_id', $pil)
					->whereBetween('created_at', [$start_of_month, $end_of_month])
					->get();

				// ========= three_plus_purchases_in_one_pillar ========= 
				if(count($get_user_pillar_purchase_data) > 3){
					$three_plus_purchases_in_one_pillar_point = $this->get_point('three_plus_purchases_in_one_pillar');
					$user_three_plus_purchases_in_one_pillar_data = Point_submission::where('flow_name', 'three_plus_purchases_in_one_pillar')
						->whereBetween('created_at', [$start_of_month, $end_of_month])
						->get();
					$current_month = Carbon::now()->format('m-Y');
					if(count($user_three_plus_purchases_in_one_pillar_data) < 1 ){
						$flow_submitted = [];
						$flow_submitted = [
							'type' => 'three_plus_purchases_in_one_pillar',
							'is_submit' => 'yes',
							'flow_result' => 'three_plus_purchases_in_one_pillar',
							'flow_point' => $three_plus_purchases_in_one_pillar_point,
							'date' => date('Y-m-d H:i:s'),
							'month' => $current_month,
						];
						$save_points = Point_submission::create([
							'user_id' 			=> $user_id,
							'pillar_id' 		=> $pil,
							'flow_name' 		=> 'three_plus_purchases_in_one_pillar',
							'flow_submitted' 	=> serialize($flow_submitted),
							'final_point' 		=> $three_plus_purchases_in_one_pillar_point,
							'month' 			=> $current_month
						]);
					}
				}

				// ========= purchase_product_service_in_a_pillar =========
				if(count($get_user_pillar_purchase_data) == 0){
					$purchase_product_service_in_a_pillar_point = $this->get_point('purchase_product_service_in_a_pillar');
					$user_purchase_product_service_in_a_pillar_data = Point_submission::where('flow_name', 'purchase_product_service_in_a_pillar')
						->whereBetween('created_at', [$start_of_month, $end_of_month])
						->get();
					$current_month = Carbon::now()->format('m-Y');
					if(count($user_purchase_product_service_in_a_pillar_data) < $this->get_max_action('purchase_product_service_in_a_pillar') ){
						$flow_submitted = [];
						$flow_submitted = [
							'type' => 'purchase_product_service_in_a_pillar',
							'is_submit' => 'yes',
							'flow_result' => 'purchase_product_service_in_a_pillar',
							'flow_point' => $purchase_product_service_in_a_pillar_point,
							'date' => date('Y-m-d H:i:s'),
							'month' => $current_month,
						];
						$save_points = Point_submission::create([
							'user_id' 			=> $user_id,
							'pillar_id' 		=> $pil,
							'flow_name' 		=> 'purchase_product_service_in_a_pillar',
							'flow_submitted' 	=> serialize($flow_submitted),
							'final_point' 		=> $purchase_product_service_in_a_pillar_point,
							'month' 			=> $current_month
						]);
					}
				}
			}

			// ======== Save rebook_a_previous_product_service point ========
			if($request->supplier_id != '' && $request->product_service_key != ''){
				$start_of_month = Carbon::now()->startOfMonth()->toDateString();
				$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
				$get_user_previous_product_service_purchase_data = User_wallet_history::where('user_id', $user_id)
					->where('supplier_id', $request->supplier_id)
					->where('product_service_key', $request->product_service_key)
					->whereBetween('created_at', [$start_of_month, $end_of_month])
					->get();
				if(count($get_user_previous_product_service_purchase_data) > 0){
					$rebook_a_previous_product_service_point = $this->get_point('rebook_a_previous_product_service');
					$user_rebook_a_previous_product_service_data = Point_submission::where('flow_name', 'rebook_a_previous_product_service')
						->whereBetween('created_at', [$start_of_month, $end_of_month])
						->get();
					$current_month = Carbon::now()->format('m-Y');
					if(count($user_rebook_a_previous_product_service_data) < $this->get_max_action('rebook_a_previous_product_service') ){
						$flow_submitted = [];
						$flow_submitted = [
							'type' => 'rebook_a_previous_product_service',
							'is_submit' => 'yes',
							'flow_result' => 'rebook_a_previous_product_service',
							'flow_point' => $rebook_a_previous_product_service_point,
							'date' => date('Y-m-d H:i:s'),
							'month' => $current_month,
						];
						$save_points = Point_submission::create([
							'user_id' 			=> $user_id,
							'pillar_id' 		=> null,
							'flow_name' 		=> 'rebook_a_previous_product_service',
							'flow_submitted' 	=> serialize($flow_submitted),
							'final_point' 		=> $rebook_a_previous_product_service_point,
							'month' 			=> $current_month
						]);
					}
				}
			}

			// ========================================================================
			// ============================= save points: end =========================
			// ========================================================================

			// ========== clear the abendand checkout data start ==========
			$business_profile_id = $partners->id;
			if($business_profile_id){
				$service_product_key = $service_product_key;
				$history_type = "checkout";
				$check_checkout_data = User_history::where('user_id', $user_id)->where('profile_id', $business_profile_id)->where('prod_ser_key', $service_product_key)->where('history_type', $history_type)->first();
				if($check_checkout_data){
					User_history::where('user_id', $user_id)->where('profile_id', $business_profile_id)->where('prod_ser_key', $service_product_key)->where('history_type', $history_type)->delete();
				}
			}
			// ========== clear the abendand checkout data end ==========

			$method = '';
			if($payment_history->is_wallet == 1 && $card_amt > 0){
				$method = 'Wallet & Card';
			}
			elseif($payment_history->is_wallet == 1){
				$method = 'Wallet';
			}
			elseif($card_amt > 0){
				$method = 'Card';
			}

			$get_discount_code = User_wallet_history::where('id', $payment_history->id)->first();
			$discount_code_enabled = 'not';
			$main_discount_code = '';
			if($get_discount_code->discount_code != '' && $get_discount_code->discount_code != null){
				$discount_code_enabled = 'yes';
				$main_discount_code = $get_discount_code->discount_code;
			}

			$rd_url = str_contains($supplier_data->website, '://') ? $supplier_data->website : 'https://'.$supplier_data->website;
			if(isset($request->r_url) && $request->r_url != ''){
				$rd_url = str_contains($request->r_url, '://') ? $request->r_url : 'https://'.$request->r_url;
			}

			// =============== send product email start ===============
			if($request->online__services == 'option4' && $is_subscription == 0){ // option 4 is product and it is always direct checkout 

				// =========== send product email notification to user start ===========
				if($discount_code_enabled == 'yes'){
					$product_user_data = [
						'discount_code_enabled' => 'yes',
						'discount_code' => $main_discount_code,
						'partner_website' => $rd_url, 
						'subject' => 'Your booking with '.$supplier_data->business_name.' is ready',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'order_id' => 'ORD-'.$payment_history->id,
						'order_date' => date('d M, Y', strtotime($custm_date)),
						'partner_name' => $supplier_data->firstname,
						'product_name' => $request->service_name,
						'quantity' => 1,
						'shipping_address' => $checkout_address_indb,
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_product_email_user = Mail::send(['html' => 'email.user.product_email_with_voucher'], $product_user_data, function($message_product_user_data) use ($product_user_data) {
							$message_product_user_data->to($product_user_data['email'])->subject($product_user_data['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					} catch (\Exception $e) {
						\Log::error('product email Voucher email error: ' . $e->getMessage());
					}
				} else {
					$product_user_data = [
						'subject' => 'Your request with '. $supplier_data->business_name .' has been sent',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'order_id' => 'ORD-'.$payment_history->id,
						'order_date' => date('d M, Y', strtotime($custm_date)),
						'partner_name' => $supplier_data->firstname,
						'product_name' => $request->service_name,
						'quantity' => 1,
						'shipping_address' => $checkout_address_indb,
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_product_email_user = Mail::send(['html' => 'email.user.product_email'], $product_user_data, function($message_product_user_data) use ($product_user_data) {
							$message_product_user_data->to($product_user_data['email'])->subject($product_user_data['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					} catch (\Exception $e) {
						\Log::error('product email error: ' . $e->getMessage());
					}
				}
				// =========== send product email notification to user end ===========

				// =========== send product email notification to partner start ===========
				if(isset($request->product_form) && $request->product_form == 'physical'){
					$product_partner_data = [
						'subject' => 'New product order received!',
						'email' => $supplier_data->email,
						// 'partner_name' => $supplier_data->firstname,
						'partner_name' => $supplier_data->business_name,
						'customer_name' => $user->firstname .' '. $user->lastname,
						'order_id' => 'ORD-'.$payment_history->id,
						'quantity' => 1,
						'shipping_address' => $checkout_address_indb,
						'product_name' => $request->service_name,
						'total_amount' => '£'.$amount,
						'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
						'business_name' => $supplier_data->business_name
					];
					// ==== uc =======
					// try {
					// 	$send_product_email_partner = Mail::send(['html' => 'email.partner.physical_product_email'], $product_partner_data, function($message_product_partner_data) use ($product_partner_data) {
					// 		$message_product_partner_data->to($product_partner_data['email'])->subject($product_partner_data['subject']);
					// 	});
					// } catch (Swift_RfcComplianceException $e) {
					// 	\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
					// 	// return Redirect::back();
					// } catch (\Exception $e) {
					// 	\Log::error('product physical email error: ' . $e->getMessage());
					// }
					// ==== uc =======
				}else{
					$product_partner_data = [
						'subject' => 'New digital product order received',
						'email' => $supplier_data->email,
						// 'partner_name' => $supplier_data->firstname,
						'partner_name' => $supplier_data->business_name,
						'customer_name' => $user->firstname .' '. $user->lastname,
						'order_id' => 'ORD-'.$payment_history->id,
						'quantity' => 1,
						'shipping_address' => $checkout_address_indb,
						'product_name' => $request->service_name,
						'total_amount' => '£'.$amount,
						'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
						'business_name' => $supplier_data->business_name
					];
					// ==== uc =======
					// try {
					// 	$send_product_email_partner = Mail::send(['html' => 'email.partner.digital_product_email'], $product_partner_data, function($message_product_partner_data) use ($product_partner_data) {
					// 		$message_product_partner_data->to($product_partner_data['email'])->subject($product_partner_data['subject']);
					// 	});
					// }catch (Swift_RfcComplianceException $e) {
					// 	\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
					// 	// return Redirect::back();
					// } catch (\Exception $e) {
					// 	\Log::error('product digital email error: ' . $e->getMessage());
					// }
					// ==== uc =======
				}
				// =========== send product email notification to partner end ===========

			}
			// =============== send product email end ===============


			// =============== send service email with calendar start ===============
			if($request->online__services != 'option4' && $checkout_process != 'direct' && $is_subscription == 0){ 

				// =========== send service email with Calendar notification to user start ===========
				if($discount_code_enabled == 'yes'){
					$service_user_data_with_cal = [
						'discount_code_enabled' => 'yes',
						'discount_code' => $main_discount_code,
						'partner_website' => $rd_url,  
						'subject' => 'Your booking with '.$supplier_data->business_name.' is ready',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'service_name' => $request->service_name,
						'booking_number' => 'ORD-'.$payment_history->id,
						'booking_date' => date('d M, Y', strtotime($custm_date)),
						'service_datetime' => date('d M, Y', strtotime($custm_date)) . ' ' . $payment_history->service_start,
						'partner_name' => $supplier_data->firstname,
						'service_provider_name' => $supplier_data->firstname,
						'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
						'online_service_link' => '',
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_service_with_cal_email_user = Mail::send(['html' => 'email.user.service_email_with_voucher_code_cal'], $service_user_data_with_cal, function($message_service_user_data_with_cal) use ($service_user_data_with_cal) {
							$message_service_user_data_with_cal->to($service_user_data_with_cal['email'])->subject($service_user_data_with_cal['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					}catch (\Exception $e) {
						\Log::error('service email with Calendar email error: ' . $e->getMessage());
					}
				}else{
					$service_user_data_with_cal = [
						'discount_code_enabled' => 'not',
						'subject' => 'Your request with '.$supplier_data->business_name.' has been sent',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'service_name' => $request->service_name,
						'booking_number' => 'ORD-'.$payment_history->id,
						'booking_date' => date('d M, Y', strtotime($custm_date)),
						'service_datetime' => date('d M, Y', strtotime($custm_date)) . ' ' . $payment_history->service_start,
						'partner_name' => $supplier_data->firstname,
						'service_provider_name' => $supplier_data->firstname,
						'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
						'online_service_link' => '',
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_service_with_cal_email_user = Mail::send(['html' => 'email.user.service_email_with_cal'], $service_user_data_with_cal, function($message_service_user_data_with_cal) use ($service_user_data_with_cal) {
							$message_service_user_data_with_cal->to($service_user_data_with_cal['email'])->subject($service_user_data_with_cal['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					}catch (\Exception $e) {
						\Log::error('service email with Calendar email error: ' . $e->getMessage());
					}
				}
				// =========== send service email with Calendar notification to user end ===========

				// =========== send service email with Calendar notification to partner start ===========
				$service_partner_data_with_cal = [
					'subject' => 'New service request received',
					'email' => $supplier_data->email,
					'service_name' => $request->service_name,
					'buyer' => $user->firstname,
					'order_number' => 'ORD-'.$payment_history->id,
					'quantity' => 1,
					'duration' => $duration,
					// 'partner_name' => $supplier_data->firstname,
					'partner_name' => $supplier_data->business_name,
					'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
					'business_name' => $supplier_data->business_name
				];
				// ==== uc =======
				// try {
				// 	$send_service_with_cal_email_partner = Mail::send(['html' => 'email.partner.service_email_with_cal'], $service_partner_data_with_cal, function($message_service_partner_data_with_cal) use ($service_partner_data_with_cal) {
				// 		$message_service_partner_data_with_cal->to($service_partner_data_with_cal['email'])->subject($service_partner_data_with_cal['subject']);
				// 	});
				// } catch (Swift_RfcComplianceException $e) {
				// 	\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
				// 	// return Redirect::back();
				// }catch (\Exception $e) {
				// 	\Log::error('service email with Calendar email error: ' . $e->getMessage());
				// }
				// ==== uc =======
				// =========== send service email with Calendar notification to partner end ===========
			}
			// =============== send service email with calendar end ===============

			// =============== send service email without calendar start ===============
			if($request->online__services != 'option4' && $checkout_process == 'direct' && $is_subscription == 0){ 

				// =========== send service email without Calendar notification to user start ===========
				if($discount_code_enabled == 'yes'){
					$service_user_data_without_cal = [
						'discount_code_enabled' => 'yes',
						'discount_code' => $main_discount_code,
						'partner_website' => $rd_url,
						'subject' => 'Your booking with '.$supplier_data->business_name.' is ready',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'service_name' => $request->service_name,
						'booking_number' => 'ORD-'.$payment_history->id,
						'partner_name' => $supplier_data->firstname,
						'service_provider_name' => $supplier_data->firstname,
						'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
						'online_service_link' => '',
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_service_without_cal_email_user = Mail::send(['html' => 'email.user.service_email_without_voucher_code_cal'], $service_user_data_without_cal, function($message_service_user_data_without_cal) use ($service_user_data_without_cal) {
							$message_service_user_data_without_cal->to($service_user_data_without_cal['email'])->subject($service_user_data_without_cal['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					}catch (\Exception $e) {
						\Log::error('service email without calendar email error: ' . $e->getMessage());
					}
				}else{
					$service_user_data_without_cal = [
						'discount_code_enabled' => 'not',
						'subject' => 'Your request with '.$supplier_data->business_name.' has been sent',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'service_name' => $request->service_name,
						'booking_number' => 'ORD-'.$payment_history->id,
						'partner_name' => $supplier_data->firstname,
						'service_provider_name' => $supplier_data->firstname,
						'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
						'online_service_link' => '',
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_service_without_cal_email_user = Mail::send(['html' => 'email.user.service_email_without_cal'], $service_user_data_without_cal, function($message_service_user_data_without_cal) use ($service_user_data_without_cal) {
							$message_service_user_data_without_cal->to($service_user_data_without_cal['email'])->subject($service_user_data_without_cal['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					}catch (\Exception $e) {
						\Log::error('service email without calendar email error: ' . $e->getMessage());
					}
				}
				// =========== send service email without Calendar notification to user end ===========

				// =========== send service email without Calendar notification to partner start ===========
				$service_partner_data_without_cal = [
					'subject' => 'New service request received',
					'email' => $supplier_data->email,
					'service_name' => $request->service_name,
					'buyer' => $user->firstname,
					'order_number' => 'ORD-'.$payment_history->id,
					'quantity' => 1,
					'duration' => $duration,
					// 'partner_name' => $supplier_data->firstname,
					'partner_name' => $supplier_data->business_name,
					'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
					'business_name' => $supplier_data->business_name
				];
				// ==== uc =======
				// try{
				// 	$send_service_without_cal_email_partner = Mail::send(['html' => 'email.partner.service_email_without_cal'], $service_partner_data_without_cal, function($message_service_partner_data_without_cal) use ($service_partner_data_without_cal) {
				// 		$message_service_partner_data_without_cal->to($service_partner_data_without_cal['email'])->subject($service_partner_data_without_cal['subject']);
				// 	});
				// } catch (Swift_RfcComplianceException $e) {
				// 	\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
				// 	// return Redirect::back();
				// }catch (\Exception $e) {
				// 	\Log::error('service email without calendar email error: ' . $e->getMessage());
				// }
				// ==== uc =======
				// =========== send service email without Calendar notification to partner end ===========

			}
			// =============== send service email without calendar end ===============


			// ==============================================================
			// =============== send subscription emails start ===============
			// ==============================================================

			if($is_subscription == 1){
				$item_name = $request->service_name . ' ('.$subscription_for.' subscription #'.$subscription_id.')';
			}else{
				$item_name = $request->service_name;
			}

			// =============== send product email start ===============
			if($request->online__services == 'option4' && $is_subscription == 1){ // option 4 is product and it is always direct checkout 

				// =========== send product email notification to user start ===========
				if($discount_code_enabled == 'yes'){
					$product_user_data = [
						'discount_code_enabled' => 'yes',
						'discount_code' => $main_discount_code,
						'partner_website' => $rd_url, 
						'subject' => 'Your booking with '.$supplier_data->business_name.' is ready',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'order_id' => 'ORD-'.$payment_history->id,
						'order_date' => date('d M, Y', strtotime($custm_date)),
						'partner_name' => $supplier_data->firstname,
						'product_name' => $item_name,
						'quantity' => 1,
						'shipping_address' => $checkout_address_indb,
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_product_email_user = Mail::send(['html' => 'email.user.product_email_with_voucher'], $product_user_data, function($message_product_user_data) use ($product_user_data) {
							$message_product_user_data->to($product_user_data['email'])->subject($product_user_data['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					} catch (\Exception $e) {
						\Log::error('product email Voucher email error: ' . $e->getMessage());
					}
				} else {
					$product_user_data = [
						'subject' => 'Your request with '. $supplier_data->business_name .' has been sent',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'order_id' => 'ORD-'.$payment_history->id,
						'order_date' => date('d M, Y', strtotime($custm_date)),
						'partner_name' => $supplier_data->firstname,
						'product_name' => $item_name,
						'quantity' => 1,
						'shipping_address' => $checkout_address_indb,
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_product_email_user = Mail::send(['html' => 'email.user.product_email'], $product_user_data, function($message_product_user_data) use ($product_user_data) {
							$message_product_user_data->to($product_user_data['email'])->subject($product_user_data['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					} catch (\Exception $e) {
						\Log::error('product email error: ' . $e->getMessage());
					}
				}
				// =========== send product email notification to user end ===========

				// =========== send product email notification to partner start ===========
				if(isset($request->product_form) && $request->product_form == 'physical'){
					$product_partner_data = [
						'subject' => 'New product order received!',
						'email' => $supplier_data->email,
						// 'partner_name' => $supplier_data->firstname,
						'partner_name' => $supplier_data->business_name,
						'customer_name' => $user->firstname .' '. $user->lastname,
						'order_id' => 'ORD-'.$payment_history->id,
						'quantity' => 1,
						'shipping_address' => $checkout_address_indb,
						'product_name' => $item_name,
						'total_amount' => '£'.$amount,
						'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
						'business_name' => $supplier_data->business_name
					];
					// ==== uc =======
					// try {
					// 	$send_product_email_partner = Mail::send(['html' => 'email.partner.physical_product_email'], $product_partner_data, function($message_product_partner_data) use ($product_partner_data) {
					// 		$message_product_partner_data->to($product_partner_data['email'])->subject($product_partner_data['subject']);
					// 	});
					// } catch (Swift_RfcComplianceException $e) {
					// 	\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
					// 	// return Redirect::back();
					// } catch (\Exception $e) {
					// 	\Log::error('product physical email error: ' . $e->getMessage());
					// }
					// ==== uc =======
				}else{
					$product_partner_data = [
						'subject' => 'New digital product order received',
						'email' => $supplier_data->email,
						// 'partner_name' => $supplier_data->firstname,
						'partner_name' => $supplier_data->business_name,
						'customer_name' => $user->firstname .' '. $user->lastname,
						'order_id' => 'ORD-'.$payment_history->id,
						'quantity' => 1,
						'shipping_address' => $checkout_address_indb,
						'product_name' => $item_name,
						'total_amount' => '£'.$amount,
						'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
						'business_name' => $supplier_data->business_name
					];
					// ==== uc =======
					// try {
					// 	$send_product_email_partner = Mail::send(['html' => 'email.partner.digital_product_email'], $product_partner_data, function($message_product_partner_data) use ($product_partner_data) {
					// 		$message_product_partner_data->to($product_partner_data['email'])->subject($product_partner_data['subject']);
					// 	});
					// }catch (Swift_RfcComplianceException $e) {
					// 	\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
					// 	// return Redirect::back();
					// } catch (\Exception $e) {
					// 	\Log::error('product digital email error: ' . $e->getMessage());
					// }
					// ==== uc =======
				}
				// =========== send product email notification to partner end ===========

			}
			// =============== send product email end ===============

			// =============== send service email with calendar start ===============
			if($request->online__services != 'option4' && $checkout_process != 'direct' && $is_subscription == 1){ 

				// =========== send service email with Calendar notification to user start ===========
				if($discount_code_enabled == 'yes'){
					$service_user_data_with_cal = [
						'discount_code_enabled' => 'yes',
						'discount_code' => $main_discount_code,
						'partner_website' => $rd_url,  
						'subject' => 'Your booking with '.$supplier_data->business_name.' is ready',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'service_name' => $item_name,
						'booking_number' => 'ORD-'.$payment_history->id,
						'booking_date' => date('d M, Y', strtotime($custm_date)),
						'service_datetime' => date('d M, Y', strtotime($custm_date)) . ' ' . $payment_history->service_start,
						'partner_name' => $supplier_data->firstname,
						'service_provider_name' => $supplier_data->firstname,
						'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
						'online_service_link' => '',
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_service_with_cal_email_user = Mail::send(['html' => 'email.user.service_email_with_voucher_code_cal'], $service_user_data_with_cal, function($message_service_user_data_with_cal) use ($service_user_data_with_cal) {
							$message_service_user_data_with_cal->to($service_user_data_with_cal['email'])->subject($service_user_data_with_cal['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					}catch (\Exception $e) {
						\Log::error('service email with Calendar email error: ' . $e->getMessage());
					}
				}else{
					$service_user_data_with_cal = [
						'discount_code_enabled' => 'not',
						'subject' => 'Your request with '.$supplier_data->business_name.' has been sent',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'service_name' => $item_name,
						'booking_number' => 'ORD-'.$payment_history->id,
						'booking_date' => date('d M, Y', strtotime($custm_date)),
						'service_datetime' => date('d M, Y', strtotime($custm_date)) . ' ' . $payment_history->service_start,
						'partner_name' => $supplier_data->firstname,
						'service_provider_name' => $supplier_data->firstname,
						'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
						'online_service_link' => '',
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_service_with_cal_email_user = Mail::send(['html' => 'email.user.service_email_with_cal'], $service_user_data_with_cal, function($message_service_user_data_with_cal) use ($service_user_data_with_cal) {
							$message_service_user_data_with_cal->to($service_user_data_with_cal['email'])->subject($service_user_data_with_cal['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					}catch (\Exception $e) {
						\Log::error('service email with Calendar email error: ' . $e->getMessage());
					}
				}
				// =========== send service email with Calendar notification to user end ===========

				// =========== send service email with Calendar notification to partner start ===========
				$service_partner_data_with_cal = [
					'subject' => 'New service request received',
					'email' => $supplier_data->email,
					'service_name' => $item_name,
					'buyer' => $user->firstname,
					'order_number' => 'ORD-'.$payment_history->id,
					'quantity' => 1,
					'duration' => $duration,
					// 'partner_name' => $supplier_data->firstname,
					'partner_name' => $supplier_data->business_name,
					'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
					'business_name' => $supplier_data->business_name
				];
				// ==== uc =======
				// try {
				// 	$send_service_with_cal_email_partner = Mail::send(['html' => 'email.partner.service_email_with_cal'], $service_partner_data_with_cal, function($message_service_partner_data_with_cal) use ($service_partner_data_with_cal) {
				// 		$message_service_partner_data_with_cal->to($service_partner_data_with_cal['email'])->subject($service_partner_data_with_cal['subject']);
				// 	});
				// } catch (Swift_RfcComplianceException $e) {
				// 	\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
				// 	// return Redirect::back();
				// }catch (\Exception $e) {
				// 	\Log::error('service email with Calendar email error: ' . $e->getMessage());
				// }
				// ==== uc =======
				// =========== send service email with Calendar notification to partner end ===========

			}
			// =============== send service email with calendar end ===============

			// =============== send service email without calendar start ===============
			if($request->online__services != 'option4' && $checkout_process == 'direct' && $is_subscription == 1){ 

				// =========== send service email without Calendar notification to user start ===========
				if($discount_code_enabled == 'yes'){
					$service_user_data_without_cal = [
						'discount_code_enabled' => 'yes',
						'discount_code' => $main_discount_code,
						'partner_website' => $rd_url,
						'subject' => 'Your booking with '.$supplier_data->business_name.' is ready',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'service_name' => $item_name,
						'booking_number' => 'ORD-'.$payment_history->id,
						'partner_name' => $supplier_data->firstname,
						'service_provider_name' => $supplier_data->firstname,
						'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
						'online_service_link' => '',
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_service_without_cal_email_user = Mail::send(['html' => 'email.user.service_email_without_voucher_code_cal'], $service_user_data_without_cal, function($message_service_user_data_without_cal) use ($service_user_data_without_cal) {
							$message_service_user_data_without_cal->to($service_user_data_without_cal['email'])->subject($service_user_data_without_cal['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					}catch (\Exception $e) {
						\Log::error('service email without calendar email error: ' . $e->getMessage());
					}
				}else{
					$service_user_data_without_cal = [
						'discount_code_enabled' => 'not',
						'subject' => 'Your request with '.$supplier_data->business_name.' has been sent',
						'email' => $user->email,
						'user_name' => $user->firstname,
						'service_name' => $item_name,
						'booking_number' => 'ORD-'.$payment_history->id,
						'partner_name' => $supplier_data->firstname,
						'service_provider_name' => $supplier_data->firstname,
						'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
						'online_service_link' => '',
						'payment_method' => $method,
						'total_amount' => '£'.$amount,
						'business_name' => $supplier_data->business_name
					];
					try {
						$send_service_without_cal_email_user = Mail::send(['html' => 'email.user.service_email_without_cal'], $service_user_data_without_cal, function($message_service_user_data_without_cal) use ($service_user_data_without_cal) {
							$message_service_user_data_without_cal->to($service_user_data_without_cal['email'])->subject($service_user_data_without_cal['subject']);
						});
					} catch (Swift_RfcComplianceException $e) {
						\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
						// return Redirect::back();
					}catch (\Exception $e) {
						\Log::error('service email without calendar email error: ' . $e->getMessage());
					}
				}
				// =========== send service email without Calendar notification to user end ===========






				// =========== send service email without Calendar notification to partner start ===========
				$service_partner_data_without_cal = [
					'subject' => 'New service request received',
					'email' => $supplier_data->email,
					'service_name' => $item_name,
					'buyer' => $user->firstname,
					'order_number' => 'ORD-'.$payment_history->id,
					'quantity' => 1,
					'duration' => $duration,
					// 'partner_name' => $supplier_data->firstname,
					'partner_name' => $supplier_data->business_name,
					'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
					'business_name' => $supplier_data->business_name
				];
				// ==== uc =======
				// try{
				// 	$send_service_without_cal_email_partner = Mail::send(['html' => 'email.partner.service_email_without_cal'], $service_partner_data_without_cal, function($message_service_partner_data_without_cal) use ($service_partner_data_without_cal) {
				// 		$message_service_partner_data_without_cal->to($service_partner_data_without_cal['email'])->subject($service_partner_data_without_cal['subject']);
				// 	});
				// } catch (Swift_RfcComplianceException $e) {
				// 	\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
				// 	// return Redirect::back();
				// }catch (\Exception $e) {
				// 	\Log::error('service email without calendar email error: ' . $e->getMessage());
				// }
				// ==== uc =======
				// =========== send service email without Calendar notification to partner end ===========





			}
			// =============== send service email without calendar end ===============

			// ==============================================================
			// =============== send subscription emails end ===============
			// ==============================================================

			
			// =============== payment receipt email to user start ===============
			if($is_subscription == 1){
				$item_name = $request->service_name . ' ('.$subscription_for.' subscription #'.$subscription_id.')';
			}else{
				$item_name = $request->service_name;
			}
            $receipt_data = [
				'subject' => 'Payment received – thank you',
				'email' => $user->email,
				'user_name' => $user->firstname,
				'user_id' => $user_id,
				'partner_id' => $supplier_id,
				'receipt_no' => 'REC-ORD-'.$payment_history->id,
				'payment_date' => date('d M, Y H:i:s'),
				'partner_name' => $supplier_data->firstname,
				'payment_method' => $method,
				'item_name' => $item_name,
				'total_amount' => '£'.$amount,
				'wallet_amount' => '£'.$amount,
				'card_amount' => '£'.$card_amt,
				'billing_address' => $checkout_address_indb,
				'type' => $ser__type,
				'business_name' => $supplier_data->business_name
			];
			try {
				$send_receipt_email_user = Mail::send(['html' => 'email.user.payment_receipt'], $receipt_data, function($message_receipt_data) use ($receipt_data) {
					$message_receipt_data->to($receipt_data['email'])->subject($receipt_data['subject']);
				});
			} catch (Swift_RfcComplianceException $e) {
				\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
				// return Redirect::back();
			} catch (\Exception $e) {
				\Log::error('payment receipt email error: ' . $e->getMessage());
			}
			// =============== payment receipt email to user end ===============

			if($checkout_process != 'direct' && $is_subscription == 0){
				$disable_cal_and_zoom = 0;
				if($disable_cal_and_zoom == 1){
					if(isset($cal_details_shows) && !empty($cal_details_shows->refresh_token)){
						$GoogleCalendarApi = new GoogleCalendarApi();
						$refresh_token = $cal_details_shows->refresh_token;
						$clientId = env('GOOGLE_CLIENT_ID');
						$clientSecret = env('GOOGLE_CLIENT_SECRET');
						// $redirectUri = 'https://bocoflex.com/check_data/google_calendar_event_sync.php';
						$redirectUri = url('check_data/google_calendar_event_sync.php');
						$data = array(
							'client_id' => $clientId,
							'client_secret' => $clientSecret,
							'redirect_uri' => $redirectUri,
							'refresh_token'=> $refresh_token,
							'grant_type' => 'refresh_token',
						);
	
						$ch = curl_init('https://www.googleapis.com/oauth2/v4/token');
						curl_setopt($ch, CURLOPT_POST, true);
						curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	
						$response = curl_exec($ch);
						curl_close($ch);
						$accessToken = json_decode($response);
	
						$calendar_event = array( 
							'summary' => $request->service_name, 
							'location' => $supplier_data->business_address, 
							'description' => '' 
						); 
						$event = new Google_Service_Calendar_Event();
						$event_datetime = array( 
							'event_date' => $request->date, 
							'start_time' => $service_start, 
							'end_time' => $service_end 
						);
	
						if(isset($accessToken->access_token)){
	
							$user_timezone = $GoogleCalendarApi->GetUserCalendarTimezone($accessToken->access_token); 
							// Replace with your own credentials and event details
							$accessToken = $accessToken->access_token;
							$calendarId = 'primary';
	
							// Event details
							$event = [
								'summary' => $request->service_name,
								'location' => $supplier_data->business_address,
								'description' => '',
								'start' => [
									'dateTime' => $request->date .'T'.$service_start . ':00',
									'timeZone' => $user_timezone,
								],
								'end' => [
									'dateTime' => $request->date .'T'.$service_end . ':00',
									'timeZone' => $user_timezone,
								],
								'attendees' => [
									['email' => $user->email],
									['email' => $supplier_data->email],
								],
							];
	
							// Convert the event details to JSON
							$eventJson = json_encode($event);
	
							// Google Calendar API endpoint for events
							$apiEndpoint = 'https://www.googleapis.com/calendar/v3/calendars/' . urlencode($calendarId) . '/events';
	
							// cURL request
							$ch = curl_init($apiEndpoint);
							curl_setopt($ch, CURLOPT_POST, true);
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
							curl_setopt($ch, CURLOPT_HTTPHEADER, [
								'Authorization: Bearer ' . $accessToken,
								'Content-Type: application/json',
							]);
							curl_setopt($ch, CURLOPT_POSTFIELDS, $eventJson);
	
							$response = curl_exec($ch);
							$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	
							curl_close($ch);
	
							// Check for errors
							if ($httpCode == 200) {
								echo 'Event created successfully.';
							} else {
								echo 'Error creating event. HTTP code: ' . $httpCode;
								echo PHP_EOL;
								echo 'Response: ' . $response;
							}
	
						}else{ 
							$statusMsg = 'Failed to fetch access token!'; 
						}
					}
	
					if($request->online__services == 'option1'){
						$zoom_details_shows  = Zoom_access_token::where('user_id', '=', $supplier_id)->first();
						if(isset($zoom_details_shows) && !empty($zoom_details_shows->is_authorized == 1) && $request->service_status == true){
							try {
								$clientId = $zoom_details_shows->client_id;
								$clientSecret = $zoom_details_shows->client_secret;
								$accountId = $zoom_details_shows->account_id;
								// Encode the client ID and client secret in Base64
								$base64Credentials = base64_encode($clientId . ':' . $clientSecret);
								// Zoom OAuth token URL
								$tokenUrl = 'https://zoom.us/oauth/token';
								// Request body data
								$zoomdata = [
									'grant_type' => 'account_credentials',
									'account_id' => $accountId,
								];
								$headers = [
									'Authorization' => 'Basic ' . $base64Credentials,
									'Content-Type' => 'application/x-www-form-urlencoded',
								];
	
								$client = new \GuzzleHttp\Client(); 
								$response2 = $client->post($tokenUrl, [
									'headers' => $headers,
									'form_params' => $zoomdata,
								]);
	
								$responseBody = json_decode($response2->getBody(), true);
	
								if (isset($responseBody['access_token'])) {
									$accessToken = $responseBody['access_token'];
									$apiUrl = 'https://api.zoom.us/v2/users/me/meetings'; // Replace "me" with the user's ID if needed
									$start_time = new \DateTime($service_start);
									$end_time = new \DateTime($service_end);
									$startTime = $start_time->format('H:i:s');
									$endTime = $end_time->format('H:i');
									$duration = (strtotime($endTime) - strtotime($startTime)) / 60;
									$meetingData = array(
										'topic' => $request->service_name,
										'type' => 2,
										'start_time' => $request->date.'T'.$startTime,
										'duration' => $duration
									);
	
									$ch = curl_init($apiUrl);
									curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
									curl_setopt($ch, CURLOPT_POST, true);
									curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($meetingData));
									curl_setopt($ch, CURLOPT_HTTPHEADER, array(
										'Content-Type: application/json',
										'Authorization: Bearer ' . $accessToken,
									));
	
									$meetingDetails2 = curl_exec($ch);
									$meetingDetails = json_decode($meetingDetails2);
	
									if (isset($meetingDetails->id)) {
										$meetingId = $meetingDetails->id;
										$joinUrl = $meetingDetails->join_url;
										$zoom_history = new Zoom_data;
										$zoom_history->user_id = $user_id; 
										$zoom_history->supplier_id = $supplier_id;
										$zoom_history->zoom_id = $meetingId;
										$zoom_history->join_url = $joinUrl;
										$zoom_history->save();
	
										// user email body
										$emailbody1 ='<p style="text-align: center;">Thank you for booking, you have booked with '.$supplier_data->business_name .',</p>
										<p style="text-align: center;">Please click this link to join your booking:
										<a href="'.$joinUrl.'" target="_blank">'.$joinUrl.'</a></p><br>
										<p style="text-align: center;color:black;">We hope that you enjoy your booking, please note that if you wish to cancel/reschedule your booking you must do so more than 24 hours of your session booking. Changes made within 24 hours of your booking time will be charged in full.</p><br><p style="color:black;">Thank you for your booking and enjoy!</p>';
	
										// partner email body
										$link1 = '';
										$emailzoombody = '<p style="text-align: center;">Hello '.$user->firstname .' '.$user->lastname.'</p>
										<p style="text-align: center;">Click Open Zoom Meetings on the dialog shown by your browser
											If you don’t see a dialog, click Launch Meeting below</p><div align="center" style="margin: 12px auto;">
										<a href="'.$joinUrl.'" target="_blank" class="v-button v-font-size" style="margin: 20px 0!important; box-sizing: border-box;display: inline-block;text-align: center;color: #FFFFFF !important; font-size: 18px; background-color: #FF284B !important; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 14px;"><span style="display:block;padding:14px 33px;line-height:120%;"><strong><span style="line-height: 16.8px; font-size:18px">Launch Meeting</span></strong></span></a><div align="center" style="margin-top: 20px;">'.$link1.'</div>';
	
										// user email
										$data = [
											'subject' => 'Zoom invitation link',
											'email' => $user->email,
											'content' => $emailbody1
										];
	
										// 	$send_email1 = Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
										// 		$message->to($data['email'])->subject($data['subject']);
										// 	});
	
										// partner email
										$data1 = [
											'subject' => 'Zoom invitation link',
											'email' => $supplier_data->email,
											'content' => $emailzoombody
										];
	
										// 	$send_email = Mail::send(['html' => 'email_template'], $data1, function($message) use ($data1) {
										// 		$message->to($data1['email'])->subject($data1['subject']);
										// 	});
									}
								}
							} catch (ClientException $e) {
								$error = $e->getMessage();
							}
						}
					}
				}
			}

		}

		return response()->json([
            'order' => [
                'oid' =>  $payment_history->id
            ]
        ]);

  	}


  	public function payNow_clone(Request $request){

		if($request->id == 'direct'){
			$partner_id = $request->sp;
		}else{
			$slotlist = User_slot::where('id',$request->id)->first();
			$partner_id = $request->sp;
		}

		$supplier = Business_profile::where('id',$partner_id)->first();

		if($supplier == null){
			return abort(404);
		}

		$get_key = $request->key;

		if(!isset($get_key)){
			return abort(404);
		}

		if($get_key == null || $get_key  == ''){
			return abort(404);
		}

		$selected_current_service = unserialize($supplier->service_categories);
		$selected_current_service_count = count($selected_current_service);
		$key_should_be = $selected_current_service_count - 1;

		if($get_key > $key_should_be || $get_key < 0){
			return abort(404);
		}

		$userinfo1 = User::where('id', $supplier->user_id)->first();

		// get the service provider discount code information if order journey is 1
		$order_journey = 'message_based_journey';
		$get_the_partner_order_journey = $userinfo1->order_journey;
		if($get_the_partner_order_journey == 1){
		   $order_journey = 'discount_based_journey';
			$common_discount_code = 1;
			$check_common_code_condition = Partner_discount_condition::where('partner_id', $supplier->user_id)->first();
			if($check_common_code_condition){
				$common_discount_code = $check_common_code_condition->common_discount_code;
			}

			if($common_discount_code == 0){ 
				$get_partner_discount_code_data = Partner_discount_code::where('partner_id', $supplier->user_id)->where('service_product_key', $get_key)->where('status', 0)->orderBy('id', 'desc')->get();
			}else{ 
				$get_partner_discount_code_data = Partner_discount_code::where('partner_id', $supplier->user_id)->where('status', 0)->orderBy('id', 'desc')->get();
			}

			if(count($get_partner_discount_code_data) > 0){
				$order_journey = 'discount_based_journey';
			}else{
				$order_journey = 'message_based_journey';
			}
		}

		$product_service_key = $get_key;

		$selected_current_service_unserialize = unserialize($supplier->service_categories)[$request->key];

		$amt = '';
		$postcode = '';
		$address = '';

		$partner_perc = '';
		$boco_perc = '';
		$sale_perc = '';
		$full_price = '';
		$actual_price = '';
		$partner_amount = '';
		$bocoflex_amount = '';

		if (isset($request->lockey)) {
			$lockey = $request->lockey;

			if (isset($selected_current_service_unserialize['multi_location']['address'][$lockey])
				&& !empty($selected_current_service_unserialize['multi_location']['address'][$lockey])) {
				$postcode = $selected_current_service_unserialize['multi_location']['address'][$lockey]['postcode'];
				$address = $selected_current_service_unserialize['multi_location']['address'][$lockey]['full_address'];
			} 

			if (isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey])
				&& !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey])) {
				$amt = $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['actual_price'];

				$partner_perc = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_perc']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_perc']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_perc'] : '';

				$boco_perc = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['boco_perc']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['boco_perc']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['boco_perc'] : '';
				
				$sale_perc = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['sale_perc']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['sale_perc']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['sale_perc'] : '';
				
				$full_price = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['full_price']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['full_price']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['full_price'] : '';
				
				$actual_price = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['actual_price']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['actual_price']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['actual_price'] : '';
				
				$partner_amount = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_amount']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_amount']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['partner_amount'] : '';
				
				$bocoflex_amount = isset($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['bocoflex_amount']) && !empty($selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['bocoflex_amount']) ? $selected_current_service_unserialize['multi_location']['revenue_split'][$lockey]['bocoflex_amount'] : '';
				
			} 
			elseif (isset($selected_current_service_unserialize['multi_location']['cost'][$lockey])
				&& !empty($selected_current_service_unserialize['multi_location']['cost'][$lockey])) {
				$amt = $selected_current_service_unserialize['multi_location']['cost'][$lockey];
			} 
			else {
				$amt = $selected_current_service_unserialize['price'];
			}
		} 
		elseif (isset($selected_current_service_unserialize['revenue_split']) 
			&& !empty($selected_current_service_unserialize['revenue_split'])
			&& isset($selected_current_service_unserialize['revenue_split']['actual_price'])) {
			$amt = $selected_current_service_unserialize['revenue_split']['actual_price'];

			$partner_perc = isset($selected_current_service_unserialize['revenue_split']['partner_perc']) && !empty($selected_current_service_unserialize['revenue_split']['partner_perc']) ? $selected_current_service_unserialize['revenue_split']['partner_perc'] : '';

			$boco_perc = isset($selected_current_service_unserialize['revenue_split']['boco_perc']) && !empty($selected_current_service_unserialize['revenue_split']['boco_perc']) ? $selected_current_service_unserialize['revenue_split']['boco_perc'] : '';
			
			$sale_perc = isset($selected_current_service_unserialize['revenue_split']['sale_perc']) && !empty($selected_current_service_unserialize['revenue_split']['sale_perc']) ? $selected_current_service_unserialize['revenue_split']['sale_perc'] : '';
			
			$full_price = isset($selected_current_service_unserialize['revenue_split']['full_price']) && !empty($selected_current_service_unserialize['revenue_split']['full_price']) ? $selected_current_service_unserialize['revenue_split']['full_price'] : '';
			
			$actual_price = isset($selected_current_service_unserialize['revenue_split']['actual_price']) && !empty($selected_current_service_unserialize['revenue_split']['actual_price']) ? $selected_current_service_unserialize['revenue_split']['actual_price'] : '';
			
			$partner_amount = isset($selected_current_service_unserialize['revenue_split']['partner_amount']) && !empty($selected_current_service_unserialize['revenue_split']['partner_amount']) ? $selected_current_service_unserialize['revenue_split']['partner_amount'] : '';
			
			$bocoflex_amount = isset($selected_current_service_unserialize['revenue_split']['bocoflex_amount']) && !empty($selected_current_service_unserialize['revenue_split']['bocoflex_amount']) ? $selected_current_service_unserialize['revenue_split']['bocoflex_amount'] : '';
		} 
		else {
			$amt = $selected_current_service_unserialize['price'];
		}


		$final_duration = '';

		if($selected_current_service_unserialize['hours']){
			$final_duration = $selected_current_service_unserialize['hours'] . ' Hours';
		}

		if($selected_current_service_unserialize['hours'] && $selected_current_service_unserialize['minutes']){
			$final_duration = $selected_current_service_unserialize['hours'] .':'.$selected_current_service_unserialize['minutes'] . ' Hours';
		}

		$is_subscription = 0;
		if(isset($selected_current_service_unserialize['service_subscription']) && $selected_current_service_unserialize['service_subscription'] != 0){
			$is_subscription = $selected_current_service_unserialize['service_subscription'];
		}else{
			$is_subscription = 0;
		}

		$product_form = 0;
		if(isset($selected_current_service_unserialize['product_form']) && $selected_current_service_unserialize['product_form'] != 0 && $selected_current_service_unserialize['product_form'] != ''){
			$product_form = $selected_current_service_unserialize['product_form'];
		}else{
			$product_form = 0;
		}

		$amt = $amt;

		$service_product_image = url('/image/default-image.jpg');
		if(isset($selected_current_service_unserialize['product_image']) && $selected_current_service_unserialize['product_image'] !=''){
			$service_product_image = url('/image/product/' . $selected_current_service_unserialize['product_image']);
		}
		$service_name = $selected_current_service_unserialize['name'];
		$get_service_status = $selected_current_service_unserialize['service_type'];

		if($get_service_status == 'option1' || $get_service_status == 'option2'){
			$service_status = 'true';
		}

		elseif($get_service_status == 'option3'){
			$service_status = 'false';
		}

		elseif($get_service_status == 'option4'){
			$service_status = 'false';
		}
		
	  	$book_date = '';
	  	if($request->selected_date){
	  		$book_date = $request->selected_date;
	  	}else{
	  		if(isset($_GET['date'])){
	  			$book_date = $_GET['date'];
	  		}
	  	}


	  	$service_currency = 'GBP';
	  	if($request->service_currency){
	  		$service_currency = $request->service_currency;
	  	}else{
	  		if(isset($_GET['currency'])){
	  			$service_currency = $_GET['currency'];
	  		}
	  	}


		$rec = '';
		$def_rec = '';
		$pil = '';
		$mo = '';
		if(isset($request->rec) && $request->rec == 1){
			$rec = $request->rec;
		}
		if(isset($request->def_rec) && $request->def_rec == 1){
			$def_rec = $request->def_rec;
		}
		if(isset($request->pil) && $request->pil != ''){
			$pil = $request->pil;
		}
		if(isset($request->mo) && $request->mo != ''){
			$mo = $request->mo;
		}


		session_start();
		$userinfo = array();

		if($request->id == 'direct'){
			$userinfo['start_time'] = null;
			$userinfo['end_time'] = null;
			$userinfo['day'] = null;
			$userinfo['slot_id'] = 0;
		}else{
			$userinfo['start_time'] = $slotlist->start_time;
			$userinfo['end_time'] = $slotlist->end_time;
			$userinfo['day'] = $slotlist->day;
			$userinfo['slot_id'] = $slotlist->id;
		}

		// dd($userinfo);

		$userinfo['amount'] = $amt;
		$userinfo['order_journey'] = $order_journey;

		$userinfo['bocoflex_amount'] = $bocoflex_amount;
		$userinfo['partner_amount'] = $partner_amount;
		$userinfo['actual_price'] = $actual_price;
		$userinfo['full_price'] = $full_price;
		$userinfo['sale_perc'] = $sale_perc;
		$userinfo['boco_perc'] = $boco_perc;
		$userinfo['partner_perc'] = $partner_perc;

		$userinfo['multi_location_postcode'] = $postcode;
		$userinfo['multi_location_address'] = $address;
		$userinfo['user_id'] = $supplier->user_id;
		$userinfo['user_name'] = isset($userinfo1)?$userinfo1->firstname .' '.$userinfo1->lastname:'';
		$userinfo['business_name'] = isset($userinfo1) ? $userinfo1->business_name : '';
		$userinfo['date'] = $book_date;
		$userinfo['service_name'] = $service_name;
		$userinfo['service_product_image'] = $service_product_image;
		$userinfo['is_subscription'] = $is_subscription;
		$userinfo['product_form'] = $product_form;
		$userinfo['duration'] = $final_duration;
		$userinfo['service_status'] = $service_status;
		$userinfo['currency'] = $service_currency;
		$userinfo['partner_id'] = $supplier->id;
		$userinfo['product_service_key'] = $product_service_key;
		$userinfo['rec'] = $rec;
		$userinfo['def_rec'] = $def_rec;
		$userinfo['mo'] = $mo;
		$userinfo['pil'] = $pil;

		$_SESSION['userinfo'] = $userinfo;

		$authuser = auth()->user();
		$user_company = Ad_company::where('companyslug',$authuser->companyreferrel)->first();

		if(!empty($user_company)){
			if($user_company->company_credit_type != 'company_balance'){
				if($service_currency == 'USD'){
					$wallet_amt = isset($authuser->user_wallets)?$authuser->user_wallets->amount * 1.27:0;
				}else{
					$wallet_amt = isset($authuser->user_wallets)?$authuser->user_wallets->amount:0;
				}
			}else{
				if($service_currency == 'USD'){
					$wallet_amt = isset($user_company->company_credit_amount)?$user_company->company_credit_amount* 1.27:0;
				}else{
					$wallet_amt = isset($user_company->company_credit_amount)?$user_company->company_credit_amount:0;
				}
			}
		}else{
			$wallet_amt = 0;
		}


		$customer_id_payment_id_exist = 0;
		$cart_detail="";
        $Card_detail = Card_detail::where('user_id',$authuser->id)->first();

		if(!empty($Card_detail)){
			$cart_detail=$Card_detail;
			if($cart_detail->customer_id != '' && $cart_detail->payment_id != '' && $cart_detail->customer_id != null && $cart_detail->payment_id != null){
				$customer_id_payment_id_exist = 1;
			}else{
				$customer_id_payment_id_exist = 0;
			}
		}

		$prevoius_charge_exist = 0;
		$user__id = $authuser->id;
		$check_charge = CardPayment::where('user_id', $user__id)->orderBy('id', 'desc')->first();
		if($check_charge){
			$prevoius_charge_exist = 1; 
		}else{
			$prevoius_charge_exist = 0;
		}

		return view('checkout_clone',compact('wallet_amt','user_company','cart_detail', 'customer_id_payment_id_exist', 'prevoius_charge_exist'));
  	}


	public function calendar_view(Request $request){

	  	session_start();

	  	if($request->sp_id){
	  		$sp_id = $request->sp_id;
	  	}else{
	  		if(isset($_SESSION['sp_id'])){
	  			$sp_id = $_SESSION['sp_id'];
	  		}else{
	  			$sp_id ='';
	  		}
	  	}

		$lockey = '';
		$rec = '';
		$def_rec = '';
		$pil = '';
		$mo = '';
		if(isset($request->lockey) && $request->lockey != ''){
			$lockey = $request->lockey;
		}
		if(isset($request->rec) && $request->rec == 1){
			$rec = $request->rec;
		}
		if(isset($request->def_rec) && $request->def_rec == 1){
			$def_rec = $request->def_rec;
		}
		if(isset($request->pil) && $request->pil != ''){
			$pil = $request->pil;
		}
		if(isset($request->mo) && $request->mo != ''){
			$mo = $request->mo;
		}

	  	$arr_date1 = [];
	  	$mergedValues = array();
		$arr_date = [];

	  	if(!empty($sp_id)){
	  		$supplier = Business_profile::where('id',$sp_id)->first();
	  		if($supplier){
	  			$cal_details_shows  = Calendar_access_token::where('user_id', '=', $supplier->user_id)->first();
	  			if(isset($cal_details_shows) && !empty($cal_details_shows->refresh_token)){
	  				$GoogleCalendarApi = new GoogleCalendarApi();
					$refresh_token = $cal_details_shows->refresh_token;
					$clientId = env('GOOGLE_CLIENT_ID');
		    		$clientSecret = env('GOOGLE_CLIENT_SECRET');
		    		// $redirectUri = 'https://bocoflex.com/check_data/google_calendar_event_sync.php';
		    		$redirectUri = url('check_data/google_calendar_event_sync.php');
		    		$data = array(
				        'client_id' => $clientId,
				        'client_secret' => $clientSecret,
				        'redirect_uri' => $redirectUri,
				        'refresh_token'=> $refresh_token,
				        'grant_type' => 'refresh_token',
		        	);

		        	$ch = curl_init('https://www.googleapis.com/oauth2/v4/token');
				    curl_setopt($ch, CURLOPT_POST, true);
				    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
				    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

				    $response = curl_exec($ch);
				    curl_close($ch);
				    $accessToken = json_decode($response);
				    if(isset($accessToken->access_token)){
	   					$access_token = $accessToken->access_token;
	   					try { 
				          	$calendarId = 'primary';
				          	$currentYear = date('Y-m-d\TH:i:s\Z');
 							$minDate = "$currentYear";  // Start date: current year
							$maxDate = date('Y-m-d\TH:i:s\Z', strtotime("+3 months")); // End date: three years from now
							$optParams = array(
							    'timeMin' => $minDate,
							    'timeMax' => $maxDate
							);

							$events = $GoogleCalendarApi->listEvents($access_token, $calendarId,$optParams);

							foreach ($events as $event) {

								if(!isset($event['transparency'])){
									if(isset($event['start']['date'])){
										$st_date = $event['start']['date'];
										$ed_date = $event['end']['date'];

										$rangArray = [];

										$startDate = strtotime($st_date);
										$endDate = strtotime($ed_date .' -1 day');

										for ($currentDate = $startDate; $currentDate <= $endDate; $currentDate += (86400)) {
											$date = date('Y-m-d', $currentDate);
											$rangArray[] = $date;
										}

										$arr_date1[] = $rangArray;
									}

								}

							}

						} catch(Exception $e) { 
							$statusMsg = $e->getMessage(); 
				        }

	   				}

				}

	  		}

		}


		if(!empty($arr_date1)){
			foreach($arr_date1 as $key=>$date){
				$arr_mer = array_merge($mergedValues, $date);
				$mergedValues = $arr_mer;
			}
			$arr_date = array_unique($mergedValues);
		}

		if($request->serivebook){
	  		if($request->servicecat_id){
	  			$servicecat_id = $request->servicecat_id;
	  			$servicecat_cost = $request->serivecost;
	  			$servicecat_status = ($request->serivestatus)?$request->serivestatus:'false';
		  	}else{
		  		$servicecat_id = 0;
		  		$servicecat_cost = $request->serivecost;
		  		$servicecat_status = ($request->serivestatus)?$request->serivestatus:'false';
		  	}
	  	}else{
	  		$servicecat_id = '';
	  		$servicecat_cost = '';
	  		$servicecat_status = 'false';
	  	}

		$userlist = Business_profile::where('id',$sp_id)->first();
	  	return view('calender',compact('userlist','servicecat_id','servicecat_cost','servicecat_status','arr_date', 'lockey', 'rec', 'def_rec', 'pil', 'mo'));
	}


	public function calendar_view_clone(Request $request){

	  	session_start();

	  	if($request->sp_id){
	  		$sp_id = $request->sp_id;
	  	}else{
	  		if(isset($_SESSION['sp_id'])){
	  			$sp_id = $_SESSION['sp_id'];
	  		}else{
	  			$sp_id ='';
	  		}
	  	}

		$lockey = '';
		$rec = '';
		$def_rec = '';
		$pil = '';
		$mo = '';
		if(isset($request->lockey) && $request->lockey != ''){
			$lockey = $request->lockey;
		}
		if(isset($request->rec) && $request->rec == 1){
			$rec = $request->rec;
		}
		if(isset($request->def_rec) && $request->def_rec == 1){
			$def_rec = $request->def_rec;
		}
		if(isset($request->pil) && $request->pil != ''){
			$pil = $request->pil;
		}
		if(isset($request->mo) && $request->mo != ''){
			$mo = $request->mo;
		}

	  	$arr_date1 = [];
	  	$mergedValues = array();
		$arr_date = [];

	  	if(!empty($sp_id)){
	  		$supplier = Business_profile::where('id',$sp_id)->first();
	  		if($supplier){
	  			$cal_details_shows  = Calendar_access_token::where('user_id', '=', $supplier->user_id)->first();
	  			if(isset($cal_details_shows) && !empty($cal_details_shows->refresh_token)){
	  				$GoogleCalendarApi = new GoogleCalendarApi();
					$refresh_token = $cal_details_shows->refresh_token;
					$clientId = env('GOOGLE_CLIENT_ID');
		    		$clientSecret = env('GOOGLE_CLIENT_SECRET');
		    		// $redirectUri = 'https://bocoflex.com/check_data/google_calendar_event_sync.php';
		    		$redirectUri = url('check_data/google_calendar_event_sync.php');
		    		$data = array(
				        'client_id' => $clientId,
				        'client_secret' => $clientSecret,
				        'redirect_uri' => $redirectUri,
				        'refresh_token'=> $refresh_token,
				        'grant_type' => 'refresh_token',
		        	);

		        	$ch = curl_init('https://www.googleapis.com/oauth2/v4/token');
				    curl_setopt($ch, CURLOPT_POST, true);
				    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
				    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

				    $response = curl_exec($ch);
				    curl_close($ch);
				    $accessToken = json_decode($response);
				    if(isset($accessToken->access_token)){
	   					$access_token = $accessToken->access_token;
	   					try { 
				          	$calendarId = 'primary';
				          	$currentYear = date('Y-m-d\TH:i:s\Z');
 							$minDate = "$currentYear";  // Start date: current year
							$maxDate = date('Y-m-d\TH:i:s\Z', strtotime("+3 months")); // End date: three years from now
							$optParams = array(
							    'timeMin' => $minDate,
							    'timeMax' => $maxDate
							);

							$events = $GoogleCalendarApi->listEvents($access_token, $calendarId,$optParams);

							foreach ($events as $event) {

								if(!isset($event['transparency'])){
									if(isset($event['start']['date'])){
										$st_date = $event['start']['date'];
										$ed_date = $event['end']['date'];

										$rangArray = [];

										$startDate = strtotime($st_date);
										$endDate = strtotime($ed_date .' -1 day');

										for ($currentDate = $startDate; $currentDate <= $endDate; $currentDate += (86400)) {
											$date = date('Y-m-d', $currentDate);
											$rangArray[] = $date;
										}

										$arr_date1[] = $rangArray;
									}

								}

							}

						} catch(Exception $e) { 
							$statusMsg = $e->getMessage(); 
				        }

	   				}

				}

	  		}

		}


		if(!empty($arr_date1)){
			foreach($arr_date1 as $key=>$date){
				$arr_mer = array_merge($mergedValues, $date);
				$mergedValues = $arr_mer;
			}
			$arr_date = array_unique($mergedValues);
		}

		if($request->serivebook){
	  		if($request->servicecat_id){
	  			$servicecat_id = $request->servicecat_id;
	  			$servicecat_cost = $request->serivecost;
	  			$servicecat_status = ($request->serivestatus)?$request->serivestatus:'false';
		  	}else{
		  		$servicecat_id = 0;
		  		$servicecat_cost = $request->serivecost;
		  		$servicecat_status = ($request->serivestatus)?$request->serivestatus:'false';
		  	}
	  	}else{
	  		$servicecat_id = '';
	  		$servicecat_cost = '';
	  		$servicecat_status = 'false';
	  	}

		$userlist = Business_profile::where('id',$sp_id)->first();
	  	return view('calender_clone',compact('userlist','servicecat_id','servicecat_cost','servicecat_status','arr_date', 'lockey', 'rec', 'def_rec', 'pil', 'mo'));
	}

	
	public function user_service_slot(Request $request){

		session_start();

		$service_id=$_POST['service_id'];

		$sp_id=$_POST['user_cal_id'];

		$providerlist = Business_profile::where('id',$sp_id)->first();

		// $userinfo = User::where('id',$providerlist->user_id)->first();

		$service_cat = unserialize($providerlist->service_categories);



		$selected_service = $service_cat[$service_id];

		$selected_price = $selected_service['price'];

		

		$selected_type = false;

		if(isset($selected_service['service_type']) && !empty($selected_service['service_type'] && $selected_service['service_type'] == 'option1')){

			$selected_type = true;

		}

		

		if(isset($_SESSION['currency'])){

	        if($_SESSION['currency'] == 'gbp'){

	            $selected_price = $selected_service['price'];

	        }

	        if($_SESSION['currency'] == 'usd'){

	            //1 gbp = 1.27 usd

	            $selected_price = $selected_service['price'] * 1.27;

	        }

	    }

		//	echo $selected_price;

	

		

    	if($selected_service['service_type'] == 'option1' || $selected_service['service_type'] == 'option2'){

    	    

    		$vals = array('selected_price' => $selected_price,'selected_type' => true,  'type' =>$selected_type);

        	json_encode($vals);

    	    return $vals;

    	    

    	}else{

			$vals = array('selected_price' => $selected_price,'selected_type' => false, 'type' =>$selected_type);



			json_encode($vals);

			return $vals;

		}

		    

	

		

	}


	public function user_submit_slot(Request $request){

		$price=$_POST['price'];

		$profile_id=$_POST['profile_id'];

		$booking_date=$_POST['booking_date'];

		$slot_id=$_POST['slot_id'];

		$service_name=$_POST['service_name'];

		$authuser = auth()->user();

		$user_id = $authuser->id;

		$providerlist = Business_profile::where('id',$profile_id)->first();

		$profileinfo = User::where('id',$providerlist->user_id)->first();

		$html = "";

		if(!empty($_POST['slot_id'])){

			$slotlist = User_slot::where('id',$slot_id)->first();



			$userlist = Booking_table::create([

				'user_id'=>$user_id,

				'profile_id'=>$profile_id,

				'price'=>$price,

				'booking_date'=>$booking_date,

				'slot_id'=>$slot_id,

				'user_id'=>$user_id,

				'service_name'=>$service_name



			]);



			session_start();

			$userinfo = array();

			$userinfo['booking_id'] = $userlist['id'];

			$userinfo['user_id'] = $user_id;

			$_SESSION['slotinfo'] = $userinfo;



			$html.='<p class="alert alert-success" >Request Submitted successfully.</p>';

		}else{

			$html.='<p class="alert alert-danger" >Please select slot!</p>';

		}	

		

		echo $html;

		die;

	}


	public function getTimeSlot($interval, $start_time, $end_time){

	    $start = new \DateTime($start_time);

	    $end = new \DateTime($end_time);

	    $startTime = $start->format('H:i');

	    $endTime = $end->format('H:i');

	    $i=0;

	    $time = [];

	    $intervals = $interval + 15;

	    $rest_time = 15;

	    while(strtotime($startTime) <= strtotime($endTime)){

	        $start = $startTime;

	        $end = date('H:i',strtotime('+'.$interval.' minutes',strtotime($startTime)));

	        $startTime = date('H:i',strtotime('+'.$intervals.' minutes',strtotime($startTime)));

	        $i++;

	        if(strtotime($startTime) <= strtotime($endTime)){



	            $time[$i]['slot_start_time'] = $start;

	            $time[$i]['slot_end_time'] = $end;

	        }

	    }

	    return $time;

	}


	public function generate_company_password(Request $request){

	    $id = $_POST['id'] ?? '';

	    if($id){

            $microtime = microtime(true); 

            $microtimeString = str_replace('.', '', $microtime);

            $randomDigits = substr($microtimeString, -8);

            

            	$wallet = Ad_company::where('id',$id )->update([

		     	'password' => $randomDigits

				]);

	        echo $randomDigits;

	    }

	    

	}
	

	public function user_booking_slot(Request $request){
		$slected_date=$_POST['start_date'];
		$slected_ser=$_POST['service_id'];
		$user_cal_id=$_POST['user_cal_id'];
		$data_val=$_POST['data_val'];
		
		$cnt = 0;
		if(!empty($data_val)){
			if($data_val == 'option1'){
				$cnt = 0;	
			}elseif($data_val == 'option2'){
				$cnt = 1;	
			}
		}
		// date_default_timezone_set('Europe/London');

		$providerlist = Business_profile::where('id',$user_cal_id)->first();
		$userinfo = User::where('id',$providerlist->user_id)->first();
		$service_cat = unserialize($providerlist->service_categories);
		$set_services_selected_day=unserialize($providerlist->set_services_selected_day);
   		$dayOfWeek = date("l", strtotime($slected_date));

    	$service_timesloat=unserialize($providerlist->service_timesloat);

		$selected_service = $service_cat[$slected_ser];

		$selected_timesloat = $service_timesloat[$dayOfWeek];
		$currdate = today()->format('Y-m-d');
		// $all_slots = User_slot::where('profile_id',$user_cal_id)->where('day',$dayOfWeek)->where('service_index',$cnt)->where('valid','0')->get();
		$all_slots = User_slot::where('profile_id', $user_cal_id)
		->where('day', $dayOfWeek)
		->where('service_index', $cnt)
		->where('valid', '0')
		->select('start_time', 'end_time' , 'id')
		->groupBy('start_time', 'end_time')
		->get();

		$rangArray = [];
		$cal_details_shows  = Calendar_access_token::where('user_id', '=', $userinfo->id)->first();

		if(isset($cal_details_shows) && !empty($cal_details_shows->refresh_token)){

			$GoogleCalendarApi = new GoogleCalendarApi();
			$refresh_token = $cal_details_shows->refresh_token;
			$clientId = env('GOOGLE_CLIENT_ID');
			$clientSecret = env('GOOGLE_CLIENT_SECRET');
			// $redirectUri = 'https://bocoflex.com/check_data/google_calendar_event_sync.php';
			$redirectUri = url('check_data/google_calendar_event_sync.php');
			$data = array(
		        'client_id' => $clientId,
		        'client_secret' => $clientSecret,
		        'redirect_uri' => $redirectUri,
		        'refresh_token'=> $refresh_token,
		        'grant_type' => 'refresh_token',
	    	);

	    	$ch = curl_init('https://www.googleapis.com/oauth2/v4/token');
		    curl_setopt($ch, CURLOPT_POST, true);
		    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		    $response = curl_exec($ch);
		    curl_close($ch);
		    $accessToken = json_decode($response);
			
		    if(isset($accessToken->access_token)){
		    	$access_token = $accessToken->access_token;
				try { 
					$calendarId = 'primary';
					// date_default_timezone_set('Europe/London');
					$currentYear = date('Y-m-d\TH:i:s\Z',strtotime($slected_date . ' +1 day'));
					// $currentYear = date('Y-m-d\Th:i:s\Z',strtotime($slected_date));
		          	$currentYear2 = date('Y-m-d\TH:i:s\Z',strtotime($slected_date));
					$minDate = "$currentYear2";  
					$maxDate = "$currentYear";
					$optParams = array(
					    'timeMin' => $minDate,
					    'timeMax' => $maxDate
					);
					
					$events = $GoogleCalendarApi->listEvents($access_token, $calendarId,$optParams);
					// dd($events);
					
					foreach ($events as $event) {
						if(!isset($event['transparency'])){
							if(isset($event['start']['dateTime'])){
								$st_date = $event['start']['dateTime'];
								$ed_date = $event['end']['dateTime'];
								$st_slot = date('H:i',strtotime($st_date));
								$en_slot = date('H:i',strtotime($ed_date));
								$sdate = date('Y-m-d',strtotime($st_date));
								$rangArray[]=array(
									'start_eventtime'=>$st_slot,
									'end_eventtime'=>$en_slot,
									'start_eventDate'=>$sdate
								);
							}
						}
					}
				} catch(Exception $e) { 
					$statusMsg = $e->getMessage(); 
		        }
		    }
		}
		$all_dates_new = array();
		$get_dates = array();
		$edate = '';
	 	if(!empty($rangArray)){
	 		foreach($rangArray as $key2=>$booking2){

	 			$_start_date = $booking2['start_eventtime'];
	 			$_end_date = $booking2['end_eventtime'];
	 			$edate =$booking2['start_eventDate'];
	 			DB::enableQueryLog();
	 			$all_slots2 = User_slot::where('profile_id',$user_cal_id)->where('day',$dayOfWeek)->where('service_index',$slected_ser)->where(function ($query) use ($_start_date, $_end_date) {
                    $query->where(function ($query) use ($_start_date, $_end_date) {
                        $query->whereRaw("start_time >= ('$_start_date')")
                            ->whereRaw("end_time <= ('$_end_date')");
                    })
                    ->orwhere(function ($query) use ($_start_date, $_end_date) {
                        $query->whereRaw("start_time <= ('$_start_date')")
                            ->whereRaw("end_time >= ('$_end_date')");
                    })->orwhere(function ($query) use ($_start_date, $_end_date) {
                    	$query->whereBetween('start_time', [$_start_date, $_end_date]);

					});

                })->get();

	 	// 		echo "<pre>";

	 	// 		print_r($all_slots2);

	 	// 		$query = DB::getQueryLog();

  

        // print_r($query);



			 	if(!empty($all_slots2)){
			 		foreach($all_slots2 as $key3=>$booking3){
			 			$get_dates[]=$booking3->id;
			 		}
			 	}
	 		}
		}

		$html="";		

		$Booking_table_data = Booking_table::where('profile_id',$providerlist->user_id)->get();

		$sloot_idd = [];
		$sloot_idd1 = [];
		$slot_data_ = [];
		foreach($Booking_table_data as $Booking_table_){
			$slot_data_[] = unserialize($Booking_table_->slot_data);
		    $User_slot_ = User_slot::where('id',$Booking_table_->slot_id)->get();

		  //  echo $Booking_table_->slot_id;

		  //  echo "<br>";

		    	foreach($User_slot_ as $User_slot___data){
		    	    $start_time__ = $User_slot___data->start_time;
		    	    $end_time__   = $User_slot___data->end_time;
		    	    $day__        = $User_slot___data->day;

		    	    $u_data = User_slot::where('start_time',$start_time__)->where('end_time',$end_time__)->where('day',$day__)->get();
		    	    	foreach($User_slot_ as $User_slot___data){
		    	    	    // dd($User_slot___data);
		    	    	    //   $disabled="disabled";	
	      	        //           $class_name="disable-info"; 
		    	    	}

		    	 //   $sloot_idd = [
		    	 //           "slot_id" => $Booking_table_->slot_id,
		    	 //           "start_time" => $User_slot___data->start_time,
		    	 //           "end_time" => $User_slot___data->end_time,
		    	 //           "day" => $User_slot___data->day,
		    	 //       ];

		    	    $sloot_idd[] = $User_slot___data->start_time . $User_slot___data->end_time . $User_slot___data->day;
		    	    $sloot_idd1[] = $Booking_table_->booking_date;
		    	}
		}

		foreach($all_slots as $key=>$timesloat){
		 	$booking_table = Booking_table::where('slot_id',$timesloat['id'])->get();
		 	$all_dates = array();
		 	if(!empty($booking_table)){
		 		foreach($booking_table as $key1=>$booking){
		 			$all_dates[]=$booking->booking_date;
		 		}
		 	}

		 	$disabled="";
		 	$class_name="";		 	

	 		    //  $data__ = $timesloat->start_time . $timesloat->end_time . $timesloat->day;
 		     //	foreach($sloot_idd as $data){
 		     //	     if($data == $data__){
     		 //    	       if (in_array($slected_date, $sloot_idd1)){

     		 //    	           echo $slected_date;
        //   	         	       //  $disabled="disabled";	
      	 //                    //    $class_name="disable-info";
      	 //                        //echo "AAA ";
      	 //                        //echo "<br>";
     	  //   	         	}   	         
 		     //	     }

 		     //	}

			 foreach ($slot_data_ as $key => $value_) {
				if(!empty($value_)){
					if($value_['service_start_time'] == $timesloat['start_time'] &&  $value_['service_end_time'] == $timesloat['end_time'] &&  $value_['service_date'] == $slected_date  ){
						$disabled="disabled";
						$class_name="disable-info"; 
					}
				}
			 }
			//  die;


			if (in_array($slected_date, $all_dates)) {

	      		$disabled="disabled";
	      		$class_name="disable-info"; 

	      	}else{
	      		if(!empty($get_dates)){
      				if (in_array($timesloat['id'],$get_dates )){ 
			 			if($edate == $slected_date){
			 				$disabled="disabled";	
		      				$class_name="disable-info";
		      				$class_name="disable-info";

			 			}
			 		}
	      		}
			}


			// ====== get the duration of the service is match with the same time interval in the database start =====
			$data_interval=$_POST['data_interval'];
			$start__time = $timesloat['start_time'];
			$end__time = $timesloat['end_time'];
			list($start_hour, $start_minute) = explode(':', $start__time);
			$start_total_minutes = intval($start_hour) * 60 + intval($start_minute);
			list($end_hour, $end_minute) = explode(':', $end__time);
			$end_total_minutes = intval($end_hour) * 60 + intval($end_minute);
			$time_difference_in_minutes = $end_total_minutes - $start_total_minutes;
			if($time_difference_in_minutes == $data_interval){
				$html.='<p class="appointment-info '.$class_name.'" ><input type="checkbox" value="'.$timesloat['id'].'" name="select_timeslot" id="slot_id" '.$disabled.'><span class="checkcstm"></span><span class="time-text">'.$timesloat['start_time'].'–'.$timesloat['end_time'].'</span></p>';
			}
			// ====== get the duration of the service is match with the same time interval in the database end =====

		} 

		echo $html;die;

	}


	public function partners(){
		$testimonial = Testimonial::orderBy('id', 'desc')->get();
		$faq_category = Faq_category::orderBy('id', 'asc')->get();
		$role = '';
		$user = auth()->user();
		if($user){
			$role = $user->roles;
		}
		if($role == 'guest'){
			return redirect()->route('home');
		}
		if($role == 'sprovider'){	
			return redirect()->route('dashboard');
		}
		if($role == ''){
			return view('partners', compact('testimonial', 'faq_category'));
		}
		return view('partners', compact('testimonial', 'faq_category'));
	}


	public function partners__old(Request $request){

	 	$countries = Country::get();

	 	// $categories = Ad_category::orderBy('created_at', 'asc')->get();
		$categories = Ad_category::orderBy('order_no', 'asc')->get();

	 	if(!empty($_POST)){

	 		$request->validate([

	            'firstname' => ['required', 'string', 'max:255'],

	            'business_category' => ['required'],

	            'email' => ['required', 'string', 'email', 'max:255'],

				'country' =>'required',

        	]);





	 		session_start();

			$partnerinfo = array();

			$partnerinfo['firstname'] = $_POST['firstname'];

			$partnerinfo['business_category'] = $_POST['business_category'];

			$partnerinfo['email'] = $_POST['email'];

			$partnerinfo['country'] = $_POST['country'];

			$_SESSION['partnerinfo'] = $partnerinfo;

			return redirect('/register');

		}

	 

	 	return view('partners__old',compact('countries','categories'));

	}


	public function partners__clone(Request $request){
		$countries = Country::get();
		// $categories = Ad_category::orderBy('created_at', 'asc')->get();
	   $categories = Ad_category::orderBy('order_no', 'asc')->get();
		if(!empty($_POST)){
			$request->validate([
			   'firstname' => ['required', 'string', 'max:255'],
			   'business_category' => ['required'],
			   'email' => ['required', 'string', 'email', 'max:255'],
			   'country' =>'required',
		   ]);
			session_start();
		   $partnerinfo = array();
		   $partnerinfo['firstname'] = $_POST['firstname'];
		   $partnerinfo['business_category'] = $_POST['business_category'];
		   $partnerinfo['email'] = $_POST['email'];
		   $partnerinfo['country'] = $_POST['country'];
		   $_SESSION['partnerinfo'] = $partnerinfo;
		   return redirect('/register');
	   }
		return view('partners__clone',compact('countries','categories'));
   	}


	public function company_history(Request $request){

		$authuser = auth()->user();

		$user_company = Ad_company::where('companyslug',$authuser->companyreferrel)->first();



		if($user_company->company_credit_type != 'company_balance'){

			$wallet_amt = isset($authuser->user_wallets)?$authuser->user_wallets->amount:0;

		}else{

			$wallet_amt = isset($user_company->company_credit_amount)?$user_company->company_credit_amount:0;

		}

	 	echo "company balance";

	}


	public function get_cities(Request $request){

		$state=$_POST['state'];

		$cities = Tbl_city::where('state_id',$state)->get();

		$html ='<option value="">City</option>';

		if(!empty($cities)){

			foreach($cities as $city){

				$html.='<option value="'.$city->name.'">'.$city->name.'</option>';

			}

		}

		echo $html;

		die;

	}


	public function get_states(Request $request){
		$slected_country=$_POST['country'];
		$states = Tbl_state::where('country_id',$slected_country)->get();
		$html ='<option value="">State</option>';
		if(!empty($states)){
			foreach($states as $state){
				$html.='<option value="'.$state->id.'">'.$state->name.'</option>';
			}
		}
		echo $html;
		die;
	}


	public function plan_enquiry(Request $request){
		// $plan = $request->plan;
		// $name = $request->name;
		// $email = $request->email;
		// $phone = $request->phone;
		// $type = "plan_enquiry";

		// $query = Query_submit::create([
		// 	'name'=>$name,
		// 	'email'=>$email,
		// 	'phone'=>$phone,
		// 	'plan'=>$plan,
		// 	'type'=>$type,
		// ]);

		// return redirect()->back()->with('success', 'Query Submitted!');
	}


	public function query_form(Request $request){
		// $country = $_POST['country'];
		// $state=$_POST['state'];
		// $city=$_POST['city'];

		$name=$_POST['name'];
		$email=$_POST['email'];

		// $country_name = Tbl_country::where('id', $country)->first();
		// $state_name = Tbl_state::where('id', $state)->first();

		// if($country_name){
		// 	$countryname = $country_name->name;
		// }else{
		// 	$countryname = '';
		// }



		// if($state_name){
		// 	$statename = $state_name->name;
		// }else{
		// 	$statename = '';
		// }


		$authuser = auth()->user();

		if($authuser){
			// $query = Query_submit::create([
			// 	'email'=>$email,
			// 	'country'=>$countryname,
			// 	'state'=>$statename,
			// 	'city'=>$city,
			// ]);
			
			$query = Query_submit::create([
				'email'=>$email,
				'name'=>$name,
				'type'=>'area_enquiry',
			]);

			$emailbody ='<p style="text-align: center;">Your query is submitted successfully.</p><br>
				<p style="text-align: center;">Date: '.$query->created_at.'<br>
				Name: '.$query->name.'<br>
				Email: '.$query->email.'<br></p>';

			$data = [
	          'subject' => 'Form submission',
	          'email' => $email,
	          'content' => $emailbody
	        ];

			$user_email = $authuser->email;

			$emailbody2 ='<p style="text-align: center;">Query is submitted successfully.</p><br>
				<p style="text-align: center;">Date: '.$query->created_at.'<br>
				Name: '.$query->name.'<br>
				Email: '.$query->email.'<br></p>';

				$data2 = [
		          'subject' => 'Form submission',
		          'email' => $user_email,
		          'content' => $emailbody2
		        ];

	       // $user_mail = Mail::send(['html' => 'email_template'], $data2, function($message) use ($data2) {
	       //   $message->to($data2['email'])->subject($data2['subject']);
	       // });


	       // Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
	       //   $message->to($data['email'])->subject($data['subject']);
	       // });

			return redirect()->back()->with('success', 'Query Submitted!');

		}else{

			return redirect()->back()->with('error', 'Please Login!');

		}

	}


	public function wishlist(Request $request){
		$user = auth()->user();
		if($user){
			$wishlist = [];
			$get_wishlist = Wishlist::select('wishlist.*', 'users.business_name', 'users.multiple_location', 'business_profiles.service_categories', 'business_profiles.profile_logo', 'business_profiles.id as business_profile_id')
				->join('users', 'users.id', '=', 'wishlist.partner_id')
				->join('business_profiles', 'business_profiles.user_id', '=', 'wishlist.partner_id')
				->where('wishlist.user_id', $user->id)
				->orderBy('wishlist.id', 'desc')
				->get()->toArray(); 
				
			foreach ($get_wishlist as $wish) {
				$unique_key = implode('|', [
					$wish['partner_id'], 
					$wish['business_profile_id'], 
					$wish['product_service_key'], 
					$wish['multiple_location']
				]);
				if (isset($unique_attention[$unique_key])) {
					continue;
				}
				$unique_attention[$unique_key] = true;
	
				$service_categories = unserialize($wish['service_categories']);
				$service_product_name = isset($service_categories[$wish['product_service_key']]) ? $service_categories[$wish['product_service_key']]['name'] : '';
				$service_product_description = isset($service_categories[$wish['product_service_key']]) && isset($service_categories[$wish['product_service_key']]['service_desc']) ? $service_categories[$wish['product_service_key']]['service_desc'] : '';
				$service_product_business_company_category = isset($service_categories[$wish['product_service_key']]) && isset($service_categories[$wish['product_service_key']]['business_company_category']) ? $service_categories[$wish['product_service_key']]['business_company_category'] : '';
				$service_business_image = isset($wish['profile_logo']) && $wish['profile_logo'] ? url('image/user_profile/').'/'.$wish['profile_logo'] : url('image/default-image.jpg');
				$service_product_image = isset($service_categories[$wish['product_service_key']]) && isset($service_categories[$wish['product_service_key']]['product_image']) && $service_categories[$wish['product_service_key']]['product_image'] != '' ? url('image/product/' . $service_categories[$wish['product_service_key']]['product_image']) : url('image/default-image.jpg');
				
				$get_b_name = '';
				if($service_product_business_company_category != ''){
					$get_b_name_data = Main_categories::where('id', $service_product_business_company_category)->first();
					if($get_b_name_data){ 
						$get_b_name = $get_b_name_data->name;
					}
				}

				$wishlist[] = [
					'id' => $wish['id'],
					'partner_id' => $wish['partner_id'],
					'business_profile_id' => $wish['business_profile_id'],
					'product_service_key' => $wish['product_service_key'],
					'multiple_location' => $wish['multiple_location'],
					'service_product_name' => $service_product_name,
					'service_product_description' => $service_product_description,
					'service_product_business_company_category' => $get_b_name,
					'business_name' => $wish['business_name'],
					'business_image' => $service_business_image,
					'product_image' => $service_product_image,
					'card_color' => $this->get_list_card_bg(trim($service_product_business_company_category))['list_card_color'],
					'created_at' => $wish['created_at'],
					'updated_at' => $wish['updated_at'],
				];
			}
			return view('wishlist', compact('wishlist'));
		}else{
			return redirect()->route('home');
		}
	}


	public function add_wishlist($partner_id, $product_service_key){
		$user = auth()->user();
		if($user){
			$user_id = $user->id;
			$partner_id = $partner_id;
			$product_service_key = $product_service_key;

			$get_profile_data = Business_profile::where('user_id', $partner_id)->first();
			$category_id = '';
			if($get_profile_data){
				if($get_profile_data->service_categories){
					$uns_service_category = unserialize($get_profile_data->service_categories);
					if(count($uns_service_category) > 0){
						foreach($uns_service_category as $key=>$value){
							if($key == $product_service_key){
								$category_id = isset($value['service__cat']) && $value['service__cat'] != '' ? $value['service__cat'] : '';
							}
						}
					}
				}
			}
			
			$get_wishlist_item = Wishlist::where('user_id', $user_id)->where('partner_id', $partner_id)->where('product_service_key', $product_service_key)->first();
			if($get_wishlist_item){
				Wishlist::where('user_id', $user_id)->where('partner_id', $partner_id)->where('product_service_key', $product_service_key)->delete();
				return redirect()->back()->with('success', 'Item removed from your Wishlist successfully.');
			}else{
				Wishlist::create([
					'user_id' => $user_id,
					'partner_id' => $partner_id,
					'product_service_key' => $product_service_key,
					'category_id' => $category_id,
				]);
				return redirect()->back()->with('success', 'Item added in your Wishlist successfully.');
			}
		}
	}


	public function remove_wishlist(Request $request, $wishlist_id){
		if($wishlist_id){
			Wishlist::where('id', $wishlist_id)->delete();
			return redirect()->back()->with('success', 'Item removed from your Wishlist successfully.');
		}else{
			return redirect()->route('home');
		}
	}


	public function default_recommendation(Request $request){

		$default_recommendation = $this->default_recommendation_main();
		return view('default-recommendation', compact('default_recommendation'));
	}


	public function health_pillar_recommendation(Request $request){
		return view('health-pillar-recommendation');
	}


	public function home(Request $request){

		$user = auth()->user(); // get the auth user
		$current_month = Carbon::now()->format('m-Y'); // month-year format

		// ======= get partner created since days =======
        $newusers = $this->get_partner_since_created(90);
		// ==============================================


		// ======== get default recommendations data start ========
		$default_recommendation = $this->default_recommendation_main();
		// =========================================================


		// ======= get max out of point from trait: start =======
		$out_of_score = $this->total_wellbeing_points();
		// ======================================================


		// ======= get the final point: start =======
		$get_final_point = $this->get_final_point_of_user(Auth::user()->id, $current_month);
		// ======================================================


		// ======= get pillar name where stage 2 assessment is not applicable =======
		$pillar_name_where_stage_2_not_applicable = $this->pillar_having_stage_2_not_applicable();
		// ======================================================


		// ========== first clicked result ==========
		$is_first_clicked = $this->get_user_is_first_clicked(Auth::user()->id, $current_month);
		// ======================================================


		// ========== get user name for home page ==========
		$user_name_home = User::select('firstname', 'lastname')->where('id', $user->id)->first();

		if($is_first_clicked == 0){

			return redirect()->route('start-assessment');

		}else{

			// ================ check user filled all assessments or not: start ================
			$main_status = $this->get_user_stage_1_assessment_status(Auth::user()->id, $current_month);
			if($main_status == 'not_completed'){
				return redirect('assessment');
			}else{
				return view('home',compact('newusers', 'user_name_home', 'out_of_score', 'get_final_point', 'pillar_name_where_stage_2_not_applicable', 'default_recommendation'));
			}
			// ================ check user filled all assessments or not: end ================
			
		}
		// ======= get the final point: end =======

	}


	public function homekandornew(Request $request){

		$all_categories_id_selected_by_partners = [];
		$partner_selected_online_service_category_id = [];
		$search_type_text_for_debug = '';
		$all_active_profiles = Business_profile::select('business_profiles.*')
			->join('users', 'users.id', '=', 'business_profiles.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.roles', '=', 'sprovider')
			->where('users.acount_status', 'true')
			->get();

		// get the online service categories start ==========================================
		if($all_active_profiles){
			foreach ($all_active_profiles as $profile) {
				if($profile->service_categories){
					$service_categories = unserialize($profile->service_categories);
					if($service_categories){
						foreach ($service_categories as $category) {
							if ($category['service_type'] === 'option1') { // option1 is for online service
								$partner_selected_online_service_category_id[] = $category['service__cat'];
							}
						}
					}
				}
			}
		}
		
		if(count($partner_selected_online_service_category_id) > 0){
			$partner_selected_online_service_category_id = array_unique($partner_selected_online_service_category_id);
			$partner_selected_online_service_category_id = array_filter($partner_selected_online_service_category_id);
		}else{
			$partner_selected_online_service_category_id = [];
		}
		$select__online_or_not = '';
		if(isset($_GET['business_category']) && in_array($_GET['business_category'], $partner_selected_online_service_category_id)) {
			$select__online_or_not = 'online';
		} else {
			$select__online_or_not = '';
		}

		// get the online service categories start ==========================================
		
		$search__type = '';
		$category__id = '';
		if(isset($_GET['business_category']) && !empty($_GET['business_category']) && $_GET['business_category'] ){
			$search__type = '';
			$category__id = trim($_GET['business_category']);
			if($category__id){
				$search__type = '';
				$get__category__detail = Ad_category::where('id', $category__id)->first();
				if($get__category__detail->type != '' && $get__category__detail->type != null){
					$search__type = $get__category__detail->type;
				}
			}
		}

		$user = auth()->user();

		$services = Ad_service::select('ad_services.*')
			->orderBy('ad_services.created_at', 'asc')
			->join('user_services', 'ad_services.id', '=', 'user_services.service_id')
			->join('business_profiles', 'business_profiles.user_id', '=', 'user_services.user_id')
			->join('users', 'users.id', '=', 'user_services.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.acount_status', '=', 'true')
			->where('users.roles', '=', 'sprovider')
			->groupBy('user_services.service_id')
			->get();

		// ======= get all the categories id selected by partner when they create their profile, services, products  start =========
		if($all_active_profiles){
			foreach ($all_active_profiles as $profile) {
				if($profile->service_categories){
					$service_categories = unserialize($profile->service_categories);
					if($service_categories){
						foreach ($service_categories as $category) {
							// $all_categories_id_selected_by_partners[] = $category['service__cat'] . ' ---- id ---- '. $profile->id;
							$all_categories_id_selected_by_partners[] = $category['service__cat'];
						}
					}
				}
			}
		}
		if(count($all_categories_id_selected_by_partners) > 0){
			$all_categories_id_selected_by_partners = array_unique($all_categories_id_selected_by_partners);
			$all_categories_id_selected_by_partners = array_filter($all_categories_id_selected_by_partners);
		}else{
			$all_categories_id_selected_by_partners = [];
		}

		$categories = [];
		if(count($all_categories_id_selected_by_partners) > 0){
			$categories = Ad_category::select('ad_categories.*')->whereIn('id', $all_categories_id_selected_by_partners)->get();
		}else{
			$categories = Ad_category::select('ad_categories.*')
				->orderBy('ad_categories.order_no', 'asc')
				->join('user_categories', 'ad_categories.id', '=', 'user_categories.category_id')
				->join('business_profiles', 'business_profiles.user_id', '=', 'user_categories.user_id')
				->join('users', 'users.id', '=', 'user_categories.user_id')
				->where('business_profiles.profile_status', 'completed')
				->where('users.acount_status', '=', 'true')
				->where('users.roles', '=', 'sprovider')
				->groupBy('user_categories.category_id')
				->get();
		}
		// ======= get all the categories id selected by partner when they create their profile, services, products  end =========

		// code copied form listing_test2
		$current_user_id = $user->id;
		$current_user_companyreferrel = $user->companyreferrel;
		$services_around_company = 0;
		$service_distance = '';
		$get_company_postcode = '';
		$get_company_lat = '';
		$get_company_long = '';
		$get_company_office = [];
	  	if($current_user_companyreferrel){
		  	$get_company = Ad_company::where('companyslug', $current_user_companyreferrel)->first();
		  	if($get_company){
			  	$get_company_office = \DB::table('company_office')->where('company_id', $get_company['id'])->get();
				if(count($get_company_office) > 0){
					$office_list = [];
					foreach($get_company_office as $office){
						if(($office->longitude != '' || $office->longitude != null) && ($office->latitude != '' || $office->latitude != null)){
							$office_list[] = [
								'id' => $office->id,
								'company_id' => $office->company_id,
								'postcode' => $office->postcode,
								'latitude' => $office->latitude,
								'longitude' => $office->longitude,
								'service_distance' => $office->service_distance
							];
							$services_around_company = 1;
						}else{
							$services_around_company = 0;
						}
					}
				}else{
					$services_around_company = 0;
				}
		  	}
	  	}
	  	if($services_around_company == 1){	
		  	if(count($get_company_office) > 0){
				$current_loc = '';
				$current_loc_1 = '';
				$locationdata = '';
				$lat = $get_company_office[0]->latitude;
				$lng = $get_company_office[0]->longitude;
				$circle_radius = 3959;
				$max_distance = $get_company_office[0]->service_distance;
		  	}
		  	elseif(count($get_company_office) == 1){
				$current_loc = '';
				$current_loc_1 = '';
				$locationdata = '';
				$lat = $get_company_office[0]->latitude;
				$lng = $get_company_office[0]->longitude;
				$circle_radius = 3959;
				$max_distance = $get_company_office[0]->service_distance;
		  	}
	  	}else{
		  	$ip = '101.167.184.0';
		  	$new_req_ip = request()->header('X-Forwarded-For');
			$locationdata = \Location::get($ip); 
			$locationdata_new_req_ip = \Location::get($new_req_ip); 
			$circle_radius = 3959;
			$max_distance = 25;
			if($locationdata->zipCode){
				$current_loc = $locationdata->zipCode;
			}else{
				$current_loc = '';
			}
			$current_loc_1 = '';
			if($locationdata_new_req_ip->zipCode){
				$current_loc_1 = $locationdata_new_req_ip->zipCode;
			}else{
				$current_loc_1 = '';
			}
			$lat = $locationdata->latitude;
			$lng = $locationdata->longitude;
	  	}
	  	$output = '';
		if(isset($_GET['submit']) && $_GET['submit']=='Search'){
		  	if($services_around_company == 1){	
			  	$max_distance = 5;
			  	$get_keyword = $_GET['keyword'];
			  	foreach ($office_list as $office) {
					if($office['postcode'] == $get_keyword) {
						$max_distance = $office['service_distance'];
					}
			  	}
			}else{
				if(!empty($_GET['business_distance'])){
					$max_distance = $_GET['business_distance'];	
				}else{
					$max_distance = 25;	
				}
			}
		  	if(isset($_GET['keyword']) && !empty($_GET['keyword']) ){
			  	$formattedAddr = str_replace(' ','+',$_GET['keyword']);
				$geocodeFromAddr = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddr.'&key='.env('GOOGLE_COMMON_API_KEY').'&sensor=false');
				$output = json_decode($geocodeFromAddr);
				if(!empty($output->results)){
					$lat = $output->results[0]->geometry->location->lat; 
				  	$lng = $output->results[0]->geometry->location->lng;
				}else{
					$lat = 0; 
				  	$lng = 0;
				  	$output = "";
				}
		  	}else{
			  	if(isset($_GET['business_city']) && !empty($_GET['business_city'])){
				  	$formattedAddr = str_replace(' ','+',$_GET['business_city']);
					$geocodeFromAddr = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddr.'&key='.env('GOOGLE_COMMON_API_KEY').'&sensor=false');
					$output = json_decode($geocodeFromAddr);
					if(!empty($output->results)){
						$lat = $output->results[0]->geometry->location->lat; 
					$lng = $output->results[0]->geometry->location->lng;
					}else{
						$lat = 0; 
						$lng = 0;
						$output = "";
					}		
				}else{
					$output = "";
				}
		  	} 

			$userlist = [];
			$search_type_text_for_debug = '';
			// ========= add the product condition ============ 
			if($search__type == "product"){
				$search_type_text_for_debug = 'product search';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->join('user_services', 'user_services.user_id', '=', 'users.id')
				->join('user_categories', 'user_categories.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', '!=','in_progress')
				->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id');
			  	$user->groupBy('business_profiles.user_id');
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
				// if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
				//    	$user->where('user_services.service_id', '=',$_GET['business_service']);
			  	// }
				$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);
			}
			elseif($search__type != 'product' && $select__online_or_not == 'online'){
				$search_type_text_for_debug = 'online search';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->join('user_services', 'user_services.user_id', '=', 'users.id')
				->join('user_categories', 'user_categories.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', '!=','in_progress')
				->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
			  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
			  	if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
				   	isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
				   	isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
				   	isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
						$user->where(function ($query) {
							$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
							->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
							->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
							->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
						});
			  		}
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
				if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
				   	$user->where('user_services.service_id', '=',$_GET['business_service']);
			  	}
				if(isset($_GET['business_city']) && !empty($_GET['business_city'])){
					$user->where('users.city', 'LIKE',"%".$_GET['business_city']."%");
				}
				$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);

				if(count($userlist) == 0){
					$search_type_text_for_debug = 'online search show all related to the category';
					$user = User::query();
					$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
					->join('user_services', 'user_services.user_id', '=', 'users.id')
					->join('user_categories', 'user_categories.user_id', '=', 'users.id')
					->where('business_profiles.profile_status', '!=','in_progress')
					->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
					$user->selectRaw('*,business_profiles.id as id');
					$user->groupBy('business_profiles.user_id');
					if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
						isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
						isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
						isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
							$user->where(function ($query) {
								$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
								->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
								->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
								->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
							});
						}
					if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
						$user->where('user_categories.category_id', '=',$_GET['business_category']);
					}
					if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
						$user->where('user_services.service_id', '=',$_GET['business_service']);
					}
					$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);
				}
			}else{
				$search_type_text_for_debug = 'normal search';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->join('user_services', 'user_services.user_id', '=', 'users.id')
				->join('user_categories', 'user_categories.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', '!=','in_progress')
				->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
			  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
			  	if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
				   	isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
				   	isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
				   	isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
						$user->where(function ($query) {
							$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
							->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
							->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
							->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
						});
			  		}
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
				if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
				   	$user->where('user_services.service_id', '=',$_GET['business_service']);
			  	}
				if(isset($_GET['business_city']) && !empty($_GET['business_city'])){
					$user->where('users.city', 'LIKE',"%".$_GET['business_city']."%");
				}
				$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);
			}
	  	}elseif(isset($_GET['business_service'])){
			$user = User::query();
		  	$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_services', 'user_services.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
		 	$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
		  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
		  	$busi_service=$_GET['business_service'];
		   	if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
				$user->where('user_services.service_id', '=',$_GET['business_service']);
			}
			$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']); 

	  	}elseif(isset($_GET['business_category'])){
			if($search__type == "product"){
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_categories', 'user_categories.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id');
				$user->groupBy('business_profiles.user_id');
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
			}else{
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_categories', 'user_categories.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
				$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
			}
			$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']); 
		}elseif(isset($_GET['business_city'])){
			$user = User::query();
			$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_services', 'user_services.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
			$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
		  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
		  	$business_city=$_GET['business_city'];
		  	if(isset($_GET['business_city']) && !empty($_GET['business_city'])){
			  	$formattedAddr = str_replace(' ','+',$_GET['business_city']);
				$geocodeFromAddr = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddr.'&key='.env('GOOGLE_COMMON_API_KEY').'&sensor=false');
				$output = json_decode($geocodeFromAddr);
				if(!empty($output->results)){
					$lat  = $output->results[0]->geometry->location->lat; 
					$lng = $output->results[0]->geometry->location->lng;
				}else{
					$lat  = 0; 
					$lng = 0;
					$output="";
				}		
				$user->where('users.city', 'LIKE',"%".$_GET['business_city']."%");
		  	}
		  	$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']); 
	  	}else{
			$userlist = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('user_status', '=','Approved')->where('users.acount_status', '=','true')->groupBy('business_profiles.user_id')->get();
	  	}

		// don't remove below code =============

        $countries = Tbl_country::get();
        $cities = Tbl_city::get();
        $states = Tbl_state::get();

        $newusers = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('user_status', '=','Approved')->where('users.acount_status', '=','true')->where('business_profiles.profile_status', '!=','in_progress')->where('users.roles', 'sprovider')->where('users.created_at','>=',Carbon::now()->subdays(60))->orderBy('users.id', 'desc')->get();

		$authuser1 = auth()->user();
		$user_name_home = User::select('firstname', 'lastname')->where('id', $authuser1->id)->first();




		$current_month = Carbon::now()->format('F');
		$previous_month = Carbon::now()->subMonth()->format('F');

		$order_1_pillar_id = '';
		$order_1_pillar_data = Health_pillar::where('order_by', 1)->orderBy('id', 'asc')->first();
		if($order_1_pillar_data){
			$order_1_pillar_id = $order_1_pillar_data->id;
		}

		$is_first_clicked = 0;
		$get_first_clicked_data = First_clicked::where('user_id', Auth::user()->id)->where('current_month', $current_month)->get();
		if(count($get_first_clicked_data) > 0){
			$is_first_clicked = 1;
		}

		// ======= get max out of point: start =======
		$out_of_score = 0;
		$get_point_system_data = Point_system::select('point_system.*', 'health_pillar.name') 
			->join('health_pillar', 'point_system.pillar_id', '=', 'health_pillar.id')
			->get()->toArray();	
		$stage_1_assessment_point = 0;
		$stage_1_assessment_point_looking_good = 0;
		$stage_1_assessment_point_need_attention = 0;
		$made_booking_count = 0;

		$pillar_name_where_stage_2_not_applicable = "Low Mood and Anxiety";

		foreach ($get_point_system_data as $data) {
			if($data['name'] != $pillar_name_where_stage_2_not_applicable){
				$points = unserialize($data['point']);
				if (isset($points['stage_one_assessment_point'])) {
					$stage_1_assessment_point += (int) $points['stage_one_assessment_point'];
				}
				if (isset($points['made_booking_point'])) {
					$made_booking_count += (int) $points['made_booking_point'];
				}
				if (isset($points['looking_good_point'])) {
					$stage_1_assessment_point_looking_good += (int) $points['looking_good_point'];
				}
				if (isset($points['looking_good_point'])) {
					$stage_1_assessment_point_need_attention += (int) $points['need_attention_point'];
				}
			}
			if($data['name'] == $pillar_name_where_stage_2_not_applicable){
				$points = unserialize($data['point']);
				if (isset($points['stage_one_assessment_point'])) {
					$stage_1_assessment_point += (int) $points['stage_one_assessment_point'];
				}
				if (isset($points['made_booking_point'])) {
					$made_booking_count += (int) $points['made_booking_point'];
				}
			}
		}

		$out_of_score_stage_1_assessment_point_looking_good = $stage_1_assessment_point + $made_booking_count + $stage_1_assessment_point_looking_good;
		$out_of_score_stage_1_assessment_point_need_attention = $stage_1_assessment_point + $made_booking_count + $stage_1_assessment_point_need_attention;
		$count_arr = [$out_of_score_stage_1_assessment_point_looking_good, $out_of_score_stage_1_assessment_point_need_attention];
		$out_of_score = max($count_arr);
		// ======= get max out of point: end =======

		// ======= get the final point: start =======
		$get_final_point = 0;
		$get_final_point_data = Point_submission::where('user_id', Auth::user()->id)->where('month', $current_month)->where('flow_name', '!=', 'made_booking_done_from_default_recommendation')->get();


		if(count($get_final_point_data) > 0){
			foreach($get_final_point_data as $point_key => $point_value){
				$get_final_point += $point_value->final_point;
			}
		}

		// ============ default_recommendation calculation added: start ============
		$get_final_point_data_for_default_recommendation = Point_submission::where('user_id', Auth::user()->id)->where('month', $current_month)->where('flow_name', 'made_booking_done_from_default_recommendation')->sum('final_point');
		$get_final_point += $get_final_point_data_for_default_recommendation;
		$out_of_score += $get_final_point_data_for_default_recommendation;
		// ============ default_recommendation calculation added: end ============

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
				'service_product_business_company_category' => $service_product_business_company_category,
				'business_name' => $rec['business_name'],
				'business_image' => $service_business_image,
				'product_image' => $service_product_image,
				'card_color' => $this->get_list_card_bg(trim($service_product_business_company_category))['list_card_color'],
				'created_at' => $rec['created_at'],
				'updated_at' => $rec['updated_at'],
			];
		}

		// ======== get default recommendations data end ==========



		if($is_first_clicked == 0){

			return redirect()->route('start-assessment');

		}else{

			// ================ check user filled all assessments or not: start ================
			$user_id = $user->id;
			$current_month = Carbon::now()->format('F');
			$default_flows = [
				'stage_one_assessment_opened',
				'stage_one_assessment_done'
			];
			$expected_flow_map = [];
			$pending_pillar_id = [];
			$health_pillars = Health_pillar::orderBy('order_by', 'ASC')->get();
			$health_pillars = $health_pillars->toArray();
			foreach ($health_pillars as $pillar) {
				$name = $pillar['name'];
				if ($name === 'Low Mood and Anxiety') {
					$expected_flow_map[$pillar['id']] = [
						'stage_one_assessment_opened',
						'stage_one_assessment_done',
					];
				} else {
					$expected_flow_map[$pillar['id']] = $default_flows;
				}
			}
			$main_status = 'completed';
			foreach ($health_pillars as $pillar) {
				$pillarId = $pillar['id'];
				$pillar_name = $pillar['name'];
				$userFlows = Point_submission::where('user_id', $user_id)
					->where('pillar_id', $pillarId)
					->where('month', $current_month)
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

			if($main_status == 'not_completed'){
				return redirect('assessment/' . $pending_pillar_id[0] . '?show_for=all');
			}else{
				return view('homekandornew',compact('services','locationdata','countries','cities','states','userlist','newusers','categories','current_loc', 'user_name_home', 'output','lat','lng', 'current_loc_1', 'search__type','search_type_text_for_debug', 'order_1_pillar_id', 'is_first_clicked', 'out_of_score', 'get_final_point', 'pillar_name_where_stage_2_not_applicable', 'default_recommendation'));
			}
			// ================ check user filled all assessments or not: end ================

			// return view('home',compact('services','locationdata','countries','cities','states','userlist','newusers','categories','current_loc', 'user_name_home', 'output','lat','lng', 'current_loc_1', 'search__type','search_type_text_for_debug', 'order_1_pillar_id', 'is_first_clicked', 'out_of_score', 'get_final_point', 'pillar_name_where_stage_2_not_applicable', 'default_recommendation'));
			
		}
		// ======= get the final point: end =======

	}

	
	public function home__old08(Request $request){

		$all_categories_id_selected_by_partners = [];
		$partner_selected_online_service_category_id = [];
		$search_type_text_for_debug = '';
		$all_active_profiles = Business_profile::select('business_profiles.*')
			->join('users', 'users.id', '=', 'business_profiles.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.roles', '=', 'sprovider')
			->where('users.acount_status', 'true')
			->get();

		// get the online service categories start ==========================================
		if($all_active_profiles){
			foreach ($all_active_profiles as $profile) {
				if($profile->service_categories){
					$service_categories = unserialize($profile->service_categories);
					if($service_categories){
						foreach ($service_categories as $category) {
							if ($category['service_type'] === 'option1') { // option1 is for online service
								$partner_selected_online_service_category_id[] = $category['service__cat'];
							}
						}
					}
				}
			}
		}
		
		if(count($partner_selected_online_service_category_id) > 0){
			$partner_selected_online_service_category_id = array_unique($partner_selected_online_service_category_id);
			$partner_selected_online_service_category_id = array_filter($partner_selected_online_service_category_id);
		}else{
			$partner_selected_online_service_category_id = [];
		}
		$select__online_or_not = '';
		if(isset($_GET['business_category']) && in_array($_GET['business_category'], $partner_selected_online_service_category_id)) {
			$select__online_or_not = 'online';
		} else {
			$select__online_or_not = '';
		}

		// get the online service categories start ==========================================
		
		$search__type = '';
		$category__id = '';
		if(isset($_GET['business_category']) && !empty($_GET['business_category']) && $_GET['business_category'] ){
			$search__type = '';
			$category__id = trim($_GET['business_category']);
			if($category__id){
				$search__type = '';
				$get__category__detail = Ad_category::where('id', $category__id)->first();
				if($get__category__detail->type != '' && $get__category__detail->type != null){
					$search__type = $get__category__detail->type;
				}
			}
		}

		$user = auth()->user();

		$services = Ad_service::select('ad_services.*')
			->orderBy('ad_services.created_at', 'asc')
			->join('user_services', 'ad_services.id', '=', 'user_services.service_id')
			->join('business_profiles', 'business_profiles.user_id', '=', 'user_services.user_id')
			->join('users', 'users.id', '=', 'user_services.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.acount_status', '=', 'true')
			->where('users.roles', '=', 'sprovider')
			->groupBy('user_services.service_id')
			->get();

		// ======= get all the categories id selected by partner when they create their profile, services, products  start =========
		if($all_active_profiles){
			foreach ($all_active_profiles as $profile) {
				if($profile->service_categories){
					$service_categories = unserialize($profile->service_categories);
					if($service_categories){
						foreach ($service_categories as $category) {
							// $all_categories_id_selected_by_partners[] = $category['service__cat'] . ' ---- id ---- '. $profile->id;
							$all_categories_id_selected_by_partners[] = $category['service__cat'];
						}
					}
				}
			}
		}
		if(count($all_categories_id_selected_by_partners) > 0){
			$all_categories_id_selected_by_partners = array_unique($all_categories_id_selected_by_partners);
			$all_categories_id_selected_by_partners = array_filter($all_categories_id_selected_by_partners);
		}else{
			$all_categories_id_selected_by_partners = [];
		}

		$categories = [];
		if(count($all_categories_id_selected_by_partners) > 0){
			$categories = Ad_category::select('ad_categories.*')->whereIn('id', $all_categories_id_selected_by_partners)->get();
		}else{
			$categories = Ad_category::select('ad_categories.*')
				->orderBy('ad_categories.order_no', 'asc')
				->join('user_categories', 'ad_categories.id', '=', 'user_categories.category_id')
				->join('business_profiles', 'business_profiles.user_id', '=', 'user_categories.user_id')
				->join('users', 'users.id', '=', 'user_categories.user_id')
				->where('business_profiles.profile_status', 'completed')
				->where('users.acount_status', '=', 'true')
				->where('users.roles', '=', 'sprovider')
				->groupBy('user_categories.category_id')
				->get();
		}
		// ======= get all the categories id selected by partner when they create their profile, services, products  end =========

		// code copied form listing_test2
		$current_user_id = $user->id;
		$current_user_companyreferrel = $user->companyreferrel;
		$services_around_company = 0;
		$service_distance = '';
		$get_company_postcode = '';
		$get_company_lat = '';
		$get_company_long = '';
		$get_company_office = [];
	  	if($current_user_companyreferrel){
		  	$get_company = Ad_company::where('companyslug', $current_user_companyreferrel)->first();
		  	if($get_company){
			  	$get_company_office = \DB::table('company_office')->where('company_id', $get_company['id'])->get();
				if(count($get_company_office) > 0){
					$office_list = [];
					foreach($get_company_office as $office){
						if(($office->longitude != '' || $office->longitude != null) && ($office->latitude != '' || $office->latitude != null)){
							$office_list[] = [
								'id' => $office->id,
								'company_id' => $office->company_id,
								'postcode' => $office->postcode,
								'latitude' => $office->latitude,
								'longitude' => $office->longitude,
								'service_distance' => $office->service_distance
							];
							$services_around_company = 1;
						}else{
							$services_around_company = 0;
						}
					}
				}else{
					$services_around_company = 0;
				}
		  	}
	  	}
	  	if($services_around_company == 1){	
		  	if(count($get_company_office) > 0){
				$current_loc = '';
				$current_loc_1 = '';
				$locationdata = '';
				$lat = $get_company_office[0]->latitude;
				$lng = $get_company_office[0]->longitude;
				$circle_radius = 3959;
				$max_distance = $get_company_office[0]->service_distance;
		  	}
		  	elseif(count($get_company_office) == 1){
				$current_loc = '';
				$current_loc_1 = '';
				$locationdata = '';
				$lat = $get_company_office[0]->latitude;
				$lng = $get_company_office[0]->longitude;
				$circle_radius = 3959;
				$max_distance = $get_company_office[0]->service_distance;
		  	}
	  	}else{
		  	$ip = '101.167.184.0';
		  	$new_req_ip = request()->header('X-Forwarded-For');
			$locationdata = \Location::get($ip); 
			$locationdata_new_req_ip = \Location::get($new_req_ip); 
			$circle_radius = 3959;
			$max_distance = 25;
			if($locationdata->zipCode){
				$current_loc = $locationdata->zipCode;
			}else{
				$current_loc = '';
			}
			$current_loc_1 = '';
			if($locationdata_new_req_ip->zipCode){
				$current_loc_1 = $locationdata_new_req_ip->zipCode;
			}else{
				$current_loc_1 = '';
			}
			$lat = $locationdata->latitude;
			$lng = $locationdata->longitude;
	  	}
	  	$output = '';
		if(isset($_GET['submit']) && $_GET['submit']=='Search'){
		  	if($services_around_company == 1){	
			  	$max_distance = 5;
			  	$get_keyword = $_GET['keyword'];
			  	foreach ($office_list as $office) {
					if($office['postcode'] == $get_keyword) {
						$max_distance = $office['service_distance'];
					}
			  	}
			}else{
				if(!empty($_GET['business_distance'])){
					$max_distance = $_GET['business_distance'];	
				}else{
					$max_distance = 25;	
				}
			}
		  	if(isset($_GET['keyword']) && !empty($_GET['keyword']) ){
			  	$formattedAddr = str_replace(' ','+',$_GET['keyword']);
				$geocodeFromAddr = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddr.'&key='.env('GOOGLE_COMMON_API_KEY').'&sensor=false');
				$output = json_decode($geocodeFromAddr);
				if(!empty($output->results)){
					$lat = $output->results[0]->geometry->location->lat; 
				  	$lng = $output->results[0]->geometry->location->lng;
				}else{
					$lat = 0; 
				  	$lng = 0;
				  	$output = "";
				}
		  	}else{
			  	if(isset($_GET['business_city']) && !empty($_GET['business_city'])){
				  	$formattedAddr = str_replace(' ','+',$_GET['business_city']);
					$geocodeFromAddr = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddr.'&key='.env('GOOGLE_COMMON_API_KEY').'&sensor=false');
					$output = json_decode($geocodeFromAddr);
					if(!empty($output->results)){
						$lat = $output->results[0]->geometry->location->lat; 
					$lng = $output->results[0]->geometry->location->lng;
					}else{
						$lat = 0; 
						$lng = 0;
						$output = "";
					}		
				}else{
					$output = "";
				}
		  	} 

			$userlist = [];
			$search_type_text_for_debug = '';
			// ========= add the product condition ============ 
			if($search__type == "product"){
				$search_type_text_for_debug = 'product search';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->join('user_services', 'user_services.user_id', '=', 'users.id')
				->join('user_categories', 'user_categories.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', '!=','in_progress')
				->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id');
			  	$user->groupBy('business_profiles.user_id');
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
				// if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
				//    	$user->where('user_services.service_id', '=',$_GET['business_service']);
			  	// }
				$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);
			}
			elseif($search__type != 'product' && $select__online_or_not == 'online'){
				$search_type_text_for_debug = 'online search';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->join('user_services', 'user_services.user_id', '=', 'users.id')
				->join('user_categories', 'user_categories.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', '!=','in_progress')
				->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
			  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
			  	if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
				   	isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
				   	isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
				   	isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
						$user->where(function ($query) {
							$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
							->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
							->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
							->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
						});
			  		}
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
				if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
				   	$user->where('user_services.service_id', '=',$_GET['business_service']);
			  	}
				if(isset($_GET['business_city']) && !empty($_GET['business_city'])){
					$user->where('users.city', 'LIKE',"%".$_GET['business_city']."%");
				}
				$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);

				if(count($userlist) == 0){
					$search_type_text_for_debug = 'online search show all related to the category';
					$user = User::query();
					$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
					->join('user_services', 'user_services.user_id', '=', 'users.id')
					->join('user_categories', 'user_categories.user_id', '=', 'users.id')
					->where('business_profiles.profile_status', '!=','in_progress')
					->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
					$user->selectRaw('*,business_profiles.id as id');
					$user->groupBy('business_profiles.user_id');
					if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
						isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
						isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
						isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
							$user->where(function ($query) {
								$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
								->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
								->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
								->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
							});
						}
					if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
						$user->where('user_categories.category_id', '=',$_GET['business_category']);
					}
					if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
						$user->where('user_services.service_id', '=',$_GET['business_service']);
					}
					$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);
				}
			}else{
				$search_type_text_for_debug = 'normal search';
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->join('user_services', 'user_services.user_id', '=', 'users.id')
				->join('user_categories', 'user_categories.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', '!=','in_progress')
				->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
			  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
			  	if(isset($_GET['search_i_deliver_online_sessions']) && $_GET['search_i_deliver_online_sessions'] == 'true' || 
				   	isset($_GET['search_you_travel_to_me']) && $_GET['search_you_travel_to_me'] == 'true' || 
				   	isset($_GET['search_i_travel_to_you']) && $_GET['search_i_travel_to_you'] == 'true' || 
				   	isset($_GET['search_i_send_products_to_you']) && $_GET['search_i_send_products_to_you'] == 'true'){
						$user->where(function ($query) {
							$query->orWhere('business_profiles.i_deliver_online_sessions', $_GET['search_i_deliver_online_sessions'])
							->orWhere('business_profiles.you_travel_to_me', $_GET['search_you_travel_to_me'])
							->orWhere('business_profiles.i_travel_to_you', $_GET['search_i_travel_to_you'])
							->orWhere('business_profiles.i_send_products_to_you', $_GET['search_i_send_products_to_you']);
						});
			  		}
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
				if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
				   	$user->where('user_services.service_id', '=',$_GET['business_service']);
			  	}
				if(isset($_GET['business_city']) && !empty($_GET['business_city'])){
					$user->where('users.city', 'LIKE',"%".$_GET['business_city']."%");
				}
				$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']);
			}
	  	}elseif(isset($_GET['business_service'])){
			$user = User::query();
		  	$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_services', 'user_services.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
		 	$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
		  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
		  	$busi_service=$_GET['business_service'];
		   	if(isset($_GET['business_service']) && !empty($_GET['business_service'])){
				$user->where('user_services.service_id', '=',$_GET['business_service']);
			}
			$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']); 

	  	}elseif(isset($_GET['business_category'])){
			if($search__type == "product"){
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_categories', 'user_categories.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id');
				$user->groupBy('business_profiles.user_id');
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
			}else{
				$user = User::query();
				$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_categories', 'user_categories.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
				$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
				$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
				if(isset($_GET['business_category']) && !empty($_GET['business_category'])){
					$user->where('user_categories.category_id', '=',$_GET['business_category']);
				}
			}
			$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']); 
		}elseif(isset($_GET['business_city'])){
			$user = User::query();
			$user->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->join('user_services', 'user_services.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('users.user_status', '=','Approved')->where('users.acount_status', '=','true');
			$user->selectRaw('*,business_profiles.id as id, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) * cos(radians(longitude) - radians(' . $lng . ')) + sin(radians(' . $lat . ')) * sin(radians(latitude)))) AS distance');
		  	$user->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id');
		  	$business_city=$_GET['business_city'];
		  	if(isset($_GET['business_city']) && !empty($_GET['business_city'])){
			  	$formattedAddr = str_replace(' ','+',$_GET['business_city']);
				$geocodeFromAddr = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddr.'&key='.env('GOOGLE_COMMON_API_KEY').'&sensor=false');
				$output = json_decode($geocodeFromAddr);
				if(!empty($output->results)){
					$lat  = $output->results[0]->geometry->location->lat; 
					$lng = $output->results[0]->geometry->location->lng;
				}else{
					$lat  = 0; 
					$lng = 0;
					$output="";
				}		
				$user->where('users.city', 'LIKE',"%".$_GET['business_city']."%");
		  	}
		  	$userlist=$user->get(['users.name','users.email' ,'users.business_address','business_profiles.profile_logo','users.latitude','users.longitude','business_profiles.user_id']); 
	  	}else{
			$userlist = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('user_status', '=','Approved')->where('users.acount_status', '=','true')->groupBy('business_profiles.user_id')->get();
	  	}

		// don't remove below code =============

        $countries = Tbl_country::get();
        $cities = Tbl_city::get();
        $states = Tbl_state::get();

        $newusers = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('user_status', '=','Approved')->where('users.acount_status', '=','true')->where('business_profiles.profile_status', '!=','in_progress')->where('users.roles', 'sprovider')->where('users.created_at','>=',Carbon::now()->subdays(60))->orderBy('users.id', 'desc')->get();

		$authuser1 = auth()->user();
		$user_name_home = User::select('firstname', 'lastname')->where('id', $authuser1->id)->first();




		$current_month = Carbon::now()->format('F');
		$previous_month = Carbon::now()->subMonth()->format('F');

		$order_1_pillar_id = '';
		$order_1_pillar_data = Health_pillar::where('order_by', 1)->orderBy('id', 'asc')->first();
		if($order_1_pillar_data){
			$order_1_pillar_id = $order_1_pillar_data->id;
		}

		$is_first_clicked = 0;
		$get_first_clicked_data = First_clicked::where('user_id', Auth::user()->id)->where('current_month', $current_month)->get();
		if(count($get_first_clicked_data) > 0){
			$is_first_clicked = 1;
		}

		// ======= get max out of point: start =======
		$out_of_score = 0;
		$get_point_system_data = Point_system::select('point_system.*', 'health_pillar.name') 
			->join('health_pillar', 'point_system.pillar_id', '=', 'health_pillar.id')
			->get()->toArray();	
		$stage_1_assessment_point = 0;
		$stage_1_assessment_point_looking_good = 0;
		$stage_1_assessment_point_need_attention = 0;
		$made_booking_count = 0;

		$pillar_name_where_stage_2_not_applicable = "Low Mood and Anxiety";

		foreach ($get_point_system_data as $data) {
			if($data['name'] != $pillar_name_where_stage_2_not_applicable){
				$points = unserialize($data['point']);
				if (isset($points['stage_one_assessment_point'])) {
					$stage_1_assessment_point += (int) $points['stage_one_assessment_point'];
				}
				if (isset($points['made_booking_point'])) {
					$made_booking_count += (int) $points['made_booking_point'];
				}
				if (isset($points['looking_good_point'])) {
					$stage_1_assessment_point_looking_good += (int) $points['looking_good_point'];
				}
				if (isset($points['looking_good_point'])) {
					$stage_1_assessment_point_need_attention += (int) $points['need_attention_point'];
				}
			}
			if($data['name'] == $pillar_name_where_stage_2_not_applicable){
				$points = unserialize($data['point']);
				if (isset($points['stage_one_assessment_point'])) {
					$stage_1_assessment_point += (int) $points['stage_one_assessment_point'];
				}
				if (isset($points['made_booking_point'])) {
					$made_booking_count += (int) $points['made_booking_point'];
				}
			}
		}

		$out_of_score_stage_1_assessment_point_looking_good = $stage_1_assessment_point + $made_booking_count + $stage_1_assessment_point_looking_good;
		$out_of_score_stage_1_assessment_point_need_attention = $stage_1_assessment_point + $made_booking_count + $stage_1_assessment_point_need_attention;
		$count_arr = [$out_of_score_stage_1_assessment_point_looking_good, $out_of_score_stage_1_assessment_point_need_attention];
		$out_of_score = max($count_arr);
		// ======= get max out of point: end =======

		// ======= get the final point: start =======
		$get_final_point = 0;
		$get_final_point_data = Point_submission::where('user_id', Auth::user()->id)->where('month', $current_month)->where('flow_name', '!=', 'made_booking_done_from_default_recommendation')->get();


		if(count($get_final_point_data) > 0){
			foreach($get_final_point_data as $point_key => $point_value){
				$get_final_point += $point_value->final_point;
			}
		}

		// ============ default_recommendation calculation added: start ============
		$get_final_point_data_for_default_recommendation = Point_submission::where('user_id', Auth::user()->id)->where('month', $current_month)->where('flow_name', 'made_booking_done_from_default_recommendation')->sum('final_point');
		$get_final_point += $get_final_point_data_for_default_recommendation;
		$out_of_score += $get_final_point_data_for_default_recommendation;
		// ============ default_recommendation calculation added: end ============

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
			$service_product_description = isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['service_desc']) ? $service_categories[$rec['service_product_key']]['service_desc'] : '';
			$service_product_business_company_category = isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['business_company_category']) ? $service_categories[$rec['service_product_key']]['business_company_category'] : '';
			$service_business_image = isset($rec['profile_logo']) && $rec['profile_logo'] ? url('image/user_profile/').'/'.$rec['profile_logo'] : url('image/default-image.jpg');
			$service_product_image = isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['product_image']) && $service_categories[$rec['service_product_key']]['product_image'] != '' ? url('image/product/' . $service_categories[$rec['service_product_key']]['product_image']) : url('image/default-image.jpg');
			$default_recommendation[] = [
				'id' => $rec['id'],
				'partner_id' => $rec['partner_id'],
				'business_profile_id' => $rec['business_profile_id'],
				'service_product_key' => $rec['service_product_key'],
				'multiple_location' => $rec['multiple_location'],
				'wellbeing_point' => $rec['wellbeing_point'],
				'service_product_name' => $service_product_name,
				'service_product_description' => $service_product_description,
				'service_product_business_company_category' => $service_product_business_company_category,
				'business_name' => $rec['business_name'],
				'business_image' => $service_business_image,
				'product_image' => $service_product_image,
				'card_color' => $this->get_list_card_bg(trim($service_product_business_company_category))['list_card_color'],
				'created_at' => $rec['created_at'],
				'updated_at' => $rec['updated_at'],
			];
		}

		// ======== get default recommendations data end ==========



		if($is_first_clicked == 0){

			return redirect()->route('start-assessment');

		}else{

			// ================ check user filled all assessments or not: start ================
			$user_id = $user->id;
			$current_month = Carbon::now()->format('F');
			$default_flows = [
				'stage_one_assessment_opened',
				'stage_one_assessment_done'
			];
			$expected_flow_map = [];
			$pending_pillar_id = [];
			$health_pillars = Health_pillar::orderBy('order_by', 'ASC')->get();
			$health_pillars = $health_pillars->toArray();
			foreach ($health_pillars as $pillar) {
				$name = $pillar['name'];
				if ($name === 'Low Mood and Anxiety') {
					$expected_flow_map[$pillar['id']] = [
						'stage_one_assessment_opened',
						'stage_one_assessment_done',
					];
				} else {
					$expected_flow_map[$pillar['id']] = $default_flows;
				}
			}
			$main_status = 'completed';
			foreach ($health_pillars as $pillar) {
				$pillarId = $pillar['id'];
				$pillar_name = $pillar['name'];
				$userFlows = Point_submission::where('user_id', $user_id)
					->where('pillar_id', $pillarId)
					->where('month', $current_month)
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

			if($main_status == 'not_completed'){
				return redirect('assessment/' . $pending_pillar_id[0] . '?show_for=all');
			}else{
				return view('home__old08',compact('services','locationdata','countries','cities','states','userlist','newusers','categories','current_loc', 'user_name_home', 'output','lat','lng', 'current_loc_1', 'search__type','search_type_text_for_debug', 'order_1_pillar_id', 'is_first_clicked', 'out_of_score', 'get_final_point', 'pillar_name_where_stage_2_not_applicable', 'default_recommendation'));
			}
			// ================ check user filled all assessments or not: end ================

			// return view('home__old08',compact('services','locationdata','countries','cities','states','userlist','newusers','categories','current_loc', 'user_name_home', 'output','lat','lng', 'current_loc_1', 'search__type','search_type_text_for_debug', 'order_1_pillar_id', 'is_first_clicked', 'out_of_score', 'get_final_point', 'pillar_name_where_stage_2_not_applicable', 'default_recommendation'));
			
		}
		// ======= get the final point: end =======

	}


	public function get_assessment_and_submitted_assessment_data($month = null, $user_id = null){
		$get_stage_one_main_question = Stage_one_main_question::select('stage_one_main_question.*', 'health_pillar.name as pillar_name')
			->leftjoin('health_pillar', 'health_pillar.id', '=', 'stage_one_main_question.pillar_id')
			->orderBy('health_pillar.order_by', 'ASC')	
			->get();

		$main_question_id = [];
		$sub_question_id = [];
		$get_the_submitted_test_by_current_month_data = Assessment_point::where('month', $month)->where('user_id', $user_id)->get();
		if(count($get_the_submitted_test_by_current_month_data) > 0){
			foreach($get_the_submitted_test_by_current_month_data as $key=>$value){
				$main_question_id[] = $value->main_question_id;
				$sub_question_id[] = $value->sub_question_id;
			}
			$main_question_id = array_unique($main_question_id);
			$sub_question_id = array_unique($sub_question_id);
		}

		$response = [
			'get_stage_one_main_question' => $get_stage_one_main_question->toArray(),
			'main_question_id' => $main_question_id,
			'sub_question_id' => $sub_question_id
		];
		
		return $response;
	}


	public function assessment(Request $request){
		$user = auth()->user();
		$current_month = Carbon::now()->format('m-Y');
		

		// ========= get the main question =========
		$get_stage_one_main_question = $this->get_assessment_and_submitted_assessment_data()['get_stage_one_main_question'];


		// ======= get the submitted main_question_id and sub_question_id =======
		$main_question_id = $this->get_assessment_and_submitted_assessment_data($current_month, $user->id)['main_question_id'];
		$sub_question_id = $this->get_assessment_and_submitted_assessment_data($current_month, $user->id)['sub_question_id'];	


		// ========= if assessment already submitted then redirect to home page ========
		if(count($main_question_id) == count($get_stage_one_main_question)){
			return redirect()->route('home');
		}


		// ========= make the full assessment question data =========
		$full_question_data = [];
		$is_already_submitted = '';
		if(count($get_stage_one_main_question) > 0){
			foreach ($get_stage_one_main_question as $key => $value) {
				$sub_questions = Stage_one_sub_question::where('stage_one_main_question_id', $value['id'])->get();
				$sub_question_data = [];
				foreach ($sub_questions as $sub_question_key => $sub_question_value) {
					$options = Stage_one_sub_question_option::where('stage_one_sub_question_id', $sub_question_value->id)->get();
					$option_data = [];
					foreach ($options as $option_key => $option_value) {
						$option_data[] = [
							'option_id' => $option_value->id,
							'point' => $option_value->point,
							'option_text' => $option_value->stage_one_general_option,
						];
					}
					$sub_question_data[] = [
						'sub_question_id' => $sub_question_value->id,
						'sub_question_text' => $sub_question_value->stage_one_sub_question_text,
						'option' => $option_data,
					];
				}
				$full_question_data[] = [
					'main_question_id' => $value['id'],
					'pillar_id' => $value['pillar_id'],
					'pillar_name' => $value['pillar_name'],
					'main_question_step' => $value['step'],
					'test_name' => $value['test_name'],
					'main_question_text' => $value['main_question_text'],
					'sub_question' => $sub_question_data,
				];
			}
		}else{
			$full_question_data = []; 
		}

		return view('assessment', compact('full_question_data', 'main_question_id', 'sub_question_id', 'is_already_submitted'));

	}


	public function assessment_submit(Request $request){

		$is_last_question 				= $request->is_last_question;
		$is_stage_1_assessment_finish 	= $request->is_stage_1_assessment_finish;
		$pillar_id 						= $request->pillar_id;
		$user_id 						= $request->user_id;
		$answer 						= $request->answer;

		$current_month = Carbon::now()->format('m-Y');

		$stage_one_assessment_point = '';
		$need_attention_point = '';
		$looking_good_point = '';
		$stage_one_assessment_test_total_point = '';
		$flow_result = '';
		$test_result_name = '';

		// ========= get the flow point from point system =========
		$stage_one_assessment_point = $this->get_point('stage_1_assessment_point', $pillar_id);
		$need_attention_point = $this->get_point('stage_1_assessment_point_need_attention', $pillar_id);
		$looking_good_point = $this->get_point('stage_1_assessment_point_looking_good', $pillar_id);

		if(count($answer) > 0){
			foreach($answer as $key => $answer){
				$save_answer = Assessment_point::create([
					'user_id' 			=> $answer['user_id'] ?? null,
					'pillar_id' 		=> $answer['pillar_id'] ?? null,
					'main_question_id' 	=> $answer['main_question_id'] ?? null,
					'sub_question_id' 	=> $answer['sub_question_id'] ?? null,
					'option_id' 		=> $answer['option_id'] ?? null,
					'point' 			=> $answer['point'] ?? null,
					'date' 				=> $answer['date'] ?? null,
					'month' 			=> $answer['month'] ?? null
			   	]);
			}

			// ========== make the sum of the test ========
			$stage_one_assessment_test = Assessment_point::where('pillar_id', $pillar_id)->where('user_id', $user_id)->where('month', $current_month)->get();
			if(count($stage_one_assessment_test) > 0){
				$stage_one_assessment_test_total_point = $stage_one_assessment_test->sum('point');	
				if($stage_one_assessment_test_total_point > 2){
					$test_result_name = 'need_attention';
				}else{
					$test_result_name = 'looking_good';
				}
			}
			// ========= now update the test results =========
			$update_assessment_test_result = Assessment_point::where('pillar_id', $pillar_id)->where('user_id', $user_id)->where('month', $current_month)->update([
				'test_result'=> $test_result_name
			]);


			// ========== check if the question is pillar last question then calculate the result and save the assessment done point ==========
			if($is_last_question == 'yes'){

				// ========= get the test results =========
				$get_stage_one_assessment_test_result = Assessment_point::where('pillar_id', $pillar_id)->where('user_id', $user_id)->where('month', $current_month)->pluck('test_result')->toArray();

				// ====== make sure test_result will be need_attention or looking_good ======
				if(in_array('need_attention', $get_stage_one_assessment_test_result) || in_array('looking_good', $get_stage_one_assessment_test_result)){
					
					// ====== if need_attention exist then final result of the pillar will be need_attention otherwise looking_good =====
					if(in_array('need_attention', $get_stage_one_assessment_test_result)){
						$flow_result = 'need_attention';
					}else{
						$flow_result = 'looking_good';
					}
	
					$flow_submitted = [];
					$final_point = 0;
	
					if ($flow_result == 'need_attention') {
						$final_point = $need_attention_point;
						$flow_submitted = [
							'type' => 'stage_one_assessment_done',
							'is_submit' => 'yes',
							'flow_result' => 'need_attention',
							'flow_point' => $need_attention_point,
							'date' => date('Y-m-d H:i:s'),
							'month' => $current_month,
						];
					} elseif ($flow_result == 'looking_good') {
						$final_point = $looking_good_point;
						$flow_submitted = [
							'type' => 'stage_one_assessment_done',
							'is_submit' => 'yes',
							'flow_result' => 'looking_good',
							'flow_point' => $looking_good_point,
							'date' => date('Y-m-d H:i:s'),
							'month' => $current_month,
						];
					}
					
					// ========== save the point ==========
					$save_points = Point_submission::create([
						'user_id' 			=> $user_id ?? null,
						'pillar_id' 		=> $pillar_id ?? null,
						'flow_name' 		=> 'stage_one_assessment_done',
						'flow_submitted' 	=> serialize($flow_submitted),
						'final_point' 		=> $final_point,
						'month' 			=> $current_month
					]);

				}


				// ========= check if the assessment is the last question, if yes then save the point as above and redirect to home otherwise save the point only =========
				if($is_stage_1_assessment_finish == 'yes'){ 
					$response = [
						'status' => 'success',
						'message' => 'Stage 1 Assessment Completed',
						'url' => route('home')
					];
				}
				else{
					$response = [
						'status' => 'success',
						'message' => 'Pillar Assessment Submitted',
						'url' => ''
					];
				}
			}
			else{
				// ========== submit the pillar test and save assessment open point initially ==========
				$get_assessment_opened_for_this_month = Point_submission::where('month', $current_month)->where('user_id', $user_id)->where('pillar_id', $pillar_id)->where('flow_name', 'stage_one_assessment_opened')->get();
				if(count($get_assessment_opened_for_this_month) == 0){
					$flow_submitted = [];
					$flow_submitted = [
						'type' => 'stage_one_assessment_opened',
						'is_submit' => 'no',
						'flow_result' => 'assessment_opened',
						'flow_point' => $stage_one_assessment_point,
						'date' => date('Y-m-d H:i:s'),
						'month' => $current_month,
					];
					$save_points = Point_submission::create([
						'user_id' 			=> $user_id,
						'pillar_id' 		=> $pillar_id,
						'flow_name' 		=> 'stage_one_assessment_opened',
						'flow_submitted' 	=> serialize($flow_submitted),
						'final_point' 		=> $stage_one_assessment_point,
						'month' 			=> $current_month
					]);
				}

				$get_stage_one_main_question = $this->get_assessment_and_submitted_assessment_data()['get_stage_one_main_question']; // get the main question
				$main_question_id = $this->get_assessment_and_submitted_assessment_data($current_month, $user_id)['main_question_id']; // get the submitted main_question_id
				$sub_question_id = $this->get_assessment_and_submitted_assessment_data($current_month, $user_id)['sub_question_id']; // get the submitted sub_question_id	

				// ========= if assessment already submitted then redirect to home page ========
				if(count($main_question_id) == count($get_stage_one_main_question)){
					$response = [
						'status' => 'success',
						'message' => 'Pillar Test Submitted',
						'url' => route('home')
					];
				}else{
					$response = [
						'status' => 'success',
						'message' => 'Pillar Test Submitted',
						'url' => ''
					];
				}

			}
		}
		else{
			// ========== send error message ==========
			$response = [
				'status' => 'error',
				'message' => 'Something went wrong!',
				'url' => ''
			];
		}
		return response()->json($response);
	}


	public function customer_questionnaire(Request $request, $pillar_id): mixed{

		$get_flow_result = isset($_GET['fr']) && $_GET['fr'] != '' ? $_GET['fr'] : '';
		if($get_flow_result != 'need_attention' && $get_flow_result != 'looking_good'){
			abort(404);
		}
		if($pillar_id && $get_flow_result){

			$current_month = Carbon::now()->format('m-Y');
			$current_user_data = auth()->user();
			if($current_user_data){
				$current_user_id = $current_user_data->id;
			}
			// ==========================================================================
			// ======== initially save the data if assessment 2 is opened: start ========
			// ==========================================================================
			$get_assessment_opened_for_this_month = Point_submission::where('month', $current_month)->where('user_id', $current_user_id)->where('pillar_id', $pillar_id)->where('flow_name', 'stage_two_assessment_opened')->get();
			if(count($get_assessment_opened_for_this_month) == 0){
				$stage_two_assessment_point = '';
				$flow_result = '';
				$flow_submitted = [];
				$flow_submitted = [
					'type' => 'stage_two_assessment_opened',
					'is_submit' => 'no',
					'flow_result' => 'assessment_two_opened',
					'flow_point' => 0,
					'date' => date('Y-m-d H:i:s'),
					'month' => $current_month,
				];
				$save_points = Point_submission::create([
					'user_id' 			=> $current_user_id,
					'pillar_id' 		=> $pillar_id,
					'flow_name' 		=> 'stage_two_assessment_opened',
					'flow_submitted' 	=> serialize($flow_submitted),
					'final_point' 		=> 0,
					'month' 			=> $current_month
				]);
			}
			// ========================================================================
			// ======== initially save the data if assessment 2 is opened: end ========
			// ========================================================================


			// ========================== All questionnaire start ==========================
			$is_count_valid = 'valid';
			$questionnaire = Questionnaire::join('questionnaire_option', 'questionnaire.id', '=', 'questionnaire_option.question_id')
				->select(
					'questionnaire.id as question_id',
					'questionnaire.question',
					'questionnaire.pillar_id',
					'questionnaire.type as question_type',
					'questionnaire_option.id as option_id',
					'questionnaire_option.type as option_type',
					'questionnaire_option.option_name',
					'questionnaire_option.interpretation_id'
				)
				->orderBy('questionnaire.id', 'asc')
				->orderBy('questionnaire_option.id', 'asc')
				->where('questionnaire.pillar_id', $pillar_id)
				->where('questionnaire.stage_one_result', $get_flow_result)
				->get();
			$result = [];
			foreach ($questionnaire as $item) {
				$question_id = $item->question_id;
				if (!isset($result[$question_id])) {
					$result[$question_id] = [
						"question_id" => $item->question_id,
						"question" => $item->question,
						"pillar_id" => $item->pillar_id,
						"question_type" => $item->question_type,
						"options" => []
					];
				}
				$result[$question_id]['options'][] = [
					"id" => $item->option_id,
					"type" => $item->option_type,
					"option_type" => preg_match('/\.(jpg|jpeg|png)$/i', $item->option_name) ? 'image_type' : 'text_type',
					"option_name" => preg_match('/\.(jpg|jpeg|png)$/i', $item->option_name) ? url('/image/questionnaire_image').'/'.$item->option_name : $item->option_name,
					"interpretation_id" => $item->interpretation_id
				];
			}
			$result = array_values($result);	
			// ========================== All questionnaire end ==========================

			$submission_data = [];
			$get_questionnaire = Questionnaire::where('pillar_id', $pillar_id)->where('stage_one_result', $get_flow_result)->get();
			$get_questionnaire_count = count($get_questionnaire);
			$get_pillar_full = Health_pillar::where('id', $pillar_id)->first();

			$pillar_name = '';
			if($get_pillar_full){
				$pillar_name = $get_pillar_full->name;
			}

			$get_all_interpretation = Interpretation::select('id', 'name', 'multiple_check', 'point')->get();

			// Check for user's questionnaire submissions for the current month
			$check_user_questionnaire_submission = Questionnaire_submission::where('user_id', Auth::user()->id)->where('month', $current_month)->where('pillar_id', $pillar_id)->first();

			$is_count_valid = 'valid';

			if ($check_user_questionnaire_submission) {
				$check_submitted_question = unserialize($check_user_questionnaire_submission->questionnaire_data);
				$check_submitted_question_count = count($check_submitted_question);

				if($check_submitted_question_count > $get_questionnaire_count){
					$is_count_valid = 'invalid';
				}else{
					$is_count_valid = 'valid';
				}

				$submission_data = ['submission' => $check_user_questionnaire_submission];
				if ($check_submitted_question_count == $get_questionnaire_count) {
					return redirect()->action([FrontController::class, 'home']); // Redirect to the home page with complete data
				} else {
					return view('customer-questionnaire', compact('result', 'submission_data', 'get_all_interpretation', 'is_count_valid', 'pillar_id', 'pillar_name')); // Redirect to the question route with pending question data
				}
			} else {
				return view('customer-questionnaire', compact('result', 'submission_data', 'get_all_interpretation', 'is_count_valid', 'pillar_id', 'pillar_name')); // Redirect to the question route with all questions
			}

		}else{
			abort(404);
		}
	}


	public function customer_questionnaire_submit(Request $request){
		$request->validate([
			'questions' => 'required|array',
			'user_id' => 'required',
		]);

		$current_month = Carbon::now()->format('m-Y');

		$interpretation_data = null;
		$final_score = null;
		$is_submitted = null;

		$pillar_id = $request->pillar_id;

		$questionnaireData = [];
		foreach ($request->input('questions') as $question) {
			$dataToSerialize = [
				'question_id' => $question['question_id'],
				'pillar_id' => $question['pillar_id'],
				'question_type' => $question['question_type'],
				'selected_option_ids' => $question['selected_option_ids'],
				'selected_interpretation_ids' => $question['selected_interpretation_ids'],
			];
			$questionnaireData[] = $dataToSerialize;
		}

		$serializedData = serialize($questionnaireData);

		$submission = Questionnaire_submission::where('user_id', $request->input('user_id'))->where('month', $current_month)->where('pillar_id', $pillar_id)->first();

		if ($submission) {
			$existingData = unserialize($submission->questionnaire_data);
			$existingData = array_merge($existingData, $questionnaireData);
			$submission->questionnaire_data = serialize($existingData);
			$submission->final_score = null;
			$submission->save();
		} else {
			Questionnaire_submission::create([
				'user_id' => $request->input('user_id'),
				'pillar_id' => $pillar_id,
				'questionnaire_data' => $serializedData,
				'interpretation_data' => null,
				'final_score' => null,
				'month' => $current_month,
			]);
		}

		if($request->is_last_question == 'yes'){
			// update and create interpretation_data, final_score, is_submitted, submission_date, month here
			$get_user_questionnaire_data = Questionnaire_submission::where('user_id', $request->input('user_id'))->where('month', $current_month)->where('pillar_id', $pillar_id)->first();
			if($get_user_questionnaire_data){
				if($get_user_questionnaire_data->questionnaire_data != ''){
					$questionnaireData = unserialize($get_user_questionnaire_data->questionnaire_data);	
					$interpretationCounts = [];
					$pillarPoints = [];
					foreach ($questionnaireData as $question) {
						foreach ($question['selected_interpretation_ids'] as $interpretationId) {
							if (isset($interpretationCounts[$interpretationId])) {
								$interpretationCounts[$interpretationId]++;
							}else{
								$interpretationCounts[$interpretationId] = 1;
							}

							// Get the points associated with the interpretation
							$point = \DB::table('interpretation')->where('id', $interpretationId)->value('point');
							$totalPoint = $point; // total points per interpretation
			
							// Sum up points for the corresponding pillar_id
							if (isset($pillarPoints[$question['pillar_id']])) {
								$pillarPoints[$question['pillar_id']] += $totalPoint; // accumulate points
							} else {
								$pillarPoints[$question['pillar_id']] = $totalPoint; // initialize points
							}
						}
					}
					$formattedInterpretationData = [];
					$finalScore = 0;
					foreach ($interpretationCounts as $id => $count) {
						$point = \DB::table('interpretation')->where('id', $id)->value('point');
						$totalPoint = $point * $count;
						$finalScore += $totalPoint;
						$formattedInterpretationData[] = [
							'interpretation_id' => $id,
							'total_count' => $count,
							'total_point' => $totalPoint,
						];
					}
					$interpretation_data = serialize($formattedInterpretationData);
					$final_score = $finalScore;
					$is_submitted = 1;

					// Prepare pillar data
					$pillar_data = [];
					foreach ($pillarPoints as $pillar_id => $total_point) {
						$pillar_data[] = [
							'pillar_id' => $pillar_id,
							'total_point' => $total_point,
							'division_by_5' => $total_point / 5,
						];
					}
					$pillar_data_final = serialize($pillar_data);
				}else{
					$interpretation_data = null;
					$pillar_data = null;
					$final_score = null;
					$is_submitted = null;
				}
			}else{
				$interpretation_data = null;
				$pillar_data = null;
				$final_score = null;
				$is_submitted = null;
			}

			$update_questionnaire_submission = Questionnaire_submission::where('user_id', $request->input('user_id'))->where('month', $current_month)->where('pillar_id', $pillar_id)->update([
				'is_submitted' => $is_submitted,
				'submission_date' => Carbon::now(),
				'interpretation_data' => $interpretation_data,
				'pillar_data' => $pillar_data_final,
				'final_score' => $final_score
			]);

			// ==============================================================================
			// =================== update data in point_submission: start ===================
			// ==============================================================================
			$level_name = '';
			$level_point = 0;
			if(($final_score / 5) >= 6 && ($final_score / 5) <= 10){
				$level_name = 'level_1';
				$level_point = $this->get_point('stage_2_assessment_point_level_1', $pillar_id);
			}
			elseif(($final_score / 5) >= 11 && ($final_score / 5) <= 15){
				$level_name = 'level_2';
				$level_point = $this->get_point('stage_2_assessment_point_level_2', $pillar_id);
			}
			elseif(($final_score / 5) >= 16 && ($final_score / 5) <= 20){
				$level_name = 'level_3';
				$level_point = $this->get_point('stage_2_assessment_point_level_3', $pillar_id);
			}
			elseif(($final_score / 5) >= 21 && ($final_score / 5) <= 25){
				$level_name = 'level_4';
				$level_point = $this->get_point('stage_2_assessment_point_level_4', $pillar_id);
			}
			elseif(($final_score / 5) >= 26 && ($final_score / 5) <= 30){
				$level_name = 'level_5';
				$level_point = $this->get_point('stage_2_assessment_point_level_5', $pillar_id);
			}

			$flow_submitted = [
				'type' => 'stage_two_assessment_done',
				'is_submit' => 'yes',
				'flow_result' => 'stage_two_assessment_submitted_and_got_'.$level_name,
				'level' => $level_name,
				'flow_point' => $level_point,
				'date' => date('Y-m-d H:i:s'),
				'month' => $current_month,
			];
			$save_points = Point_submission::create([
				'user_id' 			=> $request->input('user_id'),
				'pillar_id' 		=> $pillar_id,
				'flow_name' 		=> 'stage_two_assessment_done',
				'flow_submitted' 	=> serialize($flow_submitted),
				'final_point' 		=> $level_point,
				'month' 			=> $current_month
			]);
			// ==============================================================================
			// =================== update data in point_submission: end =====================
			// ==============================================================================

			return response()->json(['success' => true, 'message' => 'Data saved successfully.', 'redirect' => 1]);

		}else{

			return response()->json(['success' => true, 'message' => 'Data saved successfully.', 'redirect' => 0]);
		}

	}


	public function first_clicked(Request $request){
		$order_1_pillar_data = Health_pillar::where('order_by', 1)->orderBy('id', 'asc')->first();
		if($order_1_pillar_data){
			$order_1_pillar_id = $order_1_pillar_data->id;
		}

		$user_id = $request->user_id;
		$click_type = $request->click_type;
		$current_month = $request->current_month;
		First_clicked::updateOrCreate(
			['user_id' => $user_id],
			['current_month' => $current_month,'click_type' => $click_type]
		);
		if($click_type == 'start'){
			$response = [
				'status' => 'success',
				'message' => 'First click saved successfully!',
				'url' => url("assessment"),
			];
		}else{
			$response = [
				'status' => 'success',
				'message' => 'First click saved successfully!',
				'url' => url("homenew")
			];
		}
		return response()->json($response);
	}


	public function txt_mail(Request $request){
        $zoom_details_shows  = Zoom_access_token::where('user_id', '=', 124)->first();
		if(isset($zoom_details_shows) && !empty($zoom_details_shows->account_id)){
			$clientId = $zoom_details_shows->client_id;
			$clientSecret = $zoom_details_shows->client_secret;
			$accountId = $zoom_details_shows->account_id;
			// Encode the client ID and client secret in Base64
			$base64Credentials = base64_encode($clientId . ':' . $clientSecret);
			// Zoom OAuth token URL
			$tokenUrl = 'https://zoom.us/oauth/token';
			// Request body data
			$zoomdata = [
			    'grant_type' => 'account_credentials',
			    'account_id' => $accountId,
			];

			$headers = [
			    'Authorization' => 'Basic ' . $base64Credentials,
			    'Content-Type' => 'application/x-www-form-urlencoded',
			];

			$client = new \GuzzleHttp\Client(); 
			$response2 = $client->post($tokenUrl, [
			    'headers' => $headers,
			    'form_params' => $zoomdata,
			]);

			$responseBody = json_decode($response2->getBody(), true);
			if (isset($responseBody['access_token'])) {
				$accessToken = $responseBody['access_token'];
			    $apiUrl = 'https://api.zoom.us/v2/users/me/meetings'; // Replace "me" with the user's ID if needed
			    $start_time = new \DateTime('2023-10-12T3:00:00');
                $end_time = new \DateTime('2023-10-12T4:00:00');
                $startTime = $start_time->format('H:i');
                $endTime = $end_time->format('H:i');
                $duration = (strtotime($endTime) - strtotime($startTime)) / 60;
     			$meetingData = array(
			        'topic' => 'My Zoom Meeting',
			        'type' => 2, // 1 for instant meeting, 2 for scheduled meeting
			        'start_time' => '2023-10-12T3:00:00', // Replace with your desired start time
			        'duration' => 60, // Meeting duration in minutes
			    );

			    $ch = curl_init($apiUrl);
			    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			    curl_setopt($ch, CURLOPT_POST, true);
			    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($meetingData));
			    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			        'Content-Type: application/json',
			        'Authorization: Bearer ' . $accessToken,
			    ));

			    $meetingDetails = curl_exec($ch);
				print_r($meetingDetails);
				die;

			   	if (isset($meetingDetails['id'])) {
			        $meetingId = $meetingDetails['id'];
                    $joinUrl = $meetingDetails['join_url'];
                    $zoom_history = new Zoom_data;
                    $zoom_history->user_id = $user_id; 
                    $zoom_history->supplier_id = $supplier_id;
                    $zoom_history->zoom_id = $meetingId;
                    $zoom_history->join_url = $joinUrl;
                    $zoom_history->save();

                 	$emailzoombody = '<p style="text-align: center;">Hello '.$user->firstname .' '.$user->lastname.'</p>
                    <p style="text-align: center;">Click Open Zoom Meetings on the dialog shown by your browser
                        If you don’t see a dialog, click Launch Meeting below</p><div align="center" style="margin: 12px auto;">
                    <a href="'.$joinUrl.'" target="_blank" class="v-button v-font-size" style="margin: 20px 0!important; box-sizing: border-box;display: inline-block;text-align: center;color: #FFFFFF !important; font-size: 18px; background-color: #FF284B !important; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 14px;"><span style="display:block;padding:14px 33px;line-height:120%;"><strong><span style="line-height: 16.8px; font-size:18px">Launch Meeting</span></strong></span></a><div align="center" style="margin-top: 20px;">'.$link1.'</div>';

					$data = [
                      'subject' => 'Zoom invitation link',
                      'email' => $user->email,
                      'content' => $emailzoombody
                    ];

                  	// $send_email1 = Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
                    //     $message->to($data['email'])->subject($data['subject']);
					// });


                    /* partner email send  */
                 	
                    $emailbody1 ='<p style="text-align: center;">Thank you for booking, you have booked with '.$supplier_data->business_name .',</p>
                    <p style="text-align: center;">Please click this link to join your booking:
                    <a href="'.$joinUrl.'" target="_blank">'.$joinUrl.'</a></p><br>
                    <p style="text-align: center;color:black;">We hope that you enjoy your booking, please note that if you wish to cancel/reschedule your booking you must do so more than 24 hours of your session booking. Changes made within 24 hours of your booking time will be charged in full.</p><br><p style="color:black;">Thank you for your booking and enjoy!</p>';

					$data1 = [
                      'subject' => 'Zoom invitation link',
                      'email' => $supplier_data->email,
                      'content' => $emailbody1
                    ];

                    // $send_email = Mail::send(['html' => 'email_template'], $data1, function($message) use ($data1) {
                    //   $message->to($data1['email'])->subject($data1['subject']);
                    // });

			    }
			}
		}
 	}


	public function service_feedback_form($booking_id){
		$booking_id = $booking_id;
		return view('/service_feedback_form',compact('booking_id'));
	}


	public function service_feedback_submit(Request $request){
		Booking_table::where('id',$request->booking_id )->update([
			'subject' => $request->subject,
			'query' => $request->comment,
		]);	
		return redirect()->back()->with('message', ' Submitted!');;
	}


	public function submit_review($user_id, $partner_id, $booking_id){
		$user_id=$user_id;
		$partner_id=$partner_id;
		$booking_id=$booking_id;
		$review_check = Partner_review::select('partner_reviews.*')
            ->where('partner_reviews.user_id', '=', $user_id)
            ->where('partner_reviews.booking_id', '=', $booking_id)
            ->get();
		$re_count = '';	
		if(count($review_check) > 0){
			$re_count = 1;	
		}else{
			$re_count = 0;	
		}
		if(isset($_GET['ty']) && $_GET['ty'] == 'rbpc'){
			$review_type       = 'review_by_partner_to_cus';
		}else{
			$review_type       = 'review_by_cus_to_partner';
		}
		return view('/submit_review',compact('user_id','partner_id','booking_id','re_count', 'review_type'));
	}


	public function submit_cus_review(Request $request){
        request()->validate([
            'rating' => 'required',
            'comment' => 'required',
            'user_id' => 'required',
            'partner_id' => 'required',
            'booking_id' => 'required'
        ]);
		
		$review['review_type']  = $request->review_type;
        $review['rating']       = $request->rating;
        $review['comment']      = $request->comment;
        $review['user_id']      = $request->user_id;
        $review['partner_id']   = $request->partner_id;
        $review['booking_id']   = $request->booking_id;

        \DB::table('partner_reviews')->insert($review);

		if($request->review_type == 'review_by_cus_to_partner'){
			$post_purchase_feedback_point = $this->get_point('post_purchase_feedback');
			$start_of_month = Carbon::now()->startOfMonth()->toDateString();
			$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
			$user_post_purchase_feedback_data = Point_submission::where('flow_name', 'post_purchase_feedback')
				->whereBetween('created_at', [$start_of_month, $end_of_month])
				->get();
			$current_month = Carbon::now()->format('m-Y');
			if(count($user_post_purchase_feedback_data) < $this->get_max_action('post_purchase_feedback') ){
				$flow_submitted = [];
				$flow_submitted = [
					'type' => 'post_purchase_feedback',
					'is_submit' => 'yes',
					'flow_result' => 'post_purchase_feedback',
					'flow_point' => $post_purchase_feedback_point,
					'date' => date('Y-m-d H:i:s'),
					'month' => $current_month,
				];
				$save_points = Point_submission::create([
					'user_id' 			=> $request->user_id,
					'pillar_id' 		=> null,
					'flow_name' 		=> 'post_purchase_feedback',
					'flow_submitted' 	=> serialize($flow_submitted),
					'final_point' 		=> $post_purchase_feedback_point,
					'month' 			=> $current_month
				]);
			}
		}

        return redirect()->route('front.submit_cus_review')->with('message', 'Review Submitted!');

    }


    public function currencyChange(Request $request){
    	$currency = $request->currency;
    	if($request->currency == 'gbp' || $request->currency == 'usd'){
    		session_start(); 
    		$_SESSION['currency'] = $request->currency;
		}
    	return redirect()->back();
    }


    function toDate($x){
		return date('Y-m-d', $x);
	}


    public function get_categories(Request $request){
		$slected_category=$_POST['category'];
		$cat = explode(",",$slected_category);
		$services = Ad_service::orderBy('ad_services.cat_id', 'ASC')
			->select('ad_categories.category_name as cat_name', 'ad_services.*')
			->join('ad_categories', 'ad_categories.id', '=', 'ad_services.cat_id')
			->whereIn('ad_services.cat_id',$cat)->get();

		$user_sel_ser = [];
		if(isset($_POST['user_id'])){
			$user_id = $_POST['user_id'];
			$user_sel_ser = [];
			if(isset($user_id) && $user_id){
				$user_sel_ser = User_services::where('user_id', $user_id)->get();
			}
		}

		$html ='';
		if(!empty($services)){
			foreach($services as $service){
				$selected = '';
				if(!empty($user_sel_ser )){
					$selected = $user_sel_ser->contains('service_id', $service->id) ? 'selected' : '';
				}
				$html.='<option '.$selected.' value="'.$service->id.'">'.$service->service_name. ' (' . $service->cat_name . ')'  .'</option>';
			}
		}
		echo $html;
		die;
	}


	public function get_homecategories__old4june(Request $request){
		$slected_category=$_POST['category'];
		$services = Ad_service::where('cat_id',$slected_category)->get();
		$html ='<option value="" selected>Select Service / Product</option>';
		if(!empty($services)){
			foreach($services as $service){
				$html.='<option value="'.$service->id.'">'.$service->service_name.'</option>';
			}
		}
		echo $html;
		die;
	}


	public function get_homecategories(Request $request){
		$selected_category=$_POST['category'];

		// $services = Ad_service::where('cat_id',$selected_category)->get();

		$services = Ad_service::select('ad_services.*')
		->orderBy('ad_services.created_at', 'asc')
		->join('user_services', 'ad_services.id', '=', 'user_services.service_id')
		->join('business_profiles', 'business_profiles.user_id', '=', 'user_services.user_id')
		->join('users', 'users.id', '=', 'user_services.user_id')
		->where('business_profiles.step', '=', 8)
		->where('users.acount_status', '=', 'true')
		->where('users.roles', '=', 'sprovider')
		->where('ad_services.cat_id', $selected_category)
		->groupBy('user_services.service_id')
		->get();

		$html ='<option value="" selected>Select Service / Product</option>';
		if(!empty($services)){
			foreach($services as $service){
				$html.='<option value="'.$service->id.'">'.$service->service_name.'</option>';
			}
		}
		echo $html;
		die;
	}


	public function get_homecategories__clone2(Request $request){
		$selected_category=$_POST['category'];
		// $services = Ad_service::where('cat_id',$selected_category)->get();
		$services = Ad_service::select('ad_services.*')
		->orderBy('ad_services.created_at', 'asc')
		->join('user_services', 'ad_services.id', '=', 'user_services.service_id')
		->join('business_profiles', 'business_profiles.user_id', '=', 'user_services.user_id')
		->join('users', 'users.id', '=', 'user_services.user_id')
		->where('business_profiles.step', '=', 8)
		->where('users.acount_status', '=', 'true')
		->where('users.roles', '=', 'sprovider')
		->where('ad_services.cat_id', $selected_category)
		->groupBy('user_services.service_id')
		->get();

		$html ='<option value="" selected>Select Service / Product</option>';
		if(!empty($services)){
			foreach($services as $service){
				$html.='<option value="'.$service->id.'">'.$service->service_name.'</option>';
			}
		}
		echo $html;
		die;
	}


	public function thankyou(Request $request){
		$partner_id = $request->id;
		$order_id = $request->oid;
		$partners = Business_profile::where('id',$partner_id)->first();
		$partner_data = User::where('id',$partners->user_id)->first();
		$order_data = User_wallet_history::where('id',$order_id)->first();
		$product_service_key = '';
		$redeem_url = '';
		if(isset($order_data->product_service_key) && $order_data->product_service_key != ''){
			$product_service_key = $order_data->product_service_key;
			if($product_service_key != ''){
				$check_profile_data = Business_profile::select('business_profiles.*', 'users.id as partner_id', 'users.instagram', 'users.website', 'users.multiple_location', 'users.order_journey')
					->join('users', 'users.id', '=', 'business_profiles.user_id')
					->where('business_profiles.profile_status', 'completed')
					->where('users.roles', '=', 'sprovider')
					->where('users.order_journey', 1)
					->where('business_profiles.id', $partner_id)
					->first();
				$redeem_url = '';
				if($check_profile_data){
					if($check_profile_data->service_categories != ''){
						$service_product_data = unserialize($check_profile_data->service_categories);
						if(isset($service_product_data[$product_service_key])){
							$get_final_data = $service_product_data[$product_service_key];
							$redeem_url = $get_final_data['redeem_url'];
						}else{
							$redeem_url = '';
						}
					}else{
						$redeem_url = '';
					}
				}else{
					$redeem_url = '';
				}
			}else{
				$redeem_url = '';
			}
		}


		$discount_code = '';
		if($order_data){
			if($order_data->discount_code != ''){
				$discount_code = $order_data->discount_code;
			}
		}

		$partner_business_name = '';
		if($partner_data){
			if($partner_data->business_name != ''){
				$partner_business_name = $partner_data->business_name;
			}
		}

		$partner_website = '';
		if($partner_data){
			if($partner_data->website != ''){
				if($redeem_url != ''){
					$partner_website = $redeem_url;
				}else{
					$partner_website = $partner_data->website;
				}
			}
		}


		$order_journey = 0;
		if($partner_data){
			$order_journey = $partner_data->order_journey;
			if($discount_code == ''){
				$order_journey = 0;
			}
		}

		

		$lat =  (isset($partner_data->latitude) && !empty($partner_data->latitude)) ? $partner_data->latitude : 0;

        $lng =  (isset($partner_data->longitude) && !empty($partner_data->longitude)) ? $partner_data->longitude : 0;



        	

        $circle_radius = 3959;

        $max_distance = 25; 

        $ratio = 1.609344;

        $max_distance = 5 * $ratio;



		$userlist = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('user_status', '=','Approved')->where('users.acount_status', '=','true')->where('business_profiles.profile_status', '!=','in_progress')->selectRaw('*, (' . $circle_radius . ' * acos(cos(radians(' . $lat . ')) * cos(radians(latitude)) *

                        cos(radians(longitude) - radians(' . $lng . ')) +

                        sin(radians(' . $lat . ')) * sin(radians(latitude))))

                        AS distance')->havingRaw('distance < '.$max_distance)->groupBy('business_profiles.user_id')->get();



		return view('thankyou',compact('userlist', 'partner_id', 'partner_business_name', 'order_journey', 'partner_website', 'discount_code'));

	}


	public function listingDetailNew__previous(Request $request){

		$sp_id = $request->id;
	  	session_start();
	  	$_SESSION['sp_id'] = $request->id;
	  	$userlist = Business_profile::where('id',$request->id)->where('profile_status', '!=','in_progress')->first();

		if($userlist == null){
			return redirect()->route('home');
		}
		
		if($userlist->service_categories == ''){
		    return redirect()->route('home');
		}

	   	$gallery=Business_gallery::where('user_id',$userlist->user_id)->paginate(8);
	   	$allgallery=Business_gallery::where('user_id',$userlist->user_id)->get();

		$totalRating = 0;
		$totalCount = 0;
		$totalReview = 0;

	   	$reviews=Partner_review::select('partner_reviews.*',
				'users.firstname',
				'users.lastname',
				'users.email'
			)->leftJoin('users', 'partner_reviews.user_id', '=', 'users.id')
			->leftJoin('business_profiles', 'partner_reviews.partner_id', '=', 'business_profiles.user_id')
			->where('partner_reviews.partner_id', '=', $userlist->user_id)
			->where('business_profiles.integrate_normal_review', '=', 1)
			->orderBy('id', 'desc')
			->get();
			
		$get_user_goo_rev_intg = Business_profile::where('id',$request->id)->where('profile_status', '!=','in_progress')->first()->integrate_google_review;
		$get_gr_details = \DB::table('partner_google_reviews')->select('partner_google_reviews.*')->where('user_id', '=', $userlist->user_id)->first();
		$get_all_google_reviews = [];
		// if($get_gr_details && $get_gr_details->status == 1 && $get_user_goo_rev_intg == 1){
		if($get_gr_details && $get_gr_details->status == 1){
			$get_all_google_reviews = $this->get_partner_review($get_gr_details->api_key, $get_gr_details->place_id);
		}

		foreach ($reviews as $data) {
			if($data['comment'] != '' && $data['comment'] != null){
				$totalReview++;
			}

			$totalCount++;
			$totalRating += $data['rating'];
		}	

		if($totalCount > 0){
			$avg_rating = min(($totalRating / ($totalCount * 5) * 5), 5);
		}else{
			$avg_rating = 0;
		}

	   	$user = $userlist->user;

		$ratingsCount = Partner_review::selectRaw('rating, COUNT(*) as count')
		->where('partner_reviews.partner_id', '=', $userlist->user_id)
		->groupBy('rating')
		->pluck('count', 'rating');
		$allRatings = range(1, 5); // Assuming ratings are from 1 to 5
		foreach ($allRatings as $rating) {
			if (!isset($ratingsCount[$rating])) {
				$ratingsCount[$rating] = 0;
			}
		}	

		return view('front.listing_detail__previous',compact('userlist','gallery','allgallery','user','sp_id','reviews','avg_rating','totalRating','totalReview','get_all_google_reviews','ratingsCount')); 

  	}


	public function listingDetailNew(Request $request){


		$sp_id = $request->id;
	  	session_start();
	  	$_SESSION['sp_id'] = $request->id;
	  	$userlist = Business_profile::where('id',$request->id)->where('profile_status', '!=','in_progress')->first();


		if($userlist == null){
			return redirect()->route('home');
		}
		
		if($userlist->service_categories == ''){
		    return redirect()->route('home');
		}

		if($userlist){
			$get_account_status = User::where('id', $userlist->user_id)->first()->acount_status;
			if($get_account_status == 'false'){
				return redirect()->route('home');
			}
		}


	   	$gallery=Business_gallery::where('user_id',$userlist->user_id)->paginate(8);
	   	$allgallery=Business_gallery::where('user_id',$userlist->user_id)->get();
	   	$accreditation=Accreditation::where('user_id',$userlist->user_id)->get();

		$totalRating = 0;
		$totalCount = 0;
		$totalReview = 0;

	   	$reviews=Partner_review::select('partner_reviews.*',
				'users.firstname',
				'users.lastname',
				'users.email'
			)->leftJoin('users', 'partner_reviews.user_id', '=', 'users.id')
			->leftJoin('business_profiles', 'partner_reviews.partner_id', '=', 'business_profiles.user_id')
			->where('partner_reviews.partner_id', '=', $userlist->user_id)
			->where('business_profiles.integrate_normal_review', '=', 1)
			->orderBy('id', 'desc')
			->get();
			
		$get_user_goo_rev_intg = Business_profile::where('id',$request->id)->where('profile_status', '!=','in_progress')->first()->integrate_google_review;
		$get_gr_details = \DB::table('partner_google_reviews')->select('partner_google_reviews.*')->where('user_id', '=', $userlist->user_id)->first();
		$get_all_google_reviews = [];
		// if($get_gr_details && $get_gr_details->status == 1 && $get_user_goo_rev_intg == 1){
		if($get_gr_details && $get_gr_details->status == 1){
			$get_all_google_reviews = $this->get_partner_review($get_gr_details->api_key, $get_gr_details->place_id);
		}


		foreach ($reviews as $data) {
			if($data['comment'] != '' && $data['comment'] != null){
				$totalReview++;
			}

			$totalCount++;
			$totalRating += $data['rating'];
		}	

		if($totalCount > 0){
			$avg_rating = min(($totalRating / ($totalCount * 5) * 5), 5);
		}else{
			$avg_rating = 0;
		}


	   	$user = $userlist->user;

		$ratingsCount = Partner_review::selectRaw('rating, COUNT(*) as count')
		->where('partner_reviews.partner_id', '=', $userlist->user_id)
		->groupBy('rating')
		->pluck('count', 'rating');
		$allRatings = range(1, 5); // Assuming ratings are from 1 to 5
		foreach ($allRatings as $rating) {
			if (!isset($ratingsCount[$rating])) {
				$ratingsCount[$rating] = 0;
			}
		}	


		// save history start					
		$refresh_button_pressed = isset($_SERVER['HTTP_CACHE_CONTROL']) && $_SERVER['HTTP_CACHE_CONTROL'] === 'max-age=0';
		if(!$refresh_button_pressed){
			$get_setting = \DB::table('user_history_setting')->where('setting_type', 'profile')->first();
			if($get_setting && $get_setting->save_or_not == 1){
				User_history::create([
					'user_id' => auth()->user()->id,
					'profile_id' => $sp_id,
					'history_type' => 'profile'
				]);
			}
		}
		$start_of_month = Carbon::now()->startOfMonth()->toDateString();
		$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
		$user_click_content_data = Point_submission::where('flow_name', 'click_content_done')
			->whereBetween('created_at', [$start_of_month, $end_of_month])
			->get();
		$current_month = Carbon::now()->format('m-Y');
		if(count($user_click_content_data) < $this->get_max_action('click_content') ){
			$flow_submitted = [
				'type' => 'click_content_done',
				'is_submit' => 'yes',
				'flow_result' => 'marketplace_search_done',
				'flow_point' => $this->get_point('click_content'),
				'date' => date('Y-m-d H:i:s'),
				'month' => $current_month,
			];
			$save_points = Point_submission::create([
				'user_id' 			=> auth()->user()->id,
				'pillar_id' 		=> null,
				'flow_name' 		=> 'click_content_done',
				'flow_submitted' 	=> serialize($flow_submitted),
				'final_point' 		=> $this->get_point('click_content'),
				'month' 			=> $current_month
			]);
		}

		return view('front.listing_detail',compact('userlist','gallery','allgallery','user','sp_id','reviews','avg_rating','totalRating','totalReview','get_all_google_reviews','ratingsCount', 'accreditation')); 

  	}



	public function details(Request $request, $profile_id, $key_id){

		if($profile_id != '' && $key_id != ''){
			$check_profile_data = Business_profile::select('business_profiles.*', 'users.id as partner_id', 'users.instagram', 'users.website', 'users.multiple_location', 'users.order_journey')
			->join('users', 'users.id', '=', 'business_profiles.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.roles', '=', 'sprovider')
			// ->where('users.acount_status', 'true')
			->where('business_profiles.id', $profile_id)
			->first();

			$instagram = '';
			$website = '';
			$partner_id = '';
			$order_journey_from_db = '';
			$is_multi_location_exist = 'no';
			$key = $key_id;
			$sp_id = $profile_id;
			if($check_profile_data){
				$instagram = $check_profile_data->instagram;
				$website = $check_profile_data->website;
				$partner_id = $check_profile_data->partner_id;
				$order_journey_from_db = $check_profile_data->order_journey;
				if($check_profile_data->service_categories != ''){
					$service_product_data = unserialize($check_profile_data->service_categories);
					if(isset($service_product_data[$key_id])){
						$get_final_data = $service_product_data[$key_id];


						// save history start
						$rec_or_non_rec = null;
						if(isset($_GET['rec']) && $_GET['rec'] == 1){
							$rec_or_non_rec = 'rec';
						}
						if(isset($_GET['def_rec']) && $_GET['def_rec'] == 1){
							$rec_or_non_rec = 'def_rec';
						}					
						$refresh_button_pressed = isset($_SERVER['HTTP_CACHE_CONTROL']) && $_SERVER['HTTP_CACHE_CONTROL'] === 'max-age=0';
						if(!$refresh_button_pressed){
							$get_setting = \DB::table('user_history_setting')->where('setting_type', 'product_service')->first();
							if($get_setting && $get_setting->save_or_not == 1){
								User_history::create([
									'user_id' => auth()->user()->id,
									'profile_id' => $profile_id,
									'prod_ser_key' => $key_id,
									'rec_or_non_rec' => $rec_or_non_rec,
								]);
							}
						}
						$start_of_month = Carbon::now()->startOfMonth()->toDateString();
						$end_of_month   = Carbon::now()->endOfMonth()->toDateString();
						$user_click_content_data = Point_submission::where('flow_name', 'click_content_done')
							->whereBetween('created_at', [$start_of_month, $end_of_month])
							->get();
						$current_month = Carbon::now()->format('m-Y');
						if(count($user_click_content_data) < $this->get_max_action('click_content') ){
							$flow_submitted = [
								'type' => 'click_content_done',
								'is_submit' => 'yes',
								'flow_result' => 'marketplace_search_done',
								'flow_point' => $this->get_point('click_content'),
								'date' => date('Y-m-d H:i:s'),
								'month' => $current_month,
							];
							$save_points = Point_submission::create([
								'user_id' 			=> auth()->user()->id,
								'pillar_id' 		=> null,
								'flow_name' 		=> 'click_content_done',
								'flow_submitted' 	=> serialize($flow_submitted),
								'final_point' 		=> $this->get_point('click_content'),
								'month' 			=> $current_month
							]);
						}
						// save history end


						// ================ get google reviews as per partner id start ================
						$get_all_google_reviews = [];
						$get_gr_details = \DB::table('partner_google_reviews')->select('partner_google_reviews.*')->where('user_id', '=', $check_profile_data->partner_id)->first();
						if($get_gr_details && $get_gr_details->status == 1){
							$get_all_google_reviews = $this->get_partner_review($get_gr_details->api_key, $get_gr_details->place_id);
						}

						if($check_profile_data->multiple_location == 1){
							$is_multi_location_exist = 'yes';
						}else{
							$is_multi_location_exist = 'no';
						}
						// ================ get google reviews as per partner id end ================

						// ===================== more experiences start ========================
						$more_experience = [];
						if(isset($get_final_data['business_company_category']) && $get_final_data['business_company_category'] != ''){
							$categories = \DB::table('ad_categories')->pluck('category_name', 'id')->all();
							$all_active_profiles = Business_profile::select('business_profiles.*', 'users.business_address as address', 'users.city as city',  'users.multiple_location_data as multiple_location_data', 'users.country as country', 'users.postcode as postcode', 'users.latitude as latitude', 'users.longitude as longitude', 'users.business_name as business_name')
								->join('users', 'users.id', '=', 'business_profiles.user_id')
								->where('business_profiles.profile_status', 'completed')
								->where('users.roles', '=', 'sprovider')
								->where('users.acount_status', 'true')
								->orderBy('business_profiles.id', 'DESC')
								->get();
							$data = [];
							foreach ($all_active_profiles as $item) {

								$services = $item->service_categories != '' ? unserialize($item->service_categories) : [];
								foreach ($services as $key_m_e => $service) {
									
									$category_names = '';
									$business_company_category = isset($service['business_company_category']) && $service['business_company_category'] != '' ? $service['business_company_category'] : '';
									if($business_company_category != ''){
										$category_ids = explode(',', $business_company_category);
										$category_names = Main_categories::whereIn('id', $category_ids)->pluck('name')->toArray();
									}
									
									if($get_final_data['business_company_category'] != '' && $business_company_category != ''){
										if($get_final_data['business_company_category'] == $business_company_category){
											if($service['name'] != $get_final_data['name']){
												$data[] = [
													'profile_id' => $item->id,
													'user_id' => $item->user_id,
													'service_name' => $service['name'],
													'gender_type' => isset($service['gender_type']) && $service['gender_type'] ? $service['gender_type'] : '',
													'service_description' => $service['service_desc'],
													'image' => !empty($service['product_image']) ? url('/image/product/' . $service['product_image']) : url('/image/default-image.jpg'),
													'business_company_category' => implode(', ', $category_names),
													'business_company_category_id' => $business_company_category,
													'detail_url' => isset($item->multiple_location_data)  && $item->multiple_location_data != '' ? url('listing_detail').'/'.$item->id : url('details').'/'.$item->id.'/'.$key_m_e
												];
											}
										}
									}
								}
							}

							if(count($data) > 0){
								$more_experience = $data;
							}else{
								$more_experience = [];
							}
						}


						// ===================== more experiences end ========================
						return view('front.details', compact('get_final_data', 'get_all_google_reviews', 'instagram', 'website', 'is_multi_location_exist', 'partner_id', 'order_journey_from_db', 'key', 'sp_id', 'more_experience'));
					}else{
						return redirect()->route('home');
					}
				}else{
					return redirect()->route('home');
				}
			}else{
				return redirect()->route('home');
			}

		}else{
			return redirect()->route('home');
		}

	}


	public function save_user_history(Request $request){
		// save history start
		$get_setting = \DB::table('user_history_setting')->where('setting_type', 'search')->first();
		if($get_setting && $get_setting->save_or_not == 1){
			$final_response = [];
			if (!empty($request->search_response)) {
				$get_res = $request->search_response;
				foreach($get_res as $key => $value){
					$final_response[] = [
						'business_name' => $value['business_name'],
						'service_name' => $value['service_name'],
						'key' => $value['key'],
						'profile_id' => $value['profile_id'],
						'url' => $value['detail_url'],
					];
				}
			}
			User_history::create([
				'user_id' => auth()->user()->id,
				'search_text' => $request->search_text,
				'search_response' => count($final_response) > 0 ? serialize($final_response) : ''
			]);

			$start_of_month = Carbon::now()->startOfMonth()->toDateString();
			$end_of_month   = Carbon::now()->endOfMonth()->toDateString();

			$user_search_history_data = Point_submission::where('flow_name', 'marketplace_search_done')
				->whereBetween('created_at', [$start_of_month, $end_of_month])
				->get();

			$current_month = Carbon::now()->format('m-Y');

			if(count($user_search_history_data) < $this->get_max_action('marketplace_searches') ){
				$flow_submitted = [
					'type' => 'marketplace_search_done',
					'is_submit' => 'yes',
					'flow_result' => 'marketplace_search_done',
					'flow_point' => $this->get_point('marketplace_searches'),
					'date' => date('Y-m-d H:i:s'),
					'month' => $current_month,
				];
				$save_points = Point_submission::create([
					'user_id' 			=> auth()->user()->id,
					'pillar_id' 		=> null,
					'flow_name' 		=> 'marketplace_search_done',
					'flow_submitted' 	=> serialize($flow_submitted),
					'final_point' 		=> $this->get_point('marketplace_searches'),
					'month' 			=> $current_month
				]);
			}		

			return response()->json(['status' => 'success', 'message' => 'Saved'], 200);
		}else{
			return response()->json(['status' => 'success', 'message' => 'Not Saved'], 200);
		}
		// save history end
	}


    public function search_listing(Request $request){
    	$services = Ad_service::orderBy('created_at', 'asc')->get();
	  	// $categories = Ad_category::orderBy('created_at', 'asc')->get();
		$categories = Ad_category::orderBy('order_no', 'asc')->get();
		$output='';

	  	if(isset($_GET['search_key']) && !empty($_GET['search_key']) ){
			$formattedAddr = str_replace(' ','+',$_GET['search_key']);
			$userlist = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('user_status', '=','Approved')->where('users.acount_status', '=','true')->where('users.business_name', 'LIKE', "%{$formattedAddr}%")->groupBy('business_profiles.user_id')->get();
		}else{
			$userlist = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('business_profiles.profile_status', '!=','in_progress')->where('user_status', '=','Approved')->where('users.acount_status', '=','true')->groupBy('business_profiles.user_id')->get();
		}

		return view('front.search_listing',compact('userlist','services','categories')); 

    }


	public function get_partner_data(Request $request){
		$current_user = Auth::user();
		$current_user_gender = isset($current_user->gender) && $current_user->gender != '' && $current_user->gender != 'no-preference' ? $current_user->gender : "";
		$search_data = $request->search_data;
		if(isset($search_data) && !empty($search_data)){
			$formattedAddr = str_replace(' ','+',$search_data);
			$word = trim($search_data);
			$word = preg_replace('/\s+/', ' ', $word); // normalize spaces
			$userlist = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
				->where('business_profiles.profile_status', 'completed')
				->where('users.user_status', 'Approved')
				->where('users.acount_status', 'true')
				->where(function($query) use ($word) {
					$query->orWhere('users.business_name', 'like', $word)
					->orWhere('users.business_name', 'like', $word . ' %')
					->orWhere('users.business_name', 'like', '% ' . $word)
					->orWhere('users.business_name', 'like', '% ' . $word . ' %');
				})
				->groupBy('business_profiles.user_id')
				->get();
			$final_arr = [];
			foreach ($userlist as $user) {
				$ser_service_cat = $user->service_categories;
				$gender_arr = [];
				if ($ser_service_cat) {
					$unser_service_cat = unserialize($ser_service_cat);
					foreach ($unser_service_cat as $key => $value) {
						$gender_arr[] = isset($value['gender_type']) && $value['gender_type'] != '' ? $value['gender_type'] : '';
					}
				}
				if (!array_filter($gender_arr)) {
					$gender_arr = [];
				}
				if ($current_user_gender === '' || $gender_arr == [] || in_array($current_user_gender, $gender_arr)){
					$final_arr[] = [
						'id'=>$user->id,
						'business_name'=>$user->business_name,
						'gender_type'=>$gender_arr
					];
				}
			}
			$userlist = $final_arr;
		}else{
			$userlist = '';
		}
		return response()->json(['status' => 'success', 'data' => $userlist], 200);
	}


	public function resend_varification_email(Request $request){
		if(isset($_POST)){
			$user_id = $_POST['user_id'];
			$email = $_POST['email'];

			if($user_id && $email ){

				// // $link = 'https://bocoflex.com/verifyaccount?uid='.$user_id.'&email='.$_POST['email'];
				// $link = url('verifyaccount?uid='.$user_id.'&email='.$_POST['email']);
				// $emailbody = '<p style="text-align: center;">Hello '.$_POST['first'] .' '.$_POST['last'].'</p>
				// 	<p style="text-align: center;">Your account has been successfully created. Please click on the below link to verify your email address. Once your email has been verified, you can log in and start using Kandor!</p><div align="center" style="margin: 12px auto;">
				// 	<a href="'.$link.'" target="_blank" class="v-button v-font-size" style="box-sizing: border-box;display: inline-block;text-align: center;color: #FFFFFF; background-color: #FF284B; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 14px;"><span style="display:block;padding:14px 33px;line-height:120%;"><strong><span style="line-height: 16.8px;">Click here to verify</span></strong></span></a></div>';

				// $data = [
				//   'subject' => 'Account Verification',
				//   'email' => $_POST['email'],
				//   'content' => $emailbody
				// ];

				// Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
				//     $message->to($data['email'])->subject($data['subject']);
				// });


				// $user_link = 'https://bocoflex.com/verifyaccount?uid='.$user_id.'&email='.$_POST['email'];
				$user_link = url('verifyaccount?uid='.$user_id.'&email='.$_POST['email']);
				$data_verify = [
					'subject' => 'Verify Your Kandor Account – You’re Almost There!',
					'email' => $_POST['email'],
					'user_firstname' => $_POST['first'],
					'verify_link_user' => $user_link
				];
				try {
					Mail::send(['html' => 'email.user.user_verify_email_template'], $data_verify, function($message_verify) use ($data_verify) {
						$message_verify->to($data_verify['email'])->subject($data_verify['subject']);
					});
					// return redirect("login")->withSuccess('Your account has been successfully created. Please verify your email address and login.'); 
				} catch (Swift_RfcComplianceException $e) {
					\Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
					// return response()->json(['error' => 'Invalid email address format'], 400);
					// return redirect("login"); 
				} catch (\Exception $e) {
					\Log::error('General verify email error: ' . $e->getMessage());
				}

			}

			$response = [
				'status' => 'success',
				'message' => 'We have sent a new verification link to your email address.',
			];
			return response()->json($response);

			// echo "Validation email send";
		}
	}


	public function resend_mail_partner(Request $request ,User $user){
		// verification partner email start =======================  
		// $partner_link = 'https://bocoflex.com/verifyaccount?uid='.$request->user_id.'&email='.$request->email;
		$partner_link = url('verifyaccount?uid='.$request->user_id.'&email='.$request->email);
		$data_verify = [
			'subject' => 'Verify Your Account and Start Selling!',
			'email' => $request->email,
			'partner_firstname' => $request->firstname,
			'verify_link_partner' => $partner_link
		];

		try {
			Mail::send(['html' => 'email.partner.partner_verify_email_template'], $data_verify, function($message_verify) use ($data_verify) {
				$message_verify->to($data_verify['email'])->subject($data_verify['subject']);
			});
		} catch (\Swift_RfcComplianceException $e) {
			\Log::error('email verify RFC error: ' . $e->getMessage());
		}
		 catch (\Exception $e) {
			\Log::error('General verify email error: ' . $e->getMessage());
		}

		$response = [
            'status' => 'success',
            'message' => 'We have sent a new verification link to your email address.',
        ];
        return response()->json($response);
		// verification partner email end ======================= 
	}


	public function calendar_integration_not(Request $request){
		$user_id = $request->user_id;
		Business_profile::where('user_id', $user_id)->update([
			'integrate_calendar' => $request->calendar_integration_not
		]);
		return response()->json(['checkbox_val' => $request->calendar_integration_not]);
	}


	public function payment_integration_not(Request $request){
		$user_id = $request->user_id;
		Business_profile::where('user_id', $user_id)->update([
			'integrate_payment' => $request->payment_integration_not
		]);
		return response()->json(['checkbox_val' => $request->payment_integration_not]);
	}


	public function zoom_integration_not(Request $request){
		$user_id = $request->user_id;
		Business_profile::where('user_id', $user_id)->update([
			'integrate_zoom' => $request->zoom_integration_not
		]);
		return response()->json(['checkbox_val' => $request->zoom_integration_not]);
	}


	public function normal_review_integration_not(Request $request){
		$user_id = $request->user_id;
		$reverse_no = $request->normal_review_integration_not == 1 ? 0 : 1;

		// comment this
		// Business_profile::where('user_id', $user_id)->update([
		// 	'integrate_normal_review' => $request->normal_review_integration_not
		// ]);

		// uncomment this
		Business_profile::where('user_id', $user_id)->update([
			'integrate_normal_review' => $request->normal_review_integration_not,
			'integrate_google_review' => $reverse_no
		]);

		return response()->json(['checkbox_val' => $request->normal_review_integration_not]);
	}


	public function google_review_integration_not(Request $request){
		$user_id = $request->user_id;
		Business_profile::where('user_id', $user_id)->update([
			'integrate_google_review' => $request->google_review_integration_not
		]);
		return response()->json(['checkbox_val' => $request->google_review_integration_not]);
	}


	public function getZipCode(Request $request){
        $lat = $request->input('lat');
        $lon = $request->input('lon');
        
        $client = new Client();
        $response = $client->get("https://maps.googleapis.com/maps/api/geocode/json?latlng=" . $lat . "," . $lon . "&key=".env('GOOGLE_COMMON_API_KEY'));

		$data = json_decode($response->getBody(), true);
        
        $zipcode = null;
        foreach ($data['results'] as $result) {
            foreach ($result['address_components'] as $component) {
                if (in_array('postal_code', $component['types'])) {
                    $zipcode = $component['long_name'];
                    break;
                }
            }
            if ($zipcode) {
                break;
            }
        }

		return response()->json(['zipcode' => $zipcode]);
    }



}

