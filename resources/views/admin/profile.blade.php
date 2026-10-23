@extends('layouts.app')

@section('content')
<style>
    /* =====================================================================
       PROFIL SAHIFASI — RESPONSIV TUZATISHLAR
       ===================================================================== */

    /* "Profil ma'lumotlari" kartasi — yangi, ixcham dizayn.
       Har bir maydon o'z rangli ikonkasi bilan alohida "chip" ko'rinishida,
       uzun matnlar (masalan email) endi kartadan tashqariga chiqib ketmaydi. */
    .profile-info-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.035);
        border: 1px solid rgba(255, 255, 255, 0.05);
        transition: background 0.2s ease, border-color 0.2s ease;
    }
    .info-item:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(78, 115, 223, 0.25);
    }
    .info-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .info-icon.c-primary   { background: rgba(78, 115, 223, 0.15);  color: #4e73df; }
    .info-icon.c-success   { background: rgba(56, 239, 125, 0.15);  color: #38ef7d; }
    .info-icon.c-info      { background: rgba(59, 130, 246, 0.15);  color: #60a5fa; }
    .info-icon.c-warning   { background: rgba(245, 158, 11, 0.15);  color: #fbbf24; }
    .info-icon.c-danger    { background: rgba(248, 113, 113, 0.15); color: #f87171; }
    .info-icon.c-secondary { background: rgba(148, 163, 184, 0.15); color: #94a3b8; }
    .info-content {
        min-width: 0;
        flex: 1;
    }
    .info-label {
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        margin-bottom: 3px;
    }
    .info-value {
        font-weight: 700;
        color: #ffffff;
        font-size: 14px;
        line-height: 1.4;
        word-break: break-word;
        overflow-wrap: break-word;
        max-width: 100%;
    }
    /* Email uzun bo'lsa ham chiroyli, "m" kabi bitta harf tashlanib qolmasin
       uchun so'z o'rtasidan emas, faqat kerak bo'lgan joydan uziladi */
    .info-item .info-value {
        hyphens: auto;
    }
    .email-masked { display: none; }

    /* Kompyuterda o'ng tomondagi "Profil ma'lumotlari" kartasi biroz kengroq bo'lsin */
    @media (min-width: 992px) {
        .col-lg-8.profile-main-col { flex: 0 0 auto; width: 58.333333%; }
        .col-lg-4.profile-info-col { flex: 0 0 auto; width: 41.666667%; }
    }

    @media (max-width: 991.98px) {
        .container.py-4 { padding-left: 16px; padding-right: 16px; }
        .card-body.p-4 { padding: 24px 22px !important; }
    }

    @media (max-width: 767.98px) {
        .container.py-4 { padding-left: 12px; padding-right: 12px; padding-top: 16px !important; }
        .col-lg-8, .col-lg-4 { padding-left: 8px; padding-right: 8px; }
        .card.bg-dark.text-white.border-0.shadow { border-radius: 14px !important; }
        .card-body.p-4 { padding: 18px 12px !important; }
        h3.mb-3 { font-size: 19px; }
        h3.mb-3 i { font-size: 17px; }
        p.text-muted { font-size: 13px; }

        .row > .col-md-6,
        .row > .col-md-4,
        .row > .col-md-8 {
            margin-bottom: 4px;
        }

        /* Profil rasm bo'limi: markazlashtirilgan, tugmalar to'liq eniga */
        #avatarPreview {
            width: 120px !important;
            height: 120px !important;
        }
        .col-md-4.text-center .d-flex.justify-content-end.align-items-center.mt-3 {
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
            margin-left: 0 !important;
            gap: 10px !important;
        }
        #uploadBtn, #removeImageBtn {
            width: 100% !important;
            min-width: 0 !important;
        }

        /* Saqlash tugmasi to'liq eniga */
        .d-flex.justify-content-end.mt-4 {
            justify-content: stretch !important;
        }
        .d-flex.justify-content-end.mt-4 .btn-primary {
            width: 100%;
            min-width: 0 !important;
        }

        /* O'ng tomondagi "Profil ma'lumotlari" kartasi */
        .d-flex.justify-content-between.align-items-start.mb-3 {
            flex-wrap: wrap;
            gap: 12px;
        }
        #smallAvatarPreview {
            width: 56px !important;
            height: 56px !important;
        }
    }

    @media (max-width: 575.98px) {
        .card-body.p-4 { padding: 18px 14px !important; }
        h3.mb-3 { font-size: 18px; }
        .form-group label.small { font-size: 11.5px; }
        .form-control.bg-dark {
            font-size: 15px !important;
            padding: 10px 12px !important;
        }
        .alert.alert-secondary small { font-size: 11.5px; }
        #avatarPreview { width: 100px !important; height: 100px !important; }
        .info-item { padding: 11px 10px; gap: 10px; }
        .info-icon { width: 32px; height: 32px; min-width: 32px; font-size: 13px; }
        .info-value { font-size: 13.5px; }
        .info-label { font-size: 10px; }
        /* Faqat telefon (mobil) o'lchamida email qisqartirilgan holatda ko'rsatiladi */
        .email-full { display: none; }
        .email-masked { display: inline; }
    }
</style>
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8 profile-main-col">
            <div class="card bg-dark text-white border-0 shadow" style="border-radius: 18px; background-color: #111827 !important;">
                <div class="card-body p-4">
                    <h3 class="mb-3"><i class="fas fa-user-circle text-primary mr-2"></i> Profil</h3>
                    <p class="text-muted">Bu yerda profilingizni tahrirlashingiz mumkin. Kerakli maydonlarni to'ldirib saqlang.</p>

                 

                    <form method="POST" action="{{ route('admin.profile') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-id-badge mr-1"></i> Ism</label>
                                    <input type="text" name="name" class="form-control bg-dark text-white" value="{{ old('name', $user->name ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-user-tag mr-1"></i> Familya</label>
                                    <input type="text" name="surname" class="form-control bg-dark text-white" value="{{ old('surname', $user->surname ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-envelope mr-1"></i> Email</label>
                                    <input type="email" name="email" class="form-control bg-dark text-white" value="{{ old('email', $user->email ?? '') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-phone mr-1"></i> Telefon</label>
                                    <input type="text" name="phone" class="form-control bg-dark text-white" value="{{ old('phone', $user->phone ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-map-marker-alt mr-1"></i> Viloyat</label>
                                    <input type="text" name="viloyat" class="form-control bg-dark text-white" value="{{ old('viloyat', $user->viloyat ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-map-pin mr-1"></i> Tuman</label>
                                    <input type="text" name="tuman" class="form-control bg-dark text-white" value="{{ old('tuman', $user->tuman ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-birthday-cake mr-1"></i> Yosh</label>
                                    <input type="number" name="yosh" class="form-control bg-dark text-white" value="{{ old('yosh', $user->yosh ?? '') }}" min="0">
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-calendar-alt mr-1"></i> Tug'ilgan sana</label>
                                    <input type="date" name="tugilgan" class="form-control bg-dark text-white" value="{{ old('tugilgan', optional($user->tugilgan)->format('Y-m-d') ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-lock mr-1"></i> Parol (o'zgartirish uchun)</label>
                                    <input type="password" name="password" class="form-control bg-dark text-white" autocomplete="new-password">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small text-muted"><i class="fas fa-lock-open mr-1"></i> Parolni tasdiqlash</label>
                                    <input type="password" name="password_confirmation" class="form-control bg-dark text-white" autocomplete="new-password">
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <h6 class="text-muted">Profil rasm</h6>
                            </div>

                            <div class="col-md-4 text-center">
                                <div class="mb-2">
                                    <div id="avatarPreview" style="width:140px;height:140px;border-radius:50%;overflow:hidden;margin:0 auto;border:4px solid rgba(255,255,255,0.06);">
                                        @if(!empty($user->profile_image))
                                            <img src="{{ asset('storage/' . $user->profile_image) }}" id="avatarImg" style="width:100%;height:100%;object-fit:cover;display:block;" alt="profile">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center bg-secondary" style="width:100%;height:100%;">
                                                <i class="fas fa-user fa-3x text-white"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end align-items-center mt-3" style="gap: .5rem; margin-left: auto; width: fit-content;">
                                    <button type="button" id="uploadBtn" class="btn btn-light btn-sm" style="min-width: 120px; padding: .45rem 1rem; font-size: .92rem; border-radius: 20px;"><i class="fas fa-upload mr-2"></i> Yuklash</button>
                                    <input type="file" name="profile_image" id="profile_image" accept="image/*" style="display:none;">
                                    <input type="hidden" name="remove_image" id="remove_image" value="0">
                                    <button type="button" id="removeImageBtn" class="btn btn-danger btn-sm" style="min-width: 120px; padding: .45rem 1rem; font-size: .92rem; border-radius: 20px;"><i class="fas fa-trash-alt mr-2"></i> O'chirish</button>
                                </div>
                                <div class="text-center mt-2">
                                    <small class="text-muted">Yuklash - yangi profil rasm tanlash. O'chirish - mavjud rasmni olib tashlash.</small>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="alert alert-secondary" style="background:transparent;border:1px dashed rgba(255,255,255,0.06);">
                                    <small class="text-muted">Profil rasmni yuklash uchun "Yuklash" tugmasini bosing. Rasm maksimal 2MB bo'lishi mumkin. "O'chirish" belgilansa eski rasm serverdan o'chiriladi.</small>
                                </div>
                            </div>

                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button class="btn btn-primary" type="submit" style="min-width: 190px; padding: .55rem 1.25rem; font-size: .95rem; transition: transform .15s ease, box-shadow .15s ease; border-radius: 20px;"><i class="fas fa-save mr-2"></i> Saqlash</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4 profile-info-col">
            <div class="card bg-dark text-white border-0 shadow" style="border-radius: 18px; background-color: #111827 !important;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1">Profil ma'lumotlari</h5>
                            <small class="text-muted">Shaxsiy va aloqa ma'lumotlari.</small>
                        </div>
                        <div id="smallAvatarPreview" style="width:70px;height:70px;border-radius:50%;overflow:hidden;border:3px solid rgba(78,115,223,0.2);">
                            @if(!empty($user->profile_image))
                                <img id="smallAvatarImg" src="{{ asset('storage/' . $user->profile_image) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" alt="profile">
                            @else
                                <div id="smallAvatarPlaceholder" class="d-flex align-items-center justify-content-center" style="width:100%;height:100%;">
                                    <i class="fas fa-user fa-2x text-white"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="profile-info-list">
                        <div class="info-item">
                            <div class="info-icon c-primary"><i class="fas fa-user-circle"></i></div>
                            <div class="info-content">
                                <div class="info-label">Ism va familya</div>
                                <div class="info-value">{{ $user->name }} {{ $user->surname }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon c-success"><i class="fas fa-id-badge"></i></div>
                            <div class="info-content">
                                <div class="info-label">Rol</div>
                                <div class="info-value">{{ ucfirst($user->rol ?? '-') }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon c-info"><i class="fas fa-envelope"></i></div>
                            <div class="info-content">
                                <div class="info-label">Email</div>
                                @php
                                    $emailParts = explode('@', $user->email ?? '');
                                    $emailLocal = $emailParts[0] ?? '';
                                    $emailDomain = $emailParts[1] ?? '';
                                    $emailMasked = strlen($emailLocal) > 4
                                        ? substr($emailLocal, 0, 4) . '*****@' . $emailDomain
                                        : $user->email;
                                @endphp
                                <div class="info-value" title="{{ $user->email }}">
                                    <span class="email-full">{{ $user->email }}</span>
                                    <span class="email-masked">{{ $emailMasked }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon c-warning"><i class="fas fa-phone"></i></div>
                            <div class="info-content">
                                <div class="info-label">Telefon</div>
                                <div class="info-value">{{ $user->phone ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon c-danger"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="info-content">
                                <div class="info-label">Manzil</div>
                                <div class="info-value">{{ ($user->viloyat ?? '-') . ' / ' . ($user->tuman ?? '-') }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon c-secondary"><i class="fas fa-birthday-cake"></i></div>
                            <div class="info-content">
                                <div class="info-label">Yosh</div>
                                <div class="info-value">{{ $user->yosh ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon c-primary"><i class="fas fa-calendar-alt"></i></div>
                            <div class="info-content">
                                <div class="info-label">Tug'ilgan sana</div>
                                <div class="info-value">{{ $user->tugilgan ? \Carbon\Carbon::parse($user->tugilgan)->format('d-m-Y') : '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <style>
        #uploadBtn:hover, #removeImageBtn:hover, .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
        }
    </style>
    <script>
// Upload button triggers file input
document.getElementById('uploadBtn')?.addEventListener('click', function(){
    document.getElementById('profile_image').click();
});

// Preview uploaded image
document.getElementById('profile_image')?.addEventListener('change', function(e){
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev){
        let avatar = document.getElementById('avatarImg');
        const cont = document.getElementById('avatarPreview');
        if (!avatar) {
            avatar = document.createElement('img');
            avatar.id = 'avatarImg';
            avatar.style.width = '100%';
            avatar.style.height = '100%';
            avatar.style.objectFit = 'cover';
            cont.innerHTML = '';
            cont.appendChild(avatar);
        }
        avatar.src = ev.target.result;
        document.getElementById('remove_image').value = '0';
        const top = document.getElementById('topProfileAvatar');
        if (top) {
            top.innerHTML = '<img src="'+ev.target.result+'" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;">';
        }
        const small = document.getElementById('smallAvatarImg');
        const smallHolder = document.getElementById('smallAvatarPlaceholder');
        if (small) {
            small.src = ev.target.result;
        } else if (smallHolder) {
            const container = document.getElementById('smallAvatarPreview');
            container.innerHTML = '<img id="smallAvatarImg" src="'+ev.target.result+'" style="width:100%;height:100%;object-fit:cover;" alt="profile">';
        }
    };
    reader.readAsDataURL(file);
});

// Remove image button behavior
document.getElementById('removeImageBtn')?.addEventListener('click', function(){
    document.getElementById('remove_image').value = '1';
    const cont = document.getElementById('avatarPreview');
    cont.innerHTML = '<div class="d-flex align-items-center justify-content-center bg-secondary" style="width:100%;height:100%;"><i class="fas fa-user fa-3x text-white"></i></div>';
    const fileInput = document.getElementById('profile_image');
    if (fileInput) fileInput.value = '';
    const top = document.getElementById('topProfileAvatar');
    if (top) {
        top.innerHTML = '<span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>';
    }
    const small = document.getElementById('smallAvatarPreview');
    if (small) {
        small.innerHTML = '<div id="smallAvatarPlaceholder" class="d-flex align-items-center justify-content-center" style="width:100%;height:100%;"><i class="fas fa-user fa-3x text-white"></i></div>';
    }
});
</script>
@endpush

@endsection