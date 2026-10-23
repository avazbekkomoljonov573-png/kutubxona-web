@extends('layouts.app')

@section('content')
<div class="container py-4">

    @php
     $books = \App\Kitob::where('sotuvda', false)
    ->whereIn('turi', ['darslik', 'badiiy'])
    ->when(request('a_search'), function ($q, $search) {
        $q->where(function ($qq) use ($search) {
            $qq->where('nomi', 'like', "%{$search}%")
               ->orWhere('muallif', 'like', "%{$search}%");
        });
    })
    ->when(request('a_reyting'), function ($q, $reyting) {
        $q->where('reyting', '>=', $reyting);
    })
    ->latest('berilgan_sana')
    ->paginate(50);

        $jamiArinda  = \App\Kitob::where('sotuvda', false)->whereIn('turi', ['darslik', 'badiiy'])->count();
        $jamiMavjud  = \App\Kitob::where('sotuvda', false)->whereIn('turi', ['darslik', 'badiiy'])->sum('bosh_nusxa');
        $jamiMuallif = \App\Kitob::where('sotuvda', false)->whereIn('turi', ['darslik', 'badiiy'])->distinct('muallif')->count('muallif');

        $userBorrowedBookIds = \App\KitobArinda::where('user_id', auth()->id())
            ->whereNull('qaytarilgan_sana')
            ->pluck('kitob_id')
            ->toArray();
    @endphp

    {{-- Sahifa sarlavhasi + o'quvchi sifatida kirganligi haqida badge --}}
    <div class="page-header mb-4">
        <div class="page-header-caption">
            <h4 class="mb-1 text-white font-weight-bold"><i class="fas fa-hand-holding text-primary mr-2"></i> Arindagi kitoblar</h4>
            <p class="text-muted mb-0">Darslik va badiiy kitoblarni shu yerdan arindaga oling</p>
        </div>

        <div class="student-badge">
            <div class="student-badge-avatar"><i class="fas fa-user-graduate"></i></div>
            <div class="student-badge-info">
                <span class="student-badge-role">O'quvchi</span>
                <span class="student-badge-name">{{ Auth::user()->name ?? 'Mehmon' }}</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="success-banner mb-4">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Statistika panellari (o'quvchi uchun moslashtirilgan) --}}
    <div class="row mb-4">
        <div class="col-12 col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Arindagi kitob turlari</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $jamiArinda }}</div>
                        <p class="small text-muted mb-0 mt-1">Darslik va badiiy kitoblar</p>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-hand-holding text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Mavjud nusxalar</div>
                        <div class="h4 mb-0 font-weight-bold text-success">{{ $jamiMavjud }}</div>
                        <p class="small text-muted mb-0 mt-1">Hozir arindaga olish mumkin bo'lgan nusxalar</p>
                    </div>
                    <div class="rounded p-2 bg-soft-success"><i class="fas fa-boxes text-success fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Turli mualliflar</div>
                        <div class="h4 mb-0 font-weight-bold text-info">{{ $jamiMuallif }}</div>
                        <p class="small text-muted mb-0 mt-1">Kutubxonadagi mualliflar soni</p>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="fas fa-user-edit text-info fa-lg"></i></div>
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
                        <i class="fas fa-hand-holding text-primary mr-2 icon-pulse"></i> Arenda Kitoblar
                    </h3>
                    <p class="text-muted small mb-0">Arindaga olish uchun kitob tanlang</p>
                </div>
                <div class="d-flex align-items-center toolbar-actions flex-wrap">
                    <div class="view-toggle">
                        <button type="button" class="view-btn active" id="gridViewBtn" title="Karta ko'rinishi"><i class="fas fa-th-large"></i></button>
                        <button type="button" class="view-btn" id="tableViewBtn" title="Jadval ko'rinishi"><i class="fas fa-list"></i></button>
                    </div>
                </div>
            </div>

            {{-- Qidiruv --}}
          <form method="GET" class="mb-4 p-3 rounded shadow-sm search-filter-form" style="background: #1e293b;">
    <div class="row align-items-end">
        <div class="col-12 col-md-5 mb-2 mb-md-0">
            <label class="text-muted small text-uppercase font-weight-bold">Qidiruv</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-search"></i></span>
                </div>
                <input type="text" name="a_search" value="{{ request('a_search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Nomi yoki muallif...">
            </div>
        </div>
        <div class="col-12 col-md-3 mb-2 mb-md-0">
            <label class="text-muted small text-uppercase font-weight-bold">Reyting</label>
            <select name="a_reyting" class="form-control bg-dark text-white border-secondary input-anim">
                <option value="">Barchasi</option>
                <option value="5" {{ request('a_reyting') == '5' ? 'selected' : '' }}>★★★★★ (5)</option>
                <option value="4" {{ request('a_reyting') == '4' ? 'selected' : '' }}>★★★★☆ va yuqori (4+)</option>
                <option value="3" {{ request('a_reyting') == '3' ? 'selected' : '' }}>★★★☆☆ va yuqori (3+)</option>
                <option value="2" {{ request('a_reyting') == '2' ? 'selected' : '' }}>★★☆☆☆ va yuqori (2+)</option>
                <option value="1" {{ request('a_reyting') == '1' ? 'selected' : '' }}>★☆☆☆☆ va yuqori (1+)</option>
            </select>
        </div>
        <div class="col-12 col-md-4 d-flex gap-2 search-form-actions">
            <button type="submit" class="btn btn-info btn-anim flex-grow-1"><i class="fas fa-filter mr-1"></i> Qidirish</button>
            <a href="{{ url()->current() }}" class="btn btn-secondary btn-anim ml-2 search-clear-btn" title="Tozalash"><i class="fas fa-redo"></i></a>
        </div>
    </div>
</form>
            @if($books->isEmpty())
                <div class="empty-state text-center py-5">
                    <i class="fas fa-hand-holding fa-3x mb-3 text-muted"></i>
                    <h5 class="text-white">Hozircha arindagi kitoblar mavjud emas</h5>
                    <p class="text-muted mb-0">Tez orada yangi kitoblar qo'shiladi, qaytadan tekshirib turing.</p>
                </div>
            @else

                {{-- GRID (karusel) ko'rinishi --}}
                <div id="gridView">
                    @foreach($books->chunk(25) as $chunk)
                        <div class="carousel-wrapper mb-4">
                            <button type="button" class="carousel-arrow carousel-arrow-left"><i class="fas fa-chevron-left"></i></button>
                            <div class="carousel-viewport">
                                <div class="carousel-track">
                                    @foreach($chunk as $book)
                                        @php
                                            $r = round($book->reyting ?? 0);
                                            $mavjud = $book->bosh_nusxa > 0;
                                            $olinganMi = in_array($book->id, $userBorrowedBookIds);
                                        @endphp
                                        <div class="carousel-card">
                                            <div class="book-card">
                                                <div class="book-cover">
                                                    @if($book->rasm)
                                                        <img src="{{ asset('storage/' . $book->rasm) }}" alt="{{ $book->nomi }}">
                                                    @else
                                                        <div class="book-cover-placeholder"><i class="fas fa-book fa-2x"></i></div>
                                                    @endif
                                                    <span class="badge-status {{ $mavjud ? 'badge-status-available' : 'badge-status-unavailable' }}">
                                                        <i class="fas {{ $mavjud ? 'fa-hand-holding' : 'fa-clock' }} mr-1"></i> {{ $mavjud ? 'Arinda' : 'Band' }}
                                                    </span>
                                                </div>
                                                <div class="book-info">
                                                    <div class="book-title" title="{{ $book->nomi }}">{{ $book->nomi }}</div>
                                                    <div class="book-author"><i class="fas fa-user-edit mr-1"></i> {{ $book->muallif }}</div>
                                                    @if($book->izoh)
                                                        <div class="book-desc">{{ \Illuminate\Support\Str::limit($book->izoh, 80) }}</div>
                                                    @endif
                                                    <div class="book-bottom-row mt-auto pt-2">
                                                        <div class="book-stars">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <i class="fa-star {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                                                            @endfor
                                                        </div>
                                                        <span class="badge badge-pill {{ $mavjud ? 'badge-primary' : 'badge-danger' }} px-3 py-1">{{ $book->bosh_nusxa }}/{{ $book->umumiy_nusxa }} nusxa</span>
                                                    </div>
                                                    <div class="mt-2">
                                                        @if($olinganMi)
                                                            <button type="button" class="btn-read-pill disabled w-100 text-center" disabled
                                                                    title="Siz ushbu kitobni allaqachon arindaga olgansiz.">
                                                                <i class="fas fa-check-circle mr-1"></i> Siz bu kitobni arindaga olgansiz
                                                            </button>
                                                        @elseif($mavjud)
                                                            <a href="{{ route('books.borrow.confirm', $book->id) }}" class="btn-read-pill w-100 text-center">
                                                                <i class="fas fa-hand-holding mr-1"></i> Arindaga olish
                                                            </a>
                                                        @else
                                                            <button type="button" class="btn-read-pill disabled w-100 text-center" disabled
                                                                    title="Hozirda boshqa foydalanuvchi(lar) ushbu kitobni arindada ushlab turibdi.">
                                                                <i class="fas fa-clock mr-1"></i> Hozirda band — kutib turing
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
                                <th style="width: 70px;">Rasmi</th>
                                <th style="min-width: 160px;">Kitob nomi</th>
                                <th style="min-width: 130px;">Muallif</th>
                                <th class="text-center" style="width: 110px;">Nusxalar</th>
                                <th class="text-center" style="width: 130px;">Reyting</th>
                                <th style="min-width: 180px;">Izoh</th>
                                <th class="text-center" style="width: 110px;">Holat</th>
                                <th class="text-center" style="width: 190px;">Amallar</th>
                            </tr>
                        </thead>
                        <tbody id="booksTableBody">
                            @foreach($books as $index => $book)
                                @php
                                    $r = round($book->reyting ?? 0);
                                    $mavjud = $book->bosh_nusxa > 0;
                                    $olinganMi = in_array($book->id, $userBorrowedBookIds);
                                @endphp
                                <tr class="table-data-row" data-row-index="{{ $index }}">
                                    <td class="text-muted font-weight-bold text-center" data-label="ID">#{{ $book->id }}</td>
                                    <td data-label="Rasmi">
                                        <div class="table-thumb">
                                            @if($book->rasm)
                                                <img src="{{ asset('storage/' . $book->rasm) }}" alt="">
                                            @else
                                                <i class="fas fa-book text-muted"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-white font-weight-bold" data-label="Kitob nomi">{{ $book->nomi }}</td>
                                    <td class="text-muted" data-label="Muallif">{{ $book->muallif }}</td>
                                    <td class="text-center font-weight-bold {{ $mavjud ? 'text-light' : 'text-danger' }}" data-label="Nusxalar">{{ $book->bosh_nusxa }}/{{ $book->umumiy_nusxa }}</td>
                                    <td class="text-center" data-label="Reyting">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-star small {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                                        @endfor
                                    </td>
                                    <td class="small text-muted" data-label="Izoh" title="{{ $book->izoh }}">{{ $book->izoh ? \Illuminate\Support\Str::limit($book->izoh, 60) : 'Izoh yo‘q' }}</td>
                                    <td class="text-center" data-label="Holat">
                                        <span class="badge {{ $mavjud ? 'badge-primary' : 'badge-secondary' }}">
                                            <i class="fas {{ $mavjud ? 'fa-hand-holding' : 'fa-clock' }} mr-1"></i> {{ $mavjud ? 'Arinda' : 'Band' }}
                                        </span>
                                    </td>
                                    <td class="text-center" data-label="Amallar">
                                        @if($olinganMi)
                                            <button type="button" class="btn btn-sm btn-secondary w-100" disabled
                                                    title="Siz ushbu kitobni allaqachon arindaga olgansiz.">
                                                <i class="fas fa-check-circle mr-1"></i> Olingan
                                            </button>
                                        @elseif($mavjud)
                                            <a href="{{ route('books.borrow.confirm', $book->id) }}" class="btn btn-sm btn-primary btn-anim w-100">
                                                <i class="fas fa-hand-holding mr-1"></i> Arindaga olish
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-secondary w-100" disabled
                                                    title="Hozirda boshqa foydalanuvchi(lar) ushbu kitobni arindada ushlab turibdi.">
                                                <i class="fas fa-clock mr-1"></i> Hozirda band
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
                {{ $books->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }
    .bg-soft-success { background-color: rgba(28, 200, 138, 0.15) !important; }

    /* ==== Sahifa sarlavhasi + o'quvchi badge ==== */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        background: linear-gradient(135deg, #111827, #1a2436);
        border-radius: 18px;
        padding: 18px 22px;
        border: 1px solid rgba(255,255,255,0.06);
        flex-wrap: wrap;
    }
    .page-header-caption h4 { font-size: 20px; }

    .success-banner {
        display: flex;
        align-items: center;
        background: rgba(28, 200, 138, 0.12);
        border: 1px solid rgba(28, 200, 138, 0.35);
        color: #d1fae5;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 600;
    }
    .success-banner i { color: #1cc88a; font-size: 18px; }

    .student-badge {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(28, 200, 138, 0.1);
        border: 1px solid rgba(28, 200, 138, 0.3);
        border-radius: 14px;
        padding: 8px 16px;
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

    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .stat-card { transition: transform 0.25s ease, box-shadow 0.25s ease; animation: fadeSlideUp 0.4s ease-out both; }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important; }

    .toolbar-actions { gap: 14px; }

    /* ==== Tugmalar ==== */
    .btn-anim { position: relative; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease; }
    .btn-anim:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); filter: brightness(1.08); }
    .btn-anim:active { transform: translateY(0px) scale(0.97); }
    .icon-pulse { display: inline-block; animation: pulse 2.5s ease-in-out infinite; }
    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.15); } }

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
    .carousel-viewport { flex: 1; overflow: hidden; }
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
        color: #fff; backdrop-filter: blur(4px);
    }
    .badge-status-available { background: rgba(78, 115, 223, 0.85); }
    .badge-status-unavailable { background: rgba(220, 53, 69, 0.85); }
    .book-info { padding: 14px; flex-grow: 1; display: flex; flex-direction: column; }
    .book-title { font-weight: 700; color: #fff; font-size: 15px; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-author { color: #9ca3af; font-size: 13px; margin-bottom: 6px; }
    .book-desc { color: #8b95a5; font-size: 12.5px; line-height: 1.4; margin-bottom: 8px; }
    .book-bottom-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .book-stars { font-size: 13px; white-space: nowrap; }
    .btn-read-pill {
        display: inline-block;
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff; font-size: 12.5px; font-weight: 600; padding: 6px 14px; border-radius: 20px;
        border: none; text-decoration: none; white-space: nowrap; transition: all 0.2s ease;
        box-shadow: 0 3px 10px rgba(78, 115, 223, 0.3); cursor: pointer;
    }
    .btn-read-pill:hover { transform: translateY(-2px); filter: brightness(1.1); color: #fff; box-shadow: 0 6px 16px rgba(78, 115, 223, 0.45); }
    .btn-read-pill.disabled {
        background-image: none;
        background: #374151;
        color: #cbd5e1;
        cursor: not-allowed;
        box-shadow: none;
        white-space: normal;
        line-height: 1.3;
        font-size: 11.5px;
        padding: 8px 10px;
    }
    .btn-read-pill.disabled:hover { transform: none; filter: none; box-shadow: none; }

    /* ==== Jadval ==== */
    .table-thumb { width: 40px; height: 40px; border-radius: 8px; overflow: hidden; background: #263548; display: flex; align-items: center; justify-content: center; }
    .table-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .table-dark.table-bordered th, .table-dark.table-bordered td { border-color: rgba(255, 255, 255, 0.08) !important; }
    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; }
    .row-hidden { display: none; }

    .table-footer-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding: 10px 4px 4px; }
    .table-footer-info { color: #9ca3af; font-size: 13px; }
    .table-footer-info b { color: #e2e8f0; }
    #tablePagination .page-link { background: #1e293b; color: #cbd5e1; border: none; margin: 0 3px; border-radius: 8px !important; transition: all 0.2s ease; cursor: pointer; }
    #tablePagination .page-link:hover { background: #4dabf7; color: #fff; }
    #tablePagination .page-item.active .page-link { background-image: linear-gradient(135deg, #4e73df, #375ac4); color: #fff; font-weight: bold; }
    #tablePagination .page-item.disabled .page-link { background: #16202c; color: #4b5563; pointer-events: none; }

    .empty-state { color: #9ca3af; }

    /* ===================== MOBIL (TELEFON) UCHUN MOSLASHUV ===================== */
    @media (max-width: 767.98px) {
        .container { padding-left: 12px; padding-right: 12px; }

        .page-header { padding: 14px; gap: 14px; }
        .page-header-caption h4 { font-size: 16px; }
        .page-header-caption p { font-size: 12px; }
        .student-badge { width: 100%; justify-content: center; }

        .stat-card { padding: 12px !important; }
        .stat-card .h4 { font-size: 19px; }
        .stat-card p.small { font-size: 11px; }

       .toolbar-actions { width: 100%; justify-content: flex-start; }
        .view-toggle { margin: 0; }

        /* Qidiruv formasi — telefonda toza va tushunarli joylashuv */
        .search-filter-form { padding: 14px !important; }
        .search-filter-form label { font-size: 11px; margin-bottom: 4px; }
        .search-filter-form .row > div { margin-bottom: 12px !important; }
        .search-form-actions { gap: 8px !important; margin-bottom: 0 !important; }
        .search-form-actions .btn { padding-top: 10px; padding-bottom: 10px; }
        .search-clear-btn { flex: 0 0 46px; margin-left: 0 !important; }

        /* Karusel: tabiiy barmoq bilan surish (swipe), o'ngdan-chapga bemalol suriladi */
        .carousel-wrapper { gap: 0; }
        .carousel-arrow { display: none !important; }
        .carousel-viewport {
            overflow-x: auto;
            overflow-y: hidden;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 4px;
        }
        .carousel-viewport::-webkit-scrollbar { display: none; }
        .carousel-track { padding: 2px 0; gap: 0; }
        .carousel-card {
            width: 100% !important;
            max-width: none;
            flex: 0 0 100%;
            scroll-snap-align: start;
            scroll-snap-stop: always;
        }
        .book-title { font-size: 14px; }
        .book-author { font-size: 12px; }

        /* Jadval: telefonda ustunli jadval o'rniga tartibli kartalar */
        #tableView.table-responsive { overflow-x: visible; }
        #tableView table, #tableView thead, #tableView tbody, #tableView th, #tableView td, #tableView tr { display: block; width: 100%; }
        #tableView thead { display: none; }
        #tableView table { border: none; background: transparent; }
        #tableView .table-data-row {
            background: #1e293b;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            margin-bottom: 12px;
            padding: 10px 12px;
        }
        #tableView .table-data-row td {
            border: none;
            padding: 7px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            text-align: right;
        }
        #tableView .table-data-row td::before {
            content: attr(data-label);
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            text-align: left;
            flex-shrink: 0;
        }
        #tableView .table-data-row td[data-label="Rasmi"] { justify-content: flex-end; }
        #tableView .table-data-row td .table-thumb { margin-left: auto; }
        #tableView .table-data-row td[data-label="Kitob nomi"] { border-top: 1px solid rgba(255,255,255,0.06); padding-top: 10px; margin-top: 4px; }
        #tableView .table-data-row td[data-label="Amallar"] { flex-direction: column; align-items: stretch; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.06); margin-top: 4px; }
        #tableView .table-data-row td[data-label="Amallar"]::before { margin-bottom: 6px; }

        .table-footer-bar { flex-direction: column; align-items: stretch; text-align: center; }
        #tablePagination { justify-content: center; flex-wrap: wrap; }
    }

    @media (max-width: 400px) {
        .stat-card .h4 { font-size: 17px; }
        .book-title { font-size: 13px; }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {

    let carouselReinitFns = [];

    // ---- Grid / Jadval ko'rinishini almashtirish ----
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');
    const VIEW_STORAGE_KEY = 'arindagiKitoblarKorinishiStudent';

    function activateGridView() {
        if (gridBtn) { gridBtn.classList.add('active'); }
        if (tableBtn) { tableBtn.classList.remove('active'); }
        if (gridView) gridView.style.display = 'block';
        if (tableView) tableView.style.display = 'none';
        localStorage.setItem(VIEW_STORAGE_KEY, 'grid');
        requestAnimationFrame(function () {
            carouselReinitFns.forEach(function (fn) { fn(); });
        });
    }
    function activateTableView() {
        if (tableBtn) { tableBtn.classList.add('active'); }
        if (gridBtn) { gridBtn.classList.remove('active'); }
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

    // =====================================================================
    // ====================  CHEKSIZ (INFINITE) CAROUSEL  =================
    // =====================================================================
    const STEP_INTERVAL = 30000; // Auto-slide oralig'i (kompyuter): 30 soniya
    const STEP_INTERVAL_MOBILE = 15000; // Auto-slide oralig'i (telefon): 15 soniya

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
            if (w <= 480) return 1;
            if (w <= 767) return 2;
            if (w <= 991) return 3;
            return 4;
        };

        let shouldLoop = false;
        let cardWidth = 0;
        let currentIndex = 0;
        let isAnimating = false;
        let autoInterval = null;
        let resumeTimer = null;
        let mobileAutoInterval = null;
        let mobileResumeTimer = null;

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

        function isMobile() {
            return window.innerWidth <= 767;
        }

        function startMobileAuto() {
            stopMobileAuto();
            if (cardCount <= 1) return;
            mobileAutoInterval = setInterval(function () {
                const firstCard = track.querySelector('.carousel-card');
                if (!firstCard) return;
                const step = firstCard.getBoundingClientRect().width;
                const maxScroll = viewport.scrollWidth - viewport.clientWidth;
                let next = viewport.scrollLeft + step;
                if (next >= maxScroll - 5) next = 0;
                viewport.scrollTo({ left: next, behavior: 'smooth' });
            }, STEP_INTERVAL_MOBILE);
        }
        function stopMobileAuto() {
            if (mobileAutoInterval) clearInterval(mobileAutoInterval);
            mobileAutoInterval = null;
        }
        function pauseMobileAutoAndResume() {
            stopMobileAuto();
            clearTimeout(mobileResumeTimer);
            mobileResumeTimer = setTimeout(startMobileAuto, STEP_INTERVAL_MOBILE);
        }

        function reinit() {
            if (isMobile()) {
                // Telefonda: barmoq bilan tabiiy suriladi (native scroll) + avtomatik almashish
                stopAuto();
                track.querySelectorAll('.carousel-card[data-clone="true"]').forEach(el => el.remove());
                track.style.transition = 'none';
                track.style.transform = 'none';
                track.querySelectorAll('.carousel-card').forEach(card => { card.style.width = ''; });
                shouldLoop = false;
                startMobileAuto();
                return;
            }

            stopMobileAuto();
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
            autoInterval = setInterval(moveForward, STEP_INTERVAL);
        }
        function stopAuto() {
            if (autoInterval) clearInterval(autoInterval);
            autoInterval = null;
        }
        function pauseAndResumeLater() {
            stopAuto();
            clearTimeout(resumeTimer);
            resumeTimer = setTimeout(startAuto, STEP_INTERVAL);
        }

        if (prevBtn) prevBtn.addEventListener('click', () => { moveBackward(); pauseAndResumeLater(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { moveForward(); pauseAndResumeLater(); });

        wrapper.addEventListener('mouseenter', stopAuto);
        wrapper.addEventListener('mouseleave', startAuto);

        viewport.addEventListener('touchstart', function () {
            if (isMobile()) pauseMobileAutoAndResume();
        }, { passive: true });

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(reinit, 200);
        });

        carouselReinitFns.push(reinit);
        reinit();
    });

    requestAnimationFrame(function () {
        carouselReinitFns.forEach(function (fn) { fn(); });
    });

});
</script>
@endsection