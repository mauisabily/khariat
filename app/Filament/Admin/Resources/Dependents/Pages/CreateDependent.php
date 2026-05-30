<?php

namespace App\Filament\Admin\Resources\Dependents\Pages;

use App\Filament\Admin\Resources\Dependents\DependentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDependent extends CreateRecord
{
    protected static string $resource = DependentResource::class;
}
