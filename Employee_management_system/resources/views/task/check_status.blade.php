@extends('layouts.app')
@section('content')
    <div class="row bg-secondary rounded mb-3">
        <h3 style="color: aliceblue;"><i class="bi bi-clipboard2-check-fill"></i> Check Task Assignments</h3>
    </div>
    
    <nav class="my-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Home</a></li>
            <li class="breadcrumb-item active">Check Task Assignment</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 table-responsive mt-3">
            <table class="table table-bordered rounded table-striped table-hover" >
                <thead class="table table-primary">
                    <tr class="text-center p-3">
                    <th rowspan="2">Task ID</th>
                    <th rowspan="2">EMP_ID</th>
                    <th rowspan="2">Assigned Task</th>
                    <th colspan="2">Assigned Time</th>
                    <th rowspan="2" colspan="2">Status</th>
                    </tr>
                    <tr class="text-center">
                        <th>Start Time</th>
                        <th>End Time</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                    <tr class="text-center">
                        <td>{{$task->id}}</td>
                        <td>{{$task->emp_id}}</td>
                        <td>{{$task->desc}}</td>
                        <td>{{$task->start}}</td>
                        <td>{{$task->end}}</td>
                        <td>
                            <h2><i class="bi bi-hourglass-split text-danger"></i></h2>
                        </td>
                        <td>
                            <h2><i class="bi bi-check-square-fill text-success"></i></h2>
                        </td>
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
@endsection