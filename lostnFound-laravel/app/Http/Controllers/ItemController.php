<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function katalog(Request $request)
    {
        $keyword = trim((string) $request->query('keyword', ''));
        $category = (string) $request->query('category', 'Semua Kategori');
        $type = (string) $request->query('type', 'Semua');

        $query = Item::query()->latest('reported_date')->latest('id');

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('location', 'like', "%{$keyword}%");
            });
        }

        if ($category !== '' && $category !== 'Semua Kategori') {
            $query->where('category', $category);
        }

        if ($type !== '' && $type !== 'Semua') {
            $query->where('type', $type);
        }

        $items = $query->get();
        $categories = array_merge(['Semua Kategori'], Item::CATEGORIES);

        return view('katalog', compact('items', 'categories', 'keyword', 'category', 'type'));
    }

    public function detail(Request $request, ?Item $item = null)
    {
        if (! $item) {
            $id = (int) $request->query('id', 1);
            $item = Item::find($id) ?? Item::firstOrFail();
        }

        return view('detail', compact('item'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        $myItems = ($user->isAdmin() ? Item::query() : $user->items())
            ->latest('reported_date')
            ->latest('id')
            ->get();

        $activeCount = $myItems->where('status', 'Aktif')->count();
        $completedCount = $myItems->where('status', 'Selesai')->count();

        return view('dashboard', compact('myItems', 'activeCount', 'completedCount'));
    }

    public function create()
    {
        $categories = Item::CATEGORIES;

        return view('laporan', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:Hilang,Ditemukan'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'reported_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
        }

        $user = Auth::user();

        Item::create([
            'user_id' => $user->id,
            'type' => $validated['type'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'reported_date' => $validated['reported_date'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'status' => 'Aktif',
            'image' => $imagePath,
            'reporter' => $user->name,
            'whatsapp' => $user->phone,
        ]);

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil dikirim dan berstatus Aktif.');
    }

    public function edit(Item $item)
    {
        $this->authorize('update', $item);
        $categories = Item::CATEGORIES;

        return view('laporan-edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $this->authorize('update', $item);

        $validated = $request->validate([
            'type' => ['required', 'in:Hilang,Ditemukan'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'reported_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:Aktif,Selesai'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $item->image;
        if ($request->hasFile('image')) {
            if ($item->image && ! str_starts_with($item->image, 'http')) {
                Storage::disk('public')->delete($item->image);
            }
            $imagePath = $request->file('image')->store('items', 'public');
        }

        $item->update([
            'type' => $validated['type'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'reported_date' => $validated['reported_date'],
            'location' => $validated['location'],
            'status' => $validated['status'],
            'description' => $validated['description'],
            'image' => $imagePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function complete(Item $item)
    {
        $this->authorize('complete', $item);

        $item->update(['status' => 'Selesai']);

        return redirect()->back()->with('success', 'Laporan berhasil ditandai sebagai Selesai.');
    }

    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        if ($item->image && ! str_starts_with($item->image, 'http')) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil dihapus.');
    }

    public function riwayat()
    {
        $user = Auth::user();
        $items = ($user->isAdmin() ? Item::query() : $user->items())
            ->latest('reported_date')
            ->latest('id')
            ->get();

        return view('riwayat', compact('items'));
    }
}
