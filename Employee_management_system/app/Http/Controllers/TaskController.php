<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Employee;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create() {
        $employees = Employee::all();
        return view('task.create_task', ['employees'=> $employees]);
    }

    public function store(Request $request) {
        $inputs = $request->validate([
            'emp_id'=> 'required',
            'desc' => 'nullable',
            'start' => 'required',
            'end' => 'required',
            'instruction' => 'nullable'
        ]);

        Task::create($inputs);
        return \redirect('admin')->withSuccess("A task assign for {$inputs['emp_id']} successfully!");
    }

    public function check() {
        $tasks = Task::all();
        return view('task.check_status', ['tasks'=>$tasks]);
    }
}
