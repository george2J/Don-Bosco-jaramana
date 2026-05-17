<?php

namespace App\Filament\Resources\Interviews\RelationManagers;

use App\Models\InterviewQuestion;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

use Filament\Schemas\Schema;

use Filament\Resources\RelationManagers\RelationManager;

class AnswersRelationManager extends RelationManager
{
    protected static string $relationship = 'answers';

    protected static ?string $title = 'Interview Answers';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('question_id')
                    ->label('Question')
                    ->options(
                        InterviewQuestion::query()
                            ->whereNotNull('question')
                            ->pluck('question', 'id')
                            ->toArray()
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                Textarea::make('answer')
                    ->required()
                    ->rows(4),

                TextInput::make('score')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('question.question')
                    ->label('Question')
                    ->wrap()
                    ->searchable(),

                TextColumn::make('answer')
                    ->limit(50)
                    ->wrap(),

                TextColumn::make('score')
                    ->badge(),

                TextColumn::make('created_at')
                    ->dateTime(),
            ])

            ->headerActions([
                CreateAction::make(),
            ])

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
