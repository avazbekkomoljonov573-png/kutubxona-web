@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- ============================================================
         0-A. XUSH KELIBSIZ BANNERI
         Haqiqiy User modeli maydonlaridan foydalanadi:
         name, surname, profile_image, viloyat, tuman, created_at
    ============================================================ --}}
    @php
        $__u = auth()->user();
        $__joyName = trim(implode(', ', array_filter([$__u->viloyat ?? null, $__u->tuman ?? null])));
    @endphp
    <div class="welcome-banner mb-4">
        <div class="welcome-left">
            <img src="{{ $__u->profile_image ? asset('storage/' . $__u->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode($__u->name . ' ' . ($__u->surname ?? '')) . '&background=1e293b&color=4dabf7&bold=true' }}"
                 alt="Profil" class="welcome-avatar" id="topProfileAvatar">
            <div>
                <h4 class="welcome-title">Xush kelibsiz, <span class="text-primary">{{ $__u->name }}</span>!</h4>
                <p class="welcome-subtitle">Kutubxona tizimiga xush kelibsiz. Bugun nima o'qiymiz?</p>
                <div class="welcome-badges">
                    <span class="w-badge"><i class="fas fa-id-badge mr-1"></i> ID: {{ str_pad($__u->id, 4, '0', STR_PAD_LEFT) }}</span>
                    @if($__joyName !== '')
                        <span class="w-badge"><i class="fas fa-map-marker-alt mr-1"></i> {{ $__joyName }}</span>
                    @endif
                    <span class="w-badge"><i class="far fa-calendar-alt mr-1"></i> {{ optional($__u->created_at)->format('d.m.Y') }} dan beri a'zo</span>
                </div>
            </div>
        </div>
        <a href="{{ route('admin.profile') }}" class="btn-edit-profile">
            <i class="fas fa-pen mr-1"></i> Profilni tahrirlash
        </a>
    </div>

    {{-- ============================================================
         0-B. JOYLASHUV BOSHQARUVI — Kutubxona va Maktab
         (rasm + nom + manzil + XARITA bilan)
    ============================================================ --}}
    <div class="loc-admin-grid mb-4">

        {{-- ===== KUTUBXONA ===== --}}
        <div class="loc-hero-card">
            <div class="loc-hero-media">
                @if($sozlama->kutubxona_rasmi)
                    <img src="{{ asset('storage/' . $sozlama->kutubxona_rasmi) }}" alt="Kutubxona">
                @else
                    <div class="loc-hero-placeholder"><i class="fas fa-university"></i></div>
                @endif

                <div class="loc-hero-overlay">
                    <div class="loc-hero-icon"><i class="fas fa-book"></i></div>
                    <div>
                        <div class="loc-hero-name">{{ $sozlama->kutubxona_nomi ?: 'Hali sozlanmagan' }}</div>
                        <div class="loc-hero-addr"><i class="fas fa-map-marker-alt mr-1"></i>{{ $sozlama->kutubxona_manzil ?: 'Manzil kiritilmagan' }}</div>
                    </div>
                </div>

                <button type="button" class="loc-hero-edit-btn" onclick="document.getElementById('kutubxonaLocForm').classList.toggle('open'); setTimeout(()=>{ if(window.__maps && window.__maps.kutubxona) window.__maps.kutubxona.invalidateSize(); }, 260);">
                    <i class="fas fa-pen mr-1"></i> Sozlash
                </button>
            </div>

            {{-- Interaktiv xarita --}}
            <div id="map-kutubxona" class="loc-hero-map" data-lat="{{ $sozlama->kutubxona_lat }}" data-lng="{{ $sozlama->kutubxona_lng }}"></div>

            <form id="kutubxonaLocForm" action="{{ route('admin.sozlamalar.joylashuv') }}" method="POST" enctype="multipart/form-data" class="loc-admin-form {{ $errors->hasAny(['kutubxona_nomi','kutubxona_manzil','kutubxona_lat','kutubxona_lng','kutubxona_rasmi']) ? 'open' : '' }}">
                @csrf
                {{-- Maktab maydonlarini ham shu formada birga yuboramiz (bitta sozlamalar jadvali) --}}
                <input type="hidden" name="maktab_nomi" value="{{ $sozlama->maktab_nomi }}">
                <input type="hidden" name="maktab_manzil" value="{{ $sozlama->maktab_manzil }}">
                <input type="hidden" name="maktab_lat" value="{{ $sozlama->maktab_lat }}">
                <input type="hidden" name="maktab_lng" value="{{ $sozlama->maktab_lng }}">

                <label class="loc-admin-label">Nomi</label>
                <input type="text" name="kutubxona_nomi" class="loc-admin-input" value="{{ $sozlama->kutubxona_nomi }}" placeholder="Masalan: Markaziy kutubxona" required>

                <label class="loc-admin-label">Manzil</label>
                <input type="text" name="kutubxona_manzil" class="loc-admin-input" value="{{ $sozlama->kutubxona_manzil }}" placeholder="Masalan: Toshkent sh., Chilonzor tumani...">

                <div class="loc-admin-row">
                    <div>
                        <label class="loc-admin-label">Latitude</label>
                        <input type="number" step="0.000001" name="kutubxona_lat" class="loc-admin-input" value="{{ $sozlama->kutubxona_lat }}" placeholder="41.311081">
                    </div>
                    <div>
                        <label class="loc-admin-label">Longitude</label>
                        <input type="number" step="0.000001" name="kutubxona_lng" class="loc-admin-input" value="{{ $sozlama->kutubxona_lng }}" placeholder="69.240562">
                    </div>
                </div>
                <p class="loc-admin-hint"><i class="fas fa-info-circle mr-1"></i> Koordinatani tepadagi xaritada bosib ham belgilashingiz mumkin, yoki <a href="https://www.google.com/maps" target="_blank">Google Maps</a>dan oling.</p>

                <label class="loc-admin-label">Rasm</label>
                <input type="file" name="kutubxona_rasmi" accept="image/*" class="loc-admin-file">

                <button type="submit" class="loc-admin-save"><i class="fas fa-check mr-1"></i> Saqlash</button>
            </form>
        </div>

        {{-- ===== MAKTAB ===== --}}
        <div class="loc-hero-card">
            <div class="loc-hero-media">
                @if($sozlama->maktab_rasmi)
                    <img src="{{ asset('storage/' . $sozlama->maktab_rasmi) }}" alt="Maktab">
                @else
                    <div class="loc-hero-placeholder"><i class="fas fa-school"></i></div>
                @endif

                <div class="loc-hero-overlay">
                    <div class="loc-hero-icon"><i class="fas fa-school"></i></div>
                    <div>
                        <div class="loc-hero-name">{{ $sozlama->maktab_nomi ?: 'Hali sozlanmagan' }}</div>
                        <div class="loc-hero-addr"><i class="fas fa-map-marker-alt mr-1"></i>{{ $sozlama->maktab_manzil ?: 'Manzil kiritilmagan' }}</div>
                    </div>
                </div>

                <button type="button" class="loc-hero-edit-btn" onclick="document.getElementById('maktabLocForm').classList.toggle('open'); setTimeout(()=>{ if(window.__maps && window.__maps.maktab) window.__maps.maktab.invalidateSize(); }, 260);">
                    <i class="fas fa-pen mr-1"></i> Sozlash
                </button>
            </div>

            {{-- Interaktiv xarita --}}
            <div id="map-maktab" class="loc-hero-map" data-lat="{{ $sozlama->maktab_lat }}" data-lng="{{ $sozlama->maktab_lng }}"></div>

            <form id="maktabLocForm" action="{{ route('admin.sozlamalar.joylashuv') }}" method="POST" enctype="multipart/form-data" class="loc-admin-form {{ $errors->hasAny(['maktab_nomi','maktab_manzil','maktab_lat','maktab_lng','maktab_rasmi']) ? 'open' : '' }}">
                @csrf
                <input type="hidden" name="kutubxona_nomi" value="{{ $sozlama->kutubxona_nomi }}">
                <input type="hidden" name="kutubxona_manzil" value="{{ $sozlama->kutubxona_manzil }}">
                <input type="hidden" name="kutubxona_lat" value="{{ $sozlama->kutubxona_lat }}">
                <input type="hidden" name="kutubxona_lng" value="{{ $sozlama->kutubxona_lng }}">

                <label class="loc-admin-label">Nomi</label>
                <input type="text" name="maktab_nomi" class="loc-admin-input" value="{{ $sozlama->maktab_nomi }}" placeholder="Masalan: 45-maktab" required>

                <label class="loc-admin-label">Manzil</label>
                <input type="text" name="maktab_manzil" class="loc-admin-input" value="{{ $sozlama->maktab_manzil }}" placeholder="Masalan: Toshkent sh., Yunusobod tumani...">

                <div class="loc-admin-row">
                    <div>
                        <label class="loc-admin-label">Latitude</label>
                        <input type="number" step="0.000001" name="maktab_lat" class="loc-admin-input" value="{{ $sozlama->maktab_lat }}" placeholder="41.326000">
                    </div>
                    <div>
                        <label class="loc-admin-label">Longitude</label>
                        <input type="number" step="0.000001" name="maktab_lng" class="loc-admin-input" value="{{ $sozlama->maktab_lng }}" placeholder="69.230000">
                    </div>
                </div>
                <p class="loc-admin-hint"><i class="fas fa-info-circle mr-1"></i> Koordinatani tepadagi xaritada bosib ham belgilashingiz mumkin, yoki <a href="https://www.google.com/maps" target="_blank">Google Maps</a>dan oling.</p>

                <label class="loc-admin-label">Rasm</label>
                <input type="file" name="maktab_rasmi" accept="image/*" class="loc-admin-file">

                <button type="submit" class="loc-admin-save"><i class="fas fa-check mr-1"></i> Saqlash</button>
            </form>
        </div>
    </div>

    {{-- 1. Yuqori qism: Statistika panellari --}}
    <div class="row mb-4">
        <div class="col-6 col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Jami kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $totalBooks }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-book text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Maktab darsliklari</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $schoolCount }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="fas fa-school text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Badiiy kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $fictionCount }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-warning"><i class="fas fa-feather-alt text-warning fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Elektron kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $electronicCount }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-success"><i class="fas fa-laptop text-success fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tizim xabarlari --}}
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="fas fa-exclamation-triangle mr-2"></i> Saqlashda xatolik yuz berdi:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 1.5. BO'LIMLAR — tezkor navigatsiya (har bir bo'lim o'z sahifasida boshqariladi) --}}
    <div class="card text-white border-0 shadow-sm mb-4" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">
            <h6 class="text-muted text-uppercase small font-weight-bold mb-3"><i class="fas fa-th-large mr-1"></i> Bo'limlar</h6>
            <div class="section-nav-grid">
                <a href="{{ route('admin.school.index') }}" class="section-nav-card" style="--snc:#e74c3c;">
                    <div class="section-nav-icon"><i class="fas fa-school"></i></div>
                    <div class="section-nav-body">
                        <div class="section-nav-title">Maktab Darsliklari</div>
                        <div class="section-nav-count">{{ $schoolCount }} nomlanish</div>
                    </div>
                    <i class="fas fa-chevron-right section-nav-arrow"></i>
                </a>
                <a href="{{ route('admin.books.fiction') }}" class="section-nav-card" style="--snc:#f6c23e;">
                    <div class="section-nav-icon"><i class="fas fa-feather-alt"></i></div>
                    <div class="section-nav-body">
                        <div class="section-nav-title">Badiiy Kitoblar</div>
                        <div class="section-nav-count">{{ $fictionCount }} nomlanish</div>
                    </div>
                    <i class="fas fa-chevron-right section-nav-arrow"></i>
                </a>
                <a href="{{ route('admin.books.electronic') }}" class="section-nav-card" style="--snc:#36b9cc;">
                    <div class="section-nav-icon"><i class="fas fa-laptop-code"></i></div>
                    <div class="section-nav-body">
                        <div class="section-nav-title">Elektron Kitoblar</div>
                        <div class="section-nav-count">{{ $electronicCount }} nomlanish</div>
                    </div>
                    <i class="fas fa-chevron-right section-nav-arrow"></i>
                </a>
                <a href="{{ route('admin.books.sold') }}" class="section-nav-card" style="--snc:#1cc88a;">
                    <div class="section-nav-icon"><i class="fas fa-shopping-cart"></i></div>
                    <div class="section-nav-body">
                        <div class="section-nav-title">Sotuvdagi Kitoblar</div>
                        <div class="section-nav-count">{{ $soldCount }} nomlanish</div>
                    </div>
                    <i class="fas fa-chevron-right section-nav-arrow"></i>
                </a>
                <a href="{{ route('admin.books.borrowed') }}" class="section-nav-card" style="--snc:#f0883e;">
                    <div class="section-nav-icon"><i class="fas fa-hand-holding"></i></div>
                    <div class="section-nav-body">
                        <div class="section-nav-title">Arindagi Kitoblar</div>
                        <div class="section-nav-count">{{ $borrowedCount }} nomlanish</div>
                    </div>
                    <i class="fas fa-chevron-right section-nav-arrow"></i>
                </a>
            </div>
        </div>
    </div>



    

    {{-- 2. Asosiy Boshqaruv paneli (Filtrlar va Jadval) --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827; width: 100%;">
        <div class="card-body p-4">

            {{-- Sarlavha va Harakat tugmalari --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h4 class="mb-1 font-weight-bold text-white">
                        <i class="fas fa-layer-group text-primary mr-2"></i> Raqamli Kutubxona Fondi
                    </h4>
                    <p class="text-muted small mb-0">Mavjud kitoblar ro'yxati, filtrlash va tezkor amallar paneli. <span class="text-info">Maktab darsliklari qatori faqat<br> ko'rish uchun — tahrirlash "Maktab Darsliklari" sahifasida.</span></p>
                </div>
                <div class="d-flex gap-3 flex-wrap action-btn-row">
                    {{-- Excelga yuklash --}}
                    <a href="{{ route('admin.books.export', request()->query()) }}" class="btn btn-outline-success rounded-pill px-4 py-2 btn-anim mr-2">
                        <i class="fas fa-file-excel mr-2 icon-bounce-small"></i> Excel yuklash
                    </a>
                    {{-- Yangi kitob qo'shish --}}
                    <a href="{{ route('admin.books.create') }}" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new">
                        <i class="fas fa-plus mr-2 icon-rotate-hover"></i> Yangi Kitob Qo'shish
                    </a>
                </div>
            </div>

            {{-- 3. Mukammal Qidiruv va Filtrlar Tizimi --}}
            <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-4 bg-dark-light p-3 rounded shadow-sm" style="background: #1e293b;">
                <div class="row align-items-end">
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Kitob nomi yoki Muallif</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Qidirish...">
                        </div>
                    </div>
                    <div class="col-12 col-md-3 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Janr / Turkum</label>
                        <select name="turi" class="form-control bg-dark text-white border-secondary input-anim">
                            <option value="">Barchasi</option>
                            <option value="darslik" {{ request('turi') == 'darslik' ? 'selected' : '' }}>Maktab darsliklari</option>
                            <option value="badiiy" {{ request('turi') == 'badiiy' ? 'selected' : '' }}>Badiiy kitoblar</option>
                            <option value="elektron" {{ request('turi') == 'elektron' ? 'selected' : '' }}>Elektron kitoblar</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qo'shilgan vaqti</label>
                        <input type="date" name="date" value="{{ request('date') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-block btn-info btn-anim"><i class="fas fa-filter mr-1"></i> Saralash</button>
                    </div>
                </div>
            </form>

            {{-- Sahifalash — TEPADA (telefonda har safar pastgacha tushirmasdan sahifa almashtirish uchun) --}}
            <div class="pagination-top d-flex d-md-none flex-column align-items-end mb-3">
                {{ $books->appends(request()->query())->links() }}
                <div class="text-muted small mt-2">
                    Ko‘rsatilyapti: {{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }} / {{ $books->total() }} ta yozuv
                </div>
            </div>

            {{-- 4. Yangilangan Kitoblar Jadvali (barcha turlar: darslik, badiiy, elektron) --}}
            {{-- ===== DESKTOP / PLANSHET: jadval ko'rinishi ===== --}}
            <div class="table-responsive dashboard-table-wrap d-none d-md-block">
                <table class="table table-dark table-hover table-bordered align-middle mb-0 dashboard-table">
                    <thead>
                        <tr class="text-muted small text-uppercase" style="border-bottom: 2px solid rgba(255,255,255,0.05); background-color: rgba(0,0,0,0.1);">
                            <th style="width: 60px;" class="text-center">ID</th>
                            <th style="min-width: 200px;">Kitob nomi</th>
                            <th style="width: 90px;" class="text-center">Kitob rasmi</th>
                            <th class="text-center" style="width: 100px;">Kelgan nusxa</th>
                            <th class="text-center" style="width: 100px;">Joriy nusxa</th>
                            <th style="width: 140px;" class="text-center">Vaqti</th>
                            <th style="width: 150px;" class="text-center">Janri</th>
                            <th style="min-width: 180px;">Izoh / Sharhlar</th>
                            <th class="text-center" style="width: 150px;">Vazifalar</th>
                        </tr>
                    </thead>
                    <tbody>


                      {{-- Maktab yozuvlari — sinf + harf bo'yicha GURUHLANGAN qatorlar --}}
                        @forelse($schoolGroups as $grp)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(54, 185, 204, 0.04);">
                                <td class="text-muted font-weight-bold text-center" data-label="ID">
                                    <i class="fas fa-layer-group"></i>
                                </td>
                                <td data-label="Kitob nomi">
                                    <div class="text-white font-weight-bold mb-0 book-title">
                                        {{ $grp->sinf }}-sinf{{ $grp->sinf_harfi ? ' "' . $grp->sinf_harfi . '"' : '' }} — Dars kitoblari topshirildi
                                    </div>
                                    <span class="text-muted small book-author">
                                        <i class="fas fa-users mr-1" style="font-size: 11px;"></i> {{ $grp->oquvchilar_soni }} nafar o'quvchiga berildi
                                    </span>
                                </td>
                                <td class="text-center" data-label="Kitob rasmi">
                                    <div class="rounded d-inline-flex align-items-center justify-content-center text-muted shadow-sm" style="width: 45px; height: 60px; background: #1e293b; font-size: 10px; border: 1px solid rgba(255,255,255,0.1);">
                                        <i class="fas fa-school"></i>
                                    </div>
                                </td>
                                <td class="text-center font-weight-bold text-light" data-label="Kelgan nusxa">{{ $grp->jami_kitoblar }}</td>
                                <td class="text-center font-weight-bold text-muted" data-label="Joriy nusxa">—</td>
                                <td class="text-center" data-label="Vaqti">
                                    <span class="small text-muted"><i class="far fa-calendar-alt mr-1"></i> {{ $grp->oxirgi_sana ? \Carbon\Carbon::parse($grp->oxirgi_sana)->format('d.m.Y') : '-' }}</span>
                                </td>
                                <td class="text-center" data-label="Janri">
                                    <span class="badge badge-pill text-info bg-soft-info px-2 py-1 w-100"><i class="fas fa-graduation-cap mr-1"></i> Maktab</span>
                                </td>
                                <td data-label="Izoh">
                                    <span class="small text-muted d-block text-truncate" style="max-width: 200px;">
                                        {{ $grp->oquvchilar_soni }} ta o'quvchiga jami {{ $grp->jami_kitoblar }} dona kitob
                                    </span>
                                </td>
                                <td class="text-center" data-label="Vazifalar">
                                    <a href="{{ route('admin.school.index') }}" class="visit-school-btn" title="Maktab Darsliklari sahifasiga o'tish">
                                        <i class="fas fa-school mr-1"></i> Sahifaga tashrif buyuring
                                        <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                        @endforelse

                        @forelse($books as $book)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td class="text-muted font-weight-bold text-center" data-label="ID">#{{ $book->id }}</td>
                                <td data-label="Kitob nomi">
                                    <div class="text-white font-weight-bold mb-0 book-title">{{ $book->nomi }}</div>
                                    <span class="text-muted small book-author"><i class="fas fa-pen-nib mr-1" style="font-size: 11px;"></i> {{ $book->muallif }}</span>
                                </td>
                                <td class="text-center" data-label="Kitob rasmi">
                                    @if($book->rasm)
                                        <img src="{{ asset('storage/' . $book->rasm) }}" alt="Muqova" class="rounded shadow-sm" style="width: 45px; height: 60px; object-fit: cover; border: 1px solid rgba(255,255,255,0.1);">
                                    @else
                                        <div class="rounded d-inline-flex align-items-center justify-content-center text-muted shadow-sm" style="width: 45px; height: 60px; background: #1e293b; font-size: 10px; border: 1px solid rgba(255,255,255,0.1);">
                                            <i class="fas fa-book-open"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center font-weight-bold text-light" data-label="Kelgan nusxa">{{ $book->umumiy_nusxa }}</td>
                                <td class="text-center font-weight-bold" data-label="Joriy nusxa">
                                    <span class="{{ $book->bosh_nusxa < 2 ? 'text-danger' : 'text-success' }}">
                                        {{ $book->bosh_nusxa }}
                                    </span>
                                </td>
                                <td class="text-center" data-label="Vaqti">
                                    <span class="small text-muted"><i class="far fa-calendar-alt mr-1"></i> {{ $book->created_at ? $book->created_at->format('d.m.Y') : '-' }}</span>
                                </td>
                                <td class="text-center" data-label="Janri">
                                    @if($book->turi === 'darslik')
                                        <span class="badge badge-pill text-info bg-soft-info px-2 py-1 w-100"><i class="fas fa-graduation-cap mr-1"></i> Maktab</span>
                                    @elseif($book->turi === 'badiiy')
                                        <span class="badge badge-pill text-warning bg-soft-warning px-2 py-1 w-100"><i class="fas fa-feather mr-1"></i> Badiiy</span>
                                    @else
                                        <span class="badge badge-pill text-success bg-soft-success px-2 py-1 w-100"><i class="fas fa-laptop mr-1"></i> Elektron</span>
                                    @endif
                                </td>
                                <td data-label="Izoh">
                                    <span class="small text-muted d-block text-truncate" style="max-width: 200px;" title="{{ $book->izoh }}">{{ $book->izoh ?? 'Izoh yo‘q' }}</span>
                                </td>
                                <td class="text-center" data-label="Vazifalar">
                                    @if($book->turi === 'darslik')
                                        {{-- Maktab darsligi: bu yerda tahrirlanmaydi/o'chirilmaydi —
                                             to'liq boshqaruv "Maktab Darsliklari" sahifasida --}}
                                        <a href="{{ route('admin.school.index') }}" class="visit-school-btn" title="Maktab Darsliklari sahifasiga o'tish">
                                            <i class="fas fa-school mr-1"></i> Sahifaga tashrif buyuring
                                            <i class="fas fa-arrow-right ml-1"></i>
                                        </a>
                                    @else
                                       <div class="action-cell-row">
                                            <a href="{{ route('admin.books.edit', $book->id) }}" class="action-btn-icon action-btn-edit" title="Tahrirlash">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Haqiqatdan ham ushbu kitobni o‘chirmoqchimisiz?')" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn-icon action-btn-delete" title="O'chirish">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                       @empty
                            @if($schoolGroups->isEmpty())
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="fas fa-folder-open fa-2x mb-3 text-muted"></i>
                                        <p class="mb-0">Bu mezon bo‘yicha hech qanday kitob topilmadi.</p>
                                    </td>
                                </tr>
                            @endif
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ===== MOBIL: chiroyli karta ko'rinishi ===== --}}
            <div class="mobile-book-cards d-md-none">

                {{-- Maktab yozuvlari — guruhlangan kartalar --}}
                @forelse($schoolGroups as $grp)
                    <div class="mbook-card mbook-card-school">
                        <div class="mbook-top">
                            <div class="mbook-thumb mbook-thumb-icon"><i class="fas fa-school"></i></div>
                            <div class="mbook-info">
                                <div class="mbook-title">{{ $grp->sinf }}-sinf{{ $grp->sinf_harfi ? ' "' . $grp->sinf_harfi . '"' : '' }} — Dars kitoblari topshirildi</div>
                                <div class="mbook-author"><i class="fas fa-users mr-1"></i>{{ $grp->oquvchilar_soni }} nafar o'quvchiga berildi</div>
                            </div>
                        </div>
                        <div class="mbook-meta">
                            <span class="mbook-chip"><i class="fas fa-layer-group mr-1"></i>Kelgan: <b>{{ $grp->jami_kitoblar }}</b></span>
                            <span class="mbook-chip"><i class="far fa-calendar-alt mr-1"></i>{{ $grp->oxirgi_sana ? \Carbon\Carbon::parse($grp->oxirgi_sana)->format('d.m.Y') : '-' }}</span>
                            <span class="badge badge-pill text-info bg-soft-info px-2 py-1"><i class="fas fa-graduation-cap mr-1"></i> Maktab</span>
                        </div>
                        <div class="mbook-desc">{{ $grp->oquvchilar_soni }} ta o'quvchiga jami {{ $grp->jami_kitoblar }} dona kitob</div>
                        <a href="{{ route('admin.school.index') }}" class="visit-school-btn mbook-action">
                            <i class="fas fa-school mr-1"></i> Sahifaga tashrif buyuring <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                @empty
                @endforelse

                {{-- Kitoblar --}}
                @forelse($books as $book)
                    <div class="mbook-card">
                        <div class="mbook-top">
                            <div class="mbook-thumb">
                                @if($book->rasm)
                                    <img src="{{ asset('storage/' . $book->rasm) }}" alt="Muqova">
                                @else
                                    <i class="fas fa-book-open"></i>
                                @endif
                            </div>
                            <div class="mbook-info">
                                <div class="mbook-title">{{ $book->nomi }}</div>
                                <div class="mbook-author"><i class="fas fa-pen-nib mr-1"></i>{{ $book->muallif }}</div>
                                <div class="mbook-id">#{{ $book->id }}</div>
                            </div>
                        </div>
                        <div class="mbook-meta">
                            <span class="mbook-chip">Umumiy: <b>{{ $book->umumiy_nusxa }}</b></span>
                            <span class="mbook-chip {{ $book->bosh_nusxa < 2 ? 'mbook-chip-danger' : 'mbook-chip-success' }}">Joriy: <b>{{ $book->bosh_nusxa }}</b></span>
                            <span class="mbook-chip"><i class="far fa-calendar-alt mr-1"></i>{{ $book->created_at ? $book->created_at->format('d.m.Y') : '-' }}</span>
                            @if($book->turi === 'darslik')
                                <span class="badge badge-pill text-info bg-soft-info px-2 py-1"><i class="fas fa-graduation-cap mr-1"></i> Maktab</span>
                            @elseif($book->turi === 'badiiy')
                                <span class="badge badge-pill text-warning bg-soft-warning px-2 py-1"><i class="fas fa-feather mr-1"></i> Badiiy</span>
                            @else
                                <span class="badge badge-pill text-success bg-soft-success px-2 py-1"><i class="fas fa-laptop mr-1"></i> Elektron</span>
                            @endif
                        </div>
                        @if($book->izoh)
                            <div class="mbook-desc" title="{{ $book->izoh }}">{{ $book->izoh }}</div>
                        @endif
                        @if($book->turi === 'darslik')
                            <a href="{{ route('admin.school.index') }}" class="visit-school-btn mbook-action">
                                <i class="fas fa-school mr-1"></i> Sahifaga tashrif buyuring <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @else
                            <div class="mbook-actions">
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="mbook-btn mbook-btn-edit" title="Tahrirlash"><i class="fas fa-edit mr-1"></i> Tahrirlash</a>
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Haqiqatdan ham ushbu kitobni o‘chirmoqchimisiz?')" class="mbook-del-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mbook-btn mbook-btn-delete" title="O'chirish"><i class="fas fa-trash-alt mr-1"></i> O'chirish</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    @if($schoolGroups->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-folder-open fa-2x mb-3 text-muted"></i>
                            <p class="mb-0">Bu mezon bo‘yicha hech qanday kitob topilmadi.</p>
                        </div>
                    @endif
                @endforelse
            </div>

            {{-- Sahifalash — PASTDA (faqat kompyuter/planshetda, telefonda faqat tepadagi ko'rinadi) --}}
            <div class="mt-4 d-none d-md-flex justify-content-between align-items-center">
                <div class="text-muted small mb-2 mb-md-0">
                    Ko‘rsatilyapti: {{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }} / {{ $books->total() }} ta yozuv
                </div>
                <div>
                    {{ $books->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Leaflet (bepul xarita kutubxonasi, API key kerak emas) --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

{{-- Optimizatsiya qilingan CSS uslublari --}}
<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }
    .bg-soft-warning { background-color: rgba(246, 194, 62, 0.15) !important; }
    .bg-soft-success { background-color: rgba(28, 200, 138, 0.15) !important; }

    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; transition: all 0.2s ease; }
    .table-dark.table-bordered th, .table-dark.table-bordered td { border-color: rgba(255, 255, 255, 0.08) !important; }

    .dashboard-table-wrap {
        overflow-x: auto;
        width: 100%;
        background-color: #111827;
        border-radius: 8px;
    }
    .dashboard-table {
        width: 100%;
        min-width: 1050px; /* Ekran kichrayganda scroll hosil bo'lishi va ustunlar siqilib ketmasligi uchun */
    }

    .book-title { white-space: normal; line-height: 1.3; }
    .book-author { white-space: normal; }
    .table td, .table th { padding: 0.75rem !important; vertical-align: middle !important; }

    /* Tugmalarni markazlashtirish va chiroyli tartiblash */
    .action-cell {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }
    .action-btn {
        width: 100%;
        max-width: 110px;
        font-weight: 500;
        letter-spacing: 0.3px;
        padding: 4px 8px !important;
        font-size: 12px !important;
    }

    /* ==== Xush kelibsiz banneri ==== */
    .welcome-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        background: linear-gradient(135deg, #111827, #1a2436);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 18px;
        padding: 20px 24px;
        animation: fadeSlideUp .4s ease-out both;
    }
    .welcome-left { display: flex; align-items: center; gap: 16px; }
    .welcome-avatar {
        width: 64px; height: 64px; border-radius: 50%;
        object-fit: cover; border: 2px solid #4dabf7; flex-shrink: 0;
        transition: transform .25s ease;
    }
    .welcome-banner:hover .welcome-avatar { transform: scale(1.05) rotate(-2deg); }
    .welcome-title { color: #fff; font-weight: 800; margin-bottom: 2px; font-size: 19px; }
    .welcome-subtitle { color: #9ca3af; font-size: 13px; margin-bottom: 8px; }
    .welcome-badges { display: flex; gap: 8px; flex-wrap: wrap; }
    .w-badge {
        background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.08);
        color: #d1d5db; font-size: 11.5px; padding: 5px 12px; border-radius: 20px;
        transition: all .2s ease;
    }
    .w-badge:hover { background: rgba(77,171,247,.15); border-color: rgba(77,171,247,.35); color: #fff; }
    .btn-edit-profile {
        background: rgba(77,171,247,.12); border: 1px solid rgba(77,171,247,.35); color: #4dabf7;
        font-weight: 700; font-size: 13px; padding: 10px 20px; border-radius: 12px;
        text-decoration: none; transition: all .2s ease; flex-shrink: 0;
    }
    .btn-edit-profile:hover { background: #4dabf7; color: #0b1220; text-decoration: none; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(77,171,247,.25); }

    /* ==== Joylashuv boshqaruvi (Kutubxona / Maktab) — HERO kartalar ==== */
    .loc-admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 18px;
    }
    .loc-hero-card {
        background: linear-gradient(135deg, #111827, #1a2436);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 18px;
        overflow: hidden;
        animation: fadeSlideUp .5s ease-out both;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .loc-hero-card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(0,0,0,.35); }

    .loc-hero-media { position: relative; height: 170px; overflow: hidden; }
    .loc-hero-media img {
        width: 100%; height: 100%; object-fit: cover; display: block;
        transition: transform .5s ease;
    }
    .loc-hero-card:hover .loc-hero-media img { transform: scale(1.07); }
    .loc-hero-placeholder {
        width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
        background: #0f172a; color: #4dabf7; font-size: 42px;
    }
    .loc-hero-overlay {
        position: absolute; left: 0; right: 0; bottom: 0;
        background: linear-gradient(0deg, rgba(0,0,0,.88) 15%, rgba(0,0,0,0) 100%);
        padding: 34px 16px 12px;
        display: flex; align-items: center; gap: 10px;
    }
    .loc-hero-icon {
        width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
        background: rgba(77,171,247,.2); color: #4dabf7;
        display: flex; align-items: center; justify-content: center;
    }
    .loc-hero-name { color: #fff; font-weight: 800; font-size: 15px; line-height: 1.2; }
    .loc-hero-addr { color: #d1d5db; font-size: 12px; margin-top: 3px; }

    .loc-hero-edit-btn {
        position: absolute; top: 12px; right: 12px;
        background: rgba(15,23,42,.75); backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,.18); color: #fff; font-size: 12px; font-weight: 700;
        padding: 6px 14px; border-radius: 20px; cursor: pointer; transition: all .2s ease;
    }
    .loc-hero-edit-btn:hover { background: #4dabf7; color: #0b1220; border-color: #4dabf7; }

    .loc-hero-map {
        height: 200px; width: 100%;
        filter: grayscale(0.2) brightness(0.92) contrast(1.05);
        border-top: 1px solid rgba(255,255,255,0.06);
        border-bottom: 1px solid rgba(255,255,255,0.06);
        position: relative;
        z-index: 0;
    }

    .loc-admin-form {
        display: none;
        width: 100%;
        padding: 14px 18px 18px;
    }
    .loc-admin-form.open { display: block; animation: fadeSlideUp .3s ease-out both; }
    .loc-admin-label { color: #6b7280; font-size: 10.5px; text-transform: uppercase; font-weight: 800; letter-spacing: .4px; display: block; margin-bottom: 4px; margin-top: 10px; }
    .loc-admin-input, .loc-admin-file {
        width: 100%; background: #0f172a; border: 1px solid rgba(255,255,255,.1);
        color: #fff; font-size: 13px; padding: 8px 12px; border-radius: 10px;
        outline: none; transition: border-color .2s ease, box-shadow .2s ease;
        box-sizing: border-box;
    }
    .loc-admin-input:focus { border-color: #4dabf7; box-shadow: 0 0 0 3px rgba(77,171,247,.15); }
    .loc-admin-file { padding: 6px 10px; font-size: 12px; }
    .loc-admin-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .loc-admin-hint { color: #6b7280; font-size: 11px; margin: 8px 0 0; }
    .loc-admin-hint a { color: #4dabf7; }
    .loc-admin-save {
        background: #4dabf7; border: none; color: #0b1220; font-weight: 800; font-size: 13px;
        padding: 9px 18px; border-radius: 10px; cursor: pointer; margin-top: 14px;
        transition: all .2s ease; width: 100%;
    }
    .loc-admin-save:hover { background: #6fc0ff; transform: translateY(-1px); }

    /* ==== Xarita qatlam almashtirish tugmasi (Sxema / Sputnik) ==== */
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

    /* ==== Bo'limlar tezkor navigatsiya kartalari ==== */
    .section-nav-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 12px;
    }
    .section-nav-card {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #1e293b;
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 14px;
        padding: 14px 16px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .section-nav-card:hover {
        transform: translateY(-3px);
        background: #253044;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        border-color: color-mix(in srgb, var(--snc) 45%, transparent);
    }
    .section-nav-icon {
        width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        background: color-mix(in srgb, var(--snc) 18%, transparent);
        color: var(--snc); font-size: 17px;
    }
    .section-nav-body { flex-grow: 1; min-width: 0; }
    .section-nav-title { color: #fff; font-weight: 700; font-size: 13.5px; }
    .section-nav-count { color: #9ca3af; font-size: 11.5px; margin-top: 1px; }
    .section-nav-arrow { color: #6b7280; font-size: 12px; flex-shrink: 0; transition: transform 0.2s ease; }
    .section-nav-card:hover .section-nav-arrow { transform: translateX(3px); color: var(--snc); }

    /* ==== Statistika kartalari animatsiyasi ==== */
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        animation: fadeSlideUp 0.4s ease-out both;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important;
    }

    /* ==== Tugmalar animatsiyasi ==== */
    .btn-anim {
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease;
    }

    .btn-anim:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        filter: brightness(1.08);
    }

    .btn-anim:active {
        transform: translateY(0px) scale(0.97);
    }

    .btn-anim::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(255, 255, 255, 0.5);
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%, -50%);
        transform-origin: 50% 50%;
    }

    .btn-anim:active::after {
        animation: ripple 0.5s ease-out;
    }

    @keyframes ripple {
        0% { transform: scale(0, 0) translate(-50%, -50%); opacity: 0.5; }
        100% { transform: scale(60, 60) translate(-50%, -50%); opacity: 0; }
    }

    .btn-add-new {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        border: none;
    }

    .btn-add-new:hover {
        background-image: linear-gradient(135deg, #375ac4, #4e73df);
    }

    .icon-rotate-hover { display: inline-block; transition: transform 0.3s ease; }
    .btn-anim:hover .icon-rotate-hover { transform: rotate(90deg); }

    @keyframes bounceSmall {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }
    .icon-bounce-small { display: inline-block; }
    .btn-anim:hover .icon-bounce-small { animation: bounceSmall 0.6s ease infinite; }

    /* ==== Inputlar ==== */
    .input-anim {
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.15s ease;
    }
    .input-anim:focus {
        border-color: #4dabf7 !important;
        box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25) !important;
    }
    .input-anim:hover:not(:focus) {
        border-color: #6c8fff !important;
    }

    /* ==== Amal tugmalari (Tahrirlash / O'chirish) ==== */
    .action-btn {
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        filter: brightness(1.1);
    }

    /* ==== Maktab darsligi qatorida "Vazifalar" o'rniga chiqadigan taklif tugmasi ==== */
    .visit-school-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        width: 100%;
        max-width: 140px;
        margin: 0 auto;
        background: rgba(54, 185, 204, 0.12);
        border: 1px dashed rgba(54, 185, 204, 0.5);
        color: #36b9cc;
        font-size: 11px;
        font-weight: 700;
        text-align: center;
        line-height: 1.3;
        padding: 8px 8px;
        border-radius: 10px;
        text-decoration: none;
        white-space: normal;
        transition: all 0.2s ease;
    }
    .visit-school-btn:hover {
        background: #36b9cc;
        border-style: solid;
        color: #0b1220;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(54, 185, 204, 0.35);
    }
    .visit-school-btn i.fa-arrow-right {
        transition: transform 0.2s ease;
    }
    .visit-school-btn:hover i.fa-arrow-right {
        transform: translateX(3px);
    }

    /* ==== Vazifalar ustuni: ikonka shaklidagi Tahrirlash/O'chirish tugmalari ==== */
    .action-cell-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .action-btn-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: none;
        font-size: 14px;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .action-btn-icon:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.35);
        filter: brightness(1.1);
    }
    .action-btn-icon:active {
        transform: translateY(-1px) scale(0.96);
    }
    .action-btn-edit {
        background: linear-gradient(135deg, #f6c23e, #e0a800);
        color: #1f2937;
    }
    .action-btn-delete {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: #fff;
    }

    /* ================================================================
       MOBIL (TELEFON) UCHUN RESPONSIV KO'RINISH
       ================================================================ */
    @media (max-width: 767.98px) {
        .container.py-4 { padding-left: 12px; padding-right: 12px; }

        /* Xush kelibsiz banneri */
        .welcome-banner { flex-direction: column; align-items: flex-start; padding: 16px 16px; }
        .welcome-left { width: 100%; }
        .welcome-avatar { width: 52px; height: 52px; }
        .welcome-title { font-size: 16px; }
        .welcome-subtitle { font-size: 12px; }
        .btn-edit-profile { width: 100%; text-align: center; }

        /* Joylashuv kartalari — bitta ustunga tushadi */
        .loc-admin-grid { grid-template-columns: 1fr; }
        .loc-hero-media { height: 140px; }
        .loc-hero-map { height: 160px; }
        .loc-admin-row { grid-template-columns: 1fr; }

        /* Statistika kartalari — 2 tadan qatorga */
        .stat-card { padding: 12px !important; }
        .stat-card .h4 { font-size: 18px; }
        .stat-card .small { font-size: 10.5px; }

        /* Bo'limlar tezkor navigatsiya */
        .section-nav-grid { grid-template-columns: 1fr 1fr; gap: 8px; }
        .section-nav-card { padding: 10px 10px; gap: 8px; }
        .section-nav-icon { width: 34px; height: 34px; font-size: 14px; }
        .section-nav-title { font-size: 11.5px; }
        .section-nav-count { font-size: 10px; }
        .section-nav-arrow { display: none; }

        /* Excel / Yangi kitob tugmalari to'liq kenglikda, tartibli */
        .action-btn-row { width: 100%; flex-direction: column; gap: 10px !important; }
        .action-btn-row a { width: 100%; margin-right: 0 !important; text-align: center; }

        /* Filtrlash formasi tugmasi */
        .card-body.p-4 { padding: 16px !important; }

        /* Sahifalash — o'ngga surilgan */
        .pagination-top .pagination { justify-content: flex-end; flex-wrap: wrap; margin-bottom: 0; }
        .pagination-top { padding-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,0.06); width: 100%; }
        .pagination-top .text-muted { text-align: right; width: 100%; }
    }

    /* ================================================================
       MOBIL KITOB KARTALARI — yaxshi did bilan joylashtirilgan dizayn
       ================================================================ */
    .mobile-book-cards { display: flex; flex-direction: column; gap: 14px; }

    .mbook-card {
        background: linear-gradient(160deg, #1e293b, #182233);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.25);
        animation: fadeSlideUp .35s ease-out both;
    }
    .mbook-card-school { background: linear-gradient(160deg, #17313a, #16222c); border-color: rgba(54,185,204,0.2); }

    .mbook-top { display: flex; align-items: flex-start; gap: 12px; }
    .mbook-thumb {
        width: 56px; height: 74px; flex-shrink: 0; border-radius: 10px; overflow: hidden;
        background: #0f172a; border: 1px solid rgba(255,255,255,0.1);
        display: flex; align-items: center; justify-content: center; color: #6b7280; font-size: 18px;
    }
    .mbook-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .mbook-thumb-icon { color: #36b9cc; font-size: 22px; }

    .mbook-info { flex-grow: 1; min-width: 0; }
    .mbook-title { color: #fff; font-weight: 800; font-size: 14.5px; line-height: 1.35; }
    .mbook-author { color: #9ca3af; font-size: 12px; margin-top: 4px; }
    .mbook-id { color: #4b5563; font-size: 10.5px; margin-top: 3px; font-weight: 700; }

    .mbook-meta { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
    .mbook-chip {
        background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.07);
        color: #d1d5db; font-size: 11px; font-weight: 600; padding: 4px 9px; border-radius: 20px;
        display: inline-flex; align-items: center; gap: 3px;
    }
    .mbook-chip b { color: #fff; margin-left: 2px; }
    .mbook-chip-danger { border-color: rgba(231,76,60,0.4); color: #ff8a80; }
    .mbook-chip-success { border-color: rgba(28,200,138,0.4); color: #6ee7b7; }
    .mbook-meta .badge { font-size: 10.5px; }

    .mbook-desc {
        margin-top: 10px; font-size: 12px; color: #9ca3af;
        background: rgba(0,0,0,0.15); border-radius: 10px; padding: 8px 10px;
        line-height: 1.4; overflow: hidden; text-overflow: ellipsis;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
    }

    .mbook-action { margin-top: 12px; width: 100%; max-width: none !important; }

    .mbook-actions { display: flex; gap: 8px; margin-top: 12px; }
    .mbook-del-form { flex: 1; }
    .mbook-btn {
        flex: 1; display: flex; align-items: center; justify-content: center;
        border: none; border-radius: 10px; font-size: 12.5px; font-weight: 700;
        padding: 9px 10px; width: 100%; cursor: pointer; text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .mbook-btn:hover, .mbook-btn:active { transform: translateY(-2px); text-decoration: none; }
    .mbook-btn-edit { background: linear-gradient(135deg, #f6c23e, #e0a800); color: #1f2937; }
    .mbook-btn-delete { background: linear-gradient(135deg, #e74c3c, #c0392b); color: #fff; }

    @media (max-width: 400px) {
        .section-nav-grid { grid-template-columns: 1fr; }
    }
</style>

{{-- Xaritalarni ishga tushirish --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    window.__maps = {};

    function initLocationMap(mapId, mapKey, latInputName, lngInputName, formId) {
        const mapEl = document.getElementById(mapId);
        if (!mapEl || typeof L === 'undefined') return null;

        const rawLat = parseFloat(mapEl.dataset.lat);
        const rawLng = parseFloat(mapEl.dataset.lng);
        const hasCoords = !isNaN(rawLat) && !isNaN(rawLng);

        // Standart markaz: Toshkent
        const centerLat = hasCoords ? rawLat : 41.311081;
        const centerLng = hasCoords ? rawLng : 69.240562;

        const map = L.map(mapId, { scrollWheelZoom: false }).setView([centerLat, centerLng], hasCoords ? 15 : 6);

        // ==== 2 xil qatlam: Sxema va Sputnik (Google Maps uslubidagi almashtirgich) ====
        const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap hissa qo\'shuvchilari',
            maxZoom: 19
        });
        const satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 19
        });
        streetLayer.addTo(map);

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
                        if (this.dataset.layer === 'sat') {
                            map.removeLayer(streetLayer);
                            satLayer.addTo(map);
                        } else {
                            map.removeLayer(satLayer);
                            streetLayer.addTo(map);
                        }
                    });
                });
                return div;
            }
        });
        map.addControl(new LayerSwitch());

        let marker = hasCoords ? L.marker([centerLat, centerLng]).addTo(map) : null;

        const form = document.getElementById(formId);
        if (form) {
            const latInput = form.querySelector('[name="' + latInputName + '"]');
            const lngInput = form.querySelector('[name="' + lngInputName + '"]');

            function updateMarker(recenter) {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (!isNaN(lat) && !isNaN(lng)) {
                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng]).addTo(map);
                    }
                    if (recenter) map.setView([lat, lng], 15);
                }
            }

            latInput && latInput.addEventListener('input', () => updateMarker(true));
            lngInput && lngInput.addEventListener('input', () => updateMarker(true));

            // Xaritada bosib koordinata tanlash
            map.on('click', function (e) {
                if (latInput) latInput.value = e.latlng.lat.toFixed(6);
                if (lngInput) lngInput.value = e.latlng.lng.toFixed(6);
                updateMarker(false);
            });
        }

        window.__maps[mapKey] = map;
        return map;
    }

    initLocationMap('map-kutubxona', 'kutubxona', 'kutubxona_lat', 'kutubxona_lng', 'kutubxonaLocForm');
    initLocationMap('map-maktab', 'maktab', 'maktab_lat', 'maktab_lng', 'maktabLocForm');
});
</script>
@endsection