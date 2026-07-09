# Sistem Analisis Sentimen Ulasan Mobile Legends 🎮

Proyek ini adalah sebuah aplikasi berbasis Web (Laravel) dan API Machine Learning (Flask) untuk menganalisis sentimen ulasan pemain game Mobile Legends. Aplikasi ini menggunakan algoritma **Random Forest** dan **K-Nearest Neighbor (KNN)** untuk mengklasifikasikan ulasan menjadi sentimen **Positif** atau **Negatif**.

Sistem ini terbagi menjadi dua bagian utama:
1. **Flask API (`/flask-api`)**: *Backend* Python yang bertugas memproses teks (NLP) dan melakukan prediksi sentimen menggunakan model *Machine Learning* yang sudah dilatih (format `.pkl`).
2. **Laravel App (`/laravel-app`)**: Aplikasi web interaktif yang menampilkan *dashboard* admin/user, sistem login, riwayat pengujian, dan manajemen *rating* aplikasi.

---

## 🛠️ Prasyarat (Requirements)

Sebelum menjalankan aplikasi, pastikan komputer Anda sudah terinstal:
- **PHP** (minimal versi 8.1+) dan **Composer** (untuk Laravel)
- **Node.js** & **npm** (untuk Tailwind CSS & *frontend assets*)
- **Python** (versi 3.9 - 3.11 disarankan) & **pip**
- **XAMPP / Laragon / MySQL Server** (untuk *database*)

---

## 🚀 Cara Menjalankan Aplikasi (Step-by-Step)

Aplikasi ini membutuhkan kedua server (Flask & Laravel) berjalan secara bersamaan agar fungsi analisis prediksi dapat bekerja.

### Tahap 1: Menyiapkan & Menjalankan Flask API (Machine Learning)

1. Buka terminal/CMD baru, arahkan ke folder `flask-api`:
   ```bash
   cd flask-api
   ```
2. (Opsional namun disarankan) Buat dan aktifkan *Virtual Environment*:
   ```bash
   python -m venv venv
   
   # Untuk Windows:
   venv\Scripts\activate
   # Untuk Mac/Linux:
   source venv/bin/activate
   ```
3. Instal semua paket pustaka (*library*) yang dibutuhkan:
   ```bash
   pip install -r requirements.txt
   ```
   *Catatan: Pastikan komputer Anda terhubung ke internet untuk mengunduh library seperti scikit-learn, pandas, nltk, dan PySastrawi.*
4. Jalankan *server* Flask:
   ```bash
   python app.py
   ```
5. Biarkan terminal ini terbuka. API sekarang berjalan di `http://localhost:5000`.

---

### Tahap 2: Menyiapkan Database (MySQL)

1. Buka **XAMPP** atau aplikasi server lokal Anda, lalu jalankan modul **Apache** dan **MySQL**.
2. Buka phpMyAdmin (biasanya di `http://localhost/phpmyadmin`).
3. Buat sebuah *database* baru. Beri nama yang sesuai, misalnya `db_sentimen_mlbb` (atau sesuaikan dengan konfigurasi di *file* `.env` Laravel nanti).

---

### Tahap 3: Menyiapkan & Menjalankan Web Laravel

1. Buka terminal/CMD **baru** (jangan tutup terminal Flask tadi), arahkan ke folder `laravel-app`:
   ```bash
   cd laravel-app
   ```
2. Instal *library* PHP dan *frontend*:
   ```bash
   composer install
   npm install
   ```
3. Gandakan (Copy) file `.env.example` menjadi `.env`:
   ```bash
   copy .env.example .env
   ```
4. Buka *file* `.env` menggunakan *code editor* (seperti VS Code), lalu atur koneksi *database* sesuai nama *database* yang Anda buat di Tahap 2:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_sentimen_mlbb
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. *Generate* kunci aplikasi Laravel:
   ```bash
   php artisan key:generate
   ```
6. Jalankan migrasi dan *seeder* (untuk membuat tabel dan akun *default* / Admin):
   ```bash
   php artisan migrate --seed
   ```
