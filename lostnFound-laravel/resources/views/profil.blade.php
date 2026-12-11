@extends('layouts.app')

@section('title', 'Profil Pengguna - LostnFound')

@section('content')
<div class="min-h-screen bg-slate-50 px-6 py-12">
    <div class="mx-auto max-w-4xl">
        <a
            href="{{ route('dashboard') }}"
            class="text-sm font-semibold text-emerald-700"
        >
            ← Kembali ke Dashboard
        </a>

        <div class="mt-7 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm md:p-10">
            <div class="flex flex-col items-center gap-5 border-b border-slate-100 pb-8 sm:flex-row">
                <div class="flex h-24 w-24 items-center justify-center rounded-full bg-emerald-100 text-4xl font-extrabold text-emerald-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="text-center sm:text-left">
                    <h1 class="text-2xl font-extrabold text-slate-900">
                        Profil Pengguna
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Kelola informasi akun LostnFound kamu.
                    </p>
                    <span class="mt-3 inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                        Pengguna Terdaftar
                    </span>
                </div>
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

            <form action="{{ route('profil.update') }}" method="POST" class="mt-8 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nama Lengkap
                    </label>

                    <input
                        required
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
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
                        value="{{ old('identity', $user->identity) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                    />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nomor WhatsApp
                    </label>

                    <input
                        required
                        type="text"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-emerald-600"
                    />
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button
                        type="submit"
                        class="flex-1 rounded-xl bg-emerald-700 py-4 font-bold text-white transition hover:bg-emerald-800"
                    >
                        Simpan Perubahan
                    </button>

                    <button
                        type="reset"
                        class="rounded-xl border border-slate-200 px-6 py-4 font-bold text-slate-600 hover:bg-slate-50"
                    >
                        Reset
                    </button>
                </div>
            </form>

            <div class="mt-10 border-t border-slate-100 pt-7">
                <h2 class="font-bold text-slate-900">Pengaturan Akun</h2>

                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-xl border border-red-200 px-5 py-3 text-sm font-bold text-red-600 hover:bg-red-50"
                    >
                        Keluar dari Akun
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
