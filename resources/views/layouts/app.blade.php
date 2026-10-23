<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kutubxona WEP</title>

    <script src="{{ asset('js/app.js') }}" defer></script>
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }
        body {
            background-color: #0f172a;
            color: #ffffff;
            overflow-x: hidden;
        }
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* ==== SIDEBAR ==== */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            min-width: 260px;
            max-width: 260px;
            background: #111827;
            color: #fff;
            transition: all 0.3s;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            border-right: 1px solid rgba(78, 115, 223, 0.2);
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.3);
            z-index: 1050;
        }
        #sidebar::-webkit-scrollbar {
            width: 6px;
        }
        #sidebar::-webkit-scrollbar-thumb {
            background: rgba(78, 115, 223, 0.4);
            border-radius: 10px;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #1e293b;
            border-bottom: 2px solid #4e73df;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        #sidebar ul p {
            color: #fff;
            padding: 10px;
        }
        #sidebar ul li a {
            padding: 14px 20px;
            font-size: 14px;
            display: block;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        #sidebar ul li a:hover {
            color: #38ef7d;
            background: #1e293b;
            padding-left: 25px;
        }
        #sidebar ul li.active > a {
            color: #ffffff;
            background: #4e73df;
            border-left: 4px solid #38ef7d;
        }
        .notif-count-badge {
            border-radius: 50px !important;
            font-size: 11px;
            padding: 3px 8px;
            line-height: 1;
        }

        /* Sidebar'ni yopish tugmasi (faqat mobilda ko'rinadi) */
        .sidebar-close-btn {
            display: none;
            background: transparent;
            border: 0;
            color: #94a3b8;
            font-size: 20px;
            line-height: 1;
            padding: 4px 8px;
        }
        .sidebar-close-btn:hover { color: #f87171; }

        /* Sidebar orqasidagi qora parda (mobilda menyu ochilganda) */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1045;
        }
        .sidebar-overlay.active { display: block; }

        /* ==== CONTENT ==== */
        #content {
            width: 100%;
            min-height: 100vh;
            margin-left: 260px;
            transition: all 0.3s;
            background-color: #0f172a;
        }

        /* ==== TOP NAVBAR ==== */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            background: #111827 !important;
            border-bottom: 1px solid rgba(78, 115, 223, 0.2);
            padding: 15px 30px;
            z-index: 1040;
        }

        /* Navbar ichidagi asosiy qator (chap: hamburger+qidiruv, o'ng: profil)
           hech qachon ikki qatorga bo'linib ketmasligi uchun */
        .top-navbar .container-fluid {
            flex-wrap: nowrap;
        }

        main.py-4.px-4 {
            margin-top: 78px;
        }

        /* Hamburger tugmasi (faqat mobilda ko'rinadi) */
        .sidebar-toggle-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid rgba(78, 115, 223, 0.3);
            background: #1e293b;
            color: #ffffff;
            font-size: 16px;
            margin-right: 8px;
            flex-shrink: 0;
        }
        .sidebar-toggle-btn:hover {
            border-color: #4e73df;
            color: #38ef7d;
        }

        /* Hamburger + qidiruvni o'rab turgan konteyner:
           flex-shrink ishlashi uchun min-width: 0 shart (flexbox default'i
           min-width: auto bo'lgani uchun elementlar torayishga qarshilik
           qilib, profil blokini keyingi qatorga tushirib yuborardi) */
        .top-navbar-left {
            display: flex;
            align-items: center;
            flex-grow: 1;
            margin-right: 12px;
            min-width: 0;
        }

        .top-search-wrapper {
            position: relative;
            width: min(420px, 100%);
            margin-right: 12px;
            min-width: 0;
            flex-shrink: 1;
        }
        .top-search-form {
            position: relative;
            width: 100%;
            height: 40px;
            display: flex;
            align-items: center;
        }
        .top-search-input {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
            color: white !important;
            border-radius: 999px !important;
            padding-left: 38px !important;
            font-size: 13px;
            height: 40px;
            line-height: 40px;
            box-sizing: border-box;
            margin: 0;
        }
        .top-search-input::placeholder {
            color: #64748b;
        }
        .top-search-input:focus {
            border-color: #4e73df !important;
            box-shadow: 0 0 10px rgba(78, 115, 223, 0.3) !important;
        }
        .top-search-btn {
            position: absolute;
            left: 0;
            top: 0;
            width: 38px;
            height: 40px;
            border: 0;
            margin: 0;
            padding: 0;
            background: transparent;
            color: #94a3b8;
            z-index: 2;
            font-size: 13px;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }
        .top-search-btn:hover {
            color: #38ef7d;
        }
        .top-search-results {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #111827;
            border: 1px solid rgba(78, 115, 223, 0.2);
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
            z-index: 1050;
            overflow: hidden;
        }
        .top-search-results a {
            display: block;
            padding: 10px 12px;
            color: #e2e8f0;
            text-decoration: none;
            font-size: 13px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .top-search-results a:hover {
            background: #1e293b;
            color: #38ef7d;
        }
        .sidebar-dropdown {
            display: block;
        }
        .sidebar-dropdown summary {
            padding: 14px 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            color: #94a3b8;
            cursor: pointer;
            list-style: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .sidebar-dropdown summary::-webkit-details-marker {
            display: none;
        }
        .sidebar-dropdown summary::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-left: auto;
            transition: transform 0.2s ease;
        }
        .sidebar-dropdown summary:hover {
            color: #38ef7d;
            background: #1e293b;
            padding-left: 25px;
        }
        .sidebar-dropdown[open] > summary {
            color: #ffffff;
            background: #4e73df;
            border-left: 4px solid #38ef7d;
        }
        .sidebar-dropdown[open] > summary::after {
            transform: rotate(180deg);
        }
        .sidebar-submenu {
            list-style: none;
            padding: 0 0 6px 0;
            margin: 0;
        }
        .sidebar-submenu li a {
            padding: 10px 20px 10px 42px;
            font-size: 13px;
            color: #cbd5e1;
            display: block;
            text-decoration: none;
        }
        .sidebar-submenu li a:hover {
            color: #38ef7d;
            background: rgba(30, 41, 59, 0.9);
        }
        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #4e73df, #38ef7d);
            color: #fff;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.15);
            flex-shrink: 0;
        }
        .top-profile-menu {
            flex-shrink: 0;
        }
        .top-profile-menu .dropdown-toggle::after {
            margin-left: 8px;
        }
        .top-profile-menu .dropdown-menu {
            min-width: 240px;
            background: #111827;
            border: 1px solid rgba(78, 115, 223, 0.2);
        }
        .top-profile-menu .dropdown-header {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(78, 115, 223, 0.2);
        }
        .top-profile-menu .dropdown-header strong {
            display: block;
            color: #fff;
            font-size: 14px;
        }
        .top-profile-menu .dropdown-header small {
            color: #94a3b8;
        }
        .top-profile-menu .dropdown-item {
            color: #e2e8f0;
            padding: 10px 16px;
        }
        .top-profile-menu .dropdown-item:hover {
            background: #1e293b;
            color: #ffffff;
        }

        body:not(.has-sidebar) #content {
            margin-left: 0;
        }
        body:not(.has-sidebar) .top-navbar {
            left: 0;
        }
        body:not(.has-sidebar) .sidebar-toggle-btn {
            display: none !important;
        }

        /* =====================================================================
           RESPONSIV BOSQICHLAR
           - 991px dan past → planshet
           - 768px dan past → sidebar butunlay yashirinadi, hamburger tugma chiqadi
           - 575px dan past → telefon: navbar va qidiruv siqiladi
           ===================================================================== */

        @media (max-width: 991.98px) {
            .top-navbar { padding: 14px 20px; }
        }

        @media (max-width: 768px) {
            #sidebar {
                left: -280px;
                min-width: 260px;
                max-width: 80vw;
            }
            #sidebar.active {
                left: 0;
                box-shadow: 5px 0 25px rgba(0, 0, 0, 0.5);
            }
            #content {
                margin-left: 0;
            }
            .top-navbar {
                left: 0;
            }
            .sidebar-toggle-btn {
                display: flex;
            }
            .sidebar-close-btn {
                display: inline-block;
            }
            main.py-4.px-4 {
                margin-top: 70px;
                padding-left: 16px !important;
                padding-right: 16px !important;
            }
        }

        @media (max-width: 575.98px) {
            .top-navbar {
                padding: 10px 12px;
            }
            .navbar-brand { font-size: 15px; }
            .navbar-brand i { margin-right: 6px !important; }

            .top-navbar-left {
                margin-right: 8px;
            }

            .top-search-wrapper {
                width: 100%;
                max-width: none;
                margin-right: 8px;
            }
            .top-search-form {
                height: 36px;
            }
            .top-search-input {
                height: 36px;
                line-height: 36px;
                font-size: 12.5px;
            }
            .top-search-btn {
                height: 36px;
            }

            /* Guest holatida "Kirish"/"Ro'yxatdan o'tish" tugmalarini siqish */
            .navbar-brand span:last-child { display: none; } /* "WEP" so'zini yashirish, joy tejash */
            .btn.btn-outline-light.btn-sm,
            .btn.btn-primary.btn-sm {
                padding: 6px 10px !important;
                font-size: 12px !important;
            }
            .btn.btn-outline-light.btn-sm span,
            .btn.btn-primary.btn-sm span { display: none; }

            /* Profil bo'limida ismni yashirish, faqat avatar qoladi — joy tejash uchun */
            .top-profile-menu .dropdown-toggle .d-flex.flex-column {
                display: none !important;
            }
            .top-profile-menu .dropdown-toggle .profile-avatar {
                margin-right: 0 !important;
            }

            main.py-4.px-4 {
                margin-top: 64px;
                padding-left: 12px !important;
                padding-right: 12px !important;
                padding-top: 16px !important;
            }

            #sidebar {
                max-width: 85vw;
            }
        }

        @media (max-width: 400px) {
            .top-search-input::placeholder { font-size: 11.5px; }
            .navbar-brand { font-size: 13px; }

            .top-navbar-left { margin-right: 6px; }
            .sidebar-toggle-btn { width: 36px; height: 36px; margin-right: 8px; font-size: 14px; }
            .profile-avatar { width: 34px; height: 34px; font-size: 13px; }
        }

        @media (max-width: 340px) {
            .top-search-input { font-size: 11.5px; padding-left: 32px !important; }
            .top-search-btn { width: 32px; font-size: 11.5px; }
        }




        
    </style>
