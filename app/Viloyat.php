<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Viloyat extends Model
{
    // Laravel 'viloyats' jadvalini qidirmasligi uchun jadval nomini ko'rsatamiz:
    protected $table = 'viloyatlar';

    protected $fillable = ['nomi'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}