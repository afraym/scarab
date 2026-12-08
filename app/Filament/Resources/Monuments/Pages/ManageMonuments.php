<?php

namespace App\Filament\Resources\Monuments\Pages;

use App\Filament\Resources\Monuments\MonumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMonuments extends ManageRecords
{
    protected static string $resource = MonumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
