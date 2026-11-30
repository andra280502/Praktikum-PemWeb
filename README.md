# Praktikum Pemrograman Web (2026)

Repository ini berisi kumpulan tugas dan project praktikum **Pemrograman Web** menggunakan studi kasus **Catshop**.

- **Nama / NIM:** Andra Syailendra P (`2318901`)
- **Kelas:** A
- **Pengajar:** Ikhwaan Pratama (`2418060`)

---

## Daftar Materi

| Bab | Topik | Teknologi |
| :--- | :--- | :--- |
| **Bab 1** | Pengenalan HTML | HTML |
| **Bab 2** | Styling dengan CSS | HTML, CSS |
| **Bab 3** | JavaScript Dasar | HTML, CSS, JavaScript |
| **Bab 4** | JavaScript Lanjutan (DOM & Modal) | HTML, CSS, JavaScript |
| **Bab 5** | PHP Dasar | PHP, HTML, CSS |
| **Bab 6** | Database MySQL | MySQL, SQL |
| **Bab 7** | CRUD PHP Native (Bagian 1) | PHP, MySQL |
| **Bab 8** | CRUD PHP Native (Bagian 2) & DomPDF | PHP, MySQL, DomPDF |
| **Bab 9** | Pengenalan Framework Laravel (Bagian 1) | Laravel 10, Blade, MySQL |
| **Bab 10** | Framework Laravel (Bagian 2): Auth, Dashboard, CRUD & PDF Report | Laravel 10, DomPDF, Midtrans |

---

## Menjalankan Project Laravel (`Bab 10`)

1. Masuk ke folder `Bab 10`:
   ```bash
   cd "Bab 10"
   ```
2. Install dependency PHP:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
4. Generate application key dan jalankan migrasi:
   ```bash
   php artisan key:generate
   php artisan migrate
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
