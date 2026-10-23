@extends('layouts.app')

@section('content')
@php
    // ============================================================
    // Barcha statistik hisob-kitoblar shu yerda, bitta joyda.
    // Model nomlari: \App\Kitob (barcha kitoblar — darslik/badiiy/
    // elektron/sotuv turlari 'turi' ustunida, sotuv holati 'sotuvda'
    // va 'sotildi' ustunlarida), \App\User (foydalanuvchilar).
    // ============================================================

    // ---- Foydalanuvchilar ----
    $totalUsers   = \App\User::count();
    $onlineCount  = \App\User::where('last_active_at', '>=', now()->subMinutes(5))->count();
    $offlineCount = max(0, $totalUsers - $onlineCount);
    $adminCount   = \App\User::where('rol', 'admin')->count();
    $studentCount = max(0, $totalUsers - $adminCount);
    $onlinePercent = $totalUsers > 0 ? round(($onlineCount / $totalUsers) * 100) : 0;

    // ---- Kitoblar — umumiy ----
    $jamiKitoblar   = \App\Kitob::count();
    $jamiDarslik    = \App\Kitob::where('turi', 'darslik')->count();
    $jamiBadiiy     = \App\Kitob::where('turi', 'badiiy')->count();
    $jamiElektron   = \App\Kitob::where('turi', 'elektron')->count();
    $jamiSotuvTuri  = \App\Kitob::where('turi', 'sotuv')->count();

    // ---- Sotuv bo'limi ----
    $jamiSotuvda  = \App\Kitob::where('sotuvda', true)->count();
    $jamiSotilgan = \App\Kitob::where('sotuvda', true)->where('sotildi', true)->count();
    $jamiSotuvQoldiq = max(0, $jamiSotuvda - $jamiSotilgan);
    $jamiTushum   = (float) \App\Kitob::where('sotuvda', true)->where('sotildi', true)->sum('narxi');
    $ortachaSotuvNarxi = $jamiSotilgan > 0 ? $jamiTushum / $jamiSotilgan : 0;
    $sotuvFoizi = $jamiSotuvda > 0 ? round(($jamiSotilgan / $jamiSotuvda) * 100) : 0;

    // ---- Arinda (darslik + badiiy, sotuvda emas) ----
    $arindaKitoblar = \App\Kitob::where('sotuvda', false)->whereIn('turi', ['darslik', 'badiiy']);
    $jamiArinda      = (clone $arindaKitoblar)->count();
    $arindaUmumiyNusxa = (int) (clone $arindaKitoblar)->sum('umumiy_nusxa');
    $arindaMavjudNusxa = (int) (clone $arindaKitoblar)->sum('bosh_nusxa');
    $arindaBandNusxa   = max(0, $arindaUmumiyNusxa - $arindaMavjudNusxa);
    $arindaBandFoizi   = $arindaUmumiyNusxa > 0 ? round(($arindaBandNusxa / $arindaUmumiyNusxa) * 100) : 0;

    // ---- Elektron ----
    $elektronFaylli = \App\Kitob::where('turi', 'elektron')->whereNotNull('fayl')->count();
    $elektronFayllsiz = max(0, $jamiElektron - $elektronFaylli);

    // ---- Reyting ----
    $ortachaReyting = (float) (\App\Kitob::whereNotNull('reyting')->avg('reyting') ?? 0);
    $reytingliSoni = \App\Kitob::whereNotNull('reyting')->count();

    // ---- Mualliflar ----
    $jamiMuallif = \App\Kitob::distinct('muallif')->count('muallif');
    $topMualliflar = \App\Kitob::selectRaw('muallif, COUNT(*) as soni')
        ->whereNotNull('muallif')
        ->groupBy('muallif')
        ->orderByDesc('soni')
        ->limit(6)
        ->get();

    // ---- Oxirgi 6 oy: ro'yxatdan o'tgan foydalanuvchilar ----
    $oylikRoyxat = collect(range(5, 0))->map(function ($i) {
        $sana = now()->subMonths($i);
        return [
            'label' => $sana->translatedFormat('M') ?: $sana->format('M'),
            'count' => \App\User::whereYear('created_at', $sana->year)
                ->whereMonth('created_at', $sana->month)
                ->count(),
        ];
    });
    $royxatOxirgiOy = (int) ($oylikRoyxat->last()['count'] ?? 0);
    $royxatOldingiOy = (int) ($oylikRoyxat->slice(-2, 1)->first()['count'] ?? 0);
    $royxatOsish = $royxatOldingiOy > 0
        ? round((($royxatOxirgiOy - $royxatOldingiOy) / $royxatOldingiOy) * 100)
        : ($royxatOxirgiOy > 0 ? 100 : 0);

    // ---- Oxirgi 6 oy: sotuvdan tushum ----
    $oylikTushum = collect(range(5, 0))->map(function ($i) {
        $sana = now()->subMonths($i);
        return [
            'label' => $sana->translatedFormat('M') ?: $sana->format('M'),
            'sum' => (float) \App\Kitob::where('sotuvda', true)
                ->where('sotildi', true)
                ->whereYear('sotilgan_sana', $sana->year)
                ->whereMonth('sotilgan_sana', $sana->month)
                ->sum('narxi'),
        ];
    });
    $tushumOxirgiOy = (float) ($oylikTushum->last()['sum'] ?? 0);
    $tushumOldingiOy = (float) ($oylikTushum->slice(-2, 1)->first()['sum'] ?? 0);
    $tushumOsish = $tushumOldingiOy > 0
        ? round((($tushumOxirgiOy - $tushumOldingiOy) / $tushumOldingiOy) * 100)
        : ($tushumOxirgiOy > 0 ? 100 : 0);

    // ---- So'nggi sotilgan kitoblar ----
    $songgiSotilgan = \App\Kitob::where('sotuvda', true)
        ->where('sotildi', true)
        ->whereNotNull('sotilgan_sana')
        ->orderByDesc('sotilgan_sana')
        ->limit(6)
        ->get();

    // ---- So'nggi qo'shilgan foydalanuvchilar ----
    $songgiFoydalanuvchilar = \App\User::orderByDesc('created_at')->limit(6)->get();
