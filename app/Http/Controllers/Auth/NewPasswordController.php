<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use App\Models\User;
use Carbon\Carbon;

class NewPasswordController extends Controller{ 

    public function create(Request $request){
        return view('auth.reset-password', ['request' => $request]);
    }


    public function store(Request $request){
        $customMessages = [
            'password.regex' => 'The password must be contain at least one uppercase letter and one number.'
        ];

        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6', 'max:100', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
        ], $customMessages);

        $updatePassword = \DB::table('password_resets')->where([
            'email' => $request->email, 
            'token' => $request->token
        ])->first();

        if(!$updatePassword){
            return back()->withInput()->with('error', 'This password reset token is invalid or expired.');
        }

        if($updatePassword->token_expiry != ''){
            $tokenExpiry = Carbon::parse($updatePassword->token_expiry);
            if(Carbon::now()->diffInHours($tokenExpiry) > 24) {
                \DB::table('password_resets')->where(['email' => $request->email])->delete();
                return back()->withInput()->with('error', 'This password reset link has expired. Please request a new one.');
            }
        }

        $user = User::where('email', $request->email)->update(['password' => Hash::make($request->password)]);
        \DB::table('password_resets')->where(['email'=> $request->email])->delete();

        $user_role = User::where('email', $request->email)->first()->roles;

        if($user_role == 'guest'){
            return redirect('/login')->with('success', 'Your password has been changed!');
        }

        if($user_role == 'sprovider'){
            return redirect('/sp_login')->with('success', 'Your password has been changed!');
        }

        if($user_role == 'advocate'){
            return redirect('/advocate-login')->with('success', 'Your password has been changed!');
        }


        // $status = Password::reset(
        //     $request->only('email', 'password', 'password_confirmation', 'token'),
        //     function ($user) use ($request) {
        //         $user->forceFill([
        //             'password' => Hash::make($request->password),
        //             'remember_token' => Str::random(60),
        //         ])->save();

        //         event(new PasswordReset($user));
        //     }
        // );


        // return $status == Password::PASSWORD_RESET
        //             ? redirect()->route('login')->with('status', __($status))
        //             : back()->withInput($request->only('email'))
        //                     ->withErrors(['email' => __($status)]);           

    }

}

