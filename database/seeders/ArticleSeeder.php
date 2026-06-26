<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'icon' => '🩺',
                'category' => 'Persiapan Sunat',
                'title' => '7 Hal yang Perlu Dipersiapkan Sebelum Hari Sunat',
                'description' => 'Persiapan yang matang akan membuat proses sunat berjalan lancar dan pemulihan lebih cepat.',
                'published_at' => '2025-06-02',
                'read_minutes' => 5,
                'sort_order' => 1,
            ],
            [
                'icon' => '🌿',
                'category' => 'Pasca Sunat',
                'title' => 'Panduan Perawatan Luka Pasca Sunat Agar Cepat Sembuh',
                'description' => 'Tips merawat luka sunat di rumah agar tetap bersih, kering, dan terhindar dari infeksi.',
                'published_at' => '2025-05-28',
                'read_minutes' => 7,
                'sort_order' => 2,
            ],
            [
                'icon' => '❓',
                'category' => 'FAQ Kesehatan',
                'title' => 'Berapa Usia Ideal untuk Melakukan Sunat?',
                'description' => 'Dokter kami menjawab pertanyaan umum seputar usia terbaik dan kesiapan anak untuk disunat.',
                'published_at' => '2025-05-20',
                'read_minutes' => 4,
                'sort_order' => 3,
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}
