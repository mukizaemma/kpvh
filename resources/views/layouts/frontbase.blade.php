<!doctype html>
<html class="no-js" lang="en">
<base href="/public">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@hasSection('title')@yield('title') | @endif{{ $setting->company ?? 'Kivu Peace View Hotel' }}</title>
    <meta name="author" content="KPVH">
    <meta name="description" content="Kivu Peace View Hotel is the best destination to make your stay memorable in Rubavu.">
    <meta name="keywords" content="{{ $setting->keywords ?? '' }} ">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicons - Place favicon.ico in the root directory -->
    <link rel="apple-touch-icon" sizes="57x57" href="assets/img/favicons/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="assets/img/favicons/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="assets/img/favicons/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="assets/img/favicons/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="assets/img/favicons/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="assets/img/favicons/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="assets/img/favicons/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="assets/img/favicons/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicons/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('storage/images') . $setting->logo }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('storage/images') . $setting->logo }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('storage/images') . $setting->logo }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('storage/images') . $setting->logo }}">
    <link rel="manifest" href="assets/img/favicons/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('storage/images') . $setting->logo }}">
    <meta name="theme-color" content="#ffffff">

    <!--==============================
	  Google Fonts
	============================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Manrope:wght@200..800&family=Montez&display=swap" rel="stylesheet">


<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Signika:wght@300..700&display=swap" rel="stylesheet">
    <!--==============================
	    All CSS File
	============================== -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Fontawesome Icon -->
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="assets/css/magnific-popup.min.css">

    <!-- Swiper css -->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">

    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ filemtime(public_path('assets/css/site.css')) }}">

</head>

