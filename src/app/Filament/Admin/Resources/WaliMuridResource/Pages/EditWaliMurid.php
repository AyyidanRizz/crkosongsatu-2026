<?php

namespace App\Filament\Admin\Resources\WaliMuridResource\Pages;

use App\Filament\Admin\Resources\WaliMuridResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWaliMurid extends EditRecord
{
    protected static string $resource = WaliMuridResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
