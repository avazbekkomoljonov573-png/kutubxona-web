@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #0f172a; /* To'q va jozibali fon */
    }
    /* Yonib turuvchi (Neon Glow) effektli karta */
    .neon-card {
        border-radius: 16px;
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
    /* Inputlar uchun zamonaviy dizayn */
    .custom-input {
        background-color: #334155 !important;
        border: 1px solid #475569;
        color: #ffffff !important;
        border-radius: 8px !important;
        padding-left: 45px !important;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    .custom-input::placeholder {
        color: #94a3b8;
    }
    .custom-input:focus {
        border-color: #38ef7d;
        box-shadow: 0 0 10px rgba(56, 239, 125, 0.3);
    }
    .input-icon-wrapper {
        position: relative;
    }
    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 10;
        font-size: 14px;
    }
    /* Tugma hover effekti */
    .btn-modern {
        background: linear-gradient(45deg, #4e73df, #11998e);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 15px rgba(56, 239, 125, 0.4);
        opacity: 0.95;
    }
    .login-link {
        color: #94a3b8;
        font-size: 13px;
        text-decoration: none;
    }
    .login-link:hover {
        color: #38ef7d;
        text-decoration: none;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8"> <div class="neon-card p-4 p-md-5">
                
                <div class="text-center mb-4">
                    <div class="mb-2">
                        <i class="fas fa-user-shield fa-2.5x" style="color: #38ef7d;"></i>
                    </div>
                    <h4 class="font-weight-bold text-white mb-1">Ro'yxatdan o'tish</h4>
                    <p class="small text-muted">Ma'lumotlarni kiriting va tizimdan to'liq foydalaning</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label class="small mb-1 font-weight-bold text-white" for="name">To'liq ismingiz</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input id="name" type="text" class="form-control custom-input py-4 @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required placeholder="Vali Aliyev">
                            </div>
                            @error('name')
                                <span class="invalid-feedback d-block small" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label class="small mb-1 font-weight-bold text-white" for="email">Email manzil</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input id="email" type="email" class="form-control custom-input py-4 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="namuna@mail.com">
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block small" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label class="small mb-1 font-weight-bold text-white" for="password">Yangi parol</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input id="password" type="password" class="form-control custom-input py-4 @error('password') is-invalid @enderror" name="password" required placeholder="Kamida 8 ta belgi">
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block small" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group mb-4">
                            <label class="small mb-1 font-weight-bold text-white" for="password-confirm">Parolni tasdiqlang</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-check-double input-icon"></i>
                                <input id="password-confirm" type="password" class="form-control custom-input py-4" name="password_confirmation" required placeholder="Parolni qayta kiriting">
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary">
                        <a class="login-link" href="{{ route('login') }}">
                            <i class="fas fa-arrow-left mr-1"></i> Hisobingiz bormi? Kirish
                        </a>
                        <button type="submit" class="btn btn-modern px-5 py-2 text-white">
                            Profil ochish <i class="fas fa-rocket ml-2 small"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection