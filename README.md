# Toko Laptop PWL 💻🛒

Toko Laptop PWL adalah aplikasi web e-commerce sederhana yang dibangun menggunakan **CodeIgniter 4**. Proyek ini dibuat sebagai bagian dari tugas atau pembelajaran mata kuliah Pemrograman Web Lanjut (PWL). Aplikasi ini memungkinkan pengguna untuk melihat katalog produk laptop, menambahkan barang ke keranjang belanja, dan melakukan transaksi.

## Fitur Utama ✨

- **Autentikasi Pengguna**: Sistem login dan registrasi.
- **Katalog Produk**: Menampilkan daftar produk laptop yang tersedia.
- **Keranjang Belanja**: Pengelolaan keranjang menggunakan modul `jason-napolitano/codeigniter4-cart-module`.
- **Transaksi / Checkout**: Proses pembelian barang.
- **Pembuatan Laporan (PDF)**: Menggunakan library `dompdf` untuk mengekspor data ke dalam bentuk PDF.

## Teknologi yang Digunakan 🛠️

- **Framework**: [CodeIgniter 4](https://codeigniter.com/) (v4.7+)
- **Bahasa**: PHP ^8.2
- **Library Eksternal**:
  - `dompdf/dompdf`
  - `jason-napolitano/codeigniter4-cart-module`
- **Database**: MySQL (Direkomendasikan)

## Persyaratan Sistem ⚙️

- PHP versi 8.2 atau lebih baru.
- Ekstensi PHP yang aktif: `intl`, `mbstring`, `json`, `mysqlnd` (untuk MySQL).
- [Composer](https://getcomposer.org/) terinstall.

## Panduan Instalasi 🚀

1. **Clone repository ini** (atau ekstrak file zip)
   ```bash
   git clone https://github.com/AldoToni1/TokoLaptopPWL.git
   cd TokoLaptopPWL
   ```

2. **Install Dependencies**
   Jalankan composer untuk menginstall semua package:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment dan Database**
   - Copy atau rename file `env` menjadi `.env`.
   - Buka `.env` lalu atur mode environment menjadi development (opsional tapi disarankan saat membuat perubahan):
     ```env
     CI_ENVIRONMENT = development
     ```
   - Atur koneksi database kamu pada bagian `# DATABASE`:
     ```env
     database.default.hostname = localhost
     database.default.database = db_tokolaptop
     database.default.username = root
     database.default.password = 
     database.default.DBDriver = MySQLi
     ```

4. **Migrasi Database** (Jika telah tersedia)
   ```bash
   php spark migrate
   ```

5. **Jalankan Aplikasi**
   Gunakan server bawaan CodeIgniter:
   ```bash
   php spark serve
   ```
   Aplikasi bisa diakses di browser pada alamat: `http://localhost:8080`

6. **Konfigurasi RajaOngkir (Checkout / Ongkir)**
   - Copy `.env.example` menjadi `.env` jika belum punya file `.env`
   - Isi API Key dari akun Anda di [Komerce / RajaOngkir](https://collaborator.komerce.id):
     ```env
     rajaongkir.apiKey = API_KEY_ANDA
     rajaongkir.baseUrl = https://rajaongkir.komerce.id/api/v1
     rajaongkir.origin = 64999
     ```
   - Untuk uji API manual, edit `tests/api/destinations.rest` dan `tests/api/costs.rest`, ganti `YOUR_RAJAONGKIR_API_KEY` dengan key Anda (jangan commit key asli).

## Sebelum Push ke GitHub

Baca **[CHECKLIST_PUSH.md](CHECKLIST_PUSH.md)** — ringkasan singkat:

- Jangan push file **`.env`** (berisi API Key & password DB)
- Jangan push **API Key asli** di `tests/api/*.rest`
- Pastikan **`vendor/`** tidak ikut commit
- File template aman: **`.env.example`**

## Struktur Direktori Utama 📁

- `app/Controllers/`: Terdapat controller seperti `AuthController`, `ProdukController`, dan `TransaksiController`.
- `app/Services/`: Service eksternal, misalnya `RajaOngkirService.php` untuk webservice ongkir.
- `app/Views/`: Menyimpan file tampilan antarmuka pengguna (seperti keranjang, checkout, katalog, dll).
- `public/`: Direktori root public web server, tempat file aset statis (CSS, JS, Gambar) berada.

## Lisensi 📄

Proyek CodeIgniter ini menggunakan lisensi [MIT](LICENSE).
