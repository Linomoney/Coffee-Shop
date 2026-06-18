<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransaksiResource\Pages;
use App\Models\Transaksi;
use App\Models\Meja;
use App\Models\Produk;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextArea;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Transaksi';

    protected static ?string $modelLabel = 'Transaksi';

    protected static ?string $pluralModelLabel = 'Transaksi';

    protected static string | \UnitEnum | null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Transaksi')
                    ->description('Data transaksi pesanan')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->schema([
                        TextInput::make('nomor_transaksi')
                            ->label('Nomor Transaksi')
                            ->disabled()
                            ->dehydrated()
                            ->placeholder('Auto-generate'),

                        Select::make('pengguna_id')
                            ->label('Pelanggan')
                            ->relationship('pengguna', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->default(fn () => auth()->id()),

                        Select::make('meja_id')
                            ->label('Meja')
                            ->options(function () {
                                return Meja::all()->mapWithKeys(function ($meja) {
                                    $status = $meja->status_meja === 'kosong' ? '🟢' : '🔴';
                                    return [$meja->id => "{$status} Meja {$meja->nomor_meja} ({$meja->kapasitas} orang)"];
                                });
                            })
                            ->required()
                            ->searchable(),

                        Select::make('status_transaksi')
                            ->label('Status Transaksi')
                            ->options([
                                'pending' => '⏳ Pending',
                                'diproses' => '🔄 Diproses',
                                'selesai' => '✅ Selesai',
                                'dibatalkan' => '❌ Dibatalkan',
                            ])
                            ->default('pending')
                            ->required(),

                        TextInput::make('nomor_antrian')
                            ->label('Nomor Antrian')
                            ->disabled()
                            ->dehydrated()
                            ->placeholder('Auto-generate'),

                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2)
                            ->placeholder('Catatan tambahan...')
                            ->columnSpanFull(),
                    ])->columns(3),

                Section::make('Detail Pesanan')
                    ->description('Item-item yang dipesan')
                    ->icon('heroicon-o-shopping-cart')
                    ->schema([
                        Repeater::make('detailTransaksi')
                            ->label('')
                            ->relationship()
                            ->schema([
                                Select::make('produk_id')
                                    ->label('Produk')
                                    ->options(
                                        Produk::where('tersedia', true)->pluck('nama_produk', 'id')
                                    )
                                    ->required()
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                                        if ($state) {
                                            $produk = Produk::find($state);
                                            if ($produk) {
                                                $set('harga_satuan', $produk->harga);
                                                $set('subtotal', $produk->harga * 1);
                                            }
                                        }
                                    })
                                    ->columnSpan(3),

                                TextInput::make('jumlah')
                                    ->label('Jumlah')
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, Forms\Get $get, Forms\Set $set) {
                                        $harga = $get('harga_satuan') ?? 0;
                                        $set('subtotal', $harga * ($state ?? 1));
                                    })
                                    ->columnSpan(1),

                                TextInput::make('harga_satuan')
                                    ->label('Harga Satuan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(2),

                                TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(2),

                                TextInput::make('catatan_item')
                                    ->label('Catatan')
                                    ->placeholder('Misal: tanpa gula')
                                    ->columnSpan(4),
                            ])
                            ->columns(12)
                            ->addActionLabel('+ Tambah Item')
                            ->reorderable(false)
                            ->defaultItems(1),
                    ]),

                Section::make('Total')
                    ->schema([
                        TextInput::make('total_harga')
                            ->label('Total Harga')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled()
                            ->dehydrated()
                            ->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_transaksi')
                    ->label('No. Transaksi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),

                Tables\Columns\TextColumn::make('nomor_antrian')
                    ->label('Antrian')
                    ->badge()
                    ->color('warning')
                    ->size('lg')
                    ->formatStateUsing(fn ($state) => "#{$state}"),

                Tables\Columns\TextColumn::make('pengguna.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->icon('heroicon-o-user'),

                Tables\Columns\TextColumn::make('meja.nomor_meja')
                    ->label('Meja')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state) => "Meja {$state}"),

                Tables\Columns\TextColumn::make('status_transaksi')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'pending'    => 'warning',
                        'diproses'   => 'info',
                        'selesai'    => 'success',
                        'dibatalkan' => 'danger',
                        default      => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'pending'    => '⏳ Pending',
                        'diproses'   => '🔄 Diproses',
                        'selesai'    => '✅ Selesai',
                        'dibatalkan' => '❌ Dibatalkan',
                        default      => $state,
                    }),

                Tables\Columns\TextColumn::make('total_harga')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_transaksi')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ]),

                Tables\Filters\Filter::make('hari_ini')
                    ->label('Hari Ini')
                    ->query(fn ($query) => $query->whereDate('created_at', today()))
                    ->default(),
            ])
            ->actions([
                \Filament\Actions\ActionGroup::make([
                    \Filament\Actions\ViewAction::make(),
                    \Filament\Actions\EditAction::make(),

                    \Filament\Actions\Action::make('proses')
                        ->label('Proses Pesanan')
                        ->icon('heroicon-o-play')
                        ->color('info')
                        ->requiresConfirmation()
                        ->visible(fn (Transaksi $record) => $record->status_transaksi === 'pending')
                        ->action(function (Transaksi $record) {
                            $record->update(['status_transaksi' => 'diproses']);
                            Notification::make()
                                ->title('Pesanan sedang diproses!')
                                ->success()
                                ->send();
                        }),

                    \Filament\Actions\Action::make('selesai')
                        ->label('Selesaikan')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->visible(fn (Transaksi $record) => $record->status_transaksi === 'diproses')
                        ->action(function (Transaksi $record) {
                            $record->update(['status_transaksi' => 'selesai']);
                            Notification::make()
                                ->title('Pesanan selesai!')
                                ->success()
                                ->send();
                        }),

                    \Filament\Actions\Action::make('batalkan')
                        ->label('Batalkan')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (Transaksi $record) => in_array($record->status_transaksi, ['pending', 'diproses']))
                        ->action(function (Transaksi $record) {
                            $record->update(['status_transaksi' => 'dibatalkan']);
                            Notification::make()
                                ->title('Pesanan dibatalkan.')
                                ->warning()
                                ->send();
                        }),
                ]),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('10s');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransaksi::route('/'),
            'create' => Pages\CreateTransaksi::route('/create'),
            'edit' => Pages\EditTransaksi::route('/{record}/edit'),
        ];
    }
}
