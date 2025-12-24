<?php

namespace App\Http\Controllers\Auth;
use App\Mail\ResetPassword;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\User;
use Mail;

class PasswordResetLinkController extends Controller{

    public function create(){
        return view('auth.forgot-password');
    }

    public function store(Request $request){
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $get_user = User::where('email', $request->email)->first();

        if($get_user){

            $token = Str::random(64);
            $token_expiry = Carbon::now()->addHours(24);
            $check_pwd = \DB::table('password_resets')->where('email', $request->email)->first();
            if($check_pwd){
                \DB::table('password_resets')->where('email', $request->email )->update([
                    'token' => $token, 
                    'created_at' => Carbon::now(),
                    'token_expiry' => $token_expiry, // Update token expiry
                ]);
            }else{
                \DB::table('password_resets')->insert([
                    'email' => $request->email, 
                    'token' => $token, 
                    'created_at' => Carbon::now(),
                    'token_expiry' => $token_expiry, // Insert token expiry
                ]);
            }
    
            $user_name = User::where('email', $request->email)->first()->firstname;
            
            // $link =  'https://bocoflex.com/reset-password/'.$token.'?email='.$request->email;
            $link =  url('reset-password/'.$token.'?email='.$request->email);
            
            
            // ========== send email to user start ============
            $data = [
                'subject' => 'Reset your Kandor password',
                'email' => $request->email,
                'name' => $user_name,
                'link' => $link,
            ];
            
            try {
                Mail::send(['html' => 'email.password_reset'], $data, function($message) use ($data) {
                    $message->to($data['email'])->subject($data['subject']);
                });
            }
            catch (Swift_RfcComplianceException $e) {
                \Log::error('Email address format does not comply with RFC 2822 standards: ' . $e->getMessage());
                // return Redirect::back();
            }
            catch (\Exception $e) {
                \Log::error('General password email error: ' . $e->getMessage());
            }
            
            return redirect()->back()->with('status', trans('A reset link has been sent to your email address.'));
            // ========== send email to user end ============
            
    
            // $status = Password::sendResetLink(
            //     $request->only('email')
            // );
    
            // return $status == Password::RESET_LINK_SENT
            //             ? back()->with('status', __($status))
            //             : back()->withInput($request->only('email'))
            //                     ->withErrors(['email' => __($status)]);

        }else{
            return redirect()->back()->with('error', 'Email address not found!');
        }
        

    }
}

