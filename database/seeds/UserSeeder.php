<?php

use Illuminate\Database\Seeder;
use App\Viloyat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $toshkent = Viloyat::where('nomi', 'Toshkent shahri')->first();
        $samarqand = Viloyat::where('nomi', 'Samarqand')->first();

        DB::table('users')->insert([
            'name' => "Admin",
            'email' => "admin@admin.com",
            'password' => Hash::make('admin123'),
            'rol' => "admin",
            'viloyat' => $toshkent ? $toshkent->nomi : 'Toshkent shahri', // profil matnli ustuni uchun
            'viloyat_id' => $toshkent->id ?? null,
        ]);

        DB::table('users')->insert([
            'name' => "Damon Salavtore",
            'email' => "damon@admin.com",
            'password' => Hash::make('admin123'),
            'rol' => "admin",
            'viloyat' => $samarqand ? $samarqand->nomi : 'Samarqand', // profil matnli ustuni uchun
            'viloyat_id' => $samarqand->id ?? null,
        ]);
    }
}