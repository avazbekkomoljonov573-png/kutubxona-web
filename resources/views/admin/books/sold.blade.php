@extends('layouts.app')

@section('content')
@php
    // Sotilgan kitob "sotildi" bo'lgach 7 kun (1 hafta) davomida ro'yxatda
    // ko'rinib turadi, tagida aniq sana-vaqti bilan. 7 kun to'lgach avtomatik
    // ro'yxatdan (jadval va kartalardan) yashiriladi — hozircha hech qayerga
    // (tarixga) ko'chirilmaydi, faqat shu ro'yxatda ko'rinmay qo'yadi.
    $sotilganChegara = now()->subDays(7);

    $books = \App\Kitob::where('sotuvda', true)
        ->where(function ($q) use ($sotilganChegara) {
            $q->where('sotildi', false)
              ->orWhere(function ($qq) use ($sotilganChegara) {
                  $qq->where('sotildi', true)
                     ->where(function ($qqq) use ($sotilganChegara) {
                         // Eski (migratsiyadan oldingi) sotilgan yozuvlarda
                         // sotilgan_sana bo'lmasligi mumkin — bunday
                         // yozuvlarni hozircha yashirmaymiz (whereNull orqali)
                         $qqq->whereNull('sotilgan_sana')
                             ->orWhere('sotilgan_sana', '>=', $sotilganChegara);
                     });
              });
        })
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
                        <p class="small text-muted mb-0 mt-1">O'quvchilar tomonidan xarid qilingan (jami, hammavaqt)</p>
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
                        <p class="text-muted mb-0">Yuqoridagi "Yangi Kitob" tugmasi orqali birinchi sotuv kitobingizni qo'shing.</p>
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
                                                            <div class="sold-info">
                                                                <button type="button" class="btn-read-pill disabled" disabled>
                                                                    <i class="fas fa-check mr-1"></i> Sotildi
                                                                </button>
                                                                @if($book->sotilgan_sana)
                                                                    <small class="sold-date-text">
                                                                        <i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($book->sotilgan_sana)->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}
                                                                    </small>
                                                                @endif
                                                            </div>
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
                            <th class="text-center" style="width: 160px;">Amallar</th>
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
                                            <i class="fas fa-book text-muted"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-white font-weight-bold" data-label="Nomi">{{ $book->nomi }}</td>
                                <td class="text-muted" data-label="Muallif">{{ $book->muallif }}</td>
                                <td class="text-center text-success font-weight-bold" data-label="Narxi">{{ number_format($book->narxi, 0, '.', ' ') }}<br><span class="small text-muted">so'm</span></td>
                                <td class="text-center" data-label="Reyting">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-star small {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                                    @endfor
                                </td>
                                <td class="small text-muted" data-label="Izoh" title="{{ $book->izoh }}">{{ $book->izoh ? \Illuminate\Support\Str::limit($book->izoh, 60) : "Izoh yo'q" }}</td>
                                <td class="text-center small text-muted" data-label="Sana">
                                    <i class="far fa-clock mr-1"></i> {{ $book->created_at->timezone('Asia/Tashkent')->format('d.m.Y') }}
                                </td>
                                <td class="text-center" data-label="Holat">
                                    <span class="badge {{ $book->sotildi ? 'badge-danger' : 'badge-primary' }}">
                                        <i class="fas {{ $book->sotildi ? 'fa-check' : 'fa-tag' }} mr-1"></i> {{ $book->sotildi ? 'Sotildi' : 'Sotilishi bo\'lgan kitob' }}
                                    </span>
                                </td>
                                <td class="text-center" data-label="Amallar">
                                    @if(!$book->sotildi)
                                        <form action="{{ route('admin.books.buy', $book->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary btn-anim btn-read">
                                                <i class="fas fa-shopping-cart mr-1"></i> Sotib olish
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-sm btn-secondary btn-read" disabled>
                                            <i class="fas fa-check mr-1"></i> Sotildi
                                        </button>
                                        @if($book->sotilgan_sana)
                                            <div class="table-sold-date">
                                                <i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($book->sotilgan_sana)->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}
                                            </div>
                                        @endif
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
                        <i class="fas fa-layer-group mr-1"></i>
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


