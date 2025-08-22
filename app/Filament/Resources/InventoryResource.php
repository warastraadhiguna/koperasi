<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InventoryResource\Pages;
use App\Models\Inventory;
use App\Models\Product;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;
// ⬇️ JANGAN pakai `use Illuminate\Database\Eloquent\Builder;` mentah,
// alias-kan biar gak ketukar sama komponen Builder milik Filament:
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

class InventoryResource extends Resource
{
    protected static ?string $model = Inventory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Hidden::make('user_id')
                ->default(fn () => Auth::id())
                ->required(),

            Select::make('product_id')
                ->label('Produk')
                ->relationship(
                    name: 'product',
                    titleAttribute: 'name',
                    // ⬇️ pakai alias EloquentBuilder atau FQCN
                    modifyQueryUsing: fn (EloquentBuilder $query) =>
                        $query->select('id', 'name', 'code')->orderBy('name')
                )
                ->getOptionLabelFromRecordUsing(
                    fn (Product $record) => ($record->code ? "{$record->code} - " : '') . $record->name
                )
                ->searchable()
                ->getSearchResultsUsing(function (string $search): array {
                    return Product::query()
                        ->select('id', 'name', 'code')
                        ->where(function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                        })
                        ->orderBy('name')
                        ->limit(50)
                        ->get()
                        ->mapWithKeys(fn ($p) => [$p->id => ($p->code ? "{$p->code} - " : '') . $p->name])
                        ->toArray();
                })
                ->getOptionLabelUsing(function ($value) {
                    if (! $value) {
                        return null;
                    }
                    $p = Product::select('id', 'name', 'code')->find($value);
                    return $p ? (($p->code ? "{$p->code} - " : '') . $p->name) : null;
                })
                ->preload()
                ->required(),

            TextInput::make('quantity')
                ->label('Qty')
                ->numeric()
                ->minValue(1)
                ->default(1)
                ->required(),

            TextInput::make('purchase_price_view')
                ->label('Harga Beli')
                ->prefix('Rp')
                ->dehydrated(false)
                ->live(debounce: '600ms')
                ->afterStateHydrated(function (Set $set, ?Inventory $record) {
                    $raw = $record?->purchase_price;
                    $set('purchase_price_view', $raw !== null ? number_format((int)$raw, 0, ',', '.') : null);
                })
                ->afterStateUpdated(function ($state, Set $set) {
                    $digits = $state ? preg_replace('/\D+/', '', (string)$state) : '';
                    $set('purchase_price', $digits !== '' ? (int)$digits : null);
                    $formatted = $digits !== '' ? number_format((int)$digits, 0, ',', '.') : '';
                    if ($state !== $formatted) {
                        $set('purchase_price_view', $formatted);
                    }
                })
                ->extraAttributes(['inputmode' => 'numeric'])
                ->rules(['required']),

            Hidden::make('purchase_price')
                ->rules(['integer', 'min:0'])
                ->required(),

            Textarea::make('note')
                ->label('Catatan')
                ->rows(3)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            // ⬇️ gunakan closure block + alias EloquentBuilder
            ->modifyQueryUsing(function (EloquentBuilder $query) {
                $query->with(['product', 'user']);
            })
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('product.name')
                    ->label('Produk')
                    // tampilan: CODE - NAME (pakai record supaya bisa ambil code & name sekaligus)
                    ->getStateUsing(
                        fn ($record) =>
                        ($record->product?->code ? "{$record->product->code} - " : '') . ($record->product?->name ?? '')
                    )
                    // cari di name ATAU code
                    ->searchable(
                        query: function (EloquentBuilder $query, string $search) {
                            $query->whereHas('product', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('Qty')
                    ->alignRight()
                    ->sortable(),

                TextColumn::make('purchase_price')
                    ->label('Harga Beli')
                    ->formatStateUsing(
                        fn ($state) =>
                        $state !== null ? 'Rp ' . number_format((int)$state, 0, ',', '.') : '-'
                    )
                    ->alignRight()
                    ->sortable(),
                TextColumn::make('note')
                    ->label('Catatan')
                    ->wrap(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListInventories::route('/'),
            'create' => Pages\CreateInventory::route('/create'),
            'edit'   => Pages\EditInventory::route('/{record}/edit'),
        ];
    }
}