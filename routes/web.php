<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\matakuliah_controller;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentRegisterController;
use App\Http\Controllers\EkycController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::post('/mahasiswa',[MahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');

    //dosen
    Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
    Route::post('/dosen',[DosenController::class, 'store'])->name('dosen.store');
    Route::get('/dosen/{id}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
    Route::put('/dosen/{id}', [DosenController::class, 'update'])->name('dosen.update');
    Route::delete('/dosen/{id}', [DosenController::class, 'destroy'])->name('dosen.destroy');

    //matkul
    Route::get('/matakuliah', [matakuliah_controller::class, 'index'])->name('MataKuliah.index');
    Route::post('/matakuliah',[matakuliah_controller::class, 'store'])->name('MataKuliah.store');
    Route::get('/matakuliah/{id}/edit', [matakuliah_controller::class, 'edit'])->name('matakuliah.edit');
    Route::put('/matakuliah/{id}', [matakuliah_controller::class, 'update'])->name('matakuliah.update');
    Route::delete('/matakuliah/{id}', [matakuliah_controller::class, 'destroy'])->name('matakuliah.destroy');
    
    //ruangan
    Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');
    Route::post('/ruangan',[RuanganController::class, 'store'])->name('ruangan.store');
    Route::get('/ruangan/{id}/edit', [RuanganController::class, 'edit'])->name('ruangan.edit');
    Route::put('/ruangan/{id}', [RuanganController::class, 'update'])->name('ruangan.update');
    Route::delete('/ruangan/{id}', [RuanganController::class, 'destroy'])->name('ruangan.destroy');

    //step1
    Route::get('step1', [EkycController::class, 'step1'])->name('ekyc.step1');
    Route::post('step1', [EkycController::class, 'storeStep1'])->name('ekyc.storeStep1');
    
    // step2
    Route::get('/ekyc/step2', [EkycController::class, 'step2'])->name('ekyc.step2');
    Route::post('/ekyc/step2', [EkycController::class,'storeStep2'])->name('ekyc.step2.store'); 
    
    //step3
    Route::get('/ekyc/step3', [EkycController::class, 'showStep3'])->name('ekyc.step3');
    Route::post('/ekyc/step3', [EkycController::class,'storeStep3'])->name('ekyc.step3.store'); 

    // Step 4 - Alamat Domisili & Referensi Sumber
    Route::get('/ekyc/step4', [EkycController::class, 'showStep4'])->name('ekyc.step4');
    Route::post('/ekyc/step4', [EkycController::class, 'storeStep4'])->name('ekyc.step4.store');
});
    Route::get('/register-mahasiswa',[StudentRegisterController::class,'showRegistrationForm'])->name('register.mahasiswa');
    Route::post('/register-mahasiswa',[StudentRegisterController::class, 'register']);

    Route::get('ekyc/step5',[EkycController::class, 'step5'])->name('ekyc.step5');

require __DIR__.'/auth.php';


