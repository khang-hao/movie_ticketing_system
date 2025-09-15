{{-- Author: Ng Khang Hao --}}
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
        @include('partials.userHeader')
        @yield('content')
        @include('partials.userFooter')
    </main>
    {{-- <script src=" {{ asset('js/movieTemplate/jquery-1.9.1.min.js') }}"></script> --}}
    <script src=" {{ asset('js/movieTemplate/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/theme-change.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/owl.carousel.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/easyResponsiveTabs.js') }}"></script>
    @stack('scripts');
</body>

</html>
