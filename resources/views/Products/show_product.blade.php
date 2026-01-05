@extends('layouts.master')

@section('content')
    <div class="single-product mt-150 mb-150">
        <div class="container">

            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3>Product <span class="orange-text">Details</span></h3>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="testimonial-sliders">
                        @foreach ($product->images as $image)
                            <div class="single-testimonial-slider">
                                <div class="client-avater">
                                    <img style="width:50%; height: 400px; max-width: none !important; border-black 5px; border-radius:5px 100px !important"
                                        src="{{ asset($image->image_path) }}" alt="">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-3" style="margin-top: 80px">
                    <div class="single-product-img">
                        <img style="widows: 40%; height: 300px" src="{{ asset($product->image_path) }}" alt="">
                    </div>
                </div>
                <div class="col-md-3" style="margin-top: 50px">
                    <div class="single-product-content">
                        <h4>{{ $product->name }}</h4>
                        <p><strong>القسم : </strong> {{ $product->category->name }} </p>
                        <p class="single-product-pricing"><span>الكميه : {{ $product->quantity }}</span>
                            {{ $product->price }} $</p>
                        <p>{{ $product->description }}</p>
                        <div class="single-product-form">

                            <a href="/addToCart/{{ $product->id }}" class="cart-btn"><i class="fas fa-shopping-cart"></i>
                                Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container" style="text-align: center">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3>Related <span class="orange-text">Products</span></h3>
                </div>
            </div>
            @foreach ($related_products as $item)
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="/single_product/{{ $item->id }}">
                                <img src="{{ url($item->image_path) }}"
                                    style="max-height: 250px !important ; min-height: 250px !important" alt=""></a>
                        </div>
                        <h3>{{ $item->name }}</h3>
                        <p class="product-price"><span>{{ $item->description }}</span>{{ $item->price }} $ </p>
                        <p class="product-quantity">{{ $item->quantity }}</p>

                        <a href="/addToCart/{{ $item->id }}" class="cart-btn">
                            <i class="fas fa-shopping-cart"></i>
                            إضافه ألى السله</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
