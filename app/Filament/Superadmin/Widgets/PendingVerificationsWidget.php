<?php

namespace App\Filament\Superadmin\Widgets;

use App\Models\MasjidSetting;
use Filament\Widgets\Widget;

class PendingVerificationsWidget extends Widget
{
    protected static ?string $heading = 'Pengesahan Tertunggak';

    public static function getFilamentView(): ?string
    {
        return view('filament.superadmin.widgets.pending-verifications')->name();
    }

    public function getStats(): array
    {
        $pendingCount = MasjidSetting::where('is_verified', false)
            ->where('qr_code_path', '!=', null)
            ->count();

        $verifiedCount = MasjidSetting::where('is_verified', true)
            ->count();

        $totalCount = MasjidSetting::count();

        return [
            [
                'label' => 'Menunggu Pengesahan',
                'value' => $pendingCount,
                'description' => 'Admin menunggu pengesahan',
                'color' => 'warning',
                'icon' => 'heroicon-o-clock',
            ],
            [
                'label' => 'Disahkan',
                'value' => $verifiedCount,
                'description' => 'Akaun telah disahkan',
                'color' => 'success',
                'icon' => 'heroicon-o-check-badge',
            ],
            [
                'label' => 'Jumlah Akaun',
                'value' => $totalCount,
                'description' => 'Jumlah keseluruhan',
                'color' => 'primary',
                'icon' => 'heroicon-o-building-library',
            ],
        ];
    }
}
