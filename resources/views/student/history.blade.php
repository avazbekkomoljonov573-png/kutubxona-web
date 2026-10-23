@extends('layouts.app')

@section('content')
@php
    $turiRanglari = [
        'book_sold'   => ['fa-shopping-cart', '#1cc88a', 'Sotib olingan kitob'],
        'book_arinda' => ['fa-hand-holding',  '#f0883e', 'Arindaga olingan kitob'],
        'profile'     => ['fa-user-circle',   '#9db4f5', 'Profil'],
    ];

    $amalMalumot = [
        'buy'      => ['label' => 'Sotib olindi',     'class' => 'amal-create', 'icon' => 'fa-shopping-cart'],
        'borrow'   => ['label' => 'Arindaga olindi',  'class' => 'amal-borrow', 'icon' => 'fa-hand-holding'],
        'return'   => ['label' => 'Qaytarildi',       'class' => 'amal-update', 'icon' => 'fa-undo'],
        'update'   => ['label' => "O'zgartirildi",    'class' => 'amal-update', 'icon' => 'fa-pen'],
    ];

    $joriy = $tabGuruhlari[$bolim];
    $joriyRang = $joriy['color'];
    $filtrQuery = collect(request()->query())->except(['page', 'bolim'])->toArray();
@endphp
<div class="container py-4">

    {{-- ===================== SARLAVHA + O'QUVCHI BADGE ===================== --}}
    <div class="page-header mb-4">
        <div class="page-header-icon" style="background: {{ $joriyRang }}22; color: {{ $joriyRang }};">
            <i class="fas {{ $joriy['icon'] }}"></i>
        </div>
        <div>
            <h4 class="mb-1 text-white font-weight-bold">Mening Tarixim</h4>
            <p class="text-muted mb-0">Sizning tizimdagi barcha faolliklaringiz: sotib olganlaringiz, arindaga olganlaringiz va profil o'zgarishlari</p>
        </div>

        {{-- O'quvchi sifatida kirilganligi aniq ko'rinib turishi uchun badge --}}
        <div class="student-badge">
            <div class="student-badge-avatar"><i class="fas fa-user-graduate"></i></div>
            <div class="student-badge-info">
                <span class="student-badge-role">O'quvchi</span>
                <span class="student-badge-name">{{ Auth::user()->name ?? 'Mehmon' }}</span>
            </div>
        </div>
    </div>

    {{-- ===================== TAB NAVIGATSIYASI ===================== --}}
    <div class="history-tabs mb-4">
        @foreach($tabGuruhlari as $key => $info)
            <a href="{{ route('history', array_merge($filtrQuery, ['bolim' => $key])) }}"
               class="history-tab {{ $bolim === $key ? 'active' : '' }}"
               style="--tab-color: {{ $info['color'] }};">
                <i class="fas {{ $info['icon'] }}"></i>
                <span>{{ $info['label'] }}</span>
                <span class="tab-count">{{ $tabSoni[$key] }}</span>
            </a>
        @endforeach
    </div>

    {{-- ===================== STATISTIKA ===================== --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">{{ $joriy['label'] }} — jami</div>
                        <div class="h4 mb-0 font-weight-bold">{{ number_format($bolimJami) }}</div>
                        <p class="small text-muted mb-0 mt-1">Ushbu bo'limdagi barcha yozuvlar</p>
                    </div>
                    <div class="rounded p-2" style="background: {{ $joriyRang }}22;"><i class="fas {{ $joriy['icon'] }} fa-lg" style="color: {{ $joriyRang }};"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Bugungi amallar</div>
                        <div class="h4 mb-0 font-weight-bold text-info">{{ number_format($bolimBugungi) }}</div>
                        <p class="small text-muted mb-0 mt-1">Bugun bajarilgan faolliklar</p>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="far fa-calendar-check text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== FILTR ===================== --}}
    <div class="card text-white border-0 shadow-sm mb-4" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-3">
            <form method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="bolim" value="{{ $bolim }}">
                <div class="col-md-5 mb-2">
                    <label class="text-muted small text-uppercase font-weight-bold">Amal turi</label>
                    <select name="amal" class="form-control bg-dark text-white border-secondary input-anim">
                        <option value="">Barchasi</option>
                        <option value="buy" {{ request('amal')=='buy'?'selected':'' }}>Sotib olindi</option>
                        <option value="borrow" {{ request('amal')=='borrow'?'selected':'' }}>Arindaga olindi</option>
                        <option value="return" {{ request('amal')=='return'?'selected':'' }}>Qaytarildi</option>
                        <option value="update" {{ request('amal')=='update'?'selected':'' }}>O'zgartirildi</option>
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="text-muted small text-uppercase font-weight-bold">Sana</label>
                    <input type="date" name="sana" value="{{ request('sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
                </div>
                <div class="col-md-3 mb-2 d-flex gap-2">
                    <button type="submit" class="btn btn-info btn-anim flex-grow-1"><i class="fas fa-filter mr-1"></i> Saralash</button>
                    <a href="{{ route('history', ['bolim' => $bolim]) }}" class="btn btn-secondary btn-anim ml-2" title="Tozalash"><i class="fas fa-redo"></i></a>
                </div>
            </form>
        </div>
    </div>

    {{-- ===================== YOZUVLAR RO'YXATI (accordion) ===================== --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3" style="border-color: rgba(255,255,255,0.08) !important;">
                <h5 class="mb-0"><i class="fas {{ $joriy['icon'] }} mr-2" style="color: {{ $joriyRang }};"></i> {{ $joriy['label'] }}</h5>
                <span class="small text-muted">{{ $logs->total() }} ta yozuv topildi</span>
            </div>

            @forelse($logs as $log)
                @php
                    $turiInfo = $turiRanglari[$log->turi] ?? ['fa-circle', '#6b7280', $log->turi];
                    $amalInfo = $amalMalumot[$log->amal] ?? ['label' => ucfirst($log->amal), 'class' => 'amal-default', 'icon' => 'fa-circle'];
                @endphp
                <div class="history-row" data-target="#detail-{{ $log->id }}">
                    <div class="history-row-main">
                        <div class="history-row-icon" style="background: {{ $turiInfo[1] }}22; color: {{ $turiInfo[1] }};">
                            <i class="fas {{ $amalInfo['icon'] }}"></i>
                        </div>
                        <div class="history-row-body">
                            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                <span class="history-row-title">{{ $log->sarlavha }}</span>
                                <span class="amal-badge {{ $amalInfo['class'] }}">{{ $amalInfo['label'] }}</span>
                                @if($bolim === 'barchasi')
                                    <span class="turi-badge" style="background: {{ $turiInfo[1] }}22; color: {{ $turiInfo[1] }}; border-color: {{ $turiInfo[1] }}55;">
                                        <i class="fas {{ $turiInfo[0] }} mr-1"></i>{{ $turiInfo[2] }}
                                    </span>
                                @endif
                            </div>
                            @if($log->tavsif)
                                <div class="history-row-desc">{{ $log->tavsif }}</div>
                            @endif
                            <div class="history-row-meta">
                                <span><i class="far fa-clock mr-1"></i>{{ $log->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span>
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
                                    @if($v === null || is_array($v) || in_array($k, ['password', 'remember_token']))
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
                    <i class="fas fa-folder-open fa-3x mb-3 d-block" style="opacity: .5;"></i>
                    <h6 class="text-white mb-1">Bu bo'limda hozircha tarix yo'q</h6>
                    <p class="mb-0 small">Kitob sotib olganingizda, arindaga olganingizda yoki profilingizni o'zgartirganingizda, ular shu yerda ko'rinadi.</p>
                </div>
            @endforelse

            <div class="mt-4">{{ $logs->appends(request()->query())->links() }}</div>
        </div>
    </div>
</div>

<style>
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }

    /* ==== Sarlavha bloki ==== */
    .page-header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        background: linear-gradient(135deg, #111827, #1a2436);
        border-radius: 16px;
        padding: 18px 22px;
        border: 1px solid rgba(255,255,255,0.06);
    }
    .page-header-icon {
        width: 52px; height: 52px; flex-shrink: 0;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        transition: all .3s ease;
    }

    /* ==== O'quvchi badge (kirganligi aniq ko'rinib turadi) ==== */
    .student-badge {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(28, 200, 138, 0.1);
        border: 1px solid rgba(28, 200, 138, 0.3);
        border-radius: 14px;
        padding: 8px 16px;
        margin-left: auto;
    }
    .student-badge-avatar {
        width: 40px; height: 40px; border-radius: 50%;
        background-image: linear-gradient(135deg, #1cc88a, #17a673);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 17px; flex-shrink: 0;
        box-shadow: 0 0 12px rgba(28, 200, 138, 0.4);
    }
    .student-badge-info { display: flex; flex-direction: column; line-height: 1.3; }
    .student-badge-role {
        font-size: 10.5px; text-transform: uppercase; font-weight: 700;
        color: #1cc88a; letter-spacing: 0.5px;
    }
    .student-badge-name { font-size: 14px; font-weight: 700; color: #fff; }

    @media (max-width: 767px) {
        .student-badge { margin-left: 0; width: 100%; justify-content: center; }
    }

    /* ==== Tab navigatsiyasi ==== */
    .history-tabs {
        display: flex; flex-wrap: wrap; gap: 8px;
        background: #111827; border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px; padding: 10px;
    }
    .history-tab {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 16px; border-radius: 12px;
        color: #9ca3af; text-decoration: none; font-size: 13.5px; font-weight: 700;
        background: transparent; border: 1px solid transparent;
        transition: all .25s ease;
        white-space: nowrap;
    }
    .history-tab i { font-size: 13px; color: var(--tab-color); opacity: .8; transition: all .25s ease; }
    .history-tab:hover { color: #fff; background: rgba(255,255,255,0.04); text-decoration: none; }
    .history-tab.active {
        color: #fff;
        background: color-mix(in srgb, var(--tab-color) 20%, transparent);
        border-color: color-mix(in srgb, var(--tab-color) 45%, transparent);
        box-shadow: 0 4px 14px color-mix(in srgb, var(--tab-color) 25%, transparent);
        transform: translateY(-1px);
    }
    .history-tab.active i { opacity: 1; }
    .tab-count {
        background: rgba(255,255,255,0.08); color: #e5e7eb;
        font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 20px;
        min-width: 22px; text-align: center;
    }
    .history-tab.active .tab-count { background: var(--tab-color); color: #0b1220; }

    /* ==== Statistika kartalari ==== */
    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .stat-card { transition: transform 0.25s ease, box-shadow 0.25s ease; animation: fadeSlideUp 0.4s ease-out both; }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important; }

    /* ==== Inputlar / tugmalar ==== */
    .input-anim { transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.15s ease; }
    .input-anim:focus { border-color: #4dabf7 !important; box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25) !important; }
    .input-anim:hover:not(:focus) { border-color: #6c8fff !important; }
    .btn-anim { position: relative; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease; }
    .btn-anim:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); filter: brightness(1.08); }
    .btn-anim:active { transform: translateY(0px) scale(0.97); }

    /* ==== Har bir tarix qatori (accordion) ==== */
    .history-row {
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 14px;
        margin-bottom: 10px;
        background: #0f1826;
        overflow: hidden;
        transition: border-color .2s ease, background .2s ease;
    }
    .history-row:hover { border-color: rgba(255,255,255,0.14); background: #131f30; }
    .history-row-main {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 14px 16px; cursor: pointer;
    }
    .history-row-icon {
        width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 15px;
    }
    .history-row-body { flex-grow: 1; min-width: 0; }
    .history-row-title { color: #fff; font-weight: 700; font-size: 14.5px; }
    .history-row-desc { color: #9ca3af; font-size: 12.5px; margin-top: 3px; line-height: 1.5; }
    .history-row-meta { display: flex; gap: 16px; margin-top: 8px; font-size: 11.5px; color: #6b7280; }
    .history-expand-btn {
        background: none; border: none; color: #6b7280; font-size: 13px;
        width: 28px; height: 28px; border-radius: 8px; flex-shrink: 0;
        transition: all .2s ease;
    }
    .history-expand-btn:hover { background: rgba(255,255,255,0.06); color: #fff; }
    .history-row.open .history-expand-btn i { transform: rotate(180deg); }
    .history-expand-btn i { transition: transform .25s ease; }

    .amal-badge {
        font-size: 10.5px; font-weight: 800; padding: 3px 10px; border-radius: 20px;
        text-transform: uppercase; letter-spacing: .3px;
    }
    .amal-create { background: rgba(28, 200, 138, 0.18); color: #34d399; }
    .amal-update { background: rgba(78, 115, 223, 0.18); color: #818cf8; }
    .amal-borrow { background: rgba(240, 136, 62, 0.18); color: #fb923c; }
    .amal-default { background: rgba(107, 114, 128, 0.18); color: #9ca3af; }

    .turi-badge {
        font-size: 10.5px; font-weight: 700; padding: 3px 10px; border-radius: 20px;
        border: 1px solid;
    }

    /* ==== Accordion ochilganda ko'rinadigan snapshot ma'lumot ==== */
    .history-row-detail {
        display: none;
        padding: 0 16px 16px 70px;
        border-top: 1px solid rgba(255,255,255,0.05);
    }
    @keyframes historyFadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .history-row.open .history-row-detail { display: block; animation: historyFadeUp .25s ease-out both; }
    .detail-grid {
        display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 8px; margin-top: 14px;
    }
    .detail-item {
        background: #0b1220; border: 1px solid rgba(255,255,255,0.05);
        border-radius: 10px; padding: 8px 12px;
    }
    .detail-key { color: #6b7280; font-size: 10px; text-transform: uppercase; font-weight: 800; letter-spacing: .4px; }
    .detail-val { color: #e5e7eb; font-size: 13px; font-weight: 600; margin-top: 2px; word-break: break-word; }

    @media (max-width: 767px) {
        .history-row-main { flex-wrap: wrap; }
        .history-row-detail { padding-left: 16px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.history-row-main').forEach(function (mainRow) {
        mainRow.addEventListener('click', function () {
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