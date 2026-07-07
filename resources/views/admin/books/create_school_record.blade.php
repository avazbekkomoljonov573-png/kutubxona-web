@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Orqaga qaytish yo'li --}}
    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">
        <a href="{{ route('admin.school.index') }}" class="text-muted text-decoration-none small">
            <i class="fas fa-arrow-left mr-1"></i> Ro'yxatga qaytish
        </a>
        @if (Route::has('admin.school.calculator'))
        <a href="{{ route('admin.school.calculator') }}" class="text-info text-decoration-none small">
            <i class="fas fa-calculator mr-1"></i> Taqsimot kalkulyatorini ochish
        </a>
        @endif
    </div>

    {{-- Xatoliklar --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i>
            Formani to'ldirishda xatolik bor, quyidagilarni tekshiring:
            <ul class="mb-0 mt-2 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card text-white border-0 shadow-sm" style="border-radius: 16px; background-color: #111827;">
        <div class="card-body p-4 p-md-5">

            {{-- Sarlavha --}}
            <div class="d-flex align-items-center border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="rounded p-3 bg-soft-primary mr-3">
                    <i class="fas fa-hand-holding text-primary fa-lg"></i>
                </div>
                <div>
                    <h3 class="mb-1 font-weight-bold text-white">Dars kitoblarni o'quvchilarga berish</h3>
                    <p class="text-muted small mb-0">Bir sinfga bir nechta o'quvchini birdaniga qo'shib, bir marta saqlang</p>
                </div>
            </div>

            <form action="{{ route('admin.school.store') }}" method="POST" id="schoolForm" novalidate>
                @csrf

                {{-- 1-QADAM: Sinf raqami + harfi --}}
                <div class="row">
                    <div class="col-md-7 mb-4">
                        <label class="text-muted small text-uppercase font-weight-bold mb-2 d-block">
                            <i class="fas fa-users-class mr-1"></i> Sinf raqami <span class="text-danger">*</span>
                        </label>
                        <div class="pill-grid" id="sinfGrid">
                            @for ($i = 1; $i <= 11; $i++)
                                <button type="button" class="pill-btn sinf-btn {{ old('sinf') == $i ? 'active' : '' }}" data-value="{{ $i }}">
                                    {{ $i }}
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="sinf" id="sinfInput" value="{{ old('sinf') }}" required>
                    </div>

                    <div class="col-md-5 mb-4">
                        <label class="text-muted small text-uppercase font-weight-bold mb-2 d-block">
                            <i class="fas fa-layer-group mr-1"></i> Sinf harfi
                        </label>
                        <div class="pill-grid" id="harfGrid">
                            @foreach (['A', 'B', 'D', 'E', 'F', 'G'] as $harf)
                                <button type="button" class="pill-btn harf-btn {{ old('sinf_harfi') == $harf ? 'active' : '' }}" data-value="{{ $harf }}">
                                    {{ $harf }}
                                </button>
                            @endforeach
                            <button type="button" class="pill-btn" id="customHarfBtn" title="Boshqa harf kiritish"><i class="fas fa-pen"></i></button>
                        </div>
                        <input type="hidden" name="sinf_harfi" id="harfInput" value="{{ old('sinf_harfi') }}">
                        <div class="small text-muted mt-1">Ixtiyoriy. Masalan: 1-A, 5-D. Kerak bo'lmasa bo'sh qoldiring.</div>
                    </div>
                </div>

                {{-- 2-QADAM: Sanalar --}}
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="far fa-calendar-plus mr-1"></i> Berilgan sana <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="berilgan_sana" id="berilganSana"
                               class="form-control bg-dark text-white border-secondary input-anim" value="{{ old('berilgan_sana') }}" required>
                        <div class="quick-tags mt-2">
                            <button type="button" class="quick-tag" data-target="berilganSana" data-days="0">Bugun</button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small text-uppercase font-weight-bold">
                            <i class="far fa-calendar-check mr-1"></i> Qabul qilish sanasi <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="qabul_sana" id="qabulSana"
                               class="form-control bg-dark text-white border-secondary input-anim" value="{{ old('qabul_sana') }}" required>
                        <div class="quick-tags mt-2">
                            <button type="button" class="quick-tag" data-relative="berilganSana" data-days="30">+30 kun</button>
                            <button type="button" class="quick-tag" data-relative="berilganSana" data-days="180">+6 oy</button>
                            <button type="button" class="quick-tag" data-relative="berilganSana" data-days="365">O'quv yili oxiri (+1 yil)</button>
                        </div>
                    </div>
                </div>

                {{-- 3-QADAM: Izoh (hammaga umumiy) --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="text-muted small text-uppercase font-weight-bold mb-1">
                            <i class="fas fa-comment-alt mr-1"></i> Izoh / Sharh <span class="text-muted">(ixtiyoriy, hammasiga umumiy)</span>
                        </label>
                        <span class="small text-muted" id="izohCounter">0/300</span>
                    </div>
                    <textarea name="izoh_umumiy" id="izohInput" maxlength="300" rows="2"
                              class="form-control bg-dark text-white border-secondary input-anim"
                              placeholder="Masalan: kitoblar jild bilan berildi...">{{ old('izoh_umumiy') }}</textarea>
                </div>

                <hr style="border-color: rgba(255,255,255,0.08);" class="my-4">

                {{-- 4-QADAM: O'quvchilar jadvali --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <label class="text-muted small text-uppercase font-weight-bold mb-0">
                        <i class="fas fa-user-graduate mr-1"></i> O'quvchilar ro'yxati <span class="text-danger">*</span>
                    </label>
                    <div class="d-flex gap-2 flex-wrap">
                        <div class="bulk-set-group">
                            <input type="number" id="bulkCount" min="1" value="1" class="bulk-input" title="Barcha qatorlarga qo'yiladigan kitob soni">
                            <button type="button" class="btn-mini" id="applyBulkBtn"><i class="fas fa-arrows-alt-v mr-1"></i> Barchasiga qo'y</button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-bordered align-middle mb-2 student-table">
                        <thead>
                            <tr class="text-muted small text-uppercase">
                                <th style="width: 40px;">#</th>
                                <th><i class="fas fa-user mr-1"></i> O'quvchi F.I.Sh</th>
                                <th style="width: 150px;" class="text-center"><i class="fas fa-book mr-1"></i> Kitob soni</th>
                                <th style="width: 46px;"></th>
                            </tr>
                        </thead>
                        <tbody id="studentRows"></tbody>
                    </table>
                </div>

                <div class="d-flex gap-2 flex-wrap mb-4">
                    <button type="button" class="btn-mini" id="addRowBtn"><i class="fas fa-plus mr-1"></i> O'quvchi qo'sh</button>
                    <button type="button" class="btn-mini" id="add5RowBtn"><i class="fas fa-plus mr-1"></i> 5 tasini qo'sh</button>
                </div>

                {{-- Jonli xulosa --}}
                <div class="summary-box mb-4" id="summaryBox">
                    <div class="summary-title"><i class="fas fa-eye mr-2"></i> Tekshirib chiqing</div>
                    <div class="summary-grid">
                        <div><span class="summary-label">Sinf:</span> <span id="sumSinf">—</span></div>
                        <div><span class="summary-label">O'quvchilar soni:</span> <span id="sumCount">0</span></div>
                        <div><span class="summary-label">Jami kitoblar:</span> <span id="sumTotal">0 dona</span></div>
                        <div><span class="summary-label">Muddat:</span> <span id="sumMuddat">—</span></div>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 btn-anim btn-add-new" id="submitBtn">
                        <i class="fas fa-check mr-2"></i> Barchasini saqlash
                    </button>
                    <a href="{{ route('admin.school.index') }}" class="btn btn-secondary rounded-pill px-4 py-2 btn-anim">
                        <i class="fas fa-times mr-2"></i> Bekor qilish
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.15) !important; }

    /* ==== Umumiy tugma tanlagichlar (sinf / harf) ==== */
    .pill-grid { display: flex; gap: 8px; flex-wrap: wrap; }
    .pill-btn {
        background: #1e293b;
        border: 1px solid rgba(255,255,255,0.08);
        color: #cbd5e1;
        border-radius: 10px;
        min-width: 42px;
        padding: 10px 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .pill-btn:hover { border-color: #4dabf7; transform: translateY(-2px); color: #fff; }
    .pill-btn.active {
        background-image: linear-gradient(135deg, #4e73df, #375ac4);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.4);
    }

    /* ==== O'quvchilar jadvali ==== */
    .student-table thead th { border-color: rgba(255,255,255,0.08) !important; background: rgba(0,0,0,0.15); }
    .student-table td { border-color: rgba(255,255,255,0.06) !important; vertical-align: middle; }
    .row-name-input {
        width: 100%;
        background: #1e293b;
        border: 1px solid #495057;
        color: #fff;
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 14px;
    }
    .row-name-input:focus { outline: none; border-color: #4dabf7; box-shadow: 0 0 0 0.15rem rgba(77,171,247,0.25); }
    .row-count-input {
        width: 100%;
        text-align: center;
        background: #1e293b;
        border: 1px solid #495057;
        color: #fff;
        border-radius: 8px;
        padding: 8px 6px;
        font-weight: 700;
    }
    .row-count-input:focus { outline: none; border-color: #4dabf7; box-shadow: 0 0 0 0.15rem rgba(77,171,247,0.25); }
    .row-del-btn {
        background: rgba(220, 53, 69, 0.15);
        border: 1px solid rgba(220, 53, 69, 0.4);
        color: #f1888f;
        border-radius: 8px;
        width: 34px;
        height: 34px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .row-del-btn:hover { background: #dc3545; color: #fff; }
    .row-num { color: #6b7280; font-weight: 700; }

    .bulk-set-group { display: flex; gap: 6px; align-items: center; }
    .bulk-input {
        width: 60px;
        text-align: center;
        background: #1e293b;
        border: 1px solid #495057;
        color: #fff;
        border-radius: 8px;
        padding: 6px;
        font-weight: 700;
    }
    .bulk-input:focus { outline: none; border-color: #4dabf7; }

    .btn-mini {
        background: rgba(78, 115, 223, 0.15);
        border: 1px solid rgba(78, 115, 223, 0.4);
        color: #9db4f5;
        font-size: 13px;
        padding: 7px 14px;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-mini:hover { background: #4e73df; color: #fff; }

    /* ==== Tezkor sana teglari ==== */
    .quick-tags { display: flex; gap: 6px; flex-wrap: wrap; }
    .quick-tag {
        background: rgba(78, 115, 223, 0.12);
        border: 1px solid rgba(78, 115, 223, 0.4);
        color: #9db4f5;
        font-size: 12px;
        padding: 4px 10px;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .quick-tag:hover { background: #4e73df; color: #fff; transform: translateY(-1px); }

    /* ==== Jonli xulosa qutisi ==== */
    .summary-box {
        background: #1e293b;
        border: 1px dashed rgba(255,255,255,0.15);
        border-radius: 12px;
        padding: 16px 18px;
    }
    .summary-title { color: #9db4f5; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 10px; }
    .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px 20px; font-size: 14px; color: #e2e8f0; }
    @media (max-width: 767px) { .summary-grid { grid-template-columns: repeat(2, 1fr); } }
    .summary-label { color: #6b7280; margin-right: 4px; }

    /* ==== Inputlar ==== */
    .input-anim { transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.15s ease; }
    .input-anim:focus { border-color: #4dabf7 !important; box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.25) !important; }
    .input-anim:hover:not(:focus) { border-color: #6c8fff !important; }

    /* ==== Tugmalar ==== */
    .btn-anim { position: relative; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.25s ease, filter 0.2s ease; }
    .btn-anim:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35); filter: brightness(1.08); }
    .btn-anim:active { transform: translateY(0px) scale(0.97); }
    .btn-add-new { background-image: linear-gradient(135deg, #4e73df, #375ac4); border: none; }
    .btn-add-new:hover { background-image: linear-gradient(135deg, #375ac4, #4e73df); }

    .is-invalid-field { border-color: #dc3545 !important; box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sinfGrid = document.getElementById('sinfGrid');
    const sinfInput = document.getElementById('sinfInput');
    const harfGrid = document.getElementById('harfGrid');
    const harfInput = document.getElementById('harfInput');
    const berilganSana = document.getElementById('berilganSana');
    const qabulSana = document.getElementById('qabulSana');
    const izohInput = document.getElementById('izohInput');
    const izohCounter = document.getElementById('izohCounter');
    const studentRows = document.getElementById('studentRows');
    const form = document.getElementById('schoolForm');
    let rowCounter = 0;

    // Bugungi sanani standart qilib qo'yish
    if (!berilganSana.value) {
        berilganSana.value = new Date().toISOString().split('T')[0];
    }

    // ---- Sinf raqami tugmalari ----
    sinfGrid.addEventListener('click', function (e) {
        const btn = e.target.closest('.sinf-btn');
        if (!btn) return;
        sinfGrid.querySelectorAll('.sinf-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        sinfInput.value = btn.dataset.value;
        updateSummary();
    });

    // ---- Sinf harfi tugmalari ----
    harfGrid.addEventListener('click', function (e) {
        const btn = e.target.closest('.harf-btn');
        if (!btn) return;
        const alreadyActive = btn.classList.contains('active');
        harfGrid.querySelectorAll('.harf-btn').forEach(b => b.classList.remove('active'));
        if (!alreadyActive) {
            btn.classList.add('active');
            harfInput.value = btn.dataset.value;
        } else {
            harfInput.value = '';
        }
        updateSummary();
    });
    document.getElementById('customHarfBtn').addEventListener('click', function () {
        const val = prompt("Sinf harfini kiriting (masalan: J):", harfInput.value || '');
        if (val !== null) {
            harfGrid.querySelectorAll('.harf-btn').forEach(b => b.classList.remove('active'));
            harfInput.value = val.trim().toUpperCase();
            updateSummary();
        }
    });

    // ---- O'quvchi qatorlari ----
    function addStudentRow(name = '', count = 1) {
        rowCounter++;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="row-num">${rowCounter}</td>
            <td><input type="text" class="row-name-input" placeholder="Ism Familiya" value="${name}"></td>
            <td><input type="number" class="row-count-input" min="1" max="30" value="${count}"></td>
            <td class="text-center"><button type="button" class="row-del-btn"><i class="fas fa-times"></i></button></td>
        `;
        studentRows.appendChild(tr);
        tr.querySelector('.row-del-btn').addEventListener('click', function () {
            tr.remove();
            renumberRows();
            updateSummary();
        });
        tr.querySelector('.row-name-input').addEventListener('input', updateSummary);
        tr.querySelector('.row-count-input').addEventListener('input', updateSummary);
    }

    function renumberRows() {
        studentRows.querySelectorAll('tr').forEach((tr, idx) => {
            tr.querySelector('.row-num').textContent = idx + 1;
        });
        rowCounter = studentRows.querySelectorAll('tr').length;
    }

    document.getElementById('addRowBtn').addEventListener('click', () => { addStudentRow(); updateSummary(); });
    document.getElementById('add5RowBtn').addEventListener('click', () => {
        for (let i = 0; i < 5; i++) addStudentRow();
        updateSummary();
    });
    document.getElementById('applyBulkBtn').addEventListener('click', () => {
        const val = parseInt(document.getElementById('bulkCount').value) || 1;
        studentRows.querySelectorAll('.row-count-input').forEach(inp => inp.value = val);
        updateSummary();
    });

    // Boshlanishda 3 ta bo'sh qator
    addStudentRow(); addStudentRow(); addStudentRow();

    // ---- Tezkor sana tugmalari ----
    document.querySelectorAll('.quick-tag').forEach(tag => {
        tag.addEventListener('click', function () {
            const days = parseInt(tag.dataset.days || 0);
            let baseDate;
            if (tag.dataset.relative) {
                const baseVal = document.getElementById(tag.dataset.relative).value;
                baseDate = baseVal ? new Date(baseVal) : new Date();
            } else {
                baseDate = new Date();
            }
            baseDate.setDate(baseDate.getDate() + days);
            const targetId = tag.dataset.target || 'qabulSana';
            document.getElementById(targetId).value = baseDate.toISOString().split('T')[0];
            updateSummary();
        });
    });

    // ---- Izoh belgi sanagichi ----
    function updateIzohCounter() { izohCounter.textContent = izohInput.value.length + '/300'; }
    izohInput.addEventListener('input', updateIzohCounter);
    updateIzohCounter();

    // ---- Jonli xulosa ----
    function updateSummary() {
        const sinfTxt = sinfInput.value ? (sinfInput.value + '-sinf' + (harfInput.value ? ' "' + harfInput.value + '"' : '')) : '—';
        document.getElementById('sumSinf').textContent = sinfTxt;

        let count = 0, total = 0;
        studentRows.querySelectorAll('tr').forEach(tr => {
            const name = tr.querySelector('.row-name-input').value.trim();
            const c = parseInt(tr.querySelector('.row-count-input').value) || 0;
            if (name) { count++; total += c; }
        });
        document.getElementById('sumCount').textContent = count;
        document.getElementById('sumTotal').textContent = total + ' dona';

        if (berilganSana.value && qabulSana.value) {
            const b = new Date(berilganSana.value);
            const q = new Date(qabulSana.value);
            const days = Math.round((q - b) / (1000 * 60 * 60 * 24));
            document.getElementById('sumMuddat').textContent = days >= 0 ? days + ' kun' : 'Sana xato';
        } else {
            document.getElementById('sumMuddat').textContent = '—';
        }
    }
    [berilganSana, qabulSana].forEach(el => el.addEventListener('input', updateSummary));
    updateSummary();

    // ---- Yuborishdan oldin tekshirish va yashirin inputlarni yig'ish ----
    form.addEventListener('submit', function (e) {
        let valid = true;
        sinfGrid.classList.remove('is-invalid-field');
        berilganSana.classList.remove('is-invalid-field');
        qabulSana.classList.remove('is-invalid-field');

        if (!sinfInput.value) { valid = false; sinfGrid.classList.add('is-invalid-field'); }
        if (!berilganSana.value) { valid = false; berilganSana.classList.add('is-invalid-field'); }
        if (!qabulSana.value) { valid = false; qabulSana.classList.add('is-invalid-field'); }
        if (berilganSana.value && qabulSana.value && new Date(qabulSana.value) < new Date(berilganSana.value)) {
            valid = false;
            qabulSana.classList.add('is-invalid-field');
            alert('Qabul sanasi berilgan sanadan oldin bo\'lishi mumkin emas.');
        }

        // Kamida bitta to'ldirilgan o'quvchi qatori bo'lishi kerak
        const rows = Array.from(studentRows.querySelectorAll('tr')).filter(tr => tr.querySelector('.row-name-input').value.trim());
        if (rows.length === 0) {
            valid = false;
            alert("Kamida bitta o'quvchi ismini kiriting.");
        }

        if (!valid) { e.preventDefault(); return; }

        // Har bir qator uchun students[i][ism_familiya] va students[i][kitoblar_soni] yashirin inputlarini yaratish
        document.querySelectorAll('.dynamic-hidden').forEach(el => el.remove());
        rows.forEach((tr, idx) => {
            const name = tr.querySelector('.row-name-input').value.trim();
            const cnt = tr.querySelector('.row-count-input').value || 1;

            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.className = 'dynamic-hidden';
            nameInput.name = `students[${idx}][ism_familiya]`;
            nameInput.value = name;
            form.appendChild(nameInput);

            const cntInput = document.createElement('input');
            cntInput.type = 'hidden';
            cntInput.className = 'dynamic-hidden';
            cntInput.name = `students[${idx}][kitoblar_soni]`;
            cntInput.value = cnt;
            form.appendChild(cntInput);
        });

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Saqlanmoqda...';
    });
});
</script>
@endsection