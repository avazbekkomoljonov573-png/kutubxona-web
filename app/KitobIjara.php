<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KitobIjara extends Model
{
    protected $table = 'kitob_ijaralari';

    protected $fillable = [
        'user_id', 'kitob_id', 'olingan_vaqt', 'qaytarish_vaqti', 'haqiqiy_qaytarilgan_vaqt', 'status'
    ];

    // Bu ijara qaysi kitobga tegishli ekanligini bog'laymiz
    public function kitob()
    {
        return $this->belongsTo(Kitob::class, 'kitob_id');
    }

    // Bu ijara qaysi foydalanuvchiga tegishli ekanligini bog'laymiz
    public function foydalanuvchi()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}