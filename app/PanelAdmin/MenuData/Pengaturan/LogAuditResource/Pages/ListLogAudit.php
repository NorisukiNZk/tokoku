<?php

namespace App\PanelAdmin\MenuData\Pengaturan\LogAuditResource\Pages;

use App\PanelAdmin\MenuData\Pengaturan\LogAuditResource;
use Filament\Resources\Pages\ListRecords;

class ListLogAudit extends ListRecords
{
    protected static string $resource = LogAuditResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
