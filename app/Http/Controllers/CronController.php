<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Business_profile;
use App\Models\User_slot;
use App\Models\Business_gallery;
use DB;
use Mail;
use Carbon\Carbon;
use Swift_RfcComplianceException;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Privacy_policy_and_terms;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use App\Models\Ad_company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User_wallet;
use App\Models\Wallet_history;
use App\Models\Advocate_user;
use App\Models\User_wallet_history;
use App\Models\Payment_detail;
use Stripe\OAuth;
use Stripe\Stripe;
use Stripe\StripeClient;
use Exception;
use Validator;
use App\Models\Booking_table;
use App\Models\Payment;
use App\Models\CardPayment;
use App\Models\Card_detail;
use App\Models\Ad_service;
use App\Models\Payment_receipt;
use App\Models\Partner_review;
use App\Models\Payment_history;
use App\Models\Country;
use App\Models\Company_history;
use App\Models\Calendar_access_token;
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
use App\Models\Ad_category;
use App\Models\Currency;
use PDF;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;
use Stripe\Token;



class CronController extends Controller{

    public function sent_email($for = null, $type = null, $firstname = null, $email = null){ // main comman function
        $data = [
            'email' => $email,
            'firstname' => $firstname
        ];

        if($for == 'user' && $type == 'privacy_policy_and_terms'){
            $data['subject'] = 'We’ve updated our policies';
            $data['html'] = 'email.user.privacy_policy_and_terms';
        }

        if($for == 'partner' && $type == 'privacy_policy_and_terms'){
            $data['subject'] = 'We’ve updated our partner terms';
            $data['html'] = 'email.partner.privacy_policy_and_terms';
        }

        // ==== uc =======
        // try {
        //     Mail::send(['html' => $data['html']], $data, function($message) use ($data) {
        //         $message->to($data['email'])->subject($data['subject']);
        //     });
        // }catch (Swift_RfcComplianceException $e) {
        //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
        //     // return Redirect::back();
        // }catch (\Exception $e) {
        //     \Log::error('privacy_policy_and_terms email error: ' . $e->getMessage());
        // }
        // ==== uc =======

    }



    public function send_privacy_policy_and_terms_email(){
        $currentDate = Carbon::now()->format('Y-m-d');
        $get_Privacy_policy_and_terms = Privacy_policy_and_terms::whereDate('updated_at', $currentDate)->get();
   
        $get_user_type = [];
        $get_partner_type = [];
        foreach ($get_Privacy_policy_and_terms as $user_value){
            if($user_value->type == 'user_terms' || $user_value->type == 'user_privacy_policy'){
                $get_user_type[] = [
                    'type' => $user_value->type,
                ];
            }
        }
        foreach ($get_Privacy_policy_and_terms as $partner_value){
            if($partner_value->type == 'partner_terms' || $partner_value->type == 'partner_privacy_policy'){
                $get_partner_type[] = [
                    'type' => $partner_value->type,
                ];
            }
        }

        if(count($get_user_type) > 0){
            $get_all_active_user = User::select('users.firstname', 'users.email')
            ->where('roles', 'guest')
            ->where('email_verify', 1)
            ->get()->toArray();
            foreach($get_all_active_user as $user){
                
                $this->sent_email('user', 'privacy_policy_and_terms' , $user['firstname'], $user['email']); 
                
            }  
        }
        if(count($get_partner_type) > 0){
            $get_all_active_partner = User::select('users.firstname', 'users.email', 'users.business_name')
            ->where('roles', 'sprovider')
            ->where('email_verify', 1)
            ->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
            ->get()->toArray();   
            foreach($get_all_active_partner as $partner){
                
                $this->sent_email('partner', 'privacy_policy_and_terms' , $partner['business_name'], $partner['email']); 
                
            }
        }
    }



