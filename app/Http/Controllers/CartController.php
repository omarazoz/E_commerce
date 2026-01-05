<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Orderdetails;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function cart()
    {
        $cartProducts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $totalPrice = $cartProducts->sum(function ($item) {
            return $item->qty * ($item->product->price ?? 0);
        });
        return view('Products.cart', compact('cartProducts', 'totalPrice'));
    }

    public function AddToCart($productId)
    {

        $cartItem = Cart::with('product')
            ->where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->first();


        if ($cartItem) {
            $cartItem->qty += 1;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' =>  Auth::id(),
                'product_id' => $productId,
                'qty' => 1,
            ]);
        }

        return redirect('/cart');
    }

    public function complete_order()
    {
        $cartProducts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $totalPrice = $cartProducts->sum(function ($item) {
            return $item->qty * ($item->product->price ?? 0);
        });
        return view('Products.complete_order', compact('cartProducts', 'totalPrice'));
    }

    public function previous_order()
    {
        $user_id = Auth::id();
        $result = Order::with('Orderdetails')->where('user_id',$user_id)->get();

        return view('Products.previous_order' , ['orders' => $result]);
    }

    public function store_order(Request $request)
    {
        $cartProducts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartProducts->isEmpty()) {
            return redirect()->back()->with('error', 'السلة فارغة');
        }

        $newOrder = new Order();
        $newOrder->name = $request->name;
        $newOrder->email = $request->email;
        $newOrder->address = $request->address;
        $newOrder->phone = $request->phone;
        $newOrder->note = $request->note;
        $newOrder->user_id = Auth::id();
        $newOrder->save();

        $totalPrice = 0;

        foreach ($cartProducts as $item) {
            $price = $item->product->price ?? 0;
            $totalPrice += $item->qty * $price;

            $newOrderDetail = new Orderdetails();
            $newOrderDetail->price = $price;
            $newOrderDetail->qty = $item->qty;
            $newOrderDetail->product_id = $item->product_id;
            $newOrderDetail->order_id = $newOrder->id;
            $newOrderDetail->save();
        }
        Cart::where('user_id', Auth::id())->delete();

    return redirect('/');
    
    }



    public function updateQuantity(Request $request, $cartId)
    {
        $cartItem = Cart::where('id', $cartId)
            ->where('user_id', Auth::id())
            ->first();

        if ($cartItem) {
            $newQty = max(1, (int) $request->qty); // prevent 0 or negative qty
            $cartItem->qty = $newQty;
            $cartItem->save();
        }

        return redirect('/cart');
    }

    public function deleteItem($cart_id)
    {
        Cart::find($cart_id)->delete();

        return redirect('/cart');
    }
}
