<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MainBannerResource\Pages;
use App\Models\MainBanner;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Intervention\Image\Drivers\Gd\Driver;

class MainBannerResource extends Resource
{
    protected static ?string $model = MainBanner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {

        return $form
            ->schema([
                Hidden::make('user_id')
                    ->default(Auth::id())
                    ->required(),
                TextInput::make('title')->label('Judul'),
                TextInput::make('index')->label('Indeks (0 untuk tidak ditampilkan)')->minValue(0)->required(),
                FileUpload::make('image')
                    ->label('Gambar (370x230)')
                    ->image() // Validasi gambar
                    ->required()
                    ->maxSize(2048)
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (! $state instanceof TemporaryUploadedFile) {
                            return;
                        }

                        $fileName = 'main-banner' . time() . '.' . $state->getClientOriginalExtension();
                        $storedPath = $state->storePubliclyAs('images/main-banner/', $fileName, 'public');
                        $publicPath = 'images/main-banner/' . $fileName;
                        $storagePath = Storage::disk('public')->path($publicPath);

                        // Pastikan file tersimpan dan path valid (sesuai kode asli)
                        if (! Storage::disk('public')->exists($publicPath)) {
                            dd("File tidak ditemukan setelah disimpan: " . $storagePath);
                        }
                        $realPath = realpath($storagePath);
                        if (! $realPath) {
                            dd("Path tidak valid: " . $storagePath);
                        }

                        // Validasi MIME type gambar (sesuai kode asli)
                        $mimeType = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $realPath);
                        if (! in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
                            dd("file bukan gambar yang valid");
                        }

                        // Inisialisasi ImageManager dan baca gambar
                        $manager = new ImageManager(new Driver());
                        $image = $manager->read($realPath);

                        // **Periksa ukuran gambar asli**
                        if ($image->width() !== 370 || $image->height() !== 230) {
                            // Jika ukuran berbeda, resize dengan metode cover
                            $image = $image->cover(370, 230);
                            // Encode gambar ke JPEG kualitas 80 dan simpan (overwrite file asli)
                            $image = $image->encode(new JpegEncoder(quality: 80));
                            Storage::disk('public')->put($publicPath, (string) $image);
                        }
                        // Jika ukuran sudah 370x230, tidak di-resize (file asli dibiarkan)

                        // Update state form dengan path gambar
                        $set('image', [$publicPath]);
                    })
            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(fn ($record) => null)
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable(['title']),
                ImageColumn::make('image')
                    ->label('Gambar')
                    ->size(50), // Ukuran gambar
                TextColumn::make('index')->label('Indeks'),
                TextColumn::make('user.name')->label('User'),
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
            'index' => Pages\ListMainBanners::route('/'),
            'create' => Pages\CreateMainBanner::route('/create'),
            'edit' => Pages\EditMainBanner::route('/{record}/edit'),
        ];
    }
}