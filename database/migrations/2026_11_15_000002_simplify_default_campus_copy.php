<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            ['banners', 'selamat-datang', 'title', 'Masa depanmu, dimulai di sini.', 'Universitas BSI Kampus Purwokerto'],
            ['banners', 'selamat-datang', 'excerpt', 'Temukan ruang untuk belajar, berkarya, dan menyiapkan masa depan bersama Universitas Bina Sarana Informatika Kampus Purwokerto.', 'Informasi program studi, fasilitas kampus, dan penerimaan mahasiswa baru.'],
            ['pages', 'tentang-kampus', 'title', 'Kampus untuk langkah berikutnya.', 'UBSI Kampus Purwokerto'],
        ] as [$table, $slug, $field, $old, $new]) {
            DB::table($table)->where('slug', $slug)->where($field, $old)->update([$field => $new]);
        }

        $sections = [
            'introduction' => ['Langkah besar berawal dari sini.', 'KENALI KAMPUS KITA', 'Di Purwokerto, perjalanan belajarmu punya tempat. Kenali Universitas Bina Sarana Informatika, pilihan program studi, dan lingkungan kampus untuk mengembangkan potensi diri.', 'Profil Kampus', 'Universitas Bina Sarana Informatika Kampus Purwokerto berlokasi di Jl. DR Bunyamin No. 106, Pabuwaran, Purwokerto.'],
            'benefits' => ['Belajar. Berkarya. Bertumbuh.', 'RUANG UNTUK POTENSIMU', "### Pilihan pendidikan vokasi\nKenali program Diploma Tiga Sistem Informasi dan Teknologi Komputer di Kampus Purwokerto.\n\n### Fasilitas pendukung belajar\nJelajahi ruang kelas, laboratorium, perpustakaan, dan fasilitas kampus lainnya.\n\n### Langkah awal yang mudah\nAkses informasi dan pendaftaran melalui portal PMB resmi Universitas BSI.", 'Keunggulan Kampus', "### Pendidikan vokasi\nProgram Diploma Tiga Sistem Informasi dan Teknologi Komputer.\n\n### Fasilitas belajar\nRuang kelas, laboratorium, dan perpustakaan.\n\n### Informasi penerimaan\nHubungi tim kampus untuk informasi pendaftaran."],
            'programs' => ['Temukan bidang yang kamu suka.', 'PROGRAM STUDI', 'Mulai perjalananmu di dunia teknologi. Jelajahi program studi dan peluang karier yang ingin kamu tuju.', 'Program Studi', null],
            'facilities' => ['Tempat ide menjadi karya.', 'FASILITAS KAMPUS', 'Intip ruang-ruang yang akan menemani perjalanan belajarmu di Kampus Purwokerto.', 'Fasilitas Kampus', null],
            'news' => ['Kabar & cerita kampus.', 'BERITA TERBARU', 'Cerita, kegiatan, dan informasi terbaru dari komunitas kampus.', 'Berita Kampus', null],
            'events' => ['Sampai jumpa di kampus.', 'AGENDA TERDEKAT', 'Temukan kegiatan kampus yang akan datang.', 'Agenda Kampus', null],
            'cta' => ['Siap memulai cerita barumu?', 'MASA DEPAN MENUNGGUMU', 'Kenali pilihan studimu dan ambil langkah pertama bersama UBSI Kampus Purwokerto.', 'Pendaftaran Mahasiswa Baru', null],
        ];

        foreach ($sections as $slug => [$oldTitle, $oldExcerpt, $oldBody, $title, $body]) {
            foreach (['title' => [$oldTitle, $title], 'excerpt' => [$oldExcerpt, null], 'body' => [$oldBody, $body]] as $field => [$old, $new]) {
                DB::table('home_sections')->where('slug', $slug)->where($field, $old)->update([$field => $new]);
            }
        }
    }

    public function down(): void
    {
        // Keep editorial changes when rolling back the application.
    }
};
