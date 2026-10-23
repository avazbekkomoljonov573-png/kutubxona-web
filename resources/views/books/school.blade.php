@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Oy nomlari (card ko'rinishida sanalarni aniq ko'rsatish uchun) --}}
    @php
        $oyNomlari = [
            1 => 'yanvar', 2 => 'fevral', 3 => 'mart', 4 => 'aprel',
            5 => 'may', 6 => 'iyun', 7 => 'iyul', 8 => 'avgust',
            9 => 'sentabr', 10 => 'oktabr', 11 => 'noyabr', 12 => 'dekabr',
        ];
        if (!function_exists('uzbekSana')) {
            function uzbekSana($carbon, $oyNomlari) {
                return $carbon->day . '-' . $oyNomlari[$carbon->month] . ', ' . $carbon->year;
            }
        }
    @endphp

    {{-- Sarlavha bloki --}}
    <div class="sch-page-header mb-4">
        <div class="sch-page-header-icon"><i class="fas fa-school"></i></div>
        <div>
            <h4 class="mb-1 text-white font-weight-bold">Maktab Darsliklari</h4>
            <p class="text-muted mb-0">O'quvchilarga berilgan dars kitoblari ro'yxati va holati</p>
        </div>
    </div>

    {{-- 1. Statistika panellari --}}
    <div class="row mb-4">
        <div class="col-6 col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Jami yozuvlar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $records->total() }}</div>
                        <p class="small text-muted mb-0 mt-1 d-none d-sm-block">Ro'yxatga olingan yozuvlar</p>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-clipboard-list text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Berilgan kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold text-info">{{ $totalBerilgan ?? 0 }}</div>
                        <p class="small text-muted mb-0 mt-1 d-none d-sm-block">Jami berilgan dona</p>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="fas fa-book-reader text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Qaytarilgan</div>
                        <div class="h4 mb-0 font-weight-bold text-success">{{ $qaytarilganCount ?? 0 }}</div>
                        <p class="small text-muted mb-0 mt-1 d-none d-sm-block">Vaqtida topshirilgan</p>
                    </div>
                    <div class="rounded p-2 bg-soft-success"><i class="fas fa-undo-alt text-success fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Muddati o'tgan</div>
                        <div class="h4 mb-0 font-weight-bold text-warning">{{ $muddatiOtganCount ?? 0 }}</div>
                        <p class="small text-muted mb-0 mt-1 d-none d-sm-block">Diqqat talab qiladi</p>
                    </div>
                    <div class="rounded p-2 bg-soft-warning"><i class="fas fa-exclamation-triangle text-warning fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>



    {{-- 2. Asosiy karta --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-3 p-md-4">

            {{-- Sarlavha + rejim almashtirish tugmalari --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h3 class="mb-1 font-weight-bold text-white h4-mobile">
                        <i class="fas fa-list text-primary mr-2 icon-pulse"></i> Yozuvlar ro'yxati
                    </h3>
                    <p class="text-muted small mb-0">Berilgan dars kitoblari va ularning holati</p>
                </div>

                {{-- Rejim almashtirish: Jadval <-> Cardlar (carusel) --}}
                <div class="form-mode-toggle">
                    <button type="button" class="form-mode-btn active" id="btnTableMode">
                        <i class="fas fa-table mr-1"></i> Jadval
                    </button>
                    <button type="button" class="form-mode-btn" id="btnCardMode">
                        <i class="fas fa-th-large mr-1"></i> Cardlar
                    </button>
                </div>
            </div>

            {{-- 3. Qidiruv va filtrlar --}}
            <form method="GET" action="{{ route('books.school') }}" class="mb-4 p-3 rounded shadow-sm" style="background: #1e293b;">
                <div class="row align-items-end">
                    <div class="col-12 col-md-3 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">O'quvchi F.I.Sh</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Ism familiya bo'yicha qidirish...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Sinf</label>
                        <select name="sinf" class="form-control bg-dark text-white border-secondary input-anim">
                            <option value="">Barchasi</option>
                            @for ($i = 1; $i <= 11; $i++)
                                <option value="{{ $i }}" {{ request('sinf') == $i ? 'selected' : '' }}>{{ $i }}-sinf</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-6 col-md-2 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Berilgan sana</label>
                        <input type="date" name="berilgan_sana" value="{{ request('berilgan_sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-6 col-md-2 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qabul sana</label>
                        <input type="date" name="qabul_sana" value="{{ request('qabul_sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2 filter-btn-row">
                        <button type="submit" class="btn btn-info btn-anim flex-grow-1"><i class="fas fa-filter mr-1"></i> Saralash</button>
                        <a href="{{ route('books.school') }}" class="btn btn-secondary btn-anim ml-2" title="Tozalash"><i class="fas fa-redo"></i></a>
                    </div>
                </div>
            </form>

            {{-- ============================================================= --}}
            {{-- 1) JADVAL KO'RINISHI (10 tadan sahifalanadi — controllerda paginate(10) bo'lishi kerak) --}}
            {{-- ============================================================= --}}
            <div id="tableViewWrap">
                <div class="table-responsive dashboard-table-wrap">
                    <table class="table table-dark table-hover table-bordered align-middle mb-0 dashboard-table">
                        <thead>
                            <tr class="text-muted small text-uppercase" style="border-bottom: 2px solid rgba(255,255,255,0.05); background-color: rgba(0,0,0,0.1);">
                                <th style="width: 60px;" class="text-center">ID</th>
                                <th style="width: 90px;" class="text-center"><i class="fas fa-users-class mr-1"></i> Sinf</th>
                                <th style="min-width: 220px;"><i class="fas fa-user-graduate mr-1"></i> O'quvchi F.I.Sh</th>
                                <th class="text-center" style="width: 140px;"><i class="fas fa-book mr-1"></i> Kitoblar soni</th>
                                <th class="text-center" style="width: 150px;"><i class="far fa-calendar-plus mr-1"></i> Berilgan sana</th>
                                <th class="text-center" style="width: 150px;"><i class="far fa-calendar-check mr-1"></i> Qabul sanasi</th>
                                <th style="min-width: 180px;"><i class="fas fa-comment-alt mr-1"></i> Izoh / Sharhlar</th>
                                <th class="text-center" style="width: 130px;">Batafsil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($records as $record)
                                @php
                                    $qabul = \Carbon\Carbon::parse($record->qabul_sana);
                                    $otganMi = $qabul->isPast();
                                @endphp
                                <tr class="{{ $otganMi ? 'row-overdue' : '' }}" style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <td class="text-muted font-weight-bold text-center" data-label="ID">#{{ $record->id }}</td>
                                    <td class="text-center" data-label="Sinf">
                                        <span class="badge badge-pill text-info bg-soft-info px-3 py-1">{{ $record->sinf }}-sinf</span>
                                    </td>
                                    <td data-label="O'quvchi">
                                        <div class="text-white font-weight-bold student-name">
                                            <i class="fas fa-user-circle text-muted mr-1"></i> {{ $record->ism_familiya }}
                                        </div>
                                    </td>
                                    <td class="text-center font-weight-bold text-light" data-label="Kitoblar soni">
                                        <span class="badge badge-pill text-primary bg-soft-primary px-3 py-1 d-inline-block">{{ $record->kitoblar_soni }} dona</span>
                                    </td>
                                    <td class="text-center" data-label="Berilgan sana">
                                        <span class="small text-muted"><i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($record->berilgan_sana)->format('d.m.Y') }}</span>
                                    </td>
                                    <td class="text-center" data-label="Qabul sanasi">
                                        <span class="small {{ $otganMi ? 'text-danger font-weight-bold' : 'text-muted' }}">
                                            <i class="far fa-calendar-alt mr-1"></i> {{ $qabul->format('d.m.Y') }}
                                            @if($otganMi)
                                                <span class="overdue-tag" title="Muddati o'tgan"><i class="fas fa-exclamation-circle mr-1"></i>O'tgan</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td data-label="Izoh">
                                        <span class="small text-muted" title="{{ $record->izoh }}">{{ $record->izoh ?? 'Izoh yo‘q' }}</span>
                                    </td>
                              <td class="text-center" data-label="Batafsil">
    @if($record->is_own ?? false)
        <button type="button" class="btn-batafsil-table js-batafsil" data-id="{{ $record->id }}">
            <i class="fas fa-info-circle mr-1"></i> Batafsil
        </button>
    @else
        <button type="button" class="btn-batafsil-table btn-batafsil-disabled" disabled title="Bu yozuv sizga tegishli emas">
            <i class="fas fa-lock mr-1"></i> Batafsil
        </button>
    @endif
