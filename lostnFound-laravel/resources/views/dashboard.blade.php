@extends('layouts.app')

@section('title', 'Dashboard Pengguna - LostnFound')

@section('content')
<div class="min-h-screen bg-slate-50">
    <section class="bg-emerald-800 px-6 py-12 text-white">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-6 md:flex-row md:items-center">
            <div>
                <p class="text-sm font-semibold text-emerald-200">
                    {{ auth()->user()->isAdmin() ? 'DASHBOARD ADMIN' : 'DASHBOARD PENGGUNA' }}
                </p>
                <h1 class="mt-3 text-3xl font-extrabold md:text-4xl">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋
                </h1>
                <p class="mt-2 text-sm text-emerald-100">
                    {{ auth()->user()->isAdmin() ? 'Kelola seluruh laporan barang di kampus.' : 'Kelola laporan barangmu melalui halaman ini.' }}
                </p>
            </div>

            <a
                href="{{ route('laporan.create') }}"
                class="rounded-xl bg-white px-6 py-3 font-bold text-emerald-800 transition hover:bg-emerald-50"
            >
                + Buat Laporan
            </a>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-6 py-10">
        <div class="grid gap-5 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <p class="text-sm font-semibold text-slate-500">
                    Total Laporan
                </p>
                <h2 class="mt-3 text-4xl font-extrabold text-slate-900">
                    {{ $myItems->count() }}
                </h2>
                <p class="mt-2 text-xs text-slate-400">
                    Seluruh laporan kamu
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <p class="text-sm font-semibold text-slate-500">
                    Laporan Aktif
                </p>
                <h2 class="mt-3 text-4xl font-extrabold text-emerald-700">
                    {{ $activeCount }}
                </h2>
                <p class="mt-2 text-xs text-slate-400">
                    Masih dalam pencarian
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <p class="text-sm font-semibold text-slate-500">
                    Laporan Selesai
                </p>
                <h2 class="mt-3 text-4xl font-extrabold text-blue-700">
                    {{ $completedCount }}
                </h2>
                <p class="mt-2 text-xs text-slate-400">
                    Sudah ditangani
                </p>
            </div>
        </div>

        <div class="mt-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">
                    Laporan Saya
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Daftar laporan yang pernah kamu buat.
                </p>
            </div>

            <a
                href="{{ route('riwayat') }}"
                class="text-sm font-bold text-emerald-700"
            >
                Lihat Riwayat →
            </a>
        </div>

        <div class="mt-6 space-y-4">
            @forelse ($myItems as $item)
                <div class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-5 md:flex-row md:items-center">
                    <img
                        src="{{ $item->image_url }}"
                        alt="{{ $item->name }}"
                        class="h-36 w-full rounded-xl object-cover md:w-40"
                    />

                    <div class="flex-1">
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                {{ $item->type }}
                            </span>

                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $item->status === 'Aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ $item->status }}
                            </span>
                        </div>

                        <h3 class="mt-3 text-lg font-bold text-slate-900">
                            {{ $item->name }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            📍 {{ $item->location }} · {{ $item->formatted_date }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('detail', $item) }}"
                            class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50"
                        >
                            Detail
                        </a>

                        @can('update', $item)
                            <a
                                href="{{ route('laporan.edit', $item) }}"
                                class="rounded-xl border border-emerald-200 px-4 py-3 text-sm font-bold text-emerald-700 hover:bg-emerald-50"
                            >
                                Edit
                            </a>
                        @endcan

                        @if ($item->status === 'Aktif')
                            @can('complete', $item)
                                <form action="{{ route('laporan.complete', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-800"
                                    >
                                        Tandai Selesai
                                    </button>
                                </form>
                            @endcan
                        @endif

                        @can('delete', $item)
                            <form action="{{ route('laporan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-xl border border-red-200 px-4 py-3 text-sm font-bold text-red-600 hover:bg-red-50"
                                >
                                    Hapus
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center">
                    <p class="text-slate-500">Belum ada laporan yang dibuat.</p>
                    <a
                        href="{{ route('laporan.create') }}"
                        class="mt-4 inline-block rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"
                    >
                        + Buat Laporan Pertama
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
