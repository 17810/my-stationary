<!doctype html>
<html lang="id">
    @include('dashboard-layouts.header')
<body class="antialiased bg-gray-50">
    @include('dashboard-layouts.sidebar')

    <div id="mainWrapper" class="min-h-screen flex flex-col transition-all duration-200 pl-0 md:pl-64">
        @include('dashboard-layouts.navbar')

        <main class="flex-1 p-6">
            @yield('content')
        </main>

        @include('dashboard-layouts.footer')
    </div>

    <script src="{{ asset('js/dashboard-cdn.js') }}"></script>
    @stack('scripts')
</body>
</html>