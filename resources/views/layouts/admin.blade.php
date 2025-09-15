{{-- Author: Ng Khang Hao --}}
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
        body {
            padding-top: 4.5rem;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            transition: .2s;
        }
    </style>

    @stack('styles')
</head>

<body>
    @include('partials.topnav')

    <main class="container-fluid">
        <div id="notification-box"
            style="
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            min-width: 300px;
            max-width: 500px;
            z-index: 9999;
            display: none;
            padding: 12px 20px;
            border-radius: 6px;
            color: #fff;
            font-weight: 500;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        ">
        </div>
        @yield('content')
    </main>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showNotification(message, type = 'success') {
            const box = document.getElementById('notification-box');
            if (!box) return;

            box.style.display = 'block';
            box.textContent = message;

            // Set color based on type
            if (type === 'success') {
                box.style.backgroundColor = '#28a745';
            } else if (type === 'error') {
                box.style.backgroundColor = '#dc3545';
            } else {
                box.style.backgroundColor = '#6c757d';
            }

            // Hide after 5 seconds
            setTimeout(() => {
                box.style.display = 'none';
            }, 5000);
        }
        @if (session('success'))
            showNotification(@json(session('success')), 'success');
        @endif
        @if ($errors->has('overlap'))
            showNotification(@json($errors->first('overlap')), 'error');
        @endif
        @if ($errors->has('error'))
            showNotification(@json($errors->first('error')), 'error');
        @endif
    </script>

    @stack('scripts')
</body>

</html>
