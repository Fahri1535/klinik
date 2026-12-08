<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

// Tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// Sudah login
Route::middleware('auth')->group(function () {
    // Logout tidak diblokir 419 bila sesi/token sudah kedaluwarsa; pengguna tanpa sesi diarahkan ke login oleh middleware auth.
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')
        ->withoutMiddleware([
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
        ]);
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::view('/about', 'about')->name('about');

    // Notifikasi: semua role, hanya milik sendiri. Rute tetap didaftarkan sebelum {id}.
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/ringkas', [NotificationController::class, 'ringkas'])->name('notifications.ringkas');
    Route::post('/notifications/baca-semua', [NotificationController::class, 'bacaSemua'])->name('notifications.baca-semua');
    Route::delete('/notifications/dibaca', [NotificationController::class, 'hapusDibaca'])->name('notifications.hapus-dibaca');
    Route::get('/notifications/{id}', [NotificationController::class, 'buka'])->name('notifications.buka');
    Route::delete('/notifications/{id}', [NotificationController::class, 'hapus'])->name('notifications.hapus');

    // Profil (Fase 6): semua role ubah akun & password; pasien juga data pasien sendiri.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/foto', [ProfileController::class, 'foto'])->name('profile.foto');
    Route::delete('/profile/foto', [ProfileController::class, 'hapusFoto'])->name('profile.foto.hapus');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::put('/profile/pasien', [ProfileController::class, 'patient'])
        ->middleware('role:pasien')->name('profile.patient');

    // Data Pasien (Fase 4)
    // Admin: tambah, ubah, hapus. Didaftarkan lebih dulu agar /patients/create tidak tertangkap {patient}.
    Route::middleware('role:admin')->group(function () {
        Route::resource('patients', PatientController::class)->except(['index', 'show']);
    });
    // Admin dan dokter: lihat daftar dan detail.
    Route::middleware('role:admin|dokter')->group(function () {
        Route::resource('patients', PatientController::class)->only(['index', 'show']);
    });

    // ===== Fase 5 =====
    // Catatan: grup yang memuat create/store didaftarkan lebih dulu agar tidak tertangkap {parameter}.

    // Dokter, Jadwal, Obat, User: admin kelola; lihat sesuai role.
    // Statistik: hanya admin.
    Route::get('/statistics', StatisticController::class)->middleware('role:admin')->name('statistics.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('doctors', DoctorController::class)->except(['index', 'show']);
        Route::resource('schedules', ScheduleController::class)->except(['index', 'show']);
        Route::resource('medicines', MedicineController::class)->except(['index', 'show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
    Route::middleware('role:admin|dokter|pasien')->group(function () {
        Route::resource('doctors', DoctorController::class)->only(['index']);
        Route::resource('schedules', ScheduleController::class)->only(['index']);
    });
    Route::middleware('role:admin|dokter')->group(function () {
        Route::resource('medicines', MedicineController::class)->only(['index']);
    });

    // Kunjungan: admin & pasien buat; admin ubah/hapus; semua role lihat (dibatasi di controller).
    Route::middleware('role:admin|pasien')->group(function () {
        Route::resource('visits', VisitController::class)->only(['create', 'store']);
    });
    Route::middleware('role:admin')->group(function () {
        Route::resource('visits', VisitController::class)->only(['edit', 'update', 'destroy']);
    });
    Route::middleware('role:admin|dokter|pasien')->group(function () {
        Route::resource('visits', VisitController::class)->only(['index', 'show']);
        Route::patch('visits/{visit}/status', [VisitController::class, 'status'])->name('visits.status');
    });

    // Rekam medis: dokter kelola; admin, dokter, pasien lihat (dibatasi di controller).
    Route::middleware('role:dokter')->group(function () {
        Route::resource('medical-records', MedicalRecordController::class)
            ->except(['index', 'show']);
    });
    Route::middleware('role:admin|dokter|pasien')->group(function () {
        Route::resource('medical-records', MedicalRecordController::class)->only(['index', 'show']);
    });
});
