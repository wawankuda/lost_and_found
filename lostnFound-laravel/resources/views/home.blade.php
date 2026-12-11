@extends('layouts.app')

@section('content')
@php
$features = [
    [
        'icon' => '🔎',
        'title' => 'Cari Barang',
        'description' => 'Temukan barang hilang atau barang temuan melalui katalog yang mudah dicari.',
    ],
    [
        'icon' => '📋',
        'title' => 'Buat Laporan',
        'description' => 'Laporkan barang yang hilang atau ditemukan agar dapat diketahui pengguna lain.',
    ],
    [
        'icon' => '💬',
        'title' => 'Hubungi Pelapor',
        'description' => 'Terhubung langsung dengan pelapor melalui WhatsApp untuk proses konfirmasi.',
    ],
];
@endphp

{{-- HERO SECTION --}}
<section class="overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-green-50">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-28">
        <div>
            <span class="inline-flex rounded-full border border-emerald-200 bg-white px-4 py-2 text-sm font-semibold text-emerald-700">
                ✦ Platform Lost &amp; Found Kampus
            </span>

            <h1 class="mt-7 text-5xl font-extrabold leading-tight tracking-tight text-slate-900 md:text-6xl">
                Barang Hilang?
                <br />
                <span class="text-emerald-700">
                    Temukan Kembali!
                </span>
            </h1>

            <p class="mt-6 max-w-xl text-base leading-8 text-slate-600">
                Jangan khawatir ketika kehilangan barang di lingkungan kampus.
                LostnFound membantu mempertemukan pemilik dengan barang yang
                hilang melalui satu platform yang mudah digunakan.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a
                    href="{{ route('katalog') }}"
                    class="rounded-xl bg-emerald-700 px-7 py-4 font-bold text-white shadow-lg shadow-emerald-700/20 transition hover:-translate-y-1 hover:bg-emerald-800"
                >
                    Jelajahi Katalog →
                </a>

                <a
                    href="{{ auth()->check() ? route('laporan.create') : route('login') }}"
                    class="rounded-xl border border-emerald-200 bg-white px-7 py-4 font-bold text-emerald-700 transition hover:bg-emerald-50"
                >
                    Buat Laporan
                </a>
            </div>

            <div class="mt-12 flex flex-wrap gap-10">
                <div>
                    <h3 class="text-3xl font-extrabold text-slate-900">
                        100+
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Barang Terdaftar
                    </p>
                </div>

                <div>
                    <h3 class="text-3xl font-extrabold text-slate-900">
                        50+
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Barang Kembali
                    </p>
                </div>

                <div>
                    <h3 class="text-3xl font-extrabold text-slate-900">
                        24/7
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Akses Platform
                    </p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="rounded-[32px] border border-emerald-100 bg-white p-5 shadow-2xl shadow-emerald-900/10">
                <div class="flex min-h-[390px] flex-col items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-100 to-green-50 p-8 text-center">
                    <div class="flex h-36 w-36 items-center justify-center rounded-full bg-white text-7xl shadow-xl">
                        🎒
                    </div>

                    <h2 class="mt-7 text-2xl font-extrabold text-slate-800">
                        Setiap Barang Punya Pemilik
                    </h2>

                    <p class="mt-3 max-w-xs text-sm leading-6 text-slate-600">
                        Mari bantu satu sama lain menemukan barang yang hilang.
                    </p>
                </div>

                <div class="mt-5 flex items-center justify-between rounded-2xl bg-emerald-50 p-4">
                    <div>
                        <p class="font-bold text-slate-800">
                            Barang Ditemukan!
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Satu barang berhasil dilaporkan
                        </p>
                    </div>

                    <span class="rounded-full bg-emerald-100 px-3 py-2 text-xs font-bold text-emerald-700">
                        Aktif
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CARA KERJA SECTION --}}
<section class="bg-gradient-to-b from-emerald-50/80 via-white to-emerald-50/40 py-24">
    <div class="mx-auto max-w-7xl px-6">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-flex rounded-full border border-emerald-100 bg-white px-4 py-2 text-xs font-bold uppercase tracking-widest text-emerald-700">
                Cara Kerja
            </span>

            <h2 class="mt-5 text-3xl font-extrabold leading-tight text-slate-900 md:text-4xl">
                Menemukan Barang Jadi Lebih Mudah
            </h2>

            <p class="mt-4 leading-7 text-slate-500">
                Tiga langkah sederhana untuk membantu menemukan kembali barang
                yang hilang atau mengembalikan barang yang ditemukan.
            </p>
        </div>

        <div class="mt-16 grid gap-7 md:grid-cols-3">
            @foreach ($features as $index => $feature)
                <div class="group relative overflow-hidden rounded-3xl border border-emerald-100 bg-white p-8 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-900/5">
                    <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-emerald-50 transition duration-300 group-hover:scale-150"></div>

                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-3xl transition group-hover:bg-emerald-100">
                                {{ $feature['icon'] }}
                            </div>

                            <span class="text-4xl font-extrabold text-emerald-100">
                                0{{ $index + 1 }}
                            </span>
                        </div>

                        <p class="mt-8 text-xs font-bold tracking-widest text-emerald-700">
                            LANGKAH 0{{ $index + 1 }}
                        </p>

                        <h3 class="mt-3 text-xl font-bold text-slate-900">
                            {{ $feature['title'] }}
                        </h3>

                        <p class="mt-3 min-h-[72px] text-sm leading-7 text-slate-500">
                            {{ $feature['description'] }}
                        </p>

                        <div class="mt-7 h-1 w-12 rounded-full bg-emerald-600 transition-all duration-300 group-hover:w-20"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- LAPORAN TERBARU SECTION --}}
