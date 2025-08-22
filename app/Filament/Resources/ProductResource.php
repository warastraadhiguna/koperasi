<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Unit;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('user_id')
                    ->default(Auth::id())
                    ->required(),

                Select::make('category_id')
                    ->label('Kategori')
                    ->dehydrated(false) // tidak disimpan ke DB
                    ->options(fn () => Category::orderBy('name')->pluck('name', 'id')->toArray())
                    ->live()
                    ->afterStateHydrated(function (Set $set, $record) {
                        // saat Edit, set kategori berdasarkan subkategori yang tersimpan
                        if ($record?->subcategory?->category_id) {
                            $set('category_id', $record->subcategory->category_id);
                        }
                    })
                    ->afterStateUpdated(fn (Set $set) => $set('subcategory_id', null))
                    ->required(),

                Select::make('subcategory_id')
                    ->label('Subkategori')
                    ->options(function (Get $get): array {
                        $categoryId = $get('category_id');
                        if (! $categoryId) {
                            return [];
                        }
                        return Subcategory::query()
                            ->where('category_id', $categoryId)
                            // ->where('user_id', auth()->id()) // kalau ada scoping per user
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->toArray();
                    })
                    ->disabled(fn (Get $get) => blank($get('category_id')))
                    ->preload()
                    ->searchable()
                    ->required(),

                TextInput::make('code')->label('Kode')->required()->unique(ignoreRecord: true),
                TextInput::make('name')->label('Nama')->required(),

                Select::make('brand_id')
                    ->label('Merek')
                    ->relationship('brand', 'name')
                    ->options(fn () => Brand::pluck('name', 'id'))
                    ->searchable()
                    ->required(),

                Select::make('unit_id')
                    ->label('Satuan')
                    ->relationship('unit', 'name')
                    ->options(fn () => Unit::pluck('name', 'id'))
                    ->searchable()
                    ->required(),

                Textarea::make('description')->label('Deskripsi')->required(),

                TextInput::make('original_price_view')
                    ->label('Harga Promo (tulis 0 => tidak dicantumkan)')
                    ->prefix('Rp')
                    ->dehydrated(false)                // view only, tidak disimpan
                    ->live(debounce: '600ms')          // ⬅️ format setelah berhenti 600ms
                    ->afterStateHydrated(function (Set $set, $record) {
                        $raw = $record?->original_price;
                        $set('original_price_view', $raw !== null ? number_format((int) $raw, 0, ',', '.') : null);
                    })
                    ->afterStateUpdated(function ($state, Set $set) {
                        // ambil hanya digit
                        $digits = $state ? preg_replace('/\D+/', '', (string) $state) : '';
                        // simpan ke hidden (DB)
                        $set('original_price', $digits !== '' ? (int) $digits : null);
                        // tampilkan kembali dengan ribuan (setelah debounce)
                        $formatted = $digits !== '' ? number_format((int) $digits, 0, ',', '.') : '';
                        if ($state !== $formatted) {
                            $set('original_price_view', $formatted);
                        }
                    })
                    ->extraAttributes(['inputmode' => 'numeric']) // keypad angka di mobile
                    ->rules(['required']), // validasi tampilannya saja (wajib diisi)

                // ⬇️ yang DISIMPAN ke DB (angka polos)
                Hidden::make('original_price')
                    ->rules(['integer','min:0'])
                    ->required(),

                TextInput::make('sale_price_view')
                    ->label('Harga Jual')
                    ->prefix('Rp')
                    ->dehydrated(false)                // view only, tidak disimpan
                    ->live(debounce: '600ms')          // ⬅️ format setelah berhenti 600ms
                    ->afterStateHydrated(function (Set $set, $record) {
                        $raw = $record?->sale_price;
                        $set('sale_price_view', $raw !== null ? number_format((int) $raw, 0, ',', '.') : null);
                    })
                    ->afterStateUpdated(function ($state, Set $set) {
                        // ambil hanya digit
                        $digits = $state ? preg_replace('/\D+/', '', (string) $state) : '';
                        // simpan ke hidden (DB)
                        $set('sale_price', $digits !== '' ? (int) $digits : null);
                        // tampilkan kembali dengan ribuan (setelah debounce)
                        $formatted = $digits !== '' ? number_format((int) $digits, 0, ',', '.') : '';
                        if ($state !== $formatted) {
                            $set('sale_price_view', $formatted);
                        }
                    })
                    ->extraAttributes(['inputmode' => 'numeric']) // keypad angka di mobile
                    ->rules(['required']), // validasi tampilannya saja (wajib diisi)

                // ⬇️ yang DISIMPAN ke DB (angka polos)
                Hidden::make('sale_price')
                    ->rules(['integer','min:0'])
                    ->required(),

                TextInput::make('discounted_sale_price1_view')
                    ->label('Harga Diskon 1')
                    ->prefix('Rp')
                    ->dehydrated(false)                // view only, tidak disimpan
                    ->live(debounce: '600ms')          // ⬅️ format setelah berhenti 600ms
                    ->afterStateHydrated(function (Set $set, $record) {
                        $raw = $record?->discounted_sale_price1;
                        $set('discounted_sale_price1_view', $raw !== null ? number_format((int) $raw, 0, ',', '.') : null);
                    })
                    ->afterStateUpdated(function ($state, Set $set) {
                        // ambil hanya digit
                        $digits = $state ? preg_replace('/\D+/', '', (string) $state) : '';
                        // simpan ke hidden (DB)
                        $set('discounted_sale_price1', $digits !== '' ? (int) $digits : null);
                        // tampilkan kembali dengan ribuan (setelah debounce)
                        $formatted = $digits !== '' ? number_format((int) $digits, 0, ',', '.') : '';
                        if ($state !== $formatted) {
                            $set('discounted_sale_price1_view', $formatted);
                        }
                    })
                    ->extraAttributes(['inputmode' => 'numeric']) // keypad angka di mobile
                    ->rules(['required']), // validasi tampilannya saja (wajib diisi)

                // ⬇️ yang DISIMPAN ke DB (angka polos)
                Hidden::make('discounted_sale_price1')
                    ->rules(['integer','min:0'])
                    ->required(),

                TextInput::make('discounted_sale_price2_view')
                    ->label('Harga Diskon 2')
                    ->prefix('Rp')
                    ->dehydrated(false)                // view only, tidak disimpan
                    ->live(debounce: '600ms')          // ⬅️ format setelah berhenti 600ms
                    ->afterStateHydrated(function (Set $set, $record) {
                        $raw = $record?->discounted_sale_price2;
                        $set('discounted_sale_price2_view', $raw !== null ? number_format((int) $raw, 0, ',', '.') : null);
                    })
                    ->afterStateUpdated(function ($state, Set $set) {
                        // ambil hanya digit
                        $digits = $state ? preg_replace('/\D+/', '', (string) $state) : '';
                        // simpan ke hidden (DB)
                        $set('discounted_sale_price2', $digits !== '' ? (int) $digits : null);
                        // tampilkan kembali dengan ribuan (setelah debounce)
                        $formatted = $digits !== '' ? number_format((int) $digits, 0, ',', '.') : '';
                        if ($state !== $formatted) {
                            $set('discounted_sale_price2_view', $formatted);
                        }
                    })
                    ->extraAttributes(['inputmode' => 'numeric']) // keypad angka di mobile
                    ->rules(['required']), // validasi tampilannya saja (wajib diisi)

                // ⬇️ yang DISIMPAN ke DB (angka polos)
                Hidden::make('discounted_sale_price2')
                    ->rules(['integer','min:0'])
                    ->required(),

                ToggleButtons::make('rating')
                    ->label('Rating')
                    ->options([
                        1 => '★☆☆☆☆',
                        2 => '★★☆☆☆',
                        3 => '★★★☆☆',
                        4 => '★★★★☆',
                        5 => '★★★★★',
                    ])
                    ->inline()          // tampil horisontal
                    ->required()        // kalau wajib diisi
                    ->default(3)        // opsional: nilai awal
                    ->rules(['integer','between:1,5']),   // validasi server

                TextInput::make('index')->label('Indeks (0 untuk tidak ditampilkan)')->minValue(0)->required(),

                Repeater::make('productImages')
                    ->label('Gambar Produk')
                    ->relationship()                 // hasMany productImages()
                    ->orderable('index')             // ← aktifkan & simpan urutan ke kolom `index`
                    ->grid(4)
                    ->addActionLabel('Tambah Gambar')
                    ->schema([
                        Hidden::make('user_id')
                            ->default(fn () => Auth::id())
                            ->required(),

                        FileUpload::make('image')
                            ->label('')
                            ->image()
                            ->disk('public')                         // simpan ke disk publik
                            ->directory('images/product-images')     // storage/app/public/images/product-images
                            ->imagePreviewHeight('170')
                            ->openable()
                            ->downloadable()
                            ->required()
                            ->afterStateUpdated(function (?TemporaryUploadedFile $file, Set $set) {
                                if (! $file) {
                                    return;
                                }

                                // Simpan file ke disk public
                                $ext   = $file->getClientOriginalExtension();
                                $name  = 'slider'.time().'.'.$ext;
                                $path  = $file->storePubliclyAs('images/product-images', $name, 'public');

                                // Resize & re-encode jika perlu (contoh 300x300)
                                $abs   = Storage::disk('public')->path($path);
                                $im    = new ImageManager(new Driver());
                                $img   = $im->read($abs);

                                if ($img->width() !== 300 || $img->height() !== 300) {
                                    $img = $img->cover(300, 300)->encode(new JpegEncoder(quality: 80));
                                    Storage::disk('public')->put($path, (string) $img);
                                }

                                // Penting: set sebagai STRING (bukan array), karena FileUpload single
                                $set('image', $path);
                            }),
                    ])
                    ->columns(1)
                    ->columnSpanFull()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        //hemat n+1 saat render
        ->modifyQueryUsing(fn (Builder $query) => $query->with([
            'productImages' => fn ($q) => $q->orderBy('index'),
            'subcategory.category',
            'brand',
            'unit',
        ]))
        ->defaultSort('index')
        ->reorderable('index')
        ->recordUrl(fn ($record) => null)
            ->columns([
                ImageColumn::make('thumb')
                    ->label('')
                    ->disk('public')
                    ->size(48)
                    ->circular()
                    ->getStateUsing(fn ($record) => optional($record->productImages->first())->image),

                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subcategory.category.name')
                    ->label('Kategori')
                    ->toggleable(),

                TextColumn::make('subcategory.name')
                    ->label('Subkategori')
                    ->toggleable(),

                TextColumn::make('brand.name')
                    ->label('Merek')
                    ->toggleable(),

                TextColumn::make('unit.name')
                    ->label('Satuan')
                    ->toggleable(),


                // Harga Promo
                TextColumn::make('original_price')
                    ->label('Harga Promo')
                    ->formatStateUsing(
                        fn ($state) =>
                        $state !== null ? 'Rp ' . number_format((int) $state, 0, ',', '.') : '-'
                    )
                    ->sortable()
                    ->toggleable(),

                // Harga Jual
                TextColumn::make('sale_price')
                    ->label('Harga Jual')
                    ->formatStateUsing(
                        fn ($state) =>
                        $state !== null ? 'Rp ' . number_format((int) $state, 0, ',', '.') : '-'
                    )
                    ->sortable(),

                // Diskon 1
                TextColumn::make('discounted_sale_price1')
                    ->label('Diskon 1')
                    ->formatStateUsing(
                        fn ($state) =>
                        $state ? 'Rp ' . number_format((int) $state, 0, ',', '.') : '-'
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                // Diskon 2
                TextColumn::make('discounted_sale_price2')
                    ->label('Diskon 2')
                    ->formatStateUsing(
                        fn ($state) =>
                        $state ? 'Rp ' . number_format((int) $state, 0, ',', '.') : '-'
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                // Rating bintang
                TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(
                        fn ($state) =>
                        str_repeat('★', (int) $state) . str_repeat('☆', max(0, 5 - (int) $state))
                    )
                    ->sortable(),

                TextColumn::make('index')
                    ->label('Urut')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diubah')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}