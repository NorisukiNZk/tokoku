<?php

namespace App\PanelAdmin\MenuData\Pengaturan\AkunStafResource\Pages;

use App\PanelAdmin\MenuData\Pengaturan\AkunStafResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class KelolaAkunStaf extends ManageRecords
{
    protected static string $resource = AkunStafResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Akun Staf'),
        ];
    }
}