    public function delete_account_after_30_days(){
        $today_date = Carbon::today()->format('Y-m-d');
        $get_all_deactive_user = User::whereDate('deactivatation_date', $today_date)->where('deactivate', 1)->get();
        if(count($get_all_deactive_user) > 0){
            foreach($get_all_deactive_user as $user){

                $user_id = $user->id;

                if($user->roles == 'sprovider'){
                    $check_profile = Business_profile::where('user_id', $user_id )->first(); // check for business profile
                    $check_user_slot = User_slot::where('profile_id', $user_id )->first(); // check for user slots
                    $check_business_gallery = Business_gallery::where('user_id', $user_id )->first(); // check for business gallery
                    if ($check_profile){ 
                        Business_profile::where('user_id', $user_id )->delete(); // business profile delete
                    }
                    if ($check_user_slot){
                        User_slot::where('profile_id', $user_id )->delete(); // user slots delete
                    }
                    if ($check_business_gallery){
                        Business_gallery::where('user_id', $user_id )->delete(); // business gallery delete
                    }
                    User::where('id', $user_id )->delete(); // delete the user
                }

                elseif($user->roles == 'guest'){
                    User::where('id', $user_id )->delete(); // delete the user
                }

            }
        }
    }



    public function wallet(){
        
        $refusers = User::where('companyreferrel','!=', '' )->get();

        if(!empty($refusers)){
            foreach($refusers as $refuser){
                $company = Ad_company::where('companyslug',$refuser['companyreferrel'] )->first();
                $user_wallet = User_wallet::where('user_id',$refuser['id'] )->first();
                if($user_wallet){
                    if(!empty($company) && ($company->company_credit_type == "monthly_increment" || $company->company_credit_type == "monthly_deposite")){
    
                        $a_date = date("Y-m-d");
                        $a_date = date("Y-m-d", strtotime($a_date . ' +1 day'));
    
                        if($company->company_credit_type == "monthly_increment"){
                            $amount = $user_wallet->amount + $company->company_credit_amount;
    
                            if($a_date == date("Y-m-d", strtotime($user_wallet->end_date . ' +1 day'))){
                                
                                $end_date = date("Y-m-t", strtotime($a_date));
                                // $end_date = date("Y-m-d", strtotime($end_date . ' + 1 day'));
                                $last_date_of_month = date("Y-m-t", strtotime($end_date));
    
                                User_wallet::where('id',$user_wallet->id )->update([
                                    'date_created' => date("Y-m-d"),
                                    'end_date' => $last_date_of_month,
                                    'amount' => $amount
                                ]);
                                $history = Wallet_history::create([
                                    'user_id' => $refuser['id'],
                                    'companyref' => $refuser['companyreferrel'],
                                    'start_date' => date("Y-m-d"),
                                    'end_date' => $last_date_of_month,
                                    'ref_amount' => $amount,
                                    'status' => 0
                                ]);
    
                                $data = [
                                    'subject' => 'Your Kandor wellbeing allowance is here!',
                                    'email' => $refuser['email'],
                                    'user_name' => $refuser['firstname'],
                                    'amount'   => $company->company_credit_amount,
                                ];
    
                                try {
                                    Mail::send(['html' => 'email.user.wellbeing_allowance'], $data, function($message) use ($data) {
                                        $message->to($data['email'])->subject($data['subject']);
                                    });
                                }
                                catch (Swift_RfcComplianceException $e) {
                                    \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                                    // return Redirect::back();
                                }
                                catch (\Exception $e) {
                                    \Log::error('General welcome email error: ' . $e->getMessage());
                                }
    
                                echo "Monthly increment wallet updated";
                            }
                        }
    
                        if($company->company_credit_type == "monthly_deposite"){
    
                            if($a_date == date("Y-m-d", strtotime($user_wallet->end_date . ' +1 day'))){
    
                                $end_date = date("Y-m-t", strtotime($a_date));
                                // $end_date = date("Y-m-d", strtotime($end_date . ' + 1 day'));
                                $last_date_of_month = date("Y-m-t", strtotime($end_date));
    
                                User_wallet::where('id',$user_wallet->id )->update([
                                    'date_created' => date("Y-m-d"),
                                    'end_date' => $last_date_of_month,
                                    'amount' => $company->company_credit_amount
                                ]);
                                $history = Wallet_history::create([
                                    'user_id' => $refuser['id'],
                                    'companyref' => $refuser['companyreferrel'],
                                    'start_date' => date("Y-m-d"),
                                    'end_date' => $last_date_of_month,
                                    'ref_amount' => $company->company_credit_amount,
                                    'status' => 0
                                ]);
    
                                $data = [
                                    'subject' => 'Your Kandor wellbeing allowance is here!',
                                    'email' => $refuser['email'],
                                    'user_name' => $refuser['firstname'],
                                    'amount'   => $company->company_credit_amount,
                                ];
    
                                try {
                                    Mail::send(['html' => 'email.user.wellbeing_allowance'], $data, function($message) use ($data) {
                                        $message->to($data['email'])->subject($data['subject']);
                                    });
                                }
                                catch (Swift_RfcComplianceException $e) {
                                    \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                                    // return Redirect::back();
                                }
                                catch (\Exception $e) {
                                    \Log::error('wallet error: ' . $e->getMessage());
                                }
                            
                                echo "Monthly deposit wallet updated";
                            } 
                        }

                    }
                }
            }

            return "cron scheduled";
        }else{
            return "No referrel user found!";
        }
    }



