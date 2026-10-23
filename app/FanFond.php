<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Davlat tomonidan sinf va fan bo'yicha kelgan kitoblar fondi.
 * Masalan: sinf=11, fan_nomi="Matematika", umumiy_soni=150
 */
class FanFond extends Model
{
    protected $table = 'fan_fondlari';

    protected $fillable = [
        'sinf',
        'fan_nomi',
        'umumiy_soni',
    ];
}