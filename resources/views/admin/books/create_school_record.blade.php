@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Sarlavha bloki --}}
    <div class="page-header mb-4">
        <div class="page-header-icon"><i class="fas fa-hand-holding"></i></div>
        <div>
            <h4 class="mb-1 text-white font-weight-bold">Dars kitoblarni o'quvchilarga berish</h4>
            <p class="text-muted mb-0">Bitta o'quvchiga yoki butun sinfga (guruh) kitob berish yozuvini qo'shing</p>
        </div>
    </div>



    {{-- Asosiy karta --}}
    <div class="card text-white border-0 shadow-sm main-unified-card" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="mb-3 mb-md-0">
                    <h3 class="mb-1 font-weight-bold text-white">
                        <i class="fas fa-clipboard-list text-primary mr-2 icon-pulse"></i> Yangi yozuv qo'shish
                    </h3>
                    <p class="text-muted small mb-0">Rejimni tanlang: bitta o'quvchi yoki butun sinf (guruh)</p>
                </div>

                {{-- Rejim almashtirish tugmalari --}}
                <div class="form-mode-toggle">
                    <button type="button" class="form-mode-btn active" id="btnSingleMode">
                        <i class="fas fa-user mr-1"></i> Bitta o'quvchi
                    </button>
                    <button type="button" class="form-mode-btn" id="btnBulkMode">
                        <i class="fas fa-users mr-1"></i> Guruh (butun sinf)
                    </button>
                </div>
            </div>

            {{-- ============================================================= --}}
            {{-- FAN FONDI: davlat tomonidan sinf + fan bo'yicha kelgan kitoblar --}}
            {{-- ============================================================= --}}
            <div class="form-section mb-4 fond-box">
                <div class="form-section-title mb-2">
                    <i class="fas fa-boxes mr-2"></i> Davlat tomonidan kelgan kitoblar (fan fondi)
                    <span class="badge-optional">ixtiyoriy, lekin tavsiya etiladi</span>
                </div>
                <p class="small text-muted mb-3">
                    Har bir sinf uchun davlat tomonidan qaysi fandan qancha kitob kelganini shu yerga kiriting
                    (masalan: <b>11-sinf, Matematika, 150 dona</b>). Pastda "Guruh (butun sinf)" rejimida kitob
                    berilganda, tizim shu fondan avtomatik ayirib boradi va agar biror fan kitobi barcha
                    o'quvchilarga yetmasa — sizga darhol ogohlantirish beradi (masalan: "Biologiya 2 nafar
                    o'quvchiga yetmadi").
                </p>

                <form action="{{ route('admin.school.fond.store') }}" method="POST" class="row align-items-end mb-3">
                    @csrf
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Sinf</label>
                        <select name="sinf" class="form-control bg-dark text-white border-secondary input-anim" required>
                            <option value="" disabled selected>Tanlang...</option>
                            @for ($i = 1; $i <= 11; $i++)
                                <option value="{{ $i }}">{{ $i }}-sinf</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Fan nomi</label>
                        <input type="text" name="fan_nomi" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Masalan: Matematika" required>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="text-muted small text-uppercase font-weight-bold">Kelgan soni</label>
                        <input type="number" name="umumiy_soni" min="1" class="form-control bg-dark text-white border-secondary input-anim" placeholder="150" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-anim btn-block rounded-pill">
                            <i class="fas fa-plus mr-1"></i> Qo'shish
                        </button>
                    </div>
                </form>

                @if(isset($fanFondlari) && $fanFondlari->count())
                    {{-- Sinf bo'yicha filtr tablari --}}
                    <div class="sinf-tabs mb-3" id="fondSinfTabs">
                        <button type="button" class="sinf-tab active" data-sinf="all">Barchasi</button>
                        @for ($i = 1; $i <= 11; $i++)
                            <button type="button" class="sinf-tab" data-sinf="{{ $i }}">{{ $i }}-sinf</button>
                        @endfor
                    </div>

                    <div class="table-responsive fond-table-wrap">
                        <table class="table table-dark table-sm table-bordered align-middle mb-0 fond-table">
                            <thead>
                                <tr class="text-muted small text-uppercase">
                                    <th>Sinf</th>
                                    <th>Fan nomi</th>
                                    <th class="text-center">Jami kelgan</th>
                                    <th class="text-center">Taqsimlangan</th>
                                    <th class="text-center">Qoldiq</th>
                                    <th class="text-center" style="width:70px;">Amal</th>
                                </tr>
                            </thead>
                            <tbody id="fondTableBody">
                                @foreach($fanFondlari as $fond)
                                    <tr class="fond-row" data-sinf="{{ $fond->sinf }}">
                                        <td data-label="Sinf">{{ $fond->sinf }}-sinf</td>
                                        <td data-label="Fan nomi">{{ $fond->fan_nomi }}</td>
                                        <td class="text-center" data-label="Jami kelgan">{{ $fond->umumiy_soni }}</td>
                                        <td class="text-center text-info" data-label="Taqsimlangan">{{ $fond->taqsimlangan }}</td>
                                        <td class="text-center {{ $fond->qoldiq <= 0 ? 'text-danger font-weight-bold' : 'text-success' }}" data-label="Qoldiq">{{ $fond->qoldiq }}</td>
                                        <td class="text-center" data-label="Amal">
                                            <form action="{{ route('admin.school.fond.destroy', $fond->id) }}" method="POST" class="d-inline fond-delete-form" data-sinf="{{ $fond->sinf }}" data-fan-nomi="{{ $fond->fan_nomi }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger btn-delete-fond" title="O'chirish"><i class="fas fa-trash-alt"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr id="fondNoResultRow" style="display:none;">
                                    <td colspan="6" class="text-center text-muted py-3">Bu sinf uchun fan fondi topilmadi.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <nav aria-label="Fond page navigation" class="mt-3">
                        <ul class="pagination pagination-sm mb-0 justify-content-center" id="fondPagination"></ul>
                    </nav>
                @else
                    <p class="small text-muted mb-0"><i class="fas fa-info-circle mr-1"></i> Hozircha fan fondi kiritilmagan.</p>
                @endif
            </div>

            {{-- ============================================================= --}}
            {{-- 1) BITTA O'QUVCHI UCHUN FORMA --}}
            {{-- ============================================================= --}}
            <div id="singleFormWrap">
                <form action="{{ route('admin.school.store') }}" method="POST">
                    @csrf

                    <div class="form-section mb-4">
                        <div class="form-section-title mb-3">
                            <i class="fas fa-user-graduate mr-2"></i> O'quvchi ma'lumotlari
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold">Sinf</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-layer-group"></i></span>
                                    </div>
                                    <select name="sinf" class="form-control bg-dark text-white border-secondary input-anim" required>
                                        <option value="" disabled {{ old('sinf') ? '' : 'selected' }}>Tanlang...</option>
                                        @for ($i = 1; $i <= 11; $i++)
                                            <option value="{{ $i }}" {{ old('sinf') == $i ? 'selected' : '' }}>{{ $i }}-sinf</option>
                                        @endfor
                                    </select>
                                </div>
                                @error('sinf')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold">Harfi</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-font"></i></span>
                                    </div>
                                    <input type="text" name="sinf_harfi" value="{{ old('sinf_harfi') }}" maxlength="3" class="form-control bg-dark text-white border-secondary input-anim text-uppercase" placeholder="A">
                                </div>
                                @error('sinf_harfi')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold">O'quvchi F.I.Sh</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" name="ism_familiya" value="{{ old('ism_familiya') }}" class="form-control bg-dark text-white border-secondary input-anim" placeholder="Masalan: Aliyev Vali" required>
                                </div>
                                @error('ism_familiya')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold">Kitoblar soni</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-book"></i></span>
                                    </div>
                                    <input type="number" name="kitoblar_soni" value="{{ old('kitoblar_soni', 1) }}" class="form-control bg-dark text-white border-secondary input-anim" min="1" required>
                                </div>
                                @error('kitoblar_soni')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-section mb-4">
                        <div class="form-section-title mb-3">
                            <i class="far fa-calendar-alt mr-2"></i> Muddatlar
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="text-muted small text-uppercase font-weight-bold">Berilgan sana</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="far fa-calendar-plus"></i></span>
                                    </div>
                                    <input type="date" name="berilgan_sana" value="{{ old('berilgan_sana', now()->timezone('Asia/Tashkent')->format('Y-m-d')) }}" class="form-control bg-dark text-white border-secondary input-anim" required>
                                </div>
                                @error('berilgan_sana')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small text-uppercase font-weight-bold">Qabul sanasi</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="date" name="qabul_sana" value="{{ old('qabul_sana', now()->timezone('Asia/Tashkent')->addYear()->format('Y-m-d')) }}" class="form-control bg-dark text-white border-secondary input-anim" required>
                                </div>
                                @error('qabul_sana')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                                <p class="small text-muted mb-0 mt-1"><i class="fas fa-info-circle mr-1"></i> Odatda 1 o'quv yili (taxminan 1 yil) muddat beriladi</p>
                            </div>
                        </div>
                    </div>

                    <div class="form-section mb-4">
                        <div class="form-section-title mb-3">
                            <i class="fas fa-comment-alt mr-2"></i> Qo'shimcha izoh
                        </div>
                        <textarea name="izoh" class="form-control bg-dark text-white border-secondary input-anim" rows="3" placeholder="Ixtiyoriy izoh yoki sharh yozing...">{{ old('izoh') }}</textarea>
                        @error('izoh')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-3 flex-wrap pt-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-save-new">
                            <i class="fas fa-check mr-2 icon-bounce-small"></i> Saqlash
                        </button>
                        <a href="{{ route('admin.school.index') }}" class="btn btn-secondary rounded-pill px-4 py-2 btn-anim">
                            <i class="fas fa-arrow-left mr-2"></i> Orqaga
                        </a>
                    </div>
                </form>
            </div>

            {{-- ============================================================= --}}
            {{-- 2) GURUH (BUTUN SINF) UCHUN FORMA --}}
            {{-- ============================================================= --}}
            <div id="bulkFormWrap" style="display:none;">

                {{-- PDF'dan avtomatik o'qish --}}
                <div class="form-section mb-4 pdf-upload-box">
                    <div class="form-section-title mb-2">
                        <i class="fas fa-file-pdf mr-2"></i> Jurnaldan PDF orqali avtomatik yuklash <span class="badge-optional">ixtiyoriy</span>
                    </div>
                    <p class="small text-muted mb-3">
                        Sinf jurnalidagi o'quvchilar ro'yxati bo'lgan PDF faylni yuklang — tizim ismlarni avtomatik o'qib,
                        pastdagi ro'yxatga to'ldirib qo'yadi. Shundan so'ng ro'yxatni tekshirib, kerak bo'lsa tuzatib chiqing.
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <input type="file" id="pdfFileInput" accept="application/pdf" class="form-control bg-dark text-white border-secondary input-anim" style="max-width: 320px;">
                        <button type="button" id="pdfUploadBtn" class="btn btn-outline-info btn-anim rounded-pill px-3 ml-auto">
                            <i class="fas fa-file-pdf mr-2"></i> PDF'dan o'qish
                        </button>
                    </div>
                    <div id="pdfStatus" class="pdf-status"></div>
                </div>

                {{-- Excel'dan avtomatik o'qish --}}
                <div class="form-section mb-4 pdf-upload-box">
                    <div class="form-section-title mb-2">
                        <i class="fas fa-file-excel mr-2"></i> Excel (.xlsx / .xls) orqali avtomatik yuklash <span class="badge-optional">ixtiyoriy</span>
                    </div>
                    <p class="small text-muted mb-3">
                        Sinf jurnalidagi o'quvchilar ro'yxati bo'lgan Excel faylni yuklang — tizim ismlarni avtomatik o'qib,
                        pastdagi ro'yxatga to'ldirib qo'yadi. Shundan so'ng ro'yxatni tekshirib, kerak bo'lsa tuzatib chiqing.
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <input type="file" id="excelFileInput" accept=".xlsx,.xls,.csv" class="form-control bg-dark text-white border-secondary input-anim" style="max-width: 320px;">
                        <button type="button" id="excelUploadBtn" class="btn btn-outline-success btn-anim rounded-pill px-3 ml-auto">
                            <i class="fas fa-file-excel mr-2"></i> Excel'dan o'qish
                        </button>
                    </div>
                    <div id="excelStatus" class="pdf-status"></div>
                </div>

                <form action="{{ route('admin.school.storeBulk') }}" method="POST" id="bulkForm">
                    @csrf

                    <div class="form-section mb-4">
                        <div class="form-section-title mb-3">
                            <i class="fas fa-layer-group mr-2"></i> Sinf ma'lumotlari
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold">Sinf raqami</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-hashtag"></i></span>
                                    </div>
                                    <select name="sinf" class="form-control bg-dark text-white border-secondary input-anim" required>
                                        <option value="" disabled {{ old('sinf') ? '' : 'selected' }}>Tanlang...</option>
                                        @for ($i = 1; $i <= 11; $i++)
                                            <option value="{{ $i }}" {{ old('sinf') == $i ? 'selected' : '' }}>{{ $i }}-sinf</option>
                                        @endfor
                                    </select>
                                </div>
                                @error('sinf')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold">Harfi</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-font"></i></span>
                                    </div>
                                    <input type="text" name="sinf_harfi" value="{{ old('sinf_harfi') }}" maxlength="3" class="form-control bg-dark text-white border-secondary input-anim text-uppercase" placeholder="A">
                                </div>
                                @error('sinf_harfi')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="text-muted small text-uppercase font-weight-bold">Har biriga kitob soni</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="fas fa-book"></i></span>
                                    </div>
                                    <input type="number" name="kitoblar_soni" value="{{ old('kitoblar_soni', 1) }}" min="1" class="form-control bg-dark text-white border-secondary input-anim" required>
                                </div>
                                @error('kitoblar_soni')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                <div class="bulk-info-chip">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Masalan: <b>1-sinf, A harfi</b> — 20 ta o'quvchiga bittalab emas, bir martada qo'shiladi.
                                    Yuqorida kiritilgan fan fondi shu sinf uchun avtomatik taqsimlanadi.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section mb-4">
                        <div class="form-section-title mb-3 d-flex justify-content-between align-items-center flex-wrap">
                            <span><i class="fas fa-users mr-2"></i> O'quvchilar ro'yxati</span>
                            <span id="bulkNamesCounter" class="bulk-counter">0 ta o'quvchi kiritildi</span>
                        </div>
                        <p class="small text-muted mb-2">Har bir qatorga bitta o'quvchining F.I.Sh sini yozing (yoki yuqoridagi PDF/Excel orqali avtomatik to'ldiring).</p>
                        <textarea id="bulkNamesTextarea" name="oquvchilar_royxati" class="form-control bg-dark text-white border-secondary input-anim" rows="12" placeholder="Aliyev Vali&#10;Karimova Nilufar&#10;Rashidov Sardor&#10;...">{{ old('oquvchilar_royxati') }}</textarea>
                        @error('oquvchilar_royxati')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                    </div>

                    <div class="form-section mb-4">
                        <div class="form-section-title mb-3">
                            <i class="far fa-calendar-alt mr-2"></i> Muddatlar (barcha o'quvchilar uchun umumiy)
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="text-muted small text-uppercase font-weight-bold">Berilgan sana</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="far fa-calendar-plus"></i></span>
                                    </div>
                                    <input type="date" name="berilgan_sana" value="{{ old('berilgan_sana', now()->timezone('Asia/Tashkent')->format('Y-m-d')) }}" class="form-control bg-dark text-white border-secondary input-anim" required>
                                </div>
                                @error('berilgan_sana')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small text-uppercase font-weight-bold">Qabul sanasi</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="date" name="qabul_sana" value="{{ old('qabul_sana', now()->timezone('Asia/Tashkent')->addYear()->format('Y-m-d')) }}" class="form-control bg-dark text-white border-secondary input-anim" required>
                                </div>
                                @error('qabul_sana')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-section mb-4">
                        <div class="form-section-title mb-3">
                            <i class="fas fa-comment-alt mr-2"></i> Qo'shimcha izoh (barchasi uchun umumiy)
                        </div>
                        <textarea name="izoh" class="form-control bg-dark text-white border-secondary input-anim" rows="2" placeholder="Ixtiyoriy izoh yoki sharh yozing...">{{ old('izoh') }}</textarea>
                        @error('izoh')<div class="field-error"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-3 flex-wrap pt-2 align-items-center">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-save-new">
                            <i class="fas fa-users mr-2 icon-bounce-small"></i> Barchasini saqlash
                        </button>
                        <a href="{{ route('admin.school.index') }}" class="btn btn-secondary rounded-pill px-4 py-2 btn-anim">
                            <i class="fas fa-arrow-left mr-2"></i> Orqaga
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    {{-- ============================================================= --}}
    {{-- Chiroyli o'chirish tasdiqlash oynasi (modal) --}}
    {{-- ============================================================= --}}
    <div class="delete-modal-overlay" id="deleteModalOverlay">
        <div class="delete-modal-card">
            <div class="delete-modal-icon"><i class="fas fa-trash-alt"></i></div>
            <h5 class="delete-modal-title">Fan fondini o'chirish</h5>
            <p class="delete-modal-text" id="deleteModalText">Ushbu yozuvni o'chirmoqchimisiz?</p>
            <div class="delete-modal-warning">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Bu amalni orqaga qaytarib bo'lmaydi
            </div>
            <div class="delete-modal-actions">
                <button type="button" class="btn btn-secondary rounded-pill px-4 btn-anim" id="deleteModalCancel">
                    <i class="fas fa-times mr-2"></i> Bekor qilish
                </button>
                <button type="button" class="btn btn-danger rounded-pill px-4 btn-anim" id="deleteModalConfirm">
                    <i class="fas fa-trash-alt mr-2"></i> Ha, o'chirish
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* ==== Sarlavha bloki ==== */
    .page-header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        background: linear-gradient(135deg, #111827, #1a2436);
        border-radius: 16px;
        padding: 18px 22px;
        border: 1px solid rgba(255,255,255,0.06);
    }
    .page-header-icon {
        width: 52px; height: 52px; flex-shrink: 0;
        border-radius: 14px;
        background: rgba(78, 115, 223, 0.15);
        color: #4dabf7;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
    }

    /* ==== Rejim almashtirish tugmalari ==== */
    .form-mode-toggle { display: flex; background: #0b1220; border-radius: 12px; padding: 4px; gap: 4px; }
    .form-mode-btn {
        flex: 1;
        background: transparent; border: none; color: #9ca3af;
        padding: 9px 16px; border-radius: 9px; cursor: pointer;
        font-size: 13.5px; font-weight: 700; transition: all 0.25s ease;
        white-space: nowrap;
    }
    .form-mode-btn:hover { color: #cbd5e1; }
    .form-mode-btn.active {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff;
        animation: modeBtnGlow 1.8s ease-in-out infinite;
    }
    @keyframes modeBtnGlow {
        0%, 100% { box-shadow: 0 3px 10px rgba(78, 115, 223, 0.4); transform: scale(1); }
        50% { box-shadow: 0 4px 22px rgba(78, 115, 223, 0.85); transform: scale(1.06); }
    }
    .form-mode-btn.switch-pop { animation: modeBtnPop 0.4s ease; }
    @keyframes modeBtnPop {
        0% { transform: scale(1); }
        40% { transform: scale(1.14); }
        100% { transform: scale(1.06); }
    }

    /* ==== Forma bo'limlari — endi bitta card ichidagi bo'limlar ====
       Alohida "quti" (box) ko'rinishidagi fon rangi olib tashlandi,
       o'rniga chap tomonda ingichka rangli chiziq (accent) va
       yumshoq ajratuvchi chiziq (separator) qo'yildi — shu bilan
       barcha bo'limlar bitta yaxlit karta ichida ko'rinadi. */
    .form-section {
        background: transparent;
        border: none;
        border-left: 3px solid rgba(77, 171, 247, 0.35);
        border-bottom: 1px solid rgba(255,255,255,0.06);
        padding: 4px 0 24px 18px;
        transition: border-left-color 0.25s ease;
    }
    .form-section:last-of-type,
    .form-section.no-divider {
        border-bottom: none;
    }
    .form-section:hover { border-left-color: rgba(77, 171, 247, 0.8); }
    .form-section-title {
        color: #9db4f5;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .badge-optional {
        font-size: 10px; text-transform: none; font-weight: 700;
        background: rgba(148, 163, 184, 0.15); color: #94a3b8;
        padding: 2px 8px; border-radius: 10px; margin-left: 6px;
        letter-spacing: 0;
    }

    /* ==== Forma almashganda paydo bo'lish animatsiyasi ==== */
    .form-wrap-fade { animation: formWrapFade 0.35s ease; }
    @keyframes formWrapFade {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ==== Fan fondi bloki — endi shu ham umumiy karta bo'limi ==== */
    .fond-box { border-left-color: rgba(52, 211, 153, 0.5); }
    .fond-box:hover { border-left-color: rgba(52, 211, 153, 0.9); }
    .fond-table th, .fond-table td { border-color: rgba(255, 255, 255, 0.08) !important; }

    /* ==== Fan fondi sinf tablari ==== */
    .sinf-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .sinf-tab {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        color: #9ca3af;
        padding: 6px 14px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 12.5px;
        font-weight: 700;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .sinf-tab:hover { color: #cbd5e1; border-color: rgba(77, 171, 247, 0.4); }
    .sinf-tab.active {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 3px 10px rgba(78, 115, 223, 0.35);
    }

    /* ==== PDF / Excel yuklash bloki ==== */
    .pdf-upload-box { border-left-color: rgba(77, 171, 247, 0.5); }
    .pdf-upload-box:hover { border-left-color: rgba(77, 171, 247, 0.9); }
    .pdf-status { font-size: 13px; font-weight: 600; margin-top: 10px; min-height: 18px; }
    .pdf-status-success { color: #34d399; }
    .pdf-status-error { color: #f87171; }

    /* ==== Guruh forma yordamchi elementlari ==== */
    .bulk-counter {
        font-size: 12px; font-weight: 700; color: #4dabf7;
        background: rgba(77, 171, 247, 0.1); padding: 4px 12px; border-radius: 20px;
    }
    .bulk-info-chip {
        font-size: 12.5px; color: #9db4f5; line-height: 1.5;
        background: rgba(78, 115, 223, 0.08); border: 1px solid rgba(78, 115, 223, 0.2);
        border-radius: 10px; padding: 8px 12px; width: 100%;
    }
    #bulkNamesTextarea { font-family: 'Courier New', monospace; line-height: 1.6; }

    /* ==== Inputlar ==== */
    .input-anim { transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.15s ease; }
    .input-anim:focus { border-color: #4dabf7 !important; box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25) !important; }
    .input-anim:hover:not(:focus) { border-color: #6c8fff !important; }

    .field-error {
        color: #f87171;
        font-size: 12.5px;
        margin-top: 6px;
        font-weight: 600;
    }

    /* ==== Tugmalar ==== */
    .btn-anim { position: relative; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease; }
    .btn-anim:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); filter: brightness(1.08); }
    .btn-anim:active { transform: translateY(0px) scale(0.97); }

    .btn-save-new {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        border: none;
    }
    .btn-save-new:hover { background-image: linear-gradient(135deg, #375ac4, #4e73df); }

    .icon-pulse { display: inline-block; animation: pulse 2.5s ease-in-out infinite; }
    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.15); } }

    @keyframes bounceSmall {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }
    .icon-bounce-small { display: inline-block; }
    .btn-anim:hover .icon-bounce-small { animation: bounceSmall 0.6s ease infinite; }

    /* ==== Chiroyli o'chirish tasdiqlash oynasi (modal) ==== */
    .delete-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(8, 11, 20, 0.72);
        backdrop-filter: blur(4px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    .delete-modal-overlay.show {
        display: flex;
        opacity: 1;
    }
    .delete-modal-card {
        background: linear-gradient(160deg, #1e293b, #111827);
        border: 1px solid rgba(248, 113, 113, 0.25);
        border-radius: 18px;
        padding: 30px 28px 24px;
        max-width: 380px;
        width: 100%;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        transform: scale(0.9) translateY(10px);
        transition: transform 0.25s cubic-bezier(.34,1.56,.64,1);
    }
    .delete-modal-overlay.show .delete-modal-card {
        transform: scale(1) translateY(0);
    }
    .delete-modal-icon {
        width: 62px; height: 62px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: rgba(248, 113, 113, 0.12);
        color: #f87171;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
        animation: deleteIconShake 2.2s ease-in-out infinite;
    }
    @keyframes deleteIconShake {
        0%, 90%, 100% { transform: rotate(0deg); }
        92% { transform: rotate(-8deg); }
        94% { transform: rotate(8deg); }
        96% { transform: rotate(-6deg); }
        98% { transform: rotate(0deg); }
    }
    .delete-modal-title { color: #fff; font-weight: 700; margin-bottom: 8px; }
    .delete-modal-text { color: #cbd5e1; font-size: 14px; line-height: 1.6; margin-bottom: 12px; }
    .delete-modal-warning {
        font-size: 12px; font-weight: 700; color: #fbbf24;
        background: rgba(251, 191, 36, 0.1); border: 1px solid rgba(251, 191, 36, 0.25);
        border-radius: 10px; padding: 8px 10px; margin-bottom: 20px;
    }
    .delete-modal-actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

    /* ================================================================ */
    /* ==================  MOBIL (telefon) MOSLASHUV  ================= */
    /* ================================================================ */
    @media (max-width: 767px) {
        .container.py-4 { padding-left: 10px; padding-right: 10px; }

        /* ---- Sarlavha ---- */
        .page-header { padding: 14px 16px; border-radius: 14px; gap: 12px; }
        .page-header-icon { width: 42px; height: 42px; font-size: 18px; border-radius: 12px; }
        .page-header h4 { font-size: 16px; line-height: 1.3; }
        .page-header p { font-size: 11.5px; }

        /* ---- Asosiy karta ---- */
        .card-body.p-4 { padding: 14px !important; }

        /* ---- Karta ichidagi ustki sarlavha qatori ---- */
        .card-body > .d-flex.flex-column.flex-md-row h3 { font-size: 16px; }
        .card-body > .d-flex.flex-column.flex-md-row p.small { font-size: 11.5px; }

        /* ---- Rejim almashtirish tugmalari ---- */
        .form-mode-toggle { width: 100%; margin-top: 8px; }
        .form-mode-btn { padding: 10px 8px; font-size: 12px; }

        /* ---- Forma bo'limlari (umumiy) ---- */
        .form-section { padding: 4px 0 18px 12px !important; border-left-width: 2px; }
        .form-section-title { font-size: 11.5px; }
        .badge-optional { display: inline-block; margin-top: 4px; }

        /* ---- Labellar / inputlar ---- */
        .form-section label.small,
        .form-section label { font-size: 10.5px; }
        .input-group-text { padding: 0.375rem 0.55rem; font-size: 12px; }
        .form-control { font-size: 13.5px; }
        select.form-control { padding-right: 26px; background-position: right 8px center; }

        /* ---- Fan fondi bloki ---- */
        .fond-box p.small { font-size: 11.5px; line-height: 1.5; }
        .fond-box form.row { row-gap: 4px; }
        .fond-box .btn-block { margin-top: 4px; }

        /* ---- Fan fondi jadvalini karta ko'rinishiga o'tkazish ---- */
        .fond-table-wrap { overflow-x: visible; }
        .fond-table thead { display: none; }
        .fond-table, .fond-table tbody { display: block; width: 100%; }
        .fond-table tr {
            display: block;
            background: #1e293b;
            border-radius: 12px;
            margin-bottom: 10px;
            padding: 4px 12px;
            border: 1px solid rgba(255,255,255,0.06);
        }
        .fond-table td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            text-align: right !important;
            padding: 9px 0 !important;
            border: none !important;
            border-bottom: 1px solid rgba(255,255,255,0.06) !important;
            font-size: 12.5px;
        }
        .fond-table tr td:last-child { border-bottom: none !important; }
        .fond-table td::before {
            content: attr(data-label);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
            color: #6b7280;
            text-align: left;
            flex-shrink: 0;
        }

        /* ---- Sinf tablari — gorizontal scroll ---- */
        .sinf-tabs { flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; padding-bottom: 6px; margin: 0 -2px 12px; padding-left: 2px; padding-right: 2px; }
        .sinf-tabs::-webkit-scrollbar { height: 4px; }
        .sinf-tabs::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 10px; }
        .sinf-tab { flex-shrink: 0; padding: 6px 12px; font-size: 12px; }

        /* ---- PDF / Excel yuklash bloklari ---- */
        .pdf-upload-box p.small { font-size: 11.5px; line-height: 1.5; }
        .pdf-upload-box .d-flex.flex-wrap { flex-direction: column; align-items: stretch !important; gap: 10px; }
        .pdf-upload-box input[type="file"] { max-width: 100% !important; font-size: 12.5px; }
        .pdf-upload-box button { margin-left: 0 !important; width: 100%; justify-content: center; }
        .pdf-status { font-size: 12px; }

        /* ---- Guruh forma yordamchi elementlari ---- */
        .form-section-title.d-flex { align-items: flex-start !important; gap: 6px; }
        .bulk-counter { font-size: 10.5px; padding: 3px 10px; }
        .bulk-info-chip { font-size: 11.5px; line-height: 1.5; }
        #bulkNamesTextarea { font-size: 13px; }

        /* ---- Muddatlar bo'limi ---- */
        .form-section p.small.text-muted.mb-0.mt-1 { font-size: 11px; }

        /* ---- Saqlash / Orqaga tugmalari ---- */
        .d-flex.gap-3.flex-wrap.pt-2 { flex-direction: column; gap: 10px !important; }
        .d-flex.gap-3.flex-wrap.pt-2 .btn { width: 100%; text-align: center; justify-content: center; display: flex; align-items: center; }

        /* ---- O'chirish tasdiqlash modali ---- */
        .delete-modal-card { padding: 24px 18px 20px; max-width: 92vw; }
        .delete-modal-title { font-size: 15px; }
        .delete-modal-text { font-size: 13px; }
        .delete-modal-warning { font-size: 11px; }
        .delete-modal-actions { flex-direction: column; }
        .delete-modal-actions .btn { width: 100%; }

        /* ---- Pagination ---- */
        .pagination.pagination-sm { flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; justify-content: flex-start !important; padding-bottom: 4px; }
        .pagination.pagination-sm .page-link-anim { font-size: 11.5px; padding: .3rem .55rem; min-width: 30px; text-align: center; }
    }

    @media (max-width: 400px) {
        .form-mode-btn { font-size: 10.5px; padding: 9px 4px; }
        .page-header h4 { font-size: 15px; }
        .page-header-icon { width: 38px; height: 38px; font-size: 16px; }
        .fond-table td { font-size: 11.5px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ---- Rejim almashtirish: Bitta o'quvchi <-> Guruh ----
    const btnSingle = document.getElementById('btnSingleMode');
    const btnBulk = document.getElementById('btnBulkMode');
    const singleWrap = document.getElementById('singleFormWrap');
    const bulkWrap = document.getElementById('bulkFormWrap');

    function playSwitchPop(btn) {
        btn.classList.remove('switch-pop');
        // reflow orqali animatsiyani qayta ishga tushirish
        void btn.offsetWidth;
        btn.classList.add('switch-pop');
    }

    function playFade(el) {
        el.classList.remove('form-wrap-fade');
        void el.offsetWidth;
        el.classList.add('form-wrap-fade');
    }

   function activateSingle(skipSave) {
        if (!btnSingle.classList.contains('active')) {
            btnSingle.classList.add('active');
            btnBulk.classList.remove('active');
            playSwitchPop(btnSingle);
            singleWrap.style.display = 'block';
            bulkWrap.style.display = 'none';
            playFade(singleWrap);
        }
        if (!skipSave) localStorage.setItem('schoolFormMode', 'single');
    }
    function activateBulk(skipSave) {
        if (!btnBulk.classList.contains('active')) {
            btnBulk.classList.add('active');
            btnSingle.classList.remove('active');
            playSwitchPop(btnBulk);
            bulkWrap.style.display = 'block';
            singleWrap.style.display = 'none';
            playFade(bulkWrap);
        }
        if (!skipSave) localStorage.setItem('schoolFormMode', 'bulk');
    }
    btnSingle.addEventListener('click', function () { activateSingle(); });
    btnBulk.addEventListener('click', function () { activateBulk(); });

    // ---- Sahifa yuklanganda oxirgi tanlangan rejimni tiklash ----
    if (localStorage.getItem('schoolFormMode') === 'bulk') {
        activateBulk(true);
    }

    // ---- O'quvchilar ro'yxati sanog'ini ko'rsatish ----
    const bulkTextarea = document.getElementById('bulkNamesTextarea');
    const bulkCounter = document.getElementById('bulkNamesCounter');

    function updateBulkCounter() {
        const lines = bulkTextarea.value.split('\n').map(l => l.trim()).filter(l => l.length > 0);
        bulkCounter.textContent = lines.length + ' ta o\'quvchi kiritildi';
    }

    // ---- Ro'yxatni avtomatik "1)-", "2)-", "3)-" ... tartibida raqamlash ----
    function renumberBulkTextarea() {
        if (!bulkTextarea) return;

        const lines = bulkTextarea.value.split('\n');
        let counter = 0;

        const renumbered = lines.map(function (line) {
            const clean = line.replace(/^\s*\d+\s*[\.\)]?\s*-?\s*/, '').trim();

            if (clean === '') {
                return '';
            }

            counter++;
            return counter + ')-' + clean;
        });

        const nonEmpty = renumbered.filter(function (l) { return l !== ''; });
        bulkTextarea.value = nonEmpty.join('\n');

        updateBulkCounter();
    }

    if (bulkTextarea && bulkCounter) {
        bulkTextarea.addEventListener('input', updateBulkCounter);
        bulkTextarea.addEventListener('blur', renumberBulkTextarea);

        if (bulkTextarea.value.trim() !== '') {
            renumberBulkTextarea();
        } else {
            updateBulkCounter();
        }
    }

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.content : '{{ csrf_token() }}';

    // ---- PDF'dan avtomatik ismlarni o'qish ----
    const pdfInput = document.getElementById('pdfFileInput');
    const pdfUploadBtn = document.getElementById('pdfUploadBtn');
    const pdfStatus = document.getElementById('pdfStatus');

    if (pdfUploadBtn) {
        pdfUploadBtn.addEventListener('click', function () {
            if (!pdfInput.files.length) {
                pdfStatus.textContent = 'Iltimos, avval PDF faylni tanlang.';
                pdfStatus.className = 'pdf-status pdf-status-error';
                return;
            }

            const formData = new FormData();
            formData.append('pdf_file', pdfInput.files[0]);

            pdfUploadBtn.disabled = true;
            const originalBtnHtml = pdfUploadBtn.innerHTML;
            pdfUploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> O\'qilmoqda...';
            pdfStatus.textContent = '';
            pdfStatus.className = 'pdf-status';

            fetch('{{ route("admin.school.extractPdf") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.names && data.names.length) {
                    const existing = bulkTextarea.value.trim();
                    bulkTextarea.value = (existing ? existing + '\n' : '') + data.names.join('\n');
                    renumberBulkTextarea();
                    pdfStatus.textContent = data.names.length + ' ta ism PDF\'dan topildi va ro\'yxatga qo\'shildi. Iltimos, tekshirib chiqing.';
                    pdfStatus.className = 'pdf-status pdf-status-success';
                } else {
                    pdfStatus.textContent = (data.message) || 'PDF ichidan ism topilmadi. Ro\'yxatni qo\'lda kiriting yoki tuzating.';
                    pdfStatus.className = 'pdf-status pdf-status-error';
                }
            })
            .catch(function () {
                pdfStatus.textContent = 'Xatolik yuz berdi. Qaytadan urinib ko\'ring.';
                pdfStatus.className = 'pdf-status pdf-status-error';
            })
            .finally(function () {
                pdfUploadBtn.disabled = false;
                pdfUploadBtn.innerHTML = originalBtnHtml;
            });
        });
    }

    // ---- Excel'dan avtomatik ismlarni o'qish ----
    const excelInput = document.getElementById('excelFileInput');
    const excelUploadBtn = document.getElementById('excelUploadBtn');
    const excelStatus = document.getElementById('excelStatus');

    if (excelUploadBtn) {
        excelUploadBtn.addEventListener('click', function () {
            if (!excelInput.files.length) {
                excelStatus.textContent = 'Iltimos, avval Excel faylni tanlang.';
                excelStatus.className = 'pdf-status pdf-status-error';
                return;
            }

            const formData = new FormData();
            formData.append('excel_file', excelInput.files[0]);

            excelUploadBtn.disabled = true;
            const originalBtnHtml = excelUploadBtn.innerHTML;
            excelUploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> O\'qilmoqda...';
            excelStatus.textContent = '';
            excelStatus.className = 'pdf-status';

            fetch('{{ route("admin.school.extractExcel") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.names && data.names.length) {
                    const existing = bulkTextarea.value.trim();
                    bulkTextarea.value = (existing ? existing + '\n' : '') + data.names.join('\n');
                    renumberBulkTextarea();
                    excelStatus.textContent = data.names.length + ' ta ism Excel\'dan topildi va ro\'yxatga qo\'shildi. Iltimos, tekshirib chiqing.';
                    excelStatus.className = 'pdf-status pdf-status-success';
                } else {
                    excelStatus.textContent = (data.message) || 'Excel ichidan ism topilmadi. Ro\'yxatni qo\'lda kiriting yoki tuzating.';
                    excelStatus.className = 'pdf-status pdf-status-error';
                }
            })
            .catch(function () {
                excelStatus.textContent = 'Xatolik yuz berdi. Qaytadan urinib ko\'ring.';
                excelStatus.className = 'pdf-status pdf-status-error';
            })
            .finally(function () {
                excelUploadBtn.disabled = false;
                excelUploadBtn.innerHTML = originalBtnHtml;
            });
        });
    }

    // ---- Fan fondi jadvali: sinf bo'yicha filtr + haqiqiy sahifalash (pagination) ----
    const sinfTabs = document.querySelectorAll('#fondSinfTabs .sinf-tab');
    const fondRows = document.querySelectorAll('#fondTableBody .fond-row');
    const fondNoResultRow = document.getElementById('fondNoResultRow');
    const fondPaginationEl = document.getElementById('fondPagination');
    const FOND_PER_PAGE = 5;

    let fondCurrentSinf = 'all';
    let fondCurrentPage = 1;

    // Umumiy qayta ishlatiladigan sahifalash (pagination) generatori.
    // ulEl        - <ul class="pagination"> elementi
    // totalItems  - filtrlangan umumiy elementlar soni
    // perPage     - bir sahifadagi elementlar soni
    // currentPage - joriy sahifa raqami
    // onPageChange- sahifa bosilganda chaqiriladigan funksiya (yangi sahifa raqami bilan)
    function buildPagination(ulEl, totalItems, perPage, currentPage, onPageChange) {
        if (!ulEl) return;
        ulEl.innerHTML = '';

        const lastPage = Math.max(1, Math.ceil(totalItems / perPage));
        if (currentPage > lastPage) currentPage = lastPage;
        if (currentPage < 1) currentPage = 1;

        if (totalItems <= perPage) {
            // Bitta sahifadan kam bo'lsa, pagination ko'rsatilmaydi
            return;
        }

        const maxVisible = 6;
        let winStart = Math.max(1, currentPage - Math.floor(maxVisible / 2) + 1);
        let winEnd = winStart + maxVisible - 1;
        if (winEnd > lastPage) {
            winEnd = lastPage;
            winStart = Math.max(1, winEnd - maxVisible + 1);
        }

        function makeItem(html, opts) {
            opts = opts || {};
            const li = document.createElement('li');
            li.className = 'page-item' + (opts.disabled ? ' disabled' : '') + (opts.active ? ' active' : '');
            if (opts.dots) {
                li.innerHTML = '<span class="page-link page-link-anim page-link-dots">&hellip;</span>';
            } else {
                const a = document.createElement('a');
                a.className = 'page-link page-link-anim' + (opts.active ? ' page-link-active' : '');
                a.href = '#';
                a.innerHTML = html;
                if (!opts.disabled) {
                    a.addEventListener('click', function (e) {
                        e.preventDefault();
                        onPageChange(opts.page);
                    });
                }
                li.appendChild(a);
            }
            return li;
        }

        ulEl.appendChild(makeItem('<i class="fas fa-chevron-left mr-1"></i> Orqaga', { disabled: currentPage === 1, page: currentPage - 1 }));

        if (winStart > 1) {
            ulEl.appendChild(makeItem('1', { page: 1 }));
            if (winStart > 2) ulEl.appendChild(makeItem('', { dots: true }));
        }

        for (let p = winStart; p <= winEnd; p++) {
            ulEl.appendChild(makeItem(String(p), { page: p, active: p === currentPage }));
        }

        if (winEnd < lastPage) {
            if (winEnd < lastPage - 1) ulEl.appendChild(makeItem('', { dots: true }));
            ulEl.appendChild(makeItem(String(lastPage), { page: lastPage }));
        }

        ulEl.appendChild(makeItem('Oldinga <i class="fas fa-chevron-right ml-1"></i>', { disabled: currentPage === lastPage, page: currentPage + 1 }));
    }

    function renderFondTable() {
        // Filtrga mos qatorlarni aniqlash
        const matched = [];
        fondRows.forEach(function (row) {
            const rowSinf = row.dataset.sinf;
            const isMatch = (fondCurrentSinf === 'all' || rowSinf === fondCurrentSinf);
            if (isMatch) matched.push(row);
        });

        const lastPage = Math.max(1, Math.ceil(matched.length / FOND_PER_PAGE));
        if (fondCurrentPage > lastPage) fondCurrentPage = lastPage;

        const startIdx = (fondCurrentPage - 1) * FOND_PER_PAGE;
        const endIdx = startIdx + FOND_PER_PAGE;

        // Avval hammasini yashirib, keyin faqat joriy sahifadagilarni ko'rsatamiz
        fondRows.forEach(function (row) { row.style.display = 'none'; });
        matched.slice(startIdx, endIdx).forEach(function (row) { row.style.display = ''; });

        if (fondNoResultRow) {
            fondNoResultRow.style.display = matched.length === 0 ? '' : 'none';
        }

        buildPagination(fondPaginationEl, matched.length, FOND_PER_PAGE, fondCurrentPage, function (page) {
            fondCurrentPage = page;
            renderFondTable();
        });
    }

    sinfTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            sinfTabs.forEach(function (t) { t.classList.remove('active'); });
            this.classList.add('active');
            fondCurrentSinf = this.dataset.sinf;
            fondCurrentPage = 1;
            renderFondTable();
        });
    });

    if (fondRows.length) {
        renderFondTable();
    }

    // ---- Chiroyli o'chirish tasdiqlash oynasi ----
    const deleteModalOverlay = document.getElementById('deleteModalOverlay');
    const deleteModalText = document.getElementById('deleteModalText');
    const deleteModalCancel = document.getElementById('deleteModalCancel');
    const deleteModalConfirm = document.getElementById('deleteModalConfirm');
    let pendingDeleteForm = null;

    function openDeleteModal(form) {
        pendingDeleteForm = form;
        const sinf = form.dataset.sinf;
        const fan = form.dataset.fanNomi;
        deleteModalText.innerHTML = '<b>' + sinf + '-sinf, ' + fan + '</b> fondi o\'chiriladi.';
        deleteModalOverlay.classList.add('show');
    }
    function closeDeleteModal() {
        deleteModalOverlay.classList.remove('show');
        pendingDeleteForm = null;
    }

    document.querySelectorAll('.btn-delete-fond').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const form = this.closest('form');
            openDeleteModal(form);
        });
    });

    if (deleteModalCancel) deleteModalCancel.addEventListener('click', closeDeleteModal);
    if (deleteModalOverlay) {
        deleteModalOverlay.addEventListener('click', function (e) {
            if (e.target === deleteModalOverlay) closeDeleteModal();
        });
    }
    if (deleteModalConfirm) {
        deleteModalConfirm.addEventListener('click', function () {
            if (pendingDeleteForm) pendingDeleteForm.submit();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && deleteModalOverlay.classList.contains('show')) {
            closeDeleteModal();
        }
    });

});
</script>
@endsection