@extends('layouts.master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">رأيك يهمنا </span></h3>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div id="form_status"></div>
                    <div class="contact-form ">
                        <form method="post" action="/store_review" id="fruitkha-contact" style="text-align: right"
                            dir="rtl">
                            @csrf()
                            <p>
                                <input type="text" style="width: 100%" placeholder="الأسم" required name="name"
                                    id="name" value="{{ old('name') }}">
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p style="display: flex;">
                                <input type="text" required style="width: 50%" class="ml-5" placeholder="رقم التلفون"
                                    name="phone" id="phone" value="{{ old('phone') }}">
                                <span class="text-danger">
                                    @error('phone')
                                        {{ $message }}
                                    @enderror
                                </span>
                                <input type="email" required style="width: 50%" placeholder="الأيميل" name="email"
                                    id="email" value="{{ old('email') }}">
                                <span class="text-danger">
                                    @error('email')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <input type="text" style="width: 100%" placeholder="الموضوع" required name="subject"
                                    id="subject" value="{{ old('subject') }}">
                                <span class="text-danger">
                                    @error('subject')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <textarea name="message" id="message" required cols="15" rows="5" placeholder="رأيك يزيد من تطورنا">{{ old('message') }}</textarea>
                                <span class="text-danger">
                                    @error('message')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>

                            <p style="text-align: center;"><input type="submit" value="حفظ"></pstyle=>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">أرائكم عنا</span></h3>
                    </div>
                </div>
            </div>



            <div class="testimonail-section mt-80 mb-150">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10 offset-lg-1 text-center">
                            <div class="testimonial-sliders">
                                @foreach ($reviews as $item)
                                    <div class="single-testimonial-slider">
                                        <div class="client-avater">
                                            <img src="{{ asset('assets/img/avaters/avatar0.jpg') }}" alt="">
                                        </div>
                                        <div class="client-meta">
                                            <h3>{{ $item->name }} <span>{{ $item->subject }}</span></h3>
                                            <p class="testimonial-body">
                                                {{ $item->message }}
                                            </p>
                                            <div class="last-icon">
                                                <i class="fas fa-quote-right"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endsection
