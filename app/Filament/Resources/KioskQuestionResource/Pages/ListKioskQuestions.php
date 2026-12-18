<?php

namespace App\Filament\Resources\KioskQuestionResource\Pages;

use App\Filament\Resources\KioskQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKioskQuestions extends ListRecords
{
    protected static string $resource = KioskQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Add Kiosk Question')
                ->icon('heroicon-o-plus-circle'),
        ];
    }
}
