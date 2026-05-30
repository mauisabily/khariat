<?php

namespace App\Filament\Superadmin\Resources\MasjidSettings\Pages;

use App\Filament\Superadmin\Resources\MasjidSettings\MasjidSettingResource;
use Filament\Resources\Pages\EditRecord;

class EditMasjidSetting extends EditRecord
{
    protected static string $resource = MasjidSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
