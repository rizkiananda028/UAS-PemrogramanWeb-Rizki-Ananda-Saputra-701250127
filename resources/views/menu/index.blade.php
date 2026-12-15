@extends('layouts.app')
@section('title', 'Menu - Sederhana Kito')
@section('content')
<section class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">Selamat Datang di <span>Sederhana Kito</span></h1>
        <p class="lead">Nikmati hidangan lezat dengan harga bersahabat.</p>
        <a href="{{ route('pesanan.create') }}" class="btn btn-warning px-4">Buat Pesanan</a>
    </div>
</section>
<section class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div><h2 class="section-title mb-1">Daftar Menu</h2><p class="text-muted mb-0">Menu makanan dan minuman kami.</p></div>
        <a href="{{ route('menu.create') }}" class="btn btn-kito">+ Tambah Menu</a>
    </div>
    <div class="row g-4">
        @forelse($menus as $menu)
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm h-100 overflow-hidden">
                @php
    $daftarFoto = [
        'ayam geprek' => 'ayam geprek.jpg',
        'ayam panggang' => 'ayam panggang.jpg',
        'ayam penyet' => 'ayam penyet.jpg',
        'dendeng batokok' => 'dendeng batokok.jpg',
        'es teh' => 'es teh.jpg',
        'jus mangga' => 'jus mangga.jpg',
        'lele terbang' => 'lele terbang.jpg',
        'rendang daging' => 'rendang daging.jpg',
    ];

    $nama = strtolower(trim($menu->nama));
    $foto = $daftarFoto[$nama] ?? null;
@endphp

@if($foto)
    <img src="{{ asset('gambar/' . $foto) }}"
         class="food-photo"
         alt="{{ $menu->nama }}">
@else
    <div class="food-icon">🍽️</div>
@endif
                <div class="card-body p-4">
                    <span class="badge text-bg-warning mb-2">{{ $menu->kategori }}</span>
                    <h5 class="fw-bold">{{ $menu->nama }}</h5>
                    <p class="text-muted">{{ $menu->deskripsi ?: 'Menu pilihan Sederhana Kito.' }}</p>
                    <div class="price fs-5">Rp{{ number_format($menu->harga, 0, ',', '.') }}</div>
                    <small class="text-muted">Stok: {{ $menu->stok }}</small>
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('menu.edit', $menu) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                        <form action="{{ route('menu.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12"><div class="alert alert-info">Belum ada menu. Klik Tambah Menu untuk memasukkan menu pertama.</div></div>
        @endforelse
    </div>
</section>
@endsection
