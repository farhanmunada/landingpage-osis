<?php

namespace App\Filament\Resources\AnggotaOSISResource\Pages;

use App\Filament\Resources\AnggotaOSISResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAnggotaOSIS extends CreateRecord
{
    protected static string $resource = AnggotaOSISResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
