@extends('layouts.app')

@section('title', $item->name . ' - LostnFound')

@section('content')
<div class="min-h-screen bg-slate-50 px-6 py-12">
    <div class="mx-auto max-w-6xl">
        <a
            href="{{ route('katalog') }}"
            class="font-semibold text-emerald-700 hover:text-emerald-900"
        >
            ← Kembali ke Katalog
        </a>

        <div class="mt-7 grid gap-10 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:grid-cols-2 md:p-9">
            <div>
                <img
                    src="{{ $item->image_url }}"
                    alt="{{ $item->name }}"
                    class="h-[350px] w-full rounded-2xl object-cover"
                />

                <div class="mt-4 flex gap-2">
                    <span class="rounded-full bg-emerald-100 px-4 py-2 text-sm font-bold text-emerald-700">
                        {{ $item->type }}
                    </span>

                    <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-bold text-slate-600">
                        {{ $item->status }}
                    </span>
                </div>
            </div>

            <div>
                <p class="text-sm font-bold text-emerald-700">
                    {{ $item->category }}
                </p>

                <h1 class="mt-3 text-3xl font-extrabold text-slate-900">
                    {{ $item->name }}
                </h1>

                <div class="mt-7 space-y-4 border-y border-slate-100 py-6">
                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Lokasi
                        </p>
                        <p class="mt-1 font-semibold text-slate-800">
                            📍 {{ $item->location }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Tanggal Laporan
                        </p>
                        <p class="mt-1 font-semibold text-slate-800">
                            📅 {{ $item->formatted_date }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Pelapor
                        </p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $item->reporter }}
                        </p>
                    </div>
                </div>

                <h2 class="mt-6 font-bold text-slate-900">
                    Deskripsi Barang
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    {{ $item->description }}
                </p>

                <a
                    href="{{ $item->whatsapp_url }}"
                    target="_blank"
                    rel="noreferrer"
                    class="mt-8 block rounded-xl bg-emerald-700 px-6 py-4 text-center font-bold text-white transition hover:bg-emerald-800"
                >
                    Hubungi Pelapor via WhatsApp
                </a>

                @if (auth()->check() && (auth()->user()->can('update', $item) || auth()->user()->can('delete', $item)))
                    <div class="mt-4 flex flex-wrap gap-3">
                        @can('update', $item)
                            <a
                                href="{{ route('laporan.edit', $item) }}"
                                class="flex-1 rounded-xl border border-emerald-200 px-4 py-3 text-center text-sm font-bold text-emerald-700 hover:bg-emerald-50"
                            >
                                Edit Laporan
                            </a>
                        @endcan

                        @can('delete', $item)
                            <form action="{{ route('laporan.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="w-full rounded-xl border border-red-200 px-4 py-3 text-sm font-bold text-red-600 hover:bg-red-50"
                                >
                                    Hapus Laporan
                                </button>
                            </form>
                        @endcan
                    </div>
                @endif

                <p class="mt-3 text-center text-xs text-slate-400">
                    Pastikan kamu melakukan konfirmasi kepemilikan barang dengan
                    pelapor.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
