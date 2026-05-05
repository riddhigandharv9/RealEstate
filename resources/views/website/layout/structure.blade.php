<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>
    <meta name="description" content="@yield('description', 'Find your perfect rental property')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/website/css/style.css">

    @stack('styles')
</head>
<body>
    @include('website.layout.header')
    @include('website.layout.auth-modals')

    @if(session('success'))
        <div style="background: #10B981; color: white; text-align: center; padding: 12px; font-weight: 500; position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;">
            {{ session('success') }}
            <span style="float: right; margin-right: 20px; cursor: pointer;" onclick="this.parentElement.style.display='none'">&times;</span>
        </div>
    @endif

    @yield('content')

    @include('website.layout.footer')

    <!-- Scripts -->
    <script src="/website/js/script.js"></script>

    @stack('scripts')
</body>
</html>

    