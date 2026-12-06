<?php

namespace App\PanelAdmin\MenuData\Toko\ProdukResource\Pages;

use App\PanelAdmin\MenuData\Toko\ProdukResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduk extends EditRecord
{
    protected static string $resource = ProdukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
