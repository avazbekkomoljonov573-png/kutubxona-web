<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\ActivityLog;
use App\FanFond;
use App\FanTaqsimot;
use App\SchoolBookRecord;
use App\Services\FondService;

class SchoolController extends Controller
{
    protected FondService $fond;

    public function __construct(FondService $fond)
    {
        $this->fond = $fond;
    }

    protected function fanFondlariBilanQoldiq()
    {
        return FanFond::orderBy('sinf')->orderBy('fan_nomi')->get()->map(function ($fond) {
            $fond->taqsimlangan = FanTaqsimot::where('sinf', $fond->sinf)
                ->where('fan_nomi', $fond->fan_nomi)
                ->sum('berilgan_soni');
            $fond->qoldiq = max(0, $fond->umumiy_soni - $fond->taqsimlangan);
            return $fond;
        });
    }

    public function index(Request $request)
    {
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

        $records = $query->latest()->paginate(10)->appends($request->query());
        $totalBerilgan = $query->count();
        $qaytarilganCount = 0;
        $muddatiOtganCount = $query->whereDate('qabul_sana', '<', now()->toDateString())->count();

        $fanFondlari = $this->fanFondlariBilanQoldiq();

        return view('admin.books.school', compact('records', 'totalBerilgan', 'qaytarilganCount', 'muddatiOtganCount', 'fanFondlari'));
    }

    public function exportRedirect()
    {
        return redirect()->back()->with('success', 'Excel export yaqin orada qo\'shiladi.');
    }

    public function create()
    {
        $fanFondlari = $this->fanFondlariBilanQoldiq();

        return view('admin.books.create_school_record', compact('fanFondlari'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sinf' => ['required', 'integer', 'min:1', 'max:11'],
            'sinf_harfi' => ['nullable', 'string', 'max:5'],
            'ism_familiya' => ['required', 'string', 'max:255'],
            'kitoblar_soni' => ['required', 'integer', 'min:1'],
            'berilgan_sana' => ['required', 'date'],
            'qabul_sana' => ['required', 'date'],
            'izoh' => ['nullable', 'string'],
        ]);

        $data['sinf_harfi'] = $data['sinf_harfi'] ? mb_strtoupper(trim($data['sinf_harfi'])) : null;

        // ==== TAKRORLANISHNI TEKSHIRISH: shu sinfda, shu ism bilan, muddati tugamagan yozuv bormi ====
        $mavjud = SchoolBookRecord::where('sinf', $data['sinf'])
            ->whereRaw('LOWER(ism_familiya) = ?', [mb_strtolower(trim($data['ism_familiya']))])
            ->whereDate('qabul_sana', '>=', now()->toDateString())
            ->exists();

        if ($mavjud) {
            return back()
                ->with('error', "\"{$data['ism_familiya']}\" ({$data['sinf']}-sinf) uchun muddati tugamagan kitob yozuvi allaqachon mavjud. Avval eskisini tekshiring yoki kerak bo'lsa o'chirib qayta kiriting.")
                ->withInput();
        }

        $batchKey = (string) Str::uuid();
        $data['batch_key'] = $batchKey;

        $record = SchoolBookRecord::create($data);

        ActivityLog::yoz('school', 'create', "Kitoblar berildi: {$record->ism_familiya}",
            "Sinf: {$record->sinf}, {$record->kitoblar_soni} dona kitob", $record);

        // ==========================================================
        // FAN FONDIDAN AVTOMATIK TAQSIMLASH (bitta o'quvchi rejimi)
        // ==========================================================
        $fondlar = FanFond::where('sinf', $data['sinf'])->get();
        $yetishmovchiliklar = [];

        foreach ($fondlar as $fondRow) {
            $qoldiq = $this->fond->qoldiq($fondRow->sinf, $fondRow->fan_nomi, $fondRow->umumiy_soni);
            $beriladi = min($qoldiq, 1); // bitta o'quvchi uchun

            FanTaqsimot::create([
                'sinf'             => $data['sinf'],
                'sinf_harfi'       => $data['sinf_harfi'],
                'fan_nomi'         => $fondRow->fan_nomi,
                'berilgan_soni'    => $beriladi,
                'oquvchilar_soni'  => 1,
                'sana'             => $data['berilgan_sana'],
                'batch_key'        => $batchKey,
            ]);

            if ($beriladi < 1) {
                $yetishmovchiliklar[] = $fondRow->fan_nomi . ' fondi tugagan — kitob berilmadi.';
            }
        }

        if (! empty($yetishmovchiliklar)) {
            return redirect()->route('admin.school.index')
                ->with('success', 'Ma\'lumot muvaffaqiyatli qo\'shildi.')
                ->with('warning', implode(' ', $yetishmovchiliklar));
        }

        return redirect()->route('admin.school.index')->with('success', 'Ma\'lumot muvaffaqiyatli qo\'shildi.');
    }

