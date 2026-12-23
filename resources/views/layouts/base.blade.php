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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="min-h-screen bg-[#FEF4E0] text-[#26211F] antialiased">
    @yield('body')
    @stack('modals')
    <script>
        window.chSwal = window.Swal ? Swal.mixin({
            background: '#FFFCF7',
            color: '#26211F',
            confirmButtonColor: '#B50B1A',
            cancelButtonColor: '#897B70',
            buttonsStyling: true,
            customClass: {
                popup: 'rounded-[14px] border border-[#E3D8C9] shadow-[0_12px_28px_rgba(0,0,0,0.18)]',
                title: 'font-display text-[#69110D]',
            },
        }) : null;
    </script>
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.chSwal?.fire({
                    icon: 'success',
                    iconColor: '#166534',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    confirmButtonText: 'OK',
                });
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.chSwal?.fire({
                    icon: 'error',
                    iconColor: '#B42318',
                    title: 'Gagal',
                    text: @json(session('error')),
                    confirmButtonText: 'Tutup',
                });
            });
        </script>
    @endif
    @stack('scripts')
</body>
</html>
