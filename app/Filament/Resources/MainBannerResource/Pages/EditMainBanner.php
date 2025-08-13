<?php

namespace App\Filament\Resources\MainBannerResource\Pages;

use App\Filament\Resources\MainBannerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMainBanner extends EditRecord
{
    protected static string $resource = MainBannerResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect ke halaman index setelah create
        return $this->getResource()::getUrl('index');
    }
}