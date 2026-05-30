<?php

namespace App\Filament\Superadmin\Resources\Dependents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class DependentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.name')
                    ->label('Ahli')
                    ->sortable()
                    ->searchable(),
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
                TextColumn::make('date_of_birth')
                    ->label('Tarikh Lahir')
                    ->date()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('relationship')
                    ->label('Hubungan')
                    ->options([
                        'spouse' => 'Pasangan',
                        'child' => 'Anak',
                        'parent' => 'Ibu/Bapa',
                        'sibling' => 'Adik-beradik',
                    ]),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'deceased' => 'Meninggal',
                    ]),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