</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i>
                                        <h6 class="text-white mb-1">Hech qanday yozuv topilmadi</h6>
                                        <p class="mb-0">Bu mezon bo'yicha natija yo'q, filtrlarni o'zgartirib ko'ring.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Jadval sahifalash --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.06);">
                    <div class="text-muted small mb-2 mb-md-0 text-center text-md-left">
                        Ko'rsatilmoqda: <b class="text-white">{{ $records->firstItem() ?? 0 }}-{{ $records->lastItem() ?? 0 }}</b> tadan <b class="text-white">{{ $records->total() }}</b> ta yozuv
                    </div>
                    <nav aria-label="Page navigation" class="pagination-scroll-wrap">
                        @php
                            $currentPage = $records->currentPage();
                            $lastPage = $records->lastPage();
                            $isMobileUA = preg_match('/Mobi|Android|iPhone/i', request()->userAgent() ?? '');
                            $maxVisible = $isMobileUA ? 3 : 6;

                            $winStart = max(1, $currentPage - intdiv($maxVisible, 2) + 1);
                            $winEnd = $winStart + $maxVisible - 1;
                            if ($winEnd > $lastPage) {
                                $winEnd = $lastPage;
                                $winStart = max(1, $winEnd - $maxVisible + 1);
                            }

                            $extraQuery = request()->query() ? '&' . http_build_query(request()->except('page')) : '';
                        @endphp
                        <ul class="pagination pagination-sm mb-0 flex-nowrap">
                            <li class="page-item {{ $records->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link page-link-anim" href="{{ $records->previousPageUrl() ? $records->previousPageUrl() . $extraQuery : '#' }}" tabindex="-1">
                                    <i class="fas fa-chevron-left mr-1"></i> <span class="d-none d-sm-inline">Orqaga</span>
                                </a>
                            </li>

                            @if($winStart > 1)
                                <li class="page-item">
                                    <a class="page-link page-link-anim" href="{{ $records->url(1) . $extraQuery }}">1</a>
                                </li>
                                @if($winStart > 2)
                                    <li class="page-item disabled">
                                        <span class="page-link page-link-anim page-link-dots">&hellip;</span>
                                    </li>
                                @endif
                            @endif

                            @for ($page = $winStart; $page <= $winEnd; $page++)
                                <li class="page-item {{ $currentPage === $page ? 'active' : '' }}">
                                    <a class="page-link page-link-anim {{ $currentPage === $page ? 'page-link-active' : '' }}" href="{{ $records->url($page) . $extraQuery }}">{{ $page }}</a>
                                </li>
                            @endfor

                            @if($winEnd < $lastPage)
                                @if($winEnd < $lastPage - 1)
                                    <li class="page-item disabled">
                                        <span class="page-link page-link-anim page-link-dots">&hellip;</span>
                                    </li>
                                @endif
                                <li class="page-item">
                                    <a class="page-link page-link-anim" href="{{ $records->url($lastPage) . $extraQuery }}">{{ $lastPage }}</a>
                                </li>
                            @endif

                            <li class="page-item {{ $records->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link page-link-anim" href="{{ $records->nextPageUrl() ? $records->nextPageUrl() . $extraQuery : '#' }}">
                                    <span class="d-none d-sm-inline">Oldinga</span> <i class="fas fa-chevron-right ml-1"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            {{-- ============================================================= --}}
            {{-- 2) CARDLAR — UZLUKSIZ AVTOMATIK CARUSEL --}}
            {{-- Har bir 35 talik guruh — o'zining alohida, to'xtovsiz siljib --}}
            {{-- turadigan carusel "qatori". Ko'rinish oynasida bir vaqtda --}}
            {{-- taxminan 4 ta card ko'rinadi, qolganlari asta-sekin kirib --}}
            {{-- keladi. Sichqoncha ustiga olib borilsa yoki qo'lda bosilsa --}}
            {{-- to'xtaydi (qo'lda ham boshqarish mumkin). Mobil qurilmalarda --}}
            {{-- ham avtomatik aylanish davom etadi, karta to'liq ko'rinadi. --}}
            {{-- ============================================================= --}}
            <div id="cardViewWrap" style="display:none;">

                @if($recordChunks->count())
                    <div class="marquee-toolbar">
                        <span class="marquee-hint"><i class="fas fa-info-circle mr-1"></i> <span class="d-none d-sm-inline">Sichqonchani ustiga olib boring yoki tugmani bosing — to'xtaydi</span><span class="d-inline d-sm-none">Barmog'ingiz bilan bosib turing — to'xtaydi</span></span>
                        <button type="button" class="marquee-toggle-btn" id="marqueeToggleBtn">
                            <i class="fas fa-pause" id="marqueeToggleIcon"></i>
                            <span id="marqueeToggleText">To'xtatish</span>
                        </button>
                    </div>

                    @foreach($recordChunks as $chunkIndex => $chunk)
                        <div class="marquee-row-wrap {{ $chunkIndex > 0 ? 'mt-4' : '' }}" data-marquee-row>
                            <div class="marquee-fade marquee-fade-left"></div>
                            <div class="marquee-fade marquee-fade-right"></div>
                            <div class="marquee-track" data-marquee-track style="animation-duration: {{ max(22, $chunk->count() * 3.5) }}s;">
                                @for ($rep = 0; $rep < 2; $rep++)
                                    @foreach($chunk as $record)
                                        @php
                                            $qabul = \Carbon\Carbon::parse($record->qabul_sana);
                                            $berilgan = \Carbon\Carbon::parse($record->berilgan_sana);
                                            $otganMi = $qabul->isPast();
                                        @endphp
                                        <div class="record-card {{ $otganMi ? 'record-card-overdue' : '' }}" @if($rep > 0) aria-hidden="true" @endif>
                                            <div class="record-card-top">
                                                <span class="record-id">#{{ $record->id }}</span>
                                                <span class="badge badge-pill text-info bg-soft-info px-2 py-1">{{ $record->sinf }}-sinf</span>
                                            </div>

                                            <div class="record-card-name" title="{{ $record->ism_familiya }}">
                                                <i class="fas fa-user-circle text-muted mr-2"></i>{{ $record->ism_familiya }}
                                            </div>

                                            <div class="record-card-books">
                                                <div class="record-books-icon"><i class="fas fa-book"></i></div>
                                                <div>
                                                    <div class="record-books-count">{{ $record->kitoblar_soni }} dona</div>
                                                    <div class="record-books-label">Kitoblar soni</div>
                                                </div>
                                            </div>

                                            <div class="record-card-dates">
                                                <div class="record-date-item">
                                                    <i class="far fa-calendar-plus mr-1"></i>
                                                    <span class="record-date-label">Berilgan:</span> {{ uzbekSana($berilgan, $oyNomlari) }}
                                                </div>
                                                <div class="record-date-item {{ $otganMi ? 'text-danger' : '' }}">
                                                    <i class="far fa-calendar-check mr-1"></i>
                                                    <span class="record-date-label">Qabul:</span> {{ uzbekSana($qabul, $oyNomlari) }}
                                                    @if($otganMi)
                                                        <span class="overdue-tag" title="Muddati o'tgan">O'tgan</span>
                                                    @endif
                                                </div>
                                            </div>

 <div class="record-card-footer">
    @if($record->is_own ?? false)
        <button type="button" class="btn-batafsil-card js-batafsil" data-id="{{ $record->id }}">
            <i class="fas fa-info-circle"></i> Batafsil <i class="fas fa-chevron-right"></i>
        </button>
    @else
        <button type="button" class="btn-batafsil-card btn-batafsil-disabled" disabled title="Bu yozuv sizga tegishli emas">
            <i class="fas fa-lock"></i> Batafsil
        </button>
    @endif
</div>
                                        </div>
                                    @endforeach
                                @endfor
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i>
                        <h6 class="text-white mb-1">Hech qanday yozuv topilmadi</h6>
                        <p class="mb-0">Bu mezon bo'yicha natija yo'q, filtrlarni o'zgartirib ko'ring.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

</div>

{{-- ============================================================ --}}
{{-- BATAFSIL MODALI — qaysi kitoblar berilgani (AJAX orqali alohida --}}
{{-- fayldan: admin/books/partials/school-details-content.blade.php) --}}
{{-- ============================================================ --}}
<div class="custom-modal-overlay" id="batafsilModal">
    <div class="custom-modal-box custom-modal-details">
        <button type="button" class="custom-modal-close" id="batafsilCloseBtn"><i class="fas fa-times"></i></button>
        <div id="batafsilModalBody">
            <div class="text-center py-5 text-muted">
                <i class="fas fa-spinner fa-spin mb-2" style="font-size: 22px;"></i>
                <p class="mb-0 small">Yuklanmoqda...</p>
            </div>
        </div>
    </div>
</div>

<style>




    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }
    .bg-soft-warning { background-color: rgba(246, 194, 62, 0.15) !important; }
    .bg-soft-success { background-color: rgba(28, 200, 138, 0.15) !important; }

    /* ==== Sarlavha bloki ==== */
    .sch-page-header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        background: linear-gradient(135deg, #111827, #1a2436);
        border-radius: 16px;
        padding: 18px 22px;
        border: 1px solid rgba(255,255,255,0.06);
    }



.btn-batafsil-disabled {
    background-image: none !important;
    background-color: rgba(255,255,255,0.05) !important;
    color: #6b7280 !important;
    cursor: not-allowed !important;
    box-shadow: none !important;
    opacity: 0.6;
}
.btn-batafsil-disabled:hover {
    transform: none !important;
    box-shadow: none !important;
    filter: none !important;
}

    .sch-page-header-icon {
        width: 52px; height: 52px; flex-shrink: 0;
        border-radius: 14px;
        background: rgba(78, 115, 223, 0.15);
        color: #4dabf7;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
    }

    /* ==== Rejim almashtirish tugmalari ==== */
    .form-mode-toggle { display: flex; background: #1e293b; border-radius: 12px; padding: 4px; gap: 4px; width: 100%; max-width: 260px; }
    .form-mode-btn {
        flex: 1;
        background: transparent; border: none; color: #9ca3af;
        padding: 9px 16px; border-radius: 9px; cursor: pointer;
        font-size: 13.5px; font-weight: 700; transition: all 0.25s ease;
        white-space: nowrap;
    }
    .form-mode-btn:hover { color: #cbd5e1; }
    .form-mode-btn.active {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff;
    }

    /* ==== Jadval ==== */
    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; transition: all 0.2s ease; }
    .table-dark.table-bordered th, .table-dark.table-bordered td { border-color: rgba(255, 255, 255, 0.08) !important; }
    .row-overdue { box-shadow: inset 3px 0 0 0 #e74c3c; background-color: rgba(220, 53, 69, 0.05); }
    .dashboard-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%; background-color: #111827; border-radius: 8px; }
    .dashboard-table { width: 100%; table-layout: fixed; }
    .dashboard-table td, .dashboard-table th { word-wrap: break-word; white-space: normal !important; }
    .student-name { white-space: normal; line-height: 1.3; }
    .table td, .table th { padding: 0.75rem !important; vertical-align: middle !important; }

    .btn-batafsil-table {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        border: none;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
        padding: 7px 14px;
        border-radius: 20px;
        cursor: pointer;
        white-space: nowrap;
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .btn-batafsil-table:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(78, 115, 223, 0.4);
        filter: brightness(1.08);
    }

    /* ==== Muddati o'tgan belgisi ==== */
    .overdue-tag {
        display: inline-block;
        margin-left: 6px;
        font-size: 10.5px;
        font-weight: 700;
        padding: 1px 8px;
        border-radius: 10px;
        background: rgba(220, 53, 69, 0.18);
        color: #f87171;
        vertical-align: middle;
    }

    /* ==== Statistika kartalari ==== */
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

    /* ==== CARUSEL BOSHQARUV PANELI ==== */
    .marquee-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
    }
    .marquee-hint { font-size: 12px; color: #6b7280; }
    .marquee-toggle-btn {
        display: flex; align-items: center; gap: 8px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.08);
        color: #cbd5e1;
        font-weight: 700; font-size: 12.5px;
        padding: 7px 16px; border-radius: 20px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .marquee-toggle-btn:hover {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff;
        border-color: transparent;
    }

    /* ==== UZLUKSIZ AVTOMATIK CARUSEL (marquee) ==== */
    /* Bu qator endi mobilda ham override qilinmaydi — telefon va */
    /* desktopda bir xil tarzda uzluksiz avtomatik harakatlanadi.  */
    .marquee-row-wrap {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
    }
    .marquee-track {
        display: flex;
        gap: 16px;
        width: max-content;
        animation-name: marquee-scroll;
        animation-timing-function: linear;
        animation-iteration-count: infinite;
        will-change: transform;
    }
    /* Sichqoncha ustiga borilganda yoki .is-paused klassi bo'lsa to'xtaydi */
    .marquee-row-wrap:hover .marquee-track,
    .marquee-row-wrap.is-paused .marquee-track {
        animation-play-state: paused;
    }
    @keyframes marquee-scroll {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    /* Chetlarda yumshoq "fade" effekt — cardlar chetdan kirib-chiqishi tabiiy ko'rinsin */
    .marquee-fade {
        position: absolute;
        top: 0; bottom: 0;
        width: 60px;
        z-index: 3;
        pointer-events: none;
    }
    .marquee-fade-left { left: 0; background: linear-gradient(90deg, #111827, transparent); }
    .marquee-fade-right { right: 0; background: linear-gradient(270deg, #111827, transparent); }

    /* ==== O'quvchi kartalari (carusel ichida) ==== */
    .record-card {
        background: #1e293b;
        border-radius: 14px;
        padding: 16px 18px;
        border: 1px solid rgba(255,255,255,0.06);
        width: 240px;
        flex: 0 0 240px;
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .record-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
        border-color: rgba(77, 171, 247, 0.25);
    }
    .record-card-overdue {
        box-shadow: inset 3px 0 0 0 #e74c3c;
        background-color: rgba(220, 53, 69, 0.04);
    }

    .record-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .record-id { color: #6b7280; font-weight: 700; font-size: 12px; }

    .record-card-name {
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 12px;
        white-space: normal;
        line-height: 1.3;
        min-height: 36px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .record-card-books {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(78, 115, 223, 0.08);
        border: 1px solid rgba(78, 115, 223, 0.15);
        border-radius: 10px;
        padding: 8px 10px;
        margin-bottom: 12px;
    }
    .record-books-icon {
        width: 32px; height: 32px; flex-shrink: 0;
        border-radius: 9px;
        background: rgba(78, 115, 223, 0.18);
        color: #8fb4ff;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px;
    }
    .record-books-count { color: #fff; font-weight: 800; font-size: 14px; }
    .record-books-label { color: #8b93a3; font-size: 9.5px; text-transform: uppercase; font-weight: 700; }

    .record-card-dates {
        display: flex;
        flex-direction: column;
        gap: 5px;
        font-size: 11.5px;
        color: #9ca3af;
        margin-bottom: 12px;
    }
    .record-date-label { color: #6b7280; font-weight: 700; }
    .record-date-item.text-danger { color: #f87171; font-weight: 700; }
    .record-date-item.text-danger .record-date-label { color: #f87171; }

    .record-card-footer {
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid rgba(255,255,255,0.06);
    }
    .btn-batafsil-card {
        width: 100%;
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        border: none;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
        padding: 8px 12px;
        border-radius: 9px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .btn-batafsil-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(78, 115, 223, 0.4);
        filter: brightness(1.08);
    }
    .btn-batafsil-card:active { transform: translateY(0) scale(0.97); }

    /* ==== TELEFON: har bir card konteynerning deyarli to'liq enini oladi ==== */
    /* Shu tufayli bir vaqtning o'zida faqat BITTA karta to'liq ko'rinadi, */
    /* qolganlari carusel animatsiyasi bilan chapdan o'ngga siljib o'tadi. */
    @media (max-width: 767px) {
        .record-card { width: calc(100vw - 64px); flex: 0 0 calc(100vw - 64px); max-width: 340px; }
        .marquee-fade { width: 18px; }
    }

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

    /* ==== Tugmalar (btn-anim) ==== */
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
    .btn-anim:active { transform: translateY(0px) scale(0.97); }

    .icon-pulse { display: inline-block; animation: pulse 2.5s ease-in-out infinite; }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.15); }
    }

    /* ==== Sahifalash (pagination) ==== */
    .pagination-scroll-wrap { max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .page-link-anim {
        background-color: #374151;
        color: #cbd5e1;
        border: none;
        margin: 0 3px;
        border-radius: 8px !important;
        transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
    }
    .page-link-anim:hover {
        background-color: #4dabf7;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        text-decoration: none;
    }
    .page-item.disabled .page-link-anim {
        background-color: #1f2937;
        color: #6b7280;
        pointer-events: none;
        box-shadow: none;
        transform: none;
    }
    .page-link-active {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff !important;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(78, 115, 223, 0.4);
    }
    .page-link-dots {
        background-color: transparent !important;
        box-shadow: none !important;
        cursor: default;
        color: #6b7280;
    }

    /* ==== Batafsil modali ==== */
    .custom-modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.75);
        backdrop-filter: blur(3px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .custom-modal-overlay.show {
        display: flex;
        animation: modalFadeIn 0.2s ease-out;
    }
    @keyframes modalFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .custom-modal-box {
        background: #111827;
        border-radius: 16px;
        border: 1px solid rgba(255,255,255,0.08);
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        width: 100%;
        animation: modalPopIn 0.22s ease-out;
        position: relative;
    }
    @keyframes modalPopIn {
        from { opacity: 0; transform: scale(0.92) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .custom-modal-details {
        max-width: 900px;
        width: 94vw;
        height: 90vh;
        max-height: 900px;
        padding: 32px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }
    .custom-modal-details::-webkit-scrollbar { width: 8px; }
    .custom-modal-details::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 10px; }

    @media (max-width: 767px) {
        .custom-modal-details {
            width: 100vw;
            height: 100vh;
            max-height: 100vh;
            max-width: 100vw;
            border-radius: 0;
            padding: 20px 16px;
        }
    }
    .custom-modal-close {
        position: absolute;
        top: 14px; right: 14px;
        width: 32px; height: 32px;
        border-radius: 50%;
        border: none;
        background: rgba(255,255,255,0.06);
        color: #9ca3af;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .custom-modal-close:hover { background: rgba(255,255,255,0.12); color: #fff; }

    /* ================================================================ */
    /* ==================  MOBIL (telefon) MOSLASHUV  ================= */
    /* ================================================================ */
    @media (max-width: 767px) {
        .container.py-4 { padding-left: 10px; padding-right: 10px; }

        .sch-page-header { padding: 14px 16px; border-radius: 14px; }
        .sch-page-header-icon { width: 42px; height: 42px; font-size: 18px; border-radius: 12px; }
        .sch-page-header h4 { font-size: 17px; }
        .sch-page-header p { font-size: 12px; }

        .stat-card { padding: 12px !important; }
        .stat-card .h4 { font-size: 18px; }
        .stat-card .small { font-size: 10.5px; }
        .stat-card .rounded.p-2 { padding: 8px !important; }
        .stat-card .fa-lg { font-size: 15px !important; }

        .h4-mobile { font-size: 17px; }

        .form-mode-toggle { max-width: 100%; width: 100%; margin-top: 4px; }
        .form-mode-btn { padding: 10px 10px; font-size: 12.5px; }

        form[method="GET"] { padding: 14px !important; }
        .filter-btn-row { margin-top: 6px; }
        .filter-btn-row .btn { white-space: nowrap; font-size: 13.5px; padding-left: 10px; padding-right: 10px; }

        /* ==== JADVALNI KARTA (CARD) KO'RINISHIGA O'TKAZISH ==== */
        .dashboard-table-wrap { overflow-x: visible; background-color: transparent; }
        .dashboard-table { table-layout: auto; }
        .dashboard-table thead { display: none; }
        .dashboard-table, .dashboard-table tbody { display: block; width: 100%; }
        .dashboard-table tr {
            display: block;
            width: 100%;
            background: #1e293b;
            border-radius: 14px;
            margin-bottom: 12px;
            padding: 6px 14px;
            border: 1px solid rgba(255,255,255,0.06);
        }
        .dashboard-table tr.row-overdue { background-color: rgba(220, 53, 69, 0.07); }
        .dashboard-table td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            text-align: right !important;
            padding: 10px 0 !important;
            border: none !important;
            border-bottom: 1px solid rgba(255,255,255,0.06) !important;
        }
        .dashboard-table tr td:last-child { border-bottom: none !important; }
        .dashboard-table td::before {
            content: attr(data-label);
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
            color: #6b7280;
            text-align: left;
            flex-shrink: 0;
            padding-top: 2px;
        }
        .dashboard-table td[data-label="Batafsil"] { justify-content: flex-end; }

        /* Sahifalash */
        .pagination.pagination-sm { justify-content: center; margin-top: 4px; }
        .page-link-anim { padding: .3rem .5rem; font-size: 11.5px; min-width: 30px; text-align: center; }
        .page-item { margin: 0 1px; }

        /* Carusel — mobilda ham avtomatik harakat davom etadi (marquee-scroll), */
        /* faqat toolbar (to'xtatish tugmasi) yashiriladi, chunki barmoq bilan */
        /* bosib turish (touchstart/touchend) orqali boshqariladi. */
        .marquee-toolbar { display: none; }
    }

    @media (max-width: 400px) {
        .col-6.col-md-3 .stat-card .h4 { font-size: 16px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ================================================================
    // REJIM ALMASHTIRISH: Jadval <-> Cardlar (carusel)
    // ================================================================
    const btnTableMode = document.getElementById('btnTableMode');
    const btnCardMode = document.getElementById('btnCardMode');
    const tableViewWrap = document.getElementById('tableViewWrap');
    const cardViewWrap = document.getElementById('cardViewWrap');

    function activateTableMode() {
        btnTableMode.classList.add('active');
        btnCardMode.classList.remove('active');
        tableViewWrap.style.display = 'block';
        cardViewWrap.style.display = 'none';
    }

    function activateCardMode() {
        btnCardMode.classList.add('active');
        btnTableMode.classList.remove('active');
        cardViewWrap.style.display = 'block';
        tableViewWrap.style.display = 'none';
    }

    if (btnTableMode && btnCardMode) {
        btnTableMode.addEventListener('click', activateTableMode);
        btnCardMode.addEventListener('click', activateCardMode);
    }

    // ================================================================
    // UZLUKSIZ AVTOMATIK CARUSEL (marquee) — har qator o'z holicha,
    // to'xtovsiz chapga siljib turadi (desktop ham, telefon ham).
    // Sichqoncha ustiga borilganda yoki "To'xtatish" tugmasi bosilganda
    // hammasi to'xtaydi (qo'lda boshqarish). Telefonda barmoq bilan
    // bosib turilganda ham to'xtaydi, qo'yib yuborilsa davom etadi.
    // Cardlar ikki marta takrorlanib chiqarilgani uchun -50% ga siljish
    // natijasida uzilishsiz, cheksiz aylanadi.
    // ================================================================
    const marqueeRows = document.querySelectorAll('[data-marquee-row]');
    const marqueeToggleBtn = document.getElementById('marqueeToggleBtn');
    const marqueeToggleIcon = document.getElementById('marqueeToggleIcon');
    const marqueeToggleText = document.getElementById('marqueeToggleText');
    let marqueeManuallyPaused = false;

    if (marqueeToggleBtn) {
        marqueeToggleBtn.addEventListener('click', function () {
            marqueeManuallyPaused = !marqueeManuallyPaused;

            marqueeRows.forEach(function (row) {
                row.classList.toggle('is-paused', marqueeManuallyPaused);
            });

            if (marqueeManuallyPaused) {
                marqueeToggleIcon.className = 'fas fa-play';
                marqueeToggleText.textContent = 'Davom ettirish';
            } else {
                marqueeToggleIcon.className = 'fas fa-pause';
                marqueeToggleText.textContent = "To'xtatish";
            }
        });
    }

    // Telefonda barmoq bilan bosib turilganda ham to'xtasin, qo'yib
    // yuborilganda (agar qo'lda to'xtatilmagan bo'lsa) qayta davom etsin
    marqueeRows.forEach(function (row) {
        row.addEventListener('touchstart', function () {
            row.classList.add('is-paused');
        }, { passive: true });
        row.addEventListener('touchend', function () {
            if (!marqueeManuallyPaused) {
                setTimeout(function () { row.classList.remove('is-paused'); }, 800);
            }
        }, { passive: true });
    });

    // ================================================================
    // BATAFSIL MODALI (AJAX orqali alohida fayldan yuklanadi)
    // Jadval va Card ko'rinishidagi barcha ".js-batafsil" tugmalari uchun umumiy
    // ================================================================
    const batafsilModal = document.getElementById('batafsilModal');
    const batafsilModalBody = document.getElementById('batafsilModalBody');
    const batafsilCloseBtn = document.getElementById('batafsilCloseBtn');

    function openBatafsilModal(id) {
        batafsilModal.classList.add('show');
        batafsilModalBody.innerHTML = `
            <div class="text-center py-5 text-muted">
                <i class="fas fa-spinner fa-spin mb-2" style="font-size: 22px;"></i>
                <p class="mb-0 small">Yuklanmoqda...</p>
            </div>`;

        fetch('/books/school/' + id + '/details', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function (res) {
                if (!res.ok) throw new Error('Ma\'lumotni yuklab bo\'lmadi');
                return res.text();
            })
            .then(function (html) {
                batafsilModalBody.innerHTML = html;
            })
            .catch(function () {
                batafsilModalBody.innerHTML = `
                    <div class="text-center py-5 text-danger">
                        <i class="fas fa-exclamation-circle mb-2" style="font-size: 22px;"></i>
                        <p class="mb-0 small">Ma'lumotni yuklashda xatolik yuz berdi.</p>
                    </div>`;
            });
    }

    function closeBatafsilModal() {
        batafsilModal.classList.remove('show');
    }

    document.querySelectorAll('.js-batafsil').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openBatafsilModal(this.dataset.id);
        });
    });

    batafsilCloseBtn.addEventListener('click', closeBatafsilModal);
    batafsilModal.addEventListener('click', function (e) {
        if (e.target === batafsilModal) closeBatafsilModal();
    });
});
</script>

@endsection