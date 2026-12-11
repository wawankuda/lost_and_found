@extends('layouts.app')

@section('title', 'Edit Laporan - LostnFound')

@section('content')
<div class="min-h-screen bg-slate-50 px-6 py-12">
    <div class="mx-auto max-w-3xl">
        <a
            href="{{ route('dashboard') }}"
            class="text-sm font-semibold text-emerald-700"
        >
            ← Kembali ke Dashboard
        </a>

        <div class="mt-7 rounded-3xl border border-slate-200 bg-white p-7 shadow-sm md:p-10">
            <div>
                <span class="rounded-full bg-emerald-100 px-4 py-2 text-xs font-bold text-emerald-700">
                    EDIT LAPORAN
                </span>

                <h1 class="mt-5 text-3xl font-extrabold text-slate-900">
                    Perbarui Data Barang
                </h1>
            </div>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('laporan.update', $item) }}" method="POST" enctype="multipart/form-data" class="mt-9 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Tipe Laporan
                        </label>
                        <select
                            required
                            name="type"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600"
                        >
                            <option value="Hilang" @selected(old('type', $item->type) === 'Hilang')>Hilang</option>
                            <option value="Ditemukan" @selected(old('type', $item->type) === 'Ditemukan')>Ditemukan</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Status
                        </label>
                        <select
                            required
                            name="status"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600"
                        >
                            <option value="Aktif" @selected(old('status', $item->status) === 'Aktif')>Aktif</option>
                            <option value="Selesai" @selected(old('status', $item->status) === 'Selesai')>Selesai</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nama Barang
                    </label>
                    <input
                        required
                        type="text"
                        name="name"
                        value="{{ old('name', $item->name) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                    />
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Kategori
                        </label>
                        <select
                            required
                            name="category"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-emerald-600"
                        >
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category', $item->category) === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Tanggal Kejadian
                        </label>
                        <input
                            required
                            type="date"
                            name="reported_date"
                            value="{{ old('reported_date', $item->reported_date?->format('Y-m-d')) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                        />
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Lokasi
                    </label>
                    <input
                        required
                        type="text"
                        name="location"
                        value="{{ old('location', $item->location) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                    />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Ganti Foto Barang (Opsional)
                    </label>

                    <img
                        src="{{ $item->image_url }}"
                        alt="{{ $item->name }}"
                        class="mb-4 h-48 w-full rounded-xl object-cover"
                    />

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm"
                    />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Deskripsi Barang
                    </label>
                    <textarea
                        required
                        name="description"
                        rows="5"
                        class="w-full resize-none rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                    >{{ old('description', $item->description) }}</textarea>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-emerald-700 py-4 font-bold text-white transition hover:bg-emerald-800"
                >
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
