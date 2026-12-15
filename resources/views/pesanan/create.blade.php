@extends('layouts.app')
@section('title', 'Buat Pesanan')
@section('content')
<div class="container py-5" style="max-width:850px">
    <h2 class="fw-bold mb-2">Buat Pesanan</h2>
    <p class="text-muted">Masukkan data pelanggan, lalu pilih menu dan jumlahnya.</p>
    @if($menus->isEmpty())
        <div class="alert alert-warning">Belum ada menu dengan stok tersedia. Tambahkan menu dan stok terlebih dahulu.</div>
        <a href="{{ route('menu.create') }}" class="btn btn-kito">Tambah Menu</a>
    @else
    <form action="{{ route('pesanan.store') }}" method="POST" class="card shadow-sm">
        @csrf
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nomor Meja</label>
                    <input name="no_meja" class="form-control" value="{{ old('no_meja') }}" placeholder="Contoh: 05">
                </div>
            </div>
            <hr>
            <h5 class="fw-bold">Pilihan Menu</h5>
            @foreach($menus as $index => $menu)
            <div class="row align-items-center border rounded p-3 mb-2">
                <div class="col-md-7">
                    <strong>{{ $menu->nama }}</strong><br>
                    <small class="text-muted">{{ $menu->kategori }} · Rp{{ number_format($menu->harga,0,',','.') }} · Stok {{ $menu->stok }}</small>
                </div>
                <div class="col-md-3 col-7 mt-2 mt-md-0">
                    <input type="hidden" name="menu_id[]" value="{{ $menu->id }}">
                    <label class="form-label small">Jumlah</label>
                    <input type="number" name="jumlah[]" min="0" max="{{ $menu->stok }}" value="0" class="form-control">
                </div>
            </div>
            @endforeach
            <button class="btn btn-kito mt-3">Simpan Pesanan</button>
            <a href="{{ route('pesanan.index') }}" class="btn btn-light mt-3">Kembali</a>
        </div>
    </form>
    @endif
</div>
@endsection
