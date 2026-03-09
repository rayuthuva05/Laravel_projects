@extends('layouts.app')
@section('content')
    <div class="row bg-secondary rounded mb-3">
        <h3 style="color: aliceblue;"><i class="bi bi-pencil-fill"></i> Edit Employee Details</h3>
    </div>
    
    <nav class="my-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin">Home</a></li>
            <li class="breadcrumb-item active">Edit Employee Details</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-body">
                    <form action="/employees/{{$employee->id}}/update" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="empid" class="form-label fw-bold">EMP ID:</label>
                                <input type="text" name="emp_id" id="emp_id" class="form-control" value="{{$employee->emp_id}}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="name" class="form-label fw-bold">Full Name:</label>
                                <input type="text" name="full_name" id="full_name" value="{{$employee->full_name}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="email" class="form-label fw-bold">Email:</label>
                                <input type="email" name="email" id="email" value="{{$employee->email}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="phone" class="form-label fw-bold">Phone:</label>
                                <input type="text" name="phone" id="phone" value="{{$employee->phone}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="address" class="form-label fw-bold">Address:</label>
                                <input type="text" name="address" id="address" value="{{$employee->address}}" class="form-control">
                            </div>
                        </div>    
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="age" class="form-label fw-bold">Age:</label>
                                <input type="number" name="age" id="age" value="{{$employee->age}}" class="form-control">
                            </div>
                        </div> 
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="position" class="form-label fw-bold">Position:</label>
                                <input type="text" name="postion" id="postion" value="{{$employee->postion}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="date" class="form-label fw-bold">Join Date:</label>
                                <input type="date" name="join_date" id="join_date" class="form-control" value="{{$employee->join_date}}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="period" class="form-label fw-bold">Period:</label>
                                <input type="number" name="period" id="period" value="{{$employee->period}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="resume" class="form-label fw-bold">Resume:</label>
                                <input class="form-control form-control" id="resume" name="resume" type="file">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary text-center"><i class="bi bi-database-fill-up"></i> Update</button>                  
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection