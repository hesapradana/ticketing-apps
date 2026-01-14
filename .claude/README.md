# WBK 2025 - Ticketing App

Proyek ini merupakan simulasi sistem pemesanan tiket event berbasis web yang dikembangkan menggunakan framework Laravel. Sistem ini memungkinkan admin untuk mengelola data event dan kategori, serta memungkinkan user untuk memesan tiket tanpa melalui proses pembayaran. Setiap pemesanan yang dilakukan akan langsung tercatat pada riwayat pembelian.

Fokus utama proyek ini adalah memahami alur bisnis sistem ticketing, pengelolaan data menggunakan konsep CRUD, serta penerapan struktur MVC (Model–View–Controller) dalam Laravel.

### Tujuan Pembelajaran

- Memahami gambaran umum proyek sistem ticketing event.
- Menjelaskan alur bisnis proses dalam sistem ticketing.
- Menginstal dan menjalankan framework Laravel.
- Memahami konsep MVC.
- Melakukan konfigurasi environment (.env).
- Membuat dan menjalankan migration database.
- Menggunakan seeder untuk data awal.
- Membuat dan memahami fungsi model.
- Menginstal Laravel Breeze sebagai sistem autentikasi.
- Membuat tampilan homepage sederhana.
- Mengimplementasikan CRUD untuk data kategori.

Persiapan Tools

- PHP ≥ 8.2
- XAMPP (Apache dan MySQL)
    
    https://www.apachefriends.org/download.html
    
- Code Editor (VS Code)
    
    https://code.visualstudio.com/download
    
- Composer (package manager PHP)
    
    https://getcomposer.org/download/
    
- NPM (package manager Javascript)
    
    https://nodejs.org/en/download/current
    

## Skema Aplikasi

### Usecase Pembeli

![Use Case Ticketing-Page-1.drawio (1).png](attachment:ea648bbb-136e-45f6-aba8-aaf0fc84cd63:Use_Case_Ticketing-Page-1.drawio_(1).png)

### **Pembeli**

- **Cari Event**
    
    Pembeli mencari dan melihat daftar event yang tersedia dalam sistem.
    
- **Filtering Event berdasarkan Kategori**
    
    Pembeli menyaring event berdasarkan kategori tertentu agar hasil lebih relevan.
    
- **Beli Tiket**
    
    Pembeli melakukan pembelian tiket untuk event yang dipilih.
    
- **Lihat Riwayat Pembelian Tiket**
    
    Pembeli melihat daftar dan detail tiket yang pernah dibeli.
    

### Usecase Admin

![Use Case Ticketing-Halaman-2.drawio.png](attachment:3740e6c4-c4d8-4635-849b-ee75dfb7e1d5:Use_Case_Ticketing-Halaman-2.drawio.png)

### **Manajemen Event**

- **Tambah Daftar Event**
    
    Admin menambahkan data event baru ke dalam sistem.
    
- **Lihat Daftar Event**
    
    Admin melihat seluruh event yang terdaftar.
    
- **Edit Data Event**
    
    Admin mengubah informasi event yang sudah ada.
    
- **Hapus Event**
    
    Admin menghapus event dari sistem.
    

### **Manajemen Tiket** (include dari Lihat Daftar Event)

- **Tambah Tiket**
    
    Admin menambahkan jenis atau kuota tiket pada event.
    
- **Lihat Daftar Tiket**
    
    Admin melihat daftar tiket pada suatu event.
    
- **Edit Data Tiket**
    
    Admin mengubah informasi tiket event.
    
- **Hapus Tiket**
    
    Admin menghapus tiket dari event.
    

### **Manajemen Kategori Event**

- **Tambah Kategori Event**
    
    Admin menambahkan kategori event baru.
    
- **Lihat Daftar Kategori Event**
    
    Admin melihat daftar kategori event.
    
- **Edit Data Kategori Event**
    
    Admin mengubah data kategori event.
    
- **Hapus Kategori Event**
    
    Admin menghapus kategori event dari sistem.
    

### **Manajemen Transaksi**

- **Lihat Daftar Transaksi**
    
    Admin melihat seluruh transaksi pembelian tiket.
    
