<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubcategoryResource\Pages;
use App\Filament\Resources\SubcategoryResource\RelationManagers;
use App\Models\Category;
use App\Models\Subcategory;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class SubcategoryResource extends Resource
{
    protected static ?string $model = Subcategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getEloquentQuery(): Builder
    {
        if (request()->has('category_id')) {
            session(['category_id' => request()->query('category_id')]);
        }

        return parent::getEloquentQuery()->when(request('category_id'), function ($query) {
            $query->where('category_id', request('category_id'));
        });
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('user_id')
                    ->default(Auth::id())
                    ->required(),
                Hidden::make('category_id')
                    ->default(fn () => request('category_id')) // 🔥 Ambil dari request
                    ->required(),
                TextInput::make('name')->label('Nama')->required(),
                TextInput::make('note')->label('Catatan'),
                TextInput::make('index')->label('Indeks (0 untuk tidak ditampilkan)')->minValue(0)->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(fn ($record) => null)
            ->defaultSort('index', 'asc')
            ->header(function () {
                $category = Category::find(session('category_id') ?? request()->query('category_id'));
                return view('filament.custom.subcategory.header', [
                    'category' => $category
                ]);
            })
            ->columns([
                TextColumn::make('category.name')->label('Kategori')->searchable(['category.name']),
                TextColumn::make('name')->label('Nama')->searchable(['name']),
                TextColumn::make('note')->label('Keterangan')->wrap(),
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
            'index' => Pages\ListSubcategories::route('/'),
            'create' => Pages\CreateSubcategory::route('/create'),
            'edit' => Pages\EditSubcategory::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}