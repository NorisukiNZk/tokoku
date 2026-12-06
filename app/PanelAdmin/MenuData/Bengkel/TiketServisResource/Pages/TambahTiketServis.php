<?php

namespace App\PanelAdmin\MenuData\Bengkel\TiketServisResource\Pages;

use App\PanelAdmin\MenuData\Bengkel\TiketServisResource;
use App\Models\ServiceTicketLog;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class TambahTiketServis extends CreateRecord
{
    protected static string $resource = TiketServisResource::class;

    protected function afterCreate(): void
    {
        ServiceTicketLog::query()->create([
            'service_ticket_id' => $this->record->id,
            'user_id' => Auth::id(),
            'status' => $this->record->status,
            'note' => 'Tiket servis dibuat melalui meja operasional toko.',
            'is_public' => true,
        ]);
    }
}
