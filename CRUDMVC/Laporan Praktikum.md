## Identitas Mahasiswa

- Nama: Vera Friska
- NIM: 10241073
- Kelas: PL-A
- Program Studi: Sistem Informasi
- Minggu ke-: 7
- Tanggal Praktikum: 28/10/2025

---

## Soal/Tugas

### Soal 1
**Deskripsi Soal** 
Membuat sebuah class Validator terpisah (core/Validator.php) untuk menangani semua logika validasi form. Class ini harus memiliki minimal 6 rules (aturan) validasi yang dapat digabungkan (chainable), seperti required(), numeric(), inArray(), unique(), confirmed(), dan dateFormat().

---

### Soal 2
**Deskripsi Soal** 
Deskripsi Soal: Menerapkan Factory Design Pattern untuk "memproduksi" data. Soal meminta pembuatan AppointmentFactory dengan method seperti createForPatient(), createForDoctor(), dan createInRange().

---

### Soal 3
**Deskripsi Soal** 
a. (Auto-Delete): Menambahkan fitur pada Recycle Bin untuk menghapus data secara permanen (hard delete) yang sudah di-soft delete lebih dari 30 hari, dan memberikan flash message.

b. (Bulk Action): Menambahkan fitur aksi massal (bulk action) di Recycle Bin. Fitur ini harus mencakup Checkbox di setiap baris, tombol "Select All", dan dropdown aksi untuk "Restore Selected" (Pulihkan Pilihan) atau "Delete Selected" (Hapus Permanen Pilihan).

---

### Soal 4
**Deskripsi Soal** 
a. (Sanitizer): Meng-upgrade class Sanitizer yang sudah ada dengan 3 method baru: phone(), name(), dan alphanumeric().
b. (DateHelper): Membuat class helper baru DateHelper.php dengan 5 method statis: format(), age(), diffHuman(), toMysql(), dan isWeekend().

### Soal 5
**Deskripsi Soal** 
Mengimplementasikan perlindungan Cross-Site Request Forgery (CSRF). Ini mencakup pembuatan class Csrf.php, menyisipkan token di form, dan memvalidasi token saat POST request menggunakan Csrf::verifyOrFail(). Tes harus dilakukan menggunakan file HTML eksternal (test_csrf.html) yang serangannya harus gagal (Forbidden 403).

---

## Jawaban 

**SS Hasil Output**

---

1. Tampilan awal memiliki beberapa fitur pada bagian halaman depannya.

![Tampilan-1](tampilan-1.png)

Menunjukkan rule required() bekerja saat form dikosongkan. Maka penting untuk mengisi semua form yang ada pada bagian tambah kegiatan

![Tampilan-2](tampilan-2.png)

Menunjukkan rule unique() bekerja saat ada data duplikat. Tidak boleh ada data yang duplikat apabila ada maka dia akan memberikan tanda bahwa kegiatan tersebut sudah ada.

![tampilan-3](tampilan-3.png)

---

2. Ini membuktikan KegiatanFactory berhasil "memproduksi" data sesuai kriteria. Apabila kita masuk ke file test_factory.php akan terampil seperti itu untuk membuktikan apakah sudah benar produksi datanya. Menunjukkan 3 method (by_type, by_organizer, date_range) sukses mengambil data dari model.

![tampilan-4](tampilan-4.png)

![tampilan-5](tampilan-5.png)

---

3. Ini membuktikan fitur soft delete, auto-delete, dan bulk action berjalan.

Menunjukkan Soft Delete (memindahkan ke deleted_at) berfungsi. Hapus data terlebih dahulu dan setelah itu ada muncul di bagian atas "Data berhasil dihapus (soft delete)

![tampilan-6](tampilan-6.png)

![tampilan-7](tampilan-7.png)

Bukti visual tombol "Bersihkan Data Lama" (Tugas 3.A) dan Checkbox Aksi Massal (Tugas 3.B) telah terpasang. Data berhasil dihapus dan tersimpan di recyle bin lalu ada semacam untuk ceklist data dan aksi massal yang berisi pulihkan data atau ingin menghapus permanen.

![tampilan-8](tampilan-8.png)

![tampilan-9](tampilan-9.png)

---

4. Ini membuktikan class Sanitizer dan DateHelper berfungsi.

Mencoba menambah data lagi namun dengan nama penanggung jawab yang berisi angka dan huruf berfungsi menguji coba apakah helper classes berhasil dengan Sanitizer::name() berhasil membersihkan input Dr. J4n3 D0e!@. Setelah ditambahkan angka pada tabel bagian penanggung jawab menghilnag jadi Dr. Jn De.

![tampilan-10](tampilan-10.png)

![tampilan-11](tampilan-11.png)


Kelima method (format, age, diffHuman, toMysql, isWeekend) lolos tes.

![tampilan-12](tampilan-12.png)

---

5. Ini membuktikan sistem keamanan CSRF berhasil memblokir serangan.

![tampilan-13](tampilan-13.png)

![tampilan-14](tampilan-14.png)

(Error "Token... tidak valid"): Bukti UTAMA. Csrf::verifyOrFail() sukses memblokir serangan POST dari file test_csrf.html yang tidak memiliki token.

![tampilan-17](tampilan-17.png)

---

6. Segala fitur dan fungsionalis dari web yang telah di buat dengan tema Manajemen Kegiatan ITKM

Pada tampilan awal terdapat banyak fitur dari tambah kegiatan, recycle bin, tabel aksi, halaman tabel, dan tipe-tipe kegiatan.

![tampilan-18](tampilan-18.png)

Kita mulai dari menambah data isi semua sesuai dengan form yang ada, lalu klik simpan.

![tampilan-19](tampilan-19.png)

Setelah berhasil ditambahkan maka akan muncul "Data berhasil ditambahkan!" dan akan muncul menjadi id no 1.

![tampilan-20](tampilan-20.png)

Apabila ingin mengupdate data, pastikan tidak ada data yang duplikat apabila ada maka akan muncul "Gagal Update" karena data telah digunakan.

![tampilan-21](tampilan-21.png)

Disini kita mencoba mengupdate nama penanggung Jawab, lalu klik update.

![tampilan-22](tampilan-22.png)

Setelah berhasil di update pada halaman depan akan muncul "Data berhasil diupdate" di bagian atas, dan pada tabel deskripsi pun bagian penanggung jawan telah berubah.

![tampilan-23](tampilan-23.png)

Masuk ke aksi bagian peserta, berguna untuk mengisi peserta pada kegiatna tersebut. bisa memasukkan nama dan email lalu klik simpan peserta.

![tampilan-24](tampilan-24.png)

Setelah berhasil ditambahkan, maka akan muncul "Peserta berhasil ditambahlan" lalu pada tabel pun sudah terinput data peserta pada kegiatan tersebut.

![tampilan-25](tampilan-25.png)

Pada bagian tabel aksi terdapat fitur hapus, apabila ingin menghapus data, maka akan muncul keterangan apakah yakin untuk menghapus sebagai konfirmasi atas tindakan kita.

![tampilan-26](tampilan-26.png)

Setelah berhasil dihapus muncul "Data berhasil dihapus (soft delete)" sebagai keterangan bahwa data yang kita hapus masih ada di recycle bin.

![tampilan-27](tampilan-27.png)

Masuk ke bagian Recycle Bin. Pada bagian ini terdapat "Bersihkan Data Lama (> 30 hari)" dengan isi data-data yang telah lebih 30 hari akan terhapus. Ada data yang baru saja dihapus, dan dropdown pilihan aksi yang berisi pullihkan dan hapus permanen, lalu terakhir terapkan.

![tampilan-28](tampilan-28.png)

Apabila memilih memulihkan, maka akan muncul keterangan "1 data berhasil dipulihkan".

![tampilan-29](tampilan-29.png)

Namun, apabila memilih menghapus permanen, maka akan muncul keterangan "1 data berhasil dihapus permanen".

![tampilan-30](tampilan-30.png)

Setelah itu klik terapkan akan muncul konfirmasi lagi akan tindakan kita.

![tampilan-31](tampilan-31.png)

Kembali kehalaman utama, maka data yang tadi dipulihkan berhasil dipulihkan.

![tampilan-32](tampilan-32.png)

Pada bagian fitur tipe kita bisa memilih, setelah itu akan memunculkan kegiatan yang sesuai dengan tipe yang kita inginkan.

![tampilan-33](tampilan-33.png)

---

## Web yang dijalankan 

Aplikasi ini adalah sistem berbasis web yang dibangun menggunakan PHP dengan arsitektur MVC (Model-View-Controller) untuk mengelola data "Kegiatan". Fungsi utamanya adalah untuk melakukan CRUD (Create, Read, Update, Delete) data kegiatan.

Untuk meningkatkan fungsionalitas dan keamanan sesuai spesifikasi Tugas Week 7, aplikasi ini dilengkapi beberapa fitur lanjutan:

1.  Halaman Daftar Canggih: Halaman utama memiliki fitur pencarian (search) nama kegiatan, pengurutan data (sorting) berdasarkan kolom, dan pagination (pembagian halaman) yang semuanya diproses di sisi server.

2. Validasi Server-Side (Tugas 1): Sistem menggunakan Class Validator terpusat untuk menolak input yang tidak valid. Contohnya, 'Nama Kegiatan' wajib diisi dan harus unik (dicek ke database), dan 'Tanggal' harus memiliki format yang benar.

3. Soft Delete & Recycle Bin Canggih (Tugas 3): Data tidak dihapus permanen. Fitur 'Hapus' hanya akan memindahkan data ke "Recycle Bin" (Soft Delete). Halaman Recycle Bin kini dilengkapi fitur:
    - Auto-Delete (membersihkan data > 30 hari).
    - Bulk Action (memulihkan atau menghapus banyak data sekaligus via checkbox).

4. Perlindungan Keamanan CSRF (Tugas 5): Seluruh form (POST request) kini dilindungi oleh sistem token keamanan (CSRF Token). Sistem akan memverifikasi setiap request dan menolak kiriman data yang berasal dari sumber tidak terpercaya.

5. Modul Lanjutan (Helper & Factory): Aplikasi ini juga menerapkan design pattern dan helper class untuk kode yang lebih bersih, mencakup:
    - Helper Classes (Tugas 4): Penggunaan Sanitizer (membersihkan input nama dari karakter aneh) dan DateHelper (untuk memformat dan memanipulasi tanggal).
    - Factory Pattern (Tugas 2): Implementasi KegiatanFactory untuk "memproduksi" (mengambil) data berdasarkan kriteria spesifik, seperti berdasarkan tipe kegiatan atau rentang tanggal.