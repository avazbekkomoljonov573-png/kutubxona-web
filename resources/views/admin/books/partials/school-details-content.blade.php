<div class="sdc-wrap">

    {{-- Sarlavha: o'quvchi ma'lumotlari --}}
    <div class="sdc-header">
        <div class="sdc-avatar"><i class="fas fa-user-graduate"></i></div>
        <div class="sdc-header-info">
            <h5 class="sdc-name">{{ $record->ism_familiya }}</h5>
            <div class="sdc-badges">
                <span class="sdc-badge sdc-badge-blue">
                    <i class="fas fa-layer-group mr-1"></i> {{ $record->sinf }}-sinf{{ $record->sinf_harfi ? ' "'.$record->sinf_harfi.'"' : '' }}
                </span>
                <span class="sdc-badge sdc-badge-purple">
                    <i class="fas fa-hashtag mr-1"></i> ID #{{ $record->id }}
                </span>
            </div>
        </div>
    </div>

    {{-- Umumiy statistika kartochkalari --}}
    @php
        $jamiFanSoni = $fanTaqsimotlari->count();
        $jamiBerilganFan = $fanTaqsimotlari->sum(function($f) use ($record) {
            return min($f->berilgan_soni, 1) ? 1 : 0; // shu o'quvchiga tegishli 1 dona hisoblanadi (pastda tushuntiriladi)
        });
        $qabul = \Carbon\Carbon::parse($record->qabul_sana);
        $otganMi = $qabul->isPast();
    @endphp
    <div class="sdc-stats-row">
        <div class="sdc-stat-card">
            <div class="sdc-stat-icon sdc-stat-icon-blue"><i class="fas fa-book"></i></div>
            <div>
                <div class="sdc-stat-label">Jami kitob</div>
                <div class="sdc-stat-value">{{ $record->kitoblar_soni }} dona</div>
            </div>
        </div>
        <div class="sdc-stat-card">
            <div class="sdc-stat-icon sdc-stat-icon-green"><i class="far fa-calendar-plus"></i></div>
            <div>
                <div class="sdc-stat-label">Berilgan sana</div>
                <div class="sdc-stat-value">{{ \Carbon\Carbon::parse($record->berilgan_sana)->format('d.m.Y') }}</div>
            </div>
        </div>
        <div class="sdc-stat-card">
            <div class="sdc-stat-icon {{ $otganMi ? 'sdc-stat-icon-red' : 'sdc-stat-icon-yellow' }}"><i class="far fa-calendar-check"></i></div>
            <div>
                <div class="sdc-stat-label">Qabul sanasi</div>
                <div class="sdc-stat-value {{ $otganMi ? 'text-danger' : '' }}">
                    {{ $qabul->format('d.m.Y') }}
                    @if($otganMi)
                        <span class="sdc-overdue-tag">O'tgan</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Fanlar ro'yxati --}}
    <div class="sdc-section-title">
        <span><i class="fas fa-th-list mr-2"></i> Qaysi fanlardan kitob berilgan</span>
        <span class="sdc-count-chip">{{ $jamiFanSoni }} ta fan</span>
    </div>

    @if($fanTaqsimotlari->count())
        <div class="sdc-fan-list">
            @foreach($fanTaqsimotlari as $fan)
                @php
                    $yetarli = $fan->berilgan_soni >= $fan->oquvchilar_soni;
                    $foizYetkazilgan = $fan->oquvchilar_soni > 0
                        ? round(($fan->berilgan_soni / $fan->oquvchilar_soni) * 100)
                        : 0;
                @endphp
                <div class="sdc-fan-item">
                    <div class="sdc-fan-icon"><i class="fas fa-book-open"></i></div>
                    <div class="sdc-fan-body">
                        <div class="sdc-fan-top">
                            <span class="sdc-fan-name">{{ $fan->fan_nomi }}</span>
                            @if($yetarli)
                                <span class="sdc-status sdc-status-ok"><i class="fas fa-check-circle mr-1"></i> To'liq berilgan</span>
                            @else
                                <span class="sdc-status sdc-status-warn"><i class="fas fa-exclamation-triangle mr-1"></i> Yetarli emas</span>
                            @endif
                        </div>
                        <div class="sdc-fan-meta">
                            <span><i class="fas fa-cube mr-1"></i> Sinfga berilgan: <b>{{ $fan->berilgan_soni }}</b> / {{ $fan->oquvchilar_soni }} o'quvchiga</span>
                            <span><i class="far fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($fan->sana)->format('d.m.Y') }}</span>
                        </div>
                        <div class="sdc-progress">
                            <div class="sdc-progress-bar {{ $yetarli ? 'sdc-progress-ok' : 'sdc-progress-warn' }}" style="width: {{ min(100, $foizYetkazilgan) }}%;"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="sdc-note">
            <i class="fas fa-info-circle mr-2"></i>
            Bu ro'yxat <b>{{ $record->sinf }}-sinf</b>ga <b>{{ \Carbon\Carbon::parse($record->berilgan_sana)->format('d.m.Y') }}</b> sanasida
            kiritilgan fan fondi taqsimoti asosida ko'rsatilgan (sinf bo'yicha umumiy taqsimot; har bir o'quvchiga alohida biriktirilmagan).
        </div>
    @else
        <div class="sdc-empty">
            <i class="fas fa-box-open"></i>
            <p class="mb-0">Bu yozuv uchun fan bo'yicha tafsilot topilmadi.</p>
            <p class="sdc-empty-sub">Fan fondi kiritilmagan yoki sana mos kelmagan bo'lishi mumkin.</p>
        </div>
    @endif

    {{-- Izoh --}}
    @if($record->izoh)
        <div class="sdc-izoh">
            <div class="sdc-izoh-title"><i class="fas fa-comment-alt mr-2"></i> Izoh / Sharh</div>
            <div class="sdc-izoh-text">{{ $record->izoh }}</div>
        </div>
    @endif

