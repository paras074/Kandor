<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ad_service;
use App\Models\Ad_facility;
use Mail;
use Illuminate\Http\Request;
use App\Models\Business_profile;
use App\Models\Bank_detail;
use App\Models\Ad_category;
use App\Models\User_history;
use App\Models\Main_categories;
use App\Models\Testimonial;
use App\Models\Query_submit;
use App\Models\Business_gallery;
use App\Models\First_clicked;
use App\Models\User_slot;
use App\Models\User_wallet_history;
use App\Models\Privacy_policy_and_terms;
use App\Models\Payment_detail;
use Carbon\Carbon;
use App\Models\CardPayment;
use App\Models\User_wallet;
use App\Models\Ad_company;
use App\Models\Health_pillar;
use App\Models\Accreditation;
use App\Models\Stage_one_general_option;
use App\Models\Stage_one_main_question;
use App\Models\Stage_one_sub_question;
use App\Models\Stage_one_sub_question_option;
use App\Models\Point_system;
use App\Models\Health_pillar_parent;
use App\Models\Recommendation;
use App\Models\General_recommendation;
use App\Models\Default_recommendation;
use App\Models\Point_submission;
use App\Models\Assessment_point;
use App\Models\Questionnaire;
use App\Models\Questionnaire_option;
use App\Models\Questionnaire_submission;
use App\Models\Wellbeing_enquiry;
use App\Models\Interpretation;
use Stripe\OAuth;
use Stripe\Stripe;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Log;
use Exception;
use Validator;
use App\Models\Booking_table;
use App\Models\Country;
use App\Models\User_services;
use App\Models\User_categories;
use App\Models\Partner_discount_code;
use App\Models\Partner_discount_condition;
use App\Models\Faq;
use App\Models\Faq_category;
use App\Models\Dummy_users;
use App\Models\Partner_review;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Crypt;
use Swift_RfcComplianceException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Traits\CommonTrait;

use DOMDocument;
use DOMXPath;

class SpController extends Controller{
    
    use CommonTrait;
    
    public function index__old()
    {
        $users = User::select('users.*', 'business_profiles.step', 'business_profiles.profile_status', 'business_profiles.business_description')
            ->where('roles', 'sprovider')
            ->orderBy('id', 'desc')
            ->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
            ->get();  
        return view('admin.sp.index__old',['users'=>$users]);
    }






    public function index()
    {
        $users = User::select('users.*', 'business_profiles.step', 'business_profiles.profile_status', 'business_profiles.business_description')
            ->where('roles', 'sprovider')
            ->orderBy('id', 'desc')
            ->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
            ->get();  
        return view('admin.sp.index',['users'=>$users]);
    }


    public function make_revenue_split($id)
    {
        $partner_id = $id;
        $get_service_product_data = User::select('users.*', 'users.business_name', 'business_profiles.business_description', 'business_profiles.service_categories')
        ->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
        ->where('business_profiles.user_id', $partner_id)
        ->first();
        $business_name = '';
        $service_product_data = [];
        if($get_service_product_data){
            $business_name = $get_service_product_data->business_name;
            if($get_service_product_data->service_categories != ''){
                $service_product_data = unserialize($get_service_product_data->service_categories);
            }
        }
        // dd($service_product_data);
        $is_vat_enabled = 0;
        $get_vat = Bank_detail::where('user_id', $partner_id)->first();
        if($get_vat){
            if($get_vat->vat != '' && $get_vat->vat != null){
                $is_vat_enabled = 1;
            }
        }
        // dd($get_vat, $is_vat_enabled);
        return view('admin.sp.make-revenue-split', compact('business_name', 'service_product_data', 'is_vat_enabled', 'partner_id'));
    }



    public function submit_revenue_split(Request $request)
    {
        
        $get_partner_service_product = Business_profile::select('business_profiles.*')->where('user_id', '=', $request->partner_id)->first();
        $vat_value_arr = $request->vat_value;
        if($get_partner_service_product){
            $service_product_data = unserialize($get_partner_service_product->service_categories);

            $revenue_splits = $request->revenue_split;
    
            if($request->is_multi_location_split == 1){
                // put revenue split inside the multi_location array 
                foreach ($service_product_data as $index => &$service) {
                    if (isset($revenue_splits[$index])) {
                        $service['multi_location']['revenue_split'] = [];
                        foreach ($revenue_splits[$index] as $loc_index => $split) {
                            $service['multi_location']['revenue_split'][$loc_index] = [
                                'partner_perc' => $split['partner_perc'],
                                'boco_perc'    => $split['boco_perc'],
                                'sale_perc'    => $split['sale_perc'],
                                'full_price'   => $split['full_price'],
                                'actual_price' => $split['actual_price'],
                                'partner_amount' => $split['partner_amount'],
                                'bocoflex_amount' => $split['bocoflex_amount'],
                                'is_vat_enabled' => isset($split['is_vat_enabled']) ? $split['is_vat_enabled'] : 'yes'
                            ];
                        }
                    }

                    $service['is_vat_enabled_main'] = isset($vat_value_arr[$index]['is_vat_enabled']) ? $vat_value_arr[$index]['is_vat_enabled'] : 'yes';
                }

                $updated_service_categories = serialize($service_product_data);
                $get_partner_service_product->service_categories = $updated_service_categories;
                // dd(unserialize($updated_service_categories));
                $get_partner_service_product->save();

                return redirect()->back()->with('success', 'Revenue split added successfully!');

            }else{
                foreach ($service_product_data as $index => &$service) {
                    if (isset($revenue_splits[$index])) {
                        // Assign the revenue split values to the service at the matching index
                        $service['revenue_split'] = [
                            'partner_perc' => $revenue_splits[$index]['partner_perc'],
                            'boco_perc'    => $revenue_splits[$index]['boco_perc'],
                            'sale_perc'    => $revenue_splits[$index]['sale_perc'],
                            'full_price'   => $revenue_splits[$index]['full_price'],
                            'actual_price' => $revenue_splits[$index]['actual_price'],
                            'partner_amount' => $revenue_splits[$index]['partner_amount'],
                            'bocoflex_amount' => $revenue_splits[$index]['bocoflex_amount'],
                            'is_vat_enabled' => isset($revenue_splits[$index]['is_vat_enabled']) ? $revenue_splits[$index]['is_vat_enabled'] : 'yes'
                        ];
                    }

                    $service['is_vat_enabled_main'] = isset($vat_value_arr[$index]['is_vat_enabled']) ? $vat_value_arr[$index]['is_vat_enabled'] : 'yes';
                }

                $updated_service_categories = serialize($service_product_data);
                $get_partner_service_product->service_categories = $updated_service_categories;
                // dd(unserialize($updated_service_categories));
                $get_partner_service_product->save();

                return redirect()->back()->with('success', 'Revenue split added successfully!');
            }

            

        }

    }


















	public function edit(User $user)
    {
        return view('admin.sp.edit',['user'=>$user]);            
    }

	public function update(Request $request, User $user)
    {
        //$this->authorize('update',$user);
        $user->where('id', $_POST['user_id'])->update([
            'user_status'=>'Wait',
            'accountverify_message'=>$_POST['description'],
        ]);

        $data = [
            'subject' => 'Account in wait list',
            'email' => $_POST['user_email'],
            'content' => 'Hi, need some more information for account information. Please <a href="' . url('/updateprofile') . '"> click here </a>'
        ];
        

        Mail::send('mail', $data, function($message) use ($data) {
            $message->to($data['email'])->subject($data['subject']);
        });

	   return redirect()->back()->with('message', 'update info');;
    }

	public function approve(Request $request , User $user)
    {
        $user->where('id', $request->id)->update([
            'user_status'=>'approved'
        ]);

        return redirect()->back();
    }

	public function reject(Request $request , User $user)
    {
        $user->where('id', $request->id)->update([
            'user_status'=>'rejected'
        ]);
        return redirect()->back()->with('message', 'IT WORKS!');
    }

    public function saveAccount( User $user)
    {
        $user->where('id', $_REQUEST['id'])->update([
            'acount_status'=> $_REQUEST['val']
        ]);

        if($_REQUEST['val'] == 'true'){

            $profile = Business_profile::select('business_profiles.*', 'users.firstname as partner_name', 'users.business_name', 'users.email')
            ->join('users', 'users.id', '=', 'business_profiles.user_id')
            ->where('business_profiles.profile_status', 'completed')
            ->where('users.roles', '=', 'sprovider')
            ->where('business_profiles.user_id', $_REQUEST['id'])
            ->first();
            if ($profile) {
                $data = [];
                $data['subject'] = 'Your business is now live on Kandor!';
                $data['email'] = $profile->email;
                // $data['partner_name'] = $profile->partner_name;
                $data['partner_name'] = $profile->business_name;
                $data['business_name'] = $profile->business_name;
                if ($profile->service_categories != '') {
                    $uns_data = unserialize($profile->service_categories);
                    foreach ($uns_data as $item) {
                        $price = '';
                        if($item['price2']){
                            $price = $item['price'] . '' . $item['price2']; 
                        }else{
                            $price = $item['price'];
                        }
                        // $data['service_product'][] = '<b>Name:</b> '. $item['name'] . ' & <b>Price:</b> £' .$price;
                        $data['service_product'][] = '<b>Name:</b> '. $item['name'];
                    }
                }
                // =============== send email to partner start =================
                // ==== uc =======
                // try{
                //     $send_email_partner = Mail::send(['html' => 'email.partner.listing_confirmation'], $data, function($message) use ($data) {
                //         $message->to($data['email'])->subject($data['subject']);
                //     });
                // } catch (Swift_RfcComplianceException $e) {
                //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                //     // return Redirect::back();
                // } catch (\Exception $e) {
                //     \Log::error('listing_confirmation email error: ' . $e->getMessage());
                // }
                // ==== uc =======
                // =============== send email to partner end =================
            }


        }
		echo "done";
		die;
    }





    public function raise_dispute(Request $request, $order_id){
        if($order_id){
            $get_booking_details = Booking_table::where('order_id', $order_id)->first();
            if($get_booking_details){

                $update_dispute = Booking_table::where('order_id', $order_id)->update(['dispute' => 1]);

                // send email to partner start
                $get_partner = User::where('id', $get_booking_details->profile_id)->first();
                if($get_partner){
                    $partner_email = $get_partner->email;
                    // $partner_name = $get_partner->firstname;
                    $partner_name = $get_partner->business_name;
                    if($partner_email){
                        $send_email_partner = [
                            'subject' => 'A dispute has been raised',
                            'email'   => $partner_email,
                            'partner_name'   => $partner_name,
                        ];
                        // ==== uc =======
                        // try {
                        //     Mail::send(['html' => 'email.partner.raise_dispute'], $send_email_partner, function($message) use ($send_email_partner) {
                        //         $message->to($send_email_partner['email'])->subject($send_email_partner['subject']);
                        //     });
                        // }
                        // catch (Swift_RfcComplianceException $e) {
                        //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                        //     // return Redirect::back();
                        // }
                        // catch (\Exception $e) {
                        //     \Log::error('raise_dispute email error: ' . $e->getMessage());
                        // }
                        // ==== uc =======
                    }
                }
                // send email to partner end

                return redirect()->back()->with('success', 'Dispute raised successfully!');
            }else{
                return redirect()->back()->with('error', 'Order Id not found!');
            }
        }else{
            return redirect()->back()->with('error', 'Order Id not found!');
        }    
    }

    public function solve_dispute(Request $request, $order_id){
        if($order_id){
            $get_booking_details = Booking_table::where('order_id', $order_id)->first();
            if($get_booking_details){
                $update_dispute = Booking_table::where('order_id', $order_id)->update(['dispute' => 2]);
                return redirect()->back()->with('success', 'Dispute solved successfully!');
            }else{
                return redirect()->back()->with('error', 'Order Id not found!');
            }
        }else{
            return redirect()->back()->with('error', 'Order Id not found!');
        }   
    }



    public function services_list()
    {
        $services = Ad_service::orderBy('id', 'desc')->get();
        if($services->count()=='0'){
        	 $services='';
        }
        return view('admin.sp.services_list',['services'=>$services]);
    }

    public function service_add(Request $request)
    {
        if($_POST){
            $this->validate($request, [
                'service_name' => 'required',
				'cat_id' => 'required',
                // 'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
            ],
			[
			'service_name.required' => 'Service name is required',
			'cat_id.required' => 'Please select category',
			]);
            $destinationPath = 'image/categories/';
            $cat_input_val='';

            if ($image = $request->file('image')) {
                $cat_input = uniqid() . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $cat_input);
                $cat_input_val=$cat_input;
            }

            $Ad_service = Ad_service::create([
            'service_name' => $_POST['service_name'],
            'image' => $cat_input_val,
            'cat_id'=>$request->cat_id
           ]);  
           return redirect('/admin/services_list')->with('success', 'Service added successfully.');
        }

