@extends('layouts.app')

@section('content')
@php
    // Agar controller bu o'zgaruvchilarni yubormagan bo'lsa, shu yerning o'zida hisoblab olamiz
    $books = $books ?? \App\Kitob::where('turi', 'elektron')
        ->when(request('e_search'), function ($q, $search) {
            $q->where(function ($qq) use ($search) {
                $qq->where('nomi', 'like', "%{$search}%")
                   ->orWhere('muallif', 'like', "%{$search}%");
            });
        })
        ->when(request('e_sana'), function ($q, $sana) {
            $q->whereDate('created_at', $sana);
        })
        ->latest()
        ->paginate(50);

    $jamiKitoblar = $jamiKitoblar ?? \App\Kitob::where('turi', 'elektron')->count();
    $jamiMuallif = $jamiMuallif ?? \App\Kitob::where('turi', 'elektron')->distinct('muallif')->count('muallif');
    $ortachaReyting = $ortachaReyting ?? \App\Kitob::where('turi', 'elektron')->whereNotNull('reyting')->avg('reyting');
@endphp
<div class="container py-4">

    {{-- Statistika panellari --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Jami elektron kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $jamiKitoblar }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-laptop-code text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Turli mualliflar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $jamiMuallif }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="fas fa-user-edit text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">O'rtacha reyting</div>
                        <div class="h4 mb-0 font-weight-bold text-warning">{{ $ortachaReyting ? number_format($ortachaReyting, 1) : '—' }} <i class="fas fa-star small"></i></div>
                    </div>
                    <div class="rounded p-2 bg-soft-warning"><i class="fas fa-star text-warning fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Asosiy karta: qidiruv, ko'rinish almashtirish, ro'yxat --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h3 class="mb-1 font-weight-bold text-white">
                        <i class="fas fa-laptop text-primary mr-2 icon-pulse"></i> Elektron Kitoblar
                    </h3>
                    <p class="text-muted small mb-0">Cheksiz kirish mumkin bo'lgan raqamli kitoblar to'plami</p>
                </div>
                <div class="d-flex align-items-center toolbar-actions flex-wrap">
                    <div class="view-toggle">
                        <button type="button" class="view-btn active" id="gridViewBtn" title="Karta ko'rinishi"><i class="fas fa-th-large"></i></button>
                        <button type="button" class="view-btn" id="tableViewBtn" title="Jadval ko'rinishi"><i class="fas fa-list"></i></button>
                    </div>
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
                            <input type="text" name="e_search" value="{{ request('e_search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Kitob nomi yoki muallif bo'yicha qidirish...">
                        </div>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qo'yilgan sana</label>
                        <input type="date" name="e_sana" value="{{ request('e_sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-info btn-anim flex-grow-1"><i class="fas fa-filter mr-1"></i> Qidirish</button>
                        <a href="{{ url()->current() }}" class="btn btn-secondary btn-anim" title="Tozalash"><i class="fas fa-redo"></i></a>
                    </div>
                </div>
            </form>

            @if($books->isEmpty())
                <div class="empty-state text-center py-5">
                    <i class="fas fa-book-open fa-3x mb-3 text-muted"></i>
                    <h5 class="text-white">Hozircha bu bo'limda kitoblar mavjud emas</h5>
                    <p class="text-muted mb-3">Tez orada yangi elektron kitoblar qo'shiladi. Qayta urinib ko'ring.</p>
                </div>
            @else

                {{-- GRID (karusel) ko'rinishi — har bir qatorda 25 tagacha kitob, har biri alohida karusel --}}
                <div id="gridView">
                    @foreach($books->chunk(25) as $chunk)
                        <div class="carousel-wrapper mb-4">
                            <button type="button" class="carousel-arrow carousel-arrow-left"><i class="fas fa-chevron-left"></i></button>
                            <div class="carousel-viewport">
                                <div class="carousel-track">
                                    @foreach($chunk as $book)
                                        @php $r = round($book->reyting ?? 0); @endphp
                                        <div class="carousel-card">
                                            <div class="book-card">
                                                <div class="book-cover">
                                                    @if($book->rasm)
                                                        <img src="{{ asset('storage/' . $book->rasm) }}" alt="{{ $book->nomi }}">
                                                    @else
                                                        <div class="book-cover-placeholder"><i class="fas fa-book fa-2x"></i></div>
                                                    @endif
                                                    <span class="badge-status"><i class="fas fa-bolt mr-1"></i> Elektron kitob</span>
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
                                                        @if($book->fayl)
                                                            <a href="{{ asset('storage/' . $book->fayl) }}" target="_blank" class="btn-read-pill">
                                                                <i class="fas fa-book-open mr-1"></i> O'qish
                                                            </a>
                                                        @else
                                                            <button type="button" class="btn-read-pill disabled" disabled title="Kitob fayli yuklanmagan">
                                                                <i class="fas fa-lock mr-1"></i> Yo'q
                                                            </button>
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
                </div>

                {{-- JADVAL ko'rinishi --}}
                <div id="tableView" class="table-responsive" style="display:none;">
                    <table class="table table-dark table-hover table-bordered align-middle mb-2">
                        <thead>
                            <tr class="text-muted small text-uppercase" style="background-color: rgba(0,0,0,0.1);">
                                <th style="width: 60px;" class="text-center">ID</th>
                                <th style="width: 70px;">Kitob rasmi</th>
                                <th style="min-width: 160px;">Kitob nomi</th>
                                <th style="min-width: 130px;">Muallif</th>
                                <th class="text-center" style="width: 130px;">Reyting</th>
                                <th style="min-width: 200px;">Izoh / Tavsif</th>
                                <th class="text-center" style="width: 130px;">Qo'yilgan vaqt</th>
                                <th class="text-center" style="width: 100px;">Holat</th>
                                <th class="text-center" style="width: 120px;">Amallar</th>
                            </tr>
                        </thead>
                        <tbody id="booksTableBody">
                            @foreach($books as $index => $book)
                                @php $r = round($book->reyting ?? 0); @endphp
                                <tr class="table-data-row" data-row-index="{{ $index }}">
                                    <td class="text-muted font-weight-bold text-center">#{{ $book->id }}</td>
                                    <td>
                                        <div class="table-thumb">
                                            @if($book->rasm)
                                                <img src="{{ asset('storage/' . $book->rasm) }}" alt="">
                                            @else
                                                <i class="fas fa-book text-muted"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-white font-weight-bold">{{ $book->nomi }}</td>
                                    <td class="text-muted">{{ $book->muallif }}</td>
                                    <td class="text-center">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-star small {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                                        @endfor
                                    </td>
                                    <td class="small text-muted" title="{{ $book->izoh }}">{{ $book->izoh ? \Illuminate\Support\Str::limit($book->izoh, 60) : "Izoh yo'q" }}</td>
                                    <td class="text-center small text-muted">
                                        <i class="far fa-clock mr-1"></i> {{ $book->created_at->timezone('Asia/Tashkent')->format('d.m.Y') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-info"><i class="fas fa-bolt mr-1"></i> Elektron</span>
                                    </td>
                                    <td class="text-center">
                                        @if($book->fayl)
                                            <a href="{{ asset('storage/' . $book->fayl) }}" target="_blank" class="btn btn-sm btn-primary btn-anim btn-read">
                                                <i class="fas fa-book-open mr-1"></i> O'qish
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-secondary" disabled title="Kitob fayli yuklanmagan">
                                                <i class="fas fa-lock mr-1"></i> Yo'q
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="table-footer-bar mt-2" id="tableFooterBar" data-total="{{ $books->count() }}">
                        <div class="table-footer-info">
                            Ko'rsatilmoqda <b id="tableRangeText">1-{{ min(5, $books->count()) }}</b> tadan <b>{{ $books->count() }}</b> qator bor
                        </div>
                        @if($books->count() > 5)
                            <nav aria-label="Jadval sahifalari">
                                <ul class="pagination pagination-sm mb-0" id="tablePagination"></ul>
                            </nav>
                        @endif
                    </div>
                </div>
            @endif

            <div class="mt-4">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }
    .bg-soft-warning { background-color: rgba(246, 194, 62, 0.15) !important; }

    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .stat-card { transition: transform 0.25s ease, box-shadow 0.25s ease; animation: fadeSlideUp 0.4s ease-out both; }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important; }

    .toolbar-actions { gap: 14px; }

    /* ==== Tugmalar ==== */
    .btn-anim { position: relative; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease; }
    .btn-anim:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); filter: brightness(1.08); }
    .btn-anim:active { transform: translateY(0px) scale(0.97); }
    .btn-read { background-image: linear-gradient(135deg, #4e73df, #375ac4); border: none; }

    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.15); } }
    .icon-pulse { display: inline-block; animation: pulse 2.5s ease-in-out infinite; }

    /* ==== Inputlar ==== */
    .input-anim { transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.15s ease; }
    .input-anim:focus { border-color: #4dabf7 !important; box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25) !important; }
    .input-anim:hover:not(:focus) { border-color: #6c8fff !important; }

    /* ==== Ko'rinish almashtirish tugmalari ==== */
    .view-toggle { display: flex; background: #1e293b; border-radius: 10px; padding: 4px; gap: 4px; }
    .view-btn { background: transparent; border: none; color: #6b7280; width: 38px; height: 34px; border-radius: 8px; cursor: pointer; transition: all 0.2s ease; }
    .view-btn:hover { color: #cbd5e1; }
    .view-btn.active { background-image: linear-gradient(135deg, #4e73df, #375ac4); color: #fff; box-shadow: 0 2px 8px rgba(78, 115, 223, 0.4); }

    /* ==== Karusel ==== */
    .carousel-wrapper { display: flex; align-items: center; gap: 10px; }
    .carousel-viewport { flex: 1; overflow: hidden; touch-action: pan-y; }
    .carousel-track { display: flex; gap: 16px; will-change: transform; }
    .carousel-card { flex: 0 0 auto; width: 210px; }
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
        background: rgba(78, 115, 223, 0.85); color: #fff; backdrop-filter: blur(4px);
    }
    .book-info { padding: 14px; flex-grow: 1; display: flex; flex-direction: column; }
    .book-title { font-weight: 700; color: #fff; font-size: 15px; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-author { color: #9ca3af; font-size: 13px; margin-bottom: 6px; }
    .book-desc { color: #8b95a5; font-size: 12.5px; line-height: 1.4; margin-bottom: 8px; }
    .book-time { color: #6b7280; font-size: 11.5px; margin-bottom: 4px; }
    .book-bottom-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .book-stars { font-size: 13px; white-space: nowrap; }
    .btn-read-pill {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff; font-size: 12.5px; font-weight: 600; padding: 6px 14px; border-radius: 20px;
        border: none; text-decoration: none; white-space: nowrap; transition: all 0.2s ease;
        box-shadow: 0 3px 10px rgba(78, 115, 223, 0.3);
    }
    .btn-read-pill:hover { transform: translateY(-2px); filter: brightness(1.1); color: #fff; box-shadow: 0 6px 16px rgba(78, 115, 223, 0.45); }
    .btn-read-pill.disabled { background-image: none; background: #374151; color: #9ca3af; cursor: not-allowed; box-shadow: none; }

    /* ==== Jadval ==== */
    .table-thumb { width: 40px; height: 40px; border-radius: 8px; overflow: hidden; background: #263548; display: flex; align-items: center; justify-content: center; }
    .table-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .table-dark.table-bordered th, .table-dark.table-bordered td { border-color: rgba(255, 255, 255, 0.08) !important; }
    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; }
    .row-hidden { display: none; }

    .table-footer-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 10px 4px 4px;
    }
    .table-footer-info { color: #9ca3af; font-size: 13px; }
    .table-footer-info b { color: #e2e8f0; }
    #tablePagination .page-link {
        background: #1e293b; color: #cbd5e1; border: none; margin: 0 3px;
        border-radius: 8px !important; transition: all 0.2s ease; cursor: pointer;
    }
    #tablePagination .page-link:hover { background: #4dabf7; color: #fff; }
    #tablePagination .page-item.active .page-link {
        background-image: linear-gradient(135deg, #4e73df, #375ac4); color: #fff; font-weight: bold;
    }
    #tablePagination .page-item.disabled .page-link { background: #16202c; color: #4b5563; pointer-events: none; }

    .empty-state { color: #9ca3af; }

    /* =====================================================================
       ===================  MOBIL (RESPONSIVE) TUZATISHLAR  ================
       ===================================================================== */

    /* ---- Planshet (<= 991px) ---- */
    @media (max-width: 991px) {
        .container.py-4 { padding-left: 12px; padding-right: 12px; }
        .card-body.p-4 { padding: 1.15rem !important; }
        .book-cover { height: 150px; }
    }

    /* ---- Telefon (<= 767px) ---- */
    @media (max-width: 767px) {
        .container.py-4 { padding-left: 10px; padding-right: 10px; }
        .card-body.p-4 { padding: 1rem !important; }

        .stat-card { padding: 0.85rem !important; }
        .stat-card .h4 { font-size: 1.25rem; }

        h3.font-weight-bold { font-size: 1.25rem; }

        .toolbar-actions {
            width: 100%;
            justify-content: flex-start;
        }
        .toolbar-actions .view-toggle { align-self: flex-start; }

        form[method="GET"] .col-md-3.d-flex { margin-top: 4px; }

        /* Karusel: telefonda 1 ta karta TO'LIQ eniga chiqadi, o'q tugmalari yashiriladi */
        .carousel-arrow { display: none !important; }
        .carousel-wrapper { gap: 0; }
        .carousel-viewport { width: 100%; }
        .carousel-track { width: 100%; }
        .carousel-card {
            width: 100% !important;
            flex: 0 0 100% !important;
            max-width: 100% !important;
        }
        .book-cover { height: 210px; }
        .book-title { font-size: 15px; }
        .book-author { font-size: 13px; }

        /* ==== Jadval — telefonda gorizontal skrollsiz, karta ko'rinishida to'liq ko'rsatiladi ==== */
        #tableView { overflow: visible; }
        #tableView table {
            display: block;
            border: none;
            background: transparent;
            width: 100%;
            border-collapse: collapse;
        }
        #tableView thead { display: none; }
        #tableView tbody { display: block; }
        #tableView tr.table-data-row {
            display: grid;
            grid-template-columns: 72px 1fr;
            grid-template-areas:
                "thumb idrow"
                "thumb title"
                "thumb author"
                "rating rating"
                "desc desc"
                "time status"
                "actions actions";
            gap: 5px 12px;
            background: #1e293b;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            border: 1px solid rgba(255,255,255,0.06);
        }
        #tableView td {
            display: block;
            border: none !important;
            padding: 0 !important;
            text-align: left !important;
            white-space: normal;
        }
        #tableView td:nth-child(1) { grid-area: idrow; color: #6b7280; font-size: 11px; align-self: start; }
        #tableView td:nth-child(2) { grid-area: thumb; display: flex; align-items: flex-start; justify-content: center; }
        #tableView td:nth-child(2) .table-thumb { width: 62px; height: 62px; }
        #tableView td:nth-child(3) { grid-area: title; font-size: 14.5px; }
        #tableView td:nth-child(4) { grid-area: author; font-size: 12.5px; }
        #tableView td:nth-child(5) { grid-area: rating; margin-top: 4px; }
        #tableView td:nth-child(6) { grid-area: desc; font-size: 12px; margin-top: 4px; }
        #tableView td:nth-child(7) { grid-area: time; font-size: 11.5px; }
        #tableView td:nth-child(8) { grid-area: status; text-align: right !important; }
        #tableView td:nth-child(9) { grid-area: actions; margin-top: 8px; }
        #tableView td:nth-child(9) a,
        #tableView td:nth-child(9) button {
            width: 100%;
            display: flex;
            justify-content: center;
        }
        .table-footer-bar { flex-direction: column; align-items: flex-start; }
    }

    /* ---- Kichik telefon (<= 480px) ---- */
    @media (max-width: 480px) {
        .stat-card .h4 { font-size: 1.1rem; }
        .stat-card .small { font-size: 11.5px; }
        h3.font-weight-bold { font-size: 1.1rem; }
        p.text-muted.small { font-size: 12px; }

        .book-cover { height: 160px; }
        .book-info { padding: 10px; }
        .book-title { font-size: 13.5px; }
        .book-desc { display: none; }

        .btn-read-pill { padding: 5px 10px; font-size: 11.5px; }
        .badge-status { font-size: 10px; padding: 3px 8px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ---- Grid / Jadval ko'rinishini almashtirish (tanlov saqlanadi) ----
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');
    const VIEW_STORAGE_KEY = 'elektronKitoblarKorinishiStudent';

    function activateGridView() {
        if (gridBtn) gridBtn.classList.add('active');
        if (tableBtn) tableBtn.classList.remove('active');
        if (gridView) gridView.style.display = 'block';
        if (tableView) tableView.style.display = 'none';
        localStorage.setItem(VIEW_STORAGE_KEY, 'grid');
    }
    function activateTableView() {
        if (tableBtn) tableBtn.classList.add('active');
        if (gridBtn) gridBtn.classList.remove('active');
        if (tableView) tableView.style.display = 'block';
        if (gridView) gridView.style.display = 'none';
        localStorage.setItem(VIEW_STORAGE_KEY, 'table');
    }
    if (gridBtn) gridBtn.addEventListener('click', activateGridView);
    if (tableBtn) tableBtn.addEventListener('click', activateTableView);
    if (localStorage.getItem(VIEW_STORAGE_KEY) === 'table') activateTableView();

    // ---- Jadval sahifalash (har sahifada 5 qator) ----
    const tableRows = Array.from(document.querySelectorAll('#booksTableBody .table-data-row'));
    const tablePagination = document.getElementById('tablePagination');
    const tableRangeText = document.getElementById('tableRangeText');
    const ROWS_PER_PAGE = 5;
    const totalRows = tableRows.length;
    const totalPages = Math.max(1, Math.ceil(totalRows / ROWS_PER_PAGE));
    let currentTablePage = 1;

    function renderTablePage(page) {
        currentTablePage = Math.min(Math.max(1, page), totalPages);
        const startIdx = (currentTablePage - 1) * ROWS_PER_PAGE;
        const endIdx = startIdx + ROWS_PER_PAGE;
        tableRows.forEach((row, idx) => {
            row.classList.toggle('row-hidden', !(idx >= startIdx && idx < endIdx));
        });
        if (tableRangeText) {
            const shownFrom = totalRows === 0 ? 0 : startIdx + 1;
            const shownTo = Math.min(endIdx, totalRows);
            tableRangeText.textContent = shownFrom + '-' + shownTo;
        }
        renderPaginationButtons();
    }

    function renderPaginationButtons() {
        if (!tablePagination) return;
        tablePagination.innerHTML = '';

        const prevLi = document.createElement('li');
        prevLi.className = 'page-item' + (currentTablePage === 1 ? ' disabled' : '');
        prevLi.innerHTML = '<span class="page-link">Orqaga</span>';
        prevLi.addEventListener('click', () => renderTablePage(currentTablePage - 1));
        tablePagination.appendChild(prevLi);

        let start = Math.max(1, currentTablePage - 2);
        let end = Math.min(totalPages, start + 4);
        if (end - start < 4) start = Math.max(1, end - 4);

        for (let p = start; p <= end; p++) {
            const li = document.createElement('li');
            li.className = 'page-item' + (p === currentTablePage ? ' active' : '');
            li.innerHTML = '<span class="page-link">' + p + '</span>';
            li.addEventListener('click', () => renderTablePage(p));
            tablePagination.appendChild(li);
        }

        const nextLi = document.createElement('li');
        nextLi.className = 'page-item' + (currentTablePage === totalPages ? ' disabled' : '');
        nextLi.innerHTML = '<span class="page-link">Oldinga</span>';
        nextLi.addEventListener('click', () => renderTablePage(currentTablePage + 1));
        tablePagination.appendChild(nextLi);
    }

    if (totalRows > 0) renderTablePage(1);

    // ---- Karusel (har bir qator mustaqil) ----
    // Auto-slide oralig'i: telefonda 15 soniya, kattaroq ekranlarda 30 soniya
    const getStepInterval = () => (window.innerWidth <= 767 ? 15000 : 30000);

    document.querySelectorAll('.carousel-wrapper').forEach(function (wrapper) {
        const track = wrapper.querySelector('.carousel-track');
        const prevBtn = wrapper.querySelector('.carousel-arrow-left');
        const nextBtn = wrapper.querySelector('.carousel-arrow-right');
        if (!track) return;

        const originalCards = Array.from(track.children);
        const gap = 16;

        function getVisibleCount() {
            const w = window.innerWidth;
            if (w <= 767) return 1;   // Telefon — 1 ta karta to'liq eniga
            if (w <= 991) return 2;   // Planshet
            return 4;                 // Desktop
        }

        function applyCardWidths() {
            const viewport = wrapper.querySelector('.carousel-viewport');
            const visibleCount = getVisibleCount();

            // Mobilda (1 ta karta) — CSS o'zi "width:100% !important" bilan boshqaradi.
            // JS bu holatda inline width bermaydi, aks holda sahifa hali to'liq
            // yuklanmagan paytda hisoblangan noto'g'ri (juda kichik) qiymat
            // kartalarni ingichka chiziqqa aylantirib qo'yishi mumkin edi.
            if (visibleCount === 1) {
                track.querySelectorAll('.carousel-card').forEach(card => { card.style.width = ''; });
                return (viewport.clientWidth || wrapper.offsetWidth || window.innerWidth);
            }

            const viewportWidth = viewport.clientWidth;
            const width = (viewportWidth - (visibleCount - 1) * gap) / visibleCount;
            track.querySelectorAll('.carousel-card').forEach(card => { card.style.width = width + 'px'; });
            return width;
        }

        const cardCount = originalCards.length;
        let cardFullWidth = applyCardWidths() + gap;
        const visibleEstimate = Math.max(1, Math.floor(wrapper.querySelector('.carousel-viewport').offsetWidth / cardFullWidth));
        const shouldLoop = cardCount > visibleEstimate;

        if (shouldLoop) {
            originalCards.forEach(card => {
                const clone = card.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                track.appendChild(clone);
            });
            applyCardWidths();
        }

        function recalcCardWidth() {
            cardFullWidth = applyCardWidths() + gap;
            const resetPoint = cardFullWidth * cardCount;
            track.style.transition = 'none';
            track.style.transform = `translateX(-${resetPoint}px)`;
            position = resetPoint;
        }

        let position = cardFullWidth * cardCount;
        track.style.transition = 'none';
        track.style.transform = `translateX(-${position}px)`;

        let autoInterval = null;
        let resumeTimer = null;

        function moveForward() {
            position += cardFullWidth;
            track.style.transition = 'transform 0.7s ease';
            track.style.transform = `translateX(-${position}px)`;
        }

        function moveBackward() {
            position -= cardFullWidth;
            track.style.transition = 'transform 0.7s ease';
            track.style.transform = `translateX(-${position}px)`;
            if (position <= 0) {
                setTimeout(() => {
                    track.style.transition = 'none';
                    position += cardFullWidth * cardCount;
                    track.style.transform = `translateX(-${position}px)`;
                }, 720);
            }
        }

        function startAuto() {
            if (!shouldLoop) return;
            stopAuto();
            autoInterval = setInterval(moveBackward, getStepInterval());
        }
        function stopAuto() { if (autoInterval) clearInterval(autoInterval); }
        function pauseAndResumeLater() {
            stopAuto();
            clearTimeout(resumeTimer);
            resumeTimer = setTimeout(startAuto, getStepInterval());
        }

        if (prevBtn) prevBtn.addEventListener('click', () => { moveBackward(); pauseAndResumeLater(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { moveForward(); pauseAndResumeLater(); });

        // ---- Barmoq bilan suring (touch swipe) — telefon uchun, o'q tugmalari yo'q bo'lganda ham ishlaydi ----
        const viewportEl = wrapper.querySelector('.carousel-viewport');
        let touchStartX = 0;
        let touchCurrentX = 0;
        let isTouching = false;

        if (viewportEl) {
            viewportEl.addEventListener('touchstart', function (e) {
                if (!shouldLoop) return;
                isTouching = true;
                touchStartX = e.touches[0].clientX;
                touchCurrentX = touchStartX;
                stopAuto();
            }, { passive: true });

            viewportEl.addEventListener('touchmove', function (e) {
                if (!isTouching) return;
                touchCurrentX = e.touches[0].clientX;
            }, { passive: true });

            viewportEl.addEventListener('touchend', function () {
                if (!isTouching) return;
                isTouching = false;
                const diff = touchCurrentX - touchStartX;
                const SWIPE_THRESHOLD = 40;
                if (diff <= -SWIPE_THRESHOLD) {
                    moveForward();
                } else if (diff >= SWIPE_THRESHOLD) {
                    moveBackward();
                }
                pauseAndResumeLater();
            });
        }

        wrapper.addEventListener('mouseenter', stopAuto);
        wrapper.addEventListener('mouseleave', startAuto);

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                recalcCardWidth();
                // Ekran o'lchami o'zgarganda (masalan, aylantirilganda) tezlikni ham yangilaymiz
                stopAuto();
                startAuto();
            }, 200);
        });

        startAuto();
    });
});
</script>
@endsection