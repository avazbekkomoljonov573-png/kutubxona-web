@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card bg-dark text-white border-0 shadow" style="border-radius: 18px; background-color: #111827 !important;">
        <div class="card-body p-4">
            <h3 class="mb-3"><i class="fas fa-bell text-warning mr-2"></i> Bildirishnomalar</h3>
            <p class="text-muted">Bu yerda sizga admin tomonidan yuborilgan bildirishnomalar ko'rsatiladi.</p>
            <div class="alert alert-secondary" style="background: #1e293b; border-color: rgba(255,255,255,0.08);">
                <i class="fas fa-info-circle mr-2"></i> Hozircha bildirishnomalar mavjud emas.
            </div>
        </div>
    </div>
</div>
@endsection
