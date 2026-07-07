<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

if (! function_exists('buildNotificationsPage')) {
    function buildNotificationsPage(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $type = $request->input('type', '');
        $date = trim((string) $request->input('date', ''));
        $showAll = $request->boolean('show_all');

        $query = \App\User::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('rol', 'like', "%{$search}%");
            });
        }

        if ($date !== '') {
            $query->where(function ($q) use ($date) {
                $q->whereDate('created_at', $date)
                  ->orWhereDate('last_active_at', $date);
            });
        }

        $users = $query->latest('created_at')->get();
        $notifications = collect();
        $onlineThreshold = now()->subMinutes(5);

        foreach ($users as $user) {
            if ($type !== 'login') {
                $notifications->push([
                    'type' => 'register',
                    'title' => 'Yangi talaba ro\'yxatdan o\'tdi: ' . $user->name,
                    'message' => $user->email . ' | Role: ' . ucfirst($user->rol ?? 'student'),
                    'icon' => 'fa-user-plus',
                    'badge' => 'Yangi',
                    'time' => $user->created_at ? $user->created_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : null,
                    'date' => $user->created_at ? $user->created_at->timezone('Asia/Tashkent')->format('d F, Y') : null,
                    'status' => 'Yangi',
                    'color' => 'success',
                    'user' => $user,
                    'sort_at' => $user->created_at,
                ]);
            }

            if ($type !== 'register' && $user->last_active_at) {
                $isOnline = $user->last_active_at->greaterThanOrEqualTo($onlineThreshold);
                $notifications->push([
                    'type' => 'login',
                    'title' => 'Foydalanuvchi tizimga kirdi',
                    'message' => $user->name . ' (' . ucfirst($user->rol ?? 'student') . ') tizimga kirgan. Hozirgi holat: ' . ($isOnline ? 'Online' : 'Offline') . '.',
                    'icon' => 'fa-sign-in-alt',
                    'badge' => $isOnline ? 'Online' : 'Offline',
                    'time' => $user->last_active_at->timezone('Asia/Tashkent')->format('Y-m-d H:i'),
                    'date' => $user->last_active_at->timezone('Asia/Tashkent')->format('d F, Y'),
                    'status' => $isOnline ? 'Online' : 'Offline',
                    'color' => $isOnline ? 'primary' : 'secondary',
                    'user' => $user,
                    'sort_at' => $user->last_active_at,
                ]);
            }
        }

        $notifications = $notifications->sortByDesc('sort_at')->values();

        return view('admin.notifications', compact('notifications', 'search', 'type', 'date', 'showAll'));
    }
}

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Bosh sahifa (welcome sahifasi)
Route::get('/', function () {
    return view('welcome');
});

// Laravel Auth (Login, Register, Password reset yo'laklari)
Auth::routes();

// Tizimga kirgandan keyin foydalanuvchini boshqaruvchi yo'lak
Route::get('/home', 'HomeController@index')->name('home');

