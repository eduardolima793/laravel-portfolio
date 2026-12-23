<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\ProfileSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageProfileSettings extends ManageRecords
{
    protected static string $resource = ProfileSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
