<?php

namespace App\Filament\Resources\ProkerTagResource\Pages;

use App\Filament\Resources\ProkerTagResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProkerTags extends ListRecords
{
    protected static string $resource = ProkerTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
