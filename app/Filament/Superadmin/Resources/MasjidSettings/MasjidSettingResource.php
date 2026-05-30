<?php

namespace App\Filament\Superadmin\Resources\MasjidSettings;

use App\Filament\Superadmin\Resources\MasjidSettings\Pages\EditMasjidSetting;
use App\Filament\Superadmin\Resources\MasjidSettings\Pages\ListMasjidSettings;
use App\Filament\Superadmin\Resources\MasjidSettings\Schemas\MasjidSettingForm;
use App\Filament\Superadmin\Resources\MasjidSettings\Tables\MasjidSettingsTable;
use App\Models\MasjidSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MasjidSettingResource extends Resource
{
    protected static ?string $model = MasjidSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel = 'Pengesahan QR & Bank';

    protected static ?string $modelLabel = 'Pengesahan Akaun Admin';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return MasjidSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MasjidSettingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMasjidSettings::route('/'),
            'edit' => EditMasjidSetting::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
