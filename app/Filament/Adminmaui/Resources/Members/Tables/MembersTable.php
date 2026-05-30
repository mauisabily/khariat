<?php

namespace App\Filament\Adminmaui\Resources\Members\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(fn (Builder $query) => $query->where('email', auth()->user()->email))
            ->columns([
                TextColumn::make('member_id')
                    ->label('No. Ahli')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('ic_number')
                    ->label('No. KP')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('No. Telefon'),
                TextColumn::make('city')
                    ->label('Bandar'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'success' => 'active',
                        'danger' => 'deceased',
                        'warning' => 'inactive',
                        'gray' => 'suspended',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                        'deceased' => 'Meninggal',
                        'suspended' => 'Digantung',
                    }),
                TextColumn::make('registration_date')
                    ->label('Tarikh Daftar')
                    ->date('d/m/Y'),
            ])
            ->poll('60s');
    }
}
