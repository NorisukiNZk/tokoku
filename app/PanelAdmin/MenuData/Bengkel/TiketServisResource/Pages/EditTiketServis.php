<?php

namespace App\PanelAdmin\MenuData\Bengkel\TiketServisResource\Pages;

use App\PanelAdmin\MenuData\Bengkel\TiketServisResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTiketServis extends EditRecord
{
    protected static string $resource = TiketServisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('preview_tracking')
                ->label('Lihat Halaman Lacak Pelanggan')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn () => url('/servis?tiket=' . $this->record->ticket_number . '&pin=' . $this->record->phoneLastFour()), shouldOpenInNewTab: true),
            Actions\DeleteAction::make(),
        ];
    }
}
