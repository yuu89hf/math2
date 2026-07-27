# ➗ Math2 - Visual Math Division & Learning App (Laravel 12)

> **Math2** adalah aplikasi web interaktif berbasis **Laravel 12** & **Vanilla JavaScript OOP** untuk belajar pembagian bersusun (**Porogapit**) secara visual, interaktif, dan ramah belajar bagi siswa.

---

## 🚀 Arsitektur Modern (Laravel 12 Best Practices)

Proyek ini menggunakan arsitektur modern yang mengikuti **Laravel 12 Best Practices** baik di sisi Backend maupun Frontend:

### 🛠️ Backend Architecture
* **Single Responsibility Controllers:** Controller *lean* ([AuthController](app/Http/Controllers/AuthController.php), [StatisticController](app/Http/Controllers/StatisticController.php), [MathSessionController](app/Http/Controllers/Api/MathSessionController.php)) mendelegasikan tugas ke lapisan Service.
* **Form Request Validation (`app/Http/Requests/`):** Seluruh input validasi dipisahkan dari controller ke Form Request classes ([LoginRequest](app/Http/Requests/Auth/LoginRequest.php), [RegisterRequest](app/Http/Requests/Auth/RegisterRequest.php), [UpdateProfileRequest](app/Http/Requests/Auth/UpdateProfileRequest.php), [StoreMathSessionRequest](app/Http/Requests/MathSession/StoreMathSessionRequest.php)).
* **Domain Services & Logic Layer (`app/Services/`):** Logika bisnis & kalkulasi dienkapsulasi di Service Classes ([MathScoreCalculator](app/Services/MathScoreCalculator.php), [MathSessionService](app/Services/MathSessionService.php), [StatisticService](app/Services/StatisticService.php), [AuthService](app/Services/AuthService.php)).
* **Eloquent API Resources (`app/Http/Resources/`):** Format respons JSON yang konsisten menggunakan API Resources ([UserResource](app/Http/Resources/UserResource.php), [MathSessionResource](app/Http/Resources/MathSessionResource.php)).
* **Modern Model Syntax:** Accessors menggunakan sintaks `Attribute::make()` Laravel 12 dan PHP 8 Enum casts ([MathSessionMode](app/Enums/MathSessionMode.php)).

### 🎨 Frontend Architecture (Blade Components & Vite)
* **Modular Blade Component Architecture (`resources/views/components/`):**
  * `<x-layout.app>` – Master layout HTML5 shell, Meta SEO, Fonts, Theme detector, & Vite assets.
  * `<x-header>` – Header navigasi ultra-compact, BGM toggle, Sound toggle, & Theme toggle.
  * `<x-mobile-tabs>` – Switcher tab mobile zero-scroll.
  * `<x-math.control-panel>` – Panel input soal pembagian & kalkulator interaktif.
  * `<x-math.visual-canvas>` – Papan visual Porogapit & langkah pengurangan vertikal.
  * `<x-modal.victory>` – Card modal selebrasi tuntas soal.
  * `<x-drawer.account>` – Drawer slide-over akun, login/register, & profile editor.
  * `<x-drawer.statistics>` – Drawer slide-over Rapor Belajar SPA.
* **Tailwind CSS v4 & Vite 7+:** Styling utilitas modern dengan bundler Vite ultra-cepat.
* **Model Context Protocol (MCP) Boost Integration:** Terhubung langsung dengan server MCP `laravel/boost` untuk otomatisasi inspeksi database, pembacaan log, dan penelusuran dokumentasi.

---

## ✨ Fitur-Fitur Utama (Key Features)

- 🎯 **Porogapit Visual Interaktif (Step-by-Step Long Division):**
  Siswa dapat memasukkan angka pengali secara bertahap, melihat kalkulasi sisa pengurangan secara langsung, dan mendapatkan bantuan (*hint*) saat mengalami kesulitan.

