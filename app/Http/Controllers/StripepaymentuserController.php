<?php
namespace App\Http\Controllers;
use Exception;
use Illuminate\Http\Request;
use App\Models\Payment_detail;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Stripe\OAuth;
use Stripe\Stripe;
use Stripe\StripeClient;
use App\Models\User_wallet;
use App\Models\Payment_receipt;
use App\Models\User;
use App\Models\CardPayment;
use App\Models\User_wallet_history;
use App\Models\Booking_table;
use App\Services\GoogleCalendarApi;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;
use App\Models\Admin;
use App\Models\Google_credentials;
use App\Models\Business_profile;
use App\Models\Ad_company;
use App\Models\Company_history;
use App\Models\Point_system;
use App\Models\Point_submission;
use App\Models\User_history;
use Mail;
use App\Models\Calendar_access_token;
use App\Models\Zoom_access_token;
use App\Models\Partner_discount_code;
use App\Models\Partner_discount_condition;
use Illuminate\Support\Facades\Http;
use App\Models\Zoom_data;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use App\Models\Card_detail;
use Swift_RfcComplianceException;
use Carbon\Carbon;

use Stripe\PaymentIntent;
use Stripe\Charge;
use App\Traits\CommonTrait;

class StripepaymentuserController extends Controller
{
    use CommonTrait;

    private $stripe;
    public function __construct()
    {
        $this->stripe = new StripeClient(config('stripe.api_keys.secret_key'));
        //Stripe::setApiKey(config('stripe.api_keys.secret_key'));
        //$this->stripe->accounts->create(['type' => 'express']);
	}


    public function index(){
	   return view('paymentsp');
    }
 

    public function paymentsp(Request $request){
        $user = auth()->user();
        $user_id = $user->id;
    	$validator = Validator::make($request->all(), [
            'fullName'   => 'required',
            'cardNumber' => 'required',
            'month'      => 'required',
            'year'       => 'required',
            'cvv'        => 'required'
        ]);

        if ($validator->fails()) {
            $request->session()->flash('danger', $validator->errors()->first());
            return response()->redirectTo('/');
        }

        $token = $this->createToken($request);
        $amount = $request->amount_pay;
        if (!empty($token['error'])) {
            $request->session()->flash('danger', $token['error']);
            return response()->redirectTo('/');
        }
        if (empty($token['id'])) {
            $request->session()->flash('danger', 'Payment failed.');
            return response()->redirectTo('/');
        }

        $charge = $this->createCharge($token['id'], $amount);
		$checked = $request->checked_or_not;
        if($checked == 'checked'){
            $user = User::where('id',$user_id)->first();
            $get_data = User_wallet::where('user_id',$user_id )->first();
            $amt = abs($request->amount_wallet-$get_data->amount);
            User_wallet::where('user_id',$user_id )->update([
                'amount' => $amt
            ]);
        }

        if (!empty($charge) && $charge['status'] == 'succeeded') {
			payment::create([
    			'user_id'             => $user_id,
    			'customer_id'         => $charge['id'],
    			'payment_method'      => $charge['payment_method'] ,
                'payment_status'      => $charge['status'] ,
    			'balance_transaction' => $charge['balance_transaction'],
                'amount'              => $charge['amount']
		    ]);  
			
            $request->session()->flash('success', 'Payment completed.');
        } else {
            $request->session()->flash('danger', 'Payment failed.');
        }
       return redirect()->back()->with('message', 'Payment Successfully');
    }



    public function cardpayment(Request $request){


        // dd($request);

        $slot_data = [];
        if($request->service_start_slot){
            $slot_data['service_start_time'] = $request->service_start_slot;
            $slot_data['service_end_time'] = $request->service_end_slot;
            $slot_data['service_date'] = $request->bookeddate;
        }
        



        // $validator = Validator::make($request->all(), [
        //     'fullName'   => 'required',
        //     'cardNumber' => 'required',
        //     'month'      => 'required',
        //     'year'       => 'required',
        //     'cvv'        => 'required'
        // ]);

        // if ($validator->fails()) {
        //     $request->session()->flash('danger', $validator->errors()->first());
        //     return response()->redirectTo('/');
        // }
        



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
			$subscription_status = 'inactive';
        }


