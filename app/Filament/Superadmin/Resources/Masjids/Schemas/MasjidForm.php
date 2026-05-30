<?php

namespace App\Filament\Superadmin\Resources\Masjids\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MasjidForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Masjid')
                    ->required()
                    ->maxLength(255),
                Textarea::make('address')
                    ->label('Alamat')
                    ->nullable(),
                TextInput::make('phone')
                    ->label('No. Telefon')
                    ->tel()
                    ->nullable(),
                TextInput::make('email')
                    ->label('Emel')
                    ->email()
                    ->nullable(),
                TextInput::make('city')
                    ->label('Bandar')
                    ->nullable(),
                TextInput::make('state')
                    ->label('Negeri')
                    ->nullable(),
                TextInput::make('postcode')
                    ->label('Poskod')
                    ->maxLength(5)
                    ->nullable(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
