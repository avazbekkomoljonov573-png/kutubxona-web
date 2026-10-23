@extends('layouts.app')

@section('content')
<div class="container py-4">

    <a href="{{ route('books.sold') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 mb-4">
        <i class="fas fa-arrow-left mr-1"></i> Ro'yxatga qaytish
    </a>

 

    @php
        $r = round($book->reyting ?? 0);
    @endphp

    <div class="confirm-wrapper">
        <div class="confirm-cover">
            @if($book->rasm)
                <img src="{{ asset('storage/' . $book->rasm) }}" alt="{{ $book->nomi }}">
            @else
                <div class="confirm-cover-placeholder"><i class="fas fa-book fa-4x"></i></div>
            @endif
            <span class="confirm-price-tag">{{ number_format($book->narxi, 0, '.', ' ') }} so'm</span>
        </div>

        <div class="confirm-details">
            <div class="d-flex align-items-center flex-wrap mb-2" style="gap: 10px;">
                <span class="badge badge-pill {{ $book->sotildi ? 'badge-danger' : 'badge-success' }} px-3 py-2">
                    <i class="fas {{ $book->sotildi ? 'fa-check' : 'fa-shopping-cart' }} mr-1"></i> {{ $book->sotildi ? 'Sotilgan' : 'Sotuvda' }}
                </span>
                <span class="badge badge-pill badge-secondary px-3 py-2">
                    <i class="fas fa-tag mr-1"></i> Sotiladigan kitob
                </span>
            </div>

            <h2 class="text-white font-weight-bold mb-1">{{ $book->nomi }}</h2>
            <p class="text-muted mb-3"><i class="fas fa-user-edit mr-1"></i> {{ $book->muallif }}</p>

            <div class="confirm-stars mb-3">
                @for ($i = 1; $i <= 5; $i++)
                    <i class="fa-star {{ $i <= $r ? 'fas text-warning' : 'far text-muted' }}"></i>
                @endfor
                <span class="text-muted small ml-2">({{ $book->reyting ? number_format($book->reyting, 1) : '—' }})</span>
            </div>

            @if($book->izoh)
                <p class="text-light confirm-desc mb-4">{{ $book->izoh }}</p>
            @else
                <p class="text-muted confirm-desc mb-4 font-italic">Bu kitob uchun izoh kiritilmagan.</p>
            @endif

            <div class="confirm-info-grid mb-4">
                <div class="confirm-info-item">
                    <i class="fas fa-tag"></i>
                    <div>
                        <span class="confirm-info-label">Narxi</span>
                        <span class="confirm-info-value text-success">{{ number_format($book->narxi, 0, '.', ' ') }} so'm</span>
                    </div>
                </div>
                <div class="confirm-info-item">
                    <i class="fas fa-calendar-day"></i>
                    <div>
                        <span class="confirm-info-label">Bugungi sana</span>
                        <span class="confirm-info-value">{{ now()->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span>
                    </div>
                </div>
            </div>

            {{-- Shartlar --}}
            <div class="confirm-terms mb-4">
                <h6 class="text-white font-weight-bold mb-2"><i class="fas fa-info-circle mr-2 text-primary"></i>Xarid shartlari</h6>
                <ul class="confirm-terms-list">
                    <li><i class="fas fa-check text-success mr-2"></i> Sotib olingan kitob qaytarilmaydi va almashtirilmaydi.</li>
                    <li><i class="fas fa-check text-success mr-2"></i> To'lov kutubxona kassasida (naqd yoki karta orqali) amalga oshiriladi.</li>
                    <li><i class="fas fa-check text-success mr-2"></i> Kitobni 3 ish kuni ichida kutubxonadan olib ketishingiz kerak.</li>
                </ul>
            </div>

            {{-- Foydalanuvchi ma'lumotlari (profildan avtomatik olinadi) --}}
            <div class="confirm-terms mb-4">
                <h6 class="text-white font-weight-bold mb-2"><i class="fas fa-user mr-2 text-primary"></i>Sizning ma'lumotlaringiz</h6>
                <div class="confirm-info-grid">
                    <div class="confirm-info-item">
                        <i class="fas fa-user-circle"></i>
                        <div>
                            <span class="confirm-info-label">Ism familya</span>
                            <span class="confirm-info-value">{{ $user->name }} {{ $user->surname }}</span>
                        </div>
                    </div>
                    <div class="confirm-info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <span class="confirm-info-label">Email</span>
                            <span class="confirm-info-value">{{ $user->email }}</span>
                        </div>
                    </div>
                    <div class="confirm-info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span class="confirm-info-label">Telefon</span>
                            <span class="confirm-info-value">{{ $user->phone ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="confirm-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span class="confirm-info-label">Manzil</span>
                            <span class="confirm-info-value">{{ $user->viloyat ?? '—' }} / {{ $user->tuman ?? '—' }}</span>
                        </div>
                    </div>
                </div>
                <p class="text-muted small mt-3 mb-0">
                    Ma'lumotlaringiz noto'g'ri bo'lsa, <a href="{{ route('profile') }}" class="text-info">profil sahifasidan</a> tahrirlashingiz mumkin.
                </p>
            </div>

            {{-- Amal tugmasi --}}
            @if($book->sotildi)
                <div class="confirm-already-badge">
                    <i class="fas fa-check-circle fa-lg mr-2"></i>
                    <div>
                        <strong>Bu kitob allaqachon sotilgan</strong>
                        <p class="mb-0 small text-muted">Afsuski, boshqa foydalanuvchi bu kitobni sizdan oldin sotib olgan.</p>
                        @if($book->sotilgan_sana)
                            <p class="mb-0 small text-muted">Sotilgan vaqti: {{ \Carbon\Carbon::parse($book->sotilgan_sana)->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</p>
                        @endif
                    </div>
                </div>
            @else
                <form action="{{ route('books.buy', $book->id) }}" method="POST" id="buyForm">
                    @csrf

                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="tasdiqlashCheck" name="tasdiqlash" value="1">
                        <label class="custom-control-label text-light" for="tasdiqlashCheck">
                            Yuqoridagi shartlar va ma'lumotlar bilan tanishdim, roziman
                        </label>
                    </div>

                    <button type="submit" class="btn btn-lg btn-confirm-buy w-100" id="buySubmitBtn" disabled>
                        <i class="fas fa-shopping-cart mr-2"></i> Ha, ushbu kitobni {{ number_format($book->narxi, 0, '.', ' ') }} so'mga sotib olaman
                    </button>
                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const check = document.getElementById('tasdiqlashCheck');
                        const btn = document.getElementById('buySubmitBtn');

                        function updateBtnState() {
                            btn.disabled = !(check && check.checked);
                        }

                        if (check) check.addEventListener('change', updateBtnState);
                        updateBtnState();
                    });
                </script>
            @endif
        </div>
    </div>
</div>

<style>
    .confirm-wrapper {
        display: flex;
        gap: 28px;
        background: #111827;
        border-radius: 18px;
        padding: 28px;
        border: 1px solid rgba(255,255,255,0.06);
        flex-wrap: wrap;
    }
    .confirm-cover {
        position: relative;
        flex: 0 0 260px;
        height: 360px;
        border-radius: 14px;
        overflow: hidden;
        background: linear-gradient(135deg, #263548, #1a2436);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    }
    .confirm-cover img { width: 100%; height: 100%; object-fit: cover; }
    .confirm-cover-placeholder { color: #4e73df; opacity: 0.6; }
    .confirm-price-tag {
        position: absolute; bottom: 12px; left: 12px;
        font-size: 14px; font-weight: 700; padding: 6px 14px; border-radius: 20px;
        background: rgba(28, 200, 138, 0.92); color: #fff; backdrop-filter: blur(4px);
    }

    .confirm-details { flex: 1; min-width: 280px; }
    .confirm-stars { font-size: 18px; }
    .confirm-desc { font-size: 14.5px; line-height: 1.6; max-width: 640px; }

    .confirm-info-grid { display: flex; gap: 16px; flex-wrap: wrap; }
    .confirm-info-item {
        display: flex; align-items: center; gap: 12px;
        background: #1e293b; border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px; padding: 12px 18px; flex: 1; min-width: 200px;
    }
    .confirm-info-item i { font-size: 20px; color: #1cc88a; flex-shrink: 0; }
    .confirm-info-item > div { min-width: 0; flex: 1; }
    .confirm-info-label { display: block; font-size: 11px; text-transform: uppercase; color: #9ca3af; font-weight: 700; }
    .confirm-info-value {
        display: block; font-size: 16px; color: #fff; font-weight: 700;
        word-break: break-word; overflow-wrap: break-word;
    }

    .confirm-terms {
        background: #1e293b; border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px; padding: 16px 18px;
    }
    .confirm-terms-list { list-style: none; padding: 0; margin: 0; }
    .confirm-terms-list li { color: #cbd5e1; font-size: 13.5px; margin-bottom: 8px; display: flex; align-items: flex-start; }
    .confirm-terms-list li:last-child { margin-bottom: 0; }

    .btn-confirm-buy {
        background-image: linear-gradient(135deg, #1cc88a, #17a673);
        border: none; border-radius: 12px; padding: 14px; font-weight: 700; color: #fff;
        transition: all 0.2s ease; box-shadow: 0 6px 18px rgba(28, 200, 138, 0.35);
    }
    .btn-confirm-buy:hover { transform: translateY(-2px); filter: brightness(1.08); box-shadow: 0 10px 24px rgba(28, 200, 138, 0.5); color: #fff; }
    .btn-confirm-buy:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }

    .confirm-already-badge {
        display: flex; align-items: center;
        border-radius: 12px; padding: 14px 18px;
        background: rgba(220, 53, 69, 0.12); border: 1px solid rgba(220, 53, 69, 0.35); color: #f87171;
    }

    @media (max-width: 767px) {
        .confirm-wrapper { flex-direction: column; }
        .confirm-cover { width: 100%; flex: none; height: 280px; }
    }

    /* =========================================================
       ================  MOBIL MOSLASHUV (TELEFON)  ============
       ========================================================= */
    @media (max-width: 767px) {
        .container { padding-left: 12px; padding-right: 12px; }

        .confirm-wrapper { padding: 16px; gap: 16px; border-radius: 14px; }
        .confirm-cover { height: 240px; border-radius: 12px; }
        .confirm-price-tag { font-size: 12.5px; padding: 5px 12px; }

        .confirm-details h2 { font-size: 19px; }
        .confirm-details p.text-muted.mb-3 { font-size: 13px; }
        .confirm-stars { font-size: 15px; }
        .confirm-desc { font-size: 13.5px; }

        .badge.badge-pill { font-size: 11px; padding: 6px 12px !important; }

        .confirm-info-grid { gap: 10px; }
        .confirm-info-item { padding: 10px 12px; min-width: 100%; }
        .confirm-info-item i { font-size: 17px; }
        .confirm-info-value { font-size: 14px; }
        .confirm-info-label { font-size: 10px; }

        .confirm-terms { padding: 14px; }
        .confirm-terms-list li { font-size: 12.5px; }

        .btn-confirm-buy { font-size: 13.5px; padding: 13px 10px; line-height: 1.4; }
        .confirm-already-badge { flex-direction: column; text-align: center; gap: 6px; }
        .confirm-already-badge i { margin: 0 0 4px 0 !important; }
    }

    @media (max-width: 420px) {
        .confirm-cover { height: 210px; }
        .confirm-details h2 { font-size: 17px; }
    }
</style>
@endsection