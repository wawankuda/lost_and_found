<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LostnFound - Temukan Kembali Barangmu')</title>
    <meta name="description" content="Platform informasi barang hilang dan ditemukan di lingkungan kampus.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800 antialiased flex flex-col">
    @include('components.navbar')

    @if (session('success'))
        <div class="mx-auto mt-4 w-full max-w-7xl px-6">
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('components.footer')
</body>
</html>
