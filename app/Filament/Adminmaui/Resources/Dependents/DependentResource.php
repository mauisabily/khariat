<?php

namespace App\Filament\Adminmaui\Resources\Dependents;

use App\Filament\Adminmaui\Resources\Dependents\Pages\CreateDependent;
use App\Filament\Adminmaui\Resources\Dependents\Pages\ListDependents;
use App\Filament\Adminmaui\Resources\Dependents\Schemas\DependentForm;
use App\Filament\Adminmaui\Resources\Dependents\Tables\DependentsTable;
use App\Models\Dependent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DependentResource extends Resource
{
    protected static ?string $model = Dependent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Tanggungan Saya';
    protected static ?string $modelLabel = 'Tanggungan';
    protected static ?string $pluralModelLabel = 'Tanggungan';
    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 2;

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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDependents::route('/'),
            'create' => CreateDependent::route('/create'),
        ];
    }
}
