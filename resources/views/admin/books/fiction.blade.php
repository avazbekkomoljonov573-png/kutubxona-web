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
    $umumiySum = (int) \App\Kitob::where('turi', 'badiiy')->sum('umumiy_nusxa');
    $boshSum = (int) \App\Kitob::where('turi', 'badiiy')->sum('bosh_nusxa');
    $arindagiSum = max(0, $umumiySum - $boshSum);
    $jamiMuallif = \App\Kitob::where('turi', 'badiiy')->distinct('muallif')->count('muallif');
@endphp
<div class="container py-4">

    {{-- Sarlavha bloki --}}
    <div class="page-header mb-4">
        <div class="page-header-icon"><i class="fas fa-feather-alt"></i></div>
        <div>
            <h4 class="mb-1 text-white font-weight-bold">Badiy kitoblar</h4>
            <p class="text-muted mb-0">Kutubxonadagi badiy adabiyotlar ro'yxati va arinda nazorati</p>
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
                        <p class="small text-muted mb-0 mt-1">Hozir olish mumkin bo'lgan nusxalar</p>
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
                        <p class="small text-muted mb-0 mt-1">O'quvchilarda bo'lgan nusxalar</p>
                    </div>
                    <div class="rounded p-2 bg-soft-warning"><i class="fas fa-hand-holding text-warning fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Mualliflar</div>
                        <div class="h4 mb-0 font-weight-bold text-info">{{ $jamiMuallif }}</div>
                        <p class="small text-muted mb-0 mt-1">Turli xil mualliflar soni</p>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="fas fa-user-edit text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Yangi kitob qo'shish formasi --}}
    <div class="card text-white border-0 shadow-sm mb-4" id="formCard" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="cursor: pointer;" onclick="toggleForm()">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-success mr-2 icon-pulse"></i> Yangi Badiy Kitob Qo'shish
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
                <input type="hidden" name="turi" value="badiiy">
                <input type="hidden" name="sotuvda" value="0">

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
                    <div class="col-md-6 mb-3">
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
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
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
                        <i class="fas fa-list text-primary mr-2 icon-pulse"></i> Kitoblar ro'yxati
                    </h3>
                    <p class="text-muted small mb-0">Barcha badiy kitoblar va ularning mavjudlik holati</p>
                </div>
                <div class="d-flex align-items-center toolbar-actions flex-wrap">
                    <div class="view-toggle">
                        <button type="button" class="view-btn active" id="gridViewBtn" title="Karta ko'rinishi"><i class="fas fa-th-large"></i></button>
                        <button type="button" class="view-btn" id="tableViewBtn" title="Jadval ko'rinishi"><i class="fas fa-list"></i></button>
                    </div>
                    <span class="toolbar-divider"></span>
                    <a href="{{ route('admin.books.export', array_merge(request()->query(), ['turi' => 'badiiy'])) }}" class="btn btn-outline-success rounded-pill px-4 py-2 btn-anim">
                        <i class="fas fa-file-excel mr-2 icon-bounce-small"></i> <span>Excel yuklash</span>
                    </a>
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new" onclick="toggleForm()">
                        <i class="fas fa-plus mr-2 icon-rotate-hover"></i> <span>Yangi Kitob</span>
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
                        <p class="text-muted mb-0">Yuqoridagi "Yangi Kitob" tugmasi orqali birinchi badiy kitobingizni qo'shing.</p>
                    </div>
                @else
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
                                                        <div class="book-cover-placeholder"><i class="fas fa-feather-alt fa-2x"></i></div>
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
                                                        <div class="card-actions">
                                                            <a href="{{ route('admin.books.edit', $book->id) }}" class="icon-btn icon-btn-warning" title="Tahrirlash">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="delete-form" data-book-name="{{ $book->nomi }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="icon-btn icon-btn-danger" title="O'chirish">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                            </form>
                                                        </div>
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
                            <th class="text-center" style="width: 110px;">Nusxalar</th>
                            <th class="text-center" style="width: 130px;">Reyting</th>
                            <th style="min-width: 200px;">Izoh / Tavsif</th>
                            <th class="text-center" style="width: 130px;">Qo'yilgan vaqt</th>
                            <th class="text-center" style="width: 150px;">Holat</th>
                            <th class="text-center" style="width: 130px;">Amallar</th>
                        </tr>
                    </thead>
                    <tbody id="booksTableBody">
                        @forelse($books as $index => $book)
                            @php $r = round($book->reyting ?? 0); @endphp
                            <tr class="table-data-row" data-row-index="{{ $index }}">
                                <td class="text-muted font-weight-bold text-center" data-label="ID">#{{ $book->id }}</td>
                                <td data-label="Rasm">
                                    <div class="table-thumb">
                                        @if($book->rasm)
                                            <img src="{{ asset('storage/' . $book->rasm) }}" alt="">
                                        @else
                                            <i class="fas fa-feather-alt text-muted"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-white font-weight-bold" data-label="Nomi">{{ $book->nomi }}</td>
                                <td class="text-muted" data-label="Muallif">{{ $book->muallif }}</td>
                                <td class="text-center font-weight-bold text-light" data-label="Nusxalar">{{ $book->bosh_nusxa }}/{{ $book->umumiy_nusxa }}</td>
                                <td class="text-center" data-label="Reyting">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-star small {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                                    @endfor
                                </td>
                                <td class="small text-muted" data-label="Izoh" title="{{ $book->izoh }}">{{ $book->izoh ? \Illuminate\Support\Str::limit($book->izoh, 60) : "Izoh yo'q" }}</td>
                                <td class="text-center small text-muted" data-label="Vaqt">
                                    <i class="far fa-clock mr-1"></i> {{ $book->created_at->timezone('Asia/Tashkent')->format('d.m.Y') }}
                                </td>
                                <td class="text-center" data-label="Holat">
                                    <span class="badge-fiction-type">
                                        <i class="fas fa-feather-alt mr-1"></i> Badiy kitob
                                    </span>
                                </td>
                                <td class="text-center" data-label="Amallar">
                                    <div class="table-actions">
                                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-warning text-dark" title="Tahrirlash">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="delete-form" data-book-name="{{ $book->nomi }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="O'chirish">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">
                                    <i class="fas fa-book-open fa-2x mb-2 d-block"></i>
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

{{-- O'chirishni tasdiqlash modali --}}
<div class="delete-modal-overlay" id="deleteConfirmModal">
    <div class="delete-modal-card">
        <div class="delete-modal-icon"><i class="fas fa-trash-alt"></i></div>
        <h5>Kitobni o'chirish</h5>
        <p><b id="deleteModalBookName"></b> nomli kitobni rostdan ham o'chirmoqchimisiz? Bu amalni ortga qaytarib bo'lmaydi.</p>
        <div class="delete-modal-actions">
            <button type="button" class="btn btn-secondary rounded-pill px-4 py-2 btn-anim" id="deleteModalCancel">
                <i class="fas fa-times mr-2"></i> Bekor qilish
            </button>
            <button type="button" class="btn btn-danger rounded-pill px-4 py-2 btn-anim" id="deleteModalConfirm">
                <i class="fas fa-trash-alt mr-2"></i> Ha, o'chirish
            </button>
        </div>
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

    /* ==== Statistika kartalari — barchasi teng bo'yli ==== */
    .row.mb-4 { display: flex; flex-wrap: wrap; }
    .stat-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* ==== Icon tugmalar (karta ustida) ==== */
    .card-actions { display: flex; align-items: center; gap: 6px; }
    .icon-btn {
        width: 28px; height: 28px; border-radius: 8px; border: none;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; cursor: pointer; transition: all 0.2s ease; color: #fff;
    }
    .icon-btn-warning { background: rgba(246, 194, 62, 0.2); color: #f6c23e; }
    .icon-btn-warning:hover { background: #f6c23e; color: #111827; }
    .icon-btn-danger { background: rgba(220, 53, 69, 0.2); color: #ef4444; }
    .icon-btn-danger:hover { background: #ef4444; color: #fff; }

    .table-actions { display: flex; align-items: center; justify-content: center; gap: 6px; }

    /* ==== Turi/Holat belgisi — "Badiy kitob" ==== */
    .badge-status-fiction {
        background: rgba(78, 115, 223, 0.9) !important;
        color: #fff !important;
    }
    .badge-fiction-type {
        display: inline-flex;
        align-items: center;
        background-color: rgba(78, 115, 223, 0.18);
        color: #8ea6f7;
        font-weight: 700;
        font-size: 11.5px;
        padding: 6px 12px;
        border-radius: 20px;
        border: 1px solid rgba(78, 115, 223, 0.35);
    }

    /* ==== Mavjudlik statusi (grid karta) ==== */
    .copies-tag {
        position: absolute; bottom: 10px; left: 10px;
        font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 20px;
        background: rgba(30, 41, 59, 0.9); color: #fff; backdrop-filter: blur(4px);
    }

    /* ====================== TABLE ====================== */
    .table-responsive{ width:100%; overflow-x:hidden; }
    #tableView table{ width:100%; table-layout:fixed; border-collapse:collapse; }
    #tableView th, #tableView td{ padding:14px 12px; vertical-align:middle; word-wrap:break-word; overflow:hidden; }

    #tableView th:nth-child(1), #tableView td:nth-child(1){ width:4%; }
    #tableView th:nth-child(2), #tableView td:nth-child(2){ width:7%; }
    #tableView th:nth-child(3), #tableView td:nth-child(3){ width:16%; }
    #tableView th:nth-child(4), #tableView td:nth-child(4){ width:13%; }
    #tableView th:nth-child(5), #tableView td:nth-child(5){ width:9%; }
    #tableView th:nth-child(6), #tableView td:nth-child(6){ width:9%; }
    #tableView th:nth-child(7), #tableView td:nth-child(7){ width:19%; }
    #tableView th:nth-child(8), #tableView td:nth-child(8){ width:10%; }
    #tableView th:nth-child(9), #tableView td:nth-child(9){ width:9%; }
    #tableView th:nth-child(10), #tableView td:nth-child(10){ width:10%; }

    #tableView td:nth-child(3){ font-weight:700; }
    #tableView td:nth-child(7){ white-space:normal; line-height:1.5; }
    #tableView td:not(:nth-child(7)){ white-space:nowrap; text-overflow:ellipsis; }

    .table-thumb{ width:55px; height:55px; margin:auto; }
    .table-thumb img{ width:100%; height:100%; object-fit:cover; border-radius: 8px; }

    .table-hover tbody tr:hover{ background:#2c3442 !important; }
    .table-responsive { overflow-x: auto; }
    .table-responsive::-webkit-scrollbar { height: 6px; }
    .table-responsive::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 3px; }
    .table-responsive::-webkit-scrollbar-track { background: transparent; }
    .table-dark.table-bordered th, .table-dark.table-bordered td { border-color: rgba(255, 255, 255, 0.08) !important; }
    .row-hidden { display: none; }

    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .stat-card { transition: transform 0.25s ease, box-shadow 0.25s ease; animation: fadeSlideUp 0.4s ease-out both; }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important; }

    .toolbar-actions { gap: 14px; }
    .toolbar-divider { width: 1px; height: 32px; background: rgba(255,255,255,0.1); margin: 0 4px; }
    @media (max-width: 767px) { .toolbar-divider { display: none; } }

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
        color: #fff; backdrop-filter: blur(4px);
    }
    .badge-status-available { background: rgba(28, 200, 138, 0.85); }
    .badge-status-empty { background: rgba(220, 53, 69, 0.85); }
    .book-info { padding: 14px; flex-grow: 1; display: flex; flex-direction: column; }
    .book-title { font-weight: 700; color: #fff; font-size: 15px; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-author { color: #9ca3af; font-size: 13px; margin-bottom: 6px; }
    .book-desc { color: #8b95a5; font-size: 12.5px; line-height: 1.4; margin-bottom: 8px; }
    .book-time { color: #6b7280; font-size: 11.5px; margin-bottom: 4px; }
    .book-bottom-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .book-stars { font-size: 13px; white-space: nowrap; }

    .table-footer-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding: 10px 4px 4px; }
    .table-footer-info { color: #9ca3af; font-size: 13px; }
    .table-footer-info b { color: #e2e8f0; }
    #tablePagination .page-link { background: #1e293b; color: #cbd5e1; border: none; margin: 0 3px; border-radius: 8px !important; transition: all 0.2s ease; cursor: pointer; }
    #tablePagination .page-link:hover { background: #4dabf7; color: #fff; }
    #tablePagination .page-item.active .page-link { background-image: linear-gradient(135deg, #4e73df, #375ac4); color: #fff; font-weight: bold; }
    #tablePagination .page-item.disabled .page-link { background: #16202c; color: #4b5563; pointer-events: none; }

    .empty-state { color: #9ca3af; }

    /* ==== O'chirishni tasdiqlash modali ==== */
    .delete-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(3px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .delete-modal-overlay.show { display: flex; }
    .delete-modal-card {
        background-color: #111827;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 18px;
        padding: 30px 28px;
        max-width: 380px;
        width: 100%;
        text-align: center;
        color: #fff;
        box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        animation: modalPop 0.22s ease;
    }
    @keyframes modalPop {
        from { transform: scale(0.92); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .delete-modal-icon {
        width: 58px; height: 58px; margin: 0 auto 16px;
        border-radius: 50%;
        background: rgba(220, 53, 69, 0.15);
        color: #ef4444;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
    }
    .delete-modal-card h5 { font-weight: 700; margin-bottom: 10px; }
    .delete-modal-card p { color: #9ca3af; font-size: 13.5px; line-height: 1.5; margin-bottom: 24px; }
    .delete-modal-card p b { color: #fff; }
    .delete-modal-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

    /* ============================================================
       MOBIL (telefon) uchun tuzatishlar — 767px va undan kichik
       ============================================================ */
    @media (max-width: 767px) {

        /* ---- "Yangi Badiy Kitob Qo'shish" sarlavha qatori ---- */
        #formCard .d-flex.justify-content-between {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 10px;
        }
        #formCard h5 {
            font-size: 15px;
            line-height: 1.4;
        }
        #toggleForm {
            align-self: flex-start;
            margin-top: 4px;
        }

        /* ---- Forma tugmalari (Bekor qilish / Saqlash) ---- */
        .form-collapsible .d-flex.justify-content-end {
            flex-direction: column;
            gap: 10px !important;
        }
        .form-collapsible .btn-anim {
            width: 100%;
            justify-content: center;
            padding: 12px 16px;
            font-size: 14px;
        }

        /* ---- Kitoblar ro'yxati sarlavha bloki ---- */
        .card-body > .d-flex.flex-column.flex-md-row {
            gap: 14px;
        }

        /* ---- Toolbar: Grid/Jadval, Excel, Yangi Kitob tugmalari ---- */
        .toolbar-actions {
            width: 100%;
            gap: 10px !important;
            justify-content: flex-start;
        }
        .toolbar-actions .view-toggle {
            order: 1;
        }
        .toolbar-actions a.btn,
        .toolbar-actions button.btn-add-new {
            flex: 1 1 auto;
            min-width: 0;
            white-space: nowrap;
            padding: 10px 14px;
            font-size: 13px;
        }
        .toolbar-actions a.btn i,
        .toolbar-actions button.btn-add-new i {
            margin-right: 6px !important;
        }

        /* ---- Qidiruv formasi tugmalari ---- */
        form[method="GET"] .col-md-3.d-flex.gap-2 {
            margin-top: 10px;
        }
        form[method="GET"] .btn-anim {
            padding: 10px 12px;
            font-size: 13px;
        }

        /* ---- Karta ichidagi icon tugmalar (tahrirlash/o'chirish) ---- */
        .card-actions {
            gap: 8px;
        }
        .icon-btn {
            width: 32px;
            height: 32px;
            font-size: 13px;
        }

        /* ---- Karusel: telefon uchun katta bitta karta, o'q tugmalari yashiriladi,
               qo'l bilan surish (swipe) ishlatiladi ---- */
        .carousel-wrapper { gap: 0; }
        .carousel-arrow { display: none !important; }

        /* ---- Kitob kartasi telefon uchun kattaroq va o'qishga qulay ---- */
        .book-cover { height: 240px; }
        .book-title { font-size: 17px; white-space: normal; }
        .book-author { font-size: 14px; }
        .book-desc { font-size: 13.5px; }
        .book-time { font-size: 12px; }
        .book-stars { font-size: 15px; }
        .book-info { padding: 16px; }

        /* ---- Jadval ko'rinishi: telefonda "karta" uslubida ko'rsatiladi ----
               (har bir qator alohida kartaga aylanadi, ustunlar tiqilib qolmaydi) */
        .table-responsive { overflow-x: visible; }
        #tableView table {
            table-layout: auto;
            min-width: 0;
            border: none;
        }
        #tableView thead { display: none; }
        #tableView tbody, #tableView tr, #tableView td { display: block; width: 100% !important; }
        #tableView tbody tr {
            margin-bottom: 14px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            overflow: hidden;
            background: #1e293b;
            padding: 6px 0;
        }
        #tableView td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            text-align: right;
            padding: 10px 14px;
            border: none;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            white-space: normal !important;
            font-size: 13px;
        }
        #tableView tr td:last-child { border-bottom: none; }
        #tableView td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #8b95a5;
            text-transform: uppercase;
            font-size: 10.5px;
            letter-spacing: 0.4px;
            flex-shrink: 0;
            text-align: left;
        }
        #tableView td[data-label="Rasm"] .table-thumb { margin: 0 0 0 auto; }
        #tableView td[data-label="Izoh"] { text-align: left; }
        #tableView td[data-label="Izoh"]::before { display: block; margin-bottom: 6px; }
        #tableView td .table-actions { justify-content: flex-end; }

        /* ---- Jadval footer (sahifalash) ---- */
        .table-footer-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        #tablePagination {
            flex-wrap: wrap;
        }

        /* ---- Delete modal ---- */
        .delete-modal-card {
            padding: 24px 20px;
        }
        .delete-modal-actions {
            flex-direction: column;
        }
        .delete-modal-actions .btn-anim {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .toolbar-actions a.btn,
        .toolbar-actions button.btn-add-new {
            font-size: 12px;
            padding: 9px 10px;
        }
        .toolbar-actions a.btn span,
        .toolbar-actions button.btn-add-new span {
            display: none;
        }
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

    // ---- Karusellarni qayta ishga tushirish funksiyalari ro'yxati ----
    let carouselReinitFns = [];

    // ---- Grid / Jadval ko'rinishini almashtirish (tanlov saqlanadi) ----
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');
    const VIEW_STORAGE_KEY = 'badiyKitoblarKorinishi';

    function activateGridView() {
        if (gridBtn) gridBtn.classList.add('active');
        if (tableBtn) tableBtn.classList.remove('active');
        if (gridView) gridView.style.display = 'block';
        if (tableView) tableView.style.display = 'none';
        localStorage.setItem(VIEW_STORAGE_KEY, 'grid');

        requestAnimationFrame(function () {
            carouselReinitFns.forEach(function (fn) { fn(); });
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

    // =====================================================================
    // ==============  O'CHIRISHNI TASDIQLASH MODALI  =====================
    // =====================================================================
    let pendingDeleteForm = null;
    const deleteModal = document.getElementById('deleteConfirmModal');
    const deleteModalBookName = document.getElementById('deleteModalBookName');
    const deleteModalCancel = document.getElementById('deleteModalCancel');
    const deleteModalConfirm = document.getElementById('deleteModalConfirm');

    function openDeleteModal(form) {
        pendingDeleteForm = form;
        if (deleteModalBookName) {
            deleteModalBookName.textContent = form.dataset.bookName || 'Ushbu kitob';
        }
        if (deleteModal) deleteModal.classList.add('show');
    }

    function closeDeleteModal() {
        if (deleteModal) deleteModal.classList.remove('show');
        pendingDeleteForm = null;
    }

    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            openDeleteModal(form);
        });
    });

    if (deleteModalCancel) deleteModalCancel.addEventListener('click', closeDeleteModal);
    if (deleteModal) {
        deleteModal.addEventListener('click', function (e) {
            if (e.target === deleteModal) closeDeleteModal();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDeleteModal();
    });
    if (deleteModalConfirm) {
        deleteModalConfirm.addEventListener('click', function () {
            if (pendingDeleteForm) pendingDeleteForm.submit();
            closeDeleteModal();
        });
    }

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

        carouselReinitFns.push(reinit);

        reinit();
    });

    requestAnimationFrame(function () {
        carouselReinitFns.forEach(function (fn) { fn(); });
    });

    @if($errors->any())
        toggleForm();
    @endif

});
</script>
@endsection