<?php

namespace App\Filament\Resources\KioskQuestionResource\Pages;

use App\Filament\Resources\KioskQuestionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKioskQuestion extends CreateRecord
{
    protected static string $resource = KioskQuestionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
