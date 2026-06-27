<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General — Kontak & WhatsApp
            ['key' => 'whatsapp_number', 'value' => '6281234567890', 'type' => 'string', 'group' => 'general'],
            ['key' => 'whatsapp_display', 'value' => '0812-3456-7890', 'type' => 'string', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'info@saputrarajoet.com', 'type' => 'string', 'group' => 'general'],
            ['key' => 'contact_address', 'value' => 'Bandung, Jawa Barat', 'type' => 'string', 'group' => 'general'],
            ['key' => 'operating_hours', 'value' => 'Senin–Sabtu, 08.00–20.00 WIB', 'type' => 'string', 'group' => 'general'],

            // Marketplace
            ['key' => 'shopee_handle', 'value' => 'Saputra Rajoet', 'type' => 'string', 'group' => 'marketplace'],
            ['key' => 'shopee_store_url', 'value' => 'https://shopee.co.id/saputrarajoet', 'type' => 'string', 'group' => 'marketplace'],
            ['key' => 'tiktok_handle', 'value' => 'Saputra Rajoet', 'type' => 'string', 'group' => 'marketplace'],
            ['key' => 'tiktok_shop_url', 'value' => 'https://shop.tiktok.com/saputrarajoet', 'type' => 'string', 'group' => 'marketplace'],
            ['key' => 'tiktok_account_url', 'value' => 'https://tiktok.com/@saputrarajoet', 'type' => 'string', 'group' => 'marketplace'],
            ['key' => 'instagram_handle', 'value' => '@saputrarajoet', 'type' => 'string', 'group' => 'marketplace'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/saputrarajoet', 'type' => 'string', 'group' => 'marketplace'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/saputrarajoet', 'type' => 'string', 'group' => 'marketplace'],

            // Content Home
            ['key' => 'home_hero_title', 'value' => 'Knitting the Future of Fashion', 'type' => 'string', 'group' => 'content_home'],
            ['key' => 'home_hero_subtitle', 'value' => 'High-quality knitwear for your everyday elegance.', 'type' => 'string', 'group' => 'content_home'],
            ['key' => 'home_promo_text', 'value' => 'Limited Edition Collection Available Now', 'type' => 'string', 'group' => 'content_home'],

            // Content Catalog
            ['key' => 'catalog_hero_title', 'value' => 'Katalog<br />Rajut Premium', 'type' => 'string', 'group' => 'content_catalog'],
            ['key' => 'catalog_hero_subtitle', 'value' => 'Temukan koleksi knitwear pilihan dengan desain modern, kualitas premium, dan kenyamanan setiap hari. Dibuat dengan cinta untuk melengkapi gaya Anda.', 'type' => 'text', 'group' => 'content_catalog'],

            // Content About
            ['key' => 'about_title', 'value' => 'Kisah Di Balik Setiap Simpul', 'type' => 'string', 'group' => 'content_about'],
            ['key' => 'about_teaser', 'value' => 'Kami berkomitmen menghadirkan rajut dengan kualitas terbaik, desain yang timeless, dan kenyamanan yang terasa di setiap helai. Setiap produk dibuat dengan detail dan ketelitian oleh pengrajin lokal berpengalaman.', 'type' => 'text', 'group' => 'content_about'],
            ['key' => 'about_full_content', 'value' => 'Saputra Rajut berdiri sejak tahun 2010...', 'type' => 'text', 'group' => 'content_about'],
            ['key' => 'about_story_title', 'value' => 'Dibuat dengan Hati,<br />Untuk Setiap Momen', 'type' => 'string', 'group' => 'content_about'],
            ['key' => 'about_story_content_1', 'value' => 'Saputra Rajoet berkomitmen menghadirkan produk rajut dengan kualitas terbaik, desain modern yang timeless, dan kenyamanan dalam setiap helai.', 'type' => 'text', 'group' => 'content_about'],
            ['key' => 'about_story_content_2', 'value' => 'Setiap produk dibuat dengan detail dan ketelitian oleh pengrajin lokal berpengalaman, menjadikan setiap rajut bukan hanya pakaian, tetapi juga cerita dan kebanggaan.', 'type' => 'text', 'group' => 'content_about'],
            ['key' => 'about_process_title', 'value' => 'Dari Benang Menjadi Karya', 'type' => 'string', 'group' => 'content_about'],
            ['key' => 'about_bandung_title', 'value' => 'Brand Rajut Lokal Asli Bandung', 'type' => 'string', 'group' => 'content_about'],
            ['key' => 'about_bandung_content', 'value' => 'Kami bangga menjadi bagian dari industri kreatif Indonesia. Setiap produk Saputra Rajoet dibuat di Bandung oleh pengrajin lokal berpengalaman, mendukung ekonomi lokal dan melestarikan seni merajut.', 'type' => 'text', 'group' => 'content_about'],

            // Content Contact
            ['key' => 'contact_hero_title', 'value' => 'Hubungi Kami', 'type' => 'string', 'group' => 'content_contact'],
            ['key' => 'contact_hero_subtitle', 'value' => 'Kami siap membantu Anda. Sampaikan pertanyaan, saran, atau masukan melalui form di bawah ini.', 'type' => 'text', 'group' => 'content_contact'],

            // Content Images (foto per halaman, diisi via Manajemen Konten)
            ['key' => 'catalog_hero_image', 'value' => '', 'type' => 'image', 'group' => 'content_images'],
            ['key' => 'about_hero_image', 'value' => '', 'type' => 'image', 'group' => 'content_images'],
            ['key' => 'contact_hero_image', 'value' => '', 'type' => 'image', 'group' => 'content_images'],
            ['key' => 'home_about_image', 'value' => '', 'type' => 'image', 'group' => 'content_images'],

            // SEO
            ['key' => 'site_title', 'value' => 'Saputra Rajoet - Premium Knitwear Shop', 'type' => 'string', 'group' => 'seo'],
            ['key' => 'meta_description', 'value' => 'Saputra Rajoet menyediakan pakaian rajut wanita berkualitas tinggi dengan desain modern dan nyaman.', 'type' => 'text', 'group' => 'seo'],
            ['key' => 'meta_keywords', 'value' => 'rajut, knitwear, saputra rajoet, fashion wanita, baju rajut', 'type' => 'string', 'group' => 'seo'],
            ['key' => 'favicon_url', 'value' => '/favicon.ico', 'type' => 'string', 'group' => 'seo'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
