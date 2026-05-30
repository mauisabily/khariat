<?php

namespace App\Filament\Superadmin\Resources\MasjidSettings\Schemas;

use App\Models\Masjid;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MasjidSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Maklumat Masjid')
                    ->icon('heroicon-o-building-library')
                    ->schema([
                        TextInput::make('masjid_id')
                            ->label('ID Masjid')
                            ->disabled()
                            ->dehydrated(false)
                            ->formatStateUsing(fn ($state) => Masjid::find($state)?->name ?? $state),
                    ]),

                Section::make('Kod QR Pembayaran')
                    ->icon('heroicon-o-qr-code')
                    ->schema([
                        \Filament\Forms\Components\Placeholder::make('qr_display')
                            ->label('QR Code Semasa')
                            ->content(function (Get $get) {
                                $path = $get('qr_code_path');
                                if (!$path) {
                                    return 'Tiada QR Code dimuat naik';
                                }
                                return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                            })
                            ->visible(fn (Get $get) => !empty($get('qr_code_path'))),

                        \Filament\Forms\Components\Placeholder::make('qr_preview')
                            ->label('QR Code')
                            ->content(function (Get $get) {
                                $path = $get('qr_code_path');
                                if (!$path) {
                                    return 'Tiada QR Code dimuat naik';
                                }
                                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                                return new \Illuminate\Support\HtmlString(
                                    '<div style="text-align:center;padding:1rem;background:#f9fafb;border-radius:12px;">' .
                                    '<img src="' . $url . '" style="max-width:250px;max-height:250px;border-radius:8px;border:2px solid #e5e7eb;" alt="QR Code" />' .
                                    '</div>'
                                );
                            })
                            ->visible(fn (Get $get) => !empty($get('qr_code_path'))),

                        \Filament\Forms\Components\Placeholder::make('no_qr')
                            ->content('Tiada QR Code dimuat naik oleh admin')
                            ->visible(fn (Get $get) => empty($get('qr_code_path'))),
                    ]),

                Section::make('Maklumat Bank')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        TextInput::make('bank_name')
                            ->label('Nama Bank')
                            ->disabled()
                            ->placeholder('-'),

                        TextInput::make('bank_account_number')
                            ->label('Nombor Akaun')
                            ->disabled()
                            ->placeholder('-'),

                        TextInput::make('bank_account_name')
                            ->label('Nama Akaun')
                            ->disabled()
                            ->placeholder('-'),

                        \Filament\Forms\Components\Placeholder::make('bank_header_display')
                            ->label('Gambar Header Bank')
                            ->content(function (Get $get) {
                                $path = $get('bank_header_path');
                                if (!$path) {
                                    return 'Tiada gambar header bank dimuat naik';
                                }
                                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                                return new \Illuminate\Support\HtmlString(
                                    '<div style="text-align:center;padding:1rem;background:#f9fafb;border-radius:12px;">' .
                                    '<img src="' . $url . '" style="max-width:100%;max-height:300px;border-radius:8px;border:2px solid #e5e7eb;" alt="Bank Header" />' .
                                    '</div>'
                                );
                            })
                            ->visible(fn (Get $get) => !empty($get('bank_header_path'))),

                        \Filament\Forms\Components\Placeholder::make('no_bank_header')
                            ->content('Tiada gambar header bank dimuat naik oleh admin')
                            ->visible(fn (Get $get) => empty($get('bank_header_path'))),
                    ]),

                Section::make('Pengesahan')
                    ->icon('heroicon-o-check-badge')
                    ->schema([
                        Toggle::make('is_verified')
                            ->label('Disahkan')
                            ->helperText('Aktifkan untuk mengesahkan akaun admin ini')
                            ->default(false),

                        Textarea::make('rejection_reason')
                            ->label('Sebab Penolakan')
                            ->nullable()
                            ->rows(3)
                            ->placeholder('Masukkan sebab penolakan jika tidak disahkan')
                            ->visible(fn (Get $get) => !$get('is_verified')),
                    ]),
            ]);
    }
}
