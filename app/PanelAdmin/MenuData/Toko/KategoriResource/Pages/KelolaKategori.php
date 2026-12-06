<?php

namespace App\PanelAdmin\MenuData\Toko\KategoriResource\Pages;

use App\PanelAdmin\MenuData\Toko\KategoriResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class KelolaKategori extends ManageRecords
{
    protected static string $resource = KategoriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Kategori'),
        ];
    }
}
