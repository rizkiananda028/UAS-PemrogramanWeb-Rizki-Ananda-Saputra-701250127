@extends('layouts.app')
@section('title', 'Pembayaran dan Status')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-1">Pembayaran & Status Pesanan</h2>
    <p class="text-muted mb-4">Perbarui status pesanan sesuai proses rumah makan.</p>
    <div class="row g-3">
    @forelse($pesanans as $pesanan)
        <div class="col-lg-6">
            <div class="card shadow-sm h-100"><div class="card-body p-4">
                <div class="d-flex justify-content-between">
                    <h5 class="fw-bold">Pesanan #{{ $pesanan->id }}</h5>
                    <span class="badge text-bg-secondary">{{ $pesanan->status }}</span>
                </div>
                <p class="mb-1">Pelanggan: {{ $pesanan->nama_pelanggan }}</p>
                <p class="mb-1">Meja: {{ $pesanan->no_meja ?: '-' }}</p>
                @foreach($pesanan->detailPesanans as $detail)
                    <div class="small text-muted">{{ $detail->nama_menu }} × {{ $detail->jumlah }} — Rp{{ number_format($detail->subtotal,0,',','.') }}</div>
                @endforeach
                <hr>
                <div class="price mb-3">Total: Rp{{ number_format($pesanan->total,0,',','.') }}</div>
                <form action="{{ route('pembayaran.status', $pesanan) }}" method="POST" class="d-flex gap-2">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select">
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Batal">Batal</option>
                    </select>
                    <button class="btn btn-kito">Perbarui</button>
                </form>
            </div></div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada pesanan untuk diproses.</div></div>
    @endforelse
    </div>
</div>
@endsection
