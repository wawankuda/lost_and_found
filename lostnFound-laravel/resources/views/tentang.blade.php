@extends('layouts.app')

@section('title', 'Tentang Kami - LostnFound')

@section('content')
<div class="min-h-screen bg-white">
    <section class="bg-emerald-800 px-6 py-20 text-center text-white">
        <p class="text-sm font-bold uppercase tracking-widest text-emerald-200">
            Tentang Kami
        </p>

        <h1 class="mt-5 text-4xl font-extrabold md:text-5xl">
            Mengenal LostnFound
        </h1>

        <p class="mx-auto mt-5 max-w-2xl leading-8 text-emerald-100">
            Platform informasi barang hilang dan ditemukan yang dirancang
            untuk membantu civitas akademika di lingkungan kampus.
        </p>
    </section>

    <section class="mx-auto max-w-5xl px-6 py-20">
        <div class="grid items-center gap-12 md:grid-cols-2">
            <div>
                <div class="flex h-64 items-center justify-center rounded-3xl bg-emerald-50 text-8xl">
                    🤝
                </div>
            </div>

            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-emerald-700">
                    Latar Belakang
                </p>

                <h2 class="mt-4 text-3xl font-extrabold text-slate-900">
                    Membantu Barang Kembali kepada Pemiliknya
                </h2>

                <p class="mt-5 leading-8 text-slate-600">
                    Aktivitas di lingkungan kampus yang padat membuat barang
                    pribadi berisiko tertinggal atau hilang. Informasi mengenai
                    barang tersebut sering tersebar di berbagai grup komunikasi
                    sehingga sulit ditemukan kembali.
                </p>

                <p class="mt-4 leading-8 text-slate-600">
                    LostnFound hadir sebagai platform terpusat untuk mencatat,
                    mencari, dan menghubungkan pelapor dengan orang yang mencari
                    barang tersebut.
                </p>
            </div>
        </div>

        <div class="mt-20 rounded-3xl bg-slate-50 p-9 text-center">
            <h2 class="text-2xl font-extrabold text-slate-900">
                Tujuan LostnFound
            </h2>

            <div class="mt-8 grid gap-7 text-left md:grid-cols-3">
                <div>
                    <span class="text-3xl">📋</span>
                    <h3 class="mt-3 font-bold text-slate-900">
                        Pelaporan Terpusat
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Mengumpulkan informasi barang hilang dan ditemukan dalam
                        satu platform.
                    </p>
                </div>

                <div>
                    <span class="text-3xl">🔎</span>
                    <h3 class="mt-3 font-bold text-slate-900">
                        Pencarian Mudah
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Mempermudah pencarian berdasarkan nama, kategori, lokasi,
                        dan tanggal.
                    </p>
                </div>

                <div>
                    <span class="text-3xl">💬</span>
                    <h3 class="mt-3 font-bold text-slate-900">
                        Komunikasi Langsung
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Menghubungkan pengguna dengan pelapor melalui WhatsApp.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('katalog') }}"
                class="mt-10 inline-block rounded-xl bg-emerald-700 px-7 py-4 font-bold text-white hover:bg-emerald-800"
            >
                Jelajahi Katalog
            </a>
        </div>
    </section>
</div>
@endsection
