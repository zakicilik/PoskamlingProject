<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| ROUTE SETELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Redirect utama sesuai role
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
            ->name('admin.dashboard');

        Route::post(
            '/admin/update-status/{id}',
            [DashboardController::class, 'updateStatus'])
            ->name('admin.updateStatus');

        Route::post(
            '/admin/verifikasi/{id}',
            [DashboardController::class, 'verifikasi'])
            ->name('admin.verifikasi');
    });


    /*
    |--------------------------------------------------------------------------
    | PETUGAS
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:petugas')->group(function () {

        Route::get('/petugas/dashboard', [DashboardController::class, 'petugas'])
            ->name('petugas.dashboard');

        Route::post(
            '/tanggapan/store/{pengaduan}',
            [TanggapanController::class, 'store']
        )
            ->name('tanggapan.store');
    });


    /*
    |--------------------------------------------------------------------------
    | MASYARAKAT
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:masyarakat')->group(function () {

        Route::get('/masyarakat/dashboard', [DashboardController::class, 'masyarakat'])
            ->name('masyarakat.dashboard');

        Route::get('/pengaduan/create', [PengaduanController::class, 'create'])
            ->name('pengaduan.create');

        Route::post('/pengaduan/store', [PengaduanController::class, 'store'])
            ->name('pengaduan.store');
    });


    /*
    |--------------------------------------------------------------------------
    | SWITCH ROLE (DEMO ONLY)
    |--------------------------------------------------------------------------
    */
    Route::get('/switch-role/{role}', function ($role) {

        if (in_array($role, ['admin', 'petugas', 'masyarakat'])) {
            auth()->user()->update([
                'role' => $role
            ]);
        }

        return redirect()->back();
    })->name('switch.role');
});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
