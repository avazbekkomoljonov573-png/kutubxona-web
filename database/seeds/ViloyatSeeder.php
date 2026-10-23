<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ViloyatSeeder extends Seeder
{
    public function run()
    {
        $viloyatlar = [
            'Toshkent shahri',
            'Toshkent viloyati',
            'Andijon',
            "Farg'ona",
            'Namangan',
            'Samarqand',
            'Buxoro',
            'Xorazm',
            'Navoiy',
            'Qashqadaryo',
            'Surxondaryo',
            'Jizzax',
            'Sirdaryo',
            "Qoraqalpog'iston",
        ];

        foreach ($viloyatlar as $nomi) {
            DB::table('viloyatlar')->insert([
                'nomi' => $nomi,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}