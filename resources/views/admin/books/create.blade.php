@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Sarlavha --}}
    <div class="d-flex justify-content-between align-items-center mb-4 header-animate flex-wrap header-row">
        <div>
            <h3 class="text-white font-weight-bold mb-1">
                <i class="fas fa-plus-circle text-primary mr-2 icon-spin-hover"></i> Yangi Kitob Qo'shish
            </h3>
            <p class="text-muted small mb-0">Raqamli kutubxonaga yangi kitob qo'shish formasini to'ldiring</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary rounded-pill px-4 py-2 btn-anim back-btn">
            <i class="fas fa-arrow-left mr-2 icon-arrow"></i> Orqaga
        </a>
    </div>

    {{-- Forma --}}
    <div class="card text-white border-0 shadow-sm card-animate" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">
            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    {{-- Kitob nomi --}}
                    <div class="col-12 col-md-6 mb-4 field-animate" style="--delay: 0.05s">
                        <label for="nomi" class="form-label text-uppercase font-weight-bold small text-muted">
                            <i class="fas fa-book mr-1 field-icon"></i> Kitob Nomi <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control bg-dark text-white border-secondary input-anim @error('nomi') is-invalid @enderror" 
                               id="nomi" name="nomi" placeholder="Kitob nomini kiriting" required 
                               value="{{ old('nomi') }}" style="height: 40px;">
                        @error('nomi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Muallif --}}
                    <div class="col-12 col-md-6 mb-4 field-animate" style="--delay: 0.1s">
                        <label for="muallif" class="form-label text-uppercase font-weight-bold small text-muted">
                            <i class="fas fa-user-edit mr-1 field-icon"></i> Muallif <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control bg-dark text-white border-secondary input-anim @error('muallif') is-invalid @enderror" 
                               id="muallif" name="muallif" placeholder="Muallif nomini kiriting" required 
                               value="{{ old('muallif') }}" style="height: 40px;">
                        @error('muallif')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    {{-- Kitob Turi --}}
                    <div class="col-12 col-md-6 mb-4 field-animate" style="--delay: 0.15s">
                        <label for="turi" class="form-label text-uppercase font-weight-bold small text-muted">
                            <i class="fas fa-layer-group mr-1 field-icon"></i> Kitob Turi <span class="text-danger">*</span>
                        </label>
                        <select class="form-control bg-dark text-white border-secondary input-anim @error('turi') is-invalid @enderror" 
                                id="turi" name="turi" required style="height: 40px;">
                            <option value="" disabled selected>Turini tanlang</option>
                            <option value="darslik" {{ old('turi') == 'darslik' ? 'selected' : '' }}>
                                Maktab darsliklari
                            </option>
                            <option value="badiiy" {{ old('turi') == 'badiiy' ? 'selected' : '' }}>
                                Badiiy kitoblar
                            </option>
                            <option value="elektron" {{ old('turi') == 'elektron' ? 'selected' : '' }}>
                                Elektron kitoblar
                            </option>
                        </select>
                        @error('turi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Umumiy Nusxa --}}
                    <div class="col-12 col-md-6 mb-4 field-animate" style="--delay: 0.2s">
                        <label for="umumiy_nusxa" class="form-label text-uppercase font-weight-bold small text-muted">
                            <i class="fas fa-copy mr-1 field-icon"></i> Umumiy Nusxa Soni <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control bg-dark text-white border-secondary input-anim @error('umumiy_nusxa') is-invalid @enderror" 
                               id="umumiy_nusxa" name="umumiy_nusxa" placeholder="Nusxa sonini kiriting" required min="1"
                               value="{{ old('umumiy_nusxa') }}" style="height: 40px;">
                        @error('umumiy_nusxa')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    {{-- Boshlang'ich Nusxa --}}
                    <div class="col-12 col-md-6 mb-4 field-animate" style="--delay: 0.25s">
                        <label for="bosh_nusxa" class="form-label text-uppercase font-weight-bold small text-muted">
                            <i class="fas fa-boxes mr-1 field-icon"></i> Mavjud Nusxalar Soni <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control bg-dark text-white border-secondary input-anim @error('bosh_nusxa') is-invalid @enderror" 
                               id="bosh_nusxa" name="bosh_nusxa" placeholder="Mavjud nusxalarni kiriting" required min="0"
                               value="{{ old('bosh_nusxa') }}" style="height: 40px;">
                        @error('bosh_nusxa')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Kitob kutubxonada necha nusxasi borligini kiriting</small>
                    </div>

                    {{-- Kitob Rasmi --}}
                    <div class="col-12 col-md-6 mb-4 field-animate" style="--delay: 0.3s">
                        <label for="rasm" class="form-label text-uppercase font-weight-bold small text-muted">
                            <i class="fas fa-image mr-1 field-icon"></i> Kitob Rasmi
                        </label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input bg-dark text-white border-secondary @error('rasm') is-invalid @enderror" 
                                   id="rasm" name="rasm" accept="image/*" onchange="previewImage(event)">
                            <label class="custom-file-label file-label-anim" for="rasm">
                                <i class="fas fa-cloud-upload-alt mr-2"></i>Fayl tanlang...
                            </label>
                        </div>
                        @error('rasm')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="preview" class="mt-3"></div>
                    </div>
                </div>

                {{-- Izoh / Sharhlar --}}
                <div class="mb-4 field-animate" style="--delay: 0.35s">
                    <label for="izoh" class="form-label text-uppercase font-weight-bold small text-muted">
                        <i class="fas fa-comment-alt mr-1 field-icon"></i> Izoh / Sharhlar
                    </label>
                    <textarea class="form-control bg-dark text-white border-secondary input-anim @error('izoh') is-invalid @enderror" 
                              id="izoh" name="izoh" rows="4" placeholder="Kitob haqida izoh yoki sharhlar..." 
                              style="resize: vertical;">{{ old('izoh') }}</textarea>
                    @error('izoh')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tugmalar --}}
                <div class="d-flex justify-content-between field-animate form-btn-row" style="--delay: 0.4s">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary rounded-pill px-4 py-2 btn-anim">
                        <i class="fas fa-times mr-2 icon-rotate-hover"></i> Bekor qilish
                    </a>
                    <button type="submit" class="btn btn-success rounded-pill px-4 py-2 btn-anim btn-save">
                        <i class="fas fa-save mr-2 icon-bounce"></i> Saqlash
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* ==== Umumiy kirish animatsiyasi ==== */
    @keyframes fadeSlideDown {
        from { opacity: 0; transform: translateY(-16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.97); }
        to { opacity: 1; transform: scale(1); }
    }

    .header-animate {
        animation: fadeSlideDown 0.5s ease-out;
    }

    .card-animate {
        animation: fadeSlideUp 0.5s ease-out 0.1s both;
        transition: box-shadow 0.3s ease, transform 0.3s ease;
    }

    .card-animate:hover {
        box-shadow: 0 8px 30px rgba(0, 123, 255, 0.15) !important;
    }

    .field-animate {
        animation: fadeSlideUp 0.5s ease-out both;
        animation-delay: var(--delay, 0s);
    }

    /* ==== Label ikonalari ==== */
    .field-icon {
        color: #6c8fff;
        transition: transform 0.3s ease, color 0.3s ease;
    }

    .field-animate:hover .field-icon {
        transform: scale(1.2) rotate(-8deg);
        color: #4dabf7;
    }

    /* ==== Inputlar ==== */
    .input-anim {
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.15s ease;
    }

    .input-anim:focus {
        border-color: #4dabf7 !important;
        box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25) !important;
        transform: translateY(-2px);
    }

    .input-anim:hover:not(:focus) {
        border-color: #6c8fff !important;
    }

    /* ==== Tugmalar ==== */
    .btn-anim {
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease;
    }

    .btn-anim:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        filter: brightness(1.08);
    }

    .btn-anim:active {
        transform: translateY(0px) scale(0.97);
    }

    /* Tugma bosilganda "ripple" effekti */
    .btn-anim::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(255, 255, 255, 0.5);
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%, -50%);
        transform-origin: 50% 50%;
    }

    .btn-anim:active::after {
        animation: ripple 0.5s ease-out;
    }

    @keyframes ripple {
        0% {
            transform: scale(0, 0) translate(-50%, -50%);
            opacity: 0.5;
        }
        100% {
            transform: scale(60, 60) translate(-50%, -50%);
            opacity: 0;
        }
    }

    .btn-save {
        background-image: linear-gradient(135deg, #28a745, #20c997);
        border: none;
    }

    .btn-save:hover {
        background-image: linear-gradient(135deg, #20c997, #28a745);
    }

    /* ==== Iconka animatsiyalari ==== */
    .icon-spin-hover {
        display: inline-block;
        transition: transform 0.5s ease;
    }

    .header-animate:hover .icon-spin-hover {
        transform: rotate(180deg);
    }

    .icon-arrow {
        display: inline-block;
        transition: transform 0.25s ease;
    }

    .btn-anim:hover .icon-arrow {
        transform: translateX(-4px);
    }

    .icon-rotate-hover {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .btn-anim:hover .icon-rotate-hover {
        transform: rotate(90deg);
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }

    .btn-save:hover .icon-bounce {
        animation: bounce 0.6s ease infinite;
    }

    /* ==== Fayl input ==== */
    .custom-file-label.file-label-anim {
        background-color: #1e293b;
        border-color: #495057;
        color: #999;
        transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
    }

    .custom-file-input:hover ~ .file-label-anim {
        background-color: #26364d;
        border-color: #4dabf7;
        color: #cfd8e3;
    }

    .custom-file-label::after {
        content: "Tanlash";
        transition: background-color 0.3s ease;
    }

    .custom-file-input:focus ~ .custom-file-label {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* ==== Rasm oldindan ko'rish ==== */
    #preview {
        max-width: 200px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        overflow: hidden;
        transition: border-color 0.3s ease;
    }

    #preview:hover {
        border-color: rgba(77, 171, 247, 0.5);
    }

    #preview img {
        width: 100%;
        height: auto;
        display: block;
        animation: fadeIn 0.4s ease;
        transition: transform 0.3s ease;
    }

    #preview img:hover {
        transform: scale(1.05);
    }

    /* ================================================================
       MOBIL (TELEFON) UCHUN RESPONSIV KO'RINISH
       ================================================================ */
    @media (max-width: 767.98px) {
        .container.py-4 { padding-left: 12px; padding-right: 12px; }

        .header-row { flex-direction: column; align-items: flex-start !important; gap: 12px; }
        .header-row h3 { font-size: 18px; }
        .back-btn { width: 100%; text-align: center; }

        .card-body.p-4 { padding: 16px !important; }

        .form-btn-row { flex-direction: column-reverse; gap: 10px; }
        .form-btn-row a, .form-btn-row button { width: 100%; text-align: center; }

        #preview { max-width: 100%; }
    }
</style>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview');
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Kitob rasmi">';
            };
            
            reader.readAsDataURL(file);
            
            // Fayl nomini ko'rsatish
            const label = event.target.nextElementSibling;
            label.innerHTML = '<i class="fas fa-check-circle mr-2 text-success"></i>' + file.name;
        } else {
            preview.innerHTML = '';
            const label = event.target.nextElementSibling;
            label.innerHTML = '<i class="fas fa-cloud-upload-alt mr-2"></i>Fayl tanlang...';
        }
    }
</script>
@endsection