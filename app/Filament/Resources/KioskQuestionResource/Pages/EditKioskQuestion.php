<?php

namespace App\Filament\Resources\KioskQuestionResource\Pages;

use App\Filament\Resources\KioskQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKioskQuestion extends EditRecord
{
    protected static string $resource = KioskQuestionResource::class;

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
