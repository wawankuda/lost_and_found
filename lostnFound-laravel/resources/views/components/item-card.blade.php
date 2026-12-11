<div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-xl">
    <div class="relative h-52 overflow-hidden bg-slate-100">
        <img
            src="{{ $item->image_url }}"
            alt="{{ $item->name }}"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
        />

        <span
            class="absolute left-4 top-4 rounded-full px-3 py-1.5 text-xs font-bold {{ $item->type === 'Hilang' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}"
        >
            {{ $item->type }}
        </span>

        <span
            class="absolute right-4 top-4 rounded-full px-3 py-1.5 text-xs font-bold {{ $item->status === 'Aktif' ? 'bg-white text-emerald-700' : 'bg-slate-800 text-white' }}"
        >
            {{ $item->status }}
        </span>
    </div>

    <div class="p-5">
        <p class="text-xs font-semibold text-emerald-700">
            {{ $item->category }}
        </p>

        <h3 class="mt-2 text-lg font-bold text-slate-900">
            {{ $item->name }}
        </h3>

        <div class="mt-4 space-y-2 text-sm text-slate-500">
            <p>📍 {{ $item->location }}</p>
            <p>📅 {{ $item->formatted_date }}</p>
        </div>

        <a
            href="{{ route('detail', $item) }}"
            class="mt-5 block rounded-xl border border-emerald-700 py-3 text-center text-sm font-bold text-emerald-700 transition hover:bg-emerald-700 hover:text-white"
        >
            Lihat Detail
        </a>
    </div>
</div>
