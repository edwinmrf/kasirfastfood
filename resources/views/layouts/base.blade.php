<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Crave House — Good Food. Great Mood.')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/figma/9bbdd829c9f0c583.png') }}">
    @fonts
    <script>window.CRAVE_SERVER_STATE = {{ Illuminate\Support\Js::from($craveServerState ?? []) }};</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FEF4E0] text-[#26211F] antialiased">
    @yield('body')
    @stack('modals')
    @stack('scripts')
</body>
</html>
