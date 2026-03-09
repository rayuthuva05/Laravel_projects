<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('login');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lastEmployee = Employee::orderBy('id', 'desc')->first();
        $lastEmp_id = $lastEmployee ? $lastEmployee->emp_id : 'J/B1/00';
        return view('employees.add_employee', ['lastEmp_id'=> $lastEmp_id]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request);
        $inputs = $request-> validate([
            'emp_id' => 'required',
            'full_name' => 'required',
            'email'=> 'required',
            'phone' => 'required',
            'address' => 'required',
            'age' => 'required | numeric',
            'position' => 'required',
            'join_date' => 'required',
            'period' => 'required',
            'resume' => 'required|mimes: pdf,docx|max:10000'
        ]);

        $resumeName=time().".".$request->resume->extension();
        $request->resume->move(public_path('resumes'),$resumeName);

        $employee= new Employee;
        $employee->emp_id = $request->emp_id;
        $employee->full_name = $request->full_name;
        $employee->email = $request-> email;
        $employee->phone = $request -> phone;
        $employee->address = $request-> address;
        $employee-> age = $request -> age;
        $employee-> postion = $request->position;
        $employee-> join_date = $request-> join_date;
        $employee -> period = $request -> period;
        $employee -> resume = $resumeName;
        $employee -> save();

        //$inputs['resume']= $resumeName;
        //Employee::create($inputs);

        return redirect('/admin')->withSuccess('An Employee has been Added.');
    }

    public function edit(string $id)
    {
        $employee= Employee::find($id);
        return view('employees.edit', ['employee'=>$employee]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee= Employee::find($id);
        $inputs= $request->all();
        $employee->update($inputs);
        return \redirect('/admin')->withSuccess('A record has been updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $id)
    {
        $employee =Employee::find($id);
        $employee->delete();
        return back()->withSuccess('An employee has been deleted!.');
    }
}
