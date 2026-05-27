# Project Planning: Company Profile Perusahaan Konstruksi

## 1. Tech Stack
- **Framework:** Laravel 13
- **Styling:** Tailwind CSS
- **Database:** MySQL

## 2. Setup Project & Instalasi
- [ ] Inisialisasi project Laravel 13 di direktori proyek.
- [ ] Konfigurasi file `.env` untuk koneksi database MySQL.
- [ ] Instalasi Tailwind CSS melalui npm/vite dan konfigurasi integrasinya.
- [ ] Setup base layout dan integrasi aset statis.

## 3. Struktur Folder & Arsitektur
Menggunakan struktur dasar Laravel yang rapi untuk mempermudah maintenance:
- `app/Models/` - Model database (misal: Project, Service).
- `app/Http/Controllers/` - Controller untuk mengatur alur logika (misal: PageController).
- `resources/views/layouts/` - Template layout utama (misal: `app.blade.php`).
- `resources/views/pages/` - View untuk tiap halaman spesifik (Home, About, Services, Projects, Contact).
- `resources/views/components/` - Komponen UI yang reusable (Navbar, Footer, Card, Alert).
- `database/migrations/` & `database/seeders/` - Untuk skema database dan data dummy.

## 4. Fitur & Halaman Utama (Front-End)
- **Beranda (Home):** Hero section, sekilas perusahaan, layanan, dan highlight proyek.
- **Tentang Kami (About Us):** Profil perusahaan, visi & misi, nilai inti, dan struktur tim.
- **Layanan (Services):** Detail bidang konstruksi yang ditangani (misal: Gedung Komersial, Residensial, Infrastruktur).
- **Portofolio (Projects):** Galeri proyek konstruksi yang pernah/sedang dikerjakan (foto, deskripsi, lokasi, klien).
- **Kontak (Contact):** Informasi kontak, alamat lengkap, peta lokasi, dan form pertanyaan.

## 5. Skema Database Utama (Draft)
- `users`: Administrator website.
- `services`: Menyimpan data layanan perusahaan.
- `projects`: Menyimpan data portofolio konstruksi (termasuk gambar, tanggal selesai, detail).
- `messages`: Menyimpan pesan yang dikirim dari form kontak.

## 6. Tahapan Pengembangan
1. **Fase 1 (Setup):** Pembuatan project Laravel 13, integrasi TailwindCSS, dan setup database.
2. **Fase 2 (Frontend):** Slicing UI/UX dan pembuatan komponen visual statis.
3. **Fase 3 (Backend):** Setup Migrasi, Seeder, Model, dan Controller.
4. **Fase 4 (Integrasi):** Menghubungkan data dinamis dari database ke tampilan UI.
5. **Fase 5 (Finishing):** Testing fungsionalitas form, optimasi SEO dasar, dan perbaikan UI.
