@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- 1. Yuqori qism: Statistika panellari --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Jami kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $totalBooks }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-primary"><i class="fas fa-book text-primary fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Maktab darsliklari</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $schoolCount }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-info"><i class="fas fa-school text-info fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Badiiy kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $fictionCount }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-warning"><i class="fas fa-feather-alt text-warning fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="p-3 rounded border-0 shadow-sm stat-card" style="background: #1e293b; color: #fff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Elektron kitoblar</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $electronicCount }}</div>
                    </div>
                    <div class="rounded p-2 bg-soft-success"><i class="fas fa-laptop text-success fa-lg"></i></div>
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

    {{-- 2. Asosiy Boshqaruv paneli (Filtrlar va Jadval) --}}
    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827; width: 100%;">
        <div class="card-body p-4">

            {{-- Sarlavha va Harakat tugmalari --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h4 class="mb-1 font-weight-bold text-white">
                        <i class="fas fa-layer-group text-primary mr-2"></i> Raqamli Kutubxona Fondi
                    </h4>
                    <p class="text-muted small mb-0">Mavjud kitoblar ro'yxati, filtrlash va tezkor amallar paneli</p>
                </div>
                <div class="d-flex gap-3 flex-wrap">
                    {{-- Excelga yuklash --}}
                    <a href="{{ route('admin.books.export', request()->query()) }}" class="btn btn-outline-success rounded-pill px-4 py-2 btn-anim mr-2">
                        <i class="fas fa-file-excel mr-2 icon-bounce-small"></i> Excel yuklash
                    </a>
                    {{-- Yangi kitob qo'shish --}}
                    <a href="{{ route('admin.books.create') }}" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new">
                        <i class="fas fa-plus mr-2 icon-rotate-hover"></i> Yangi Kitob Qo'shish
                    </a>
                </div>
            </div>

            {{-- 3. Mukammal Qidiruv va Filtrlar Tizimi --}}
            <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-4 bg-dark-light p-3 rounded shadow-sm" style="background: #1e293b;">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Kitob nomi yoki Muallif</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Qidirish...">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Janr / Turkum</label>
                        <select name="turi" class="form-control bg-dark text-white border-secondary input-anim">
                            <option value="">Barchasi</option>
                            <option value="darslik" {{ request('turi') == 'darslik' ? 'selected' : '' }}>Maktab darsliklari</option>
                            <option value="badiiy" {{ request('turi') == 'badiiy' ? 'selected' : '' }}>Badiiy kitoblar</option>
                            <option value="elektron" {{ request('turi') == 'elektron' ? 'selected' : '' }}>Elektron kitoblar</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Qo'shilgan vaqti</label>
                        <input type="date" name="date" value="{{ request('date') }}" class="form-control bg-dark text-white border-secondary input-anim">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-block btn-info btn-anim"><i class="fas fa-filter mr-1"></i> Saralash</button>
                    </div>
                </div>
            </form>

            {{-- 4. Yangilangan Kitoblar Jadvali --}}
            <div class="table-responsive dashboard-table-wrap">
                <table class="table table-dark table-hover table-bordered align-middle mb-0 dashboard-table">
                    <thead>
                        <tr class="text-muted small text-uppercase" style="border-bottom: 2px solid rgba(255,255,255,0.05); background-color: rgba(0,0,0,0.1);">
                            <th style="width: 60px;" class="text-center">ID</th>
                            <th style="min-width: 200px;">Kitob nomi</th>
                            <th style="width: 90px;" class="text-center">Kitob rasmi</th>
                            <th class="text-center" style="width: 100px;">Kelgan nusxa</th>
                            <th class="text-center" style="width: 100px;">Joriy nusxa</th>
                            <th style="width: 140px;" class="text-center">Vaqti</th>
                            <th style="width: 150px;" class="text-center">Janri</th>
                            <th style="min-width: 180px;">Izoh / Sharhlar</th>
                            <th class="text-center" style="width: 150px;">Vazifalar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td class="text-muted font-weight-bold text-center">#{{ $book->id }}</td>
                                <td>
                                    <div class="text-white font-weight-bold mb-0 book-title">{{ $book->nomi }}</div>
                                    <span class="text-muted small book-author"><i class="fas fa-pen-nib mr-1" style="font-size: 11px;"></i> {{ $book->muallif }}</span>
                                </td>
                                <td class="text-center">
                                    @if($book->rasm)
                                        <img src="{{ asset('storage/' . $book->rasm) }}" alt="Muqova" class="rounded shadow-sm" style="width: 45px; height: 60px; object-fit: cover; border: 1px solid rgba(255,255,255,0.1);">
                                    @else
                                        <div class="rounded d-inline-flex align-items-center justify-content-center text-muted shadow-sm" style="width: 45px; height: 60px; background: #1e293b; font-size: 10px; border: 1px solid rgba(255,255,255,0.1);">
                                            <i class="fas fa-book-open"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center font-weight-bold text-light">{{ $book->umumiy_nusxa }}</td>
                                <td class="text-center font-weight-bold">
                                    <span class="{{ $book->bosh_nusxa < 2 ? 'text-danger' : 'text-success' }}">
                                        {{ $book->bosh_nusxa }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="small text-muted"><i class="far fa-calendar-alt mr-1"></i> {{ $book->created_at ? $book->created_at->format('d.m.Y') : '-' }}</span>
                                </td>
                                <td class="text-center">
                                    @if($book->turi === 'darslik')
                                        <span class="badge badge-pill text-info bg-soft-info px-2 py-1 w-100"><i class="fas fa-graduation-cap mr-1"></i> Maktab</span>
                                    @elseif($book->turi === 'badiiy')
                                        <span class="badge badge-pill text-warning bg-soft-warning px-2 py-1 w-100"><i class="fas fa-feather mr-1"></i> Badiiy</span>
                                    @else
                                        <span class="badge badge-pill text-success bg-soft-success px-2 py-1 w-100"><i class="fas fa-laptop mr-1"></i> Elektron</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="small text-muted d-block text-truncate" style="max-width: 200px;" title="{{ $book->izoh }}">{{ $book->izoh ?? 'Izoh yo‘q' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="action-cell">
                                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-warning action-btn text-dark mb-1" title="Tahrirlash">
                                            <i class="fas fa-edit"></i> Tahrirlash
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Haqiqatdan ham ushbu kitobni o‘chirmoqchimisiz?')" style="display:block;">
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
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-3 text-muted"></i>
                                    <p class="mb-0">Bu mezon bo‘yicha hech qanday kitob topilmadi.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Sahifalash --}}
            <div class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-muted small mb-2 mb-md-0">
                    Ko‘rsatilyapti: {{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }} / {{ $books->total() }} ta yozuv
                </div>
                <div>
                    {{ $books->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Optimizatsiya qilingan CSS uslublari --}}
<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }
    .bg-soft-info { background-color: rgba(54, 185, 204, 0.15) !important; }
    .bg-soft-warning { background-color: rgba(246, 194, 62, 0.15) !important; }
    .bg-soft-success { background-color: rgba(28, 200, 138, 0.15) !important; }

    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; transition: all 0.2s ease; }
    .table-dark.table-bordered th, .table-dark.table-bordered td { border-color: rgba(255, 255, 255, 0.08) !important; }

    .dashboard-table-wrap {
        overflow-x: auto;
        width: 100%;
        background-color: #111827;
        border-radius: 8px;
    }
    .dashboard-table {
        width: 100%;
        min-width: 1050px; /* Ekran kichrayganda scroll hosil bo'lishi va ustunlar siqilib ketmasligi uchun */
    }

    .book-title { white-space: normal; line-height: 1.3; }
    .book-author { white-space: normal; }
    .table td, .table th { padding: 0.75rem !important; vertical-align: middle !important; }

    /* Tugmalarni markazlashtirish va chiroyli tartiblash */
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
    }

    /* ==== Statistika kartalari animatsiyasi ==== */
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

    /* ==== Tugmalar animatsiyasi ==== */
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
    .btn-anim:hover .icon-rotate-hover { transform: rotate(90deg); }

    @keyframes bounceSmall {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }
    .icon-bounce-small { display: inline-block; }
    .btn-anim:hover .icon-bounce-small { animation: bounceSmall 0.6s ease infinite; }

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

    /* ==== Amal tugmalari (Tahrirlash / O'chirish) ==== */
    .action-btn {
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        filter: brightness(1.1);
    }
</style>
@endsection