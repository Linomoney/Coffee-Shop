<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Resources\Resource;
use Filament\Resources\Form;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MultiSelect;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use App\Filament\Resources\UserResource\Pages;
use Spatie\Permission\Models\Role;
use BackedEnum, UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Pengguna';
    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('ViewAny:User') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->email()
                ->required()
                ->unique(table: User::class, column: 'email', ignoreRecord: true),

            TextInput::make('password')
                ->password()
                ->required(fn ($record) => $record === null) // required on create only
                ->dehydrateStateUsing(fn ($state) => $state) // keep raw, model will hash via cast
                ->confirmed()
                ->maxLength(255),

            MultiSelect::make('roles')
                ->relationship('roles', 'name')
                ->options(Role::pluck('name', 'id'))
                ->placeholder('Select roles')
                ->preload(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')
                ->searchable()
                ->sortable(),

            TextColumn::make('email')
                ->searchable()
                ->sortable(),

            BadgeColumn::make('roles.name')
                ->label('Roles')
                ->separator(', '),

            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ])->filters([])
          ->actions([
            \Filament\Actions\EditAction::make(),
            \Filament\Actions\DeleteAction::make(),
          ])
          ->bulkActions([
            \Filament\Actions\DeleteBulkAction::make(),
          ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
?>