<section class="bg-white py-24">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div>
                <span class="inline-flex rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold uppercase tracking-widest text-emerald-700">
                    Laporan Terbaru
                </span>

                <h2 class="mt-5 text-3xl font-extrabold text-slate-900">
                    Barang yang Baru Dilaporkan
                </h2>

                <p class="mt-3 text-slate-500">
                    Lihat barang hilang dan temuan terbaru di lingkungan kampus.
                </p>
            </div>

            <a
                href="{{ route('katalog') }}"
                class="font-bold text-emerald-700 transition hover:text-emerald-900"
            >
                Lihat Semua →
            </a>
        </div>

        <div class="mt-10 grid gap-7 md:grid-cols-3">
            @foreach ($latestItems as $item)
                @include('components.item-card', ['item' => $item])
            @endforeach
        </div>
    </div>
</section>

{{-- CTA SECTION --}}
<section class="bg-emerald-50 px-6 py-20">
    <div class="mx-auto max-w-7xl">
        <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-br from-emerald-700 to-emerald-900 px-8 py-16 text-center shadow-xl shadow-emerald-900/10 md:px-16">
            <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5"></div>
            <div class="absolute -bottom-28 -left-20 h-72 w-72 rounded-full bg-white/5"></div>

            <div class="relative">
                <span class="text-5xl">🤝</span>

                <h2 class="mt-6 text-3xl font-extrabold text-white md:text-4xl">
                    Kehilangan atau Menemukan Sesuatu?
                </h2>

                <p class="mx-auto mt-4 max-w-xl leading-7 text-emerald-100">
                    Jangan biarkan barang hilang begitu saja. Laporkan melalui
                    LostnFound dan bantu barang kembali kepada pemiliknya.
                </p>

                <a
                    href="{{ auth()->check() ? route('laporan.create') : route('login') }}"
                    class="mt-8 inline-block rounded-xl bg-white px-8 py-4 font-bold text-emerald-800 shadow-lg transition hover:-translate-y-1 hover:bg-emerald-50"
                >
                    Mulai Buat Laporan →
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
