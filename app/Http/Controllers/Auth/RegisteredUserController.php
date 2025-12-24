<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ad_service;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use App\Models\Business_profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Country;
use App\Models\User_services;
use App\Models\Ad_category;
use App\Models\User_categories;
use Mail;

class RegisteredUserController extends Controller
{
	 

	public function create(){
		$services = Ad_service::orderBy('created_at', 'asc')->get();
		$categories = Ad_category::orderBy('created_at', 'asc')->get();
		$countries = Country::get();
		if(Auth::check()){
		  	return redirect('/homenew');
		}else{
			return view('auth.register',['services'=>$services,'countries'=>$countries,'categories'=>$categories]);
		}
	}


	public function store(Request $request)
    {
		$check = User::where('email',$_POST['email'])->first();
        if($check){
            if($check->roles == 'sprovider'){
                $customMessages = [
                    'email.unique' => 'The email has already been taken as a partner'
                ];
            }
            if($check->roles == 'guest'){
                if(!empty($check->companyreferrel)){
                   	$customMessages = [
                    	'email.unique' => 'The email has already been taken as a company user'
                    ]; 
                }else{
                    $customMessages = [
                    	'email.unique' => 'The email has already been taken as a guest user'
                    ]; 
                }
            }
			if($check->roles == 'advocate'){
                $customMessages = [
                    'email.unique' => 'The email has already been taken as a advocate'
                ];
            }
        }else{
            $customMessages = [
                'email.unique' => 'The email has already been taken.'
            ]; 
        }


    	$customMessages = [
            // 'password.regex' => 'The password must be contain at least one uppercase letter, one number, and one special character.'
            'pass_word.regex' => 'The password must be contain at least one uppercase letter and one number.',
            'pass_word.required' => 'The password field is required.',
            'pass_word.min' => 'The password must be at least 6 characters.',
            'pass_word_confirmation.same' => 'The password confirmation and password must match.',
			'pass_word_confirmation.required' => 'The password confirmation field is required.',
			'pass_word_confirmation.min' => 'The password confirmation must be at least 6 characters.',
        ];

    	$rules = [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
			'business_name' => 'required',                       
			'postcode' => 'required',                       
            'business_address' => 'required',
 			// 'password' => 'required|min:6|regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/', 
			'pass_word' => ['required', 'min:6', 'max:100', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
			'pass_word_confirmation' => 'required|same:pass_word|min:6',
			'city' =>'required',
			'country' =>'required',
			'business_category' => 'required',
			'business_service' => 'required',
			'business_company_category' => 'required'
        ];

     	$this->validate($request, $rules, $customMessages);

		$destinationPath = 'image/user_profile/';
		$img_arr=array();
      	$img_doc="";
	
		if(!empty($img_arr)){
			$img_doc=serialize($img_arr);
		}

		$bus_services=null;
		$address = urlencode( $_POST['business_address'] .' '. $_POST['postcode'] .' '. $_POST['city'] .' '. $_POST['country'] );
		// $address = urlencode( $_POST['postcode'] );
	
      	$url     = "https://maps.googleapis.com/maps/api/geocode/json?address=$address&key=".env('GOOGLE_COMMON_API_KEY');
      	$resp    = json_decode( file_get_contents( $url ), true );
     	$lat    = $resp['results'][0]['geometry']['location']['lat'] ?? '';
      	$long   = $resp['results'][0]['geometry']['location']['lng'] ?? ''; 
		
      	$user = User::create([
            'name' => $_POST['firstname'] .' '.$_POST['lastname'],
            'email' => $_POST['email'],
            'password' => Hash::make($_POST['pass_word']),
			'firstname' => $_POST['firstname'] , 
			'lastname' => $_POST['lastname'] ,
			'business_name' => $_POST['business_name'],
			'roles' => $_POST['userrole'],
			'business_phone_number' => $_POST['business_phone_number'] ,
			'business_address' => $_POST['business_address'] ,
			'postcode'=>$_POST['postcode'],
			'latitude'=>$lat,
			'longitude'=>$long,
			'user_status' => 'Approved',
			'business_company_category' => implode(',', $request->input('business_company_category')),
			'acount_status' => 'false',
 			// 'business_address2' => $_POST['business_address_line2'] ,
			'city'=>$_POST['city'],
			'country'=>$_POST['country'],
			'website'=>$_POST['website'],
			'instagram'=>$_POST['instagram']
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
	
	   	// welcome email partner sent start ========================
	   	// $data_wel = [
		// 	'subject' => 'Welcome to Kandor, ' . $_POST['firstname'],
		// 	'email' => $_POST['email'],
		// 	'partner_firstname' => $_POST['firstname']
		// ];
		// try {
		// 	Mail::send(['html' => 'email.partner.partner_welcome_email_template'], $data_wel, function($message_wel) use ($data_wel) {
		// 		$message_wel->to($data_wel['email'])->subject($data_wel['subject']);
		//   	});
		// } catch (\Swift_RfcComplianceException $e) {
		// 	\Log::error('Welcome email RFC error: ' . $e->getMessage());
		// }
		//  catch (\Exception $e) {
		// 	\Log::error('General welcome email error: ' . $e->getMessage());
		// }
	   	// welcome email partner sent end ========================
		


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
	
	
	    
	  	// verification partner email start =======================  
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
        // verification partner email end ======================= 
        
        

		/* admin email send  */
		$emailbody1 = 'Hi, New User register. Please check in list and approved account.<div align="center" style="margin: 12px auto;"> <a href="' . url('/admin/splist') . '" target="_blank" class="v-button v-font-size" style="box-sizing: border-box;display: inline-block;text-align: center;color: #FFFFFF; background-color: #FF284B; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 14px;"><span style="display:block;padding:14px 33px;line-height:120%;"><strong><span style="line-height: 16.8px;"> click here </span></strong></span></a></div>';


		$data1 = ['subject' => 'New User Register',
			'email' => env('ADMIN_MAIL_ADDRESS'),
			'content' => $emailbody1
		]; 

       	event(new Registered($user));




		try {
			Mail::send(['html' => 'email_template'], $data1, function($message) use ($data1) {
				$message->to($data1['email'])->subject($data1['subject']);
		  });
		} catch (\Swift_RfcComplianceException $e) {
			\Log::error('email admin RFC error: ' . $e->getMessage());
		}
		 catch (\Exception $e) {
			\Log::error('General welcome email error: ' . $e->getMessage());
		}
      
       return redirect('sp_login')->with('success','We have sent you a verification email, please verify your email address. Once complete, please log in and complete your business profile.');

      //return redirect(RouteServiceProvider::HOME);
    }
}