@endphp
<div class="container-fluid px-3 px-lg-4 py-4" style="max-width: 1500px; margin: 0 auto;">

    {{-- Sarlavha bloki --}}
    <div class="page-header mb-4">
        <div class="page-header-icon"><i class="fas fa-chart-pie"></i></div>
        <div>
            <h2 class="mb-1 text-white font-weight-bold">Umumiy Statistika</h2>
            <p class="text-muted mb-0">Kutubxonaning barcha bo'limlari bo'yicha jamlangan, real vaqtdagi ko'rsatkichlar. Quyida foydalanuvchilar, kitoblar, sotuvlar va arinda holati haqida to'liq tasvir keltirilgan.</p>
        </div>
        <div class="ml-auto d-none d-lg-block text-right">
            <span class="live-badge"><i class="fas fa-circle mr-1"></i> Jonli ma'lumot</span>
            <p class="text-muted small mb-0 mt-1">{{ now()->timezone('Asia/Tashkent')->format('d.m.Y H:i') }} holatiga ko'ra</p>
        </div>
    </div>

    {{-- ============================================================= --}}
    {{-- 1. ASOSIY KO'RSATKICH KARTALARI (kattaroq, animatsiyali) --}}
    {{-- ============================================================= --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="mega-card glow-primary">
                <div class="mega-card-top">
                    <div class="mega-icon bg-icon-primary"><i class="fas fa-users"></i></div>
                    <span class="trend-badge trend-neutral"><i class="fas fa-user-check mr-1"></i>{{ $onlinePercent }}% onlayn</span>
                </div>
                <div class="mega-number" data-count="{{ $totalUsers }}">0</div>
                <p class="mega-label">Jami foydalanuvchilar</p>
                <p class="mega-desc">Tizimda ro'yxatdan o'tgan barcha shaxslar. Shundan <b class="text-white">{{ number_format($studentCount) }}</b> nafari o'quvchi, <b class="text-white">{{ number_format($adminCount) }}</b> nafari administrator hisoblanadi.</p>
                <div class="mega-footer">
                    <span class="dot-status dot-online"></span> {{ number_format($onlineCount) }} onlayn
                    <span class="mx-2 text-muted">&middot;</span>
                    <span class="dot-status dot-offline"></span> {{ number_format($offlineCount) }} offline
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="mega-card glow-warning">
                <div class="mega-card-top">
                    <div class="mega-icon bg-icon-warning"><i class="fas fa-coins"></i></div>
                    @if($tushumOsish >= 0)
                        <span class="trend-badge trend-up"><i class="fas fa-arrow-up mr-1"></i>{{ $tushumOsish }}%</span>
                    @else
                        <span class="trend-badge trend-down"><i class="fas fa-arrow-down mr-1"></i>{{ abs($tushumOsish) }}%</span>
                    @endif
                </div>
                <div class="mega-number" data-count="{{ round($jamiTushum) }}">0</div>
                <p class="mega-label">Jami tushum (so'm)</p>
                <p class="mega-desc">Sotilgan <b class="text-white">{{ $jamiSotilgan }}</b> ta kitobdan kelgan umumiy mablag'. O'rtacha bitta kitob narxi — <b class="text-white">{{ number_format($ortachaSotuvNarxi, 0, '.', ' ') }}</b> so'm.</p>
                <div class="mega-footer">
                    O'tgan oyga nisbatan {{ $tushumOsish >= 0 ? "o'sish" : 'pasayish' }}
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="mega-card glow-info">
                <div class="mega-card-top">
                    <div class="mega-icon bg-icon-info"><i class="fas fa-book"></i></div>
                    <span class="trend-badge trend-neutral"><i class="fas fa-layer-group mr-1"></i>{{ $jamiMuallif }} muallif</span>
                </div>
                <div class="mega-number" data-count="{{ $jamiKitoblar }}">0</div>
                <p class="mega-label">Jami kitoblar (barcha turi)</p>
                <p class="mega-desc">Maktab darsliklari, badiiy, elektron va sotuv bo'limlaridagi barcha nomlarning yig'indisi. O'rtacha reyting — <b class="text-white">{{ number_format($ortachaReyting, 1) }}</b> / 5 ({{ $reytingliSoni }} ta baholangan).</p>
                <div class="mega-footer">
                    <i class="fas fa-star text-warning mr-1"></i> {{ number_format($ortachaReyting, 1) }} o'rtacha reyting
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="mega-card glow-danger">
                <div class="mega-card-top">
                    <div class="mega-icon bg-icon-danger"><i class="fas fa-hand-holding"></i></div>
                    <span class="trend-badge trend-neutral">{{ $arindaBandFoizi }}% band</span>
                </div>
                <div class="mega-number" data-count="{{ $arindaBandNusxa }}">0</div>
                <p class="mega-label">Arindagi nusxalar</p>
                <p class="mega-desc">Hozirda o'quvchilar qo'lida bo'lgan nusxalar soni. Jami <b class="text-white">{{ number_format($arindaUmumiyNusxa) }}</b> nusxadan <b class="text-white">{{ number_format($arindaMavjudNusxa) }}</b> tasi hali bo'sh.</p>
                <div class="mega-footer">
                    <div class="progress-bar-track mt-1">
                        <div class="progress-bar-fill" style="width: {{ $arindaBandFoizi }}%; background-image: linear-gradient(135deg, #e74c3c, #c0392b);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================= --}}
    {{-- 2. IKKINCHI QATOR — bo'limlar bo'yicha kitoblar soni --}}
    {{-- ============================================================= --}}
    <div class="section-label mb-3"><i class="fas fa-shapes mr-1"></i> Bo'limlar bo'yicha taqsimot</div>
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="mid-card">
                <div class="mid-icon" style="background: rgba(78,115,223,0.15); color:#4dabf7;"><i class="fas fa-school"></i></div>
                <div>
                    <div class="mid-number">{{ number_format($jamiDarslik) }}</div>
                    <p class="mid-label mb-1">Maktab darsliklari</p>
                    <p class="mid-desc">Barcha sinflar uchun ro'yxatga olingan darslik nomlari soni.</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="mid-card">
                <div class="mid-icon" style="background: rgba(28,200,138,0.15); color:#1cc88a;"><i class="fas fa-feather-alt"></i></div>
                <div>
                    <div class="mid-number">{{ number_format($jamiBadiiy) }}</div>
                    <p class="mid-label mb-1">Badiiy kitoblar</p>
                    <p class="mid-desc">Adabiyot to'plamidagi badiiy asarlar nomlari soni.</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="mid-card">
                <div class="mid-icon" style="background: rgba(54,185,204,0.15); color:#36b9cc;"><i class="fas fa-laptop-code"></i></div>
                <div>
                    <div class="mid-number">{{ number_format($jamiElektron) }}</div>
                    <p class="mid-label mb-1">Elektron kitoblar</p>
                    <p class="mid-desc">{{ $elektronFaylli }} tasida fayl mavjud, {{ $elektronFayllsiz }} tasida hali yo'q.</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="mid-card">
                <div class="mid-icon" style="background: rgba(246,194,62,0.15); color:#f6c23e;"><i class="fas fa-shopping-cart"></i></div>
                <div>
                    <div class="mid-number">{{ number_format($jamiSotuvda) }}</div>
                    <p class="mid-label mb-1">Sotuvga qo'yilgan</p>
                    <p class="mid-desc">Shundan {{ $sotuvFoizi }}% ({{ $jamiSotilgan }} ta) allaqachon sotilgan.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================= --}}
    {{-- 3. GRAFIKLAR --}}
    {{-- ============================================================= --}}
    <div class="section-label mb-3"><i class="fas fa-chart-line mr-1"></i> Grafiklar va dinamika</div>
    <div class="row mb-4">
        <div class="col-lg-4 mb-4">
            <div class="card text-white border-0 shadow-sm chart-card h-100">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-chart-pie text-primary mr-2 icon-pulse"></i> Kitoblar turlari</h6>
                    <p class="text-muted small mb-3">Jami {{ number_format($jamiKitoblar) }} ta kitobning turlar bo'yicha taqsimoti. Bu grafik qaysi bo'limda eng ko'p resurs to'planganini ko'rsatadi.</p>
                    <div style="position:relative; height:260px;">
                        <canvas id="chartTurlari"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card text-white border-0 shadow-sm chart-card h-100">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-user-plus text-success mr-2 icon-pulse"></i> Ro'yxatdan o'tishlar</h6>
                    <p class="text-muted small mb-3">Oxirgi 6 oy davomida tizimga qo'shilgan yangi foydalanuvchilar soni oy kesimida. Joriy oyda {{ $royxatOxirgiOy }} kishi qo'shildi ({{ $royxatOsish >= 0 ? '+' : '' }}{{ $royxatOsish }}%).</p>
                    <div style="position:relative; height:260px;">
                        <canvas id="chartRoyxat"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card text-white border-0 shadow-sm chart-card h-100">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-coins text-warning mr-2 icon-pulse"></i> Sotuv tushumi</h6>
                    <p class="text-muted small mb-3">Oxirgi 6 oy davomida sotuvdan tushgan mablag' (so'mda). Joriy oy tushumi — {{ number_format($tushumOxirgiOy, 0, '.', ' ') }} so'm.</p>
                    <div style="position:relative; height:260px;">
                        <canvas id="chartTushum"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-6 mb-4">
            <div class="card text-white border-0 shadow-sm chart-card h-100">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-hand-holding text-danger mr-2 icon-pulse"></i> Arinda nusxalar holati</h6>
                    <p class="text-muted small mb-3">Maktab darsliklari va badiiy kitoblarning nusxalari qanchasi hozir o'quvchilar qo'lida, qanchasi bo'sh — jami {{ number_format($arindaUmumiyNusxa) }} nusxa asosida.</p>
                    <div style="position:relative; height:240px;">
                        <canvas id="chartArinda"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card text-white border-0 shadow-sm chart-card h-100">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-shopping-cart text-info mr-2 icon-pulse"></i> Sotuv bo'limi holati</h6>
                    <p class="text-muted small mb-3">Sotuvga qo'yilgan {{ number_format($jamiSotuvda) }} ta kitobning qanchasi sotilgan, qanchasi hali sotuvda turibdi.</p>
                    <div style="position:relative; height:240px;">
                        <canvas id="chartSotuvHolati"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================= --}}
    {{-- 4. JADVALLAR: TOP MUALLIFLAR + SO'NGGI FAOLLIK --}}
    {{-- ============================================================= --}}
    <div class="section-label mb-3"><i class="fas fa-list-ul mr-1"></i> Batafsil ro'yxatlar</div>
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card text-white border-0 shadow-sm chart-card h-100">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-user-edit text-primary mr-2 icon-pulse"></i> Eng faol mualliflar</h6>
                    <p class="text-muted small mb-3">Kutubxonada eng ko'p asari mavjud bo'lgan mualliflar reytingi.</p>
                    @if($topMualliflar->isEmpty())
                        <p class="text-muted small mb-0 py-4 text-center">Hozircha ma'lumot yo'q</p>
                    @else
                        <div class="d-flex flex-column" style="gap: 14px;">
                            @php $maxSoni = $topMualliflar->max('soni') ?: 1; @endphp
                            @foreach($topMualliflar as $i => $m)
                                <div class="author-row">
                                    <div class="author-rank">{{ $i + 1 }}</div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="text-white font-weight-bold">{{ $m->muallif }}</span>
                                            <span class="text-muted">{{ $m->soni }} ta</span>
                                        </div>
                                        <div class="progress-bar-track">
                                            <div class="progress-bar-fill" style="width: {{ round(($m->soni / $maxSoni) * 100) }}%;"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card text-white border-0 shadow-sm chart-card h-100">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-receipt text-success mr-2 icon-pulse"></i> So'nggi sotilgan kitoblar</h6>
                    <p class="text-muted small mb-3">Eng oxirgi amalga oshirilgan xaridlar ro'yxati.</p>
                    @if($songgiSotilgan->isEmpty())
                        <p class="text-muted small mb-0 py-4 text-center">Hozircha sotilgan kitob yo'q</p>
                    @else
                        <div class="d-flex flex-column" style="gap: 12px;">
                            @foreach($songgiSotilgan as $book)
                                <div class="mini-row">
                                    <div class="mini-row-icon" style="background: rgba(28,200,138,0.15); color:#1cc88a;"><i class="fas fa-book"></i></div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-white font-weight-bold small">{{ $book->nomi }}</p>
                                        <p class="mb-0 text-muted" style="font-size: 11.5px;">{{ $book->muallif }} &middot; {{ \Carbon\Carbon::parse($book->sotilgan_sana)->timezone('Asia/Tashkent')->format('d.m.Y') }}</p>
                                    </div>
                                    <div class="text-success font-weight-bold small">{{ number_format($book->narxi, 0, '.', ' ') }}<span class="text-muted" style="font-size:10px;"> so'm</span></div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card text-white border-0 shadow-sm chart-card h-100">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-user-clock text-info mr-2 icon-pulse"></i> So'nggi ro'yxatdan o'tganlar</h6>
                    <p class="text-muted small mb-3">Tizimga eng so'nggi qo'shilgan foydalanuvchilar.</p>
                    @if($songgiFoydalanuvchilar->isEmpty())
                        <p class="text-muted small mb-0 py-4 text-center">Hozircha ma'lumot yo'q</p>
                    @else
                        <div class="d-flex flex-column" style="gap: 12px;">
                            @foreach($songgiFoydalanuvchilar as $u)
                                <div class="mini-row">
                                    <div class="mini-row-icon" style="background: rgba(78,115,223,0.15); color:#4dabf7;"><i class="fas fa-user"></i></div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-white font-weight-bold small">{{ $u->name }}</p>
                                        <p class="mb-0 text-muted" style="font-size: 11.5px;">{{ ucfirst($u->rol ?? 'student') }} &middot; {{ $u->created_at ? $u->created_at->timezone('Asia/Tashkent')->format('d.m.Y') : '-' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    /* ==== Sarlavha bloki ==== */
    .page-header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        background: linear-gradient(135deg, #111827, #1a2436);
        border-radius: 18px;
        padding: 24px 28px;
        border: 1px solid rgba(255,255,255,0.06);
    }
    .page-header-icon {
        width: 60px; height: 60px; flex-shrink: 0;
        border-radius: 16px;
        background: rgba(78, 115, 223, 0.15);
        color: #4dabf7;
        display: flex; align-items: center; justify-content: center;
        font-size: 26px;
        animation: pulse 2.5s ease-in-out infinite;
    }
    .live-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(28, 200, 138, 0.15);
        color: #1cc88a;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 20px;
        border: 1px solid rgba(28, 200, 138, 0.3);
    }
    .live-badge i { animation: pulse 1.4s ease-in-out infinite; font-size: 8px; }

    .section-label {
        display: inline-flex;
        align-items: center;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #4dabf7;
        background: rgba(77, 171, 247, 0.1);
        padding: 6px 16px;
        border-radius: 20px;
    }

    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.12); }
    }

    /* ==== KATTA (mega) statistik kartalar ==== */
    .mega-card {
        background: linear-gradient(160deg, #1e293b 0%, #131c2b 100%);
        border-radius: 20px;
        padding: 28px 26px;
        border: 1px solid rgba(255,255,255,0.06);
        color: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
        animation: fadeSlideUp 0.5s ease-out both;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .mega-card::before {
        content: "";
        position: absolute;
        top: -40%; right: -30%;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        pointer-events: none;
    }
    .mega-card:hover {
        transform: translateY(-8px) scale(1.015);
    }
    .glow-primary:hover { box-shadow: 0 18px 40px rgba(78, 115, 223, 0.28); border-color: rgba(78, 115, 223, 0.4); }
    .glow-warning:hover { box-shadow: 0 18px 40px rgba(246, 194, 62, 0.25); border-color: rgba(246, 194, 62, 0.4); }
    .glow-info:hover     { box-shadow: 0 18px 40px rgba(54, 185, 204, 0.25); border-color: rgba(54, 185, 204, 0.4); }
    .glow-danger:hover   { box-shadow: 0 18px 40px rgba(231, 76, 60, 0.25); border-color: rgba(231, 76, 60, 0.4); }

    .mega-card-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
    .mega-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        transition: transform 0.3s ease;
    }
    .mega-card:hover .mega-icon { transform: rotate(-8deg) scale(1.1); }
    .bg-icon-primary { background: rgba(78, 115, 223, 0.18); color: #4dabf7; }
    .bg-icon-warning { background: rgba(246, 194, 62, 0.18); color: #f6c23e; }
    .bg-icon-info     { background: rgba(54, 185, 204, 0.18); color: #36b9cc; }
    .bg-icon-danger   { background: rgba(231, 76, 60, 0.18); color: #ef4444; }

    .trend-badge {
        font-size: 11px; font-weight: 700;
        padding: 4px 10px;
        border-radius: 14px;
        white-space: nowrap;
    }
    .trend-up   { background: rgba(28, 200, 138, 0.15); color: #1cc88a; }
    .trend-down { background: rgba(231, 76, 60, 0.15); color: #ef4444; }
    .trend-neutral { background: rgba(255,255,255,0.06); color: #9ca3af; }

    .mega-number {
        font-size: 38px;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 4px;
        letter-spacing: -0.5px;
    }
    .mega-label { font-size: 14px; font-weight: 700; color: #cbd5e1; margin-bottom: 8px; }
    .mega-desc { font-size: 12.5px; color: #8b93a5; line-height: 1.6; margin-bottom: 14px; flex-grow: 1; }
    .mega-footer { font-size: 11.5px; color: #6b7280; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 12px; margin-top: auto; }

    .dot-status { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 4px; }
    .dot-online { background: #1cc88a; box-shadow: 0 0 8px rgba(28,200,138,0.7); }
    .dot-offline { background: #6b7280; }

    /* ==== O'rta hajmdagi kartalar (bo'limlar) ==== */
    .mid-card {
        background: #1e293b;
        border-radius: 16px;
        padding: 22px;
        border: 1px solid rgba(255,255,255,0.05);
        display: flex;
        align-items: flex-start;
        gap: 16px;
        height: 100%;
        animation: fadeSlideUp 0.5s ease-out both;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .mid-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 26px rgba(0,0,0,0.3);
        border-color: rgba(77, 171, 247, 0.25);
    }
    .mid-icon {
        width: 48px; height: 48px; flex-shrink: 0;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 19px;
        transition: transform 0.3s ease;
    }
    .mid-card:hover .mid-icon { transform: scale(1.12); }
    .mid-number { font-size: 26px; font-weight: 800; color: #fff; line-height: 1.1; }
    .mid-label { font-size: 13px; font-weight: 700; color: #cbd5e1; }
    .mid-desc { font-size: 12px; color: #8b93a5; line-height: 1.5; margin: 0; }

    /* ==== Grafik kartalari ==== */
    .chart-card {
        border-radius: 18px !important;
        background-color: #111827 !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        animation: fadeSlideUp 0.55s ease-out both;
    }
    .chart-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(0,0,0,0.32) !important;
    }

    .icon-pulse { display: inline-block; animation: pulse 2.5s ease-in-out infinite; }

    /* ==== Progress bar ==== */
    .progress-bar-track {
        width: 100%;
        height: 9px;
        border-radius: 6px;
        background: rgba(255,255,255,0.06);
        overflow: hidden;
    }
    .progress-bar-fill {
        height: 100%;
        border-radius: 6px;
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        transition: width 1s ease;
    }

    /* ==== Muallif ro'yxati ==== */
    .author-row { display: flex; align-items: center; gap: 12px; }
    .author-rank {
        width: 28px; height: 28px; flex-shrink: 0;
        border-radius: 8px;
        background: rgba(78, 115, 223, 0.15);
        color: #8fb4ff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 12px;
    }

    /* ==== Mini qatorlar (sotilganlar / yangi foydalanuvchilar) ==== */
    .mini-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px;
        border-radius: 10px;
        transition: background 0.2s ease;
    }
    .mini-row:hover { background: rgba(255,255,255,0.03); }
    .mini-row-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
    }

    @media (max-width: 767px) {
        .mega-number { font-size: 30px; }
        .page-header { padding: 18px 20px; }
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const darkGridColor = 'rgba(255,255,255,0.06)';
    const mutedTextColor = '#9ca3af';

    Chart.defaults.color = mutedTextColor;
    Chart.defaults.font.family = "'Nunito', sans-serif";

    // ---- Katta raqamlarni 0 dan boshlab animatsiya bilan ko'rsatish ----
    document.querySelectorAll('.mega-number[data-count]').forEach(function (el) {
        const target = parseInt(el.getAttribute('data-count'), 10) || 0;
        const duration = 1200;
        const startTime = performance.now();

        function easeOutCubic(t) { return 1 - Math.pow(1 - t, 3); }

        function tick(now) {
            const progress = Math.min(1, (now - startTime) / duration);
            const eased = easeOutCubic(progress);
            const current = Math.floor(eased * target);
            el.textContent = current.toLocaleString('fr-FR').replace(/,/g, ' ');
            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = target.toLocaleString('fr-FR').replace(/,/g, ' ');
            }
        }
        requestAnimationFrame(tick);
    });

    // ---- 1. Kitoblar turlari (doughnut) ----
    new Chart(document.getElementById('chartTurlari'), {
        type: 'doughnut',
        data: {
            labels: ['Maktab darsliklari', 'Badiiy', 'Elektron', 'Sotuv'],
            datasets: [{
                data: [{{ $jamiDarslik }}, {{ $jamiBadiiy }}, {{ $jamiElektron }}, {{ $jamiSotuvTuri }}],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'],
                borderColor: '#111827',
                borderWidth: 3,
                hoverOffset: 10,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { animateScale: true, animateRotate: true, duration: 1200, easing: 'easeOutQuart' },
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14, font: { size: 11 } } } }
        }
    });

    // ---- 2. Ro'yxatdan o'tishlar (bar) ----
    new Chart(document.getElementById('chartRoyxat'), {
        type: 'bar',
        data: {
            labels: @json($oylikRoyxat->pluck('label')),
            datasets: [{
                label: "Yangi ro'yxatlar",
                data: @json($oylikRoyxat->pluck('count')),
                backgroundColor: '#1cc88a',
                borderRadius: 8,
                maxBarThickness: 38,
                hoverBackgroundColor: '#22e0a3',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 1200, easing: 'easeOutQuart' },
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: darkGridColor }, ticks: { precision: 0 } }
            }
        }
    });

    // ---- 3. Sotuv tushumi (line) ----
    new Chart(document.getElementById('chartTushum'), {
        type: 'line',
        data: {
            labels: @json($oylikTushum->pluck('label')),
            datasets: [{
                label: 'Tushum (so\'m)',
                data: @json($oylikTushum->pluck('sum')),
                borderColor: '#f6c23e',
                backgroundColor: 'rgba(246, 194, 62, 0.15)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#f6c23e',
                pointRadius: 5,
                pointHoverRadius: 7,
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 1400, easing: 'easeOutQuart' },
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: darkGridColor } }
            }
        }
    });

    // ---- 4. Arinda nusxalar holati (doughnut) ----
    new Chart(document.getElementById('chartArinda'), {
        type: 'doughnut',
        data: {
            labels: ['Band (arindada)', "Bo'sh (mavjud)"],
            datasets: [{
                data: [{{ $arindaBandNusxa }}, {{ $arindaMavjudNusxa }}],
                backgroundColor: ['#e74c3c', '#1cc88a'],
                borderColor: '#111827',
                borderWidth: 3,
                hoverOffset: 10,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { animateScale: true, animateRotate: true, duration: 1200, easing: 'easeOutQuart' },
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14, font: { size: 11 } } } }
        }
    });

    // ---- 5. Sotuv bo'limi holati (doughnut) ----
    new Chart(document.getElementById('chartSotuvHolati'), {
        type: 'doughnut',
        data: {
            labels: ['Sotilgan', 'Sotuvda (hali sotilmagan)'],
            datasets: [{
                data: [{{ $jamiSotilgan }}, {{ $jamiSotuvQoldiq }}],
                backgroundColor: ['#4e73df', '#36b9cc'],
                borderColor: '#111827',
                borderWidth: 3,
                hoverOffset: 10,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { animateScale: true, animateRotate: true, duration: 1200, easing: 'easeOutQuart' },
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14, font: { size: 11 } } } }
        }
    });
});
</script>
@endsection