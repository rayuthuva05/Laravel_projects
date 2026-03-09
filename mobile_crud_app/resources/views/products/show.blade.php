@extends('layouts.app')
@section('content')
<div class="ml-10 mt-10" style="margin: 20px">
            <h5><i class="bi bi-folder2-open"></i> Product Details</h5>
            <hr>

            <nav class="my-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active"> Product Details</li>
                </ol>
            </nav> 
            
            <div class="card">
                <img src="/images/{{ $product->image }}" alt="{{$product->name}}" class="card-img-top"/>
                <div class="card-body">
                <h5 class="card-title fw-bold">{{$product->name}}</h5>
                <p class="card-text fw-bold">{{$product->desc}}</p>
                <p class="fw-bold">MRP: <small class="text-danger text-decoration-line-through">Rs. {{$product->mrp}}</small></p>
                <p class="fw-bold">Selling Price: <small class="text-success">Rs. {{$product->price}}</small></p>
                </div>
            </div>
</div>
@endsection