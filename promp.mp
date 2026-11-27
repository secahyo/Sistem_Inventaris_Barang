# Prompt UTS Pemrograman Web 1 – Sistem Inventaris Barang

Buat aplikasi web sederhana bernama **Sistem Inventaris Barang** untuk tugas UTS Pertemuan 7 mata kuliah Pemrograman Web 1.

## Identitas
- Nama: Allif Cahyo Ramadhan
- NIM: 17242001

## Acuan tugas
Fokus utama aplikasi adalah materi **Web Form & HTTP Methods**. Buat form HTML yang mengirim data dengan metode HTTP yang sesuai:
- `GET` untuk mencari atau menyaring barang. Kata kunci muncul sebagai query string pada URL.
- `POST` untuk menambah, mengubah, dan menghapus data barang. Proses data menggunakan `$_POST` dan `$_SERVER['REQUEST_METHOD']` di PHP.
- Gunakan atribut form seperti `action`, `method`, `name`, `required`, tipe input yang sesuai, dan pilihan kategori/kondisi.
- Validasi nilai yang diterima, lalu tampilkan output dengan aman menggunakan `htmlspecialchars`.

## Fitur minimum
1. Halaman daftar barang dengan kolom kode, nama, kategori, jumlah, kondisi, dan aksi.
2. Pencarian barang menggunakan form GET.
3. Form POST untuk menambah dan mengubah barang.
4. Tombol hapus yang mengirim POST dan meminta konfirmasi sederhana.
5. Ringkasan jumlah jenis barang, total stok, dan stok yang kurang dari 10.
6. Data contoh beberapa barang agar halaman langsung berisi data.
7. Tampilan responsif agar daftar dan form tetap bisa dibaca di layar ponsel.

## Batasan dan gaya
- Gunakan HTML5, CSS dasar, JavaScript DOM sederhana, dan PHP dasar yang dipelajari pada pertemuan sebelumnya.
- Ikuti pola contoh praktikum `form.html`, `proses_get.php`, `proses_post.php`, dan materi PHP di folder `pemrogweb1-main (1)`.
- Jangan memakai framework, database, autentikasi, pustaka eksternal, animasi berlebihan, atau desain dashboard yang rumit.
- Gunakan tampilan rapi dan wajar untuk tugas mahasiswa: warna biru tua, latar terang, kartu sederhana, tabel, label form, dan tombol seperlunya.
- Simpan data sementara menggunakan session PHP agar contoh CRUD dapat dicoba tanpa instalasi database.
- Sertakan komentar singkat di bagian form dan proses request yang menjelaskan penggunaan GET atau POST.
- Jangan menambahkan identitas selain nama dan NIM yang tersedia.

## Hasil yang diminta
Buat source code yang dapat dijalankan dengan PHP lokal, laporan tugas dalam DOCX pada folder `Docs/`, serta screenshot halaman pada ukuran desktop dan mobile. Jelaskan cara menjalankan aplikasi dan fungsi GET/POST secara singkat di laporan.