</head>
<body class="@auth has-sidebar @endauth">
    <div id="app" class="wrapper">

        {{-- Mobilda sidebar ochilganda orqa fonni qoraytiruvchi parda --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        @auth
            <nav id="sidebar">
                <div class="sidebar-header">
                    <a class="navbar-brand font-weight-bold text-uppercase d-flex align-items-center m-0" href="{{ url('/') }}" style="letter-spacing: 1px; color: #4e73df;">
                        <i class="fas fa-book-reader mr-2 text-white"></i> 
                        <span class="text-white">Kutubxona</span><span style="color: #4e73df; margin-left: 5px;">WEP</span>
                    </a>
                    <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Menyuni yopish">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <ul class="list-unstyled components mt-3">
                    <li class="{{ Request::routeIs('home') || Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('home') }}"><i class="fas fa-th-large mr-2"></i> Bosh sahifa</a>
                    </li>

                    @if(auth()->user()->rol === 'admin')
                        <li class="{{ Request::is('admin/books*') ? 'active' : '' }}">
                            <details class="sidebar-dropdown" {{ Request::is('admin/books*') ? 'open' : '' }}>
                                <summary><i class="fas fa-book mr-2"></i> Kitoblar paneli</summary>
                                <ul class="sidebar-submenu">
                                    <li><a href="{{ route('admin.books.school') }}"><i class="fas fa-school mr-2"></i> Maktab darsliklari</a></li>
                                    <li><a href="{{ route('admin.books.fiction') }}"><i class="fas fa-feather-alt mr-2"></i> Badiy kitoblar</a></li>
                                    <li><a href="{{ route('admin.books.electronic') }}"><i class="fas fa-laptop mr-2"></i> Elektron kitoblar</a></li>
                                    <li><a href="{{ route('admin.books.sold') }}"><i class="fas fa-tags mr-2"></i> Sotilishi bo'lgan kitoblar</a></li>
                                    <li><a href="{{ route('admin.books.borrowed') }}"><i class="fas fa-undo-alt mr-2"></i> Arenda kitoblar</a></li>
                                </ul>
                            </details>
                        </li>

                        <li class="{{ Request::is('admin/students*') ? 'active' : '' }}">
                            <a href="{{ route('admin.students') }}"><i class="fas fa-users mr-2"></i> O'quvchilar</a>
                        </li>
                        <li class="{{ Request::is('admin/statistics') ? 'active' : '' }}">
                            <a href="{{ route('admin.statistics') }}"><i class="fas fa-chart-pie mr-2"></i> Statistika</a>
                        </li>
                        <li class="{{ Request::is('admin/profile') ? 'active' : '' }}">
                            <a href="{{ route('admin.profile') }}"><i class="fas fa-user-circle mr-2"></i> Profil</a>
                        </li>
                        <li class="{{ Request::is('admin/notifications') ? 'active' : '' }}">
                            <a href="{{ route('admin.notifications') }}" class="d-flex align-items-center justify-content-between">
                                <span><i class="fas fa-bell mr-2"></i> Bildirishnomalar</span>
                                @if(isset($globalUnreadNotifications) && $globalUnreadNotifications > 0)
                                    <span class="badge badge-danger notif-count-badge">{{ $globalUnreadNotifications }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="{{ Request::is('admin/history') ? 'active' : '' }}">
                            <a href="{{ route('admin.history') }}"><i class="fas fa-history mr-2"></i> Tarix</a>
                        </li>
                    @else
                        <li class="{{ Request::is('books*') ? 'active' : '' }}">
                            <details class="sidebar-dropdown" {{ Request::is('books*') ? 'open' : '' }}>
                                <summary><i class="fas fa-book mr-2"></i> Kitoblar</summary>
                                <ul class="sidebar-submenu">
                                    <li><a href="{{ route('books.school') }}"><i class="fas fa-school mr-2"></i> Maktab darsliklari</a></li>
                                    <li><a href="{{ route('books.fiction') }}"><i class="fas fa-feather-alt mr-2"></i> Badiy kitoblar</a></li>
                                    <li><a href="{{ route('books.electronic') }}"><i class="fas fa-laptop mr-2"></i> Elektron kitoblar</a></li>
                                    <li><a href="{{ route('books.sold') }}"><i class="fas fa-tags mr-2"></i> Sotilayotgan kitoblar</a></li>
                                    <li><a href="{{ route('books.borrowed') }}"><i class="fas fa-undo-alt mr-2"></i> Arendaga kitoblar</a></li>
                                </ul>
                            </details>
                        </li>
                        <li class="{{ Request::is('profile') ? 'active' : '' }}">
                            <a href="{{ route('profile') }}"><i class="fas fa-user-circle mr-2"></i> Profil</a>
                        </li>
                        <li class="{{ Request::is('notifications') ? 'active' : '' }}">
                            <a href="{{ route('notifications') }}" class="d-flex align-items-center justify-content-between">
                                <span><i class="fas fa-bell mr-2"></i> Bildirishnomalar</span>
                                @if(isset($globalUnreadNotifications) && $globalUnreadNotifications > 0)
                                    <span class="badge badge-danger notif-count-badge">{{ $globalUnreadNotifications }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="{{ Request::is('history') ? 'active' : '' }}">
                            <a href="{{ route('history') }}"><i class="fas fa-history mr-2"></i> Tarix</a>
                        </li>
                    @endif

                    <li>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();" class="text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Chiqish
                        </a>
                        <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </li>
                </ul>
            </nav>
        @endauth

        <div id="content">
            <nav class="navbar navbar-expand-lg top-navbar">
                <div class="container-fluid p-0 d-flex justify-content-between align-items-center">
                    @auth
                        <div class="top-navbar-left">
                            <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" aria-label="Menyuni ochish">
                                <i class="fas fa-bars"></i>
                            </button>
                            @php $searchAction = auth()->check() && auth()->user()->rol === 'admin' ? route('admin.dashboard') : route('home'); @endphp
                            <div class="top-search-wrapper">
                                <form class="top-search-form" role="search" action="{{ $searchAction }}" method="GET" id="topSearchForm">
                                    <button class="top-search-btn" type="submit" aria-label="Qidirish"><i class="fas fa-search"></i></button>
                                   <input type="text" name="search" id="topSearchInput" value="" class="form-control top-search-input" placeholder="Qidirish..." autocomplete="off">
                                </form>
                                <div id="topSearchResults" class="top-search-results" hidden></div>
                            </div>
                        </div>
                    @else
                        <a class="navbar-brand font-weight-bold text-uppercase d-flex align-items-center m-0" href="{{ url('/') }}" style="letter-spacing: 1px; color: #4e73df;">
                            <i class="fas fa-book-reader mr-2 text-white"></i>
                            <span class="text-white">Kutubxona</span><span style="color: #4e73df; margin-left: 5px;">WEP</span>
                        </a>
                    @endauth

                    <div class="d-flex align-items-center">
                        @guest
                            <a class="btn btn-outline-light btn-sm px-3 rounded-pill mr-2" href="{{ route('login') }}"><i class="fas fa-sign-in-alt mr-1"></i> <span>Kirish</span></a>
                            @if (Route::has('register'))
                                <a class="btn btn-primary btn-sm px-3 rounded-pill text-white shadow-sm" href="{{ route('register') }}" style="background: #4e73df; border: none;"><i class="fas fa-user-plus mr-1"></i> <span>Ro'yxatdan o'tish</span></a>
                            @endif
                        @else
                            <div class="dropdown top-profile-menu">
                                <a class="dropdown-toggle text-white font-weight-bold text-decoration-none d-flex align-items-center" href="#" role="button" data-toggle="dropdown">
                                    <div id="topProfileAvatar" class="profile-avatar mr-2" style="position: relative;">
                                        @if(!empty(Auth::user()->profile_image))
                                            <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;">
                                        @else
                                            <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                        @endif
                                        @if(isset($globalUnreadNotifications) && $globalUnreadNotifications > 0)
                                            <span class="badge badge-danger notif-count-badge" style="position: absolute; top: -6px; right: -6px;">{{ $globalUnreadNotifications }}</span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-column align-items-start">
                                        <span>{{ Auth::user()->name }}</span>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right shadow border-0 py-2 mt-2" style="border-radius: 12px;">
                                    <div class="dropdown-header d-flex align-items-center">
                                        <div class="profile-avatar mr-3">
                                            @if(!empty(Auth::user()->profile_image))
                                                <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;">
                                            @else
                                                <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ Auth::user()->name }}</strong>
                                            <small class="d-block mt-1 text-primary">{{ ucfirst(Auth::user()->rol) }}</small>
                                        </div>
                                    </div>
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="fas fa-user-circle mr-2 text-primary"></i> Profil
                                    </a>
                                    @php $userNotificationsRoute = auth()->user()->rol === 'admin' ? route('admin.notifications') : route('notifications'); @endphp
                                    <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ $userNotificationsRoute }}">
                                        <span><i class="fas fa-bell mr-2 text-warning"></i> Bildirishnomalar</span>
                                        @if(isset($globalUnreadNotifications) && $globalUnreadNotifications > 0)
                                            <span class="badge badge-danger notif-count-badge">{{ $globalUnreadNotifications }}</span>
                                        @endif
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger font-weight-bold" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-power-off mr-2"></i> Chiqish
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </nav>

            <main class="py-4 px-4">
                @yield('content')
            </main>

        </div>
    </div>

    {{-- TOAST KOMPONENTI --}}
    @include('components.toast')


    

  {{-- Robot yordamchi — login va register sahifalaridan tashqari barcha sahifalarda chiqadi --}}
   @unless(request()->is('login') || request()->is('register'))
       @include('partials.site-robot')
   @endunless
    <script>
        const topSearchInput = document.getElementById('topSearchInput');
        const topSearchResults = document.getElementById('topSearchResults');
        const topSearchForm = document.getElementById('topSearchForm');

        const navigationSearchItems = [
            { label: 'Bosh sahifa', url: '{{ route('home') }}' },
            { label: 'Kitoblar paneli', url: '{{ route('admin.books.school') }}' },
            { label: 'Maktab darsliklari', url: '{{ route('admin.books.school') }}' },
            { label: 'Badiy kitoblar', url: '{{ route('admin.books.fiction') }}' },
            { label: 'Elektron kitoblar', url: '{{ route('admin.books.electronic') }}' },
            { label: 'Sotilishi bo\'lgan kitoblar', url: '{{ route('admin.books.sold') }}' },
            { label: 'Arindagi kitoblar', url: '{{ route('admin.books.borrowed') }}' },
            { label: "O'quvchilar", url: '{{ route('admin.students') }}' },
            { label: 'Statistika', url: '{{ route('admin.statistics') }}' },
            { label: 'Profil', url: '{{ route('admin.profile') }}' },
            { label: 'Bildirishnomalar', url: '{{ auth()->check() && auth()->user()->rol === 'admin' ? route('admin.notifications') : route('notifications') }}' },
            { label: 'Tarix', url: '{{ auth()->check() && auth()->user()->rol === 'admin' ? route('admin.history') : route('history') }}' }
        ];

        function renderTopSearchResults(query) {
            const value = (query || '').trim().toLowerCase();
            if (value.length < 2) {
                topSearchResults.innerHTML = '';
                topSearchResults.hidden = true;
                return;
            }

            const filtered = navigationSearchItems.filter(item => {
                const label = item.label.toLowerCase();
                return label.includes(value) || label.startsWith(value);
            });

            if (!filtered.length) {
                topSearchResults.innerHTML = '<div style="padding:10px 12px;color:#94a3b8;font-size:13px;">Hech narsa topilmadi</div>';
                topSearchResults.hidden = false;
                return;
            }

            topSearchResults.innerHTML = filtered.map(item => `<a href="${item.url}">${item.label}</a>`).join('');
            topSearchResults.hidden = false;
        }

        if (topSearchInput) {
            topSearchInput.addEventListener('input', function () {
                renderTopSearchResults(this.value);
            });
            topSearchInput.addEventListener('focus', function () {
                renderTopSearchResults(this.value);
            });
        }

        if (topSearchForm) {
            topSearchForm.addEventListener('submit', function (event) {
                const value = (topSearchInput?.value || '').trim().toLowerCase();
                if (value.length < 2) {
                    return;
                }
                const filtered = navigationSearchItems.filter(item => {
                    const label = item.label.toLowerCase();
                    return label.includes(value) || label.startsWith(value);
                });
                if (filtered.length) {
                    event.preventDefault();
                    window.location.href = filtered[0].url;
                }
            });
        }

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.top-search-wrapper')) {
                topSearchResults.hidden = true;
            }
        });

        /* ==== MOBIL SIDEBAR (hamburger menyu) ==== */
        const sidebarEl = document.getElementById('sidebar');
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            if (!sidebarEl) return;
            sidebarEl.classList.add('active');
            sidebarOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            if (!sidebarEl) return;
            sidebarEl.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (sidebarToggleBtn) {
            sidebarToggleBtn.addEventListener('click', openSidebar);
        }
        if (sidebarCloseBtn) {
            sidebarCloseBtn.addEventListener('click', closeSidebar);
        }
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebar);
        }
        // Mobilda menyudagi biror linkni bosganda avtomatik yopilsin
        if (sidebarEl) {
            sidebarEl.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 768) {
                        closeSidebar();
                    }
                });
            });
        }
        // Ekran kengaytirilsa (masalan planshetdan desktopga) sidebar holatini tozalash
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        /* Laravel session xabarlarini chiqarish */
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                showToast('success', 'Muvaffaqiyatli', @json(session('success')));
            @endif
            @if(session('error'))
                showToast('error', 'Xatolik', @json(session('error')));
            @endif
            @if(session('warning'))
                showToast('warning', 'Diqqat', @json(session('warning')));
            @endif
            @if(session('info') || session('status'))
                showToast('info', 'Ma\'lumot', @json(session('info') ?? session('status')));
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>