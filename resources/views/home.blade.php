@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow" style="background: linear-gradient(135deg, #111827, #1f2937); border-radius: 20px;">
                <div class="card-body p-4 p-md-5 text-center">
                    <p class="lead text-light mb-0 hero-subtitle">
                        Hush kelibsiz! Saytimizda siz uchun qulay va muntazam kutubxona tajribasi yaratilgan. Sizni yana ko'rganimizdan xursandmiz!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hero-marquee-wrapper {
        overflow: hidden;
        width: 100%;
        display: flex;
        justify-content: center;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 999px;
        padding: 0.8rem 0;
        box-shadow: inset 0 0 20px rgba(78,115,223,0.15);
    }

    .hero-marquee {
        display: inline-flex;
        align-items: center;
        gap: 2rem;
        white-space: nowrap;
        font-size: 1.8rem;
        font-weight: 800;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        text-shadow: 0 0 10px rgba(255,255,255,0.25);
        animation: marquee 10s linear infinite;
        will-change: transform;
    }

    .hero-marquee span {
        display: inline-block;
        padding-right: 1rem;
    }

    .hero-subtitle {
        animation: fadeUp 1.2s ease-out forwards;
        animation-delay: 0.2s;
        opacity: 0;
    }

    @keyframes marquee {
        from {
            transform: translateX(10%);
        }
        to {
            transform: translateX(-50%);
        }
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection
