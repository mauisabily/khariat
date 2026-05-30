<?php

namespace App\Filament\Adminmaui\Resources\Members;

use App\Filament\Adminmaui\Resources\Members\Pages\ListMembers;
use App\Filament\Adminmaui\Resources\Members\Tables\MembersTable;
use App\Models\Member;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Data Ahli';
    protected static ?string $modelLabel = 'Ahli';
    protected static ?string $pluralModelLabel = 'Ahli';
    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return MembersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembers::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
