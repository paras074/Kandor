<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User;
use App\Models\User_categories;
use App\Models\Ad_service;
use App\Models\User_services;
use App\Models\Ad_category;
use App\Models\Business_profile;
use App\Models\Country;
use Illuminate\Support\Facades\Http;
use Mail;

class RegisterEditPartnerController extends Controller
{

    public function register_partner(Request $request){

        $services = Ad_service::orderBy('created_at', 'asc')->get();
		$categories = Ad_category::orderBy('created_at', 'asc')->get();
		$countries = Country::get();

        if(Auth::check()){
            return redirect('/homenew');
        }else{
            return view('auth.register-partner', ['services' => $services, 'countries' => $countries, 'categories' => $categories]);
        }


    }


    public function submit_register_edit_partner(Request $request){
        $check = User::where('email', $request->email)->first();

        // ============ validation for create the partner start ============
        if($check){
            if($check->roles == 'sprovider'){
                $email_message_for_create = [
                    'email.unique' => 'The email has already been taken as a partner'
                ];
            }
            if($check->roles == 'guest'){
                if(!empty($check->companyreferrel)){
                   	$email_message_for_create = [
                    	'email.unique' => 'The email has already been taken as a company user'
                    ]; 
                }else{
                    $email_message_for_create = [
                    	'email.unique' => 'The email has already been taken as a guest user'
                    ]; 
                }
            }
        }else{
            $email_message_for_create = [
                'email.unique' => 'The email has already been taken.'
            ]; 
        }
        $custom_messages_for_create = [
            'email.unique' => $email_message_for_create,
            'pass_word.regex' => 'The password must be contain at least one uppercase letter and one number.',
            'pass_word.required' => 'The password field is required.',
            'pass_word.min' => 'The password must be at least 6 characters.',
            'pass_word_confirmation.same' => 'The password confirmation and password must match.',
			'pass_word_confirmation.required' => 'The password confirmation field is required.',
			'pass_word_confirmation.min' => 'The password confirmation must be at least 6 characters.',
        ];
    	$rules_for_create = [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
			'business_name' => 'required',                       
			'pass_word' => ['required', 'min:6', 'max:100', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
			'pass_word_confirmation' => 'required|same:pass_word|min:6',
			'business_category' => 'required',
			'business_service' => 'required',
			'business_company_category' => 'required'
        ];
        // ============ validation for create the partner end ============




        // ============ validation for update the partner start ============
        $custom_messages_for_update = [
            'firstname.required' => 'The first name field is required.',
            'lastname.required' => 'The last name field is required.',
            'business_name.required' => 'The business name field is required.',
            'business_category.required' => 'The business category field is required.',
            'business_service.required' => 'The business service field is required.',
            'business_company_category.required' => 'The business company category field is required.',
        ];
    	$rules_for_update = [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
			'business_name' => 'required',                       
			'business_category' => 'required',
			'business_service' => 'required',
			'business_company_category' => 'required'
        ];
        // ============ validation for update the partner end ============
        

      
        if($request->partner_id != '' && $request->partner_id != null){
            // update the data as per partner id
            $this->validate($request, $rules_for_update, $custom_messages_for_update); 
        }else{
            // create a new partner
            $this->validate($request, $rules_for_create, $custom_messages_for_create); 
        }


        $multiple_location = 0;
        $multilocation_location_data = null;
        $business_address = null;
        $postcode = null;
        $latitude = null;
        $longitude = null;
        $city = null;
        $country = null;
        if($request->multiple_location == 1){
            $multiple_location = 1;
            $locations = $request->input('locations');
            $location_data = [];
            foreach ($locations as $location_json) {
                $location           = json_decode($location_json, true);
                $postcode           = $location['postcode'];
                $city               = $location['city'];
                $country            = $location['country'];
                $business_address   = $location['business_address'];
                $full_address       = urlencode($business_address . ' ' . $postcode . ' ' . $city . ' ' . $country);
                $apiKey             = env('GOOGLE_COMMON_API_KEY');
                $url                = "https://maps.googleapis.com/maps/api/geocode/json?address={$full_address}&key={$apiKey}";
                $resp               = json_decode( file_get_contents( $url ), true );
                $lat                = null;
                $lng                = null;
                if (isset($resp['results'][0]['geometry']['location'])) {
                    $lat = $resp['results'][0]['geometry']['location']['lat'] ?? null;
                    $lng = $resp['results'][0]['geometry']['location']['lng'] ?? null;
                    // Round latitude and longitude if they are numeric
                    if (is_numeric($lat)) {
                        $lat = round((float)$lat, 6);
                    }
                    if (is_numeric($lng)) {
                        $lng = round((float)$lng, 6);
                    }
                }
                $location_data[] = [
                    'postcode' => $postcode,
                    'city' => $city,
                    'country' => $country,
                    'business_address' => $business_address,
                    'latitude' => $lat,
                    'longitude' => $lng
                ];
            }

            $multilocation_location_data = serialize($location_data);
            $business_address = null;
			$postcode = null;
			$city = null;
			$country = null;
			$latitude = null;
			$longitude = null;
        }else{
            $multiple_location = 0;
            $multilocation_location_data = null;
            $address = urlencode( $_POST['default_business_address'] .' '. $_POST['default_postcode'] .' '. $_POST['default_city'] .' '. $_POST['default_country'] );
            $url = "https://maps.googleapis.com/maps/api/geocode/json?address=$address&key=".env('GOOGLE_COMMON_API_KEY');
            $resp = json_decode( file_get_contents( $url ), true );
            $lat = $resp['results'][0]['geometry']['location']['lat'] ?? '';
            $long = $resp['results'][0]['geometry']['location']['lng'] ?? ''; 
            $business_address = $_POST['default_business_address'];
			$postcode = $_POST['default_postcode'];
			$city = $_POST['default_city'];
			$country = $_POST['default_country'];
			$latitude = $lat;
			$longitude = $long;
        }


        if($request->partner_id != '' && $request->partner_id != null){

            // ===========================================================================
            // ================= update the data as per partner id start =================
            // ===========================================================================

            $check_profile_cat = Business_profile::where('user_id', $request->partner_id)->first();
            $uns_data = [];

            if($check_profile_cat){
                if($check_profile_cat->service_categories != ''){
                    $uns_data = unserialize($check_profile_cat->service_categories);
                }else{
                    $uns_data = [];
                }
            }
 
            $get__cat_id = [];
            foreach($uns_data as $data){
                if (isset($data['service__cat'])) {
                    $get__cat_id[] = $data['service__cat'];
                }
            }
            $get__cat_id = $get__cat_id;
            $post__cat = $_POST['business_category'];   
            $post__ser = $_POST['business_service'];
            $cat_can_not_be_deleted = array_diff($get__cat_id, $_POST['business_category']);
            $unique_cat_can_not_be_deleted = array_unique($cat_can_not_be_deleted);
    
            $common_cat_msg = '';
            if (!empty($unique_cat_can_not_be_deleted)) {
                $common_cat_msg = ' and you cannot deselect the category ' . implode(', ', $unique_cat_can_not_be_deleted) . ' as it is used in one of your services/products.';
                User_categories::where('user_id', $request->partner_id)->whereNotIn('category_id', $unique_cat_can_not_be_deleted)->delete();
                User_services::where('user_id', $request->partner_id)->delete();
            }
            else{
                User_categories::where('user_id', $request->partner_id)->delete();
                User_services::where('user_id', $request->partner_id)->delete();
            }

            $user = User::where('id', $request->partner_id)->update([
                'name' => trim($_POST['firstname']) .' '.trim($_POST['lastname']),
                'email' => trim($_POST['email']),
                'firstname' => trim($_POST['firstname']), 
                'lastname' => trim($_POST['lastname']),
                'business_name' => trim($_POST['business_name']),
                'business_phone_number' => trim($_POST['business_phone_number']),
                'business_address' => trim($business_address),
                'postcode' => trim($postcode),
                'latitude' => trim($latitude),
                'longitude' => trim($longitude),
                'city' => trim($city),
                'country' => trim($country),
                'website' => trim($_POST['website']),
                'instagram' => trim($_POST['instagram']),
                'multiple_location' => trim($multiple_location),
                'multiple_location_data' => trim($multilocation_location_data),
                'business_company_category' => implode(',', $request->input('business_company_category')),
            ]); 
 
 
            if(!empty($_POST['business_category'])) {
                $total_categories=count($_POST['business_category']);
                for($x=0; $x<$total_categories ; $x++){
                    $check = User_categories::where('user_id',$request->partner_id)->where('category_id',$_POST['business_category'][$x])->first();
                    if(empty($check)){
                        User_categories::create([
                            'user_id'=>$request->partner_id,
                            'category_id'=>$_POST['business_category'][$x]
                        ]);
                    }
                }
            }
 
            if(!empty($_POST['business_service'])){
                $total_services=count($_POST['business_service']);
                for($x=0; $x<$total_services ; $x++){
                    $checkser = User_services::where('user_id',$request->partner_id)->where('service_id',$_POST['business_service'][$x])->first();
                    if(empty($checkser)){
                        User_services::create([
                            'user_id'=>$request->partner_id,
                            'service_id'=>$_POST['business_service'][$x]
                        ]);
                    }
                }
            }

            

            if($request->form_location == 'partner_update_in_admin'){
                return response()->json([
                    'form_location' => 'partner_update_in_admin',
                    'success' => 'Partner Updated Successfully!'
                ]);
            }

            if($request->form_location == 'partner_update'){
                return response()->json([
                    'form_location' => 'partner_update',
                    'success' => 'Partner Updated Successfully!'
                ]);
            }
            

            // ==========================================================================
            // ================= update the data as per partner id ends =================
            // ==========================================================================
            
        }else{

            // ==========================================================================================
            // ================= create a new partner and send verification email start =================
            // ==========================================================================================
            $user = User::create([
                'name' => $_POST['firstname'] .' '.$_POST['lastname'],
                'email' => $_POST['email'],
                'password' => Hash::make($_POST['pass_word']),
                'firstname' => $_POST['firstname'], 
                'lastname' => $_POST['lastname'],
                'business_name' => $_POST['business_name'],
                'roles' => 'sprovider',
                'business_phone_number' => $_POST['business_phone_number'],
                'business_address' => $business_address,
                'postcode' => $postcode,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'user_status' => 'Approved',
                'business_company_category' => implode(',', $request->input('business_company_category')),
                'acount_status' => 'false',
                'city' => $city,
                'country' => $country,
                'website' => $_POST['website'],
                'instagram' => $_POST['instagram'],
                'multiple_location' => $multiple_location,
                'multiple_location_data' => $multilocation_location_data
            ]);

            if(!empty($_POST['business_category'])) {
                $total_categories=count($_POST['business_category']);
                for($x=0; $x<$total_categories ; $x++){
                    User_categories::create([
                        'user_id'=>$user->id,
                        'category_id'=>$_POST['business_category'][$x]
                    ]);
                }
            }

            if(!empty($_POST['business_service'])){
                $total_services=count($_POST['business_service']);
                for($x=0; $x<$total_services ; $x++){
                    User_services::create([
                        'user_id'=>$user->id,
                        'service_id'=>$_POST['business_service'][$x]
                    ]);
                }
            }

            // ====== welcome email partner sent start ======
            // $data_wel = [
            //     'subject' => 'Welcome to Kandor, ' . $_POST['firstname'],
            //     'email' => $_POST['email'],
            //     'partner_firstname' => $_POST['firstname']
            // ];
            // try {
            //     Mail::send(['html' => 'email.partner.partner_welcome_email_template'], $data_wel, function($message_wel) use ($data_wel) {
            //         $message_wel->to($data_wel['email'])->subject($data_wel['subject']);
            //     });
            // } catch (\Swift_RfcComplianceException $e) {
            //     \Log::error('email welcome RFC error: ' . $e->getMessage());
            // }
            //  catch (\Exception $e) {
            //     \Log::error('General welcome email error: ' . $e->getMessage());
            // }
            // ====== welcome email partner sent end ======


            // ====== new partner user created email sent start ======
            $data_uc = [
				'subject' => 'New Partner User Created',
				'email' => env('KANDOR_EMAIL'),
				// 'partner_name' => $_POST['firstname'] .' '.$_POST['lastname'],
				'partner_name' => $_POST['business_name'],
				'partner_email' => $_POST['email'],
				'created_at'=> date('d M, Y', strtotime($user->created_at))
			];
			try {
				Mail::send(['html' => 'email.partner.partner_user_created'], $data_uc, function ($message) use ($data_uc) {
					$message->to($data_uc['email'])->subject($data_uc['subject']);
				});
			} catch (\Swift_RfcComplianceException $e) {
				\Log::error('New Partner User Created email RFC error: ' . $e->getMessage());
			}
            catch (\Exception $e) {
				\Log::error('General Partner New User Created email error: ' . $e->getMessage());
			}
            // ====== new partner user created email sent end ======



            // ====== verification partner email start ======  

            // $partner_link = 'https://bocoflex.com/verifyaccount?uid='.$user->id.'&email='.$_POST['email'];
            $partner_link = url('verifyaccount?uid='.$user->id.'&email='.$_POST['email']);

            $data_verify = [
                'subject' => 'Verify Your Account and Start Selling!',
                'email' => $_POST['email'],
                // 'partner_firstname' => $_POST['firstname'],
                'partner_firstname' => $_POST['business_name'],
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
                \Log::error('General welcome email error: ' . $e->getMessage());
            }
           
            // ====== verification partner email end ====== 



            // ====== send email to admin start ======

            // $emailbody1 = 'Hi, New User register. Please check in list and approved account.<div align="center" style="margin: 12px auto;"> <a href="' . url('/admin/splist') . '" target="_blank" class="v-button v-font-size" style="box-sizing: border-box;display: inline-block;text-align: center;color: #FFFFFF; background-color: #FF284B; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 14px;"><span style="display:block;padding:14px 33px;line-height:120%;"><strong><span style="line-height: 16.8px;"> click here </span></strong></span></a></div>';
            // $data1 = ['subject' => 'New User Register',
            //     'email' => env('ADMIN_MAIL_ADDRESS'),
            //     'content' => $emailbody1
            // ]; 

            // $send_email = Mail::send(['html' => 'email_template'], $data1, function($message) use ($data1) {
            //     $message->to($data1['email'])->subject($data1['subject']);
            // });

            // ====== send email to admin ends ======


            if($request->form_location == 'partner_register_only'){
                return response()->json([
                    'form_location' => 'partner_register_only',
                    'success' => 'We have sent you a verification email, please verify your email address. Once complete, please log in and complete your business profile.'
                ]);
            }

            if($request->form_location == 'partner_register_only_in_admin'){
                return response()->json([
                    'form_location' => 'partner_register_only_in_admin',
                    'success' => 'Partner Added Successfully!'
                ]);
            }


            // =========================================================================================
            // ================= create a new partner and send verification email ends =================
            // =========================================================================================
            
        }

        
    }

}   