// ==========================================
// FAQAT ADMIN KIRA OLADIGAN MAXSUS GURUH
// ==========================================
Route::group(['middleware' => ['auth', 'admin']], function () {
    
    // Adminning asosiy boshqaruv sahifasi (Dashboard)
    Route::match(['get', 'post'], '/admin/dashboard', function (Request $request) {
        $search = trim((string) $request->input('search', ''));
        $turi = trim((string) $request->input('turi', ''));
        $date = trim((string) $request->input('date', ''));
        $query = \App\Kitob::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomi', 'like', "%{$search}%")
                  ->orWhere('muallif', 'like', "%{$search}%");
            });
        }

        if ($turi !== '') {
            $query->where('turi', $turi);
        }

        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        if ($request->isMethod('post')) {
            $request->validate([
                'nomi' => ['required', 'string', 'max:255'],
                'muallif' => ['required', 'string', 'max:255'],
                'turi' => ['required', 'in:darslik,badiiy,elektron'],
                'sotuvda' => ['required', 'boolean'],
                'narxi' => ['nullable', 'numeric'],
                'umumiy_nusxa' => ['required', 'integer', 'min:1'],
                'bosh_nusxa' => ['required', 'integer', 'min:0'],
            ]);

            \App\Kitob::create([
                'nomi' => $request->nomi,
                'muallif' => $request->muallif,
                'turi' => $request->turi,
                'sotuvda' => (bool) $request->sotuvda,
                'narxi' => $request->filled('narxi') ? $request->narxi : null,
                'umumiy_nusxa' => (int) $request->umumiy_nusxa,
                'bosh_nusxa' => (int) $request->bosh_nusxa,
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'Kitob muvaffaqiyatli qo\'shildi.');
        }

        $books = $query->latest()->paginate(5)->appends($request->query());
        $totalBooks = \App\Kitob::count();
        $schoolCount = \App\Kitob::where('turi', 'darslik')->count();
        $fictionCount = \App\Kitob::where('turi', 'badiiy')->count();
        $electronicCount = \App\Kitob::where('turi', 'elektron')->count();
        $soldCount = \App\Kitob::where('sotuvda', true)->count();
        $borrowedCount = \App\Kitob::where('sotuvda', false)->count();

        return view('admin.dashboard', compact('books', 'search', 'turi', 'date', 'totalBooks', 'schoolCount', 'fictionCount', 'electronicCount', 'soldCount', 'borrowedCount'));
    })->name('admin.dashboard');

    Route::get('/admin/books/export', function (Request $request) {
        $query = \App\Kitob::query();

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nomi', 'like', "%{$search}%")
                  ->orWhere('muallif', 'like', "%{$search}%")
                  ->orWhere('turi', 'like', "%{$search}%");
            });
        }

        if ($turi = $request->input('turi')) {
            $query->where('turi', $turi);
        }

        if ($date = $request->input('date')) {
            $query->whereDate('created_at', $date);
        }

        $books = $query->latest()->get();
        $filename = 'kitoblar-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $callback = function () use ($books) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Nomi', 'Muallif', 'Turi', 'Narxi', 'Umumiy nusxa', 'Bosh nusxa', 'Holat', 'Yaratilgan vaqti']);

            foreach ($books as $book) {
                fputcsv($handle, [
                    $book->id,
                    $book->nomi,
                    $book->muallif,
                    $book->turi,
                    $book->narxi ?? '',
                    $book->umumiy_nusxa,
                    $book->bosh_nusxa,
                    $book->sotuvda ? 'Sotuvda' : 'Ijarada',
                    $book->created_at ? $book->created_at->format('d.m.Y H:i') : '',
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    })->name('admin.books.export');
    Route::get('/admin/books/create', function () {
        return view('admin.books.create');
    })->name('admin.books.create');



Route::post('/admin/books', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'nomi' => 'required|string|max:255',
        'muallif' => 'required|string|max:255',
        'turi' => 'required|in:darslik,badiiy,elektron,sotuv',
        'umumiy_nusxa' => 'required|numeric|min:1',
        'bosh_nusxa' => 'required|numeric|min:0',
        'izoh' => 'nullable|string',
        'rasm' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'fayl' => 'nullable|file|mimes:pdf,epub|max:20480',
        'reyting' => 'nullable|integer|min:1|max:5',
        'sotuvda' => 'nullable|boolean',
        'sotildi' => 'nullable|boolean',
        'narxi' => 'nullable|numeric|min:0',
    ]);

    if ($request->hasFile('rasm')) {
        $validated['rasm'] = $request->file('rasm')->store('books', 'public');
    }

    if ($request->hasFile('fayl')) {
        $validated['fayl'] = $request->file('fayl')->store('books', 'public');
    }

    if (!isset($validated['reyting']) || $validated['reyting'] === null) {
        $validated['reyting'] = 5;
    }

    // Checkbox/hidden inputlardan keladigan boolean qiymatlarni to'g'ri turga o'tkazish
    $validated['sotuvda'] = $request->boolean('sotuvda');
    $validated['sotildi'] = $request->boolean('sotildi');
    $validated['narxi'] = $request->filled('narxi') ? $request->narxi : null;

    \App\Kitob::create($validated);

    // Kitob turiga qarab yo'naltirish
    if ($request->turi === 'sotuv') {
        return redirect()->route('admin.books.sold')->with('success', 'Kitob muvaffaqiyatli qo\'shildi!');
    } elseif ($request->turi === 'elektron') {
        return redirect()->route('admin.books.electronic')->with('success', 'Kitob muvaffaqiyatli qo\'shildi!');
    } elseif ($request->turi === 'darslik') {
        return redirect()->route('admin.books.fiction')->with('success', 'Kitob muvaffaqiyatli qo\'shildi!');
    } elseif ($request->turi === 'badiiy') {
        return redirect()->route('admin.books.borrowed')->with('success', 'Kitob muvaffaqiyatli qo\'shildi!');
    } else {
        return redirect()->route('admin.dashboard')->with('success', 'Kitob muvaffaqiyatli qo\'shildi!');
    }
})->name('admin.books.store');





    Route::get('/admin/books/{book}/edit', function (\App\Kitob $book) {
        return redirect()->route('admin.dashboard')->with('success', 'Tahrirlash bo\'limi yaqin orada qo\'shiladi.');
    })->name('admin.books.edit');

    Route::delete('/admin/books/{book}', function (\App\Kitob $book) {
        $book->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Kitob muvaffaqiyatli o\'chirildi.');
    })->name('admin.books.destroy');
    Route::get('/admin/history', function () {
        return view('admin.history');
    })->name('admin.history');

    Route::get('/admin/books', function () {
        return view('admin.books', ['category' => 'Kitoblar paneli']);
    })->name('admin.books');

    Route::get('/admin/school', function (Request $request) {
        $query = \App\SchoolBookRecord::query();

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where('ism_familiya', 'like', "%{$search}%");
        }

        if ($sinf = $request->input('sinf')) {
            $query->where('sinf', $sinf);
        }

        if ($berilganSana = $request->input('berilgan_sana')) {
            $query->whereDate('berilgan_sana', $berilganSana);
        }

        if ($qabulSana = $request->input('qabul_sana')) {
            $query->whereDate('qabul_sana', $qabulSana);
        }

        $records = $query->latest()->paginate(10)->appends($request->query());
        $totalBerilgan = $query->count();
        $qaytarilganCount = 0;
        $muddatiOtganCount = $query->whereDate('qabul_sana', '<', now()->toDateString())->count();

        return view('admin.books.school', compact('records', 'totalBerilgan', 'qaytarilganCount', 'muddatiOtganCount'));
    })->name('admin.school.index');

    Route::get('/admin/books/school', function (Request $request) {
        return redirect()->route('admin.school.index', $request->query());
    })->name('admin.books.school');

    Route::get('/admin/school/export', function () {
        return redirect()->back()->with('success', 'Excel export yaqin orada qo\'shiladi.');
    })->name('admin.school.export');

    Route::get('/admin/school/create', function () {
        return view('admin.books.create_school_record');
    })->name('admin.school.create');

    Route::post('/admin/school', function (Request $request) {
        $data = $request->validate([
            'sinf' => ['required', 'integer', 'min:1', 'max:11'],
            'ism_familiya' => ['required', 'string', 'max:255'],
            'kitoblar_soni' => ['required', 'integer', 'min:1'],
            'berilgan_sana' => ['required', 'date'],
            'qabul_sana' => ['required', 'date'],
            'izoh' => ['nullable', 'string'],
        ]);

        \App\SchoolBookRecord::create($data);

        return redirect()->route('admin.school.index')->with('success', 'Ma\'lumot muvaffaqiyatli qo\'shildi.');
    })->name('admin.school.store');

    Route::get('/admin/school/{record}/edit', function ($record) {
        return redirect()->back()->with('success', 'Tahrirlash bo\'limi keyinchalik qo\'shiladi.');
    })->name('admin.school.edit');

    Route::delete('/admin/school/{record}', function ($record) {
        return redirect()->back()->with('success', 'Yozuv o\'chirildi.');
    })->name('admin.school.destroy');

    Route::get('/admin/books/fiction', function () {
        return view('admin.books.fiction');
    })->name('admin.books.fiction');

    Route::get('/admin/books/electronic', function () {
        return view('admin.books.electronic');
    })->name('admin.books.electronic');

    Route::get('/admin/books/sold', function () {
        return view('admin.books.sold');
    })->name('admin.books.sold');

    Route::get('/admin/books/borrowed', function () {
        return view('admin.books.borrowed');
    })->name('admin.books.borrowed');

    Route::match(['get','post'], '/admin/profile', function (Request $request) {
        $user = auth()->user();

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'name' => ['required','string','max:255'],
                'surname' => ['nullable','string','max:255'],
                'email' => ['required','email','max:255'],
                'phone' => ['nullable','string','max:50'],
                'viloyat' => ['nullable','string','max:100'],
                'tuman' => ['nullable','string','max:100'],
                'yosh' => ['nullable','integer','min:0','max:150'],
                'tugilgan' => ['nullable','date'],
                'password' => ['nullable','string','min:6','confirmed'],
                'profile_image' => ['nullable','image','max:2048'],
                'remove_image' => ['nullable','in:0,1'],
            ]);

            // update fields
            $user->name = $data['name'];
            $user->surname = $data['surname'] ?? $user->surname;
            $user->email = $data['email'];
            $user->phone = $data['phone'] ?? $user->phone;
            $user->viloyat = $data['viloyat'] ?? $user->viloyat;
            $user->tuman = $data['tuman'] ?? $user->tuman;
            $user->yosh = $data['yosh'] ?? $user->yosh;
            $user->tugilgan = $data['tugilgan'] ?? $user->tugilgan;

            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            // handle profile image upload or removal
            if ($request->has('remove_image') && $request->input('remove_image') == '1') {
                if ($user->profile_image) {
                    Storage::disk('public')->delete($user->profile_image);
                    $user->profile_image = null;
                }
            }

            if ($request->hasFile('profile_image')) {
                // store and replace existing
                $path = $request->file('profile_image')->store('profile_images', 'public');
                if ($user->profile_image) {
                    Storage::disk('public')->delete($user->profile_image);
                }
                $user->profile_image = $path;
            }

            $user->save();

            return redirect()->route('admin.profile')->with('success', 'Profil ma`lumotlari yangilandi.');
        }

        return view('admin.profile', compact('user'));
    })->name('admin.profile');

    Route::get('/admin/notifications', function (Request $request) {
        $search = trim((string) $request->input('search', ''));
        $type = $request->input('type', '');
        $date = trim((string) $request->input('date', ''));
        $showAll = $request->boolean('show_all');

        $query = \App\User::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('rol', 'like', "%{$search}%");
            });
        }

        if ($date !== '') {
            $query->where(function ($q) use ($date) {
                $q->whereDate('created_at', $date)
                  ->orWhereDate('last_active_at', $date);
            });
        }

        $users = $query->latest('created_at')->get();
        $notifications = collect();
        $onlineThreshold = now()->subMinutes(5);

        foreach ($users as $user) {
            if ($type !== 'login') {
                $notifications->push([
                    'type' => 'register',
                    'title' => 'Yangi talaba ro\'yxatdan o\'tdi: ' . $user->name,
                    'message' => $user->email . ' | Role: ' . ucfirst($user->rol ?? 'student'),
                    'icon' => 'fa-user-plus',
                    'badge' => 'Yangi',
                    'time' => $user->created_at ? $user->created_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : null,
                    'date' => $user->created_at ? $user->created_at->timezone('Asia/Tashkent')->format('d F, Y') : null,
                    'status' => 'Yangi',
                    'color' => 'success',
                    'user' => $user,
                    'sort_at' => $user->created_at,
                ]);
            }

            if ($type !== 'register' && $user->last_active_at) {
                $isOnline = $user->last_active_at->greaterThanOrEqualTo($onlineThreshold);
                $notifications->push([
                    'type' => 'login',
                    'title' => 'Foydalanuvchi tizimga kirdi',
                    'message' => $user->name . ' (' . ucfirst($user->rol ?? 'student') . ') tizimga kirgan. Hozirgi holat: ' . ($isOnline ? 'Online' : 'Offline') . '.',
                    'icon' => 'fa-sign-in-alt',
                    'badge' => $isOnline ? 'Online' : 'Offline',
                    'time' => $user->last_active_at->timezone('Asia/Tashkent')->format('Y-m-d H:i'),
                    'date' => $user->last_active_at->timezone('Asia/Tashkent')->format('d F, Y'),
                    'status' => $isOnline ? 'Online' : 'Offline',
                    'color' => $isOnline ? 'primary' : 'secondary',
                    'user' => $user,
                    'sort_at' => $user->last_active_at,
                ]);
            }
        }

        $notifications = $notifications->sortByDesc('sort_at')->values();

        return view('admin.notifications', compact('notifications', 'search', 'type', 'date', 'showAll'));
    })->name('admin.notifications');

    Route::get('/admin/students/export', function (Request $request) {
        $query = \App\User::query();
        $search = trim((string) $request->input('search', ''));
        $registeredAt = trim((string) $request->input('registered_at', ''));
        $activeAt = trim((string) $request->input('active_at', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($registeredAt !== '') {
            $query->whereDate('created_at', $registeredAt);
        }

        if ($activeAt !== '') {
            $query->whereDate('last_active_at', $activeAt);
        }

        $users = $query->latest()->get();
        $filename = 'foydalanuvchilar-' . now()->format('Y-m-d-H-i-s') . '.csv';
        $onlineThreshold = now()->subMinutes(5);

        $callback = function () use ($users, $onlineThreshold) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Ism', 'Email', 'Role', 'Holat', 'Ro‘yxatdan o‘tgan', 'So‘nggi faollik']);

            foreach ($users as $user) {
                $status = $user->last_active_at && $user->last_active_at->greaterThanOrEqualTo($onlineThreshold) ? 'Online' : 'Offline';
                $registeredUz = $user->created_at ? $user->created_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : '';
                $activeUz = $user->last_active_at ? $user->last_active_at->timezone('Asia/Tashkent')->format('Y-m-d H:i') : '';

                fputcsv($handle, [
                    $user->id,
                    $user->name,
                    $user->email,
                    ucfirst($user->rol ?? 'student'),
                    $status,
                    $registeredUz,
                    $activeUz,
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    })->name('admin.students.export');

    Route::get('/admin/students', function (Request $request) {
        $query = \App\User::query();
        $search = trim((string) $request->input('search', ''));
        $registeredAt = trim((string) $request->input('registered_at', ''));
        $activeAt = trim((string) $request->input('active_at', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($registeredAt !== '') {
            $query->whereDate('created_at', $registeredAt);
        }

        if ($activeAt !== '') {
            $query->whereDate('last_active_at', $activeAt);
        }

        $students = $query->latest()->paginate(5)->appends($request->query());
        $totalUsers = \App\User::count();
        $onlineThreshold = now()->subMinutes(5);
        $onlineCount = \App\User::whereNotNull('last_active_at')->where('last_active_at', '>=', $onlineThreshold)->count();
        $offlineCount = max(0, $totalUsers - $onlineCount);

        return view('admin.students', compact('students', 'search', 'registeredAt', 'activeAt', 'totalUsers', 'onlineCount', 'offlineCount'));
    })->name('admin.students');

    Route::get('/admin/statistics', function () {
        return view('admin.statistics');
    })->name('admin.statistics');

});

Route::group(['middleware' => ['auth']], function () {
    Route::match(['get','post'], '/profile', function (Request $request) {
        $user = auth()->user();

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'name' => ['required','string','max:255'],
                'surname' => ['nullable','string','max:255'],
                'email' => ['required','email','max:255'],
                'phone' => ['nullable','string','max:50'],
                'viloyat' => ['nullable','string','max:100'],
                'tuman' => ['nullable','string','max:100'],
                'yosh' => ['nullable','integer','min:0','max:150'],
                'tugilgan' => ['nullable','date'],
                'password' => ['nullable','string','min:6','confirmed'],
                'profile_image' => ['nullable','image','max:2048'],
                'remove_image' => ['nullable','in:0,1'],
            ]);

            $user->name = $data['name'];
            $user->surname = $data['surname'] ?? $user->surname;
            $user->email = $data['email'];
            $user->phone = $data['phone'] ?? $user->phone;
            $user->viloyat = $data['viloyat'] ?? $user->viloyat;
            $user->tuman = $data['tuman'] ?? $user->tuman;
            $user->yosh = $data['yosh'] ?? $user->yosh;
            $user->tugilgan = $data['tugilgan'] ?? $user->tugilgan;

            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            if ($request->has('remove_image') && $request->input('remove_image') == '1') {
                if ($user->profile_image) {
                    Storage::disk('public')->delete($user->profile_image);
                    $user->profile_image = null;
                }
            }

            if ($request->hasFile('profile_image')) {
                $path = $request->file('profile_image')->store('profile_images', 'public');
                if ($user->profile_image) {
                    Storage::disk('public')->delete($user->profile_image);
                }
                $user->profile_image = $path;
            }

            $user->save();

            return redirect()->route('profile')->with('success', 'Profil ma`lumotlari yangilandi.');
        }

        return view('student.profile', compact('user'));
    })->name('profile');

    Route::get('/notifications', function (Request $request) {
        if (auth()->check() && auth()->user()->rol === 'admin') {
            return redirect()->route('admin.notifications');
        }

        return buildNotificationsPage($request);
    })->name('notifications');

    Route::get('/history', function () {
        return view('student.history');
    })->name('history');

    Route::get('/books', function () {
        return redirect()->route('books.school');
    })->name('books');

    Route::get('/books/school', function () {
        return view('admin.books', ['category' => 'Maktab darsliklari']);
    })->name('books.school');

    Route::get('/books/fiction', function () {
        return view('admin.books', ['category' => 'Badiy kitoblar']);
    })->name('books.fiction');

    Route::get('/books/electronic', function (Request $request) {
        $search = trim($request->input('search', ''));
        
        $booksQuery = \App\Kitob::where('turi', 'elektron');
        
        if (!empty($search)) {
            $booksQuery = $booksQuery->where(function ($q) use ($search) {
                $q->where('nomi', 'like', '%'.$search.'%')
                  ->orWhere('muallif', 'like', '%'.$search.'%')
                  ->orWhere('izoh', 'like', '%'.$search.'%');
            });
        }
        
        return view('books.electronic', [
            'books' => $booksQuery->latest()->paginate(12),
            'search' => $search
        ]);
    })->name('books.electronic');

    Route::get('/books/sold', function () {
        return view('admin.books', ['category' => 'Sotilayotgan kitoblar']);
    })->name('books.sold');

    Route::get('/books/borrowed', function () {
        return view('admin.books', ['category' => 'Arendaga kitoblar']);
    })->name('books.borrowed');
});




Route::post('/admin/books/{book}/buy', function (\App\Kitob $book) {
    if ($book->sotildi) {
        return redirect()->back()->with('success', 'Bu kitob allaqachon sotilgan.');
    }

    if ($book->bosh_nusxa <= 0) {
        return redirect()->back()->with('success', 'Bu kitobning mavjud nusxasi qolmagan.');
    }

    \App\KitobSotuv::create([
        'user_id' => auth()->id(),
        'kitob_id' => $book->id,
        'sotilgan_vaqt' => now(),
        'narxi' => $book->narxi,
    ]);

    $book->bosh_nusxa = max(0, $book->bosh_nusxa - 1);

    if ($book->bosh_nusxa <= 0) {
        $book->sotildi = true;
    }

    $book->save();

    return redirect()->back()->with('success', 'Kitob muvaffaqiyatli sotib olindi.');
})->name('admin.books.buy');