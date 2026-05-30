<?php

namespace App\Filament\Superadmin\Resources\MasjidSettings\Pages;

use App\Filament\Superadmin\Resources\MasjidSettings\MasjidSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMasjidSettings extends ListRecords
{
    protected static string $resource = MasjidSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
