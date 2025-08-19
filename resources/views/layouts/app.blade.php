<!-- layouts/app.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

    @include('layouts.header')  {{-- Sisipkan header --}}

    <div style="display: flex;">
        @include('layouts.sidebar') {{-- Sisipkan sidebar --}}

        <main style="flex: 1; padding: 20px;">
            @yield('content') {{-- Konten halaman --}}
        </main>
    </div>

    @include('layouts.footer')  {{-- Sisipkan footer --}}

</body>
</html>
