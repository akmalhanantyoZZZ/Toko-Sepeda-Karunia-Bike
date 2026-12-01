# Toko Sepeda Karunia Bike

Aplikasi website berbasis Laravel untuk katalog produk dan pengelolaan data **Toko Sepeda Karunia Bike**.

---

## Panduan Instalasi (Setup Project untuk Anggota Tim)

Ikuti langkah-langkah berikut secara berurutan agar website bisa berjalan di laptop masing-masing:

1. **Siapkan Database di Laragon**
   * Buka aplikasi **Laragon**, lalu klik tombol **Start All**.
   * Klik tombol **Database** (HeidiSQL) → klik **Open**.
   * Klik kanan pada tulisan **Laragon.MySQL** di panel kiri → pilih **Create new** → **Database**.
   * Beri nama **`db_karunia_bike`**, lalu klik **OK**.

2. **Unduh (Clone) Project ke Folder Laragon**
   * Buka terminal/CMD, arahkan ke folder `C:\laragon\www`, lalu jalankan perintah:
     ```bash
     git clone [https://github.com/akmalhanantyoZZZ/Toko-Sepeda-Karunia-Bike.git](https://github.com/akmalhanantyoZZZ/Toko-Sepeda-Karunia-Bike.git)
     ```
   * Buka folder **`Toko-Sepeda-Karunia-Bike`** tersebut di **VS Code**.

3. **Instalasi Library Bawaan Laravel**
   * Buka terminal di VS Code (`Ctrl + ~`), ketik perintah berikut lalu tekan **Enter** (tunggu sampai proses selesai):
     ```bash
     composer install
     ```

4. **Siapkan File Konfigurasi (`.env`)**
   * Cari file bernama **`.env.example`** di panel kiri VS Code.
   * Salin (*copy-paste*) file tersebut di folder yang sama, lalu ubah namanya menjadi **`.env`**.

5. **Aktifkan Kunci Aplikasi & Tabel Database**
   * Jalankan dua perintah ini secara berurutan di terminal VS Code:
     ```bash
     php artisan key:generate
     php artisan migrate
     ```

6. **Jalankan Website**
   * Ketik perintah berikut di terminal VS Code untuk menyalakan server lokal:
     ```bash
     php artisan serve
     ```
   * Buka browser dan akses alamat **`http://127.0.0.1:8000`**.

---

## Aturan Dasar Kerja Tim di GitHub

* **Sebelum mulai menulis kode:** Selalu jalankan `git pull origin main` di terminal VS Code agar project di laptopmu mendapatkan pembaruan terbaru dari anggota lain.
* **Setelah selesai mengerjakan satu bagian:** Simpan seluruh file (`Ctrl + S`), lalu kirim ke GitHub dengan urutan:
  ```bash
  git add .
  git commit -m "Tulis keterangan singkat perubahanmu di sini"
  git push
  ```
* **Hindari bentrok kode:** Pastikan pembagian halaman/fitur antaranggota jelas agar tidak ada dua orang yang mengedit file yang sama di waktu bersamaan.