# Sara Portfolio — PHP + 3D Motion

Portfolio pribadi Sara Tesalonika Rajagukguk menggunakan PHP, HTML, CSS, dan JavaScript. Layout tetap mengikuti referensi sebelumnya: navbar pill, hero dua kolom, kartu profil, Education & Experience, About Me, Portfolio tabs, dan Contact. Visual menggunakan warna lavender dengan efek 3D depth, hover, floating, scroll reveal, dan parallax ringan.

## Menjalankan dengan Laragon
1. Ekstrak folder `sara-portfolio-php` ke `C:\laragon\www\`.
2. Buka Laragon lalu klik **Start All**.
3. Buka VS Code → File → Open Folder → pilih `C:\laragon\www\sara-portfolio-php`.
4. Buka browser ke `http://localhost/sara-portfolio-php/` atau `http://sara-portfolio-php.test` jika Auto Virtual Hosts aktif.
5. Jika memakai PHP built-in server, buka terminal VS Code di folder project lalu jalankan `php -S localhost:8000` dan akses `http://localhost:8000`.

## Isi Portfolio
- Profil dan foto Sara.
- Pendidikan, pengalaman kerja/proyek, organisasi, dan soft/hard skills berdasarkan CV yang diberikan.
- Proyek akademik beserta tautan repository GitHub.
- Tab Certificates berisi thumbnail sertifikat. Klik thumbnail atau tautan **Open original file** untuk membuka PDF/sertifikat asli.
- Tautan sosial: GitHub, LinkedIn, dan Instagram `@sarargg__`.

## Mengganti foto profil
Bagian About Me menyediakan form **Change profile photo**. Pilih JPG, PNG, atau WEBP (maksimum 5 MB), lalu klik Upload Photo. Foto baru akan digunakan di kartu Home dan About.

## Mengelola proyek
Buka Portfolio → Projects → **+ Add Project**. Isi nama, teknologi, deskripsi, URL repository/demo, dan gambar (opsional). Data disimpan ke `data/projects.json`; gambar masuk ke `uploads/`.

## Mengelola tautan sosial dan email
Pada bagian Contact → Profile & Contact, ubah URL GitHub, LinkedIn, Instagram, atau email, lalu klik **Save Contact Links**. Ikon sosial di Home dan About langsung mengarah ke URL yang tersimpan.

## CV dan sertifikat
- CV berada di `assets/CV-Sara.pdf`.
- File sertifikat dan thumbnail berada di `assets/certificates/`.
- Jangan menghapus file sertifikat jika masih ingin menampilkannya di tab Certificates.

## Catatan
- Folder `data` dan `uploads` harus dapat ditulisi oleh PHP/Apache agar form upload dan penyimpanan berfungsi.
- Form Send Message menggunakan `mailto:` sehingga membuka aplikasi email pengguna.
- Animasi menghormati pengaturan `prefers-reduced-motion`.


## Project preview images
Preview images for the D-III TI website, Caldera Resto & Pool, and PosyanduCare are stored in `assets/projects/` and displayed beside their project descriptions in the Portfolio > Projects section.


## Versi HTML statis
Buka `index.html` langsung di browser, atau gunakan VS Code dengan ekstensi Live Server lalu pilih **Open with Live Server**. Versi ini tidak membutuhkan PHP maupun database. Konten dan tautan diubah langsung pada `index.html`; fitur upload foto dan tambah proyek melalui formulir PHP tidak tersedia pada versi statis.
