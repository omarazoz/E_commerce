<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CategoryController extends Controller
{
    public function MainPage()
    {
        // Session::put('date' , '12-1-2026');
        $categories = Category::all();
        return view('welcome', ['categories' => $categories]);
    }


    public function GetAllCategoryWithProducts()
    {
        $products = Product::all();
        $categories = Category::all();
        return view('category', ['products' => $products, 'categories' => $categories]);
    }


    public function reviews()
    {
        $reviews = Review::all();
        // dd($reviews);
        return view('reviews', compact('reviews'));
    }


    public function store_review(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:50',
            'phone'   => 'nullable|numeric|digits_between:7,15',
            'email'   => 'nullable|email|max:100',
            'subject' => 'required|string|max:100',
            'message' => 'required|string|max:1000',
        ]);

        $newreview = new Review();
        $newreview->name    = $request->name;
        $newreview->phone   = $request->phone;
        $newreview->email   = $request->email;
        $newreview->subject = $request->subject;
        $newreview->message = $request->message;
        $newreview->save();

        return redirect('/reviews')->with('success', 'تم إضافة التقييم بنجاح!');
    }

    public function categoriesTable()
    {
        $categories = Category::all();
        return view('categoriesTable', compact('categories'));
    }
}
