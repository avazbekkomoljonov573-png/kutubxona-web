@extends('layouts.app')

@section('content')
@php
    // Har bir yozuv turi (turi ustuni) uchun ikon/rang/nom — faqat "Barchasi"
    // tabida qatorlar rangli belgi bilan ajratilishi uchun ishlatiladi.
    $turiRanglari = [
        'student'       => ['fa-user-graduate', '#4dabf7', "O'quvchi"],
        'profile'       => ['fa-user-circle',   '#9db4f5', 'Profil'],
        'book_badiiy'   => ['fa-feather-alt',    '#f6c23e', 'Badiy kitob'],
        'book_elektron' => ['fa-laptop-code',    '#36b9cc', 'Elektron kitob'],
        'book_darslik'  => ['fa-book',           '#e74c3c', 'Darslik kitob'],
        'book_sotuv'    => ['fa-shopping-cart',  '#1cc88a', 'Sotuv kitobi'],
        'book_sold'     => ['fa-shopping-cart',  '#1cc88a', 'Sotilgan kitob'],
        'book_arinda'   => ['fa-hand-holding',   '#f0883e', 'Arindagi kitob'],
        'school'        => ['fa-school',         '#e74c3c', 'Maktab yozuvi'],
        'fond'          => ['fa-boxes',          '#e74c3c', 'Fan fondi'],
    ];

    $amalMalumot = [
        'create'    => ['label' => "Qo'shildi",      'class' => 'amal-create',  'icon' => 'fa-plus'],
        'register'  => ['label' => "Ro'yxatdan o'tdi",'class' => 'amal-create', 'icon' => 'fa-user-plus'],
        'buy'       => ['label' => 'Sotildi',         'class' => 'amal-create',  'icon' => 'fa-shopping-cart'],
        'update'    => ['label' => "O'zgartirildi",   'class' => 'amal-update',  'icon' => 'fa-pen'],
        'return'    => ['label' => 'Qaytarildi',      'class' => 'amal-update',  'icon' => 'fa-undo'],
        'borrow'    => ['label' => 'Arindaga olindi', 'class' => 'amal-borrow',  'icon' => 'fa-hand-holding'],
        'delete'    => ['label' => "O'chirildi",      'class' => 'amal-delete',  'icon' => 'fa-trash-alt'],
        'login'     => ['label' => 'Kirdi',           'class' => 'amal-login',   'icon' => 'fa-sign-in-alt'],
        'restore'   => ['label' => 'Tiklandi',        'class' => 'amal-restore', 'icon' => 'fa-history'],
    ];

    $joriy = $tabGuruhlari[$bolim];
    $joriyRang = $joriy['color'];

    // Filtrlar o'zgarganda ham joriy tab saqlanib qolishi uchun query
    // ichidagi 'page' ni olib tashlaymiz, 'bolim' esa har bir tab
    // havolasida alohida yoziladi.
    $filtrQuery = collect(request()->query())->except(['page', 'bolim'])->toArray();
