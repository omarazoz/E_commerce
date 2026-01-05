<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Product_photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function GetCategoryProducts($catid = null)
    {
        if ($catid) {
            // Filter by category
            $products = Product::where('category_id', $catid)->paginate(6);
        } else {
            // Show all products
            $products = Product::paginate(6);
        }

        return view('product', ['products' => $products]);
    }

    public function add_product()
    {

        $categories = Category::all();
        return view('Products.add_product', ['categories' => $categories]);
    }



    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'تم حذف المنتج بنجاح');
    }

    public function edit($id = null)
    {
        if ($id != null) {
            $product = Product::findOrFail($id);
            $categories = Category::all();
            return view('Products.edit', ["product" => $product, "categories" => $categories]);
        } else {
            return redirect('add_product');
        }
    }

    // public function edit_product($id)
    // {
    //     $categories = Category::all();
    //     $product = Product::find($id);

    //     return view('edit_product',  compact('product','categories'));
    // }

    public function store_product(Request $request)
    {

        $request->validate([
            'name' => 'required|string| unique:products|max:50',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|max:1000',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $newProduct = new Product();
        $newProduct->name = $request->name;
        $newProduct->price = $request->price;
        $newProduct->quantity = $request->quantity;
        $newProduct->description = $request->description;
        $newProduct->category_id = $request->category_id;
        $path = $request->photo->move(
            'uploads',
            Str::uuid()->toString() . '-' . $request->photo->getClientOriginalName()
        );
        $newProduct->image_path = $path;
        $newProduct->save();
        return redirect('/product');
    }



    public function update_product(Request $request, $id)
    {
        // ✅ Validation
        $request->validate([
            'name' => 'required|string|unique:products,name,' . $id . '|max:50',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        $product = Product::findOrFail($id);


        $product->name        = $request->name;
        $product->price       = $request->price;
        $product->quantity    = $request->quantity;
        $product->description = $request->description;
        $product->category_id = $request->category_id;


        if ($request->hasFile('photo')) {
            $path = $request->photo->move(
                'uploads',
                Str::uuid()->toString() . '-' . $request->photo->getClientOriginalName()
            );
            $product->image_path = $path;
        }

        $product->save();

        // ✅ Redirect with success message
        return redirect('/product')->with('success', 'تم تحديث المنتج بنجاح');
    }


    public function search(Request $request)
    {
        $searchKey = $request->input('search_key');

        $products = Product::query()
            ->where('name', 'like', '%' . $searchKey . '%')
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(9) // ✅ 9 items per page (change as you like)
            ->appends($request->all()); // ✅ keeps search params when changing pages

        $categories = Category::all();

        return view('product', [
            'products' => $products,
            'categories' => $categories,
            'searchKey' => $searchKey
        ]);
    }


    public function show_product($product_id)
    {
        $product = Product::with('images' , 'category')->findOrFail($product_id);

        $related_products = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product_id)
            ->inRandomOrder()
            ->limit(3)
            ->get();
        return view('Products.show_product', [
            'product' => $product,
            'related_products' => $related_products,
            ]);
    }



    public function productsTable()
    {
        $products = Product::all();
        return view('Products.productsTable', compact('products'));
    }

    public function addProductImage($product_id)
    {

        $products = Product::find($product_id);

        $productImages = Product_photo::where('product_id', $product_id)->get();
        return view('Products.addProductImage', [ 'products' => $products , 'productImages' =>  $productImages]);

    }

    public function store_product_images(Request $request)
    {

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $newImage = new Product_photo();
        $newImage->product_id = $request->product_id;
        $path = $request->photo->move(
            'uploads',
            Str::uuid()->toString() . '-' . $request->photo->getClientOriginalName()
        );
        $newImage->image_path = $path;
        $newImage->save();
        return redirect()->route('addProductImage', ['product_id' => $request->product_id])
                                ->with('success', 'تم رفع الصورة بنجاح');

    }


    public function removeProductImage($image_id)
    {

        $image = Product_photo::findOrFail($image_id);
        $image->delete();

        return redirect()->back()->with('success', 'تم حذف الصوره بنجاح');

    }




}
