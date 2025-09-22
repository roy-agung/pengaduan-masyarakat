<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\ResponseProgressController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::post('/login/auth', [UserController::class, 'loginAuth'])->name('login.auth');
Route::get('/login', [UserController::class, 'login'])->name('login');
Route::get('/register', [UserController::class, 'register'])->name('register');
Route::post('/register', [UserController::class, 'registerStore'])->name('register.store');

// harus login dulu supaya bisa akses route yang dibawah
Route::middleware(['isLogin'])->group(function () {
    // Route::get('/landing-page', [LandingPageController::class, 'index'])->name('landing-page');
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');

    // khusus hak akses head-staff
    Route::middleware(['isHeadStaff'])->group(function () {
        Route::get('/user', [UserController::class, 'index'])->name('user');
        Route::post('/akun/reset/{id}', [UserController::class, 'resetPassword'])->name('akun.reset');
        Route::delete('/akun/{id}', [UserController::class, 'destroy'])->name('akun.delete');
        Route::post('user/add', [UserController::class, 'store'])->name('user.add.store');
        Route::get('/grafik', [ReportController::class, 'grafik'])->name('grafik');
    });
    Route::middleware(['isStaff'])->group(function () {
        // dashboard
        Route::get('/dashboard', [UserController::class, 'dashboardStaff'])->name('dashboard.staff');
        // excel
        Route::get('data', [ReportController::class, 'data'])->name('data');
        Route::get('/export/data', [ReportController::class, 'exportData'])->name('export.excel');
        // response
        Route::get('report/{id}/tanggapan', [ResponseController::class, 'show'])->name('show');
        Route::patch('/report/{id}/status', [ResponseController::class, 'createResponse'])->name('response.create');
        Route::post('/response/{id}/progress', [ResponseController::class, 'storeProgress'])->name('response.progress');
        Route::patch('/progress/{id}/reject', [ResponseController::class, 'reject'])->name('reject');
        Route::patch('/progress/{id}/update', [ResponseController::class,'completeResponse'])->name('response.update');
        Route::delete('/progress/delete/{id}', [ResponseController::class, 'destroy'])->name('response.progress.delete');
        
    });
    // khusus hak akses guest
    Route::middleware(['isGuest'])->group(function () {
        Route::get('/landing-page', [ReportController::class, 'index'])->name('landing-page');
        Route::get('/report', [ReportController::class, 'list_report'])->name('report');
        Route::get('/report/add', [ReportController::class, 'create'])->name('report.add');
        Route::post('/report/add/store', [ReportController::class, 'store'])->name('report.add.store');
        Route::delete('/report/{id}', [ReportController::class, 'destroy'])->name('report.destroy');
        // comment 
        Route::post('/report/{report}/comments', [CommentController::class, 'store'])->name('comments.store');
        // search
        Route::get('/reports/search', [ReportController::class, 'search'])->name('reports.search');
        // vote
        Route::post('/dashboard/{id}/vote', [ReportController::class, 'voting'])->name('vote.report');
        // view
        Route::get('/report/{id}', [ReportController::class, 'show'])->name('report.show');
        // untuk menangani permintaan AJAX tersebut:
        Route::post('/reports/{id}/increment-viewers', [ReportController::class, 'incrementViewers']);


    });
});
