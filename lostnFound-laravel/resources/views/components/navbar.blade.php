<nav class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-lg font-bold text-white">
                L
            </div>

            <span class="text-xl font-extrabold tracking-tight text-slate-900">
                Lost<span class="text-emerald-700">n</span>Found
            </span>
        </a>

        <div class="hidden items-center gap-2 md:flex">
            <a
                href="{{ route('home') }}"
                class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-emerald-700' }}"
            >
                Beranda
            </a>
            <a
                href="{{ route('katalog') }}"
                class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('katalog', 'detail') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-emerald-700' }}"
            >
                Katalog
            </a>
            <a
                href="{{ route('tentang') }}"
                class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('tentang') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-emerald-700' }}"
            >
                Tentang
            </a>
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('dashboard', 'laporan.*', 'riwayat') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50 hover:text-emerald-700' }}"
                >
                    Dashboard
                </a>
            @endauth
        </div>

        <div class="flex items-center gap-3">
            @auth
                <a
                    href="{{ route('profil') }}"
                    class="hidden rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:block"
                >
                    {{ auth()->user()->name }}
                </a>

                <a
                    href="{{ route('laporan.create') }}"
                    class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800"
                >
                    + Lapor
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="hidden rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:block"
                >
                    Masuk
                </a>

                <a
                    href="{{ route('register') }}"
                    class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800"
                >
                    Daftar
                </a>
            @endauth
        </div>
    </div>
</nav>
