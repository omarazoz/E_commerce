@extends('layouts.master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">منتجاتنا</span></h3>
                        <p>متعة التسوق عبر موقعنا</p>
                    </div>
                </div>
            </div>


            <div class="row">
                @foreach ($products as $item)
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="/single_product/{{ $item->id }}">
                                    <img src="{{ url($item->image_path) }}"
                                        style="max-height: 250px !important ; min-height: 250px !important"
                                        alt=""></a>
                            </div>
                            <h3>{{ $item->name }}</h3>
                            <p class="product-price"><span>{{ $item->description }}</span>{{ $item->price }} $ </p>
                            <p class="product-quantity">{{ $item->quantity }}</p>

                            <a href="/addToCart/{{ $item->id }}" class="cart-btn">
                                <i class="fas fa-shopping-cart"></i>
                                إضافه ألى السله</a>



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

                <div style="text-align: center; margin: 0px auto;">
                    {{ $products->links() }}
                </div>
            </div>

        </div>
    </div>
@endsection

<style>
    svg {
        height: 50px !important;

    }
</style>
