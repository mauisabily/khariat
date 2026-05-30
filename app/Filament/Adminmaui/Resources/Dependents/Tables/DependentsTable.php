<?php

namespace App\Filament\Adminmaui\Resources\Dependents\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DependentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('ic_number')
                    ->label('No. KP')
                    ->searchable(),
                TextColumn::make('relationship')
                    ->label('Hubungan')
                    ->badge()
                    ->colors([
                        'primary' => 'spouse',
                        'success' => 'child',
                        'warning' => 'parent',
                        'info' => 'sibling',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'spouse' => 'Pasangan',
                        'child' => 'Anak',
                        'parent' => 'Ibu/Bapa',
                        'sibling' => 'Adik-beradik',
                    }),
                TextColumn::make('phone')
                    ->label('No. Telefon')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'success' => 'active',
                        'danger' => 'deceased',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Aktif',
                        'deceased' => 'Meninggal',
                    }),
                TextColumn::make('approval_status')
                    ->label('Kelulusan')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu',
                        'approved' => 'Diluluskan',
                        'rejected' => 'Ditolak',
                    }),
                TextColumn::make('date_of_birth')
                    ->label('Tarikh Lahir')
                    ->date()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
