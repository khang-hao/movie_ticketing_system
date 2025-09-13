<!DOCTYPE html>
<html>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Home')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/movieTemplate/fa-play-transparent.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/style-starter.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="//fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;1,600&display=swap"
        rel="stylesheet">

    @yield('css')
</head>

<body>
    <main>
        <header id="site-header" class="w3l-header fixed-top">
            <!--/nav-->
            <nav class="navbar navbar-expand-lg navbar-light fill px-lg-0 py-0 px-3">
                <div class="container">
                    <h1><a class="navbar-brand" href="/"><span class="fa fa-play icon-log"
                                aria-hidden="true"></span>
                            MyShowz</a></h1>
                    <!-- if logo is image enable this
                <a class="navbar-brand" href="#index.html">
                <img src="image-path" alt="Your logo" title="Your logo" style="height:35px;" />
                </a> -->
                    <button class="navbar-toggler collapsed" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <!-- <span class="navbar-toggler-icon"></span> -->
                        <span class="fa icon-expand fa-bars"></span>
                        <span class="fa icon-close fa-times"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item active">
                                <a class="nav-link" href="/">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('movies.index') }}">Movies</a>
                            </li>
                        </ul>

                        {{-- Rewards quick actions --}}
                        @auth
                            @php
                                // Lightweight fetch of the logged-in user's point balance
                                $userPoints =
                                    optional(\App\Models\Point::where('user_id', auth()->id())->first())->points ?? 0;

                                // Prefer named routes if you have them; otherwise fall back to URLs
                                $redeemUrl = \Illuminate\Support\Facades\Route::has('rewards.catalog')
                                    ? route('rewards.catalog')
                                    : url('/rewards/catalog');

                                $myVouchersUrl = \Illuminate\Support\Facades\Route::has('rewards.mine')
                                    ? route('rewards.mine')
                                    : url('/rewards/mine');
                            @endphp

                            <ul class="navbar-nav ml-lg-3">
                                <li class="nav-item d-flex align-items-center me-2">
                                    <span class="badge badge-pill badge-primary" style="font-size:.9rem;">
                                        <i class="fa fa-star mr-1"></i> {{ $userPoints }} pts
                                    </span>
                                </li>
                                <li class="nav-item">
                                    <a class="btn btn-sm btn-outline-primary mr-2" href="{{ $redeemUrl }}">
                                        Redeem Vouchers
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="btn btn-sm btn-primary" href="{{ $myVouchersUrl }}">
                                        My Vouchers
                                    </a>
                                </li>
                            </ul>
                        @endauth

                        <!--/search-right-->
                        <!--/search-right-->
                        <div class="search-right">
                            <a href="#search" class="btn search-hny mr-lg-3 mt-lg-0 mt-4" title="search">Search <span
                                    class="fa fa-search ml-3" aria-hidden="true"></span></a>
                            <!-- search popup -->
                            <div id="search" class="pop-overlay">
                                <div class="popup">
                                    <form action="#" method="post" class="search-box">
                                        <input type="search" placeholder="Search your Keyword" name="search"
                                            required="required" autofocus="">
                                        <button type="submit" class="btn"><span class="fa fa-search"
                                                aria-hidden="true"></span></button>
                                    </form>
                                    <div class="browse-items">
                                        <h3 class="hny-title two mt-md-5 mt-4">Browse all:</h3>
                                        <ul class="search-items">
                                            <li><a href="movies.html">Action</a></li>
                                            <li><a href="movies.html">Drama</a></li>
                                            <li><a href="movies.html">Family</a></li>
                                            <li><a href="movies.html">Thriller</a></li>
                                            <li><a href="movies.html">Commedy</a></li>
                                            <li><a href="movies.html">Romantic</a></li>
                                            <li><a href="movies.html">Tv-Series</a></li>
                                            <li><a href="movies.html">Horror</a></li>
                                            <li><a href="movies.html">Action</a></li>
                                            <li><a href="movies.html">Drama</a></li>
                                            <li><a href="movies.html">Family</a></li>
                                            <li><a href="movies.html">Thriller</a></li>
                                            <li><a href="movies.html">Commedy</a></li>
                                            <li><a href="movies.html">Romantic</a></li>
                                            <li><a href="movies.html">Tv-Series</a></li>
                                            <li><a href="movies.html">Horror</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <a class="close" href="#close">×</a>
                            </div>
                            <!-- /search popup -->
                            <!--/search-right-->

                        </div>
                        <div class="Login_SignUp" id="login"
                            style="font-size: 2rem ; display: inline-block; position: relative;">

                            @guest
                                {{-- If not logged in, show login icon --}}
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="fa fa-user-circle-o"></i>
                                </a>
                            @endguest

                            @auth
                                {{-- If logged in, show user dropdown --}}
                                <div class="dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-user-circle-o"></i>
                                        <span class="ml-1" style="font-size: medium;">{{ Auth::user()->name }}</span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                                        <a class="dropdown-item" href="{{ route('profile.update') }}">
                                            <i class="fa fa-user mr-2"></i> Profile
                                        </a>
                                        <a class="dropdown-item" href="{{ route('booking.history') }}">
                                            <i class="fa fa-history mr-2"></i> Booking History
                                        </a>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fa fa-sign-out mr-2"></i> Logout
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </div>
                            @endauth
                        </div>

                    </div>
                    <!-- toggle switch for light and dark theme -->
                    <div class="mobile-position">
                        <nav class="navigation">
                            <div class="theme-switch-wrapper">
                                <label class="theme-switch" for="checkbox">
                                    <input type="checkbox" id="checkbox">
                                    <div class="mode-container">
                                        <i class="gg-sun"></i>
                                        <i class="gg-moon"></i>
                                    </div>
                                </label>
                            </div>
                        </nav>
                    </div>
                </div>
            </nav>
        </header>

        @yield('content')

        <!-- footer-66 -->
        <footer class="w3l-footer">
            <section class="footer-inner-main">
                <div class="footer-hny-grids py-5">
                    <div class="container py-lg-4">
                        <div class="text-txt">
                            <div class="right-side">
                                <div class="row footer-about">
                                    <div class="col-md-3 col-6 footer-img mb-lg-0 mb-4">
                                        <a href="movies.html"><img class="img-fluid"
                                                src="{{ asset('images/movieTemplate/banner1.jpg') }}"
                                                alt=""></a>
                                    </div>
                                    <div class="col-md-3 col-6 footer-img mb-lg-0 mb-4">
                                        <a href="movies.html"><img class="img-fluid"
                                                src="{{ asset('images/movieTemplate/banner2.jpg') }}"
                                                alt=""></a>
                                    </div>
                                    <div class="col-md-3 col-6 footer-img mb-lg-0 mb-4">
                                        <a href="movies.html"><img class="img-fluid"
                                                src="{{ asset('images/movieTemplate/banner3.jpg') }}"
                                                alt=""></a>
                                    </div>
                                    <div class="col-md-3 col-6 footer-img mb-lg-0 mb-4">
                                        <a href="movies.html"><img class="img-fluid"
                                                src="{{ asset('images/movieTemplate/banner4.jpg') }}"
                                                alt=""></a>
                                    </div>
                                </div>
                                <div class="row footer-links">


                                    <div class="col-md-3 col-sm-6 sub-two-right mt-5">
                                        <h6>Movies</h6>
                                        <ul>
                                            <li><a href="#">Movies</a></li>
                                            <li><a href="#">Videos</a></li>
                                            <li><a href="#">English Movies</a></li>
                                            <li><a href="#">Tailor</a></li>
                                            <li><a href="#">Upcoming Movies</a></li>
                                            <li><a href="Contact_Us.html">Contact Us</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3 col-sm-6 sub-two-right mt-5">
                                        <h6>Information</h6>
                                        <ul>
                                            <li><a href="/">Home</a> </li>
                                            <li><a href="about.html">About</a> </li>
                                            <li><a href="#">Tv Series</a> </li>
                                            <li><a href="#">Blogs</a> </li>
                                            <li><a href="sign_in.html">Login</a></li>
                                            <li><a href="Contact_Us.html">Contact</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3 col-sm-6 sub-two-right mt-5">
                                        <h6>Locations</h6>
                                        <ul>
                                            <li><a href="movies.html">Asia</a></li>
                                            <li><a href="movies.html">France</a></li>
                                            <li><a href="movies.html">Taiwan</a></li>
                                            <li><a href="movies.html">United States</a></li>
                                            <li><a href="movies.html">Korea</a></li>
                                            <li><a href="movies.html">United Kingdom</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3 col-sm-6 sub-two-right mt-5">
                                        <h6>Newsletter</h6>
                                        <form action="#" class="subscribe mb-3" method="post">
                                            <input type="email" name="email" placeholder="Your Email Address"
                                                required="">
                                            <button><span class="fa fa-envelope-o"></span></button>
                                        </form>
                                        <p>Enter your email and receive the latest news, updates and special offers from
                                            us.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="below-section">
                    <div class="container">
                        <div class="copyright-footer">
                            <div class="columns text-lg-left">
                                <p>&copy; 2021 MyShowz. All rights reserved</p>
                            </div>

                            <ul class="social text-lg-right">
                                <li><a href="#facebook"><span class="fa fa-facebook" aria-hidden="true"></span></a>
                                </li>
                                <li><a href="#linkedin"><span class="fa fa-linkedin" aria-hidden="true"></span></a>
                                </li>
                                <li><a href="#twitter"><span class="fa fa-twitter" aria-hidden="true"></span></a>
                                </li>
                                <li><a href="#google"><span class="fa fa-google-plus" aria-hidden="true"></span></a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
                <!-- move top -->
                <button onclick="topFunction()" id="movetop" title="Go to top">
                    <span class="fa fa-arrow-up" aria-hidden="true"></span>
                </button>
                <script>
                    // When the user scrolls down 20px from the top of the document, show the button
                    window.onscroll = function() {
                        scrollFunction()
                    };

                    function scrollFunction() {
                        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                            document.getElementById("movetop").style.display = "block";
                        } else {
                            document.getElementById("movetop").style.display = "none";
                        }
                    }

                    // When the user clicks on the button, scroll to the top of the document
                    function topFunction() {
                        document.body.scrollTop = 0;
                        document.documentElement.scrollTop = 0;
                    }
                </script>
                <!-- /move top -->

            </section>
        </footer>
    </main>
    {{-- <script src=" {{ asset('js/movieTemplate/jquery-1.9.1.min.js') }}"></script> --}}
    <script src=" {{ asset('js/movieTemplate/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/theme-change.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/owl.carousel.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/easyResponsiveTabs.js') }}"></script>
    @yield('scripts');
</body>

</html>
