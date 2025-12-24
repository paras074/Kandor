<?php

namespace App\Http\Controllers\Admin;
use App\Services\GoogleCalendarApi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Business_profile;
use App\Models\Ad_service;
use Validator;
use Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Admin;
use App\Models\Google_credentials;
use App\Models\Country;
use App\Models\User_services;
use App\Models\Booking_table;
use DB;
use Carbon\Carbon;
use App\Models\Ad_category;
use App\Models\User_categories;
use App\Models\Dummy_users;
use App\Models\Partner_review;
use App\Models\User_wallet_history;


class HomeController extends Controller
{
    public function index()
    {
    	$partners = User::where('roles', 'sprovider')->where('user_status', 'Approved')->where('acount_status', 'true')->orderBy('id', 'desc')->paginate(5);

    	$totalpartners = User::where('roles', 'sprovider')->where('user_status', 'Approved')->where('acount_status', 'true')->orderBy('id', 'desc')->get();

    	$users = User::where('roles', 'guest')->where('user_status', 'approved')->where('companyreferrel','!=', NULL)->orderBy('id', 'desc')->paginate(5);

    	$totalusers = User::where('roles', 'guest')->where('user_status', 'approved')->where('companyreferrel','!=', NULL)->orderBy('id', 'desc')->get();

    	$payments=array();

    	$paylistview = Booking_table::orderBy('id', 'desc')->get();
    	// $activity = Booking_table::select(DB::raw("count(*) as booking_per_month, date_format(created_at, '%Y-%m') as 'year_month'"))
        // ->groupBy('year_month') 
        // ->get();


      $startOfYear = Carbon::now()->startOfYear()->format('Y-m-d');
      $endOfYear = Carbon::now()->endOfYear()->format('Y-m-d');

      // $activity = Booking_table::select('id', 'created_at')->get()->groupBy(function($date) {
      //    return Carbon::parse($date->created_at)->format('M'); // grouping by months
      // });

      $activity = Booking_table::select('id', 'booking_date')
         ->whereBetween('booking_date', [$startOfYear, $endOfYear])
         ->get()
         ->groupBy(function($date) {
            return Carbon::parse($date->booking_date)->format('M'); // Grouping by month name
         });

		$usermcount = [];
		$userArr = [];

		foreach ($activity as $key => $value) {
         $usermcount[$key] = count($value);
		}
	
		$x_vals = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
		foreach ($x_vals as $key=>$month) {
			if(!empty($usermcount[$month])){
            $userArr[$month] = $usermcount[$month];    
         }else{
            $userArr[$month] = 0;    
         }
		}
	
      return view('admin.dashboard',['partners'=>$partners,'users'=>$users,'totalpartners'=>$totalpartners,'totalusers'=>$totalusers,'paylistview'=>$userArr]);

    }
    
    public function adminaddreview()
    {
		$all_partners = User::where('roles', 'sprovider')
			->where('user_status', 'Approved')
			->where('acount_status', 'true')
			->whereNotNull('business_profiles.id')
			->orderBy('users.id', 'desc')
			->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
			->get(['users.*']);
        return view('/admin/adminaddreview', ['all_partners'=>$all_partners]);
    }

	public function adminaddreview_save(Request $request)
    {
		Partner_review::create([
			'partner_id' => $_POST['partner_id'],
			'rating' => $_POST['rating'],
			'comment' => $_POST['comment'], 
			'customer_name' => $_POST['customer_name']
		]); 
		return redirect()->route('admin.give_review')->with('success','Review Successfully Added.');
    }




