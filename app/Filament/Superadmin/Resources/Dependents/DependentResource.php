<?php

namespace App\Filament\Superadmin\Resources\Dependents;

use App\Filament\Superadmin\Resources\Dependents\Pages\CreateDependent;
use App\Filament\Superadmin\Resources\Dependents\Pages\EditDependent;
use App\Filament\Superadmin\Resources\Dependents\Pages\ListDependents;
use App\Filament\Superadmin\Resources\Dependents\Schemas\DependentForm;
use App\Filament\Superadmin\Resources\Dependents\Tables\DependentsTable;
use App\Models\Dependent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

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
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
