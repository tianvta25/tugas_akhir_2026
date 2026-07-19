<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MateriEdukasiController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfilOrganisasiController;
use App\Models\MateriEdukasi;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventEvaluationController;
use App\Http\Controllers\EventFrontendController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Admin\NotifikasiController;
use App\Http\Controllers\LandscapeController;
// ── Google Login Routes ───────────────────────────────────
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

// ── Admin Routes ──────────────────────────────────────────
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('profil', [ProfilOrganisasiController::class, 'index'])->name('profil.index');
    Route::get('profil/edit', [ProfilOrganisasiController::class, 'edit'])->name('profil.edit');
    Route::put('profil/update', [ProfilOrganisasiController::class, 'update'])->name('profil.update');
    Route::delete('profil/destroy', [ProfilOrganisasiController::class, 'destroy'])->name('profil.destroy');
    Route::resource('materi', MateriEdukasiController::class);
    Route::resource('artikel', ArtikelController::class);
    Route::resource('galeri', GaleriController::class);
    Route::resource('prestasi', PrestasiController::class);
    Route::get('kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::get('kontak/edit', [KontakController::class, 'edit'])->name('kontak.edit');
    Route::put('kontak/update', [KontakController::class, 'update'])->name('kontak.update');
    Route::resource('events', EventController::class);
    Route::get('pendaftaran', [\App\Http\Controllers\Admin\PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('pendaftaran/export', [\App\Http\Controllers\Admin\PendaftaranController::class, 'exportAll'])->name('pendaftaran.export.all');
    Route::get('pendaftaran/{event}', [\App\Http\Controllers\Admin\PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::delete('pendaftaran/{pendaftaran}', [\App\Http\Controllers\Admin\PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
    Route::get('pendaftaran/{event}/export', [\App\Http\Controllers\Admin\PendaftaranController::class, 'export'])->name('pendaftaran.export');
    Route::get('notifikasi/pendaftaran', [\App\Http\Controllers\Admin\NotifikasiController::class, 'cekPendaftaran'])->name('notifikasi.cek');
    Route::post('notifikasi/pendaftaran/tandai', [\App\Http\Controllers\Admin\NotifikasiController::class, 'tandaiDibaca'])->name('notifikasi.tandai');

    });

// ── Frontend Routes ───────────────────────────────────────
// ── Tentang Zwageri ──
Route::get('/landscape-binaan', [LandscapeController::class, 'index'])
    ->name('landscape.index');

Route::get('/landscape-binaan/{slug}', [LandscapeController::class, 'show'])
    ->name('landscape.show');
Route::get('/tentang', function () {
    $profil = \App\Models\ProfilOrganisasi::first();
    $prestasi = \App\Models\Prestasi::latest()->take(6)->get();
    return view('frontend.tentang', compact('profil', 'prestasi'));
})->name('tentang.index');

Route::get('/asp', function () {
    return view('frontend.asp.index');
})->name('asp.index');

Route::get('/', function () {
    $galeriCover = \App\Models\Galeri::where('status', 'published')
                    ->latest('tanggal_kegiatan')
                    ->take(5)
                    ->get();

    $aspFoto = \App\Models\Galeri::find(10);

    $prestasi = \App\Models\Prestasi::latest('tahun')->take(8)->get();
    $totalPrestasi = \App\Models\Prestasi::count();
    return view('welcome', compact('galeriCover', 'aspFoto', 'prestasi', 'totalPrestasi'));
});

Route::get('/', function () {
    $galeriCover = \App\Models\Galeri::where('status', 'published')
                    ->latest('tanggal_kegiatan')
                    ->take(5)
                    ->get();

    $aspFoto = \App\Models\Galeri::find(10);

    $upcomingEvents = \App\Models\Event::where('status', 'published')
                        ->where('tanggal_mulai', '>=', now()->toDateString())
                        ->orderBy('tanggal_mulai')
                        ->take(3)
                        ->get();

    $prestasi = \App\Models\Prestasi::latest('tahun')->take(8)->get();
    $totalPrestasi = \App\Models\Prestasi::count();
    return view('welcome', compact('galeriCover', 'aspFoto', 'upcomingEvents', 'prestasi', 'totalPrestasi'));
});

Route::get('/materi', function () {
    $materi = MateriEdukasi::where('status', 'published')
                ->latest()->paginate(10);
    return view('materi.index', compact('materi'));
})->name('materi.index');


Route::get('/galeri', function () {
    $galeris = \App\Models\Galeri::where('status', 'published')
                ->latest('tanggal_kegiatan')
                ->paginate(10);
    return view('frontend.galeri.index', compact('galeris'));
})->name('galeri.index');

Route::get('/galeri/{galeri}', function (\App\Models\Galeri $galeri) {
    if ($galeri->status !== 'published') abort(404);
    $galeri->load('fotos');
    return view('frontend.galeri.show', compact('galeri'));
})->name('galeri.show');
// ── Prestasi Frontend ─────────────────────────────────────
Route::get('/prestasi', function () {

    $prestasi = \App\Models\Prestasi::latest('tahun')
        ->paginate(10);

    $totalPrestasi = \App\Models\Prestasi::count();

    $tahunTerbaru = \App\Models\Prestasi::max('tahun');

    return view('frontend.prestasi.index', compact(
        'prestasi',
        'totalPrestasi',
        'tahunTerbaru'
    ));

})->name('prestasi.index');

// ── Detail Prestasi Frontend ──────────────────────────────
Route::get('/prestasi/{prestasi}', function (\App\Models\Prestasi $prestasi) {

    $prestasiLainnya = \App\Models\Prestasi::where('id', '!=', $prestasi->id)
        ->latest('tahun')
        ->take(3)
        ->get();

    return view('frontend.prestasi.show', compact(
        'prestasi',
        'prestasiLainnya'
    ));

})->name('prestasi.show');

Route::get('/events', [EventFrontendController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventFrontendController::class, 'show'])->name('events.show');

Route::post('/events/{slug}/daftar', [\App\Http\Controllers\RegistrationController::class, 'store'])->name('events.daftar');
Route::get('/events/{slug}/konfirmasi', [\App\Http\Controllers\RegistrationController::class, 'konfirmasi'])->name('events.konfirmasi');

// ── Evaluasi Event ─────────────────────────────────────────────
Route::get('/events/{slug}/evaluasi', [EventEvaluationController::class, 'create'])->name('evaluasi.create');
Route::post('/events/{slug}/evaluasi', [EventEvaluationController::class, 'store'])->name('evaluasi.store');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/evaluasi', [EventEvaluationController::class, 'adminIndex'])->name('evaluasi.index');
    Route::get('/evaluasi/{event}', [EventEvaluationController::class, 'index'])->name('evaluasi.show');
    Route::get('/evaluasi/{event}/export', [EventEvaluationController::class, 'export'])->name('evaluasi.export');
});

// ── Dashboard ─────────────────────────────────────────────
Route::get('/dashboard', function () {
    $stats = [
        'materi'   => \App\Models\MateriEdukasi::count(),
        'galeri'   => \App\Models\Galeri::count(),
        'prestasi' => \App\Models\Prestasi::count(),
        'events'   => \App\Models\Event::count(),
    ];
    $prestasiTerbaru = \App\Models\Prestasi::latest()->take(5)->get();
    $profil          = \App\Models\ProfilOrganisasi::first();
    $aktivitas       = \Spatie\Activitylog\Models\Activity::with('causer')
                        ->latest()->take(8)->get();

    return view('dashboard', compact('stats', 'prestasiTerbaru', 'profil', 'aktivitas'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
