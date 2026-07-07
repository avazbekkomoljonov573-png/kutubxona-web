@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- 1. Statistika panellari --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Jami yozuvlar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $records->total() }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-clipboard-list text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Berilgan kitoblar (dona)</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $totalBerilgan ?? 0 }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="fas fa-book-reader text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Qaytarilgan</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $qaytarilganCount ?? 0 }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-success"><i class="fas fa-undo-alt text-success fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Muddati o'tgan</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $muddatiOtganCount ?? 0 }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-warning"><i class="fas fa-exclamation-triangle text-warning fa-lg"></i></div>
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

    {{-- 2. Asosiy karta --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">

            {{-- Sarlavha va amal tugmalari --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h3 class="mb-1 font-weight-bold text-white">
                        <i class="fas fa-school text-primary mr-2 icon-pulse"></i> Maktab Darsliklari
                    </h3>
                    <p class="text-muted small mb-0">O'quvchilarga berilgan dars kitoblari ro'yxati va nazorati</p>
                </div>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('admin.school.export', request()->query()) }}" class="btn btn-outline-success rounded-pill px-4 py-2 btn-anim mr-2">
                        <i class="fas fa-file-excel mr-2 icon-bounce-small"></i> Excel yuklash
                    </a>
                    <a href="{{ route('admin.school.create') }}" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new">
                        <i class="fas fa-hand-holding text-white mr-2 icon-rotate-hover"></i> Dars Kitoblarni O'quvchilarga Berish
                    </a>
                </div>
            </div>

            {{-- 3. Qidiruv va filtrlar --}}
            <form method="GET" action="{{ route('admin.school.index') }}" class="mb-4 p-3 rounded shadow-sm" style="background: #1e293b;">
                <div class="row align-items-end">
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">O'quvchi F.I.Sh</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Ism familiya bo'yicha qidirish...">
                        </div>
                    </div>
                    <div class="col-md-2 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Sinf</label>
                        <select name="sinf" class="form-control bg-dark text-white border-secondary input-anim">
                            <option value="">Barchasi</option>
                            @for ($i = 1; $i <= 11; $i++)
                                <option value="{{ $i }}" {{ request('sinf') == $i ? 'selected' : '' }}>{{ $i }}-sinf</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Berilgan sana</label>
                        <input type="date" name="berilgan_sana" value="{{ request('berilgan_sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-md-2 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qabul sana</label>
                        <input type="date" name="qabul_sana" value="{{ request('qabul_sana') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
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
                            <th class="text-center" style="width: 130px;"><i class="fas fa-book mr-1"></i> Kitoblar soni</th>
                            <th class="text-center" style="width: 150px;"><i class="far fa-calendar-plus mr-1"></i> Berilgan sana</th>
                            <th class="text-center" style="width: 150px;"><i class="far fa-calendar-check mr-1"></i> Qabul sanasi</th>
                            <th style="min-width: 180px;"><i class="fas fa-comment-alt mr-1"></i> Izoh / Sharhlar</th>
                            <th class="text-center" style="width: 150px;">Vazifalar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td class="text-muted font-weight-bold text-center">#{{ $record->id }}</td>
                                <td class="text-center">
                                    <span class="badge badge-pill text-info bg-soft-info px-3 py-1">{{ $record->sinf }}-sinf</span>
                                </td>
                                <td>
                                    <div class="text-white font-weight-bold student-name">
                                        <i class="fas fa-user-circle text-muted mr-1"></i> {{ $record->ism_familiya }}
                                    </div>
                                </td>
                                <td class="text-center font-weight-bold text-light">
                                    <span class="badge badge-pill text-primary bg-soft-primary px-3 py-1">{{ $record->kitoblar_soni }} dona</span>
                                </td>
                                <td class="text-center">
                                    <span class="small text-muted"><i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($record->berilgan_sana)->format('d.m.Y') }}</span>
                                </td>
                                <td class="text-center">
                                    @php
                                        $qabul = \Carbon\Carbon::parse($record->qabul_sana);
                                        $otganMi = $qabul->isPast();
                                    @endphp
                                    <span class="small {{ $otganMi ? 'text-danger font-weight-bold' : 'text-muted' }}">
                                        <i class="far fa-calendar-alt mr-1"></i> {{ $qabul->format('d.m.Y') }}
                                        @if($otganMi)
                                            <i class="fas fa-exclamation-circle ml-1" title="Muddati o'tgan"></i>
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="small text-muted" title="{{ $record->izoh }}">{{ $record->izoh ?? 'Izoh yo‘q' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="action-cell">
                                        <a href="{{ route('admin.school.edit', $record->id) }}" class="btn btn-sm btn-warning action-btn text-dark mb-1" title="Tahrirlash">
                                            <i class="fas fa-edit"></i> Tahrirlash
                                        </a>
                                        <form action="{{ route('admin.school.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Haqiqatdan ham ushbu yozuvni o‘chirmoqchimisiz?')" style="display:block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger action-btn" title="O'chirish">
                                                <i class="fas fa-trash-alt"></i> O‘chirish
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-3 text-muted"></i>
                                    <p class="mb-0">Bu mezon bo‘yicha hech qanday yozuv topilmadi.</p>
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
                <div class="text-muted small mb-2 mb-md-0">
                    Ko'rsatilmoqda: <b class="text-white">{{ $records->firstItem() ?? 0 }}-{{ $records->lastItem() ?? 0 }}</b> tadan <b class="text-white">{{ $records->total() }}</b> ta yozuv
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item {{ $records->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link page-link-anim" href="{{ $records->previousPageUrl() ? $records->previousPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}" tabindex="-1">
                                <i class="fas fa-chevron-left mr-1"></i> Orqaga
                            </a>
                        </li>
                        @php
                            $start = max(1, $records->currentPage() - 2);
                            $end = min($records->lastPage(), $start + 4);
                            if ($end - $start < 4) {
                                $start = max(1, $end - 4);
                            }
                        @endphp
                        @for ($page = $start; $page <= $end; $page++)
                            <li class="page-item {{ $records->currentPage() === $page ? 'active' : '' }}">
                                <a class="page-link page-link-anim {{ $records->currentPage() === $page ? 'page-link-active' : '' }}" href="{{ $records->url($page) }}{{ request()->query() ? '&' . http_build_query(request()->except('page')) : '' }}">{{ $page }}</a>
                            </li>
                        @endfor
                        <li class="page-item {{ $records->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link page-link-anim" href="{{ $records->nextPageUrl() ? $records->nextPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}">
                                Oldinga <i class="fas fa-chevron-right ml-1"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }
    .bg-soft-warning { background-color: rgba(246, 194, 62, 0.15) !important; }
    .bg-soft-success { background-color: rgba(28, 200, 138, 0.15) !important; }

    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; transition: all 0.2s ease; }
    .table-dark.table-bordered th, .table-dark.table-bordered td { border-color: rgba(255, 255, 255, 0.08) !important; }

    .dashboard-table-wrap {
        overflow-x: visible;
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
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        filter: brightness(1.1);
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
</style>
@endsection