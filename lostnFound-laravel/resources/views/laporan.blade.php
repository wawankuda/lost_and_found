@extends('layouts.app')

@section('title', 'Buat Laporan - LostnFound')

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
                    FORMULIR LAPORAN
                </span>

                <h1 class="mt-5 text-3xl font-extrabold text-slate-900">
                    Laporkan Barang
                </h1>

                <p class="mt-3 text-sm leading-7 text-slate-500">
                    Isi informasi barang dengan lengkap agar pengguna lain dapat
                    membantu menemukan atau mengembalikan barang tersebut.
                </p>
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

            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="mt-9 space-y-6">
                @csrf

                <div>
                    <label class="mb-3 block text-sm font-bold text-slate-700">
                        Tipe Laporan
                    </label>

                    <input type="hidden" name="type" id="laporan-type" value="{{ old('type', 'Hilang') }}">

                    <div class="grid grid-cols-2 gap-4">
                        @foreach (['Hilang' => '🔍', 'Ditemukan' => '📦'] as $option => $icon)
                            <button
                                type="button"
                                data-type="{{ $option }}"
                                onclick="selectType('{{ $option }}')"
                                class="type-btn rounded-xl border p-4 font-bold transition {{ old('type', 'Hilang') === $option ? 'border-emerald-700 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-500 hover:border-emerald-300' }}"
                            >
                                {{ $icon }} {{ $option }}
                            </button>
                        @endforeach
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
                        value="{{ old('name') }}"
                        placeholder="Contoh: Dompet kulit hitam"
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
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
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
                            value="{{ old('reported_date', date('Y-m-d')) }}"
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
                        value="{{ old('location') }}"
                        placeholder="Contoh: Gedung Kuliah A, lantai 2"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                    />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Foto Barang
                    </label>

                    <label class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center transition hover:border-emerald-500">
                        <span class="text-4xl">📷</span>
                        <span class="mt-3 text-sm font-bold text-slate-700">
                            Klik untuk mengunggah foto
                        </span>
                        <span class="mt-1 text-xs text-slate-400">
                            PNG, JPG, atau JPEG (Maks. 2MB)
                        </span>

                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            class="hidden"
                            onchange="previewImage(event)"
                        />
                    </label>

                    <img
                        id="image-preview"
                        src=""
                        alt="Preview barang"
                        class="mt-4 hidden h-48 w-full rounded-xl object-cover"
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
                        placeholder="Jelaskan ciri-ciri barang, kondisi, dan informasi lainnya..."
                        class="w-full resize-none rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                    >{{ old('description') }}</textarea>
                </div>

                <div class="rounded-xl bg-emerald-50 p-4 text-sm leading-6 text-emerald-800">
                    Laporan yang dikirim akan memiliki status awal <b>Aktif</b>.
                    Pastikan informasi yang diberikan benar dan dapat dihubungi.
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-emerald-700 py-4 font-bold text-white transition hover:bg-emerald-800"
                >
                    Kirim Laporan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function selectType(option) {
    document.getElementById('laporan-type').value = option;
    document.querySelectorAll('.type-btn').forEach((btn) => {
        if (btn.dataset.type === option) {
            btn.classList.add('border-emerald-700', 'bg-emerald-50', 'text-emerald-700');
            btn.classList.remove('border-slate-200', 'text-slate-500');
        } else {
            btn.classList.remove('border-emerald-700', 'bg-emerald-50', 'text-emerald-700');
            btn.classList.add('border-slate-200', 'text-slate-500');
        }
    });
}

function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('image-preview');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
}
</script>
@endsection
