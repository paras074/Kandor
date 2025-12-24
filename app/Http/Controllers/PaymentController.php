<?php
namespace App\Http\Controllers;
use Exception;
use Illuminate\Http\Request;
use App\Models\Payment_detail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Stripe\OAuth;

use Stripe\Stripe;

use Stripe\Product;
use Stripe\Price;
use Stripe\Customer;
use Stripe\Charge;
use Stripe\Subscription;
use Stripe\PaymentMethod;
use Stripe\SetupIntent;

use Stripe\StripeClient;
use App\Models\User_wallet_history;
use App\Models\User;
use Stripe\InvoiceItem;
use Stripe\Invoice;
use Stripe\PaymentIntent;


class PaymentController extends Controller
{
    private $stripe;
    public function __construct()
    {
        $this->stripe = new StripeClient(config('stripe.api_keys.secret_key'));
        Stripe::setApiKey(config('stripe.api_keys.secret_key'));
   }

    public function index()
    {
        $queryData = [
            'response_type' => 'code',
            'client_id' => config('stripe.client_id'),
            'scope' => 'read_write',
            'redirect_uri' => config('stripe.redirect_uri')
        ];
        $connectUri = config('stripe.authorization_uri').'?'.http_build_query($queryData);
        return view('index', compact('connectUri'));
    }
    function payment(Request $request){
        $user_id = Auth::user()->id;
        $pending_amt = User_wallet_history::where('supplier_id', $user_id)->where('is_accepted','1')->where('is_cancelled',0)->get();
		
        $supplier_detail  = User::where('id',$user_id)->first();
        $cus_amt = 0;
        if(!empty($pending_amt)){
            foreach($pending_amt as $key=>$amt){
                $amount = $amt->amt_to_be_paid;
                $cus_amt+= $supplier_detail->assign_payment/100 * $amount;
            }
        }

        $payment_details_shows  = Payment_detail::where('user_id', '=', $user_id)->first();
        $available_balance = 0;
        $email_user2 = '';
        if(isset($payment_details_shows->account_id) && !empty($payment_details_shows->account_id) && $payment_details_shows->connect_stripe == 'connected'){
            $balance = null;
            $stripe = new StripeClient($payment_details_shows->stripe_secret_key);
            try {
                $balance = $stripe->balance->retrieve();
				
                $available_balance = $balance['instant_available'][0]->amount/100;

                $acc = $stripe->accounts->retrieve(
                      $payment_details_shows->account_id,
                      []
                    );

            } catch (Exception $e) {
                $balance['error'] = $e->getMessage();
                $available_balance = 0;
            }
            $email_user = null;
             try {
                $email_user = $stripe->accounts->retrieve(
                      $payment_details_shows->account_id,
                      []
                    );
					
               if(isset($acc['email']))
               {    
                $email_user2 = $acc['email'];
               }
            } catch (Exception $e) {
                $email_user['error'] = $e->getMessage();
                $email_user2 = '';
            }

        }

      return view('payment.payforpromotion',['pending_amt'=>$cus_amt,'available_balance'=>$available_balance,'stripe_email'=>$email_user2]);
    }
    

