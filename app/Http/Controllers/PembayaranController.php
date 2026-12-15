<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('detailPesanans')->latest()->get();

        return view('pembayaran.index', compact('pesanans'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status' => 'required|in:Diproses,Selesai,Batal',
        ]);

        DB::transaction(function () use ($request, $pesanan) {
            $statusBaru = $request->status;

            // Contoh switch-case untuk menentukan proses berdasarkan status.
            switch ($statusBaru) {
                case 'Diproses':
                    if ($pesanan->status !== 'Menunggu') {
                        throw ValidationException::withMessages([
                            'status' => 'Pesanan hanya bisa diproses jika masih Menunggu.',
                        ]);
                    }
                    break;

                case 'Selesai':
                    if ($pesanan->status !== 'Diproses') {
                        throw ValidationException::withMessages([
                            'status' => 'Pesanan harus berstatus Diproses sebelum Selesai.',
                        ]);
                    }
                    break;

                case 'Batal':
                    if (in_array($pesanan->status, ['Selesai', 'Batal'])) {
                        throw ValidationException::withMessages([
                            'status' => 'Pesanan yang sudah selesai atau batal tidak bisa dibatalkan lagi.',
                        ]);
                    }

                    // Stok dikembalikan jika pesanan dibatalkan.
                    foreach ($pesanan->detailPesanans as $detail) {
                        if ($detail->menu) {
                            $detail->menu->increment('stok', $detail->jumlah);
                        }
                    }
                    break;
            }

            $pesanan->update(['status' => $statusBaru]);
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