<body>

    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: @json(session('success')),
                    confirmButtonColor: '#25D366'
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: @json(session('error')),
                    confirmButtonColor: '#d33'
                });
            });
        </script>
    @endif
    
    <!--********************************
   		Code Start From Here 
	******************************** -->

    {{-- <div class="cursor-follower"></div> --}}

    <!-- slider drag cursor -->
    {{-- <div class="slider-drag-cursor"><i class="fas fa-angle-left me-2"></i> DRAG <i class="fas fa-angle-right ms-2"></i>
    </div> --}}


    <!-- Mobile menu -->
    <div class="th-menu-wrapper onepage-nav">
        <div class="th-menu-area">
            <button type="button" class="th-menu-toggle" aria-label="Close menu"><i class="fal fa-times"></i></button>
            <div class="mobile-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('storage/images') . $setting->logo }}" alt="{{ $setting->company ?? 'Kivu Peace View Hotel' }}"></a>
            </div>
            <nav class="th-mobile-menu" aria-label="Mobile">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('rooms') }}">Rooms</a></li>
                    <li><a href="{{ route('facilities') }}">Facilities</a></li>
                    <li><a href="{{ route('promotions') }}">Promotions</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('blogs') }}">Articles</a></li>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('connect') }}">Book and contact</a></li>
                    <li><a href="{{ route('booking.find') }}">My booking</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <header class="th-header header-layout7">
        <div class="sticky-wrapper">
            <!-- Main Menu Area -->
            <div class="menu-area">
                <div class="container th-container3">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-auto">
                            <div class="header-logo">
                                <a href="{{route('home')}}">
                                    <img src="{{ asset('storage/images') . $setting->logo }}" alt="KPVH">
                                </a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <nav class="main-menu d-none d-xl-block">
                                <ul>
                                    <li><a href="{{ route('home') }}">Home</a></li>

                                    <li class="menu-item-has-children">
                                        <a href="{{ route('rooms') }}">Accommodation</a>
                                        <ul class="sub-menu">
                                            @foreach ($rooms as $room)
                                                    <li><a href="{{ route('room',['slug'=>$room->slug]) }}">{{ $room->title }}</a></li>
                                            @endforeach

                                        </ul>
                                    </li>
                                    <li class="menu-item-has-children">
                                        <a href="{{ route('facilities') }}">Facilities</a>
                                        <ul class="sub-menu">
                                            @foreach ($facilities as $facility)
                                                <li><a href="{{ route('facility',['slug'=>$facility->slug]) }}">{{ $facility->title }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li><a href="{{ route('promotions') }}">Promotions</a></li>
                                    <li><a href="{{ route('blogs') }}">Articles</a></li>
                                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                                    <li><a href="{{ route('about') }}">About Us</a></li>
                                    <li>
                                        <a href="{{ route('connect') }}">Contacts</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <div class="col-auto">
                            <div class="header-right-button">
                                <a href="{{ route('booking.find') }}" class="kp-header-link d-none d-xl-inline-block">My booking</a>
                                <a href="{{ route('connect') }}" class="th-btn style3 d-none d-md-inline-flex">Book now</a>
                                <button type="button" class="th-menu-toggle d-block d-xl-none" aria-label="Open menu"><i class="far fa-bars"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @include('frontend.includes.festive')


    <main class="kp-main">
        @yield('content')
    </main>
    
    <!--==============================
	Footer Area
==============================-->
    <footer class="footer-wrapper bg-title footer-layout2">
        <div class="widget-area">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-md-6 col-xl-3">
                        <div class="widget footer-widget">
                            <div class="th-widget-about">
                                <div class="about-logo">
                                    <a href="{{route('home')}}"><img src="{{ asset('storage/images') . $setting->logo }}" alt="Kivu Peace View Hotel"></a>
                                </div>
                                <p class="about-text">Where Lake Kivu meets warm hospitality</p>
                                <div class="th-social">
                                    @foreach (['facebook' => 'facebook-f', 'instagram' => 'instagram', 'tiktok' => 'tiktok', 'youtube' => 'youtube'] as $network => $icon)
                                        @if (filled($setting->$network ?? null))
                                            <a href="{{ $setting->$network }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><i class="fab fa-{{ $icon }}"></i></a>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="destination-btn mt-4">
                                    <a href="{{ route('connect') }}" class="th-btn style2 th-icon">Book Your Stay Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-auto">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Quick Links</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">

                                    <li><a href="{{route('about')}}">About Us</a></li>
                                    <li><a href="{{ route('rooms') }}">Our Rooms</a></li>
                                    <li><a href="{{ route('facilities') }}">Hotel Facilities</a></li>
                                    <li><a href="{{ route('promotions') }}">Upcoming Activities</a></li>
                                    <li><a href="{{ route('booking.find') }}">Change or Cancel a Booking</a></li>
                                    <li><a href="{{ route('terms') }}">Our Terms & Conditions</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-auto">
                        <div class="widget footer-widget">
                            <h3 class="widget_title">Get In Touch</h3>
                            <div class="th-widget-contact">
                                <div class="info-box_text">
                                    <div class="icon">
                                        <img src="assets/img/icon/phone.svg" alt="img">
                                    </div>
                                    <div class="details">
                                        <p><a href="tel:{{ $setting->phone ?? '' }}" class="info-box_link">{{ $setting->phone ?? '' }}</a></p>
                                        {{-- <p><a href="tel:+09876543210" class="info-box_link">+09 876 543 210</a></p> --}}
                                    </div>
                                </div>
                                <div class="info-box_text">
                                    <div class="icon">
                                        <img src="assets/img/icon/envelope.svg" alt="img">
                                    </div>
                                    <div class="details">
                                        <p><a href="mailto:{{ $setting->email ?? '' }}" class="info-box_link">{{ $setting->email ?? '' }}</a></p>
                                        {{-- <p><a href="mailto:support24@KPVH.com" class="info-box_link">support24@KPVH.com</a></p> --}}
                                    </div>
                                </div>
                                <div class="info-box_text">
                                    <div class="icon"><img src="assets/img/icon/location-dot.svg" alt="img"></div>
                                    <div class="details">
                                        <p>{{ $setting->address ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-auto">
                        <div class="widget footer-widget">
                            <h3 class="widget_title">Our Location</h3>
                           <iframe title="Map to Kivu Peace View Hotel" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.05495157978!2d29.26653097496646!3d-1.7035254982807158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19dd0546072d473f%3A0x2ede93179b2816df!2sKivu%20Peace%20View%20Hotel%2FGisenyi!5e0!3m2!1sen!2srw!4v1763106165245!5m2!1sen!2srw" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
        <div class="copyright-wrap">
            <div class="container">
                <div class="row justify-content-between align-items-center">
                    <div class="col-md-6">
                        <p class="copyright-text">&copy; {{ date('Y') }} <a href="{{route('home')}}">KPVH</a>. All Rights Reserved. Delivered by <a href="https://www.iremetech.com" target="_blank">Ireme Technologies</a></p>
                    </div>
                    <div class="col-md-6 text-end d-none d-md-block">
                        <div class="footer-card">
                            <span class="title">We Accept</span>
                            <img src="{{ asset('storage/images') . $setting->donate }}" alt="">
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="shape-mockup movingX d-none d-xxl-block" data-top="24%" data-left="5%">
            <img src="assets/img/shape/shape_8.png" alt="shape">
        </div>
    </footer>

    <!--********************************
			Code End  Here 
	******************************** -->

    <!-- Scroll To Top -->
    <div class="scroll-top">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
            </path>
        </svg>
    </div>
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <!-- Swiper Js -->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!-- Bootstrap -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Magnific Popup -->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!-- Counter Up -->
    <script src="assets/js/jquery.counterup.min.js"></script>
    <!-- Range Slider -->
    <script src="assets/js/jquery-ui.min.js"></script>
    <!-- imagesloaded -->
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>
    <!-- isotope -->
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <!-- gsap -->
    <script src="assets/js/gsap.min.js"></script>

    <!-- circle-progress -->
    <script src="assets/js/circle-progress.js"></script>

    <script src="assets/js/matter.min.js"></script>
    <script src="assets/js/matterjs-custom.js"></script>


    <!-- nice select -->
    <script src="assets/js/nice-select.min.js"></script>

    <!-- Main Js File -->
    <script src="assets/js/main.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('assets/js/motion.js') }}?v={{ filemtime(public_path('assets/js/motion.js')) }}"></script>
    <script src="{{ asset('assets/js/booking.js') }}?v={{ filemtime(public_path('assets/js/booking.js')) }}"></script>
    @guest
        <script src="{{ asset('assets/js/track.js') }}?v={{ filemtime(public_path('assets/js/track.js')) }}" data-url="{{ route('track') }}" data-visit="{{ \App\Support\SiteTracker::visitId() }}" data-path="{{ request()->routeIs('booking.show') ? '/booking' : \Illuminate\Support\Str::limit('/'.trim(request()->path(), '/'), 180, '') }}"></script>
    @endguest
    @stack('scripts')

    @php($whatsapp = 'https://wa.me/'.config('booking.whatsapp'))
    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="whatsapp-float" aria-label="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    @unless (request()->routeIs('connect', 'booking.*'))
        <nav class="kp-bar" aria-label="Quick actions">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting->phone ?? '') }}"><i class="fas fa-phone"></i> Call</a>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a>
            <a href="{{ route('connect') }}" class="kp-bar-main">Book now</a>
        </nav>
    @endunless
</body>

</html>

