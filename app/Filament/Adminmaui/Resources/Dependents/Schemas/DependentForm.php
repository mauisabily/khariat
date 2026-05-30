<?php

namespace App\Filament\Adminmaui\Resources\Dependents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class DependentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                DatePicker::make('date_of_birth')
                    ->label('Tarikh Lahir')
                    ->nullable(),
                Textarea::make('notes')
                    ->label('Nota')
                    ->nullable()
                    ->rows(3),
            ]);
    }
}
