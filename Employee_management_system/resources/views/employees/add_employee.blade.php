@extends('layouts.app')
@section('content')
    <div class="row bg-secondary rounded mb-3">
        <h3 style="color: aliceblue;"><i class="bi bi-person-plus-fill"></i> Add New Employee</h3>
    </div>
    
    <nav class="my-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Home</a></li>
            <li class="breadcrumb-item active">Add New Employee</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-body">
                    <form action="/add_employee" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="#of Employee">Last EmpID:</label>
                                <input type="text" name="last" class="form-control fw-bold" disabled value={{$lastEmp_id}} style="color: green">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="empid" class="form-label fw-bold">EMP ID:</label>
                                <input type="text" name="emp_id" id="emp_id" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="name" class="form-label fw-bold">Full Name:</label>
                                <input type="text" name="full_name" id="full_name" placeholder="Enter Employee Name" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="email" class="form-label fw-bold">Email:</label>
                                <input type="email" name="email" id="email" placeholder="Enter Email Address" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="phone" class="form-label fw-bold">Phone:</label>
                                <input type="text" name="phone" id="phone" placeholder="Enter Phone number" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="address" class="form-label fw-bold">Address:</label>
                                <input type="text" name="address" id="address" placeholder="Enter Address" class="form-control">
                            </div>
                        </div>    
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="age" class="form-label fw-bold">Age:</label>
                                <input type="number" name="age" id="age" placeholder="Enter employee age" class="form-control">
                            </div>
                        </div> 
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="position" class="form-label fw-bold">Position:</label>
                                <input type="text" name="position" id="position" placeholder="Enter Position" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="date" class="form-label fw-bold">Join Date:</label>
                                <input type="date" name="join_date" id="join_date" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="period" class="form-label fw-bold">Period:</label>
                                <input type="number" name="period" id="period" placeholder="Enter Contract peroid" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="resume" class="form-label fw-bold">Resume:</label>
                                <input class="form-control form-control" id="resume" name="resume" type="file">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary text-center"><i class="bi bi-plus-circle"></i> Add</button>                  
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection