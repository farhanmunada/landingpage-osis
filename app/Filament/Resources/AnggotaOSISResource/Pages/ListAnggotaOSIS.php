<?php

namespace App\Filament\Resources\AnggotaOSISResource\Pages;

use App\Filament\Resources\AnggotaOSISResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAnggotaOSIS extends ListRecords
{
    protected static string $resource = AnggotaOSISResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
