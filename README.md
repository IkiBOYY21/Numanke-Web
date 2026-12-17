# Numanke Web (`numanke.id`)

Website resmi **Numanke – Spesial Ayam Brongot** (Sekaran, Gunungpati, Semarang) yang terintegrasi dengan sistem pemesanan online berbasis WhatsApp, pencatatan pesanan ke database MySQL, pelacakan ongkos kirim berbasis GPS, serta panel **Dapur Admin** untuk pengelolaan restoran secara real-time.

---

## 1. Alur Penggunaan untuk Pelanggan

### A. Halaman Utama (`index.php`)
1. **Status Operasional Real-time:** Bar paling atas (tampil di desktop & mobile), kartu lokasi, dan footer otomatis menampilkan status **BUKA** (hijau) pada jam operasional (`10.00 – 21.00 WIB`) atau **TUTUP** (merah) di luar jam tersebut.
2. **Eksplorasi Informasi Resto:** Pelanggan dapat melihat menu andalan (*Karya Dapur Kami*), *Kabar & Cerita Numanke*, timeline *Sehari di Dapur Numanke*, *Filosofi Numanke*, serta *Ulasan Pelanggan* yang terhubung langsung ke Google Maps Numanke.
3. **Kontak & Kritik/Saran:** Tersedia tombol WhatsApp langsung untuk pemesanan/reservasi maupun penyampaian kritik & saran, lengkap dengan peta Google Maps restoran.

### B. Halaman Menu & Pemesanan Online (`order.php`)
1. **Cari & Filter Kategori:** Pelanggan dapat memilih kategori menu (*Geprek Series, Brongot Series, Dewata Series, Lava Series, Rongot Series, Frozen Series, Drink*) atau mengetik nama menu di kolom pencarian.
2. **Detail Produk Pop-up:** Mengklik kartu menu akan membuka pop-up interaktif berisi:
   - Foto produk dan deskripsi hidangan.
   - Pilihan porsi (**Single / Double**, atau **1/4 Kg / 1/2 Kg**, atau **15 Pcs / 25 Pcs** untuk Frozen Series).
   - Pilihan **Level Pedas 1–5** (untuk menu pedas).
   - Kolom catatan khusus (opsional) dan jumlah pesanan.
3. **Keranjang Belanja:** Item yang ditambahkan tersimpan di `localStorage` browser dan dapat diakses kapan saja melalui tombol keranjang di navbar maupun tombol keranjang melayang.

### C. Checkout & Pengiriman (`order.php` → `proses_wa.php`)
1. Pelanggan membuka pop-up **Keranjang & Checkout**, lalu mengisi **Nama Lengkap** dan **Nomor WhatsApp**.
2. Memilih **Tipe Pesanan**:
   - **Dine In** (Makan di Tempat)
   - **Ambil Sendiri** (Takeaway)
   - **Diantar** (Delivery) — **Wajib klik tombol `Gunakan GPS`**. Sistem akan membaca koordinat GPS pelanggan, menghitung jarak rute otomatis dari resto, dan menentukan ongkos kirim (`Rp 5.000` untuk ≤ 5 km, ditambah kelipatan `Rp 500 / 200 m` selebihnya).
3. Memilih **Metode Pembayaran** (`Tunai / Cash` atau `QRIS`).
4. Klik **Kirim Pesanan Sekarang**:
   - `proses_wa.php` memvalidasi ulang seluruh harga menu & ongkos kirim langsung dari server (mencegah manipulasi harga dari sisi browser) serta menambahkan kode unik pembayaran.
   - Pesanan otomatis disimpan ke tabel database `orders` dan `order_items` dengan ID pesanan resmi (`#ORD-XXX`).
   - Pelanggan otomatis diarahkan ke WhatsApp resmi Numanke dengan format rincian pesanan yang sudah rapi.

---

## 2. Alur Penggunaan untuk Admin (`dapur-admin/`)

Akses panel admin melalui **`https://numanke.id/dapur-admin/masuk.php`**.

1. **Login Admin (`dapur-admin/masuk.php`):**
   - Kredensial login dibaca dari file `.env` (`ADMIN_USER` & `ADMIN_PASS` / `ADMIN_PASS_HASH`).
   - Dilindungi CSRF token dan pembatasan percobaan gagal (otomatis terkunci 5 menit setelah 5x salah password).
2. **Dashboard (`dapur-admin/index.php`):**
   - Menampilkan ringkasan total pendapatan tervalidasi, jumlah transaksi sukses, jumlah cerita tayang, jam operasional, filter rentang tanggal, grafik omset harian, dan grafik 5 menu terlaris.
3. **Kelola Menu (`dapur-admin/manage_menu.php`):**
   - Tambah, edit, cari, filter per kategori, dan hapus menu beserta unggah foto produk.
   - Penamaan varian dengan akhiran `[Single]` dan `[Double]` otomatis digabungkan menjadi satu kartu produk interaktif di halaman `order.php`.
4. **Kelola Pesanan (`dapur-admin/manage_orders.php`):**
   - Memantau pesanan yang masuk dari website secara otomatis (*Auto-Sync*).
   - Melihat rincian item yang dipesan, level pedas, catatan, alamat/link GPS, serta total bayar.
   - Mengubah status pesanan (`Menunggu` → `Diproses` → `Selesai` / `Dibatalkan`) dan menghubungi pelanggan langsung via tombol WhatsApp.
5. **Kelola Cerita & Berita (`dapur-admin/manage_stories.php`):**
   - Mengatur artikel/liputan dapur beserta foto yang tampil di halaman utama (`index.php`) dan halaman Cerita Kami (`about.php`).
6. **Pengaturan Web (`dapur-admin/manage_settings.php`):**
   - Mengubah teks banner pengumuman, hero section, teks berjalan (*marquee*), nomor WhatsApp pemesanan & kritik/saran, jam operasional, serta integrasi **Ulasan Google Maps**.

---

## 3. Struktur Folder & File Utama

```text
numanke-web/
├── index.php                  # Halaman utama website
├── order.php                  # Katalog menu, modal detail produk, keranjang & checkout GPS
├── proses_wa.php              # Validasi harga server, simpan pesanan ke DB & redirect WhatsApp
├── about.php                  # Halaman Cerita Kami & Filosofi
├── contact.php                # Halaman Lokasi & Kontak WhatsApp
├── .htaccess                  # Proteksi file sensitif (.env, .git, data/*.json) & security headers
├── assets/
│   ├── .htaccess              # Blokir eksekusi skrip PHP di folder assets
│   ├── css/                   # style.css (publik) & admin.css (Dapur Admin)
│   └── images/                # Gambar outlet, filosofi, dan foto menu
├── data/
│   └── content.json           # Penyimpanan pengaturan situs, cerita, dan ulasan
├── includes/
│   ├── db.php                 # Koneksi MySQL (otomatis lokal XAMPP / produksi .env) & auto-init tabel
│   ├── security.php           # Session hardening, CSRF token, rate limit, validasi upload gambar
│   ├── menu_manager.php       # Katalog menu terpusat & peta harga server
│   ├── content_manager.php    # Pengelola konten, status buka/tutup, & ulasan Google Maps
│   ├── header.php             # Header, navbar, status buka/tutup, & tombol keranjang
│   └── footer.php             # Footer & inisialisasi animasi AOS
└── dapur-admin/
    ├── masuk.php              # Halaman login admin
    ├── index.php              # Dashboard statistik & grafik
    ├── manage_menu.php        # CRUD katalog menu
    ├── manage_orders.php      # Manajemen pesanan masuk
    ├── manage_stories.php     # Manajemen cerita & berita
    ├── manage_settings.php    # Pengaturan konten web & ulasan Google Maps
    ├── get_chart_data.php     # Endpoint JSON grafik pendapatan
    └── keluar.php             # Logout & hapus sesi
```

---

## 4. Konfigurasi Server & Keamanan (`.env`)

Untuk server produksi (Hostinger), buat file `.env` pada folder root (`public_html/.env`) dengan format berikut:

```env
DB_HOST=localhost
DB_DATABASE=nama_database_anda
DB_USERNAME=username_database_anda
DB_PASSWORD=password_database_anda

ADMIN_USER=username_admin_anda
ADMIN_PASS=password_kuat_admin_anda
```

### Ringkasan Proteksi Keamanan
- File sensitif (`.env`, `db.config.php`, `.git`, `*.sql`, `data/*.json`) diblokir dari akses browser melalui `.htaccess`.
- Eksekusi skrip PHP di folder `assets/` dinonaktifkan oleh `assets/.htaccess` dan seluruh unggahan gambar divalidasi tipe MIME/dimensinya.
- Seluruh formulir Dapur Admin dilindungi token **CSRF** serta cookie sesi `HttpOnly` & `SameSite=Lax`.
- Harga menu dan ongkos kirim pada saat checkout selalu dihitung ulang di sisi server (`proses_wa.php`).
