<?php

namespace App\Support;

use App\Models\{Banner, Category, Event, Facility, HomeSection, Page, Post, Program};

class ContentResources
{
    public static function all(): array
    {
        return [
            'profil' => ['label' => 'Profil kampus', 'model' => Page::class, 'description' => 'Perkenalan, sejarah, visi-misi, dan pimpinan kampus.'],
            'banner' => ['label' => 'Banner utama', 'model' => Banner::class, 'description' => 'Pesan dan foto pertama yang menyambut pengunjung.'],
            'beranda' => ['label' => 'Bagian beranda', 'model' => HomeSection::class, 'description' => 'Atur judul, isi, urutan, dan visibilitas bagian beranda.'],
            'program-studi' => ['label' => 'Program studi', 'model' => Program::class, 'description' => 'Informasi jenjang, perkuliahan, dan prospek karier.'],
            'fasilitas' => ['label' => 'Fasilitas', 'model' => Facility::class, 'description' => 'Ruang dan fasilitas pendukung kegiatan kampus.'],
            'berita' => ['label' => 'Berita', 'model' => Post::class, 'description' => 'Kabar, pencapaian, dan cerita dari kampus.'],
            'agenda' => ['label' => 'Agenda', 'model' => Event::class, 'description' => 'Jadwal kegiatan dan acara kampus.'],
            'kategori' => ['label' => 'Kategori berita', 'model' => Category::class, 'description' => 'Kelompokkan berita agar mudah ditemukan.'],
        ];
    }

    public static function get(string $key): array
    {
        return self::all()[$key] ?? abort(404);
    }
}
