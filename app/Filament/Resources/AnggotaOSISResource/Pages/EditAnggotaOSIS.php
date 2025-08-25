<?php

namespace App\Filament\Resources\AnggotaOSISResource\Pages;

use App\Filament\Resources\AnggotaOSISResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAnggotaOSIS extends EditRecord
{
    protected static string $resource = AnggotaOSISResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
