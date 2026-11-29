<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Gom vao mot transaction de seed nhanh hon (dac biet voi SQLite)
        DB::transaction(fn () => $this->call([
            UserSeeder::class,
            CatalogSeeder::class,
            BannerSeeder::class,
            OrderSeeder::class,
        ]));
    }
}
