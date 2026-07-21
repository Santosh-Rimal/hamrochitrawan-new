<!DOCTYPE html>
<html lang="ne">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'हामी चित्रपदन – बचत तथा ऋण सहकारी')</title>
    <meta name="description" content="@yield('description', 'हामी चित्रपदन बचत तथा ऋण सहकारी संस्था लिमिटेड – भरतपुर-११, चितवन। विश्वासको आधार, समृद्धिको यात्रा।')" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400..700;1,14..32,400..700&display=swap" rel="stylesheet" />

    <style>
        /* custom styles (same as before) */
        * { scroll-behavior: smooth; }
        body { font-family: 'Inter', system-ui, sans-serif; }
        .slider-transition { transition: transform 500ms ease-in-out; }
        .btn-prev, .btn-next { backdrop-filter: blur(4px); }
        .dot-active { width: 1.5rem; background-color: #f59e0b; }
        .dot-inactive { width: 0.5rem; background-color: rgba(255,255,255,0.6); }
        .dot-inactive:hover { background-color: rgba(255,255,255,0.9); }
        .mobile-menu { display: none; }
        .mobile-menu.open { display: flex; }
        .nav-link-active {
            background-color: #0b1a2e;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .nav-link-active i { color: #f59e0b; }
        .nav-link-inactive { color: #334155; }
        .nav-link-inactive i { color: #94a3b8; }
        .nav-link-inactive:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center">

    <div class="w-full max-w-8xl bg-white shadow-xl overflow-hidden">

        <!-- ===== HEADER & NAVIGATION (included) ===== -->
        @include('partials.header')

        <!-- ===== MAIN CONTENT ===== -->
        <main>
            @yield('content')
        </main>

        <!-- ===== FOOTER ===== -->
        @include('partials.footer')

    </div>

    <!-- Global scripts (if any) -->
    @stack('scripts')
</body>
</html>