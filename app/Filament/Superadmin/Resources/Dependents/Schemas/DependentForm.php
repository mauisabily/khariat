<?php

namespace App\Filament\Superadmin\Resources\Dependents\Schemas;

use App\Models\Member;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DependentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('member_id')
                    ->label('Ahli')
                    ->relationship('member', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('ic_number')
                    ->label('No. KP')
                    ->required()
                    ->maxLength(12),
                Select::make('relationship')
                    ->label('Hubungan')
                    ->options([
                        'spouse' => 'Pasangan',
                        'child' => 'Anak',
                        'parent' => 'Ibu/Bapa',
                        'sibling' => 'Adik-beradik',
                    ])
                    ->required(),
                TextInput::make('phone')
                    ->label('No. Telefon')
                    ->tel()
                    ->maxLength(15)
                    ->nullable(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'deceased' => 'Meninggal',
                    ])
                    ->default('active')
                    ->required(),
                DatePicker::make('date_of_birth')
                    ->label('Tarikh Lahir')
                    ->nullable(),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->nullable(),
            ]);
    }
}
