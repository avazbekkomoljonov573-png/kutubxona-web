@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card bg-dark text-white border-0 shadow" style="border-radius: 18px; background-color: #111827 !important;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-1"><i class="fas fa-history text-primary mr-2"></i> Tarix</h3>
                    <p class="text-muted mb-0">Bu yerda kutubxona faoliyati tarixiy ma'lumotlari ko'rsatiladi.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0" style="background: #1e293b; border-radius: 14px;">
                        <div class="card-body">
                            <h5 class="text-primary"><i class="fas fa-book mr-2"></i> Jami kitoblar</h5>
                            <p class="display-4 font-weight-bold mb-0">125</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0" style="background: #1e293b; border-radius: 14px;">
                        <div class="card-body">
                            <h5 class="text-success"><i class="fas fa-undo-alt mr-2"></i> Arindagi kitoblar</h5>
                            <p class="display-4 font-weight-bold mb-0">18</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0" style="background: #1e293b; border-radius: 14px;">
                        <div class="card-body">
                            <h5 class="text-warning"><i class="fas fa-user-check mr-2"></i> O'quvchilar</h5>
                            <p class="display-4 font-weight-bold mb-0">64</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
