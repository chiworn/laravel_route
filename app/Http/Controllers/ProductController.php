<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validate = $request->validate([
        'name'=> 'required|min:2|max:20',
        'price'=>'required|numeric|',
       ]);
       Product::create($validate);
       return redirect()->back()->with("message","insert success");

    }

    /**
     * Display the specified resource.
     */
     public function finduser($id)
    {
       
    }
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    { 
         $validate = $request->validate([
            'name'=>'required|min:2|max:20',
            'price'=>'required|numeric|',
         ]);
         $product = Product::findorFail($id);
         $product->update($validate);
         return redirect()->back()->with('message','update success');
    }   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
     
        $product = Product::findorFail($id);
        $product->delete();
        return redirect()->back()->with('message','delete success');
        
    }
}
