<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

use App\Models\Product;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::latest()->paginate(5);

        return new ProductResource(true, 'Products retrieved successfully', $products);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image'         => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title'         => 'required',
            'price'         => 'required|numeric',
            'stock'         => 'required|numeric',
            'description'   => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $image = $request->file('image');
        $image->storeAs('products', $image->hashName());

        $product = Product::create([
            'image'         => $image->hashName(),
            'title'         => $request->title,
            'price'         => $request->price,
            'stock'         => $request->stock,
            'description'   => $request->description,
        ]);

        return new ProductResource(true, 'Product created successfully!', $product);
    }

    public function show($id)
    {
        $product = Product::find($id);

        return new ProductResource(true, 'Product details retrieved successfully', $product);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title'         => 'required',
            'price'         => 'required|numeric',
            'stock'         => 'required|numeric',
            'description'   => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $product = Product::find($id);
        
        if ($request->hasFile('image')) {
            Storage::delete('products/' . basename($product->image));

            $image = $request->file('image');
            $image->storeAs('products', $image->hashName());

            $product->update([
                'image'         => $image->hashName(),
                'title'         => $request->title,
                'price'         => $request->price,
                'stock'         => $request->stock,
                'description'   => $request->description,
            ]);
        } else {
            $product->update([
                'title'         => $request->title,
                'price'         => $request->price,
                'stock'         => $request->stock,
                'description'   => $request->description,
            ]);
        }

        return new ProductResource(true, 'Product updated successfully!', $product);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        Storage::delete('products/' . basename($product->image));
        $product->delete();

        return new ProductResource(true, 'Product deleted successfully!', null);
    }
    
}
