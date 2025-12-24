<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\CustomerRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use App\Services\Login\RememberMeExpiration;
use App\Models\User;
use App\Models\Point_submission;
use App\Models\User_history;
use Swift_RfcComplianceException;
use Exception;
use Carbon\Carbon;
use Mail;
use App\Traits\CommonTrait;

class AuthenticatedSessionController extends Controller {
  use RememberMeExpiration;
  use CommonTrait;


  /**
   * Display the login view.
   *
   * @return \Illuminate\View\View
   */
  public function create(){
    if(Auth::check()){
      return redirect('/homenew');
    }else{
      if(!session()->has('url.intended')){
        session(['url.intended' => url()->previous()]);
      } 
      return view('auth.login');
    }
  }

  /**
  * Handle an incoming authentication request.
  *
  * @param  \App\Http\Requests\Auth\LoginRequest  $request
  * @return \Illuminate\Http\RedirectResponse
  */
  public function store(LoginRequest $request){
    $credentials = $request->getCredentials();
    if(!Auth::validate($credentials)):
      return redirect()->to('login')->withErrors(trans('auth.failed'))->withInput();
    endif;

    $user = Auth::getProvider()->retrieveByCredentials($credentials);

    if($user->roles == 'sprovider'){
      return redirect('login')->with('error','You are already registered with Partner.')->withInput();
    }

    if($user->roles == 'advocate'){
      return redirect('login')->with('error','You are already registered with Advocate.')->withInput();
    }

    if($user->email_verify !== 1){
      $user_id = User::where('email', $request->email)->first();
      return redirect('login')->with('error','Please verify your email.')->with('email', $request->email)->with('user_id' , $user_id)->withInput();
    }

    if($user->deactivate == 1){
      return redirect('login')->with('error','These credentials do not match our records.')->withInput();
    }

    if($user->user_status == 'unapproved'){
      return redirect('login')->with('error','You will be notified via email once you have been approved.')->withInput();
    }

    if($user->user_status == 'Rejected'){
      return redirect('login')->with('error','Your account is rejected.')->withInput();
    }


    if($user->user_detail != ''){
      $uns_user_detail = unserialize($user->user_detail);
      $new_req_ip = $request->header('X-Forwarded-For') ?? $request->header('x-real-ip') ?? $request->ip();
      $db_ip = $uns_user_detail['ip'];
      if($new_req_ip != '' && $db_ip != ''){
        if(($new_req_ip != $db_ip)){
          // send the security email to user
          $user_data = [
            'subject' => 'Important: Security alert on your account',
            'email' => $request->email, 
            'name' => $user->firstname
          ];

          // try {
          //   $send_email = Mail::send(['html' => 'email.user.security_alert'], $user_data, function($message) use ($user_data) {
          //   	$message->to($user_data['email'])->subject($user_data['subject']);
          //   });
          // } catch (Swift_RfcComplianceException $e) {
          //   \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
          //   // return Redirect::back();
          // } catch (\Exception $e) {
          //   \Log::error('user alert email error: ' . $e->getMessage());
          // }

        }
      }
    }else{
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

      User::where('id', $user->id)->update(['user_detail' => $ser_user_data]);
      
    }
  

    if($user->roles == 'guest'){
        
      User::where('id', $user->id)->update(['last_login' => now()]);

      $get_setting = \DB::table('user_history_setting')->where('setting_type', 'login')->first();
      if($get_setting && $get_setting->save_or_not == 1){
        // ======= insert login history ======
        User_history::create(['user_id'=>$user->id,'history_type'=>'login']);

        $start_of_week = Carbon::now()->startOfWeek()->toDateString();
        $end_of_week   = Carbon::now()->endOfWeek()->toDateString();

        $current_week = Carbon::now()->format('W-Y');
        $user_weekly_login_data = Point_submission::where('flow_name', 'weekly_login_done')
          ->whereBetween('created_at', [$start_of_week, $end_of_week])
          ->where('user_id', $user->id)
          ->exists();

        if (! $user_weekly_login_data) {
          $flow_submitted = [
            'type' => 'weekly_login_done',
            'is_submit' => 'yes',
            'flow_result' => 'weekly_login_done',
            'flow_point' => $this->get_point('weekly_logins'),
            'date' => now()->toDateTimeString(),
            'week' => $current_week,
          ];
          Point_submission::create([
            'user_id'         => $user->id,
            'pillar_id'       => null,
            'flow_name'       => 'weekly_login_done',
            'flow_submitted'  => serialize($flow_submitted),
            'final_point'     => $this->get_point('weekly_logins'),
            'month'           => Carbon::now()->format('m-Y'),
          ]);
        }

        // monthly login streak point
        $current_month = Carbon::now()->format('m-Y');
        $start_of_month = Carbon::now()->startOfMonth();
        $end_of_month   = Carbon::now()->endOfMonth();
        $total_weeks = ceil($start_of_month->diffInDays($end_of_month) / 7);
        $weeks_with_login = Point_submission::where('flow_name', 'weekly_login_done')
          ->where('user_id', $user->id)
          ->whereBetween('created_at', [$start_of_month, $end_of_month])
          ->get()
          ->groupBy(function($item) {
            return Carbon::parse($item->created_at)->format('W');
          })
          ->count();
        $monthly_streak_exists = Point_submission::where('flow_name', 'monthly_login_streak')
          ->where('month', $current_month)
          ->where('user_id', $user->id)
          ->exists();  
         
        if ($weeks_with_login >= $total_weeks && ! $monthly_streak_exists) {
          $flow_submitted = [
            'type' => 'monthly_login_streak',
            'is_submit' => 'yes',
            'flow_result' => 'monthly_login_streak',
            'flow_point' => $this->get_point('monthly_login_streak'),
            'date' => now()->toDateTimeString(),
            'month' => $current_month,
          ];
          Point_submission::create([
            'user_id'        => $user->id,
            'pillar_id'      => null,
            'flow_name'      => 'monthly_login_streak',
            'flow_submitted' => serialize($flow_submitted),
            'final_point'    => $this->get_point('monthly_login_streak'),
            'month'          => $current_month
          ]);
        }

        // =====================
      }
        
      Auth::login($user, $request->get('remember'));
      if($request->get('remember')):
        $this->setRememberMeExpiration($user);
      endif;

      if(session()->has('url.intended')){
        $url = URL::to("/calendar_view");
        if(session()->get('url.intended') === $url){
          return redirect(session()->get('url.intended'));
        }else{
          return redirect('/homenew');
        }
      }else{
        return redirect('/homenew');
      }
    }


  }

