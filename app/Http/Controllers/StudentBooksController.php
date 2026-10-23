<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ActivityLog;
use App\Kitob;
use App\KitobArinda;
use App\KitobSotuv;
use App\SchoolBookRecord;
use Illuminate\Support\Str;

class StudentBooksController extends Controller
{
    protected function normalizeIsmFamiliya(?string $value)
    {
        $value = trim((string) $value);
        $value = preg_replace('/\s+/', ' ', $value);
        return mb_strtolower($value);
    }

    protected function schoolRecordTegishliUserga(?string $ismFamiliya, $user)
    {
        if (! $user) {
            return false;
        }

        $recNorm = $this->normalizeIsmFamiliya($ismFamiliya);
        if ($recNorm === '') {
            return false;
        }

        $fullName = $this->normalizeIsmFamiliya(trim(($user->name ?? '') . ' ' . ($user->surname ?? '')));
        $onlyName = $this->normalizeIsmFamiliya($user->name ?? '');

        // 1) To'liq mos kelish: "Ism Familiya" === yozuvdagi ism_familiya
        if ($fullName !== '' && $recNorm === $fullName) {
            return true;
        }

        // 2) Faqat "name" maydoni to'liq ism-familiya sifatida kiritilgan bo'lishi mumkin
        if ($onlyName !== '' && $recNorm === $onlyName) {
            return true;
        }

        // 3) Zaxira variant: yozuv ichida foydalanuvchi ismi mavjudmi
        if ($onlyName !== '' && mb_strlen($onlyName) >= 4 && Str::contains($recNorm, $onlyName)) {
            return true;
        }

        return false;
    }

    public function index()
    {
        return redirect()->route('books.school');
    }

    public function school(Request $request)
    {
        // ==========================================================
        // MUHIM: bu yerda FAQAT joriy foydalanuvchiga tegishli
        // yozuvlar qaytariladi.
        //
        // SchoolBookRecord jadvalida user_id ustuni yo'q (ism_familiya
        // matn sifatida saqlanadi), shuning uchun DB darajasida oddiy
        // where() bilan filtrlab bo'lmaydi. Shu sabab:
        //   1) Filtrlarga (search/sinf/sana) mos BARCHA yozuvlar olinadi
        //   2) PHP orqali "shu foydalanuvchiga tegishlimi" tekshiriladi
        //   3) Natija QO'LDA (collection asosida) paginatsiya qilinadi
        // ==========================================================
        $query = SchoolBookRecord::query();

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where('ism_familiya', 'like', "%{$search}%");
        }

        if ($sinf = $request->input('sinf')) {
            $query->where('sinf', $sinf);
        }

        if ($berilganSana = $request->input('berilgan_sana')) {
            $query->whereDate('berilgan_sana', $berilganSana);
        }

        if ($qabulSana = $request->input('qabul_sana')) {
            $query->whereDate('qabul_sana', $qabulSana);
        }

        $user = auth()->user();

        $allMatching = (clone $query)->latest()->get();

        $ownRecords = $allMatching
            ->filter(function ($record) use ($user) {
                return $this->schoolRecordTegishliUserga($record->ism_familiya, $user);
            })
            ->values();

        $ownRecords->transform(function ($record) {
            $record->is_own = true;
            return $record;
        });

        // ==== JADVAL uchun qo'lda paginatsiya (10 tadan) ====
        $perPage = 10;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;

        $records = new \Illuminate\Pagination\LengthAwarePaginator(
            $ownRecords->slice(($currentPage - 1) * $perPage, $perPage)->values(),
            $ownRecords->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // ==== CARD/CARUSEL uchun 30 talik guruhlarga bo'lamiz ====
        $recordChunks = $ownRecords->chunk(30);

        // ==== STATISTIKA — faqat joriy foydalanuvchining o'z yozuvlari bo'yicha ====
        $ownTotalRecords = $ownRecords->count();
        $totalBerilgan = (int) $ownRecords->sum('kitoblar_soni');
        $qaytarilganCount = 0;
        $muddatiOtganCount = $ownRecords->filter(function ($record) {
            return $record->qabul_sana && \Carbon\Carbon::parse($record->qabul_sana)->isPast();
        })->count();

        return view('books.school', compact(
            'records', 'recordChunks', 'totalBerilgan', 'qaytarilganCount', 'muddatiOtganCount', 'ownTotalRecords'
        ));
    }

    public function schoolDetails(SchoolBookRecord $record)
    {
        // ==== FAQAT O'ZIGA TEGISHLI YOZUVNI OCHISHGA RUXSAT BERAMIZ ====
        if (! $this->schoolRecordTegishliUserga($record->ism_familiya, auth()->user())) {
            abort(403, "Siz faqat o'zingizga tegishli yozuvning tafsilotlarini ko'rishingiz mumkin.");
        }

        if ($record->batch_key) {
            $fanTaqsimotlari = \App\FanTaqsimot::where('batch_key', $record->batch_key)
                ->orderBy('fan_nomi')->get();
        } else {
            $q = \App\FanTaqsimot::where('sinf', $record->sinf)->whereDate('sana', $record->berilgan_sana);
            $record->sinf_harfi ? $q->where('sinf_harfi', $record->sinf_harfi) : $q->whereNull('sinf_harfi');
            $fanTaqsimotlari = $q->orderBy('fan_nomi')->get();
        }

        return view('admin.books.partials.school-details-content', compact('record', 'fanTaqsimotlari'));
    }

    public function fiction()
    {
        $books = Kitob::where('turi', 'badiiy')
            ->latest()
            ->paginate(12);

        return view('books.fiction', compact('books'));
    }

