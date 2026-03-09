
@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 mt-5">
      <div class="card">
        <div class="card-body">

          @if(Session::has('message'))
            <div class="alert alert-success" role='alert'>
              {{Session::get('message')}}
            </div>
          @endif
          <form action="{{ route('forgot.password.post') }}" method="post">
            @csrf
          <div class="mb-3">
            <label for="email" class="form-label">email:</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email">
          </div>
          <div class="mb-3 text-center">
            <button type="submit" class="btn btn-success sm">Send Password reset Link</button>
          </div>
          </form>
        </div>
      </div>
    </div>
</div>
@endsection
