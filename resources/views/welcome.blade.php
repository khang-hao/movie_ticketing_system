@extends('layout')

@section('content')
    {{-- Slider --}}
    <section class="w3l-main-slider position-relative" id="home">
        <div class="companies20-content">
            <div class="owl-one owl-carousel owl-theme">
                @forelse ($sliders as $m)
                    <div class="item">
                        <li>
                            <div class="slider-info banner-view bg bg2"
                                style="background-image: url('{{ asset('images/posters/' . ($m->poster_url ?? 'placeholder.jpg')) }}');
            background-size: cover;
            background-position: center;">
                                <div class="banner-info">
                                    <h3>{{ $m->title }}</h3>
                                    <p>{{ $m->description ?? 'Now showing.' }}</p>
                                </div>
                            </div>

                        </li>
                    </div>
                @empty
                    <p class="text-center text-muted">No movies available.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Popular Movies --}}
    <section class="w3l-grids">
        <div class="grids-main py-5">
            <div class="container py-lg-3">
                <div class="headerhny-title">
                    <div class="w3l-title-grids">
                        <div class="headerhny-left">
                            <h3 class="hny-title">Popular Movies</h3>
                        </div>
                        <div class="headerhny-right text-lg-right">
                            <h4><a class="show-title" href="{{ route('movies.index') }}">Show all</a></h4>
                        </div>
                    </div>
                </div>
                <div class="w3l-populohny-grids">
                    @forelse ($popular as $m)
                        <div class="item vhny-grid">
                            <div class="box16">
                                <a href="#" data-toggle="modal" data-target=".movieModal{{ $m->id }}">
                                    <figure>
                                        <img class="img-fluid"
                                            src="{{ asset('images/posters/' . ($m->poster_url ?? 'placeholder.jpg')) }}"
                                            alt="{{ $m->title }}">
                                    </figure>
                                    <div class="box-content">
                                        <h3 class="title">{{ $m->title }}</h3>
                                    </div>
                                </a>
                            </div>
                        </div>

                        {{-- Modal --}}
                        <div class="modal fade movieModal{{ $m->id }}" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content" id="mymodalcontent">
                                    <div class="modal-header">
                                        <h4 class="modal-title"></h4>
                                        <button type="button" class="closebtn" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" id="dynamic-content">
                                        <img src="{{ asset('images/posters/' . $m->poster_url) }}"
                                            class="img-fluid modalimg d-block mx-auto" alt="{{ $m->title }}" />
                                        <h3>Language : {{ $m->language }}</h3>
                                        <h3>Genre : {{ $m->genre }}</h3>
                                        <h3>Rating : {{ $m->rating }}</h3>
                                        <h4>About Movie</h4>
                                        <p>{{ $m->description }}</p>
                                    </div>
                                    <div class="bookbtn text-center p-3">
                                        <button type="button" class="btn btn-success btn-lg"
                                            onclick="location.href='{{ route('booking.index', ['movie_id' => $m->id]) }}'">
                                            Book
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted">No popular movies yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- New Releases --}}
    <section class="w3l-grids">
        <div class="grids-main py-5">
            <div class="container py-lg-3">
                <div class="headerhny-title">
                    <div class="w3l-title-grids d-flex justify-content-between align-items-center">
                        <div class="headerhny-left">
                            <h3 class="hny-title">New Releases</h3>
                        </div>
                        <div class="headerhny-right text-lg-right">
                            <h4><a class="show-title" href="{{ route('movies.index') }}">Show all</a></h4>
                        </div>
                    </div>
                </div>
                <div class="w3l-populohny-grids">
                    @forelse ($newReleases as $m)
                        <div class="item vhny-grid">
                            <div class="box16">
                                <a href="#" data-toggle="modal" data-target=".movieModalNew{{ $m->id }}">
                                    <figure>
                                        <img class="img-fluid"
                                            src="{{ asset('images/posters/' . ($m->poster_url ?? 'placeholder.jpg')) }}"
                                            alt="{{ $m->title }}">
                                    </figure>
                                    <div class="box-content">
                                        <h3 class="title">{{ $m->title }}</h3>
                                    </div>
                                </a>
                            </div>
                        </div>

                        {{-- Modal --}}
                        <div class="modal fade movieModalNew{{ $m->id }}" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content" id="mymodalcontent">
                                    <div class="modal-header">
                                        <h4 class="modal-title"></h4>
                                        <button type="button" class="closebtn" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" id="dynamic-content">
                                        <img src="{{ asset('images/posters/' . $m->poster_url) }}"
                                            class="img-fluid modalimg d-block mx-auto" alt="{{ $m->title }}" />
                                        <h3>Language : {{ $m->language }}</h3>
                                        <h3>Genre : {{ $m->genre }}</h3>
                                        <h3>Rating : {{ $m->rating }}</h3>
                                        <h4>About Movie</h4>
                                        <p>{{ $m->description }}</p>
                                    </div>
                                    <div class="bookbtn text-center p-3">
                                        <button type="button" class="btn btn-success btn-lg"
                                            onclick="location.href='{{ route('booking.index', ['movie_id' => $m->id]) }}'">
                                            Book
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted">No new releases yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            //Horizontal Tab
            $('#parentHorizontalTab').easyResponsiveTabs({
                type: 'default',
                width: 'auto',
                fit: true,
                tabidentify: 'hor_1',
                activate: function(event) {
                    var $tab = $(this);
                    var $info = $('#nested-tabInfo');
                    var $name = $('span', $info);
                    $name.text($tab.text());
                    $info.show();
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.owl-one').owlCarousel({
                stagePadding: 280,
                loop: true,
                margin: 20,
                nav: true,
                responsiveClass: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplaySpeed: 1000,
                autoplayHoverPause: false,
                responsive: {
                    0: {
                        items: 1,
                        stagePadding: 40,
                        nav: false
                    },
                    480: {
                        items: 1,
                        stagePadding: 60,
                        nav: true
                    },
                    667: {
                        items: 1,
                        stagePadding: 80,
                        nav: true
                    },
                    1000: {
                        items: 1,
                        nav: true
                    }
                }
            })
        })
    </script>
    <script>
        $(document).ready(function() {
            $('.owl-three').owlCarousel({
                loop: true,
                margin: 20,
                nav: false,
                responsiveClass: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplaySpeed: 1000,
                autoplayHoverPause: false,
                responsive: {
                    0: {
                        items: 2,
                        nav: false
                    },
                    480: {
                        items: 2,
                        nav: true
                    },
                    667: {
                        items: 3,
                        nav: true
                    },
                    1000: {
                        items: 5,
                        nav: true
                    }
                }
            })
        })
    </script>
    <script>
        $(document).ready(function() {
            $('.owl-mid').owlCarousel({
                loop: true,
                margin: 0,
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
                        items: 1,
                        nav: false
                    },
                    667: {
                        items: 1,
                        nav: true
                    },
                    1000: {
                        items: 1,
                        nav: true
                    }
                }
            })
        })
    </script>
    <script>
        $(function() {
            $('.navbar-toggler').click(function() {
                $('body').toggleClass('noscroll');
            })
        });
    </script>
    <script>
        $(window).on("scroll", function() {
            var scroll = $(window).scrollTop();
            if (scroll >= 80) {
                $("#site-header").addClass("nav-fixed");
            } else {
                $("#site-header").removeClass("nav-fixed");
            }
        });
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
@endsection
