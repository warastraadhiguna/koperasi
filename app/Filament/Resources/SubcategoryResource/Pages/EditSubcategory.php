<?php

namespace App\Filament\Resources\SubcategoryResource\Pages;

use App\Filament\Resources\SubcategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSubcategory extends EditRecord
{
    protected static string $resource = SubcategoryResource::class;

    protected function getRedirectUrl(): string
    {

        $categoryId = $this->record->category_id;

        return $this->getResource()::getUrl('index', [
                'category_id' => $categoryId,
            ]);


    }

    public function getBreadcrumbs(): array
    {
        return [];
    }
}