    public function payment_detail_stripe(Request $request)
    {

        if(isset($_POST['submit'])){
		
		    $request->validate([
                'account_id' => 'required',
                'stripe_key' => 'required',
                'stripe_secret_key' => 'required'
            ]);
            if(empty($_POST['id'])){
                if(isset($_POST ['active_status'])){
                  $status=$_POST ['active_status'];
        		  
                }else{
                   $status='off';
                }
                $flight = new Payment_detail;
                $flight->user_id = Auth::user()->id;
                $flight->active_status = $status;
                
            	$flight->payment_method = $request->payment_method; 
                $flight->account_id = $request->account_id;
                $flight->stripe_key = $request->stripe_key;
                $flight->stripe_secret_key = $request->stripe_secret_key;
            	 $flight->save();
                return redirect()->back()->with('message', 'Record Data Successfully');
            }else{
                $request->validate([
                    'account_id' => 'required',
                    'stripe_key' => 'required',
                    'stripe_secret_key' => 'required'
                ]);
                
                if(isset($_POST ['active_status'])){
                    $status=$_POST ['active_status'];


                }else{
                    $status='off';
                }
                $user_id = Auth::user()->id;
                $user = Payment_detail:: where('id',$_POST['id'] )->update([
                    'active_status' =>$status,
                    'account_id' =>$_POST ['account_id'],
                    'stripe_key' =>$_POST ['stripe_key'],
                    'stripe_secret_key' =>$_POST ['stripe_secret_key'],
                    'authorization_code' =>null
                   
                ]); 
                return redirect()->back()->with('message', 'Update Data Successfully');
            }
        } else if(isset($_POST['update'])){
            $user = Payment_detail:: where('id',$_POST['id'] )->update([
                    'connect_stripe' =>'connect',
                    'account_id' =>$_POST ['account_id'],
                    'stripe_key' =>$_POST ['stripe_key'],
                    'stripe_secret_key' =>$_POST ['stripe_secret_key'],
                    'authorization_code' =>null
                ]); 
                return redirect()->back()->with('message', 'Update Data Successfully');
        }else{
	
	        $user_id = Auth::user()->id;
            $payment_details_shows  = Payment_detail::where('user_id', '=', $user_id)->where( 'payment_method', '=','stripe')->first();

    		if(isset($payment_details_shows->account_id) && !empty($payment_details_shows->account_id)){

    			$queryData = [
                    'response_type' => 'code',
                    'client_id' => env('STRIPE_CLIENT_ID'),
                    'scope' => 'read_write',
                    'redirect_uri' => config('stripe.redirect_uri'),
                    'user_id' => $payment_details_shows->account_id
                ];

                if(isset($payment_details_shows->authorization_code) && !empty($payment_details_shows->authorization_code)){
                    $connectUri = '';
                }else{
                    $connectUri = config('stripe.authorization_uri').'?'.http_build_query($queryData);
                }

    		}else{
    			$connectUri = '';
    		}

            return view('payment.payment_detail_stripe',['payment_details_show'=> $payment_details_shows,'connectUri'=>$connectUri]);
        }

        return view('payment.payment_detail');
    }


     public function account(Request $request)
    {

        $token = $this->getToken($request->code);
        if(!empty($token['error'])) {
            $request->session()->flash('danger', $token['error']);
            return response()->redirectTo('/payment-detail');
        }
        $connectedAccountId = $token->stripe_user_id;
        
            $account = $this->getAccount($connectedAccountId);
       
	   
	   $user_id = Auth::user()->id;
	    $p_details  = Payment_detail::where('user_id', '=', $user_id)->where( 'payment_method', '=','stripe')->first();
	  
	   if(!empty($account['error'])) {
            $request->session()->flash('error', $account['error']);
           return response()->redirectTo('/payment-detail');
        }
	   if($account->id==$p_details->account_id){
		 $user_token = Payment_detail:: where('account_id',$connectedAccountId )->update([
            'authorization_code' =>$token->access_token,'connect_stripe'=>'connected'
        ]); 

        return response()->redirectTo('/payment-detail')->with('message', 'Successfully connected with your Account!');  
	   }else{
		    $user_token = Payment_detail:: where('user_id',$user_id )->update([
            'authorization_code' =>$token->access_token,'connect_stripe'=>'unauthorized'
        ]); 
		   $request->session()->flash('error', 'Account Id not matched Please fill correct Id');
            return response()->redirectTo('/payment-detail'); 
		   
	   }
        
        
        
       
    }

    private function getToken($code)
    {
        $token = null;
        try {
            $token = OAuth::token([
                'grant_type' => 'authorization_code',
                'code' => $code
            ]);
        } catch (Exception $e) {
            $token['error'] = $e->getMessage();
        }
        return $token;
    }

    private function getAccount($connectedAccountId)
    {
        $account = null;
        try {
            $account = $this->stripe->accounts->retrieve(
                $connectedAccountId,
                []
            );
        } catch (Exception $e) {
            $account['error'] = $e->getMessage();
        }
        return $account;
    }


    public function create_subscription(){
        return view('create_subscription');
    }

}
?>