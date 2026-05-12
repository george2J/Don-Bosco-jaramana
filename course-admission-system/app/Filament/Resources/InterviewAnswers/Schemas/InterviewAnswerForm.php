<?php

namespace App\Filament\Resources\InterviewAnswers\Schemas;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InterviewAnswerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Answer Information')
                    ->columns(2)
                    ->schema([
                Select::make('interview_id')
                 ->options(
                    \App\Models\Interview::all()->pluck('interview_label', 'id')
                 )
                 ->required()
                 ->preload()
                 ->searchable(),
                Select::make('question_id')
                    ->relationship('question', 'question')
                    ->searchable()
                    ->required()
                    ->preload(),
                Textarea::make('answer')
                    ->rows(4)
                    ->columnSpanFull(),
                TextInput::make('score')
                    ->numeric()
                    ->maxValue(100)
                    ->minValue(0),
                    ]),
            ]);
    }
}
