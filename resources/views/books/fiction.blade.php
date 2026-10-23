@extends('layouts.app')

@section('content')
@php
    $books = \App\Kitob::where('turi', 'badiiy')
        ->when(request('f_search'), function ($q, $search) {
            $q->where(function ($qq) use ($search) {
                $qq->where('nomi', 'like', "%{$search}%")
                   ->orWhere('muallif', 'like', "%{$search}%");
            });
        })
        ->when(request('f_sana'), function ($q, $sana) {
            $q->whereDate('created_at', $sana);
        })
        ->latest()
        ->paginate(50);

    $jamiBadiy = \App\Kitob::where('turi', 'badiiy')->count();
    $boshSum = (int) \App\Kitob::where('turi', 'badiiy')->sum('bosh_nusxa');
    $umumiySum = (int) \App\Kitob::where('turi', 'badiiy')->sum('umumiy_nusxa');
    $arindagiSum = max(0, $umumiySum - $boshSum);
    $yangiChegara = now()->subDays(7);
    $yangilarSoni = \App\Kitob::where('turi', 'badiiy')->where('created_at', '>=', $yangiChegara)->count();

    // Foydalanuvchining hozir faol (qaytarilmagan) arindaga olgan kitoblari —
    // shu kitoblarga "Arindada" belgisini ko'rsatish uchun.
    $userId = auth()->id();
    $activeBorrowedIds = $userId
        ? \App\KitobArinda::where('user_id', $userId)->whereNull('qaytarilgan_sana')->pluck('kitob_id')->toArray()
        : [];
