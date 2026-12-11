@extends('layouts.app')

@section('title', 'Katalog Barang - LostnFound')

@section('content')
<div class="min-h-screen bg-slate-50">
    <section class="bg-emerald-800 px-6 py-16 text-white">
        <div class="mx-auto max-w-7xl">
            <p class="text-sm font-bold uppercase tracking-widest text-emerald-200">
                Katalog Barang
            </p>

            <h1 class="mt-3 text-4xl font-extrabold md:text-5xl">
                Temukan Barangmu
            </h1>

            <p class="mt-4 max-w-xl leading-7 text-emerald-100">
                Cari barang yang hilang atau lihat barang yang telah ditemukan
                oleh pengguna lain di lingkungan kampus.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-12">
        <form action="{{ route('katalog') }}" method="GET" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-4 md:grid-cols-4">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Cari Barang
                    </label>

                    <input
                        type="text"
                        name="keyword"
                        value="{{ $keyword }}"
                        placeholder="Nama barang atau lokasi..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
                    />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Kategori
                    </label>

                    <select
                        name="category"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600"
                    >
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Tipe Laporan
                    </label>

                    <select
                        name="type"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600"
                    >
                        <option value="Semua" @selected($type === 'Semua')>Semua Tipe</option>
                        <option value="Hilang" @selected($type === 'Hilang')>Barang Hilang</option>
                        <option value="Ditemukan" @selected($type === 'Ditemukan')>Barang Ditemukan</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-emerald-700 px-6 py-3 font-bold text-white transition hover:bg-emerald-800"
                    >
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

        <div class="mt-10 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">
                    Daftar Barang
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan {{ $items->count() }} barang
                </p>
            </div>

            <a
                href="{{ route('katalog') }}"
                class="text-sm font-bold text-emerald-700 hover:text-emerald-900"
            >
                Reset Filter
            </a>
        </div>

        @if ($items->count() > 0)
            <div class="mt-7 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    @include('components.item-card', ['item' => $item])
                @endforeach
            </div>
        @else
            <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white py-20 text-center">
                <div class="text-5xl">🔎</div>
                <h3 class="mt-5 text-xl font-bold text-slate-800">
                    Barang Tidak Ditemukan
                </h3>
                <p class="mt-2 text-sm text-slate-500">
                    Coba gunakan kata kunci atau filter yang berbeda.
                </p>
            </div>
        @endif
    </section>
</div>
@endsection
