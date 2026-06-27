<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProductSeeder::class,
            SettingSeeder::class,
            BannerSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'admin@fashionrajut.com'],
            [
                'name' => 'Admin Fashion',
                'password' => bcrypt('password'),
                'is_admin' => true,
            ]
        );
    }
}
