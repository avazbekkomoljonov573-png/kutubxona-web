@extends('layouts.app')

@section('content')
<div class="container py-4 px-3 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 header-row">
        <div class="d-flex align-items-center header-left">
            <div class="bg-primary text-white rounded p-3 mr-3 shadow-sm header-icon">
                <i class="fas fa-users fa-2x"></i>
            </div>
            <div>
                <h2 class="text-white mb-0 font-weight-bold header-title">O'quvchilar Boshqaruvi</h2>
                <p class="text-muted mb-0 header-subtitle">Tizimdan ro'yxatdan o'tgan barcha talabalar va administratorlar ro'yxati</p>
            </div>
        </div>
        <div class="header-action d-flex gap-2" style="gap: 10px;">
            <button type="button" class="btn btn-fancy btn-fancy-primary w-100" data-toggle="modal" data-target="#addUserModal">
                <span class="btn-fancy-icon"><i class="fas fa-user-plus"></i></span>
                <span>Foydalanuvchi qo'shish</span>
            </button>
            <a href="{{ route('admin.students.export', request()->query()) }}" class="btn btn-fancy btn-fancy-success w-100">
                <span class="btn-fancy-icon"><i class="fas fa-file-excel"></i></span>
                <span>Excel yuklab olish</span>
            </a>
        </div>
    </div>

    {{-- ===================== FOYDALANUVCHI QO'SHISH MODALI ===================== --}}
    <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content bg-dark text-white modal-fancy" style="background-color: #111827 !important;">
                <form action="{{ route('admin.students.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0">
                        <h5 class="modal-title font-weight-bold" id="addUserModalLabel">
                            <span class="modal-title-icon"><i class="fas fa-user-plus"></i></span> Yangi foydalanuvchi qo'shish
                        </h5>
                        <button type="button" class="close text-white close-fancy" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        @if ($errors->any())
                            <div class="alert alert-danger" style="border-radius: 8px;">
                                <ul class="mb-0 pl-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group input-fancy">
                                    <label class="text-muted small"><i class="fas fa-user mr-1"></i> Ismi</label>
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="To'liq ismini kiriting" required>
                                    <p class="input-hint">Foydalanuvchining tizimda ko'rinadigan to'liq ismi</p>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group input-fancy">
                                    <label class="text-muted small"><i class="fas fa-envelope mr-1"></i> Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="example@mail.com" required>
                                    <p class="input-hint">Tizimga kirish uchun ishlatiladigan elektron pochta</p>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group input-fancy">
                                    <label class="text-muted small"><i class="fas fa-lock mr-1"></i> Parol</label>
                                    <input type="password" name="password" class="form-control" placeholder="Kamida 6 ta belgi" required minlength="6">
                                    <p class="input-hint">Kamida 6 ta belgidan iborat bo'lishi shart</p>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group input-fancy">
                                    <label class="text-muted small"><i class="fas fa-lock mr-1"></i> Parolni tasdiqlash</label>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Parolni qayta kiriting" required minlength="6">
                                    <p class="input-hint">Yuqoridagi parol bilan bir xil bo'lishi kerak</p>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group input-fancy mb-0">
                                    <label class="text-muted small"><i class="fas fa-user-tag mr-1"></i> Rol</label>
                                    <select name="rol" class="form-control" required>
                                        <option value="student" {{ old('rol') === 'student' ? 'selected' : '' }}>Student</option>
                                        <option value="admin" {{ old('rol') === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <p class="input-hint mb-0">Admin - to'liq huquqga ega, Student - oddiy foydalanuvchi</p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-fancy btn-fancy-secondary" data-dismiss="modal">
                            <span>Bekor qilish</span>
                        </button>
                        <button type="submit" class="btn btn-fancy btn-fancy-primary">
                            <span class="btn-fancy-icon"><i class="fas fa-check"></i></span>
                            <span>Qo'shish</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- ===================== /MODAL ===================== --}}

    <div class="row mb-4">
        <div class="col-12 col-md-4 mb-3 mb-md-0">
            <div class="card bg-dark text-white border-0 shadow-sm stat-card" style="border-radius: 12px; background-color: #1e293b !important;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-info p-3 mr-3 text-white stat-icon">
                        <i class="fas fa-user-graduate fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 stat-label">Jami Ro'yxatdan o'tganlar</h6>
                        <h4 class="mb-0 font-weight-bold stat-value">{{ number_format($totalUsers) }} ta</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-3 mb-md-0">
            <div class="card bg-dark text-white border-0 shadow-sm stat-card" style="border-radius: 12px; background-color: #1e293b !important;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-success p-3 mr-3 text-white stat-icon">
                        <i class="fas fa-circle fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 stat-label">Onlayn Foydalanuvchilar</h6>
                        <h4 class="mb-0 font-weight-bold text-success stat-value">{{ number_format($onlineCount) }} ta</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card bg-dark text-white border-0 shadow-sm stat-card" style="border-radius: 12px; background-color: #1e293b !important;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-secondary p-3 mr-3 text-white stat-icon">
                        <i class="fas fa-moon fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 stat-label">Offline Foydalanuvchilar</h6>
                        <h4 class="mb-0 font-weight-bold text-muted stat-value">{{ number_format($offlineCount) }} ta</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-dark text-white border-0 shadow mb-4" style="border-radius: 14px; background-color: #111827 !important;">
        <div class="card-body p-3">
            <form action="{{ route('admin.students') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <div class="input-group input-fancy">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-secondary border-0 text-white"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="search" value="{{ old('search', request('search', $search ?? '')) }}" class="form-control" placeholder="Ism, ID yoki email bo'yicha qidirish..." style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-2 mb-md-0 input-fancy">
                    <input type="date" name="registered_at" value="{{ old('registered_at', request('registered_at', $registeredAt ?? '')) }}" class="form-control" placeholder="Ro'yxatdan o'tgan sana">
                </div>
                <div class="col-6 col-md-3 mb-2 mb-md-0 input-fancy">
                    <input type="date" name="active_at" value="{{ old('active_at', request('active_at', $activeAt ?? '')) }}" class="form-control" placeholder="So'nggi faollik sanasi">
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-fancy btn-fancy-primary btn-block w-100">
                        <span class="btn-fancy-icon"><i class="fas fa-filter"></i></span>
                        <span>Filtrlash</span>
                    </button>
                </div>
            </form>
            <p class="text-muted small mt-3 mb-0">Qidiruv: birinchi maydonga ism/ID/email, ikkinchi maydonga ro'yxatdan o'tgan sana, uchinchi maydonga esa so'nggi faollik sanasini kiriting.</p>
        </div>
    </div>

    <div class="card bg-dark text-white border-0 shadow" style="border-radius: 18px; background-color: #111827 !important;">
        <div class="card-body p-0">
            <div class="table-responsive students-table-wrap">
                <table class="table table-dark table-hover mb-0 students-table" style="background-color: #111827;">
                    <thead style="background-color: #1f2937;">
                        <tr class="text-muted border-0">
                            <th class="py-3 px-4 border-0">ID</th>
                            <th class="py-3 border-0">Ismi</th>
                            <th class="py-3 border-0">Email (Yarmi yashirin)</th>
                            <th class="py-3 border-0">Role</th>
                            <th class="py-3 border-0">Holati</th>
                            <th class="py-3 border-0">Ro'yxatdan o'tgan</th>
                            <th class="py-3 border-0">So'nggi faollik</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            @php
                                $emailParts = explode('@', $student->email);
                                $emailHidden = $emailParts[0] ? substr($emailParts[0], 0, 3) . '***@' . ($emailParts[1] ?? '') : $student->email;
                                $isOnline = $student->last_active_at && $student->last_active_at->greaterThanOrEqualTo(now()->subMinutes(5));
                                $lastActiveUz = $student->last_active_at ? $student->last_active_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : '—';
                                $registeredUz = $student->created_at ? $student->created_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : '—';
                            @endphp
                            <tr>
                                <td class="py-3 px-4 font-weight-bold text-primary" data-label="ID">#{{ $student->id }}</td>
                                <td class="py-3 font-weight-bold" data-label="Ismi">{{ $student->name }}</td>
                                <td class="py-3 text-muted" data-label="Email">{{ $emailHidden }}</td>
                                <td class="py-3" data-label="Role">
                                    <span class="badge badge-pill px-3 py-1 {{ strtolower($student->rol) === 'admin' ? 'badge-danger' : 'badge-info' }}">
                                        {{ ucfirst($student->rol ?? 'student') }}
                                    </span>
                                </td>
                                <td class="py-3" data-label="Holati">
                                    <span class="badge {{ $isOnline ? 'badge-success' : 'badge-secondary' }}">
                                        <i class="fas fa-circle mr-1"></i> {{ $isOnline ? 'Online' : 'Offline' }}
                                    </span>
                                </td>
                                <td class="py-3 text-muted" data-label="Ro'yxatdan o'tgan">{{ $registeredUz }}</td>
                                <td class="py-3 text-muted" data-label="So'nggi faollik">{{ $lastActiveUz }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-dark border-0 p-3 footer-wrap" style="border-radius: 0 0 18px 18px; background-color: #1f2937 !important;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-muted small mb-2 mb-md-0 footer-line">
                    Ko'rsatilmoqda: <b>{{ ($students->firstItem() ?? 0) }}-{{ ($students->lastItem() ?? 0) }}</b> tadan <b>{{ $totalUsers }}</b> qator bor
                </div>
                <div class="text-muted small mb-2 mb-md-0 footer-line">
                    <b>{{ $onlineCount }}</b> ta Online · <b>{{ $offlineCount }}</b> ta Offline
                </div>
                <nav aria-label="Page navigation" class="pagination-nav">
                    <ul class="pagination pagination-sm mb-0 flex-wrap justify-content-center">
                        <li class="page-item {{ $students->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link bg-secondary text-white border-0" href="{{ $students->previousPageUrl() ? $students->previousPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}" tabindex="-1">Orqaga</a>
                        </li>
                        @php
                            $start = max(1, $students->currentPage() - 2);
                            $end = min($students->lastPage(), $start + 4);
                            if ($end - $start < 4) {
                                $start = max(1, $end - 4);
                            }
                        @endphp
                        @for ($page = $start; $page <= $end; $page++)
                            <li class="page-item {{ $students->currentPage() === $page ? 'active' : '' }}">
                                <a class="page-link {{ $students->currentPage() === $page ? 'bg-primary text-white' : 'bg-secondary text-white' }} border-0" href="{{ $students->url($page) }}">{{ $page }}</a>
                            </li>
                        @endfor
                        <li class="page-item {{ $students->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link bg-secondary text-white border-0" href="{{ $students->nextPageUrl() ? $students->nextPageUrl() . '&' . http_build_query(request()->except('page')) : '#' }}">Oldinga</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control::placeholder {
        color: #9ca3af !important;
    }
    .page-link:hover {
        background-color: #4b5563 !important;
        color: #fff !important;
    }
    .pagination .page-link {
        min-width: 42px;
        text-align: center;
    }

    /* ===================== YANGI TUGMALAR DIZAYNI ===================== */
    .btn-fancy {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 22px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14.5px;
        color: #fff;
        cursor: pointer;
        overflow: hidden;
        letter-spacing: 0.2px;
        transition: transform 0.25s cubic-bezier(0.2, 0.8, 0.2, 1),
                    box-shadow 0.25s ease,
                    filter 0.25s ease;
        z-index: 1;
    }
    .btn-fancy::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, rgba(255,255,255,0.28), rgba(255,255,255,0) 60%);
        transform: translateX(-120%);
        transition: transform 0.6s ease;
        z-index: 1;
    }
    .btn-fancy:hover::before {
        transform: translateX(120%);
    }
    .btn-fancy:hover {
        transform: translateY(-3px);
        filter: brightness(1.08);
    }
    .btn-fancy:active {
        transform: translateY(-1px) scale(0.98);
    }
    .btn-fancy .btn-fancy-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.35s ease;
    }
    .btn-fancy:hover .btn-fancy-icon {
        transform: rotate(-8deg) scale(1.15);
    }
    .btn-fancy span {
        position: relative;
        z-index: 2;
    }

    .btn-fancy-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.45);
    }
    .btn-fancy-primary:hover {
        box-shadow: 0 8px 22px rgba(37, 99, 235, 0.55);
        color: #fff;
    }

    .btn-fancy-success {
        background: linear-gradient(135deg, #16a34a, #15803d);
        box-shadow: 0 4px 14px rgba(22, 163, 74, 0.45);
    }
    .btn-fancy-success:hover {
        box-shadow: 0 8px 22px rgba(22, 163, 74, 0.55);
        color: #fff;
    }

    .btn-fancy-secondary {
        background: linear-gradient(135deg, #4b5563, #374151);
        box-shadow: 0 4px 14px rgba(55, 65, 81, 0.4);
    }
    .btn-fancy-secondary:hover {
        color: #fff;
    }

    /* ===================== MODAL DIZAYNI ===================== */
    .modal-fancy {
        border-radius: 18px;
        border: 1px solid rgba(255,255,255,0.08);
        box-shadow: 0 24px 70px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.03);
        animation: modalPop 0.35s cubic-bezier(0.2, 0.8, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    .modal-fancy::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6, #60a5fa, #16a34a);
    }
    .modal-fancy .modal-header {
        padding: 1.5rem 1.75rem 0.75rem;
    }
    .modal-fancy .modal-body {
        padding: 0.5rem 1.75rem 1rem;
    }
    .modal-fancy .modal-footer {
        padding: 1rem 1.75rem 1.5rem;
    }
    @keyframes modalPop {
        from { opacity: 0; transform: scale(0.94) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-title-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(37, 99, 235, 0.18);
        color: #60a5fa;
        margin-right: 4px;
    }
    .close-fancy {
        transition: transform 0.25s ease, color 0.25s ease;
        opacity: 0.7;
    }
    .close-fancy:hover {
        transform: rotate(90deg);
        opacity: 1;
        color: #f87171 !important;
    }

    /* ===================== INPUT MAYDONLARI DIZAYNI ===================== */
    .input-fancy label {
        display: block;
        margin-bottom: 6px;
        transition: color 0.25s ease;
    }
    .input-hint {
        margin: 6px 2px 0;
        font-size: 11.5px;
        color: #6b7280;
        line-height: 1.4;
        transition: color 0.25s ease;
    }
    .input-fancy:focus-within .input-hint {
        color: #93c5fd;
    }
    .input-fancy .form-control,
    .input-fancy select.form-control {
        background-color: #1f2937 !important;
        color: #fff !important;
        border: 1.5px solid rgba(255,255,255,0.08) !important;
        border-radius: 10px !important;
        padding: 11px 14px !important;
        transition: border-color 0.25s ease, box-shadow 0.25s ease,
                    background-color 0.25s ease, transform 0.2s ease;
    }

    /* FIX: select ichidagi matn (masalan "Student") yarim ko'rinib qolish muammosi.
       Sabab: Bootstrap select uchun fixed height beradi, lekin yuqoridagi
       11px padding shu balandlikka sig'may qolib, matnni kesib tashlaydi.
       Shuning uchun select uchun balandlikni avtomatik qilib qo'yamiz. */
    .input-fancy select.form-control {
        height: auto !important;
        line-height: 1.5 !important;
        -webkit-appearance: menulist !important;
        appearance: menulist !important;
    }

    .input-fancy .form-control:hover {
        border-color: rgba(96, 165, 250, 0.4) !important;
    }
    .input-fancy .form-control:focus {
        background-color: #263142 !important;
        border-color: #3b82f6 !important;
        color: #fff !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.18) !important;
        transform: translateY(-1px);
    }
    .input-fancy:focus-within label {
        color: #60a5fa !important;
    }
    .input-fancy .input-group-text {
        border-radius: 10px 0 0 10px !important;
        background-color: #1f2937 !important;
        transition: background-color 0.25s ease;
    }
    .input-fancy:focus-within .input-group-text {
        background-color: #263142 !important;
        color: #60a5fa !important;
    }

    /* ===================== MOBIL (TELEFON) UCHUN MOSLASHUV ===================== */
    @media (max-width: 767.98px) {
        .header-row {
            flex-direction: column;
            align-items: stretch !important;
        }
        .header-left {
            align-items: flex-start;
        }
        .header-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            flex: 0 0 48px;
        }
        .header-icon i {
            font-size: 20px !important;
        }
        .header-title {
            font-size: 19px;
            line-height: 1.3;
        }
        .header-subtitle {
            font-size: 12.5px;
            margin-top: 4px;
        }
        .header-action {
            margin-top: 14px;
            width: 100%;
            flex-direction: column;
        }

        .stat-card .card-body {
            padding: 14px;
        }
        .stat-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            flex: 0 0 42px;
        }
        .stat-icon i {
            font-size: 16px !important;
        }
        .stat-label {
            font-size: 12px;
        }
        .stat-value {
            font-size: 18px;
        }

        /* Jadvalni telefonda "karta" ko'rinishiga aylantirish */
        .students-table-wrap {
            overflow: visible;
        }
        .students-table thead {
            display: none;
        }
        .students-table, .students-table tbody, .students-table tr, .students-table td {
            display: block;
            width: 100%;
        }
        .students-table {
            padding: 8px;
        }
        .students-table tr {
            background-color: #1e293b;
            border-radius: 12px;
            margin-bottom: 12px;
            padding: 10px 14px;
            border: 1px solid rgba(255,255,255,0.06);
        }
        .students-table tr:last-child {
            margin-bottom: 4px;
        }
        .students-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0 !important;
            border: 0 !important;
            border-bottom: 1px solid rgba(255,255,255,0.06) !important;
            text-align: right;
            font-size: 13.5px;
        }
        .students-table td:last-child {
            border-bottom: 0 !important;
        }
        .students-table td::before {
            content: attr(data-label);
            color: #9ca3af;
            font-weight: 600;
            font-size: 12px;
            text-align: left;
            padding-right: 10px;
            flex-shrink: 0;
        }
        .students-table td[data-label="ID"] {
            font-size: 15px;
        }

        /* Footer (pastki qator: ko'rsatilmoqda / online-offline / pagination) */
        .footer-wrap {
            padding: 14px !important;
        }
        .footer-line {
            width: 100%;
            text-align: center;
            font-size: 12.5px;
        }
        .pagination-nav {
            width: 100%;
            margin-top: 10px;
        }
        .pagination-nav .pagination {
            width: 100%;
            display: flex;
        }
        .pagination-nav .page-item {
            flex: 1 1 auto;
        }
        .pagination-nav .page-link {
            width: 100%;
            font-size: 13px;
            padding: 8px 6px;
        }
    }

    @media (max-width: 400px) {
        .header-title {
            font-size: 17px;
        }
        .stat-value {
            font-size: 16px;
        }
        .pagination-nav .page-link {
            font-size: 12px;
            padding: 7px 4px;
        }
    }
</style>
@endsection