    public function submit_review_cron(Request $request){

        $main_order = [];
        $orders = Booking_table::select('booking_table.*',
                'user_wallet_history.status',
                'user_wallet_history.service_start',
                'user_wallet_history.service_end',
                'partner_reviews.rating as review_rating',
                'partner_reviews.comment as review_comment',
				'customer.email as customer_email',
				'customer.firstname as customer_firstname',
				'customer.lastname as customer_lastname',
                'partner.email as partner_email',
				'partner.firstname as partner_firstname',
				'partner.lastname as partner_lastname', 
				'partner.business_name as business_name' 
            )
            ->leftJoin('user_wallet_history', 'booking_table.order_id', '=', 'user_wallet_history.id')
            ->leftJoin('partner_reviews', 'booking_table.id', '=', 'partner_reviews.booking_id')
            ->leftJoin('users as customer', 'customer.id', '=', 'booking_table.user_id')
            ->leftJoin('users as partner', 'partner.id', '=', 'booking_table.profile_id')
            ->where('user_wallet_history.is_cancelled', '=', 0)
            ->where('user_wallet_history.is_accepted', '=', 1)
            ->where('partner_reviews.rating', '=', null)
            ->where('partner_reviews.comment', '=', null)
            ->whereDate('booking_table.booking_date', '<', Carbon::now())
            ->orderBy('booking_table.id', 'desc')
            ->get();

        foreach ($orders as $order) {
            $booking_date = Carbon::parse($order->booking_date);
            $today = Carbon::now();
            $difference_in_days = $booking_date->diffInDays($today, false);

            if($difference_in_days == 7 || $difference_in_days == 8){
                $main_order[] = [
                    'difference_in_days' => $difference_in_days,
                    'user_id' => $order->user_id,
                    'profile_id' => $order->profile_id,
                    'order_id' => $order->id,
                    'customer_email' => $order->customer_email,
                    'customer_name' => $order->customer_firstname,
                    'partner_name' => $order->partner_firstname,
                    'business_name' => $order->business_name,
                    'item' => $order->service_name,
                ]; 
            }
        }

        // ================== send email to user start ==================
        if(count($main_order) > 0){
            foreach($main_order as $item){
                $link = url('submit-review/'.$item['user_id'].'/'.$item['profile_id'].'/'.$item['order_id']);
                $data = [
                    'subject' => 'How was your experience with '.$item['business_name'].'?',
                    'email' => $item['customer_email'],
                    'user_name' => $item['customer_name'],
                    'partner_name' => $item['partner_name'],
                    'customer_email' => $item['customer_email'],
                    'item' => $item['item'],
                    'link' => $link,
                    'business_name' => $item['business_name']
                ];

                try {
                    Mail::send(['html' => 'email.user.feedback_request'], $data, function($message) use ($data) {
                        $message->to($data['email'])->subject($data['subject']);
                    });
                }catch (Swift_RfcComplianceException $e) {
                    \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                    // return Redirect::back();
                }catch (\Exception $e) {
                    \Log::error('review email error: ' . $e->getMessage());
                }

            }
        }
        // ================== send email to user end ================== 


    }





