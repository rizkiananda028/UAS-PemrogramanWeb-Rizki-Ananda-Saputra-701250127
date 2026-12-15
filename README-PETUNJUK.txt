PROJECT: RUMAH MAKAN SEDERHANA KITO
Paket ini berisi file tambahan untuk project Laravel yang sudah kamu buat.
Paket TIDAK menyertakan folder vendor, node_modules, atau seluruh Laravel.

CARA MEMASANG:
1. Ekstrak ZIP ini.
2. Buka folder hasil ekstrak. Di dalamnya ada folder app, database, resources, routes.
3. Salin folder-folder tersebut ke folder project Laravel kamu:
   C:\xampp\htdocs\pemesanan_makanan
4. Jika Windows bertanya apakah file akan digabung/ditimpa, pilih gabungkan.
   File routes/web.php akan diganti dengan route aplikasi Sederhana Kito.
5. Buka file .env di project Laravel. Atur bagian database seperti ini:

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=foodorder
   DB_USERNAME=root
   DB_PASSWORD=

   Catatan: sesuaikan username/password jika MySQL kamu berbeda.

6. Buka XAMPP, lalu nyalakan MySQL.
7. Buat database bernama foodorder di phpMyAdmin, atau biarkan Laravel membuat tabel
   setelah database kosong foodorder dibuat.
8. Buka terminal VS Code pada folder project pemesanan_makanan, lalu jalankan:

   php artisan optimize:clear
   php artisan migrate
   php artisan serve

9. Buka browser: http://127.0.0.1:8000

FITUR:
- Beranda dan daftar menu.
- Tambah, edit, dan hapus menu.
- Membuat pesanan dengan beberapa item.
- Menghitung total otomatis di server.
- Mengurangi stok saat pesanan dibuat.
- Daftar pesanan.
- Mengubah status pesanan melalui halaman pembayaran.

PENTING:
- Ini paket source code untuk tugas/praktik, belum dilengkapi login dan keamanan admin.
- Data menu awal dimasukkan melalui halaman Menu > Tambah Menu.
- Jika kamu sudah punya isi routes/web.php yang ingin disimpan, buat salinan terlebih dahulu.
- Jangan menjalankan php artisan migrate:fresh karena perintah itu menghapus seluruh tabel.
- Gunakan php artisan migrate biasa.