</div>

<style>
    .sdc-wrap { color: #e5e7eb; }

    /* Header */
    .sdc-header { display:flex; align-items:center; gap:14px; margin-bottom:18px; }
    .sdc-avatar {
        width:56px; height:56px; flex-shrink:0; border-radius:16px;
        background: linear-gradient(135deg, rgba(78,115,223,.25), rgba(78,115,223,.08));
        color:#6ea8fe; display:flex; align-items:center; justify-content:center; font-size:22px;
        border: 1px solid rgba(110,168,254,.25);
    }
    .sdc-name { color:#fff; font-weight:800; margin:0 0 6px; font-size:17px; }
    .sdc-badges { display:flex; gap:6px; flex-wrap:wrap; }
    .sdc-badge {
        font-size:11.5px; font-weight:700; padding:4px 11px; border-radius:20px;
        display:inline-flex; align-items:center;
    }
    .sdc-badge-blue { background: rgba(78,115,223,.15); color:#8fb4ff; }
    .sdc-badge-purple { background: rgba(167,139,250,.15); color:#c4b5fd; }

    /* Stat cards */
    .sdc-stats-row { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:22px; }
    .sdc-stat-card {
        flex:1; min-width:140px; background:#1a2436; border:1px solid rgba(255,255,255,.06);
        border-radius:12px; padding:12px 14px; display:flex; align-items:center; gap:10px;
        transition: transform .2s ease, border-color .2s ease;
    }
    .sdc-stat-card:hover { transform: translateY(-2px); border-color: rgba(110,168,254,.25); }
    .sdc-stat-icon {
        width:36px; height:36px; border-radius:10px; flex-shrink:0;
        display:flex; align-items:center; justify-content:center; font-size:14px;
    }
    .sdc-stat-icon-blue { background: rgba(78,115,223,.18); color:#8fb4ff; }
    .sdc-stat-icon-green { background: rgba(52,211,153,.18); color:#34d399; }
    .sdc-stat-icon-yellow { background: rgba(251,191,36,.18); color:#fbbf24; }
    .sdc-stat-icon-red { background: rgba(248,113,113,.18); color:#f87171; }
    .sdc-stat-label { font-size:10.5px; color:#8b93a3; text-transform:uppercase; font-weight:700; letter-spacing:.3px; }
    .sdc-stat-value { font-size:14px; color:#fff; font-weight:700; margin-top:1px; }
    .sdc-overdue-tag {
        display:inline-block; margin-left:5px; font-size:9.5px; font-weight:800;
        padding:1px 7px; border-radius:8px; background: rgba(248,113,113,.18); color:#f87171;
        vertical-align:middle;
    }

    /* Section title */
    .sdc-section-title {
        display:flex; align-items:center; justify-content:space-between;
        color:#fff; font-weight:800; font-size:14.5px; margin-bottom:12px;
    }
    .sdc-count-chip {
        font-size:11px; font-weight:700; color:#8fb4ff;
        background: rgba(78,115,223,.14); padding:3px 11px; border-radius:20px;
    }

    /* Fan list */
    .sdc-fan-list { display:flex; flex-direction:column; gap:10px; max-height: none; overflow-y: visible; padding-right:4px; flex: 1; }
    .sdc-fan-list::-webkit-scrollbar { width:6px; }
    .sdc-fan-list::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius:10px; }

    .sdc-fan-item {
        display:flex; gap:12px; background:#1a2436; border:1px solid rgba(255,255,255,.06);
        border-radius:12px; padding:12px 14px; transition: border-color .2s ease, transform .2s ease;
    }
    .sdc-fan-item:hover { border-color: rgba(110,168,254,.25); transform: translateX(2px); }
    .sdc-fan-icon {
        width:38px; height:38px; flex-shrink:0; border-radius:10px;
        background: rgba(78,115,223,.14); color:#8fb4ff;
        display:flex; align-items:center; justify-content:center; font-size:15px;
    }
    .sdc-fan-body { flex:1; min-width:0; }
    .sdc-fan-top { display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; margin-bottom:4px; }
    .sdc-fan-name { color:#fff; font-weight:700; font-size:13.5px; }
    .sdc-status {
        font-size:10.5px; font-weight:800; padding:2px 9px; border-radius:20px; white-space:nowrap;
    }
    .sdc-status-ok { background: rgba(52,211,153,.15); color:#34d399; }
    .sdc-status-warn { background: rgba(251,191,36,.15); color:#fbbf24; }

    .sdc-fan-meta {
        display:flex; gap:14px; flex-wrap:wrap; font-size:11.5px; color:#9ca3af; margin-bottom:8px;
    }
    .sdc-fan-meta b { color:#e5e7eb; }

    .sdc-progress { height:5px; border-radius:10px; background: rgba(255,255,255,.06); overflow:hidden; }
    .sdc-progress-bar { height:100%; border-radius:10px; transition: width .4s ease; }
    .sdc-progress-ok { background: linear-gradient(90deg,#34d399,#10b981); }
    .sdc-progress-warn { background: linear-gradient(90deg,#fbbf24,#f59e0b); }

    /* Note */
    .sdc-note {
        margin-top:14px; font-size:11.5px; color:#93a3b8; line-height:1.6;
        background: rgba(78,115,223,.08); border:1px solid rgba(78,115,223,.18);
        border-radius:10px; padding:10px 13px;
    }

    /* Empty state */
    .sdc-empty {
        text-align:center; padding:34px 10px; color:#6b7280;
        background:#1a2436; border-radius:14px; border:1px dashed rgba(255,255,255,.08);
    }
    .sdc-empty i { font-size:26px; margin-bottom:10px; display:block; color:#4b5563; }
    .sdc-empty p { color:#9ca3af; font-size:13.5px; font-weight:600; }
    .sdc-empty-sub { font-size:12px !important; color:#6b7280 !important; font-weight:400 !important; margin-top:2px !important; }

    /* Izoh */
    .sdc-izoh { margin-top:16px; background:#1a2436; border-radius:12px; padding:12px 14px; border:1px solid rgba(255,255,255,.06); }
    .sdc-izoh-title { font-size:11px; color:#8b93a3; text-transform:uppercase; font-weight:700; margin-bottom:5px; }
    .sdc-izoh-text { font-size:13px; color:#e5e7eb; line-height:1.6; }
</style>