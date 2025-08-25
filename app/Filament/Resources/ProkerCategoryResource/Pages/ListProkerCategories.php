<?php

namespace App\Filament\Resources\ProkerCategoryResource\Pages;

use App\Filament\Resources\ProkerCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProkerCategories extends ListRecords
{
    protected static string $resource = ProkerCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