    public function advocate_assignment_to_user(){
        $get_advocate_users = Advocate_user::where('is_email_sent', 0)->get();
        if(count($get_advocate_users) > 0){
            foreach($get_advocate_users as $key => $value){
                $get_user_email = $value->user->email;
                $get_user_name = $value->user->firstname;
                $data = [
                    'subject' => 'Meet your Kandor Wellbeing Advocate',
                    'email' => $get_user_email,
                    'user_name' => $get_user_name,
                ];
              
                try {
                    Mail::send(['html' => 'email.user.advocate_assignment'], $data, function($message) use ($data) {
                        $message->to($data['email'])->subject($data['subject']);
                    });
                    Advocate_user::where('id', $value->id)->update(['is_email_sent' => 1]);
                }
                catch (Swift_RfcComplianceException $e) {
                    \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                    // return Redirect::back();
                }
                catch (\Exception $e) {
                    \Log::error('advocate_assignment error: ' . $e->getMessage());
                }
               
            }
        }
     
    }



    public function inactivity_nudge(){
        $a_date = Carbon::now()->format("Y-m-d");

        $get_all_active_user = User::select('users.*')->where('roles', 'guest')->where('email_verify', 1)->get()->toArray();
        if(count($get_all_active_user) > 0){
            foreach($get_all_active_user as $key => $value){

                $get_user_last_login_date = !empty($value['last_login']) ? $value['last_login'] : $value['created_at'];
                $get_user_last_login_date = Carbon::parse($get_user_last_login_date)->format('Y-m-d');

                $get_user_email = $value['email'];
                $get_user_name = $value['firstname'];

                $a_date_carbon = Carbon::parse($a_date);
                $login_date_carbon = Carbon::parse($get_user_last_login_date);

                $difference_in_days = $login_date_carbon->diffInDays($a_date_carbon, false);

                if($difference_in_days == 14){
                    $data = [
                        'subject' => 'It’s been a while – let’s check in',
                        'email' => $get_user_email,
                        'user_name' => $get_user_name,
                    ];

                    try {
                        Mail::send(['html' => 'email.user.inactivity_nudge'], $data, function($message) use ($data) {
                            $message->to($data['email'])->subject($data['subject']);
                        }); 
                    }
                    catch (Swift_RfcComplianceException $e) {
                        \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                        // return Redirect::back();
                    }
                    catch (\Exception $e) {
                        \Log::error('inactivity_nudge error: ' . $e->getMessage());
                    }
                    
                }

            }
        }  
    }



    public function seasonal_and_holiday_email(){

        $all_active_profiles = Business_profile::select('users.business_name as business_name', 'users.email as partner_email', 'users.firstname as partner_firstname', 'users.lastname as partner_lastname')
            ->join('users', 'users.id', '=', 'business_profiles.user_id')
            ->where('business_profiles.profile_status', 'completed')
            ->where('users.roles', '=', 'sprovider')
            ->where('users.acount_status', 'true')
            ->orderBy('business_profiles.id', 'DESC')
            ->get();

        $a_date = Carbon::now()->format("m-d");    

        if($a_date == '12-20'){
            if(count($all_active_profiles) > 0){
                foreach($all_active_profiles as $key => $value){
                    $partner_email = $value->partner_email;
                    // $partner_name = $value->partner_firstname;
                    $partner_name = $value->business_name;
                    $data = [
                        'subject' => 'Warm wishes from all of us at Kandor',
                        'email' => $partner_email,
                        'user_name' => $partner_name,
                    ];
                }
            }
        }    
    }