    public function storeBulk(Request $request)
    {
        $request->validate([
            'sinf'                => 'required|integer|min:1|max:11',
            'sinf_harfi'          => 'nullable|string|max:5',
            'oquvchilar_royxati'  => 'required|string',
            'kitoblar_soni'       => 'required|integer|min:1',
            'berilgan_sana'       => 'required|date',
            'qabul_sana'          => 'required|date',
            'izoh'                => 'nullable|string',
        ]);

        $sinfHarfi = $request->sinf_harfi ? mb_strtoupper(trim($request->sinf_harfi)) : null;

        $lines = preg_split('/\r\n|\r|\n/', $request->oquvchilar_royxati);
        $names = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $line = preg_replace('/^\s*\d+\s*[\.\)]?\s*-?\s*/', '', $line);
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $names[] = $line;
        }

        if (empty($names)) {
            return back()
                ->with('error', 'Kamida bitta o\'quvchi ismi kiritilishi kerak.')
                ->withInput();
        }

        // ==== 1) Kiritilgan RO'YXAT ICHIDA takrorlangan ismlarni olib tashlash ====
        $uniqueNames = [];
        $ichkiTakror = [];
        foreach ($names as $ism) {
            $key = mb_strtolower(trim($ism));
            if (isset($uniqueNames[$key])) {
                $ichkiTakror[] = $ism;
                continue;
            }
            $uniqueNames[$key] = $ism;
        }
        $names = array_values($uniqueNames);

        // ==== 2) Bazada, SHU SINF + HARF bo'yicha muddati tugamagan yozuvi bor o'quvchilarni topish ====
        $mavjudQuery = SchoolBookRecord::where('sinf', $request->sinf)
            ->whereDate('qabul_sana', '>=', now()->toDateString());

        if ($sinfHarfi) {
            $mavjudQuery->where('sinf_harfi', $sinfHarfi);
        } else {
            $mavjudQuery->whereNull('sinf_harfi');
        }

        $mavjudIsmlar = $mavjudQuery->pluck('ism_familiya')
            ->map(fn ($n) => mb_strtolower(trim($n)))
            ->all();

        $yangiIsmlar = [];
        $takrorIsmlar = [];
        foreach ($names as $ism) {
            if (in_array(mb_strtolower(trim($ism)), $mavjudIsmlar, true)) {
                $takrorIsmlar[] = $ism;
            } else {
                $yangiIsmlar[] = $ism;
            }
        }

        if (empty($yangiIsmlar)) {
            return back()
                ->with('error', 'Kiritilgan barcha o\'quvchilarga bu sinf (va harf) uchun muddati tugamagan kitob yozuvi allaqachon mavjud. Hech narsa qo\'shilmadi.')
                ->withInput();
        }

        $batchKey = (string) Str::uuid();

        foreach ($yangiIsmlar as $ism) {
            SchoolBookRecord::create([
                'sinf'          => $request->sinf,
                'sinf_harfi'    => $sinfHarfi,
                'ism_familiya'  => $ism,
                'kitoblar_soni' => $request->kitoblar_soni,
                'berilgan_sana' => $request->berilgan_sana,
                'qabul_sana'    => $request->qabul_sana,
                'izoh'          => $request->izoh,
                'batch_key'     => $batchKey,
            ]);
        }

        // ==== Guruh bo'yicha berilgan kitoblarni BITTA tarix yozuvida jamlaymiz ====
        ActivityLog::yoz('school', 'create', count($yangiIsmlar) . " ta o'quvchiga kitob berildi (guruh: {$request->sinf}-sinf" . ($sinfHarfi ?: '') . ")",
            "O'quvchilar: " . implode(', ', array_slice($yangiIsmlar, 0, 10)) . (count($yangiIsmlar) > 10 ? ' va yana ' . (count($yangiIsmlar) - 10) . ' nafar...' : '')
            . " | Har biriga {$request->kitoblar_soni} dona kitob", [
                'sinf' => $request->sinf,
                'sinf_harfi' => $sinfHarfi,
                'oquvchilar_soni' => count($yangiIsmlar),
                'kitoblar_soni_har_biriga' => $request->kitoblar_soni,
                'berilgan_sana' => $request->berilgan_sana,
                'qabul_sana' => $request->qabul_sana,
            ]);

