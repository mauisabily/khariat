<?php

namespace App\Filament\Superadmin\Resources\Members\Schemas;

use App\Models\Masjid;
use App\Models\Member;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('masjid_id')
                    ->label('Masjid')
                    ->relationship('masjid', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('member_id')
                    ->label('No. Ahli')
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated()
                    ->default(function (): string {
                        $year = date('Y');
                        $lastMember = Member::where('member_id', 'like', "KRT-{$year}-%")
                            ->orderBy('member_id', 'desc')
                            ->first();
                        $nextNumber = $lastMember ? (int)substr($lastMember->member_id, -5) + 1 : 1;
                        return "KRT-{$year}-" . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
                    }),
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('ic_number')
                    ->label('No. KP')
                    ->required()
                    ->maxLength(12)
                    ->unique(ignoreRecord: true),
                TextInput::make('email')
                    ->label('Emel')
                    ->email()
                    ->nullable()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('phone')
                    ->label('No. Telefon')
                    ->tel()
                    ->required()
                    ->maxLength(15),
                Textarea::make('address')
                    ->label('Alamat')
                    ->nullable(),
                TextInput::make('postcode')
                    ->label('Poskod')
                    ->maxLength(5)
                    ->nullable(),
                TextInput::make('city')
                    ->label('Bandar')
                    ->nullable(),
                TextInput::make('state')
                    ->label('Negeri')
                    ->nullable(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                        'deceased' => 'Meninggal',
                        'suspended' => 'Digantung',
                    ])
                    ->default('active')
                    ->required(),
                DatePicker::make('registration_date')
                    ->label('Tarikh Pendaftaran')
                    ->default(now())
                    ->required(),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->nullable(),
            ]);
    }
}
