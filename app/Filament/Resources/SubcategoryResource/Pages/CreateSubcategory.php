<?php

namespace App\Filament\Resources\SubcategoryResource\Pages;

use App\Filament\Resources\SubcategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSubcategory extends CreateRecord
{
    protected static string $resource = SubcategoryResource::class;
    protected function getFormActions(): array
    {
        return [
          $this->getCreateFormAction()  // Tombol Create default
        ->label('Create')
        ->color('primary'),
          $this->getCancelFormAction()  // Tombol Cancel default
        ->label('Batal')
        ->color('primary')
        ->extraAttributes(['class' => 'bg-gray-400 hover:bg-gray-300'])];
    }

    protected function getRedirectUrl(): string
    {
        $categoryId = $this->record->category_id ??  request('category_id');

        return $this->getResource()::getUrl('index', [
                'category_id' => $categoryId,
            ]);
    }
    public function getBreadcrumbs(): array
    {
        return [];
    }
}