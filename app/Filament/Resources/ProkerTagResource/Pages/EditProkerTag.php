<?php

namespace App\Filament\Resources\ProkerTagResource\Pages;

use App\Filament\Resources\ProkerTagResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProkerTag extends EditRecord
{
    protected static string $resource = ProkerTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
