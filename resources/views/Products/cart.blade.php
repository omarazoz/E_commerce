@extends('layouts.master')

@section('content')
    <!-- cart -->
    <div class="cart-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="cart-table-wrap">
                        <table class="cart-table">
                            <thead class="cart-table-head">
                                <tr class="table-head-row">
                                    <th class="product-remove"></th>
                                    <th class="product-image">Product Image</th>
                                    <th class="product-name">Name</th>
                                    <th class="product-price">Price</th>
                                    <th class="product-quantity">Quantity</th>
                                    <th class="product-total">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cartProducts as $item)
                                    <tr class="table-body-row">
                                        <td class="product-remove"><a href="/deleteItem/{{ $item->id }}"><i
                                                    class="far fa-window-close"></i></a>
                                        </td>
                                        <td class="product-image"><img src="{{ $item->product->image_path }}"
                                                alt="{{ $item->product->name }}"></td>
                                        <td class="product-name">
                                            <a href="/single_product/{{ $item->product->id }}">
                                                {{ $item->product->name }}
                                            </a>
                                        </td>
                                        <td class="product-price">{{ $item->product->price }}$</td>
                                        <td class="product-quantity">
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                                class="d-flex align-items-center">
                                                @csrf
                                                <button type="submit" name="qty" value="{{ $item->qty - 1 }}"
                                                    class="btn btn-sm btn-outline-secondary">-</button>

                                                <input type="text" value="{{ $item->qty }}"
                                                    class="form-control mx-1 text-center" style="width: 50px;" readonly>

                                                <button type="submit" name="qty" value="{{ $item->qty + 1 }}"
                                                    class="btn btn-sm btn-outline-secondary">+</button>
                                            </form>
                                        </td>

                                        </td>
                                        <td class="product-total">
                                            {{ $item->qty * $item->product->price }}$</td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="total-section">
                        <table class="total-table">
                            <thead class="total-table-head">
                                <tr class="table-total-row">
                                    <th>Total</th>
                                    <th>SubTotal</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="total-data">
                                    <td><strong>Total Items: </strong></td>
                                    <td>{{ $cartProducts->sum('qty') }}</td>
                                    <td>{{ number_format($totalPrice, 2) }}$</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="cart-buttons">
                            <a href="/complete_order" class="boxed-btn black">Check Out</a>
                            <a href="/previous_order" class="boxed-btn black">Previous Order</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end cart -->
@endsection
