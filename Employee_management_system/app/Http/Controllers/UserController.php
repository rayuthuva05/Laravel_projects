<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function login(Request $request) {
        $inputs = $request-> validate([
            'user' => 'required',
            'password' => 'required'
        ]);

        if (auth()->attempt(['username'=> $inputs['user'],'password'=> $inputs['password']])) {
            $request->session()->regenerate();
            return \redirect('admin');
        }
        return back() -> withErrors([
            'username' => 'Invalid username or password!!'
        ]);
    }

    public function logout() {
        auth()-> logout();
        return \redirect('login');
    }

    public function admin() {
        $employees= Employee::all();
        $count = Employee::count();
        return view('admin_dash', compact('employees','count'));
    }

    public function index()
    {
        return view('login');
    }

    
}
