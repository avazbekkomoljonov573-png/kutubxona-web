<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sozlama extends Model
{
    protected $table = 'sozlamalar';

    protected $fillable = [
        'kutubxona_nomi', 'kutubxona_manzil', 'kutubxona_rasmi', 'kutubxona_lat', 'kutubxona_lng',
        'maktab_nomi', 'maktab_manzil', 'maktab_rasmi', 'maktab_lat', 'maktab_lng',
    ];
}