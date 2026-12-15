@extends('layouts.app')
@section('title', 'Edit Menu')
@section('content')
<div class="container py-5" style="max-width:760px">
    <h2 class="fw-bold mb-4">Edit Menu</h2>
    <div class="card shadow-sm"><div class="card-body p-4">
        <form action="{{ route('menu.update', $menu) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
    <label class="form-label">Nama Menu</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $menu->nama ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori" class="form-select" required>
        <option value="">Pilih kategori</option>
        <option value="Makanan" @selected(old('kategori', $menu->kategori ?? '') === 'Makanan')>Makanan</option>
        <option value="Minuman" @selected(old('kategori', $menu->kategori ?? '') === 'Minuman')>Minuman</option>
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" min="1" class="form-control" value="{{ old('harga', $menu->harga ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" min="0" class="form-control" value="{{ old('stok', $menu->stok ?? 0) }}" required>
    </div>
</div>

            <button class="btn btn-kito">Simpan Perubahan</button>
            <a href="{{ route('menu.index') }}" class="btn btn-light">Kembali</a>
        </form>
    </div></div>
</div>
@endsection
