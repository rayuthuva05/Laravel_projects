<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'index']);
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::get('/admin', [UserController::class, 'admin']);
Route::get('/add_employee', [EmployeeController::class, 'create']);
Route::post('/add_employee', [EmployeeController::class, 'store']);
Route::post('/logout', [UserController::class, 'logout']);
Route::get('employees/{id}/edit', [EmployeeController::class, 'edit']);
Route::put("employees/{id}/update", [EmployeeController::class, 'update']);
Route::get("employees/{id}/delete", [EmployeeController::class, 'delete']);

Route::get("/create_task", [TaskController::class, 'create']);
Route::post("/add_task", [TaskController::class, 'store']);
Route::get("/check_tasks", [TaskController::class, 'check']);

Route::get("forgot-password", [ForgotPasswordController::class, 'showforgotpasswordform'])->name('forgot.password.get');
Route::post("forgot-password", [ForgotPasswordController::class, 'submitforgotpasswordform'])->name('forgot.password.post');
Route::get("reset-password/{token}", [ForgotPasswordController::class, 'showresetpasswordform'])->name('reset.password.get');
Route::post("reset-password", [ForgotPasswordController::class, 'submitresetpasswordform'])->name('reset.password.post');


// Route::get('/test-mail', function () {
//     Mail::raw('Test email from Laravel', function ($message) {
//         $message->to('ravithuva05@gmail.com')
//                 ->subject('Test Mail');
//     });

//     return 'Mail sent!';
// });

?>