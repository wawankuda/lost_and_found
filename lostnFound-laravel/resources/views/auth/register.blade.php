@extends('layouts.app')

@section('title', 'Daftar Akun - LostnFound')

@section('content')
<div class="flex min-h-[85vh] items-center justify-center bg-slate-50 px-6 py-12">
    <div class="w-full max-w-2xl rounded-3xl border border-slate-100 bg-white p-8 shadow-xl md:p-12">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-emerald-700">
            ← Kembali ke Beranda
        </a>

        <div class="mt-7">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-3xl">
                👋
            </div>

            <h1 class="mt-5 text-3xl font-extrabold text-slate-900">
                Buat Akun Baru
            </h1>

            <p class="mt-3 text-sm leading-6 text-slate-500">
                Daftarkan akunmu untuk mulai melaporkan barang hilang atau
                barang yang ditemukan.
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

        <form action="{{ route('register.store') }}" method="POST" class="mt-8 grid gap-5 md:grid-cols-2">
            @csrf

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Nama Lengkap
                </label>
                <input
                    required
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                />
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    NIM / Identitas
                </label>
                <input
                    required
                    type="text"
                    name="identity"
                    value="{{ old('identity') }}"
                    placeholder="Masukkan NIM"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                />
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Nomor WhatsApp
                </label>
                <input
                    required
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="08xxxxxxxxxx"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                />
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Kata Sandi
                </label>
                <input
                    required
                    type="password"
                    name="password"
                    minlength="8"
                    placeholder="Minimal 8 karakter"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                />
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Konfirmasi Kata Sandi
                </label>
                <input
                    required
                    type="password"
                    name="password_confirmation"
                    minlength="8"
                    placeholder="Ulangi kata sandi"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                />
            </div>

            <div class="md:col-span-2">
                <button
                    type="submit"
                    class="w-full rounded-xl bg-emerald-700 py-4 font-bold text-white transition hover:bg-emerald-800"
                >
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <p class="mt-7 text-center text-sm text-slate-500">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold text-emerald-700">
                Masuk
            </a>
        </p>
    </div>
</div>
@endsection
