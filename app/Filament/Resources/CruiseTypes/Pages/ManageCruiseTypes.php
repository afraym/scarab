<?php

namespace App\Filament\Resources\CruiseTypes\Pages;

use App\Filament\Resources\CruiseTypes\CruiseTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCruiseTypes extends ManageRecords
{
    protected static string $resource = CruiseTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