@endphp
<div class="container py-4">

    {{-- ===================== SARLAVHA ===================== --}}
    <div class="history-hero mb-4" style="--accent: {{ $joriyRang }};">
        <div class="history-hero-icon"><i class="fas {{ $joriy['icon'] }}"></i></div>
        <div class="flex-grow-1">
            <h4 class="mb-1 text-white font-weight-bold">Tizim Tarixi</h4>
            <p class="text-muted mb-0">Har bir bo'lim alohida ko'rinadi — hech narsa o'chib ketmaydi, o'chirilgan yozuvlar ham shu yerda to'liq ma'lumoti bilan saqlanadi va kerak bo'lsa qayta tiklanadi</p>
        </div>
        <a href="{{ route('admin.history.export', array_merge($filtrQuery, ['bolim' => $bolim])) }}" class="btn btn-outline-success rounded-pill px-4 py-2 btn-anim flex-shrink-0">
            <i class="fas fa-file-excel mr-2"></i> Excel yuklash
        </a>
    </div>

  

    {{-- ===================== TAB NAVIGATSIYASI ===================== --}}
    <div class="history-tabs mb-4">
        @foreach($tabGuruhlari as $key => $info)
            <a href="{{ route('admin.history', array_merge($filtrQuery, ['bolim' => $key])) }}"
               class="history-tab {{ $bolim === $key ? 'active' : '' }}"
               style="--tab-color: {{ $info['color'] }};">
                <i class="fas {{ $info['icon'] }}"></i>
                <span>{{ $info['label'] }}</span>
                <span class="tab-count">{{ $tabSoni[$key] }}</span>
            </a>
        @endforeach
    </div>

    {{-- ===================== JORIY BO'LIM STATISTIKASI ===================== --}}
    <div class="row mb-4 history-fade-in">
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background:#1e293b;color:#fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">{{ $joriy['label'] }} — jami</div>
                        <div class="h4 mb-0 font-weight-bold">{{ number_format($bolimJami) }}</div>
                    </div>
                    <div class="rounded p-2" style="background: {{ $joriyRang }}22;"><i class="fas {{ $joriy['icon'] }} fa-lg" style="color: {{ $joriyRang }};"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background:#1e293b;color:#fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Bugungi amallar</div>
                        <div class="h4 mb-0 font-weight-bold text-info">{{ number_format($bolimBugungi) }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="far fa-calendar-check text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background:#1e293b;color:#fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">O'chirilganlar</div>
                        <div class="h4 mb-0 font-weight-bold text-danger">{{ number_format($bolimOchirilgan) }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-danger"><i class="fas fa-trash-alt text-danger fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background:#1e293b;color:#fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Qo'shilgan / bajarilgan</div>
                        <div class="h4 mb-0 font-weight-bold text-success">{{ number_format($bolimQoshilgan) }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-success"><i class="fas fa-plus-circle text-success fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== BO'LIMLAR TAQSIMOTI (faqat "Barchasi" tabida) ===================== --}}
    @if($bolim === 'barchasi')
        <div class="card text-white border-0 shadow-sm mb-4 history-fade-in" style="border-radius:16px;background-color:#111827;">
            <div class="card-body p-4">
                <h6 class="text-muted text-uppercase small font-weight-bold mb-3"><i class="fas fa-chart-bar mr-1"></i> Bo'limlar bo'yicha taqsimot</h6>
                @php $maxTab = max(array_values(array_diff_key($tabSoni, ['barchasi' => 0]))) ?: 1; @endphp
                @foreach($tabGuruhlari as $key => $info)
                    @if($key === 'barchasi') @continue @endif
                    <div class="d-flex align-items-center mb-2">
                        <div style="width:170px;" class="small text-muted"><i class="fas {{ $info['icon'] }} mr-1"></i>{{ $info['label'] }}</div>
                        <div class="flex-grow-1 mr-2 bar-track">
                            <div class="bar-fill" style="width:{{ ($tabSoni[$key]/$maxTab)*100 }}%;background:{{ $info['color'] }};"></div>
                        </div>
                        <div style="width:36px;" class="text-right small font-weight-bold">{{ $tabSoni[$key] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ===================== FILTR ===================== --}}
    <div class="card text-white border-0 shadow-sm mb-4 history-fade-in" style="border-radius:16px;background-color:#111827;">
        <div class="card-body p-3">
            <form method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="bolim" value="{{ $bolim }}">
                <div class="col-md-3 mb-2">
                    <label class="text-muted small text-uppercase font-weight-bold">Amal</label>
                    <select name="amal" class="form-control bg-secondary text-white border-0" style="border-radius:8px;">
                        <option value="">Barchasi</option>
                        <option value="create" {{ request('amal')=='create'?'selected':'' }}>Qo'shildi</option>
                        <option value="update" {{ request('amal')=='update'?'selected':'' }}>O'zgartirildi</option>
                        <option value="delete" {{ request('amal')=='delete'?'selected':'' }}>O'chirildi</option>
                        <option value="restore" {{ request('amal')=='restore'?'selected':'' }}>Tiklandi</option>
                        <option value="buy" {{ request('amal')=='buy'?'selected':'' }}>Sotildi</option>
                        <option value="borrow" {{ request('amal')=='borrow'?'selected':'' }}>Arindaga olindi</option>
                        <option value="return" {{ request('amal')=='return'?'selected':'' }}>Qaytarildi</option>
                        <option value="register" {{ request('amal')=='register'?'selected':'' }}>Ro'yxatdan o'tdi</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="text-muted small text-uppercase font-weight-bold">Sana</label>
                    <input type="date" name="sana" value="{{ request('sana') }}" class="form-control bg-secondary text-white border-0" style="border-radius:8px;">
                </div>
                <div class="col-md-4 mb-2">
                    <label class="text-muted small text-uppercase font-weight-bold">Qidiruv</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-secondary border-0 text-white"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-secondary text-white border-0" placeholder="Sarlavha yoki tavsif bo'yicha..." style="border-radius:0 8px 8px 0;">
                    </div>
                </div>
                <div class="col-md-2 mb-2 d-flex gap-2">
                    <button type="submit" class="btn btn-info btn-anim flex-grow-1"><i class="fas fa-filter mr-1"></i> Saralash</button>
                    <a href="{{ route('admin.history', ['bolim' => $bolim]) }}" class="btn btn-secondary btn-anim ml-2" title="Tozalash"><i class="fas fa-redo"></i></a>
                </div>
            </form>
        </div>
    </div>

    {{-- ===================== YOZUVLAR RO'YXATI (accordion) ===================== --}}
    <div class="card text-white border-0 shadow-sm history-fade-in" style="border-radius:16px;background-color:#111827;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3" style="border-color:rgba(255,255,255,.08)!important;">
                <h5 class="mb-0"><i class="fas {{ $joriy['icon'] }} mr-2" style="color: {{ $joriyRang }};"></i> {{ $joriy['label'] }} — barcha amallar</h5>
                <span class="small text-muted">{{ $logs->total() }} ta yozuv topildi</span>
            </div>

            @forelse($logs as $log)
                @php
                    $turiInfo = $turiRanglari[$log->turi] ?? ['fa-circle', '#6b7280', $log->turi];
                    $amalInfo = $amalMalumot[$log->amal] ?? ['label' => ucfirst($log->amal), 'class' => 'amal-default', 'icon' => 'fa-circle'];
                    // Ushbu o'chirish yozuvini tiklash mumkinmi?
                    $tiklanadiganModel = $log->amal === 'delete' ? \App\ActivityLog::tiklanadiganModel($log->turi) : null;
                @endphp
                <div class="history-row" data-target="#detail-{{ $log->id }}">
                    <div class="history-row-main">
                        <div class="history-row-icon" style="background:{{ $turiInfo[1] }}22;color:{{ $turiInfo[1] }};">
                            <i class="fas {{ $amalInfo['icon'] }}"></i>
                        </div>
                        <div class="history-row-body">
                            <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                                <span class="history-row-title">{{ $log->sarlavha }}</span>
                                <span class="amal-badge {{ $amalInfo['class'] }}">{{ $amalInfo['label'] }}</span>
                                @if($bolim === 'barchasi')
                                    <span class="turi-badge" style="background:{{ $turiInfo[1] }}22;color:{{ $turiInfo[1] }};border-color:{{ $turiInfo[1] }}55;">
                                        <i class="fas {{ $turiInfo[0] }} mr-1"></i>{{ $turiInfo[2] }}
                                    </span>
                                @endif

                                {{-- ===== TIKLASH TUGMASI / TIKLANGAN BELGISI ===== --}}
                                @if($log->amal === 'delete')
                                    @if($log->restored)
                                        <span class="amal-badge amal-restore"><i class="fas fa-check mr-1"></i>Tiklangan</span>
                                    @elseif($tiklanadiganModel)
                                        <form action="{{ route('admin.history.restore', $log->id) }}" method="POST"
                                              class="d-inline-block m-0"
                                              onclick="event.stopPropagation();"
                                              onsubmit="return confirm('&quot;{{ addslashes($log->sarlavha) }}&quot; yozuvini tiklashni tasdiqlaysizmi?\n\nBu ma\'lumot asl bo\'limga qayta qo\'shiladi.');">
                                            @csrf
                                            <button type="submit" class="restore-btn"><i class="fas fa-undo mr-1"></i>Tiklash</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                            @if($log->tavsif)
                                <div class="history-row-desc">{{ $log->tavsif }}</div>
                            @endif
                            <div class="history-row-meta">
                                <span><i class="far fa-clock mr-1"></i>{{ $log->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span>
                                <span><i class="far fa-user mr-1"></i>{{ $log->user_name ?? 'Tizim' }}</span>
                            </div>
                        </div>
                        @if($log->malumot)
                            <button type="button" class="history-expand-btn"><i class="fas fa-chevron-down"></i></button>
                        @endif
                    </div>

                    @if($log->malumot)
                        <div class="history-row-detail" id="detail-{{ $log->id }}">
                            <div class="detail-grid">
                                @foreach($log->malumot as $k => $v)
                                    @if($v === null || is_array($v))
                                        @continue
                                    @endif
                                    <div class="detail-item">
                                        <div class="detail-key">{{ $k }}</div>
                                        <div class="detail-val">{{ $v }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    <i class="fas fa-folder-open fa-3x mb-3 d-block" style="opacity:.5;"></i>
                    <h6 class="text-white mb-1">Bu bo'limda hozircha tarix yo'q</h6>
                    <p class="mb-0 small">Filtrlarni tozalab qayta urinib ko'ring yoki boshqa bo'limni tanlang.</p>
                </div>
            @endforelse

            <div class="mt-4">{{ $logs->appends(request()->query())->links() }}</div>
        </div>
    </div>
</div>

<style>
    .bg-soft-info{background-color:rgba(54,185,204,.15)!important;}
    .bg-soft-danger{background-color:rgba(220,53,69,.15)!important;}
    .bg-soft-success{background-color:rgba(28,200,138,.15)!important;}

    /* ==== Hero ==== */
    .history-hero{
        display:flex; align-items:center; gap:18px; flex-wrap:wrap;
        background:linear-gradient(135deg,#111827,#1a2436);
        border-radius:18px; padding:20px 24px;
        border:1px solid rgba(255,255,255,.06);
        border-left:4px solid var(--accent);
        transition: border-color .3s ease;
    }
    .history-hero-icon{
        width:56px; height:56px; flex-shrink:0; border-radius:16px;
        background: color-mix(in srgb, var(--accent) 18%, transparent);
        color: var(--accent);
        display:flex; align-items:center; justify-content:center; font-size:24px;
        transition: all .3s ease;
    }

    /* ==== Tab navigatsiyasi ==== */
    .history-tabs{
        display:flex; flex-wrap:wrap; gap:8px;
        background:#111827; border:1px solid rgba(255,255,255,.06);
        border-radius:16px; padding:10px;
    }
    .history-tab{
        display:flex; align-items:center; gap:8px;
        padding:10px 16px; border-radius:12px;
        color:#9ca3af; text-decoration:none; font-size:13.5px; font-weight:700;
        background: transparent; border:1px solid transparent;
        transition: all .25s ease;
        white-space:nowrap;
    }
    .history-tab i{ font-size:13px; color: var(--tab-color); opacity:.8; transition: all .25s ease; }
    .history-tab:hover{ color:#fff; background: rgba(255,255,255,.04); text-decoration:none; }
    .history-tab.active{
        color:#fff;
        background: color-mix(in srgb, var(--tab-color) 20%, transparent);
        border-color: color-mix(in srgb, var(--tab-color) 45%, transparent);
        box-shadow: 0 4px 14px color-mix(in srgb, var(--tab-color) 25%, transparent);
        transform: translateY(-1px);
    }
    .history-tab.active i{ opacity:1; }
    .tab-count{
        background: rgba(255,255,255,.08); color:#e5e7eb;
        font-size:11px; font-weight:800; padding:2px 8px; border-radius:20px;
        min-width:22px; text-align:center;
    }
    .history-tab.active .tab-count{
        background: var(--tab-color); color:#0b1220;
    }

    /* ==== Animatsiya: har safar sahifa/tab yuklanganda yumshoq paydo bo'ladi ==== */
    @keyframes historyFadeUp{
        from{ opacity:0; transform: translateY(10px); }
        to{ opacity:1; transform: translateY(0); }
    }
    .history-fade-in{ animation: historyFadeUp .35s ease-out both; }
    .history-fade-in:nth-of-type(2){ animation-delay:.05s; }
    .history-fade-in:nth-of-type(3){ animation-delay:.1s; }

    .stat-card{ transition: transform .25s ease, box-shadow .25s ease; }
    .stat-card:hover{ transform: translateY(-4px); box-shadow:0 10px 24px rgba(0,0,0,.35)!important; }

    .btn-anim{ transition: transform .2s ease, box-shadow .25s ease, filter .2s ease; }
    .btn-anim:hover{ transform: translateY(-3px); box-shadow:0 8px 20px rgba(0,0,0,.35); filter:brightness(1.08); }

    /* ==== Taqsimot barlar ==== */
    .bar-track{ background:#1e293b; border-radius:6px; height:10px; overflow:hidden; }
    .bar-fill{ height:100%; border-radius:6px; transition: width .6s ease; }

    /* ==== Har bir tarix qatori (accordion) ==== */
    .history-row{
        border:1px solid rgba(255,255,255,.06);
        border-radius:14px;
        margin-bottom:10px;
        background:#0f1826;
        overflow:hidden;
        transition: border-color .2s ease, background .2s ease;
    }
    .history-row:hover{ border-color: rgba(255,255,255,.14); background:#131f30; }
    .history-row-main{
        display:flex; align-items:flex-start; gap:14px;
        padding:14px 16px; cursor:pointer;
    }
    .history-row-icon{
        width:40px; height:40px; border-radius:12px; flex-shrink:0;
        display:flex; align-items:center; justify-content:center; font-size:15px;
    }
    .history-row-body{ flex-grow:1; min-width:0; }
    .history-row-title{ color:#fff; font-weight:700; font-size:14.5px; }
    .history-row-desc{ color:#9ca3af; font-size:12.5px; margin-top:3px; line-height:1.5; }
    .history-row-meta{
        display:flex; gap:16px; margin-top:8px; font-size:11.5px; color:#6b7280;
    }
    .history-expand-btn{
        background:none; border:none; color:#6b7280; font-size:13px;
        width:28px; height:28px; border-radius:8px; flex-shrink:0;
        transition: all .2s ease;
    }
    .history-expand-btn:hover{ background:rgba(255,255,255,.06); color:#fff; }
    .history-row.open .history-expand-btn i{ transform: rotate(180deg); }
    .history-expand-btn i{ transition: transform .25s ease; }

    .amal-badge{
        font-size:10.5px; font-weight:800; padding:3px 10px; border-radius:20px;
        text-transform:uppercase; letter-spacing:.3px;
    }
    .amal-create{ background:rgba(28,200,138,.18); color:#34d399; }
    .amal-update{ background:rgba(78,115,223,.18); color:#818cf8; }
    .amal-delete{ background:rgba(220,53,69,.18); color:#f87171; }
    .amal-borrow{ background:rgba(240,136,62,.18); color:#fb923c; }
    .amal-login{ background:rgba(54,185,204,.18); color:#22d3ee; }
    .amal-restore{ background:rgba(54,185,204,.18); color:#22d3ee; }
    .amal-default{ background:rgba(107,114,128,.18); color:#9ca3af; }

    .turi-badge{
        font-size:10.5px; font-weight:700; padding:3px 10px; border-radius:20px;
        border:1px solid;
    }

    /* ==== Tiklash tugmasi ==== */
    .restore-btn{
        display:inline-flex; align-items:center;
        background:rgba(28,200,138,.15); color:#34d399;
        border:1px solid rgba(28,200,138,.35);
        font-size:10.5px; font-weight:800; text-transform:uppercase; letter-spacing:.3px;
        padding:3px 10px; border-radius:20px; cursor:pointer;
        transition: all .2s ease;
    }
    .restore-btn:hover{ background:rgba(28,200,138,.3); color:#fff; transform: translateY(-1px); }

    /* ==== Accordion ochilganda ko'rinadigan snapshot ma'lumot ==== */
    .history-row-detail{
        display:none;
        padding:0 16px 16px 70px;
        border-top:1px solid rgba(255,255,255,.05);
    }
    .history-row.open .history-row-detail{ display:block; animation: historyFadeUp .25s ease-out both; }
    .detail-grid{
        display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr));
        gap:8px; margin-top:14px;
    }
    .detail-item{
        background:#0b1220; border:1px solid rgba(255,255,255,.05);
        border-radius:10px; padding:8px 12px;
    }
    .detail-key{ color:#6b7280; font-size:10px; text-transform:uppercase; font-weight:800; letter-spacing:.4px; }
    .detail-val{ color:#e5e7eb; font-size:13px; font-weight:600; margin-top:2px; word-break:break-word; }

    @media (max-width: 767px){
        .history-row-main{ flex-wrap:wrap; }
        .history-row-detail{ padding-left:16px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.history-row-main').forEach(function (mainRow) {
        mainRow.addEventListener('click', function (e) {
            // Tiklash tugmasi/formasi bosilganda accordion ochilib ketmasin
            if (e.target.closest('form') || e.target.closest('.restore-btn')) {
                return;
            }
            const row = mainRow.closest('.history-row');
            if (!row.querySelector('.history-row-detail')) return;
            row.classList.toggle('open');
            const detail = row.querySelector('.history-row-detail');
            detail.style.display = row.classList.contains('open') ? 'block' : 'none';
        });
    });
});
</script>
@endsection