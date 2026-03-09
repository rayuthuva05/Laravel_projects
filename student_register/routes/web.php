<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/',[StudentController::class,'viewform']);

Route::post('/add-student',[StudentController::class,'add_student']);