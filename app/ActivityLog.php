<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'turi', 'amal', 'sarlavha', 'tavsif', 'malumot',
        'subject_id', 'subject_type', 'user_id', 'user_name', 'restored',
    ];

    protected $casts = [
        'malumot'  => 'array',
        'restored' => 'boolean',
    ];

    /**
     * Har qanday joydan chaqiriladigan asosiy log yozish funksiyasi.
     *
     * ActivityLog::yoz('student', 'delete', 'O\'quvchi o\'chirildi',
     *      "Ism: {$user->name}, Email: {$user->email}", $user);
     */
    public static function yoz(string $turi, string $amal, string $sarlavha, ?string $tavsif = null, $subject = null)
    {
        return self::create([
            'turi'         => $turi,
            'amal'         => $amal,
            'sarlavha'     => $sarlavha,
            'tavsif'       => $tavsif,
            'malumot'      => $subject ? (is_array($subject) ? $subject : $subject->toArray()) : null,
            'subject_id'   => is_object($subject) ? ($subject->id ?? null) : null,
            'subject_type' => is_object($subject) ? get_class($subject) : null,
            'user_id'      => auth()->id(),
            'user_name'    => auth()->check() ? (auth()->user()->name ?? null) : null,
        ]);
    }

    /**
     * Berilgan "turi" uchun qaysi Eloquent model orqali tiklash mumkinligini qaytaradi.
     * Agar bu turdagi yozuvni tiklab bo'lmasa (masalan sotuv/arinda amallari), null qaytaradi.
     */
    public static function tiklanadiganModel(string $turi): ?string
    {
        $map = [
            'book_badiiy'   => \App\Kitob::class,
            'book_elektron' => \App\Kitob::class,
            'book_darslik'  => \App\Kitob::class,
            'student'       => \App\User::class,
            'school'        => \App\SchoolBookRecord::class,
            'fond'          => \App\FanFond::class,
        ];

        return $map[$turi] ?? null;
    }
}