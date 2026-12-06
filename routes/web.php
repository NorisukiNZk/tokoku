<?php

use App\CetakPrint\StikerTermalController;
use App\WebPublik\KatalogTokoPage;
use App\WebPublik\RakitPcPage;
use App\WebPublik\DetailProdukPage;
use App\WebPublik\LayananServisPage;
use Illuminate\Support\Facades\Route;

Route::get('/', KatalogTokoPage::class)->name('home');
Route::get('/barang/{slug}', DetailProdukPage::class)->name('product.show');
Route::get('/rakit-pc', RakitPcPage::class)->name('pc-builder');
Route::get('/servis', LayananServisPage::class)->name('service.index');

Route::middleware('auth')->group(function () {
    Route::get('/staf/tiket/{ticket}/stiker-label', [StikerTermalController::class, 'show'])
        ->name('staff.service-sticker');
});