        $studentCount = count($yangiIsmlar);
        $fondlar = FanFond::where('sinf', $request->sinf)->get();
        $yetishmovchiliklar = [];

        foreach ($fondlar as $fondRow) {
            $qoldiq = $this->fond->qoldiq($fondRow->sinf, $fondRow->fan_nomi, $fondRow->umumiy_soni);
            $beriladi = min($qoldiq, $studentCount);

            FanTaqsimot::create([
                'sinf'             => $request->sinf,
                'sinf_harfi'       => $sinfHarfi,
                'fan_nomi'         => $fondRow->fan_nomi,
                'berilgan_soni'    => $beriladi,
                'oquvchilar_soni'  => $studentCount,
                'sana'             => $request->berilgan_sana,
                'batch_key'        => $batchKey,
            ]);

            if ($beriladi < $studentCount) {
                $yetmadi = $studentCount - $beriladi;
                $yetishmovchiliklar[] = $fondRow->fan_nomi . ': ' . $yetmadi . ' nafar o\'quvchiga yetmadi (' . $beriladi . '/' . $studentCount . ' dona berildi)';
            }
        }

        $successMsg = count($yangiIsmlar) . ' ta o\'quvchiga kitob berish yozuvi muvaffaqiyatli qo\'shildi.';

        $ogohlantirishlar = [];

        if (! empty($ichkiTakror)) {
            $ogohlantirishlar[] = "Ro'yxat ichida takrorlangan ismlar o'tkazib yuborildi: " . implode(', ', array_unique($ichkiTakror)) . '.';
        }

        if (! empty($takrorIsmlar)) {
            $ogohlantirishlar[] = "Quyidagi o'quvchilarga bu sinf uchun muddati tugamagan yozuv allaqachon mavjud edi, shuning uchun qayta qo'shilmadi: " . implode(', ', $takrorIsmlar) . '.';
        }

        if (! empty($yetishmovchiliklar)) {
            $ogohlantirishlar[] = 'Fan fondida kitoblar yetarli emas — ' . implode('; ', $yetishmovchiliklar) . '.';
        }

        if (! empty($ogohlantirishlar)) {
            return redirect()
                ->route('admin.school.index')
                ->with('success', $successMsg)
                ->with('warning', implode(' ', $ogohlantirishlar));
        }

