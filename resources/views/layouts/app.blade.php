<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Tasty Food - Healthy & Tasty Food')</title>
    {{-- code meta --}}
    <meta name="description" content="Platform Makanan Nusantara Terlengkap">
    <meta name="keywords" content="Makanan, review makanan, makanan nusantara">

    <!-- Google Font (Montserrat) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')

    <!--  CSS Custom Tasty Food Kita -->
    <link rel="stylesheet" href="{{ asset('css/tasty.css') }}">
</head>
<body>

    {{-- Navbar Atas --}}
    @include('partials.navbar')

    {{-- Isi Halaman yang Berubah-ubah --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer Bawah --}}
    @include('partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>