		// dd($is_subscription, $subscription_period, $subscription_id, $parent_subscription, $subscription_for, $subscription_product_type, $subscription_start_date, $subscription_next_date, $parent_subscription_id, $is_subscription_cancelled, $subscription_status);







        if($request->checkout_type == 'direct'){
			$checkout_process = 'direct';
		}else{
			$checkout_process = 'not_direct';
		}




        if($request->checkout_address_card == "0"){
			$checkout_address_indb = null;
		}else{
            $checkout_address_indb = $request->checkout_address_card;
		}


        $user = auth()->user();
        $user_id = $user->id;
        $amount = $request->amount_pay;
        $user = User::where('id',$user_id)->first();
        $user_fl_name = $user->firstname .' '.$user->lastname;
        $user_booked_service_name = $request->service_name2;
        $token = $request->stripeToken;



        if(!$token){
            $request->session()->flash('danger', 'Stripe Token Failed.');
            return back();
        }
        

        $final_mode = $request->final_mode_name;

        if($token){
            $charge = $this->createCharge($token, $final_mode, $amount, $user_fl_name, $user_booked_service_name, $is_subscription, $subscription_id);
            if(!empty($charge['error'])){
                $request->session()->flash('danger', $charge['error']);
                return back(); 
            }
        }
       



        $checked = $request->checked_or_not;
        $supplier_id = $request->supplier_id;
        $duration = $request->duration;
        $service_day = $request->service_day;
        $service_start = $request->service_start_slot;
        $service_end = $request->service_end_slot;
        $company_credit_type = $request->company_credit_type;
        $company_id = $request->company_id;
        $service_status = $request->service_status;
        $get_data = User_wallet::where('user_id',$user_id )->first();
        $company_data = Ad_company::where('id',$company_id )->first();
        if($company_credit_type == 'company_balance'){
            $total_wallet_amt = $company_data->company_credit_amount;
        }else{
            if(!empty($get_data)){
                $total_wallet_amt = $get_data->amount;
            }else{
                $total_wallet_amt = 0;
            }
        }
        $paid_from_card = $amount;
        $paid_from_wallet = $request->amount_wallet;
        $amt_to_be_paid = abs(round($request->amount_wallet+$amount, 2));
        $supplier_data = User::where('id',$supplier_id)->first();
        $partners = Business_profile::where('user_id',$supplier_id)->first();




        if($checked == 'checked'){
            if($company_credit_type == 'company_balance'){
                $amt = abs(round($request->amount_wallet-$company_data->company_credit_amount, 2)); 
                $wallet = Ad_company::where('id',$company_id )->update([
                    'company_credit_amount' => $amt
                ]);
                $company_history = new Company_history;
                $company_history->user_id = $user_id; 
                $company_history->company_id = $company_id;
                $company_history->credit_amt = $amt_to_be_paid;
                $company_history->save();
            }else{
                $amt = abs(round($request->amount_wallet-$get_data->amount, 2)); 
                $wallet = User_wallet::where('user_id',$user_id )->update([
                    'amount' => $amt
                ]);  
            }
            $remaining_in_wallet = $amt;
            $is_wallet = 1;
        }else{
            if($company_credit_type == 'company_balance'){
                $remaining_in_wallet = $company_data->company_credit_amount;
            }else{
                if(!empty($get_data)){
                   $remaining_in_wallet = $get_data->amount; 
                }else{
                    $remaining_in_wallet = 0;
                }
            }
            $is_wallet = 0;
        }



        $multi_location_address = $request->multi_location_address;
	  	$multi_location_postcode = $request->multi_location_postcode;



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


