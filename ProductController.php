<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    function productsiad()
    {
        $getData = Product::all();
        return view('ProductPage', ['Products' => $getData]);
    }

public function store(Request $request)
{
    $request->validate([
        'name'   => 'required|string|max:255',
        'price'  => 'required|numeric',
        'Stoke'  => 'required|string',
        'descr'  => 'nullable|string',
        'images' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    try {
        $getbase = new Product;
        $getbase->name  = $request->name;
        $getbase->descr = $request->descr;
        $getbase->price = $request->price;
        $getbase->Stock = $request->Stoke;

        if ($request->hasFile('images')) {
            $filename = time() . '_' . $request->file('images')->getClientOriginalName();
            $request->file('images')->move(public_path('images'), $filename);
            $getbase->image = 'images/' . $filename;
        } else {
            $getbase->image = null;
        }

        $getbase->save();

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully',
            'product' => $getbase  // ← یہ واپس جائے گا
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error'   => 'Error saving product: ' . $e->getMessage()
        ], 500);
    }
}

}
