# Website Profil UBSI Kampus Purwokerto

Proyek Laravel 13, Blade, dan Tailwind CSS. ZIP ini menyertakan aset CSS dan JavaScript siap pakai, foto kampus, dan seeder konten awal untuk MySQL.

## Menjalankan proyek

Siapkan PHP 8.3+ dengan ekstensi "pdo_mysql" dan Composer. Nyalakan MySQL di Laragon, ekstrak ZIP, lalu buka terminal di folder "UBSI-Purwokerto" yang berisi "artisan". Jalankan berurutan:

    composer install
    php artisan migrate --seed
    php artisan serve

Composer menyiapkan .env dan APP_KEY. Konfigurasi awal memakai MySQL 127.0.0.1:3306 dengan akun root dan kata sandi kosong. Jika pengaturan MySQL berbeda, edit DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, atau DB_PASSWORD di .env setelah Composer selesai dan sebelum migrasi.

Jika Laravel menawarkan membuat database "profile_bsi_purwokerto", pilih Yes. Bila akun MySQL tidak punya izin membuat database, buat database itu melalui HeidiSQL atau minta akses ke database yang sudah tersedia.

Buka http://127.0.0.1:8000/. Berikutnya cukup nyalakan MySQL dan jalankan "php artisan serve". Tekan Ctrl+C untuk menghentikan server PHP.

## Masuk ke panel admin

Buka terminal kedua dari folder proyek. Jalankan "php artisan admin:create" dan isi nama, email, serta kata sandi yang diminta. Setelah itu buka http://127.0.0.1:8000/admin.

Untuk memakai fitur unggah gambar dari admin, jalankan "php artisan storage:link" satu kali. Jika Windows menolak pembuatan link, jalankan dari terminal dengan hak yang sesuai.

## Membangun ulang aset

Node.js hanya diperlukan saat mengubah atau membangun ulang CSS dan JavaScript. Sesudah Node.js tersedia, jalankan:

    npm.cmd ci
    npm.cmd run build

## Mengelola konten

- **Ringkasan:** jumlah konten, draf, berita terakhir diubah, dan akses cepat.
- **Profil kampus:** halaman/bagian profil. Tentang kampus sudah terbit; sejarah, visi-misi, dan pimpinan disimpan sebagai draf untuk dilengkapi.
- **Banner utama:** judul, ringkasan, foto, dan tombol. Jika ada beberapa banner terbit, pengunjung dapat memilih melalui tombol nomor. Tidak ada perpindahan otomatis.
- **Bagian beranda:** judul, label kecil, isi, urutan, dan visibilitas tujuh bagian template. Kunci bagian dikunci agar template tidak rusak. Bagian tidak dapat ditambah/dihapus; dapat disembunyikan.
- **Program studi:** nama, slug, jenjang, ringkasan, isi, dan prospek karier (satu per baris).
- **Fasilitas:** judul, foto, ringkasan, dan keterangan.
- **Berita & kategori:** pengelolaan artikel dan kategori; pencarian serta filter tersedia pada halaman publik. Penghapusan kategori mempertahankan artikel tanpa kategori.
- **Agenda:** judul, waktu mulai/selesai dalam WIB, lokasi, deskripsi, dan foto. Beranda hanya menampilkan agenda yang waktu mulainya belum lewat hari ini; arsip lengkap tersedia di halaman Agenda.
- **Pendaftar:** buka `/admin/pendaftar` setelah login untuk melihat nama, nomor WhatsApp, asal sekolah dan program studi jika diisi, serta waktu pendaftaran. Klik nomor pendaftar untuk membuka WhatsApp.
- **Pengaturan situs:** nama situs, deskripsi, logo, alamat, email, telepon, WhatsApp, Google Maps, PMB, dan media sosial. Tautan sosial yang kosong tidak ditampilkan.

**Pendaftaran:** tombol **Daftar sekarang** membuka `/pendaftaran`. Setelah calon mahasiswa memberi persetujuan dan mengirim formulir, data disimpan lalu browser membuka nomor WhatsApp dari pengaturan situs dengan pesan siap kirim. Calon mahasiswa menekan **Kirim** di WhatsApp. Tautan portal PMB resmi tersedia untuk proses penerimaan Universitas BSI. Jalankan `php artisan migrate` jika memperbarui instalasi yang sudah ada.

**Publikasi:** konten hanya tampil jika status `Terbit`, opsi `Tampilkan konten` aktif, dan tanggal terbit sudah tiba. Tanggal mendatang menjadwalkan publikasi secara langsung saat halaman dikunjungi, tanpa cron/queue. Draf tidak tersedia lewat URL maupun sitemap. Konten program studi/berita/agenda menggunakan slug unik; perubahan slug mengganti URL tanpa redirect otomatis. Urutan lebih kecil muncul lebih awal; tanggal terbit terbaru menjadi urutan kedua. Bagian berita/agenda di beranda hilang jika belum ada konten yang memenuhi syarat.

**Editor:** gunakan Markdown sederhana: `## Subjudul`, `**huruf tebal**`, dan `- item daftar`. Tombol **Pratinjau teks** menampilkan isi yang sudah diproses tanpa menyimpan. HTML mentah dibuang dan tautan berbahaya ditolak. Simpan perubahan untuk memperbarui website.

**Gambar:** JPG/PNG/WebP maksimal 5 MB untuk konten, 2 MB untuk logo. Tambahkan deskripsi gambar untuk aksesibilitas. Upload pengganti menghapus file unggahan lama; foto bawaan di `public/images` tidak dihapus. Backup database dan `storage/app/public` bersama-sama untuk menyimpan seluruh konten.

## Pemeriksaan

```powershell
php artisan test
npm.cmd run build
php artisan view:cache
```

Tes fitur memeriksa halaman publik/admin, autentikasi dan pembatasan login, publikasi, draf/tersembunyi/terjadwal, pencarian/kategori/pagination, slug, upload, editor, pengaturan, agenda, urutan beranda, dan pembuatan admin. Tes tidak menggunakan atau menghapus database pengembangan/MySQL.

## Referensi & aset

- Identitas, kontak, fasilitas, logo, dan foto: https://bsi.ac.id/Cabang-ubsi-purwokerto
- Program studi, prospek karier, dan rujukan PMB: https://bsi.today/purwokerto/
- Portal PMB: https://pmbubsi.id/ (juga ditautkan dari https://bsi.ac.id/)
- Inspirasi susunan informasi: https://www.its.ac.id/ dan https://ugm.ac.id/id/
- Font Plus Jakarta Sans: Google Fonts, lisensi SIL Open Font License dalam `public/fonts/OFL.txt`. Font dan gambar disimpan lokal.

Pemetaan foto resmi: gedung `EEQX150Etrj0huhlTTL7X8txqVZCGJ82n04vMtKn.jpg`, ruang dosen `1NnEFYPgPyT0yD3MsdN5fngyOfA9mZ5rK115dJ3L.jpg`, aula `ZUUKncQAdnIp6h0GTO8R8vqHzS1CTVlTDLR5mQ5x.jpg`, ruang kelas `TUqyi80EnsN55YXuiPLqpTcokLaVTGeiRV05um5q.jpg`, laboratorium `3BZBTiSqD4tTos0k6zIccwFRYmeKwOgOEDiMTcF2.jpg`, perpustakaan `FVbPgyIGGrbh26s87vZPJxIE6r2G5zyUXrMdAR9u.jpg`; semuanya berada di `https://bsi.ac.id/storage/kampus/`.

Tidak ada statistik, testimoni, berita, biaya, atau agenda rekaan. Informasi prodi berasal dari laman informasi kampus; ketersediaan penerimaan terkini perlu dikonfirmasi kepada kampus. Akreditasi institusi tidak diasumsikan sebagai akreditasi setiap prodi. Pemakaian logo/foto untuk publikasi harus sesuai kewenangan pengelola kampus.

Untuk hosting PHP/MySQL nantinya: document root `public`, HTTPS, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai domain, dan kredensial database server yang benar. Website belum dipublikasikan ke internet.
