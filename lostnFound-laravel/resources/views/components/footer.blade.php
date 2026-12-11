<footer class="border-t border-slate-100 bg-slate-50">
    <div class="mx-auto max-w-7xl px-6 py-10">
        <div class="flex flex-col justify-between gap-8 md:flex-row">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">
                    Lost<span class="text-emerald-700">n</span>Found
                </h2>

                <p class="mt-3 max-w-sm text-sm leading-6 text-slate-500">
                    Membantu civitas akademika menemukan kembali barang yang hilang
                    dan mengembalikan barang yang ditemukan.
                </p>
            </div>

            <div>
                <h3 class="font-bold text-slate-800">Navigasi</h3>

                <div class="mt-3 flex flex-col gap-2 text-sm text-slate-500">
                    <a href="{{ route('home') }}" class="hover:text-emerald-700">
                        Beranda
                    </a>
                    <a href="{{ route('katalog') }}" class="hover:text-emerald-700">
                        Katalog
                    </a>
                    <a href="{{ route('tentang') }}" class="hover:text-emerald-700">
                        Tentang Kami
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 border-t border-slate-200 pt-6 text-center text-sm text-slate-500">
            © 2026 LostnFound. All rights reserved.
        </div>
    </div>
</footer>
