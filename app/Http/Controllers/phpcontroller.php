<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = [
            [
                'nama' => 'Nasi Goreng Spesial',
                'harga' => 18000,
                'kategori' => 'Makanan',
                'gambar' => '🍛',
                'deskripsi' => 'Nasi goreng dengan bumbu khas rumah makan.'
            ],
            [
                'nama' => 'Ayam Penyet',
                'harga' => 20000,
                'kategori' => 'Makanan',
                'gambar' => '🍗',
                'deskripsi' => 'Ayam goreng dengan sambal penyet.'
            ],
            [
                'nama' => 'Mie Goreng',
                'harga' => 15000,
                'kategori' => 'Makanan',
                'gambar' => '🍜',
                'deskripsi' => 'Mie goreng dengan bumbu pilihan.'
            ],
            [
                'nama' => 'Soto Ayam',
                'harga' => 17000,
                'kategori' => 'Makanan',
                'gambar' => '🍲',
                'deskripsi' => 'Soto ayam hangat dan nikmat.'
            ],
            [
                'nama' => 'Es Teh Manis',
                'harga' => 5000,
                'kategori' => 'Minuman',
                'gambar' => '🥤',
                'deskripsi' => 'Es teh manis segar.'
            ],
            [
                'nama' => 'Jus Jeruk',
                'harga' => 10000,
                'kategori' => 'Minuman',
                'gambar' => '🍹',
                'deskripsi' => 'Jus jeruk segar pilihan.'
            ],
        ];

        return view('menu.index', compact('menus'));
    }
}