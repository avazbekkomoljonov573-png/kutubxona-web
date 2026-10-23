@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    body {
        background-color: #0f172a; /* To'q va jozibali fon */
    }

    .auth-wrap {
        min-height: calc(100vh - 120px);
        display: flex;
        align-items: center;
    }

    /* Yonib turuvchi (Neon Glow) effektli karta */
    .neon-card {
        border-radius: 18px;
        background: #1e293b;
        border: 1px solid rgba(78, 115, 223, 0.2);
        box-shadow: 0 0 15px rgba(78, 115, 223, 0.2), 0 0 30px rgba(78, 115, 223, 0.1);
        transition: all 0.5s ease;
        animation: pulseGlow 3s infinite alternate;
    }
    /* Chiroqlarning sekin o'ynab turishi (Animation) */
    @keyframes pulseGlow {
        0% {
            box-shadow: 0 0 15px rgba(78, 115, 223, 0.2), 0 0 30px rgba(78, 115, 223, 0.1);
        }
        100% {
            box-shadow: 0 0 25px rgba(78, 115, 223, 0.4), 0 0 50px rgba(17, 153, 142, 0.2);
            border-color: rgba(17, 153, 142, 0.4);
        }
    }

    .auth-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        background: rgba(56, 239, 125, 0.12);
        border: 1px solid rgba(56, 239, 125, 0.25);
        flex-shrink: 0;
    }
    .auth-icon i { font-size: 24px; color: #38ef7d; }

    .auth-title {
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 6px;
        font-size: 22px;
        letter-spacing: -0.01em;
    }
    .auth-subtitle {
        color: #94a3b8;
        font-size: 13.5px;
        line-height: 1.5;
        margin-bottom: 0;
    }

    .field-label {
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #cbd5e1;
        margin-bottom: 6px;
        display: block;
    }

    /* Inputlar uchun zamonaviy dizayn */
    .custom-input {
        background-color: #334155 !important;
        border: 1px solid #475569;
        color: #ffffff !important;
        border-radius: 10px !important;
        padding: 13px 16px 13px 45px !important;
        transition: all 0.3s ease;
        font-size: 14.5px;
        width: 100%;
        height: auto;
        line-height: 1.4;
        box-sizing: border-box;
        -webkit-appearance: none;
        appearance: none;
    }
    .custom-input::placeholder {
        color: #64748b;
    }
    .custom-input:focus {
        border-color: #38ef7d;
        box-shadow: 0 0 10px rgba(56, 239, 125, 0.3);
        outline: none;
    }

    /* Brauzer avtofill (autofill) fonini majburan to'q qilib qo'yish.
       Aks holda Chrome/Safari inputni oq/och rangga bo'yab, dizaynni buzib yuboradi. */
    .custom-input:-webkit-autofill,
    .custom-input:-webkit-autofill:hover,
    .custom-input:-webkit-autofill:focus,
    .custom-input:-webkit-autofill:active {
        -webkit-text-fill-color: #ffffff !important;
        -webkit-box-shadow: 0 0 0 1000px #334155 inset !important;
        box-shadow: 0 0 0 1000px #334155 inset !important;
        caret-color: #ffffff;
        transition: background-color 9999s ease-in-out 0s;
    }

    .input-icon-wrapper {
        position: relative;
    }
    .input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 10;
        font-size: 14px;
        pointer-events: none;
    }

    .invalid-feedback.d-block {
        color: #f87171;
        font-size: 12.5px;
        margin-top: 6px;
    }

    /* Tugma hover effekti */
    .btn-modern {
        background: linear-gradient(45deg, #4e73df, #11998e);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14.5px;
        padding: 13px 30px;
        transition: all 0.25s ease;
        white-space: nowrap;
        cursor: pointer;
    }
    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 15px rgba(56, 239, 125, 0.4);
        opacity: 0.95;
        color: white;
    }
    .login-link {
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .login-link:hover {
        color: #38ef7d;
        text-decoration: none;
    }

    .auth-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding-top: 22px;
        margin-top: 6px;
        border-top: 1px solid rgba(148, 163, 184, 0.18);
        flex-wrap: wrap;
    }

    .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    /* =====================================================================
       RESPONSIV BOSQICHLAR (Bootstrap grid bilan mos):
       - 991px dan past  → planshet (masalan iPad)
       - 767px dan past  → kichik planshet / katta telefon (masalan iPhone Plus, Bootstrap "md")
       - 575px dan past  → oddiy telefon (Bootstrap "sm", aynan shu yerdan "mobil ko'rinish" boshlanadi)
       - 400px dan past  → kichik telefon ekrani (iPhone SE va shunga o'xshash)
       ===================================================================== */

    /* --- Planshet: bo'shliqlar biroz siqiladi --- */
    @media (max-width: 991.98px) {
        .auth-wrap { min-height: calc(100vh - 100px); }
        .field-row { gap: 14px; }
    }

    /* --- Kichik planshet / katta telefon --- */
    @media (max-width: 767.98px) {
        .auth-wrap { min-height: calc(100vh - 80px); padding-top: 16px; padding-bottom: 16px; }
        .neon-card { border-radius: 14px; }
        .auth-icon { width: 54px; height: 54px; border-radius: 14px; margin-bottom: 12px; }
        .auth-icon i { font-size: 21px; }
        .auth-title { font-size: 19px; }
        .auth-subtitle { font-size: 13px; }
    }

    /* --- Telefon: bu yerdan haqiqiy "mobil ko'rinish" boshlanadi --- */
    @media (max-width: 575.98px) {
        body { background-image: none; }
        .container.auth-wrap {
            padding-left: 10px;
            padding-right: 10px;
        }
        .row.justify-content-center.w-100 { margin-left: 0; margin-right: 0; }
        .col-12.col-sm-10.col-md-8.col-lg-7 {
            width: 100%;
            max-width: 100%;
            padding-left: 0;
            padding-right: 0;
        }
        .auth-wrap { min-height: 100vh; align-items: flex-start; padding-top: 22px; }
        .neon-card { border-radius: 16px; box-shadow: 0 0 12px rgba(78, 115, 223, 0.25); }
        .neon-card.p-4.p-md-5 { padding: 30px 22px !important; }
        .auth-icon { width: 48px; height: 48px; margin-bottom: 10px; }
        .auth-icon i { font-size: 18px; }
        .auth-title { font-size: 18px; }
        .auth-subtitle { font-size: 12.5px; padding: 0 4px; }
        .field-label { font-size: 12px; margin-bottom: 5px; }
        .custom-input {
            font-size: 16px; /* 16px = iOS Safari avtomatik zoom qilishining oldini oladi */
            padding: 12px 14px 12px 40px !important;
            border-radius: 9px !important;
        }
        .input-icon { left: 13px; font-size: 13px; }

        /* Ism/email va parollar endi ustma-ust bitta ustunda, har biriga teng bo'shliq beriladi */
        .field-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
        .field-row .form-group {
            margin-bottom: 14px !important;
        }
        .field-row.mb-4 .form-group:last-child {
            margin-bottom: 0 !important;
        }

        .btn-modern { font-size: 14px; padding: 13px 20px; border-radius: 9px; }
        .auth-footer {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 12px;
            padding-top: 16px;
        }
        .auth-footer .btn-modern {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-footer .login-link { text-align: center; font-size: 13px; }
    }

    /* --- Kichik telefon ekrani (masalan iPhone SE, 375px va undan tor) --- */
    @media (max-width: 400px) {
        .container.auth-wrap { padding-left: 6px; padding-right: 6px; }
        .neon-card.p-4.p-md-5 { padding: 26px 16px !important; }
        .auth-title { font-size: 17px; }
        .auth-subtitle { font-size: 11.5px; }
        .custom-input { padding: 11px 12px 11px 38px !important; }
        .btn-modern { font-size: 13.5px; padding: 12px 16px; }
    }
</style>

<div class="container auth-wrap">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-sm-10 col-md-8 col-lg-7">
            <div class="neon-card p-4 p-md-5">

                <div class="text-center mb-4">
                    <div class="auth-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h4 class="auth-title">Ro'yxatdan o'tish</h4>
                    <p class="auth-subtitle">Ma'lumotlarni kiriting va tizimdan to'liq foydalaning</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="field-row mb-3">
                        <div class="form-group mb-3 mb-md-0">
                            <label class="field-label" for="name">To'liq ismingiz</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input id="name" type="text" class="custom-input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required placeholder="Vali Aliyev">
                            </div>
                            @error('name')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mb-3 mb-md-0">
                            <label class="field-label" for="email">Email manzil</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input id="email" type="email" class="custom-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="namuna@mail.com">
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="field-row mb-4">
                        <div class="form-group mb-3 mb-md-0">
                            <label class="field-label" for="password">Yangi parol</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input id="password" type="password" class="custom-input @error('password') is-invalid @enderror" name="password" required placeholder="Kamida 8 ta belgi">
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label class="field-label" for="password-confirm">Parolni tasdiqlang</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-check-double input-icon"></i>
                                <input id="password-confirm" type="password" class="custom-input" name="password_confirmation" required placeholder="Parolni qayta kiriting">
                            </div>
                        </div>
                    </div>

                    <div class="auth-footer">
                        <a class="login-link" href="{{ route('login') }}">
                            <i class="fas fa-arrow-left mr-1"></i> Hisobingiz bormi? Kirish
                        </a>
                        <button type="submit" class="btn-modern">
                            Profil ochish <i class="fas fa-rocket ml-2 small"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection