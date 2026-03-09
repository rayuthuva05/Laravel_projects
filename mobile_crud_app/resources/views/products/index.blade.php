@extends('layouts.app')
@section('content')
            <div style="margin: 10px" class="d-flex justify-content-between">
                <h5><i class="bi bi-journal-richtext"></i>Product details</h5>
                <a href="products/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> New Product</a>
            </div>
            <div class="col-md-12 table-responsive mt-3">
                <table class="table table-boardered">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Image</th>
                            <th>Product</th>
                            <th>MRP</th>
                            <th>Selling Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $p)
                            <tr>
                            <td>{{$loop->iteration}}</td>
                            <td><img src="images/{{$p->image }}" alt="Product1" style="width: 50px; height: 50px; object-fit: contain"/></td>
                            <td><a href="products/{{$p->id}}/show">{{$p->name}}</a></td>
                            <td>Rs. {{$p->mrp}}</td>
                            <td>Rs. {{$p->price}}</td>
                            <td>
                                <a href="products/{{$p->id}}/edit" class="bi bi-pencil-square btn btn-dark btn-sm"></a>
                                <a href="products/{{$p->id}}/delete" onclick="return confirm('Are you sure you want to Delete?')" class="bi bi-trash btn btn-danger btn-sm"></a>
                            </td>
                        </tr>
                        @endforeach
                        
                    </tbody>
                </table>
            </div>

@endsection