<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->get();

        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|in:Makanan,Minuman',
            'deskripsi' => 'nullable|string|max:500',
            'harga' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
        ]);

        Menu::create($validated);

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|in:Makanan,Minuman',
            'deskripsi' => 'nullable|string|max:500',
            'harga' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
        ]);

        $menu->update($validated);

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->detailPesanans()->exists()) {
            return back()->with('error', 'Menu sudah pernah dipesan sehingga tidak bisa dihapus.');
        }

        $menu->delete();

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
