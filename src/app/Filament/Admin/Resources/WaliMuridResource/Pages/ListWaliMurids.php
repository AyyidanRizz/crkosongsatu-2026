<?php

namespace App\Filament\Admin\Resources\WaliMuridResource\Pages;

use App\Filament\Admin\Resources\WaliMuridResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWaliMurids extends ListRecords
{
    protected static string $resource = WaliMuridResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
