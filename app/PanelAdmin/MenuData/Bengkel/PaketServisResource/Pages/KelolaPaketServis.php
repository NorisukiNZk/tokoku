<?php

namespace App\PanelAdmin\MenuData\Bengkel\PaketServisResource\Pages;

use App\PanelAdmin\MenuData\Bengkel\PaketServisResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class KelolaPaketServis extends ManageRecords
{
    protected static string $resource = PaketServisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Paket Servis'),
        ];
    }
}
