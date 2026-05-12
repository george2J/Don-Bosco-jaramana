<?php

namespace App\Filament\Resources\InterviewQuestions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InterviewQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
             Section::make("Question Information")
             ->columns(2)
             ->schema([

                Select::make('course_id')
                    ->relationship('course', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Textarea::make('question')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Select::make('type')
                    ->options(['text' => 'Text', 'number' => 'Number', 'select' => 'Select'])
                    ->default('text')
                    ->required(),
            ]),
         ]);
    }
}
