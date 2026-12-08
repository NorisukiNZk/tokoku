<?php

namespace App\Providers;

use App\WebPublik\DetailProdukPage;
use App\WebPublik\KatalogTokoPage;
use App\WebPublik\LayananServisPage;
use App\WebPublik\RakitPcPage;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Align Livewire component discovery with App\WebPublik so POST /livewire/update resolves snapshots without 419.
        config()->set('livewire.class_namespace', 'App\\WebPublik');

        Livewire::component('web-publik.katalog-toko', KatalogTokoPage::class);
        Livewire::component('web-publik.detail-produk', DetailProdukPage::class);
        Livewire::component('web-publik.rakit-pc', RakitPcPage::class);
        Livewire::component('web-publik.layanan-servis', LayananServisPage::class);
    }
}
