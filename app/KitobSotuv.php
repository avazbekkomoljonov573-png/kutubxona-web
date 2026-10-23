<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KitobSotuv extends Model
{
    protected $table = 'kitob_sotuvlari';

    protected $fillable = [
        'user_id', 'kitob_id', 'sotilgan_vaqt', 'narxi'
    ];

    public function kitob()
    {
        return $this->belongsTo(Kitob::class, 'kitob_id');
    }

    public function foydalanuvchi()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}