<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ActivityLog;

class HistoryController extends Controller
{
    protected function tabGuruhlari(): array
    {
        // O'quvchi uchun faqat o'ziga tegishli 3 ta bo'lim ko'rinadi
        return [
            'barchasi'    => ['label' => 'Barchasi',                 'icon' => 'fa-list',          'color' => '#6c757d'],
            'book_sold'   => ['label' => 'Sotib olingan kitoblar',    'icon' => 'fa-shopping-cart', 'color' => '#1cc88a'],
            'book_arinda' => ['label' => 'Arindaga olingan kitoblar', 'icon' => 'fa-hand-holding',  'color' => '#f0883e'],
            'profile'     => ['label' => 'Profil',                   'icon' => 'fa-user-circle',   'color' => '#9db4f5'],
        ];
    }

    public function index(Request $request)
    {
        $tabGuruhlari = $this->tabGuruhlari();

        $bolim = $request->input('bolim', 'barchasi');
        if (! array_key_exists($bolim, $tabGuruhlari)) {
            $bolim = 'barchasi';
        }

        $amal = $request->input('amal');
        $sana = $request->input('sana');

        $baseQuery = ActivityLog::where('user_id', auth()->id());

        $query = (clone $baseQuery)->latest();
        if ($bolim !== 'barchasi') {
            $query->where('turi', $bolim);
        }
        if ($amal) {
            $query->where('amal', $amal);
        }
        if ($sana) {
            $query->whereDate('created_at', $sana);
        }

        $logs = $query->paginate(15)->appends($request->query());

        // Har bir tab yonidagi son (amal/sana filtri hisobga olinadi, bolim esa yo'q)
        $tabSoni = [];
        foreach ($tabGuruhlari as $key => $info) {
            $countQuery = (clone $baseQuery);
            if ($key !== 'barchasi') {
                $countQuery->where('turi', $key);
            }
            if ($amal) {
                $countQuery->where('amal', $amal);
            }
            if ($sana) {
                $countQuery->whereDate('created_at', $sana);
            }
            $tabSoni[$key] = $countQuery->count();
        }

        // Joriy bo'lim statistikasi (filtrlarsiz)
        $bolimBase = $bolim === 'barchasi'
            ? (clone $baseQuery)
            : (clone $baseQuery)->where('turi', $bolim);

        $bolimJami    = (clone $bolimBase)->count();
        $bolimBugungi = (clone $bolimBase)->whereDate('created_at', now())->count();

        return view('student.history', compact(
            'tabGuruhlari', 'tabSoni', 'bolim', 'logs', 'bolimJami', 'bolimBugungi'
        ));
    }
} 