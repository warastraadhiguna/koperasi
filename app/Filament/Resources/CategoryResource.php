<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Actions\Action;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('user_id')
                    ->default(Auth::id())
                    ->required(),
                TextInput::make('name')->label('Nama')->required(),
                TextInput::make('note')->label('Catatan'),

                Toggle::make('landing_page_displayed')
                    ->label('Tampilkan di Landing Page')
                    ->onColor('success')
                    ->offColor('danger')
                    ->required()
                    ->dehydrateStateUsing(fn (bool $state) => $state ? 1 : 0)
                    ->afterStateHydrated(fn ($state, $set) => $set('landing_page_displayed', $state === 1)),

                Toggle::make('navigation_displayed')
                    ->label('Tampilkan di Navigasi')
                    ->onColor('success')
                    ->offColor('danger')
                    ->required()
                    ->dehydrateStateUsing(fn (bool $state) => $state ? 1 : 0)
                    ->afterStateHydrated(fn ($state, $set) => $set('navigation_displayed', $state === 1)),
                TextInput::make('index')->label('Indeks (0 untuk tidak ditampilkan)')->minValue(0)->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(fn ($record) => null)
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(['name']),
                TextColumn::make('note')->label('Keterangan')->wrap(),
                TextColumn::make('landing_page_displayed')
                    ->label('Tampilkan di Landing Page')
                    ->formatStateUsing(fn ($state) => $state === 1 ? 'Tampil' : 'Tidak')
                    ->badge()
                    ->color(fn ($state) => $state === 1 ? 'success' : 'gray'),
                TextColumn::make('navigation_displayed')
                    ->label('Tampilkan di Navigasi')
                    ->formatStateUsing(fn ($state) => $state === 1 ? 'Tampil' : 'Tidak')
                    ->badge()
                    ->color(fn ($state) => $state === 1 ? 'success' : 'gray'),
                TextColumn::make('index')->label('Indeks'),
                TextColumn::make('user.name')->label('User'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('subcategory')
                    ->label('Subcategory')
                    ->color('info')
                    ->icon('heroicon-o-arrow-right-end-on-rectangle')
                    ->url(fn ($record) => route('filament.admin.resources.subcategories.index', [
                        'category_id' => $record->id
                    ]))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