{{-- ADMIN uchun "Sotib olish" bosilganda chiqadigan ogohlantiruvchi modal --}}
<div class="admin-buy-modal-overlay" id="adminBuyModalOverlay">
    <div class="admin-buy-modal-card">
        <div class="admin-buy-modal-icon">
            <i class="fas fa-user-shield"></i>
        </div>
        <h5 class="admin-buy-modal-title">Siz Adminsiz</h5>
        <p class="admin-buy-modal-text">
            Sotib olish faqat o'quvchilar (talabalar) uchun mavjud.<br>
            Siz esa kitoblarni faqat <b>sotuvga qo'ya olasiz</b>.
        </p>
        <button type="button" class="admin-buy-modal-close" id="adminBuyModalClose">
            <i class="fas fa-check mr-1"></i> Tushunarli
        </button>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.15) !important; }
    .bg-soft-success { background-color: rgba(28, 200, 138, 0.15) !important; }

    /* ==== Admin "Sotib olish" ogohlantirish modali ==== */
    .admin-buy-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(3px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        animation: adminModalFadeIn 0.2s ease;
    }
    .admin-buy-modal-overlay.open { display: flex; }
    @keyframes adminModalFadeIn { from { opacity: 0; } to { opacity: 1; } }

    .admin-buy-modal-card {
        background: #111827;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px;
        padding: 28px 26px;
        width: 100%;
        max-width: 320px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        animation: adminModalPop 0.25s ease;
    }
    @keyframes adminModalPop {
        from { transform: scale(0.9); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }

    .admin-buy-modal-icon {
        width: 56px; height: 56px;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: rgba(78, 115, 223, 0.15);
        color: #4dabf7;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
    }
    .admin-buy-modal-title { color: #fff; font-weight: 700; margin-bottom: 8px; }
    .admin-buy-modal-text { color: #9ca3af; font-size: 13.5px; line-height: 1.5; margin-bottom: 20px; }
    .admin-buy-modal-close {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff; border: none; padding: 9px 22px;
        border-radius: 20px; font-size: 13.5px; font-weight: 600;
        cursor: pointer; transition: all 0.2s ease;
    }
    .admin-buy-modal-close:hover { filter: brightness(1.1); transform: translateY(-2px); }

    /* ==== Sotilgan sana matni (grid karta) ==== */
    .sold-info { display: flex; flex-direction: column; align-items: center; gap: 4px; }
    .sold-date-text {
        color: #6b7280;
        font-size: 10.5px;
        white-space: nowrap;
    }

    /* ==== Sotilgan sana matni (jadval) ==== */
    .table-sold-date {
        color: #6b7280;
        font-size: 11px;
        margin-top: 6px;
        white-space: nowrap;
    }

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

    /* =========================================================
       ================  MOBIL MOSLASHUV (TELEFON)  ============
       ========================================================= */
    @media (max-width: 767px) {
        .container { padding-left: 12px; padding-right: 12px; }

        /* --- 3D kub va sarlavha ---
           Kompyuterda kub aylanib turadi, telefonda esa faqat
           sarlavha va tavsif matni ko'rinadi, kub butunlay yashiriladi. */
        .cube-header { justify-content: center; text-align: center; padding: 16px; gap: 10px; }
        .cube-scene { display: none; }
        .cube-caption { text-align: center; min-width: 100%; }
        .cube-caption h4 { font-size: 16.5px; }
        .cube-caption p { font-size: 12px; }

        /* --- Statistika kartalari --- */
        .stat-card { padding: 12px !important; }
        .stat-card .h4 { font-size: 19px; }
        .stat-card p { font-size: 11px !important; }

        /* --- Yangi kitob qo'shish sarlavhasi va "Ochish" tugmasi
               endi bir-biriga yopishib qolmasligi uchun orasiga
               bo'shliq qo'yiladi --- */
        #formCard .d-flex.justify-content-between.align-items-center.flex-wrap {
            row-gap: 12px;
        }
        #formCard .d-flex.justify-content-between.align-items-center.flex-wrap > h5 {
            width: 100%;
        }
        #formCard .d-flex.justify-content-between.align-items-center.flex-wrap > button {
            margin-left: auto;
        }

        /* --- Yangi kitob qo'shish tugmalari --- */
        .form-collapsible .d-flex.justify-content-end { flex-direction: column-reverse; gap: 10px !important; }
        .form-collapsible .btn-anim { width: 100%; margin: 0 !important; }
        #formCard .card-body { padding: 18px !important; }
        #formCard h5 { font-size: 15px; }

        /* --- Toolbar (Excel yuklash / Yangi Kitob / ko'rinish) --- */
        .toolbar-actions { width: 100%; justify-content: center; gap: 8px !important; }
        .toolbar-actions .btn-anim,
        .toolbar-actions a.btn-anim { flex: 1 1 auto; text-align: center; justify-content: center; padding-left: 10px !important; padding-right: 10px !important; font-size: 12.5px; }
        .view-toggle { order: -1; margin: 0 auto 6px; }

        /* --- Qidiruv formasi --- */
        form[method="GET"] .col-md-3.d-flex { flex-direction: row; }

        /* --- Karusel: telefonda strelka tugmalari olib tashlanadi
               (barmoq bilan surish orqali boshqariladi), shu hisobiga
               karta butun ekran kengligini egallaydi --- */
        .carousel-wrapper { gap: 0; }
        .carousel-arrow { display: none !important; }
        .carousel-viewport { width: 100%; }
        .carousel-card { min-width: 0; width: 100% !important; }
        .book-card { min-width: 0; }
        .book-cover { height: 190px; }
        .book-info { padding: 14px; }
        .book-title {
            white-space: normal;
            overflow: visible;
            text-overflow: initial;
            font-size: 15px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .book-author { font-size: 12.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .book-desc { display: block; font-size: 12px; }
        .book-time { font-size: 11px; }
        .price-tag { font-size: 11.5px; padding: 4px 10px; max-width: calc(100% - 20px); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .badge-status { font-size: 10.5px; padding: 4px 10px; }

        /* Yulduzcha va "Sotib olish" tugmasi endi bir qatorga
           sig'maganda qirqilib qolmasin deb ustma-ust joylashadi,
           tugma to'liq kenglikda va matni to'liq ko'rinadi */
        .book-bottom-row { flex-direction: column; align-items: stretch; gap: 8px; }
        .book-stars { text-align: center; font-size: 13px; }
        .buy-form { width: 100%; }
        .sold-info { width: 100%; }
        .btn-read-pill {
            width: 100%;
            text-align: center;
            padding: 10px 10px;
            font-size: 13px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            box-sizing: border-box;
        }

        /* --- Jadval: mobil uchun butunlay qayta ishlangan,
               "karta" ko'rinishidagi yangi dizayn ---
               Har bir qator alohida karta bo'lib, tepada rasm + nom +
               muallif, o'rtada narx/reyting/sana/holat kichik
               "chiplar" shaklida, pastda esa to'liq kenglikdagi
               harakat tugmasi joylashadi. */
        .table-responsive {
            overflow-x: visible;
            margin-left: -1.5rem;
            margin-right: -1.5rem;
            width: calc(100% + 3rem);
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        /* Narxi/Reyting/Sana/Nomi/Muallif/Izoh matni endi qirqilib
           "..." bo'lib qolmaydi, kerak bo'lsa ikkinchi qatorga tushadi */
        #tableView td[data-label] {
            white-space: normal !important;
            text-overflow: clip !important;
            overflow: visible !important;
        }

        #tableView table,
        #tableView thead,
        #tableView tbody { display: block; width: 100% !important; }

        #tableView thead tr { position: absolute; top: -9999px; left: -9999px; }

        #tableView tbody tr.table-data-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 16px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            overflow: hidden;
            background: linear-gradient(180deg, #1e293b, #182333);
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
            position: relative;
        }

        #tableView td { display: block; border: none !important; }

        /* ID raqami — kartaning yuqori chap burchagida kichik chip */
        #tableView td[data-label="ID"] {
            position: absolute;
            top: 10px; left: 10px;
            width: auto !important;
            background: rgba(0,0,0,0.45);
            color: #cbd5e1;
            font-size: 11px;
            padding: 3px 9px;
            border-radius: 20px;
            text-align: left !important;
            z-index: 2;
        }
        #tableView td[data-label="ID"]::before { content: none; }

        /* Rasm — kartaning tepasida to'liq kenglikda, katta va aniq */
        #tableView td[data-label="Rasm"] {
            width: 100% !important;
            order: 1;
            padding: 0 !important;
        }
        #tableView td[data-label="Rasm"]::before { content: none; }
        #tableView td[data-label="Rasm"] .table-thumb {
            width: 100%; height: 130px; margin: 0;
            border-radius: 0;
        }
        #tableView td[data-label="Rasm"] .table-thumb img { border-radius: 0; }
        #tableView td[data-label="Rasm"] .table-thumb i { font-size: 30px; }

        /* Holat (Sotuvda/Sotildi) — rasm ustida, o'ng tepa burchakda */
        #tableView td[data-label="Holat"] {
            position: absolute;
            top: 10px; right: 10px;
            width: auto !important;
            order: 1;
            padding: 0 !important;
            text-align: right !important;
            z-index: 2;
        }
        #tableView td[data-label="Holat"]::before { content: none; }
        #tableView td[data-label="Holat"] .badge { font-size: 11px; padding: 5px 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.35); }

        /* Nomi va Muallif — rasm ostida, markazlashtirilgan sarlavha bo'limi */
        #tableView td[data-label="Nomi"] {
            width: 100% !important;
            order: 2;
            padding: 14px 14px 2px !important;
            text-align: center !important;
            font-size: 15.5px;
        }
        #tableView td[data-label="Nomi"]::before { content: none; }

        #tableView td[data-label="Muallif"] {
            width: 100% !important;
            order: 3;
            padding: 0 14px 12px !important;
            text-align: center !important;
            font-size: 12.5px;
        }
        #tableView td[data-label="Muallif"]::before {
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            content: "\f044";
            margin-right: 5px;
            color: #6b7280;
        }

        /* Narxi / Reyting / Sana — bir qatorda 3 ta kichik "chip" */
        #tableView td[data-label="Narxi"],
        #tableView td[data-label="Reyting"],
        #tableView td[data-label="Sana"] {
            width: 33.333% !important;
            order: 4;
            padding: 10px 6px !important;
            text-align: center !important;
            border-top: 1px solid rgba(255,255,255,0.06) !important;
            border-right: 1px solid rgba(255,255,255,0.06) !important;
        }
        #tableView td[data-label="Sana"] { border-right: none !important; }
        #tableView td[data-label="Narxi"]::before,
        #tableView td[data-label="Reyting"]::before,
        #tableView td[data-label="Sana"]::before {
            content: attr(data-label);
            display: block;
            font-size: 9.5px;
            text-transform: uppercase;
            font-weight: 700;
            color: #6b7280;
            margin-bottom: 4px;
        }
        #tableView td[data-label="Narxi"] br { display: none; }
        #tableView td[data-label="Narxi"] .small { display: block; font-size: 10px; }

        /* Izoh — to'liq kenglikda, ajratilgan matn bloki */
        #tableView td[data-label="Izoh"] {
            width: 100% !important;
            order: 5;
            padding: 10px 14px !important;
            border-top: 1px solid rgba(255,255,255,0.06) !important;
            font-size: 12px;
            text-align: left !important;
        }
        #tableView td[data-label="Izoh"]::before {
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            content: "\f27a";
            margin-right: 6px;
            color: #6b7280;
        }

        /* Amallar — to'liq kenglikdagi, aniq ko'rinadigan tugma bloki */
        #tableView td[data-label="Amallar"] {
            width: 100% !important;
            order: 6;
            padding: 12px 14px 14px !important;
            border-top: 1px solid rgba(255,255,255,0.06) !important;
        }
        #tableView td[data-label="Amallar"]::before { content: none; }
        #tableView td[data-label="Amallar"] form { display: block; margin: 0; }
        #tableView td[data-label="Amallar"] .btn-read {
            width: 100%;
            padding: 10px;
            font-size: 13px;
            border-radius: 10px;
        }
        #tableView td[data-label="Amallar"] .table-sold-date {
            text-align: center;
            margin-top: 8px;
        }

        .table-footer-bar { justify-content: center; text-align: center; }
        .table-footer-info i { color: #4dabf7; }
    }

    @media (max-width: 480px) {
        .book-cover { height: 170px; }
        .admin-buy-modal-card { max-width: 90%; padding: 22px 18px; }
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

    // ---- Karusellarni qayta ishga tushirish funksiyalari ro'yxati ----
    // (Grid ko'rinishi yashiringan holatda karusel kengligi noto'g'ri
    // hisoblanib qolishining oldini olish uchun kerak)
    let carouselReinitFns = [];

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
        // bo'lgach, hammasini qayta hisoblaymiz.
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
    // ====================  CHEKSIZ (INFINITE) CAROUSEL  =================
    // =====================================================================
    // Telefonda (<=767px) 15 soniyada, kompyuterda 30 soniyada avtomatik
    // almashadi. Telefonda strelka tugmalari yo'q — faqat barmoq bilan
    // surib (swipe) o'tkaziladi.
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

        // Ekran hali to'liq render bo'lmagan bo'lsa (masalan sahifa
        // ochilishining ilk lahzasida), kenglik 0 chiqishi mumkin —
        // bunday holatda bir necha marta qayta urinib ko'ramiz, aks
        // holda karta eskicha (torroq) kenglikda qolib ketardi.
        function reinit(attempt) {
            attempt = attempt || 0;
            const width = applyCardWidths();
            if (width <= 0) {
                if (attempt < 20) {
                    requestAnimationFrame(function () { reinit(attempt + 1); });
                }
                return;
            }

            shouldLoop = cardCount > getVisibleCount();

            setupClones();
            cardWidth = Math.floor(width) + gap;
            currentIndex = shouldLoop ? cardCount : 0;
            setPositionInstant(currentIndex);

            if (prevBtn) prevBtn.style.display = shouldLoop ? '' : 'none';
            if (nextBtn) nextBtn.style.display = shouldLoop ? '' : 'none';

            if (shouldLoop) {
                startAuto();
            } else {
                stopAuto();
            }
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

        // ---- Telefon uchun barmoq bilan suring (swipe) ----
        let touchStartX = 0;
        let touchDeltaX = 0;
        let isTouching = false;

        viewport.addEventListener('touchstart', function (e) {
            if (!shouldLoop) return;
            isTouching = true;
            touchStartX = e.touches[0].clientX;
            touchDeltaX = 0;
            stopAuto();
            track.style.transition = 'none';
        }, { passive: true });

        viewport.addEventListener('touchmove', function (e) {
            if (!isTouching || !shouldLoop) return;
            touchDeltaX = e.touches[0].clientX - touchStartX;
            track.style.transform = `translateX(${-(currentIndex * cardWidth) + touchDeltaX}px)`;
        }, { passive: true });

        viewport.addEventListener('touchend', function () {
            if (!isTouching || !shouldLoop) return;
            isTouching = false;
            const threshold = cardWidth * 0.18;
            if (touchDeltaX <= -threshold) {
                moveForward();
            } else if (touchDeltaX >= threshold) {
                moveBackward();
            } else {
                setPositionAnimated(currentIndex);
            }
            pauseAndResumeLater();
        });

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () { reinit(0); }, 200);
        });

        carouselReinitFns.push(function () { reinit(0); });

        reinit(0);
    });

    requestAnimationFrame(function () {
        carouselReinitFns.forEach(function (fn) { fn(); });
    });
    window.addEventListener('load', function () {
        carouselReinitFns.forEach(function (fn) { fn(); });
    });

    @if($errors->any())
        toggleForm();
    @endif

    // ---- ADMIN "Sotib olish" bosganda haqiqiy xariddan to'xtatib, ogohlantirish beradi ----
    const adminBuyModalOverlay = document.getElementById('adminBuyModalOverlay');
    const adminBuyModalClose = document.getElementById('adminBuyModalClose');

    function showAdminBuyModal() {
        if (adminBuyModalOverlay) adminBuyModalOverlay.classList.add('open');
    }
    function hideAdminBuyModal() {
        if (adminBuyModalOverlay) adminBuyModalOverlay.classList.remove('open');
    }
    if (adminBuyModalClose) adminBuyModalClose.addEventListener('click', hideAdminBuyModal);
    if (adminBuyModalOverlay) {
        adminBuyModalOverlay.addEventListener('click', function (e) {
            if (e.target === adminBuyModalOverlay) hideAdminBuyModal();
        });
    }

    document.querySelectorAll('form').forEach(function (form) {
        if (form.action && form.action.includes('/buy')) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                showAdminBuyModal();
            });
        }
    });

});
</script>
@endsection