    public function partner_feedback_for_cus_after_7_days(){
        $get_the_completed_order = User_wallet_history::where('is_cancelled', 0)->where('is_accepted', 1)->get();
        $a_date = Carbon::now()->format("Y-m-d");    
        if(count($get_the_completed_order) > 0){
            foreach ($get_the_completed_order as $key => $value) {
                $get_the_cus_order_date = Carbon::parse($value->bookingtable->booking_date);
                $difference_in_days = $get_the_cus_order_date->diffInDays($a_date, false);
                if($difference_in_days == 7){
                    // send email to partner to give the review of the order and the customer
                    $partner_id = $value->supplier_id;
                    $user_id = $value->user_id;
                    $get_partner_data = User::where('id', $partner_id)->first();
                    $get_user_data = User::where('id', $user_id)->first();

                    $link = url('submit-review/'.$value->bookingtable->user_id.'/'.$value->bookingtable->profile_id.'/'.$value->bookingtable->order_id.'?ty=rbpc');
                    $data = [
                        'subject' => 'How did it go with '.$get_user_data->firstname.'?',
                        'email' => $get_partner_data->email,
                        'user_name' => $get_user_data->firstname,
                        // 'partner_name' => $get_partner_data->firstname,
                        'partner_name' => $get_partner_data->business_name,
                        'customer_email' => $get_user_data->email,
                        'link' => $link,
                    ];
                    
                }
            }
        }
    }



    public function account_performance(){
        $all_active_profiles = Business_profile::select('business_profiles.*', 'users.business_address as address', 'users.city as city',  'users.multiple_location_data as multiple_location_data', 'users.country as country', 'users.postcode as postcode', 'users.latitude as latitude', 'users.longitude as longitude', 'users.business_name as business_name')
            ->join('users', 'users.id', '=', 'business_profiles.user_id')
            ->where('business_profiles.profile_status', 'completed')
            ->where('users.roles', '=', 'sprovider')
            ->where('users.acount_status', 'true')
            ->where('users.deactivate', 0)
            ->orderBy('business_profiles.id', 'DESC')
            ->get();

        $a_date = Carbon::now();
        $start_of_month = $a_date->copy()->startOfMonth()->format('Y-m-d');
        $end_of_month = $a_date->copy()->endOfMonth()->format('Y-m-d');

        if(count($all_active_profiles) > 0){
            foreach($all_active_profiles as $key=>$value){

                $get_partner_order = User_wallet_history::select('user_wallet_history.*')
                    ->leftjoin('booking_table', 'user_wallet_history.id', '=', 'booking_table.order_id')
                    ->where('user_wallet_history.supplier_id', $value->user_id)
                    ->where('user_wallet_history.is_cancelled', 0)
                    ->where('user_wallet_history.is_accepted', 1)
                    ->whereBetween('booking_date', [$start_of_month, $end_of_month])
                    ->get()
                    ->toArray();

                $get_partner_rating = Partner_review::where('partner_id', $value->user_id)
                    ->where('review_type', 'review_by_cus_to_partner')
                    ->whereNotNull('booking_id')
                    ->whereNotNull('user_id')
                    ->whereBetween('created_at', [$start_of_month, $end_of_month])
                    ->get()
                    ->toArray();

                $average_rating = 0;
                if (count($get_partner_rating) > 0) {
                    $ratings = array_column($get_partner_rating, 'rating');
                    $average_rating = round(array_sum($ratings) / count($ratings), 2);
                }

                $repeat_customer_count = 0;
                $repeat_customer_percentage = 0;
                if (count($get_partner_order) > 0) {
                    $customer_orders = [];
                    foreach ($get_partner_order as $order) {
                        $userId = $order['user_id'];
                        if (!isset($customer_orders[$userId])) {
                            $customer_orders[$userId] = 0;
                        }
                        $customer_orders[$userId]++;
                    }
                    $repeat_customers = array_filter($customer_orders, function ($count) {
                        return $count > 1;
                    });
                    $total_customers = count($customer_orders);
                    $repeat_customer_count = count($repeat_customers);
                    $repeat_customer_percentage = $total_customers > 0 ? round(($repeat_customer_count / $total_customers) * 100, 2): 0;
                }

                $partner_email = $value->user->email;
                // $partner_name = $value->user->name;
                $partner_name = $value->user->business_name;
                $partner_id = $value->user_id;

                $data = [
                    'subject' => 'Your monthly performance summary',
                    'email' => $partner_email,
                    'partner_name' => $partner_name,
                    'order_count' => count($get_partner_order),
                    'average_rating' => $average_rating,
                    'repeat_customer_count' => $repeat_customer_count,
                    'repeat_customer_percentage' => $repeat_customer_percentage,
                ];
                
                if ($a_date->format('Y-m-d') == $end_of_month) {
                    
                }

            }
        }    
       
    }

