@extends('layouts.app')

@section('content')
@php
    $books = \App\Kitob::where('sotuvda', true)
        ->when(request('s_search'), function ($q, $search) {
            $q->where(function ($qq) use ($search) {
                $qq->where('nomi', 'like', "%{$search}%")
                   ->orWhere('muallif', 'like', "%{$search}%");
            });
        })
        ->when(request('s_sana'), function ($q, $sana) {
            $q->whereDate('created_at', $sana);
        })
        ->latest()
        ->paginate(50);

    $jamiSotuvda = \App\Kitob::where('sotuvda', true)->count();
    $jamiSotilgan = \App\Kitob::where('sotuvda', true)->where('sotildi', true)->count();
    $jamiTushum = \App\Kitob::where('sotuvda', true)->where('sotildi', true)->sum('narxi');
@endphp
<div class="container py-4">

    {{-- 3D KUB — sahifa tepasida diqqat tortuvchi vizual, yangilik/xabar ko'rsatadi --}}
    <div class="cube-header mb-4">
        <div class="cube-scene" id="cubeScene">
            <div class="cube" id="cube3d">
                <div class="cube-face face-front"><i class="fas fa-shopping-cart"></i><span>Sotuv</span></div>
                <div class="cube-face face-back"><i class="fas fa-book"></i><span>Kitoblar</span></div>
                <div class="cube-face face-right"><i class="fas fa-star"></i><span>Reyting</span></div>
                <div class="cube-face face-left"><i class="fas fa-tag"></i><span>Narxlar</span></div>
                <div class="cube-face face-top"><i class="fas fa-university"></i><span>Kutubxona</span></div>
                <div class="cube-face face-bottom"><i class="fas fa-chart-line"></i><span>Statistika</span></div>
            </div>
        </div>
        <div class="cube-caption">
            <h4 class="mb-1 text-white font-weight-bold">Sotilishi bo'lgan kitoblar bozori</h4>
            <p class="text-muted mb-0">Kutubxonadagi sotuvga qo'yilgan kitoblarni shu yerdan boshqaring</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Statistika panellari --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Sotilishi bo'lgan bo'lim</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $jamiSotuvda }}</div>
                        <p class="small text-muted mb-0 mt-1">Hozir sotuvga qo'yilgan kitoblar soni</p>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-shopping-cart text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Sotilgan kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold text-danger">{{ $jamiSotilgan }}</div>
                        <p class="small text-muted mb-0 mt-1">O'quvchilar tomonidan xarid qilingan</p>
                    </div>
                    <div class="rounded p-2 bg-soft-danger"><i class="fas fa-check-circle text-danger fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Jami tushum</div>
                        <div class="h4 mb-0 font-weight-bold text-success">{{ number_format($jamiTushum, 0, '.', ' ') }} so'm</div>
                        <p class="small text-muted mb-0 mt-1">Sotilgan kitoblardan kelgan mablag'</p>
                    </div>
                    <div class="rounded p-2 bg-soft-success"><i class="fas fa-coins text-success fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Yangi kitob qo'shish formasi --}}
    <div class="card text-white border-0 shadow-sm mb-4" id="formCard" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="cursor: pointer;" onclick="toggleForm()">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-success mr-2 icon-pulse"></i> Yangi Sotuv Kitobi Qo'shish
                </h5>
                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" id="toggleForm">
                    <i class="fas fa-chevron-down mr-1"></i> Ochish
                </button>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4 mt-3">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    Formani saqlashda xatolik bor, quyidagilarni tekshiring:
                    <ul class="mb-0 mt-2 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="bookForm" action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="form-collapsible mt-4">
                @csrf
                <input type="hidden" name="turi" value="sotuv">
                <input type="hidden" name="sotuvda" value="1">
                <input type="hidden" name="sotildi" value="0">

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
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-copy mr-1"></i> Umumiy Nusxa Soni <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control bg-dark text-white border-secondary input-anim @error('umumiy_nusxa') is-invalid @enderror"
                               id="umumiy_nusxa" name="umumiy_nusxa" placeholder="Masalan: 10" required min="1" value="{{ old('umumiy_nusxa', 1) }}">
                        @error('umumiy_nusxa')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-boxes mr-1"></i> Mavjud Nusxalar Soni <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control bg-dark text-white border-secondary input-anim @error('bosh_nusxa') is-invalid @enderror"
                               id="bosh_nusxa" name="bosh_nusxa" placeholder="Masalan: 10" required min="0" value="{{ old('bosh_nusxa', 1) }}">
                        @error('bosh_nusxa')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-tag mr-1"></i> Narxi (so'm) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" class="form-control bg-dark text-white border-secondary input-anim @error('narxi') is-invalid @enderror"
                                   name="narxi" placeholder="Masalan: 45000" min="0" step="500" required value="{{ old('narxi') }}">
                            <div class="input-group-append">
                                <span class="input-group-text bg-dark border-secondary text-muted">so'm</span>
                            </div>
                        </div>
                        @error('narxi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="fas fa-image mr-1"></i> Kitob Rasmi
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
                            <i class="fas fa-comment-alt mr-1"></i> Kitob haqida <span class="text-muted">(qisqacha tavsif, kartada ko'rinadi)</span>
                        </label>
                        <textarea class="form-control bg-dark text-white border-secondary input-anim @error('izoh') is-invalid @enderror"
                                  name="izoh" rows="2" maxlength="220" placeholder="Kitob haqida bir-ikki gap...">{{ old('izoh') }}</textarea>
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

    {{-- Asosiy karta: qidiruv, ko'rinish almashtirish, ro'yxat --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h3 class="mb-1 font-weight-bold text-white">
                        <i class="fas fa-shopping-cart text-primary mr-2 icon-pulse"></i> Sotilishi bo'lgan kitoblar
                    </h3>
                    <p class="text-muted small mb-0">Sotuvga qo'yilgan kitoblar ro'yxati va xaridlar nazorati</p>
                </div>
                <div class="d-flex align-items-center toolbar-actions flex-wrap">
                    <div class="view-toggle">
                        <button type="button" class="view-btn active" id="gridViewBtn" title="Karta ko'rinishi"><i class="fas fa-th-large"></i></button>
                        <button type="button" class="view-btn" id="tableViewBtn" title="Jadval ko'rinishi"><i class="fas fa-list"></i></button>
                    </div>
                    <span class="toolbar-divider"></span>
                    <a href="{{ route('admin.books.export', array_merge(request()->query(), ['sotuvda' => 1])) }}" class="btn btn-outline-success rounded-pill px-4 py-2 btn-anim">
                        <i class="fas fa-file-excel mr-2 icon-bounce-small"></i> Excel yuklash
                    </a>
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new" onclick="toggleForm()">
                        <i class="fas fa-plus mr-2 icon-rotate-hover"></i> Yangi Kitob
                    </button>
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
                            <input type="text" name="s_search" value="{{ request('s_search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Kitob nomi yoki muallif bo'yicha qidirish...">
                        </div>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qo'yilgan sana</label>
                        <input type="date" name="s_sana" value="{{ request('s_sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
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
                        <i class="fas fa-store-slash fa-3x mb-3 text-muted"></i>
                        <h5 class="text-white">Hozircha bu bo'limda kitoblar mavjud emas</h5>
                        <p class="text-muted mb-3">Yuqoridagi "Yangi Kitob" tugmasi orqali birinchi sotuv kitobingizni qo'shing.</p>
                        <button type="button" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new" onclick="toggleForm()">
                            <i class="fas fa-plus mr-2"></i> Kitob qo'shish
                        </button>
                    </div>
                @else
                    @foreach($books->chunk(25) as $chunk)
                        <div class="carousel-wrapper">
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
                                                    <span class="badge-status {{ $book->sotildi ? 'badge-status-sold' : 'badge-status-onsale' }}">
                                                        <i class="fas {{ $book->sotildi ? 'fa-check' : 'fa-tag' }} mr-1"></i> {{ $book->sotildi ? 'Sotildi' : 'Sotuvda' }}
                                                    </span>
                                                    <span class="price-tag">{{ number_format($book->narxi, 0, '.', ' ') }} so'm</span>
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
                                                        @if(!$book->sotildi)
                                                            <form action="{{ route('admin.books.buy', $book->id) }}" method="POST" class="buy-form">
                                                                @csrf
                                                                <button type="submit" class="btn-read-pill">
                                                                    <i class="fas fa-shopping-cart mr-1"></i> Sotib olish
                                                                </button>
                                                            </form>
                                                        @else
                                                            <button type="button" class="btn-read-pill disabled" disabled>
                                                                <i class="fas fa-check mr-1"></i> Sotildi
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
                @endif
            </div>

            {{-- JADVAL ko'rinishi — struktura (sarlavhalar) HAR DOIM ko'rinadi --}}
            <div id="tableView" class="table-responsive" style="display:none;">
                <table class="table table-dark table-hover table-bordered align-middle mb-2">
                    <thead>
                        <tr class="text-muted small text-uppercase" style="background-color: rgba(0,0,0,0.1);">
                            <th style="width: 60px;" class="text-center">ID</th>
                            <th style="width: 70px;">Kitob rasmi</th>
                            <th style="min-width: 160px;">Kitob nomi</th>
                            <th style="min-width: 130px;">Muallif</th>
                            <th class="text-center" style="width: 120px;">Narxi</th>
                            <th class="text-center" style="width: 130px;">Reyting</th>
                            <th style="min-width: 200px;">Izoh / Tavsif</th>
                            <th class="text-center" style="width: 130px;">Qo'yilgan vaqt</th>
                            <th class="text-center" style="width: 150px;">Holat</th>
                            <th class="text-center" style="width: 140px;">Amallar</th>
                        </tr>
                    </thead>
                    <tbody id="booksTableBody">
                        @forelse($books as $index => $book)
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
                                <td class="text-center text-success font-weight-bold">{{ number_format($book->narxi, 0, '.', ' ') }}<br><span class="small text-muted">so'm</span></td>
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
                                    <span class="badge {{ $book->sotildi ? 'badge-danger' : 'badge-primary' }}">
                                        <i class="fas {{ $book->sotildi ? 'fa-check' : 'fa-tag' }} mr-1"></i> {{ $book->sotildi ? 'Sotildi' : 'Sotilishi bo\'lgan kitob' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if(!$book->sotildi)
                                        <form action="{{ route('admin.books.buy', $book->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary btn-anim btn-read">
                                                <i class="fas fa-shopping-cart mr-1"></i> Sotib olish
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>
                                            <i class="fas fa-check mr-1"></i> Sotildi
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">
                                    <i class="fas fa-store-slash fa-2x mb-2 d-block"></i>
                                    Hozircha bu bo'limda kitoblar mavjud emas
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="table-footer-bar mt-2" id="tableFooterBar" data-total="{{ $books->count() }}">
                    <div class="table-footer-info">
                        @if($books->count() > 0)
                            Ko'rsatilmoqda <b id="tableRangeText">1-{{ min(5, $books->count()) }}</b> tadan <b>{{ $books->count() }}</b> qator bor
                        @else
                            <span id="tableRangeText">0</span> ta qator
                        @endif
                    </div>
                    @if($books->count() > 5)
                        <nav aria-label="Jadval sahifalari">
                            <ul class="pagination pagination-sm mb-0" id="tablePagination"></ul>
                        </nav>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.15) !important; }
    .bg-soft-success { background-color: rgba(28, 200, 138, 0.15) !important; }


/* ====================== TABLE ====================== */

.table-responsive{
    width:100%;
    overflow-x:hidden;
}

#tableView table{
    width:100%;
    table-layout:fixed;
    border-collapse:collapse;
}

#tableView th,
#tableView td{
    padding:14px 12px;
    vertical-align:middle;
    word-wrap:break-word;
    overflow:hidden;
}

/* ===== Ustun o'lchamlari ===== */

#tableView th:nth-child(1),
#tableView td:nth-child(1){
    width:4%;
}

#tableView th:nth-child(2),
#tableView td:nth-child(2){
    width:7%;
}

#tableView th:nth-child(3),
#tableView td:nth-child(3){
    width:16%;
}

#tableView th:nth-child(4),
#tableView td:nth-child(4){
    width:13%;
}

