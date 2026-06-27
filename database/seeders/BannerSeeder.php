<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'image_url' => 'hero-model.jpg',
                'title' => 'Rajut Modern.<br />Elegan Setiap Hari.',
                'description' => 'Saputra Rajoet menghadirkan koleksi rajut premium dengan desain yang timeless untuk wanita modern Indonesia.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'image_url' => 'about-hero.jpg',
                'title' => 'Kualitas Premium.<br />Kenyamanan Utama.',
                'description' => 'Dibuat dari benang pilihan oleh pengrajin lokal berpengalaman untuk memastikan kelembutan di setiap helai.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'image_url' => 'about-stack.jpg',
                'title' => 'Lokal Pride.<br />Karya Bandung.',
                'description' => 'Bangga menggunakan produk buatan Indonesia. Setiap jahitan adalah cerita tentang kebanggaan dan dedikasi.',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(['title' => $banner['title']], $banner);
        }
    }
}
