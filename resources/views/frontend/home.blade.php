@extends('layouts.frontbase')

@section('content')


    <!--==============================
Hero Area
==============================-->
@include('frontend.includes.slide')


    <!--==============================
About Area  
==============================-->
    <div class="about-area position-relative overflow-hidden kp-section" id="about-sec">
        <div class="container">
            <div class="row gy-4">
                <div class="col-xl-6">
                    <div class="img-box10">
                        <div class="img1">
                            <img loading="lazy" src="{{ asset('storage/images/about') . $about->image1 }}" alt="About">
                        </div>
                        {{-- <div class="about-shape2"></div> --}}
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class=" ps-xl-5">
                        <div class="title-area mb-20">
                            <h2 class="sec-title mb-20 heading">Your comfort, our commitment</h2>

                            <p class="sec-text mb-30">{!! $about->welcomeMessage !!}</p>
                        </div>

                        <div class="mt-35"><a href="{{ route('connect') }}" class="th-btn style3 th-icon">Book your Stay Now</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="kp-section bg-smoke">
        <div class="container">
            <div class="kp-head">
                <h2 class="sec-title">Our rooms</h2>
                <a href="{{ route('rooms') }}">See all rooms</a>
            </div>
            <div class="kp-grid">
                @each('frontend.partials.room-card', $rooms, 'room')
            </div>
        </div>
    </section>

    <div class="kp-section">
        <div class="container">
            <div class="row gy-4 align-items-center flex-row-reverse">
                <div class="col-lg-6">
                    <div class="ps-xl-5">
                        <div class="title-area">
                            <h2 class="sec-title">Why Choose Us</h2>
                        </div>

                        <!-- Prime Location -->
                        <div class="choose-about style2 hover-item item-active">
                            <div class="media-body">
                                <h3 class="box-title">Prime Location</h3>
                                <p class="choose-about_text">
                                    Situated at the entrance of Gisenyi, just steps from Lake Kivu and minutes
                                    from the Goma border, our hotel offers both convenience and stunning surroundings.
                                </p>
                            </div>
                        </div>

                        <!-- Variety of Comfortable Rooms -->
                        <div class="choose-about style2 hover-item">
                            <div class="media-body">
                                <h3 class="box-title">Variety of Comfortable Rooms</h3>
                                <p class="choose-about_text">
                                    From single rooms to family apartments, we provide tailored accommodation
                                    options for solo travelers, couples, families, and groups.
                                </p>
                            </div>
                        </div>

                        <!-- Exceptional Hospitality -->
                        <div class="choose-about style2 hover-item">
                            <div class="media-body">
                                <h3 class="box-title">Exceptional Hospitality</h3>
                                <p class="choose-about_text">
                                    Our friendly staff is committed to personalized service, ensuring your stay
                                    is enjoyable from check-in to check-out.
                                </p>
                            </div>
                        </div>

                        <!-- Business & Events Friendly -->
                        <div class="choose-about style2 hover-item">
                            <div class="media-body">
                                <h3 class="box-title">Business & Events Friendly</h3>
                                <p class="choose-about_text">
                                    With well-equipped meeting rooms and professional service, we’re the ideal
                                    choice for workshops, conferences, or private events.
                                </p>
                            </div>
                        </div>

                        <!-- Flexible Services -->
                        <div class="choose-about style2 hover-item">

                            <div class="media-body">
                                <h3 class="box-title">Flexible Services</h3>
                                <p class="choose-about_text">
                                    We go beyond accommodation by offering outside catering, event support,
                                    and transport assistance for your convenience.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="img-box11">
                        <div class="img1">
                            <img loading="lazy" src="{{ asset('storage/images/about') . $about->image2 }}" alt="About">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <section class="kp-section bg-smoke">
        <div class="container">
            <div class="kp-head">
                <h2 class="sec-title">Hotel facilities</h2>
                <a href="{{ route('facilities') }}">See all facilities</a>
            </div>
            <div class="kp-grid">
                @each('frontend.partials.facility-card', $facilities, 'facility')
            </div>
        </div>
    </section>

        <!--==============================
Blog Area  
==============================-->
    @if ($blogs->isNotEmpty())
    <section class="overflow-hidden kp-section" id="blog-sec">
        <div class="container">
            <div class="mb-30 text-center text-md-start">
                <div class="row align-items-center justify-content-between">
                    <div class="col-md-7">
                        <div class="title-area mb-md-0">
                            <h2 class="sec-title">Blog and Updates</h2>
                        </div>
                    </div>
                    <div class="col-md-auto">
                        <a href="{{ route('blogs') }}" class="th-btn style4 th-icon">See More Articles</a>
                    </div>
                </div>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider has-shadow" id="blogSlider6" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"}}}'>
                    <div class="swiper-wrapper">

                        @foreach ($blogs as $blog)
                            <div class="swiper-slide">
                                <div class="blog-box style2 th-ani">
                                    <div class="blog-img global-img">
                                        <img loading="lazy" src="{{ asset('storage/images/blogs/' . $blog->image) }}" alt="{{ $blog->title }}">
                                    </div>
                                    <div class="blog-box_content">
                                        <div class="blog-meta">
                                            <a class="author" href="{{ route('singleBlog',['slug'=>$blog->slug]) }}">
                                                {{ $blog->created_at->format('M d Y') }}
                                            </a>
                                            <a href="{{ route('singleBlog',['slug'=>$blog->slug]) }}">
                                                {{ ceil(str_word_count(strip_tags($blog->body)) / 200) }} min read
                                            </a>
                                        </div>
                                        <h3 class="box-title">
                                            <a href="{{ route('singleBlog',['slug'=>$blog->slug]) }}">{{ $blog->title }}</a>
                                        </h3>
                                        <a href="{{ route('singleBlog',['slug'=>$blog->slug]) }}" class="th-btn style4 th-icon">Read More</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach



                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif


@endsection