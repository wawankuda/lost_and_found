@extends('layouts.app')

@section('title', 'Masuk Akun - LostnFound')

@section('content')
<div class="flex min-h-[85vh] items-center justify-center bg-slate-50 px-6 py-12">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-xl md:grid-cols-2">
        <div class="hidden flex-col justify-center bg-emerald-800 p-12 text-white md:flex">
            <div class="text-5xl">🔎</div>

            <h1 class="mt-8 text-4xl font-extrabold leading-tight">
                Selamat Datang Kembali!
            </h1>

            <p class="mt-5 leading-8 text-emerald-100">
                Masuk ke akun LostnFound untuk mengelola laporan barang hilang
                maupun barang yang telah ditemukan.
            </p>

            <div class="mt-10 rounded-2xl bg-white/10 p-5">
                <p class="text-sm font-semibold">
                    "Setiap barang punya pemilik. Mari bantu menemukannya kembali."
                </p>
                <p class="mt-3 text-xs text-emerald-200">
                    Demo User: NIM <b>1304220001</b> · Sandi <b>password123</b><br>
                    Demo Admin: ID <b>admin01</b> · Sandi <b>password123</b>
                </p>
            </div>
        </div>

        <div class="p-8 md:p-12">
            <a href="{{ route('home') }}" class="text-sm font-semibold text-emerald-700">
                ← Kembali ke Beranda
            </a>

            <h2 class="mt-9 text-3xl font-extrabold text-slate-900">
                Masuk Akun
            </h2>

            <p class="mt-3 text-sm text-slate-500">
                Masukkan informasi akun untuk melanjutkan.
            </p>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        NIM / Identitas
                    </label>

                    <input
                        required
                        type="text"
                        name="identity"
                        value="{{ old('identity') }}"
                        placeholder="Masukkan NIM atau identitas"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
                    />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Kata Sandi
                    </label>

                    <div class="flex overflow-hidden rounded-xl border border-slate-200 focus-within:border-emerald-600">
                        <input
                            id="login-password"
                            required
                            type="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            class="w-full px-4 py-3 outline-none"
                        />

                        <button
                            type="button"
                            onclick="const i = document.getElementById('login-password'); const show = i.type === 'password'; i.type = show ? 'text' : 'password'; this.textContent = show ? 'Sembunyikan' : 'Lihat';"
                            class="px-4 text-sm font-semibold text-emerald-700"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-emerald-700 py-4 font-bold text-white transition hover:bg-emerald-800"
                >
                    Masuk
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-slate-500">
                Belum memiliki akun?
                <a
                    href="{{ route('register') }}"
                    class="font-bold text-emerald-700 hover:underline"
                >
                    Daftar Sekarang
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
