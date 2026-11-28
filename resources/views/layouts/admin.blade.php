<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Proxel - Admin')</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-png">
    <link rel="stylesheet" href="{{ asset('adminator/custom/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <script>
        (function() {
            try {
                var saved = localStorage.getItem('dash26-theme');
                var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.setAttribute('data-theme', saved || (prefersDark ? 'dark' : 'light'));
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    @stack('styles')

    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="{{ asset('adminator/runtime.js') }}"></script>
    <script defer src="{{ asset('adminator/vendor-fullcalendar.js') }}"></script>
    <script defer src="{{ asset('adminator/vendor-chartjs.js') }}"></script>
    <script defer src="{{ asset('adminator/vendors.js') }}"></script>
    <script defer src="{{ asset('adminator/2026.js') }}"></script>
</head>

<body data-active="@yield('admin-active', 'dashboard')" data-crumbs="@yield('admin-crumbs', 'Workspace | Dashboard')">
    <div class="shell">
        @include('admin.partials.sidebar')

        <div class="main">
            @include('admin.partials.topbar')

            <main class="content is-empty">
                @yield('content')
            </main>

            <footer class="d-footer">
                <div>&copy; {{ date('Y') }} &middot; Proxel</div>
                <div class="d-footer-meta">
                    <span>Adminator</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
