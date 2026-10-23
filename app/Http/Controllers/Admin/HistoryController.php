<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\ActivityLog;

class HistoryController extends Controller
{
    protected function tabGuruhlari(): array
    {
        return [
            'barchasi'      => ['label' => 'Barchasi',           'icon' => 'fa-list',           'color' => '#6c757d'],
            'student'       => ['label' => "O'quvchilar",        'icon' => 'fa-user-graduate',  'color' => '#4dabf7'],
            'profile'       => ['label' => 'Profillar',          'icon' => 'fa-user-circle',    'color' => '#9db4f5'],
            'book_badiiy'   => ['label' => 'Badiiy kitoblar',    'icon' => 'fa-feather-alt',    'color' => '#f6c23e'],
            'book_elektron' => ['label' => 'Elektron kitoblar',  'icon' => 'fa-laptop-code',    'color' => '#36b9cc'],
            'book_darslik'  => ['label' => 'Darslik kitoblar',   'icon' => 'fa-book',           'color' => '#e74c3c'],
            'book_sold'     => ['label' => 'Sotilgan kitoblar',  'icon' => 'fa-shopping-cart',  'color' => '#1cc88a'],
            'book_arinda'   => ['label' => 'Arindagi kitoblar',  'icon' => 'fa-hand-holding',   'color' => '#f0883e'],
            'school'        => ['label' => 'Maktab',             'icon' => 'fa-school',         'color' => '#e74c3c'],
            'fond'          => ['label' => 'Fan fondi',          'icon' => 'fa-boxes',          'color' => '#e74c3c'],
        ];
    }

    public function index(Request $request)
    {
        $tabGuruhlari = $this->tabGuruhlari();

        // Blade 'bolim' nomli GET parametrini ishlatadi (avval 'turi' edi)
        $bolim = $request->input('bolim', 'barchasi');
        if (! array_key_exists($bolim, $tabGuruhlari)) {
            $bolim = 'barchasi';
        }

        $amal = $request->input('amal');
        $sana = $request->input('sana');
        $search = trim((string) $request->input('search', ''));

        $query = ActivityLog::query()->latest();

        if ($bolim !== 'barchasi') {
            $query->where('turi', $bolim);
        }
        if ($amal) {
            $query->where('amal', $amal);
        }
        if ($sana) {
            $query->whereDate('created_at', $sana);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('sarlavha', 'like', "%{$search}%")
                  ->orWhere('tavsif', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20)->appends($request->query());

        // Har bir tab yonidagi sonlar (amal/sana/search filtrlari inobatga olinadi, bolim esa yo'q)
        $tabSoni = [];
        foreach ($tabGuruhlari as $key => $info) {
            $countQuery = ActivityLog::query();
            if ($key !== 'barchasi') {
                $countQuery->where('turi', $key);
            }
            if ($amal) {
                $countQuery->where('amal', $amal);
            }
            if ($sana) {
                $countQuery->whereDate('created_at', $sana);
            }
            if ($search !== '') {
                $countQuery->where(function ($q) use ($search) {
                    $q->where('sarlavha', 'like', "%{$search}%")
                      ->orWhere('tavsif', 'like', "%{$search}%");
                });
            }
            $tabSoni[$key] = $countQuery->count();
        }

        // Joriy tanlangan bo'lim uchun statistik kartalar (filtrlarsiz, faqat bo'lim bo'yicha)
        $bolimBase = $bolim === 'barchasi'
            ? ActivityLog::query()
            : ActivityLog::where('turi', $bolim);

        $bolimJami       = (clone $bolimBase)->count();
        $bolimBugungi    = (clone $bolimBase)->whereDate('created_at', now())->count();
        $bolimOchirilgan = (clone $bolimBase)->where('amal', 'delete')->count();
        $bolimQoshilgan  = (clone $bolimBase)->whereIn('amal', ['create', 'register', 'buy'])->count();

        return view('admin.history', compact(
            'tabGuruhlari', 'tabSoni', 'bolim', 'logs',
            'bolimJami', 'bolimBugungi', 'bolimOchirilgan', 'bolimQoshilgan'
        ));
    }

    public function export(Request $request)
    {
        $query = ActivityLog::query()->latest();

        $bolim = $request->input('bolim', 'barchasi');
        if ($bolim !== 'barchasi') {
            $query->where('turi', $bolim);
        }
        if ($amal = $request->input('amal')) {
            $query->where('amal', $amal);
        }
        if ($sana = $request->input('sana')) {
            $query->whereDate('created_at', $sana);
        }
        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('sarlavha', 'like', "%{$search}%")
                  ->orWhere('tavsif', 'like', "%{$search}%");
            });
        }

        $logs = $query->get();
        $filename = 'tarix-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $callback = function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Vaqt', 'Bo\'lim', 'Amal', 'Sarlavha', 'Tavsif', 'Kim bajardi']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i'),
                    $log->turi,
                    $log->amal,
                    $log->sarlavha,
                    $log->tavsif,
                    $log->user_name ?? 'Tizim',
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function restore(ActivityLog $log)
    {
        if ($log->amal !== 'delete') {
            return back()->with('error', "Faqat o'chirilgan yozuvlarni tiklash mumkin.");
        }

        if ($log->restored) {
            return back()->with('error', 'Bu yozuv allaqachon tiklangan.');
        }

        $modelClass = ActivityLog::tiklanadiganModel($log->turi);

        if (! $modelClass || ! $log->malumot) {
            return back()->with('error', "Bu turdagi yozuvni tiklab bo'lmaydi.");
        }

        $data = $log->malumot;
        unset($data['id'], $data['created_at'], $data['updated_at']);

        // O'quvchi (student) uchun — email allaqachon band bo'lsa, tiklab bo'lmaydi
        if ($modelClass === \App\User::class && !empty($data['email'])
            && \App\User::where('email', $data['email'])->exists()) {
            return back()->with('error', "Tiklab bo'lmadi: {$data['email']} email manzili allaqachon band.");
        }

        // Mass-assignment cheklovlaridan qat'i nazar barcha maydonlarni to'g'ridan-to'g'ri o'rnatamiz
        $new = new $modelClass();
        foreach ($data as $key => $value) {
            $new->{$key} = $value;
        }
        $new->save();

        $log->update(['restored' => true]);

        $nom = $data['nomi'] ?? $data['ism_familiya'] ?? $data['name'] ?? $data['fan_nomi'] ?? '';

        ActivityLog::yoz($log->turi, 'restore', "Tiklandi: {$nom}",
            "Tarixdagi #{$log->id} raqamli o'chirilgan yozuvdan qayta tiklandi.", $new);

        return back()->with('success', "Muvaffaqiyatli tiklandi: {$nom}");
    }
}