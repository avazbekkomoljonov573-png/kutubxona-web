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
    ->when(request('a_sana'), function ($q, $sana) {
        $q->whereDate('created_at', $sana);
    })
    ->orderByDesc('berilgan_sana')
    ->orderByDesc('id')
    ->paginate(50);

$jamiArinda = \App\Kitob::where('sotuvda', false)->whereIn('turi', ['darslik', 'badiiy'])->count();
$jamiMuallif = \App\Kitob::where('sotuvda', false)->whereIn('turi', ['darslik', 'badiiy'])->distinct('muallif')->count('muallif');
$bugunBerilgan = \App\Kitob::where('sotuvda', false)->whereIn('turi', ['darslik', 'badiiy'])->whereDate('created_at', today())->count();
    @endphp



    {{-- 1. Statistika panellari --}}
    <div class="row mb-4">
        <div class="col-12 col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Jami arindagi kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $jamiArinda }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-hand-holding text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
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
        <div class="col-12 col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Bugun berilgan</div>
                        <div class="h4 mb-0 font-weight-bold text-warning">{{ $bugunBerilgan }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-warning"><i class="fas fa-calendar-day text-warning fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Yangi "Arinda" kitob qo'shish formasi (shu sahifaning o'zida, boshqa joyga o'tmaydi) --}}
    <div class="card text-white border-0 shadow-sm mb-4" id="formCard" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="cursor: pointer;" onclick="toggleForm()">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-success mr-2 icon-pulse"></i> Yangi Kitobni Arindaga Qo'shish
                </h5>
                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" id="toggleForm">
                    <i class="fas fa-chevron-down mr-1"></i> Ochish
                </button>
            </div>

            <form id="bookForm" action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="form-collapsible mt-4">
                @csrf
                <input type="hidden" name="sotuvda" value="0">
                <input type="hidden" name="berilgan_sana" value="{{ now()->format('Y-m-d H:i:s') }}">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-book mr-1"></i> Kitob Nomi <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control bg-dark text-white border-secondary input-anim @error('nomi') is-invalid @enderror"
                               name="nomi" placeholder="Kitob nomini kiriting" required value="{{ old('nomi') }}">
                        @error('nomi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-user-edit mr-1"></i> Muallif <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control bg-dark text-white border-secondary input-anim @error('muallif') is-invalid @enderror"
                               name="muallif" placeholder="Muallif nomini kiriting" required value="{{ old('muallif') }}">
                        @error('muallif')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-layer-group mr-1"></i> Kitob Turi <span class="text-danger">*</span>
                        </label>
                     <select class="form-control bg-dark text-white border-secondary input-anim @error('turi') is-invalid @enderror" name="turi" required>
    <option value="badiiy" selected>Badiiy kitoblar</option>
</select>
<p class="small text-muted mb-0 mt-1">
    <i class="fas fa-info-circle mr-1"></i> Maktab darsliklari bu yerdan emas, "Maktab Darsliklari" bo'limidan qo'shiladi.
</p>
                        
                        @error('turi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-copy mr-1"></i> Umumiy Nusxa <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control bg-dark text-white border-secondary input-anim @error('umumiy_nusxa') is-invalid @enderror"
                               name="umumiy_nusxa" min="1" required value="{{ old('umumiy_nusxa', 1) }}">
                        @error('umumiy_nusxa')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-boxes mr-1"></i> Mavjud Nusxa <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control bg-dark text-white border-secondary input-anim @error('bosh_nusxa') is-invalid @enderror"
                               name="bosh_nusxa" min="0" required value="{{ old('bosh_nusxa', 0) }}">
                        @error('bosh_nusxa')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold d-block">
                            <i class="fas fa-star mr-1"></i> Reyting
                        </label>
                        <div class="star-picker" id="starPicker">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-star star-choice {{ old('reyting', 5) >= $i ? 'fas' : 'far' }}" data-value="{{ $i }}"></i>
                            @endfor
                        </div>
                        <input type="hidden" name="reyting" id="reytingInput" value="{{ old('reyting', 5) }}">
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-image mr-1"></i> Kitob Muqovasi (rasm)
                        </label>
                        <div class="file-drop" id="fileDrop">
                            <input type="file" id="rasm" name="rasm" accept="image/*" class="file-drop-input @error('rasm') is-invalid @enderror">
                            <div class="file-drop-content" id="fileDropContent">
                                <i class="fas fa-cloud-upload-alt fa-lg mb-2 icon-bounce-small"></i>
                                <div>Rasm tanlash uchun bosing yoki shu yerga tashlang</div>
                            </div>
                        </div>
                        @error('rasm')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-comment-alt mr-1"></i> Izoh / Sharhlar
                        </label>
                        <textarea class="form-control bg-dark text-white border-secondary input-anim @error('izoh') is-invalid @enderror"
                                  name="izoh" rows="4" placeholder="Kitob haqida izoh...">{{ old('izoh') }}</textarea>
                        @error('izoh')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 flex-wrap">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 py-2 btn-anim" onclick="toggleForm()">
                        <i class="fas fa-times mr-2"></i> Bekor qilish
                    </button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 py-2 btn-anim">
                        <i class="fas fa-save mr-2"></i> Saqlash
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. Asosiy karta: qidiruv, ko'rinish almashtirish, ro'yxat --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h3 class="mb-1 font-weight-bold text-white">
                        <i class="fas fa-hand-holding text-primary mr-2 icon-pulse"></i> Arenda Kitoblar
                    </h3>
                    <p class="text-muted small mb-0">Hozirda arinda (foydalanishga berilgan) bo'lgan kitoblar ro'yxati</p>
                </div>
                <div class="d-flex align-items-center toolbar-actions flex-wrap">
                    <div class="view-toggle">
                        <button type="button" class="view-btn active" id="gridViewBtn" title="Karta ko'rinishi"><i class="fas fa-th-large"></i></button>
                        <button type="button" class="view-btn" id="tableViewBtn" title="Jadval ko'rinishi"><i class="fas fa-list"></i></button>
                    </div>
                    <span class="toolbar-divider"></span>
                    <a href="{{ route('admin.books.export', array_merge(request()->query(), ['sotuvda' => 0])) }}" class="btn btn-outline-success rounded-pill px-4 py-2 btn-anim toolbar-btn">
                        <i class="fas fa-file-excel mr-2 icon-bounce-small"></i> Excel yuklash
                    </a>
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new toolbar-btn" onclick="toggleForm()">
                        <i class="fas fa-plus mr-2 icon-rotate-hover"></i> Yangi Kitob
                    </button>
                </div>
            </div>

            {{-- Qidiruv va filtrlar --}}
            <form method="GET" class="mb-4 p-3 rounded shadow-sm search-filter-form" style="background: #1e293b;">
                <div class="row align-items-end">
                    <div class="col-12 col-md-6 mb-2 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qidiruv</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" name="a_search" value="{{ request('a_search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Kitob nomi yoki muallif bo'yicha qidirish...">
                        </div>
                    </div>
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qo'yilgan sana</label>
                        <input type="date" name="a_sana" value="{{ request('a_sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2 search-form-actions">
                        <button type="submit" class="btn btn-info btn-anim flex-grow-1"><i class="fas fa-filter mr-1"></i> Qidirish</button>
                        <a href="{{ url()->current() }}" class="btn btn-secondary btn-anim ml-2 search-clear-btn" title="Tozalash"><i class="fas fa-redo"></i></a>
                    </div>
                </div>
            </form>

            @if($books->isEmpty())
                <div class="empty-state text-center py-5">
                    <i class="fas fa-hand-holding fa-3x mb-3 text-muted"></i>
                    <h5 class="text-white">Hozircha arindagi kitoblar mavjud emas</h5>
                    <p class="text-muted mb-3">Yuqoridagi "Yangi Kitob" tugmasi orqali birinchi yozuvni qo'shing.</p>
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new" onclick="toggleForm()">
                        <i class="fas fa-plus mr-2"></i> Kitob qo'shish
                    </button>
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
                                        @php $r = round($book->reyting ?? 0); $mavjud = $book->bosh_nusxa > 0; @endphp
                                        <div class="carousel-card">
                                            <div class="book-card">
                                                <div class="book-cover">
                                                    @if($book->rasm)
                                                        <img src="{{ asset('storage/' . $book->rasm) }}" alt="{{ $book->nomi }}">
                                                    @else
                                                        <div class="book-cover-placeholder"><i class="fas fa-book fa-2x"></i></div>
                                                    @endif
                                                    <span class="badge-status"><i class="fas fa-hand-holding mr-1"></i> Arinda</span>
                                                </div>
                                                <div class="book-info">
                                                    <div class="book-title" title="{{ $book->nomi }}">{{ $book->nomi }}</div>
                                                    <div class="book-author"><i class="fas fa-user-edit mr-1"></i> {{ $book->muallif }}</div>
                                                    @if($book->izoh)
                                                        <div class="book-desc">{{ \Illuminate\Support\Str::limit($book->izoh, 80) }}</div>
                                                    @endif
                                                    <div class="book-time">
                                                        <i class="far fa-clock mr-1"></i> Qo'yilgan: {{ $book->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}
                                                    </div>
                                                    <div class="book-bottom-row mt-auto pt-2">
                                                        <div class="book-stars" title="Reyting: {{ $book->reyting ?? 0 }}/5">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <i class="fa-star {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                                                            @endfor
                                                        </div>
                                                        <span class="badge badge-pill {{ $mavjud ? 'badge-primary' : 'badge-danger' }} px-3 py-1" title="Mavjud nusxa / Jami nusxa">
                                                            {{ $book->bosh_nusxa }}<span class="opacity-75">/{{ $book->umumiy_nusxa }}</span> nusxa
                                                        </span>
                                                    </div>
                                                    <div class="mt-2">
                                                        @if($mavjud)
                                                            <button type="button" class="btn-read-pill w-100 text-center borrow-action-btn">
                                                                <i class="fas fa-hand-holding mr-1"></i> Arindaga olish
                                                            </button>
                                                        @else
                                                            <button type="button" class="btn-read-pill disabled w-100 text-center" disabled
                                                                    title="Hozirda boshqa foydalanuvchi(lar) ushbu kitobni arindada ushlab turibdi.">
                                                                <i class="fas fa-clock mr-1"></i> Nusxa mavjud emas — kutib turing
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
                                <th class="text-center" style="width: 120px;">Nusxalar<br><span style="font-size:9.5px; font-weight:400; text-transform:none;">(mavjud/jami)</span></th>
                                <th class="text-center" style="width: 130px;">Reyting</th>
                                <th style="min-width: 180px;">Izoh</th>
                                <th class="text-center" style="width: 150px;">Qo'yilgan vaqti</th>
                                <th class="text-center" style="width: 100px;">Holat</th>
                                <th class="text-center" style="width: 190px;">Amallar</th>
                            </tr>
                        </thead>
                        <tbody id="booksTableBody">
                            @foreach($books as $index => $book)
                                @php $r = round($book->reyting ?? 0); $mavjud = $book->bosh_nusxa > 0; @endphp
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
                                    <td class="text-center font-weight-bold {{ $mavjud ? 'text-light' : 'text-danger' }}" data-label="Nusxalar" title="Mavjud: {{ $book->bosh_nusxa }} / Jami: {{ $book->umumiy_nusxa }}">
                                        {{ $book->bosh_nusxa }}<span class="text-muted small">/{{ $book->umumiy_nusxa }}</span>
                                    </td>
                                    <td class="text-center" data-label="Reyting" title="Reyting: {{ $book->reyting ?? 0 }}/5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-star small {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                                        @endfor
                                    </td>
                                    <td class="small text-muted" data-label="Izoh" title="{{ $book->izoh }}">{{ $book->izoh ? \Illuminate\Support\Str::limit($book->izoh, 60) : 'Izoh yo‘q' }}</td>
                                    <td class="text-center small text-muted" data-label="Qo'yilgan vaqti">
                                        <i class="far fa-clock mr-1"></i> {{ $book->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="text-center" data-label="Holat">
                                        <span class="badge badge-primary"><i class="fas fa-hand-holding mr-1"></i> Arinda</span>
                                    </td>
                                    <td class="text-center" data-label="Amallar">
                                        @if($mavjud)
                                            <button type="button" class="btn btn-sm btn-outline-primary btn-anim w-100 borrow-action-btn">
                                                <i class="fas fa-hand-holding mr-1"></i> Arindaga olish
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary w-100" disabled
                                                    title="Hozirda boshqa foydalanuvchi(lar) ushbu kitobni arindada ushlab turibdi.">
                                                <i class="fas fa-clock mr-1"></i> Nusxa mavjud emas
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

{{-- ADMIN uchun "Arindaga olish" bosilganda chiqadigan ogohlantiruvchi modal --}}
<div class="admin-borrow-modal-overlay" id="adminBorrowModalOverlay">
    <div class="admin-borrow-modal-card">
        <div class="admin-borrow-modal-icon">
            <i class="fas fa-user-shield"></i>
        </div>
        <h5 class="admin-borrow-modal-title">Siz Adminsiz</h5>
        <p class="admin-borrow-modal-text">
            Kitobni arindaga olish faqat o'quvchilar (talabalar) uchun mavjud.<br>
            Siz esa kitoblarni faqat <b>qo'sha olasiz va boshqara olasiz</b>.
        </p>
        <button type="button" class="admin-borrow-modal-close" id="adminBorrowModalClose">
            <i class="fas fa-check mr-1"></i> Tushunarli
        </button>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }
    .bg-soft-warning { background-color: rgba(246, 194, 62, 0.15) !important; }

    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .stat-card { transition: transform 0.25s ease, box-shadow 0.25s ease; animation: fadeSlideUp 0.4s ease-out both; }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important; }

    /* ==== Toolbar oralig'i ==== */
    .toolbar-actions { gap: 14px; }
    .toolbar-divider { width: 1px; height: 32px; background: rgba(255,255,255,0.1); margin: 0 4px; }
    @media (max-width: 767px) { .toolbar-divider { display: none; } }

    /* ==== Admin "Arindaga olish" ogohlantirish modali ==== */
    .admin-borrow-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(3px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        animation: adminBorrowModalFadeIn 0.2s ease;
    }
    .admin-borrow-modal-overlay.open { display: flex; }
    @keyframes adminBorrowModalFadeIn { from { opacity: 0; } to { opacity: 1; } }

    .admin-borrow-modal-card {
        background: #111827;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px;
        padding: 28px 26px;
        width: 100%;
        max-width: 320px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        animation: adminBorrowModalPop 0.25s ease;
    }
    @keyframes adminBorrowModalPop {
        from { transform: scale(0.9); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }

    .admin-borrow-modal-icon {
        width: 56px; height: 56px;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: rgba(78, 115, 223, 0.15);
        color: #4dabf7;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
    }
    .admin-borrow-modal-title { color: #fff; font-weight: 700; margin-bottom: 8px; }
    .admin-borrow-modal-text { color: #9ca3af; font-size: 13.5px; line-height: 1.5; margin-bottom: 20px; }
    .admin-borrow-modal-close {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff; border: none; padding: 9px 22px;
        border-radius: 20px; font-size: 13.5px; font-weight: 600;
        cursor: pointer; transition: all 0.2s ease;
    }
    .admin-borrow-modal-close:hover { filter: brightness(1.1); transform: translateY(-2px); }

    /* ==== Tugmalar ==== */
    .btn-anim { position: relative; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease; }
    .btn-anim:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); filter: brightness(1.08); }
    .btn-anim:active { transform: translateY(0px) scale(0.97); }
    .btn-add-new { background-image: linear-gradient(135deg, #4e73df, #375ac4); border: none; }
    .btn-add-new:hover { background-image: linear-gradient(135deg, #375ac4, #4e73df); }

    .icon-rotate-hover { display: inline-block; transition: transform 0.3s ease; }
    .btn-anim:hover .icon-rotate-hover { transform: rotate(15deg) scale(1.15); }
    @keyframes bounceSmall { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-3px); } }
    .icon-bounce-small { display: inline-block; }
    .btn-anim:hover .icon-bounce-small { animation: bounceSmall 0.6s ease infinite; }
    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.15); } }
    .icon-pulse { display: inline-block; animation: pulse 2.5s ease-in-out infinite; }

    /* ==== Inputlar ==== */
    .input-anim { transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.15s ease; }
    .input-anim:focus { border-color: #4dabf7 !important; box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25) !important; }
    .input-anim:hover:not(:focus) { border-color: #6c8fff !important; }

    /* ==== Forma ochilish/yopilish animatsiyasi ==== */
    .form-collapsible { overflow: hidden; max-height: 0; opacity: 0; transition: max-height 0.45s ease, opacity 0.35s ease; }
    .form-collapsible.open { max-height: 1200px; opacity: 1; }

    /* ==== Fayl tashlash maydoni ==== */
    .file-drop { position: relative; border: 2px dashed #495057; border-radius: 10px; background: #1e293b; text-align: center; padding: 20px; transition: all 0.2s ease; cursor: pointer; }
    .file-drop:hover { border-color: #4dabf7; background: rgba(77, 171, 247, 0.06); }
    .file-drop-input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
    .file-drop-content { color: #9db4f5; font-size: 13px; }

    /* ==== Reyting tanlagich (forma) ==== */
    .star-picker { font-size: 22px; color: #495057; }
    .star-picker .star-choice { cursor: pointer; margin-right: 4px; transition: transform 0.15s ease, color 0.15s ease; }
    .star-picker .star-choice.fas { color: #f6c23e; }
    .star-picker .star-choice:hover { transform: scale(1.2); }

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

    /* ===================== MOBIL (TELEFON) UCHUN MOSLASHUV ===================== */
    @media (max-width: 767.98px) {
        .container { padding-left: 12px; padding-right: 12px; }

        .stat-card { padding: 12px !important; }
        .stat-card .h4 { font-size: 19px; }

        #formCard .card-body { padding: 18px !important; }
        #formCard h5 { font-size: 15px; }
        #formCard .card-body > .d-flex { row-gap: 14px; }
        #formCard #toggleForm { margin-top: 4px; }

        .toolbar-actions { width: 100%; gap: 10px !important; }
        .view-toggle { order: 1; }
        .toolbar-btn { flex: 1 1 auto; text-align: center; padding-left: 14px !important; padding-right: 14px !important; font-size: 13px; }
        .btn-add-new.toolbar-btn { order: 3; }
        a.toolbar-btn { order: 2; }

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
function toggleForm() {
    const bookForm = document.getElementById('bookForm');
    const toggleBtn = document.getElementById('toggleForm');
    const isOpen = bookForm.classList.contains('open');

    if (!isOpen) {
        bookForm.classList.add('open');
        toggleBtn.innerHTML = '<i class="fas fa-chevron-up mr-1"></i> Yopish';
        document.getElementById('formCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
        bookForm.classList.remove('open');
        toggleBtn.innerHTML = '<i class="fas fa-chevron-down mr-1"></i> Ochish';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // ---- Fayl tanlanganda nomini ko'rsatish ----
    function bindFilePreview(inputId, contentId) {
        const input = document.getElementById(inputId);
        const content = document.getElementById(contentId);
        if (input) {
            input.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    content.innerHTML = '<i class="fas fa-check-circle text-success mr-2"></i>' + this.files[0].name;
                }
            });
        }
    }
    bindFilePreview('rasm', 'fileDropContent');

    // ---- Reyting tanlagich ----
    const starPicker = document.getElementById('starPicker');
    const reytingInput = document.getElementById('reytingInput');
    if (starPicker) {
        const stars = starPicker.querySelectorAll('.star-choice');
        starPicker.addEventListener('click', function (e) {
            const star = e.target.closest('.star-choice');
            if (!star) return;
            const val = parseInt(star.dataset.value);
            reytingInput.value = val;
            stars.forEach(s => {
                const sv = parseInt(s.dataset.value);
                s.classList.toggle('fas', sv <= val);
                s.classList.toggle('far', sv > val);
            });
        });
    }

    // ---- Karusellarni qayta ishga tushirish funksiyalari ro'yxati ----
    let carouselReinitFns = [];

    // ---- Grid / Jadval ko'rinishini almashtirish ----
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');
    const VIEW_STORAGE_KEY = 'arindagiKitoblarKorinishi';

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

    if (localStorage.getItem(VIEW_STORAGE_KEY) === 'table') {
        activateTableView();
    }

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

    // ---- ADMIN "Arindaga olish" bosganda ogohlantirish beradi ----
    const adminBorrowModalOverlay = document.getElementById('adminBorrowModalOverlay');
    const adminBorrowModalClose = document.getElementById('adminBorrowModalClose');

    function showAdminBorrowModal() {
        if (adminBorrowModalOverlay) adminBorrowModalOverlay.classList.add('open');
    }
    function hideAdminBorrowModal() {
        if (adminBorrowModalOverlay) adminBorrowModalOverlay.classList.remove('open');
    }
    if (adminBorrowModalClose) adminBorrowModalClose.addEventListener('click', hideAdminBorrowModal);
    if (adminBorrowModalOverlay) {
        adminBorrowModalOverlay.addEventListener('click', function (e) {
            if (e.target === adminBorrowModalOverlay) hideAdminBorrowModal();
        });
    }

    document.querySelectorAll('.borrow-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            showAdminBorrowModal();
        });
    });

    @if($errors->any())
        toggleForm();
    @endif
});
</script>
@endsection