  public function destroy(Request $request){
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
  }

  public function create_sp(){
    if(Auth::check()){
      return redirect('/dashboard');
    }else{
      return view('auth.sp_login');
    }
  }

  public function create_advocate(){
    if(Auth::check()){
      return redirect('/advocate-dashboard');
    }else{
      return view('auth.advocate-login');
    }
  }






  public function store_sp(LoginRequest $request){
    
    $credentials = $request->getCredentials();
    if(!Auth::validate($credentials)):
      return redirect()->to('sp_login')->withErrors(trans('auth.failed'))->withInput();
    endif;

    $user = Auth::getProvider()->retrieveByCredentials($credentials);
    if($user->roles == 'guest'){
      return redirect('sp_login')->with('error','You are already registered with Guest.')->withInput();
    }
    if($user->roles == 'advocate'){
      return redirect('sp_login')->with('error','You are already registered with Advocate.')->withInput();
    }

    if($user->email_verify !== 1){
      $user_id = User::where('email', $request->email)->first();
      return redirect('sp_login')->with('error','Please verify your email.')->with('email', $request->email)->with('user_id' , $user_id)->withInput();
    }

    if($user->deactivate == 1){
      $user = User::where('email', $request->email)->first();
      if ($user) {
        return redirect('sp_login')->with('reactivate', 'Your account has been deactivated. <br> Click <a style="text-decoration: underline" class="text-red-600" href="' . route('reactivate', ['id' => $user->id]) . '"><strong>here</strong></a> to reactivate again')->withInput();
      } else {
        return redirect('sp_login')->with('reactivate', 'Your account has been deactivated.')->withInput();
      }
    }

    if($user->user_status == 'unapproved'){
      return redirect('sp_login')->with('error','You will be notified via email once you have been approved.')->withInput();
    }

    if($user->user_status == 'Rejected'){
      return redirect('sp_login')->with('error','Your account is rejected.')->withInput();
    }

    if($user->roles == 'sprovider'){
      Auth::login($user, $request->get('remember'));
      if($request->get('remember')):
        $this->setRememberMeExpiration($user);
      endif;
      return redirect('dashboard');
    }
  }







  public function store_advocate(LoginRequest $request){
    
    $credentials = $request->getCredentials();

    if(!Auth::validate($credentials)):
      return redirect()->to('advocate-login')->withErrors(trans('auth.failed'))->withInput();
    endif;

    $user = Auth::getProvider()->retrieveByCredentials($credentials);
    if($user->roles == 'guest'){
      return redirect('advocate-login')->with('error','You are already registered with Guest.')->withInput();
    }

    if($user->roles == 'sprovider'){
      return redirect('advocate-login')->with('error','You are already registered with Partner.')->withInput();
    }

    if($user->email_verify !== 1){
      $user_id = User::where('email', $request->email)->first();
      return redirect('advocate-login')->with('error','Please verify your email.')->with('email', $request->email)->with('user_id' , $user_id)->withInput();
    }

    if($user->deactivate == 1){
      $user = User::where('email', $request->email)->first();
      if ($user) {
        return redirect('advocate-login')->with('reactivate', 'Your account has been deactivated. <br> Click <a style="text-decoration: underline" class="text-red-600" href="' . route('reactivate', ['id' => $user->id]) . '"><strong>here</strong></a> to reactivate again')->withInput();
      } else {
        return redirect('advocate-login')->with('reactivate', 'Your account has been deactivated.')->withInput();
      }
    }

    if($user->user_status == 'unapproved'){
      return redirect('advocate-login')->with('error','You will be notified via email once you have been approved.')->withInput();
    }

    if($user->user_status == 'Rejected'){
      return redirect('advocate-login')->with('error','Your account is rejected.')->withInput();
    }

    if($user->roles == 'advocate'){
      Auth::login($user, $request->get('remember'));
      if($request->get('remember')):
        $this->setRememberMeExpiration($user);
      endif;
      return redirect('advocate-dashboard');
    }
  }

}

