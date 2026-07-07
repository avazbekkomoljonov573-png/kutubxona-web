@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-warning text-dark rounded p-3 mr-3 shadow-sm" style="border-radius: 12px !important;">
                <i class="fas fa-bell fa-2x"></i>
            </div>
            <div>
                <h2 class="text-white mb-0 font-weight-bold">Bildirishnomalar Markazi</h2>
                <p class="text-muted mb-0">Tizimdagi so'nggi faolliklar: ro'yxatdan o'tishlar, kirishlar va foydalanuvchilar holati.</p>
            </div>
        </div>
        <div>
            <button class="btn btn-outline-warning px-3 py-2 font-weight-bold" style="border-radius: 10px;">
                <i class="fas fa-check-double mr-2"></i> Hammasini o'qilgan qilish
            </button>
        </div>
    </div>

    <div class="card bg-dark text-white border-0 shadow mb-4" style="border-radius: 14px; background-color: #111827 !important;">
        <div class="card-body p-3">
            <form action="{{ route('admin.notifications') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-secondary border-0 text-white"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="search" value="{{ old('search', request('search', $search ?? '')) }}" class="form-control bg-secondary text-white border-0" placeholder="Ism, email yoki rol bo'yicha qidirish..." style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-control bg-secondary text-white border-0" style="border-radius: 8px;">
                        <option value="" {{ $type === '' ? 'selected' : '' }}>Barcha turdagilar</option>
                        <option value="register" {{ $type === 'register' ? 'selected' : '' }}>Yangi ro'yxatdan o'tganlar</option>
                        <option value="login" {{ $type === 'login' ? 'selected' : '' }}>Tizimga kirganlar</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" value="{{ old('date', request('date', $date ?? '')) }}" class="form-control bg-secondary text-white border-0" style="border-radius: 8px;">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-warning btn-block w-100 font-weight-bold" style="border-radius: 8px; color: #111827;">
                        <i class="fas fa-sliders-h"></i>
                    </button>
                </div>
            </form>
            <p class="text-muted small mt-3 mb-0">Qidiruv: birinchi maydonga ism/email/rol, ikkinchi maydonga tur (ro‘yxatdan o‘tgan yoki kirgan), uchinchi maydonga esa sana bo‘yicha filtrlang.</p>
        </div>
    </div>

    <div class="d-flex flex-column" style="gap: 15px;">
        @forelse($notifications as $index => $notification)
            @php
                $showItem = $showAll || $index < 3;
                $badgeClass = $notification['type'] === 'register'
                    ? 'badge-success'
                    : ($notification['color'] ? 'badge-' . $notification['color'] : 'badge-primary');
                $iconClass = $notification['type'] === 'register' ? 'fa-user-plus' : 'fa-sign-in-alt';
                $borderColor = $notification['type'] === 'register' ? '#10b981' : '#3b82f6';
                $cardBg = $index === 0 && $notification['type'] === 'register' ? '#1e293b' : '#111827';
            @endphp
            @if($showItem)
                <div class="card text-white border-0 shadow-sm notification-item {{ $notification['type'] === 'register' && $index === 0 ? 'unread-notification' : '' }}" style="border-radius: 14px; background-color: {{ $cardBg }}; border-left: 4px solid {{ $borderColor }} !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-{{ $notification['type'] === 'register' ? 'success' : 'primary' }} mr-3" style="width: 50px; height: 50px; background-color: {{ $notification['type'] === 'register' ? 'rgba(34, 197, 94, 0.15)' : 'rgba(59, 130, 246, 0.15)' }};">
                                <i class="fas {{ $iconClass }} fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 font-weight-bold text-white">
                                    {{ $notification['title'] }}
                                </h6>
                                <p class="mb-0 text-muted small">
                                    <i class="fas fa-user mr-1"></i> {{ $notification['message'] }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right text-right d-flex flex-column align-items-end">
                            <span class="badge {{ $badgeClass }} mb-2">{{ $notification['badge'] }}</span>
                            <small class="text-muted d-block"><i class="far fa-clock mr-1"></i> {{ $notification['time'] }}</small>
                            <small class="text-muted font-italic" style="font-size: 11px;">{{ $notification['date'] }}</small>
                            <button type="button" class="btn btn-sm btn-outline-light mt-3 detail-toggle" data-target="#notification-detail-{{ $index }}">
                                Batafsil
                            </button>
                        </div>
                    </div>
                    <div class="notification-detail bg-dark p-3 rounded-bottom" id="notification-detail-{{ $index }}" style="display: none; border-top: 1px solid rgba(255,255,255,0.08);">
                        <p class="mb-1 text-white font-weight-bold">Habar tafsilotlari</p>
                        <p class="mb-1 text-muted">ID: <span class="text-white">{{ $notification['user']->id }}</span></p>
                        <p class="mb-1 text-muted">Email: <span class="text-white">{{ $notification['user']->email }}</span></p>
                        <p class="mb-1 text-muted">Rol: <span class="text-white">{{ ucfirst($notification['user']->rol ?? 'student') }}</span></p>
                        <p class="mb-1 text-muted">Ro‘yxatdan o‘tgan: <span class="text-white">{{ $notification['user']->created_at ? $notification['user']->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') : '-' }}</span></p>
                        <p class="mb-0 text-muted">Holat: <span class="text-white">{{ $notification['status'] }}</span></p>
                        @if($notification['user']->last_active_at)
                            <p class="mb-0 text-muted">So‘nggi faollik: <span class="text-white">{{ $notification['user']->last_active_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span></p>
                        @endif
                    </div>
                </div>
            @endif
        @empty
            <div class="text-center py-4 text-muted">Hech qanday bildirishnoma topilmadi.</div>
        @endforelse
    </div>

    @if(count($notifications) > 3)
        <div class="text-center mt-4">
            @if($showAll)
                <a href="{{ route('admin.notifications') }}" class="btn btn-outline-warning px-4 py-2 font-weight-bold" style="border-radius: 10px;">
                    <i class="fas fa-eye-slash mr-2"></i> Kamroq ko'rish
                </a>
            @else
                <a href="{{ route('admin.notifications', array_merge(request()->query(), ['show_all' => 1])) }}" class="btn btn-warning px-4 py-2 font-weight-bold" style="border-radius: 10px; color: #111827;">
                    <i class="fas fa-eye mr-2"></i> Barchasini ko'rish
                </a>
            @endif
        </div>
    @endif
</div>

<style>
    .notification-item {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .notification-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3) !important;
        cursor: pointer;
    }
    .notification-detail {
        display: none;
    }
    .notification-item.active .notification-detail {
        display: block;
    }
    .detail-toggle {
        min-width: 110px;
    }
    /* O'qilmagan yangi habar atrofiga yorug'lik effekti */
    .unread-notification {
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
        box-shadow: 0 0 10px rgba(245, 158, 11, 0.1) !important;
    }
    .form-control::placeholder {
        color: #9ca3af !important;
    }
    .form-control:focus {
        background-color: #374151 !important;
        color: #fff !important;
        box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.25) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.detail-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                var targetId = button.getAttribute('data-target');
                var details = document.querySelector(targetId);
                if (!details) {
                    return;
                }

                var card = details.closest('.notification-item');
                if (card) {
                    card.classList.toggle('active');
                }

                if (details.style.display === 'none' || details.style.display === '') {
                    details.style.display = 'block';
                    button.textContent = 'Yopish';
                } else {
                    details.style.display = 'none';
                    button.textContent = 'Batafsil';
                }
            });
        });
    });
</script>
@endsection