        // =============== data saved in User_wallet_history start ===============
        $payment_history = new User_wallet_history;
        $payment_history->user_id = $user_id;
        $payment_history->supplier_id = $supplier_id;
        $payment_history->amt_to_be_paid = $amt_to_be_paid;
        $payment_history->amt_in_wallet = $total_wallet_amt;
        $payment_history->remaining_in_wallet = $remaining_in_wallet; 
        $payment_history->paid_from_card = $paid_from_card;
        $payment_history->shipping_cost = $request->shipping_cost > 0 ? $request->shipping_cost : null;

        $payment_history->rec = isset($request->rec) && $request->rec == 1 ? 1 : null;
        $payment_history->pillar_id = isset($request->pil) && $request->pil != '' ? $request->pil : null; 

        $payment_history->product_service_key = $request->product_service_key != '' ? $request->product_service_key : null;
        $payment_history->paid_from_wallet = $paid_from_wallet;
        $payment_history->is_wallet = $is_wallet;
        $payment_history->service_day = $service_day;
        $payment_history->service_start = $service_start;
        $payment_history->service_end = $service_end;
        $payment_history->status = 'pending';

        $payment_history->is_subscription = $is_subscription;
        $payment_history->subscription_period = $subscription_period;
        $payment_history->subscription_id = $subscription_id;

        $payment_history->multi_location_postcode = $multi_location_postcode;
	    $payment_history->multi_location_address = $multi_location_address;

        $payment_history->revenue_split = $serialized_revenue_split;
        $payment_history->partner_amount = $partner_amount;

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


