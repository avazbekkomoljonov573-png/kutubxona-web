@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card bg-dark text-white border-0 shadow" style="border-radius: 18px; background-color: #111827 !important;">
                <div class="card-body p-4">
                    <h3 class="mb-3"><i class="fas fa-user-circle text-primary mr-2"></i> Profil</h3>
                    <p class="text-muted">Bu yerda profilingizni tahrirlashingiz mumkin. Kerakli maydonlarni to'ldirib saqlang.</p>

                    @if(session('success'))
                        <div class="alert alert-success border-0">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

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

        <div class="col-lg-4">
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

                    <div class="border rounded p-3" style="background: rgba(255,255,255,0.04);">
                        <div class="mb-3 d-flex align-items-center">
                            <i class="fas fa-user-circle text-primary mr-3"></i>
                            <div>
                                <div class="small text-uppercase text-muted">Ism va familya</div>
                                <div class="font-weight-bold">{{ $user->name }} {{ $user->surname }}</div>
                            </div>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <i class="fas fa-id-badge text-success mr-3"></i>
                            <div>
                                <div class="small text-uppercase text-muted">Rol</div>
                                <div>{{ ucfirst($user->rol ?? '-') }}</div>
                            </div>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <i class="fas fa-envelope text-info mr-3"></i>
                            <div>
                                <div class="small text-uppercase text-muted">Email</div>
                                <div>{{ $user->email }}</div>
                            </div>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <i class="fas fa-phone text-warning mr-3"></i>
                            <div>
                                <div class="small text-uppercase text-muted">Telefon</div>
                                <div>{{ $user->phone ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-danger mr-3"></i>
                            <div>
                                <div class="small text-uppercase text-muted">Manzil</div>
                                <div>{{ ($user->viloyat ?? '-') . ' / ' . ($user->tuman ?? '-') }}</div>
                            </div>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <i class="fas fa-birthday-cake text-secondary mr-3"></i>
                            <div>
                                <div class="small text-uppercase text-muted">Yosh</div>
                                <div>{{ $user->yosh ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar-alt text-primary mr-3"></i>
                            <div>
                                <div class="small text-uppercase text-muted">Tug'ilgan sana</div>
                                <div>{{ $user->tugilgan ? \Carbon\Carbon::parse($user->tugilgan)->format('d-m-Y') : '-' }}</div>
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
        // unset remove flag if any
        document.getElementById('remove_image').value = '0';
        // also update top header avatar immediately for UX
        const top = document.getElementById('topProfileAvatar');
        if (top) {
            top.innerHTML = '<img src="'+ev.target.result+'" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;">';
        }
        // update small card avatar if present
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
    // set hidden input so server removes image
    document.getElementById('remove_image').value = '1';
    const cont = document.getElementById('avatarPreview');
    cont.innerHTML = '<div class="d-flex align-items-center justify-content-center bg-secondary" style="width:100%;height:100%;"><i class="fas fa-user fa-3x text-white"></i></div>';
    // clear file input so browser doesn't try to upload it
    const fileInput = document.getElementById('profile_image');
    if (fileInput) fileInput.value = '';
    // reset top header avatar to initial
    const top = document.getElementById('topProfileAvatar');
    if (top) {
        top.innerHTML = '<span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>';
    }
    // reset small avatar
    const small = document.getElementById('smallAvatarPreview');
    if (small) {
        small.innerHTML = '<div id="smallAvatarPlaceholder" class="d-flex align-items-center justify-content-center" style="width:100%;height:100%;"><i class="fas fa-user fa-3x text-white"></i></div>';
    }
});
</script>
@endpush

@endsection