		// $categories = Ad_category::orderBy('id', 'desc')->get();
		$categories = Ad_category::orderBy('order_no', 'asc')->get();
      return view('admin.sp.service_add',['categories'=>$categories]);
    }

    public function service_edit(Request $request)
    {
        if($_POST){
            $this->validate($request, [
                'service_name' => 'required',
                'cat_id' => 'required',
                // 'image' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
            ]);

            $destinationPath = 'image/categories/';
            $cat_input_val=$request->cat_logo;
            if ($image = $request->file('image')) {
                $cat_input = uniqid() . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $cat_input);
                $cat_input_val=$cat_input;
            } 

             Ad_service::where('id',$request->id )->update([
                'service_name' => $request->service_name,
                'image' => $cat_input_val,
                'cat_id'=>$request->cat_id
            ]);

          return redirect('/admin/services_list')->with('success', 'Service Edit successfully.'); 
        }
        // $categories = Ad_category::orderBy('id', 'desc')->get();
        $categories = Ad_category::orderBy('order_no', 'asc')->get();
		$services = Ad_service::select('*')->where('id',$request->id )->first();
        return view('admin.sp.service_edit',['services'=>$services,'categories'=>$categories]);
    }

    public function service_delete(Request $request)
    {		
        $check_assigned_data = User_services::where('service_id', $request->id)->first();
        if($check_assigned_data){
            return redirect('/admin/services_list')->with('error', 'You can not delete this service, because it is assigned to some partner data'); 
        }else{
            Ad_service::where('id',$request->id )->delete();  
            return redirect('/admin/services_list')->with('success', 'Service Deleted successfully.'); 
        }
	}

    public function guestlist()
    {   
        $users = User::where('roles', 'guest')->where('companyreferrel','=', NULL)->where('email_verify','=', 1)->orderBy('id', 'desc')->get();
        return view('admin.sp.guestlist',['users'=>$users]);
    }

    public function companyUserslist()
    {
        $users = User::where('roles', 'guest')->where('companyreferrel','!=', NULL)->orderBy('id', 'desc')->get();
        return view('admin.sp.companyUserslist',['users'=>$users]);
    }


    public function user_track_history(){
        $get_user = User_history::select('users.*')
            ->leftJoin('users', 'users.id', '=', 'user_history.user_id')
            ->distinct()
            ->get();
        return view('admin.user-track-history',['get_user'=>$get_user]);
    }


    public function check_user_history(Request $request, $id){
        if($id){
            $get_user = User::where('id', $id)->first();
            if($get_user){
                
                date_default_timezone_set('Europe/London');
                $month = date('m-Y'); 
                if ($request->has('month') && !empty($request->month)) {
                    $month = $request->month;
                }
                $dt = \DateTime::createFromFormat('m-Y', $month);
                if ($dt) {
                    $monthFormatted = $dt->format('Y-m');
                    $month_start = $dt->format('Y-m-01 00:00:00');
                    $month_end = $dt->format('Y-m-t 23:59:59');

                    $main_category = [];
                    $category = [];
                    $search = [];
                    $product_service = [];
                    $abandoned_checkout= [];

                    $get_user_history = User_history::where('user_id', $id)->whereBetween('created_at', [$month_start, $month_end])->orderBy('id', 'desc')->get();


                    // ============== main_category start ==============
                    $main_category = $get_user_history->whereNotNull('main_category_name')->groupBy('main_category_name')->map(function ($items, $key) {
                    return [
                        'category_name' => $key,
                        'type' => 'main_category',
                        'bg' => '',
                        'count' => $items->count(),
                        'created_at' => $items->pluck('created_at')->map(function ($date) {return date('d M, Y | h:i:s', strtotime($date));})->toArray()
                    ];
                    })->values()->toArray();
                    // ============== main_category end ==============


                    // ============== category start ==============
                    $category = $get_user_history->whereNotNull('category_id')->groupBy('category_id')->map(function ($items, $key) {
                    $first_item = $items->first();
                    return [
                        'category_name' => optional($first_item->category)->category_name,
                        'type' => 'category',
                        'bg' => optional($first_item->category)->cat_color != '' ? optional($first_item->category)->cat_color : '#fad200',
                        'count' => $items->count(),
                        'created_at' => $items->pluck('created_at')->map(function ($date) {return date('d M, Y | h:i:s', strtotime($date));})->toArray()
                    ];
                    })->values()->toArray();
                    // ============== category end ==============

                    $final_categories = array_merge($main_category, $category);

                    // ============== search start ==============
                    foreach($get_user_history as $key => $value){
                        if(isset($value->search_text) && $value->search_text != '' && $value->search_text != null){
                            $search[] = [
                                'search_text' => $value->search_text,
                                'search_response' => $value->search_response != '' && $value->search_response != null ? unserialize($value->search_response) : [],
                                'created_at' => date('d M, Y | h:i:s', strtotime($value->created_at)) 
                            ];
                        }
                    }
                    // ============== search end ==============


                    // ============== product_service start =========
                    foreach($get_user_history as $key => $value){
                    if(isset($value->profile_id) && $value->profile_id != '' && $value->profile_id != null){
                        $business_name = User::where('id', $value->business_profile->user_id)->first();
                        $service_categories = $value->business_profile->service_categories;
                        $service_categories_unser =[];
                        $product_service_name = '';
                        if($service_categories != ''){
                            $service_categories_unser = unserialize($service_categories);
                        }
                        if(count($service_categories_unser) > 0){
                            foreach($service_categories_unser as $k => $v){
                                if($k == $value->prod_ser_key){
                                    $product_service_name = $v['name'];
                                }
                            }
                        }
                        $product_service[] = [
                            'profile_id' => $value->profile_id,
                            'partner_id' => $value->business_profile->user_id,
                            'business_name' => isset($business_name->business_name) && $business_name->business_name != '' ? $business_name->business_name : '',
                            'product_service_name' => $product_service_name,
                            'prod_ser_key' => $value->prod_ser_key,
                            'rec_or_non_rec' => $value->rec_or_non_rec,
                            'created_at' => date('d M, Y | h:i:s', strtotime($value->created_at)) 
                        ];
                    }
                    }
                    // ============== product_service end =========


                    // ============== Abandoned Checkout start =========
                    foreach($get_user_history as $key => $value){
                        if(isset($value->profile_id) && $value->profile_id != '' && $value->profile_id != null){
                            if($value->history_type == 'checkout'){
                                $business_name = User::where('id', $value->business_profile->user_id)->first();
                                $service_categories = $value->business_profile->service_categories;
                                $service_categories_unser =[];
                                $product_service_name = '';
                                if($service_categories != ''){
                                    $service_categories_unser = unserialize($service_categories);
                                }
                                if(count($service_categories_unser) > 0){
                                    foreach($service_categories_unser as $k => $v){
                                        if($k == $value->prod_ser_key){
                                            $product_service_name = $v['name'];
                                        }
                                    }
                                }
                                $abandoned_checkout[] = [
                                    'profile_id' => $value->profile_id,
                                    'partner_id' => $value->business_profile->user_id,
                                    'business_name' => isset($business_name->business_name) && $business_name->business_name != '' ? $business_name->business_name : '',
                                    'product_service_name' => $product_service_name,
                                    'prod_ser_key' => $value->prod_ser_key,
                                    'rec_or_non_rec' => $value->rec_or_non_rec,
                                    'created_at' => date('d M, Y | h:i:s', strtotime($value->created_at)) 
                                ];

                            }
                        }
                    }
                    // ============== Abandoned Checkout end =========
                    $user_id = $id;


                    // ============== note start =========
                    $main_note = '';
                    $get_note = \DB::table('note')->where('user_id', $user_id)->where('month_year', $month)->first();
                    if($get_note){
                        $main_note = $get_note->note;
                    }
                    // ============== note end =========


                    // ============== user wellness start =========
                    $pillar_name_where_stage_2_not_applicable = $this->pillar_having_stage_2_not_applicable();

                    // ======= get max out of point: start =======
                    $out_of_score = $this->total_wellbeing_points();
                    // ======= get max out of point: end =======

                    // ======= get the final point: start =======
                    $get_final_point = $this->get_final_point_of_user($user_id, $month);

                    // ============== user wellness end =========


                    // ============== default_recommendation start ==============
                    $default_recommendation = $this->default_recommendation_main();
                    
                    // ============== default_recommendation end ==============

                    return view('admin.check-user-history', compact('user_id', 'month', 'final_categories', 'search', 'product_service', 'abandoned_checkout', 'main_note', 'pillar_name_where_stage_2_not_applicable', 'out_of_score', 'get_final_point', 'default_recommendation'));
                
                } else {
                    return redirect()->back()->with('error', 'Invalid Month Selected!');
                }

            }else{
                return redirect()->back()->with('error', 'User not found!');
            }
        }else{
            return redirect()->back()->with('error', 'User not found!');
        }
    }


    public function fac_list()
    {
        $facilities = Ad_facility::orderBy('id', 'desc')->get();
        if($facilities->count()=='0'){
             $facilities='';
        }
        return view('admin.sp.fac_list',['facilities'=>$facilities]);
    }

    public function fac_add(Request $request)
    {
        if($_POST){
            $this->validate($request, [
                'fac_name' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
            ],[
			'fac_name.required' => 'Facility name is required',
			
			]);
           
            $destinationPath = 'image/facilities/';
            $cat_input_val='';

            // if ($image = $request->file('image')) {
            //     $cat_input = uniqid() . "." . $image->getClientOriginalExtension();
            //     $image->move($destinationPath, $cat_input);
            //     $cat_input_val=$cat_input;
            // }

             if ($request->hasFile("image")) {
                $image = $request->file("image");
                $uniqueName = uniqid() . '.' . $image->getClientOriginalExtension();
                $s3Path = 'image/facilities/' . $uniqueName;
                Storage::disk('s3')->put($s3Path, file_get_contents($image)); // save in s3 bucket
                $cat_input_val = $uniqueName;
            }


            $Ad_facility = Ad_facility::create([
                'fac_name' => $_POST['fac_name'],
                'image' => $cat_input_val
            ]);  
            return redirect('/admin/fac_list')->with('success', 'Facility added successfully.');
        }
      
        return view('admin.sp.fac_add');
    }

    public function fac_edit(Request $request)
    {
        if($_POST){
             $this->validate($request, [
                'fac_name' => 'required',
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
            ]);

            $destinationPath = 'image/facilities/';
            $cat_input_val=$request->cat_logo;

            // if ($image = $request->file('image')) {
            //     $cat_input = uniqid() . "." . $image->getClientOriginalExtension();
            //     $image->move($destinationPath, $cat_input);
            //     $cat_input_val=$cat_input;
            // } 

            if ($request->hasFile("image")) {
                $image = $request->file("image");
                $uniqueName = uniqid() . '.' . $image->getClientOriginalExtension();
                $s3Path = 'image/facilities/' . $uniqueName;
                Storage::disk('s3')->put($s3Path, file_get_contents($image)); // save in s3 bucket
                $cat_input_val = $uniqueName;
            }

            Ad_facility::where('id',$request->id )->update([
            'fac_name' => $request->fac_name, 
            'image' => $cat_input_val

            ]);  
            return redirect('/admin/fac_list')->with('success', 'Facility Edit successfully.');
        }
    
        $facility = Ad_facility::select('*')->where('id',$request->id )->first();
        return view('admin.sp.fac_edit',['facility'=>$facility]);
    }

    public function fac_delete(Request $request)
    {       
        Ad_facility::where('id',$request->id )->delete();  
        return redirect('/admin/fac_list')->with('success', 'Facility Deleted successfully.'); 
    }

    public function user_delete(Request $request)
    {  
        User::where('id',$request->id )->delete();
        return redirect('/admin/guestlist')->with('success', 'Account Deleted successfully.'); 
    }

    public function partner_delete(Request $request)
    {  
        $check_profile = Business_profile::where('user_id',$request->id )->first();
        if($check_profile){
            Business_profile::where('user_id',$request->id )->delete();
            User_slot::where('profile_id',$check_profile->id )->delete();
            Business_gallery::where('user_id',$request->id )->delete(); 
        }
        User::where('id',$request->id )->delete();
        return redirect('/admin/splist')->with('success', 'Account Deleted successfully.'); 
    }

    public function assign_amt( User $user)
    {
        $user->where('id', $_REQUEST['id'])->update([
            'assign_payment'=>$_REQUEST['val']
        ]);
        echo "done";
        die; 
    }

    public function categories_list()
    {
        // $categories = Ad_category::orderBy('id', 'desc')->get();
        $categories = Ad_category::orderBy('order_no', 'asc')->get();
        if($categories->count()=='0'){
             $services='';
        }
        return view('admin.sp.categories_list',['categories'=>$categories]);
    }

    public function category_add(Request $request)
    {
        if($_POST){

            $category_count = Ad_category::get();
            $category_count_final = $category_count->count() + 1;

            $this->validate($request, [
                'category_name' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
            ]);
            $destinationPath = 'image/categories/';
            $cat_input_val = '';
            
            $destinationPath_icon = 'image/category_icon/';
            $cat_input_val_icon = '';

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                if ($image->isValid()) {
                    $cat_input = uniqid() . "." . $image->getClientOriginalExtension();
                    $image->move(public_path($destinationPath), $cat_input);
                    $cat_input_val = $cat_input;
                }
            }

            if ($request->hasFile('icon')) {
                $image_icon = $request->file('icon');
                if ($image_icon->isValid()) {
                    $cat_input_icon = uniqid() . "." . $image_icon->getClientOriginalExtension();
                    $image_icon->move(public_path($destinationPath_icon), $cat_input_icon);
                    $cat_input_val_icon = $cat_input_icon;
                }
            }

            $Ad_category = Ad_category::create([
                'category_name' => $_POST['category_name'],
                'image' => $cat_input_val,
                'icon' => $cat_input_val_icon,
                'cat_color' => $_POST['cat_color'],
                'type' => $_POST['type'] == 'no' ? null : $_POST['type'],
                'order_no' => $category_count_final,
                'subscription_category' => $_POST['subscription_category']
           ]);  

            return redirect('/admin/categories_list')->with('success', 'Category added successfully.');
        }
      return view('admin.sp.category_add');
    }

    public function category_edit(Request $request)
    {
        if($_POST){
            $this->validate($request, [
                'category_name' => 'required',
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
            ]);

            $destinationPath = 'image/categories/';
            $cat_input_val = $request->cat_logo;
            
            $destinationPath_icon = 'image/category_icon/';
            $cat_input_val_icon = $request->cat_icon;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                if ($image->isValid()) {
                    $cat_input = uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path($destinationPath), $cat_input);
                    $cat_input_val = $cat_input;
                }
            }

            if ($request->hasFile('icon')) {
                $image_icon = $request->file('icon');
                if ($image_icon->isValid()) {
                    $cat_input_icon = uniqid() . '.' . $image_icon->getClientOriginalExtension();
                    $image_icon->move(public_path($destinationPath_icon), $cat_input_icon);
                    $cat_input_val_icon = $cat_input_icon;
                }
            }

            Ad_category::where('id',$request->id )->update([
                'category_name' => $request->category_name,
                'type' => $request->type == 'no' ? null : $request->type,
                'image' => $cat_input_val,
                'icon' => $cat_input_val_icon,
                'cat_color' =>$request->cat_color,
                'subscription_category' => $request->subscription_category
            ]);

          
            return redirect('/admin/categories_list')->with('success', 'Category Edit successfully.'); 
        }
    
        $categories = Ad_category::select('*')->where('id',$request->id )->first();
        return view('admin.sp.category_edit',['categories'=>$categories]);
    }

    public function category_delete(Request $request)
    {       
        $check_assigned_data = User_categories::where('category_id', $request->id)->first();
        if($check_assigned_data){
            return redirect('/admin/categories_list')->with('error', 'You can not delete this category, because it is assigned to some partner data'); 
        }else{
            Ad_category::where('id',$request->id )->delete();  
            return redirect('/admin/categories_list')->with('success', 'Category Deleted successfully.'); 
        }
    }


    public function main_categories_list(){
        $categories = Main_categories::orderBy('order_no', 'asc')->get();
        return view('admin.sp.main_categories_list',['categories'=>$categories]);
    }

    public function main_category_add(Request $request){
        if($_POST){

            $category_count = Main_categories::get();
            $category_count_final = $category_count->count() + 1;

            $this->validate($request, [
                'name' => 'required',
            ]);
            $destinationPath = 'image/main_categories/';
            $cat_input_val='';

            // if ($image = $request->file('image')) {
            //     $cat_input = uniqid() . "." . $image->getClientOriginalExtension();
            //     $image->move($destinationPath, $cat_input);
            //     $cat_input_val=$cat_input;
            // }

            if ($request->hasFile("image")) {
                $image = $request->file("image");
                $uniqueName = uniqid() . '.' . $image->getClientOriginalExtension();
                $s3Path = 'image/main_categories/' . $uniqueName;
                Storage::disk('s3')->put($s3Path, file_get_contents($image)); // save in s3 bucket
                $cat_input_val = $uniqueName;
            }

            $Ad_category = Main_categories::create([
                'name' => $_POST['name'],
                'slug' => $_POST['slug'],
                'description' => $_POST['description'],
                'image' => $cat_input_val,
                'primary_color' => $_POST['primary_color'],
                'secondary_color' => $_POST['secondary_color'],
                'text_color' => $_POST['text_color'],
                'order_no' => $category_count_final,
            ]);  
            return redirect('/admin/main_categories_list')->with('success', 'Category added successfully.');
        }
        return view('admin.sp.main_category_add');
    }

    public function main_category_edit(Request $request){
        if($_POST){
            $this->validate($request, [
                'name' => 'required',
            ]);
            $destinationPath = 'image/main_categories/';
            $cat_input_val=$request->cat_logo;

            // if ($image = $request->file('image')) {
            //     $cat_input = uniqid() . "." . $image->getClientOriginalExtension();
            //     $image->move($destinationPath, $cat_input);
            //     $cat_input_val=$cat_input;
            // } 

            if ($request->hasFile("image")) {
                $image = $request->file("image");
                $uniqueName = uniqid() . '.' . $image->getClientOriginalExtension();
                $s3Path = 'image/main_categories/' . $uniqueName;
                Storage::disk('s3')->put($s3Path, file_get_contents($image)); // save in s3 bucket
                $cat_input_val = $uniqueName;
            }

            Main_categories::where('id',$request->id)->update([
                'name' => $request->name,
                'slug' => $request->slug,
                'description' => $request->description,
                'image' => $cat_input_val,
                'primary_color' => $request->primary_color,
                'secondary_color' => $request->secondary_color,
                'text_color' => $request->text_color
            ]);
            return redirect('/admin/main_categories_list')->with('success', 'Category Edit successfully.'); 
        }
        $categories = Main_categories::select('*')->where('id', $request->id)->first();
        return view('admin.sp.main_category_edit',['categories'=>$categories]);
    }

    public function main_category_delete(Request $request){ 
        $check_assigned_data = User::pluck('business_company_category')->toArray();
        $all_values = [];
        foreach ($check_assigned_data as $val) {
            if (!empty($val)) {
                $all_values = array_merge($all_values, explode(',', $val));
            }
        }
        $unique_values = array_values(array_unique($all_values));

        if(in_array($request->id, $unique_values)){
            return redirect('/admin/main_categories_list')->with('error', 'You can not delete this main category, because it is assigned to some partner data'); 
        }else{
            Main_categories::where('id',$request->id)->delete();  
            return redirect('/admin/main_categories_list')->with('success', 'Category Deleted successfully.'); 
        }

    }



    public function testimonial(Request $request){
        $testimonial = Testimonial::orderBy('id', 'desc')->get();
        return view('admin.testimonial',['testimonial'=>$testimonial]);
    }

    public function testimonial_add(Request $request){
        if($_POST){
            $destinationPath = 'image/testimonial/';
            $testimonial_input_val='';
            if ($image = $request->file('image')) {
                $testimonial_input = uniqid() . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $testimonial_input);
                $testimonial_input_val=$testimonial_input;
            }
            $testimonial = Testimonial::create([
                'testi_for' => $_POST['testi_for'],
                'name_position' => $_POST['name_position'],
                'message' => $_POST['message'],
                'image' => $testimonial_input_val,
            ]);  
            return redirect('/admin/testimonial')->with('success', 'Testimonial added successfully.');
        }
        return view('admin.testimonial-add');
    }

    public function testimonial_edit(Request $request, $id){
        if($_POST){
            $destinationPath = 'image/testimonial/';
            $testimonial_input_val=$request->testimonial_logo;
            if ($image = $request->file('image')) {
                $testimonial_input = uniqid() . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $testimonial_input);
                $testimonial_input_val=$testimonial_input;
            } 
            Testimonial::where('id', $request->id)->update([
                'testi_for' => $request->testi_for,
                'name_position' => $request->name_position,
                'message' => $request->message,
                'image' => $testimonial_input_val
            ]);
            return redirect('/admin/testimonial')->with('success', 'Testimonial Edit successfully.'); 
        }
        $testimonial = Testimonial::select('*')->where('id', $request->id)->first();
        return view('admin.testimonial-edit',['testimonial'=>$testimonial]);
    }

    public function testimonial_delete(Request $request, $id){
        Testimonial::where('id', $request->id)->delete();  
        return redirect('/admin/testimonial')->with('success', 'Testimonial Deleted successfully.'); 
    }




    public function main_faq(Request $request){
        $faq = Faq::select('faq.*', 'faq_category.name as category_name')
            ->join('faq_category', 'faq.faq_category_id', '=', 'faq_category.id')
            ->orderBy('faq.id', 'desc')
            ->get();    
        return view('admin.main-faq',['faq'=>$faq]);
    }

    public function main_faq_add(Request $request){
        if($_POST){
            $Faq = Faq::create([
                'faq_for' => $_POST['faq_for'],
                'faq_category_id' => $_POST['faq_category_id'],
                'question' => $_POST['question'],
                'answer' => $_POST['answer'],
            ]);  
            return redirect('/admin/main-faq')->with('success', 'Faq added successfully.');
        }
        return view('admin.main-faq-add');
    }

    public function main_faq_edit(Request $request, $id){
        if($_POST){
            Faq::where('id', $request->id)->update([
                'faq_for' => $request->faq_for,
                'faq_category_id' => $request->faq_category_id,
                'question' => $request->question,
                'answer' => $request->answer,
            ]);
            return redirect('/admin/main-faq')->with('success', 'Faq edit successfully.'); 
        }
        $faq = Faq::select('*')->where('id', $request->id)->first();
        return view('admin.main-faq-edit',['faq'=>$faq]);
    }

    public function main_faq_delete(Request $request, $id){
        Faq::where('id', $request->id)->delete();  
        return redirect('/admin/main-faq')->with('success', 'Faq Deleted successfully.'); 
    }






    public function cancelorder (Request $request){
        $order_id = $request->id;
        $history = User_wallet_history::where('id',$order_id)->first();
        $user_id = $history->user_id;
        $user = User::where('id',$user_id)->first();
        $datetime = Carbon::now()->subHours(24)->toDateTimeString();
        $a_date = date("Y-m-d");
        $order_on = $history['created_at']->toDateTimeString();
        if($order_on >= $datetime){
            User_wallet_history::where('id',$order_id)->update([
                'is_cancelled' => 1,
                'cancelled_by' =>'admin'
            ]);
            $amount = $history['amt_to_be_paid'];
            $paid_from_wallet = $history['paid_from_wallet'];
            $paid_from_card = $history['paid_from_card'];
            if($paid_from_wallet){
                if($user->user_wallets){
                    $check_bal = User_wallet::where('user_id',$user->id)->first();
                    if($check_bal){
                        $user_wallet = User_wallet::where('user_id',$user->id)->update([
                            'amount' => $check_bal->amount+$paid_from_wallet
                        ]);
                    }
                }else{
                    $check_bal = Ad_company::where('companyslug',$user->companyreferrel)->first();
                    if($check_bal){
                        $user_wallet = Ad_company::where('companyslug',$user->companyreferrel)->update([
                            'company_credit_amount' => $check_bal->company_credit_amount+$paid_from_wallet
                        ]);
                    }
                }
            }

            if($paid_from_card){
                $card_pay = CardPayment::where('order_id',$history->id)->first();
                if($card_pay){
                    $chargeId = $card_pay->customer_id;
                    Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
                    try {
                        $refund = \Stripe\Refund::create([
                            'charge' => $chargeId,
                            'amount' => $paid_from_card * 100
                        ]);
                        if ($refund->status === 'succeeded') {
                        } else {
                        return back()->with('error','Refund failed.');
                        }
                    } catch (\Stripe\Exception\ApiErrorException $e) {
                        $error = $e->getMessage();
                        return back()->with('error',$error);
                    }
                }
            }

            if($user){
                $emailbody ='<p>Hello '.$user->firstname .' '.$user->lastname.'</p>
                    <p>Booking has been cancelled on '.$a_date.'</p>';
                $data = [
                    'subject' => 'Cancel Booking',
                    'email'   => $user->email,
                    'content' =>  $emailbody
                ];
                // Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
                //     $message->to($data['email'])->subject($data['subject']);
                // });
            }
            return back()->with('message','Booking Cancelled Successfully.');
        }
        else{
            return back()->with('error','Booking can not be Cancelled.');
      }
    }

    public function refundorder (Request $request){
        $order_id = $request->id;
        $history = User_wallet_history::where('id',$order_id)->first();
        $user_id = $history->user_id;
        $user = User::where('id',$user_id)->first();
        $a_date = date("Y-m-d");
        $amount = $history['amt_to_be_paid'];
        $paid_from_wallet = $history['paid_from_wallet'];
        $paid_from_card = $history['paid_from_card'];
        if($paid_from_wallet){
            if($user->user_wallets){
                $check_bal = User_wallet::where('user_id',$user->id)->first();
                if($check_bal){
                    $user_wallet = User_wallet::where('user_id',$user->id)->update([
                        'amount' => $check_bal->amount+$paid_from_wallet
                    ]);
                }
            }else{
                $check_bal = Ad_company::where('companyslug',$user->companyreferrel)->first();
                if($check_bal){
                    $user_wallet = Ad_company::where('companyslug',$user->companyreferrel)->update([
                        'company_credit_amount' => $check_bal->company_credit_amount+$paid_from_wallet
                    ]);
                }
            }
        }
        if($paid_from_card){
            $card_pay = CardPayment::where('order_id',$history->id)->first();
            if($card_pay){
                $chargeId = $card_pay->customer_id;
                Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
                try {
                    $refund = \Stripe\Refund::create([
                        'charge' => $chargeId,
                        'amount' => $paid_from_card * 100
                    ]);
                    if ($refund->status === 'succeeded') {
                    } else {
                    return back()->with('error','Refund failed.');
                    }
                } catch (\Stripe\Exception\ApiErrorException $e) {
                    $error = $e->getMessage();
                    return back()->with('error',$error);
                }
            }
        }

        if($user){
            $emailbody ='<p>Hello '.$user->firstname .' '.$user->lastname.'</p>
                <p>Your amount has been refunded on '.$a_date.'</p>';
            $data = [
                'subject' => 'Amount Refunded',
                'email'   => $user->email,
                'content' =>  $emailbody
            ];
            // Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
            //     $message->to($data['email'])->subject($data['subject']);
            // });
        }
        return back()->with('message','Amount Refunded to customer Successfully.');
    }

    public function fulfillfund(Request $request){
        $order_id = $request->id;  
        $order = Booking_table::select('booking_table.*', 'user_wallet_history.is_accepted', 'user_wallet_history.is_cancelled')
            ->leftJoin('user_wallet_history', 'user_wallet_history.id', '=', 'booking_table.order_id')
            ->where('booking_table.order_id', $order_id)
            ->first();

        // if the order payment status is not completed, not query_send, not payment_stopped, is not canceled then fulfill the partner fund     
        $customer_id = $order->user_id;
        $partner_id = $order->profile_id;
        $price = $order->price;
        $amount = $order->bookingtable->amt_to_be_paid;
        $payment_status = $order->payment_status;
        $query_send = $order->query_send;
        $payment_stopped = $order->payment_stopped;
        $is_cancelled = $order->is_cancelled;
        $is_accepted = $order->is_accepted;
        $partner_detail  = User::where('id', $partner_id)->first();
        if($payment_status == 'in-progress' && $query_send == 0 && $payment_stopped == 0 && $is_cancelled == 0 && $is_accepted == 1){
            User_wallet_history::where('id',$order->order_id )->update(['status' => 'completed']);
            Booking_table::where('id',$order->id)->update(['payment_status' => 'completed']);
            // $link1 = 'https://bocoflex.com/sp_login';
            $link1 = url('sp_login');
            $emailbody1 ='<p>Your payment for the Order Number <b>ORD-'.$order_id.'</b> has been transferred successfully into your account. Log in to your Dashboard.</p><div align="center" style="margin: 12px auto;"><a href="'.$link1.'" target="_blank" class="v-button v-font-size" style="box-sizing: border-box;display: inline-block;text-align: center;color: #FFFFFF; background-color: #FF284B; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 14px;"><span style="display:block;padding:14px 33px;line-height:120%;"><strong><span style="line-height: 16.8px;">Partner Log In</span></strong></span></a></div>';
            $data = [
                'subject' => 'Payment received',
                'email' => $partner_detail->email,
                'content' => $emailbody1
            ];
            // Mail::send(['html' => 'email_template'], $data, function($message) use ($data) {
            //     $message->to($data['email'])->subject($data['subject']);
            // });
            return back()->with('message','Payment Status updated Successfully.');
        }

    }

    public function stop_payment(Request $request){
        Booking_table::where('order_id',$request->id)->update([
            'payment_stopped' => 1
        ]);
        return back()->with('message','Payment Stopped Successfully.');
    }

    public function resume_payment(Request $request){
        Booking_table::where('order_id',$request->id)->update([
            'payment_stopped' => 0
        ]);
        return back()->with('message','Payment Resumed Successfully.');
    }
    
    public function give_review()
    {
        $orders = Booking_table::select('booking_table.*',
                'user_wallet_history.status',
                'user_wallet_history.service_start',
                'user_wallet_history.service_end',
                'partner_reviews.rating as review_rating',
                'partner_reviews.comment as review_comment'
            )
            ->leftJoin('user_wallet_history', 'booking_table.order_id', '=', 'user_wallet_history.id')
            ->leftJoin('partner_reviews', 'booking_table.id', '=', 'partner_reviews.booking_id')
            ->where('user_wallet_history.status', '=', 'completed')
            ->whereDate('booking_table.booking_date', '<', Carbon::now())
            ->orderBy('booking_table.id', 'desc')
            ->get();

        $getf_review =  Partner_review::select('partner_reviews.*', 'users.name as partner_name', 'users.email as partner_email')
            ->leftJoin('users', 'partner_reviews.partner_id', '=', 'users.id')
            ->whereNull('partner_reviews.user_id')
            ->get();

        // return view('/admin/give_review',['orders'=>$orders, 'getf_review'=>$getf_review]);
        return view('/admin/give_review',['orders'=>$orders]);
    }

    public function submit_review(Request $request)
    {
        request()->validate([
            'rating' => 'required',
            'comment' => 'required',
            'user_id' => 'required',
            'partner_id' => 'required',
            'booking_id' => 'required'
        ]);

        $review['rating']       = $request->rating;
        $review['comment']      = $request->comment;
        $review['user_id']      = $request->user_id;
        $review['partner_id']   = $request->partner_id;
        $review['booking_id']   = $request->booking_id;

        \DB::table('partner_reviews')->insert($review);
        return back()->with('message','Review Submitted!');
    }



    public function partner_edit__old(Request $request)
    {
        $user_categories = User_categories::where('user_id', $request->id)->get();
        $user_selected_cat = [];
        if($user_categories){
            foreach($user_categories as $uc){
                $user_selected_cat[] = $uc->category_id;
            }
        }
        $services = Ad_service::orderBy('created_at', 'asc')->get();
        if(!empty($user_selected_cat)) {
            $services = Ad_service::orderBy('created_at', 'asc')->whereIn('cat_id', $user_selected_cat)->get();
        }else{
            $services = Ad_service::orderBy('created_at', 'asc')->get();
        }
        // $categories = Ad_category::orderBy('created_at', 'asc')->get();
        $categories = Ad_category::orderBy('order_no', 'asc')->get();
        $countries = Country::get();





        $check_profile_cat_1 = Business_profile::where('user_id', $request->id)->first();
        $uns_data_1 = [];
        if($check_profile_cat_1){
            if($check_profile_cat_1->service_categories){
                if($check_profile_cat_1->service_categories != ''){
                    $uns_data_1 = unserialize($check_profile_cat_1->service_categories);
                }else{
                    $uns_data_1 = [];
                }
            }
        }
        $get__cat_id_1 = [];
        foreach($uns_data_1 as $data_1){
            if (isset($data_1['service__cat'])) {
                $get__cat_id_1[] = $data_1['service__cat'];
            }
        }

        $unique_get__cat_id_1 = [];
        if(isset($get__cat_id_1)){
            $unique_get__cat_id_1 = array_unique($get__cat_id_1);
        }



        $partner = User::where('id',$request->id )->first();

        if($_POST){
            $request->validate([
                'firstname' => ['required', 'string', 'max:255'],
                'lastname' => ['required', 'string', 'max:255'],
                'postcode' => 'required',                       
                'business_name' => 'required',
                'business_address' => 'required',
                'city' =>'required',
                'country' =>'required',
                'business_category' => 'required',
                'business_service' => 'required'
            ]);


            $check_profile_cat = Business_profile::where('user_id', $_POST['user_id'])->first();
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
                User_categories::where('user_id', $_POST['user_id'])->whereNotIn('category_id', $unique_cat_can_not_be_deleted)->delete();
                User_services::where('user_id', $_POST['user_id'])->delete();
            }
            else{
                User_categories::where('user_id', $_POST['user_id'])->delete();
                User_services::where('user_id', $_POST['user_id'])->delete();
            }



            $destinationPath = 'image/user_profile/';
            $img_arr=array();

            $address = urlencode( $_POST['business_address'] .' '. $_POST['postcode'] .' '. $_POST['city'] .' '. $_POST['country'] );
            $url     = "https://maps.googleapis.com/maps/api/geocode/json?address=$address&key=".env('GOOGLE_COMMON_API_KEY');
            $resp    = json_decode( file_get_contents( $url ), true );
            $lat    = $resp['results'][0]['geometry']['location']['lat'] ?? '';
            $long   = $resp['results'][0]['geometry']['location']['lng'] ?? ''; 

            $bus_services=null;
            User::where('id', $_POST['user_id'] )->update([
                'name' => $_POST['firstname'] .' '.$_POST['lastname'],
                'firstname' => $_POST['firstname'] , 
                'lastname' => $_POST['lastname'] ,
                'business_name' => $_POST['business_name'] ,
                'business_phone_number' => $_POST['business_phone_number'] ,
                'business_address' => $_POST['business_address'] ,
                'postcode' => $_POST['postcode'] ,
                'business_address2' => $_POST['business_address_line2'] ,
                'city'=>$_POST['city'],
                'country'=>$_POST['country'],
                'website'=>$_POST['website'],
                'instagram'=>$_POST['instagram'],
                'latitude'=>$lat,
			    'longitude'=>$long,
                'business_company_category' => implode(',', $request->input('business_company_category')),
            ]); 

            if(!empty($_POST['business_category'])) {
                $total_categories=count($_POST['business_category']);
                for($x=0; $x<$total_categories ; $x++){
                    $check = User_categories::where('user_id',$_POST['user_id'])->where('category_id',$_POST['business_category'][$x])->first();
                    if(empty($check)){
                        User_categories::create([
                           'user_id'=>$_POST['user_id'],
                           'category_id'=>$_POST['business_category'][$x]
                        ]);
                    }
                }
            }

            if(!empty($_POST['business_service'])){
                $total_services=count($_POST['business_service']);
                for($x=0; $x<$total_services ; $x++){
                    $checkser = User_services::where('user_id',$_POST['user_id'])->where('service_id',$_POST['business_service'][$x])->first();
                    if(empty($checkser)){
                        User_services::create([
                           'user_id'=>$_POST['user_id'],
                           'service_id'=>$_POST['business_service'][$x]
                        ]);
                    }
                }
            }

            return back()->with('message','Account Updated Successfully.'.$common_cat_msg);
            
            
            //return redirect('/admin/splist')->with('success', 'Account Updated Successfully.'); 
        }

        return view('admin.sp.partner_edit__old',['partner'=>$partner,'services'=>$services,'countries'=>$countries,'categories'=>$categories, 'unique_get__cat_id_1'=>$unique_get__cat_id_1]);            
    }






    public function partner_edit(Request $request, $id)
    {   
        $partner_business_name = '';
        $partner_data = User::where('id', $id)->first();
        return view('admin.sp.partner_edit', compact('partner_data'));            
    }





	public function delete_image(Request $request){
		Business_profile::where('id',$request->id )->update([
					'profile_logo'=>null,
		]); 

		return back()->with('message','Logo deleted!'); 
	}

    public function partner_business_profile_edit__old26jun(Request $request){

        $user = User::where('id',$request->id )->first();

        if(!empty($_POST)){
      
            // $this->validate($request, [
            //     'pf_logo' => 'max:5000',
            // ]);

            $this->validate($request, [
                'pf_logo' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            ], [
                'pf_logo.image' => 'The logo must be an image file.',
                'pf_logo.mimes' => 'The logo must be a file of type: jpeg, png, jpg, gif, svg, or webp.',
                'pf_logo.max' => 'The logo may not be greater than 5 MB in size.',
            ]);
   
            $destinationPath = 'image/user_profile/';
            //---------add profile logo field		
            $logo_input_val=$_POST['hd_pf_logo'];
       
            if ($image = $request->file('pf_logo')) {
                $logo_input = uniqid() . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $logo_input);
                $logo_input_val=$logo_input;
            } 
            //---------add facilitie field
   
            $fac=array();
   
            $all_facilities = Ad_facility::get();
            foreach ($all_facilities as $key=>$faci) {
                if(isset($_POST['facilities'.$key])){
                    $fac[]=$faci->fac_name;
                }
            }

            $destinationPath__product_image = 'image/product/';
            $cat=array();
            $cat1=array();
            foreach($_POST['service_name'] as $ke=>$category){
                $cat1[] = $category['name'];
            }

            $cat_title_only = implode(', ', $cat1);
       
            foreach($_POST['service_name'] as $ke=>$category){


                $product_image_path = '';
                if ($request->hasFile("service_name.$ke.product_image")) {
                    $product_image = $request->file("service_name.$ke.product_image");
                    $unique_name = uniqid() . '_' . time() . '.' . $product_image->getClientOriginalExtension();
                    $product_image_path = $destinationPath__product_image . $unique_name;
                    $product_image->move(public_path($destinationPath__product_image), $unique_name);
                    $cat[$ke]['product_image'] = $unique_name;
                } else {
                    // $cat[$ke]['product_image'] = '';
                    $cat[$ke]['product_image'] = $category['current_image'] ?? '';
                }


                $cat[$ke]['name']=$category['name'];
                $cat[$ke]['hours'] = $category['hours'];
                $cat[$ke]['minutes'] = $category['minutes'];
                $cat[$ke]['price']=$category['cost'];
                $cat[$ke]['price2']  = $category['cost2'];
                $cat[$ke]['length'] = '';
                $cat[$ke]['service_desc']=$category['service_desc'];
                $cat[$ke]['service_type']=$category['service_type'];
                $cat[$ke]['service__cat']=$category['service__cat'];
            }

            $serviceType_Arr = [];
            foreach ($cat as $st_list) {
                $serviceType_Arr[] = $st_list['service_type'];
            }
   
            if (in_array('option1', $serviceType_Arr)) {
                $i_deliver_online_sessions__val = "true";
            }else{
                $i_deliver_online_sessions__val = "false";
            }
   
            if (in_array('option2', $serviceType_Arr)) {
                $i_travel_to_you__val = "true";
            }else{
                $i_travel_to_you__val = "false";
            }
        
            if (in_array('option3', $serviceType_Arr)) {
                $you_travel_to_me__val = "true";
            }else{
                $you_travel_to_me__val = "false";
            }
        
            if (in_array('option4', $serviceType_Arr)) {
                $i_send_products_to_you__val = "true";
            }else{
                $i_send_products_to_you__val = "false";
            }
   
   
            //---------add set_services_selected_day and service_timesloat field
            $days1=array();
            $timesloat=array();
            $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
            foreach ($days as $key=>$day) {
                $total_sloat=count($_POST['start_srv_timesloat'][$day]);
                for($x=0; $x<$total_sloat; $x++){
                    if(!empty($_POST['start_srv_timesloat'][$day][$x]) && !empty($_POST['end_srv_timesloat'][$day][$x])){
                        $timesloat[$day][$x]['start_time']=$_POST['start_srv_timesloat'][$day][$x];
                        $timesloat[$day][$x]['end_time']=$_POST['end_srv_timesloat'][$day][$x];
                    }else{
                        $timesloat[$day]="";
                    }
                }
                if(isset($_POST['set_services_selected_day'.$key])){
                    $days1[]=$day;
                }
            }
                
            User::where('id',$user->id )->update([
                'business_name'=>$request->pf_business_name,
            ]);	

            // custom code start ==============

            $term_title_new = '';

            // cooling_off_period start ==================
            if($request->cooling_off_period){
                $term_title_new .= "<div class='term__new_cop'><h6>Cooling Off Period:</h6>";
                $term_title_new .= "<span class='new_term_point cop d-block'>Customers can cancel their order free of charge and receive a full refund 24 hours after purchase.</span>";
                $term_title_new .= "</div>";
            }
            // cooling_off_period end ==================

            // cancellation_policy start ==================
            if($request->cancellation_policy_1 || $request->cancellation_policy_2){
                $term_title_new .= "<div class='term__new_cp'><h6>Cancellation Policy (not applicable to products):</h6>";
            }
            if($request->cancellation_policy_1){
                $term_title_new .= "<span class='new_term_point cp1 d-block'>".$request->cancellation_policy_1."</span>";
            }
            if($request->cancellation_policy_2){
                $term_title_new .= "<span class='new_term_point cp2 d-block'>".$request->cancellation_policy_2."</span>";
            }
            if($request->cancellation_policy_1 || $request->cancellation_policy_2){
                $term_title_new .= "</div>";
            }
            // cancellation_policy end ==================


            // refund start ==========
            if($request->refund_1 || $request->refund_2){
                $term_title_new .= "<div class='term__new_ref'><h6>Refunds (products only):</h6>";
            }
            if($request->refund_1){
                $term_title_new .= "<span class='new_term_point rf1 d-block'>".$request->refund_1."</span>";
            }
            if($request->refund_2){
                $term_title_new .= "<span class='new_term_point rf2 d-block'>".$request->refund_2."</span>";
            }
            if($request->refund_1 || $request->refund_2){
                $term_title_new .= "</div>";
            }
            // refund end ==========

            // custom code end ==============
   
            $bus_profile = Business_profile::where('user_id',$user->id )->update([
                'profile_logo'=>$logo_input_val,
                'profile_description'=>$request->description,
                'facilities'=>serialize($fac),
                'set_services_selected_day' => serialize($days1), 
                'service_timesloat' => serialize($timesloat),
                'how_to_prepare' => $request->how_to_prepare,
                'how_to_get_there' => $request->how_to_get_there,
                'service_price_per_hour' => $request->service_price_per_hour,
                'service_categories'=>serialize($cat),
                'service_categories_title'=>$cat_title_only,
                'i_deliver_online_sessions'=>$i_deliver_online_sessions__val,
                'i_travel_to_you'=>$i_travel_to_you__val,
                'you_travel_to_me'=>$you_travel_to_me__val,
                'i_send_products_to_you'=>$i_send_products_to_you__val,
                'contact_name'=>$request->pf_contact_name,
                'online_services'=>$request->online,
                'come_to_me_services'=>$request->fixed,
                'with_a_location_services'=>$request->mobile,
                'terms_title'=>$term_title_new,
                'search_keyword'=>$request->search_keyword,
                'fb_link'=>$request->fb_link,
                'insta_link'=>$request->insta_link,
                'in_link'=>$request->in_link,
            ]);	
   
            $profile_id=$user->Business_profile->id;
            User_slot::where('profile_id', $profile_id)->delete();
   
            $a = $cat;
            $b = $timesloat;

            

			if($a && $b){
                $timeSlots = [];



                foreach ($b as $day => $timeRanges) {
                    if (is_array($timeRanges)) {
                        foreach ($timeRanges as $timeRange) {
                            $startTime = strtotime($timeRange["start_time"]);
                            $endTime = strtotime($timeRange["end_time"]);
                            
                            foreach ($a as $service) {
                                $interval = ($service["hours"] * 3600) + ($service["minutes"] * 60);
                                $serviceType = $service["service_type"];
                                
                                $currentStartTime = $startTime;
                                // while ($currentStartTim < $endTime) {
                                while ($currentStartTime + $interval <= $endTime) { // end time not exceeds
                                    $slotStartTime = date('H:i', $currentStartTime);
                                    $slotEndTime = date('H:i', $currentStartTime + $interval);
                                    
                                    $timeSlots[$day][$serviceType][] = [
                                        "start_time" => $slotStartTime,
                                        "end_time" => $slotEndTime,
                                    ];
                                    
                                    $currentStartTime += $interval;
                                }
                            }
                        }
                    }
                }




                // foreach ($b as $day => $timeRanges) {
                //     if (is_array($timeRanges)) {
                //         foreach ($timeRanges as $timeRange) {
                //             $startTime = strtotime($timeRange["start_time"]);
                //             $endTime = strtotime($timeRange["end_time"]);
                
                //             //  foreach ($a as $service) {
                //             // 	$serviceType = $service["service_type"];
                //             // 	$interval = ($service["hours"] * 3600) + ($service["minutes"] * 60);
                //             //  $current = $startTime;
                
                //             while ($startTime < $endTime) {
                //                 // Output or use the time slot as needed
                //                 // echo "Slot: $slotStartTime - $slotEndTime<br>";
                //                 foreach ($a as $service) {
                //                     $interval = ($service["hours"] * 3600) + ($service["minutes"] * 60);
                //                     $slotStartTime = date('H:i', $startTime);
                //                     $slotEndTime = date('H:i', $startTime + $interval);
                //                     $serviceType = $service["service_type"];
                //                     $timeSlots[$day][$serviceType][] = [
                //                         "start_time" => $slotStartTime,
                //                         "end_time" => $slotEndTime,
                //                     ];
                //                     // Increment the start time for the next slot
                //                 }
                //                 $startTime += $interval;


                //                 // // Check if the service hours can fit within the time slot
                //                 // if ($interval <= ($endTime - $current)) {
                //                 //     $slotEndTime = $current + $interval;
                
                //                 //     // Check if the generated time slot is not zero-duration and does not exceed the service hours
                //                 //     if ($slotEndTime > $current && $slotEndTime <= $endTime) {
                //                 //         $timeSlots[$day][$serviceType][] = [
                //                 //             "start_time" => date("H:i", $current),
                //                 //             "end_time" => date("H:i", $slotEndTime),
                //                 //         ];
                //                 //     }
                //                 // }

                //             }
                //         }
                //     }
                // }	
                
                


		    }

						
            $dataToSave = [];
            foreach ($timeSlots as $day => $services) {
                foreach ($services as $serviceType => $timeSlots) {
                    foreach ($timeSlots as $timeSlot) {
                        if($serviceType == 'option1'){
                            $serviceType = '0';
                        }
                        if($serviceType == 'option2'){
                            $serviceType = '1';
                        }
                        if($serviceType == 'option3'){
                            $serviceType = '2';
                        }
                        if($serviceType == 'option4'){
                            $serviceType = '2';
                        }

                        if($serviceType == '2'){

                        }else{
                            $dataToSave[] = [
                                'user_id' => $user->id,
                                'service_type' => $serviceType,
                                'day' => $day,
                                'start' => $timeSlot['start_time'],
                                'end' => $timeSlot['end_time'],
                            ];
                        }


                        // $dataToSave[] = [
                        //     'user_id' => $user->id,
                        //     'service_type' => $serviceType,
                        //     'day' => $day,
                        //     'start' => $timeSlot['start_time'],
                        //     'end' => $timeSlot['end_time'],
                        // ];

                    }
                }
            }

            foreach ($dataToSave as $key => $dataToSave_data) {
                User_slot::create([
                    'profile_id'=>$profile_id,
                    'service_index'=>$dataToSave_data['service_type'],
                    'day'=>$dataToSave_data['day'],
                    'start_time'=>$dataToSave_data['start'],
                    'end_time'=>$dataToSave_data['end']
                ]);
            }

            return redirect()->back()->with('message','Update Profile Successfully');
        }

        $facilities = Ad_facility::get();
        $profile=$user->Business_profile;
        $gallery=Business_gallery::where('user_id',$user->id)->get();
	  
        return view('admin.sp.partner_business_profile_edit',['profile'=>$profile,'gallery'=>$gallery,'facilities'=>$facilities]); 

    }





    public function partner_business_profile_edit__old(Request $request){

        $user = User::where('id',$request->id )->first();

        if(!empty($_POST)){
			$this->validate($request, [
				'pf_logo' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
			], [
				'pf_logo.image' => 'The logo must be an image file.',
				'pf_logo.mimes' => 'The logo must be a file of type: jpeg, png, jpg, gif, svg, or webp.',
				'pf_logo.max' => 'The logo may not be greater than 5 MB in size.',
			]);

			if($request->online && $request->fixed){
				return redirect()->back()->with('error','You can not select online service with location service');
			}

			if($request->fixed && $request->mobile){
				return redirect()->back()->with('error','You can not select online service with location service');
			}

		
			$destinationPath = 'image/user_profile/';		
			$logo_input_val=$_POST['hd_pf_logo'];
			if ($image = $request->file('pf_logo')) {
				$logo_input = uniqid() . "." . $image->getClientOriginalExtension();
				$image->move($destinationPath, $logo_input);
				$logo_input_val=$logo_input;
			} 

			$fac=array();

			$all_facilities = Ad_facility::get();;
			foreach ($all_facilities as $key=>$faci) {
				if(isset($_POST['facilities'.$key])){
					$fac[]=$faci->fac_name;
				}
			}


			$destinationPath__product_image = 'image/product/';
			$cat=array();
			$cat1=array();

			foreach($_POST['service_name'] as $ke=>$category){
				$cat1[] = $category['name'];
			}

			$cat_title_only = implode(', ', $cat1);
			if(isset($_POST['service_name']) && !empty($_POST['service_name'])){

				$service_names = array_values($_POST['service_name']);

				foreach($service_names as $ke=>$category){

                    if (!empty($category['name'])) {

                        $product_image_path = '';
                        if ($request->hasFile("service_name.$ke.product_image")) {
                            $product_image = $request->file("service_name.$ke.product_image");
                            $unique_name = uniqid() . '_' . time() . '.' . $product_image->getClientOriginalExtension();
                            $product_image_path = $destinationPath__product_image . $unique_name;
                            $product_image->move(public_path($destinationPath__product_image), $unique_name);
                            $cat[$ke]['product_image'] = $unique_name;
                        } else {
                            if(isset($category['current_image']) && $category['current_image'] != 'undefined') {
                                $cat[$ke]['product_image'] = $category['current_image'] ?? '';
                            }else{
                                $cat[$ke]['product_image'] = '';
                            }
                        }

                        if(isset($category['hours']) && $category['hours'] != ''){
                            $__hours = $category['hours'];
                        }else{
                            $__hours = '01';
                        }

                        if(isset($category['minutes']) && $category['minutes'] != ''){
                            $__min = $category['minutes'];
                        }else{
                            $__min = '00';
                        }

                        $service_subscription = 0;
                        if(isset($category['service_subscription']) && $category['service_subscription'] != ''){
                            $service_subscription = $category['service_subscription'];
                        }else{
                            $service_subscription = 0;
                        }


                        $product_form = 0;
                        if($category['service_type'] == 'option4'){ // option4 is product option
                            if(isset($category['product_form']) && $category['product_form'] != '' && $category['product_form'] != '0'){
                                $product_form = $category['product_form'];
                            }else{
                                $product_form = 0;
                            }
                        }


                        $business_company_category = '';
                        if(isset($category['business_company_category']) && $category['business_company_category'] != ''){
                            $business_company_category = $category['business_company_category'];
                        }else{
                            $business_company_category = '';
                        }


                        $cat[$ke]['name']=$category['name'];
                        $cat[$ke]['hours'] = $__hours;
                        $cat[$ke]['minutes'] = $__min;
                        $cat[$ke]['price'] = $category['cost'];
                        $cat[$ke]['price2']  = $category['cost2'];
                        $cat[$ke]['length']  = '';
                        $cat[$ke]['service_desc']=$category['service_desc'];
                        $cat[$ke]['service_type']=$category['service_type'];
                        $cat[$ke]['service__cat']=$category['service__cat'];
                        $cat[$ke]['service__ser']=$category['service__ser'];
                        $cat[$ke]['search_description']=$category['search_description'];
                        $cat[$ke]['service_subscription']=$service_subscription;
                        $cat[$ke]['product_form']=$product_form;
                        $cat[$ke]['business_company_category']=$business_company_category;

                        // $cat[$ke] = [
						// 	'name' => $category['name'],
						// 	'hours' => $__hours,
						// 	'minutes' => $__min,
						// 	'price' => $category['cost'],
						// 	'price2' => $category['cost2'],
						// 	'length' => '',
						// 	'service_desc' => $category['service_desc'],
						// 	'service_type' => $category['service_type'],
						// 	'service__cat' => $category['service__cat'],
						// 	'service__ser' => $category['service__ser'],
						// 	'search_description' => $category['search_description'],
						// 	'service_subscription' => $service_subscription,
						// 	'product_form' => $product_form,
						// 	'business_company_category' => $business_company_category
						// ];

                    }    
				}

                $cat = array_values($cat);

			}
			


			$serviceType_Arr = [];
			foreach ($cat as $st_list) {
				$serviceType_Arr[] = $st_list['service_type'];
			}

			if (in_array('option1', $serviceType_Arr)) {
				$i_deliver_online_sessions__val = "true";
			}else{
				$i_deliver_online_sessions__val = "false";
			}

			if (in_array('option2', $serviceType_Arr)) {
				$i_travel_to_you__val = "true";
			}else{
				$i_travel_to_you__val = "false";
			}

			if (in_array('option3', $serviceType_Arr)) {
				$you_travel_to_me__val = "true";
			}else{
				$you_travel_to_me__val = "false";
			}

			if (in_array('option4', $serviceType_Arr)) {
				$i_send_products_to_you__val = "true";
			}else{
				$i_send_products_to_you__val = "false";
			}


			$days1=array();
			$timesloat=array();
			$days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
			foreach ($days as $key=>$day) {
				$total_sloat=count($_POST['start_srv_timesloat'][$day]);
				for($x=0; $x<$total_sloat; $x++){
					if(!empty($_POST['start_srv_timesloat'][$day][$x]) && !empty($_POST['end_srv_timesloat'][$day][$x])){
						$timesloat[$day][$x]['start_time']=$_POST['start_srv_timesloat'][$day][$x];
						$timesloat[$day][$x]['end_time']=$_POST['end_srv_timesloat'][$day][$x];
					}else{
						$timesloat[$day]="";
					}
				}
				if(isset($_POST['set_services_selected_day'.$key])){
					$days1[]=$day;
				}
			}
			
			User::where('id',$user->id)->update([
				'business_name'=>$request->pf_business_name,
			]);	


			$term_title_new = '';
			// cooling_off_period start ==================
			if($request->cooling_off_period){
				$term_title_new .= "<div class='term__new_cop'><h6>Cooling Off Period:</h6>";
				$term_title_new .= "<span class='new_term_point cop d-block'>Customers can cancel their order free of charge and receive a full refund 24 hours after purchase.</span>";
				$term_title_new .= "</div>";
			}
			// cooling_off_period end ==================

			// cancellation_policy start ==================
			if(($request->cancellation_policy_1 && $request->cancellation_policy_1 != 'undefined') || ($request->cancellation_policy_2 && $request->cancellation_policy_2 != 'undefined')){
				$term_title_new .= "<div class='term__new_cp'><h6>Cancellation Policy:</h6>";
			}
			if($request->cancellation_policy_1 && $request->cancellation_policy_1 != 'undefined'){
				$term_title_new .= "<span class='new_term_point cp1 d-block'>".$request->cancellation_policy_1."</span>";
			}
			if($request->cancellation_policy_2 && $request->cancellation_policy_2 != 'undefined'){
				$term_title_new .= "<span class='new_term_point cp2 d-block'>".$request->cancellation_policy_2."</span>";
			}
			if(($request->cancellation_policy_1 && $request->cancellation_policy_1 != 'undefined') || ($request->cancellation_policy_2 && $request->cancellation_policy_2 != 'undefined')){
				$term_title_new .= "</div>";
			}
			// cancellation_policy end ==================


			// refund start ==========
			if(($request->refund_1 && $request->refund_1 != 'undefined') || ($request->refund_2 && $request->refund_2 != 'undefined')){
				$term_title_new .= "<div class='term__new_ref'><h6>Refunds:</h6>";
			}
			if($request->refund_1 && $request->refund_1 != 'undefined'){
				$term_title_new .= "<span class='new_term_point rf1 d-block'>".$request->refund_1."</span>";
			}
			if($request->refund_2 && $request->refund_2 != 'undefined'){
				$term_title_new .= "<span class='new_term_point rf2 d-block'>".$request->refund_2."</span>";
			}
			if(($request->refund_1 && $request->refund_1 != 'undefined') || ($request->refund_2 && $request->refund_2 != 'undefined')){
				$term_title_new .= "</div>";
			}
			// refund end ==========


			// if the selected option is product type then make null value of  set_services_selected_day, service_timesloat, facilities, how_to_prepare, how_to_get_there
			$i_deliver_online_sessions__val__final = $request->i_deliver_online_sessions;
			$i_travel_to_you__val__final = $request->i_travel_to_you;
			$you_travel_to_me__val__final = $request->you_travel_to_me;
			$i_send_products_to_you__val__final = $request->i_send_products_to_you;

			if($i_send_products_to_you__val__final == "true" && ($i_deliver_online_sessions__val__final == "false" || $i_deliver_online_sessions__val__final == null) && ($i_travel_to_you__val__final == "false" || $i_travel_to_you__val__final == null) && ($you_travel_to_me__val__final == "false" || $you_travel_to_me__val__final == null)){
				$how_to_prepare = null;
				$how_to_get_there = null; 
				$facilities = null;
				$set_services_selected_day = null;
				$service_timesloat = null;
			}else{
				$how_to_prepare = $request->how_to_prepare;
				$how_to_get_there = $request->how_to_get_there;
				$facilities = serialize($fac);
				$set_services_selected_day = serialize($days1); 
				$service_timesloat = serialize($timesloat);
			}

			

			if($request->i_deliver_online_sessions == null){
				$i_deliver_online_sessions__final_val = 'false';
			}else{
				$i_deliver_online_sessions__final_val = $request->i_deliver_online_sessions;
			}

			if($request->i_travel_to_you == null){
				$i_travel_to_you__final_val = 'false';
			}else{
				$i_travel_to_you__final_val = $request->i_travel_to_you;
			}

			if($request->you_travel_to_me == null){
				$you_travel_to_me__final_val = 'false';
			}else{
				$you_travel_to_me__final_val = $request->you_travel_to_me;
			}

			if($request->i_send_products_to_you == null){
				$i_send_products_to_you__final_val = 'false';
			}else{
				$i_send_products_to_you__final_val = $request->i_send_products_to_you;
			}

	
			$bus_profile = Business_profile::where('user_id',$user->id )->update([
				'profile_logo'=>$logo_input_val,
				'profile_description'=>$request->description,
				'facilities'=>$facilities,
				'set_services_selected_day' => $set_services_selected_day, 
				'service_timesloat' => $service_timesloat,
				'how_to_prepare' => $how_to_prepare,
				'how_to_get_there' => $how_to_get_there,
				'service_price_per_hour' => $request->service_price_per_hour,
				'service_categories'=>serialize($cat),
				'service_categories_title'=>$cat_title_only,
				'i_deliver_online_sessions'=>$i_deliver_online_sessions__final_val,
				'i_travel_to_you'=>$i_travel_to_you__final_val,
				'you_travel_to_me'=>$you_travel_to_me__final_val,
				'i_send_products_to_you'=>$i_send_products_to_you__final_val,
				'contact_name'=>$request->pf_contact_name,
				'online_services'=>$request->online,
				'come_to_me_services'=>$request->fixed,
				'with_a_location_services'=>$request->mobile,
				'terms_title'=>$term_title_new,
				'search_keyword'=>$request->search_keyword,
				'fb_link'=>$request->fb_link,
				'insta_link'=>$request->insta_link,
				'in_link'=>$request->in_link
			]);	

			$profile_id=$user->Business_profile->id;
			User_slot::where('profile_id',$profile_id )->update([
				'valid'=> 1, 
			]); 


			$a = $cat;
			$b = $timesloat;
			if($a && $b){
				$timeSlots = [];
				foreach ($b as $day => $timeRanges) {
					if (is_array($timeRanges)) {
						foreach ($timeRanges as $timeRange) {
							$startTime = strtotime($timeRange["start_time"]);
							$endTime = strtotime($timeRange["end_time"]);
							foreach ($a as $service) {
								$interval = ($service["hours"] * 3600) + ($service["minutes"] * 60);
								$serviceType = $service["service_type"];
								$currentStartTime = $startTime;
								while ($currentStartTime + $interval <= $endTime) {
									$slotStartTime = date('H:i', $currentStartTime);
									$slotEndTime = date('H:i', $currentStartTime + $interval);
									$timeSlots[$day][$serviceType][] = [
										"start_time" => $slotStartTime,
										"end_time" => $slotEndTime,
									];
									$currentStartTime += $interval;
								}
							}
						}
					}
				}

			}

						
			$dataToSave = [];
			foreach ($timeSlots as $day => $services) {
				foreach ($services as $serviceType => $timeSlots) {
					foreach ($timeSlots as $timeSlot) {
						if($serviceType == 'option1'){
							$serviceType = '0';
						}
						if($serviceType == 'option2'){
							$serviceType = '1';
						}
						if($serviceType == 'option3'){
							$serviceType = '2';
						}
						if($serviceType == 'option4'){
							$serviceType = '3';
						}
				
						if($serviceType == '3'){

						}else{
							$dataToSave[] = [
								'user_id' => $user->id,
								'service_type' => $serviceType,
								'day' => $day,
								'start' => $timeSlot['start_time'],
								'end' => $timeSlot['end_time'],
							];
						}

					}
				}
			}

			foreach ($dataToSave as $key => $dataToSave_data) {
				User_slot::create([
					'profile_id'=>$profile_id,
					'service_index'=>$dataToSave_data['service_type'],
					'day'=>$dataToSave_data['day'],
					'start_time'=>$dataToSave_data['start'],
					'end_time'=>$dataToSave_data['end']
				]);
			}
				
			return redirect()->back()->with('message','Update Profile Successfully');
		}

		$facilities = Ad_facility::get();
		$profile = $user->Business_profile;
		$gallery = Business_gallery::where('user_id', $user->id)->get();



        // get the business company category
		$business_company_category = [];
		$business_company_category_comma = User::where('id', $request->id)->select('business_company_category')->first();	
		if($business_company_category_comma->business_company_category != null && $business_company_category_comma->business_company_category != ''){
			$business_company_category = explode(',', $business_company_category_comma->business_company_category);
		}


        return view('admin.sp.partner_business_profile_edit__old',['profile'=>$profile,'gallery'=>$gallery,'facilities'=>$facilities, 'business_company_category'=> $business_company_category]); 

    }




    public function partner_business_profile_edit(Request $request){

        function cleanHtml($html) {
			if (empty($html)) {
				return '';
			}
    		libxml_use_internal_errors(true); // Suppress HTML warnings
    		$dom = new DOMDocument();
			// Load the HTML safely
			$loaded = $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
			if (!$loaded) {
				return $html;
			}
    		$xpath = new DOMXPath($dom);
			// Remove class attributes
			foreach ($xpath->query('//*[@class]') as $node) {
				$node->removeAttribute('class');
			}
			// Remove style attributes
			foreach ($xpath->query('//*[@style]') as $node) {
				$node->removeAttribute('style');
			}
			// Remove <font> tags, keep content
			while (($fontTags = $xpath->query('//font'))->length) {
				foreach ($fontTags as $font) {
					$fragment = $dom->createDocumentFragment();
					while ($font->firstChild) {
						$fragment->appendChild($font->firstChild);
					}
					$font->parentNode->replaceChild($fragment, $font);
				}
			}
			// Remove <span> tags, keep content
			while (($spanTags = $xpath->query('//span'))->length) {
				foreach ($spanTags as $span) {
					$fragment = $dom->createDocumentFragment();
					while ($span->firstChild) {
						$fragment->appendChild($span->firstChild);
					}
					$span->parentNode->replaceChild($fragment, $span);
				}
			}
			// Extract cleaned HTML content
			$body = $dom->getElementsByTagName('body')->item(0);
			$cleanedHtml = '';
			if ($body) {
				foreach ($body->childNodes as $child) {
					$cleanedHtml .= $dom->saveHTML($child);
				}
			} else {
				$cleanedHtml = $dom->saveHTML();
			}
			// Remove the <?xml ... declaration
			$cleanedHtml = preg_replace('/^<\?xml[^>]+>\s*/', '', $cleanedHtml);
    		return $cleanedHtml;
		}

        $user = User::where('id',$request->id )->first();

        if(!empty($_POST)){

			$this->validate($request, [
				'pf_logo' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
			], [
				'pf_logo.image' => 'The logo must be an image file.',
				'pf_logo.mimes' => 'The logo must be a file of type: jpeg, png, jpg, gif, svg, or webp.',
				'pf_logo.max' => 'The logo may not be greater than 5 MB in size.',
			]);

			if($request->online && $request->fixed){
				return redirect()->back()->with('error','You can not select online service with location service');
			}

			if($request->fixed && $request->mobile){
				return redirect()->back()->with('error','You can not select online service with location service');
			}

            User::where('id', $user->id)->update(['order_journey'=> $request->order_journey]);
		
			$destinationPath = 'image/user_profile/';		
			$logo_input_val=$_POST['hd_pf_logo'];
			if ($image = $request->file('pf_logo')) {
				$logo_input = uniqid() . "." . $image->getClientOriginalExtension();
				$image->move($destinationPath, $logo_input);
				$logo_input_val=$logo_input;
			} 

			$fac=array();

			$all_facilities = Ad_facility::get();;
			foreach ($all_facilities as $key=>$faci) {
				if(isset($_POST['facilities'.$key])){
					$fac[]=$faci->fac_name;
				}
			}


			// $destinationPath__product_image = 'image/product__clone/';
			$destinationPath__product_image = 'image/product/';
			$cat=array();
			$cat1=array();

			foreach($_POST['service_name'] as $ke=>$category){
				$cat1[] = $category['name'];
			}

			$cat_title_only = implode(', ', $cat1);

			if(isset($_POST['service_name']) && !empty($_POST['service_name'])){

				$service_names = array_values($_POST['service_name']);

				foreach($service_names as $ke=>$category){

                    if(isset($category['name']) && $category['name'] != ''){

                        // ======================== image 0 ===============================
                        $product_image_path = '';
                        if ($request->hasFile("service_name.$ke.product_image")) {
                            $product_image = $request->file("service_name.$ke.product_image");
                            $unique_name = uniqid() . '_' . time() . '.' . $product_image->getClientOriginalExtension();
                            $product_image_path = $destinationPath__product_image . $unique_name;
                            $product_image->move(public_path($destinationPath__product_image), $unique_name);
                            $cat[$ke]['product_image'] = $unique_name;
                        } else {
                            if(isset($category['current_image']) && $category['current_image'] != 'undefined') {
                                $cat[$ke]['product_image'] = $category['current_image'] ?? '';
                            }else{
                                $cat[$ke]['product_image'] = '';
                            }
                        }

                        // ======================== image 1 ===============================
                        $product_image_path_1 = '';
                        if ($request->hasFile("service_name.$ke.product_image_1")) {
                            $product_image_1 = $request->file("service_name.$ke.product_image_1");
                            $unique_name_1 = uniqid() . '_' . time() . '.' . $product_image_1->getClientOriginalExtension();
                            $product_image_path_1 = $destinationPath__product_image . $unique_name_1;
                            $product_image_1->move(public_path($destinationPath__product_image), $unique_name_1);
                            $cat[$ke]['product_image_1'] = $unique_name_1;
                        } else {
                            if(isset($category['current_image_1']) && $category['current_image_1'] != 'undefined') {
                                $cat[$ke]['product_image_1'] = $category['current_image_1'] ?? '';
                            }else{
                                $cat[$ke]['product_image_1'] = '';
                            }
                        }

                        // ======================== image 2 ===============================
                        $product_image_path_2 = '';
                        if ($request->hasFile("service_name.$ke.product_image_2")) {
                            $product_image_2 = $request->file("service_name.$ke.product_image_2");
                            $unique_name_2 = uniqid() . '_' . time() . '.' . $product_image_2->getClientOriginalExtension();
                            $product_image_path_2 = $destinationPath__product_image . $unique_name_2;
                            $product_image_2->move(public_path($destinationPath__product_image), $unique_name_2);
                            $cat[$ke]['product_image_2'] = $unique_name_2;
                        } else {
                            if(isset($category['current_image_2']) && $category['current_image_2'] != 'undefined') {
                                $cat[$ke]['product_image_2'] = $category['current_image_2'] ?? '';
                            }else{
                                $cat[$ke]['product_image_2'] = '';
                            }
                        }

                        // ======================== image 3 ===============================
                        $product_image_path_3 = '';
                        if ($request->hasFile("service_name.$ke.product_image_3")) {
                            $product_image_3 = $request->file("service_name.$ke.product_image_3");
                            $unique_name_3 = uniqid() . '_' . time() . '.' . $product_image_3->getClientOriginalExtension();
                            $product_image_path_3 = $destinationPath__product_image . $unique_name_3;
                            $product_image_3->move(public_path($destinationPath__product_image), $unique_name_3);
                            $cat[$ke]['product_image_3'] = $unique_name_3;
                        } else {
                            if(isset($category['current_image_3']) && $category['current_image_3'] != 'undefined') {
                                $cat[$ke]['product_image_3'] = $category['current_image_3'] ?? '';
                            }else{
                                $cat[$ke]['product_image_3'] = '';
                            }
                        }

                        // ======================== image 4 ===============================
                        $product_image_path_4 = '';
                        if ($request->hasFile("service_name.$ke.product_image_4")) {
                            $product_image_4 = $request->file("service_name.$ke.product_image_4");
                            $unique_name_4 = uniqid() . '_' . time() . '.' . $product_image_4->getClientOriginalExtension();
                            $product_image_path_4 = $destinationPath__product_image . $unique_name_4;
                            $product_image_4->move(public_path($destinationPath__product_image), $unique_name_4);
                            $cat[$ke]['product_image_4'] = $unique_name_4;
                        } else {
                            if(isset($category['current_image_4']) && $category['current_image_4'] != 'undefined') {
                                $cat[$ke]['product_image_4'] = $category['current_image_4'] ?? '';
                            }else{
                                $cat[$ke]['product_image_4'] = '';
                            }
                        }




                        if(isset($category['hours']) && $category['hours'] != ''){
                            $__hours = $category['hours'];
                        }else{
                            $__hours = '01';
                        }

                        if(isset($category['minutes']) && $category['minutes'] != ''){
                            $__min = $category['minutes'];
                        }else{
                            $__min = '00';
                        }

                        $service_subscription = 0;
                        if(isset($category['service_subscription']) && $category['service_subscription'] != '0'){
                            $service_subscription = $category['service_subscription'];
                        }else{
                            $service_subscription = 0;
                        }


                        $service_redeem_url = '';
                        if(isset($category['redeem_url']) && $category['redeem_url'] != '' && $request->order_journey == 1){
                            $service_redeem_url = str_contains($category['redeem_url'], '://') ? $category['redeem_url'] : 'https://'.$category['redeem_url'];
                        }else{
                            $service_redeem_url = '';
                        }

                        $product_form = 0;
                        if($category['service_type'] == 'option4'){ // option4 is product option
                            if(isset($category['product_form']) && $category['product_form'] != '' && $category['product_form'] != '0'){
                                $product_form = $category['product_form'];
                            }else{
                                $product_form = 0;
                            }
                        }

                        $business_company_category = '';
                        if(isset($category['business_company_category']) && $category['business_company_category'] != ''){
                            $business_company_category = $category['business_company_category'];
                        }else{
                            $business_company_category = '';
                        }




                        $detail_feature = '';
                        if(isset($category['detail_feature']) && $category['detail_feature'] != ''){
                            $detail_feature = $category['detail_feature'];
                        }else{
                            $detail_feature = '';
                        }

                        $purchase_info = '';
                        if(isset($category['purchase_info']) && $category['purchase_info'] != ''){
                            $purchase_info = $category['purchase_info'];
                        }else{
                            $purchase_info = '';
                        }

                        $refund = '';
                        if(isset($category['refund']) && $category['refund'] != ''){
                            $refund = $category['refund'];
                        }else{
                            $refund = '';
                        }

                        $shipping_return = '';
                        if(isset($category['shipping_return']) && $category['shipping_return'] != ''){
                            $shipping_return = $category['shipping_return'];
                        }else{
                            $shipping_return = '';
                        }



                        $shipping_minimum_days = '';
                        if(isset($category['shipping_minimum_days']) && $category['shipping_minimum_days'] != ''){
                            $shipping_minimum_days = $category['shipping_minimum_days'];
                        }else{
                            $shipping_minimum_days = '';
                        }

                        $shipping_maximum_days = '';
                        if(isset($category['shipping_maximum_days']) && $category['shipping_maximum_days'] != ''){
                            $shipping_maximum_days = $category['shipping_maximum_days'];
                        }else{
                            $shipping_maximum_days = '';
                        }

                        $shipping_chargeable = '';
                        if(isset($category['shipping_chargeable']) && $category['shipping_chargeable'] == '1'){
                            $shipping_chargeable = $category['shipping_chargeable'];
                        }else{
                            $shipping_chargeable = '';
                        }

                        $shipping_cost = '';
                        if(isset($category['shipping_cost']) && $category['shipping_cost'] != ''){
                            $shipping_cost = $category['shipping_cost'];
                        }else{
                            $shipping_cost = '';
                        }


                        $gender_type = '';
                        if(isset($category['gender_type']) && $category['gender_type'] != ''){
                            $gender_type = $category['gender_type'];
                        }else{
                            $gender_type = '';
                        }



                        $cost = '';
                        $cost2 = '';
                        if(isset($category['cost']) && $category['cost'] != ''){
                            $cost = $category['cost'];
                            $cost2 = $category['cost2'];
                        }else{
                            $cost = '';
                            $cost2 = '';
                        }


                        // check vat is enabled for this partner
                        $is_vat_enabled = 0;
                        $vat = 0.2;
                        $get_vat = Bank_detail::where('user_id', $user->id)->first();
                        if($get_vat){
                            if($get_vat->vat != '' && $get_vat->vat != null){
                                $is_vat_enabled = 1;
                            }
                        }


                        $cat[$ke]['name']=$category['name'];
                        $cat[$ke]['gender_type']=$gender_type;
                        $cat[$ke]['redeem_url']=$service_redeem_url;
                        $cat[$ke]['hours'] = $__hours;
                        $cat[$ke]['minutes'] = $__min;
                        $cat[$ke]['price'] = $cost;
                        $cat[$ke]['price2']  = $cost2;
                        $cat[$ke]['length']  = '';
                        $cat[$ke]['service_desc']=$category['service_desc'];
                        $cat[$ke]['service_type']=$category['service_type'];

                        // $cat[$ke]['service__cat']=$category['service__cat'];
                        // $cat[$ke]['service__ser']=$category['service__ser'];

                        $cat[$ke]['service__cat']=!empty($category['service__cat']) && is_array($category['service__cat']) ? implode(',', $category['service__cat']) : '';
                        $cat[$ke]['service__ser']=!empty($category['service__ser']) && is_array($category['service__ser']) ? implode(',', $category['service__ser']) : '';

                        $cat[$ke]['search_description']=$category['search_description'];
                        $cat[$ke]['service_subscription']=$service_subscription;
                        $cat[$ke]['product_form']=$product_form;
                        $cat[$ke]['business_company_category']=$business_company_category;
                        $cat[$ke]['detail_feature']=cleanHtml($detail_feature);
                        $cat[$ke]['purchase_info']=cleanHtml($purchase_info);
                        $cat[$ke]['refund']=cleanHtml($refund);
                        $cat[$ke]['shipping_return']=cleanHtml($shipping_return);
                        $cat[$ke]['shipping_minimum_days']=$shipping_minimum_days;
                        $cat[$ke]['shipping_maximum_days']=$shipping_maximum_days;
                        $cat[$ke]['shipping_chargeable']=$shipping_chargeable;
                        $cat[$ke]['shipping_cost']=$shipping_cost;
                        $cat[$ke]['is_vat_enabled_main']=isset($category['is_vat_enabled_main']) && $category['is_vat_enabled_main'] != '' ? $category['is_vat_enabled_main'] : 'yes';


                        // Handle Multi-location Data
                        if (isset($category['multi_location']) && !empty($category['multi_location'])) {

                            $cat[$ke]['is_multi_location_enabled'] = 1;
                            foreach ($category['multi_location']['cost'] as $loc_key => $cost) {
                                $cat[$ke]['multi_location']['cost'][$loc_key] = $cost;
                                // Address breakdown
                                $cat[$ke]['multi_location']['address'][$loc_key] = [
                                    'full_address' => $category['multi_location']['address'][$loc_key]['full_address'] ?? '',
                                    'business_address' => $category['multi_location']['address'][$loc_key]['business_address'] ?? '',
                                    'city' => $category['multi_location']['address'][$loc_key]['city'] ?? '',
                                    'country' => $category['multi_location']['address'][$loc_key]['country'] ?? '',
                                    'postcode' => $category['multi_location']['address'][$loc_key]['postcode'] ?? ''
                                ];
                                // Save revenue split inside the multi-location data
                                if (isset($category['multi_location']['revenue_split'][$loc_key])) {
                                    $revenue_split = $category['multi_location']['revenue_split'][$loc_key];


                                    if (empty($revenue_split['partner_perc'])) {
                                        $cat[$ke]['multi_location']['revenue_split'][$loc_key] = []; // Set revenue_split to blank if partner_perc is blank
                                    } else {

                                        // =================== Update the revenue_split as per partner price start ===================

                                        $enable_vat = 'yes';

                                        if(isset($revenue_split['is_vat_enabled']) && $revenue_split['is_vat_enabled'] == 'no'){

                                            $full_cut_price = number_format(round($cost, 2), 2); // Vat not added
        
                                            // Calculate actual price with sale percentage and add VAT not added
                                            $sale_perc = $revenue_split['sale_perc'] ?? '';
                                            $actual_price = $cost - ($cost * ($sale_perc / 100));
                                            $actual_price = number_format(round($actual_price, 2), 2);

                                            $enable_vat = 'no';

                                        }else{
                                            $full_cut_price = number_format(round($cost + ($cost * $vat), 2), 2); // Always add VAT

                                            // Calculate actual price with sale percentage and VAT
                                            $sale_perc = $revenue_split['sale_perc'] ?? '';
                                            $actual_price = $cost - ($cost * ($sale_perc / 100));
                                            $actual_price = number_format(round($actual_price + ($actual_price * $vat), 2), 2);

                                            $enable_vat = 'yes';
                                        }

                                        

                                        // Calculate partner amount
                                        $partner_perc = $revenue_split['partner_perc'] ?? '';
                                        $partner_amount = number_format(round($cost * ($partner_perc / 100), 2), 2);

                                        // If VAT is enabled, add VAT to partner amount
                                        if ($is_vat_enabled == 1) {
                                            $partner_amount = number_format(round($partner_amount + ($partner_amount * $vat), 2), 2);
                                        }

                                        // Calculate Bocoflex amount
                                        $boco_perc = $revenue_split['boco_perc'] ?? '';
                                        $bocoflex_amount = number_format(round($cost * ($boco_perc / 100), 2), 2);

                                        // =================== Update the revenue_split as per partner price end ===================

                                        $cat[$ke]['multi_location']['revenue_split'][$loc_key] = [
                                            'partner_perc' => $partner_perc,
                                            'boco_perc' => $boco_perc,
                                            'sale_perc' => $sale_perc,
                                            'full_price' => $full_cut_price,
                                            'actual_price' => $actual_price,
                                            'partner_amount' => $partner_amount,
                                            'bocoflex_amount' => $bocoflex_amount,
                                            'is_vat_enabled' => $enable_vat,
                                        ];



                                    }


                                } else {
                                    $cat[$ke]['multi_location']['revenue_split'][$loc_key] = [];
                                }
                            }
                        } else {
                            // If multi_location data is not present
                            $cat[$ke]['is_multi_location_enabled'] = 0;
                            $cat[$ke]['multi_location'] = '';

                            $revenue_split = [];
                            if (isset($category['is_multi_location_enabled']) && $category['is_multi_location_enabled'] == 0) {
                                if (isset($category['revenue_split']) && is_array($category['revenue_split'])) {
                                    if (empty($category['revenue_split']['partner_perc'])) {
                                        $revenue_split = [];
                                    } else {


                                        // =================== Update the revenue_split as per partner price start ===================

                                        $enable_vat = 'yes';
                                        if(isset($category['revenue_split']['is_vat_enabled']) && $category['revenue_split']['is_vat_enabled'] == 'no'){

                                            $full_cut_price = number_format(round($cost, 2), 2); // VAT not added
        
                                            // Calculate actual price with sale percentage and VAT is not added
                                            $sale_perc = isset($category['revenue_split']['sale_perc']) ? $category['revenue_split']['sale_perc'] : '';
                                            $actual_price = $cost - ($cost * ($sale_perc / 100));
                                            $actual_price = number_format(round($actual_price, 2), 2);

                                            $enable_vat = 'no';

                                        }else{

                                            $full_cut_price = number_format(round($cost + ($cost * $vat), 2), 2); // Always add VAT
        
                                            // Calculate actual price with sale percentage and VAT
                                            $sale_perc = isset($category['revenue_split']['sale_perc']) ? $category['revenue_split']['sale_perc'] : '';
                                            $actual_price = $cost - ($cost * ($sale_perc / 100));
                                            $actual_price = number_format(round($actual_price + ($actual_price * $vat), 2), 2);

                                            $enable_vat = 'yes';

                                        }


                                        // Calculate partner amount
                                        $partner_perc = isset($category['revenue_split']['partner_perc']) ? $category['revenue_split']['partner_perc'] : '';
                                        $partner_amount = number_format(round($cost * ($partner_perc / 100), 2), 2);

                                        // If VAT is enabled, add VAT to partner amount
                                        if ($is_vat_enabled == 1) {
                                            $partner_amount = number_format(round($partner_amount + ($partner_amount * $vat), 2), 2);
                                        }

                                        // Calculate Bocoflex amount
                                        $boco_perc = isset($category['revenue_split']['boco_perc']) ? $category['revenue_split']['boco_perc'] : '';
                                        $bocoflex_amount = number_format(round($cost * ($boco_perc / 100), 2), 2);

                                        $revenue_split['partner_perc'] = $partner_perc;
                                        $revenue_split['boco_perc'] = $boco_perc;
                                        $revenue_split['sale_perc'] = $sale_perc;
                                        $revenue_split['full_price'] = $full_cut_price;
                                        $revenue_split['actual_price'] = $actual_price;
                                        $revenue_split['bocoflex_amount'] = $bocoflex_amount;
                                        $revenue_split['partner_amount'] = $partner_amount;
                                        $revenue_split['is_vat_enabled'] = $enable_vat;

                                        // =================== Update the revenue_split as per partner price end ===================


                                    }
                                } else {
                                    $revenue_split = [];
                                }
                            }


                            $cat[$ke]['revenue_split']=$revenue_split;
                        }

                    }

				}

				$cat = array_values($cat);
			}

			// dd($cat);
			// dd(serialize($cat));
			
			$serviceType_Arr = [];
			foreach ($cat as $st_list) {
				$serviceType_Arr[] = $st_list['service_type'];
			}

			if (in_array('option1', $serviceType_Arr)) {
				$i_deliver_online_sessions__val = "true";
			}else{
				$i_deliver_online_sessions__val = "false";
			}

			if (in_array('option2', $serviceType_Arr)) {
				$i_travel_to_you__val = "true";
			}else{
				$i_travel_to_you__val = "false";
			}

			if (in_array('option3', $serviceType_Arr)) {
				$you_travel_to_me__val = "true";
			}else{
				$you_travel_to_me__val = "false";
			}

			if (in_array('option4', $serviceType_Arr)) {
				$i_send_products_to_you__val = "true";
			}else{
				$i_send_products_to_you__val = "false";
			}


			$days1=array();
			$timesloat=array();

			// $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
			// foreach ($days as $key=>$day) {
			// 	$total_sloat=count($_POST['start_srv_timesloat'][$day]);
			// 	for($x=0; $x<$total_sloat; $x++){
			// 		if(!empty($_POST['start_srv_timesloat'][$day][$x]) && !empty($_POST['end_srv_timesloat'][$day][$x])){
			// 			$timesloat[$day][$x]['start_time']=$_POST['start_srv_timesloat'][$day][$x];
			// 			$timesloat[$day][$x]['end_time']=$_POST['end_srv_timesloat'][$day][$x];
			// 		}else{
			// 			$timesloat[$day]="";
			// 		}
			// 	}
			// 	if(isset($_POST['set_services_selected_day'.$key])){
			// 		$days1[]=$day;
			// 	}
			// }
			
			User::where('id',$user->id)->update([
				'business_name'=>$request->pf_business_name,
			]);	


			$term_title_new = '';
			// cooling_off_period start ==================
			if($request->cooling_off_period){
				$term_title_new .= "<div class='term__new_cop'><h6>Cooling Off Period:</h6>";
				$term_title_new .= "<span class='new_term_point cop d-block'>Customers can cancel their order free of charge and receive a full refund 24 hours after purchase.</span>";
				$term_title_new .= "</div>";
			}
			// cooling_off_period end ==================

			// cancellation_policy start ==================
			if(($request->cancellation_policy_1 && $request->cancellation_policy_1 != 'undefined') || ($request->cancellation_policy_2 && $request->cancellation_policy_2 != 'undefined')){
				$term_title_new .= "<div class='term__new_cp'><h6>Cancellation Policy:</h6>";
			}
			if($request->cancellation_policy_1 && $request->cancellation_policy_1 != 'undefined'){
				$term_title_new .= "<span class='new_term_point cp1 d-block'>".$request->cancellation_policy_1."</span>";
			}
			if($request->cancellation_policy_2 && $request->cancellation_policy_2 != 'undefined'){
				$term_title_new .= "<span class='new_term_point cp2 d-block'>".$request->cancellation_policy_2."</span>";
			}
			if(($request->cancellation_policy_1 && $request->cancellation_policy_1 != 'undefined') || ($request->cancellation_policy_2 && $request->cancellation_policy_2 != 'undefined')){
				$term_title_new .= "</div>";
			}
			// cancellation_policy end ==================


			// refund start ==========
			if(($request->refund_1 && $request->refund_1 != 'undefined') || ($request->refund_2 && $request->refund_2 != 'undefined')){
				$term_title_new .= "<div class='term__new_ref'><h6>Refunds:</h6>";
			}
			if($request->refund_1 && $request->refund_1 != 'undefined'){
				$term_title_new .= "<span class='new_term_point rf1 d-block'>".$request->refund_1."</span>";
			}
			if($request->refund_2 && $request->refund_2 != 'undefined'){
				$term_title_new .= "<span class='new_term_point rf2 d-block'>".$request->refund_2."</span>";
			}
			if(($request->refund_1 && $request->refund_1 != 'undefined') || ($request->refund_2 && $request->refund_2 != 'undefined')){
				$term_title_new .= "</div>";
			}
			// refund end ==========


			// if the selected option is product type then make null value of  set_services_selected_day, service_timesloat, facilities, how_to_prepare, how_to_get_there
			$i_deliver_online_sessions__val__final = $request->i_deliver_online_sessions;
			$i_travel_to_you__val__final = $request->i_travel_to_you;
			$you_travel_to_me__val__final = $request->you_travel_to_me;
			$i_send_products_to_you__val__final = $request->i_send_products_to_you;

			if($i_send_products_to_you__val__final == "true" && ($i_deliver_online_sessions__val__final == "false" || $i_deliver_online_sessions__val__final == null) && ($i_travel_to_you__val__final == "false" || $i_travel_to_you__val__final == null) && ($you_travel_to_me__val__final == "false" || $you_travel_to_me__val__final == null)){
				$how_to_prepare = null;
				$how_to_get_there = null; 
				$facilities = null;
				$set_services_selected_day = null;
				$service_timesloat = null;
			}else{
				$how_to_prepare = $request->how_to_prepare;
				$how_to_get_there = $request->how_to_get_there;
				$facilities = isset($fac) && count($fac) > 0 ? serialize($fac) : null;
				$set_services_selected_day = isset($days1) && count($days1) > 0 ? serialize($days1) : null; 
				$service_timesloat = isset($timesloat) && count($timesloat) > 0 ? serialize($timesloat) : null;
			}

			if($request->i_deliver_online_sessions == null){
				$i_deliver_online_sessions__final_val = 'false';
			}else{
				$i_deliver_online_sessions__final_val = $request->i_deliver_online_sessions;
			}

			if($request->i_travel_to_you == null){
				$i_travel_to_you__final_val = 'false';
			}else{
				$i_travel_to_you__final_val = $request->i_travel_to_you;
			}

			if($request->you_travel_to_me == null){
				$you_travel_to_me__final_val = 'false';
			}else{
				$you_travel_to_me__final_val = $request->you_travel_to_me;
			}

			if($request->i_send_products_to_you == null){
				$i_send_products_to_you__final_val = 'false';
			}else{
				$i_send_products_to_you__final_val = $request->i_send_products_to_you;
			}

	
			// $bus_profile = Business_profile__clone::where('user_id',$user->id )->update([
			$bus_profile = Business_profile::where('user_id',$user->id )->update([
				'profile_logo'=>$logo_input_val,
				'profile_description'=>$request->description,
				'facilities'=>$facilities,
				'set_services_selected_day' => $set_services_selected_day, 
				'service_timesloat' => $service_timesloat,
				'how_to_prepare' => $how_to_prepare,
				'how_to_get_there' => $how_to_get_there,
				'service_price_per_hour' => $request->service_price_per_hour,
				'service_categories'=>serialize($cat),
				'service_categories_title'=>$cat_title_only,
				'i_deliver_online_sessions'=>$i_deliver_online_sessions__final_val,
				'i_travel_to_you'=>$i_travel_to_you__final_val,
				'you_travel_to_me'=>$you_travel_to_me__final_val,
				'i_send_products_to_you'=>$i_send_products_to_you__final_val,
				'contact_name'=>$request->pf_contact_name,
				'online_services'=>$request->online,
				'come_to_me_services'=>$request->fixed,
				'with_a_location_services'=>$request->mobile,
				'terms_title'=>$term_title_new,
				'search_keyword'=>$request->search_keyword,
				'fb_link'=>$request->fb_link,
				'insta_link'=>$request->insta_link,
				'in_link'=>$request->in_link
			]);	

			$profile_id=$user->Business_profile->id;
			// User_slot__clone::where('profile_id',$profile_id )->update([
			User_slot::where('profile_id',$profile_id )->update([
				'valid'=> 1, 
			]); 


			// $a = $cat;
			// $b = $timesloat;
			// if($a && $b){
			// 	$timeSlots = [];
			// 	foreach ($b as $day => $timeRanges) {
			// 		if (is_array($timeRanges)) {
			// 			foreach ($timeRanges as $timeRange) {
			// 				$startTime = strtotime($timeRange["start_time"]);
			// 				$endTime = strtotime($timeRange["end_time"]);
			// 				foreach ($a as $service) {
			// 					$interval = ($service["hours"] * 3600) + ($service["minutes"] * 60);
			// 					$serviceType = $service["service_type"];
			// 					$currentStartTime = $startTime;
			// 					while ($currentStartTime + $interval <= $endTime) {
			// 						$slotStartTime = date('H:i', $currentStartTime);
			// 						$slotEndTime = date('H:i', $currentStartTime + $interval);
			// 						$timeSlots[$day][$serviceType][] = [
			// 							"start_time" => $slotStartTime,
			// 							"end_time" => $slotEndTime,
			// 						];
			// 						$currentStartTime += $interval;
			// 					}
			// 				}
			// 			}
			// 		}
			// 	}
			// }

						
			// $dataToSave = [];
			// foreach ($timeSlots as $day => $services) {
			// 	foreach ($services as $serviceType => $timeSlots) {
			// 		foreach ($timeSlots as $timeSlot) {
			// 			if($serviceType == 'option1'){
			// 				$serviceType = '0';
			// 			}
			// 			if($serviceType == 'option2'){
			// 				$serviceType = '1';
			// 			}
			// 			if($serviceType == 'option3'){
			// 				$serviceType = '2';
			// 			}
			// 			if($serviceType == 'option4'){
			// 				$serviceType = '3';
			// 			}
				
			// 			if($serviceType == '3'){

			// 			}else{
			// 				$dataToSave[] = [
			// 					'user_id' => $user->id,
			// 					'service_type' => $serviceType,
			// 					'day' => $day,
			// 					'start' => $timeSlot['start_time'],
			// 					'end' => $timeSlot['end_time'],
			// 				];
			// 			}

			// 		}
			// 	}
			// }

			// foreach ($dataToSave as $key => $dataToSave_data) {
			// 	User_slot::create([
			// 		'profile_id'=>$profile_id,
			// 		'service_index'=>$dataToSave_data['service_type'],
			// 		'day'=>$dataToSave_data['day'],
			// 		'start_time'=>$dataToSave_data['start'],
			// 		'end_time'=>$dataToSave_data['end']
			// 	]);
			// }
				
			return redirect()->back()->with('message','Update Profile Successfully');

            
		}

		$facilities = Ad_facility::get();
		$profile = $user->Business_profile;
		$gallery = Business_gallery::where('user_id', $user->id)->get();



        // get the business company category
		$business_company_category = [];
		$business_company_category_comma = User::where('id', $request->id)->select('business_company_category')->first();	
		if($business_company_category_comma->business_company_category != null && $business_company_category_comma->business_company_category != ''){
			$business_company_category = explode(',', $business_company_category_comma->business_company_category);
		}

        // get the multi-location if exist
		$multi_location = [];	
		$is_multi_location_exist = 0;
		$get_partner_multi_location = User::where('id', $request->id)->first();	
		if($get_partner_multi_location->multiple_location == 1){
			$is_multi_location_exist = 1;
			if($get_partner_multi_location->multiple_location_data != ''){
				$multi_location = unserialize($get_partner_multi_location->multiple_location_data);
			}
		}else{
			$multi_location = [];
			$is_multi_location_exist = 0;
		}


        return view('admin.sp.partner_business_profile_edit',['profile'=>$profile, 'gallery'=>$gallery, 'facilities'=>$facilities, 'business_company_category'=>$business_company_category, 'multi_location'=>$multi_location, 'is_multi_location_exist'=>$is_multi_location_exist]); 

    }







    public function dummypartnerlist()
    {
        $users = Dummy_users::get();
        return view('admin.dummy_partners.index',['users'=>$users]);
    }

    public function partner_bank_detail(Request $request, $id){
        $get_detail_db = Bank_detail::where('user_id', $id)->first();
        $get_detail = [];
		if ($get_detail_db) {
			$get_detail = [
				'acc_name' => Crypt::decryptString($get_detail_db->acc_name),
				'bank_name' => Crypt::decryptString($get_detail_db->bank_name),
				'sort_code' => Crypt::decryptString($get_detail_db->sort_code),
				'acc_no' => Crypt::decryptString($get_detail_db->acc_no),
				'iban' => $get_detail_db->iban != null && $get_detail_db->iban != '' ? Crypt::decryptString($get_detail_db->iban) : '',
				'swift' => $get_detail_db->swift != null && $get_detail_db->swift != '' ? Crypt::decryptString($get_detail_db->swift) : '',
				'vat' => $get_detail_db->vat != null && $get_detail_db->vat != '' ? Crypt::decryptString($get_detail_db->vat) : '',
			];
		}
        return view('admin.sp.partner_bank_detail',['get_detail'=>$get_detail]);
    }

    public function partner_summary_report(){

        $month_year = date("Y-m");
        if(isset($_GET['month']) && $_GET['month']){
            $month_year = urldecode($_GET['month']);
        }else{
            $month_year = date("Y-m");
        }

        $date_carbon = Carbon::parse($month_year);
		$month = $date_carbon->format('F');
		$year = $date_carbon->format('Y');
		$month_int = $date_carbon->format('m');

		$month_start = $date_carbon->copy()->startOfMonth();
		$month_end = $date_carbon->copy()->endOfMonth();

        $all_active_profiles = Business_profile::select('business_profiles.*', 'users.business_name', 'users.assign_payment as perc')
			->join('users', 'users.id', '=', 'business_profiles.user_id')
			->where('business_profiles.profile_status', 'completed')
			->where('users.roles', '=', 'sprovider')
			->where('users.acount_status', 'true')
			->get();

        $all_active_profiles_arr = [];
        foreach ($all_active_profiles as $profile){
            $all_active_profiles_arr[] = [
                'profile_id' => $profile['id'],
                'partner_id' => $profile['user_id'],
                'business_name' => $profile['business_name']
            ];
        }  

        $data = [];
        foreach ($all_active_profiles as $profile) {
            $results = Booking_table::selectRaw('COUNT(*) as total_orders, SUM(booking_table.price) as total_sales, SUM(user_wallet_history.partner_amount) as total_partner_cost, SUM(user_wallet_history.shipping_cost) as total_partner_shipping_cost')
                ->join('user_wallet_history', 'user_wallet_history.id', '=', 'booking_table.order_id')
                ->join('users', 'booking_table.profile_id', '=', 'users.id')
                ->join('users as customers', 'booking_table.user_id', '=', 'customers.id')
                ->where('booking_table.profile_id', $profile->user_id)
                // ->where('booking_table.payment_status', 'completed')
                ->where('user_wallet_history.is_cancelled', '=', 0)
                ->where('user_wallet_history.is_accepted', '=', 1)
                ->whereBetween('booking_date', [date("Y-m-d", strtotime($month_start)), date("Y-m-d", strtotime($month_end))])
                ->first();
            if ($results->total_orders > 0) {
                $data[] = [
                    'business_name' => $profile->business_name,
                    'total_order' => $results->total_orders,
                    'total_sale' => $results->total_sales,
                    'total_partner_cost' => $results->total_partner_cost > 0 ? '£'.$results->total_partner_cost + $results->total_partner_shipping_cost : '£'.$results->total_sales,
                ];
            }
        } 
        $month_data = [];
        if($month && $year){
            $month_data = [
                'month' => $month,
                'month_com' => $year.'-'.$month_int,
                'year' => $year
            ];
        }
        return view('admin.sp.partner_summary_report',['data' => $data, 'month_data' => $month_data]);
    }






    


    public function accreditation(Request $request){
        $partner_id = $request->id; 
        $accreditation=Accreditation::where('user_id',$partner_id)->get();
        $accreditation_text=Business_profile::select('show_accreditation')->where('user_id',$partner_id)->first();
		return view('admin.sp.accreditation',['accreditation'=>$accreditation, 'partner_id'=>$partner_id, 'accreditation_text'=>$accreditation_text]);  
    }

    public function accreditation_add(Request $request){
        $partner_id = $request->id; 
        return view('admin.sp.accreditation_add', ['partner_id'=>$partner_id]);  
    }

    public function accreditation_store(Request $request){
        $partner_id = $request->partner_id; 
        if($_POST){
			$this->validate($request, [
				'accreditation_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
				'accreditation_text' => 'required|string|max:255'
			]);
			if ($request->hasFile('accreditation_image')) {
				$image = $request->file('accreditation_image');
				$destinationPath = 'image/accreditation/';
				$imageName = uniqid() . "." . $image->getClientOriginalExtension();
				$image->move($destinationPath, $imageName);
				Accreditation::create([
					'user_id' => $partner_id,
					'img_name' => $imageName,
					'accreditation_text' => $request->accreditation_text,
				]);
				return redirect()->to('/admin/accreditation/'.$partner_id)->with('message', 'Accreditation added successfully.');
			}
		}

    }


    public function edit_accreditation(Request $request, $partner_id, $id)
	{
        $accreditation = Accreditation::findOrFail($id);
        $partner_id = $partner_id;
		return view('admin.sp.edit_accreditation', compact('accreditation', 'partner_id'));
	}

	public function update_accreditation(Request $request, $id)
	{
		$this->validate($request, [
			'accreditation_text' => 'required|string|max:255',
			'accreditation_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
		]);
		$accreditation = Accreditation::findOrFail($id);
		$accreditation->accreditation_text = $request->accreditation_text;
		if ($request->hasFile('accreditation_image')) {
			// Delete old image
			$oldPath = public_path('image/accreditation/' . $accreditation->img_name);
            if (!empty($accreditation->img_name) && file_exists($oldPath) && is_file($oldPath)) {
				unlink($oldPath);
			}
			$image = $request->file('accreditation_image');
			$imageName = uniqid() . '.' . $image->getClientOriginalExtension();
			$image->move(public_path('image/accreditation'), $imageName);
			$accreditation->img_name = $imageName;
		}
		$accreditation->save();
		return redirect()->to('/admin/accreditation/'.$request->partner_id)->with('message', 'Accreditation added successfully.');
	}


    public function accreditation_delete(Request $request){
        $id=$_GET['id'];
        Accreditation::where('id', $id)->delete();
        return Redirect::back()->with('message', 'Accreditation deleted successfully.');
    }











    public function partner_business_profile_gallery(Request $request){
        $partner_id = $request->id; 
        $gallery=Business_gallery::where('user_id',$partner_id)->get();
		return view('admin.sp.partner_business_profile_gallery',['gallery'=>$gallery, 'partner_id'=>$partner_id]);  
    }

    public function partner_business_profile_gallery_add(Request $request){
        $partner_id = $request->id; 
        return view('admin.sp.partner_business_profile_gallery_add', ['partner_id'=>$partner_id]);  
    }

    public function partner_business_profile_gallery_store(Request $request){
        $partner_id = $request->partner_id; 

        if($partner_id){

            $this->validate($request, [
                'gallery_images' => 'required',
                'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120'
            ]);
    
            if($request->file('gallery_images')){
                $destinationPath = 'image/user_profile/';
                $total_img=count($request->file('gallery_images'));
                for($x=0; $x<$total_img ; $x++){
                    $gallery=$request->file('gallery_images');
                    if($gallery_image = $gallery[$x]) {
                        $_input = uniqid() . "." . $gallery_image->getClientOriginalExtension();
                        $gallery_image->move($destinationPath, $_input);
                        $gall_img=$_input;
                        Business_gallery::create([
                            'user_id'=>$partner_id,
                            'img_name'=>$gall_img
                        ]);
                    } 
                } 
                return redirect()->to('/admin/partner_business_profile_gallery/'.$partner_id)->with('message', 'gallery added successfully.');
            }
        }else{
            $users = User::select('users.*', 'business_profiles.step')
                ->where('roles', 'sprovider')
                ->orderBy('id', 'desc')
                ->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
                ->get();
            return view('admin.sp.index',['users'=>$users]);
        }

    }

    public function partner_business_profile_gallery_delete(Request $request){
        $id=$_GET['id'];
        Business_gallery::where('id', $id)->delete();
        return Redirect::back()->with('message', 'gallery image deleted successfully.');
    }

    public function account_delete(Request $request, $id, $type){
        $currentDate = new \DateTime();
        $currentDate->add(new \DateInterval('P30D'));
        $deactivationDate = $currentDate->format('Y-m-d H:i:s');

        User::where('id', $id )->update([
            'deactivate' => 1,
            'deactivatation_date' => $deactivationDate,
        ]);

        $get_detail = User::where('id', $id )->first();

        // sent deactivatation email to company user
        if($type == 'companyuser'){
            $user_id = $get_detail->id;
            $user_firstname = $get_detail->firstname;
            $user_email = $get_detail->email;
            $user_company_name = $get_detail->companyname;
            $data_user = [
                'subject' => 'Your Kandor account has been deactivated',
                'email' => $user_email,
                'user_id' => $user_id,
                'user_firstname' => $user_firstname,
                'deactivation_date_user' => date('d M, Y'),
                'company_name_user' => $user_company_name,
            ];
            try {
                Mail::send(['html' => 'email.user.account_delete'], $data_user, function($message_user) use ($data_user) {
                    $message_user->to($data_user['email'])->subject($data_user['subject']);
                });
            } catch (Swift_RfcComplianceException $e) {
                \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                // return Redirect::back();
            } catch (\Exception $e) {
                \Log::error('Deactivation email error: ' . $e->getMessage());
            } 
        }

        // sent deactivatation email to guest user
        if($type == 'guestuser'){
            $guser_id = $get_detail->id;
            $guser_firstname = $get_detail->firstname;
            $guser_email = $get_detail->email;
            $gdata_user = [
                'subject' => 'Your Kandor account has been deactivated',
                'email' => $guser_email,
                'guser_id' => $guser_id,
                'user_firstname' => $guser_firstname,
                'deactivation_date_user' => date('d M, Y')
            ];
            try {
                Mail::send(['html' => 'email.user.guest_account_delete'], $gdata_user, function($message_guser) use ($gdata_user) {
                    $message_guser->to($gdata_user['email'])->subject($gdata_user['subject']);
                });
            } catch (Swift_RfcComplianceException $e) {
                \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                // return Redirect::back();
            } catch (\Exception $e) {
                \Log::error('Deactivation email error: ' . $e->getMessage());
            } 
        }

        // sent deactivatation email to partner
        if($type == 'partner'){
            $partner_id = $get_detail->id;
            // $partner_name = $get_detail->firstname;
            $partner_name = $get_detail->business_name;
            $partner_email = $get_detail->email;
            $data_partner = [
                'subject' => 'Your Kandor partner account has been deactivated',
                'email' => $partner_email,
                'partner_id' => $partner_id,
                'partner_name' => $partner_name,
                'deactivation_date_partner' => date('d M, Y')
            ];
            // ==== uc =======
            // try {
            //     Mail::send(['html' => 'email.partner.account_delete'], $data_partner, function($message_partner) use ($data_partner) {
            //         $message_partner->to($data_partner['email'])->subject($data_partner['subject']);
            //     });
            // } catch (Swift_RfcComplianceException $e) {
            //     \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
            //     // return Redirect::back();
            // } catch (\Exception $e) {
            //     \Log::error('partner Deactivation email error: ' . $e->getMessage());
            // } 
            // ==== uc =======
        }

        return Redirect::back()->with('message', 'Account deactivated successfully.');
    }


    public function account_reactivate(Request $request, $id){

        User::where('id', $id)->update([
            'deactivate' => 0,
            'deactivatation_date' => null,
        ]);

        return Redirect::back()->with('message', 'Account reactivated successfully.');
    }


    public function privacy_policy_and_terms( Request $request ){
        $privacy_policy_and_terms = Privacy_policy_and_terms::get();
        return view('admin.privacy_policy_and_terms', compact('privacy_policy_and_terms', $privacy_policy_and_terms));
    }

    public function privacy_policy_and_terms_edit(Request $request , $type){
        function get_detail($type){
            $main_type = $type;
            if($main_type == 'user_privacy_policy'){$main_heading = "User's Privacy Policy";}
            if($main_type == 'partner_privacy_policy'){$main_heading = "Partner's Privacy Policy";}
            if($main_type == 'user_terms'){$main_heading = "User's Terms & Conditions";}
            if($main_type == 'partner_terms'){$main_heading = "Partner's Terms & Conditions";}
            $main_content = Privacy_policy_and_terms::where('type', $type)->first();
            if($main_content->content != ''){
                $main_content = $main_content->content;
            }else{
                $main_content = '';
            }
            return $main = [
                'heading' => $main_heading,
                'content' => $main_content,
                'type' => $main_type 
            ];
        }
        $main = get_detail($type);
        return view('admin.privacy_policy_and_terms_edit', compact('main'));
    }

    public function privacy_policy_and_terms_view(Request $request , $type){
        function get_detail($type){
            $main_type = $type;
            if($main_type == 'user_privacy_policy'){$main_heading = "User's Privacy Policy";}
            if($main_type == 'partner_privacy_policy'){$main_heading = "Partner's Privacy Policy";}
            if($main_type == 'user_terms'){$main_heading = "User's Terms & Conditions";}
            if($main_type == 'partner_terms'){$main_heading = "Partner's Terms & Conditions";}
            $main_content = Privacy_policy_and_terms::where('type', $type)->first();
            if($main_content->content != ''){
                $main_content = $main_content->content;
            }else{
                $main_content = '';
            }
            return $main = [
                'heading' => $main_heading,
                'content' => $main_content
            ];
        }
        $main = get_detail($type);
        return view('admin.privacy_policy_and_terms_view', compact('main'));
    }

    public function privacy_policy_and_terms_save(Request $request){
        $save = Privacy_policy_and_terms::where('type', $request->type)->update([
            'content' => $request->content,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        return Redirect::to('/admin/privacy-policy-and-terms')->with('message', 'Update successfully!');
    }

    public function search_description__old(Request $request, $id){
        $user_id = $id;
        $search_description = User::select('users.*', 'users.business_name', 'business_profiles.business_description')
        ->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
        ->where('business_profiles.user_id', $user_id)
        ->first();
        $search_description_main = '';
        $business_name = '';
        if($search_description){
            if($search_description->business_description != ''){
                $search_description_main = $search_description->business_description;    
            }
            if($search_description->business_name != ''){
                $business_name = $search_description->business_name;    
            }
        }
        return view('admin.sp.search_description__old', compact('user_id', 'search_description_main', 'business_name'));
    }

    public function search_description(Request $request, $id){
        $user_id = $id;
        $search_description = User::select('users.*', 'users.business_name', 'business_profiles.business_description', 'business_profiles.service_categories')
        ->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
        ->where('business_profiles.user_id', $user_id)
        ->first();
        $main_service_data = [];
        $business_name = '';
        if($search_description){
            if($search_description->service_categories){
                $main_service_data = unserialize($search_description->service_categories);
            }
            if($search_description->business_name != ''){
                $business_name = $search_description->business_name;    
            }
        }

        return view('admin.sp.search_description', compact('user_id', 'business_name', 'main_service_data'));
    }


    public function general_recommendation_submit_main(Request $request){
        General_recommendation::create([
            'partner_id'=>isset($request->partner_id) && $request->partner_id ? $request->partner_id : '',
            'service_product_key'=>isset($request->service_product_key) && $request->service_product_key ? $request->service_product_key : '',
            'health_pillar_id'=>isset($request->health_pillar_id) && $request->health_pillar_id ? $request->health_pillar_id : '',
            'question_result'=>isset($request->question_result) && $request->question_result ? $request->question_result : '',
            'level'=>isset($request->level) && $request->level ? $request->level : null,
        ]);
        return Redirect::back()->with('message', 'Recommendation saved successfully.');
    }


    public function add_general_recommendation(Request $request, $id){
        $single_data = [];
        $user_id = $id;
        if(isset($request->rec_id) && $request->rec_id !=''){
            $get_data = General_recommendation::where('partner_id', $user_id)->where('id', $request->rec_id)->first();
            $single_data = [
                'saved_key' => $get_data->service_product_key,
                'health_pillar_id' => $get_data->health_pillar_id,
                'question_result' => $get_data->question_result,
                'level' => $get_data->level
            ];
        }
        $search_description = User::select('users.*', 'users.business_name', 'business_profiles.business_description', 'business_profiles.service_categories')
        ->leftJoin('business_profiles', 'users.id', '=', 'business_profiles.user_id')
        ->where('business_profiles.user_id', $user_id)
        ->first();
        $main_service_data = [];
        $business_name = '';
        if($search_description){
            if($search_description->service_categories){
                $main_service_data = unserialize($search_description->service_categories);
            }
            if($search_description->business_name != ''){
                $business_name = $search_description->business_name;    
            }
        }

        $get_all_health_pillar = Health_pillar::select('health_pillar.*', 'health_pillar_parent.name as parent_pillar_name') 
            ->leftjoin('health_pillar_parent', 'health_pillar_parent.id', '=', 'health_pillar.parent_id')
            ->orderBy('health_pillar.order_by', 'asc')
            ->where('health_pillar.show_in_front', 1)
            ->get(); 

        $get_general_recommendation = General_recommendation::select('general_recommendation.*', 'health_pillar.name as health_pillar_name')
            ->leftjoin('health_pillar', 'health_pillar.id', '=', 'general_recommendation.health_pillar_id')
            ->where('partner_id', $user_id)
            ->orderBy('id', 'desc')
            ->get();    

        return view('admin.sp.add-general-recommendation', compact('user_id', 'business_name', 'main_service_data', 'get_all_health_pillar', 'get_general_recommendation', 'single_data'));
    }





    public function search_description_submit__old(Request $request){
        $user_id = $request->user_id;
        $search_description = $request->search_description;  
        $save = Business_profile::where('user_id', $user_id)->update(['business_description' => $search_description]);
        return Redirect::to('/admin/search-description--old/' . $user_id)->with('success', 'Search description submitted successfully!'); 
    }

    public function search_description_submit(Request $request){
        $user_id = $request->input('user_id');
        $descriptions = $request->input('search_description');
    
        $businessProfile = Business_profile::where('user_id', $user_id)->first();
        $service_categories = unserialize($businessProfile->service_categories);
    
        foreach ($service_categories as $index => &$service) {
            if (isset($descriptions[$index])) {
                $service['search_description'] = $descriptions[$index];
            }
        }
    
        $businessProfile->service_categories = serialize($service_categories);
        $businessProfile->save();
    
        return Redirect::to('/admin/search-description/' . $user_id)->with('success', 'Search description submitted successfully!'); 
    }

    public function renewal_subscription($id){
        $orders = User_wallet_history::where('parent_subscription_id', $id)
            ->orderBy('id', 'ASC')
            ->get();

        return view('admin.sp.renewal_subscription',['orders'=>$orders, 'id'=>$id]);
    }

    public function partner_discount_code(Request $request){
        $get_partner_who_select_discount_order_journey_with_info = User::join('business_profiles', 'business_profiles.user_id', '=', 'users.id')
            ->leftJoin('partner_discount_code', 'partner_discount_code.partner_id', '=', 'users.id')
            ->leftJoin('partner_discount_condition', 'partner_discount_condition.partner_id', '=', 'users.id')
            ->select(
                'users.*',
                'business_profiles.service_categories',
                'partner_discount_condition.common_discount_code',
                \DB::raw('COUNT(partner_discount_code.id) as total_discount_code_count'),
                \DB::raw('COUNT(CASE WHEN partner_discount_code.status = 1 THEN 1 END) as used_discount_code_count'),
                \DB::raw('COUNT(CASE WHEN partner_discount_code.status = 0 THEN 1 END) as unused_discount_code_count')
            )
            ->where('business_profiles.profile_status', 'completed')
            ->where('users.roles', '=', 'sprovider')
            ->where('users.order_journey', '=', '1')
            ->whereNotIn('partner_discount_code.partner_id', ['users.id'])
            ->groupBy('users.id')
            ->get();
        return view('admin.sp.partner-discount-code', compact('get_partner_who_select_discount_order_journey_with_info'));
    }

    public function add_partner_discount_code(Request $request){
        $partner_id = "";
        $exist = 1;
        $get_partner_id = $request->id;
        if($get_partner_id){
            $is_partner_selected_discount_journey = User::where('id', $get_partner_id)->first(); // get the partner
            if($is_partner_selected_discount_journey){ // check partner existence
                $is_partner_selected_discount_journey = $is_partner_selected_discount_journey->order_journey; // if exists then check the order journey
                if($is_partner_selected_discount_journey != 1){
                    $exist = 0; // discount order journey is not selected then redirect
                }
            }else{
                $exist = 0; // partner not exist then redirect
            }
        }
        if($exist == 0){
            return Redirect::to('/admin/partner-discount-code'); 
        }
        $partner = User::query();
        $partner->join('business_profiles', 'business_profiles.user_id', '=', 'users.id')->where('business_profiles.profile_status', 'completed')->where('users.roles', '=', 'sprovider')->where('users.order_journey', '=', '1');
        if(isset($get_partner_id) && $get_partner_id != ''){
            $partner_id = $get_partner_id;
            $partner->where('users.id', '=', $get_partner_id);
        }
        $get_partner_who_select_discount_order_journey = $partner->get(['users.*', 'business_profiles.service_categories']); 
        return view('admin.sp.add-partner-discount-code', compact('partner_id', 'get_partner_who_select_discount_order_journey'));
    }

    public function view_partner_discount_code(Request $request){
        $partner_id = $request->id;
        $service_product_key = '';
        if(isset($_GET['key']) && $_GET['key'] != ''){
            $service_product_key = $_GET['key'];
        }
        if($service_product_key != ''){
            $get_partner_discount_code_with_info = Partner_discount_code::where('partner_id', $partner_id)->where('service_product_key', $service_product_key)->orderBy('id', 'desc')->get();
        }else{
            $get_partner_discount_code_with_info = Partner_discount_code::where('partner_id', $partner_id)->orderBy('id', 'desc')->get();
        }
        return view('admin.sp.view-partner-discount-code', compact('get_partner_discount_code_with_info'));
    }

    public function update_partner_discount_code(Request $request){
        $request->validate([
            'discount_code' => 'required|distinct|unique:partner_discount_code,discount_code'
        ], [
            'discount_code.required' => 'The discount code ":input" is required.',
            'discount_code.distinct' => 'The discount code ":input" must be unique in the input.',
            'discount_code.unique' => 'The discount code ":input" has already been used.'
        ]);
        $id = $request->discount_id;
        $code = $request->discount_code;
        Partner_discount_code::where('id', $id)->update(['discount_code' => $code]);
        return Redirect::back()->with('success', 'Discount code updated successfully');
    }

    public function submit_partner_discount_code(Request $request){
        $request->validate([
            'partner_id' => 'required',
            'discount_code.*' => 'required|distinct|unique:partner_discount_code,discount_code'
        ], [
            'partner_id.required' => 'Please select the partner',
            'discount_code.*.required' => 'The discount code ":input" is required.',
            'discount_code.*.distinct' => 'The discount code ":input" must be unique in the input.',
            'discount_code.*.unique' => 'The discount code ":input" has already been used.'
        ]);
        
        $partner_id = $request->partner_id;
        $service_product_key = isset($request->service_product_key) && $request->service_product_key != '' ? $request->service_product_key : null;
        if ($request->has('discount_code') && !is_null($request->input('discount_code'))) {
            $discount_data = [];
            foreach ($request->input('discount_code') as $key => $discount_code) {
                if (!is_null($discount_code)) {
                    $discount_data[] = [
                        'partner_id' => $partner_id,
                        'discount_code' => $discount_code,
                        'service_product_key' => $service_product_key,
                        'status' => 0
                    ];
                }
            }
            \DB::table('partner_discount_code')->insert($discount_data);
        }
        return redirect('/admin/partner-discount-code')->with('success', 'Discount code added successfully');
    }




    public function add_discount_code_condition(Request $request){
        $partner_id = $request->partner_id;
        $common_code_condition = $request->common_code_condition;

        Partner_discount_condition::updateOrCreate(
            ['partner_id' => $partner_id],
            ['common_discount_code'=> $common_code_condition]
        );

        if($common_code_condition == 0){
            // redirect with id and key 0
            $url = url('/admin/add-partner-discount-code?id='.$partner_id.'&key=0&type=new');
        }else{
            // redirect with id only
            $url = url('/admin/add-partner-discount-code?id='.$partner_id.'&key=none&type=new');
        }

        return response()->json(['url' => $url]);
    }



    function change_order_journey(Request $request, $id){
        $partner_order_journey = User::where('id', $id)->first();
        return view('admin.sp.change-order-journey', compact('partner_order_journey'));
    }

    function submit_order_journey(Request $request){
        $partner_id = $request->partner_id;
        User::where('id', $partner_id )->update([
            'order_journey' => $request->order_journey,
        ]);
        return Redirect::back()->with('success', 'Order journey updated successfully');
    }










    function questionnaire(){
        $all_questionnaire = Questionnaire::select('questionnaire.*', 'health_pillar.name as health_pillar_name')
            ->leftjoin('health_pillar', 'health_pillar.id', '=', 'questionnaire.pillar_id')
            ->orderBy('health_pillar.id', 'desc')
            ->get();
        $stage_one_main_question = Stage_one_main_question::select('stage_one_main_question.*', 'health_pillar.name as pillar_name')
            ->join('health_pillar', 'stage_one_main_question.pillar_id', '=', 'health_pillar.id')
            ->orderBy('stage_one_main_question.pillar_id', 'asc')
            ->get();
        $get_all_health_pillar = Health_pillar::select('health_pillar.*', 'point_system.point')
            ->join('point_system', 'health_pillar.id', '=', 'point_system.pillar_id')
            ->get();
        // dd($get_all_health_pillar);
        return view('admin.questionnaire', compact('all_questionnaire', 'stage_one_main_question', 'get_all_health_pillar'));
    }


    function add_health_pillar(Request $request){
        $health_pillar = [];
        $get_all_health_pillar = Health_pillar::select('health_pillar.*', 'health_pillar_parent.name as parent_pillar_name') 
            ->leftjoin('health_pillar_parent', 'health_pillar_parent.id', '=', 'health_pillar.parent_id')
            ->orderBy('health_pillar.order_by', 'asc')
            ->get(); 
        $get_all_health_pillar_parent = Health_pillar_parent::all();
        $get_all_health_pillar_single = [];
        if(isset($request->hid) && $request->hid){
            $get_all_health_pillar_single = Health_pillar::where('id', $request->hid)->first();
        }
        return view('admin.add-health-pillar', compact('get_all_health_pillar', 'get_all_health_pillar_single', 'get_all_health_pillar_parent'));
    }


    function add_faq_category(){
        $get_all_faq_category = Faq_category::orderBy('id', 'asc')->get();
        return view('admin.add-faq-category', compact('get_all_faq_category'));
    }


    function add_interpretation(){
        $interpretation = [];
        $get_all_interpretation = Interpretation::get();
        return view('admin.add-interpretation', compact('get_all_interpretation'));
    }


    public function submit_health_pillar(Request $request)
    {
        $name = $request->name;
        $order_by = $request->order_by;
        $show_in_front = $request->show_in_front;
        $parent_id = isset($request->parent_id) && $request->parent_id != '' ? $request->parent_id : null;
        $type = isset($request->type) && $request->type != '' ? $request->type : null;
        $stage_1_weighting_perc = isset($request->stage_1_weighting_perc) && $request->stage_1_weighting_perc != '' ? $request->stage_1_weighting_perc : null;
        $stage_2_weighting_perc = isset($request->stage_2_weighting_perc) && $request->stage_2_weighting_perc != '' ? $request->stage_2_weighting_perc : null;
        $have_stage_1_assessment = $request->have_stage_1_assessment;
        $show_stage_1_result_in_front = $request->show_stage_1_result_in_front;
        $have_stage_2_assessment = $request->have_stage_2_assessment;
        if(isset($request->pillar_id) && $request->pillar_id != ''){
            $image_path = null;
            if ($request->hasFile("image")) {
                $image = $request->file("image");
                $uniqueName = uniqid() . '.' . $image->getClientOriginalExtension();
                $s3Path = 'image/health_pillar_image/' . $uniqueName;
                Storage::disk('s3')->put($s3Path, file_get_contents($image)); // save in s3 bucket
                $image_path = $uniqueName;
            }
            if($image_path != null){
                Health_pillar::where('id', $request->pillar_id)->update([
                    'name' => $name,
                    'order_by' => $order_by,
                    'show_in_front' => $show_in_front,
                    'parent_id' => $parent_id,
                    'have_stage_1_assessment' => $have_stage_1_assessment,
                    'show_stage_1_result_in_front' => $show_stage_1_result_in_front,
                    'have_stage_2_assessment' => $have_stage_2_assessment,
                    'type' => $type,
                    'stage_1_weighting_perc' => $stage_1_weighting_perc,
                    'stage_2_weighting_perc' => $stage_2_weighting_perc,
                    'image' => $image_path,
                ]);
            }else{
                Health_pillar::where('id', $request->pillar_id)->update([
                    'name' => $name,
                    'order_by' => $order_by,
                    'show_in_front' => $show_in_front,
                    'parent_id' => $parent_id,
                    'have_stage_1_assessment' => $have_stage_1_assessment,
                    'show_stage_1_result_in_front' => $show_stage_1_result_in_front,
                    'have_stage_2_assessment' => $have_stage_2_assessment,
                    'type' => $type,
                    'stage_1_weighting_perc' => $stage_1_weighting_perc,
                    'stage_2_weighting_perc' => $stage_2_weighting_perc,
                ]);
            }
        }else{
            $image_path = null;
            if ($request->hasFile("image")) {
                $image = $request->file("image");
                $uniqueName = uniqid() . '.' . $image->getClientOriginalExtension();
                $s3Path = 'image/health_pillar_image/' . $uniqueName;
                Storage::disk('s3')->put($s3Path, file_get_contents($image)); // save in s3 bucket
                $image_path = $uniqueName;
            }
            Health_pillar::create([
                'name' => $name,
                'order_by' => $order_by,
                'show_in_front' => $show_in_front,
                'parent_id' => $parent_id,
                'have_stage_1_assessment' => $have_stage_1_assessment,
                'show_stage_1_result_in_front' => $show_stage_1_result_in_front,
                'type' => $type,
                'stage_1_weighting_perc' => $stage_1_weighting_perc,
                'stage_2_weighting_perc' => $stage_2_weighting_perc,
                'have_stage_2_assessment' => $have_stage_2_assessment,
                'image' => $image_path,
            ]);
        }

        return redirect()->route('admin.add-health-pillar')->with('success', 'Health Pillars saved successfully!');
    }


    public function submit_parent_health_pillar(Request $request){
        Health_pillar_parent::create([
            'name' => $request->parent_pillar_name,
        ]);
        return redirect()->route('admin.add-health-pillar')->with('success', 'Parent Health Pillars saved successfully!');
    }


    public function point_system(Request $request){
        $health_pillar = Health_pillar::orderBy('order_by', 'asc')->get();
        $assessment_scoring = [];
        $default_action = [];
        if ($health_pillar->count() > 0) {
            foreach ($health_pillar as $pillar) {
                $get_assessment_scoring = Point_system::where('pillar_id', $pillar->id)->get();
                if ($get_assessment_scoring->count() > 0) {
                    $point_data = [];
                    foreach ($get_assessment_scoring as $score) {
                        $point_data[$score->point_for] = $score->point;
                    }
                    $assessment_scoring[] = [
                        'pillar_id' => $pillar->id,
                        'stage_1_assessment_point' => $point_data['stage_1_assessment_point'] ?? null,
                        'stage_1_assessment_point_looking_good' => $point_data['stage_1_assessment_point_looking_good'] ?? null,
                        'stage_1_assessment_point_need_attention' => $point_data['stage_1_assessment_point_need_attention'] ?? null,
                        'stage_2_assessment_point_level_1' => $point_data['stage_2_assessment_point_level_1'] ?? null,
                        'stage_2_assessment_point_level_2' => $point_data['stage_2_assessment_point_level_2'] ?? null,
                        'stage_2_assessment_point_level_3' => $point_data['stage_2_assessment_point_level_3'] ?? null,
                        'stage_2_assessment_point_level_4' => $point_data['stage_2_assessment_point_level_4'] ?? null,
                        'stage_2_assessment_point_level_5' => $point_data['stage_2_assessment_point_level_5'] ?? null,
                    ];
                }
            }
        }

        $point_for_types = [
            'default_action',
            'purchase_product_service_in_a_pillar',
            'three_plus_purchases_in_one_pillar',
            'subscribe_to_a_service_plan',
            'rebook_a_previous_product_service',
            'additional_bookings',
            'weekly_logins',
            'monthly_login_streak',
            'click_content',
            'post_purchase_feedback',
            'public_review',
            'marketplace_searches'
        ];

        $get_points = Point_system::whereIn('point_for', $point_for_types)
            ->get()
            ->keyBy('point_for');

        // ======= get max out of point from trait: start =======
		$total_max_score = $this->total_wellbeing_points();
		// ======================================================

        return view('admin.point-system', compact('health_pillar', 'assessment_scoring', 'get_points', 'total_max_score'));
    }





    public function submit_assessment_scoring_point(Request $request){

        $excluded_keys = ['_token', 'submit', 'datatable_length'];
        $request_data = $request->toArray();
        $point_types = array_filter(array_keys($request_data), function ($key) use ($excluded_keys) {
            return !in_array($key, $excluded_keys);
        });

        foreach ($point_types as $point_type) {
            foreach ($request_data[$point_type] as $pillar_id => $point_array) {
                $point = is_array($point_array) ? $point_array[0] : $point_array;

                if($point_type != 'pillar_id'){
                    Point_system::updateOrCreate(
                        [
                            'pillar_id' => $pillar_id,
                            'point_for' => $point_type 
                        ],
                        [
                            'point' => $point
                        ]
                    );
                }

            }
        }

        return redirect('/admin/point-system')->with('success', 'Assessment Scoring saved successfully!');
    }


    public function submit_default_action_point(Request $request){
        Point_system::updateOrCreate(
            ['point_for' => 'default_action'],
            [
                'point' => $request->point,
                'max_point' => $request->max_point,
                'max_action' => $request->max_action
            ]
        );
        return redirect('/admin/point-system')->with('success', 'Default action points saved successfully!');
    }


    public function submit_marketplace_engagement_point(Request $request){
        Point_system::updateOrCreate(
            ['point_for' => 'purchase_product_service_in_a_pillar'],
            [
                'point' => $request->purchase_product_service_in_a_pillar_point,
                'max_point' => $request->purchase_product_service_in_a_pillar_max_point,
                'max_action' => $request->purchase_product_service_in_a_pillar_max_action
            ]
        );

        Point_system::updateOrCreate(
            ['point_for' => 'three_plus_purchases_in_one_pillar'],
            [
                'point' => $request->three_plus_purchases_in_one_pillar_point
            ]
        );

        Point_system::updateOrCreate(
            ['point_for' => 'subscribe_to_a_service_plan'],
            [
                'point' => $request->subscribe_to_a_service_plan_point
            ]
        );

        Point_system::updateOrCreate(
            ['point_for' => 'rebook_a_previous_product_service'],
            [
                'point' => $request->rebook_a_previous_product_service_point,
                'max_point' => $request->rebook_a_previous_product_service_max_point,
                'max_action' => $request->rebook_a_previous_product_service_max_action
            ]
        );

        Point_system::updateOrCreate(
            ['point_for' => 'additional_bookings'],
            [
                'point' => $request->additional_bookings_point,
                'max_point' => $request->additional_bookings_max_point,
                'max_action' => $request->additional_bookings_max_action
            ]
        );

        return redirect('/admin/point-system')->with('success', 'Marketplace Engagement points saved successfully!');
    }


    public function submit_behavioural_momentum_exploration_point(Request $request){
        
        Point_system::updateOrCreate(
            ['point_for' => 'weekly_logins'],
            [
                'point' => $request->weekly_logins_point,
                'max_point' => $request->weekly_logins_max_point,
                'max_action' => $request->weekly_logins_max_action
            ]
        );

        Point_system::updateOrCreate(
            ['point_for' => 'monthly_login_streak'],
            [
                'point' => $request->monthly_login_streak_point
            ]
        );
    
        Point_system::updateOrCreate(
            ['point_for' => 'click_content'],
            [
                'point' => $request->click_content_point,
                'max_point' => $request->click_content_max_point,
                'max_action' => $request->click_content_max_action
            ]
        );
   
        Point_system::updateOrCreate(
            ['point_for' => 'post_purchase_feedback'],
            [
                'point' => $request->post_purchase_feedback_point,
                'max_point' => $request->post_purchase_feedback_max_point,
                'max_action' => $request->post_purchase_feedback_max_action
            ]
        );

        Point_system::updateOrCreate(
            ['point_for' => 'public_review'],
            [
                'point' => $request->public_review_point
            ]
        );

        Point_system::updateOrCreate(
            ['point_for' => 'marketplace_searches'],
            [
                'point' => $request->marketplace_searches_point,
                'max_point' => $request->marketplace_searches_max_point,
                'max_action' => $request->marketplace_searches_max_action
            ]
        );

        return redirect('/admin/point-system')->with('success', 'Behavioural Momentum & Exploration points saved successfully!');
    }



    public function submit_faq_category(Request $request)
    {
        $validated_data = $request->validate([
            'name.*' => 'required|string|max:255',
            'faq_cat_id.*' => 'nullable|integer|exists:faq_category,id'
        ]);
        $submitted_ids = $request->faq_cat_id ?? [];
        $existing_ids = Faq_category::pluck('id')->toArray();
        foreach ($validated_data['name'] as $index => $name) {
            $id = $submitted_ids[$index] ?? null;
            if ($id) {
                $faq_category = Faq_category::find($id);
                $faq_category->update(['name' => $name]);
            } else {
                Faq_category::create(['name' => $name]);
            }
        }
        $ids_to_delete = array_diff($existing_ids, $submitted_ids);
        if (!empty($ids_to_delete)) {
            Faq_category::whereIn('id', $ids_to_delete)->delete();
        }
        return redirect()->back()->with('success', 'Faq category saved successfully!');
    }
    


    public function submit_interpretation(Request $request)
    {
        $validated_data = $request->validate([
            'name.*' => 'required|string|max:255',
            'point.*' => 'required|numeric',
            'multiple_check.*' => 'required',
            'interpretation_id.*' => 'nullable|integer|exists:interpretation,id',
        ]);
        $submitted_ids = $request->interpretation_id ?? [];
        $existing_ids = Interpretation::pluck('id')->toArray();
        foreach ($validated_data['name'] as $index => $name) {
            $id = $submitted_ids[$index] ?? null;
            $point = $validated_data['point'][$index];
            $multiple_check = $validated_data['multiple_check'][$index];
            if ($id) {
                Interpretation::where('id', $id)->update([
                    'name' => $name,
                    'point' => $point,
                    'multiple_check' => $multiple_check
                ]);
            } else {
                Interpretation::create([
                    'name' => $name,
                    'point' => $point,
                    'multiple_check' => $multiple_check
                ]);
            }
        }
        $ids_to_delete = array_diff($existing_ids, $submitted_ids);
        if (!empty($ids_to_delete)) {
            Interpretation::whereIn('id', $ids_to_delete)->delete();
        }
        return redirect()->back()->with('success', 'Interpretations saved successfully!');
    }






    // stage 1 main question
    public function add_questionnaire_stage_one(Request $request){
        $get_all_health_pillar = Health_pillar::where('have_stage_1_assessment', 1)->get();
        $stage_one_general_option = Stage_one_general_option::get();
        return view('admin.add-questionnaire-stage-one', compact('get_all_health_pillar', 'stage_one_general_option'));
    }
    public function submit_questionnaire_stage_one(Request $request){
        Stage_one_main_question::create([
            'pillar_id' => $request->pillar_id,
            'test_name' => null,
            'main_question_text' => $request->main_question_text,
        ]);
        return redirect('/admin/questionnaire')->with('success', 'Stage 1 questionnaire saved successfully!');
    }
    public function edit_questionnaire_stage_one($id){
        $stage_one_main_question_id = $id;
        $main_question = Stage_one_main_question::findOrFail($id);
        $get_all_health_pillar = Health_pillar::all();
        return view('admin.edit-questionnaire-stage-one', compact(
            'stage_one_main_question_id',
            'main_question',
            'get_all_health_pillar'
        ));
    }
    public function update_questionnaire_stage_one(Request $request){
        $id = $request->stage_one_main_question_id;
        Stage_one_main_question::where('id', $id)->update([
            'pillar_id' => $request->pillar_id,
            'test_name' => $request->test_name,
            'main_question_text' => $request->main_question_text,
        ]);
        return redirect('/admin/questionnaire')->with('success', 'Stage 1 questionnaire updated successfully!');
    }


    // stage 1 sub question
    public function add_sub_question_stage_one(Request $request, $id){
        $get_sub_question_single = [];
        if(isset($request->sqid) && $request->sqid != ''){
            $get_sub_question_single = Stage_one_sub_question::where('id', $request->sqid)->first();
        }
        $get_stage_one_main_question = Stage_one_main_question::where('id', $id)->first();
        $get_main_question_sub_question = Stage_one_sub_question::where('stage_one_main_question_id', $id)->get();
        return view('admin.add-sub-question-stage-one', compact('get_sub_question_single', 'get_stage_one_main_question', 'get_main_question_sub_question'));
    }
    public function submit_sub_question_stage_one(Request $request){
        if(isset($request->sub_question_id) && $request->sub_question_id != ''){
            Stage_one_sub_question::where('id', $request->sub_question_id)->update([
                'stage_one_sub_question_text' => $request->stage_one_sub_question_text,
            ]);
        }else{
            Stage_one_sub_question::create([
                'stage_one_main_question_id' => $request->stage_one_main_question_id,
                'stage_one_sub_question_text' => $request->stage_one_sub_question_text,
            ]);
        }
        return redirect('admin/add-sub-question-stage-one'.'/'.$request->stage_one_main_question_id)->with('success', 'Sub Question saved successfully!');
    }


    // stage 1 option
    public function add_option_stage_one(Request $request, $sub_id, $main_id){
        $get_single_option = [];
        if(isset($request->opid) && $request->opid != ''){
            $get_single_option = Stage_one_sub_question_option::where('id', $request->opid)->first();
        }
        $get_stage_one_main_question = Stage_one_main_question::where('id', $main_id)->first();
        $get_stage_one_sub_question = Stage_one_sub_question::where('id', $sub_id)->first();
        $get_stage_one_sub_question_option = Stage_one_sub_question_option::where('stage_one_main_question_id', $main_id)->where('stage_one_sub_question_id', $sub_id)->get();
        return view('admin.add-option-stage-one', compact('get_single_option', 'get_stage_one_main_question', 'get_stage_one_sub_question', 'get_stage_one_sub_question_option'));
    }
    public function submit_option_stage_one(Request $request){
        if(isset($request->option_id) && $request->option_id != ''){
            Stage_one_sub_question_option::where('id', $request->option_id)->update([
                'stage_one_general_option' => $request->stage_one_general_option,
                'point' => $request->point,
            ]);
        }else{
            Stage_one_sub_question_option::create([
                'stage_one_main_question_id' => $request->stage_one_main_question_id,
                'stage_one_sub_question_id' => $request->stage_one_sub_question_id,
                'stage_one_general_option' => $request->stage_one_general_option,
                'point' => $request->point,
            ]);
        }
        return redirect('/admin/add-option-stage-one'.'/'.$request->stage_one_sub_question_id.'/'.$request->stage_one_main_question_id)->with('success', 'Option saved successfully');

    }






    public function add_questionnaire(Request $request){
        $get_all_health_pillar = Health_pillar::where('have_stage_2_assessment', 1)->get();
        $get_all_interpretation = Interpretation::get();
        return view('admin.add-questionnaire', compact('get_all_health_pillar', 'get_all_interpretation'));
    }

    public function submit_questionnaire__old(Request $request){

        $question   = $request->question;
        $pillar_id  = $request->pillar_id;
        $type       = $request->type;

        $image_destination = 'image/questionnaire_image/';

        $questionnaire = Questionnaire::create([
            'question'  => $question,
            'pillar_id' => $pillar_id,
            'type'      => $type,
        ]);

        if ($type == 'sliding_scale') {
            foreach ($request->sliding_scale_option_name as $index => $option_name) {
                Questionnaire_option::create([
                    'question_id'       => $questionnaire->id,
                    'type'              => $type,
                    'option_name'       => $option_name,
                    'interpretation_id' => $request->sliding_scale_interpretation_id[$index] ?? null,
                ]);
            }
        }
        
        elseif($type == 'image'){
            foreach ($request->file('image_option_option_name') as $index => $image) {
                if ($image) {
                    $unique_image_name = uniqid() . '_' . $image->getClientOriginalName();
                    $image->move(public_path($image_destination), $unique_image_name);
                    Questionnaire_option::create([
                        'question_id'       => $questionnaire->id,
                        'type'              => $type,
                        'option_name'       => $unique_image_name,
                        'interpretation_id' => $request->image_option_interpretation_id[$index] ?? null,
                    ]);
                }
            }
        }
        
        elseif($type == 'multiple_image_text') {
            foreach ($request->image_text as $index => $optionType) {
                // $interpretation_id = $request->multiple_image_text_option_interpretation_id[$index] ?? null;
                $interpretation_id = null;
        
                if ($optionType === 'image' && $request->hasFile('multiple_image_text_option_option_name.' . $index)) {
                    $image = $request->file('multiple_image_text_option_option_name')[$index];
                    $unique_image_name = uniqid() . '_' . $image->getClientOriginalName();
                    $image->move(public_path($image_destination), $unique_image_name);
                    Questionnaire_option::create([
                        'question_id'       => $questionnaire->id,
                        'type'              => $type,
                        'option_name'       => $unique_image_name,
                        'interpretation_id' => $interpretation_id,
                    ]);
                } 
                
                elseif ($optionType === 'text') {
                    $text_option = $request->multiple_image_text_option_option_name[$index];
                    Questionnaire_option::create([
                        'question_id'       => $questionnaire->id,
                        'type'              => $type,
                        'option_name'       => $text_option,
                        'interpretation_id' => $interpretation_id,
                    ]);
                }

            }
        }

        return redirect('/admin/questionnaire')->with('success', 'Question added successfully');
    }

    public function update_questionnaire__old(Request $request){


        $questionnaire = Questionnaire::where('id', $request->question_id)
        ->update([
            'question'  => $request->question,
            'pillar_id' => $request->pillar_id,
            'type'      => $request->type,
        ]);



        if ($request->type == 'sliding_scale') {
            foreach ($request->sliding_scale_option_name as $index => $option_name) {
                Questionnaire_option::where('id', $request->option_id[$index])
                    ->update([
                        'question_id'       => $request->question_id,
                        'type'              => $request->type,
                        'option_name'       => $option_name,
                        'interpretation_id' => $request->sliding_scale_interpretation_id[$index] ?? null,
                    ]);
            }
        }


        if ($request->type == 'image') {
            foreach ($request->option_id as $index => $option_id) {
                $newImage = $request->file('image_option_option_name.' . $index);
                $existingImage = $request->existing_image_name[$index];
        
                if ($newImage) {
                    $existingImagePath = public_path('image/questionnaire_image/' . $existingImage);
                    if (file_exists($existingImagePath)) {
                        unlink($existingImagePath);
                    }
                    $imageName = uniqid() . '_' . $newImage->getClientOriginalName();
                    $newImage->move(public_path('image/questionnaire_image'), $imageName);
                } else {
                    $imageName = $existingImage;
                }
        
                Questionnaire_option::where('id', $option_id)
                    ->update([
                        'question_id'       => $request->question_id,
                        'type'              => $request->type,
                        'option_name'       => $imageName,
                        'interpretation_id' => $request->image_option_interpretation_id[$index] ?? null,
                    ]);
            }
        }



        if ($request->type == 'multiple_image_text') {
            foreach ($request->option_id as $index => $option_id) {
                $optionType = $request->image_text[$index];
                $newContent = $request->file('multiple_image_text_option_option_name.' . $index);
                $existingImage = $request->existing_image_name[$index] ?? null;
                $optionName = $request->multiple_image_text_option_option_name[$index];

                if ($optionType == 'image' && $newContent) {
                    if ($existingImage) {
                        $existingImagePath = public_path('image/questionnaire_image/' . $existingImage);
                        if (file_exists($existingImagePath)) {
                            unlink($existingImagePath);
                        }
                    }
                    $imageName = time() . '_' . $newContent->getClientOriginalName();
                    $newContent->move(public_path('image/questionnaire_image'), $imageName);
                } else {
                    $imageName = $optionType == 'image' ? $existingImage : $optionName;
                }

                // $interpretation_id = $request->multiple_image_text_option_interpretation_id[$index] ?? null;
                $interpretation_id = null;
                Questionnaire_option::where('id', $option_id)
                    ->update([
                        'question_id'       => $request->question_id,
                        'type'              => $request->type,
                        'option_name'       => $imageName,
                        'interpretation_id' => $interpretation_id,
                    ]);
            }
        }


        return redirect()->back()->with('success', 'Question updated successfully');

    }


    public function submit_questionnaire(Request $request){
        $question           = $request->question;
        $pillar_id          = $request->pillar_id;
        $type               = $request->type;
        $stage_one_result   = $request->stage_one_result;
        Questionnaire::create([
            'question'          => $question,
            'pillar_id'         => $pillar_id,
            'type'              => $type,
            'stage_one_result'  => $stage_one_result
        ]);
        return redirect('/admin/questionnaire')->with('success', 'Question added successfully');
    }

    public function update_questionnaire(Request $request){
        $questionnaire = Questionnaire::where('id', $request->question_id)->update([
            'question'          => $request->question,
            'pillar_id'         => $request->pillar_id,
            'type'              => $request->type,
            'stage_one_result'  => $request->stage_one_result,
        ]);
        return redirect()->back()->with('success', 'Question updated successfully');
    }

    public function questionnaire_option(Request $request, $id){
        $get_main_question = Questionnaire::where('id', $id)->first();

        $get_option_single = [];
        $get_slider_scale_option = [];
        if($get_main_question->type == 'sliding_scale'){
            $get_slider_scale_option = Questionnaire_option::where('question_id', $id)->get();
        }else{
            if(isset($request->opid) && $request->opid != ''){
                $get_option_single = Questionnaire_option::where('id', $request->opid)->first();
            }
        }
        
        $get_main_question_option = Questionnaire_option::select('questionnaire_option.*', 'interpretation.name as interpretation_name', 'interpretation.multiple_check as level')
            ->where('questionnaire_option.question_id', $id)
            ->leftjoin('interpretation', 'interpretation.id', '=', 'questionnaire_option.interpretation_id')
            ->get();
        $get_all_interpretation = Interpretation::get();
        return view('admin.questionnaire-option', compact('get_main_question', 'get_main_question_option', 'get_all_interpretation', 'get_option_single', 'get_slider_scale_option'));
    }

    public function submit_questionnaire_option(Request $request){
        if($request->type == 'image'){
            if(isset($request->option_id) && $request->option_id != ''){
                $image_path = null;
                if ($request->hasFile("image")) {
                    $image = $request->file("image");
                    $uniqueName = uniqid() . '.' . $image->getClientOriginalExtension();
    
                    // $s3Path = 'image/questionnaire_image/' . $uniqueName;
                    // Storage::disk('s3')->put($s3Path, file_get_contents($image)); // save in s3 bucket
    
                    $destinationPath = 'image/questionnaire_image/';
                    $image->move($destinationPath, $uniqueName);
    
                    $image_path = $uniqueName;
                }
                if($image_path != null){
                    Questionnaire_option::where('id', $request->option_id)->update([
                        'option_name'       => $image_path,
                        'interpretation_id' => $request->interpretation_id
                    ]);
                }else{
                    Questionnaire_option::where('id', $request->option_id)->update([
                        'interpretation_id' => $request->interpretation_id
                    ]);
                }
            }else{
                $image_path = null;
                if ($request->hasFile("image")) {
                    $image = $request->file("image");
                    $uniqueName = uniqid() . '.' . $image->getClientOriginalExtension();
    
                    // $s3Path = 'image/questionnaire_image/' . $uniqueName;
                    // Storage::disk('s3')->put($s3Path, file_get_contents($image)); // save in s3 bucket
    
                    $destinationPath = 'image/questionnaire_image/';
                    $image->move($destinationPath, $uniqueName);
    
                    $image_path = $uniqueName;
                }
                Questionnaire_option::create([
                    'question_id'       => $request->question_id,
                    'type'              => $request->type,
                    'option_name'       => $image_path,
                    'interpretation_id' => $request->interpretation_id
                ]);
            }
        }
        elseif($request->type == 'multiple_image_text'){
            if(isset($request->option_id) && $request->option_id != ''){
                Questionnaire_option::where('id', $request->option_id)->update([
                    'option_name'       => $request->option_name,
                    'interpretation_id' => $request->interpretation_id
                ]);
            }else{
                Questionnaire_option::create([
                    'question_id'       => $request->question_id,
                    'type'              => $request->type,
                    'option_name'       => $request->option_name,
                    'interpretation_id' => $request->interpretation_id
                ]);
            }
        }
        elseif($request->type == 'sliding_scale'){
            if($request->slider_scale_update == 'yes'){
                foreach ($request->option_name as $index => $option_name_val) {
                    Questionnaire_option::where('id', $request->option_id[$index])
                    ->update([
                        'question_id'       => $request->question_id,
                        'type'              => $request->type,
                        'option_name'       => $option_name_val,
                        'interpretation_id' => $request->interpretation_id[$index] ?? null,
                    ]);
                }
            }else{
                foreach ($request->option_name as $index => $option_name_val) {
                    Questionnaire_option::create([
                        'question_id'       => $request->question_id,
                        'type'              => $request->type,
                        'option_name'       => $option_name_val,
                        'interpretation_id' => $request->interpretation_id[$index] ?? null,
                    ]);
                }
            }
        }

        return redirect('admin/questionnaire-option'.'/'.$request->question_id)->with('success', 'Option saved successfully!');
    }




    public function submit_point_system(Request $request){
        foreach ($request->pillar_id as $key => $pillar_id) {
            $points = [
                'stage_one_assessment_point' => $request->stage_one_assessment_point[$key] ?? null,
                'need_attention_point' => $request->need_attention_point[$key] ?? null,
                'looking_good_point' => $request->looking_good_point[$key] ?? null,
                'stage_two_assessment_point' => $request->stage_two_assessment_point[$key] ?? null,
                'made_booking_point' => $request->made_booking_point[$key] ?? null,
            ];
            Point_system::updateOrCreate(
                ['pillar_id' => $pillar_id],
                ['point' => serialize($points)]
            );
        }
        return redirect()->back()->with('success', 'Points saved successfully!');
    }


    public function delete_questionnaire(Request $request, $id)
    {
        $options = \DB::table('questionnaire_option')
            ->where('question_id', $id)
            ->where(function ($query) {
                $query->where('type', 'image')
                    ->orWhere('type', 'multiple_image_text');
            })
            ->pluck('option_name');

        $imageDestination = public_path('image/questionnaire_image/');

        foreach ($options as $imageName) {
            $imagePath = $imageDestination . $imageName;
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        \DB::table('questionnaire')->where('id', $id)->delete();
        \DB::table('questionnaire_option')->where('question_id', $id)->delete();
        return redirect()->back()->with('success', 'Question deleted successfully!');
    }


    public function delete_questionnaire_stage_one(Request $request, $id)
    {
        Stage_one_sub_question_option::where('stage_one_main_question_id', $id)->delete();
        Stage_one_sub_question::where('stage_one_main_question_id', $id)->delete();
        General_recommendation::where('stage_one_main_question_id', $id)->delete();
        Stage_one_main_question::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Question deleted successfully!');
    }




    public function edit_questionnaire(Request $request, $id){
        $get_all_health_pillar = Health_pillar::get();
        $get_all_interpretation = Interpretation::get();
        $questionnaire = Questionnaire::where('id', $id)->first();
        $questionnaire_option = Questionnaire_option::where('question_id', $id)->get();
        return view('admin.edit-questionnaire', compact('get_all_health_pillar', 'get_all_interpretation', 'questionnaire', 'questionnaire_option'));
    }






    public function view_questionnaire(Request $request, $id){
        $questionnaire = Questionnaire::where('id', $id)->first();
        $questionnaire_option = Questionnaire_option::where('question_id', $id)->get();
        return view('admin.view-questionnaire', compact('questionnaire_option', 'questionnaire')); 
    }


    public function view_questionnaire_stage_one(Request $request, $id){
        $complete_question = [];
        $main_question_data = [];
        $main_question = Stage_one_main_question::findOrFail($id);
        $main_question_data = [
            'test_name' => $main_question->test_name,
            'main_question_text' => $main_question->main_question_text
        ];
        $sub_questions = Stage_one_sub_question::where('stage_one_main_question_id', $id)->get();
        $sub_question_with_option = $sub_questions->map(function ($sub_que) {
            $options = Stage_one_sub_question_option::where('stage_one_sub_question_id', $sub_que->id)->get();
            $options = $options->map(function ($option) {
                return $option->toArray();
            });
            $sub_que->options = $options->toArray();
            return $sub_que->toArray();
        });
        $complete_question = [
            'main_question' => $main_question_data,
            'sub_question' => $sub_question_with_option->toArray()
        ];
        return view('admin.view-questionnaire-stage-one', compact('complete_question')); 
    }





    public function recommendation(Request $request){
        
        $health_pillar = Health_pillar::get();
        $all_active_profiles = Business_profile::select('business_profiles.*', 'users.business_name', 'users.assign_payment as perc')
            ->join('users', 'users.id', '=', 'business_profiles.user_id')
            ->where('business_profiles.profile_status', 'completed')
            ->where('users.roles', '=', 'sprovider')
            ->where('users.acount_status', 'true')
            ->get();

        $partner_service_product_data = [];

        foreach ($all_active_profiles as $profile) {
            $service_products = unserialize($profile->service_categories);
            $formatted_service_products = [];
            foreach ($service_products as $key => $service_product) {
                $gender_type = isset($service_product['gender_type']) && $service_product['gender_type'] ? ' ('.ucwords($service_product['gender_type']).')' : '';
                $formatted_service_products[] = [
                    'service_product_key' => $key,
                    'name' => $service_product['name'] . $gender_type
                ];
            }
            $partner_service_product_data[] = [
                'partner_id' => $profile->user_id,
                'business_name' => $profile->business_name,
                'service_product' => $formatted_service_products
            ];
        }

        $grouped_recommendations = [];
        $get_recommendation = Recommendation::select('recommendation.*', 'users.business_name', 'health_pillar.name as pillar_name', 'business_profiles.service_categories')
            ->join('users', 'users.id', '=', 'recommendation.partner_id')
            ->join('health_pillar', 'health_pillar.id', '=', 'recommendation.health_pillar_id')
            ->join('business_profiles', 'business_profiles.user_id', '=', 'recommendation.partner_id')
            ->get()->toArray();
        
        foreach ($get_recommendation as $rec) {
            $service_categories = unserialize($rec['service_categories']);
            $service_product_name = isset($service_categories[$rec['service_product_key']]) ? $service_categories[$rec['service_product_key']]['name'] : 'N/A';

            $service_product_gender_type = '';
            if (isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['gender_type']) && $service_categories[$rec['service_product_key']]['gender_type'] != '') {
                $service_product_gender_type = ' ('.strtoupper($service_categories[$rec['service_product_key']]['gender_type']).')';
            }    
        
            $pillar_id = $rec['health_pillar_id'];
            $level = $rec['level'];
        
            if (!isset($grouped_recommendations[$pillar_id])) {
                $grouped_recommendations[$pillar_id] = [
                    'pillar_id' => $pillar_id,
                    'pillar_name' => $rec['pillar_name'],
                    'levels' => []
                ];
            }
        
            if (!isset($grouped_recommendations[$pillar_id]['levels'][$level])) {
                $grouped_recommendations[$pillar_id]['levels'][$level] = [];
            }

            $grouped_recommendations[$pillar_id]['levels'][$level][] = [
                'id' => $rec['id'],
                'partner_id' => $rec['partner_id'],
                'service_product_key' => $rec['service_product_key'],
                'service_product_name' => $service_product_name . $service_product_gender_type,
                'created_at' => $rec['created_at'],
                'updated_at' => $rec['updated_at'],
                'business_name' => $rec['business_name'],
            ];
        }

        // dd($grouped_recommendations);

        return view('admin.recommendation', compact('health_pillar', 'partner_service_product_data', 'grouped_recommendations')); 
    }


    public function general_recommendation(Request $request, $id){
        $all_active_profiles = Business_profile::select('business_profiles.*', 'users.business_name', 'users.assign_payment as perc')
            ->join('users', 'users.id', '=', 'business_profiles.user_id')
            ->where('business_profiles.profile_status', 'completed')
            ->where('users.roles', '=', 'sprovider')
            ->where('users.acount_status', 'true')
            ->get();
        $partner_service_product_data = [];
        foreach ($all_active_profiles as $profile) {
            $service_products = unserialize($profile->service_categories);
            $formatted_service_products = [];
            foreach ($service_products as $key => $service_product) {
                $gender_type = isset($service_product['gender_type']) && $service_product['gender_type'] ? ' ('.ucwords($service_product['gender_type']).')' : '';
                $formatted_service_products[] = [
                    'service_product_key' => $key,
                    'name' => $service_product['name'] . $gender_type
                ];
            }
            $partner_service_product_data[] = [
                'partner_id' => $profile->user_id,
                'business_name' => $profile->business_name,
                'service_product' => $formatted_service_products
            ];
        }
        $grouped_recommendations = [];
        $get_recommendation = General_recommendation::select('general_recommendation.*', 'users.business_name', 'health_pillar.name as pillar_name', 'business_profiles.service_categories')
            ->join('users', 'users.id', '=', 'general_recommendation.partner_id')
            ->join('health_pillar', 'health_pillar.id', '=', 'general_recommendation.health_pillar_id')
            ->join('business_profiles', 'business_profiles.user_id', '=', 'general_recommendation.partner_id')
            ->where('general_recommendation.stage_one_main_question_id', '=', $id)
            ->get()->toArray(); 
        foreach ($get_recommendation as $rec) {
            $service_categories = unserialize($rec['service_categories']);
            $service_product_name = isset($service_categories[$rec['service_product_key']]) ? $service_categories[$rec['service_product_key']]['name'] : 'N/A';

            $service_product_gender_type = '';
            if (isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['gender_type']) && $service_categories[$rec['service_product_key']]['gender_type'] != '') {
                $service_product_gender_type = ' ('.strtoupper($service_categories[$rec['service_product_key']]['gender_type']).')';
            }    

            $pillar_id = $rec['health_pillar_id'];
            $question_result = $rec['question_result'];
            if (!isset($grouped_recommendations[$pillar_id])) {
                $grouped_recommendations[$pillar_id] = [
                    'pillar_id' => $pillar_id,
                    'pillar_name' => $rec['pillar_name'],
                    'question_results' => []
                ];
            }
            if (!isset($grouped_recommendations[$pillar_id]['question_results'][$question_result])) {
                $grouped_recommendations[$pillar_id]['question_results'][$question_result] = [];
            }
            $grouped_recommendations[$pillar_id]['question_results'][$question_result][] = [
                'id' => $rec['id'],
                'partner_id' => $rec['partner_id'],
                'service_product_key' => $rec['service_product_key'],
                'service_product_name' => $service_product_name . $service_product_gender_type,
                'created_at' => $rec['created_at'],
                'updated_at' => $rec['updated_at'],
                'business_name' => $rec['business_name'],
            ];
        }
        $main_question = Stage_one_main_question::where('id', $id)->first();
        $health_pillar = Health_pillar::where('id', $main_question->pillar_id)->get();  
        $main_question_id = $id;
        return view('admin.general-recommendation', compact('health_pillar', 'partner_service_product_data', 'grouped_recommendations', 'main_question_id', 'main_question')); 
    }


    public function default_recommendation(Request $request){
        $all_active_profiles = Business_profile::select('business_profiles.*', 'users.business_name', 'users.assign_payment as perc')
            ->join('users', 'users.id', '=', 'business_profiles.user_id')
            ->where('business_profiles.profile_status', 'completed')
            ->where('users.roles', '=', 'sprovider')
            ->where('users.acount_status', 'true')
            ->get();

        $partner_service_product_data = [];

        foreach ($all_active_profiles as $profile) {
            $service_products = unserialize($profile->service_categories);
            $formatted_service_products = [];
            foreach ($service_products as $key => $service_product) {
                $gender_type = isset($service_product['gender_type']) && $service_product['gender_type'] ? ' ('.ucwords($service_product['gender_type']).')' : '';
                $formatted_service_products[] = [
                    'service_product_key' => $key,
                    'name' => $service_product['name'] . $gender_type
                ];
            }
            $partner_service_product_data[] = [
                'partner_id' => $profile->user_id,
                'business_name' => $profile->business_name,
                'service_product' => $formatted_service_products
            ];
        }

        $grouped_recommendations = [];
        $get_recommendation = Default_recommendation::select('default_recommendation.*', 'users.business_name', 'business_profiles.service_categories')
            ->join('users', 'users.id', '=', 'default_recommendation.partner_id')
            ->join('business_profiles', 'business_profiles.user_id', '=', 'default_recommendation.partner_id')
            ->get()->toArray(); 
        
        foreach ($get_recommendation as $rec) {
            $service_categories = unserialize($rec['service_categories']);
            $service_product_name = isset($service_categories[$rec['service_product_key']]) ? $service_categories[$rec['service_product_key']]['name'] : 'N/A';
           
            $service_product_gender_type = '';
            if (isset($service_categories[$rec['service_product_key']]) && isset($service_categories[$rec['service_product_key']]['gender_type']) && $service_categories[$rec['service_product_key']]['gender_type'] != '') {
                $service_product_gender_type = ' ('.strtoupper($service_categories[$rec['service_product_key']]['gender_type']).')';
            }
        
            $grouped_recommendations[] = [
                'id' => $rec['id'],
                'partner_id' => $rec['partner_id'],
                'wellbeing_point' => $rec['wellbeing_point'],
                'service_product_key' => $rec['service_product_key'],
                'service_product_name' => $service_product_name . $service_product_gender_type,
                'created_at' => $rec['created_at'],
                'updated_at' => $rec['updated_at'],
                'business_name' => $rec['business_name'],
            ];
        }

        return view('admin.default-recommendation', compact('partner_service_product_data', 'grouped_recommendations')); 
    }


    public function recommendation_submit(Request $request){
        foreach ($request->selected_partner_id as $index => $partnerId) {
            $existingRecommendation = Recommendation::where('health_pillar_id', $request->health_pillar_id)
                ->where('level', $request->level)
                ->where('partner_id', $partnerId)
                ->where('service_product_key', $request->selected_service_key[$index])
                ->first();
        
            if (!$existingRecommendation) {
                $recommendation = new Recommendation();
                $recommendation->health_pillar_id = $request->health_pillar_id;
                $recommendation->level = $request->level;
                $recommendation->partner_id = $partnerId;
                $recommendation->service_product_key = $request->selected_service_key[$index];
                $recommendation->save();
            }
        }

        return redirect()->back()->with('success', 'Recommendation added successfully!');
    }



    public function general_recommendation_submit(Request $request){
        foreach ($request->selected_partner_id as $index => $partnerId) {
            $existingRecommendation = General_recommendation::where('health_pillar_id', $request->health_pillar_id)
                ->where('question_result', $request->question_result)
                ->where('stage_one_main_question_id', $request->stage_one_main_question_id)
                ->where('partner_id', $partnerId)
                ->where('service_product_key', $request->selected_service_key[$index])
                ->first();
        
            if (!$existingRecommendation) {
                $recommendation = new General_recommendation();
                $recommendation->health_pillar_id = $request->health_pillar_id;
                $recommendation->question_result = $request->question_result;
                $recommendation->stage_one_main_question_id = $request->stage_one_main_question_id;
                $recommendation->partner_id = $partnerId;
                $recommendation->service_product_key = $request->selected_service_key[$index];
                $recommendation->save();
            }
        }

        return redirect()->back()->with('success', 'Recommendation added successfully!');
    }


    public function default_recommendation_submit(Request $request){
        foreach ($request->selected_partner_id as $index => $partnerId) {
            $existingRecommendation = Default_recommendation::where('partner_id', $partnerId)
                ->where('service_product_key', $request->selected_service_key[$index])
                ->first();
        
            if (!$existingRecommendation) {
                $recommendation = new Default_recommendation();
                $recommendation->partner_id = $partnerId;
                $recommendation->wellbeing_point = $request->wellbeing_point;
                $recommendation->service_product_key = $request->selected_service_key[$index];
                $recommendation->save();
            }
        }

        return redirect()->back()->with('success', 'Recommendation added successfully!');
    }


    public function recommendation_delete(Request $request, $id){
        Recommendation::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Recommendation deleted successfully!');
    }

    public function general_recommendation_delete(Request $request, $id){
        General_recommendation::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Recommendation deleted successfully!');
    }


    public function default_recommendation_delete(Request $request, $id){
        Default_recommendation::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Recommendation deleted successfully!');
    }


    public function user_personal_result(Request $request){
        $get_questionnaire_submission = Assessment_point::select('assessment_point.*', 'users.email', 'users.business_phone_number', 'users.firstname', 'users.lastname', 'users.companyreferrel')
            ->leftJoin('users', 'users.id', '=', 'assessment_point.user_id')
            ->whereNotNull('users.id')
            ->groupBy('assessment_point.user_id')
            ->get(); 

        return view('admin.user-personal-result', compact('get_questionnaire_submission'));
    }

    public function clear_first_clicked(Request $request, $user_id){
        if($user_id){
            First_clicked::where('user_id', $user_id)->update(['click_type'=>'', 'current_month'=>'']);
            return redirect()->back()->with('success', 'Clear month clicked successfully!');
        }else{
            return redirect()->back()->with('error', 'User not found!');
        }
    }


    public function delete_questionnaire_submission(Request $request, $id, $stage, $pillar_id, $user_id, $month){

        if($stage == 'stage_1'){
            $delete_submission = Point_submission::where('id', $id)->delete();
            $delete_submission = Assessment_point::where('pillar_id', $pillar_id)->where('user_id', $user_id)->where('month', $month)->delete();
        }
        if($stage == 'stage_2'){
            $delete_submission = Questionnaire_submission::where('id', $id)->delete();
        }

        return redirect()->back()->with('success', 'questionnaire submission deleted successfully!');
    }


    public function delete_point_submission(Request $request, $id, $user_id, $month){
        $delete_submission = Point_submission::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Point submission deleted successfully!');
    }

    
    public function check_personal_result(Request $request, $user_id){
        $month = date('m-Y');
        if(isset($_GET['month']) && $_GET['month'] != ''){
            $month = $_GET['month'];
        }

		$current_month = Carbon::now()->format('m-Y');

		$check_user_questionnaire_submission = Questionnaire_submission::select('questionnaire_submission.*', 'users.firstname', 'users.lastname', 'health_pillar.name as health_pillar_name', 'health_pillar.id as health_pillar_id')
            ->leftJoin('users', 'users.id', '=', 'questionnaire_submission.user_id')
            ->leftJoin('health_pillar', 'health_pillar.id', '=', 'questionnaire_submission.pillar_id')
            ->where('user_id', $user_id)->where('month', $month)->orderBy('id', 'desc')->get();
        
        $check_user_questionnaire_submission_stage_1 = Point_submission::select('point_submission.*', 'users.firstname', 'users.lastname', 'health_pillar.name as health_pillar_name', 'health_pillar.id as health_pillar_id')
            ->leftJoin('users', 'users.id', '=', 'point_submission.user_id')
            ->leftJoin('health_pillar', 'health_pillar.id', '=', 'point_submission.pillar_id')
            ->where('user_id', $user_id)->where('month', $month)->orderBy('id', 'desc')->get();  
  
		$user_questionnaire_data = [];
		if($check_user_questionnaire_submission){
			$user_questionnaire_data = $check_user_questionnaire_submission;
		}else{
			$user_questionnaire_data = [];
		}

        $user_questionnaire_data_stage_1 = [];
		if($check_user_questionnaire_submission_stage_1){
			$user_questionnaire_data_stage_1 = $check_user_questionnaire_submission_stage_1;
		}else{
			$user_questionnaire_data_stage_1 = [];
		} 

        $user_id = $user_id;
        $user_detail = User::where('id', $user_id)->first();

        return view('admin.check-personal-result', compact('user_questionnaire_data', 'user_questionnaire_data_stage_1', 'month', 'user_id', 'user_detail'));
    }


    public function all_wellbeing_queries(){
        $all_wellbeing_enquiry = Wellbeing_enquiry::select('wellbeing_enquiry.*', 'users.email', 'users.business_phone_number', 'users.firstname', 'users.lastname')
            ->leftJoin('users', 'users.id', '=', 'wellbeing_enquiry.user_id')
            ->get();

        return view('admin.all-wellbeing-queries', compact('all_wellbeing_enquiry'));
    }



    public function area_enquiry(){
        $area_enquiry = Query_submit::orderBy('id', 'desc')->get();

        return view('admin.area-enquiry', compact('area_enquiry'));

    }


    public function delete_data(Request $request){
        if($request->type == 'stage_1_option'){
            // delete option only
            $id = $request->id;
            Stage_one_sub_question_option::where('id', $id)->delete();
        }
        if($request->type == 'stage_1_sub_question'){
            // delete sub-question along with their option
            $id = $request->id;
            Stage_one_sub_question::where('id', $id)->delete();
            stage_one_sub_question_option::where('stage_one_sub_question_id', $id)->delete();
        }
        if($request->type == 'questionnaire_option'){
            // delete option only
            $id = $request->id;
            Questionnaire_option::where('id', $id)->delete();
        }
        return redirect()->back()->with('success', 'Deleted successfully!');
    }


}

