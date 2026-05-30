<?php

namespace App\Filament\Superadmin\Resources\Members\Pages;

use App\Filament\Superadmin\Resources\Members\MemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;
}
