<?php

namespace App\Filament\Superadmin\Resources\MasjidSettings\Tables;

use App\Models\Masjid;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MasjidSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('masjid.name')
                    ->label('Masjid')
                    ->sortable()
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('bank_name')
                    ->label('Bank')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('bank_account_number')
                    ->label('No. Akaun')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('bank_account_name')
                    ->label('Nama Akaun')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_verified')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-clock'),
            ])
            ->filters([
                SelectFilter::make('is_verified')
                    ->label('Status Pengesahan')
                    ->options([
                        0 => 'Menunggu Pengesahan',
                        1 => 'Disahkan',
                    ])
                    ->default(0),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }
}
