<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    	<link rel="icon" type="image/png" href="{{ asset('images/movieTemplate/fa-play-transparent.ico') }}">

    {{-- Bootstrap & Icons (CDN for simplicity) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Make room for fixed-top navbar */
        body { padding-top: 4.5rem; }
        .card-hover:hover { transform: translateY(-2px); transition: .2s; }
    </style>

    @stack('styles')
</head>
<body>
    @include('partials.topnav')

    <main class="container-fluid">
        @yield('content')
    </main>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
