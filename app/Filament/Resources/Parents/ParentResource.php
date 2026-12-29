<?php

namespace App\Filament\Resources\Parents;

use App\Filament\Resources\Parents\Pages\EditParent;
use App\Filament\Resources\Parents\Pages\ListParents;
use App\Filament\Resources\Parents\Schemas\ParentForm;
use App\Filament\Resources\Parents\Tables\ParentsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ParentResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|\UnitEnum|null $navigationGroup = 'Users';

    protected static ?string $navigationLabel = 'Parents';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return ParentsTable::configure($table);
    }

    public static function form(Schema $schema): Schema
    {
        return ParentForm::configure($schema);
    }

    /** @return Builder<User> */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('roles', fn (Builder $query): Builder => $query
                ->where('name', 'parent')
                ->where('guard_name', 'web'))
            ->withCount('children');
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('manage users') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return $record instanceof User
            && $record->isParent()
            && (auth()->user()?->isAdmin() ?? false);
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParents::route('/'),
            'edit' => EditParent::route('/{record}/edit'),
        ];
    }
}
