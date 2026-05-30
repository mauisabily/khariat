<?php

namespace App\Filament\Adminmaui\Pages;

use App\Models\Member;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use BackedEnum;
use Illuminate\Support\Facades\Auth;

class MyProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $title = 'Profil Saya';

    protected string $view = 'filament-panels::pages.page';

    protected static ?string $navigationLabel = 'Profil Saya';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user';
    protected static ?int $navigationSort = 0;

    public ?array $data = [];

    public function mount(): void
    {
        $user = Auth::user();
        $member = Member::where('email', $user->email)->first();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
            'member_id' => $member?->member_id ?? '-',
            'ic_number' => $member?->ic_number ?? '-',
            'phone' => $member?->phone ?? '-',
            'address' => $member?->address ? $member->address . ', ' . $member->postcode . ' ' . $member->city . ', ' . $member->state : '-',
            'status' => $member?->status === 'active' ? 'Aktif' : ($member?->status ?? '-'),
            'registration_date' => $member?->registration_date?->format('d/m/Y') ?? '-',
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Section::make('Maklumat Akaun')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Emel')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->disabled(),
                    ])->columns(2),

                Section::make('Maklumat Ahli')
                    ->schema([
                        Placeholder::make('member_id')
                            ->label('No. Ahli'),
                        Placeholder::make('ic_number')
                            ->label('No. KP'),
                        Placeholder::make('phone')
                            ->label('No. Telefon'),
                        Placeholder::make('address')
                            ->label('Alamat'),
                        Placeholder::make('status')
                            ->label('Status'),
                        Placeholder::make('registration_date')
                            ->label('Tarikh Pendaftaran'),
                    ])->columns(2),
            ])
            ->statePath('data');
    }
}
