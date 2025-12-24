<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Business_profile;
use Mail;
use Illuminate\Http\Request;
use App\Models\User_wallet;
use App\Models\Wallet_history;
use App\Models\Ad_company;
use Stripe\OAuth;
use Stripe\Stripe;
use Stripe\StripeClient;
use App\Models\Payment_detail;
use Exception;
use Validator;

class UserController extends Controller
{
      public function index()
    {
       $users = User::orderBy('created_at', 'asc')->get();

        return view('admin.users.index',['users'=>$users]);
    }
	public function edit(User $user)
    {
		
       // $this->authorize('view',$user);
		
		/* echo "<pre>";
		print_r($user->id);
		die(); */
		
		$Business_profile = User::where('id',"=", $user->id)->first();
		/* echo "<pre>";
		print_r($Business_profile);
		die();  */
		if(isset($Business_profile->business_documention)){
		   $documention['document']=unserialize($Business_profile->business_documention);
		}else{
			$documention['document']='';
		}if(isset($Business_profile->signature)){
		$documention['signature']=$Business_profile->signature;
		}else{
			$documention['signature']='';
		}
		
       return view('admin.sp.edit',['user'=>$user,'business_profile'=>$documention]);            
    }
	public function update(Request $request, User $user)
    {
		
		
      //$this->authorize('update',$user);
        $user->where('id', $_POST['user_id'])->update([
            'user_status'=>'Wait',
			'accountverify_message'=>$_POST['description'],
        ]);
		$url=url('');
		$data = [
          'subject' => 'Account Information',
          'email' => $_POST['user_email'],
          'content' => '<p>Hello</p> 

  <p>'.$_POST['description'].'.Please <a href="'.$url.'/updateprofile/?uid='.$_POST['user_id'].'" > click here </a></p>'
        ];

    //   Mail::send('mail', $data, function($message) use ($data) {
    //       $message->to($data['email'])->subject($data['subject']);
    //     });
		 
	
      return redirect()->back()->with('message', 'update info');;
    }
	public function approve(Request $request , User $user)
    {
		
		$check_role = $user->where('id', $request->id)->first();
		
		$emailbody = '<p style="text-align: center;">Hello '.$check_role->firstname .' '.$check_role->lastname.'</p>
		<p style="text-align: center;">Your account has been successfully approved. </p>';

        if($check_role->roles == 'sprovider'){
            $user->where('id', $request->id)->update([
                'user_status'=>'Approved'
            ]);
            
            
            
           // dd($check_role->email);
        
            $data = [
              'subject' => 'Account Approved',
              'email' => $check_role->email,
              'content' => $emailbody,
            ];
    
            
            // Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
            //   $message->to($data['email'])->subject($data['subject']);
            // });
        }
        if($check_role->roles == 'guest'){
            
            $user->where('id', $request->id)->update([
                'user_status'=>'approved'
            ]);
            

           // dd($check_role->email);
        
            $data = [
              'subject' => 'Account Approved',
              'email' => $check_role->email,
              'content' => $emailbody,
            ];
    
            
            // Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
            //   $message->to($data['email'])->subject($data['subject']);
            // });
            
        }
        
        return redirect()->back();
    }
	public function reject(Request $request , User $user)
    {
		
        $user->where('id', $request->id)->update([
            'user_status'=>'Rejected'
        ]);
      return redirect()->back()->with('message', 'IT WORKS!');
    }
	public function html_email(Request $request) {
		
     
        $data = [
          'subject' => 'test',
          'email' => 'sidhuhardeep933@gmail.com',
          'content' => 'testing'
        ];

    //   Mail::send('mail', $data, function($message) use ($data) {
    //       $message->to($data['email'])->subject($data['subject']);
    //     });

        //return back()->with(['message' => 'Email successfully sent!']);
   }

   public function userwallet(Request $request)
    {
    	 	$user = User::where('id',"=", $request->id)->first();
    	 	$user_wallets = $user->user_wallets;
				$company = Ad_company::where('companyslug',$user->companyreferrel)->first();
				$wallet_history = Wallet_history::where('user_id',"=", $request->id)->get();
        
        return view('admin.sp.userWallet',['user'=>$user,'user_wallet'=>$user_wallets,'company'=>$company,'wallet_history'=>$wallet_history]);
    }

    public function userapprove(Request $request , User $user)
    {
    
    
        $user->where('id', $request->id)->update([
            'user_status'=>'approved'
        ]);
        return redirect()->back();
    }
    
    public function pay_now_partner(Request $request)
    {
        $id = $request->id;
        return view('admin.dummy_partners.paynow',['id'=>$id]);
    }

    public function pay_now_manual(Request $request)
    {
        $id = $request->id;
        return view('admin.sp.paynow',['id'=>$id]);
    }

    public function pay_now_amt(Request $request)
    {
        request()->validate([
            'amount' => 'required',
        ]);

        $partner = User::where('id',"=", $request->id)->first();
        $supplier_account  = Payment_detail::where('user_id',$request->id)->first();
        $transfer = null;

        $cus_amt =$request->amount;
        $manual_pay_desc =$request->manual_pay_desc;

        if(!empty($supplier_account)){
           Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            try {
                $transfer = \Stripe\Transfer::create([
                    'amount' => $cus_amt * 100,
                    'currency' => 'gbp',
                    'destination' => $supplier_account->account_id,
                    'description' => $manual_pay_desc,
                    'transfer_group' => 'ORDER_95',
                ]);

                $user_id = $request->id;
                $amount = $cus_amt;
                $description = $manual_pay_desc;
                $data=array('user_id'=>$user_id,"amount"=>$amount,"description"=>$description);
                \DB::table('manual_payment')->insert($data);


                return back()->with('success','Amount paid successfully!');
            } catch (Exception $e) {
                $transfer['error'] = $e->getMessage();
                return back()->with('error',$e->getMessage());
            }

        }else{
            return back()->with('error','Please add account');
        }
        
    }
}