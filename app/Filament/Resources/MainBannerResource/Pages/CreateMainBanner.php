<?php

namespace App\Filament\Resources\MainBannerResource\Pages;

use App\Filament\Resources\MainBannerResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMainBanner extends CreateRecord
{
    protected static string $resource = MainBannerResource::class;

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
        // Redirect ke halaman index setelah create
        return $this->getResource()::getUrl('index');
    }
}