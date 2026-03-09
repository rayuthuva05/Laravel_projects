@extends('layouts.app')
@section('content')   
   <div class="row bg-secondary rounded mb-3">
        <h3 style="color: aliceblue;"><i class="bi bi-clipboard-data-fill"></i> Overview</h3>
    </div>
    <div class="row justify-content-between mb-5">
        <div class="col-md-3 bg-warning-subtle text-center p-4 rounded shadow">
            <h3>Total Employees</h3>
            <h2 class="text-center">{{$count}}</h2>
        </div>
        <div class="col-md-3 bg-warning-subtle text-center p-4 rounded shadow">
            <h3>Departments</h3>
            <h2 class="text-center">1</h2>
        </div>
        <div class="col-md-3 bg-warning-subtle text-center p-4 rounded shadow">
            <h3>Quick stats</h3>
            <h2 class="text-center">soon...</h2>
        </div>
    </div>
    <hr>
    <div class="row mt-3 mb-5">
        <div class="d-flex justify-content-between">
            <h5><i class="bi bi-journal-richtext"></i>List all Employees</h5>
            <a href="/add_employee" class="btn btn-primary"><i class="bi bi-person-fill-add"></i></i> New Employee</a>
        </div>
        <div class="col-md-12 table-responsive mt-3">
            <table class="table table-bordered rounded table-striped table-hover">
                <thead class="table-primary">
                    <th>NO</th>
                    <th>EMP_ID</th>
                    <th>Name</th>
                    <th>Phone No</th>
                    <th>Position</th>
                    <th>Join Date</th>
                    <th>Period</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    @foreach ($employees as $employee)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$employee->emp_id}}</td>
                        <td>{{$employee->full_name}}</td>
                        <td>{{$employee->phone}}</td>
                        <td>{{$employee->postion}}</td>
                        <td>{{$employee->join_date}}</td>
                        <td>{{$employee->period}}</td>
                        <td>
                            <a href="/employees/{{$employee->id}}/edit" class="bi bi-pencil-square btn-dark btn-sm"></a>
                            <a href="/employees/{{$employee->id}}/delete" class="bi bi-trash btn btn-danger btn-sm"></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <hr>
    <div class="row mt-3 justify-content-between">
        <div class="col-md-5 bg-light rounded shadow text-center p-3">
            <h2>Assign Task</h2>

            <a href="/create_task" class="btn btn-success"><i class="bi bi-journal-plus"></i> Add</a>
            <a href="/check_tasks" class="btn btn-danger"><i class="bi bi-journal-check"></i> Check</a>
        </div>
        <div class="col-md-5 bg-light p-3 rounded shadow text-center">
            <h2>Salary calculation</h2>

            <button class="btn btn-success"><i class="bi bi-plus-square-fill"></i> Entroll</button>
            <button class="btn btn-warning"><i class="bi bi-calculator-fill"></i> Calculate</button>
        </div>
    </div>
@endsection