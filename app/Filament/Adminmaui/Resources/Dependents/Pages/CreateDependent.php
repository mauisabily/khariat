<?php

namespace App\Filament\Adminmaui\Resources\Dependents\Pages;

use App\Filament\Adminmaui\Resources\Dependents\DependentResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateDependent extends CreateRecord
{
    protected static string $resource = DependentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();
        $member = \App\Models\Member::where('email', $user->email)->first();

        $data['member_id'] = $member->id;
        $data['approval_status'] = 'pending';

        return $data;
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('Tanggungan berjaya ditambah')
            ->body('Permohonan anda akan disahkan oleh admin.')
            ->success()
            ->send();
    }
}
