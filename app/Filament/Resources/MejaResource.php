<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MejaResource\Pages;
use App\Models\Meja;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextArea;

class MejaResource extends Resource
{
    protected static ?string $model = Meja::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationLabel = 'Meja';

    protected static ?string $modelLabel = 'Meja';

    protected static ?string $pluralModelLabel = 'Meja';

    protected static string | \UnitEnum | null $navigationGroup = 'Manajemen Cafe';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Meja')
                    ->description('Atur data meja cafe')
                    ->icon('heroicon-o-squares-2x2')
                    ->schema([
                        TextInput::make('nomor_meja')
                            ->label('Nomor Meja')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(10)
                            ->placeholder('Contoh: M01'),

                        Select::make('status_meja')
                            ->label('Status Meja')
                            ->options([
                                'kosong' => '🟢 Kosong',
                                'terisi' => '🔴 Terisi',
                            ])
                            ->default('kosong')
                            ->required(),

                        TextInput::make('kapasitas')
                            ->label('Kapasitas (Orang)')
                            ->numeric()
                            ->default(4)
                            ->minValue(1)
                            ->maxValue(20)
                            ->required(),
                    ])->columns(3),

                Section::make('Posisi di Denah')
                    ->description('Atur posisi meja di denah cafe')
                    ->icon('heroicon-o-map')
                    ->schema([
                        TextInput::make('posisi_x')
                            ->label('Posisi X (Kolom)')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(10)
                            ->required(),

                        TextInput::make('posisi_y')
                            ->label('Posisi Y (Baris)')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(10)
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_meja')
                    ->label('Nomor Meja')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->icon('heroicon-o-squares-2x2'),

                Tables\Columns\TextColumn::make('status_meja')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'kosong' => 'success',
                        'terisi' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'kosong' => '🟢 Kosong',
                        'terisi' => '🔴 Terisi',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('kapasitas')
                    ->label('Kapasitas')
                    ->suffix(' orang')
                    ->sortable(),

                Tables\Columns\TextColumn::make('posisi_x')
                    ->label('Posisi X')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('posisi_y')
                    ->label('Posisi Y')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_meja')
                    ->label('Status')
                    ->options([
                        'kosong' => 'Kosong',
                        'terisi' => 'Terisi',
                    ]),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('nomor_meja');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMeja::route('/'),
            'create' => Pages\CreateMeja::route('/create'),
            'edit' => Pages\EditMeja::route('/{record}/edit'),
        ];
    }
}
