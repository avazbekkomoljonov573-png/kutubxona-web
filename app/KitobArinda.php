<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KitobArinda extends Model
{
    protected $table = 'kitob_arindalar'; // <-- shu qatorni qo'shing/tekshiring

    protected $fillable = [
        'user_id',
        'kitob_id',
        'berilgan_sana',
        'qaytarilgan_sana',
        'qaytarish_muddati',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kitob()
    {
        return $this->belongsTo(Kitob::class, 'kitob_id');
    }
}