@endphp
<div class="container py-4">

    {{-- Sarlavha bloki --}}
    <div class="page-header mb-4">
        <div class="page-header-icon"><i class="fas fa-feather-alt"></i></div>
        <div>
            <h4 class="mb-1 text-white font-weight-bold">Badiy kitoblar</h4>
            <p class="text-muted mb-0">Kutubxonadagi badiy adabiyotlar to'plami — o'qishni istagan kitobingizni tanlang va arindaga oling</p>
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

 

    {{-- Statistika panellari --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Jami nomlar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $jamiBadiy }}</div>
                        <p class="small text-muted mb-0 mt-1">Badiy kitob nomlari soni</p>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-feather-alt text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Mavjud nusxalar</div>
                        <div class="h4 mb-0 font-weight-bold text-success">{{ $boshSum }}</div>
                        <p class="small text-muted mb-0 mt-1">Hozir arindaga olish mumkin</p>
                    </div>
                    <div class="rounded p-2 bg-soft-success"><i class="fas fa-book text-success fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Arindagi nusxalar</div>
                        <div class="h4 mb-0 font-weight-bold text-warning">{{ $arindagiSum }}</div>
                        <p class="small text-muted mb-0 mt-1">Boshqa o'quvchilarda</p>
                    </div>
                    <div class="rounded p-2 bg-soft-warning"><i class="fas fa-hand-holding text-warning fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Yangi kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold text-info">{{ $yangilarSoni }}</div>
                        <p class="small text-muted mb-0 mt-1">So'nggi 7 kunda qo'shilgan</p>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="fas fa-sparkles text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Asosiy karta: qidiruv va kitoblar ro'yxati --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h3 class="mb-1 font-weight-bold text-white">
                        <i class="fas fa-list text-primary mr-2 icon-pulse"></i> Kitoblar ro'yxati
                    </h3>
                    <p class="text-muted small mb-0">Barcha badiy kitoblar va ularning mavjudlik holati</p>
                </div>
            </div>

            {{-- Qidiruv --}}
            <form method="GET" class="mb-4 p-3 rounded shadow-sm" style="background: #1e293b;">
                <div class="row align-items-end">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qidiruv</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" name="f_search" value="{{ request('f_search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Kitob nomi yoki muallif bo'yicha qidirish...">
                        </div>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qo'yilgan sana</label>
                        <input type="date" name="f_sana" value="{{ request('f_sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-info btn-anim flex-grow-1"><i class="fas fa-filter mr-1"></i> Qidirish</button>
                        <a href="{{ url()->current() }}" class="btn btn-secondary btn-anim" title="Tozalash"><i class="fas fa-redo"></i></a>
                    </div>
                </div>
            </form>

            {{-- GRID (karusel) ko'rinishi — har bir qatorda 25 tagacha kitob --}}
            <div id="gridView">
                @if($books->isEmpty())
                    <div class="empty-state text-center py-5">
                        <i class="fas fa-book-open fa-3x mb-3 text-muted"></i>
                        <h5 class="text-white">Hozircha bu bo'limda kitoblar mavjud emas</h5>
                        <p class="text-muted mb-0">Tez orada yangi badiy kitoblar qo'shiladi.</p>
                    </div>
                @else
                    @foreach($books->chunk(25) as $chunk)
                        <div class="carousel-wrapper mb-4">
                            <button type="button" class="carousel-arrow carousel-arrow-left"><i class="fas fa-chevron-left"></i></button>
                            <div class="carousel-viewport">
                                <div class="carousel-track">
                                    @foreach($chunk as $book)
                                        @php
                                            $r = round($book->reyting ?? 0);
                                            $isNew = $book->created_at && $book->created_at->greaterThanOrEqualTo($yangiChegara);
                                            $isBorrowedByMe = in_array($book->id, $activeBorrowedIds);
                                        @endphp
                                        <div class="carousel-card">
                                            <div class="book-card">
                                                <div class="book-cover">
                                                    @if($book->rasm)
                                                        <img src="{{ asset('storage/' . $book->rasm) }}" alt="{{ $book->nomi }}">
                                                    @else
                                                        <div class="book-cover-placeholder"><i class="fas fa-feather-alt fa-2x"></i></div>
                                                    @endif

                                                    @if($isNew)
                                                        <span class="badge-new"><i class="fas fa-sparkles mr-1"></i> Yangi</span>
                                                    @endif

                                                    <span class="badge-status {{ $book->bosh_nusxa > 0 ? 'badge-status-available' : 'badge-status-empty' }}">
                                                        <i class="fas {{ $book->bosh_nusxa > 0 ? 'fa-check' : 'fa-times' }} mr-1"></i> {{ $book->bosh_nusxa > 0 ? 'Mavjud' : 'Nusxa yo\'q' }}
                                                    </span>
                                                    <span class="copies-tag">{{ $book->bosh_nusxa }}/{{ $book->umumiy_nusxa }} nusxa</span>
                                                </div>
                                                <div class="book-info">
                                                    <div class="book-title" title="{{ $book->nomi }}">{{ $book->nomi }}</div>
                                                    <div class="book-author"><i class="fas fa-user-edit mr-1"></i> {{ $book->muallif }}</div>
                                                    @if($book->izoh)
                                                        <div class="book-desc">{{ \Illuminate\Support\Str::limit($book->izoh, 80) }}</div>
                                                    @endif
                                                    <div class="book-time">
                                                        <i class="far fa-clock mr-1"></i> {{ $book->created_at->timezone('Asia/Tashkent')->format('d.m.Y') }}
                                                    </div>
                                                    <div class="book-bottom-row mt-auto pt-2">
                                                        <div class="book-stars">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <i class="fa-star {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    <div class="book-action-row mt-2">
                                                        @if($isBorrowedByMe)
                                                            <span class="btn-borrow-state btn-borrow-active">
                                                                <i class="fas fa-hand-holding mr-1"></i> Arindada
                                                            </span>
                                                        @elseif($book->bosh_nusxa > 0)
                                                            <a href="{{ route('books.borrow.confirm', $book->id) }}" class="btn-borrow btn-anim">
                                                                <i class="fas fa-hand-holding mr-2"></i> Arendaga olish
                                                            </a>
                                                        @else
                                                            <span class="btn-borrow-state btn-borrow-disabled">
                                                                <i class="fas fa-times mr-1"></i> Nusxa yo'q
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <button type="button" class="carousel-arrow carousel-arrow-right"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="mt-4">
                {{ $books->links() }}
            </div>
        </div>
    </div>

    {{-- Pastki chiroyli xush kelibsiz matni (kartadan tashqarida) --}}
    <div class="library-footer text-center">
        <p class="footer-text">
            Yangi kitoblar va sara badiy asarlar doimo shu sahifada paydo bo'lib turadi — sevimli qahramonlaringiz,
            qiziqarli sarguzashtlar va hayajonli hikoyalar sizni kutmoqda. Har bir varaq — yangi bir olam,
            har bir kitob — yangi bir sarguzasht. Biz bilan qoling, birga o'qiymiz, birga bilim olamiz! 📚✨
        </p>
        <p class="footer-datetime">
            <i class="far fa-calendar-alt mr-1"></i> <span id="footerDate">{{ now()->timezone('Asia/Tashkent')->translatedFormat('d-F, Y-yil') }}</span>
            <span class="footer-dot">•</span>
            <i class="far fa-clock mr-1"></i> <span id="footerTime">{{ now()->timezone('Asia/Tashkent')->format('H:i:s') }}</span>
        </p>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }
    .bg-soft-warning { background-color: rgba(246, 194, 62, 0.15) !important; }
    .bg-soft-success { background-color: rgba(28, 200, 138, 0.15) !important; }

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
        background: rgba(78, 115, 223, 0.15);
        color: #4dabf7;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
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

    /* ==== Statistika kartalari — barchasi teng bo'yli ==== */
    .row.mb-4 { display: flex; flex-wrap: wrap; }
    .stat-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        animation: fadeSlideUp 0.4s ease-out both;
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important; }
    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    /* ==== Inputlar ==== */
    .input-anim { transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.15s ease; }
    .input-anim:focus { border-color: #4dabf7 !important; box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25) !important; }
    .input-anim:hover:not(:focus) { border-color: #6c8fff !important; }

    /* ==== Tugmalar ==== */
    .btn-anim { position: relative; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease; }
    .btn-anim:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); filter: brightness(1.08); }
    .btn-anim:active { transform: translateY(0px) scale(0.97); }
    .icon-pulse { display: inline-block; animation: pulse 2.5s ease-in-out infinite; }
    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.15); } }

    /* ==== Karusel ==== */
    .carousel-wrapper { display: flex; align-items: center; gap: 10px; }
    .carousel-viewport { flex: 1; overflow: hidden; touch-action: pan-y; }
    .carousel-track { display: flex; gap: 16px; will-change: transform; }
    .carousel-card { flex: 0 0 auto; width: 220px; }
    .carousel-arrow {
        flex-shrink: 0; width: 42px; height: 42px; border-radius: 50%;
        background: #1e293b; border: 1px solid rgba(255,255,255,0.1); color: #cbd5e1;
        cursor: pointer; transition: all 0.2s ease; z-index: 2;
    }
    .carousel-arrow:hover { background-image: linear-gradient(135deg, #4e73df, #375ac4); color: #fff; transform: scale(1.08); }

    /* ==== Kitob kartalari ==== */
    .book-card { background: #1e293b; border-radius: 14px; overflow: hidden; height: 100%; display: flex; flex-direction: column; transition: transform 0.25s ease, box-shadow 0.25s ease; border: 1px solid rgba(255,255,255,0.04); }
    .book-card:hover { transform: translateY(-6px); box-shadow: 0 14px 28px rgba(0,0,0,0.4); border-color: rgba(77, 171, 247, 0.3); }
    .book-cover { position: relative; height: 170px; background: linear-gradient(135deg, #263548, #1a2436); display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .book-cover img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
    .book-card:hover .book-cover img { transform: scale(1.08); }
    .book-cover-placeholder { color: #4e73df; opacity: 0.6; }

    .badge-status {
        position: absolute; top: 10px; right: 10px;
        font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px;
        color: #fff; backdrop-filter: blur(4px);
    }
    .badge-status-available { background: rgba(28, 200, 138, 0.85); }
    .badge-status-empty { background: rgba(220, 53, 69, 0.85); }

    .badge-new {
        position: absolute; top: 10px; left: 10px;
        font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px;
        color: #fff; background: linear-gradient(135deg, #f43f5e, #ec4899);
        box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
        animation: newPulse 1.8s ease-in-out infinite;
    }
    @keyframes newPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.06); }
    }

    .copies-tag {
        position: absolute; bottom: 10px; left: 10px;
        font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 20px;
        background: rgba(30, 41, 59, 0.9); color: #fff; backdrop-filter: blur(4px);
    }

    .book-info { padding: 14px; flex-grow: 1; display: flex; flex-direction: column; }
    .book-title { font-weight: 700; color: #fff; font-size: 15px; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-author { color: #9ca3af; font-size: 13px; margin-bottom: 6px; }
    .book-desc { color: #8b95a5; font-size: 12.5px; line-height: 1.4; margin-bottom: 8px; }
    .book-time { color: #6b7280; font-size: 11.5px; margin-bottom: 4px; }
    .book-bottom-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .book-stars { font-size: 13px; white-space: nowrap; }

    /* ==== Arendaga olish tugmasi ==== */
    .book-action-row { display: flex; }
    .btn-borrow {
        display: flex; align-items: center; justify-content: center;
        width: 100%;
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff; font-weight: 700; font-size: 13px;
        padding: 9px 12px; border-radius: 10px; text-decoration: none;
        border: none;
    }
    .btn-borrow:hover { color: #fff; text-decoration: none; }
    .btn-borrow-state {
        display: flex; align-items: center; justify-content: center;
        width: 100%; font-weight: 700; font-size: 13px;
        padding: 9px 12px; border-radius: 10px;
    }
    .btn-borrow-active { background: rgba(246, 194, 62, 0.15); color: #f6c23e; border: 1px solid rgba(246, 194, 62, 0.35); }
    .btn-borrow-disabled { background: rgba(148, 163, 184, 0.12); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.25); }

    .empty-state { color: #9ca3af; }

    /* ==== Pastki chiroyli xush kelibsiz matni ==== */
    .library-footer {
        margin-top: 40px;
        padding: 28px 16px 8px;
        border-top: 1px solid rgba(255,255,255,0.06);
    }
    .footer-text {
        color: #cbd5e1;
        font-size: 15px;
        line-height: 1.8;
        max-width: 760px;
        margin: 0 auto 14px;
        font-weight: 500;
    }
    .footer-datetime {
        color: #6b7280;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.4px;
        margin-bottom: 0;
    }
    .footer-dot {
        margin: 0 8px;
        color: #4dabf7;
    }

    /* ============================================================
       MOBIL (telefon) uchun tuzatishlar — 767px va undan kichik
       ============================================================ */
    @media (max-width: 767px) {

        /* ---- Kitoblar ro'yxati sarlavha bloki ---- */
        .card-body > .d-flex.flex-column.flex-md-row {
            gap: 14px;
        }

        /* ---- Qidiruv formasi tugmalari ---- */
        form[method="GET"] .col-md-3.d-flex.gap-2 {
            margin-top: 10px;
        }
        form[method="GET"] .btn-anim {
            padding: 10px 12px;
            font-size: 13px;
        }

        /* ---- Book card ichidagi "Arendaga olish" / holat tugmalari ---- */
        .btn-borrow,
        .btn-borrow-state {
            padding: 11px 12px;
            font-size: 12.5px;
        }
        .btn-borrow i,
        .btn-borrow-state i {
            margin-right: 6px !important;
        }

        /* ---- O'quvchi badge tugmasi ichidagi bo'shliq ---- */
        .student-badge {
            padding: 10px 16px;
        }

        /* ---- Karusel: telefon uchun katta bitta karta, o'q tugmalari yashiriladi,
               qo'l bilan surish (swipe) ishlatiladi ---- */
        .carousel-wrapper { gap: 0; }
        .carousel-arrow { display: none !important; }

        /* ---- Kitob kartasi telefon uchun kattaroq va o'qishga qulay ---- */
        .book-cover { height: 260px; }
        .book-title { font-size: 18px; white-space: normal; }
        .book-author { font-size: 14.5px; }
        .book-desc { font-size: 14px; -webkit-line-clamp: 3; }
        .book-time { font-size: 12.5px; }
        .book-stars { font-size: 16px; }
        .book-info { padding: 16px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================================================
    // ==================  PASTKI JONLI SOAT (soniya bilan)  ==============
    // =====================================================================
    (function () {
        const dateEl = document.getElementById('footerDate');
        const timeEl = document.getElementById('footerTime');
        if (!timeEl) return;

        const oyNomlari = ['Yanvar','Fevral','Mart','Aprel','May','Iyun','Iyul','Avgust','Sentabr','Oktabr','Noyabr','Dekabr'];

        function tickFooterClock() {
            // Toshkent vaqti bo'yicha aniq sana/vaqt qismlarini olish
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Tashkent',
                year: 'numeric', month: '2-digit', day: '2-digit',
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
            }).formatToParts(new Date());

            const get = (type) => parts.find(p => p.type === type)?.value;
            const day = get('day'), month = parseInt(get('month'), 10), year = get('year');
            const h = get('hour'), m = get('minute'), s = get('second');

            if (dateEl) dateEl.textContent = `${day}-${oyNomlari[month - 1]}, ${year}-yil`;
            timeEl.textContent = `${h}:${m}:${s}`;
        }

        tickFooterClock();
        setInterval(tickFooterClock, 1000);
    })();

    // =====================================================================
    // ====================  CHEKSIZ (INFINITE) CAROUSEL  =================
    // =====================================================================
    // Desktopda 30 soniyada, telefonda (<=767px) 15 soniyada avtomatik almashadi.
    function getStepInterval() {
        return window.innerWidth <= 767 ? 15000 : 30000;
    }

    document.querySelectorAll('.carousel-wrapper').forEach(function (wrapper) {
        const viewport = wrapper.querySelector('.carousel-viewport');
        const track = wrapper.querySelector('.carousel-track');
        const prevBtn = wrapper.querySelector('.carousel-arrow-left');
        const nextBtn = wrapper.querySelector('.carousel-arrow-right');
        if (!track || !viewport) return;

        const gap = 16;
        const originalCards = Array.from(track.children);
        const cardCount = originalCards.length;
        if (cardCount === 0) return;

        const getVisibleCount = () => {
            const w = window.innerWidth;
            // Telefonda ekranga bitta katta karta sig'adi (qo'l bilan suriladi)
            if (w <= 767) return 1;
            if (w <= 991) return 3;
            return 4;
        };

        let shouldLoop = false;
        let cardWidth = 0;
        let currentIndex = 0;
        let isAnimating = false;
        let autoInterval = null;
        let resumeTimer = null;

        function applyCardWidths() {
            const visibleCount = getVisibleCount();
            const viewportWidth = viewport.clientWidth;
            if (viewportWidth <= 0) return 0;
            const width = Math.floor(
                (viewportWidth - ((visibleCount - 1) * gap)) / visibleCount
            );
            track.querySelectorAll('.carousel-card').forEach(card => {
                card.style.width = width + 'px';
            });
            return width;
        }

        function setupClones() {
            track.querySelectorAll('.carousel-card[data-clone="true"]').forEach(el => el.remove());
            if (!shouldLoop) return;

            const endFrag = document.createDocumentFragment();
            originalCards.forEach(card => {
                const clone = card.cloneNode(true);
                clone.setAttribute('data-clone', 'true');
                clone.setAttribute('aria-hidden', 'true');
                endFrag.appendChild(clone);
            });
            track.appendChild(endFrag);

            const startFrag = document.createDocumentFragment();
            originalCards.forEach(card => {
                const clone = card.cloneNode(true);
                clone.setAttribute('data-clone', 'true');
                clone.setAttribute('aria-hidden', 'true');
                startFrag.appendChild(clone);
            });
            track.insertBefore(startFrag, track.firstChild);
        }

        function setPositionInstant(index) {
            track.style.transition = 'none';
            track.style.transform = `translateX(-${index * cardWidth}px)`;
            track.offsetHeight;
        }

        function setPositionAnimated(index) {
            track.style.transition = 'transform 0.7s ease';
            track.style.transform = `translateX(-${index * cardWidth}px)`;
        }

        function reinit() {
            const width = applyCardWidths();
            if (width <= 0) return;

            const wasLooping = shouldLoop;
            shouldLoop = cardCount > getVisibleCount();

            setupClones();
            cardWidth = Math.floor(width) + gap;
            currentIndex = shouldLoop ? cardCount : 0;
            setPositionInstant(currentIndex);

            if (prevBtn) prevBtn.style.display = shouldLoop ? '' : 'none';
            if (nextBtn) nextBtn.style.display = shouldLoop ? '' : 'none';

            if (shouldLoop && !wasLooping) startAuto();
            if (!shouldLoop && wasLooping) stopAuto();
        }

        function moveForward() {
            if (!shouldLoop || isAnimating) return;
            isAnimating = true;
            currentIndex++;
            setPositionAnimated(currentIndex);
        }

        function moveBackward() {
            if (!shouldLoop || isAnimating) return;
            isAnimating = true;
            currentIndex--;
            setPositionAnimated(currentIndex);
        }

        track.addEventListener('transitionend', function (e) {
            if (e.target !== track) return;
            isAnimating = false;
            if (!shouldLoop) return;

            if (currentIndex >= cardCount * 2) {
                currentIndex -= cardCount;
                setPositionInstant(currentIndex);
            } else if (currentIndex < cardCount) {
                currentIndex += cardCount;
                setPositionInstant(currentIndex);
            }
        });

        function startAuto() {
            if (!shouldLoop) return;
            stopAuto();
            autoInterval = setInterval(moveForward, getStepInterval());
        }
        function stopAuto() {
            if (autoInterval) clearInterval(autoInterval);
            autoInterval = null;
        }
        function pauseAndResumeLater() {
            stopAuto();
            clearTimeout(resumeTimer);
            resumeTimer = setTimeout(startAuto, getStepInterval());
        }

        if (prevBtn) prevBtn.addEventListener('click', () => { moveBackward(); pauseAndResumeLater(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { moveForward(); pauseAndResumeLater(); });

        wrapper.addEventListener('mouseenter', stopAuto);
        wrapper.addEventListener('mouseleave', startAuto);

        // ---- Telefon uchun: barmoq bilan surish (touch swipe) ----
        let touchStartX = 0;
        let touchDeltaX = 0;
        let isTouching = false;

        viewport.addEventListener('touchstart', function (e) {
            isTouching = true;
            touchStartX = e.touches[0].clientX;
            touchDeltaX = 0;
            stopAuto();
        }, { passive: true });

        viewport.addEventListener('touchmove', function (e) {
            if (!isTouching) return;
            touchDeltaX = e.touches[0].clientX - touchStartX;
        }, { passive: true });

        viewport.addEventListener('touchend', function () {
            if (!isTouching) return;
            isTouching = false;
            if (Math.abs(touchDeltaX) > 40) {
                if (touchDeltaX < 0) {
                    moveForward();
                } else {
                    moveBackward();
                }
            }
            touchDeltaX = 0;
            pauseAndResumeLater();
        });

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(reinit, 200);
        });

        reinit();
    });

});
</script>
@endsection