#tableView th:nth-child(5),
#tableView td:nth-child(5){
    width:8%;
}

#tableView th:nth-child(6),
#tableView td:nth-child(6){
    width:8%;
}

#tableView th:nth-child(7),
#tableView td:nth-child(7){
    width:20%;
}

#tableView th:nth-child(8),
#tableView td:nth-child(8){
    width:10%;
}

#tableView th:nth-child(9),
#tableView td:nth-child(9){
    width:10%;
}

#tableView th:nth-child(10),
#tableView td:nth-child(10){
    width:12%;
}

/* ===== Matn ===== */

#tableView td:nth-child(3){
    font-weight:700;
}

#tableView td:nth-child(7){
    white-space:normal;
    line-height:1.5;
}

#tableView td:not(:nth-child(7)){
    white-space:nowrap;
    text-overflow:ellipsis;
}

/* ===== Rasm ===== */

.table-thumb{
    width:55px;
    height:55px;
    margin:auto;
}

.table-thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* ===== Tugma ===== */

.btn-read{
    width:100%;
    white-space:nowrap;
    font-size:13px;
}

/* ===== Hover ===== */

.table-hover tbody tr:hover{
    background:#2c3442 !important;
}

    .table-responsive { overflow-x: auto; }
    .table-responsive::-webkit-scrollbar { height: 6px; }
    .table-responsive::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 3px; }
    .table-responsive::-webkit-scrollbar-track { background: transparent; }

    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .stat-card { transition: transform 0.25s ease, box-shadow 0.25s ease; animation: fadeSlideUp 0.4s ease-out both; }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important; }

    .toolbar-actions { gap: 14px; }
    .toolbar-divider { width: 1px; height: 32px; background: rgba(255,255,255,0.1); margin: 0 4px; }
    @media (max-width: 767px) { .toolbar-divider { display: none; } }

    /* ==== 3D KUB ==== */
    .cube-header {
        display: flex;
        align-items: center;
        gap: 20px;
        background: linear-gradient(135deg, #111827, #1a2436);
        border-radius: 18px;
        padding: 16px 22px;
        border: 1px solid rgba(255,255,255,0.06);
        flex-wrap: wrap;
    }
    .cube-scene { width: 64px; height: 64px; perspective: 500px; flex-shrink: 0; margin: 0 auto; }
    .cube {
        width: 100%; height: 100%; position: relative; transform-style: preserve-3d;
        animation: cubeSpin 14s linear infinite;
    }
    .cube.cube-glow { animation: none; transform: rotateX(0deg) rotateY(0deg); }
    @keyframes cubeSpin {
        from { transform: rotateX(0deg) rotateY(0deg); }
        to { transform: rotateX(360deg) rotateY(360deg); }
    }
    .cube-face {
        position: absolute; width: 64px; height: 64px;
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px;
        background: linear-gradient(135deg, #263548, #1a2436);
        border: 1px solid rgba(77, 171, 247, 0.25);
        border-radius: 10px;
        color: #9db4f5;
        font-size: 8.5px; font-weight: 600;
        box-shadow: 0 0 14px rgba(78, 115, 223, 0.15) inset;
    }
    .cube-face i { font-size: 14px; color: #4dabf7; }
    .face-front  { transform: translateZ(32px); }
    .face-back   { transform: rotateY(180deg) translateZ(32px); }
    .face-right  { transform: rotateY(90deg) translateZ(32px); }
    .face-left   { transform: rotateY(-90deg) translateZ(32px); }
    .face-top    { transform: rotateX(90deg) translateZ(32px); }
    .face-bottom { transform: rotateX(-90deg) translateZ(32px); }
    .cube.cube-glow .cube-face { box-shadow: 0 0 30px rgba(28, 200, 138, 0.5) inset; border-color: rgba(28, 200, 138, 0.6); }
    .cube-alert { display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 6px; text-align: center; }
    .cube-alert i { color: #1cc88a !important; }
    .cube-alert div { color: #d1fae5; font-size: 10.5px; line-height: 1.3; }
    .cube-caption { flex: 1; min-width: 200px; }

    /* ==== Tugmalar ==== */
    .btn-anim { position: relative; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease; }
    .btn-anim:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); filter: brightness(1.08); }
    .btn-anim:active { transform: translateY(0px) scale(0.97); }
    .btn-add-new { background-image: linear-gradient(135deg, #4e73df, #375ac4); border: none; }
    .btn-add-new:hover { background-image: linear-gradient(135deg, #375ac4, #4e73df); }
    .btn-read { background-image: linear-gradient(135deg, #4e73df, #375ac4); border: none; }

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

    /* ==== Reyting tanlagich ==== */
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
    .carousel-wrapper { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
    .carousel-viewport { flex: 1; overflow: hidden; position: relative; }
    .carousel-track { 
        display: flex; 
        gap: 16px; 
        will-change: transform; 
        transition: transform 0.7s ease;
    }
    .carousel-card { 
        flex: 0 0 auto; 
        width: 210px;
    }
    .carousel-arrow {
        flex-shrink: 0; 
        width: 42px; 
        height: 42px; 
        border-radius: 50%;
        background: #1e293b; 
        border: 1px solid rgba(255,255,255,0.1); 
        color: #cbd5e1;
        cursor: pointer; 
        transition: all 0.2s ease; 
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .carousel-arrow:hover { 
        background-image: linear-gradient(135deg, #4e73df, #375ac4); 
        color: #fff; 
        transform: scale(1.08); 
    }
    .carousel-arrow:active {
        transform: scale(0.95);
    }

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
    .badge-status-onsale { background: rgba(78, 115, 223, 0.85); }
    .badge-status-sold { background: rgba(220, 53, 69, 0.85); }
    .price-tag {
        position: absolute; bottom: 10px; left: 10px;
        font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 20px;
        background: rgba(28, 200, 138, 0.9); color: #fff; backdrop-filter: blur(4px);
    }
    .book-info { padding: 14px; flex-grow: 1; display: flex; flex-direction: column; }
    .book-title { font-weight: 700; color: #fff; font-size: 15px; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-author { color: #9ca3af; font-size: 13px; margin-bottom: 6px; }
    .book-desc { color: #8b95a5; font-size: 12.5px; line-height: 1.4; margin-bottom: 8px; }
    .book-time { color: #6b7280; font-size: 11.5px; margin-bottom: 4px; }
    .book-bottom-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .book-stars { font-size: 13px; white-space: nowrap; }
    .buy-form { margin: 0; }
    .btn-read-pill {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff; font-size: 12.5px; font-weight: 600; padding: 6px 14px; border-radius: 20px;
        border: none; text-decoration: none; white-space: nowrap; transition: all 0.2s ease;
        box-shadow: 0 3px 10px rgba(78, 115, 223, 0.3); cursor: pointer;
    }
    .btn-read-pill:hover { transform: translateY(-2px); filter: brightness(1.1); color: #fff; box-shadow: 0 6px 16px rgba(78, 115, 223, 0.45); }
    .btn-read-pill.disabled { background-image: none; background: #374151; color: #9ca3af; cursor: not-allowed; box-shadow: none; }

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

    // ---- 3D kub xabarnomasi ----
    const cube = document.getElementById('cube3d');
    const successMsg = @json(session('success'));
    if (cube && successMsg) {
        const frontFace = cube.querySelector('.face-front');
        const originalHtml = frontFace.innerHTML;
        frontFace.innerHTML = '<div class="cube-alert"><i class="fas fa-check-circle fa-lg"></i><div>' + successMsg + '</div></div>';
        cube.classList.add('cube-glow');
        setTimeout(function () {
            frontFace.innerHTML = originalHtml;
            cube.classList.remove('cube-glow');
        }, 4500);
    }

    // ---- Fayl tanlanganda nomini ko'rsatish ----
    const rasmInput = document.getElementById('rasm');
    const fileDropContent = document.getElementById('fileDropContent');
    if (rasmInput) {
        rasmInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                fileDropContent.innerHTML = '<i class="fas fa-check-circle text-success mr-2"></i>' + this.files[0].name;
            }
        });
    }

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

    // ---- Karusellarni qayta hisoblash funksiyalari ro'yxati ----
    // (Grid ko'rinishi yashiringan holatda karusel kengligi noto'g'ri
    // hisoblanib qolishining oldini olish uchun kerak)
    let carouselRecalcFns = [];

    // ---- Grid / Jadval ko'rinishini almashtirish (tanlov saqlanadi) ----
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');
    const VIEW_STORAGE_KEY = 'sotuvKitoblarKorinishi';

    function activateGridView() {
        if (gridBtn) gridBtn.classList.add('active');
        if (tableBtn) tableBtn.classList.remove('active');
        if (gridView) gridView.style.display = 'block';
        if (tableView) tableView.style.display = 'none';
        localStorage.setItem(VIEW_STORAGE_KEY, 'grid');

        // Karta bloki avval yashirin bo'lgani uchun karusel kengligi
        // noto'g'ri hisoblangan bo'lishi mumkin — endi ko'rinadigan
        // bo'lgach, kenglikni qayta hisoblaymiz.
        requestAnimationFrame(function () {
            carouselRecalcFns.forEach(function (fn) { fn(); });
        });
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
            tableRangeText.textContent = totalRows === 0 ? '0' : (shownFrom + '-' + shownTo);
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

    // ---- Karusel (har bir qator mustaqil, 30 soniyada bitta qadam) ----
    const STEP_INTERVAL = 30000; // 30 soniya

    document.querySelectorAll('.carousel-wrapper').forEach(function (wrapper) {
        const track = wrapper.querySelector('.carousel-track');
        const prevBtn = wrapper.querySelector('.carousel-arrow-left');
        const nextBtn = wrapper.querySelector('.carousel-arrow-right');
        if (!track) return;

        const originalCards = Array.from(track.children);
        const gap = 16;

        function getVisibleCount() {
            const w = window.innerWidth;
            if (w <= 480) return 1;
            if (w <= 767) return 2;
            if (w <= 991) return 3;
            return 4; // aynan 4 ta karta ko'rinishi kerak
        }

        function applyCardWidths() {
            const viewport = wrapper.querySelector('.carousel-viewport');
            const visibleCount = getVisibleCount();
            const viewportWidth = viewport.clientWidth;
            const width = (viewportWidth - (visibleCount - 1) * gap) / visibleCount;
            track.querySelectorAll('.carousel-card').forEach(card => {
                card.style.width = width + 'px';
            });
            return width;
        }

        const cardCount = originalCards.length;
        let cardFullWidth = applyCardWidths() + gap;
        const visibleEstimate = Math.max(1, Math.floor(wrapper.querySelector('.carousel-viewport').offsetWidth / cardFullWidth));
        const shouldLoop = cardCount > visibleEstimate;

        if (shouldLoop) {
            // Uzluksiz aylanish uchun kartalarni bir marta klonlab, oxiriga qo'shamiz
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

        // Ikkinchi blok bilan boshlanadi (birinchisi bilan bir xil ko'rinadi),
        // shunda chapga siljiganda ham darhol "sakrash"siz ishlaydi
        let position = cardFullWidth * cardCount;
        track.style.transition = 'none';
        track.style.transform = `translateX(-${position}px)`;

        // Ushbu karuselning qayta hisoblash funksiyasini umumiy ro'yxatga qo'shamiz
        carouselRecalcFns.push(recalcCardWidth);

        let autoInterval = null;
        let resumeTimer = null;

        function moveForward() {
            position += cardFullWidth;
            track.style.transition = 'transform 0.7s ease';
            track.style.transform = `translateX(-${position}px)`;
        }

        function moveBackward() {
            // Chapdan yangi karta kirib keladi, o'ngdagi ko'rinmayotgani chiqib ketadi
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
            autoInterval = setInterval(moveBackward, STEP_INTERVAL);
        }
        function stopAuto() {
            if (autoInterval) clearInterval(autoInterval);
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

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(recalcCardWidth, 200);
        });

        startAuto();
    });

    // Sahifa birinchi marta "Karta" (grid) ko'rinishida ochilganda ham
    // kenglikni bir marta aniq qayta hisoblab qo'yamiz
    requestAnimationFrame(function () {
        carouselRecalcFns.forEach(function (fn) { fn(); });
    });

    @if($errors->any())
        toggleForm();
    @endif
});
</script>
@endsection