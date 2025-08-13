<?php

namespace App\Filament\Resources\MainBannerResource\Pages;

use App\Filament\Resources\MainBannerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMainBanners extends ListRecords
{
    protected static string $resource = MainBannerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
