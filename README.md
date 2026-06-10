# Portfolio Dashboard (Admin Panel)

Ini adalah backend dan Content Management System (CMS) untuk Portfolio Website Anda, dibangun menggunakan **Laravel 11** dan **FilamentPHP**. 

Dashboard ini sudah siap digunakan dan Anda dapat langsung memasukkan data (Project, Sertifikat, Blog, dll) yang akan otomatis terhubung dengan tampilan Frontend (Next.js) Anda.

## 🚀 Cara Mengakses Dashboard

1. Pastikan backend server sudah berjalan. Jika belum, jalankan perintah ini di dalam folder `admin-port`:
   ```bash
   php artisan serve
   ```
2. Buka browser Anda dan kunjungi URL berikut:
   **[http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin)**

3. Login menggunakan kredensial akun admin Anda. 
   - **Email:** `daffarafdhan@gmail.com`
   - **Password:** *(Gunakan password yang telah Anda buat sebelumnya. Jika lupa, Anda bisa membuat admin baru menggunakan perintah di bawah)*

### Membuat Admin Baru (Opsional)
Jika Anda lupa password atau belum membuat user admin, jalankan perintah berikut di terminal (pastikan berada di dalam folder `admin-port`):
```bash
php artisan make:filament-user
```
Lalu ikuti instruksi untuk memasukkan Name, Email, dan Password baru Anda.

---

## 🛠 Fitur Dashboard

Melalui panel admin ini, Anda dapat mengelola:

- **Projects**: Menambahkan, mengedit, dan menghapus daftar Project portfolio Anda. Anda bisa mengunggah gambar, mengisi deskripsi, link demo, github, serta tech stack yang digunakan.
- **Certificates**: Mengelola sertifikat yang telah Anda raih. Sertakan gambar sertifikat, nama organisasi, tanggal diterbitkan, dan link kredensial.
- **Blogs**: Menulis dan mempublikasikan artikel blog baru dengan fitur rich-text editor, sehingga Anda bisa menulis tutorial atau opini dengan rapi.
- **Messages**: Melihat dan mengelola pesan yang dikirimkan oleh pengunjung melalui form di halaman Contact (Frontend).

## ⚙️ Integrasi dengan Frontend (Next.js)

Data yang Anda masukkan atau ubah melalui Dashboard ini akan disediakan melalui API (`routes/api.php`) dan langsung ditampilkan secara real-time pada Frontend (folder `port-official`).

- Pastikan URL API di Frontend (`NEXT_PUBLIC_API_URL` dan `NEXT_PUBLIC_STORAGE_URL` di file `.env.local` pada folder `port-official`) sudah mengarah dengan benar ke server backend ini (default-nya adalah `http://127.0.0.1:8000/api` dan `http://127.0.0.1:8000/storage`).
- Gambar yang Anda upload di Dashboard akan otomatis disimpan di folder `storage/app/public`. Pastikan command `php artisan storage:link` sudah pernah dijalankan agar gambar bisa diakses dari Frontend.

---
*Dibuat khusus untuk Daffa Rafif.*
