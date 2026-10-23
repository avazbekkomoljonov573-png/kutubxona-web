<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Avval viloyatlarni yaratamiz
        $this->call(ViloyatSeeder::class);

        // 2. Keyin foydalanuvchilarni (faqat 1 marta!)
        $this->call(UserSeeder::class);
    }
}