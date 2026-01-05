@extends('layouts.master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Edit Product</span></h3>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div id="form_status"></div>
                    <div class="contact-form ">
                        <form method="post" action="{{ route('update_product', $product->id) }}" id="fruitkha-contact" style="text-align: right"
                            dir="rtl" enctype="multipart/form-data">
                            @csrf()
                            <p>
                                <input type="text" style="width: 100%" placeholder="الأسم" required name="name"
                                    id="name" value="{{ $product->name }}">
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p style="display: flex;">
                                <input type="number" required style="width: 50%" class="ml-5" placeholder="السعر"
                                    name="price" id="price" value="{{ $product->price }}">
                                <span class="text-danger">
                                    @error('price')
                                        {{ $message }}
                                    @enderror
                                </span>
                                <input type="number" required style="width: 50%" placeholder="الكميه" name="quantity"
                                    id="quantity" value="{{ $product->quantity }}">
                                <span class="text-danger">
                                    @error('quantity')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <select name="category_id" id="category_id" required style="width: 100%; padding:8px;">
                                    <option value="">-- أختيار القسم --</option>
                                    @foreach ($categories as $item)
                                        @if ($item->id == $product->category_id)
                                            <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                        @else
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <span class="text-danger">
                                    @error('category_id')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <textarea name="description" id="description" required cols="15" rows="5" placeholder="وصف المنتج">{{ $product->description }}</textarea>
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>


                            <p>
                                <input type="file" name="photo" id="photo" class="form-control">
                                <span class="text-danger">
                                    @error('photo')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <img src="{{ asset($product->image_path) }}" height="200" width="200">

                            <p style="text-align: center;"><input type="submit" value="حفظ "></pstyle=>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
