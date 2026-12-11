@extends('layouts.app')

@section('title', 'Riwayat Laporan - LostnFound')

@section('content')
<div class="min-h-screen bg-slate-50 px-6 py-12">
    <div class="mx-auto max-w-7xl">
        <a
            href="{{ route('dashboard') }}"
            class="text-sm font-semibold text-emerald-700"
        >
            ← Kembali ke Dashboard
        </a>

        <div class="mt-7">
            <h1 class="text-3xl font-extrabold text-slate-900">
                Riwayat Laporan
            </h1>
            <p class="mt-3 text-slate-500">
                Lihat seluruh laporan barang dan status penanganannya.
            </p>
        </div>

        <div class="mt-9 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-5">Barang</th>
                            <th class="px-6 py-5">Tipe</th>
                            <th class="px-6 py-5">Lokasi</th>
                            <th class="px-6 py-5">Tanggal</th>
                            <th class="px-6 py-5">Status</th>
                            <th class="px-6 py-5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($items as $item)
                            <tr class="text-sm">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <img
                                            src="{{ $item->image_url }}"
                                            alt="{{ $item->name }}"
                                            class="h-12 w-12 rounded-xl object-cover"
                                        />

                                        <span class="font-bold text-slate-800">
                                            {{ $item->name }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-5 text-slate-600">
                                    {{ $item->type }}
                                </td>

                                <td class="px-6 py-5 text-slate-600">
                                    {{ $item->location }}
                                </td>

                                <td class="px-6 py-5 text-slate-600">
                                    {{ $item->formatted_date }}
                                </td>

                                <td class="px-6 py-5">
                                    <span class="rounded-full px-3 py-2 text-xs font-bold {{ $item->status === 'Aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>

                                <td class="px-6 py-5">
                                    <a
                                        href="{{ route('detail', $item) }}"
                                        class="font-bold text-emerald-700 hover:underline"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                    Belum ada riwayat laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
