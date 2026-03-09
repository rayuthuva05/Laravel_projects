<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/sample', function () {
    return view('sample');
})->middleware('is_admin');

Route::get('/register', function () {
    if(Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('registeration');
});
Route::get('/login', function() {
    if(Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('login');
})->name('login');

Route::post('login', [UserController::class, 'logincheck'])->name('logincheck');
Route::post('signup', [UserController::class, 'registercheck'])->name('registercheck');
Route::get('dashboard', [UserController::class, 'goDashboard'])->name('dashboard');
Route::get('logout', [UserController::class, 'logout'])->name('logout');
?>