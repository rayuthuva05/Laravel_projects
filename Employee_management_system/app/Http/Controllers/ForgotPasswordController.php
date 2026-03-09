<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function showforgotpasswordform(){
        return view('auth.forgotPassword');
    }

    public function submitforgotpasswordform(Request $request) {
        $request->validate([
            'email'=>'required|email|exists:users,email'
        ]);

        $token= Str::random(64);

        DB::table('password_resets')->insert([
            'email'=>$request->input('email'),
            'token'=>$token,
            'created_at'=>Carbon::now()
        ]);

        Mail::send('email.forgotPassword',['token'=>$token], function($message) use($request){
            $message->to($request->input('email'));
            $message->subject('Reset Password');
        });

        return back()->with('Message', 'We have email you reset password link!');
    }

    public function showresetpasswordform($token) {
        return view('auth.forgotPasswordLink',['token'=>$token]);
    }

    public function submitresetpasswordform(Request $request) {
        $request->validate([
            'email'=>'required|email|exists:users',
            'password'=>'required|confirmed',
            'password_confirm'=> 'required'
        ]);

        $password_reset_request = DB::table('password_resets')
        ->where('email',$request->input('email'))
        ->where('token',$request->$token)
        ->first();

        if(!$password_reset_request){
            return back()->with('error','Invalid Token!');
        }

        User::where('email',$request->input('email'))
        ->update(['password'=> Hash::make($request->input('password'))])->delete();

        return \redirect('login')->withSuccess('Password has been changed');
    }
}
