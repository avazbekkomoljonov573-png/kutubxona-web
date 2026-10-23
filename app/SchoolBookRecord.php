<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SchoolBookRecord extends Model
{
    protected $table = 'school_book_records';

    protected $fillable = [
        'sinf',
        'sinf_harfi',
        'ism_familiya',
        'kitoblar_soni',
        'berilgan_sana',
        'qabul_sana',
        'izoh',
        'batch_key',
    ];
}