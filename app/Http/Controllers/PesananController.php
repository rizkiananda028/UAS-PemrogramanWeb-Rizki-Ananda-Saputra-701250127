<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('detailPesanans')->latest()->get();

        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $menus = Menu::where('stok', '>', 0)->orderBy('nama')->get();

        return view('pesanan.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_meja' => 'nullable|string|max:10',
            'menu_id' => 'required|array|min:1',
            'menu_id.*' => 'required|exists:menus,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1|max:100',
        ]);

        DB::transaction(function () use ($validated) {
            $total = 0;
            $items = [];

            foreach ($validated['menu_id'] as $index => $menuId) {
                $menu = Menu::whereKey($menuId)->lockForUpdate()->firstOrFail();
                $jumlah = (int) $validated['jumlah'][$index];

                if ($menu->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok {$menu->nama} tidak mencukupi. Stok tersedia: {$menu->stok}.",
                    ]);
                }

                $subtotal = $menu->harga * $jumlah;
                $total += $subtotal;

                $items[] = [
                    'menu_id' => $menu->id,
                    'nama_menu' => $menu->nama,
                    'harga' => $menu->harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];

                $menu->decrement('stok', $jumlah);
            }

            $pesanan = Pesanan::create([
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'no_meja' => $validated['no_meja'] ?? null,
                'total' => $total,
                'status' => 'Menunggu',
            ]);

            foreach ($items as $item) {
                $pesanan->detailPesanans()->create($item);
            }
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat.');
    }
}