        return redirect()
            ->route('admin.school.index')
            ->with('success', $successMsg);
    }

    public function fondStore(Request $request)
    {
        $data = $request->validate([
            'sinf'        => ['required', 'integer', 'min:1', 'max:11'],
            'fan_nomi'    => ['required', 'string', 'max:255'],
            'umumiy_soni' => ['required', 'integer', 'min:1'],
        ]);

        $fond = FanFond::where('sinf', $data['sinf'])
            ->where('fan_nomi', $data['fan_nomi'])
            ->first();

        if ($fond) {
            $fond->umumiy_soni += $data['umumiy_soni'];
            $fond->save();

            ActivityLog::yoz('fond', 'update', "Fan fondi to'ldirildi: {$fond->fan_nomi} ({$fond->sinf}-sinf)",
                "+{$data['umumiy_soni']} dona qo'shildi, yangi umumiy: {$fond->umumiy_soni}", $fond);
        } else {
            $fond = FanFond::create($data);

            ActivityLog::yoz('fond', 'create', "Yangi fan fondi: {$fond->fan_nomi} ({$fond->sinf}-sinf)",
                "Umumiy soni: {$fond->umumiy_soni} dona", $fond);
        }

        return redirect()->route('admin.school.create')->with('success', 'Fan fondi muvaffaqiyatli qo\'shildi/yangilandi.');
    }

    public function fondDestroy(FanFond $fond)
    {
        // ==== O'CHIRISHDAN OLDIN TARIXGA YOZAMIZ ====
        ActivityLog::yoz('fond', 'delete', "Fan fondi o'chirildi: {$fond->fan_nomi} ({$fond->sinf}-sinf)",
            "Umumiy soni: {$fond->umumiy_soni} dona edi. Tegishli taqsimot tarixi ham o'chirildi.", $fond);

        FanTaqsimot::where('sinf', $fond->sinf)
            ->where('fan_nomi', $fond->fan_nomi)
            ->delete();

        $fond->delete();

        return redirect()->route('admin.school.create')->with('success', 'Fan fondi va unga tegishli taqsimot tarixi muvaffaqiyatli o\'chirildi.');
    }

    protected function extractSkipWords(): array
    {
        return ['jurnal', 'sinf', 't/r', 'f.i.sh', 'fio', 'ifo', 'ro\'yxat', 'sana', 'maktab', '№', 'reyting', 'baho', 'id', 'no'];
    }

    protected function cleanLineToName(string $line): ?string
    {
        $line = trim($line);
        if ($line === '' || mb_strlen($line) < 4) {
            return null;
        }

        $clean = preg_replace('/^\s*\d+\s*[\.\)]?\s*-?\s*/', '', $line);
        $clean = trim($clean);

        if ($clean === '' || mb_strlen($clean) < 4) {
            return null;
        }

        if (preg_match('/^[\d\.\-\/\s]+$/', $clean)) {
            return null;
        }

        $lower = mb_strtolower($clean);
        $wordsInLine = preg_split('/\s+/', $lower);
        foreach ($wordsInLine as $w) {
            $wClean = trim($w, ".,:;()'\"");
            if (in_array($wClean, $this->extractSkipWords(), true)) {
                return null;
            }
        }

        $wordCount = count(preg_split('/\s+/', $clean));
        if ($wordCount < 2) {
            return null;
        }

        return $clean;
    }

    public function extractPdf(Request $request)
    {
        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($request->file('pdf_file')->getRealPath());
            $text = $pdf->getText();
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'PDF faylni o\'qib bo\'lmadi. Fayl buzilgan yoki noto\'g\'ri formatda bo\'lishi mumkin.',
            ]);
        }

        $lines = preg_split('/\r\n|\r|\n/', $text);
        $names = [];

        foreach ($lines as $line) {
            $name = $this->cleanLineToName($line);
            if ($name !== null) {
                $names[] = $name;
            }
        }

        if (empty($names)) {
            return response()->json([
                'success' => false,
                'message' => 'PDF ichidan o\'quvchi ismlari aniqlanmadi. Iltimos, ro\'yxatni qo\'lda kiriting.',
            ]);
        }

        return response()->json([
            'success' => true,
            'names'   => $names,
        ]);
    }

    public function extractExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($request->file('excel_file')->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, false);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Excel faylni o\'qib bo\'lmadi. Fayl buzilgan yoki noto\'g\'ri formatda bo\'lishi mumkin.',
            ]);
        }

        $names = [];

        foreach ($rows as $row) {
            $cells = array_filter($row, function ($v) {
                return $v !== null && trim((string) $v) !== '';
            });

            if (empty($cells)) {
                continue;
            }

            $textCells = array_filter($cells, function ($v) {
                return !preg_match('/^\d+$/', trim((string) $v));
            });

            if (empty($textCells)) {
                continue;
            }

            $line = trim(implode(' ', array_map('strval', $textCells)));
            $name = $this->cleanLineToName($line);
            if ($name !== null) {
                $names[] = $name;
            }
        }

        if (empty($names)) {
            return response()->json([
                'success' => false,
                'message' => 'Excel ichidan o\'quvchi ismlari aniqlanmadi. Iltimos, ro\'yxatni qo\'lda kiriting.',
            ]);
        }

        return response()->json([
            'success' => true,
            'names'   => $names,
        ]);
    }

    public function edit($record)
    {
        return redirect()->back()->with('success', 'Tahrirlash bo\'limi keyinchalik qo\'shiladi.');
    }

    public function details(SchoolBookRecord $record)
    {
        if ($record->batch_key) {
            $fanTaqsimotlari = FanTaqsimot::where('batch_key', $record->batch_key)
                ->orderBy('fan_nomi')->get();
        } else {
            $q = FanTaqsimot::where('sinf', $record->sinf)->whereDate('sana', $record->berilgan_sana);
            $record->sinf_harfi ? $q->where('sinf_harfi', $record->sinf_harfi) : $q->whereNull('sinf_harfi');
            $fanTaqsimotlari = $q->orderBy('fan_nomi')->get();
        }

        return view('admin.books.partials.school-details-content', compact('record', 'fanTaqsimotlari'));
    }

    public function destroy(SchoolBookRecord $record)
    {
        // ==== O'CHIRISHDAN OLDIN TARIXGA YOZAMIZ ====
        ActivityLog::yoz('school', 'delete', "Yozuv o'chirildi: {$record->ism_familiya}",
            "Sinf: {$record->sinf}, Kitoblar soni: {$record->kitoblar_soni}, Berilgan: {$record->berilgan_sana}, Qabul: {$record->qabul_sana}", $record);

        $record->delete();
        return redirect()->route('admin.school.index')->with('success', 'Yozuv muvaffaqiyatli o\'chirildi.');
    }
}