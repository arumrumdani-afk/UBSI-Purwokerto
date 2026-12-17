<?php

namespace Database\Seeders;

use App\Models\{Banner, Category, Facility, HomeSection, Page, Program, SiteSetting};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        SiteSetting::firstOrCreate(['id' => 1], [
            'site_name' => 'Universitas Bina Sarana Informatika — Kampus Purwokerto',
            'short_name' => 'UBSI Purwokerto',
            'description' => 'Kenali UBSI Kampus Purwokerto: program studi, fasilitas, kehidupan kampus, dan informasi penerimaan mahasiswa baru.',
            'logo_path' => 'images/logo-bsi.webp',
            'address' => 'Jl. DR Bunyamin No. 106, Pabuwaran, Purwokerto, Jawa Tengah',
            'email' => 'kampus_k6@bsi.ac.id', 'phone' => '0822 6000 0851', 'whatsapp' => '6282260000851',
            'map_url' => 'https://www.google.com/maps/search/?api=1&query=Universitas+BSI+Purwokerto+Jl+HR+Bunyamin+106',
            'pmb_url' => 'https://pmbubsi.id/',
        ]);
        $official = 'https://bsi.ac.id/Cabang-ubsi-purwokerto';
        $admissions = 'https://bsi.today/purwokerto/';
        $public = ['status' => 'published', 'is_visible' => true, 'published_at' => now()];

        Banner::firstOrCreate(['slug' => 'selamat-datang'], $public + [
            'title' => 'Universitas BSI Kampus Purwokerto',
            'excerpt' => 'Informasi program studi, fasilitas kampus, dan penerimaan mahasiswa baru.',
            'image_path' => 'images/kampus-purwokerto.jpg', 'image_alt' => 'Gedung Universitas Bina Sarana Informatika Kampus Purwokerto',
            'link_label' => 'Jelajahi program studi', 'link_url' => null, 'source_url' => $admissions,
        ]);
        $sections = [
            ['introduction', 'Profil Kampus', null, 'Universitas Bina Sarana Informatika Kampus Purwokerto berlokasi di Jl. DR Bunyamin No. 106, Pabuwaran, Purwokerto.', 'images/ruang-kelas.jpg'],
            ['benefits', 'Keunggulan Kampus', null, "### Pendidikan vokasi\nProgram Diploma Tiga Sistem Informasi dan Teknologi Komputer.\n\n### Fasilitas belajar\nRuang kelas, laboratorium, dan perpustakaan.\n\n### Informasi penerimaan\nHubungi tim kampus untuk informasi pendaftaran.", null],
            ['programs', 'Program Studi', null, null, null],
            ['facilities', 'Fasilitas Kampus', null, null, null],
            ['news', 'Berita Kampus', null, null, null],
            ['events', 'Agenda Kampus', null, null, null],
            ['cta', 'Pendaftaran Mahasiswa Baru', null, null, null],
        ];
        foreach ($sections as $order => [$slug, $title, $excerpt, $body, $image]) {
            $displayOrder = match ($slug) { 'benefits' => 0, 'introduction' => 1, default => $order };
            HomeSection::firstOrCreate(['slug' => $slug], $public + ['title' => $title, 'excerpt' => $excerpt, 'body' => $body, 'image_path' => $image, 'image_alt' => 'Ruang kelas UBSI Kampus Purwokerto', 'sort_order' => $displayOrder, 'link_label' => null, 'link_url' => null]);
        }
        Page::firstOrCreate(['slug' => 'tentang-kampus'], $public + [
            'title' => 'UBSI Kampus Purwokerto',
            'excerpt' => 'Universitas Bina Sarana Informatika — Kampus Purwokerto',
            'body' => "Universitas Bina Sarana Informatika Kampus Purwokerto merupakan bagian dari Universitas Bina Sarana Informatika. Kampus ini berlokasi di Jl. DR Bunyamin No. 106, Pabuwaran, Purwokerto.\n\nFasilitas yang tercantum pada laman resmi kampus meliputi ruang kelas, laboratorium, perpustakaan, aula, ruang dosen, ruang psikolog, ruang meeting, dan ruang konseling.\n\nTemukan informasi program studi dan penerimaan mahasiswa baru melalui halaman program studi atau hubungi kampus untuk informasi lebih lanjut.",
            'image_path' => 'images/kampus-purwokerto.jpg', 'image_alt' => 'Gedung UBSI Kampus Purwokerto', 'source_url' => $official,
        ]);
        foreach (['sejarah' => 'Sejarah kampus', 'visi-misi' => 'Visi dan misi', 'pimpinan' => 'Pimpinan kampus'] as $slug => $title) {
            Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'status' => 'draft', 'sort_order' => 10, 'body' => 'Lengkapi dengan informasi resmi kampus sebelum diterbitkan.']);
        }
        foreach ([
            ['sistem-informasi', 'Sistem Informasi', 'Menghubungkan teknologi dengan kebutuhan informasi.', "Pelajari pilihan pendidikan vokasi di bidang sistem informasi. Program ini tercantum dalam pilihan program studi Kampus Purwokerto pada laman informasi penerimaan mahasiswa baru BSI.\n\nHubungi kampus untuk memastikan ketersediaan kelas, kurikulum, dan informasi penerimaan terbaru.", "Network Administrator\nDatabase Administrator\nKonsultan IT\nSystem Analyst\nSoftware Developer"],
            ['teknologi-komputer', 'Teknologi Komputer', 'Mengenal komputer, jaringan, dan peluang di dunia teknologi.', "Jelajahi pilihan pendidikan vokasi di bidang teknologi komputer. Program ini tercantum dalam pilihan program studi Kampus Purwokerto pada laman informasi penerimaan mahasiswa baru BSI.\n\nHubungi kampus untuk memastikan ketersediaan kelas, kurikulum, dan informasi penerimaan terbaru.", "Enterprise Architecture Designer\nMobile Computing Developer\nNetwork & System Administrator\nTechnical Support\nDigitalpreneur"],
        ] as $order => [$slug, $title, $excerpt, $body, $careers]) {
            Program::firstOrCreate(['slug' => $slug], $public + ['title' => $title, 'degree' => 'D3', 'excerpt' => $excerpt, 'body' => $body, 'career_prospects' => $careers, 'sort_order' => $order, 'source_url' => $admissions]);
        }
        foreach ([['laboratorium', 'Laboratorium'], ['ruang-kelas', 'Ruang Kelas'], ['perpustakaan', 'Perpustakaan'], ['aula', 'Aula'], ['ruang-dosen', 'Ruang Dosen']] as $order => [$slug, $title]) {
            Facility::firstOrCreate(['slug' => $slug], $public + ['title' => $title, 'excerpt' => $title.' di UBSI Kampus Purwokerto.', 'image_path' => 'images/'.$slug.'.jpg', 'image_alt' => $title.' UBSI Kampus Purwokerto', 'source_url' => $official, 'sort_order' => $order]);
        }
        foreach (['Kabar Kampus', 'Prestasi', 'Kegiatan', 'Pengumuman'] as $name) Category::firstOrCreate(['name' => $name]);
    }
}
