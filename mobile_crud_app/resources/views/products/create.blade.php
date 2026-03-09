@extends('layouts.app')
@section('content')
            <div class="ml-10 mt-10" style="margin: 20px">
            <h5><i class="bi bi-plus-square-fill"></i> Add new product</h5>
            <hr>

            <nav class="my-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active">Add New Product</li>
                </ol>
            </nav>
            <div class="col-md-8">
                <form action="/products/store" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="name" class="form-label">Name:</label>
                            <input type="text" name="name" id="name" placeholder="Enter Product Name" class="form-control 
                            @if($errors->has('name')) {{'is-invalid'}} @endif" value="{{old('name')}}">
                            @if($errors->has('name'))
                            <div class="invalid-feedback">{{$errors->first('name')}}</div>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mrp" class="form-label">M.R.P</label>
                            <input type="text" name="mrp" id="mrp" class="form-control
                            @if($errors->has('mrp')) {{'is-invalid'}} @endif" placeholder="Enter MRP" value="{{old('mrp')}}">
                            @if($errors->has('mrp'))
                            <div class="invalid-feedback">{{$errors->first('mrp')}}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label for="selling" class="form-label">Selling Price</label>
                            <input type="text" name="price" id="price" class="form-control
                            @if($errors->has('price')) {{'is-invalid'}} @endif" placeholder="Enter Selling Price" value="{{old('price')}}">
                            @if($errors->has('price'))
                            <div class="invalid-feedback">{{$errors->first('price')}}</div>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="desc">Description</label>
                            <textarea name="desc" id="desc" style="resize: : none; height: 150px;" class="form-control
                            @if($errors->has('desc')) {{'is-invalid'}} @endif" placeholder="Enter description" value="{{old('desc')}}"></textarea>
                            @if($errors->has('desc'))
                            <div class="invalid-feedback">{{$errors->first('desc')}}</div>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="image" class="form-label">Product image</label>
                            <input type="file" name="image" id="image" class="form-control
                            @if($errors->has('image')) {{'is-invalid'}} @endif" value="{{old('image')}}"/>
                            @if($errors->has('image'))
                            <div class="invalid-feedback">{{$errors->first('image')}}</div>
                            @endif
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <button type="reset" class="btn btn-danger">Clear All</button>
                    
                </form>
            </div>
            </div>
@endsection
