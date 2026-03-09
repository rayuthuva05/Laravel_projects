<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function viewform(){
        return view('student_reg');
    }

    public function add_student(Request $req){
        //dd($req->all());
        Student::create($req->all());
    }
}
