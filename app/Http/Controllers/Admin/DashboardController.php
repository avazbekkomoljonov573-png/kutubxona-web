<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\ActivityLog;
use App\Kitob;
use App\SchoolBookRecord;
use App\Sozlama;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $turi = trim((string) $request->input('turi', ''));
        $date = trim((string) $request->input('date', ''));
        $query = Kitob::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomi', 'like', "%{$search}%")
                  ->orWhere('muallif', 'like', "%{$search}%");
            });
        }

        if ($turi !== '') {
            $query->where('turi', $turi);
        }

        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        if ($request->isMethod('post')) {
            return $this->store($request);
        }

        $books = $query->latest()->paginate(5)->appends($request->query());
        $totalBooks = Kitob::count();
        $schoolCount = SchoolBookRecord::count();
        $fictionCount = Kitob::where('turi', 'badiiy')->count();
        $electronicCount = Kitob::where('turi', 'elektron')->count();
        $soldCount = Kitob::where('sotuvda', true)->count();
        $borrowedCount = Kitob::where('sotuvda', false)->count();
        $sozlama = Sozlama::first() ?? new Sozlama();

        $schoolRecordsQuery = SchoolBookRecord::query();
        if ($search !== '') {
            $schoolRecordsQuery->where('ism_familiya', 'like', "%{$search}%");
        }
        if ($date !== '') {
            $schoolRecordsQuery->whereDate('berilgan_sana', $date);
        }

        $schoolGroups = ($turi === '' || $turi === 'darslik')
            ? (clone $schoolRecordsQuery)
                ->selectRaw('sinf, sinf_harfi, COUNT(*) as oquvchilar_soni, SUM(kitoblar_soni) as jami_kitoblar, MAX(berilgan_sana) as oxirgi_sana')
                ->groupBy('sinf', 'sinf_harfi')
                ->orderByDesc('oxirgi_sana')
                ->get()
            : collect();

        return view('admin.dashboard', compact('books', 'search', 'turi', 'date', 'totalBooks', 'schoolCount', 'fictionCount', 'electronicCount', 'soldCount', 'borrowedCount', 'sozlama', 'schoolGroups'));
    }

    protected function store(Request $request)
    {
        $request->validate([
            'nomi' => ['required', 'string', 'max:255'],
            'muallif' => ['required', 'string', 'max:255'],
            'turi' => ['required', 'in:darslik,badiiy,elektron'],
            'sotuvda' => ['required', 'boolean'],
            'narxi' => ['nullable', 'numeric'],
            'umumiy_nusxa' => ['required', 'integer', 'min:1'],
            'bosh_nusxa' => ['required', 'integer', 'min:0'],
        ]);

        $book = Kitob::create([
            'nomi' => $request->nomi,
            'muallif' => $request->muallif,
            'turi' => $request->turi,
            'sotuvda' => (bool) $request->sotuvda,
            'narxi' => $request->filled('narxi') ? $request->narxi : null,
            'umumiy_nusxa' => (int) $request->umumiy_nusxa,
            'bosh_nusxa' => (int) $request->bosh_nusxa,
        ]);

        ActivityLog::yoz('book_' . $book->turi, 'create', "Kitob qo'shildi: {$book->nomi}",
            "Muallif: {$book->muallif}, Nusxa: {$book->bosh_nusxa}/{$book->umumiy_nusxa}", $book);

        return redirect()->route('admin.dashboard')->with('success', 'Kitob muvaffaqiyatli qo\'shildi.');
    }

    public function export(Request $request)
    {
        $query = Kitob::query();

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nomi', 'like', "%{$search}%")
                  ->orWhere('muallif', 'like', "%{$search}%")
                  ->orWhere('turi', 'like', "%{$search}%");
            });
        }

        if ($turi = $request->input('turi')) {
            $query->where('turi', $turi);
        }

        if ($date = $request->input('date')) {
            $query->whereDate('created_at', $date);
        }

        $books = $query->latest()->get();
        $filename = 'kitoblar-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $callback = function () use ($books) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Nomi', 'Muallif', 'Turi', 'Narxi', 'Umumiy nusxa', 'Bosh nusxa', 'Holat', 'Yaratilgan vaqti']);

            foreach ($books as $book) {
                fputcsv($handle, [
                    $book->id,
                    $book->nomi,
                    $book->muallif,
                    $book->turi,
                    $book->narxi ?? '',
                    $book->umumiy_nusxa,
                    $book->bosh_nusxa,
                    $book->sotuvda ? 'Sotuvda' : 'Ijarada',
                    $book->created_at ? $book->created_at->format('d.m.Y H:i') : '',
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * /admin/statistics — statistika sahifasi.
     * Ilgari web.php ichida to'g'ridan-to'g'ri view() qaytaruvchi closure edi,
     * hech qaysi controllerga tegishli emas edi — endi shu yerga ko'chirildi.
     */
    public function statistics()
    {
        return view('admin.statistics');
    }

    public function joylashuvSaqlash(Request $request)
    {
        $request->validate([
            'kutubxona_nomi'   => ['nullable', 'string', 'max:255'],
            'kutubxona_manzil' => ['nullable', 'string', 'max:255'],
            'kutubxona_lat'    => ['nullable', 'numeric', 'between:-90,90'],
            'kutubxona_lng'    => ['nullable', 'numeric', 'between:-180,180'],
            'kutubxona_rasmi'  => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120'],
            'maktab_nomi'      => ['nullable', 'string', 'max:255'],
            'maktab_manzil'    => ['nullable', 'string', 'max:255'],
            'maktab_lat'       => ['nullable', 'numeric', 'between:-90,90'],
            'maktab_lng'       => ['nullable', 'numeric', 'between:-180,180'],
            'maktab_rasmi'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120'],
        ]);

        $sozlama = Sozlama::first() ?? new Sozlama();

        $sozlama->kutubxona_nomi   = $request->kutubxona_nomi;
        $sozlama->kutubxona_manzil = $request->kutubxona_manzil;
        $sozlama->kutubxona_lat    = $request->kutubxona_lat;
        $sozlama->kutubxona_lng    = $request->kutubxona_lng;
        if ($request->hasFile('kutubxona_rasmi')) {
            if ($sozlama->kutubxona_rasmi) {
                Storage::disk('public')->delete($sozlama->kutubxona_rasmi);
            }
            $sozlama->kutubxona_rasmi = $request->file('kutubxona_rasmi')->store('sozlamalar', 'public');
        }

        $sozlama->maktab_nomi   = $request->maktab_nomi;
        $sozlama->maktab_manzil = $request->maktab_manzil;
        $sozlama->maktab_lat    = $request->maktab_lat;
        $sozlama->maktab_lng    = $request->maktab_lng;
        if ($request->hasFile('maktab_rasmi')) {
            if ($sozlama->maktab_rasmi) {
                Storage::disk('public')->delete($sozlama->maktab_rasmi);
            }
            $sozlama->maktab_rasmi = $request->file('maktab_rasmi')->store('sozlamalar', 'public');
        }

        $sozlama->save();

        ActivityLog::yoz('profile', 'update', "Kutubxona/maktab joylashuvi yangilandi",
            "Kutubxona: {$request->kutubxona_nomi}, Maktab: {$request->maktab_nomi}", $sozlama);

        return redirect()->route('admin.dashboard')->with('success', 'Joylashuv ma\'lumotlari muvaffaqiyatli saqlandi.');
    }
}