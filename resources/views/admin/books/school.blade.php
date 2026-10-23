@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Sarlavha bloki --}}
    <div class="sch-page-header mb-4">
        <div class="sch-page-header-icon"><i class="fas fa-school"></i></div>
        <div>
            <h4 class="mb-1 text-white font-weight-bold">Maktab Darsliklari</h4>
            <p class="text-muted mb-0">O'quvchilarga 1 o'quv yiliga berilgan dars kitoblari ro'yxati va nazorati</p>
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

            {{-- Sarlavha va amal tugmalari --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h3 class="mb-1 font-weight-bold text-white h4-mobile">
                        <i class="fas fa-list text-primary mr-2 icon-pulse"></i> Yozuvlar ro'yxati
                    </h3>
                    <p class="text-muted small mb-0">Barcha o'quvchilarga berilgan dars kitoblari va ularning holati</p>
                </div>
                <div class="header-actions-wrap d-flex gap-3 flex-wrap">
                    <a href="{{ route('admin.school.export', request()->query()) }}" class="btn btn-outline-success rounded-pill px-4 py-2 btn-anim header-action-btn">
                        <i class="fas fa-file-excel mr-2 icon-bounce-small"></i>
                        <span class="d-none d-sm-inline">Excel yuklash</span><span class="d-inline d-sm-none">Excel</span>
                    </a>
                    <a href="{{ route('admin.school.create') }}" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new header-action-btn">
                        <i class="fas fa-hand-holding text-white mr-2 icon-rotate-hover"></i>
                        <span class="d-none d-sm-inline">Dars Kitoblarni O'quvchilarga Berish</span><span class="d-inline d-sm-none">Kitob berish</span>
                    </a>
                </div>
            </div>

            {{-- 3. Qidiruv va filtrlar --}}
            <form method="GET" action="{{ route('admin.school.index') }}" class="mb-4 p-3 rounded shadow-sm" style="background: #1e293b;">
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
                        <a href="{{ route('admin.school.index') }}" class="btn btn-secondary btn-anim ml-2" title="Tozalash"><i class="fas fa-redo"></i></a>
                    </div>
                </div>
            </form>

            {{-- 4. Jadval --}}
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
                            <th class="text-center" style="width: 150px;">Vazifalar</th>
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
                                    <span class="badge badge-pill text-primary bg-soft-primary px-3 py-1 d-inline-block mb-1">{{ $record->kitoblar_soni }} dona</span>
                                    <br>
                                    <button type="button"
                                        class="btn-batafsil"
                                        data-id="{{ $record->id }}"
                                        data-name="{{ $record->ism_familiya }}"
                                        data-sinf="{{ $record->sinf }}">
                                        Batafsil <i class="fas fa-chevron-right"></i>
                                    </button>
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
                                <td class="text-center" data-label="Vazifalar">
                                    <div class="action-cell-row">
                                        <a href="{{ route('admin.school.edit', $record->id) }}" class="action-btn-icon action-btn-edit" title="Tahrirlash">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button"
                                            class="action-btn-icon action-btn-delete btn-delete-trigger"
                                            title="O'chirish"
                                            data-name="{{ $record->ism_familiya }}"
                                            data-url="{{ route('admin.school.destroy', $record->id) }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i>
                                    <h6 class="text-white mb-1">Hech qanday yozuv topilmadi</h6>
                                    <p class="mb-0">Bu mezon bo‘yicha natija yo‘q, filtrlarni o'zgartirib ko'ring.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Sahifalash --}}
        <div class="card-footer border-0 p-3" style="border-radius: 0 0 16px 16px; background-color: #1f2937 !important;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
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
    </div>

    {{-- 5. Kelgan kitoblar bo'limi --}}
    @if((isset($fanFondlari) && $fanFondlari->count()) || (isset($fanFondlariSummary) && $fanFondlariSummary->count()))
        <div class="card text-white border-0 shadow-sm mt-4" style="border-radius: 16px; background-color: #111827;">
            <div class="card-body p-3 p-md-4">
                <span class="section-label mb-2 d-inline-block"><i class="fas fa-inbox mr-1"></i> Kelgan kitoblar</span>
                <h5 class="text-white font-weight-bold mb-3">
                    <i class="fas fa-book-open text-primary mr-2"></i> Davlat tomonidan kelgan o'quv kitoblari
                </h5>

                @if(isset($fanFondlari) && $fanFondlari->count())
                    <p class="small text-muted mb-3">
                        Har bir sinf uchun davlat tomonidan kelgan kitoblarning fan bo'yicha holati. Kerakli sinfni tanlang.
                    </p>
                    <div class="sinf-tabs mb-3" id="kelganSinfTabs">
                        <button type="button" class="sinf-tab active" data-sinf="all">Barchasi</button>
                        @for ($i = 1; $i <= 11; $i++)
                            <button type="button" class="sinf-tab" data-sinf="{{ $i }}">{{ $i }}-sinf</button>
                        @endfor
                    </div>
                    <div class="row" id="kelganFondRow">
                        @foreach($fanFondlari as $fan)
                            <div class="col-6 col-md-3 mb-3 fan-fond-col kelgan-fond-item" data-sinf="{{ $fan->sinf }}">
                                <div class="p-3 rounded border-0 shadow-sm stat-card fan-fond-card" style="background: #1e293b; color: #fff;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="small text-muted text-uppercase font-weight-bold">{{ $fan->fan_nomi }} <span class="text-muted" style="font-weight:400;">({{ $fan->sinf }}-sinf)</span></div>
                                        <div class="rounded p-2 bg-soft-primary"><i class="fas fa-book text-primary"></i></div>
                                    </div>
                                    <div class="h5 mb-1 font-weight-bold">{{ $fan->umumiy_soni }} dona</div>
                                    <div class="small">
                                        <span class="text-info">{{ $fan->taqsimlangan }} berildi</span>
                                        &middot;
                                        <span class="{{ $fan->qoldiq <= 0 ? 'text-danger font-weight-bold' : 'text-success' }}">{{ $fan->qoldiq }} qoldi</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="col-12" id="kelganNoResult" style="display:none;">
                            <p class="text-center text-muted py-3 mb-0">Bu sinf uchun fan fondi topilmadi.</p>
                        </div>
                    </div>
                    <nav aria-label="Kelgan kitoblar page navigation" class="mt-2">
                        <ul class="pagination pagination-sm mb-0 justify-content-center flex-wrap" id="kelganPagination"></ul>
                    </nav>
                @else
                    <p class="small text-muted mb-3">
                        Davlat tomonidan kelgan kitoblarning fan bo'yicha umumiy holati (barcha sinflar bo'yicha jamlangan).
                        Har bir fan uchun batafsil (sinf kesimida) ma'lumotni "Dars Kitoblarni O'quvchilarga Berish" sahifasida ko'rishingiz mumkin.
                    </p>
                    <div class="row" id="kelganFondRow">
                        @foreach($fanFondlariSummary as $fan)
                            <div class="col-6 col-md-3 mb-3 fan-fond-col kelgan-fond-item" data-sinf="all">
                                <div class="p-3 rounded border-0 shadow-sm stat-card fan-fond-card" style="background: #1e293b; color: #fff;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="small text-muted text-uppercase font-weight-bold">{{ $fan->fan_nomi }}</div>
                                        <div class="rounded p-2 bg-soft-primary"><i class="fas fa-book text-primary"></i></div>
                                    </div>
                                    <div class="h5 mb-1 font-weight-bold">{{ $fan->jami }} dona</div>
                                    <div class="small">
                                        <span class="text-info">{{ $fan->taqsimlangan }} berildi</span>
                                        &middot;
                                        <span class="{{ $fan->qoldiq <= 0 ? 'text-danger font-weight-bold' : 'text-success' }}">{{ $fan->qoldiq }} qoldi</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="col-12" id="kelganNoResult" style="display:none;">
                            <p class="text-center text-muted py-3 mb-0">Hech qanday ma'lumot topilmadi.</p>
                        </div>
                    </div>
                    <nav aria-label="Kelgan kitoblar page navigation" class="mt-2">
                        <ul class="pagination pagination-sm mb-0 justify-content-center flex-wrap" id="kelganPagination"></ul>
                    </nav>
                @endif
            </div>
        </div>
    @endif

</div>

{{-- ============================================================ --}}
{{-- O'CHIRISH TASDIQLASH MODALI (chiroyli, brauzer confirm() o'rniga) --}}
{{-- ============================================================ --}}
<div class="custom-modal-overlay" id="deleteConfirmModal">
    <div class="custom-modal-box custom-modal-danger">
        <div class="custom-modal-icon"><i class="fas fa-trash-alt"></i></div>
        <h5 class="text-white font-weight-bold mb-2">Yozuvni o'chirish</h5>
        <p class="text-muted mb-4">
            <b class="text-white" id="deleteConfirmName"></b> uchun yozuvni haqiqatan ham o'chirmoqchimisiz?
            Bu amalni ortga qaytarib bo'lmaydi.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="btn btn-secondary rounded-pill px-4 mr-2" id="deleteCancelBtn">Bekor qilish</button>
            <button type="button" class="btn btn-danger rounded-pill px-4" id="deleteConfirmBtn">
                <i class="fas fa-trash-alt mr-1"></i> Ha, o'chirish
            </button>
        </div>
    </div>
