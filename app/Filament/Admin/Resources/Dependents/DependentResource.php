<?php

namespace App\Filament\Admin\Resources\Dependents;

use App\Filament\Admin\Resources\Dependents\Pages\CreateDependent;
use App\Filament\Admin\Resources\Dependents\Pages\EditDependent;
use App\Filament\Admin\Resources\Dependents\Pages\ListDependents;
use App\Filament\Admin\Resources\Dependents\Schemas\DependentForm;
use App\Filament\Admin\Resources\Dependents\Tables\DependentsTable;
use App\Models\Dependent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class DependentResource extends Resource
{
    protected static ?string $model = Dependent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return DependentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DependentsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('member', fn ($query) => $query->where('masjid_id', Auth::user()->masjid_id));
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDependents::route('/'),
            'create' => CreateDependent::route('/create'),
            'edit' => EditDependent::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->whereHas('member', fn ($query) => $query->where('masjid_id', Auth::user()->masjid_id))
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
