<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Kitob extends Model
{
    // Modelga qaysi jadval bilan ishlashini aytamiz
    protected $table = 'kitoblar';

    // Bazaga birdaniga yozishga ruxsat berilgan ustunlar
 protected $fillable = [
    'nomi', 'muallif', 'turi', 'sotuvda', 'sotildi', 'narxi', 'umumiy_nusxa', 'bosh_nusxa', 'izoh', 'rasm', 'reyting', 'fayl'
];
}