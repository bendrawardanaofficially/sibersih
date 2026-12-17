<?php
use App\Http\Controllers\{AuthController, PengaduanController, PermohonanController, PublikController, TransparansiController};
use Illuminate\Support\Facades\Route;

Route::get('/', [PublikController::class,'beranda'])->name('beranda');
Route::get('/audio/sumpah-pemuda.mp3', function () {
    $path = public_path('assets/sumpah-pemuda.mp3');
    abort_unless(is_file($path), 404);
    return response()->file($path, [
        'Content-Type' => 'audio/mpeg',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->name('media.sumpah-pemuda');
Route::get('/transparansi', [TransparansiController::class,'index'])->middleware('throttle:30,1')->name('transparansi');
Route::get('/lacak', [PublikController::class,'lacak'])->middleware('throttle:20,1')->name('lacak');
Route::get('/pengaduan', [PengaduanController::class,'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class,'store'])->middleware('throttle:5,1')->name('pengaduan.store');
Route::get('/pengaduan/lacak', [PengaduanController::class,'lacak'])->middleware('throttle:20,1')->name('pengaduan.lacak');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class,'formLogin'])->name('login');
    Route::post('/masuk', [AuthController::class,'masuk'])->middleware('throttle:6,1');
    Route::get('/daftar', [AuthController::class,'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class,'daftar'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class,'keluar'])->name('keluar');
    Route::resource('permohonan', PermohonanController::class)->only(['index','create','store','show']);
    Route::get('/permohonan/{permohonan}/lampiran', [PermohonanController::class,'lampiran'])->name('permohonan.lampiran');
    Route::get('/permohonan/{permohonan}/berkas/{berkas}', [PermohonanController::class,'berkas'])->name('permohonan.berkas');
    Route::post('/permohonan/{permohonan}/lengkapi', [PermohonanController::class,'lengkapi'])->middleware('throttle:10,1')->name('permohonan.lengkapi');

    Route::middleware('role:petugas,admin')->post('/permohonan/{permohonan}/status', [PermohonanController::class,'ubahStatus'])->name('permohonan.status');

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/audit', [PengaduanController::class,'audit'])->name('admin.audit');
        Route::get('/pengaduan', [PengaduanController::class,'daftar'])->name('admin.pengaduan');
        Route::post('/pengaduan/{pengaduan}', [PengaduanController::class,'tanggapi'])->name('admin.pengaduan.tanggapi');
    });
});