<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BooksController as AdminBooksController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\HistoryController as AdminHistoryController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\StudentsController;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentBooksController;

/*
|--------------------------------------------------------------------------
| MUHIM: app/Helpers/AppHelpers.php ni avtomatik yuklash uchun
| composer.json ga qo'shing:
|
|   "autoload": {
|       "files": ["app/Helpers/AppHelpers.php"]
|   }
|
| va keyin: composer dump-autoload
|--------------------------------------------------------------------------
*/

view()->composer(['layouts.app'], function ($view) {
    $view->with('globalUnreadNotifications', auth()->check() ? countUnreadNotificationsForCurrentUser() : 0);
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

// ==========================================
// FAQAT ADMIN KIRA OLADIGAN MAXSUS GURUH
// ==========================================
Route::group(['middleware' => ['auth', 'admin']], function () {

    Route::match(['get', 'post'], '/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/books/export', [DashboardController::class, 'export'])->name('admin.books.export');

    Route::get('/admin/books/create', [AdminBooksController::class, 'create'])->name('admin.books.create');
    Route::post('/admin/books', [AdminBooksController::class, 'store'])->name('admin.books.store');
    Route::get('/admin/books/{book}/edit', [AdminBooksController::class, 'edit'])->name('admin.books.edit');
    Route::delete('/admin/books/{book}', [AdminBooksController::class, 'destroy'])->name('admin.books.destroy');

    // ==========================================================
    // TARIX (HISTORY) SAHIFASI
    // ==========================================================
    Route::get('/admin/history', [AdminHistoryController::class, 'index'])->name('admin.history');
    Route::get('/admin/history/export', [AdminHistoryController::class, 'export'])->name('admin.history.export');
    Route::post('/admin/history/{log}/restore', [AdminHistoryController::class, 'restore'])->name('admin.history.restore');

    Route::get('/admin/books', [AdminBooksController::class, 'index'])->name('admin.books');

    Route::get('/admin/school', [SchoolController::class, 'index'])->name('admin.school.index');

    Route::get('/admin/books/school', function (Request $request) {
        return redirect()->route('admin.school.index', $request->query());
    })->name('admin.books.school');

    Route::get('/admin/school/export', [SchoolController::class, 'exportRedirect'])->name('admin.school.export');
    Route::get('/admin/school/create', [SchoolController::class, 'create'])->name('admin.school.create');
    Route::post('/admin/school', [SchoolController::class, 'store'])->name('admin.school.store');
    Route::post('/admin/school/store-bulk', [SchoolController::class, 'storeBulk'])->name('admin.school.storeBulk');

    Route::post('/admin/school/fond', [SchoolController::class, 'fondStore'])->name('admin.school.fond.store');
    Route::delete('/admin/school/fond/{fond}', [SchoolController::class, 'fondDestroy'])->name('admin.school.fond.destroy');

    Route::post('/admin/school/extract-pdf', [SchoolController::class, 'extractPdf'])->name('admin.school.extractPdf');
    Route::post('/admin/school/extract-excel', [SchoolController::class, 'extractExcel'])->name('admin.school.extractExcel');

    Route::get('/admin/school/{record}/edit', [SchoolController::class, 'edit'])->name('admin.school.edit');
    Route::get('/admin/school/{record}/details', [SchoolController::class, 'details'])->name('admin.school.details');
    Route::delete('/admin/school/{record}', [SchoolController::class, 'destroy'])->name('admin.school.destroy');

    Route::get('/admin/books/fiction', [AdminBooksController::class, 'fiction'])->name('admin.books.fiction');
    Route::get('/admin/books/electronic', [AdminBooksController::class, 'electronic'])->name('admin.books.electronic');
    Route::get('/admin/books/sold', [AdminBooksController::class, 'sold'])->name('admin.books.sold');
    Route::get('/admin/books/borrowed', [AdminBooksController::class, 'borrowed'])->name('admin.books.borrowed');

    Route::match(['get', 'post'], '/admin/profile', [AdminProfileController::class, 'edit'])->name('admin.profile');

    Route::get('/admin/notifications', [NotificationController::class, 'admin'])->name('admin.notifications');

    Route::get('/admin/students/export', [StudentsController::class, 'export'])->name('admin.students.export');
    Route::get('/admin/students', [StudentsController::class, 'index'])->name('admin.students');

    // Yangi foydalanuvchi (student/admin) qo'shish
    Route::post('/admin/students', [StudentsController::class, 'store'])->name('admin.students.store');

    // O'quvchini o'chirish
    Route::delete('/admin/students/{student}', [StudentsController::class, 'destroy'])->name('admin.students.destroy');

    Route::get('/admin/statistics', [DashboardController::class, 'statistics'])->name('admin.statistics');

    Route::post('/admin/books/{book}/buy', [AdminBooksController::class, 'buy'])->name('admin.books.buy');
    Route::post('/admin/books/{book}/qaytarish', [AdminBooksController::class, 'qaytarish'])->name('admin.books.qaytarish');

    // ==========================================================
    // KUTUBXONA / MAKTAB JOYLASHUVI — admin sozlamalari
    // ==========================================================
    Route::post('/admin/sozlamalar/joylashuv', [DashboardController::class, 'joylashuvSaqlash'])->name('admin.sozlamalar.joylashuv');

});

Route::group(['middleware' => ['auth']], function () {

    Route::match(['get', 'post'], '/profile', [ProfileController::class, 'edit'])->name('profile');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/mark-read', [NotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    // ==========================================================
    // O'QUVCHI UCHUN TARIX — faqat o'zi bajargan amallar
    // ==========================================================
    Route::get('/history', [HistoryController::class, 'index'])->name('history');

    /*
    |--------------------------------------------------------------------------
    | Student Kitoblar
    |--------------------------------------------------------------------------
    */

    Route::get('/books', [StudentBooksController::class, 'index'])->name('books');

    Route::get('/books/school', [StudentBooksController::class, 'school'])->name('books.school');
    Route::get('/books/school/{record}/details', [StudentBooksController::class, 'schoolDetails'])->name('books.school.details');

    Route::get('/books/fiction', [StudentBooksController::class, 'fiction'])->name('books.fiction');
    Route::get('/books/electronic', [StudentBooksController::class, 'electronic'])->name('books.electronic');
    Route::get('/books/sold', [StudentBooksController::class, 'sold'])->name('books.sold');

    Route::get('/books/{book}/buy-confirm', [StudentBooksController::class, 'buyConfirm'])->name('books.buy.confirm');
    Route::post('/books/{book}/buy', [StudentBooksController::class, 'buy'])->name('books.buy');

    Route::get('/books/borrowed', [StudentBooksController::class, 'borrowed'])->name('books.borrowed');

    Route::get('/books/{book}/borrow-confirm', [StudentBooksController::class, 'borrowConfirm'])->name('books.borrow.confirm');
    Route::post('/books/{book}/borrow', [StudentBooksController::class, 'borrow'])->name('books.borrow');

    Route::post('/maktab-yangilash', [ProfileController::class, 'updateMaktab'])->name('maktab.update');

});