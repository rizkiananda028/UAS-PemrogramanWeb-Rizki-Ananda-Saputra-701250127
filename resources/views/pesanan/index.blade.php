@extends('layouts.app')
@section('title', 'Daftar Pesanan')
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div><h2 class="fw-bold mb-1">Daftar Pesanan</h2><p class="text-muted mb-0">Semua pesanan pelanggan.</p></div>
        <a href="{{ route('pesanan.create') }}" class="btn btn-kito">+ Buat Pesanan</a>
    </div>
    <div class="card shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Kode</th><th>Pelanggan</th><th>Meja</th><th>Detail</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($pesanans as $pesanan)
                <tr>
                    <td>#{{ $pesanan->id }}</td>
                    <td>{{ $pesanan->nama_pelanggan }}</td>
                    <td>{{ $pesanan->no_meja ?: '-' }}</td>
                    <td>
                        @foreach($pesanan->detailPesanans as $detail)
                            <div>{{ $detail->nama_menu }} × {{ $detail->jumlah }}</div>
                        @endforeach
                    </td>
                    <td class="fw-bold">Rp{{ number_format($pesanan->total,0,',','.') }}</td>
                    <td><span class="badge text-bg-{{ $pesanan->status === 'Selesai' ? 'success' : ($pesanan->status === 'Batal' ? 'danger' : 'warning') }}">{{ $pesanan->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
</div>
@endsection
