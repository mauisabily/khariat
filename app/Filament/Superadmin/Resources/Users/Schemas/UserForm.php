<?php

namespace App\Filament\Superadmin\Resources\Users\Schemas;

use App\Models\Masjid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Emel')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label('Kata Laluan')
                    ->password()
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->maxLength(255),
                Select::make('role')
                    ->label('Peranan')
                    ->options([
                        'superadmin' => 'Superadmin',
                        'admin' => 'Admin Masjid',
                    ])
                    ->default('admin')
                    ->required()
                    ->live(),
                Select::make('masjid_id')
                    ->label('Masjid')
                    ->relationship('masjid', 'name')
                    ->searchable()
                    ->preload()
                    ->required(fn (callable $get): bool => $get('role') === 'admin')
                    ->visible(fn (callable $get): bool => $get('role') === 'admin'),
            ]);
    }
}