7. Jalankan *server web* Laravel:
   ```bash
   php artisan serve
   ```
8. Buka terminal/CMD **baru lagi** di folder `laravel-app` dan jalankan *compiler* untuk TailwindCSS:
   ```bash
   npm run dev
   ```

---

## 🌐 Mengakses Aplikasi

Setelah semua langkah di atas dijalankan, Anda kini memiliki **3 Terminal** yang aktif:
1. Terminal untuk `python app.py` (Flask API berjalan)
2. Terminal untuk `php artisan serve` (Laravel berjalan)
3. Terminal untuk `npm run dev` (Tailwind/Vite berjalan)

Buka peramban (*browser*) Anda dan akses aplikasi web melalui:  
👉 **`http://localhost:8000`**

Anda dapat mendaftar (*Register*) sebagai pengguna biasa untuk mulai menganalisis teks ulasan, atau *Login* menggunakan akun Admin (jika sudah diatur di dalam *seeder*) untuk mengelola ulasan dan *rating* aplikasi.

---

## ✨ Fitur Utama
- **Dashboard Prediksi:** UI/UX bertema modern/gaming dengan validasi minimal 4 kata dan indikator performa prediksi (*accuracy, precision, recall, f1-score*).
- **Proses Preprocessing Terlihat:** Menampilkan langkah-langkah NLP mulai dari *Case Folding, Cleansing, Normalisasi*, hingga *Stemming*.
- **Pop-up Konfirmasi Elegan:** Notifikasi sukses (*Toast*) dan modal penghapusan berbasis Alpine.js yang ramah pengguna.
- **Sistem Rating Otomatis:** *Pop-up rating* yang cerdas muncul secara otomatis setelah *user* melakukan 3 kali prediksi ulasan jika mereka belum pernah memberikan *rating*.
- **Pembagian Hak Akses (Role):** Halaman khusus Admin untuk meninjau data historis, *feedback* model, dan nilai sentimen pengguna.

---

## 🗄️ Struktur Database (Relasi Tabel)

Berikut adalah diagram relasi antartabel (*Entity Relationship Diagram*) yang digunakan dalam proyek ini:

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string password
        string role "admin / user"
        integer analysis_count "Batas pemicu popup rating"
        timestamps created_at
    }

    ALGORITMA {
        bigint id PK
        string nama
        text deskripsi
        decimal akurasi
        decimal precision
        decimal recall
        decimal f1_score
    }

    PREDIKSI {
        bigint id PK
        bigint user_id FK
        bigint algoritma_id FK
        text teks_asli
        text teks_bersih
        string hasil_prediksi "positif / negatif"
        decimal confidence
        timestamps created_at
    }

    FEEDBACK {
        bigint id PK
        bigint prediksi_id FK
        string status "benar / salah"
        timestamps created_at
    }

    RATING_APP {
        bigint id PK
        bigint user_id FK
        integer rating "1 sampai 5"
        text komentar "Opsional"
        timestamps created_at
    }

    %% Relasi
    USERS ||--o{ PREDIKSI : "melakukan"
    ALGORITMA ||--o{ PREDIKSI : "digunakan_oleh"
    PREDIKSI ||--o| FEEDBACK : "memiliki"
    USERS ||--o| RATING_APP : "memberikan"
```

### Penjelasan Relasi:
- **`users` (1) ke `prediksi` (M):** Satu *user* dapat melakukan banyak pengujian (prediksi) ulasan.
- **`algoritma` (1) ke `prediksi` (M):** Satu algoritma (RF atau KNN) dapat digunakan pada banyak riwayat prediksi.
- **`prediksi` (1) ke `feedback` (1):** Setiap satu hasil prediksi hanya dapat diberi satu umpan balik (benar/salah) oleh *user*.
- **`users` (1) ke `rating_app` (1):** Satu *user* hanya dapat memberikan maksimal satu kali *rating* untuk aplikasi (bintang & komentar).
