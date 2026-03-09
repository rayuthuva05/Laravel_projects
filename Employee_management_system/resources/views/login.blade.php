
@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 mt-5">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('login') }}" method="post">
            @csrf
          <div class="mb-3">
            <label for="user" class="form-label">User name:</label>
            <input type="user" class="form-control" id="user" name="user" placeholder="Enter user name">
          </div>
          <div class="mb-3">
            <label for="password" class="col-form-label">Password:</label>
            <input type="password" id="password" name="password" class="form-control" aria-describedby="passwordHelpInline" placeholder="Enter your password">
            <span id="passwordHelpInline" class="form-text">Must be 8-20 characters long.</span>
          </div>
          <div class="mb-3 text-center">
            <button type="submit" class="btn btn-success sm">Login</button>
          </div>
          <div class="text-center">
            <a href="{{route('forgot.password.get')}}">forgot password?</a>
          </div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-6 mt-5 bg-light rounded d-flex justify-content-center">
        <img src="images/user.png" alt="User" class="img-fluid w-75">
    </div>
</div>
@endsection