- **Lihat Detail Transaksi**
    
    Admin melihat detail dari transaksi tertentu.
    

## Struktur Database

![image.webp](attachment:13fd867a-d06e-4743-8c4a-c482097594b6:image.webp)

## Konsep MVC

![image.png](attachment:0cfc1315-12a7-4851-a4e7-e82e65b346c2:image.png)

Pola arsitektur yang memisahkan tugas aplikasi menjadi tiga bagian utama agar kode lebih rapi, terstruktur, dan mudah dikembangkan.

**Model** adalah representasi tabel database**,** bertugas mengatur data dan logika bisnis aplikasi.

**View** bertugas menampilkan data ke pengguna namun tidak mengandung logika berat, hanya untuk menampilkan UI. Di Laravel biasanya berupa Blade template**.**

**Controller** bertugas menghubungkan model dan view. Menerima request dari user, memproses data via model, lalu mengirim ke view.

![image.png](attachment:c639c50b-9e5e-4cec-85b1-29d82bef35bc:image.png)

## Contoh Alur MVC di Laravel

1. Misalnya user membuka URL`/kategori` di browser
2. **Route** mengarahkan ke `KategoriController@index`
    
    Fungsi index di dalam KategoriController
    
3. Fungsi index mengambil data dari **Model** (`Kategori::all()`)
4. Fungsi index mendapat data dari Model kemudian mengirim data ke **View** (`kategori.index`)
5. **View** menampilkan data ke browser user

[**Module 1: Setup Laravel Project**](https://www.notion.so/Module-1-Setup-Laravel-Project-2e08d8819df180f692d8e3d97d1e27d5?pvs=21) ([Local](./module/module-01-setup-laravel-project.md))

[Module 2: Migration dan Model](https://www.notion.so/Module-2-Migration-dan-Model-2e08d8819df18074bdb3cbd94608f33d?pvs=21) ([Local](./module/module-02-migration-dan-model.md))

[Module 3: Seeder](https://www.notion.so/Module-3-Seeder-2e08d8819df180dfbde4e04a7961d80f?pvs=21) ([Local](./module/module-03-seeder.md))

[**Module 4: Authentication System**](https://www.notion.so/Module-4-Authentication-System-2e08d8819df18023a264c5ca1ea9e3de?pvs=21) ([Local](./module/module-04-authentication-system.md))

[Module 5: Layout Admin](https://www.notion.so/Module-5-Layout-Admin-2e18d8819df1803da647eeb136365710?pvs=21) ([Local](./module/module-05-layout-admin.md))

[Module 6: Dashboard Admin](https://www.notion.so/Module-6-Dashboard-Admin-2e08d8819df18066bab3e48cff24a44d?pvs=21) ([Local](./module/module-06-dashboard-admin.md))

[Module 7: Admin Middleware](https://www.notion.so/Module-7-Admin-Middleware-2e18d8819df180039209d8ec0ea7bc70?pvs=21) ([Local](./module/module-07-admin-middleware.md))

[Module 8 : Manajemen **Kategori**](https://www.notion.so/Module-8-Manajemen-Kategori-2e08d8819df1804d95a4c5bd605962a9?pvs=21) ([Local](./module/module-08-manajemen-kategori.md))

[**Module 9: Manajemen Event**](https://www.notion.so/Module-9-Manajemen-Event-2e18d8819df180b48a19e41bee5fe6bf?pvs=21) ([Local](./module/module-09-manajemen-event.md))

[**Module 10: Manajemen Tiket**](https://www.notion.so/Module-10-Manajemen-Tiket-2e28d8819df180258a1ec3f1df05fd3e?pvs=21) ([Local](./module/module-10-manajemen-tiket.md))

[**Module 11: Riwayat Transaksi Admin**](https://www.notion.so/Module-11-Riwayat-Transaksi-Admin-2e08d8819df180fca50afdf60e0e1e71?pvs=21) ([Local](./module/module-11-riwayat-transaksi-admin.md))

[Link Video Tutorial](https://www.notion.so/Link-Video-Tutorial-2e28d8819df180e4839dcd009abbd096?pvs=21)