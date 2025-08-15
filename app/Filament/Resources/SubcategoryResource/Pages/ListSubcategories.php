<?php

namespace App\Filament\Resources\SubcategoryResource\Pages;

use App\Filament\Resources\SubcategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubcategories extends ListRecords
{
    protected static string $resource = SubcategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
        Actions\CreateAction::make()
            ->url(fn () => route('filament.admin.resources.subcategories.create', ['category_id' => (session('category_id') ?? request()->query('category_id'))])) // ✅ Tambahkan parameter di tombol Create
        ];
    }

    public function mount(): void
    {
        $categoryId = request('category_id');
        if (!$categoryId) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.'); // ❌ Forbidden jika tidak sesuai
        }
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }
}