	public function addsp__old(request $request){
	  	if(isset($_POST['submit'])){
		    $input = $request->all();
		    
		    $customMessages = [
                'password.regex' => 'The password must be contain at least one uppercase letter and one number.'
            ];
            
		  	$validator = Validator::make($input, [
			    'email' => ['required', 'string', 'email', 'max:255', 'unique:users'], 
			 //   'password' => 'required|min:6', 
			    'password' => ['required', 'min:6', 'max:100', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
			    'confirm_password' => 'required|same:password|min:6',                    
			    'postcode' => 'required',
			    'business_address' => 'required',
			    'city' =>'required',
				'country' =>'required',                          
				'business_category' => 'required'
			], $customMessages); 

 			if ($validator->passes()==false) {
         		return redirect()->back()
                        ->withErrors($validator)
                        ->withInput();  
        	} 
		
			$destinationPath = 'image/user_profile/';
			$img_arr=array();
			$business_documentation_1="";
			$business_documentation_2="";
	        $img_doc="";
		
			$bus_services=null;
			
			$address = urlencode( $_POST['business_address'] );
	       	$url     = "https://maps.googleapis.com/maps/api/geocode/json?address=$address&key=".env('GOOGLE_COMMON_API_KEY');
	       	$resp    = json_decode( file_get_contents( $url ), true );

	      	$lat    = $resp['results'][0]['geometry']['location']['lat'] ?? '';
	      	$long   = $resp['results'][0]['geometry']['location']['lng'] ?? ''; 
		
		 	$user = User::create([
	            'name' => $_POST['firstname'] .' '.$_POST['lastname'],
	            'email' => $_POST['email'],
	            'password' => Hash::make($_POST['password']),
				'firstname' => $_POST['firstname'] , 
				'lastname' => $_POST['lastname'] ,
				'business_name' => $_POST['business_name'] ,
				'business_phone_number' => $_POST['business_phone_number'] ,
				'business_address' => $_POST['business_address'] ,
				'postcode'=>$_POST['postcode'],
				'latitude'=>$lat,
				'longitude'=>$long,
				'created_by_suparad' => 1 ,
				 'roles' => 'sprovider',
				 'user_status' => 'Approved',
				 'acount_status' => 'false',
				//  'business_address2' => $_POST['business_address_line2'] ,
				'city'=>$_POST['city'],
				'country'=>$_POST['country'],
				'website'=>$_POST['website'],
				'instagram'=>$_POST['instagram'],
            'business_company_category' => implode(',', $request->input('business_company_category')),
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


           // verification partner email start =======================  
            // $partner_link = 'https://bocoflex.com/verifyaccount?uid='.$user->id.'&email='.$_POST['email'];
            $partner_link = url('verifyaccount?uid='.$user->id.'&email='.$_POST['email']);
            $data_verify = [
               'subject' => 'Verify Your Account and Start Selling!',
               'email' => $_POST['email'],
               'partner_firstname' => $_POST['firstname'],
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

         // verification partner email end ======================= 


		}
	  
	 	$services = Ad_service::orderBy('created_at', 'asc')->get();
	 	$categories = Ad_category::orderBy('created_at', 'asc')->get();
	 	$countries = Country::get();
		return view('admin.addsp__old',['services'=>$services,'countries'=>$countries,'categories'=>$categories])->with('success','Partner Successfully registerd.');
	}



   public function addsp(request $request){

      $services = Ad_service::orderBy('created_at', 'asc')->get();
	 	$categories = Ad_category::orderBy('created_at', 'asc')->get();
	 	$countries = Country::get();

      return view('admin.addsp', ['services'=>$services,'countries'=>$countries,'categories'=>$categories]);
   }





   	public function adminTest()
    {
        // if(\Auth::guard('admin')->user()->hasRole('admin')){
        //     dd('only admin allowed');
        // }
        
        if(\Gate::forUser(\Auth::guard('admin')->user())->allows('admin')){
            dd('only admin allowed');
        }
        abort(403);
    }

    public function editorTest()
    {
        if(\Auth::guard('admin')->user()->hasRole('editor')){
            dd('only editor allowed');
        }
        abort(403);
    }

	public function googleconnect(Request $request)
    {
    	if(isset($_POST['submit'])){
    		$request->validate([
                'client_id' => 'required',
                'client_secret' => 'required'
            ]);
            if(empty($_POST['id'])){
            	$google_data = new Google_credentials;
                $google_data->client_id = $request->client_id;
                $google_data->client_secret = $request->client_secret;
            	 $google_data->save();
                return redirect()->back()->with('message', 'Record Added Successfully');

            }else{
            	 $user = Google_credentials:: where('id',$_POST['id'] )->update([
                    'client_id' =>$_POST ['client_id'],
                    'client_secret' =>$_POST ['client_secret'],
                   
                ]); 
                return redirect()->back()->with('message', 'Update Data Successfully');

            }

    	}else{
    		$google_details_shows  = Google_credentials::first();

    		$admin = Admin::first();
    		if(!empty($google_details_shows)){
    			$client_id = $google_details_shows->client_id;
    			$client = str_replace(' ', '', $client_id);
    			if(isset($admin->calender_auth) && !empty($admin->calender_auth)){
                    $connectUri = '';
	            }else{
	            	 
	                $connectUri = 'https://accounts.google.com/o/oauth2/auth?scope=' . urlencode(env('GOOGLE_OAUTH_SCOPE')) . '&redirect_uri=' . env('GOOGLE_REDIRECT_URI') . '&response_type=code&client_id=' . $client . '&access_type=online';
	            }	
    		}else{
    			$connectUri = '';
    		}
    		
			return view('admin.google_connect',['google_details_shows'=> $google_details_shows,'connectUri'=>$connectUri]);
    	}

		return view('admin.google_connect');

		//return redirect($googleOauthURL);
	}

	public function google_disconnect(Request $request)
    {	
    	$admin_id = Admin::first();
		$admin = Admin:: where('id',$admin_id->id )->update([
                    'calender_auth' =>'',
                   
                ]);
		return redirect()->back()->with('message', 'Disconnected Successfully');
	}

	public function googleaccount(Request $request)
    {
    	if(!session_id()) session_start(); 
    	$statusMsg = ''; 
		$status = 'danger'; 
		
		if(isset($_GET['code'])){
			$admin_id = Admin::first();

			$admin = Admin:: where('id',$admin_id->id )->update([
                    'calender_auth' =>$_GET['code'],
                   
                ]);
           return response()->redirectTo('/admin/googleconnect')->with('message', 'Successfully connected with your Account!');
        }else{
			return response()->redirectTo('/')->with('message', 'Successfully connected with your Account!');
		}
    }
    
    
    
    
    public function adddummypartners(){
	 	$services = Ad_service::orderBy('created_at', 'asc')->get();
	 	$categories = Ad_category::orderBy('created_at', 'asc')->get();
	 	$countries = Country::get();
		return view('admin.dummy_partners.add-dummy-partner',['services'=>$services,'countries'=>$countries,'categories'=>$categories]);
	}
	
	public function savedummypartners(request $request){
	  	if(isset($_POST['submit'])){
		   $user = Dummy_users::create([
				'firstname' => $_POST['firstname'], 
				'lastname' => $_POST['lastname'],
	            'email' => $_POST['email'],
				'business_phone_number' => $_POST['business_phone_number'],
				'business_name' => $_POST['business_name'],
	            'password' => Hash::make($_POST['password']),
				'postcode'=>$_POST['postcode'],
				'business_address' => $_POST['business_address'],
				'business_address2' => $_POST['business_address_line2'],
				'city'=>$_POST['city'],
				'country'=>$_POST['country'],
				'website'=>$_POST['website'],
				'instagram'=>$_POST['instagram'],
				'business_category' => implode(',', $_POST['business_category']),
                'business_service' => implode(',', $_POST['business_service'])
			]);
		}

		return redirect()->route('admin.dummypartnerlist')->with('success','Dummy Partner Successfully registerd.');
	}
    
	//report_view

	public function report_view(request $request){
		$id = $request->id;
		return view('admin.pdf.report_view',['id'=>$id]);
	}


	public function report_data_admin(request $request){
      $user__id = $request->user__id; 
      $startDate = $request->startDate; 
      $endDate = $request->endDate; 

		if($user__id && $startDate && $endDate){
			$user_data = User::where('id', $user__id)->first();
			// $data_count = User_wallet_history::selectRaw('SUM(amt_to_be_paid) as price_total, COUNT(user_wallet_history.id) as total_orders, users.assign_payment as assignpayment')
			// ->join('users', 'user_wallet_history.supplier_id', '=', 'users.id')
			// ->whereDate('user_wallet_history.created_at', '>=', $startDate)
			// ->whereDate('user_wallet_history.created_at', '<=', $endDate)
			// ->where('user_wallet_history.status', 'completed')
			// ->where('supplier_id', $user__id)
			// ->groupBy('users.assign_payment')
			// ->get();

         $data_count = User_wallet_history::selectRaw('SUM(partner_amount) as price_total,SUM(shipping_cost) as shipping_total, COUNT(user_wallet_history.id) as total_orders, users.assign_payment as assignpayment')
			->join('users', 'user_wallet_history.supplier_id', '=', 'users.id')
			->whereDate('user_wallet_history.created_at', '>=', $startDate)
			->whereDate('user_wallet_history.created_at', '<=', $endDate)
			->where('user_wallet_history.status', 'completed')
			->where('supplier_id', $user__id)
			->groupBy('users.assign_payment')
			->get();

         $order_users_list = Booking_table::select('booking_table.*' , 'users.name as partner_user_name', 'users.email as partner_user_email', 'customers.name as user_name', 'customers.email as user_email')
         ->join('users', 'booking_table.profile_id', '=', 'users.id')
         ->join('users as customers', 'booking_table.user_id', '=', 'customers.id')
			->whereDate('booking_table.created_at', '>=', $startDate)
			->whereDate('booking_table.created_at', '<=', $endDate)
         ->where('booking_table.payment_status', 'completed')
			->where('booking_table.profile_id', $user__id)
			->get();


			$order_users_list_count = Booking_table::select('booking_table.service_name', 'booking_table.price','booking_table.payment_status', DB::raw('COUNT(booking_table.service_name) AS count'))
			->whereDate('booking_table.created_at', '>=', $startDate)
			->whereDate('booking_table.created_at', '<=', $endDate)
			->where('booking_table.profile_id', $user__id)
         ->where('booking_table.payment_status', 'completed')
			->groupBy('booking_table.service_name')
			->get();

         $reviews = Partner_review::select('partner_reviews.*', 'booking_table.service_name', 'users.name as customer_name')
         ->join('users', 'partner_reviews.user_id', '=', 'users.id')
         ->join('booking_table', function($join) {
            $join->on('partner_reviews.partner_id', '=', 'booking_table.profile_id')
               ->on('partner_reviews.booking_id', '=', 'booking_table.id');
         })
         ->whereDate('partner_reviews.created_at', '>=', $startDate)
         ->whereDate('partner_reviews.created_at', '<=', $endDate)
         ->where('partner_reviews.partner_id', $user__id)
         ->orderBy('partner_reviews.rating', 'DESC')
         ->groupBy('partner_reviews.id')
         ->limit(3)
         ->get(); 

			
			$reviews_count = DB::table(DB::raw('(SELECT 1 AS rating
			UNION SELECT 2
			UNION SELECT 3
			UNION SELECT 4
			UNION SELECT 5) AS sequence'))
			->leftJoin('partner_reviews', function ($join) use ($user__id, $startDate, $endDate) {
			$join->on('sequence.rating', '=', 'partner_reviews.rating')
			->where('partner_reviews.partner_id', '=', $user__id)
			->whereDate('partner_reviews.created_at', '>=', $startDate)
			->whereDate('partner_reviews.created_at', '<=', $endDate);
			})
			->select('sequence.rating', DB::raw('COALESCE(COUNT(partner_reviews.rating), 0) AS count'))
			->groupBy('sequence.rating')
			->orderBy('sequence.rating', 'DESC')
			->get();
		
			
			if(isset($data_count[0]['price_total']) && isset($data_count[0])){
			}else{
				echo "<div class='no-data-found'> <span> No data found ! </span> </div>";
				return;
			}

			$price_total   = $data_count[0]->price_total ?? 0;
			$shipping_total   = $data_count[0]->shipping_total ?? 0;
         $price_total = $price_total + $shipping_total;

			$assignpayment = $data_count[0]->assignpayment ?? 0;
			// if(isset($price_total)){
			// 	$price_total = $price_total * ($assignpayment/100);
			// }
			$total_orders  = $data_count[0]->total_orders ?? 0;
			?> 		
	
         <div class="col-xxl-12">
            <div class="row g-gs">
               <div class="col-lg-12 col-xxl-12">
                  <div style="text-align: center;" class="mt-2 mb-2">
                     <p>Report</p>
                  </div>
                  <h3 class="nk-block-title page-title mt-2 mb-2" style="text-align: center;"> 
                     <span class="one-span"><?= date_format(date_create($startDate),"d F Y"); ?></span> - 
                     <span class="two-span"><?= date_format(date_create($endDate),"d F Y"); ?></span> 
                  </h3>
               </div>
            </div>
         </div>
         <div class="nk-block">
            <div class="remove">
               <div class="col-xxl-12">
                  <div class="row g-gs">
                     <div class="col-lg-12 col-xxl-12">
                        <fieldset class="inputTextWrap cstm-field-set  mt-3">
                           <legend class="cstm-legrnd">
                              <span><?= $user_data->business_name ?></span>
                           </legend>
                           <div class="col-md-6 col-xxl-6">
                              <div class="card card-full cstm-card">
                                 <div class="card-inner-group">
                                    <div class="card-inner card-inner-md">
                                       <div class="user-card">
                                          <div class="user-info" style="margin-left:0px;">
                                             <span class="amount-text">£<?= $price_total ?></span>
                                             <span style="display:none" class="sub-text"><span class="number-txt">+ 36.5%</span> since January</span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="card-inner cstm-inner">
                                       <div class="card-title-group">
                                          <div class="card-title">
                                             <h6 class="title">Revenue</h6>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-6 col-xxl-6">
                              <div class="card card-full cstm-card">
                                 <div class="card-inner-group">
                                    <div class="card-inner card-inner-md">
                                       <div class="user-card">
                                          <div class="user-info" style="margin-left:0px;">
                                             <span class="amount-text"><?= $total_orders ?></span>
                                             <span style="display:none" class="sub-text"><span class="number-txt">+ 71.6%</span> since January</span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="card-inner cstm-inner">
                                       <div class="card-title-group">
                                          <div class="card-title">
                                             <h6 class="title">Total Orders</h6>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- <div class="col-md-4 col-xxl-4">
                              <div class="card card-full cstm-card">
                                 <div class="card-inner-group">
                                    <div class="card-inner card-inner-md">
                                       <div class="user-card">
                                          <div class="user-info" style="margin-left:0px;">
                                             <span class="amount-text"><?php // echo $assignpayment ?>%</span>
                                             <span style="display:none" class="sub-text"><span class="number-txt">+ 71.6%</span> since January</span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="card-inner cstm-inner">
                                       <div class="card-title-group">
                                          <div class="card-title">
                                             <h6 class="title">Assign Payment</h6>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div> -->
                        </fieldset>
                     </div>
                  </div>
               </div>
               <div class="col-xxl-12">
                  <div class="row g-gs">
                     <div class="col-lg-12 col-xxl-12">
                        <h3 class="nk-block-title page-title last-title mt-4 mb-4">Order Summary</h3>
                     </div>
                  </div>
               </div>
               <div class="service_booking_sct_pdf">
                  <div class="card-bordered custm_radius_spr">
                     <div class="table-responsive">
                        <table class="min-w-full border-collapse min-w-full" id="datatable">
                           <thead class="table-header-group">
                              <tr class="t_head_row">
                                 <th class="p-2 border t-head bg-blue-600 text-white">S.No</th>
                                 <th class="p-2 border t-head bg-blue-600 text-white">User Name</th>
                                 <th class="p-2 border t-head bg-blue-600 text-white">User Email</th>
                                 <th class="p-2 border t-head bg-blue-600 text-white">Order Description</th>
                                 <th class="p-2 border t-head bg-blue-600 text-white">Order Cost</th>
                                 <th class="p-2 border t-head bg-blue-600 text-white">Order Take Home</th>
                              </tr>
                           </thead>
                           <tbody class="md:table-row-group">
                              <?php
                                 if(isset($order_users_list) && count($order_users_list) > 0){
                                    foreach ($order_users_list as $key => $value) { ?>
                              <tr class="t_body_row">
                                 <td class="p-1 border t_body_cstm">
                                    <?php // echo $key+1 ?>
                                    ORD-<?= $value->order_id ?>
                                 </td>
                                 <td class="p-1 border t_body_cstm"><b><?= $value->user_name ?></b></td>
                                 <td class="p-1 border t_body_cstm"> <?= $value->user_email ?></td>
                                 <td class="p-1 border t_body_cstm"><b><?= $value->service_name ?></b></td>
                                 <td class="p-1 border t_body_cstm">£<?= $value->price ?></td>
                                 <td class="p-1 border t_body_cstm" style="background: #ECBD46;">
                                    <b>
                                       <?php
                                          $cus_amt = $value->bookingtable->partner_amount != '' ? $value->bookingtable->partner_amount : '--';
                                          $shipping_cost = $value->bookingtable->shipping_cost != '' ? $value->bookingtable->shipping_cost : '';
                                       ?>
                                       <!-- £<?php //echo $value->price * ($assignpayment/100); ?> -->
                                       £<?= $cus_amt ?> <?php if($shipping_cost != '') : ?> + £<?= $shipping_cost ?> <?php endif; ?>
                                    </b>
                                 </td>
                              </tr>
                              <?php } } ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
               <?php 
                  $total_ratings = 0;
                  $total_count = 0;
                  $average_rating = 0;
                  foreach ($reviews_count as $key1 => $value1) {
                     $total_ratings += $value1->rating * $value1->count;
                     $total_count += $value1->count;
                     if ($total_count > 0) {
                        $average_rating = $total_ratings / $total_count;
                        $average_rating = round($average_rating, 1);
                     }else{$average_rating = 0; }		
                  }
                  ?>
               <div class="col-xxl-12" style="display: none;">
                  <div class="col-lg-12 col-xxl-12">
                     <h3 class="nk-block-title page-title last-title mt-4 mb-4">Ratings Breakdown</h3>
                  </div>
               </div>
               <div class="row mt-4 mb-4" style="display:none;">
                  <div class="col-md-6 col-xxl-6 leftside">
                     <div class="card ratings new-side">
                        <div class="card-inner-group">
                           <div class="card-inner card-inner-md">
                              <div class="ratings-card cstm-rate-card">
                                 <span class="rate-text"><?= $average_rating ?></span>
                                 <span class="rate-text-next">/5</span>
                              </div>
                              <div class="ratings-card  cstm-rate-card">
                              <i data-star="<?= $average_rating ?>"></i>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-xxl-6">
                  <?php 
                  $jkey = 5;
                  foreach ($reviews_count as $key12 => $value2) { ?>
                     <div class="card reservation">
                        <div class="card-inner-group">
                           <div class="card-inner card-inner-md">
                              <div class="user-card">
                                 <div class="star-txt">
                                    <span class="lead-text"><?= $jkey ?></span>
                                    <div class="svg-icon">
                                       <svg width="15" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M4.2075 21L5.995 13.2355L0 8.01316L7.92 7.32237L11 0L14.08 7.32237L22 8.01316L16.005 13.2355L17.7925 21L11 16.8829L4.2075 21Z" fill="#F7B712"></path>
                                       </svg>
                                    </div>
                                 </div>
                                 <div class="slided">
                                    <div style="width: <?= $total_count != 0 ? ($value2->count/$total_count) * 100 : 0 ?>%;border-radius: 30px;height: 8px;background: #F6B712;">
                                    </div>
                                 </div>
                                 <div class="rev-txt">
                                    <span class="lead-text"><?= $total_count != 0 ? ($value2->count/$total_count) * 100 : 0 ?>%</span>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <?php $jkey = $jkey-1;
                  } ?>
                  </div>
               </div>
               <div class="col-xxl-12">
                  <div class="row g-gs">
                     <div class="col-lg-12 col-xxl-12">
                        <h3 class="nk-block-title page-title last-title mt-4 mb-4">Popular Services</h3>
                     </div>
                  </div>
               </div>
               <div class="service_booking_sct_pdf">
                  <div class="card-bordered custm_radius_spr">
                     <div class="table-responsive">
                        <table class="min-w-full border-collapse  min-w-full" id="datatable">
                           <thead class="table-header-group">
                              <tr class="t_head_row">
                                 <th class="p-2 border t-head bg-yellow text-white">S.No</th>
                                 <th class="p-2 border t-head bg-yellow text-white">Service Name</th>
                                 <th class="p-2 border t-head bg-yellow text-white">Price (£)</th>
                                 <th class="p-2 border t-head bg-yellow text-white">Total Sales</th>
                              </tr>
                           </thead>
                           <tbody class="md:table-row-group">
                              <?php
                                 if(isset($order_users_list_count) && count($order_users_list_count) > 0){
                                    foreach ($order_users_list_count as $key7 => $value7) { ?>
                              <tr class="t_body_row">
                                 <td class="p-2 border t_body_cstm pdf_t"><b></b><?= $key7+1 ?></td>
                                 <td class="p-2 border t_body_cstm pdf_t" ><b><?= $value7->service_name ?></b></td>
                                 <td class="p-2 border t_body_cstm pdf_t"><b><?= $value7->price ?> GBP</b></td>
                                 <td class="p-2 border t_body_cstm pdf_t"><b><?= $value7->count ?></b></td>
                              </tr>
                              <?php } } ?>
                              <tr>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
               <div class="col-xxl-12" style="display:none;">
                  <div class="row g-gs">
                     <div class="col-lg-12 col-xxl-12">
                        <h3 class="nk-block-title page-title last-title mt-4 mb-4">Top Rated Reviews</h3>
                     </div>
                  </div>
               </div>
               <div class="col-md-8 col-sm-12 service_booking_sct_top_pdf" style="display:none;">
                  <div class="service_booking_sct_pdf">
                     <div class="card-bordered custm_radius_spr">
                        <div class="table-responsive">
                           <table class="min-w-full border-collapse  min-w-full" id="datatable">
                              <thead class="table-header-group">
                                 <tr class="t_head_row">
                                    <th class="p-2 border t-head bg-blue-600 text-white">Rating</th>
                                    <th class="p-2 border t-head bg-blue-600 text-white">Customer Name</th>
                                    <th class="p-2 border t-head bg-blue-600 text-white">Service Name</th>
                                 </tr>
                              </thead>
                              <tbody class="md:table-row-group">

                              <?php if(count($reviews) > 0): ?>	

                                 <?php foreach ($reviews as $key6 => $value6) { ?>
                                    <tr class="t_body_row">
                                       <td class="p-2 border t_body_cstm pdf_t">
                                          <b></b>
                                          <i data-star="<?= $value6->rating ?>"></i>
                                       
                                       </td>
                                       <td class="p-2 border t_body_cstm pdf_t"><b><?= $value6->customer_name ?></b></td>
                                       <td class="p-2 border t_body_cstm pdf_t"><b><?= $value6->service_name ?></b></td>
                                    </tr>
                                 <?php } ?>

                              <?php else: ?>
                           
                                 <tr class="t_body_row"><td colspan = 3> Reviews Not Found!</td></tr>
                                 
                              <?php endif; ?>		
                                 
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-xxl-12">
                  <div class="row mb-4 mt-5">
                     <div class="col-md-7 col-xxl-7 col-sm-12">
                     </div>
                     <div class="col-md-5 col-xxl-5 col-sm-12">
                        <div class="card ratings">
                           <div class="card-inner-group">
                              <div class="card-inner card-inner-md">
                                 <div class="ratings-card">
                                    <p class="paragraph-text" style="margin-bottom: 10px;font-size: 14px;">
                                       For any additional questions about your Monthly Report please reach out via:
                                    </p>
                                    <p class="paragraph-text">
                                       <a class="cstm_bts_edit" href="#">
                                       <em class="icon ni ni-mobile" style="font-size: 20px;"></em> 
                                       <span style="font-size: 16px;">+442039665819</span></a>
                                    </p>
                                    <p class="paragraph-text">
                                       <a class="cstm_bts_edit" href="#">
                                       <i class="fas fa-envelope cstm-en" aria-hidden="true"></i>
                                       <span style="font-size: 16px;">hello@k.works</span></a>
                                    </p>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
	  <?php }
	}


   public function summary_report_view(request $request){
		$id = $request->id;
		return view('admin.pdf.summary_report_view',['id'=>$id]);
	}


	public function summary_report_data_admin(request $request){
      $user__id = $request->user__id; 
		if($user__id){
			$user_data = User::where('id', $user__id)->first();
         $order_users_list = Booking_table::select(
            'booking_table.*' , 
            'users.name as partner_user_name', 
            'users.email as partner_user_email', 
            'customers.name as user_name', 
            'customers.email as user_email', 
            'user_wallet_history.is_cancelled', 
            \DB::raw('MONTH(booking_table.booking_date) as month'),
            \DB::raw('YEAR(booking_table.booking_date) as year')
         )
         ->join('user_wallet_history', 'user_wallet_history.id', '=', 'booking_table.order_id')
         ->join('users', 'booking_table.profile_id', '=', 'users.id')
         ->join('users as customers', 'booking_table.user_id', '=', 'customers.id')
         // ->where('booking_table.payment_status', 'completed')
			->where('booking_table.profile_id', $user__id)
         ->orderBy('booking_table.booking_date')
			->get();
         
         $completed_count = 0;
         foreach ($order_users_list as $order) {
            if ($order['payment_status'] === 'completed') {
                $completed_count++;
            }
         }
         $pending_count = 0;
         foreach ($order_users_list as $order) {
            if ($order['payment_status'] === 'in-progress') {
                $pending_count++;
            }
         }
         $cancelled_count = 0;
         foreach ($order_users_list as $order) {
            if ($order['is_cancelled'] == '1') {
                $cancelled_count++;
            }
         }
         $total_order = count($order_users_list); // total order
         $completed_order = $completed_count; // completed order 
         $pending_order = $pending_count; // completed order 
         $cancelled_order = $cancelled_count; // cancelled order 
			?> 
         <?php if($total_order > 0): ?>
            <div class="col-xxl-12">
               <div class="row g-gs">
                  <div class="col-lg-12 col-xxl-12">
                     <h3 class="nk-block-title page-title mt-2 mb-2" style="text-align: center;"> 
                        <span class="one-span">Report</span>
                     </h3>
                  </div>
               </div>
            </div>
            <div class="nk-block">
               <div class="remove">
                  <div class="col-xxl-12">
                     <div class="row g-gs">
                        <div class="col-lg-12 col-xxl-12">
                           <fieldset class="inputTextWrap cstm-field-set  mt-3">
                              <legend class="cstm-legrnd">
                                 <span><?= $user_data->business_name ?></span>
                              </legend>
                              <div class="col-md-4 col-xxl-4">
                                 <div class="card card-full cstm-card">
                                    <div class="card-inner-group">
                                       <div class="card-inner card-inner-md">
                                          <div class="user-card">
                                             <div class="user-info" style="margin-left:0px;">
                                                <span class="amount-text"><?= $total_order ?></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="card-inner cstm-inner">
                                          <div class="card-title-group">
                                             <div class="card-title">
                                                <h6 class="title">Total Order</h6>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-4 col-xxl-4">
                                 <div class="card card-full cstm-card">
                                    <div class="card-inner-group">
                                       <div class="card-inner card-inner-md">
                                          <div class="user-card">
                                             <div class="user-info" style="margin-left:0px;">
                                                <span class="amount-text"><?= $completed_order ?></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="card-inner cstm-inner">
                                          <div class="card-title-group">
                                             <div class="card-title">
                                                <h6 class="title">Completed Orders</h6>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-4 col-xxl-4">
                                 <div class="card card-full cstm-card">
                                    <div class="card-inner-group">
                                       <div class="card-inner card-inner-md">
                                          <div class="user-card">
                                             <div class="user-info" style="margin-left:0px;">
                                                <span class="amount-text"><?= $cancelled_order ?></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="card-inner cstm-inner">
                                          <div class="card-title-group">
                                             <div class="card-title">
                                                <h6 class="title">Cancelled Orders</h6>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </fieldset>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-12">
                     <div class="row g-gs">
                        <div class="col-lg-12 col-xxl-12">
                           <h3 class="nk-block-title page-title last-title mt-4 mb-4">Order Summary</h3>
                        </div>
                     </div>
                  </div>
                  <div class="service_booking_sct_pdf">
                     <div class="card-bordered custm_radius_spr">
                        <div class="table-responsive">
                           <?php
                              $grouped_orders = [];
                              foreach ($order_users_list as $order) {
                                 $key = $order->year . '-' . $order->month;
                                 if (!isset($grouped_orders[$key])) {
                                    $grouped_orders[$key] = [];
                                 }
                                 $grouped_orders[$key][] = $order;
                              }
                           ?>
                           <table class="min-w-full border-collapse min-w-full" id="datatable">
                              <thead class="table-header-group">
                                 <tr class="t_head_row">
                                    <th class="p-2 border t-head  bg-yellow text-white">S.No</th>
                                    <th class="p-2 border t-head  bg-yellow text-white">User Detail</th>
                                    <th class="p-2 border t-head  bg-yellow text-white">Service / Product</th>
                                    <th class="p-2 border t-head  bg-yellow text-white">Date</th>
                                    <th class="p-2 border t-head  bg-yellow text-white">Order Cost</th>
                                    <th class="p-2 border t-head  bg-yellow text-white">Partner Cost</th>
                                 </tr>
                              </thead>
                              <tbody class="md:table-row-group">
                                 <?php foreach ($grouped_orders as $month_year => $orders): ?>
                                    <tr class="month-header">
                                       <td colspan="6" class="p-1 border t_body_cstm text-center" style="background: #ffefc6;"><strong><?= date("F Y", strtotime($month_year . '-01')) ?></strong></td>
                                    </tr>
                                    <?php
                                       if(isset($orders) && count($orders) > 0){
                                          foreach ($orders as $key => $value) { 
                                             $amount = $value->bookingtable->amt_to_be_paid;
                                             $cus_amt = $value->bookingtable->partner_amount != '' ? $value->bookingtable->partner_amount : '--';
                                             $shipping_cost = $value->bookingtable->shipping_cost != '' ? $value->bookingtable->shipping_cost : '';
                                             $partner_id = $value->profile_id;
                                             $partner_detail  = User::where('id', $partner_id)->first();
                                          ?>
                                             <tr class="t_body_row">
                                                <td class="p-1 border t_body_cstm">ORD-<?= $value->order_id ?></td> 
                                                <td class="p-1 border t_body_cstm"><b><?= $value->user_name ?></b><br><?= $value->user_email ?></td>
                                                <td class="p-1 border t_body_cstm"><b><?= $value->service_name ?></b></td>
                                                <td class="p-1 border t_body_cstm"><b><?= date("d M, Y" , strtotime($value->booking_date)) ?></b></td>
                                                <?php if($value->bookingtable->is_cancelled == 1) : ?>
                                                   <td class="p-1 border t_body_cstm"><span style="background: #bb2124;color: #fff;border-radius: 23px;padding: 8px;width:140px;display:inline-block;">£<?= $value->price ?> Cancelled</span></td>
                                                   <?php if($value->bookingtable->partner_amount != '') : ?>
                                                      <td class="p-1 border t_body_cstm"><span style="background: #bb2124;color: #fff;border-radius: 23px;padding: 8px;width:140px;display:inline-block;"><del>£<?= $cus_amt ?></del> Cancelled</span></td>
                                                   <?php else : ?>
                                                      --
                                                   <?php endif; ?>  
                                                <?php else: ?>
                                                   <td class="p-1 border t_body_cstm">£<?= $value->price ?></td>
                                                   <td class="p-1 border t_body_cstm">
                                                         <?php if($value->bookingtable->partner_amount != '') : ?>
                                                            <span style="<?php if ($value->payment_status == 'completed') { ?>background: #5f8670;color: #fff;border-radius: 23px;padding: 8px; width:140px;display:inline-block;<?php } else  { ?>background: #FAD200;color: #fff;width:140px; display:inline-block;border-radius: 23px; padding: 8px;
                                                               <?php } ?>">£<?= $cus_amt ?> <?php if($shipping_cost != '') : ?> + £<?= $shipping_cost ?> <?php endif; ?> <?= $value->payment_status == 'completed' ? 'Completed' : 'Pending' ?>
                                                            </span>
                                                         <?php else : ?>
                                                            --
                                                         <?php endif; ?> 
                                                      </td>
                                                <?php endif; ?>
                                             </tr>
                                    <?php } } ?>
                                 <?php endforeach; ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         <?php else: ?>
            <style>.download-pdf-button{display: none !important;}</style>
            <div class="col-xxl-12">
               <div class="row g-gs">
                  <div class="col-lg-12 col-xxl-12">
                     <h3 class="nk-block-title page-title mt-2 mb-2" style="text-align: center;"> 
                        <span class="one-span">No Record Found!</span>
                     </h3>
                  </div>
               </div>
            </div>
         <?php endif; ?>   
	  <?php }
	}

}