    public function auto_renew_subscription(){


        function get_card_details_and_make_token($user_id = null){
            $token = null;
            if($user_id != null){
                // get the card details from the user
                $get_card = \DB::table('card_details')->where('user_id', $user_id)->first();
                if($get_card){
                    // create stripe token
                    Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

                    // Create a token
                    try {
                        $stripeToken = Token::create([
                            'card' => [
                                'number' => $get_card->card_number,
                                'exp_month' => $get_card->exp_month,
                                'exp_year' => $get_card->exp_year,
                                'cvc' => $get_card->cvv,
                            ],
                        ]);
                        $token = $stripeToken->id; // Store the token ID
                        return response()->json(['token' => $token->id], 200);
                    } catch (\Exception $e) {
                        return response()->json(['error' => $e->getMessage()], 400);
                    }
                }
            }
        }

        $subscriptions = User_wallet_history::select('user_wallet_history.*', 'booking_table.price', 'users.companyreferrel as company', 'ad_companies.company_credit_type')
        ->leftJoin('users', 'users.id', '=', 'user_wallet_history.user_id')
        ->leftJoin('ad_companies', \DB::raw("CONVERT(ad_companies.companyslug USING utf8mb4) COLLATE utf8mb4_unicode_ci"), '=', 'users.companyreferrel')
        ->leftJoin('booking_table', 'booking_table.order_id', '=', 'user_wallet_history.id')
        ->where('user_wallet_history.is_subscription', 1)
        ->where('user_wallet_history.is_subscription_cancelled', 0)
        ->where('user_wallet_history.subscription_status', 'active')
        ->get()
        ->toArray();

        $final_subscriptions = [];

        foreach ($subscriptions as $subscription) {
            // Identify parent subscription
            if ($subscription['parent_subscription'] == 1 && is_null($subscription['parent_subscription_id'])) {
                $final_subscriptions[] = [
                    'parent_subscription' => $subscription,
                    'last_child_subscription' => null
                ];
            }
        
            // Identify child subscriptions
            if ($subscription['parent_subscription'] == 0 && !is_null($subscription['parent_subscription_id'])) {
                foreach ($final_subscriptions as &$parent) {
                    if ($parent['parent_subscription']['subscription_id'] === $subscription['parent_subscription_id']) {
                        if ($parent['last_child_subscription'] === null || strtotime($subscription['subscription_start_date']) > strtotime($parent['last_child_subscription']['subscription_start_date'])) {
                            $parent['last_child_subscription'] = $subscription;
                        }
                    }
                }
            }
        }


        $merged = [];

        foreach ($final_subscriptions as $subscription) {
            // Check if last_child_subscription is null
            if (is_null($subscription['last_child_subscription'])) {
                // Add parent_subscription to merged
                $merged[] = $subscription['parent_subscription'];
            } else {
                // Add last_child_subscription to merged
                $merged[] = $subscription['last_child_subscription'];
            }
        }

    
        foreach ($merged as $subscription) {
            if($subscription['company'] == null || $subscription['company'] == ''){
                $get_stripe_token = make_card_payment($subscription['user_id']);

            }
        }


    }
 

}