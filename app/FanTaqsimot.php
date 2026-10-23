<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Bitta guruhga (sinf + sinf_harfi) fan bo'yicha necha nusxa kitob
 * berilganini qayd etadi. FanFond dagi qoldiqni hisoblash uchun ishlatiladi.
 */
class FanTaqsimot extends Model
{
    protected $table = 'fan_taqsimotlari';

    protected $fillable = [
        'sinf',
        'sinf_harfi',
        'fan_nomi',
        'berilgan_soni',
        'oquvchilar_soni',
        'sana',
        'batch_key',
    ];

    protected $casts = [
        'sana' => 'date',
    ];
}