</div>
<form id="deleteRealForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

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
    .sch-page-header-icon {
        width: 52px; height: 52px; flex-shrink: 0;
        border-radius: 14px;
        background: rgba(78, 115, 223, 0.15);
        color: #4dabf7;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
    }

    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; transition: all 0.2s ease; }
    .table-dark.table-bordered th, .table-dark.table-bordered td { border-color: rgba(255, 255, 255, 0.08) !important; }

    /* ==== Muddati o'tgan qatorlar ==== */
    .row-overdue { box-shadow: inset 3px 0 0 0 #e74c3c; background-color: rgba(220, 53, 69, 0.05); }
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

    .dashboard-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
        background-color: #111827;
        border-radius: 8px;
    }
    .dashboard-table {
        width: 100%;
        table-layout: fixed;
    }
    .dashboard-table td, .dashboard-table th {
        word-wrap: break-word;
        white-space: normal !important;
    }

    .student-name { white-space: normal; line-height: 1.3; }
    .table td, .table th { padding: 0.75rem !important; vertical-align: middle !important; }

    /* ==== Batafsil havolasi (kitoblar soni ustunida) ==== */
    .btn-batafsil {
        background: none;
        border: none;
        color: #60a5fa;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 6px;
        cursor: pointer;
        transition: color 0.2s ease, transform 0.2s ease;
    }
    .btn-batafsil i { font-size: 10px; margin-left: 2px; transition: transform 0.2s ease; }
    .btn-batafsil:hover { color: #93c5fd; }
    .btn-batafsil:hover i { transform: translateX(3px); }

    /* ==== Vazifalar ustuni: tugmalar YONMA-YON, ikonka shaklida ==== */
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
    .action-btn-edit {
        background: linear-gradient(135deg, #f6c23e, #e0a800);
        color: #1f2937;
    }
    .action-btn-delete {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: #fff;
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

    .fan-fond-card { border: 1px dashed rgba(52, 211, 153, 0.25); }

    /* ==== "Kelgan kitoblar" bo'limi yorlig'i ==== */
    .section-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #4dabf7;
        background: rgba(77, 171, 247, 0.12);
        padding: 4px 12px;
        border-radius: 20px;
    }

    /* ==== Tugmalar ==== */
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

    .header-actions-wrap { width: auto; }
    .header-action-btn { white-space: nowrap; }

    .btn-add-new {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        border: none;
    }
    .btn-add-new:hover {
        background-image: linear-gradient(135deg, #375ac4, #4e73df);
    }

    .icon-rotate-hover { display: inline-block; transition: transform 0.3s ease; }
    .btn-anim:hover .icon-rotate-hover { transform: rotate(15deg) scale(1.15); }

    @keyframes bounceSmall {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }
    .icon-bounce-small { display: inline-block; }
    .btn-anim:hover .icon-bounce-small { animation: bounceSmall 0.6s ease infinite; }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.15); }
    }
    .icon-pulse { display: inline-block; animation: pulse 2.5s ease-in-out infinite; }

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

    /* ==== Kelgan kitoblar sinf tablari ==== */
    .sinf-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .sinf-tab {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        color: #9ca3af;
        padding: 6px 14px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 12.5px;
        font-weight: 700;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .sinf-tab:hover { color: #cbd5e1; border-color: rgba(77, 171, 247, 0.4); }
    .sinf-tab.active {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 3px 10px rgba(78, 115, 223, 0.35);
    }

    /* ==== Umumiy custom modal (delete + batafsil) ==== */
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
    .custom-modal-danger {
        max-width: 420px;
        text-align: center;
        padding: 32px 28px;
    }
    .custom-modal-icon {
        width: 60px; height: 60px;
        border-radius: 50%;
        background: rgba(231, 76, 60, 0.15);
        color: #e74c3c;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
        margin: 0 auto 16px;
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

        /* Sarlavha va tugmalar ustuni bo'yicha to'liq kenglik */
        .header-actions-wrap { flex-direction: column; width: 100%; gap: 10px !important; }
        .header-action-btn { width: 100%; text-align: center; justify-content: center; display: flex; align-items: center; font-size: 13.5px; padding-top: 12px; padding-bottom: 12px; margin-right: 0 !important; white-space: nowrap; }

        /* Filtr formasi */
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
        .dashboard-table td[data-label="Vazifalar"] { justify-content: flex-end; }
        .dashboard-table .action-cell-row { justify-content: flex-end; }
        .dashboard-table td[data-label="Kitoblar soni"] { flex-direction: column; align-items: flex-end; text-align: right !important; }
        .dashboard-table td[data-label="Kitoblar soni"]::before { align-self: flex-start; margin-bottom: 4px; }

        /* Sahifalash */
        .card-footer.p-3 { padding: 12px 10px !important; }
        .pagination.pagination-sm { justify-content: center; margin-top: 4px; }
        .page-link-anim { padding: .3rem .5rem; font-size: 11.5px; min-width: 30px; text-align: center; }
        .page-item { margin: 0 1px; }

        /* Kelgan kitoblar */
        .sinf-tab { padding: 5px 11px; font-size: 11.5px; }
        .fan-fond-card { padding: 10px !important; }
        .fan-fond-card .h5 { font-size: 15px; }
    }

    @media (max-width: 400px) {
        .col-6.col-md-3 .stat-card .h4 { font-size: 16px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ---- Kelgan kitoblar: sinf bo'yicha filtr + haqiqiy sahifalash (pagination) ----
    const kelganTabs = document.querySelectorAll('#kelganSinfTabs .sinf-tab');
    const kelganItems = document.querySelectorAll('#kelganFondRow .kelgan-fond-item');
    const kelganNoResult = document.getElementById('kelganNoResult');
    const kelganPaginationEl = document.getElementById('kelganPagination');
    const KELGAN_PER_PAGE = 8;

    let kelganCurrentSinf = 'all';
    let kelganCurrentPage = 1;

    function buildPagination(ulEl, totalItems, perPage, currentPage, onPageChange) {
        if (!ulEl) return;
        ulEl.innerHTML = '';

        const lastPage = Math.max(1, Math.ceil(totalItems / perPage));
        if (currentPage > lastPage) currentPage = lastPage;
        if (currentPage < 1) currentPage = 1;

        if (totalItems <= perPage) return;

        const maxVisible = window.innerWidth < 576 ? 3 : 6;
        let winStart = Math.max(1, currentPage - Math.floor(maxVisible / 2) + 1);
        let winEnd = winStart + maxVisible - 1;
        if (winEnd > lastPage) {
            winEnd = lastPage;
            winStart = Math.max(1, winEnd - maxVisible + 1);
        }

        function makeItem(html, opts) {
            opts = opts || {};
            const li = document.createElement('li');
            li.className = 'page-item' + (opts.disabled ? ' disabled' : '') + (opts.active ? ' active' : '');
            if (opts.dots) {
                li.innerHTML = '<span class="page-link page-link-anim page-link-dots">&hellip;</span>';
            } else {
                const a = document.createElement('a');
                a.className = 'page-link page-link-anim' + (opts.active ? ' page-link-active' : '');
                a.href = '#';
                a.innerHTML = html;
                if (!opts.disabled) {
                    a.addEventListener('click', function (e) {
                        e.preventDefault();
                        onPageChange(opts.page);
                    });
                }
                li.appendChild(a);
            }
            return li;
        }

        ulEl.appendChild(makeItem('<i class="fas fa-chevron-left mr-1"></i> Orqaga', { disabled: currentPage === 1, page: currentPage - 1 }));

        if (winStart > 1) {
            ulEl.appendChild(makeItem('1', { page: 1 }));
            if (winStart > 2) ulEl.appendChild(makeItem('', { dots: true }));
        }

        for (let p = winStart; p <= winEnd; p++) {
            ulEl.appendChild(makeItem(String(p), { page: p, active: p === currentPage }));
        }

        if (winEnd < lastPage) {
            if (winEnd < lastPage - 1) ulEl.appendChild(makeItem('', { dots: true }));
            ulEl.appendChild(makeItem(String(lastPage), { page: lastPage }));
        }

        ulEl.appendChild(makeItem('Oldinga <i class="fas fa-chevron-right ml-1"></i>', { disabled: currentPage === lastPage, page: currentPage + 1 }));
    }

    function renderKelganFond() {
        const matched = [];
        kelganItems.forEach(function (item) {
            const itemSinf = item.dataset.sinf;
            const isMatch = (kelganCurrentSinf === 'all' || itemSinf === 'all' || itemSinf === kelganCurrentSinf);
            if (isMatch) matched.push(item);
        });

        const lastPage = Math.max(1, Math.ceil(matched.length / KELGAN_PER_PAGE));
        if (kelganCurrentPage > lastPage) kelganCurrentPage = lastPage;

        const startIdx = (kelganCurrentPage - 1) * KELGAN_PER_PAGE;
        const endIdx = startIdx + KELGAN_PER_PAGE;

        kelganItems.forEach(function (item) { item.style.display = 'none'; });
        matched.slice(startIdx, endIdx).forEach(function (item) { item.style.display = ''; });

        if (kelganNoResult) {
            kelganNoResult.style.display = matched.length === 0 ? '' : 'none';
        }

        buildPagination(kelganPaginationEl, matched.length, KELGAN_PER_PAGE, kelganCurrentPage, function (page) {
            kelganCurrentPage = page;
            renderKelganFond();
        });
    }

    kelganTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            kelganTabs.forEach(function (t) { t.classList.remove('active'); });
            this.classList.add('active');
            kelganCurrentSinf = this.dataset.sinf;
            kelganCurrentPage = 1;
            renderKelganFond();
        });
    });

    if (kelganItems.length) {
        renderKelganFond();
    }

    // ================================================================
    // O'CHIRISH TASDIQLASH MODALI
    // ================================================================
    const deleteModal = document.getElementById('deleteConfirmModal');
    const deleteNameEl = document.getElementById('deleteConfirmName');
    const deleteRealForm = document.getElementById('deleteRealForm');
    const deleteCancelBtn = document.getElementById('deleteCancelBtn');
    const deleteConfirmBtn = document.getElementById('deleteConfirmBtn');

    function openDeleteModal(name, url) {
        deleteNameEl.textContent = '"' + name + '"';
        deleteRealForm.setAttribute('action', url);
        deleteModal.classList.add('show');
    }
    function closeDeleteModal() {
        deleteModal.classList.remove('show');
    }

    document.querySelectorAll('.btn-delete-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openDeleteModal(this.dataset.name, this.dataset.url);
        });
    });

    deleteCancelBtn.addEventListener('click', closeDeleteModal);
    deleteConfirmBtn.addEventListener('click', function () {
        deleteRealForm.submit();
    });
    deleteModal.addEventListener('click', function (e) {
        if (e.target === deleteModal) closeDeleteModal();
    });

    // ================================================================
    // BATAFSIL MODALI (AJAX orqali alohida fayldan yuklanadi)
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

        fetch('/admin/school/' + id + '/details', {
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

    document.querySelectorAll('.btn-batafsil').forEach(function (btn) {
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