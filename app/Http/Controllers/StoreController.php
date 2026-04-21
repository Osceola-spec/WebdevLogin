<?php

namespace App\Http\Controllers;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Gate;


class StoreController extends Controller
{
    //
    public function show(){
        return view('store',[
            // 'product_category' => ProductCategory::all()
            'products' => Product::with(['product_category'])->get()
            // 'product'=> Product::where('stock', '>', 0)->with(['product_category'])->get()
        ]);
    }
    
    public function product_insert_form(){
        return view('/product/insert-form', [
            'product_categories' => ProductCategory::get()
        ]);
    }
    public function insert_product(Request $request){
        if(!Gate::allows('insert-product')) {
            abort(403, 'Unauthorized Action');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'product_category' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ], [
            'name.required' => 'Product name is required.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a number.',
            'price.min' => 'Price must be at least 1.',
            'stock.required' => 'Stock is required.',
            'stock.min' => 'Stock must be at least 0.',
            'product_category.required' => 'Please select a product category.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Allowed image formats: jpeg, png, jpg, gif, svg.',
            'image.max' => 'Image size must not exceed 2MB.'
        ]
        );
        
        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('product_image'), $imageName);
        }

        $product = new Product();
        $product->name = $request->name;
        $product->details = $request->details;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->product_category;
        $product->image_path = $imageName;
        $product->save();

        return redirect()->route('store')
            ->with('success', 'Product added successfully!');
    }

    public function product_edit_form($product_id){
        $product = Product::findOrFail($product_id);
        return view('/product/edit-form', [
            'product' => $product,
            'product_categories' => ProductCategory::get()
        ]);
    }

    public function update_product(Request $request, $product_id){
        if(!Gate::allows('update-product')) {
            abort(403, 'Unauthorized Action');
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'product_category' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ], [
            'name.required' => 'Product name is required.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a number.',
            'price.min' => 'Price must be at least 1.',
            'stock.required' => 'Stock is required.',
            'stock.min' => 'Stock must be at least 0.',
            'product_category.required' => 'Please select a product category.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Allowed image formats: jpeg, png, jpg, gif, svg.',
            'image.max' => 'Image size must not exceed 2MB.'
        ]
        );

        $product = Product::findOrFail($product_id);

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                unlink(public_path('product_image/' . $product->image_path));
            }
            $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('product_image'), $imageName);
            $product->image_path = $imageName;
        }

        $product->name = $request->name;
        $product->details = $request->details;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->product_category;

        $product->save();

        return redirect()->route('store')->with('success', 'Product updated successfully!');
    }

    public function delete_product($product_id){
        if(!Gate::allows('delete-product')) {
            abort(403, 'Unauthorized Action');
        }
        $product = Product::findOrFail($product_id);
        $product->delete();
        return redirect()->route('store')->with('success', 'Product deleted successfully!');
    }
}
