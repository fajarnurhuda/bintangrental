<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Frontend Routes (Sitemap sesuai PRD prod_c10a66.md)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/armada', [PublicController::class, 'armada'])->name('armada.index');
Route::get('/armada/{slug}', [PublicController::class, 'armadaDetail'])->name('armada.detail');
Route::get('/layanan', [PublicController::class, 'layanan'])->name('layanan.index');
Route::get('/layanan/{slug}', [PublicController::class, 'layanan'])->name('layanan.detail');
Route::get('/harga', [PublicController::class, 'harga'])->name('harga.index');
Route::get('/artikel', [PublicController::class, 'artikel'])->name('artikel.index');
Route::get('/artikel/{slug}', [PublicController::class, 'artikel'])->name('artikel.detail');
Route::get('/blog', [PublicController::class, 'artikel'])->name('blog.index');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq.index');
Route::get('/syarat-ketentuan', [PublicController::class, 'faq'])->name('syarat.index');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak.index');
Route::post('/kontak', [PublicController::class, 'storeKontak'])->middleware('throttle:10,1')->name('kontak.store');

// Booking Flow Routes
Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
Route::post('/booking/draft', [BookingController::class, 'draft'])->middleware('throttle:20,1')->name('booking.draft');
Route::post('/booking', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('booking.store');
Route::get('/booking/jadwal', [BookingController::class, 'jadwal'])->name('booking.jadwal');
Route::get('/booking/konfirmasi', [BookingController::class, 'konfirmasi'])->name('booking.konfirmasi');

// Admin Panel Routes (Full Database CRUD)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.post');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Dashboard & Booking
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/booking/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('booking.status');
    Route::delete('/booking/{id}', [AdminController::class, 'deleteBooking'])->name('booking.delete');

    // Master Armada & Galeri
    Route::get('/armada', [AdminController::class, 'armada'])->name('armada');
    Route::post('/armada', [AdminController::class, 'storeArmada'])->name('armada.store');
    Route::put('/armada/{id}', [AdminController::class, 'updateArmada'])->name('armada.update');
    Route::post('/armada/{id}/status', [AdminController::class, 'updateArmadaStatus'])->name('armada.status');
    Route::delete('/armada/{id}', [AdminController::class, 'deleteArmada'])->name('armada.delete');
    Route::post('/armada/galeri', [AdminController::class, 'storeArmadaImage'])->name('armada.image.store');
    Route::put('/armada/galeri/{id}', [AdminController::class, 'updateArmadaImage'])->name('armada.image.update');
    Route::delete('/armada/galeri/{id}', [AdminController::class, 'deleteArmadaImage'])->name('armada.image.delete');

    // Master Daftar Harga
    Route::get('/harga', [AdminController::class, 'harga'])->name('harga');
    Route::post('/harga', [AdminController::class, 'storeHarga'])->name('harga.store');
    Route::post('/harga/{id}', [AdminController::class, 'updateHarga'])->name('harga.update');
    Route::delete('/harga/{id}', [AdminController::class, 'deleteHarga'])->name('harga.delete');

    // Master Layanan
    Route::get('/layanan', [AdminController::class, 'layanan'])->name('layanan');
    Route::post('/layanan', [AdminController::class, 'storeLayanan'])->name('layanan.store');
    Route::put('/layanan/{id}', [AdminController::class, 'updateLayanan'])->name('layanan.update');
    Route::delete('/layanan/{id}', [AdminController::class, 'deleteLayanan'])->name('layanan.delete');

    // Master Durasi Sewa
    Route::get('/durasi', [AdminController::class, 'durasi'])->name('durasi');
    Route::post('/durasi', [AdminController::class, 'storeDurasi'])->name('durasi.store');
    Route::put('/durasi/{id}', [AdminController::class, 'updateDurasi'])->name('durasi.update');
    Route::delete('/durasi/{id}', [AdminController::class, 'deleteDurasi'])->name('durasi.delete');

    // Blokir Tanggal
    Route::get('/blokir-tanggal', [AdminController::class, 'blokirTanggal'])->name('blokir');
    Route::post('/blokir-tanggal', [AdminController::class, 'storeBlokirTanggal'])->name('blokir.store');
    Route::put('/blokir-tanggal/{id}', [AdminController::class, 'updateBlokirTanggal'])->name('blokir.update');
    Route::delete('/blokir-tanggal/{id}', [AdminController::class, 'deleteBlokirTanggal'])->name('blokir.delete');

    // Panduan Wisata & Testimoni
    Route::get('/konten', [AdminController::class, 'konten'])->name('konten');
    Route::post('/artikel', [AdminController::class, 'storeArticle'])->name('artikel.store');
    Route::put('/artikel/{id}', [AdminController::class, 'updateArticle'])->name('artikel.update');
    Route::delete('/artikel/{id}', [AdminController::class, 'deleteArticle'])->name('artikel.delete');
    Route::post('/testimoni', [AdminController::class, 'storeTestimonial'])->name('testimoni.store');
    Route::put('/testimoni/{id}', [AdminController::class, 'updateTestimonial'])->name('testimoni.update');
    Route::delete('/testimoni/{id}', [AdminController::class, 'deleteTestimonial'])->name('testimoni.delete');

    // Master FAQ & Syarat
    Route::get('/faq', [AdminController::class, 'faq'])->name('faq');
    Route::post('/faq', [AdminController::class, 'storeFaq'])->name('faq.store');
    Route::put('/faq/{id}', [AdminController::class, 'updateFaq'])->name('faq.update');
    Route::delete('/faq/{id}', [AdminController::class, 'deleteFaq'])->name('faq.delete');
    Route::post('/syarat', [AdminController::class, 'storeTerm'])->name('term.store');
    Route::put('/syarat/{id}', [AdminController::class, 'updateTerm'])->name('term.update');
    Route::delete('/syarat/{id}', [AdminController::class, 'deleteTerm'])->name('term.delete');

    // Master Kontak, Lokasi Jemput & Pesan Masuk
    Route::get('/kontak', [AdminController::class, 'kontak'])->name('kontak');
    Route::post('/kontak', [AdminController::class, 'updateKontak'])->name('kontak.update');
    Route::post('/lokasi', [AdminController::class, 'storeLocation'])->name('lokasi.store');
    Route::put('/lokasi/{id}', [AdminController::class, 'updateLocation'])->name('lokasi.update');
    Route::delete('/lokasi/{id}', [AdminController::class, 'deleteLocation'])->name('lokasi.delete');

    // Konten Beranda (Statistik & Keunggulan)
    Route::get('/beranda', [AdminController::class, 'beranda'])->name('beranda');
    Route::post('/statistik', [AdminController::class, 'storeStat'])->name('stat.store');
    Route::put('/statistik/{id}', [AdminController::class, 'updateStat'])->name('stat.update');
    Route::delete('/statistik/{id}', [AdminController::class, 'deleteStat'])->name('stat.delete');
    Route::post('/keunggulan', [AdminController::class, 'storeAdvantage'])->name('advantage.store');
    Route::put('/keunggulan/{id}', [AdminController::class, 'updateAdvantage'])->name('advantage.update');
    Route::delete('/keunggulan/{id}', [AdminController::class, 'deleteAdvantage'])->name('advantage.delete');

    // Log Aktivitas Admin
        Route::get('/log', [AdminController::class, 'logs'])->name('log');
    });
});
