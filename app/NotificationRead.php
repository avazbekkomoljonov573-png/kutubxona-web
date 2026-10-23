<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NotificationRead extends Model
{
    protected $fillable = [
        'user_id',
        'notif_key',
        'read_at',
    ];

    protected $dates = [
        'read_at',
    ];
}