        $order_journey = $request->order_journey;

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
            $custm_date = $request->bookeddate;
            $custm_slot_id = $request->slot_id2;
        }else{
            $custm_date = $request->bookeddate;
            $custm_slot_id = null;
        }




        if($request->currency == 'USD'){
            $currency = 'usd';
        }else{
            $currency = 'gbp';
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
            'price' => $amt_to_be_paid,
            'shipping_cost' => $request->shipping_cost > 0 ? $request->shipping_cost : null,
            'product_service_key' => $request->product_service_key != '' ? $request->product_service_key : null,
            'type' => $ser__type,
            'booking_date' => $custm_date,
            'slot_id' => $custm_slot_id,
            'service_name' => $request->service_name2,
            'checkout_address' => $checkout_address_indb,
            'is_booked' => 1,
            'currency' => $currency,
            'slot_data' => serialize($slot_data),
        ]);
        // =============== data saved in Booking_table end ===============




        // =============== data saved in Card_detail table start ===============
        if($request->save_cart_detail){
            $carddetail = Card_detail::create([
                'user_id' => $user_id,
                'card_name' => $request->fullName,
                'card_number' => $request->cardNumber,
                'exp_year' => $request->year,
                'exp_month' => $request->month,
                'cvv' => $request->cvv,
            ]);
        }
        // =============== data saved in Card_detail table end ===============


        

        // =============== data saved in payment_receipt table start ===============
        if($is_subscription == 1){
            $item_name = $request->service_name2 . ' ('.$subscription_for.' subscription #'.$subscription_id.')';
        }else{
            $item_name = $request->service_name2;
        }
        $receipt = Payment_receipt::create([
            'user_id' => $user_id,
            'partner_id' => $supplier_id,
            'receipt_no' => 'REC-ORD-'.$payment_history->id,
            'payment_date' => date('Y-m-d H:i:s'),
            'partner_name' => $supplier_data->firstname,
            'item_name' => $item_name,
            'wallet_amount' => $paid_from_wallet,
            'card_amount' => $paid_from_card,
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
        if($is_wallet == 1 && $paid_from_card > 0){
            $method = 'Wallet & Card';
        }
        elseif($is_wallet == 1){
            $method = 'Wallet';
        }
        elseif($paid_from_card > 0){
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
                    'product_name' => $request->service_name2,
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
            }else{
                $product_user_data = [
                    'subject' => 'Your request with '. $supplier_data->business_name .' has been sent',
                    'email' => $user->email,
                    'user_name' => $user->firstname,
                    'order_id' => 'ORD-'.$payment_history->id,
                    'order_date' => date('d M, Y', strtotime($custm_date)),
                    'partner_name' => $supplier_data->firstname,
                    'product_name' => $request->service_name2,
                    'quantity' => 1,
                    'shipping_address' => $checkout_address_indb,
                    'payment_method' => $method,
                    'total_amount' => '£'.$amt_to_be_paid,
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
                    'customer_name' => $user->firstname,
                    'order_id' => 'ORD-'.$payment_history->id,
                    'quantity' => 1,
                    'shipping_address' => $checkout_address_indb,
                    'product_name' => $request->service_name2,
                    'total_amount' => '£'.$amount,
                    'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
                    'business_name' => $supplier_data->business_name
                ];
                // ==== uc =======
                // try {
                //     $send_product_email_partner = Mail::send(['html' => 'email.partner.physical_product_email'], $product_partner_data, function($message_product_partner_data) use ($product_partner_data) {
                //         $message_product_partner_data->to($product_partner_data['email'])->subject($product_partner_data['subject']);
                //     });
                // } catch (Swift_RfcComplianceException $e) {
                //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                //     // return Redirect::back();
                // } catch (\Exception $e) {
                //     \Log::error('product physical email error: ' . $e->getMessage());
                // }
                // ==== uc =======
            }else{
                $product_partner_data = [
                    'subject' => 'New digital product order received',
                    'email' => $supplier_data->email,
                    // 'partner_name' => $supplier_data->firstname,
                    'partner_name' => $supplier_data->business_name,
                    'customer_name' => $user->firstname,
                    'order_id' => 'ORD-'.$payment_history->id,
                    'quantity' => 1,
                    'shipping_address' => $checkout_address_indb,
                    'product_name' => $request->service_name2,
                    'total_amount' => '£'.$amount,
                    'order_date' => date('d M, Y', strtotime($payment_history->created_at)),
                    'business_name' => $supplier_data->business_name
                ];
                // ==== uc =======
                // try {
                //     $send_product_email_partner = Mail::send(['html' => 'email.partner.digital_product_email'], $product_partner_data, function($message_product_partner_data) use ($product_partner_data) {
                //         $message_product_partner_data->to($product_partner_data['email'])->subject($product_partner_data['subject']);
                //     });
                // }catch (Swift_RfcComplianceException $e) {
                //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                //     // return Redirect::back();
                // } catch (\Exception $e) {
                //     \Log::error('product digital email error: ' . $e->getMessage());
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
                    'service_name' => $request->service_name2,
                    'booking_number' => 'ORD-'.$payment_history->id,
                    'booking_date' => date('d M, Y', strtotime($custm_date)),
                    'service_datetime' => date('d M, Y', strtotime($custm_date)) . ' ' . $payment_history->service_start,
                    'partner_name' => $supplier_data->firstname,
                    'service_provider_name' => $supplier_data->firstname,
                    'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
                    'online_service_link' => '',
                    'payment_method' => $method,
                    'total_amount' => '£'.$amt_to_be_paid,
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
                    'service_name' => $request->service_name2,
                    'booking_number' => 'ORD-'.$payment_history->id,
                    'booking_date' => date('d M, Y', strtotime($custm_date)),
                    'service_datetime' => date('d M, Y', strtotime($custm_date)) . ' ' . $payment_history->service_start,
                    'partner_name' => $supplier_data->firstname,
                    'service_provider_name' => $supplier_data->firstname,
                    'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
                    'online_service_link' => '',
                    'payment_method' => $method,
                    'total_amount' => '£'.$amt_to_be_paid,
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
                    \Log::error('General welcome email error: ' . $e->getMessage());
                }
            }
            // =========== send service email with Calendar notification to user end ===========




            // =========== send service email with Calendar notification to partner start ===========
            $service_partner_data_with_cal = [
                'subject' => 'New service request received',
                'email' => $supplier_data->email,
                'service_name' => $request->service_name2,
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
            //     $send_service_with_cal_email_partner = Mail::send(['html' => 'email.partner.service_email_with_cal'], $service_partner_data_with_cal, function($message_service_partner_data_with_cal) use ($service_partner_data_with_cal) {
            //         $message_service_partner_data_with_cal->to($service_partner_data_with_cal['email'])->subject($service_partner_data_with_cal['subject']);
            //     });
            // } catch (Swift_RfcComplianceException $e) {
            //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
            //     // return Redirect::back();
            // }catch (\Exception $e) {
            //     \Log::error('General welcome email error: ' . $e->getMessage());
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
                    'service_name' => $request->service_name2,
                    'booking_number' => 'ORD-'.$payment_history->id,
                    'partner_name' => $supplier_data->firstname,
                    'service_provider_name' => $supplier_data->firstname,
                    'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
                    'online_service_link' => '',
                    'payment_method' => $method,
                    'total_amount' => '£'.$amt_to_be_paid,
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
                    \Log::error('General welcome email error: ' . $e->getMessage());
                }
            }else{
                $service_user_data_without_cal = [
                    'discount_code_enabled' => 'not',
                    'subject' => 'Your request with '.$supplier_data->business_name.' has been sent',
                    'email' => $user->email,
                    'user_name' => $user->firstname,
                    'service_name' => $request->service_name2,
                    'booking_number' => 'ORD-'.$payment_history->id,
                    'partner_name' => $supplier_data->firstname,
                    'service_provider_name' => $supplier_data->firstname,
                    'service_address' => $supplier_data->business_address .', '. $supplier_data->city .', '. $supplier_data->country .', '. $supplier_data->postcode,
                    'online_service_link' => '',
                    'payment_method' => $method,
                    'total_amount' => '£'.$amt_to_be_paid,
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
                    \Log::error('General welcome email error: ' . $e->getMessage());
                }
            }
            // =========== send service email without Calendar notification to user end ===========




            // =========== send service email without Calendar notification to partner start ===========
            $service_partner_data_without_cal = [
                'subject' => 'New service request received',
                'email' => $supplier_data->email,
                'service_name' => $request->service_name2,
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
            //     $send_service_without_cal_email_partner = Mail::send(['html' => 'email.partner.service_email_without_cal'], $service_partner_data_without_cal, function($message_service_partner_data_without_cal) use ($service_partner_data_without_cal) {
            //         $message_service_partner_data_without_cal->to($service_partner_data_without_cal['email'])->subject($service_partner_data_without_cal['subject']);
            //     });
            // } catch (Swift_RfcComplianceException $e) {
            //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
            //     // return Redirect::back();
            // }catch (\Exception $e) {
            //     \Log::error('General welcome email error: ' . $e->getMessage());
            // }
            // ==== uc =======
            // =========== send service email without Calendar notification to partner end ===========



        }
        // =============== send service email without calendar end ===============












        if (!empty($charge) && $charge['status'] == 'succeeded') {


            if($request->is_subscription != 0){ // make subscription status to active when payment is confirmed
                User_wallet_history::where('subscription_id', $subscription_id)->update([
                    'subscription_status' => 'active'
                ]);
            }
    














            // ==============================================================
            // =============== send subscription emails start ===============
            // ==============================================================
            
            if($is_subscription == 1){
				$item_name = $request->service_name2 . ' ('.$subscription_for.' subscription #'.$subscription_id.')';
			}else{
				$item_name = $request->service_name2;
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
                }else{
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
                        'total_amount' => '£'.$amt_to_be_paid,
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
                        'customer_name' => $user->firstname,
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
                    //     $send_product_email_partner = Mail::send(['html' => 'email.partner.physical_product_email'], $product_partner_data, function($message_product_partner_data) use ($product_partner_data) {
                    //         $message_product_partner_data->to($product_partner_data['email'])->subject($product_partner_data['subject']);
                    //     });
                    // } catch (Swift_RfcComplianceException $e) {
                    //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                    //     // return Redirect::back();
                    // } catch (\Exception $e) {
                    //     \Log::error('product physical email error: ' . $e->getMessage());
                    // }
                    // ==== uc =======
                }else{
                    $product_partner_data = [
                        'subject' => 'New digital product order received',
                        'email' => $supplier_data->email,
                        // 'partner_name' => $supplier_data->firstname,
                        'partner_name' => $supplier_data->business_name,
                        'customer_name' => $user->firstname,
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
                    //     $send_product_email_partner = Mail::send(['html' => 'email.partner.digital_product_email'], $product_partner_data, function($message_product_partner_data) use ($product_partner_data) {
                    //         $message_product_partner_data->to($product_partner_data['email'])->subject($product_partner_data['subject']);
                    //     });
                    // }catch (Swift_RfcComplianceException $e) {
                    //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                    //     // return Redirect::back();
                    // } catch (\Exception $e) {
                    //     \Log::error('product digital email error: ' . $e->getMessage());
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
                        'total_amount' => '£'.$amt_to_be_paid,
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
                        'total_amount' => '£'.$amt_to_be_paid,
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
                        \Log::error('General welcome email error: ' . $e->getMessage());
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
                // try{
                //     $send_service_with_cal_email_partner = Mail::send(['html' => 'email.partner.service_email_with_cal'], $service_partner_data_with_cal, function($message_service_partner_data_with_cal) use ($service_partner_data_with_cal) {
                //         $message_service_partner_data_with_cal->to($service_partner_data_with_cal['email'])->subject($service_partner_data_with_cal['subject']);
                //     });
                // } catch (Swift_RfcComplianceException $e) {
                //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                //     // return Redirect::back();
                // }catch (\Exception $e) {
                //     \Log::error('General welcome email error: ' . $e->getMessage());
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
                        'total_amount' => '£'.$amt_to_be_paid,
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
                        \Log::error('General welcome email error: ' . $e->getMessage());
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
                        'total_amount' => '£'.$amt_to_be_paid,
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
                        \Log::error('General welcome email error: ' . $e->getMessage());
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
                //     $send_service_without_cal_email_partner = Mail::send(['html' => 'email.partner.service_email_without_cal'], $service_partner_data_without_cal, function($message_service_partner_data_without_cal) use ($service_partner_data_without_cal) {
                //         $message_service_partner_data_without_cal->to($service_partner_data_without_cal['email'])->subject($service_partner_data_without_cal['subject']);
                //     });
                // } catch (Swift_RfcComplianceException $e) {
                //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                //     // return Redirect::back();
                // }catch (\Exception $e) {
                //     \Log::error('General welcome email error: ' . $e->getMessage());
                // }
                // ==== uc =======
                // =========== send service email without Calendar notification to partner end ===========



            }
            // =============== send service email without calendar end ===============
            
            // ==============================================================
            // =============== send subscription emails end ===============
            // ==============================================================















            // =============== data saved in CardPayment table start ===============
            $charge_id = '';
            if(isset($charge['id']) && $charge['id'] != ''){
                $charge_id = $charge['id'];
            }

            if ($final_mode == 'stripe_apple_pay') {
                CardPayment::create([
                    'user_id'             => $user_id,
                    'order_id'            => $payment_history->id,
                    'customer_id'         => $charge_id,
                    'balance_transaction' => $charge_id,
                    'payment_method'      => $charge['payment_method'],
                    'payment_status'      => $charge['status'],
                    'amount'              => $amount
                ]); 
            }else{
                CardPayment::create([
                    'user_id'             => $user_id,
                    'order_id'            => $payment_history->id,
                    'customer_id'         => $charge_id,
                    'payment_method'      => $charge['payment_method'] ,
                    'payment_status'      => $charge['status'] ,
                    'balance_transaction' => $charge['balance_transaction'],
                    'amount'              => $amount
                ]);  
            }
            // =============== data saved in CardPayment table end ===============




            // =============== payment receipt email to user start ===============
            if($is_subscription == 1){
				$item_name = $request->service_name2 . ' ('.$subscription_for.' subscription #'.$subscription_id.')';
			}else{
				$item_name = $request->service_name2;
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
                'total_amount' => '£'.$amt_to_be_paid,
				'wallet_amount' => '£'.$paid_from_wallet,
				'card_amount' => '£'.$paid_from_card,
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
                $cal_details_shows  = Calendar_access_token::where('user_id', '=', $supplier_id)->first();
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
                            'summary' => $request->service_name2, 
                            'location' => $supplier_data->business_address, 
                            'description' => '' 
                        ); 
                        $event = new Google_Service_Calendar_Event();
                        $event_datetime = array( 
                            'event_date' => $request->bookeddate, 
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
                                'summary' => $request->service_name2,
                                'location' => $supplier_data->business_address,
                                'description' => '',
                                'start' => [
                                    'dateTime' => $request->bookeddate .'T'.$service_start . ':00',
                                    'timeZone' => $user_timezone,
                                ],
                                'end' => [
                                    'dateTime' => $request->bookeddate .'T'.$service_end . ':00',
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
                        if(isset($zoom_details_shows) && !empty($zoom_details_shows->is_authorized == 1)  && $service_status == 'true'){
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
                                    $start_time = new \DateTime($request->service_start_slot);
                                    $end_time = new \DateTime($request->service_end_slot);
                                    $startTime = $start_time->format('H:i:s');
                                    $endTime = $end_time->format('H:i');
                                    $duration = (strtotime($endTime) - strtotime($startTime)) / 60;
                                    $meetingData = array(
                                        'topic' => $request->service_name2,
                                        'type' => 2,
                                        'start_time' => $request->bookeddate.'T'.$startTime,
                                        'duration' => $duration
                                    );
                                    //$request->date.'T'.$startTime.":00",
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
                                        <p style="color:black;text-align: center;" class="order_template">We hope that you enjoy your booking, please note that if you wish to cancel/reschedule your booking you must do so more than 24 hours of your session booking. Changes made within 24 hours of your booking time will be charged in full.</p><br><p style="color:black;">Thank you for your booking and enjoy!</p>';
    
    
                                        // partner email body
                                        $link1 = '';
                                        $emailzoombody = '<p style="text-align: center;">Hello '.$supplier_data->firstname .' '.$supplier_data->lastname.'</p>
                                        <p style="text-align: center;">Click Open Zoom Meetings on the dialog shown by your browser
                                            If you don’t see a dialog, click Launch Meeting below</p><div align="center" style="margin: 12px auto;">
                                        <a href="'.$joinUrl.'" target="_blank" class="v-button v-font-size" style="margin: 20px 0!important; box-sizing: border-box;display: inline-block;text-align: center;color: #FFFFFF !important; font-size: 18px; background-color: #FF284B !important; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 14px;"><span style="display:block;padding:14px 33px;line-height:120%;"><strong><span style="line-height: 16.8px; font-size:18px">Launch Meeting</span></strong></span></a><div align="center" style="margin-top: 20px;">'.$link1.'</div>';
    
                                        // user email
                                        $data = [
                                            'subject' => 'Zoom invitation link',   
                                            'email' => $user->email,
                                            'content' => $emailbody1
                                        ];
                                        // $send_email1 = Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
                                        //     $message->to($data['email'])->subject($data['subject']);
                                        // });
    
                                        // partner email
                                        $data1 = [
                                            'subject' => 'Zoom invitation link',  
                                            'email' => $supplier_data->email,
                                            'content' => $emailzoombody
                                        ];
                                        // $send_email = Mail::send(['html' => 'email_template'], $data1, function($message) use ($data1) {
                                        //     $message->to($data1['email'])->subject($data1['subject']);
                                        // });
    
                                    }
                                }
                            } catch (ClientException $e) {
                                $error = $e->getMessage();
                            }
                        }
                    }
                }
            }


            $request->session()->flash('success', 'Payment completed.');
        } else {
            $request->session()->flash('danger', 'Payment failed.');
        }
        return redirect()->action('FrontController@thankyou',['id'=>$partners->id, 'oid'=>$payment_history->id]);
    }



    private function createCharge($tokenId, $final_mode, $amount, $user_fl_name, $user_booked_service_name, $is_subscription, $subscription_id)
    {
        $charge = null;
    
        $user_fl_name = $user_fl_name ?: '';
        $user_booked_service_name = $user_booked_service_name ?: '';
    
        if ($is_subscription == 1) {
            $payment_type = 'recurring';
            $description = 'Payment created by customer ' . $user_fl_name . ' for the subscription of ' . $user_booked_service_name . ' (#' . $subscription_id . ')';
            $subscription = 'yes - subscription id is: ' . $subscription_id;
        } else {
            $payment_type = 'one_time';
            $description = 'Payment created by customer ' . $user_fl_name . ' for the service/product: ' . $user_booked_service_name;
            $subscription = 'no';
        }

        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
        try {
            // Use Payment Intents for Apple Pay (pm_ prefixed tokens)
            if ($final_mode == 'stripe_apple_pay') {
                $charge = PaymentIntent::create([
                    'amount' => $amount * 100,
                    'currency' => 'gbp',
                    'payment_method' => $tokenId,
                    'confirmation_method' => 'manual',
                    'confirm' => true,
                    'description' => $description,
                    'metadata' => [
                        'customer_name' => $user_fl_name,
                        'service_or_product' => $user_booked_service_name,
                        'payment_type' => $payment_type,
                        'subscription' => $subscription
                    ]
                ]);
            } else {
                // Use Charges API for card tokens (tok_ prefixed)
                $charge = Charge::create([
                    'amount' => $amount * 100,
                    'currency' => 'gbp',
                    'source' => $tokenId,
                    'description' => $description,
                    'metadata' => [
                        'customer_name' => $user_fl_name,
                        'service_or_product' => $user_booked_service_name,
                        'payment_type' => $payment_type,
                        'subscription' => $subscription
                    ]
                ]);
            }
        } catch (Exception $e) {
            $charge['error'] = $e->getMessage();
        }
    
        return $charge;


    }



    private function createToken($cardData)
    {
        $token = null;
        try {
            $token = $this->stripe->tokens->create([
                'card' => [
                    'number'    => $cardData['cardNumber'],
                    'exp_month' => $cardData['month'],
                    'exp_year'  => $cardData['year'],
                    'cvc'       => $cardData['cvv']
                ]
            ]);
        } catch (CardException $e) {
            $token['error'] = $e->getError()->message;
        } catch (Exception $e) {
            $token['error'] = $e->getMessage();
        }
        return $token;
    }






	
	// private function createCharge($tokenId, $amount)
	private function createCharge_clone($tokenId, $amount, $user_fl_name, $user_booked_service_name, $is_subscription, $subscription_id)
    {
        $charge = null;

        if($user_fl_name){
            $user_fl_name = $user_fl_name;
        }else{
            $user_fl_name = '';
        }

        if($user_booked_service_name){
            $user_booked_service_name = $user_booked_service_name;
        }else{
            $user_booked_service_name = '';
        }

        if($is_subscription == 1){
            $payment_type = 'reccuring';
            $description = 'Payment created by customer ' . $user_fl_name . ' for the subscription of ' . $user_booked_service_name . ' (#'.$subscription_id.')'; 
            $subscription = 'yes - subscription id is: '. $subscription_id; 
        }else{
            $payment_type = 'one_time';
            $description = 'Payment created by customer ' . $user_fl_name . ' for the service/product: ' . $user_booked_service_name; 
            $subscription = 'no'; 
        }

        try {
            $charge = $this->stripe->charges->create([
                'amount' => $amount  * 100,
                'currency' => 'gbp',
                'source' => $tokenId,
                'description' => $description,
                'metadata' => [
                    'customer_name' => $user_fl_name,
                    'service_or_product' => $user_booked_service_name,
                    'payment_type' => $payment_type,
                    'subscription' => $subscription
                ]
            ]);
        } catch (Exception $e) {
            $charge['error'] = $e->getMessage();
        }
        return $charge;
    }

    

}
?>