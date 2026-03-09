<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function registercheck(Request $request) {
        $validation = $request->validate([
            'name'=> 'required',
            'email'=> 'required|email',
            'password'=> 'required',
        ]);

        $user = User::Create($validation);

        Auth::login($user);

        return redirect()->route('login');
    }

    public function logincheck(Request $request) {
        $credential = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required|min:8|max:12',
        ]);

        if(Auth::attempt($credential)){
            return redirect()->route('dashboard');
        }
    }

    public function goDashboard() {
        if(Auth::check() && Auth::user()->usertype=='admin'){
            return view('admin.dashboard');
        }
        else if(Auth::check() && Auth::user()->usertype=='user'){
            return view('dashboard');
        }else{
            return redirect('/');
        }
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }
}
