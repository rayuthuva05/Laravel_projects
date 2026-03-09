@extends('layouts.app')
@section('content')
    <div class="row bg-secondary rounded mb-3">
        <h3 style="color: aliceblue;"><i class="bi bi-clock-fill bi-sm"></i> Assign Task</h3>
    </div>
    
    <nav class="my-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Home</a></li>
            <li class="breadcrumb-item active">Assign Task</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-body">
                    <form action="/add_task" method="post">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="empid" class="form-label fw-bold">EMP ID:</label>
                                <select name="emp_id" id="emp_id" class="form-control">
                                    <option value="" default>Select Employee ID</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{$employee->emp_id}}">{{$employee->emp_id}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="task_desc" class="form-label fw-bold">Description:</label>
                                <textarea class="form-control" id="desc" name='desc' rows="3" placeholder="Assign tasks"></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="period" class="form-label fw-bold">Period:</label>
                            <div class="col-md-5">
                                <label for="start" class="form-label fw-bold">Start:</label>
                                <input type="datetime-local" name="start" id="start" placeholder="Enter start time" class="form-control">
                            </div>
                            <div class="col-md-5">
                                <label for="end" class="form-label fw-bold">End:</label>
                                <input type="datetime-local" name="end" id="end" placeholder="Enter end time" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="instruction" class="form-label fw-bold">Instruction:</label>
                                <input class="form-control" id="instruction" name="instruction" type="file">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary text-center"><i class="bi bi-plus-circle"></i> Add</button>                  
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection