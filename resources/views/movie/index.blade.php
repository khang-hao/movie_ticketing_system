@extends('layout')

@section('title', 'Movie')

@section('content')
    <!--/breadcrumbs -->
    <div class="w3l-breadcrumbs">
        <nav id="breadcrumbs" class="breadcrumbs">
            <div class="container page-wrapper">
                <a href="{{ route('movies.index') }}">Home</a> » <span class="breadcrumb_last"
                    aria-current="page"><Marquee></Marquee>Movies</span>
            </div>
        </nav>
    </div>
    <!--/movies -->
    <!--grids-sec1-->
    <!--grids-sec1-->
    <section class="w3l-grids">
        <div class="grids-main py-5">
            <div class="container py-lg-4">
                <div class="headerhny-title">
                    <div class="w3l-title-grids">
                        <div class="headerhny-left">
                            <h3 class="hny-title">Latest Movies</h3>
                        </div>
                        <div class="headerhny-right text-lg-right">
                            <h4><a class="show-title" href="{{ route('movies.index') }}">Show all</a></h4>
                        </div>
                    </div>
                </div>
                <div class="w3l-populohny-grids">
                    @foreach ($movies as $movie)
                        <div class="item vhny-grid">
                            <div class="box16 mb-0">
                                <figure>
                                    <img class="img-fluid" src="{{ asset('images/posters/' . $movie->poster_url) }}"
                                        alt="{{ $movie->title }}">
                                </figure>
                                <a href=".movieModal{{ $movie->id }}" data-toggle="modal">
                                    <div class="box-content">
                                        <h3 class="title">{{ $movie->title }}</h3>
                                        <h4>
                                            <span class="post">
                                                <span class="fa fa-clock-o"></span>
                                                {{ floor($movie->duration / 60) }} Hr {{ $movie->duration % 60 }} Min
                                            </span>
                                        </h4>
                                    </div>
                                </a>

                                <!-- Modal -->
                                <div class="modal fade movieModal{{ $movie->id }}" tabindex="-1" role="dialog"
                                    aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content" id="mymodalcontent">
                                            <div class="modal-header">
                                                <h4 class="modal-title">DETAILS</h4>
                                                <button type="button" class="closebtn" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="dynamic-content">
                                                <img src="{{ asset('images/posters/' . $movie->poster_url) }}"
                                                    class="img-fluid modalimg" alt="{{ $movie->title }}" />
                                                <h3>Language : {{ $movie->language }}</h3>
                                                <h3>Genre : {{ $movie->genre }}</h3>
                                                <h3>Rating : {{ $movie->rating }}</h3>
                                                <h4>About Movie</h4>
                                                <p>{{ $movie->description }}</p>
                                            </div>
                                            <div class="bookbtn">
                                                <button type="button" class="btn btn-success"
                                                    onclick="location.href='{{ route('booking.index', ['movie_id' => $movie->id]) }}'">Book</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- modal end -->
                            </div>
                        </div>
                    @endforeach
                </div>


            </div>
            <div class="button-center text-center mt-3">
                <a href="#" class="btn view-button">View all <span class="fa fa-angle-double-right ml-2"
                        aria-hidden="true"></span></a>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.owl-four').owlCarousel({
                loop: true,
                margin: 20,
                nav: false,
                responsiveClass: true,
                autoplay: false,
                autoplayTimeout: 5000,
                autoplaySpeed: 1000,
                autoplayHoverPause: false,
                responsive: {
                    0: {
                        items: 1,
                        nav: false
                    },
                    480: {
                        items: 2,
                        nav: true
                    },
                    667: {
                        items: 2,
                        nav: true
                    },
                    1000: {
                        items: 2,
                        nav: true
                    }
                }
            })
        })
    </script>
    <script>
        $(document).ready(function() {
            $('.owl-two').owlCarousel({
                loop: true,
                margin: 40,
                nav: false,
                responsiveClass: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplaySpeed: 1000,
                autoplayHoverPause: false,
                responsive: {
                    0: {
                        items: 1,
                        nav: false
                    },
                    480: {
                        items: 2,
                        nav: true
                    },
                    667: {
                        items: 2,
                        margin: 20,
                        nav: true
                    },
                    1000: {
                        items: 3,
                        nav: true
                    }
                }
            })
        })
    </script>
    <!-- disable body scroll which navbar is in active -->
    <script>
        $(function() {
            $('.navbar-toggler').click(function() {
                $('body').toggleClass('noscroll');
            })
        });
    </script>
    <!-- disable body scroll which navbar is in active -->

    <!--/MENU-JS-->
    <script>
        $(window).on("scroll", function() {
            var scroll = $(window).scrollTop();

            if (scroll >= 80) {
                $("#site-header").addClass("nav-fixed");
            } else {
                $("#site-header").removeClass("nav-fixed");
            }
        });

        //Main navigation Active Class Add Remove
        $(".navbar-toggler").on("click", function() {
            $("header").toggleClass("active");
        });
        $(document).on("ready", function() {
            if ($(window).width() > 991) {
                $("header").removeClass("active");
            }
            $(window).on("resize", function() {
                if ($(window).width() > 991) {
                    $("header").removeClass("active");
                }
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            //Horizontal Tab
            $('#parentHorizontalTab').easyResponsiveTabs({
                type: 'default', //Types: default, vertical, accordion
                width: 'auto', //auto or any width like 600px
                fit: true, // 100% fit in a container
                tabidentify: 'hor_1', // The tab groups identifier
                activate: function(event) { // Callback function if tab is switched
                    var $tab = $(this);
                    var $info = $('#nested-tabInfo');
                    var $name = $('span', $info);
                    $name.text($tab.text());
                    $info.show();
                }
            });
        });
    </script>
@endsection