- 🏆 **Model Penilaian Ramah Belajar (Pedagogical Non-Overkill Scoring):**
  - **Base Score (70 Poin):** Menyelesaikan pembagian dengan sisa 0 otomatis mendapat nilai dasar 70 (LULUS).
  - **Penalti Langkah Ekstra Ringan:** Mengambil langkah bertahap hanya dikurangi $-1$ poin per langkah (maksimal penalti $-5$ poin).
  - **Bonus Kecepatan Waktu (15 Poin):** Alokasi waktu santai 15 detik per langkah.
  - **Bonus Kemandirian (15 Poin):** Menyelesaikan tanpa bantuan hint mendapat bonus 15 poin murni.

- 📌 **Sticky Header Hasil Atas (`✨ Hasil (Atas)`):**
  Kotak digit hasil pembagian bagian atas kertas dikonfigurasi dengan `sticky top-0 z-20 backdrop-blur-md` sehingga digit hasil tetap terlihat jelas saat siswa melakukan *scroll* jauh ke bawah pada pembagian panjang.

- 📊 **Rapor Statistik Belajar (SPA Drawer):**
  - Total Skor Terakumulasi Card.
  - Metrik Kinerja: Rata-rata nilai, total soal selesai, dan tingkat kemandirian.
  - Badge Nilai Kontras (⭐ 100, ⭐ 90, ⭐ 75).
  - Proteksi Sesi Guest vs Member.

- 🎬 **Animasi Mode Otomatis (Auto Play):**
  Demonstrasi penyelesaian pembagian secara otomatis langkah demi langkah dengan kontrol Play, Pause, Next, dan Prev.

- 🎨 **Desain & Typography Ceria (Comic Sans MS):**
  Antarmuka bersih, responsif, dan ceria dengan dukungan font **Comic Sans MS / Comic Neue**, kembang api (*confetti*), pemutar musik **BGM**, efek suara **SFX**, serta Mode Gelap/Terang (*Dark/Light Mode*).

---

## 🛠️ Teknologi Yang Digunakan (Tech Stack)

### **Backend & Framework**
- **Laravel 12** / **PHP 8.2+**
- **Laravel Boost v2** (MCP Integration)
- **Eloquent ORM & MySQL**
- **PHPUnit 11+**

### **Frontend & Asset Pipeline**
- **Blade Components** (Laravel 12 Modular Views)
- **Vanilla JavaScript** (ES Modules / Object-Oriented Architecture)
- **Vite 7+** & **Tailwind CSS v4**
- **KaTeX** (Rendering formula matematika Latex)
- **Lucide Icons** (Sistem ikon visual)
- **Canvas Confetti** (Efek selebrasi sekelompok kembang api)

---

## 🚀 Panduan Instalasi & Jalankan (Getting Started)

### 1. Prasyarat System
- PHP $\ge 8.2$
- Composer $\ge 2.0$
- Node.js $\ge 18.0$ & npm

### 2. Kloning & Instalasi Dependensi
```bash
# Clone repository ini
git clone https://github.com/username/math2.git
cd math2

# Install dependensi PHP (Composer)
composer install

# Install dependensi Frontend (npm)
npm install
```

### 3. Konfigurasi Environment & Database
```bash
# Salin file environment
cp .env.example .env

# Generate Application Key
php artisan key:generate

# Jalankan Database Migration
php artisan migrate
```

### 4. Build Aset & Jalankan Server Lokal
```bash
# Kompilasi aset Vite (Production)
npm run build

# ATAU Jalankan Vite Dev Server (Development)
npm run dev

# Jalankan Laravel Development Server
php artisan serve
```

Aplikasi dapat diakses melalui browser di: `http://localhost/math2/public` (atau `http://127.0.0.1:8000`).

---

## 🧪 Pengujian Otomatis (Automated Testing)

Proyek ini dilengkapi dengan 2 rangkaian pengujian otomatis (*Full Test Suite*):

### 1. Backend PHPUnit Tests (23 Passed)
```bash
php artisan test
```

### 2. Frontend & Logic JS Tests (24 Passed)
```bash
node tests/js/frontend.test.js
```

### 3. Jalankan Seluruh Test Suite (Frontend + Backend)
```bash
npm test
```

---

## 📜 Lisensi & Hak Cipta

Proyek **Math2** ini dilindungi di bawah lisensi [MIT License](LICENSE).
