@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary text-white rounded p-3 mr-3 shadow-sm">
                <i class="fas fa-users fa-2x"></i>
            </div>
            <div>
                <h2 class="text-white mb-0 font-weight-bold">O'quvchilar Boshqaruvi</h2>
                <p class="text-muted mb-0">Tizimdan ro'yxatdan o'tgan barcha talabalar va administratorlar ro'yxati</p>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.students.export', request()->query()) }}" class="btn btn-success px-4 py-2 text-white font-weight-bold shadow-sm" style="border-radius: 10px;">
                <i class="fas fa-file-excel mr-2"></i> Excel yuklab olish
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card bg-dark text-white border-0 shadow-sm" style="border-radius: 12px; background-color: #1e293b !important;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-info p-3 mr-3 text-white">
                        <i class="fas fa-user-graduate fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Jami Ro'yxatdan o'tganlar</h6>
                        <h4 class="mb-0 font-weight-bold">{{ number_format($totalUsers) }} ta</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card bg-dark text-white border-0 shadow-sm" style="border-radius: 12px; background-color: #1e293b !important;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-success p-3 mr-3 text-white">
                        <i class="fas fa-circle fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Onlayn Foydalanuvchilar</h6>
                        <h4 class="mb-0 font-weight-bold text-success">{{ number_format($onlineCount) }} ta</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark text-white border-0 shadow-sm" style="border-radius: 12px; background-color: #1e293b !important;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-secondary p-3 mr-3 text-white">
                        <i class="fas fa-moon fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Offline Foydalanuvchilar</h6>
                        <h4 class="mb-0 font-weight-bold text-muted">{{ number_format($offlineCount) }} ta</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-dark text-white border-0 shadow mb-4" style="border-radius: 14px; background-color: #111827 !important;">
        <div class="card-body p-3">
            <form action="{{ route('admin.students') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-secondary border-0 text-white"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="search" value="{{ old('search', request('search', $search ?? '')) }}" class="form-control bg-secondary text-white border-0" placeholder="Ism, ID yoki email bo'yicha qidirish..." style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>
                <div class="col-md-3">
                    <input type="date" name="registered_at" value="{{ old('registered_at', request('registered_at', $registeredAt ?? '')) }}" class="form-control bg-secondary text-white border-0" style="border-radius: 8px;" placeholder="Ro'yxatdan o'tgan sana">
                </div>
                <div class="col-md-3">
                    <input type="date" name="active_at" value="{{ old('active_at', request('active_at', $activeAt ?? '')) }}" class="form-control bg-secondary text-white border-0" style="border-radius: 8px;" placeholder="So'nggi faollik sanasi">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-block w-100" style="border-radius: 8px;">
                        <i class="fas fa-filter"></i> Filtrlash
                    </button>
                </div>
            </form>
            <p class="text-muted small mt-3 mb-0">Qidiruv: birinchi maydonga ism/ID/email, ikkinchi maydonga ro'yxatdan o'tgan sana, uchinchi maydonga esa so'nggi faollik sanasini kiriting.</p>
        </div>
    </div>

    <div class="card bg-dark text-white border-0 shadow" style="border-radius: 18px; background-color: #111827 !important;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0" style="background-color: #111827;">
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
                    <tbody id="studentsTableBody">
                        @foreach($students as $index => $student)
                            @php
                                $emailParts = explode('@', $student->email);
                                $emailHidden = $emailParts[0] ? substr($emailParts[0], 0, 3) . '***@' . ($emailParts[1] ?? '') : $student->email;
                                $isOnline = $student->last_active_at && $student->last_active_at->greaterThanOrEqualTo(now()->subMinutes(5));
                                $lastActiveUz = $student->last_active_at ? $student->last_active_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : '—';
                                $registeredUz = $student->created_at ? $student->created_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : '—';
                            @endphp
                            <tr class="student-row {{ $index >= 5 ? 'hidden-row' : '' }}" data-index="{{ $index }}">
                                <td class="py-3 px-4 font-weight-bold text-primary">#{{ $student->id }}</td>
                                <td class="py-3 font-weight-bold">{{ $student->name }}</td>
                                <td class="py-3 text-muted">{{ $emailHidden }}</td>
                                <td class="py-3">
                                    <span class="badge badge-pill px-3 py-1 {{ strtolower($student->rol) === 'admin' ? 'badge-danger' : 'badge-info' }}">
                                        {{ ucfirst($student->rol ?? 'student') }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge {{ $isOnline ? 'badge-success' : 'badge-secondary' }}">
                                        <i class="fas fa-circle mr-1"></i> {{ $isOnline ? 'Online' : 'Offline' }}
                                    </span>
                                </td>
                                <td class="py-3 text-muted">{{ $registeredUz }}</td>
                                <td class="py-3 text-muted">{{ $lastActiveUz }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($students->count() > 5)
        <div class="text-center py-3" style="background-color: #1f2937; border-top: 1px solid rgba(255,255,255,0.1);">
            <button type="button" id="toggleRowsBtn" class="btn btn-primary px-4 py-2" style="border-radius: 10px;">
                <i class="fas fa-chevron-down mr-2"></i> <span id="toggleBtnText">Ko'proq ko'rish</span> (<span id="hiddenRowCount">{{ $students->count() - 5 }}</span> ta yashirin)
            </button>
        </div>
        @endif
        
        <div class="card-footer bg-dark border-0 p-3" style="border-radius: 0 0 18px 18px; background-color: #1f2937 !important;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-muted small mb-2 mb-md-0">
                    Ko'rsatilmoqda: <b id="visibleRowsText">1-{{ min(5, $students->count()) }}</b> tadan <b>{{ $students->count() }}</b> qator bor
                </div>
                <div class="text-muted small mb-2 mb-md-0">
                    <b>{{ $onlineCount }}</b> ta Online · <b>{{ $offlineCount }}</b> ta Offline
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0">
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
    .form-control:focus {
        background-color: #374151 !important;
        color: #fff !important;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
    }
    .page-link:hover {
        background-color: #4b5563 !important;
        color: #fff !important;
    }
    
    /* Yashirin qatorlar */
    .hidden-row {
        display: none;
    }
    
    /* Tugma animatsiyasi */
    #toggleRowsBtn {
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    
    #toggleRowsBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
    }
    
    #toggleRowsBtn i {
        transition: transform 0.3s ease;
    }
    
    #toggleRowsBtn.expanded i {
        transform: rotate(180deg);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleRowsBtn');
    const toggleBtnText = document.getElementById('toggleBtnText');
    const hiddenRowCount = document.getElementById('hiddenRowCount');
    const visibleRowsText = document.getElementById('visibleRowsText');
    const hiddenRows = document.querySelectorAll('.hidden-row');
    const totalRows = document.querySelectorAll('.student-row').length;
    let isExpanded = false;
    
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            isExpanded = !isExpanded;
            
            hiddenRows.forEach(row => {
                if (isExpanded) {
                    row.classList.remove('hidden-row');
                } else {
                    row.classList.add('hidden-row');
                }
            });
            
            if (isExpanded) {
                toggleBtn.classList.add('expanded');
                toggleBtnText.textContent = 'Kamroq ko\'rish';
                toggleBtn.querySelector('i').classList.remove('fa-chevron-down');
                toggleBtn.querySelector('i').classList.add('fa-chevron-up');
                hiddenRowCount.textContent = '0';
                visibleRowsText.textContent = '1-' + totalRows;
            } else {
                toggleBtn.classList.remove('expanded');
                toggleBtnText.textContent = 'Ko\'proq ko\'rish';
                toggleBtn.querySelector('i').classList.remove('fa-chevron-up');
                toggleBtn.querySelector('i').classList.add('fa-chevron-down');
                hiddenRowCount.textContent = (totalRows - 5);
                visibleRowsText.textContent = '1-5';
                
                // Jadval boshiga scroll qilish
                document.getElementById('studentsTableBody').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }
        });
    }
});
</script>
@endsection