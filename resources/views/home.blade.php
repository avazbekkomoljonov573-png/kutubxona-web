@extends('layouts.app')

@section('content')
@php
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();

    // ===== Salomlashish (kun vaqtiga qarab) =====
    $soat = now()->timezone('Asia/Tashkent')->format('H');
    if ($soat >= 5 && $soat < 12) {
        $salom = 'Xayrli tong';
    } elseif ($soat >= 12 && $soat < 17) {
        $salom = 'Xayrli kun';
    } elseif ($soat >= 17 && $soat < 22) {
        $salom = 'Xayrli kech';
    } else {
        $salom = 'Xush kelibsiz';
    }

    // ===== Statistika =====
    $sotibOlingan   = \App\KitobSotuv::where('user_id', $user->id)->count();
    $arindaFaol     = \App\KitobArinda::where('user_id', $user->id)->whereNull('qaytarilgan_sana')->count();
    $arindaMuddatiOtgan = \App\KitobArinda::where('user_id', $user->id)
        ->whereNull('qaytarilgan_sana')
        ->whereDate('qaytarish_muddati', '<', now())
        ->count();
    $jamiTarix      = \App\ActivityLog::where('user_id', $user->id)->count();

    // ===== Profil to'liqligi =====
    $profilMaydonlari = ['name', 'surname', 'email', 'phone', 'viloyat', 'tuman'];
    $toldirilgan = collect($profilMaydonlari)->filter(fn($f) => !empty($user->{$f}))->count();
    $profilFoizi = (int) round(($toldirilgan / count($profilMaydonlari)) * 100);

    // ===== Joylashuv — Admin panelidan boshqariladi (sozlamalar jadvali) =====
    $sozlama = \App\Sozlama::first();

    $kutubxonaNomi    = $sozlama->kutubxona_nomi ?? 'Markaziy kutubxona';
    $kutubxonaManzil  = $sozlama->kutubxona_manzil ?? 'Manzil hali admin tomonidan kiritilmagan';
    $kutubxonaLat     = $sozlama->kutubxona_lat ?? 41.311081;
    $kutubxonaLng     = $sozlama->kutubxona_lng ?? 69.240562;
    $kutubxonaRasmiTizim = $sozlama->kutubxona_rasmi ?? null;

    $maktabManzil = $sozlama->maktab_manzil ?? 'Manzil hali admin tomonidan kiritilmagan';
    $maktabLat    = $sozlama->maktab_lat ?? 41.326;
    $maktabLng    = $sozlama->maktab_lng ?? 69.230;

    $maktabNomi   = $user->maktab ?? null;
    $maktabRasmi  = $user->maktab_rasmi ?? null;
@endphp

