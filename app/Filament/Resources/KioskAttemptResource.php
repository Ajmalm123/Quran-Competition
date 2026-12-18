<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KioskAttemptResource\Pages;
use App\Models\KioskAttempt;
use App\Services\KioskQuizService;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use stdClass;

class KioskAttemptResource extends Resource
{
    protected static ?string $model = KioskAttempt::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationGroup = 'Final Round Kiosk';

    protected static ?string $navigationLabel = 'Kiosk Leaderboard';

    protected static ?string $pluralLabel = 'Kiosk Leaderboard & Attempts';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderByRaw("CASE WHEN status = 'completed' THEN 0 ELSE 1 END ASC")
                    ->orderByDesc('score')
                    ->orderBy('duration_ms', 'asc')
                    ->orderBy('id', 'asc');
            })
            ->columns([
                Tables\Columns\TextColumn::make('rank_index')
                    ->label('Rank')
                    ->rowIndex()
                    ->badge()
                    ->color(fn (stdClass $rowLoop): string => match ((int) ($rowLoop->iteration ?? 0)) {
                        1 => 'warning',
                        2 => 'gray',
                        3 => 'danger',
                        default => 'primary',
                    }),

                Tables\Columns\TextColumn::make('participant_name')
                    ->label('Participant')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('participant_phone')
                    ->label('Phone')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('participant_place')
                    ->label('Place')
                    ->searchable()
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('score')
                    ->label('Score')
                    ->formatStateUsing(fn ($state) => "{$state} / 30")
                    ->badge()
                    ->color('success')
                    ->sortable(),

                Tables\Columns\TextColumn::make('correct_count')
                    ->label('Correct')
                    ->formatStateUsing(fn ($state) => "{$state} / 3")
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('formatted_duration')
                    ->label('Time Taken')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => $state === KioskAttempt::STATUS_COMPLETED ? 'success' : 'warning'),

                Tables\Columns\TextColumn::make('submitted_at')
                    ->label('Submitted')
                    ->dateTime('d M Y, h:i:s A')
                    ->placeholder('In progress'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        KioskAttempt::STATUS_COMPLETED => 'Completed',
                        KioskAttempt::STATUS_IN_PROGRESS => 'In Progress',
                    ])
                    ->default(KioskAttempt::STATUS_COMPLETED),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->after(fn () => Cache::forget(KioskQuizService::LEADERBOARD_CACHE_KEY)),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(fn () => Cache::forget(KioskQuizService::LEADERBOARD_CACHE_KEY)),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKioskAttempts::route('/'),
        ];
    }
}
