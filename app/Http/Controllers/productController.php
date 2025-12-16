<?php

namespace App\Http\Controllers;
use App\Models\product;
use Illuminate\Http\Request;
use App\Http\Requests;

class productController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $prd = product::all();
      return view("productview", ['product'=> $prd]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
               $data = $request->validate(
            [
                'name'=>'required|string',
                'model'=>'required|string',
                'description'=>'required|string',
                'color'=>'required|string',
                'rating'=>'required|integer',
                'price'=>'required|integer',
                'image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
              $request->validate([
                'image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
              ]);
                $imageName = time().'.'.$request->image->extension();
                $request->image->storeAs('public/products', $imageName);
              
           

              $product = product::create([
                'name'=>$data['name'],
                'model'=>$data['model'],
                'description'=>$data['description'],
                'color'=>$data['color'],
                'rating'=>$data['rating'],
                'price'=>$data['price'],
            ]);
         
              $product->save();
                return redirect()->back()->with('success','Product added successfully');

    }

    /**
     * Display the specified resource.
     */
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
  
}
