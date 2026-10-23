@extends('layouts.app')

@section('content')
<div class="container py-4">

    <a href="{{ route('books.borrowed') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 mb-4">
        <i class="fas fa-arrow-left mr-1"></i> Ro'yxatga qaytish
    </a>

 

    @php
        $r = round($book->reyting ?? 0);
        $mavjud = $book->bosh_nusxa > 0;
    @endphp

    <div class="confirm-wrapper">
        <div class="confirm-cover">
            @if($book->rasm)
                <img src="{{ asset('storage/' . $book->rasm) }}" alt="{{ $book->nomi }}">
            @else
                <div class="confirm-cover-placeholder"><i class="fas fa-book fa-4x"></i></div>
            @endif
        </div>

        <div class="confirm-details">
            <div class="d-flex align-items-center flex-wrap mb-2" style="gap: 10px;">
                <span class="badge badge-pill {{ $mavjud ? 'badge-primary' : 'badge-danger' }} px-3 py-2">
                    <i class="fas {{ $mavjud ? 'fa-hand-holding' : 'fa-clock' }} mr-1"></i> {{ $mavjud ? 'Arindaga tayyor' : 'Hozirda band' }}
                </span>
                <span class="badge badge-pill badge-secondary px-3 py-2">
                    {{ $book->turi === 'darslik' ? 'Maktab darsligi' : 'Badiiy kitob' }}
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
                    <i class="fas fa-boxes"></i>
                    <div>
                        <span class="confirm-info-label">Mavjud nusxa</span>
                        <span class="confirm-info-value">{{ $book->bosh_nusxa }} / {{ $book->umumiy_nusxa }}</span>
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
                <h6 class="text-white font-weight-bold mb-2"><i class="fas fa-info-circle mr-2 text-primary"></i>Arendaga olish shartlari</h6>
                <ul class="confirm-terms-list">
                    <li><i class="fas fa-check text-success mr-2"></i> Kitobni belgilangan muddatda va yaxshi holatda qaytarish shart.</li>
                    <li><i class="fas fa-check text-success mr-2"></i> Bitta profil orqali bitta kitobdan faqat <b>bitta nusxa</b> olinishi mumkin.</li>
                    <li><i class="fas fa-check text-success mr-2"></i> Kitob yo'qolsa yoki shikastlansa, kutubxona ma'muriyatiga xabar bering.</li>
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
                            <span class="confirm-info-value">{{ $user->phone }}</span>
                        </div>
                    </div>
                    <div class="confirm-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span class="confirm-info-label">Manzil</span>
                            <span class="confirm-info-value">{{ $user->viloyat }} / {{ $user->tuman }}</span>
                        </div>
                    </div>
                </div>
                <p class="text-muted small mt-3 mb-0">
                    Ma'lumotlaringiz noto'g'ri bo'lsa, <a href="{{ route('profile') }}" class="text-info">profil sahifasidan</a> tahrirlashingiz mumkin.
                </p>
            </div>

            {{-- Amal tugmasi --}}
            @if($alreadyBorrowed)
                <div class="confirm-already-badge">
                    <i class="fas fa-check-circle fa-lg mr-2"></i>
                    <div>
                        <strong>Siz ushbu kitobni arindaga olgansiz</strong>
                        <p class="mb-0 small text-muted">Yangi nusxa olish uchun avval joriy nusxani ma'muriyatga qaytaring.</p>
                    </div>
                </div>
            @elseif(!$mavjud)
                <div class="confirm-unavailable-badge">
                    <i class="fas fa-clock fa-lg mr-2"></i>
                    <div>
                        <strong>Hozirda mavjud nusxa yo'q</strong>
                        <p class="mb-0 small text-muted">Barcha nusxalar boshqa o'quvchilar tomonidan olingan. Keyinroq qayta urinib ko'ring.</p>
                    </div>
                </div>
            @else
                <form action="{{ route('books.borrow', $book->id) }}" method="POST" id="borrowForm">
                    @csrf

                    <div class="form-group mb-3">
                        <label class="text-muted small text-uppercase font-weight-bold">Qaytarish sanasi</label>
                        <input type="date" name="qaytarish_muddati" id="qaytarishMuddati"
                               class="form-control bg-dark text-white border-secondary"
                               min="{{ now()->timezone('Asia/Tashkent')->addDay()->format('Y-m-d') }}"
                               max="{{ now()->timezone('Asia/Tashkent')->addDays(7)->format('Y-m-d') }}"
                               value="{{ old('qaytarish_muddati') }}"
                               required>
                        <small class="text-muted d-block mt-1">Kitobni ko'pi bilan 1 hafta (7 kun) muddatga arindaga olishingiz mumkin.</small>
                        <div id="kunSoniBadge" class="kun-soni-badge mt-2" style="display:none;">
                            <i class="fas fa-hourglass-half mr-2"></i>
                            <span id="kunSoniText"></span>
                        </div>
                    </div>

                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="tasdiqlashCheck" name="tasdiqlash" value="1">
                        <label class="custom-control-label text-light" for="tasdiqlashCheck">
                            Yuqoridagi shartlar va ma'lumotlar bilan tanishdim, roziman
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-confirm-borrow w-100" id="borrowSubmitBtn" disabled>
                        <i class="fas fa-hand-holding mr-2"></i> Ha, ushbu kitobni arindaga olaman
                    </button>
                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const check = document.getElementById('tasdiqlashCheck');
                        const dateInput = document.getElementById('qaytarishMuddati');
                        const btn = document.getElementById('borrowSubmitBtn');
                        const kunBadge = document.getElementById('kunSoniBadge');
                        const kunText = document.getElementById('kunSoniText');

                        const todayStr = "{{ now()->timezone('Asia/Tashkent')->format('Y-m-d') }}";
                        const today = new Date(todayStr + 'T00:00:00');

                        function kunSoziEnding(n) {
                            return 'kun';
                        }

                        function updateKunBadge(dateValid, selected) {
                            if (!dateInput.value || !dateValid) {
                                kunBadge.style.display = 'none';
                                return;
                            }
                            const diffMs = selected - today;
                            const diffDays = Math.round(diffMs / (1000 * 60 * 60 * 24));

                            const [y, m, d] = dateInput.value.split('-');
                            const sanaFormatted = d + '.' + m + '.' + y;

                            kunText.textContent = sanaFormatted + ' kuni, soat 18:00 gacha (' + diffDays + ' ' + kunSoziEnding(diffDays) + 'ga Arendaga  olayapsiz)';
                            kunBadge.style.display = 'flex';
                        }

                        function updateBtnState() {
                            const checked = check && check.checked;
                            let dateValid = false;
                            let selected = null;

                            if (dateInput && dateInput.value.trim() !== '') {
                                selected = new Date(dateInput.value + 'T00:00:00');
                                const min = new Date(dateInput.min + 'T00:00:00');
                                const max = new Date(dateInput.max + 'T00:00:00');
                                dateValid = selected >= min && selected <= max;
                            }

                            updateKunBadge(dateValid, selected);
                            btn.disabled = !(dateValid && checked);
                        }

                        if (check) check.addEventListener('change', updateBtnState);
                        if (dateInput) {
                            dateInput.addEventListener('change', updateBtnState);
                            dateInput.addEventListener('input', updateBtnState);
                        }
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

    .confirm-details { flex: 1; min-width: 280px; }
    .confirm-stars { font-size: 18px; }
    .confirm-desc { font-size: 14.5px; line-height: 1.6; max-width: 640px; }

    .confirm-info-grid { display: flex; gap: 16px; flex-wrap: wrap; }
    .confirm-info-item {
        display: flex; align-items: center; gap: 12px;
        background: #1e293b; border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px; padding: 12px 18px; flex: 1; min-width: 200px;
    }
    .confirm-info-item i { font-size: 20px; color: #4dabf7; flex-shrink: 0; }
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

    .btn-confirm-borrow {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        border: none; border-radius: 12px; padding: 14px; font-weight: 700;
        transition: all 0.2s ease; box-shadow: 0 6px 18px rgba(78, 115, 223, 0.35);
    }
    .btn-confirm-borrow:hover { transform: translateY(-2px); filter: brightness(1.08); box-shadow: 0 10px 24px rgba(78, 115, 223, 0.5); }
    .btn-confirm-borrow:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }

    .kun-soni-badge {
        display: flex; align-items: center;
        background: rgba(77, 171, 247, 0.12);
        border: 1px solid rgba(77, 171, 247, 0.35);
        color: #4dabf7;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13.5px;
        font-weight: 700;
        width: fit-content;
    }

    .confirm-already-badge, .confirm-unavailable-badge {
        display: flex; align-items: center;
        border-radius: 12px; padding: 14px 18px;
    }
    .confirm-already-badge { background: rgba(28, 200, 138, 0.12); border: 1px solid rgba(28, 200, 138, 0.35); color: #1cc88a; }
    .confirm-unavailable-badge { background: rgba(220, 53, 69, 0.12); border: 1px solid rgba(220, 53, 69, 0.35); color: #f87171; }

    @media (max-width: 767px) {
        .confirm-wrapper { flex-direction: column; padding: 18px; gap: 18px; }
        .confirm-cover { width: 100%; flex: none; height: 240px; }
        .confirm-details { min-width: 0; }
        .confirm-details h2 { font-size: 20px; }
        .confirm-desc { font-size: 13.5px; }

        .confirm-info-grid { gap: 10px; }
        .confirm-info-item { min-width: 100%; padding: 10px 14px; }
        .confirm-info-item i { font-size: 17px; }
        .confirm-info-value { font-size: 14px; }

        .confirm-terms { padding: 14px; }
        .confirm-terms-list li { font-size: 12.5px; }

        .kun-soni-badge { width: 100%; font-size: 12.5px; }
        .btn-confirm-borrow { font-size: 14px; padding: 13px; }

        .confirm-already-badge, .confirm-unavailable-badge { padding: 12px 14px; font-size: 13px; }
    }

    @media (max-width: 400px) {
        .confirm-cover { height: 200px; }
        .confirm-details h2 { font-size: 18px; }
    }
</style>
@endsection