@extends('layouts.master')

@section('content')
    <div class="container mt-5 mb-5">


        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <form action="{{ route('store_image') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $products->id }}">

                    <label for="photo" class="form-label fw-bold mb-2 d-block text-center">أضف صورة المنتج</label>

                    <div class="input-group">
                        <input type="file" name="photo" id="photo" class="form-control mr-2">
                        <button type="submit" class="btn btn-primary">رفع الصورة</button>
                    </div>

                    @error('photo')
                        <span class="text-danger d-block mt-1 text-center">{{ $message }}</span>
                    @enderror
                </form>
            </div>
        </div>


        <div class="row justify-content-center">
            @foreach ($productImages as $item)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card shadow-sm border-0 text-center">
                        <img src="{{ asset($item->image_path) }}" class="card-img-top p-2 rounded"
                            style="object-fit: cover; height: 250px;">

                        <div class="card-body">
                            <form action="{{ route('removeProductImage', $item->id) }}" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من حذف الصورة؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100">
                                    <i class="fas fa-trash"></i> حذف الصورة
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
