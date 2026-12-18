<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KioskQuestionResource\Pages;
use App\Models\KioskQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KioskQuestionResource extends Resource
{
    protected static ?string $model = KioskQuestion::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationGroup = 'Final Round Kiosk';

    protected static ?string $navigationLabel = 'Kiosk Questions';

    protected static ?string $pluralLabel = 'Kiosk Questions';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Question Details')
                    ->description('Add questions to the Final Round Kiosk pool. 3 random active questions are shown to each participant.')
                    ->schema([
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('sort_order')
                                ->label('Order #')
                                ->numeric()
                                ->default(fn () => (KioskQuestion::max('sort_order') ?? 0) + 1)
                                ->required()
                                ->minValue(1),

                            Forms\Components\Select::make('correct_option')
                                ->label('Correct Option')
                                ->options([
                                    'A' => 'Option A',
                                    'B' => 'Option B',
                                    'C' => 'Option C',
                                    'D' => 'Option D',
                                ])
                                ->required()
                                ->native(false),

                            Forms\Components\Toggle::make('is_active')
                                ->label('Active in Pool')
                                ->default(true)
                                ->inline(false),
                        ]),

                        Forms\Components\Textarea::make('question_text')
                            ->label('Question Text')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Answer Options (A, B, C, D)')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('option_a')
                                ->label('Option A')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('option_b')
                                ->label('Option B')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('option_c')
                                ->label('Option C')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('option_d')
                                ->label('Option D')
                                ->required()
                                ->maxLength(255),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->description(fn () => 'Active questions in pool: ' . KioskQuestion::where('is_active', true)->count() . ' (minimum 3 active required; 3 shuffled questions are shown per user)')
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('question_text')
                    ->label('Question')
                    ->wrap()
                    ->searchable()
                    ->limit(80),

                Tables\Columns\TextColumn::make('correct_option')
                    ->label('Correct')
                    ->badge()
                    ->color('success')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('correct_option_text')
                    ->label('Correct Answer')
                    ->wrap()
                    ->color('gray')
                    ->limit(45),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKioskQuestions::route('/'),
            'create' => Pages\CreateKioskQuestion::route('/create'),
            'edit' => Pages\EditKioskQuestion::route('/{record}/edit'),
        ];
    }
}