    public function electronic(Request $request)
    {
        $books = Kitob::where('turi', 'elektron')
            ->when($request->input('e_search'), function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('nomi', 'like', "%{$search}%")
                       ->orWhere('muallif', 'like', "%{$search}%");
                });
            })
            ->when($request->input('e_sana'), function ($q, $sana) {
                $q->whereDate('created_at', $sana);
            })
            ->latest()
            ->paginate(12)
            ->appends($request->query());

        $jamiKitoblar = Kitob::where('turi', 'elektron')->count();
        $jamiMuallif = Kitob::where('turi', 'elektron')->distinct('muallif')->count('muallif');
        $ortachaReyting = Kitob::where('turi', 'elektron')->whereNotNull('reyting')->avg('reyting');

        return view('books.electronic', compact('books', 'jamiKitoblar', 'jamiMuallif', 'ortachaReyting'));
    }

    public function sold()
    {
        $books = Kitob::where('sotuvda', true)
            ->latest()
            ->paginate(50);

        return view('books.sold', compact('books'));
    }

    public function buyConfirm(Kitob $book)
    {
        $user = auth()->user();

        return view('books.buy-confirm', compact('book', 'user'));
    }

    public function buy(Request $request, Kitob $book)
    {
        $request->validate([
            'tasdiqlash' => ['required', 'accepted'],
        ], [
            'tasdiqlash.required' => 'Davom etish uchun shartlarga rozilik belgisini qo\'ying.',
            'tasdiqlash.accepted' => 'Davom etish uchun shartlarga rozilik belgisini qo\'ying.',
        ]);

        if ($book->sotildi) {
            return redirect()->route('books.buy.confirm', $book->id)
                ->with('error', 'Afsuski, bu kitob allaqachon boshqa foydalanuvchi tomonidan sotib olingan.');
        }

        $book->update([
            'sotildi' => true,
            'sotilgan_sana' => now(),
        ]);

        KitobSotuv::create([
            'user_id' => auth()->id(),
            'kitob_id' => $book->id,
            'narxi' => $book->narxi,
            'sotilgan_vaqt' => now(),
        ]);

        ActivityLog::yoz('book_sold', 'buy', "Kitob sotib olindi: {$book->nomi}",
            "Xaridor: " . auth()->user()->name . ($book->narxi ? ", Narxi: {$book->narxi} so'm" : ''), $book);

        return redirect()->route('books.sold')
            ->with('success', 'Tabriklaymiz! "' . $book->nomi . '" kitobini muvaffaqiyatli sotib oldingiz.');
    }

    public function borrowed()
    {
        $books = Kitob::where('sotuvda', false)
            ->whereIn('turi', ['darslik', 'badiiy'])
            ->latest('berilgan_sana')
            ->paginate(50);

        return view('books.borrowed', compact('books'));
    }

    public function borrowConfirm(Kitob $book)
    {
        $user = auth()->user();

        $profileComplete = !empty($user->name) && !empty($user->surname)
            && !empty($user->email) && !empty($user->phone)
            && !empty($user->viloyat) && !empty($user->tuman);

        if (!$profileComplete) {
            return redirect()->route('profile')
                ->with('error', 'Kitobni arindaga olishdan oldin profil ma\'lumotlaringizni (ism, familya, telefon, manzil) to\'liq to\'ldiring.');
        }

        $alreadyBorrowed = KitobArinda::where('user_id', $user->id)
            ->where('kitob_id', $book->id)
            ->whereNull('qaytarilgan_sana')
            ->exists();

        return view('books.borrow-confirm', compact('book', 'alreadyBorrowed', 'user'));
    }

    public function borrow(Request $request, Kitob $book)
    {
        $userId = auth()->id();

        $request->validate([
            'tasdiqlash' => ['required', 'accepted'],
            'qaytarish_muddati' => [
                'required',
                'date',
                'after:today',
                'before_or_equal:' . now()->timezone('Asia/Tashkent')->addDays(7)->format('Y-m-d'),
            ],
        ], [
            'tasdiqlash.required' => 'Davom etish uchun shartlarga rozilik belgisini qo\'ying.',
            'tasdiqlash.accepted' => 'Davom etish uchun shartlarga rozilik belgisini qo\'ying.',
            'qaytarish_muddati.after' => 'Qaytarish sanasi bugungi kundan keyin bo\'lishi kerak.',
            'qaytarish_muddati.before_or_equal' => 'Kitobni ko\'pi bilan 1 hafta (7 kun) muddatga arindaga olish mumkin.',
        ]);

        $alreadyBorrowed = KitobArinda::where('user_id', $userId)
            ->where('kitob_id', $book->id)
            ->whereNull('qaytarilgan_sana')
            ->exists();

        if ($alreadyBorrowed) {
            return redirect()->route('books.borrow.confirm', $book->id)
                ->with('error', 'Siz ushbu kitobni allaqachon arindaga olgansiz.');
        }

        if ($book->bosh_nusxa <= 0) {
            return redirect()->route('books.borrow.confirm', $book->id)
                ->with('error', 'Afsuski, "' . $book->nomi . '" kitobining mavjud nusxasi qolmagan.');
        }

        KitobArinda::create([
            'user_id' => $userId,
            'kitob_id' => $book->id,
            'berilgan_sana' => now(),
            'qaytarish_muddati' => $request->qaytarish_muddati,
        ]);

        $book->update([
            'bosh_nusxa' => $book->bosh_nusxa - 1,
            'berilgan_sana' => now(),
        ]);

        ActivityLog::yoz('book_arinda', 'borrow', "Kitob arindaga olindi: {$book->nomi}",
            "Oluvchi: " . auth()->user()->name . ", Qaytarish muddati: {$request->qaytarish_muddati}", $book);

        return redirect()->route('books.borrowed')
            ->with('success', '"' . $book->nomi . '" kitobini muvaffaqiyatli arindaga oldingiz.');
    }
}