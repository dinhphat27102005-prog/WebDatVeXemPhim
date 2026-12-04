<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Chạy lệnh: php artisan db:seed
     */
    public function run(): void
    {
        // Nạp toàn bộ dữ liệu mẫu cho hệ thống MOVANA Cinema
        $this->call([
            MovanaCinemaSeeder::class,
        ]);
    }
}