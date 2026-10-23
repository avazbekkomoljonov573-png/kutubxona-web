@extends('layouts.app')

@section('content')
<div class="container py-4 px-3 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 header-row">
        <div class="d-flex align-items-center header-left">
            <div class="bg-warning text-dark rounded p-3 mr-3 shadow-sm header-icon" style="border-radius: 12px !important;">
                <i class="fas fa-bell fa-2x"></i>
            </div>
            <div>
                <h2 class="text-white mb-0 font-weight-bold header-title">
                    Bildirishnomalar Markazi
                    <span id="unread-count-badge" data-count="{{ $unreadCount }}" class="badge badge-danger ml-2" style="font-size: 14px; vertical-align: middle; {{ $unreadCount > 0 ? '' : 'display:none;' }}">{{ $unreadCount }}</span>
                </h2>
                <p class="text-muted mb-0 header-subtitle">Tizimdagi so'nggi faolliklar: ro'yxatdan o'tishlar, kirishlar, kitob arindaga olishlar, xaridlar va foydalanuvchilar holati.</p>
            </div>
        </div>
        <div class="header-action">
            <button id="mark-all-read-btn" type="button" class="btn btn-outline-warning px-3 py-2 font-weight-bold w-100" style="border-radius: 10px;">
                <i class="fas fa-check-double mr-2"></i> Hammasini o'qilgan qilish
            </button>
        </div>
    </div>

    <div class="card bg-dark text-white border-0 shadow mb-4" style="border-radius: 14px; background-color: #111827 !important;">
        <div class="card-body p-3">
            <form action="{{ route('admin.notifications') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-md-5 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-secondary border-0 text-white"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="search" value="{{ old('search', request('search', $search ?? '')) }}" class="form-control bg-secondary text-white border-0" placeholder="Ism, email yoki rol bo'yicha qidirish..." style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>
                <div class="col-12 col-md-3 mb-2 mb-md-0">
                    <select name="type" class="form-control bg-secondary text-white border-0" style="border-radius: 8px;">
                        <option value="" {{ $type === '' ? 'selected' : '' }}>Barcha turdagilar</option>
                        <option value="register" {{ $type === 'register' ? 'selected' : '' }}>Yangi ro'yxatdan o'tganlar</option>
                        <option value="login" {{ $type === 'login' ? 'selected' : '' }}>Tizimga kirganlar</option>
                        <option value="borrow" {{ $type === 'borrow' ? 'selected' : '' }}>Kitob arindaga olganlar</option>
                        <option value="sold" {{ $type === 'sold' ? 'selected' : '' }}>Kitob sotib olganlar</option>
                    </select>
                </div>
                <div class="col-9 col-md-3 mb-2 mb-md-0">
                    <input type="date" name="date" value="{{ old('date', request('date', $date ?? '')) }}" class="form-control bg-secondary text-white border-0" style="border-radius: 8px;">
                </div>
                <div class="col-3 col-md-1">
                    <button type="submit" class="btn btn-warning btn-block w-100 font-weight-bold" style="border-radius: 8px; color: #111827;">
                        <i class="fas fa-sliders-h"></i>
                    </button>
                </div>
            </form>
            <p class="text-muted small mt-3 mb-0">Qidiruv: birinchi maydonga ism/email/rol, ikkinchi maydonga tur, uchinchi maydonga esa sana bo‘yicha filtrlang.</p>
        </div>
    </div>

    <div class="d-flex flex-column" style="gap: 15px;">
        @forelse($notifications as $index => $notification)
            @php
                $showItem = $showAll || $index < 3;

                $badgeClass = 'badge-primary';
                if ($notification['type'] === 'register') {
                    $badgeClass = 'badge-success';
                } elseif ($notification['type'] === 'borrow' || $notification['type'] === 'sold') {
                    $badgeClass = 'badge-' . $notification['color'];
                } elseif ($notification['color']) {
                    $badgeClass = 'badge-' . $notification['color'];
                }

                $iconClass = 'fa-sign-in-alt';
                if ($notification['type'] === 'register') {
                    $iconClass = 'fa-user-plus';
                } elseif ($notification['type'] === 'borrow') {
                    $iconClass = $notification['color'] === 'danger' ? 'fa-exclamation-triangle' : 'fa-hand-holding';
                } elseif ($notification['type'] === 'sold') {
                    $iconClass = 'fa-shopping-cart';
                }

                $borderColor = '#3b82f6';
                if ($notification['type'] === 'register') {
                    $borderColor = '#10b981';
                } elseif ($notification['type'] === 'sold') {
                    $borderColor = '#10b981';
                } elseif ($notification['type'] === 'borrow') {
                    if ($notification['color'] === 'warning') {
                        $borderColor = '#f59e0b';
                    } elseif ($notification['color'] === 'danger') {
                        $borderColor = '#ef4444';
                    } else {
                        $borderColor = '#6b7280';
                    }
                }

                $iconTextClass = 'text-primary';
                $iconBgColor = 'rgba(59, 130, 246, 0.15)';
                if ($notification['type'] === 'register' || $notification['type'] === 'sold') {
                    $iconTextClass = 'text-success';
                    $iconBgColor = 'rgba(34, 197, 94, 0.15)';
                } elseif ($notification['type'] === 'borrow') {
                    if ($notification['color'] === 'warning') {
                        $iconTextClass = 'text-warning';
                        $iconBgColor = 'rgba(245, 158, 11, 0.15)';
                    } elseif ($notification['color'] === 'danger') {
                        $iconTextClass = 'text-danger';
                        $iconBgColor = 'rgba(239, 68, 68, 0.15)';
                    } else {
                        $iconTextClass = 'text-secondary';
                        $iconBgColor = 'rgba(107, 114, 128, 0.15)';
                    }
                }

                $cardBg = !$notification['is_read'] ? '#1e293b' : '#111827';
            @endphp
            @if($showItem)
                <div class="card text-white border-0 shadow-sm notification-item {{ !$notification['is_read'] ? 'unread-notification' : '' }}" data-key="{{ $notification['key'] }}" style="border-radius: 14px; background-color: {{ $cardBg }}; border-left: 4px solid {{ $borderColor }} !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between flex-wrap notif-card-body" style="gap: 12px;">
                        <div class="d-flex align-items-center notif-main">
                            <div class="rounded-circle d-flex align-items-center justify-content-center {{ $iconTextClass }} mr-3 notif-icon" style="width: 50px; height: 50px; background-color: {{ $iconBgColor }};">
                                <i class="fas {{ $iconClass }} fa-lg"></i>
                            </div>
                            <div class="notif-text">
                                <h6 class="mb-1 font-weight-bold text-white">
                                    {{ $notification['title'] }}
                                    @if(!$notification['is_read'])
                                        <span class="badge badge-warning ml-1" style="font-size: 10px;">Yangi</span>
                                    @endif
                                </h6>
                                <p class="mb-0 text-muted small">
                                    <i class="fas fa-user mr-1"></i> {{ $notification['message'] }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right d-flex flex-column align-items-end notif-meta">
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

                        @if($notification['type'] === 'borrow')
                            <p class="mb-1 text-muted">O'quvchi: <span class="text-white">{{ $notification['user']->name }} {{ $notification['user']->surname ?? '' }}</span></p>
                            <p class="mb-1 text-muted">Email: <span class="text-white">{{ $notification['user']->email }}</span></p>
                            <p class="mb-1 text-muted">Telefon: <span class="text-white">{{ $notification['user']->phone ?? '-' }}</span></p>
                            <p class="mb-1 text-muted">Manzil: <span class="text-white">{{ ($notification['user']->viloyat ?? '-') . ' / ' . ($notification['user']->tuman ?? '-') }}</span></p>
                            <p class="mb-1 text-muted">Kitob: <span class="text-white">{{ $notification['kitob']->nomi }}</span></p>
                            <p class="mb-1 text-muted">Muallif: <span class="text-white">{{ $notification['kitob']->muallif }}</span></p>
                            @if($notification['kun_soni'] !== null)
                                <p class="mb-1 text-muted">Berilgan muddat: <span class="text-white">{{ $notification['kun_soni'] }} kunga</span></p>
                            @endif
                            @if($notification['qaytarish_muddati'])
                                <p class="mb-1 text-muted">Qaytarish sanasi: <span class="text-white">{{ \Carbon\Carbon::parse($notification['qaytarish_muddati'])->format('d.m.Y') }}</span></p>
                            @endif

                            @if(!$notification['is_returned'] && $notification['qolgan_kun'] !== null)
                                @if($notification['qolgan_kun'] > 1)
                                    <p class="mb-0 text-muted">Qaytarishga qoldi: <span class="text-white font-weight-bold">{{ $notification['qolgan_kun'] }} kun</span></p>
                                @elseif($notification['qolgan_kun'] === 1)
                                    <p class="mb-0 text-danger font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i> O'quvchiga eslatma: qaytarishga 1 kun qoldi!</p>
                                @elseif($notification['qolgan_kun'] === 0)
                                    <p class="mb-0 text-danger font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i> Bugun kitobni qaytarishning oxirgi kuni!</p>
                                @else
                                    <p class="mb-0 text-danger font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i> Muddati {{ abs($notification['qolgan_kun']) }} kun oldin tugagan — o'quvchi bilan bog'laning!</p>
                                @endif
                            @elseif($notification['is_returned'])
                                <p class="mb-0 text-success">Kitob muvaffaqiyatli qaytarilgan.</p>
                            @endif
                        @elseif($notification['type'] === 'sold')
                            <p class="mb-1 text-muted">Xaridor: <span class="text-white">{{ $notification['user']->name }} {{ $notification['user']->surname ?? '' }}</span></p>
                            <p class="mb-1 text-muted">Email: <span class="text-white">{{ $notification['user']->email }}</span></p>
                            <p class="mb-1 text-muted">Telefon: <span class="text-white">{{ $notification['user']->phone ?? '-' }}</span></p>
                            <p class="mb-1 text-muted">Manzil: <span class="text-white">{{ ($notification['user']->viloyat ?? '-') . ' / ' . ($notification['user']->tuman ?? '-') }}</span></p>
                            <p class="mb-1 text-muted">Kitob: <span class="text-white">{{ $notification['kitob']->nomi }}</span></p>
                            <p class="mb-1 text-muted">Muallif: <span class="text-white">{{ $notification['kitob']->muallif }}</span></p>
                            @if($notification['narxi'])
                                <p class="mb-1 text-muted">Narxi: <span class="text-white font-weight-bold">{{ number_format($notification['narxi'], 0, '.', ' ') }} so'm</span></p>
                            @endif
                            @if($notification['sotilgan_sana'])
                                <p class="mb-0 text-muted">Sotib olingan vaqti: <span class="text-white">{{ \Carbon\Carbon::parse($notification['sotilgan_sana'])->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span></p>
                            @endif
                        @else
                            <p class="mb-1 text-muted">ID: <span class="text-white">{{ $notification['user']->id }}</span></p>
                            <p class="mb-1 text-muted">Email: <span class="text-white">{{ $notification['user']->email }}</span></p>
                            <p class="mb-1 text-muted">Rol: <span class="text-white">{{ ucfirst($notification['user']->rol ?? 'student') }}</span></p>
                            <p class="mb-1 text-muted">Ro‘yxatdan o‘tgan: <span class="text-white">{{ $notification['user']->created_at ? $notification['user']->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') : '-' }}</span></p>
                            <p class="mb-0 text-muted">Holat: <span class="text-white">{{ $notification['status'] }}</span></p>
                            @if($notification['user']->last_active_at)
                                <p class="mb-0 text-muted">So‘nggi faollik: <span class="text-white">{{ $notification['user']->last_active_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span></p>
                            @endif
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
        }
        .header-action .btn {
            width: 100%;
        }

        .notif-card-body {
            flex-direction: column;
            align-items: stretch !important;
        }
        .notif-main {
            width: 100%;
        }
        .notif-icon {
            width: 42px !important;
            height: 42px !important;
            flex: 0 0 42px;
        }
        .notif-icon i {
            font-size: 16px !important;
        }
        .notif-text h6 {
            font-size: 14.5px;
        }
        .notif-text p {
            font-size: 12.5px;
        }
        .notif-meta {
            width: 100%;
            align-items: flex-start !important;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: space-between;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 10px;
            margin-top: 4px;
        }
        .notif-meta .badge {
            order: 1;
        }
        .notif-meta small {
            order: 2;
        }
        .detail-toggle {
            order: 3;
            width: 100%;
            margin-top: 10px !important;
        }

        .notification-detail p {
            font-size: 13px;
            word-break: break-word;
        }
    }

    @media (max-width: 400px) {
        .header-title {
            font-size: 17px;
        }
        .notif-text h6 {
            font-size: 13.5px;
        }
    }
</style>

<script>
    // Layout <head> ichida csrf-token meta tegi bo'lmasa ham ishlashi uchun
    // token to'g'ridan-to'g'ri shu yerda o'zgaruvchiga yoziladi.
    window.__csrfToken = '{{ csrf_token() }}';

    function markNotificationReadRequest(key) {
        if (!key) {
            return Promise.resolve({ success: false });
        }

        return fetch('{{ route("notifications.markRead") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.__csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ key: key })
        })
            .then(function (res) { return res.json(); })
            .catch(function () { return { success: false }; });
    }

    function updateUnreadBadge(delta) {
        var badge = document.getElementById('unread-count-badge');
        if (!badge) return;
        var current = parseInt(badge.getAttribute('data-count') || '0', 10);
        var next = Math.max(0, current + delta);
        badge.setAttribute('data-count', String(next));
        badge.textContent = String(next);
        badge.style.display = next > 0 ? '' : 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.detail-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                var targetId = button.getAttribute('data-target');
                var details = document.querySelector(targetId);
                if (!details) {
                    return;
                }

                var card = details.closest('.notification-item');
                var opening = (details.style.display === 'none' || details.style.display === '');

                if (card) {
                    card.classList.toggle('active');
                }

                if (opening) {
                    details.style.display = 'block';
                    button.textContent = 'Yopish';

                    // Bildirishnoma ochilganda, agar u hali o'qilmagan bo'lsa,
                    // avtomatik "o'qilgan" deb belgilanadi va yuqoridagi
                    // son (badge) darhol kamayadi.
                    if (card && card.classList.contains('unread-notification')) {
                        var key = card.getAttribute('data-key');
                        markNotificationReadRequest(key).then(function (data) {
                            if (data && data.success) {
                                card.classList.remove('unread-notification');
                                var newBadge = card.querySelector('.badge-warning');
                                if (newBadge) {
                                    newBadge.remove();
                                }
                                updateUnreadBadge(-1);
                            }
                        });
                    }
                } else {
                    details.style.display = 'none';
                    button.textContent = 'Batafsil';
                }
            });
        });

        var markAllBtn = document.getElementById('mark-all-read-btn');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', function () {
                markAllBtn.disabled = true;
                fetch('{{ route("notifications.markAllRead") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.__csrfToken,
                        'Accept': 'application/json'
                    }
                })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (data && data.success) {
                            window.location.reload();
                        } else {
                            markAllBtn.disabled = false;
                        }
                    })
                    .catch(function () {
                        markAllBtn.disabled = false;
                    });
            });
        }
    });
</script>
@endsection