<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaticPageController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::prefix('yasal')->group(function () {
    Route::get('/mesafeli-satis-sozlesmesi', [StaticPageController::class, 'mesafeliSatisSozlesmesi'])
        ->name('legal.mesafeli-satis');
    
    // YENİ EKLENEN ÜYELİK SÖZLEŞMESİ ROTASI
    Route::get('/uyelik-sozlesmesi', [StaticPageController::class, 'uyelikSozlesmesi'])
        ->name('legal.uyelik-sozlesmesi');

    Route::get('/gizlilik-politikasi', [StaticPageController::class, 'gizlilikPolitikasi'])
        ->name('legal.gizlilik');
    
    Route::get('/kullanim-kosullari', [StaticPageController::class, 'kullanimKosullari'])
        ->name('legal.kullanim');
    
    Route::get('/kvkk', [StaticPageController::class, 'kvkk'])
        ->name('legal.kvkk');
    
    Route::get('/cerez-politikasi', [StaticPageController::class, 'cerezPolitikasi'])
        ->name('legal.cerez');
});
Route::get('/kaynaklar', [StaticPageController::class, 'kaynaklar'])
    ->name('kaynaklar');
// Ayrıca StaticPageController içindeki diğer metotlar (kurslar, sss, basvuru) için de uygun rotaları eklemeniz faydalı olacaktır:
Route::get('/hakkimizda', [StaticPageController::class, 'about'])->name('about');
Route::get('/iletisim', [StaticPageController::class, 'contact'])->name('contact');
Route::post('/iletisim', [StaticPageController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/sss', [StaticPageController::class, 'sss'])->name('sss');
Route::get('/kurslar', [StaticPageController::class, 'kurslar'])->name('courses');
Route::get('/basvuru', [StaticPageController::class, 'basvuru'])->name('apply');
Route::post('/basvuru', [StaticPageController::class, 'basvuruSubmit'])->name('apply.submit');