<div class="container py-4">



    {{-- ===================== SALOMLASHISH + PROFIL QISQACHA ===================== --}}
    <div class="welcome-hero mb-4">
        <div class="welcome-hero-left">
            <div class="welcome-avatar">
                @if($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}">
                @else
                    <i class="fas fa-user-graduate"></i>
                @endif
            </div>
            <div>
                <div class="welcome-greeting">{{ $salom }}, <span>{{ $user->name }}</span>!</div>
                <div class="welcome-sub">Kutubxona tizimiga xush kelibsiz. Bugun nima o'qiymiz?</div>
                <div class="welcome-tags">
                    <span class="welcome-tag"><i class="fas fa-hashtag mr-1"></i>ID: {{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                    @if($user->viloyat || $user->tuman)
                        <span class="welcome-tag"><i class="fas fa-map-marker-alt mr-1"></i>{{ $user->tuman ?? '' }}{{ ($user->tuman && $user->viloyat) ? ', ' : '' }}{{ $user->viloyat ?? '' }}</span>
                    @endif
                    <span class="welcome-tag"><i class="far fa-calendar mr-1"></i>{{ $user->created_at->timezone('Asia/Tashkent')->format('d.m.Y') }} dan beri a'zo</span>
                </div>
            </div>
        </div>
        <a href="{{ route('profile') }}" class="btn-edit-profile"><i class="fas fa-pen mr-1"></i> Profilni tahrirlash</a>
    </div>

    {{-- ===================== PROFIL TO'LIQ EMASLIGI HAQIDA OGOHLANTIRISH ===================== --}}
    @if($profilFoizi < 100)
        <div class="profile-alert mb-4">
            <div class="profile-alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="flex-grow-1">
                <div class="profile-alert-title">Profilingiz {{ $profilFoizi }}% to'ldirilgan</div>
                <div class="profile-alert-track"><div class="profile-alert-fill" style="width:{{ $profilFoizi }}%;"></div></div>
                <div class="profile-alert-desc">To'liq profil kitob arindaga olishda talab qilinadi. <a href="{{ route('profile') }}">Hoziroq to'ldiring &rarr;</a></div>
            </div>
        </div>
    @endif

    {{-- ===================== STATISTIKA ===================== --}}
    <div class="row mb-4">
        <div class="col-6 col-lg-3 mb-3">
            <div class="home-stat-card" style="--accent:#1cc88a;">
                <div class="home-stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="home-stat-value">{{ number_format($sotibOlingan) }}</div>
                <div class="home-stat-label">Sotib olingan kitob</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="home-stat-card" style="--accent:#f0883e;">
                <div class="home-stat-icon"><i class="fas fa-hand-holding"></i></div>
                <div class="home-stat-value">{{ number_format($arindaFaol) }}</div>
                <div class="home-stat-label">Hozir arindada</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="home-stat-card" style="--accent:#e74c3c;">
                <div class="home-stat-icon"><i class="fas fa-clock"></i></div>
                <div class="home-stat-value">{{ number_format($arindaMuddatiOtgan) }}</div>
                <div class="home-stat-label">Muddati o'tgan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="home-stat-card" style="--accent:#4dabf7;">
                <div class="home-stat-icon"><i class="fas fa-list"></i></div>
                <div class="home-stat-value">{{ number_format($jamiTarix) }}</div>
                <div class="home-stat-label">Jami faoliyat</div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- ===================== CHAP: MAKTAB MA'LUMOTI ===================== --}}
        <div class="col-lg-5 mb-4">
            <div class="info-card h-100">
                <div class="info-card-header"><i class="fas fa-school mr-2"></i> Mening maktabim</div>
                <div class="info-card-body">
                    @if($maktabNomi)
                        <div class="d-flex align-items-start justify-content-between school-head-row">
                            <div class="d-flex align-items-center" style="gap:12px;">
                                <div class="maktab-thumb">
                                    @if($maktabRasmi)
                                        <img src="{{ asset('storage/' . $maktabRasmi) }}" alt="{{ $maktabNomi }}">
                                    @else
                                        <i class="fas fa-school"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="school-name">{{ $maktabNomi }}</div>
                                    <div class="school-meta"><i class="fas fa-map-marker-alt mr-1"></i>{{ $maktabManzil }}</div>
                                </div>
                            </div>
                            <button type="button" class="maktab-edit-toggle" onclick="document.getElementById('maktabEditForm').classList.toggle('open')" title="O'zgartirish"><i class="fas fa-pen"></i></button>
                        </div>
                        <form id="maktabEditForm" action="{{ route('maktab.update') }}" method="POST" enctype="multipart/form-data" class="maktab-inline-form maktab-edit-form">
                            @csrf
                            <input type="text" name="maktab" class="maktab-input" value="{{ $maktabNomi }}" placeholder="Masalan: 45-maktab" required>
                            <label class="maktab-file-btn" title="Rasm tanlash">
                                <i class="fas fa-image"></i>
                                <input type="file" name="maktab_rasmi" accept="image/*" hidden onchange="this.closest('.maktab-edit-form').querySelector('.maktab-file-name').textContent = this.files[0]?.name ?? ''">
                            </label>
                            <button type="submit" class="maktab-save-btn"><i class="fas fa-check mr-1"></i>Saqlash</button>
                            <div class="maktab-file-name"></div>
                        </form>
                    @else
                        <div class="school-empty">
                            <i class="fas fa-school fa-2x mb-2" style="opacity:.4;"></i>
                            <p class="mb-3">Maktabingiz hali kiritilmagan.</p>
                            <form action="{{ route('maktab.update') }}" method="POST" enctype="multipart/form-data" class="maktab-inline-form maktab-first-form">
                                @csrf
                                <input type="text" name="maktab" class="maktab-input" placeholder="Masalan: 45-maktab" required autofocus>
                                <label class="maktab-file-btn" title="Rasm tanlash">
                                    <i class="fas fa-image"></i>
                                    <input type="file" name="maktab_rasmi" accept="image/*" hidden onchange="this.closest('.maktab-first-form').querySelector('.maktab-file-name').textContent = this.files[0]?.name ?? ''">
                                </label>
                                <button type="submit" class="maktab-save-btn"><i class="fas fa-check mr-1"></i>Saqlash</button>
                                <div class="maktab-file-name"></div>
                            </form>
                        </div>
                    @endif

                    <div class="school-divider"></div>

                    <div class="school-row"><span><i class="fas fa-user mr-2 text-muted"></i>Ism familya</span><b>{{ $user->name }} {{ $user->surname }}</b></div>
                    <div class="school-row"><span><i class="fas fa-envelope mr-2 text-muted"></i>Email</span><b>{{ $user->email }}</b></div>
                    <div class="school-row"><span><i class="fas fa-phone mr-2 text-muted"></i>Telefon</span><b>{{ $user->phone ?? "Kiritilmagan" }}</b></div>
                    <div class="school-row"><span><i class="fas fa-birthday-cake mr-2 text-muted"></i>Yosh</span><b>{{ $user->yosh ?? "Kiritilmagan" }}</b></div>
                </div>
            </div>
        </div>

        {{-- ===================== O'NG: JOYLASHUV / XARITA ===================== --}}
        <div class="col-lg-7 mb-4">
            <div class="info-card h-100">
                <div class="info-card-header"><i class="fas fa-map-marked-alt mr-2"></i> Joylashuvlar</div>
                <div class="info-card-body p-0">
                    <div class="location-tabs" id="locationTabs">
                        <button type="button" class="location-tab active" data-target="mapKutubxona"><i class="fas fa-book mr-1"></i> Kutubxona</button>
                        <button type="button" class="location-tab" data-target="mapMaktab"><i class="fas fa-school mr-1"></i> Maktab</button>
                    </div>

                    {{-- Kutubxona xaritasi — admin panelida belgilangan koordinata bilan bir xil ko'rinishda (Leaflet, Sxema/Sputnik) --}}
                    <div class="location-pane active" id="mapKutubxona">
                        <div id="leafletKutubxona" class="location-frame" data-lat="{{ $kutubxonaLat }}" data-lng="{{ $kutubxonaLng }}"></div>
                        <div class="location-caption">
                            @if($kutubxonaRasmiTizim)
                                <img src="{{ asset('storage/' . $kutubxonaRasmiTizim) }}" alt="{{ $kutubxonaNomi }}" class="location-caption-img">
                            @endif
                            <div>
                                <b>{{ $kutubxonaNomi }}</b>
                                <span>{{ $kutubxonaManzil }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Maktab xaritasi — admin panelida belgilangan koordinata bilan bir xil ko'rinishda --}}
                    <div class="location-pane" id="mapMaktab">
                        <div id="leafletMaktab" class="location-frame" data-lat="{{ $maktabLat }}" data-lng="{{ $maktabLng }}"></div>
                        <div class="location-caption">
                            <div>
                                <b>{{ $sozlama->maktab_nomi ?? "Maktab belgilanmagan" }}</b>
                                <span>{{ $maktabManzil }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="location-note">
                        <i class="fas fa-info-circle mr-1"></i> Joylashuvlar admin panelidan boshqariladi.
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== TEZKOR HAVOLALAR ===================== --}}
    <div class="info-card mb-4">
        <div class="info-card-header"><i class="fas fa-bolt mr-2"></i> Tezkor havolalar</div>
        <div class="info-card-body">
            <div class="quick-links">
                <a href="{{ route('books.school') }}" class="quick-link" style="--qc:#e74c3c;"><i class="fas fa-school"></i><span>Maktab kitoblari</span></a>
                <a href="{{ route('books.fiction') }}" class="quick-link" style="--qc:#f6c23e;"><i class="fas fa-feather-alt"></i><span>Badiiy kitoblar</span></a>
                <a href="{{ route('books.electronic') }}" class="quick-link" style="--qc:#36b9cc;"><i class="fas fa-laptop-code"></i><span>Elektron kitoblar</span></a>
                <a href="{{ route('books.sold') }}" class="quick-link" style="--qc:#1cc88a;"><i class="fas fa-shopping-cart"></i><span>Sotuvdagi kitoblar</span></a>
                <a href="{{ route('books.borrowed') }}" class="quick-link" style="--qc:#f0883e;"><i class="fas fa-hand-holding"></i><span>Arindagi kitoblar</span></a>
                <a href="{{ route('history') }}" class="quick-link" style="--qc:#4dabf7;"><i class="fas fa-list"></i><span>Mening tarixim</span></a>
                <a href="{{ route('notifications') }}" class="quick-link" style="--qc:#9db4f5;"><i class="fas fa-bell"></i><span>Bildirishnomalar</span></a>
                <a href="{{ route('profile') }}" class="quick-link" style="--qc:#6c757d;"><i class="fas fa-user-cog"></i><span>Profil sozlamalari</span></a>
            </div>
        </div>
    </div>

</div>

{{-- Leaflet (bepul xarita kutubxonasi, API key kerak emas) — admin panelidagi bilan bir xil kutubxona --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    /* ==== Salomlashish bloki ==== */
    .welcome-hero{
        display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;
        background:linear-gradient(135deg,#111827,#1f2937);
        border-radius:20px; padding:22px 26px;
        border:1px solid rgba(255,255,255,.06);
        animation: fadeUp .5s ease-out both;
    }
    .welcome-hero-left{ display:flex; align-items:center; gap:18px; }
    .welcome-avatar{
        width:64px; height:64px; border-radius:50%; flex-shrink:0; overflow:hidden;
        background:linear-gradient(135deg,#4dabf7,#4e73df);
        display:flex; align-items:center; justify-content:center;
        font-size:26px; color:#fff;
        box-shadow:0 0 18px rgba(77,171,247,.35);
    }
    .welcome-avatar img{ width:100%; height:100%; object-fit:cover; }
    .welcome-greeting{ font-size:20px; font-weight:800; color:#fff; }
    .welcome-greeting span{ color:#4dabf7; }
    .welcome-sub{ color:#9ca3af; font-size:13.5px; margin-top:2px; }
    .welcome-tags{ display:flex; flex-wrap:wrap; gap:8px; margin-top:10px; }
    .welcome-tag{
        background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.08);
        color:#d1d5db; font-size:11.5px; font-weight:600;
        padding:4px 10px; border-radius:20px;
    }
    .btn-edit-profile{
        background:rgba(77,171,247,.12); border:1px solid rgba(77,171,247,.35);
        color:#4dabf7; font-weight:700; font-size:13px;
        padding:9px 18px; border-radius:12px; text-decoration:none;
        transition: all .2s ease; white-space:nowrap;
    }
    .btn-edit-profile:hover{ background:rgba(77,171,247,.22); color:#fff; text-decoration:none; transform:translateY(-2px); }

    /* ==== Profil ogohlantirish ==== */
    .profile-alert{
        display:flex; gap:14px; align-items:flex-start;
        background:#1e2536; border:1px solid rgba(240,136,62,.25);
        border-radius:16px; padding:16px 18px;
        animation: fadeUp .5s ease-out both;
    }
    .profile-alert-icon{ color:#f0883e; font-size:20px; margin-top:2px; }
    .profile-alert-title{ color:#fff; font-weight:700; font-size:14px; margin-bottom:6px; }
    .profile-alert-track{ background:#0f172a; border-radius:6px; height:6px; overflow:hidden; margin-bottom:6px; }
    .profile-alert-fill{ height:100%; background:#f0883e; border-radius:6px; transition:width .6s ease; }
    .profile-alert-desc{ color:#9ca3af; font-size:12.5px; }
    .profile-alert-desc a{ color:#4dabf7; font-weight:700; }

    /* ==== Statistika ==== */
    .home-stat-card{
        background:#1e293b; border-radius:16px; padding:18px;
        border:1px solid rgba(255,255,255,.05);
        text-align:center;
        transition: transform .25s ease, box-shadow .25s ease;
        animation: fadeUp .5s ease-out both;
    }
    .home-stat-card:hover{ transform:translateY(-4px); box-shadow:0 10px 24px rgba(0,0,0,.35); }
    .home-stat-icon{
        width:44px; height:44px; border-radius:12px; margin:0 auto 10px;
        display:flex; align-items:center; justify-content:center;
        background: color-mix(in srgb, var(--accent) 18%, transparent);
        color: var(--accent); font-size:18px;
    }
    .home-stat-value{ font-size:22px; font-weight:800; color:#fff; }
    .home-stat-label{ font-size:12px; color:#9ca3af; margin-top:2px; }

    /* ==== Umumiy karta ==== */
    .info-card{
        background:#111827; border-radius:18px; border:1px solid rgba(255,255,255,.06);
        overflow:hidden;
        animation: fadeUp .5s ease-out both;
    }
    .info-card-header{
        padding:16px 20px; font-weight:700; color:#fff; font-size:14.5px;
        border-bottom:1px solid rgba(255,255,255,.06);
    }
    .info-card-body{ padding:20px; }

    /* ==== Maktab kartasi ==== */
    .school-name{ color:#fff; font-size:17px; font-weight:800; }
    .school-meta{ color:#9ca3af; font-size:12.5px; margin-top:4px; }
    .school-empty{ text-align:center; color:#9ca3af; padding:10px 0; }
    .maktab-thumb{
        width:48px; height:48px; border-radius:12px; flex-shrink:0; overflow:hidden;
        background:#0f172a; border:1px solid rgba(255,255,255,.08);
        display:flex; align-items:center; justify-content:center; color:#6b7280; font-size:18px;
    }
    .maktab-thumb img{ width:100%; height:100%; object-fit:cover; }
    .maktab-inline-form{ display:flex; flex-wrap:wrap; gap:8px; max-width:320px; margin:0 auto; align-items:center; }
    .maktab-input{
        flex-grow:1; background:#0f172a; border:1px solid rgba(255,255,255,.1);
        color:#fff; font-size:13px; padding:8px 12px; border-radius:10px;
        outline:none; transition: border-color .2s ease, box-shadow .2s ease;
    }
    .maktab-input::placeholder{ color:#6b7280; }
    .maktab-input:focus{ border-color:#4dabf7; box-shadow:0 0 0 3px rgba(77,171,247,.15); }
    .maktab-file-btn{
        display:flex; align-items:center; justify-content:center;
        width:36px; height:36px; flex-shrink:0; cursor:pointer;
        background:#0f172a; border:1px solid rgba(255,255,255,.1); border-radius:10px;
        color:#9ca3af; transition: all .2s ease; margin:0;
    }
    .maktab-file-btn:hover{ color:#4dabf7; border-color:#4dabf7; }
    .maktab-file-name{
        flex-basis:100%; font-size:10.5px; color:#6b7280; text-align:center;
        overflow:hidden; text-overflow:ellipsis; white-space:nowrap;
    }
    .maktab-save-btn{
        background:#4dabf7; border:none; color:#0b1220; font-weight:800; font-size:12.5px;
        padding:8px 14px; border-radius:10px; cursor:pointer; white-space:nowrap;
        transition: all .2s ease;
    }
    .maktab-save-btn:hover{ background:#6fc0ff; transform:translateY(-1px); }
    .maktab-edit-toggle{
        background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.08);
        color:#9ca3af; width:30px; height:30px; border-radius:8px; flex-shrink:0;
        transition: all .2s ease;
    }
    .maktab-edit-toggle:hover{ background:rgba(255,255,255,.1); color:#fff; }
    .maktab-edit-form{ display:none; margin:0 auto; margin-top:12px; max-width:100%; }
    .maktab-edit-form.open{ display:flex; }
    .school-divider{ border-top:1px solid rgba(255,255,255,.06); margin:16px 0; }
    .school-row{ display:flex; align-items:center; justify-content:space-between; padding:8px 0; font-size:13px; color:#d1d5db; gap:10px; }
    .school-row span{ flex-shrink: 0; }
    .school-row b{ color:#fff; text-align:right; overflow-wrap:anywhere; }

    /* ==== Joylashuv / xarita ==== */
    .location-tabs{ display:flex; gap:6px; padding:14px 20px 0; }
    .location-tab{
        background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.08);
        color:#9ca3af; font-weight:700; font-size:12.5px;
        padding:7px 14px; border-radius:10px 10px 0 0; cursor:pointer;
        transition: all .2s ease;
    }
    .location-tab.active{ background:#1e293b; color:#fff; border-color:rgba(255,255,255,.12); }
    .location-pane{ display:none; }
    .location-pane.active{ display:block; }
    .location-frame{ width:100%; height:260px; border:0; display:block; filter:grayscale(.15) contrast(1.05); position:relative; z-index:0; }
    .location-caption{ padding:12px 20px; display:flex; align-items:center; gap:10px; }
    .location-caption-img{ width:36px; height:36px; border-radius:8px; object-fit:cover; flex-shrink:0; border:1px solid rgba(255,255,255,.08); }
    .location-caption b{ color:#fff; font-size:13.5px; display:block; }
    .location-caption span{ color:#9ca3af; font-size:12px; }
    .location-note{
        padding:10px 20px; font-size:11.5px; color:#6b7280;
        border-top:1px solid rgba(255,255,255,.05);
    }

    /* ==== Xarita qatlam almashtirish tugmasi (Sxema / Sputnik) — admin bilan bir xil ==== */
    .map-layer-switch {
        display: flex; gap: 4px; background: rgba(15,23,42,.85); backdrop-filter: blur(4px);
        border-radius: 10px; padding: 4px; border: 1px solid rgba(255,255,255,.15);
    }
    .map-layer-btn {
        background: transparent; border: none; color: #d1d5db; font-size: 11.5px; font-weight: 700;
        padding: 6px 10px; border-radius: 7px; cursor: pointer; transition: all .2s ease; white-space: nowrap;
    }
    .map-layer-btn:hover { background: rgba(255,255,255,.08); color:#fff; }
    .map-layer-btn.active { background: #4dabf7; color: #0b1220; }

    /* ==== Tezkor havolalar ==== */
    .quick-links{ display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:12px; }
    .quick-link{
        display:flex; flex-direction:column; align-items:center; gap:8px;
        background:#1e293b; border:1px solid rgba(255,255,255,.05);
        border-radius:14px; padding:16px 10px;
        text-decoration:none; color:#d1d5db; font-size:12.5px; font-weight:700;
        transition: all .2s ease;
    }
    .quick-link i{ font-size:20px; color:var(--qc); }
    .quick-link:hover{ transform:translateY(-3px); background:#26334a; color:#fff; text-decoration:none; box-shadow:0 8px 18px rgba(0,0,0,.3); }

    @keyframes fadeUp{ from{opacity:0; transform:translateY(12px);} to{opacity:1; transform:translateY(0);} }

    /* ================================================================
       MOBIL (TELEFON) UCHUN RESPONSIV KO'RINISH
       ================================================================ */
    @media (max-width:767.98px){
        .container.py-4 { padding-left: 12px; padding-right: 12px; }

        .welcome-hero{ flex-direction:column; align-items:flex-start; padding:16px 16px; }
        .welcome-hero-left{ width: 100%; }
        .welcome-avatar{ width:52px; height:52px; font-size:20px; }
        .welcome-greeting{ font-size:16px; }
        .welcome-sub{ font-size:12px; }
        .btn-edit-profile{ width:100%; text-align:center; }

        .home-stat-card{ padding:12px; }
        .home-stat-value{ font-size:18px; }
        .home-stat-label{ font-size:10.5px; }
        .home-stat-icon{ width:38px; height:38px; font-size:15px; }

        .info-card-body{ padding:14px; }
        .info-card-header{ padding:12px 14px; font-size:13px; }

        .school-head-row{ flex-wrap: wrap; gap: 10px; }
        .school-row{ font-size:12px; }

        .maktab-inline-form{ max-width: 100%; }

        .location-tabs{ padding: 10px 12px 0; }
        .location-frame{ height: 200px; }
        .location-caption{ padding: 10px 14px; flex-wrap: wrap; }

        .quick-links{ grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .quick-link{ padding: 12px 8px; font-size: 11.5px; }
        .quick-link i{ font-size: 17px; }
    }

    @media (max-width:767.98px){
        .row.mb-4 > [class*="col-"] { padding-left: 6px; padding-right: 6px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    window.__homeMaps = {};

    // ==== Faqat ko'rish uchun xarita (admin belgilagan koordinata, drag/click yo'q) ====
    function initReadOnlyMap(divId) {
        const el = document.getElementById(divId);
        if (!el || typeof L === 'undefined') return;
        const lat = parseFloat(el.dataset.lat);
        const lng = parseFloat(el.dataset.lng);
        if (isNaN(lat) || isNaN(lng)) return;

        const map = L.map(divId, { scrollWheelZoom: false }).setView([lat, lng], 15);

        const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap hissa qo\'shuvchilari', maxZoom: 19
        }).addTo(map);
        const satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri', maxZoom: 19
        });

        const LayerSwitch = L.Control.extend({
            options: { position: 'topright' },
            onAdd: function () {
                const div = L.DomUtil.create('div', 'map-layer-switch');
                div.innerHTML =
                    '<button type="button" class="map-layer-btn active" data-layer="street"><i class="fas fa-map"></i> Sxema</button>' +
                    '<button type="button" class="map-layer-btn" data-layer="sat"><i class="fas fa-satellite"></i> Sputnik</button>';
                L.DomEvent.disableClickPropagation(div);
                div.querySelectorAll('.map-layer-btn').forEach(btn => {
                    btn.addEventListener('click', function () {
                        div.querySelectorAll('.map-layer-btn').forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                        if (this.dataset.layer === 'sat') { map.removeLayer(streetLayer); satLayer.addTo(map); }
                        else { map.removeLayer(satLayer); streetLayer.addTo(map); }
                    });
                });
                return div;
            }
        });
        map.addControl(new LayerSwitch());

        L.marker([lat, lng]).addTo(map);

        window.__homeMaps[divId] = map;
        setTimeout(() => map.invalidateSize(), 200);
    }

    initReadOnlyMap('leafletKutubxona');
    initReadOnlyMap('leafletMaktab');

    // ==== Kutubxona / Maktab tab almashtirish ====
    document.querySelectorAll('.location-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.location-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.location-pane').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById(tab.dataset.target).classList.add('active');

            // Tab yashiringan holatda chizilgan xarita bo'sh ko'rinmasligi uchun qayta o'lchaymiz
            const target = tab.dataset.target;
            const mapDivId = target === 'mapKutubxona' ? 'leafletKutubxona' : 'leafletMaktab';
            setTimeout(() => {
                if (window.__homeMaps && window.__homeMaps[mapDivId]) {
                    window.__homeMaps[mapDivId].invalidateSize();
                }
            }, 260);
        });
    });
});
</script>
@endsection