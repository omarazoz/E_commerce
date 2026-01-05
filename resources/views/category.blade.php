@extends('layouts.master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="product-filters">
                        <ul>
                            @foreach ($categories->reverse() as $item)
                                <li data-filter="._{{ $item->id }}">{{ $item->name }}</li>
                            @endforeach
                            <li class="active" data-filter="*">الكل</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row product-lists">
                @foreach ($products as $item)
                    <div class="col-lg-4 col-md-6 text-center _{{ $item->category_id }}">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="/single_product/{{ $item->id }}">
                                    <img src="{{ url($item->image_path) }}"
                                        style="max-height: 250px !important ; min-height: 250px !important"
                                        alt=""></a>
                            </div>
                            <h3>{{ $item->name }}</h3>
                            <p class="product-price">{{ $item->price }} $ </p>
                            <p class="product-price"><span>Quantity: </span>{{ $item->quantity }} </p>
                            <a href="/addToCart/{{ $item->id }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                            <a href="{{ route('edit', $item->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> تعديل المنتج
                            </a>
                            <form action="{{ route('remove_product', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('هل أنت متأكد من حذف المنتج؟');">
                                    <i class="fas fa-trash"></i> حذف المنتج
                                </button>
                            </form>

                        </div>
                    </div>
                @endforeach

            </div>

            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="pagination-wrap">
                        <ul>
                            <li><a href="#">Prev</a></li>
                            <li><a href="#">1</a></li>
                            <li><a class="active" href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">Next</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
