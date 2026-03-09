<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products=Product::get();
        return view('products.index',['products'=>$products]);
    }

    public function create(){
        return view('products.create');
    }

    public function store(Request $request) {
        //dd($request);
        $inputs= $request->validate([
            'name'=> 'required',
            'desc'=> 'required',
            'mrp'=> 'required | numeric',
            'price'=> 'required | numeric',
            'image'=> 'required|mimes:jpeg,jpg,png,gif|max:10000'
        ]);

        $imageName=time().".".$request->image->extension();
        $request->image->move(public_path('images'),$imageName);

        $product=new Product;
        $product->image=$imageName;
        $product->name=$request->name;
        $product->desc=$request->desc;
        $product->mrp=$request->mrp;
        $product->price=$request->price;
        $product->save();

        return back()->withSuccess('Product details added successfully!');
    }

    public function show($id) {
        $product=Product::where('id',$id)->first();
        return view('products.show',['product'=>$product]);
    }

    public function edit($id) {
        $product=Product::where('id',$id)->first();
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'name'=> 'required',
            'desc'=> 'required',
            'mrp'=> 'required | numeric',
            'price'=> 'required | numeric',
            'image'=> 'nullable|mimes:jpeg,jpg,png,gif|max:10000'
        ]);
        $product = Product::find($id);

        if(isset($request->image)){
            $imageName=time().".".$request->image->extension();
            $request->image->move(public_path('images'),$imageName);
            $product->image=$imageName;
        }

        $product->name=$request->name;
        $product->desc=$request->desc;
        $product->mrp=$request->mrp;
        $product->price=$request->price;
        $product->save();

        return back()->withSuccess('Updated successfully!');
    }

    public function delete($id){
        $product=Product::find($id);
        $product->delete();
        return back()->withSuccess('Product deleted!');
    }
}
